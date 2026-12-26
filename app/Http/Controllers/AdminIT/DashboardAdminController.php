<?php

namespace App\Http\Controllers\AdminIT;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Competition;
use App\Models\Event;
use App\Models\Kwarcab;
use App\Models\NewsPost;
use App\Models\Participant;
use App\Models\RegistrationAppeal;
use App\Models\RegistrationTemplate;
use App\Models\Score;
use App\Models\Team;
use App\Models\User;
use App\Services\AdminIT\KunciPratinjauService;
use App\Services\Notifikasi\LogAktivitasService;
use App\Services\Perlombaan\ManajemenLombaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardAdminController extends Controller
{
    public function __construct(
        private readonly KunciPratinjauService $kunciPratinjauService,
        private readonly LogAktivitasService $logAktivitasService,
        private readonly ManajemenLombaService $manajemenLombaService,
    ) {}

    public function index()
    {
        $user = Auth::user();
        $activeEvent = Event::where('is_active', true)->first() ?? Event::firstOrFail();
        $switchedRole = session('role_admin_it');
        $effectiveRole = $user->effectiveRole();

        $teams = Team::where('event_id', $activeEvent->id)->get();

        $trashedCount = User::onlyTrashed()->count()
            + Participant::onlyTrashed()->count()
            + Competition::onlyTrashed()->count()
            + NewsPost::onlyTrashed()->count()
            + RegistrationTemplate::onlyTrashed()->count()
            + Event::onlyTrashed()->count();

        $stats = [
            'users_count' => User::where('is_active', true)->count(),
            'kwarcabs_count' => Kwarcab::count(),
            'verified_teams' => $teams->whereIn('registration_status', ['tahap_1_sah', 'tahap_2_sah'])->count(),
            'participants_count' => Participant::whereHas('team', fn ($q) => $q->where('event_id', $activeEvent->id))
                ->where('stage1_status', '!=', 'diganti_cadangan')
                ->count(),
            'competitions_count' => Competition::where('event_id', $activeEvent->id)->count(),
            'pending_appeals' => RegistrationAppeal::where('event_id', $activeEvent->id)->where('status', 'menunggu')->count(),
            'locked_late_count' => Score::whereHas('competition', fn ($q) => $q->where('event_id', $activeEvent->id))
                ->where('status', 'locked_late')
                ->count(),
            'logs_error_count' => ActivityLog::where('status', 'error')->count(),
            'trashed_count' => $trashedCount,
        ];

        return view('admin-it.dashboard', [
            'user' => $user,
            'activeEvent' => $activeEvent,
            'switchedRole' => $switchedRole,
            'effectiveRole' => $effectiveRole,
            'stats' => $stats,
            'previewLock' => $this->kunciPratinjauService->konfigurasi(),
            'allCompetitions' => $this->manajemenLombaService->mappedCompetitions($activeEvent),
        ]);
    }

    public function aturKunciPratinjau(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mode' => ['required', 'in:unlock,lock,update_password'],
            'preview_password' => ['nullable', 'string', 'min:4', 'max:120'],
        ], [
            'preview_password.min' => 'Kata sandi pratinjau minimal 4 karakter.',
        ]);

        $mode = $validated['mode'];

        if ($mode === 'unlock') {
            $this->kunciPratinjauService->simpan(false);
            $this->logAktivitasService->catatLog(
                'admin_buka_kunci_pratinjau',
                Auth::user()->name.' menonaktifkan kunci pratinjau (situs terbuka untuk publik).',
                'berhasil'
            );

            return redirect()->route('admin.dashboard')->with('success', 'Kunci pratinjau dimatikan. Seluruh halaman publik kini terbuka.');
        }

        $saved = $this->kunciPratinjauService->simpan(true, $validated['preview_password'] ?? null);
        $request->session()->put('lt4_preview_access_hash', hash('sha256', $saved['password']));

        $pesan = $mode === 'update_password'
            ? 'Kata sandi kunci pratinjau berhasil diperbarui.'
            : 'Kunci pratinjau diaktifkan. Pengunjung wajib memasukkan kata sandi untuk melihat situs.';

        $this->logAktivitasService->catatLog(
            'admin_atur_kunci_pratinjau',
            Auth::user()->name.' '.($mode === 'update_password' ? 'memperbarui kata sandi kunci pratinjau.' : 'mengaktifkan kunci pratinjau situs.'),
            'berhasil'
        );

        return redirect()->route('admin.dashboard')->with('success', $pesan);
    }
}
