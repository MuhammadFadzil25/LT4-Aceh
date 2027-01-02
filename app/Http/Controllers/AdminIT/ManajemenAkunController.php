<?php

namespace App\Http\Controllers\AdminIT;

use App\Http\Controllers\Controller;
use App\Models\CommitteeDivision;
use App\Models\Event;
use App\Models\User;
use App\Services\AdminIT\ManajemenAkunService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class ManajemenAkunController extends Controller
{
    public function __construct(
        private readonly ManajemenAkunService $manajemenAkunService,
    ) {}

    public function index(Request $request)
    {
        $event = Event::where('is_active', true)->first() ?? Event::firstOrFail();
        $data = $this->manajemenAkunService->daftarAkunData($event);

        $initialTab = in_array($request->query('tab'), ['kwarda', 'panitia', 'struktur', 'juri', 'kwarcab', 'admin'], true)
            ? $request->query('tab')
            : 'kwarda';

        return view('admin-it.akun', array_merge($data, [
            'activeEvent' => $event,
            'permissionCatalog' => User::KWARDA_PERMISSIONS,
            'initialTab' => $initialTab,
        ]));
    }

    public function simpanPengguna(Request $request)
    {
        $validPermKeys = array_keys(User::KWARDA_PERMISSIONS);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'role' => ['required', Rule::in(['admin_it', 'kwarda', 'panitia', 'juri', 'kwarcab'])],
            'password' => ['nullable', 'string', 'min:6'],
            'phone' => ['nullable', 'string', 'max:30'],
            'identity_number' => ['nullable', 'string', 'max:60'],
            'position' => ['nullable', 'string', 'max:120'],
            'assigned_post' => ['nullable', 'string', 'max:120'],
            'unit_name' => ['nullable', 'string', 'max:140'],
            'committee_type' => ['nullable', Rule::in(array_keys(User::COMMITTEE_TYPES))],
            'committee_structure' => ['nullable', 'string', 'max:100'],
            'committee_division' => ['nullable', 'string', 'max:120'],
            'kwarcab_id' => ['nullable', 'integer', Rule::exists('kwarcabs', 'id')],
            'competition_id' => ['nullable', 'integer', Rule::exists('competitions', 'id')],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in($validPermKeys)],
        ]);

        $mustChangePassword = $request->has('must_change_password')
            ? $request->boolean('must_change_password')
            : ! app()->environment('testing');

        $result = $this->manajemenAkunService->simpanPengguna($validated, $mustChangePassword, Auth::user());
        if (! $result['ok']) {
            return back()->with('error', $result['error']);
        }

        return redirect()->route('admin.akun.index', ['tab' => $result['tab']])
            ->with('issued_account_credential', $result['credential'])
            ->with('success', 'Akun '.$result['account']->name.' berhasil dibuat.');
    }

    public function perbaruiPengguna(Request $request, User $user)
    {
        $validPermKeys = array_keys(User::KWARDA_PERMISSIONS);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['nullable', Rule::in(['admin_it', 'kwarda', 'panitia', 'juri', 'kwarcab'])],
            'password' => ['nullable', 'string', 'min:6'],
            'phone' => ['nullable', 'string', 'max:30'],
            'identity_number' => ['nullable', 'string', 'max:60'],
            'position' => ['nullable', 'string', 'max:120'],
            'assigned_post' => ['nullable', 'string', 'max:120'],
            'unit_name' => ['nullable', 'string', 'max:140'],
            'committee_type' => ['nullable', Rule::in(array_keys(User::COMMITTEE_TYPES))],
            'committee_structure' => ['nullable', 'string', 'max:100'],
            'committee_division' => ['nullable', 'string', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
            'competition_id' => ['nullable', 'integer', Rule::exists('competitions', 'id')],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in($validPermKeys)],
        ]);

        $result = $this->manajemenAkunService->perbaruiPengguna(
            $user,
            $validated,
            $request->has('competition_id'),
            $request->boolean('is_active', (bool) $user->is_active),
            Auth::user()
        );

        if (! $result['ok']) {
            return back()->with('error', $result['error']);
        }

        return redirect()->route('admin.akun.index', ['tab' => $result['tab']])
            ->with('success', 'Data akun '.$user->name.' berhasil diperbarui.');
    }

    public function simpanAkunKwarcab(Request $request)
    {
        $validated = $request->validate([
            'kwarcab_id' => ['required', 'integer', Rule::exists('kwarcabs', 'id')],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $mustChangePassword = $request->has('must_change_password')
            ? $request->boolean('must_change_password')
            : ! app()->environment('testing');

        $result = $this->manajemenAkunService->simpanAkunKwarcab($validated, $mustChangePassword, Auth::user());
        if (! ($result['ok'] ?? true)) {
            return back()->with('error', $result['error']);
        }

        return redirect()->route('admin.akun.index', ['tab' => 'kwarcab'])
            ->with('issued_account_credential', $result['credential'])
            ->with('success', 'Akun '.$result['kwarcab']->displayTitle().' dibuat dengan kata sandi sementara.');
    }

    public function simpanBidang(Request $request)
    {
        if (! Schema::hasTable('committee_divisions')) {
            return redirect()->route('admin.akun.index', ['tab' => 'struktur'])
                ->with('error', 'Tabel bidang panitia belum tersedia. Jalankan php artisan migrate terlebih dahulu.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'structure_group' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:300'],
            'sort_order' => ['nullable', 'integer', 'min:1', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);

        $division = $this->manajemenAkunService->simpanBidang($validated, Auth::user());

        return redirect()->route('admin.akun.index', ['tab' => 'struktur'])
            ->with('success', 'Bidang "'.$division->name.'" berhasil ditambahkan.');
    }

    public function perbaruiBidang(Request $request, CommitteeDivision $division)
    {
        if (! Schema::hasTable('committee_divisions')) {
            return redirect()->route('admin.akun.index', ['tab' => 'struktur'])
                ->with('error', 'Tabel bidang panitia belum tersedia. Jalankan php artisan migrate terlebih dahulu.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'structure_group' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:300'],
            'sort_order' => ['nullable', 'integer', 'min:1', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);

        $this->manajemenAkunService->perbaruiBidang($division, $validated, Auth::user());

        return redirect()->route('admin.akun.index', ['tab' => 'struktur'])
            ->with('success', 'Bidang "'.$division->name.'" berhasil diperbarui.');
    }

    public function hapusBidang(CommitteeDivision $division)
    {
        if (! Schema::hasTable('committee_divisions')) {
            return redirect()->route('admin.akun.index', ['tab' => 'struktur'])
                ->with('error', 'Tabel bidang panitia belum tersedia. Jalankan php artisan migrate terlebih dahulu.');
        }

        $name = $division->name;
        $this->manajemenAkunService->hapusBidang($division, Auth::user());

        return redirect()->route('admin.akun.index', ['tab' => 'struktur'])
            ->with('success', 'Bidang "'.$name.'" berhasil dihapus.');
    }

    public function resetSandiPengguna(User $user)
    {
        $credential = $this->manajemenAkunService->resetSandiPengguna($user, Auth::user());

        return back()
            ->with('issued_account_credential', $credential)
            ->with('success', 'Kata sandi sementara baru untuk '.$user->name.' berhasil dibuat.');
    }

    public function ubahStatusAktif(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $newState = $this->manajemenAkunService->ubahStatusAktif($user, Auth::user());

        return back()->with('success', 'Status akun '.$user->name.' diubah menjadi '.($newState ? 'Aktif' : 'Nonaktif').'.');
    }

    public function hapusPengguna(User $user)
    {
        $result = $this->manajemenAkunService->hapusPengguna($user, Auth::user());
        if (! $result['ok']) {
            return back()->with('error', $result['error']);
        }

        return back()->with('success', 'Akun "'.$result['name'].'" dipindahkan ke Arsip / Sampah.');
    }
}
