<?php

namespace App\Services\AdminIT;

use App\Models\CommitteeDivision;
use App\Models\Competition;
use App\Models\Event;
use App\Models\JudgeAssignment;
use App\Models\Kwarcab;
use App\Models\User;
use App\Services\Notifikasi\LogAktivitasService;
use App\Services\Perlombaan\PapanSkorService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class ManajemenAkunService
{
    public function __construct(
        private readonly LogAktivitasService $logAktivitasService,
        private readonly PapanSkorService $papanSkorService,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function daftarAkunData(Event $event): array
    {
        $mapStaff = fn (User $u) => [
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
            'role' => $u->role === 'kwarda_panitia' ? (($u->committee_type === 'kwarda') ? 'kwarda' : 'panitia') : $u->role,
            'phone' => $u->phone,
            'identity_number' => $u->identity_number,
            'position' => $u->position,
            'assigned_post' => $u->assigned_post,
            'unit_name' => $u->unit_name,
            'committee_type' => $u->committee_type ?? ($u->role === 'kwarda' ? 'kwarda' : 'panitia'),
            'committee_structure' => $u->committee_structure,
            'committee_division' => $u->committee_division,
            'committee_label' => $u->committeeTypeLabel(),
            'is_active' => (bool) $u->is_active,
            'permissions' => $u->permissions ?? [],
            'permission_labels' => array_values($u->kwardaPermissionLabels()),
        ];

        $allStaff = User::whereIn('role', User::STAFF_ROLES)->orderBy('id')->get();
        $kwardaUsers = $allStaff
            ->filter(fn (User $u) => $u->role === 'kwarda' || ($u->role === 'kwarda_panitia' && $u->committee_type === 'kwarda'))
            ->map($mapStaff)->values()->all();
        $panitiaUsers = $allStaff
            ->filter(fn (User $u) => $u->role === 'panitia' || ($u->role === 'kwarda_panitia' && $u->committee_type !== 'kwarda'))
            ->map($mapStaff)->values()->all();

        $judgeUsers = $this->papanSkorService->daftarJuri();

        $kwarcabAccounts = Kwarcab::with(['users' => fn ($q) => $q->where('role', 'kwarcab')])
            ->orderBy('code')
            ->get()
            ->map(function (Kwarcab $kw) {
                $u = $kw->users->first();

                return [
                    'id' => $kw->id,
                    'code' => $kw->code,
                    'title' => $kw->displayTitle(),
                    'region_type' => $kw->region_type,
                    'contact_person' => $kw->contact_person ?: $kw->displayTitle(),
                    'user' => $u ? [
                        'id' => $u->id,
                        'name' => $u->name,
                        'email' => $u->email,
                        'phone' => $u->phone,
                        'identity_number' => $u->identity_number,
                        'position' => $u->position,
                        'is_active' => (bool) $u->is_active,
                    ] : null,
                ];
            })->values()->all();

        $adminUsers = User::where('role', 'admin_it')
            ->orderBy('id')
            ->get()
            ->map(fn (User $u) => [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'role' => $u->role,
                'phone' => $u->phone,
                'identity_number' => $u->identity_number,
                'position' => $u->position,
                'assigned_post' => $u->assigned_post,
                'is_active' => (bool) $u->is_active,
            ])->values()->all();

        $competitions = Competition::withCount('judgeAssignments')
            ->where('event_id', $event->id)
            ->orderBy('day_number')
            ->orderBy('code')
            ->get(['id', 'code', 'name', 'day_number'])
            ->map(fn (Competition $c) => [
                'id' => $c->id,
                'code' => $c->code,
                'name' => $c->name,
                'day_number' => $c->day_number,
                'judges_count' => (int) $c->judge_assignments_count,
            ])->values()->all();

        $hasCommitteeDivisionCol = Schema::hasColumn('users', 'committee_division');
        $hasDivisionsTable = Schema::hasTable('committee_divisions');

        $divisionMemberCounts = $hasCommitteeDivisionCol
            ? User::whereIn('role', User::STAFF_ROLES)
                ->whereNotNull('committee_division')
                ->selectRaw('committee_division, count(*) as total')
                ->groupBy('committee_division')
                ->pluck('total', 'committee_division')
            : collect();

        $committeeDivisions = $hasDivisionsTable
            ? CommitteeDivision::orderBy('sort_order')
                ->orderBy('name')
                ->get()
                ->map(fn (CommitteeDivision $d) => [
                    'id' => $d->id,
                    'name' => $d->name,
                    'structure_group' => $d->structure_group,
                    'description' => $d->description,
                    'sort_order' => (int) $d->sort_order,
                    'is_active' => (bool) $d->is_active,
                    'members_count' => (int) ($divisionMemberCounts[$d->name] ?? 0),
                ])->values()->all()
            : [];

        return [
            'kwardaUsers' => $kwardaUsers,
            'panitiaUsers' => $panitiaUsers,
            'judgeUsers' => $judgeUsers,
            'kwarcabAccounts' => $kwarcabAccounts,
            'adminUsers' => $adminUsers,
            'competitions' => $competitions,
            'committeeDivisions' => $committeeDivisions,
            'committeeStructures' => User::COMMITTEE_STRUCTURES,
            'divisionsTableReady' => $hasDivisionsTable && $hasCommitteeDivisionCol,
            'stats' => [
                'kwarda_count' => count($kwardaUsers),
                'panitia_count' => count($panitiaUsers),
                'juri_count' => count($judgeUsers),
                'kwarcab_active_count' => collect($kwarcabAccounts)->whereNotNull('user')->count(),
                'admin_count' => count($adminUsers),
                'divisions_count' => count($committeeDivisions),
            ],
        ];
    }

    public function generateTemporaryPassword(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code = '';
        $maxIdx = strlen($alphabet) - 1;
        for ($i = 0; $i < 8; $i++) {
            $code .= $alphabet[random_int(0, $maxIdx)];
        }

        return 'LT4-'.$code;
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array{ok: bool, error?: string, account?: User, credential?: array<string, mixed>, tab?: string}
     */
    public function simpanPengguna(array $validated, bool $mustChangePassword, User $actor): array
    {
        $validPermKeys = array_keys(User::KWARDA_PERMISSIONS);

        if ($validated['role'] === 'kwarcab') {
            if (empty($validated['kwarcab_id'])) {
                return ['ok' => false, 'error' => 'Pilih Kabupaten/Kota (Kwarcab) asal untuk akun kontingen.'];
            }
            $existingKwUser = User::where('role', 'kwarcab')
                ->where('kwarcab_id', (int) $validated['kwarcab_id'])
                ->exists();
            if ($existingKwUser) {
                return ['ok' => false, 'error' => 'Kabupaten/Kota tersebut sudah memiliki akun kontingen. Satu Kabupaten/Kota hanya boleh memiliki 1 akun Putra & Putri.'];
            }
        }

        $targetComp = null;
        if ($validated['role'] === 'juri' && ! empty($validated['competition_id'])) {
            $targetComp = Competition::with('judgeAssignments')->findOrFail($validated['competition_id']);
            if ($targetComp->judgeAssignments->count() >= 5) {
                return ['ok' => false, 'error' => 'Cabang lomba '.$targetComp->code.' sudah penuh (maksimal 5 juri).'];
            }
        }

        $permissions = match ($validated['role']) {
            'admin_it' => $validPermKeys,
            'kwarda', 'panitia', 'kwarda_panitia' => array_values(array_unique($validated['permissions'] ?? [])),
            default => null,
        };

        $defaultUnit = match ($validated['role']) {
            'kwarcab' => Kwarcab::find($validated['kwarcab_id'])?->displayTitle() ?? 'Kontingen Cabang',
            'juri' => 'Dewan Juri Kwarda Aceh',
            'panitia' => 'Panitia Pelaksana LT-IV Aceh',
            default => 'Kwartir Daerah Gerakan Pramuka Aceh',
        };

        $committeeType = $validated['role'] === 'kwarda' ? 'kwarda' : 'panitia';

        $plainPassword = ($validated['password'] ?? null) ?: $this->generateTemporaryPassword();

        $roleLabelFallback = match ($validated['role']) {
            'admin_it' => 'Admin IT',
            'kwarda' => 'Kwarda Aceh',
            'panitia' => 'Panitia LT-IV',
            'juri' => $targetComp ? 'Dewan Juri '.$targetComp->code : 'Dewan Juri',
            'kwarcab' => 'Operator Kwarcab',
            default => $validated['role'],
        };

        $userPayload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($plainPassword),
            'role' => $validated['role'],
            'kwarcab_id' => $validated['role'] === 'kwarcab' ? $validated['kwarcab_id'] : null,
            'phone' => ($validated['phone'] ?? null) ?: null,
            'identity_number' => ($validated['identity_number'] ?? null) ?: null,
            'position' => ($validated['position'] ?? null) ?: $roleLabelFallback,
            'assigned_post' => ($validated['assigned_post'] ?? null) ?: null,
            'unit_name' => ($validated['unit_name'] ?? null) ?: $defaultUnit,
            'committee_type' => $committeeType,
            'is_active' => true,
            'must_change_password' => $mustChangePassword,
            'permissions' => $permissions,
        ];

        if (Schema::hasColumn('users', 'committee_structure')) {
            $userPayload['committee_structure'] = $validated['role'] === 'panitia' ? (($validated['committee_structure'] ?? null) ?: null) : null;
        }
        if (Schema::hasColumn('users', 'committee_division')) {
            $userPayload['committee_division'] = $validated['role'] === 'panitia' ? (($validated['committee_division'] ?? null) ?: null) : null;
        }

        $account = User::create($userPayload);

        if ($targetComp) {
            $nextIndex = ((int) $targetComp->judgeAssignments->max('judge_index')) + 1;
            JudgeAssignment::create([
                'competition_id' => $targetComp->id,
                'user_id' => $account->id,
                'judge_index' => $nextIndex,
                'initial_label' => 'Juri '.$nextIndex,
            ]);
            $targetComp->update(['assigned_judges_count' => $targetComp->judgeAssignments()->count()]);
        }

        $tabRedirect = match ($validated['role']) {
            'juri' => 'juri',
            'kwarcab' => 'kwarcab',
            'admin_it' => 'admin',
            'panitia' => 'panitia',
            default => 'kwarda',
        };

        $this->logAktivitasService->catatLog(
            'admin_buat_pengguna',
            $actor->name.' membuat akun '.$account->roleLabel().': '.$account->name.' ('.$account->email.').',
            'berhasil',
            User::class,
            $account->id,
            actor: $actor
        );

        return [
            'ok' => true,
            'account' => $account,
            'tab' => $tabRedirect,
            'credential' => [
                'name' => $account->name,
                'email' => $account->email,
                'password' => $plainPassword,
                'role_label' => $account->roleLabel(),
                'must_change_password' => $mustChangePassword,
                'login_url' => route('login'),
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array{ok: bool, error?: string, tab?: string}
     */
    public function perbaruiPengguna(User $user, array $validated, bool $hasCompetitionId, bool $isActive, User $actor): array
    {
        if ($user->role === 'juri' && $hasCompetitionId) {
            $currentAssignment = $user->judgeAssignments()->first();
            $newCompId = ($validated['competition_id'] ?? null) ? (int) $validated['competition_id'] : null;

            if ($currentAssignment?->competition_id !== $newCompId) {
                if ($currentAssignment && $currentAssignment->scores()->exists()) {
                    return ['ok' => false, 'error' => 'Juri '.$user->name.' sudah memiliki nilai tersimpan pada cabang lomba saat ini.'];
                }

                if ($newCompId) {
                    $targetComp = Competition::with('judgeAssignments')->findOrFail($newCompId);
                    if ($targetComp->judgeAssignments->count() >= 5) {
                        return ['ok' => false, 'error' => 'Cabang lomba '.$targetComp->code.' sudah penuh (maksimal 5 juri).'];
                    }

                    $oldComp = $currentAssignment?->competition;
                    $currentAssignment?->delete();
                    if ($oldComp) {
                        $oldComp->update(['assigned_judges_count' => $oldComp->judgeAssignments()->count()]);
                    }

                    $nextIndex = ((int) $targetComp->judgeAssignments->max('judge_index')) + 1;
                    JudgeAssignment::create([
                        'competition_id' => $targetComp->id,
                        'user_id' => $user->id,
                        'judge_index' => $nextIndex,
                        'initial_label' => 'Juri '.$nextIndex,
                    ]);
                    $targetComp->update(['assigned_judges_count' => $targetComp->judgeAssignments()->count()]);
                } elseif ($currentAssignment) {
                    $oldComp = $currentAssignment->competition;
                    $currentAssignment->delete();
                    if ($oldComp) {
                        $oldComp->update(['assigned_judges_count' => $oldComp->judgeAssignments()->count()]);
                    }
                }
            }
        }

        $updatePayload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'is_active' => $user->id === $actor->id ? true : $isActive,
        ];

        $hasCommitteeStructure = Schema::hasColumn('users', 'committee_structure');
        $hasCommitteeDivision = Schema::hasColumn('users', 'committee_division');

        foreach (['phone', 'identity_number', 'position', 'assigned_post', 'unit_name', 'committee_structure', 'committee_division'] as $optionalField) {
            if ($optionalField === 'committee_structure' && ! $hasCommitteeStructure) {
                continue;
            }
            if ($optionalField === 'committee_division' && ! $hasCommitteeDivision) {
                continue;
            }
            if (array_key_exists($optionalField, $validated)) {
                $updatePayload[$optionalField] = ($validated[$optionalField] ?? null) ?: null;
            }
        }

        if (! empty($validated['password'])) {
            $updatePayload['password'] = Hash::make($validated['password']);
        }

        $targetRole = $user->role;
        if (User::isStaffRole($user->role) && in_array($validated['role'] ?? null, ['kwarda', 'panitia'], true)) {
            $targetRole = $validated['role'];
            $updatePayload['role'] = $targetRole;
            $updatePayload['committee_type'] = $targetRole;
        }

        if (User::isStaffRole($targetRole)) {
            $updatePayload['permissions'] = array_values(array_unique($validated['permissions'] ?? []));
            $updatePayload['committee_type'] = $targetRole === 'kwarda' ? 'kwarda' : 'panitia';
        }

        $user->update($updatePayload);

        $tabRedirect = match ($user->role) {
            'juri' => 'juri',
            'kwarcab' => 'kwarcab',
            'admin_it' => 'admin',
            'panitia' => 'panitia',
            default => 'kwarda',
        };

        $this->logAktivitasService->catatLog(
            'admin_ubah_pengguna',
            $actor->name.' memperbarui akun & hak akses "'.$user->name.'" ('.$user->roleLabel().').',
            'berhasil',
            User::class,
            $user->id,
            actor: $actor
        );

        return ['ok' => true, 'tab' => $tabRedirect];
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array{ok: bool, error?: string, kwarcab?: Kwarcab, account?: User, credential?: array<string, mixed>}
     */
    public function simpanAkunKwarcab(array $validated, bool $mustChangePassword, User $actor): array
    {
        $exists = User::where('role', 'kwarcab')
            ->where('kwarcab_id', (int) $validated['kwarcab_id'])
            ->exists();
        if ($exists) {
            return ['ok' => false, 'error' => 'Kabupaten/Kota tersebut sudah memiliki akun kontingen. Satu Kabupaten/Kota hanya boleh memiliki 1 akun Putra & Putri.'];
        }

        $plainPassword = ($validated['password'] ?? null) ?: $this->generateTemporaryPassword();
        $kw = Kwarcab::findOrFail($validated['kwarcab_id']);

        $account = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($plainPassword),
            'role' => 'kwarcab',
            'kwarcab_id' => $kw->id,
            'phone' => $validated['phone'] ?? null,
            'position' => 'Sekretaris Kontingen '.$kw->displayTitle(),
            'unit_name' => $kw->displayTitle(),
            'is_active' => true,
            'must_change_password' => $mustChangePassword,
        ]);

        $this->logAktivitasService->catatLog(
            'admin_buat_akun_kwarcab',
            $actor->name.' menerbitkan akun login '.$kw->displayTitle().' ('.$account->email.').',
            'berhasil',
            User::class,
            $account->id,
            actor: $actor
        );

        return [
            'ok' => true,
            'kwarcab' => $kw,
            'account' => $account,
            'credential' => [
                'name' => $account->name,
                'email' => $account->email,
                'password' => $plainPassword,
                'role_label' => $kw->displayTitle(),
                'must_change_password' => $mustChangePassword,
                'login_url' => route('login'),
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function simpanBidang(array $validated, User $actor): CommitteeDivision
    {
        $division = CommitteeDivision::create([
            'name' => $validated['name'],
            'structure_group' => $validated['structure_group'] ?: 'Bidang Operasional',
            'description' => ($validated['description'] ?? null) ?: null,
            'sort_order' => (int) ($validated['sort_order'] ?? ((int) CommitteeDivision::max('sort_order') + 1)),
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        $this->logAktivitasService->catatLog(
            'admin_tambah_bidang',
            $actor->name.' menambah bidang kepanitiaan: '.$division->name.'.',
            'berhasil',
            CommitteeDivision::class,
            $division->id,
            actor: $actor
        );

        return $division;
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function perbaruiBidang(CommitteeDivision $division, array $validated, User $actor): CommitteeDivision
    {
        $oldName = $division->name;
        $division->update([
            'name' => $validated['name'],
            'structure_group' => $validated['structure_group'] ?: 'Bidang Operasional',
            'description' => ($validated['description'] ?? null) ?: null,
            'sort_order' => (int) ($validated['sort_order'] ?? $division->sort_order),
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        if ($oldName !== $division->name && Schema::hasColumn('users', 'committee_division')) {
            User::where('committee_division', $oldName)->update(['committee_division' => $division->name]);
        }

        $this->logAktivitasService->catatLog(
            'admin_ubah_bidang',
            $actor->name.' memperbarui bidang kepanitiaan: '.$division->name.'.',
            'berhasil',
            CommitteeDivision::class,
            $division->id,
            actor: $actor
        );

        return $division;
    }

    public function hapusBidang(CommitteeDivision $division, User $actor): void
    {
        $name = $division->name;
        if (Schema::hasColumn('users', 'committee_division')) {
            User::where('committee_division', $name)->update(['committee_division' => null]);
        }
        $division->delete();

        $this->logAktivitasService->catatLog(
            'admin_hapus_bidang',
            $actor->name.' menghapus bidang kepanitiaan: '.$name.'.',
            'berhasil',
            CommitteeDivision::class,
            $division->id,
            actor: $actor
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function resetSandiPengguna(User $user, User $actor): array
    {
        $plainPassword = $this->generateTemporaryPassword();
        $user->update([
            'password' => Hash::make($plainPassword),
            'must_change_password' => true,
        ]);

        $this->logAktivitasService->catatLog(
            'admin_reset_password',
            $actor->name.' mereset kata sandi akun '.$user->name.' ('.$user->email.').',
            'berhasil',
            User::class,
            $user->id,
            actor: $actor
        );

        return [
            'name' => $user->name,
            'email' => $user->email,
            'password' => $plainPassword,
            'role_label' => $user->roleLabel(),
            'must_change_password' => true,
            'login_url' => route('login'),
        ];
    }

    public function ubahStatusAktif(User $user, User $actor): bool
    {
        $newState = ! (bool) $user->is_active;
        $user->update(['is_active' => $newState]);

        $this->logAktivitasService->catatLog(
            'admin_toggle_akun',
            $actor->name.($newState ? ' mengaktifkan kembali ' : ' menonaktifkan ').'akun '.$user->name.'.',
            'berhasil',
            User::class,
            $user->id,
            actor: $actor
        );

        return $newState;
    }

    /**
     * @return array{ok: bool, error?: string, name?: string}
     */
    public function hapusPengguna(User $user, User $actor): array
    {
        if ($user->id === $actor->id) {
            return ['ok' => false, 'error' => 'Anda tidak dapat mengarsipkan akun yang sedang digunakan.'];
        }

        if ($user->role === 'juri') {
            if ($user->judgeAssignments()->whereHas('scores')->exists()) {
                return ['ok' => false, 'error' => 'Akun juri '.$user->name.' sudah memiliki nilai tersimpan sehingga hanya boleh dinonaktifkan.'];
            }
            $compIds = $user->judgeAssignments()->pluck('competition_id')->all();
            $user->judgeAssignments()->delete();
            foreach ($compIds as $cid) {
                $comp = Competition::find($cid);
                $comp?->update(['assigned_judges_count' => $comp->judgeAssignments()->count()]);
            }
        }

        $name = $user->name;
        $user->update(['is_active' => false]);
        $user->delete();

        $this->logAktivitasService->catatLog(
            'admin_arsip_pengguna',
            $actor->name.' mengarsipkan akun pengguna (soft delete): '.$name.'.',
            'berhasil',
            User::class,
            $user->id,
            actor: $actor
        );

        return ['ok' => true, 'name' => $name];
    }
}
