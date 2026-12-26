@if (auth()->check() && auth()->user()->role === 'admin_it' && session('role_admin_it'))
    @php
        $roleNames = [
            'kwarda' => 'Kwarda Aceh',
            'panitia' => 'Panitia LT-IV',
            'kwarda_panitia' => 'Kwarda & Panitia',
            'kwarcab' => 'Operator Kwarcab',
            'juri' => 'Dewan Juri',
        ];
        $activeRoleName = $roleNames[session('role_admin_it')] ?? strtoupper(session('role_admin_it'));
    @endphp
    <div class="relative z-50 flex flex-wrap items-center justify-between gap-3 border-b border-amber-200 bg-amber-50 px-6 py-3 text-sm text-amber-900">
        <p>
            <span class="font-bold">Akses Admin IT</span>
            · {{ $activeRoleName }}
            <span class="ml-2 text-xs">Perubahan tersimpan pada data asli.</span>
        </p>
        <form method="POST" action="{{ route('dashboard.switch-role') }}">
            @csrf
            <input type="hidden" name="role" value="reset">
            <button type="submit" class="rounded-lg border border-amber-300 bg-white px-4 py-2 text-xs font-extrabold text-amber-900 transition hover:bg-amber-100">
                Kembali ke Admin IT
            </button>
        </form>
    </div>
@endif
