@extends('layouts.dashboard')

@section('title', 'Akun & Hak Akses Pengguna · Admin IT')
@section('page-heading', 'Manajemen Akun & Hak Akses Pengguna')

@section('content')
<div x-data="adminAkunManager()" class="space-y-6">

    @if (session('issued_account_credential'))
        @php
            $cred = session('issued_account_credential');
            $waMessage = "Assalamu'alaikum, berikut akses resmi Portal LT-IV Aceh 2027:\n"
                ."Nama: ".$cred['name']."\n"
                ."Peran: ".$cred['role_label']."\n"
                ."Email: ".$cred['email']."\n"
                ."Kata Sandi Sementara: ".$cred['password']."\n"
                ."Login: ".$cred['login_url']."\n"
                .($cred['must_change_password'] ? "Catatan: Anda wajib mengganti kata sandi saat login pertama." : "");
        @endphp
        <section class="overflow-hidden rounded-[22px] border border-emerald-200 bg-emerald-50 p-5 text-xs text-emerald-900 shadow-xs">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                    <p class="font-extrabold text-[#15803D]">Kredensial Akun Siap Dibagikan (Hanya Tampil Sekali)</p>
                    <p class="mt-1 font-semibold">{{ $cred['name'] }} · {{ $cred['role_label'] }}</p>
                    <div class="mt-2 flex flex-wrap gap-x-5 gap-y-1">
                        <span>Email: <strong>{{ $cred['email'] }}</strong></span>
                        <span>Kata Sandi Sementara: <strong class="rounded bg-white px-2 py-0.5 text-[#4A2C1D] ring-1 ring-emerald-200">{{ $cred['password'] }}</strong></span>
                        @if ($cred['must_change_password'])
                            <span class="font-bold text-[#B45309]">Wajib ganti sandi saat login pertama</span>
                        @endif
                    </div>
                </div>
                <button
                    type="button"
                    @click="navigator.clipboard?.writeText(@js($waMessage)); window.Lt4Toast?.fire({ icon: 'success', title: 'Pesan akses WhatsApp disalin' })"
                    class="inline-flex h-10 shrink-0 items-center justify-center gap-1.5 rounded-xl bg-[#15803D] px-4 text-xs font-bold text-white transition hover:brightness-110"
                >
                    <i data-lucide="copy" class="h-3.5 w-3.5"></i>
                    <span>Salin Pesan WhatsApp</span>
                </button>
            </div>
        </section>
    @endif

    {{-- SESSION 1: HEADER + 5 KPI + TAB ROLE + FILTER PENCARIAN & STATUS --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.35)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="p-5 sm:p-6">
        <div class="flex flex-col justify-between gap-4 border-b border-white/10 pb-4 lg:flex-row lg:items-center">
            <div>
                <h2 class="font-display text-2xl font-bold text-white sm:text-3xl">Manajemen Akun &amp; Hak Akses</h2>
                <p class="mt-0.5 text-xs font-normal text-amber-100/80">
                    Kelola akun terpisah untuk Kwarda, Panitia, Dewan Juri, 23 Kwarcab, dan Admin IT.
                </p>
            </div>

            <button type="button" @click="openCreateUser()" class="inline-flex h-10 w-fit shrink-0 cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#F59E0B] px-4 text-xs font-semibold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                <i data-lucide="user-plus" class="h-4 w-4"></i>
                <span>Tambah Akun Baru</span>
            </button>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-2.5 sm:grid-cols-3 lg:grid-cols-5">
            <button type="button" @click="tab = 'kwarda'" class="cursor-pointer rounded-2xl border p-3.5 text-left transition" :class="tab === 'kwarda' ? 'border-[#F59E0B]/70 bg-black/30' : 'border-white/12 bg-black/20 hover:bg-black/25'">
                <p class="text-[11px] font-medium text-amber-100/80">Kwarda Aceh</p>
                <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $stats['kwarda_count'] }}</p>
            </button>
            <button type="button" @click="tab = 'panitia'" class="cursor-pointer rounded-2xl border p-3.5 text-left transition" :class="tab === 'panitia' ? 'border-[#F59E0B]/70 bg-black/30' : 'border-white/12 bg-black/20 hover:bg-black/25'">
                <p class="text-[11px] font-medium text-red-200">Panitia LT-IV</p>
                <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $stats['panitia_count'] }}</p>
            </button>
            <button type="button" @click="tab = 'juri'" class="cursor-pointer rounded-2xl border p-3.5 text-left transition" :class="tab === 'juri' ? 'border-[#F59E0B]/70 bg-black/30' : 'border-white/12 bg-black/20 hover:bg-black/25'">
                <p class="text-[11px] font-medium text-amber-100/80">Dewan Juri</p>
                <p class="mt-1 font-display text-2xl font-bold tabular-nums text-[#FCD34D]">{{ $stats['juri_count'] }}</p>
            </button>
            <button type="button" @click="tab = 'kwarcab'" class="cursor-pointer rounded-2xl border p-3.5 text-left transition" :class="tab === 'kwarcab' ? 'border-[#F59E0B]/70 bg-black/30' : 'border-white/12 bg-black/20 hover:bg-black/25'">
                <p class="text-[11px] font-medium text-amber-100/80">Akun Kwarcab</p>
                <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $stats['kwarcab_active_count'] }}<span class="text-sm font-normal text-amber-100/60">/23</span></p>
            </button>
            <button type="button" @click="tab = 'admin'" class="cursor-pointer rounded-2xl border p-3.5 text-left transition" :class="tab === 'admin' ? 'border-[#F59E0B]/70 bg-black/30' : 'border-white/12 bg-black/20 hover:bg-black/25'">
                <p class="text-[11px] font-medium text-amber-100/80">Admin IT</p>
                <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $stats['admin_count'] }}</p>
            </button>
        </div>

        <div class="mt-4 flex flex-col justify-between gap-3 lg:flex-row lg:items-center">
            <div class="inline-flex flex-wrap gap-1 rounded-2xl border border-white/15 bg-black/25 p-1">
                <button type="button" @click="tab = 'kwarda'" class="cursor-pointer rounded-xl px-3.5 py-2 text-xs font-semibold transition" :class="tab === 'kwarda' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/85 hover:text-white'">
                    Kwarda ({{ $stats['kwarda_count'] }})
                </button>
                <button type="button" @click="tab = 'panitia'" class="cursor-pointer rounded-xl px-3.5 py-2 text-xs font-semibold transition" :class="tab === 'panitia' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/85 hover:text-white'">
                    Panitia ({{ $stats['panitia_count'] }})
                </button>
                <button type="button" @click="tab = 'juri'" class="cursor-pointer rounded-xl px-3.5 py-2 text-xs font-semibold transition" :class="tab === 'juri' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/85 hover:text-white'">
                    Dewan Juri ({{ $stats['juri_count'] }})
                </button>
                <button type="button" @click="tab = 'kwarcab'" class="cursor-pointer rounded-xl px-3.5 py-2 text-xs font-semibold transition" :class="tab === 'kwarcab' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/85 hover:text-white'">
                    23 Kwarcab ({{ $stats['kwarcab_active_count'] }}/23)
                </button>
                <button type="button" @click="tab = 'admin'" class="cursor-pointer rounded-xl px-3.5 py-2 text-xs font-semibold transition" :class="tab === 'admin' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/85 hover:text-white'">
                    Admin IT ({{ $stats['admin_count'] }})
                </button>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <select x-model="statusFilter" class="h-9 rounded-xl border border-white/15 bg-black/25 px-3 text-xs font-semibold text-white focus:border-[#F59E0B] focus:outline-none">
                    <option value="all" class="text-slate-900">Semua Status</option>
                    <option value="active" class="text-slate-900">Aktif Saja</option>
                    <option value="inactive" class="text-slate-900">Nonaktif Saja</option>
                </select>

                <div class="relative w-full sm:w-64">
                    <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-amber-100/60"></i>
                    <input type="text" x-model="search" placeholder="Cari nama, email, kwarcab..." class="h-9 w-full rounded-xl border border-white/15 bg-black/25 pl-8.5 pr-3 text-xs font-medium text-white placeholder:text-amber-100/60 focus:border-[#F59E0B] focus:outline-none">
                </div>
            </div>
        </div>
        </div>
    </section>

    {{-- TAB 1 & TAB 2: KWARD & PANITIA --}}
    <section x-show="tab === 'kwarda' || tab === 'panitia'" class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="h-1 w-full bg-gradient-to-r from-[#4A2C1D] via-[#B51F20] to-[#F59E0B]"></div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-[#EFE6DC] bg-[#FAF8F5] text-[10px] font-semibold uppercase tracking-[0.12em] text-[#7A523B]">
                    <tr>
                        <th class="px-6 py-3.5">Nama &amp; Jabatan</th>
                        <th class="px-4 py-3.5">Email &amp; Kontak</th>
                        <th class="px-4 py-3.5">Hak Akses Modul Aktif</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi Admin IT</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1EAE1]">
                    <template x-for="u in (tab === 'kwarda' ? filteredKwarda : filteredPanitia)" :key="'ast-'+u.id">
                        <tr class="hover:bg-[#FAF8F5]/70">
                            <td class="px-6 py-4">
                                <p class="text-sm font-semibold text-[#2E1A0F]" x-text="u.name"></p>
                                <p class="mt-0.5 text-[11px] font-medium text-[#6B5B4E]" x-text="u.position || (tab === 'kwarda' ? 'Pengurus Kwarda' : 'Panitia LT-IV')"></p>
                            </td>
                            <td class="px-4 py-4">
                                <p class="font-medium text-slate-700" x-text="u.email"></p>
                                <p class="mt-0.5 text-[11px] text-slate-400" x-text="(u.identity_number || '-') + (u.phone ? ' · ' + u.phone : '')"></p>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap gap-1">
                                    <template x-for="pl in u.permission_labels" :key="'pl-'+u.id+'-'+pl">
                                        <span class="rounded-full bg-[#FAF8F5] px-2.5 py-0.5 text-[10px] font-semibold text-[#4A2C1D] ring-1 ring-black/[0.08]" x-text="pl"></span>
                                    </template>
                                    <template x-if="u.permission_labels.length === 0">
                                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-medium text-slate-500">Hanya Lihat Data</span>
                                    </template>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold" :class="u.is_active ? 'bg-emerald-50 text-[#15803D]' : 'bg-red-50 text-red-700'" x-text="u.is_active ? 'Aktif' : 'Nonaktif'"></span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    <button type="button" @click="openEditUser(u)" class="inline-flex h-8 cursor-pointer items-center rounded-full border border-black/15 bg-white px-3.5 text-[11px] font-semibold text-[#4A2C1D] hover:bg-[#4A2C1D] hover:text-white">
                                        Edit &amp; Hak Akses
                                    </button>
                                    <form method="POST" :action="'/admin/akun/' + u.id + '/reset-password'" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Reset Kata Sandi?', text: 'Sistem akan membuat kata sandi sementara acak baru untuk ' + u.email + ' dan mewajibkan ganti sandi saat login berikutnya.' })">
                                        @csrf
                                        <button type="submit" class="inline-flex h-8 cursor-pointer items-center rounded-full border border-black/10 bg-[#FAF8F5] px-3 text-[11px] font-semibold text-slate-700">Reset Sandi</button>
                                    </form>
                                    <form method="POST" :action="'/admin/akun/' + u.id" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Arsipkan Akun?', text: 'Akun ' + u.name + ' akan dipindahkan ke Arsip / Sampah.', confirmText: 'Ya, Arsipkan' })">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex h-8 cursor-pointer items-center rounded-full border border-red-200 bg-red-50 px-3 text-[11px] font-semibold text-red-700 hover:bg-red-600 hover:text-white">Arsipkan</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="(tab === 'kwarda' ? filteredKwarda : filteredPanitia).length === 0" x-cloak>
                        <td colspan="5" class="px-6 py-10 text-center text-xs font-medium text-slate-500">
                            Belum ada akun pada kategori ini. Klik <strong>Tambah Akun Baru</strong> di atas untuk membuat akun.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    {{-- TAB 2: DEWAN JURI --}}
    <section x-show="tab === 'juri'" x-cloak class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-black/[0.06] bg-[#FAF8F5] text-[10px] font-bold uppercase tracking-[0.14em] text-[#7A523B]">
                    <tr>
                        <th class="px-6 py-3.5">Dewan Juri &amp; Email</th>
                        <th class="px-4 py-3.5">NTA &amp; Kontak</th>
                        <th class="px-4 py-3.5">Cabang Lomba (1 Lomba)</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi Admin IT</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/[0.05]">
                    <template x-for="j in filteredJudges" :key="'ajr-'+j.id">
                        <tr class="hover:bg-[#FAF8F5]/70">
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-[#1E293B]" x-text="j.name"></p>
                                <p class="mt-0.5 text-[11px] text-slate-500" x-text="j.email"></p>
                            </td>
                            <td class="px-4 py-4">
                                <p class="font-semibold text-[#4A2C1D]" x-text="j.identity_number || '-'"></p>
                                <p class="text-[11px] text-slate-500" x-text="j.phone || '-'"></p>
                            </td>
                            <td class="px-4 py-4">
                                <template x-if="j.assigned_competitions_summary">
                                    <span class="rounded-full bg-[#FAF8F5] px-3 py-1 font-bold text-[#4A2C1D] ring-1 ring-black/[0.08]" x-text="j.assigned_competitions_summary"></span>
                                </template>
                                <template x-if="!j.assigned_competition_id">
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 font-semibold text-[#15803D]">Tersedia / Standby</span>
                                </template>
                            </td>
                            <td class="px-4 py-4">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold" :class="j.is_active ? 'bg-emerald-50 text-[#15803D]' : 'bg-red-50 text-red-700'" x-text="j.is_active ? 'Aktif' : 'Nonaktif'"></span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    <button type="button" @click="openEditUser({ ...j, role: 'juri', competition_id: j.assigned_competition_id || '' })" class="inline-flex h-8 items-center rounded-full border border-black/15 bg-white px-3.5 text-[11px] font-bold text-[#4A2C1D] hover:bg-[#4A2C1D] hover:text-white">
                                        Edit
                                    </button>
                                    <form method="POST" :action="'/admin/akun/' + j.id + '/reset-password'" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Reset Sandi Juri?', text: 'Sistem akan membuat kata sandi sementara acak baru untuk ' + j.email + ' dan mewajibkan ganti sandi saat login berikutnya.' })">
                                        @csrf
                                        <button type="submit" class="inline-flex h-8 items-center rounded-full border border-black/10 bg-[#FAF8F5] px-3 text-[11px] font-bold text-slate-700">Reset Sandi</button>
                                    </form>
                                    <form method="POST" :action="'/admin/akun/' + j.id" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Arsipkan Akun Juri?', text: 'Akun juri ' + j.name + ' akan dipindahkan ke Arsip / Sampah.', confirmText: 'Ya, Arsipkan' })">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex h-8 items-center rounded-full border border-red-200 bg-red-50 px-3 text-[11px] font-bold text-red-700 hover:bg-red-600 hover:text-white">Arsipkan</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </section>

    {{-- TAB 3: 23 AKUN KWARCAB --}}
    <section x-show="tab === 'kwarcab'" x-cloak class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
        <div class="divide-y divide-black/[0.05]">
            <template x-for="ka in filteredKwarcabs" :key="'akc-'+ka.id">
                <div class="flex flex-col justify-between gap-3 px-6 py-4 text-xs sm:flex-row sm:items-center">
                    <div>
                        <p class="text-sm font-bold text-[#1E293B]" x-text="ka.title + ' (' + ka.code + ')'"></p>
                        <template x-if="ka.user">
                            <p class="mt-0.5 text-[11px] text-slate-500" x-text="ka.user.name + ' · ' + ka.user.email + ' · ' + (ka.user.is_active ? 'Aktif' : 'Nonaktif')"></p>
                        </template>
                        <template x-if="!ka.user">
                            <p class="mt-0.5 text-[11px] font-semibold text-amber-700">Belum memiliki akun login</p>
                        </template>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <template x-if="ka.user">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <button type="button" @click="openEditUser({ ...ka.user, role: 'kwarcab', kwarcab_id: ka.id })" class="inline-flex h-8 items-center rounded-full border border-black/15 bg-white px-3.5 text-[11px] font-bold text-[#4A2C1D] hover:bg-[#4A2C1D] hover:text-white">Edit</button>
                                <form method="POST" :action="'/admin/akun/' + ka.user.id + '/reset-password'" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Reset Kata Sandi?', text: 'Sistem akan membuat kata sandi sementara acak baru untuk ' + ka.user.email + ' dan mewajibkan ganti sandi saat login berikutnya.' })">
                                    @csrf
                                    <button type="submit" class="inline-flex h-8 items-center rounded-full border border-black/10 bg-[#FAF8F5] px-3 text-[11px] font-bold text-slate-700">Reset Sandi</button>
                                </form>
                                <form method="POST" :action="'/admin/akun/' + ka.user.id + '/toggle'" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Ubah Status Akun?', text: 'Status aktif akun ' + ka.user.email + ' akan diubah.' })">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex h-8 items-center rounded-full px-3 text-[11px] font-bold" :class="ka.user.is_active ? 'bg-amber-50 text-[#B45309]' : 'bg-emerald-50 text-[#15803D]'" x-text="ka.user.is_active ? 'Nonaktifkan' : 'Aktifkan'"></button>
                                </form>
                                <form method="POST" :action="'/admin/akun/' + ka.user.id" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Arsipkan Akun Kwarcab?', text: 'Akun ' + ka.user.email + ' akan diarsipkan.', confirmText: 'Ya, Arsipkan' })">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex h-8 items-center rounded-full border border-red-200 bg-red-50 px-3 text-[11px] font-bold text-red-700 hover:bg-red-600 hover:text-white">Arsipkan</button>
                                </form>
                            </div>
                        </template>
                        <template x-if="!ka.user">
                            <button type="button" @click="openCreateKwarcab(ka)" class="rounded-full bg-[#4A2C1D] px-4 py-1.5 text-[11px] font-bold text-white hover:bg-[#3B2114]">
                                Buat Akun
                            </button>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </section>

    {{-- TAB 4: AKUN ADMIN IT --}}
    <section x-show="tab === 'admin'" x-cloak class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
        <div class="divide-y divide-black/[0.05]">
            @foreach ($adminUsers as $adm)
                <div class="flex flex-col justify-between gap-3 px-6 py-4 text-xs sm:flex-row sm:items-center">
                    <div>
                        <p class="text-sm font-bold text-[#1E293B]">{{ $adm['name'] }}</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">{{ $adm['email'] }} · {{ $adm['position'] ?: 'Admin IT LT4' }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button type="button" @click="openEditUser({{ Js::from($adm) }})" class="inline-flex h-8 items-center rounded-full border border-black/15 bg-white px-3.5 text-[11px] font-bold text-[#4A2C1D] hover:bg-[#4A2C1D] hover:text-white">Edit</button>
                        @if ($adm['id'] !== auth()->id())
                            <form method="POST" action="{{ route('admin.akun.destroy', $adm['id']) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Arsipkan Admin IT?', text: 'Akun {{ $adm['name'] }} akan dipindahkan ke Arsip.', confirmText: 'Ya, Arsipkan' })">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex h-8 items-center rounded-full border border-red-200 bg-red-50 px-3 text-[11px] font-bold text-red-700 hover:bg-red-600 hover:text-white">Arsipkan</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- MODAL TAMBAH / EDIT AKUN PENGGUNA + VISUAL ROLE SELECTOR + PRESET HAK AKSES KWARDA --}}
    <div x-show="userModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-3 backdrop-blur-sm sm:p-4" @keydown.escape.window="userModalOpen = false">
        <div @click.outside="userModalOpen = false" class="flex max-h-[94vh] w-full max-w-3xl flex-col overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
            <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <div>
                    <p class="text-[11px] font-bold text-[#FCD34D]">Kendali Akun &amp; Izin Akses Portal LT4 Aceh</p>
                    <h3 class="text-base font-bold" x-text="editMode ? 'Edit Akun &amp; Hak Akses Modul' : 'Buat Akun Pengguna Baru'"></h3>
                </div>
                <button type="button" @click="userModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <form
                method="POST"
                :action="editMode ? '/admin/akun/' + form.id : '{{ route('admin.akun.pengguna.store') }}'"
                @submit.prevent="lt4ConfirmSubmit($event, { title: editMode ? 'Simpan Perubahan Akun?' : 'Buat Akun Pengguna?', text: 'Data login dan hak akses modul akan langsung aktif.' })"
                class="flex-1 space-y-5 overflow-y-auto p-6 text-xs"
            >
                @csrf
                <template x-if="editMode"><input type="hidden" name="_method" value="PUT"></template>

                {{-- Step 1: Visual Role Selector (5 Role Terpisah) --}}
                <div>
                    <input type="hidden" name="role" :value="form.role">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#7A523B]">1. Pilih Peran Akun (Role)</label>
                    <div class="mt-2 grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-5" x-show="!editMode || form.role === 'kwarda' || form.role === 'panitia'">
                        <button type="button" @click="selectRole('kwarda')" class="cursor-pointer rounded-2xl border p-3 text-left transition" :class="form.role === 'kwarda' ? 'border-[#4A2C1D] bg-[#FAF8F5] ring-2 ring-[#4A2C1D]/20' : 'border-black/10 bg-white hover:border-[#D97706]'">
                            <p class="font-semibold text-[#4A2C1D]">Kwarda Aceh</p>
                            <p class="mt-0.5 text-[10px] leading-snug text-slate-500">Pengurus &amp; pemantau Kwarda.</p>
                        </button>
                        <button type="button" @click="selectRole('panitia')" class="cursor-pointer rounded-2xl border p-3 text-left transition" :class="form.role === 'panitia' ? 'border-[#B51F20] bg-[#FEF7F6] ring-2 ring-[#B51F20]/20' : 'border-black/10 bg-white hover:border-[#D97706]'">
                            <p class="font-semibold text-[#B51F20]">Panitia LT-IV</p>
                            <p class="mt-0.5 text-[10px] leading-snug text-slate-500">Pelaksana teknis &amp; verifikator.</p>
                        </button>
                        <button type="button" x-show="!editMode" @click="selectRole('juri')" class="cursor-pointer rounded-2xl border p-3 text-left transition" :class="form.role === 'juri' ? 'border-[#4A2C1D] bg-[#FAF8F5] ring-2 ring-[#4A2C1D]/20' : 'border-black/10 bg-white hover:border-[#D97706]'">
                            <p class="font-semibold text-[#4A2C1D]">Dewan Juri</p>
                            <p class="mt-0.5 text-[10px] leading-snug text-slate-500">Penilai lapangan multi-lomba.</p>
                        </button>
                        <button type="button" x-show="!editMode" @click="selectRole('kwarcab')" class="cursor-pointer rounded-2xl border p-3 text-left transition" :class="form.role === 'kwarcab' ? 'border-[#4A2C1D] bg-[#FAF8F5] ring-2 ring-[#4A2C1D]/20' : 'border-black/10 bg-white hover:border-[#D97706]'">
                            <p class="font-semibold text-[#4A2C1D]">Kwarcab</p>
                            <p class="mt-0.5 text-[10px] leading-snug text-slate-500">Operator 23 cabang (Pa &amp; Pi).</p>
                        </button>
                        <button type="button" x-show="!editMode" @click="selectRole('admin_it')" class="cursor-pointer rounded-2xl border p-3 text-left transition" :class="form.role === 'admin_it' ? 'border-[#4A2C1D] bg-[#FAF8F5] ring-2 ring-[#4A2C1D]/20' : 'border-black/10 bg-white hover:border-[#D97706]'">
                            <p class="font-semibold text-[#4A2C1D]">Admin IT</p>
                            <p class="mt-0.5 text-[10px] leading-snug text-slate-500">Kendali penuh sistem &amp; arsip.</p>
                        </button>
                    </div>
                </div>

                {{-- Step 2: Identitas & Kredensial --}}
                <div class="rounded-2xl border border-black/[0.08] bg-[#FCFBF9] p-4">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-[#7A523B]">Identitas &amp; Kredensial Login</p>
                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label class="block font-bold text-slate-700">Nama Lengkap</label>
                            <input name="name" x-model="form.name" required placeholder="Nama lengkap & gelar" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-white px-3 font-semibold text-[#1E293B]">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700">Email Login</label>
                            <input type="email" name="email" x-model="form.email" required placeholder="email@lt4aceh.id" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-white px-3 font-semibold text-[#1E293B]">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700">NTA / NIP</label>
                            <input name="identity_number" x-model="form.identity_number" placeholder="mis. NTA-0100-KW-010" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-white px-3 font-semibold text-[#1E293B]">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700">No. WhatsApp</label>
                            <input name="phone" x-model="form.phone" placeholder="0812-xxxx-xxxx" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-white px-3 font-semibold text-[#1E293B]">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700">Jabatan / Surat Tugas</label>
                            <input name="position" x-model="form.position" placeholder="mis. Koordinator Penilaian Dewan Juri" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-white px-3 font-semibold text-[#1E293B]">
                        </div>
                        <div>
                            <div class="flex items-center justify-between">
                                <label class="block font-bold text-slate-700" x-text="editMode ? 'Kata Sandi Baru (Opsional)' : 'Kata Sandi Sementara'"></label>
                                <button type="button" @click="generatePassword()" class="text-[10px] font-bold text-[#B45309] hover:underline">Buat Acak</button>
                            </div>
                            <div class="relative mt-1">
                                <input :type="showModalPass ? 'text' : 'password'" name="password" x-model="form.password" :placeholder="editMode ? 'Kosongkan jika tetap' : 'Kosongkan untuk sandi acak otomatis'" class="h-10 w-full rounded-xl border border-black/15 bg-white pl-3 pr-9 font-semibold text-[#1E293B]">
                                <button type="button" @click="showModalPass = !showModalPass" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-[#4A2C1D]">
                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                </button>
                            </div>
                            <label x-show="!editMode" class="mt-2 flex items-center gap-2 text-[11px] font-semibold text-slate-600">
                                <input type="checkbox" name="must_change_password" value="1" checked class="rounded border-slate-300 text-[#4A2C1D]">
                                <span>Wajib ganti kata sandi saat login pertama</span>
                            </label>
                        </div>
                        <div class="sm:col-span-2" x-show="form.role === 'kwarda' || form.role === 'panitia' || form.role === 'admin_it'">
                            <label class="block font-semibold text-slate-700">Penugasan Pos Hari-H (Opsional)</label>
                            <input name="assigned_post" x-model="form.assigned_post" placeholder="mis. Posko Utama Pidie / Lapangan Upacara" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-white px-3 font-medium text-[#1E293B]">
                        </div>
                    </div>
                </div>

                {{-- Pilihan Cabang Lomba jika role = juri --}}
                <template x-if="form.role === 'juri'">
                    <div class="rounded-2xl border border-black/[0.08] bg-[#FAF8F5] p-4">
                        <label class="block font-bold text-[#4A2C1D]">Penugasan Cabang Lomba Dewan Juri (Maks. 1 Lomba)</label>
                        <select name="competition_id" x-model="form.competition_id" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-white px-3 font-semibold text-[#1E293B]">
                            <option value="">Belum Ditugaskan (Tersedia / Standby)</option>
                            @foreach ($competitions as $c)
                                <option value="{{ $c['id'] }}">{{ $c['code'] }} — {{ $c['name'] }} ({{ $c['judges_count'] }}/5 Juri)</option>
                            @endforeach
                        </select>
                    </div>
                </template>

                {{-- Pilihan Kwarcab jika role = kwarcab --}}
                <template x-if="form.role === 'kwarcab' && !editMode">
                    <div class="rounded-2xl border border-black/[0.08] bg-[#FAF8F5] p-4">
                        <label class="block font-bold text-[#4A2C1D]">Pilih Kwarcab Asal Kontingen</label>
                        <select name="kwarcab_id" x-model="form.kwarcab_id" required class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-white px-3 font-semibold text-[#1E293B]">
                            <option value="">-- Pilih Kwarcab --</option>
                            @foreach ($kwarcabAccounts as $ka)
                                <option value="{{ $ka['id'] }}">{{ $ka['title'] }} ({{ $ka['code'] }})</option>
                            @endforeach
                        </select>
                    </div>
                </template>

                {{-- Step 3: Matriks Hak Akses Modul + Preset Tugas Cepat (Kwarda / Panitia) --}}
                <template x-if="form.role === 'kwarda' || form.role === 'panitia'">
                    <div class="rounded-2xl border border-black/[0.08] bg-[#FAF8F5] p-4">
                        <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                            <div>
                                <p class="font-semibold text-[#4A2C1D]" x-text="'Hak Akses Modul ' + (form.role === 'kwarda' ? 'Kwarda' : 'Panitia')"></p>
                                <p class="text-[11px] text-slate-500">Pilih preset tugas atau centang manual izin akses modul untuk akun ini.</p>
                            </div>
                            <span class="inline-flex w-fit rounded-full bg-[#4A2C1D] px-3 py-1 text-[10px] font-semibold text-[#FCD34D]" x-text="form.permissions.length + ' / {{ count($permissionCatalog) }} Modul Aktif'"></span>
                        </div>

                        <div class="mt-3 flex flex-wrap gap-1.5">
                            <button type="button" @click="applyPreset('verifikasi')" class="cursor-pointer rounded-full border border-black/10 bg-white px-3 py-1 text-[10px] font-semibold text-[#4A2C1D] hover:bg-[#4A2C1D] hover:text-white">Verifikasi Online</button>
                            <button type="button" @click="applyPreset('lapangan')" class="cursor-pointer rounded-full border border-black/10 bg-white px-3 py-1 text-[10px] font-semibold text-[#4A2C1D] hover:bg-[#4A2C1D] hover:text-white">Lapangan Hari-H</button>
                            <button type="button" @click="applyPreset('rundown')" class="cursor-pointer rounded-full border border-black/10 bg-white px-3 py-1 text-[10px] font-semibold text-[#B45309] hover:bg-[#4A2C1D] hover:text-[#FCD34D]">Penanggung Jawab Rundown</button>
                            <button type="button" @click="applyPreset('koordinator')" class="cursor-pointer rounded-full border border-black/10 bg-white px-3 py-1 text-[10px] font-semibold text-[#4A2C1D] hover:bg-[#4A2C1D] hover:text-white">Koordinator Lomba &amp; Juri</button>
                            <button type="button" @click="applyPreset('hakim')" class="cursor-pointer rounded-full border border-black/10 bg-white px-3 py-1 text-[10px] font-semibold text-[#15803D] hover:bg-[#15803D] hover:text-white">Dewan Hakim (Lihat Nama Juri)</button>
                            <button type="button" @click="applyPreset('all')" class="cursor-pointer rounded-full border border-amber-300 bg-amber-50 px-3 py-1 text-[10px] font-semibold text-[#92400E] hover:bg-[#F59E0B] hover:text-[#24130A]">Semua Akses</button>
                            <button type="button" @click="applyPreset('readonly')" class="cursor-pointer rounded-full border border-black/10 bg-white px-3 py-1 text-[10px] font-semibold text-slate-600 hover:bg-slate-200">Hanya Lihat</button>
                        </div>

                        <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
                            @foreach ($permissionCatalog as $permKey => $permMeta)
                                <label
                                    class="flex cursor-pointer items-start justify-between gap-2.5 rounded-xl border p-3 transition"
                                    :class="form.permissions.includes('{{ $permKey }}') ? 'border-[#4A2C1D] bg-white shadow-xs' : 'border-black/[0.06] bg-white/75 hover:border-[#D97706]'"
                                >
                                    <div class="flex items-start gap-2.5">
                                        <input
                                            type="checkbox"
                                            name="permissions[]"
                                            value="{{ $permKey }}"
                                            x-model="form.permissions"
                                            class="mt-0.5 rounded border-slate-300 text-[#4A2C1D]"
                                        >
                                        <div>
                                            <p class="font-bold text-[#1E293B]">{{ $permMeta['label'] }}</p>
                                            <p class="mt-0.5 text-[10px] leading-snug text-slate-500">{{ $permMeta['desc'] }}</p>
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </template>

                <template x-if="editMode">
                    <label class="flex items-center gap-2 font-semibold text-slate-700">
                        <input type="checkbox" name="is_active" value="1" x-model="form.is_active" class="rounded border-slate-300 text-[#4A2C1D]">
                        <span>Akun aktif dapat masuk portal</span>
                    </label>
                </template>

                <div class="flex justify-end gap-2 border-t border-black/[0.06] pt-3">
                    <button type="button" @click="userModalOpen = false" class="rounded-full border border-black/10 bg-white px-5 py-2 font-bold text-slate-600">Batal</button>
                    <button type="submit" class="rounded-full bg-[#4A2C1D] px-6 py-2 font-bold text-white hover:bg-[#3B2114]">Simpan Akun &amp; Izin</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function adminAkunManager() {
        const allPermKeys = @json(array_keys($permissionCatalog));

        return {
            tab: @json($initialTab),
            search: '',
            statusFilter: 'all',
            kwardaUsers: @json($kwardaUsers),
            panitiaUsers: @json($panitiaUsers),
            judgeUsers: @json($judgeUsers),
            kwarcabAccounts: @json($kwarcabAccounts),

            userModalOpen: false,
            editMode: false,
            showModalPass: false,
            form: {
                id: null,
                role: 'kwarda',
                name: '',
                email: '',
                identity_number: '',
                phone: '',
                position: '',
                assigned_post: '',
                password: '',
                kwarcab_id: '',
                competition_id: '',
                permissions: ['kelola_administrasi'],
                is_active: true,
            },

            matchesStatus(isActive) {
                if (this.statusFilter === 'active') return isActive === true;
                if (this.statusFilter === 'inactive') return isActive === false;
                return true;
            },

            get filteredKwarda() {
                const q = this.search.trim().toLowerCase();
                return this.kwardaUsers.filter((u) => {
                    if (!this.matchesStatus(!!u.is_active)) return false;
                    if (!q) return true;
                    return (u.name || '').toLowerCase().includes(q) || (u.email || '').toLowerCase().includes(q) || (u.position || '').toLowerCase().includes(q);
                });
            },

            get filteredPanitia() {
                const q = this.search.trim().toLowerCase();
                return this.panitiaUsers.filter((u) => {
                    if (!this.matchesStatus(!!u.is_active)) return false;
                    if (!q) return true;
                    return (u.name || '').toLowerCase().includes(q) || (u.email || '').toLowerCase().includes(q) || (u.position || '').toLowerCase().includes(q);
                });
            },

            get filteredJudges() {
                const q = this.search.trim().toLowerCase();
                return this.judgeUsers.filter((j) => {
                    if (!this.matchesStatus(!!j.is_active)) return false;
                    if (!q) return true;
                    return (j.name || '').toLowerCase().includes(q) || (j.email || '').toLowerCase().includes(q) || (j.assigned_competition_code || '').toLowerCase().includes(q);
                });
            },

            get filteredKwarcabs() {
                const q = this.search.trim().toLowerCase();
                return this.kwarcabAccounts.filter((k) => {
                    if (this.statusFilter === 'active' && (!k.user || !k.user.is_active)) return false;
                    if (this.statusFilter === 'inactive' && (!k.user || k.user.is_active)) return false;
                    if (!q) return true;
                    return (k.title || '').toLowerCase().includes(q) || (k.user?.email || '').toLowerCase().includes(q);
                });
            },

            selectRole(role) {
                this.form.role = role;
                if ((role === 'kwarda' || role === 'panitia') && this.form.permissions.length === 0) {
                    this.form.permissions = ['kelola_administrasi'];
                }
            },

            applyPreset(preset) {
                const map = {
                    verifikasi: ['kelola_administrasi', 'kelola_pendaftaran', 'kelola_publikasi'],
                    lapangan: ['kelola_administrasi'],
                    rundown: ['kelola_jadwal'],
                    koordinator: ['kelola_lomba', 'kelola_juri', 'kelola_jadwal', 'lihat_penilaian_juri'],
                    hakim: ['lihat_penilaian_juri'],
                    all: [...allPermKeys],
                    readonly: [],
                };
                this.form.permissions = [...(map[preset] || [])];
            },

            generatePassword() {
                const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
                let res = 'LT4-';
                for (let i = 0; i < 6; i++) {
                    res += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                this.form.password = res;
                this.showModalPass = true;
            },

            openCreateUser() {
                this.editMode = false;
                this.showModalPass = false;
                const defaultRole = this.tab === 'juri' ? 'juri' : (this.tab === 'kwarcab' ? 'kwarcab' : (this.tab === 'admin' ? 'admin_it' : (this.tab === 'panitia' ? 'panitia' : 'kwarda')));
                this.form = {
                    id: null,
                    role: defaultRole,
                    name: '',
                    email: '',
                    identity_number: '',
                    phone: '',
                    position: '',
                    assigned_post: '',
                    password: '',
                    kwarcab_id: '',
                    competition_id: '',
                    permissions: (defaultRole === 'kwarda' || defaultRole === 'panitia') ? ['kelola_administrasi'] : [],
                    is_active: true,
                };
                this.userModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            openCreateKwarcab(ka) {
                this.editMode = false;
                this.showModalPass = false;
                this.form = {
                    id: null,
                    role: 'kwarcab',
                    name: ka.contact_person || ka.title,
                    email: 'kwarcab' + ka.code + '@lt4aceh.id',
                    identity_number: '',
                    phone: '',
                    position: 'Sekretaris Kontingen ' + ka.title,
                    committee_type: 'panitia',
                    assigned_post: '',
                    password: '',
                    kwarcab_id: ka.id,
                    competition_id: '',
                    permissions: [],
                    is_active: true,
                };
                this.userModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            openEditUser(u) {
                this.editMode = true;
                this.showModalPass = false;
                this.form = {
                    id: u.id,
                    role: u.role,
                    name: u.name || '',
                    email: u.email || '',
                    identity_number: u.identity_number || '',
                    phone: u.phone || '',
                    position: u.position || '',
                    committee_type: u.committee_type || 'panitia',
                    assigned_post: u.assigned_post || '',
                    password: '',
                    kwarcab_id: u.kwarcab_id || '',
                    competition_id: u.competition_id || u.assigned_competition_id || '',
                    permissions: Array.isArray(u.permissions) ? [...u.permissions] : [],
                    is_active: u.is_active !== false,
                };
                this.userModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            }
        };
    }
</script>
@endpush
