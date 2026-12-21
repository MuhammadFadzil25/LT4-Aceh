@extends('layouts.dashboard')

@section('title', 'Profil')
@section('page-heading', 'Profil')

@section('content')
@php
    $effectiveRole = $role ?? $user->effectiveRole();
    $roleLabel = $user->roleLabel($effectiveRole);
    $initials = collect(explode(' ', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
    $forcePasswordFirst = (bool) $user->must_change_password;
    $activePermissions = $effectiveRole === 'kwarda_panitia' ? array_values($user->kwardaPermissionLabels()) : [];
@endphp

<div x-data="{ showCurrent: false, showNew: false, showConfirm: false }" class="space-y-6">

    @if ($forcePasswordFirst)
        <div role="alert" class="flex items-start gap-3 rounded-[22px] border border-red-200 bg-red-50 px-5 py-4 text-xs text-red-800 shadow-xs">
            <i data-lucide="shield-alert" class="mt-0.5 h-5 w-5 shrink-0 text-[#C81E1E]"></i>
            <div>
                <p class="font-extrabold">Wajib Ganti Kata Sandi Sementara</p>
                <p class="mt-0.5 font-medium">Demi keamanan akun produksi, silakan ganti kata sandi sementara Anda (minimal 8 karakter &amp; bukan kata sandi bawaan) sebelum mengakses menu dashboard lain.</p>
            </div>
        </div>
    @endif

    {{-- HERO RINGKAS PROFIL --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] px-5 py-5 text-white shadow-[0_18px_45px_-26px_rgba(36,19,10,0.4)] sm:px-7 sm:py-6">
        <div class="flex flex-col justify-between gap-4 border-b border-white/10 pb-4 lg:flex-row lg:items-center">
            <div class="flex items-center gap-4">
                <div class="flex h-15 w-15 shrink-0 items-center justify-center rounded-2xl border border-white/20 bg-[#F59E0B] text-xl font-black text-[#24130A] shadow-md">
                    {{ $initials }}
                </div>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex rounded-full bg-white/15 px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#FCD34D]">
                            {{ $roleLabel }}
                        </span>
                        @if ($effectiveRole === 'kwarda_panitia')
                            <span class="inline-flex rounded-full bg-[#F59E0B]/20 px-2.5 py-0.5 text-[10px] font-bold text-[#FCD34D]">
                                {{ $user->committeeTypeLabel() }}
                            </span>
                        @elseif ($effectiveRole === 'kwarcab' && $kwarcab)
                            <span class="inline-flex rounded-full bg-[#F59E0B]/20 px-2.5 py-0.5 text-[10px] font-bold text-[#FCD34D]">
                                Kode {{ $kwarcab->code }}
                            </span>
                        @elseif ($effectiveRole === 'juri' && $judgeAssignment?->competition)
                            <span class="inline-flex rounded-full bg-[#F59E0B]/20 px-2.5 py-0.5 text-[10px] font-bold text-[#FCD34D]">
                                {{ $judgeAssignment->competition->code }} · {{ $judgeAssignment->initial_label }}
                            </span>
                        @endif
                    </div>
                    <h2 class="mt-1.5 truncate font-[Nunito] text-2xl font-black text-white">
                        {{ $user->name }}
                    </h2>
                    <p class="mt-0.5 truncate text-xs font-medium text-amber-100/80">
                        {{ $user->position ?: 'Pengelola LT-IV Aceh' }} · {{ $user->unit_name ?: 'Kwartir Daerah Aceh' }}
                    </p>
                </div>
            </div>

            @if (! $forcePasswordFirst)
                <a href="{{ route($user->dashboardRouteName()) }}" class="inline-flex h-10 w-fit shrink-0 items-center justify-center rounded-xl bg-[#F59E0B] px-4 text-xs font-bold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                    Masuk ke Dashboard
                </a>
            @endif
        </div>

        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div class="rounded-2xl border border-white/12 bg-black/20 px-4 py-2.5">
                <p class="text-[10px] font-bold uppercase tracking-wider text-amber-100/70">Email Login</p>
                <p class="mt-0.5 truncate text-xs font-bold text-white">{{ $user->email }}</p>
            </div>
            <div class="rounded-2xl border border-white/12 bg-black/20 px-4 py-2.5">
                <p class="text-[10px] font-bold uppercase tracking-wider text-amber-100/70">NTA / Identitas</p>
                <p class="mt-0.5 truncate text-xs font-bold text-[#FCD34D]">{{ $user->identity_number ?: 'Belum diisi' }}</p>
            </div>
            <div class="rounded-2xl border border-white/12 bg-black/20 px-4 py-2.5">
                <p class="text-[10px] font-bold uppercase tracking-wider text-amber-100/70">Telepon / WhatsApp</p>
                <p class="mt-0.5 truncate text-xs font-bold text-white">{{ $user->phone ?: 'Belum diisi' }}</p>
            </div>
        </div>
    </section>

    @if ($effectiveRole === 'kwarda_panitia')
        <section class="rounded-[22px] border border-black/[0.08] bg-white px-6 py-4 shadow-xs">
            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                <div>
                    <p class="text-xs font-extrabold text-[#4A2C1D]">Hak Akses Modul Aktif</p>
                    <p class="text-[11px] text-slate-500">Izin operasional ini ditetapkan oleh Admin IT sesuai surat tugas Anda.</p>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    @forelse ($activePermissions as $permLabel)
                        <span class="rounded-full bg-[#FAF8F5] px-2.5 py-1 text-[11px] font-bold text-[#4A2C1D] ring-1 ring-black/[0.08]">{{ $permLabel }}</span>
                    @empty
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-500">Hanya Lihat Data</span>
                    @endforelse
                </div>
            </div>
        </section>
    @endif

    @if ($forcePasswordFirst)
        {{-- TAMPILKAN KARTU SANDI PALING ATAS JIKA WAJIB GANTI SANDI --}}
        <section class="overflow-hidden rounded-[26px] border border-red-200 bg-white shadow-xs">
            <div class="h-1 w-full bg-gradient-to-r from-[#C81E1E] via-[#F59E0B] to-[#C81E1E]"></div>
            <div class="border-b border-red-100 bg-red-50/70 px-6 py-4">
                <h3 class="text-base font-extrabold text-[#991B1B]">Keamanan &amp; Ubah Kata Sandi</h3>
                <p class="text-xs text-red-700">Minimal 8 karakter dan bukan kata sandi bawaan atau kata umum.</p>
            </div>

            <form
                method="POST"
                action="{{ route('profile.password') }}"
                @submit.prevent="lt4ConfirmSubmit($event, { title: 'Ubah Kata Sandi?', text: 'Pastikan Anda mengingat kata sandi baru untuk masuk kembali.' })"
                class="space-y-4 p-6 text-xs"
            >
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div>
                        <label for="current_password_top" class="block font-bold text-slate-700">Kata Sandi Saat Ini</label>
                        <div class="relative mt-1.5">
                            <input id="current_password_top" name="current_password" :type="showCurrent ? 'text' : 'password'" required autocomplete="current-password" class="h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] pl-3.5 pr-10 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                            <button type="button" @click="showCurrent = !showCurrent" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-[#4A2C1D]" aria-label="Tampilkan sandi">
                                <i data-lucide="eye" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label for="password_top" class="block font-bold text-slate-700">Kata Sandi Baru</label>
                        <div class="relative mt-1.5">
                            <input id="password_top" name="password" :type="showNew ? 'text' : 'password'" required minlength="8" autocomplete="new-password" class="h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] pl-3.5 pr-10 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                            <button type="button" @click="showNew = !showNew" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-[#4A2C1D]" aria-label="Tampilkan sandi baru">
                                <i data-lucide="eye" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label for="password_confirmation_top" class="block font-bold text-slate-700">Ulangi Kata Sandi Baru</label>
                        <div class="relative mt-1.5">
                            <input id="password_confirmation_top" name="password_confirmation" :type="showConfirm ? 'text' : 'password'" required minlength="8" autocomplete="new-password" class="h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] pl-3.5 pr-10 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                            <button type="button" @click="showConfirm = !showConfirm" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-[#4A2C1D]" aria-label="Tampilkan konfirmasi sandi">
                                <i data-lucide="eye" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end border-t border-black/[0.06] pt-4">
                    <button type="submit" class="inline-flex h-10 items-center gap-2 rounded-xl bg-[#4A2C1D] px-6 text-xs font-bold text-[#FCD34D] transition hover:bg-[#3B2114]">
                        <i data-lucide="key-round" class="h-4 w-4"></i>
                        <span>Perbarui Kata Sandi</span>
                    </button>
                </div>
            </form>
        </section>
    @endif

    {{-- KARTU 1: INFORMASI PROFIL (+ IDENTITAS RESMI KWARCAB FORMAT JAMBORE DALAM SATU HALAMAN) --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
        <div class="border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4">
            <h3 class="text-base font-extrabold text-[#4A2C1D]">Informasi Profil</h3>
            <p class="text-xs text-slate-500">
                {{ $kwarcab ? 'Kelola akun login sekaligus identitas resmi kontingen Kwarcab format Jambore / LT-IV dalam satu halaman.' : 'Perbarui nama, email login, NTA, kontak WhatsApp, serta unit tugas Anda.' }}
            </p>
        </div>

        <form
            method="POST"
            action="{{ route('profile.update') }}"
            @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Profil?', text: 'Perubahan informasi akun akan langsung diterapkan.' })"
            class="space-y-6 p-6 text-xs"
        >
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label for="name" class="block font-bold text-slate-700">Nama Lengkap</label>
                    <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3.5 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                </div>
                <div>
                    <label for="email" class="block font-bold text-slate-700">Email Login</label>
                    <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3.5 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                </div>
                <div>
                    <label for="identity_number" class="block font-bold text-slate-700">Nomor Tanda Anggota (NTA) / NIP</label>
                    <input id="identity_number" name="identity_number" type="text" value="{{ old('identity_number', $user->identity_number) }}" placeholder="mis. NTA-0100-KW-002" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3.5 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                </div>
                <div>
                    <label for="phone" class="block font-bold text-slate-700">No. HP / WhatsApp</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" placeholder="0812-xxxx-xxxx" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3.5 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                </div>
                <div>
                    <label for="position" class="block font-bold text-slate-700">Jabatan / Peran</label>
                    <input id="position" name="position" type="text" value="{{ old('position', $user->position) }}" placeholder="mis. Operator Kwarcab" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3.5 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                </div>
                <div>
                    <label for="unit_name" class="block font-bold text-slate-700">Kwartir / Instansi</label>
                    <input id="unit_name" name="unit_name" type="text" value="{{ old('unit_name', $user->unit_name) }}" placeholder="Kwartir Daerah Gerakan Pramuka Aceh" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3.5 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                </div>
            </div>

            @if ($kwarcab)
                <div class="space-y-4 border-t border-black/[0.08] pt-6">
                    <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                        <div>
                            <h4 class="text-sm font-extrabold text-[#4A2C1D]">Identitas Resmi Kontingen Kwarcab (Format Jambore / LT-IV)</h4>
                            <p class="text-[11px] text-slate-500">Data ini digunakan untuk mandat kontingen, surat menyurat Kwarda, dan koordinasi darurat di Seulawah Scout Camp.</p>
                        </div>
                        <span class="inline-flex w-fit items-center rounded-full bg-[#FAF8F5] px-3 py-1 text-[11px] font-bold text-[#4A2C1D] ring-1 ring-black/[0.08]">
                            {{ $kwarcab->code }} · {{ $kwarcab->displayTitle() }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label for="chairperson_name" class="block font-bold text-slate-700">Ketua Kwarcab (Ka Kwarcab)</label>
                            <input id="chairperson_name" name="chairperson_name" type="text" value="{{ old('chairperson_name', $kwarcab->chairperson_name) }}" placeholder="Nama lengkap & gelar Ketua Kwarcab" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3.5 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="secretary_name" class="block font-bold text-slate-700">Sekretaris Kwarcab</label>
                            <input id="secretary_name" name="secretary_name" type="text" value="{{ old('secretary_name', $kwarcab->secretary_name) }}" placeholder="Nama lengkap Sekretaris Kwarcab" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3.5 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="office_email" class="block font-bold text-slate-700">Email Resmi Sekretariat Kwarcab</label>
                            <input id="office_email" name="office_email" type="email" value="{{ old('office_email', $kwarcab->office_email) }}" placeholder="sekretariat@kwarcab.or.id" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3.5 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="secretariat_address" class="block font-bold text-slate-700">Alamat Sekretariat Kwarcab</label>
                            <input id="secretariat_address" name="secretariat_address" type="text" value="{{ old('secretariat_address', $kwarcab->secretariat_address) }}" placeholder="Jalan, Kecamatan, Kabupaten/Kota" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3.5 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 rounded-2xl border border-[#E7DDD3] bg-[#FCFBF9] p-4 md:grid-cols-3">
                        <div>
                            <label for="contingent_leader_name" class="block font-bold text-slate-700">Pimpinan Kontingen (Pinkoncab)</label>
                            <input id="contingent_leader_name" name="contingent_leader_name" type="text" value="{{ old('contingent_leader_name', $kwarcab->contingent_leader_name) }}" placeholder="Nama lengkap Pinkoncab" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-white px-3.5 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:outline-none">
                        </div>
                        <div>
                            <label for="contingent_leader_nta" class="block font-bold text-slate-700">NTA Pinkoncab</label>
                            <input id="contingent_leader_nta" name="contingent_leader_nta" type="text" value="{{ old('contingent_leader_nta', $kwarcab->contingent_leader_nta) }}" placeholder="mis. 0101.00.001" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-white px-3.5 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:outline-none">
                        </div>
                        <div>
                            <label for="contingent_leader_phone" class="block font-bold text-slate-700">No. WhatsApp Pinkoncab</label>
                            <input id="contingent_leader_phone" name="contingent_leader_phone" type="text" value="{{ old('contingent_leader_phone', $kwarcab->contingent_leader_phone) }}" placeholder="0812-xxxx-xxxx" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-white px-3.5 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label for="contact_person" class="block font-bold text-slate-700">Narahubung Resmi Kwarcab</label>
                            <input id="contact_person" name="contact_person" type="text" value="{{ old('contact_person', $kwarcab->contact_person) }}" placeholder="Nama penanggung jawab utama" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3.5 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="contact_phone" class="block font-bold text-slate-700">No. WhatsApp Narahubung</label>
                            <input id="contact_phone" name="contact_phone" type="text" value="{{ old('contact_phone', $kwarcab->contact_phone) }}" placeholder="0812-xxxx-xxxx" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3.5 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="contingent_staff_name" class="block font-bold text-slate-700">Staf / Operator Kontingen</label>
                            <input id="contingent_staff_name" name="contingent_staff_name" type="text" value="{{ old('contingent_staff_name', $kwarcab->contingent_staff_name) }}" placeholder="Nama operator / staf pendukung" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3.5 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="contingent_staff_phone" class="block font-bold text-slate-700">No. WhatsApp Staf / Operator</label>
                            <input id="contingent_staff_phone" name="contingent_staff_phone" type="text" value="{{ old('contingent_staff_phone', $kwarcab->contingent_staff_phone) }}" placeholder="0812-xxxx-xxxx" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3.5 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label for="contingent_notes" class="block font-bold text-slate-700">Catatan &amp; Kontak Darurat Kontingen</label>
                            <textarea id="contingent_notes" name="contingent_notes" rows="2" placeholder="Informasi tambahan keberangkatan, kebutuhan khusus, atau kontak darurat..." class="mt-1.5 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3.5 py-2.5 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">{{ old('contingent_notes', $kwarcab->contingent_notes) }}</textarea>
                        </div>
                    </div>
                </div>
            @endif

            <div class="flex justify-end border-t border-black/[0.06] pt-4">
                <button type="submit" class="inline-flex h-10 items-center gap-2 rounded-xl bg-[#4A2C1D] px-6 text-xs font-bold text-white transition hover:bg-[#3B2114]">
                    <i data-lucide="save" class="h-4 w-4 text-[#FCD34D]"></i>
                    <span>Simpan Profil</span>
                </button>
            </div>
        </form>
    </section>

    @if (! $forcePasswordFirst)
        {{-- KARTU 2: KEAMANAN & UBAH KATA SANDI (TERLIHAT LANGSUNG DI HALAMAN YANG SAMA) --}}
        <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
            <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
            <div class="border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4">
                <h3 class="text-base font-extrabold text-[#4A2C1D]">Keamanan Kata Sandi</h3>
                <p class="text-xs text-slate-500">Gunakan kata sandi minimal 8 karakter, bukan kata sandi bawaan, dan simpan di tempat aman.</p>
            </div>

            <form
                method="POST"
                action="{{ route('profile.password') }}"
                @submit.prevent="lt4ConfirmSubmit($event, { title: 'Ubah Kata Sandi?', text: 'Pastikan Anda mengingat kata sandi baru untuk masuk kembali.' })"
                class="space-y-4 p-6 text-xs"
            >
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div>
                        <label for="current_password" class="block font-bold text-slate-700">Kata Sandi Saat Ini</label>
                        <div class="relative mt-1.5">
                            <input id="current_password" name="current_password" :type="showCurrent ? 'text' : 'password'" required autocomplete="current-password" class="h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] pl-3.5 pr-10 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                            <button type="button" @click="showCurrent = !showCurrent" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-[#4A2C1D]" aria-label="Tampilkan sandi">
                                <i data-lucide="eye" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label for="password" class="block font-bold text-slate-700">Kata Sandi Baru</label>
                        <div class="relative mt-1.5">
                            <input id="password" name="password" :type="showNew ? 'text' : 'password'" required minlength="8" autocomplete="new-password" class="h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] pl-3.5 pr-10 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                            <button type="button" @click="showNew = !showNew" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-[#4A2C1D]" aria-label="Tampilkan sandi baru">
                                <i data-lucide="eye" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label for="password_confirmation" class="block font-bold text-slate-700">Ulangi Kata Sandi Baru</label>
                        <div class="relative mt-1.5">
                            <input id="password_confirmation" name="password_confirmation" :type="showConfirm ? 'text' : 'password'" required minlength="8" autocomplete="new-password" class="h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] pl-3.5 pr-10 text-sm font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                            <button type="button" @click="showConfirm = !showConfirm" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-[#4A2C1D]" aria-label="Tampilkan konfirmasi sandi">
                                <i data-lucide="eye" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end border-t border-black/[0.06] pt-4">
                    <button type="submit" class="inline-flex h-10 items-center gap-2 rounded-xl bg-[#4A2C1D] px-6 text-xs font-bold text-white transition hover:bg-[#3B2114]">
                        <i data-lucide="key-round" class="h-4 w-4 text-[#FCD34D]"></i>
                        <span>Perbarui Kata Sandi</span>
                    </button>
                </div>
            </form>
        </section>
    @endif
</div>
@endsection
