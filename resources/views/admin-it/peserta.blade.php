@extends('layouts.admin-it')

@section('title', 'Manajemen Regu · Admin IT')
@section('page-heading', 'Manajemen Regu')

@section('content')
@php
    $totalTeams = count($teams);
    $putraTeams = collect($teams)->where('gender', 'putra')->count();
    $putriTeams = collect($teams)->where('gender', 'putri')->count();
    $totalParticipants = count($participants);
@endphp
<div x-data="adminReguManager()" class="space-y-6 font-[Figtree]">

    {{-- HERO SERAGAM + 4 KPI --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_45px_-26px_rgba(36,19,10,0.4)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="px-5 py-5 sm:px-7 sm:py-6">
            <div class="flex flex-col justify-between gap-4 border-b border-white/15 pb-4 lg:flex-row lg:items-center lg:pb-5">
                <div>
                    <h2 class="font-display text-2xl font-bold leading-tight tracking-tight text-white sm:text-[1.95rem]">Manajemen Regu</h2>
                    <p class="mt-1.5 text-xs font-medium text-amber-100/85 sm:text-sm">
                        Cari kontingen dan buka regu untuk melihat atau memperbarui biodata siswa serta data regu.
                    </p>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-2.5 sm:gap-3 lg:grid-cols-4">
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                    <p class="text-[11px] font-medium text-amber-100/85">Total Regu</p>
                    <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $totalTeams }}</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                    <p class="text-[11px] font-medium text-amber-100/85">Regu Putra</p>
                    <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $putraTeams }}</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                    <p class="text-[11px] font-medium text-amber-100/85">Regu Putri</p>
                    <p class="mt-1 font-display text-2xl font-bold tabular-nums text-[#FCD34D]">{{ $putriTeams }}</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                    <p class="text-[11px] font-medium text-emerald-300">Total Peserta</p>
                    <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $totalParticipants }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- TABEL MANAJEMEN REGU (DEFAULT TUNGGAL) --}}
    <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="flex flex-col justify-between gap-3 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4 lg:flex-row lg:items-center sm:px-6">
            <div class="flex flex-wrap items-center gap-2">
                <select x-model="kwFilter" class="h-9 rounded-xl border border-[#D8C9BA] bg-white px-3 text-xs font-semibold text-[#2E1A0F] focus:border-[#4A2C1D] focus:outline-none">
                    <option value="">Semua 23 Kwarcab</option>
                    @foreach ($kwarcabs as $kw)
                        <option value="{{ $kw->id }}">{{ $kw->displayTitle() }}</option>
                    @endforeach
                </select>

                <div class="inline-flex rounded-xl border border-[#D8C9BA] bg-white p-0.5 text-xs">
                    <button type="button" @click="genderFilter = ''" class="cursor-pointer rounded-lg px-3 py-1 font-semibold transition" :class="genderFilter === '' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600 hover:text-[#4A2C1D]'">Semua</button>
                    <button type="button" @click="genderFilter = 'putra'" class="cursor-pointer rounded-lg px-3 py-1 font-semibold transition" :class="genderFilter === 'putra' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600 hover:text-[#4A2C1D]'">Putra</button>
                    <button type="button" @click="genderFilter = 'putri'" class="cursor-pointer rounded-lg px-3 py-1 font-semibold transition" :class="genderFilter === 'putri' ? 'bg-[#B51F20] text-white' : 'text-slate-600 hover:text-[#B51F20]'">Putri</button>
                </div>
            </div>

            <div class="relative w-full lg:w-72">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400"></i>
                <input type="text" x-model="search" placeholder="Cari kontingen, kode, regu, sekolah..." class="h-9 w-full rounded-xl border border-[#D8C9BA] bg-white pl-9 pr-3 text-xs font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:outline-none">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-[#EFE6DC] bg-white text-[10px] font-semibold uppercase tracking-[0.14em] text-[#7A523B]">
                    <tr>
                        <th class="px-6 py-3">Kontingen &amp; Regu</th>
                        <th class="px-4 py-3">Asal Sekolah</th>
                        <th class="px-4 py-3">Peserta</th>
                        <th class="px-4 py-3">No. Urut &amp; Kapling</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3ECE4]">
                    <template x-for="t in filteredTeams" :key="'at-'+t.id">
                        <tr class="transition hover:bg-[#FAF8F5]/70">
                            <td class="px-6 py-3.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-semibold text-[#2E1A0F]" x-text="t.kwarcab_title"></span>
                                    <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold" :class="t.gender === 'putri' ? 'bg-red-50 text-[#B51F20] ring-1 ring-red-200' : 'bg-[#F5EFE9] text-[#4A2C1D] ring-1 ring-[#E7DDD3]'" x-text="t.gender === 'putri' ? 'Putri' : 'Putra'"></span>
                                </div>
                                <p class="mt-0.5 text-[11px] text-slate-500" x-text="t.code + (t.name ? ' · ' + t.name : '')"></p>
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="font-medium text-[#2E1A0F]" x-text="t.school_name || 'Belum diisi'"></p>
                                <p x-show="t.school_gudep_number" class="text-[11px] text-slate-500" x-text="'Gudep ' + t.school_gudep_number"></p>
                            </td>
                            <td class="px-4 py-3.5 font-semibold tabular-nums text-[#4A2C1D]" x-text="(t.participants_count ?? 0) + ' / 8'"></td>
                            <td class="px-4 py-3.5 tabular-nums">
                                <p class="font-medium text-[#2E1A0F]" x-text="t.order_number ? 'No. ' + t.order_number : 'Belum ditetapkan'"></p>
                                <p class="text-[11px] text-slate-500" x-text="t.camp_plot || 'Kapling menyusul'"></p>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold" :class="teamStatusBadge(t.registration_status)" x-text="teamStatusLabel(t.registration_status)"></span>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <div class="inline-flex flex-nowrap items-center justify-end gap-1.5 whitespace-nowrap">
                                    <button type="button" @click="openTeamStudents(t)" class="inline-flex h-9 shrink-0 cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-3.5 text-xs font-semibold text-white transition hover:bg-[#3B2114]">
                                        Lihat Siswa
                                    </button>
                                    <button type="button" @click="openEditTeam(t)" class="inline-flex h-9 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-3 text-xs font-semibold text-[#4A2C1D] transition hover:bg-[#FAF8F5]">
                                        Edit Regu
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="filteredTeams.length === 0" x-cloak>
                        <td colspan="6" class="px-6 py-10 text-center text-xs font-medium text-slate-400">
                            Tidak ada regu yang sesuai filter pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    {{-- MODAL LIHAT SISWA DALAM REGU (max-w-4xl) --}}
    <div x-show="studentsModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-[#24130A]/65 p-4 backdrop-blur-sm" @click.self="studentsModalOpen = false" @keydown.escape.window="studentsModalOpen = false">
        <div class="flex max-h-[88vh] w-full max-w-4xl flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-white shadow-2xl">
            <div class="h-[3px] w-full shrink-0" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
            <div class="flex shrink-0 items-center justify-between gap-3 bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <div class="min-w-0">
                    <h3 class="truncate font-display text-base font-bold" x-text="selectedTeam ? ('Siswa · ' + selectedTeam.kwarcab_title + ' (' + (selectedTeam.gender === 'putri' ? 'Putri' : 'Putra') + ')') : 'Daftar Siswa'"></h3>
                    <p class="mt-0.5 truncate text-xs text-amber-100/80" x-text="selectedTeam ? (selectedTeam.code + ' · ' + (selectedTeam.school_name || 'Asal sekolah belum diisi')) : ''"></p>
                </div>
                <button type="button" @click="studentsModalOpen = false" class="flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20"><i data-lucide="x" class="h-4 w-4"></i></button>
            </div>

            <div class="flex shrink-0 flex-wrap items-center justify-between gap-2 border-b border-[#EFE6DC] bg-[#FAF8F5] px-6 py-3">
                <input type="text" x-model="studentSearch" placeholder="Cari nama atau NISN siswa..." class="h-9 w-full rounded-xl border border-[#D8C9BA] bg-white px-3 text-xs font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:outline-none sm:w-64">
                <button type="button" @click="openAddParticipant(selectedTeam?.id)" class="inline-flex h-9 cursor-pointer items-center justify-center gap-1.5 rounded-xl bg-[#4A2C1D] px-4 text-xs font-semibold text-white transition hover:bg-[#3B2114]">
                    <i data-lucide="plus" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                    <span>Tambah Siswa</span>
                </button>
            </div>

            <div class="min-h-0 flex-1 overflow-y-auto">
                <table class="w-full text-left text-xs">
                    <thead class="sticky top-0 border-b border-[#EFE6DC] bg-white text-[10px] font-semibold uppercase tracking-[0.14em] text-[#7A523B]">
                        <tr>
                            <th class="px-6 py-3">Slot</th>
                            <th class="px-4 py-3">Nama Siswa</th>
                            <th class="px-4 py-3">NISN / Lahir</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3ECE4]">
                        <template x-for="p in selectedTeamParticipants" :key="'sp-'+p.id">
                            <tr class="hover:bg-[#FAF8F5]/70">
                                <td class="whitespace-nowrap px-6 py-3 font-semibold text-[#7A523B]" x-text="p.slot_label"></td>
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-[#2E1A0F]" x-text="p.full_name"></p>
                                    <p class="text-[11px] text-slate-500" x-text="'SKU: ' + (p.sku_level || '-') + ' · BPJS: ' + (p.bpjs_number || '-')"></p>
                                </td>
                                <td class="px-4 py-3 tabular-nums">
                                    <p class="font-medium text-[#2E1A0F]" x-text="p.nisn || '-'"></p>
                                    <p class="text-[11px] text-slate-500" x-text="p.birth_date_label"></p>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full bg-[#FAF8F5] px-2.5 py-0.5 text-[10px] font-semibold text-[#4A2C1D] ring-1 ring-[#E7DDD3]" x-text="p.stage1_status + ' / ' + p.stage2_status"></span>
                                </td>
                                <td class="px-6 py-3 text-right">
                                    <div class="inline-flex flex-nowrap items-center justify-end gap-1.5 whitespace-nowrap">
                                        <button type="button" @click="openEditParticipant(p)" class="inline-flex h-8 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-3 text-[11px] font-semibold text-[#4A2C1D] hover:bg-[#FAF8F5]">Edit</button>
                                        <button type="button" @click="openReplaceModal(p)" class="inline-flex h-8 cursor-pointer items-center justify-center rounded-xl border border-amber-200 bg-amber-50 px-3 text-[11px] font-semibold text-[#92400E] hover:bg-amber-100">Ganti Hari-H</button>
                                        <form method="POST" :action="'/admin/peserta/' + p.id" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Arsipkan Peserta?', text: 'Peserta ' + p.full_name + ' akan dipindahkan ke Arsip & Pemulihan.', confirmText: 'Ya, Arsipkan' })">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex h-8 cursor-pointer items-center justify-center rounded-xl border border-red-200 bg-red-50 px-3 text-[11px] font-semibold text-[#B51F20] hover:bg-[#B51F20] hover:text-white">Arsipkan</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="selectedTeamParticipants.length === 0" x-cloak>
                            <td colspan="5" class="px-6 py-10 text-center text-xs font-medium text-slate-400">
                                Belum ada siswa terdaftar pada regu ini.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex shrink-0 items-center justify-between border-t border-[#EFE6DC] bg-[#FAF8F5] px-6 py-3.5 text-xs">
                <span class="font-medium tabular-nums text-slate-600" x-text="selectedTeamParticipants.length + ' siswa ditampilkan'"></span>
                <button type="button" @click="studentsModalOpen = false" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-5 font-semibold text-white hover:bg-[#3B2114]">Tutup</button>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH / EDIT SISWA (max-w-2xl) --}}
    <div x-show="partModalOpen" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-[#24130A]/65 p-4 backdrop-blur-sm" @click.self="partModalOpen = false" @keydown.escape.window="partModalOpen = false">
        <div class="flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-white shadow-2xl">
            <div class="h-[3px] w-full shrink-0" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
            <div class="flex shrink-0 items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <h3 class="font-display text-base font-bold" x-text="partEditMode ? 'Edit Biodata & Status Peserta' : 'Tambah Peserta Baru'"></h3>
                <button type="button" @click="partModalOpen = false" class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20"><i data-lucide="x" class="h-4 w-4"></i></button>
            </div>
            <form method="POST" :action="partEditMode ? '/admin/peserta/' + partForm.id : '{{ route('admin.peserta.store') }}'" @submit.prevent="lt4ConfirmSubmit($event, { title: partEditMode ? 'Simpan Perubahan Peserta?' : 'Tambah Peserta Baru?', text: 'Data peserta diperbarui langsung oleh Admin IT.' })" class="flex min-h-0 flex-1 flex-col">
                @csrf
                <template x-if="partEditMode"><input type="hidden" name="_method" value="PUT"></template>
                <div class="grid flex-1 grid-cols-1 gap-4 overflow-y-auto p-6 text-xs sm:grid-cols-3">
                    <template x-if="!partEditMode">
                        <div class="sm:col-span-2">
                            <label class="block font-semibold text-[#2E1A0F]">Regu</label>
                            <select name="team_id" x-model="partForm.team_id" required class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                <template x-for="t in teams" :key="'mt-'+t.id">
                                    <option :value="t.id" x-text="t.code + ' · ' + t.kwarcab_title"></option>
                                </template>
                            </select>
                        </div>
                    </template>
                    <template x-if="!partEditMode">
                        <div>
                            <label class="block font-semibold text-[#2E1A0F]">Slot (1–8)</label>
                            <input type="number" name="slot_number" x-model="partForm.slot_number" min="1" max="8" required class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                        </div>
                    </template>

                    <div class="sm:col-span-3">
                        <label class="block font-semibold text-[#2E1A0F]">Nama Lengkap</label>
                        <input name="full_name" x-model="partForm.full_name" required class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label class="block font-semibold text-[#2E1A0F]">Tanggal Lahir</label>
                        <input type="date" name="birth_date" x-model="partForm.birth_date" required class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2E1A0F]">NISN (10 Digit)</label>
                        <input name="nisn" x-model="partForm.nisn" required pattern="\d{10}" maxlength="10" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium tabular-nums text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2E1A0F]">No. BPJS (13 Digit)</label>
                        <input name="bpjs_number" x-model="partForm.bpjs_number" required pattern="\d{13}" maxlength="13" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium tabular-nums text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>

                    <template x-if="partEditMode">
                        <div class="sm:col-span-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block font-semibold text-[#2E1A0F]">Status Berkas</label>
                                <select name="stage1_status" x-model="partForm.stage1_status" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                    <option value="menunggu">Menunggu</option>
                                    <option value="sah">Sah</option>
                                    <option value="ditolak">Ditolak</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold text-[#2E1A0F]">Status Lapangan</label>
                                <select name="stage2_status" x-model="partForm.stage2_status" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                    <option value="belum_daftar_ulang">Belum Daftar Ulang</option>
                                    <option value="sah_fisik">Sah Fisik</option>
                                    <option value="tidak_sesuai">Tidak Sesuai</option>
                                </select>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="flex shrink-0 items-center justify-end gap-2 border-t border-[#EFE6DC] bg-[#FAF8F5] px-6 py-3.5 text-xs">
                    <button type="button" @click="partModalOpen = false" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-5 font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-6 font-semibold text-white hover:bg-[#3B2114]">Simpan Peserta</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL GANTI DARURAT HARI-H (max-w-2xl) --}}
    <div x-show="replaceModalOpen" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-[#24130A]/65 p-4 backdrop-blur-sm" @click.self="replaceModalOpen = false" @keydown.escape.window="replaceModalOpen = false">
        <div class="flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-white shadow-2xl">
            <div class="h-[3px] w-full shrink-0" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
            <div class="flex shrink-0 items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <h3 class="font-display text-base font-bold" x-text="'Penggantian Darurat Hari-H · ' + replaceForm.old_name"></h3>
                <button type="button" @click="replaceModalOpen = false" class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20"><i data-lucide="x" class="h-4 w-4"></i></button>
            </div>
            <form method="POST" :action="'/admin/peserta/' + replaceForm.id + '/ganti-darurat'" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Proses Penggantian Hari-H?', text: 'Peserta pengganti akan masuk ke antrean Validasi Lapangan Hari-H.' })" class="flex min-h-0 flex-1 flex-col">
                @csrf
                <div class="grid flex-1 grid-cols-1 gap-4 overflow-y-auto p-6 text-xs sm:grid-cols-3">
                    <div class="sm:col-span-3">
                        <label class="block font-semibold text-[#2E1A0F]">Nomor Surat Resmi Penggantian Kwarcab</label>
                        <input name="replacement_letter_number" required placeholder="099/KWC-BA/IV/2027" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block font-semibold text-[#2E1A0F]">Nama Peserta Pengganti</label>
                        <input name="full_name" required class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2E1A0F]">Tanggal Lahir</label>
                        <input type="date" name="birth_date" required class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2E1A0F]">NISN (10 Digit)</label>
                        <input name="nisn" required pattern="\d{10}" maxlength="10" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium tabular-nums text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2E1A0F]">BPJS (13 Digit)</label>
                        <input name="bpjs_number" required pattern="\d{13}" maxlength="13" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium tabular-nums text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                </div>
                <div class="flex shrink-0 items-center justify-end gap-2 border-t border-[#EFE6DC] bg-[#FAF8F5] px-6 py-3.5 text-xs">
                    <button type="button" @click="replaceModalOpen = false" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-5 font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-6 font-semibold text-white hover:bg-[#3B2114]">Proses Penggantian</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL EDIT REGU (max-w-2xl) --}}
    <div x-show="teamModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-[#24130A]/65 p-4 backdrop-blur-sm" @click.self="teamModalOpen = false" @keydown.escape.window="teamModalOpen = false">
        <div class="flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-white shadow-2xl">
            <div class="h-[3px] w-full shrink-0" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
            <div class="flex shrink-0 items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <h3 class="font-display text-base font-bold" x-text="'Edit Regu · ' + teamForm.code"></h3>
                <button type="button" @click="teamModalOpen = false" class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20"><i data-lucide="x" class="h-4 w-4"></i></button>
            </div>
            <form method="POST" :action="'/admin/regu/' + teamForm.id" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Data Regu?', text: 'Perubahan regu disimpan langsung oleh Admin IT.' })" class="flex min-h-0 flex-1 flex-col">
                @csrf
                @method('PUT')
                <div class="grid flex-1 grid-cols-1 gap-4 overflow-y-auto p-6 text-xs sm:grid-cols-2">
                    <div>
                        <label class="block font-semibold text-[#2E1A0F]">Nama Regu</label>
                        <input name="name" x-model="teamForm.name" required class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2E1A0F]">Asal Sekolah</label>
                        <input name="school_name" x-model="teamForm.school_name" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2E1A0F]">No. Urut</label>
                        <input type="number" name="order_number" x-model="teamForm.order_number" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium tabular-nums text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2E1A0F]">Kapling Tenda</label>
                        <input name="camp_plot" x-model="teamForm.camp_plot" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-[#2E1A0F]">Status Pendaftaran</label>
                        <select name="registration_status" x-model="teamForm.registration_status" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                            <option value="draft">Draft</option>
                            <option value="terkunci">Terkunci</option>
                            <option value="tahap_1_revisi">Revisi</option>
                            <option value="tahap_1_sah">Lolos Berkas</option>
                            <option value="tahap_2_sah">Sah Hari-H</option>
                        </select>
                    </div>
                </div>
                <div class="flex shrink-0 items-center justify-end gap-2 border-t border-[#EFE6DC] bg-[#FAF8F5] px-6 py-3.5 text-xs">
                    <button type="button" @click="teamModalOpen = false" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-5 font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-6 font-semibold text-white hover:bg-[#3B2114]">Simpan Regu</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function adminReguManager() {
        return {
            kwFilter: '',
            genderFilter: '',
            search: '',
            studentSearch: '',
            participants: @json($participants),
            teams: @json($teams),

            studentsModalOpen: false,
            selectedTeam: null,

            partModalOpen: false,
            partEditMode: false,
            partForm: {
                id: null,
                team_id: '',
                slot_number: 1,
                full_name: '',
                birth_date: '2013-06-15',
                nisn: '',
                bpjs_number: '',
                stage1_status: 'menunggu',
                stage2_status: 'belum_daftar_ulang',
            },

            replaceModalOpen: false,
            replaceForm: { id: null, old_name: '' },

            teamModalOpen: false,
            teamForm: { id: null, code: '', name: '', school_name: '', order_number: '', camp_plot: '', registration_status: 'draft' },

            get filteredTeams() {
                const q = this.search.trim().toLowerCase();
                return this.teams.filter((t) => {
                    if (this.kwFilter && String(t.kwarcab_id) !== String(this.kwFilter)) return false;
                    if (this.genderFilter && t.gender !== this.genderFilter) return false;
                    if (!q) return true;
                    return (t.name || '').toLowerCase().includes(q)
                        || (t.code || '').toLowerCase().includes(q)
                        || (t.kwarcab_title || '').toLowerCase().includes(q)
                        || (t.school_name || '').toLowerCase().includes(q);
                });
            },

            get selectedTeamParticipants() {
                if (!this.selectedTeam) return [];
                const q = this.studentSearch.trim().toLowerCase();
                return this.participants.filter((p) => {
                    if (Number(p.team_id) !== Number(this.selectedTeam.id)) return false;
                    if (!q) return true;
                    return (p.full_name || '').toLowerCase().includes(q) || (p.nisn || '').includes(q);
                });
            },

            teamStatusLabel(status) {
                return {
                    draft: 'Draft',
                    terkunci: 'Terkunci',
                    tahap_1_revisi: 'Revisi',
                    tahap_1_sah: 'Lolos Berkas',
                    tahap_2_sah: 'Sah Hari-H',
                }[status] || status;
            },

            teamStatusBadge(status) {
                return {
                    tahap_2_sah: 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200',
                    tahap_1_sah: 'bg-sky-50 text-sky-700 ring-1 ring-sky-200',
                    terkunci: 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200',
                    tahap_1_revisi: 'bg-red-50 text-[#B51F20] ring-1 ring-red-200',
                }[status] || 'bg-slate-100 text-slate-600';
            },

            openTeamStudents(team) {
                this.selectedTeam = team;
                this.studentSearch = '';
                this.studentsModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            openAddParticipant(teamId = null) {
                this.partEditMode = false;
                this.partForm = {
                    id: null,
                    team_id: teamId || (this.teams.length ? this.teams[0].id : ''),
                    slot_number: 8,
                    full_name: '',
                    birth_date: '2013-06-15',
                    nisn: '',
                    bpjs_number: '',
                    stage1_status: 'menunggu',
                    stage2_status: 'belum_daftar_ulang',
                };
                this.partModalOpen = true;
            },

            openEditParticipant(p) {
                this.partEditMode = true;
                this.partForm = { ...p };
                this.partModalOpen = true;
            },

            openReplaceModal(p) {
                this.replaceForm = { id: p.id, old_name: p.full_name };
                this.replaceModalOpen = true;
            },

            openEditTeam(t) {
                this.teamForm = { ...t };
                this.teamModalOpen = true;
            }
        };
    }
</script>
@endpush
