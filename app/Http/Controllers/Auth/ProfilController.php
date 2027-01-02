<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CommitteeDivision;
use App\Models\User;
use App\Services\Notifikasi\LogAktivitasService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function __construct(private readonly LogAktivitasService $notifikasiService) {}

    public function edit()
    {
        $user = Auth::user()->load(['kwarcab', 'judgeAssignments.competition']);
        $role = $user->effectiveRole();

        $viewName = match ($role) {
            'admin_it' => 'admin-it.profil',
            'kwarcab' => 'kwarcab.profil',
            'juri' => 'juri.profil',
            'panitia' => 'panitia.profil',
            'kwarda', 'kwarda_panitia' => 'kwarda.profil',
            default => 'kwarda.profil',
        };

        $judgeAssignments = $role === 'juri' ? $user->judgeAssignments : collect();
        $committeeDivisions = CommitteeDivision::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();

        return view($viewName, [
            'user' => $user,
            'role' => $role,
            'kwarcab' => $role === 'kwarcab' ? $user->kwarcab : null,
            'judgeAssignment' => $judgeAssignments->first(),
            'judgeAssignments' => $judgeAssignments,
            'committeeDivisions' => $committeeDivisions,
            'committeeStructures' => User::COMMITTEE_STRUCTURES,
        ]);
    }

    public function perbarui(Request $request)
    {
        $user = Auth::user()->load('kwarcab');

        $isKwarcab = $user->effectiveRole() === 'kwarcab' && $user->kwarcab !== null;
        $kwarcabRules = [
            'contact_person' => ['nullable', 'string', 'max:120'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'chairperson_name' => ['nullable', 'string', 'max:120'],
            'secretary_name' => ['nullable', 'string', 'max:120'],
            'secretariat_address' => ['nullable', 'string', 'max:500'],
            'office_email' => ['nullable', 'email', 'max:150'],
            'contingent_leader_name' => ['nullable', 'string', 'max:120'],
            'contingent_leader_nta' => ['nullable', 'string', 'max:60'],
            'contingent_leader_phone' => ['nullable', 'string', 'max:30'],
            'contingent_staff_name' => ['nullable', 'string', 'max:120'],
            'contingent_staff_phone' => ['nullable', 'string', 'max:30'],
            'contingent_notes' => ['nullable', 'string', 'max:600'],
        ];
        $kwarcabFields = array_keys($kwarcabRules);

        if ($isKwarcab && $request->input('section') === 'kwarcab') {
            $validated = $request->validate($kwarcabRules);
            $kwarcabUpdates = [];
            foreach ($kwarcabFields as $field) {
                if (array_key_exists($field, $validated)) {
                    $kwarcabUpdates[$field] = ($validated[$field] ?? null) ?: null;
                }
            }
            if (! empty($kwarcabUpdates)) {
                $user->kwarcab->update($kwarcabUpdates);
            }

            $this->notifikasiService->catatLog(
                'update_profil',
                $user->name.' memperbarui informasi resmi Kwarcab.',
                'berhasil',
                User::class,
                $user->id
            );

            return redirect()
                ->route('profile.edit')
                ->with('success', 'Informasi Kwarcab berhasil diperbarui.');
        }

        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'gender' => ['nullable', Rule::in(['L', 'P'])],
            'shirt_size' => ['nullable', Rule::in(['S', 'M', 'L', 'XL', 'XXL', 'XXXL'])],
            'address' => ['nullable', 'string', 'max:300'],
            'identity_number' => ['nullable', 'string', 'max:50'],
            'position' => ['nullable', 'string', 'max:100'],
            'unit_name' => ['nullable', 'string', 'max:120'],
            'committee_structure' => ['nullable', 'string', 'max:100'],
            'committee_division' => ['nullable', 'string', 'max:120'],
        ];

        if ($isKwarcab) {
            $rules = array_merge($rules, $kwarcabRules);
        }

        $validated = $request->validate($rules);

        $userPayload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => ($validated['phone'] ?? null) ?: null,
            'identity_number' => ($validated['identity_number'] ?? null) ?: null,
            'position' => ($validated['position'] ?? null) ?: null,
            'unit_name' => ($validated['unit_name'] ?? null) ?: null,
        ];

        foreach (['gender', 'shirt_size', 'address', 'committee_structure', 'committee_division'] as $extraField) {
            if (array_key_exists($extraField, $validated)) {
                $userPayload[$extraField] = ($validated[$extraField] ?? null) ?: null;
            }
        }

        $user->update($userPayload);

        if ($isKwarcab) {
            $kwarcabUpdates = [];
            foreach ($kwarcabFields as $field) {
                if (array_key_exists($field, $validated)) {
                    $kwarcabUpdates[$field] = ($validated[$field] ?? null) ?: null;
                }
            }
            if (! empty($kwarcabUpdates)) {
                $user->kwarcab->update($kwarcabUpdates);
            }
        }

        $this->notifikasiService->catatLog(
            'update_profil',
            $user->name.' memperbarui profil akun'.($isKwarcab && ! empty($kwarcabUpdates) ? ' dan identitas resmi Kwarcab.' : '.'),
            'berhasil',
            User::class,
            $user->id
        );

        return redirect()
            ->route('profile.edit')
            ->with('success', $isKwarcab && ! empty($kwarcabUpdates) ? 'Profil akun dan identitas Kwarcab berhasil diperbarui.' : 'Profil akun berhasil diperbarui.');
    }

    public function perbaruiSandi(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ], [
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.different' => 'Kata sandi baru tidak boleh sama dengan kata sandi lama.',
        ]);

        $weak = ['password', '12345678', 'lt4aceh123'];
        if (in_array(strtolower(trim($validated['password'])), $weak, true)) {
            return back()->withErrors([
                'password' => 'Kata sandi terlalu umum. Gunakan kombinasi huruf, angka, atau simbol yang unik.',
            ]);
        }

        $user->update([
            'password' => $validated['password'],
            'must_change_password' => false,
            'password_changed_at' => now(),
        ]);

        $request->session()->regenerate();

        $this->notifikasiService->catatLog(
            'ubah_password',
            $user->name.' mengganti kata sandi akun.',
            'berhasil',
            User::class,
            $user->id
        );

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Kata sandi akun berhasil diperbarui.');
    }
}
