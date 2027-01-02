@extends('layouts.panitia')

@section('title', 'Profil Panitia')
@section('page-heading', 'Profil')

@section('content')
@php
    $roleLabel = $user->roleLabel('panitia');
    $initials = collect(explode(' ', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
    $forcePasswordFirst = (bool) $user->must_change_password;
    $activePermissions = array_values($user->kwardaPermissionLabels());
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

    {{-- HEADER PROFIL PANITIA --}}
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

    {{-- LAYOUT 2 KOLOM --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

        {{-- KOLOM KIRI: RINGKASAN AKUN & HAK AKSES --}}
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
                        <dt class="text-[11px] font-medium text-slate-500">Struktur Kepanitiaan</dt>
                        <dd class="mt-0.5 font-semibold text-[#2E1A0F]">{{ $user->committee_structure ?: 'Belum diisi' }}</dd>
                    </div>
                    <div class="py-3.5">
                        <dt class="text-[11px] font-medium text-slate-500">Bidang Panitia</dt>
                        <dd class="mt-0.5 font-semibold text-[#2E1A0F]">{{ $user->committee_division ?: 'Belum diisi' }}</dd>
                    </div>
                    <div class="py-3.5">
                        <dt class="text-[11px] font-medium text-slate-500">Jabatan</dt>
                        <dd class="mt-0.5 font-semibold text-[#2E1A0F]">{{ $user->position ?: 'Belum diisi' }}</dd>
                    </div>
                    <div class="py-3.5">
                        <dt class="text-[11px] font-medium text-slate-500">Kwartir / Instansi</dt>
                        <dd class="mt-0.5 font-semibold text-[#2E1A0F]">{{ $user->unit_name ?: 'Panitia LT-IV Aceh' }}</dd>
                    </div>
                </dl>
            </section>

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
                    <p class="mt-0.5 text-xs text-slate-500">Perbarui data diri, email login, dan kontak aktif Anda.</p>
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
                            <input id="identity_number" name="identity_number" type="text" value="{{ old('identity_number', $user->identity_number) }}" placeholder="mis. NTA-0100-PN-001" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="phone" class="block font-semibold text-slate-700">No. HP / WhatsApp</label>
                            <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" placeholder="0812-xxxx-xxxx" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="gender" class="block font-semibold text-slate-700">Jenis Kelamin</label>
                            <select id="gender" name="gender" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                <option value="">-- Pilih --</option>
                                <option value="L" @selected(old('gender', $user->gender) === 'L')>Laki-laki</option>
                                <option value="P" @selected(old('gender', $user->gender) === 'P')>Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label for="shirt_size" class="block font-semibold text-slate-700">Ukuran Baju</label>
                            <select id="shirt_size" name="shirt_size" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                <option value="">-- Pilih Ukuran --</option>
                                @foreach (['S', 'M', 'L', 'XL', 'XXL', 'XXXL'] as $sz)
                                    <option value="{{ $sz }}" @selected(old('shirt_size', $user->shirt_size) === $sz)>{{ $sz }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="committee_structure" class="block font-semibold text-slate-700">Struktur Kepanitiaan</label>
                            <select id="committee_structure" name="committee_structure" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                <option value="">-- Pilih Struktur --</option>
                                @foreach ($committeeStructures ?? [] as $struct)
                                    <option value="{{ $struct }}" @selected(old('committee_structure', $user->committee_structure) === $struct)>{{ $struct }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="committee_division" class="block font-semibold text-slate-700">Bidang Panitia</label>
                            <select id="committee_division" name="committee_division" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                <option value="">-- Pilih Bidang --</option>
                                @foreach ($committeeDivisions ?? [] as $div)
                                    <option value="{{ $div->name }}" @selected(old('committee_division', $user->committee_division) === $div->name)>{{ $div->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="position" class="block font-semibold text-slate-700">Jabatan / Peran</label>
                            <input id="position" name="position" type="text" value="{{ old('position', $user->position) }}" placeholder="mis. Panitia Lapangan LT-IV" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="unit_name" class="block font-semibold text-slate-700">Kwartir / Instansi</label>
                            <input id="unit_name" name="unit_name" type="text" value="{{ old('unit_name', $user->unit_name) }}" placeholder="Panitia LT-IV Aceh" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label for="address" class="block font-semibold text-slate-700">Alamat Domisili</label>
                            <input id="address" name="address" type="text" value="{{ old('address', $user->address) }}" placeholder="Jalan, Gampong/Kelurahan, Kecamatan, Kabupaten/Kota" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                        </div>
                    </div>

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
