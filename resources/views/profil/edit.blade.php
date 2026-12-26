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
    $activePermissions = in_array($effectiveRole, ['kwarda', 'panitia', 'kwarda_panitia'], true) ? array_values($user->kwardaPermissionLabels()) : [];
@endphp

<div x-data="{ showCurrent: false, showNew: false, showConfirm: false }" class="space-y-6">

    @if ($forcePasswordFirst)
        <div role="alert" class="flex items-start gap-3 rounded-[22px] border border-red-200 bg-red-50 px-5 py-4 text-xs text-red-800 shadow-xs">
            <i data-lucide="shield-alert" class="mt-0.5 h-5 w-5 shrink-0 text-[#B51F20]"></i>
            <div>
                <p class="font-semibold">Wajib Ganti Kata Sandi Sementara</p>
                <p class="mt-0.5 font-normal">Demi keamanan akun, silakan ganti kata sandi sementara Anda (minimal 8 karakter dan bukan kata sandi bawaan) sebelum membuka menu dashboard lain.</p>
            </div>
        </div>
    @endif

    {{-- HEADER PROFIL --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_45px_-26px_rgba(36,19,10,0.4)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="flex flex-col justify-between gap-5 px-6 py-6 sm:flex-row sm:items-center sm:px-7">
            <div class="flex min-w-0 items-center gap-4">
                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-[#FDE68A]/40 bg-[#F59E0B] font-display text-2xl font-bold text-[#24130A] shadow-md">
                    {{ $initials }}
                </div>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex rounded-full bg-white/15 px-3 py-0.5 text-[11px] font-semibold text-[#FCD34D]">
                            {{ $roleLabel }}
                        </span>
                        @if ($effectiveRole === 'kwarcab' && $kwarcab)
                            <span class="inline-flex rounded-full bg-[#F59E0B]/20 px-2.5 py-0.5 text-[11px] font-semibold text-[#FCD34D]">
                                {{ $kwarcab->code }}
                            </span>
                        @elseif ($effectiveRole === 'juri' && $judgeAssignment?->competition)
                            <span class="inline-flex rounded-full bg-[#F59E0B]/20 px-2.5 py-0.5 text-[11px] font-semibold text-[#FCD34D]">
                                {{ $judgeAssignment->competition->code }} · {{ $judgeAssignment->initial_label }}
                            </span>
                        @endif
                    </div>
                    <h2 class="mt-1.5 truncate font-display text-2xl font-bold tracking-tight text-white">
                        {{ $user->name }}
                    </h2>
                    <p class="mt-0.5 truncate text-xs font-medium text-amber-100/85">
                        {{ $user->email }}
                    </p>
                </div>
            </div>

            @if (! $forcePasswordFirst)
                <a href="{{ route($user->dashboardRouteName()) }}" class="inline-flex h-10 w-fit shrink-0 items-center justify-center rounded-xl bg-[#F59E0B] px-5 text-xs font-semibold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                    Kembali ke Dashboard
                </a>
            @endif
        </div>
    </section>

    {{-- LAYOUT 2 KOLOM PROFESIONAL --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

        {{-- KOLOM KIRI: RINGKASAN AKUN --}}
        <aside class="space-y-6 lg:col-span-4">
            <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
                <div class="border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4">
                    <h3 class="font-display text-sm font-bold text-[#3B2114]">Ringkasan Akun</h3>
                </div>
                <dl class="divide-y divide-[#F3ECE4] px-5 text-xs">
                    <div class="py-3.5">
                        <dt class="text-[11px] font-medium text-slate-500">Peran</dt>
                        <dd class="mt-0.5 font-semibold text-[#2E1A0F]">{{ $roleLabel }}</dd>
                    </div>
                    <div class="py-3.5">
                        <dt class="text-[11px] font-medium text-slate-500">Email Login</dt>
                        <dd class="mt-0.5 break-all font-semibold text-[#2E1A0F]">{{ $user->email }}</dd>
                    </div>
                    <div class="py-3.5">
                        <dt class="text-[11px] font-medium text-slate-500">NTA / NIP</dt>
                        <dd class="mt-0.5 font-semibold text-[#2E1A0F]">{{ $user->identity_number ?: 'Belum diisi' }}</dd>
                    </div>
                    <div class="py-3.5">
                        <dt class="text-[11px] font-medium text-slate-500">No. HP / WhatsApp</dt>
                        <dd class="mt-0.5 font-semibold text-[#2E1A0F]">{{ $user->phone ?: 'Belum diisi' }}</dd>
                    </div>
                    <div class="py-3.5">
                        <dt class="text-[11px] font-medium text-slate-500">Jabatan</dt>
                        <dd class="mt-0.5 font-semibold text-[#2E1A0F]">{{ $user->position ?: 'Belum diisi' }}</dd>
                    </div>
                    <div class="py-3.5">
                        <dt class="text-[11px] font-medium text-slate-500">Kwartir / Instansi</dt>
                        <dd class="mt-0.5 font-semibold text-[#2E1A0F]">{{ $user->unit_name ?: 'Kwartir Daerah Aceh' }}</dd>
                    </div>
                </dl>
            </section>

            @if (in_array($effectiveRole, ['kwarda', 'panitia', 'kwarda_panitia'], true))
                <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
                    <div class="border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4">
                        <h3 class="font-display text-sm font-bold text-[#3B2114]">Hak Akses yang Diberikan</h3>
                    </div>
                    <div class="p-5">
                        @if (count($activePermissions) > 0)
                            <div class="flex flex-wrap gap-2">
                                @foreach ($activePermissions as $permLabel)
                                    <span class="rounded-lg bg-[#FAF8F5] px-2.5 py-1.5 text-[11px] font-semibold text-[#4A2C1D] ring-1 ring-[#E7DDD3]">{{ $permLabel }}</span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-xs font-medium text-slate-500">Hanya Lihat Data</p>
                        @endif
                    </div>
                </section>
            @endif

            @if ($effectiveRole === 'kwarcab' && $kwarcab)
                <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
                    <div class="border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4">
                        <h3 class="font-display text-sm font-bold text-[#3B2114]">Kontingen Cabang</h3>
                    </div>
                    <div class="space-y-1 p-5 text-xs">
                        <p class="font-semibold text-[#2E1A0F]">{{ $kwarcab->displayTitle() }}</p>
                        <p class="text-slate-500">Kode Kwarcab {{ $kwarcab->code }}</p>
                    </div>
                </section>
            @elseif ($effectiveRole === 'juri' && $judgeAssignment?->competition)
                <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
                    <div class="border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4">
                        <h3 class="font-display text-sm font-bold text-[#3B2114]">Penugasan Juri</h3>
                    </div>
                    <div class="space-y-1 p-5 text-xs">
                        <p class="font-semibold text-[#2E1A0F]">{{ $judgeAssignment->competition->code }} · {{ $judgeAssignment->competition->name }}</p>
                        <p class="text-slate-500">{{ $judgeAssignment->initial_label }}</p>
                    </div>
                </section>
            @endif
        </aside>

        {{-- KOLOM KANAN: FORM PROFIL & KATA SANDI --}}
        <div class="space-y-6 lg:col-span-8">

            @if ($forcePasswordFirst)
                <section class="overflow-hidden rounded-[24px] border border-red-200 bg-white shadow-xs">
                    <div class="border-b border-red-100 bg-red-50/70 px-6 py-4">
                        <h3 class="font-display text-base font-bold text-[#991B1B]">Kata Sandi</h3>
                        <p class="mt-0.5 text-xs text-red-700">Minimal 8 karakter dan bukan kata sandi bawaan.</p>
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
                                <label for="current_password_top" class="block font-semibold text-slate-700">Kata Sandi Saat Ini</label>
                                <div class="relative mt-1.5">
                                    <input id="current_password_top" name="current_password" :type="showCurrent ? 'text' : 'password'" required autocomplete="current-password" class="h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] pl-3.5 pr-10 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                    <button type="button" @click="showCurrent = !showCurrent" class="absolute inset-y-0 right-0 flex cursor-pointer items-center pr-3 text-slate-400 hover:text-[#4A2C1D]" aria-label="Tampilkan sandi">
                                        <i data-lucide="eye" x-show="!showCurrent" class="h-4 w-4"></i>
                                        <i data-lucide="eye-off" x-show="showCurrent" x-cloak class="h-4 w-4"></i>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label for="password_top" class="block font-semibold text-slate-700">Kata Sandi Baru</label>
                                <div class="relative mt-1.5">
                                    <input id="password_top" name="password" :type="showNew ? 'text' : 'password'" required minlength="8" autocomplete="new-password" class="h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] pl-3.5 pr-10 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                    <button type="button" @click="showNew = !showNew" class="absolute inset-y-0 right-0 flex cursor-pointer items-center pr-3 text-slate-400 hover:text-[#4A2C1D]" aria-label="Tampilkan sandi baru">
                                        <i data-lucide="eye" x-show="!showNew" class="h-4 w-4"></i>
                                        <i data-lucide="eye-off" x-show="showNew" x-cloak class="h-4 w-4"></i>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label for="password_confirmation_top" class="block font-semibold text-slate-700">Ulangi Kata Sandi Baru</label>
                                <div class="relative mt-1.5">
                                    <input id="password_confirmation_top" name="password_confirmation" :type="showConfirm ? 'text' : 'password'" required minlength="8" autocomplete="new-password" class="h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] pl-3.5 pr-10 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                    <button type="button" @click="showConfirm = !showConfirm" class="absolute inset-y-0 right-0 flex cursor-pointer items-center pr-3 text-slate-400 hover:text-[#4A2C1D]" aria-label="Tampilkan konfirmasi sandi">
                                        <i data-lucide="eye" x-show="!showConfirm" class="h-4 w-4"></i>
                                        <i data-lucide="eye-off" x-show="showConfirm" x-cloak class="h-4 w-4"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end border-t border-black/[0.06] pt-4">
                            <button type="submit" class="inline-flex h-10 cursor-pointer items-center gap-2 rounded-xl bg-[#4A2C1D] px-6 text-xs font-semibold text-[#FCD34D] transition hover:bg-[#3B2114]">
                                <i data-lucide="key-round" class="h-4 w-4"></i>
                                <span>Simpan Kata Sandi</span>
                            </button>
                        </div>
                    </form>
                </section>
            @endif

            {{-- KARTU INFORMASI PROFIL --}}
            <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
                <div class="border-b border-[#EFE6DC] bg-[#FAF8F5] px-6 py-4">
                    <h3 class="font-display text-base font-bold text-[#3B2114]">Informasi Profil</h3>
                    <p class="mt-0.5 text-xs text-slate-500">
                        {{ $kwarcab ? 'Kelola akun login sekaligus identitas resmi kontingen Kwarcab format Jambore / LT-IV.' : 'Perbarui data diri, email login, dan kontak aktif Anda.' }}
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
                            <label for="name" class="block font-semibold text-slate-700">Nama Lengkap</label>
                            <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="email" class="block font-semibold text-slate-700">Email Login</label>
                            <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="identity_number" class="block font-semibold text-slate-700">Nomor Tanda Anggota (NTA) / NIP</label>
                            <input id="identity_number" name="identity_number" type="text" value="{{ old('identity_number', $user->identity_number) }}" placeholder="mis. NTA-0100-KW-002" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="phone" class="block font-semibold text-slate-700">No. HP / WhatsApp</label>
                            <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" placeholder="0812-xxxx-xxxx" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="position" class="block font-semibold text-slate-700">Jabatan / Peran</label>
                            <input id="position" name="position" type="text" value="{{ old('position', $user->position) }}" placeholder="mis. Operator Kwarcab" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="unit_name" class="block font-semibold text-slate-700">Kwartir / Instansi</label>
                            <input id="unit_name" name="unit_name" type="text" value="{{ old('unit_name', $user->unit_name) }}" placeholder="Kwartir Daerah Gerakan Pramuka Aceh" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                        </div>
                    </div>

                    @if ($kwarcab)
                        <div class="space-y-4 border-t border-[#EFE6DC] pt-6">
                            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                                <div>
                                    <h4 class="font-display text-sm font-bold text-[#3B2114]">Identitas Resmi Kontingen Kwarcab (Format Jambore / LT-IV)</h4>
                                    <p class="mt-0.5 text-[11px] text-slate-500">Digunakan untuk mandat kontingen, surat menyurat Kwarda, dan koordinasi darurat.</p>
                                </div>
                                <span class="inline-flex w-fit items-center rounded-full bg-[#FAF8F5] px-3 py-1 text-[11px] font-semibold text-[#4A2C1D] ring-1 ring-[#E7DDD3]">
                                    {{ $kwarcab->code }} · {{ $kwarcab->displayTitle() }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                <div>
                                    <label for="chairperson_name" class="block font-semibold text-slate-700">Ketua Kwarcab (Ka Kwarcab)</label>
                                    <input id="chairperson_name" name="chairperson_name" type="text" value="{{ old('chairperson_name', $kwarcab->chairperson_name) }}" placeholder="Nama lengkap & gelar Ketua Kwarcab" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label for="secretary_name" class="block font-semibold text-slate-700">Sekretaris Kwarcab</label>
                                    <input id="secretary_name" name="secretary_name" type="text" value="{{ old('secretary_name', $kwarcab->secretary_name) }}" placeholder="Nama lengkap Sekretaris Kwarcab" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label for="office_email" class="block font-semibold text-slate-700">Email Resmi Sekretariat Kwarcab</label>
                                    <input id="office_email" name="office_email" type="email" value="{{ old('office_email', $kwarcab->office_email) }}" placeholder="sekretariat@kwarcab.or.id" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label for="secretariat_address" class="block font-semibold text-slate-700">Alamat Sekretariat Kwarcab</label>
                                    <input id="secretariat_address" name="secretariat_address" type="text" value="{{ old('secretariat_address', $kwarcab->secretariat_address) }}" placeholder="Jalan, Kecamatan, Kabupaten/Kota" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 rounded-2xl border border-[#E7DDD3] bg-[#FCFBF9] p-4 md:grid-cols-3">
                                <div>
                                    <label for="contingent_leader_name" class="block font-semibold text-slate-700">Pimpinan Kontingen (Pinkoncab)</label>
                                    <input id="contingent_leader_name" name="contingent_leader_name" type="text" value="{{ old('contingent_leader_name', $kwarcab->contingent_leader_name) }}" placeholder="Nama lengkap Pinkoncab" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-white px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:outline-none">
                                </div>
                                <div>
                                    <label for="contingent_leader_nta" class="block font-semibold text-slate-700">NTA Pinkoncab</label>
                                    <input id="contingent_leader_nta" name="contingent_leader_nta" type="text" value="{{ old('contingent_leader_nta', $kwarcab->contingent_leader_nta) }}" placeholder="mis. 0101.00.001" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-white px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:outline-none">
                                </div>
                                <div>
                                    <label for="contingent_leader_phone" class="block font-semibold text-slate-700">No. WhatsApp Pinkoncab</label>
                                    <input id="contingent_leader_phone" name="contingent_leader_phone" type="text" value="{{ old('contingent_leader_phone', $kwarcab->contingent_leader_phone) }}" placeholder="0812-xxxx-xxxx" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-white px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:outline-none">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                <div>
                                    <label for="contact_person" class="block font-semibold text-slate-700">Narahubung Resmi Kwarcab</label>
                                    <input id="contact_person" name="contact_person" type="text" value="{{ old('contact_person', $kwarcab->contact_person) }}" placeholder="Nama penanggung jawab utama" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label for="contact_phone" class="block font-semibold text-slate-700">No. WhatsApp Narahubung</label>
                                    <input id="contact_phone" name="contact_phone" type="text" value="{{ old('contact_phone', $kwarcab->contact_phone) }}" placeholder="0812-xxxx-xxxx" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label for="contingent_staff_name" class="block font-semibold text-slate-700">Staf / Operator Kontingen</label>
                                    <input id="contingent_staff_name" name="contingent_staff_name" type="text" value="{{ old('contingent_staff_name', $kwarcab->contingent_staff_name) }}" placeholder="Nama operator / staf pendukung" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label for="contingent_staff_phone" class="block font-semibold text-slate-700">No. WhatsApp Staf / Operator</label>
                                    <input id="contingent_staff_phone" name="contingent_staff_phone" type="text" value="{{ old('contingent_staff_phone', $kwarcab->contingent_staff_phone) }}" placeholder="0812-xxxx-xxxx" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                </div>
                                <div class="md:col-span-2">
                                    <label for="contingent_notes" class="block font-semibold text-slate-700">Catatan &amp; Kontak Darurat Kontingen</label>
                                    <textarea id="contingent_notes" name="contingent_notes" rows="2" placeholder="Informasi tambahan keberangkatan, kebutuhan khusus, atau kontak darurat..." class="mt-1.5 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 py-2.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">{{ old('contingent_notes', $kwarcab->contingent_notes) }}</textarea>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="flex justify-end border-t border-[#EFE6DC] pt-4">
                        <button type="submit" class="inline-flex h-10 cursor-pointer items-center gap-2 rounded-xl bg-[#4A2C1D] px-6 text-xs font-semibold text-white transition hover:bg-[#3B2114]">
                            <i data-lucide="save" class="h-4 w-4 text-[#FCD34D]"></i>
                            <span>Simpan Profil</span>
                        </button>
                    </div>
                </form>
            </section>

            @if (! $forcePasswordFirst)
                {{-- KARTU KATA SANDI --}}
                <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
                    <div class="border-b border-[#EFE6DC] bg-[#FAF8F5] px-6 py-4">
                        <h3 class="font-display text-base font-bold text-[#3B2114]">Kata Sandi</h3>
                        <p class="mt-0.5 text-xs text-slate-500">Minimal 8 karakter dan bukan kata sandi bawaan.</p>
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
                                <label for="current_password" class="block font-semibold text-slate-700">Kata Sandi Saat Ini</label>
                                <div class="relative mt-1.5">
                                    <input id="current_password" name="current_password" :type="showCurrent ? 'text' : 'password'" required autocomplete="current-password" class="h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] pl-3.5 pr-10 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                    <button type="button" @click="showCurrent = !showCurrent" class="absolute inset-y-0 right-0 flex cursor-pointer items-center pr-3 text-slate-400 hover:text-[#4A2C1D]" aria-label="Tampilkan sandi">
                                        <i data-lucide="eye" x-show="!showCurrent" class="h-4 w-4"></i>
                                        <i data-lucide="eye-off" x-show="showCurrent" x-cloak class="h-4 w-4"></i>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label for="password" class="block font-semibold text-slate-700">Kata Sandi Baru</label>
                                <div class="relative mt-1.5">
                                    <input id="password" name="password" :type="showNew ? 'text' : 'password'" required minlength="8" autocomplete="new-password" class="h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] pl-3.5 pr-10 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                    <button type="button" @click="showNew = !showNew" class="absolute inset-y-0 right-0 flex cursor-pointer items-center pr-3 text-slate-400 hover:text-[#4A2C1D]" aria-label="Tampilkan sandi baru">
                                        <i data-lucide="eye" x-show="!showNew" class="h-4 w-4"></i>
                                        <i data-lucide="eye-off" x-show="showNew" x-cloak class="h-4 w-4"></i>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label for="password_confirmation" class="block font-semibold text-slate-700">Ulangi Kata Sandi Baru</label>
                                <div class="relative mt-1.5">
                                    <input id="password_confirmation" name="password_confirmation" :type="showConfirm ? 'text' : 'password'" required minlength="8" autocomplete="new-password" class="h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] pl-3.5 pr-10 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                    <button type="button" @click="showConfirm = !showConfirm" class="absolute inset-y-0 right-0 flex cursor-pointer items-center pr-3 text-slate-400 hover:text-[#4A2C1D]" aria-label="Tampilkan konfirmasi sandi">
                                        <i data-lucide="eye" x-show="!showConfirm" class="h-4 w-4"></i>
                                        <i data-lucide="eye-off" x-show="showConfirm" x-cloak class="h-4 w-4"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end border-t border-[#EFE6DC] pt-4">
                            <button type="submit" class="inline-flex h-10 cursor-pointer items-center gap-2 rounded-xl bg-[#4A2C1D] px-6 text-xs font-semibold text-white transition hover:bg-[#3B2114]">
                                <i data-lucide="key-round" class="h-4 w-4 text-[#FCD34D]"></i>
                                <span>Simpan Kata Sandi</span>
                            </button>
                        </div>
                    </form>
                </section>
            @endif
        </div>
    </div>
</div>
@endsection
