@extends('layouts.dashboard')

@section('title', 'Manajemen Lomba · Kwarda')
@section('page-heading', 'Manajemen Lomba')

@section('content')
@php
    $canManageLomba = auth()->user()?->hasKwardaPermission('kelola_lomba') ?? false;
    $canManageJuri = (auth()->user()?->hasKwardaPermission('kelola_juri') || $canManageLomba);
@endphp
<div x-data="kwardaLombaManager()" class="space-y-6">

    {{-- SESSION PERTAMA: BANNER & 4 STATISTIK LOMBA --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_42px_-26px_rgba(36,19,10,0.35)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="px-5 py-4 sm:px-6 sm:py-5">
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
            <div>
                <h2 class="font-display text-2xl font-bold text-white sm:text-[1.75rem]">Manajemen Lomba</h2>
                <p class="mt-0.5 text-xs font-normal text-amber-100/80">Kelola mata lomba LT-IV Aceh beserta PIC Lomba, lokasi &amp; waktu pelaksanaan, rubrik penilaian, dan dewan juri.</p>
            </div>

            @if ($canManageLomba)
                <button type="button" @click="openCreateModal()" class="inline-flex h-10 shrink-0 cursor-pointer items-center self-start rounded-xl bg-[#F59E0B] px-5 text-xs font-semibold text-[#24130A] shadow-md transition hover:bg-[#FCD34D] lg:self-auto">
                    Tambah Mata Lomba
                </button>
            @endif
        </div>

        <div class="mt-4 grid grid-cols-2 gap-2.5 border-t border-white/10 pt-3.5 lg:grid-cols-4">
            <div class="rounded-2xl border border-white/15 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-md">
                <p class="text-[11px] font-medium text-amber-100/80">Total Mata Lomba</p>
                <p class="mt-0.5 font-display text-2xl font-bold leading-tight tabular-nums text-white">{{ $stats['total_competitions'] }}</p>
            </div>
            <div class="rounded-2xl border border-white/15 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-md">
                <p class="text-[11px] font-medium text-amber-100/80">Total Indikator Rubrik</p>
                <p class="mt-0.5 font-display text-2xl font-bold leading-tight tabular-nums text-[#FCD34D]">{{ $stats['total_criteria'] }}</p>
            </div>
            <div class="rounded-2xl border border-white/15 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-md">
                <p class="text-[11px] font-medium text-emerald-200">Lomba Selesai</p>
                <p class="mt-0.5 font-display text-2xl font-bold leading-tight tabular-nums text-white">{{ $stats['completed_count'] }}</p>
            </div>
            <div class="rounded-2xl border border-white/15 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-md">
                <p class="text-[11px] font-medium text-amber-100/80">Perlu Tindak Lanjut</p>
                <p class="mt-0.5 font-display text-2xl font-bold leading-tight tabular-nums text-white">{{ $stats['late_count'] }}</p>
            </div>
        </div>
        </div>
    </section>

    {{-- Tabel Lomba (Ringkas & Bersih Tanpa Label Kategori) --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.16)]">
        <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>

        <div class="flex flex-col justify-between gap-3.5 bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] px-5 py-4 text-white sm:flex-row sm:items-center sm:px-6">
            <div class="inline-flex flex-wrap gap-1 self-start rounded-xl border border-white/15 bg-black/25 p-1 sm:self-auto">
                <template x-for="d in [0,1,2,3,4]" :key="'ld-'+d">
                    <button
                        type="button"
                        @click="dayFilter = d"
                        class="rounded-lg px-3 py-1 text-[11px] font-bold transition"
                        :class="dayFilter === d ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/80 hover:text-white'"
                        x-text="d === 0 ? 'Semua (' + competitions.length + ')' : 'Hari ' + d"
                    ></button>
                </template>
            </div>

            <div class="relative w-full sm:w-64">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-amber-100/60"></i>
                <input
                    type="text"
                    x-model="search"
                    placeholder="Cari kode, lomba, lokasi, PIC..."
                    class="h-9 w-full rounded-xl border border-white/15 bg-black/25 pl-8.5 pr-3 text-xs font-semibold text-white placeholder:text-amber-100/60 focus:border-[#F59E0B] focus:outline-none"
                >
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-black/[0.06] bg-[#FAF8F5] text-[10px] font-bold uppercase tracking-[0.15em] text-[#7A523B]">
                    <tr>
                        <th class="px-6 py-3">Mata Lomba</th>
                        <th class="px-4 py-3">Lokasi &amp; Waktu</th>
                        <th class="px-4 py-3">PIC Lomba</th>
                        <th class="px-4 py-3">Rubrik</th>
                        <th class="px-4 py-3">Dewan Juri</th>
                        <th class="px-4 py-3">Status &amp; Progres</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/[0.05]">
                    <template x-for="c in filteredCompetitions" :key="'lc-'+c.id">
                        <tr class="transition hover:bg-[#FAF8F5]/80">
                            <td class="px-6 py-3.5">
                                <p class="text-sm font-bold text-[#1E293B]" x-text="c.code + ' — ' + c.name"></p>
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                <p class="font-bold tabular-nums text-[#1E293B]" x-text="c.date_label + ' · ' + c.start_time + '–' + c.end_time + ' WIB'"></p>
                                <p class="mt-0.5 text-[11px] font-medium text-slate-500" x-text="c.location_post"></p>
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                <p class="font-bold text-[#4A2C1D]" x-text="c.pic_name || 'Belum ditentukan'"></p>
                                <p class="mt-0.5 text-[11px] text-slate-500" x-text="c.pic_phone || '-'"></p>
                            </td>
                            <td class="px-4 py-3.5">
                                <button type="button" @click="openRubricModal(c)" class="inline-flex items-center rounded-full border border-black/15 bg-white px-3 py-1 text-[11px] font-bold text-[#4A2C1D] transition hover:bg-[#FAF7F4]">
                                    <span x-text="c.criteria.length + ' Indikator'"></span>
                                </button>
                            </td>
                            <td class="px-4 py-3.5">
                                <button type="button" @click="openJudgesModal(c)" class="inline-flex items-center rounded-full border border-black/15 bg-white px-3 py-1 text-[11px] font-bold text-[#4A2C1D] transition hover:bg-[#FAF7F4]">
                                    <span x-text="c.judges.length + ' Juri'"></span>
                                </button>
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold" :class="statusBadge(c.status)" x-text="statusLabel(c.status)"></span>
                                    <template x-if="c.is_embargoed">
                                        <span class="inline-flex rounded-full bg-red-50 px-2 py-0.5 text-[10px] font-bold text-red-700">Embargo</span>
                                    </template>
                                </div>
                                <p class="mt-1 text-[11px] font-medium tabular-nums text-slate-500" x-text="c.scored_teams_count + ' skor final masuk'"></p>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a :href="'/cetak/lomba/' + c.id + '/form-juri?skema=rekap'" target="_blank" class="inline-flex h-8 items-center rounded-full border border-black/15 bg-white px-3 text-[11px] font-bold text-[#4A2C1D] transition hover:bg-[#FAF7F4]">
                                        Form Juri
                                    </a>
                                    <button type="button" @click="openDetailModal(c)" class="inline-flex h-8 items-center rounded-full border border-black/15 bg-white px-3.5 text-[11px] font-bold text-[#4A2C1D] transition hover:bg-[#4A2C1D] hover:text-white">
                                        Detail
                                    </button>
                                    @if ($canManageLomba)
                                        <button type="button" @click="openEditModal(c)" class="inline-flex h-8 items-center rounded-full border border-black/15 bg-white px-3.5 text-[11px] font-bold text-[#4A2C1D] transition hover:bg-[#4A2C1D] hover:text-white">
                                            Edit
                                        </button>
                                        <form :action="'/kwarda/lomba/' + c.id" method="POST" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Hapus Mata Lomba?', text: 'Lomba ' + c.name + ' akan diarsipkan ke tempat sampah Admin IT.', confirmText: 'Ya, Hapus' })">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex h-8 items-center rounded-full border border-red-200 bg-red-50 px-3.5 text-[11px] font-bold text-red-700 transition hover:bg-red-600 hover:text-white">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </section>

    {{-- MODAL DETAIL MATA LOMBA --}}
    <div x-show="detailModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="detailModalOpen = false">
        <template x-if="activeComp">
            <div @click.outside="detailModalOpen = false" class="w-full max-w-lg overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
                <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                    <div>
                        <p class="text-[11px] font-bold text-[#FCD34D]" x-text="activeComp.code + ' · Hari ' + activeComp.day_number"></p>
                        <h3 class="text-base font-bold" x-text="activeComp.name"></h3>
                    </div>
                    <button type="button" @click="detailModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <div class="space-y-4 p-6 text-xs">
                    <div class="space-y-2 rounded-2xl border border-black/[0.07] bg-[#FAF8F5] p-4">
                        <div class="flex justify-between gap-2">
                            <span class="font-semibold text-slate-500">Tanggal &amp; Jam</span>
                            <span class="font-bold tabular-nums text-[#1E293B]" x-text="activeComp.date_label + ' · ' + activeComp.start_time + '–' + activeComp.end_time + ' WIB'"></span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="font-semibold text-slate-500">Pos Lokasi</span>
                            <span class="font-bold text-[#1E293B]" x-text="activeComp.location_post"></span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="font-semibold text-slate-500">PIC / Ketua Lomba</span>
                            <span class="font-bold text-[#4A2C1D]" x-text="(activeComp.pic_name || 'Belum ditentukan') + (activeComp.pic_phone ? ' (' + activeComp.pic_phone + ')' : '')"></span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="font-semibold text-slate-500">Status</span>
                            <span class="font-bold text-[#1E293B]" x-text="statusLabel(activeComp.status) + (activeComp.is_embargoed ? ' · Embargo Aktif' : '')"></span>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-black/[0.07] bg-white p-4">
                        <p class="font-bold text-[#4A2C1D]">Deskripsi &amp; Instruksi Pos</p>
                        <p class="mt-1 leading-relaxed text-slate-600" x-text="activeComp.description || '-'"></p>
                        <p class="mt-2 leading-relaxed text-slate-500" x-text="activeComp.instructions || ''"></p>
                    </div>

                    <div class="flex justify-end">
                        <button type="button" @click="detailModalOpen = false" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white">Tutup</button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    @if ($canManageLomba)
        {{-- MODAL SIMPEL TAMBAH / EDIT LOMBA + PIC --}}
        <div x-show="formModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="formModalOpen = false">
            <div @click.outside="formModalOpen = false" class="w-full max-w-lg overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
                <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                    <h3 class="text-base font-bold" x-text="editMode ? 'Edit Mata Lomba' : 'Tambah Mata Lomba'"></h3>
                    <button type="button" @click="formModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <form
                    method="POST"
                    :action="editMode ? '/kwarda/lomba/' + form.id : '{{ route('kwarda.lomba.store') }}'"
                    @submit.prevent="lt4ConfirmSubmit($event, { title: editMode ? 'Simpan Perubahan Lomba?' : 'Tambahkan Lomba Baru?', text: 'Data mata lomba, PIC, dan jadwal akan langsung diperbarui.' })"
                    class="space-y-3.5 p-6 text-xs"
                >
                    @csrf
                    <input type="hidden" name="category" value="Umum">
                    <template x-if="editMode">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-3">
                        <div>
                            <label class="block font-bold text-slate-700">Kode</label>
                            <input name="code" x-model="form.code" required placeholder="L33" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block font-bold text-slate-700">Nama Mata Lomba</label>
                            <input name="name" x-model="form.name" required placeholder="Nama lomba..." class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B] focus:border-[#D97706] focus:bg-white focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                        <div>
                            <label class="block font-bold text-slate-700">PIC Lomba (Ketua Lomba)</label>
                            <input name="pic_name" x-model="form.pic_name" placeholder="Nama penanggung jawab lomba" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700">No. HP PIC</label>
                            <input name="pic_phone" x-model="form.pic_phone" placeholder="0812-xxxx-xxxx" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-3">
                        <div>
                            <label class="block font-bold text-slate-700">Hari</label>
                            <select name="day_number" x-model="form.day_number" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                                <option value="1">Hari 1 (4 Apr)</option>
                                <option value="2">Hari 2 (5 Apr)</option>
                                <option value="3">Hari 3 (6 Apr)</option>
                                <option value="4">Hari 4 (7 Apr)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700">Mulai</label>
                            <input type="time" name="start_time" x-model="form.start_time" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700">Selesai</label>
                            <input type="time" name="end_time" x-model="form.end_time" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-3.5" :class="editMode ? 'sm:grid-cols-2' : ''">
                        <div>
                            <label class="block font-bold text-slate-700">Pos Lokasi</label>
                            <input name="location_post" x-model="form.location_post" required placeholder="Lapangan Utama" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                        </div>
                        <template x-if="editMode">
                            <div>
                                <label class="block font-bold text-slate-700">Status</label>
                                <select name="status" x-model="form.status" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                                    <option value="terjadwal">Terjadwal</option>
                                    <option value="berlangsung">Berlangsung</option>
                                    <option value="input_nilai">Input Nilai</option>
                                    <option value="selesai">Final (Selesai)</option>
                                    <option value="eskalasi_telat">Terkunci (Telat)</option>
                                </select>
                            </div>
                        </template>
                    </div>

                    <div class="flex justify-end gap-2 pt-3">
                        <button type="button" @click="formModalOpen = false" class="rounded-full border border-black/10 bg-white px-4 py-2 font-bold text-slate-600">Batal</button>
                        <button type="submit" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white hover:bg-[#3B2114]">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- MODAL RUBRIK PENILAIAN --}}
    <div x-show="rubricModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="rubricModalOpen = false">
        <template x-if="activeComp">
            <div @click.outside="rubricModalOpen = false" class="w-full max-w-lg overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
                <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                    <div>
                        <p class="text-[11px] font-bold text-[#FCD34D]" x-text="activeComp.code + ' · Rubrik Penilaian'"></p>
                        <h3 class="text-base font-bold" x-text="activeComp.name"></h3>
                    </div>
                    <button type="button" @click="rubricModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <div class="max-h-[70vh] space-y-4 overflow-y-auto p-6">
                    <div class="divide-y divide-black/[0.06] overflow-hidden rounded-2xl border border-black/[0.07]">
                        <template x-for="crit in activeComp.criteria" :key="'mr-'+crit.id">
                            <div class="flex items-center justify-between gap-3 bg-white px-4 py-3">
                                <div>
                                    <p class="text-xs font-bold text-[#1E293B]" x-text="crit.name"></p>
                                    <p class="text-[11px] font-medium text-slate-500" x-text="crit.min_score + '–' + crit.max_score + ' · Bobot ' + crit.weight_percent + '%'"></p>
                                </div>
                                @if ($canManageLomba)
                                    <form :action="'/kwarda/lomba/' + activeComp.id + '/rubrik/' + crit.id" method="POST" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Hapus Indikator?', text: 'Hapus ' + crit.name + ' dari rubrik lomba ini.', confirmText: 'Ya, Hapus' })">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex h-7.5 items-center rounded-full border border-red-200 bg-red-50 px-3 text-[11px] font-bold text-red-700 hover:bg-red-600 hover:text-white">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </template>
                    </div>

                    @if ($canManageLomba)
                        <form :action="'/kwarda/lomba/' + activeComp.id + '/rubrik'" method="POST" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Tambah Indikator Rubrik?', text: 'Indikator baru akan langsung tampil di katalog dan form penilaian.' })" class="space-y-3 rounded-2xl border border-black/[0.08] bg-[#FAF8F5] p-4 text-xs">
                            @csrf
                            <input name="name" required placeholder="Tambah indikator baru (mis. Kekuatan Simpul)" class="h-9 w-full rounded-xl border border-black/15 bg-white px-3 font-semibold text-[#1E293B]">
                            <div class="grid grid-cols-4 gap-2">
                                <input type="number" name="min_score" value="60" min="0" max="99" required placeholder="Min" class="h-9 rounded-xl border border-black/15 bg-white px-3 font-semibold">
                                <input type="number" name="max_score" value="100" min="1" max="100" required placeholder="Maks" class="h-9 rounded-xl border border-black/15 bg-white px-3 font-semibold">
                                <input type="number" name="weight_percent" value="25" min="1" max="100" required placeholder="Bobot %" class="h-9 rounded-xl border border-black/15 bg-white px-3 font-semibold">
                                <button type="submit" class="h-9 rounded-xl bg-[#4A2C1D] font-bold text-white hover:bg-[#3B2114]">Tambah</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </template>
    </div>

    {{-- MODAL PENUGASAN DEWAN JURI (ATURAN 1 JURI = 1 LOMBA) --}}
    <div x-show="judgesModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="judgesModalOpen = false">
        <template x-if="activeComp">
            <div @click.outside="judgesModalOpen = false" class="w-full max-w-md overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
                <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                    <div>
                        <p class="text-[11px] font-bold text-[#FCD34D]" x-text="activeComp.code + ' · Multi-Lomba · 3–5 Juri'"></p>
                        <h3 class="text-base font-bold" x-text="activeComp.name"></h3>
                    </div>
                    <button type="button" @click="judgesModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                @if ($canManageJuri)
                    <form :action="'/kwarda/lomba/' + activeComp.id + '/juri'" method="POST" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Penugasan Juri?', text: 'Susunan dewan juri akan berlaku khusus untuk lomba ini.' })" class="space-y-4 p-6 text-xs">
                        @csrf
                        <div>
                            <label class="block font-bold text-slate-700">Jumlah Dewan Juri (3 – 5)</label>
                            <select x-model.number="judgeSlotsCount" @change="resizeJudgeSlots()" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                                <option value="3">3 Dewan Juri</option>
                                <option value="4">4 Dewan Juri</option>
                                <option value="5">5 Dewan Juri</option>
                            </select>
                        </div>

                        <div class="space-y-2.5">
                            <template x-for="(uid, idx) in selectedJudgeIds" :key="'jslot-'+idx">
                                <div class="flex items-center gap-3">
                                    <span class="w-16 shrink-0 font-bold text-[#4A2C1D]" x-text="'Juri ' + (idx + 1)"></span>
                                    <select name="judge_user_ids[]" x-model="selectedJudgeIds[idx]" class="h-10 flex-1 rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                                        <option value="">-- Pilih Juri Tersedia --</option>
                                        <template x-for="j in availableJudgesForComp" :key="'optj-'+idx+'-'+j.id">
                                            <option :value="j.id" x-text="j.name + (j.assigned_competitions_summary ? ' (' + j.assigned_competitions_summary + ')' : ' (Tersedia)')"></option>
                                        </template>
                                    </select>
                                </div>
                            </template>
                        </div>

                        <p class="text-[11px] font-medium text-slate-500">Hanya menampilkan juri yang belum memegang cabang lomba lain.</p>

                        <div class="flex justify-end gap-2 pt-1">
                            <button type="button" @click="judgesModalOpen = false" class="rounded-full border border-black/10 bg-white px-4 py-2 font-bold text-slate-600">Batal</button>
                            <button type="submit" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white hover:bg-[#3B2114]">Simpan Juri</button>
                        </div>
                    </form>
                @else
                    <div class="space-y-3 p-6 text-xs">
                        <template x-for="j in activeComp.judges" :key="'roj-'+j.index">
                            <div class="flex items-center justify-between rounded-xl border border-black/[0.07] bg-[#FAF8F5] px-4 py-2.5">
                                <span class="font-bold text-[#4A2C1D]" x-text="j.label"></span>
                                <span class="font-semibold text-[#1E293B]" x-text="j.user_name"></span>
                            </div>
                        </template>
                        <div class="flex justify-end pt-2">
                            <button type="button" @click="judgesModalOpen = false" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white">Tutup</button>
                        </div>
                    </div>
                @endif
            </div>
        </template>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function kwardaLombaManager() {
        const allJudges = @json($judges);

        return {
            competitions: @json($competitions),
            dayFilter: 0,
            search: '',

            detailModalOpen: false,
            formModalOpen: false,
            editMode: false,
            form: {
                id: null,
                code: '',
                name: '',
                day_number: 1,
                location_post: '',
                pic_name: '',
                pic_phone: '',
                start_time: '08:00',
                end_time: '10:00',
                status: 'terjadwal',
                description: '',
                instructions: '',
            },

            rubricModalOpen: false,
            judgesModalOpen: false,
            activeComp: null,
            judgeSlotsCount: 3,
            selectedJudgeIds: [],

            get filteredCompetitions() {
                return this.competitions.filter((c) => {
                    if (this.dayFilter !== 0 && c.day_number !== this.dayFilter) return false;
                    if (this.search.trim() !== '') {
                        const q = this.search.toLowerCase();
                        return c.code.toLowerCase().includes(q)
                            || c.name.toLowerCase().includes(q)
                            || c.location_post.toLowerCase().includes(q)
                            || (c.pic_name || '').toLowerCase().includes(q);
                    }
                    return true;
                });
            },

            openDetailModal(c) {
                this.activeComp = c;
                this.detailModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            openCreateModal() {
                this.editMode = false;
                this.form = {
                    id: null,
                    code: '',
                    name: '',
                    day_number: 1,
                    location_post: '',
                    pic_name: '',
                    pic_phone: '',
                    start_time: '08:00',
                    end_time: '10:00',
                    status: 'terjadwal',
                    description: '',
                    instructions: '',
                };
                this.formModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            openEditModal(c) {
                this.editMode = true;
                this.form = {
                    id: c.id,
                    code: c.code,
                    name: c.name,
                    day_number: c.day_number,
                    location_post: c.location_post,
                    pic_name: c.pic_name || '',
                    pic_phone: c.pic_phone || '',
                    start_time: c.start_time,
                    end_time: c.end_time,
                    status: c.status,
                    description: c.description || '',
                    instructions: c.instructions || '',
                };
                this.formModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            openRubricModal(c) {
                this.activeComp = c;
                this.rubricModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            openJudgesModal(c) {
                this.activeComp = c;
                const existingIds = (c.judges || []).map((j) => j.user_id);
                this.judgeSlotsCount = Math.max(3, Math.min(5, existingIds.length || 3));
                this.selectedJudgeIds = existingIds.slice(0, this.judgeSlotsCount);
                this.resizeJudgeSlots();
                this.judgesModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            get availableJudgesForComp() {
                if (!this.activeComp) return [];
                return allJudges;
            },

            resizeJudgeSlots() {
                const pool = this.availableJudgesForComp;
                while (this.selectedJudgeIds.length < this.judgeSlotsCount) {
                    const fallback = pool.find((j) => !this.selectedJudgeIds.includes(j.id));
                    this.selectedJudgeIds.push(fallback ? fallback.id : '');
                }
                if (this.selectedJudgeIds.length > this.judgeSlotsCount) {
                    this.selectedJudgeIds = this.selectedJudgeIds.slice(0, this.judgeSlotsCount);
                }
            },

            statusLabel(status) {
                return {
                    selesai: 'Final',
                    input_nilai: 'Input Nilai',
                    eskalasi_telat: 'Terkunci',
                    berlangsung: 'Berlangsung',
                    terjadwal: 'Terjadwal',
                }[status] || status;
            },

            statusBadge(status) {
                return {
                    selesai: 'bg-emerald-50 text-[#15803D]',
                    input_nilai: 'bg-amber-50 text-[#B45309]',
                    eskalasi_telat: 'bg-red-50 text-red-700',
                    berlangsung: 'bg-sky-50 text-sky-700',
                    terjadwal: 'bg-slate-100 text-slate-600',
                }[status] || 'bg-slate-100 text-slate-600';
            }
        };
    }
</script>
@endpush
