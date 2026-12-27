@extends('layouts.dashboard')

@section('title', 'Profil Kwarcab')
@section('page-heading', 'Profil')

@section('content')
@php
    $forcePasswordFirst = (bool) $user->must_change_password;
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

    {{-- HERO RINGKAS KWARCAB --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_45px_-26px_rgba(36,19,10,0.4)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="px-6 py-5 sm:px-7">
            <h2 class="truncate font-display text-2xl font-bold tracking-tight text-white">
                {{ $user->unit_name ?: ($kwarcab?->displayTitle() ?? 'Kwartir Cabang') }}
            </h2>
            <p class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-medium text-amber-100/85">
                <span>Email: {{ $user->email }}</span>
                <span class="hidden text-amber-200/40 sm:inline">·</span>
                <span>Penanggung Jawab: {{ old('name', $user->name) }}</span>
            </p>
        </div>
    </section>

    @if ($forcePasswordFirst)
        {{-- KARTU KATA SANDI PRIORITAS (FULL-WIDTH SAAT WAJIB GANTI SANDI) --}}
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

    {{-- GRID UTAMA SEIMBANG: INFORMASI KWARCAB (KIRI) & PENANGGUNG JAWAB (KANAN) --}}
    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-12">

        {{-- KARTU INFORMASI KWARCAB --}}
        <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs xl:col-span-7">
            <div class="border-b border-[#EFE6DC] bg-[#FAF8F5] px-6 py-4">
                <h3 class="font-display text-base font-bold text-[#3B2114]">Informasi Kwarcab</h3>
            </div>

            @if ($kwarcab)
                <form
                    method="POST"
                    action="{{ route('profile.update') }}"
                    @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Informasi Kwarcab?', text: 'Perubahan data resmi Kwarcab dan Pinkoncab akan langsung diterapkan.' })"
                    class="space-y-5 p-6 text-xs"
                >
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="section" value="kwarcab">

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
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

                    <div class="space-y-3 rounded-2xl border border-[#E7DDD3] bg-[#FCFBF9] p-4">
                        <p class="font-display text-xs font-bold text-[#3B2114]">Pimpinan Kontingen (Pinkoncab)</p>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div>
                                <label for="contingent_leader_name" class="block font-semibold text-slate-700">Nama Pinkoncab</label>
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
                    </div>

                    <div class="flex justify-end border-t border-[#EFE6DC] pt-4">
                        <button type="submit" class="inline-flex h-10 cursor-pointer items-center gap-2 rounded-xl bg-[#4A2C1D] px-6 text-xs font-semibold text-white transition hover:bg-[#3B2114]">
                            <i data-lucide="save" class="h-4 w-4 text-[#FCD34D]"></i>
                            <span>Simpan Informasi Kwarcab</span>
                        </button>
                    </div>
                </form>
            @else
                <div class="p-6 text-xs font-medium text-slate-500">
                    Akun ini belum terhubung ke data Kwartir Cabang tertentu.
                </div>
            @endif
        </section>

        {{-- KARTU INFORMASI PENANGGUNG JAWAB --}}
        <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs xl:col-span-5">
            <div class="border-b border-[#EFE6DC] bg-[#FAF8F5] px-6 py-4">
                <h3 class="font-display text-base font-bold text-[#3B2114]">Informasi Penanggung Jawab</h3>
            </div>

            <form
                method="POST"
                action="{{ route('profile.update') }}"
                @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Penanggung Jawab?', text: 'Perubahan informasi akun login akan langsung diterapkan.' })"
                class="space-y-5 p-6 text-xs"
            >
                @csrf
                @method('PUT')
                <input type="hidden" name="section" value="akun">

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="block font-semibold text-slate-700">Nama Lengkap</label>
                        <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label for="email" class="block font-semibold text-slate-700">Email Login</label>
                        <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label for="identity_number" class="block font-semibold text-slate-700">NTA / NIP</label>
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
                        <input id="unit_name" name="unit_name" type="text" value="{{ old('unit_name', $user->unit_name) }}" placeholder="Kwartir Cabang Gerakan Pramuka" class="mt-1.5 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                </div>

                <div class="flex justify-end border-t border-[#EFE6DC] pt-4">
                    <button type="submit" class="inline-flex h-10 cursor-pointer items-center gap-2 rounded-xl bg-[#4A2C1D] px-6 text-xs font-semibold text-white transition hover:bg-[#3B2114]">
                        <i data-lucide="save" class="h-4 w-4 text-[#FCD34D]"></i>
                        <span>Simpan Penanggung Jawab</span>
                    </button>
                </div>
            </form>
        </section>
    </div>

    @if (! $forcePasswordFirst)
        {{-- KARTU KATA SANDI (FULL-WIDTH DI BAWAH) --}}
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
@endsection
