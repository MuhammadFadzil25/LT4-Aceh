<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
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

        return view('profil.edit', [
            'user' => $user,
            'role' => $role,
            'kwarcab' => $role === 'kwarcab' ? $user->kwarcab : null,
            'judgeAssignment' => $role === 'juri' ? $user->judgeAssignments->first() : null,
        ]);
    }

    public function perbarui(Request $request)
    {
        $user = Auth::user()->load('kwarcab');

        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'identity_number' => ['nullable', 'string', 'max:50'],
            'position' => ['nullable', 'string', 'max:100'],
            'unit_name' => ['nullable', 'string', 'max:120'],
        ];

        $isKwarcab = $user->effectiveRole() === 'kwarcab' && $user->kwarcab !== null;
        if ($isKwarcab) {
            $rules = array_merge($rules, [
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
            ]);
        }

        $validated = $request->validate($rules);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => ($validated['phone'] ?? null) ?: null,
            'identity_number' => ($validated['identity_number'] ?? null) ?: null,
            'position' => ($validated['position'] ?? null) ?: null,
            'unit_name' => ($validated['unit_name'] ?? null) ?: null,
        ]);

        if ($isKwarcab) {
            $kwarcabUpdates = [];
            foreach ([
                'contact_person',
                'contact_phone',
                'chairperson_name',
                'secretary_name',
                'secretariat_address',
                'office_email',
                'contingent_leader_name',
                'contingent_leader_nta',
                'contingent_leader_phone',
                'contingent_staff_name',
                'contingent_staff_phone',
                'contingent_notes',
            ] as $field) {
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
            $user->name.' memperbarui profil akun'.($isKwarcab ? ' dan identitas resmi Kwarcab.' : '.'),
            'berhasil',
            User::class,
            $user->id
        );

        return redirect()
            ->route('profile.edit')
            ->with('success', $isKwarcab ? 'Profil akun dan identitas Kwarcab berhasil diperbarui.' : 'Profil akun berhasil diperbarui.');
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
