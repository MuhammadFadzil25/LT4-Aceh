<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\User;
use App\Services\Notifikasi\LogAktivitasService;
use App\Services\Perlombaan\PenilaianJuriService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class AutentikasiController extends Controller
{
    public function __construct(private readonly LogAktivitasService $notifikasiService) {}

    public function tampilkanLogin()
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->dashboardRouteName());
        }

        $showDemo = ! app()->environment('production') && (bool) config('app.show_demo_accounts', true);

        $demoAccounts = $showDemo ? [
            [
                'role' => 'Admin IT',
                'badge' => 'Pusat Kendali',
                'email' => 'admin@lt4aceh.id',
                'password' => 'password',
                'desc' => 'Akses penuh seluruh dashboard, ganti peserta hari-H, eskalasi nilai & log aktivitas.',
            ],
            [
                'role' => 'Kwarda · Verifikasi Online',
                'badge' => 'Hendra Wijaya, S.Pd',
                'email' => 'panitia@lt4aceh.id',
                'password' => 'password',
                'desc' => 'Verifikasi berkas online, kelola template pendaftaran, manajemen 32 lomba & jadwal.',
            ],
            [
                'role' => 'Kwarda · Lapangan Hari-H',
                'badge' => 'Cut Rizka Amelia, S.Pd',
                'email' => 'lapangan@lt4aceh.id',
                'password' => 'password',
                'desc' => 'Daftar ulang fisik Hari-H di Seulawah Scout Camp, Pidie, cek dokumen asli, dan Kit.',
            ],
            [
                'role' => 'Kwarcab Banda Aceh',
                'badge' => 'Kontingen 0101',
                'email' => 'bandaaceh@lt4aceh.id',
                'password' => 'password',
                'desc' => 'Kelola Data Kwarcab, Bindamping, Pinkoncab, dan Regu Putra/Putri (6 Inti PINRU + 2 Cadangan).',
            ],
            [
                'role' => 'Kwarcab Aceh Besar',
                'badge' => 'Kontingen 0102',
                'email' => 'acehbesar@lt4aceh.id',
                'password' => 'password',
                'desc' => 'Kelola Data Kwarcab, perbaikan berkas, & promosi cadangan ke inti.',
            ],
            [
                'role' => 'Kwarcab Pidie Jaya',
                'badge' => 'Kontingen 0105 · Kosong',
                'email' => 'pidiejaya@lt4aceh.id',
                'password' => 'password',
                'desc' => 'Akun kosong (belum input apapun) untuk simulasi pendaftaran dari awal hingga akhir.',
            ],
            [
                'role' => 'Ahmad Syauqi, S.Pd',
                'badge' => 'Dewan Juri · 3 Lomba',
                'email' => 'juri1@lt4aceh.id',
                'password' => 'password',
                'desc' => 'Dewan juri multi-lomba (L01 Selesai, L09 Input Dibuka, L14 Belum Mulai).',
            ],
            [
                'role' => 'Cut Nadia Safitri, S.Pd',
                'badge' => 'Dewan Juri · 1 Lomba',
                'email' => 'juri.memasak@lt4aceh.id',
                'password' => 'password',
                'desc' => 'Dewan juri 1 cabang lomba aktif (L05 · Memasak Rimba).',
            ],
        ] : [];

        return view('auth.login', [
            'demoAccounts' => $demoAccounts,
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = 'lt4-login:'.strtolower(trim((string) $credentials['email'])).'|'.$request->ip();
        $maxAttempts = app()->environment('production') ? 5 : 10;

        if (RateLimiter::tooManyAttempts($throttleKey, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            $this->notifikasiService->catatLog(
                'login_terblokir_rate_limit',
                'Percobaan masuk diblokir sementara (rate limit) untuk email '.$credentials['email'].' dari IP '.$request->ip().'.',
                'error'
            );

            return back()->withErrors([
                'email' => 'Terlalu banyak percobaan masuk. Silakan coba lagi dalam '.$seconds.' detik.',
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::clear($throttleKey);
            $user = Auth::user();
            if (! $user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $this->notifikasiService->catatLog(
                    'login_ditolak_nonaktif',
                    'Percobaan masuk ditolak untuk akun nonaktif: '.$credentials['email'].'.',
                    'error',
                    User::class,
                    $user->id,
                    [],
                    $user
                );

                return back()->withErrors([
                    'email' => 'Akun Anda sedang dinonaktifkan oleh Koordinator Kwarda / Admin IT.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            $this->notifikasiService->catatLog(
                'user_login',
                $user->name.' ('.$user->roleLabel().') masuk ke portal LT4 Aceh.',
                'berhasil',
                User::class,
                $user->id,
                [],
                $user
            );

            if ($user->role === 'juri') {
                $activeEvent = Event::where('is_active', true)->first() ?? Event::first();
                $preferredCode = $activeEvent
                    ? app(PenilaianJuriService::class)->firstPreferredCompetitionCode($user, $activeEvent)
                    : null;

                return redirect()
                    ->route('juri.penilaian', $preferredCode ? ['lomba' => $preferredCode] : [])
                    ->with('juri_welcome_modal', true);
            }

            if ($user->role === 'kwarcab') {
                return redirect()
                    ->route('kwarcab.dashboard')
                    ->with('kwarcab_welcome_modal', true);
            }

            if ($user->role === 'panitia') {
                return redirect()
                    ->route('panitia.dashboard')
                    ->with('panitia_welcome_modal', true);
            }

            return redirect()
                ->route($user->dashboardRouteName())
                ->with('success', 'Selamat datang, '.$user->name.'!');
        }

        RateLimiter::hit($throttleKey, 60);

        $this->notifikasiService->catatLog(
            'login_gagal',
            'Percobaan masuk gagal untuk email '.$credentials['email'].'.',
            'error'
        );

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak sesuai. Silakan periksa kembali data akun Anda.',
        ])->onlyInput('email');
    }

    public function dashboard(Request $request)
    {
        return redirect()->route($request->user()->dashboardRouteName());
    }

    public function gantiPeran(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'admin_it') {
            abort(403);
        }

        $target = $request->input('role');
        if ($target === 'reset' || ! in_array($target, ['kwarda', 'panitia', 'kwarda_panitia', 'kwarcab', 'juri'], true)) {
            $request->session()->forget('role_admin_it');

            return redirect()
                ->route($user->dashboardRouteName())
                ->with('success', 'Kembali ke mode penuh Admin IT.');
        }

        $request->session()->put('role_admin_it', $target);

        return redirect()
            ->route($user->dashboardRouteName())
            ->with('success', 'Beralih ke tampilan '.$user->roleLabel($target).'.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('success', 'Anda telah keluar dari sistem.');
    }
}
