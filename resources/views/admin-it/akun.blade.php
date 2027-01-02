@extends('layouts.admin-it')

@section('title', 'Akun & Hak Akses Pengguna · Admin IT')
@section('page-heading', 'Manajemen Akun & Struktur Panitia')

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
                    <p class="font-bold text-[#15803D]">Kredensial Akun Siap Dibagikan (Hanya Tampil Sekali)</p>
                    <p class="mt-1 font-semibold">{{ $cred['name'] }} · {{ $cred['role_label'] }}</p>
                    <div class="mt-2 flex flex-wrap gap-x-5 gap-y-1">
                        <span>Email: <strong>{{ $cred['email'] }}</strong></span>
                        <span>Kata Sandi Sementara: <strong class="rounded bg-white px-2 py-0.5 text-[#4A2C1D] ring-1 ring-emerald-200">{{ $cred['password'] }}</strong></span>
                        @if ($cred['must_change_password'])
                            <span class="font-semibold text-[#B45309]">Wajib ganti sandi saat login pertama</span>
                        @endif
                    </div>
                </div>
                <button
                    type="button"
                    @click="navigator.clipboard?.writeText(@js($waMessage)); window.Lt4Swal?.success('Pesan akses WhatsApp berhasil disalin.', 'Tersalin')"
                    class="inline-flex h-10 shrink-0 cursor-pointer items-center justify-center gap-1.5 rounded-xl bg-[#15803D] px-4 text-xs font-semibold text-white transition hover:brightness-110"
                >
                    <i data-lucide="copy" class="h-3.5 w-3.5"></i>
                    <span>Salin Pesan WhatsApp</span>
                </button>
            </div>
        </section>
    @endif

    {{-- HERO + KPI + TAB + FILTER --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.35)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="p-5 sm:p-6">
            <div class="flex flex-col justify-between gap-4 border-b border-white/10 pb-4 lg:flex-row lg:items-center">
                <div>
                    <h2 class="font-display text-2xl font-bold text-white sm:text-3xl">Manajemen Akun &amp; Struktur</h2>
                    <p class="mt-0.5 text-xs font-normal text-amber-100/80">
                        Kelola akun Kwarda, Panitia, struktur &amp; bidang kepanitiaan, Dewan Juri, 23 Kabupaten/Kota (Kwarcab), dan Admin IT.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" x-show="tab === 'struktur'" x-cloak @click="openCreateDivision()" class="inline-flex h-10 shrink-0 cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#F59E0B] px-4 text-xs font-semibold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                        <i data-lucide="plus" class="h-4 w-4"></i>
                        <span>Tambah Bidang</span>
                    </button>
                    <button type="button" x-show="tab !== 'struktur'" @click="openCreateUser()" class="inline-flex h-10 shrink-0 cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#F59E0B] px-4 text-xs font-semibold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                        <i data-lucide="user-plus" class="h-4 w-4"></i>
                        <span>Tambah Akun Baru</span>
                    </button>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-2.5 sm:grid-cols-3 lg:grid-cols-6">
                <button type="button" @click="tab = 'kwarda'" class="cursor-pointer rounded-2xl border p-3 text-left transition" :class="tab === 'kwarda' ? 'border-[#F59E0B]/70 bg-[#2B170D]' : 'border-white/15 bg-[#2B170D]/80 hover:bg-[#2B170D]'">
                    <p class="text-[11px] font-medium text-amber-100/80">Kwarda Aceh</p>
                    <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $stats['kwarda_count'] }}</p>
                </button>
                <button type="button" @click="tab = 'panitia'" class="cursor-pointer rounded-2xl border p-3 text-left transition" :class="tab === 'panitia' ? 'border-[#F59E0B]/70 bg-[#2B170D]' : 'border-white/15 bg-[#2B170D]/80 hover:bg-[#2B170D]'">
                    <p class="text-[11px] font-medium text-red-200">Panitia LT-IV</p>
                    <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $stats['panitia_count'] }}</p>
                </button>
                <button type="button" @click="tab = 'struktur'" class="cursor-pointer rounded-2xl border p-3 text-left transition" :class="tab === 'struktur' ? 'border-[#F59E0B]/70 bg-[#2B170D]' : 'border-white/15 bg-[#2B170D]/80 hover:bg-[#2B170D]'">
                    <p class="text-[11px] font-medium text-emerald-200">Bidang Panitia</p>
                    <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $stats['divisions_count'] ?? 0 }}</p>
                </button>
                <button type="button" @click="tab = 'juri'" class="cursor-pointer rounded-2xl border p-3 text-left transition" :class="tab === 'juri' ? 'border-[#F59E0B]/70 bg-[#2B170D]' : 'border-white/15 bg-[#2B170D]/80 hover:bg-[#2B170D]'">
                    <p class="text-[11px] font-medium text-amber-100/80">Dewan Juri</p>
                    <p class="mt-1 font-display text-2xl font-bold tabular-nums text-[#FCD34D]">{{ $stats['juri_count'] }}</p>
                </button>
                <button type="button" @click="tab = 'kwarcab'" class="cursor-pointer rounded-2xl border p-3 text-left transition" :class="tab === 'kwarcab' ? 'border-[#F59E0B]/70 bg-[#2B170D]' : 'border-white/15 bg-[#2B170D]/80 hover:bg-[#2B170D]'">
                    <p class="text-[11px] font-medium text-amber-100/80">Akun Kwarcab</p>
                    <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $stats['kwarcab_active_count'] }}<span class="text-sm font-normal text-amber-100/60">/23</span></p>
                </button>
                <button type="button" @click="tab = 'admin'" class="cursor-pointer rounded-2xl border p-3 text-left transition" :class="tab === 'admin' ? 'border-[#F59E0B]/70 bg-[#2B170D]' : 'border-white/15 bg-[#2B170D]/80 hover:bg-[#2B170D]'">
                    <p class="text-[11px] font-medium text-amber-100/80">Admin IT</p>
                    <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $stats['admin_count'] }}</p>
                </button>
            </div>

            <div class="mt-4 flex flex-col justify-between gap-3 lg:flex-row lg:items-center">
                <div class="inline-flex flex-wrap gap-1 rounded-2xl border border-white/15 bg-black/25 p-1">
                    <button type="button" @click="tab = 'kwarda'" class="cursor-pointer rounded-xl px-3 py-2 text-xs font-semibold transition" :class="tab === 'kwarda' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/85 hover:text-white'">
                        Kwarda ({{ $stats['kwarda_count'] }})
                    </button>
                    <button type="button" @click="tab = 'panitia'" class="cursor-pointer rounded-xl px-3 py-2 text-xs font-semibold transition" :class="tab === 'panitia' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/85 hover:text-white'">
                        Panitia ({{ $stats['panitia_count'] }})
                    </button>
                    <button type="button" @click="tab = 'struktur'" class="cursor-pointer rounded-xl px-3 py-2 text-xs font-semibold transition" :class="tab === 'struktur' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/85 hover:text-white'">
                        Struktur &amp; Bidang ({{ $stats['divisions_count'] ?? 0 }})
                    </button>
                    <button type="button" @click="tab = 'juri'" class="cursor-pointer rounded-xl px-3 py-2 text-xs font-semibold transition" :class="tab === 'juri' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/85 hover:text-white'">
                        Dewan Juri ({{ $stats['juri_count'] }})
                    </button>
                    <button type="button" @click="tab = 'kwarcab'" class="cursor-pointer rounded-xl px-3 py-2 text-xs font-semibold transition" :class="tab === 'kwarcab' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/85 hover:text-white'">
                        23 Kwarcab ({{ $stats['kwarcab_active_count'] }}/23)
                    </button>
                    <button type="button" @click="tab = 'admin'" class="cursor-pointer rounded-xl px-3 py-2 text-xs font-semibold transition" :class="tab === 'admin' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/85 hover:text-white'">
                        Admin IT ({{ $stats['admin_count'] }})
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-2" x-show="tab !== 'struktur'">
                    <select x-model="statusFilter" class="h-9 rounded-xl border border-white/15 bg-black/25 px-3 text-xs font-semibold text-white focus:border-[#F59E0B] focus:outline-none">
                        <option value="all" class="text-slate-900">Semua Status</option>
                        <option value="active" class="text-slate-900">Aktif Saja</option>
                        <option value="inactive" class="text-slate-900">Nonaktif Saja</option>
                    </select>

                    <div class="relative w-full sm:w-60">
                        <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-amber-100/60"></i>
                        <input type="text" x-model="search" placeholder="Cari nama, email, kwarcab..." class="h-9 w-full rounded-xl border border-white/15 bg-black/25 pl-8.5 pr-3 text-xs font-medium text-white placeholder:text-amber-100/60 focus:border-[#F59E0B] focus:outline-none">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- TAB 1 & TAB 2: KWARDA & PANITIA --}}
    <section x-show="tab === 'kwarda' || tab === 'panitia'" class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="h-1 w-full bg-gradient-to-r from-[#4A2C1D] via-[#B51F20] to-[#F59E0B]"></div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-[#EFE6DC] bg-[#FAF8F5] text-[10px] font-semibold uppercase tracking-[0.12em] text-[#7A523B]">
                    <tr>
                        <th class="px-6 py-3.5">Nama &amp; Struktur</th>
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
                                <div class="mt-1.5 flex flex-wrap gap-1" x-show="u.committee_structure || u.committee_division">
                                    <span x-show="u.committee_structure" class="rounded-md bg-amber-50 px-2 py-0.5 text-[10px] font-semibold text-[#92400E] ring-1 ring-amber-200" x-text="u.committee_structure"></span>
                                    <span x-show="u.committee_division" class="rounded-md bg-[#F5EFE9] px-2 py-0.5 text-[10px] font-semibold text-[#4A2C1D]" x-text="u.committee_division"></span>
                                </div>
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
                                <div class="inline-flex flex-nowrap items-center justify-end gap-1.5 whitespace-nowrap">
                                    <button type="button" @click="openEditUser(u)" class="inline-flex h-8.5 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-3 text-[11px] font-semibold text-[#4A2C1D] transition hover:bg-[#4A2C1D] hover:text-white">
                                        Edit &amp; Akses
                                    </button>
                                    <form method="POST" :action="'/admin/akun/' + u.id + '/reset-password'" class="inline-flex shrink-0" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Reset Kata Sandi?', text: 'Sistem akan membuat kata sandi sementara acak baru untuk ' + u.email + ' dan mewajibkan ganti sandi saat login berikutnya.' })">
                                        @csrf
                                        <button type="submit" class="inline-flex h-8.5 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-[11px] font-semibold text-slate-700 hover:bg-white">Reset Sandi</button>
                                    </form>
                                    <form method="POST" :action="'/admin/akun/' + u.id" class="inline-flex shrink-0" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Arsipkan Akun?', text: 'Akun ' + u.name + ' akan dipindahkan ke Arsip / Sampah.', confirmText: 'Ya, Arsipkan', danger: true })">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex h-8.5 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-red-200 bg-red-50 px-3 text-[11px] font-semibold text-red-700 hover:bg-red-600 hover:text-white">Arsipkan</button>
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

    {{-- TAB STRUKTUR & BIDANG PANITIA --}}
    <section x-show="tab === 'struktur'" x-cloak class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        @if (! ($divisionsTableReady ?? true))
            <div class="border-b border-amber-200 bg-amber-50 px-6 py-3.5 text-xs font-semibold text-[#92400E]">
                Tabel struktur &amp; bidang panitia belum tersedia pada database. Jalankan <code class="rounded bg-amber-100 px-1.5 py-0.5 font-mono">php artisan migrate</code> agar fitur ini dapat digunakan.
            </div>
        @endif
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#EFE6DC] bg-[#FAF8F5] px-6 py-4">
            <div>
                <h3 class="font-display text-base font-bold text-[#3B2114]">Struktur &amp; Bidang Panitia</h3>
                <p class="mt-0.5 text-xs text-slate-600">Daftar bidang ini muncul sebagai pilihan saat Admin IT membuat akun Panitia dan saat Panitia melengkapi profil.</p>
            </div>
            <button type="button" @click="openCreateDivision()" class="inline-flex h-9 cursor-pointer items-center justify-center gap-1.5 rounded-xl bg-[#4A2C1D] px-4 text-xs font-semibold text-[#FCD34D] transition hover:bg-[#3B2114]">
                <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                <span>Tambah Bidang</span>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-[#EFE6DC] bg-white text-[10px] font-semibold uppercase tracking-[0.12em] text-[#7A523B]">
                    <tr>
                        <th class="px-6 py-3">Urut</th>
                        <th class="px-4 py-3">Nama Bidang</th>
                        <th class="px-4 py-3">Kelompok Struktur</th>
                        <th class="px-4 py-3">Deskripsi</th>
                        <th class="px-4 py-3 text-center">Anggota</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1EAE1]">
                    <template x-for="d in divisions" :key="'div-'+d.id">
                        <tr class="hover:bg-[#FAF8F5]/70">
                            <td class="px-6 py-3.5 font-semibold tabular-nums text-[#7A523B]" x-text="d.sort_order"></td>
                            <td class="px-4 py-3.5 text-sm font-semibold text-[#2E1A0F]" x-text="d.name"></td>
                            <td class="px-4 py-3.5">
                                <span class="rounded-full bg-[#FAF8F5] px-2.5 py-0.5 text-[11px] font-semibold text-[#4A2C1D] ring-1 ring-[#E7DDD3]" x-text="d.structure_group"></span>
                            </td>
                            <td class="max-w-xs px-4 py-3.5 text-slate-600" x-text="d.description || '—'"></td>
                            <td class="px-4 py-3.5 text-center font-semibold tabular-nums text-[#3B2114]" x-text="d.members_count"></td>
                            <td class="px-4 py-3.5">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold" :class="d.is_active ? 'bg-emerald-50 text-[#15803D]' : 'bg-slate-100 text-slate-600'" x-text="d.is_active ? 'Aktif' : 'Nonaktif'"></span>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <div class="inline-flex flex-nowrap items-center justify-end gap-1.5 whitespace-nowrap">
                                    <button type="button" @click="openEditDivision(d)" class="inline-flex h-8.5 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-3 text-[11px] font-semibold text-[#4A2C1D] hover:bg-[#FAF8F5]">Edit</button>
                                    <form method="POST" :action="'/admin/akun/bidang/' + d.id" class="inline-flex" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Hapus Bidang?', text: 'Bidang ' + d.name + ' akan dihapus dari daftar struktur panitia.', confirmText: 'Ya, Hapus', danger: true })">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex h-8.5 cursor-pointer items-center justify-center rounded-xl border border-red-200 bg-red-50 px-3 text-[11px] font-semibold text-red-700 hover:bg-red-600 hover:text-white">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="divisions.length === 0" x-cloak>
                        <td colspan="7" class="px-6 py-10 text-center text-xs font-medium text-slate-500">
                            Belum ada bidang panitia. Klik <strong>Tambah Bidang</strong> untuk menambahkan.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    {{-- TAB DEWAN JURI --}}
    <section x-show="tab === 'juri'" x-cloak class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-[#EFE6DC] bg-[#FAF8F5] text-[10px] font-semibold uppercase tracking-[0.12em] text-[#7A523B]">
                    <tr>
                        <th class="px-6 py-3.5">Dewan Juri &amp; Email</th>
                        <th class="px-4 py-3.5">NTA &amp; Kontak</th>
                        <th class="px-4 py-3.5">Cabang Lomba</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi Admin IT</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F1EAE1]">
                    <template x-for="j in filteredJudges" :key="'ajr-'+j.id">
                        <tr class="hover:bg-[#FAF8F5]/70">
                            <td class="px-6 py-4">
                                <p class="text-sm font-semibold text-[#1E293B]" x-text="j.name"></p>
                                <p class="mt-0.5 text-[11px] text-slate-500" x-text="j.email"></p>
                            </td>
                            <td class="px-4 py-4">
                                <p class="font-semibold text-[#4A2C1D]" x-text="j.identity_number || '-'"></p>
                                <p class="text-[11px] text-slate-500" x-text="j.phone || '-'"></p>
                            </td>
                            <td class="px-4 py-4">
                                <template x-if="j.assigned_competitions_summary">
                                    <span class="rounded-full bg-[#FAF8F5] px-3 py-1 font-semibold text-[#4A2C1D] ring-1 ring-black/[0.08]" x-text="j.assigned_competitions_summary"></span>
                                </template>
                                <template x-if="!j.assigned_competition_id">
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 font-semibold text-[#15803D]">Tersedia / Standby</span>
                                </template>
                            </td>
                            <td class="px-4 py-4">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold" :class="j.is_active ? 'bg-emerald-50 text-[#15803D]' : 'bg-red-50 text-red-700'" x-text="j.is_active ? 'Aktif' : 'Nonaktif'"></span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex flex-nowrap items-center justify-end gap-1.5 whitespace-nowrap">
                                    <button type="button" @click="openEditUser({ ...j, role: 'juri', competition_id: j.assigned_competition_id || '' })" class="inline-flex h-8.5 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-3 text-[11px] font-semibold text-[#4A2C1D] hover:bg-[#4A2C1D] hover:text-white">Edit</button>
                                    <form method="POST" :action="'/admin/akun/' + j.id + '/reset-password'" class="inline-flex" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Reset Sandi Juri?', text: 'Sistem akan membuat kata sandi sementara acak baru untuk ' + j.email + '.' })">
                                        @csrf
                                        <button type="submit" class="inline-flex h-8.5 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-[11px] font-semibold text-slate-700">Reset Sandi</button>
                                    </form>
                                    <form method="POST" :action="'/admin/akun/' + j.id" class="inline-flex" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Arsipkan Akun Juri?', text: 'Akun juri ' + j.name + ' akan dipindahkan ke Arsip / Sampah.', confirmText: 'Ya, Arsipkan', danger: true })">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex h-8.5 cursor-pointer items-center justify-center rounded-xl border border-red-200 bg-red-50 px-3 text-[11px] font-semibold text-red-700 hover:bg-red-600 hover:text-white">Arsipkan</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </section>

    {{-- TAB 23 AKUN KWARCAB --}}
    <section x-show="tab === 'kwarcab'" x-cloak class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
        <div class="divide-y divide-[#F1EAE1]">
            <template x-for="ka in filteredKwarcabs" :key="'akc-'+ka.id">
                <div class="flex flex-col justify-between gap-3 px-6 py-4 text-xs sm:flex-row sm:items-center">
                    <div>
                        <p class="text-sm font-semibold text-[#1E293B]" x-text="ka.title + ' · ID ' + ka.code"></p>
                        <template x-if="ka.user">
                            <p class="mt-0.5 text-[11px] text-slate-500" x-text="ka.user.name + ' · ' + ka.user.email + ' · ' + (ka.user.is_active ? 'Aktif' : 'Nonaktif')"></p>
                        </template>
                        <template x-if="!ka.user">
                            <p class="mt-0.5 text-[11px] font-semibold text-amber-700">Belum memiliki akun kontingen (1 Kabupaten/Kota = 1 akun Putra &amp; Putri)</p>
                        </template>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <template x-if="ka.user">
                            <div class="inline-flex flex-nowrap items-center gap-1.5 whitespace-nowrap">
                                <button type="button" @click="openEditUser({ ...ka.user, role: 'kwarcab', kwarcab_id: ka.id })" class="inline-flex h-8.5 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-3 text-[11px] font-semibold text-[#4A2C1D] hover:bg-[#4A2C1D] hover:text-white">Edit</button>
                                <form method="POST" :action="'/admin/akun/' + ka.user.id + '/reset-password'" class="inline-flex" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Reset Kata Sandi?', text: 'Buat kata sandi sementara baru untuk ' + ka.user.email + '.' })">
                                    @csrf
                                    <button type="submit" class="inline-flex h-8.5 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-[11px] font-semibold text-slate-700">Reset Sandi</button>
                                </form>
                                <form method="POST" :action="'/admin/akun/' + ka.user.id + '/toggle'" class="inline-flex" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Ubah Status Akun?', text: 'Status aktif akun ' + ka.user.email + ' akan diubah.' })">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex h-8.5 cursor-pointer items-center justify-center rounded-xl px-3 text-[11px] font-semibold" :class="ka.user.is_active ? 'bg-amber-50 text-[#B45309]' : 'bg-emerald-50 text-[#15803D]'" x-text="ka.user.is_active ? 'Nonaktifkan' : 'Aktifkan'"></button>
                                </form>
                                <form method="POST" :action="'/admin/akun/' + ka.user.id" class="inline-flex" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Arsipkan Akun Kwarcab?', text: 'Akun ' + ka.user.email + ' akan diarsipkan.', confirmText: 'Ya, Arsipkan', danger: true })">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex h-8.5 cursor-pointer items-center justify-center rounded-xl border border-red-200 bg-red-50 px-3 text-[11px] font-semibold text-red-700 hover:bg-red-600 hover:text-white">Arsipkan</button>
                                </form>
                            </div>
                        </template>
                        <template x-if="!ka.user">
                            <button type="button" @click="openCreateKwarcab(ka)" class="inline-flex h-9 cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-4 text-[11px] font-semibold text-white hover:bg-[#3B2114]">
                                Buat Akun
                            </button>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </section>

    {{-- TAB ADMIN IT --}}
    <section x-show="tab === 'admin'" x-cloak class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
        <div class="divide-y divide-[#F1EAE1]">
            @foreach ($adminUsers as $adm)
                <div class="flex flex-col justify-between gap-3 px-6 py-4 text-xs sm:flex-row sm:items-center">
                    <div>
                        <p class="text-sm font-semibold text-[#1E293B]">{{ $adm['name'] }}</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">{{ $adm['email'] }} · {{ $adm['position'] ?: 'Admin IT LT4' }}</p>
                    </div>
                    <div class="inline-flex items-center gap-1.5">
                        <button type="button" @click="openEditUser({{ Js::from($adm) }})" class="inline-flex h-8.5 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-3 text-[11px] font-semibold text-[#4A2C1D] hover:bg-[#4A2C1D] hover:text-white">Edit</button>
                        @if ($adm['id'] !== auth()->id())
                            <form method="POST" action="{{ route('admin.akun.destroy', $adm['id']) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Arsipkan Admin IT?', text: 'Akun {{ $adm['name'] }} akan dipindahkan ke Arsip.', confirmText: 'Ya, Arsipkan', danger: true })">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex h-8.5 cursor-pointer items-center justify-center rounded-xl border border-red-200 bg-red-50 px-3 text-[11px] font-semibold text-red-700 hover:bg-red-600 hover:text-white">Arsipkan</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- MODAL TAMBAH / EDIT AKUN (LEBAR, GRID HEMAT, STICKY FOOTER) --}}
    <template x-teleport="body">
        <div x-show="userModalOpen" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-[#24130A]/60 p-3 backdrop-blur-sm sm:p-6" @click.self="userModalOpen = false" @keydown.escape.window="userModalOpen = false">
            <div role="dialog" aria-modal="true" class="flex max-h-[calc(100dvh-2rem)] min-h-0 w-full max-w-3xl flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-[#F7F4F0] shadow-2xl">
                <div class="flex shrink-0 items-center justify-between border-b border-[#E7DDD3] bg-white px-6 py-4">
                    <h3 class="font-display text-lg font-bold tracking-tight text-[#3B2114]" x-text="editMode ? 'Edit Akun & Hak Akses' : 'Tambah Akun Pengguna Baru'"></h3>
                    <button type="button" @click="userModalOpen = false" aria-label="Tutup modal akun" class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-[#EDE7E0] text-[#4A2C1D] transition hover:bg-[#E2D6CA]">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <form
                    method="POST"
                    :action="editMode ? '/admin/akun/' + form.id : '{{ route('admin.akun.pengguna.store') }}'"
                    @submit.prevent="lt4ConfirmSubmit($event, { title: editMode ? 'Simpan Perubahan Akun?' : 'Buat Akun Pengguna?', text: 'Data login dan hak akses modul akan langsung aktif.' })"
                    class="flex min-h-0 flex-1 flex-col"
                >
                    @csrf
                    <template x-if="editMode"><input type="hidden" name="_method" value="PUT"></template>
                    <template x-if="!editMode"><input type="hidden" name="must_change_password" value="1"></template>

                    <div class="min-h-0 flex-1 space-y-4 overflow-y-auto p-5 text-xs sm:p-6">
                        {{-- Pilihan Role --}}
                        <div x-show="!editMode || form.role === 'kwarda' || form.role === 'panitia'">
                            <input type="hidden" name="role" :value="form.role">
                            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                                <button type="button" @click="selectRole('kwarda')" class="cursor-pointer rounded-xl border px-3 py-2 text-center text-xs font-semibold transition" :class="form.role === 'kwarda' ? 'border-[#4A2C1D] bg-[#4A2C1D] text-white' : 'border-[#D8C9BA] bg-white text-[#4A2C1D] hover:border-[#D97706]'">Kwarda</button>
                                <button type="button" @click="selectRole('panitia')" class="cursor-pointer rounded-xl border px-3 py-2 text-center text-xs font-semibold transition" :class="form.role === 'panitia' ? 'border-[#B51F20] bg-[#B51F20] text-white' : 'border-[#D8C9BA] bg-white text-[#B51F20] hover:border-[#D97706]'">Panitia</button>
                                <button type="button" x-show="!editMode" @click="selectRole('juri')" class="cursor-pointer rounded-xl border px-3 py-2 text-center text-xs font-semibold transition" :class="form.role === 'juri' ? 'border-[#4A2C1D] bg-[#4A2C1D] text-white' : 'border-[#D8C9BA] bg-white text-[#4A2C1D] hover:border-[#D97706]'">Dewan Juri</button>
                                <button type="button" x-show="!editMode" @click="selectRole('kwarcab')" class="cursor-pointer rounded-xl border px-3 py-2 text-center text-xs font-semibold transition" :class="form.role === 'kwarcab' ? 'border-[#4A2C1D] bg-[#4A2C1D] text-white' : 'border-[#D8C9BA] bg-white text-[#4A2C1D] hover:border-[#D97706]'">Kwarcab</button>
                            </div>
                        </div>

                        {{-- Kredensial & Identitas Utama (Grid 2 Kolom Padat) --}}
                        <div class="grid grid-cols-1 gap-3 rounded-[22px] border border-[#E7DDD3] bg-white p-4 shadow-xs sm:grid-cols-2">
                            <div>
                                <label class="block font-semibold text-slate-700">Nama Lengkap <span class="text-[#B51F20]">*</span></label>
                                <input name="name" x-model="form.name" required placeholder="Nama lengkap & gelar" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#1E293B]">
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700">Email Login <span class="text-[#B51F20]">*</span></label>
                                <input type="email" name="email" x-model="form.email" required placeholder="email@lt4aceh.id" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#1E293B]">
                            </div>

                            <div class="sm:col-span-2">
                                <div class="flex items-center justify-between">
                                    <label class="block font-semibold text-slate-700" x-text="editMode ? 'Kata Sandi Baru (Opsional)' : 'Kata Sandi Sementara'"></label>
                                    <button type="button" @click="generatePassword()" class="cursor-pointer text-[11px] font-semibold text-[#B45309] hover:underline">Buat Acak</button>
                                </div>
                                <div class="relative mt-1">
                                    <input :type="showModalPass ? 'text' : 'password'" name="password" x-model="form.password" :placeholder="editMode ? 'Kosongkan jika tetap' : 'Kosongkan untuk sandi acak otomatis'" class="h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] pl-3 pr-9 text-sm font-medium text-[#1E293B]">
                                    <button type="button" @click="showModalPass = !showModalPass" class="absolute inset-y-0 right-0 flex cursor-pointer items-center pr-3 text-slate-400 hover:text-[#4A2C1D]" aria-label="Tampilkan sandi">
                                        <i data-lucide="eye" class="h-4 w-4"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Pilih Kabupaten / Kota Unik untuk Role Kwarcab --}}
                            <template x-if="form.role === 'kwarcab' && !editMode">
                                <div class="sm:col-span-2">
                                    <label class="block font-semibold text-[#4A2C1D]">Kabupaten / Kota (ID Kontingen Unik) <span class="text-[#B51F20]">*</span></label>
                                    <select name="kwarcab_id" x-model="form.kwarcab_id" required class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#1E293B]">
                                        <option value="">-- Pilih Kabupaten / Kota --</option>
                                        <template x-for="ka in kwarcabAccounts" :key="'opt-kw-'+ka.id">
                                            <option :value="ka.id" :disabled="!!ka.user" x-text="ka.title + ' (ID ' + ka.code + ')' + (ka.user ? ' — Sudah memiliki akun' : '')"></option>
                                        </template>
                                    </select>
                                    <p class="mt-1 text-[11px] text-slate-500">1 Kabupaten/Kota hanya dapat memiliki 1 akun kontingen Putra &amp; Putri.</p>
                                </div>
                            </template>

                            {{-- Struktur & Bidang Panitia --}}
                            <template x-if="form.role === 'panitia'">
                                <div>
                                    <label class="block font-semibold text-slate-700">Struktur Kepanitiaan</label>
                                    <select name="committee_structure" x-model="form.committee_structure" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#1E293B]">
                                        <option value="">-- Pilih Struktur --</option>
                                        <template x-for="st in structures" :key="'st-opt-'+st">
                                            <option :value="st" x-text="st"></option>
                                        </template>
                                    </select>
                                </div>
                            </template>
                            <template x-if="form.role === 'panitia'">
                                <div>
                                    <label class="block font-semibold text-slate-700">Bidang Panitia</label>
                                    <select name="committee_division" x-model="form.committee_division" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#1E293B]">
                                        <option value="">-- Pilih Bidang --</option>
                                        <template x-for="dv in activeDivisions" :key="'dv-opt-'+dv.id">
                                            <option :value="dv.name" x-text="dv.name"></option>
                                        </template>
                                    </select>
                                </div>
                            </template>
                        </div>

                        {{-- Hak Akses Modul (Kwarda / Panitia) --}}
                        <template x-if="form.role === 'kwarda' || form.role === 'panitia'">
                            <div class="rounded-[22px] border border-[#E7DDD3] bg-white p-4 shadow-xs">
                                <p class="font-semibold text-[#4A2C1D]">Hak Akses yang Diberikan</p>
                                <div class="mt-2.5 grid grid-cols-1 gap-2 sm:grid-cols-2">
                                    @foreach ($permissionCatalog as $permKey => $permMeta)
                                        <label
                                            class="flex cursor-pointer items-start gap-2.5 rounded-xl border p-2.5 transition"
                                            :class="form.permissions.includes('{{ $permKey }}') ? 'border-[#4A2C1D] bg-[#FAF8F5]' : 'border-[#EFE6DC] bg-white hover:border-[#D97706]'"
                                        >
                                            <input type="checkbox" name="permissions[]" value="{{ $permKey }}" x-model="form.permissions" class="mt-0.5 rounded border-slate-300 text-[#4A2C1D]">
                                            <div class="min-w-0">
                                                <p class="font-semibold text-[#1E293B]">{{ $permMeta['label'] }}</p>
                                                <p class="mt-0.5 text-[10px] leading-snug text-slate-500">{{ $permMeta['desc'] }}</p>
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
                    </div>

                    <div class="flex shrink-0 items-center justify-end gap-2.5 border-t border-[#E7DDD3] bg-white px-6 py-3.5">
                        <button type="button" @click="userModalOpen = false" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-5 text-xs font-semibold text-[#2E1A0F] transition hover:bg-[#FAF8F5]">Batal</button>
                        <button type="submit" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-6 text-xs font-semibold text-white transition hover:bg-[#3B2114]">Simpan Akun</button>
                    </div>
                </form>
            </div>
        </div>
    </template>

    {{-- MODAL TAMBAH / EDIT BIDANG PANITIA --}}
    <template x-teleport="body">
        <div x-show="divisionModalOpen" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-[#24130A]/60 p-3 backdrop-blur-sm sm:p-6" @click.self="divisionModalOpen = false" @keydown.escape.window="divisionModalOpen = false">
            <div role="dialog" aria-modal="true" class="flex max-h-[calc(100dvh-2rem)] w-full max-w-2xl flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-[#F7F4F0] shadow-2xl">
                <div class="flex shrink-0 items-center justify-between border-b border-[#E7DDD3] bg-white px-6 py-4">
                    <h3 class="font-display text-lg font-bold tracking-tight text-[#3B2114]" x-text="divisionEditMode ? 'Edit Bidang Panitia' : 'Tambah Bidang Panitia'"></h3>
                    <button type="button" @click="divisionModalOpen = false" aria-label="Tutup modal bidang" class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-[#EDE7E0] text-[#4A2C1D] transition hover:bg-[#E2D6CA]">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <form method="POST" :action="divisionEditMode ? '/admin/akun/bidang/' + divisionForm.id : '{{ route('admin.akun.bidang.store') }}'" class="flex flex-col">
                    @csrf
                    <template x-if="divisionEditMode"><input type="hidden" name="_method" value="PUT"></template>

                    <div class="p-5 sm:p-6">
                        <div class="grid grid-cols-1 gap-3.5 rounded-[22px] border border-[#E7DDD3] bg-white p-5 text-xs shadow-xs sm:grid-cols-2">
                            <div>
                                <label class="block font-semibold text-slate-700">Nama Bidang <span class="text-[#B51F20]">*</span></label>
                                <input name="name" x-model="divisionForm.name" required placeholder="mis. Perlombaan & Penjurian" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#1E293B]">
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700">Kelompok Struktur <span class="text-[#B51F20]">*</span></label>
                                <select name="structure_group" x-model="divisionForm.structure_group" required class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#1E293B]">
                                    <option value="Pimpinan">Pimpinan</option>
                                    <option value="Bidang Operasional">Bidang Operasional</option>
                                    <option value="Bidang Teknis">Bidang Teknis</option>
                                    <option value="Bidang Pendukung">Bidang Pendukung</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700">Urutan Tampil</label>
                                <input type="number" name="sort_order" x-model="divisionForm.sort_order" min="1" max="999" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium tabular-nums text-[#1E293B]">
                            </div>
                            <div class="flex items-end pb-2">
                                <label class="flex cursor-pointer items-center gap-2 font-semibold text-slate-700">
                                    <input type="checkbox" name="is_active" value="1" x-model="divisionForm.is_active" class="rounded border-slate-300 text-[#4A2C1D]">
                                    <span>Bidang aktif digunakan</span>
                                </label>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-slate-700">Deskripsi Tugas <span class="font-normal text-slate-500">(Opsional)</span></label>
                                <textarea name="description" x-model="divisionForm.description" rows="2" placeholder="Ringkasan ruang lingkup bidang..." class="mt-1 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] p-3 text-sm font-medium text-[#1E293B]"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center justify-end gap-2.5 border-t border-[#E7DDD3] bg-white px-6 py-3.5">
                        <button type="button" @click="divisionModalOpen = false" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-5 text-xs font-semibold text-[#2E1A0F] transition hover:bg-[#FAF8F5]">Batal</button>
                        <button type="submit" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-6 text-xs font-semibold text-white transition hover:bg-[#3B2114]">Simpan Bidang</button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>
@endsection

@push('scripts')
<script>
    function adminAkunManager() {
        return {
            tab: @json($initialTab),
            search: '',
            statusFilter: 'all',
            kwardaUsers: @json($kwardaUsers),
            panitiaUsers: @json($panitiaUsers),
            judgeUsers: @json($judgeUsers),
            kwarcabAccounts: @json($kwarcabAccounts),
            divisions: @json($committeeDivisions ?? []),
            structures: @json($committeeStructures ?? []),

            userModalOpen: false,
            editMode: false,
            showModalPass: false,
            form: {
                id: null,
                role: 'kwarda',
                name: '',
                email: '',
                password: '',
                kwarcab_id: '',
                committee_structure: '',
                committee_division: '',
                permissions: ['kelola_administrasi'],
                is_active: true,
            },

            divisionModalOpen: false,
            divisionEditMode: false,
            divisionForm: {
                id: null,
                name: '',
                structure_group: 'Bidang Operasional',
                sort_order: 1,
                description: '',
                is_active: true,
            },

            get activeDivisions() {
                return this.divisions.filter((d) => d.is_active);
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
                    return (u.name || '').toLowerCase().includes(q)
                        || (u.email || '').toLowerCase().includes(q)
                        || (u.committee_structure || '').toLowerCase().includes(q)
                        || (u.committee_division || '').toLowerCase().includes(q);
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
                const defaultRole = this.tab === 'juri' ? 'juri' : (this.tab === 'kwarcab' ? 'kwarcab' : (this.tab === 'panitia' ? 'panitia' : 'kwarda'));
                this.form = {
                    id: null,
                    role: defaultRole,
                    name: '',
                    email: '',
                    password: '',
                    kwarcab_id: '',
                    committee_structure: '',
                    committee_division: '',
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
                    password: '',
                    kwarcab_id: ka.id,
                    committee_structure: '',
                    committee_division: '',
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
                    password: '',
                    kwarcab_id: u.kwarcab_id || '',
                    committee_structure: u.committee_structure || '',
                    committee_division: u.committee_division || '',
                    permissions: Array.isArray(u.permissions) ? [...u.permissions] : [],
                    is_active: u.is_active !== false,
                };
                this.userModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            openCreateDivision() {
                this.divisionEditMode = false;
                this.divisionForm = {
                    id: null,
                    name: '',
                    structure_group: 'Bidang Operasional',
                    sort_order: this.divisions.length + 1,
                    description: '',
                    is_active: true,
                };
                this.divisionModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            openEditDivision(d) {
                this.divisionEditMode = true;
                this.divisionForm = {
                    id: d.id,
                    name: d.name || '',
                    structure_group: d.structure_group || 'Bidang Operasional',
                    sort_order: d.sort_order || 1,
                    description: d.description || '',
                    is_active: d.is_active !== false,
                };
                this.divisionModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            }
        };
    }
</script>
@endpush
