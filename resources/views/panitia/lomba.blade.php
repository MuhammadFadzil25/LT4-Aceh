@extends('layouts.panitia')

@section('title', 'Manajemen Lomba · Panitia')
@section('page-heading', 'Manajemen Lomba')

@section('content')
@php
    $canManageLomba = auth()->user()?->hasKwardaPermission('kelola_lomba') ?? false;
    $canManageJuri = (auth()->user()?->hasKwardaPermission('kelola_juri') || $canManageLomba);
@endphp
<div x-data="kwardaLombaManager()" x-init="init()" class="space-y-6">

    {{-- HERO MANAJEMEN LOMBA + 4 KPI --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_42px_-26px_rgba(36,19,10,0.35)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="px-5 py-4 sm:px-6 sm:py-5">
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                <div>
                    <h2 class="font-display text-2xl font-bold text-white sm:text-[1.75rem]">Manajemen Lomba</h2>
                    <p class="mt-0.5 text-xs font-normal text-amber-100/80">Kelola mata lomba LT-IV Aceh. Atur deskripsi, PIC, indikator penilaian, dan dewan juri langsung dari tombol Detail.</p>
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

    {{-- TABEL MATA LOMBA (AKSI: DETAIL & HAPUS SAJA) --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-white shadow-xs">
        <div class="flex flex-col justify-between gap-3 border-b border-black/[0.06] bg-[#FAF8F5] px-5 py-3.5 sm:flex-row sm:items-center sm:px-6">
            <div class="inline-flex flex-wrap gap-1 self-start rounded-xl border border-black/10 bg-white p-1 sm:self-auto">
                <template x-for="d in [0,1,2,3,4]" :key="'ld-'+d">
                    <button
                        type="button"
                        @click="dayFilter = d"
                        class="cursor-pointer rounded-lg px-3 py-1 text-[11px] font-semibold transition"
                        :class="dayFilter === d ? 'bg-[#4A2C1D] text-white' : 'text-slate-600 hover:text-[#4A2C1D]'"
                        x-text="d === 0 ? 'Semua (' + competitions.length + ')' : 'Hari ' + d"
                    ></button>
                </template>
            </div>

            <div class="relative w-full sm:w-64">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400"></i>
                <input
                    type="text"
                    x-model="search"
                    placeholder="Cari kode, lomba, lokasi, PIC..."
                    class="h-9 w-full rounded-xl border border-black/15 bg-white pl-8.5 pr-3 text-xs font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:outline-none"
                >
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-black/[0.06] bg-white text-[10px] font-semibold uppercase tracking-[0.14em] text-[#7A523B]">
                    <tr>
                        <th class="px-6 py-3">Mata Lomba</th>
                        <th class="px-4 py-3">Lokasi &amp; Waktu</th>
                        <th class="px-4 py-3">PIC Lomba</th>
                        <th class="px-4 py-3">Rubrik &amp; Juri</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/[0.05]">
                    <template x-for="c in filteredCompetitions" :key="'lc-'+c.id">
                        <tr class="transition hover:bg-[#FAF8F5]/80">
                            <td class="px-6 py-3.5">
                                <p class="text-sm font-semibold text-[#1E293B]" x-text="c.code + ' — ' + c.name"></p>
                                <p class="mt-0.5 line-clamp-1 max-w-xs text-[11px] text-slate-500" x-text="c.description || 'Belum ada deskripsi'"></p>
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="font-semibold tabular-nums text-[#1E293B]" x-text="c.start_time && c.end_time ? (c.date_label + ' · ' + c.start_time + '–' + c.end_time + ' WIB') : (c.day_number ? 'Hari ' + c.day_number + ' · Jam menyusul' : 'Jadwal menyusul')"></p>
                                <p class="mt-0.5 text-[11px] text-slate-500" x-text="c.location_post || 'Lokasi menyusul'"></p>
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="font-semibold text-[#4A2C1D]" x-text="c.pic_name || 'Belum ditentukan'"></p>
                                <p class="mt-0.5 text-[11px] text-slate-500" x-text="c.pic_phone || '-'"></p>
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="font-semibold tabular-nums text-[#4A2C1D]" x-text="c.criteria.length + ' Indikator · ' + c.judges.length + ' Juri'"></p>
                                <p class="mt-0.5 text-[11px] text-slate-500" x-text="c.judges.length === 0 ? 'Belum ada juri ditetapkan' : c.judges.map((j) => j.user_name).slice(0, 2).join(', ') + (c.judges.length > 2 ? ' +' + (c.judges.length - 2) : '')"></p>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold" :class="statusBadge(c.status)" x-text="statusLabel(c.status)"></span>
                                    <template x-if="c.is_embargoed">
                                        <span class="inline-flex rounded-full bg-red-50 px-2 py-0.5 text-[10px] font-semibold text-red-700">Disembunyikan</span>
                                    </template>
                                </div>
                                <p class="mt-1 text-[11px] tabular-nums text-slate-500" x-text="c.scored_teams_count + ' skor masuk'"></p>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" @click="openDetailModal(c)" class="inline-flex h-8 cursor-pointer items-center rounded-lg bg-[#4A2C1D] px-3.5 text-xs font-semibold text-[#FCD34D] transition hover:bg-[#3B2114]">
                                        Detail
                                    </button>
                                    @if ($canManageLomba)
                                        <form :action="'/panitia/lomba/' + c.id" method="POST" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Hapus Mata Lomba?', text: 'Lomba ' + c.name + ' akan diarsipkan ke tempat sampah Admin IT.', confirmText: 'Ya, Hapus' })">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex h-8 cursor-pointer items-center rounded-lg border border-red-200 bg-red-50 px-3 text-xs font-semibold text-red-700 transition hover:bg-red-600 hover:text-white">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="filteredCompetitions.length === 0" x-cloak>
                        <td colspan="6" class="px-6 py-10 text-center text-xs font-medium text-slate-400">
                            Belum ada mata lomba yang sesuai filter.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    {{-- MODAL DETAIL & PENGATURAN LOMBA (MACOS SHEET · 3 TAB) --}}
    <template x-teleport="body">
        <div x-show="detailModalOpen" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-[#24130A]/55 p-3 backdrop-blur-sm sm:p-6" @click.self="detailModalOpen = false" @keydown.escape.window="detailModalOpen = false">
            <template x-if="activeComp">
                <div role="dialog" aria-modal="true" class="flex max-h-[calc(100dvh-1.5rem)] min-h-0 w-full max-w-5xl flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-[#F7F4F0] shadow-2xl">
                    {{-- Sticky Header --}}
                    <div class="flex shrink-0 flex-wrap items-center justify-between gap-3 border-b border-[#E7DDD3] bg-white px-5 py-3.5 sm:px-6">
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7A523B]" x-text="'Kode ' + activeComp.code + ' · ' + (activeComp.day_number ? 'Hari ' + activeComp.day_number : 'Jadwal menyusul')"></p>
                            <h3 class="truncate font-display text-lg font-bold tracking-tight text-[#3B2114] sm:text-xl" x-text="activeComp.name"></h3>
                        </div>
                        <div class="flex shrink-0 items-center gap-2">
                            <a :href="'/cetak/lomba/' + activeComp.id + '/form-juri?skema=rekap'" target="_blank" rel="noopener" class="inline-flex h-9 items-center rounded-xl border border-[#D8C9BA] bg-white px-3.5 text-xs font-semibold text-[#4A2C1D] transition hover:bg-[#FAF8F5]">
                                Cetak Form Juri
                            </a>
                            <button type="button" @click="detailModalOpen = false" aria-label="Tutup detail lomba" class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-[#EDE7E0] text-[#4A2C1D] transition hover:bg-[#E2D6CA]">
                                <i data-lucide="x" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Body Single-Page (Tanpa Tab) --}}
                    <div class="min-h-0 flex-1 space-y-4 overflow-y-auto overscroll-contain p-4 text-xs sm:p-5">

                        {{-- 1. INFORMASI & DESKRIPSI --}}
                        <div>
                            @if ($canManageLomba)
                                <form
                                    method="POST"
                                    :action="'/panitia/lomba/' + detailForm.id"
                                    @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Perubahan Lomba?', text: 'Informasi, deskripsi, dan jadwal mata lomba akan diperbarui.' })"
                                    class="space-y-4 rounded-[22px] border border-[#E7DDD3] bg-white p-5 shadow-xs"
                                >
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="category" value="Umum">
                                    <div class="border-b border-black/[0.06] pb-3">
                                        <h4 class="text-sm font-bold text-[#3B2114]">Informasi &amp; Deskripsi</h4>
                                    </div>

                                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                                        <div class="sm:col-span-2">
                                            <label class="block font-semibold text-slate-700">Nama Mata Lomba</label>
                                            <input name="name" x-model="detailForm.name" required class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                        </div>

                                        <div>
                                            <label class="block font-semibold text-slate-700">PIC Lomba</label>
                                            <input name="pic_name" x-model="detailForm.pic_name" placeholder="Boleh dikosongkan / menyusul" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#1E293B]">
                                        </div>
                                        <div>
                                            <label class="block font-semibold text-slate-700">No. HP PIC</label>
                                            <input name="pic_phone" x-model="detailForm.pic_phone" placeholder="08xx-xxxx-xxxx" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#1E293B]">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-4">
                                        <div>
                                            <label class="block font-semibold text-slate-700">Hari</label>
                                            <select name="day_number" x-model="detailForm.day_number" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#1E293B]">
                                                <option value="">Menyusul nanti</option>
                                                <option value="1">Hari 1 (4 Apr)</option>
                                                <option value="2">Hari 2 (5 Apr)</option>
                                                <option value="3">Hari 3 (6 Apr)</option>
                                                <option value="4">Hari 4 (7 Apr)</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block font-semibold text-slate-700">Mulai</label>
                                            <input type="time" name="start_time" x-model="detailForm.start_time" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#1E293B]">
                                        </div>
                                        <div>
                                            <label class="block font-semibold text-slate-700">Selesai</label>
                                            <input type="time" name="end_time" x-model="detailForm.end_time" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#1E293B]">
                                        </div>
                                        <div>
                                            <label class="block font-semibold text-slate-700">Pos Lokasi</label>
                                            <input name="location_post" x-model="detailForm.location_post" placeholder="Menyusul nanti" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#1E293B]">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block font-semibold text-slate-700">Deskripsi Lomba</label>
                                        <textarea name="description" x-model="detailForm.description" rows="3" placeholder="Penjelasan singkat tujuan dan teknis mata lomba..." class="mt-1 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] p-3 font-medium text-[#1E293B]"></textarea>
                                    </div>

                                    <div>
                                        <label class="block font-semibold text-slate-700">Instruksi / Ketentuan Pos</label>
                                        <textarea name="instructions" x-model="detailForm.instructions" rows="2" placeholder="Aturan hadir, perlengkapan peserta, atau catatan pos..." class="mt-1 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] p-3 font-medium text-[#1E293B]"></textarea>
                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-black/[0.06] pt-3">
                                        <p class="text-[11px] font-medium text-slate-500">Status pelaksanaan dihitung otomatis sesuai waktu WIB.</p>
                                        <button type="submit" class="inline-flex h-9.5 cursor-pointer items-center rounded-xl bg-[#4A2C1D] px-5 font-semibold text-white transition hover:bg-[#3B2114]">
                                            Simpan Informasi
                                        </button>
                                    </div>
                                </form>
                            @else
                                <div class="space-y-4 rounded-[22px] border border-[#E7DDD3] bg-white p-5 shadow-xs">
                                    <h4 class="border-b border-black/[0.06] pb-3 text-sm font-bold text-[#3B2114]">Informasi &amp; Deskripsi</h4>
                                    <dl class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                                        <div>
                                            <dt class="text-[11px] font-medium text-slate-500">Tanggal &amp; Jam</dt>
                                            <dd class="mt-0.5 font-semibold tabular-nums text-[#1E293B]" x-text="activeComp.start_time && activeComp.end_time ? (activeComp.date_label + ' · ' + activeComp.start_time + '–' + activeComp.end_time + ' WIB') : 'Jadwal menyusul'"></dd>
                                        </div>
                                        <div>
                                            <dt class="text-[11px] font-medium text-slate-500">Pos Lokasi</dt>
                                            <dd class="mt-0.5 font-semibold text-[#1E293B]" x-text="activeComp.location_post || 'Lokasi menyusul'"></dd>
                                        </div>
                                        <div>
                                            <dt class="text-[11px] font-medium text-slate-500">PIC Lomba</dt>
                                            <dd class="mt-0.5 font-semibold text-[#4A2C1D]" x-text="(activeComp.pic_name || 'Belum ditentukan') + (activeComp.pic_phone ? ' (' + activeComp.pic_phone + ')' : '')"></dd>
                                        </div>
                                    </dl>
                                    <div class="border-t border-black/[0.06] pt-3">
                                        <p class="font-semibold text-[#3B2114]">Deskripsi Lomba</p>
                                        <p class="mt-1 leading-relaxed text-slate-600" x-text="activeComp.description || '-'"></p>
                                    </div>
                                    <div x-show="activeComp.instructions" class="border-t border-black/[0.06] pt-3">
                                        <p class="font-semibold text-[#3B2114]">Instruksi Pos</p>
                                        <p class="mt-1 leading-relaxed text-slate-600" x-text="activeComp.instructions"></p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- 2. DEWAN JURI & FORM JURI --}}
                        <div class="rounded-[22px] border border-[#E7DDD3] bg-white p-5 shadow-xs">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-black/[0.06] pb-3.5">
                                <div>
                                    <h4 class="text-sm font-bold text-[#3B2114]">Dewan Juri</h4>
                                    <p class="mt-0.5 text-[11px] font-medium text-slate-500">Tetapkan 0 hingga 5 dewan juri. Akun juri dibuat oleh Admin IT.</p>
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <a :href="'/cetak/lomba/' + activeComp.id + '/form-juri?skema=rekap'" target="_blank" rel="noopener" class="inline-flex h-8.5 items-center rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-[11px] font-semibold text-[#4A2C1D] hover:bg-white">
                                        Cetak Form Juri
                                    </a>
                                    <a :href="'/cetak/lomba/' + activeComp.id + '/form-juri-pdf'" target="_blank" rel="noopener" class="inline-flex h-8.5 items-center rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-[11px] font-semibold text-[#4A2C1D] hover:bg-white">
                                        Unduh PDF
                                    </a>
                                </div>
                            </div>

                            @if ($canManageJuri)
                                <form method="POST" :action="'/panitia/lomba/' + activeComp.id + '/juri'" class="mt-4 space-y-3">
                                    @csrf

                                    <template x-if="allJudges.length === 0">
                                        <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs font-medium text-amber-900">
                                            Belum ada akun Dewan Juri yang dibuat oleh Admin IT.
                                        </div>
                                    </template>

                                    <div class="space-y-2.5">
                                        <template x-for="(uid, idx) in selectedJudgeIds" :key="'jslot-'+idx">
                                            <div class="flex items-center gap-2.5">
                                                <span class="w-16 shrink-0 font-semibold text-[#4A2C1D]" x-text="'Juri ' + (idx + 1)"></span>
                                                <select name="judge_user_ids[]" x-model="selectedJudgeIds[idx]" class="h-10 flex-1 rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#1E293B]">
                                                    <option value="">-- Pilih Akun Juri --</option>
                                                    <template x-for="j in allJudges" :key="'optj-'+idx+'-'+j.id">
                                                        <option :value="j.id" x-text="j.name + (j.assigned_competitions_summary ? ' (' + j.assigned_competitions_summary + ')' : ' (Tersedia)')"></option>
                                                    </template>
                                                </select>
                                                <button type="button" @click="removeJudgeSlot(idx)" aria-label="Hapus slot juri" class="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-red-200 bg-red-50 text-red-700 transition hover:bg-red-600 hover:text-white">
                                                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                                                </button>
                                            </div>
                                        </template>
                                        <div x-show="selectedJudgeIds.length === 0" x-cloak class="rounded-2xl border border-dashed border-[#D8C9BA] bg-[#FAF8F5] px-4 py-5 text-center text-xs font-medium text-slate-500">
                                            Belum ada juri yang ditetapkan pada mata lomba ini.
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-black/[0.06] pt-3">
                                        <button
                                            type="button"
                                            @click="addJudgeSlot()"
                                            :disabled="selectedJudgeIds.length >= 5"
                                            class="inline-flex h-9 cursor-pointer items-center gap-1.5 rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-xs font-semibold text-[#4A2C1D] transition hover:bg-white disabled:cursor-not-allowed disabled:opacity-45"
                                        >
                                            <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                                            <span>Tambah Juri</span>
                                        </button>

                                        <button type="submit" class="inline-flex h-9.5 cursor-pointer items-center rounded-xl bg-[#4A2C1D] px-5 text-xs font-semibold text-white transition hover:bg-[#3B2114]">
                                            Simpan Juri
                                        </button>
                                    </div>
                                </form>
                            @else
                                <div class="mt-4 space-y-2">
                                    <template x-for="j in activeComp.judges" :key="'roj-'+j.index">
                                        <div class="flex items-center justify-between rounded-xl border border-[#E7DDD3] bg-[#FAF8F5] px-4 py-2.5">
                                            <span class="font-semibold text-[#4A2C1D]" x-text="j.label"></span>
                                            <span class="font-medium text-[#1E293B]" x-text="j.user_name"></span>
                                        </div>
                                    </template>
                                    <p x-show="activeComp.judges.length === 0" x-cloak class="py-5 text-center text-xs font-medium text-slate-500">Belum ada juri yang ditetapkan.</p>
                                </div>
                            @endif
                        </div>

                        {{-- 3. INDIKATOR PENILAIAN (RUBRIK) --}}
                        <div class="space-y-4">
                            <div class="overflow-hidden rounded-[22px] border border-[#E7DDD3] bg-white shadow-xs">
                                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-black/[0.06] bg-[#FAF8F5] px-5 py-3">
                                    <h4 class="text-sm font-bold text-[#3B2114]">Indikator Penilaian</h4>
                                    <span class="rounded-full px-3 py-1 text-[11px] font-semibold tabular-nums" :class="totalRubricWeight === 100 ? 'bg-emerald-50 text-[#15803D]' : 'bg-amber-50 text-[#B45309]'" x-text="'Total Bobot: ' + totalRubricWeight + '%'"></span>
                                </div>

                                <div class="divide-y divide-black/[0.05]">
                                    <template x-for="crit in activeComp.criteria" :key="'mr-'+crit.id">
                                        <div class="p-4">
                                            @if ($canManageLomba)
                                                <form method="POST" :action="'/panitia/lomba/' + activeComp.id + '/rubrik/' + crit.id" class="grid grid-cols-1 gap-2.5 sm:grid-cols-12 sm:items-end">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="sm:col-span-5">
                                                        <label class="block text-[10px] font-semibold uppercase tracking-wider text-slate-500">Nama Indikator</label>
                                                        <input name="name" :value="crit.name" required class="mt-1 h-9.5 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#1E293B]">
                                                    </div>
                                                    <div class="grid grid-cols-3 gap-2 sm:col-span-4">
                                                        <div>
                                                            <label class="block text-[10px] font-semibold uppercase tracking-wider text-slate-500">Min</label>
                                                            <input type="number" name="min_score" :value="crit.min_score" min="0" max="99" required class="mt-1 h-9.5 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-2.5 text-center font-semibold tabular-nums">
                                                        </div>
                                                        <div>
                                                            <label class="block text-[10px] font-semibold uppercase tracking-wider text-slate-500">Maks</label>
                                                            <input type="number" name="max_score" :value="crit.max_score" min="1" max="100" required class="mt-1 h-9.5 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-2.5 text-center font-semibold tabular-nums">
                                                        </div>
                                                        <div>
                                                            <label class="block text-[10px] font-semibold uppercase tracking-wider text-slate-500">Bobot %</label>
                                                            <input type="number" name="weight_percent" :value="crit.weight_percent" min="1" max="100" required class="mt-1 h-9.5 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-2.5 text-center font-semibold tabular-nums">
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center justify-end gap-1.5 sm:col-span-3">
                                                        <button type="submit" class="inline-flex h-9.5 cursor-pointer items-center rounded-xl bg-[#4A2C1D] px-3.5 text-xs font-semibold text-white transition hover:bg-[#3B2114]">
                                                            Simpan
                                                        </button>
                                                        <button type="button" @click="submitDeleteRubric(crit)" class="inline-flex h-9.5 cursor-pointer items-center rounded-xl border border-red-200 bg-red-50 px-3 text-xs font-semibold text-red-700 transition hover:bg-red-600 hover:text-white">
                                                            Hapus
                                                        </button>
                                                    </div>
                                                </form>
                                            @else
                                                <div class="flex items-center justify-between gap-3">
                                                    <p class="font-semibold text-[#1E293B]" x-text="crit.name"></p>
                                                    <span class="rounded-full bg-[#FAF8F5] px-3 py-1 text-[11px] font-semibold tabular-nums text-[#4A2C1D]" x-text="crit.min_score + '–' + crit.max_score + ' · Bobot ' + crit.weight_percent + '%'"></span>
                                                </div>
                                            @endif
                                        </div>
                                    </template>
                                    <div x-show="activeComp.criteria.length === 0" x-cloak class="px-5 py-8 text-center text-xs font-medium text-slate-400">
                                        Belum ada indikator penilaian pada lomba ini.
                                    </div>
                                </div>

                                @if ($canManageLomba)
                                    <form method="POST" :action="'/panitia/lomba/' + activeComp.id + '/rubrik'" class="space-y-3 border-t border-black/[0.06] bg-[#FAF8F5] p-4 sm:p-5">
                                        @csrf
                                        <p class="text-xs font-semibold text-[#3B2114]">+ Tambah Indikator Baru</p>
                                        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-12 sm:items-end">
                                            <div class="sm:col-span-5">
                                                <label class="block text-[10px] font-semibold uppercase tracking-wider text-slate-500">Nama Indikator</label>
                                                <input name="name" required placeholder="mis. Kekuatan Simpul" class="mt-1 h-9.5 w-full rounded-xl border border-[#D8C9BA] bg-white px-3 font-medium text-[#1E293B]">
                                            </div>
                                            <div class="grid grid-cols-3 gap-2 sm:col-span-5">
                                                <div>
                                                    <label class="block text-[10px] font-semibold uppercase tracking-wider text-slate-500">Min</label>
                                                    <input type="number" name="min_score" value="60" min="0" max="99" required class="mt-1 h-9.5 w-full rounded-xl border border-[#D8C9BA] bg-white px-2.5 text-center font-semibold tabular-nums">
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] font-semibold uppercase tracking-wider text-slate-500">Maks</label>
                                                    <input type="number" name="max_score" value="100" min="1" max="100" required class="mt-1 h-9.5 w-full rounded-xl border border-[#D8C9BA] bg-white px-2.5 text-center font-semibold tabular-nums">
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] font-semibold uppercase tracking-wider text-slate-500">Bobot %</label>
                                                    <input type="number" name="weight_percent" value="25" min="1" max="100" required class="mt-1 h-9.5 w-full rounded-xl border border-[#D8C9BA] bg-white px-2.5 text-center font-semibold tabular-nums">
                                                </div>
                                            </div>
                                            <div class="sm:col-span-2">
                                                <button type="submit" class="inline-flex h-9.5 w-full cursor-pointer items-center justify-center rounded-xl bg-[#15803D] px-4 font-semibold text-white transition hover:brightness-110">
                                                    Tambah
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                @endif
                            </div>

                            @if ($canManageLomba)
                                <form x-ref="deleteRubricForm" method="POST" action="" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </template>

    @if ($canManageLomba)
        {{-- MODAL TAMBAH MATA LOMBA (LEBAR, TANPA SCROLL, STICKY FOOTER) --}}
        <template x-teleport="body">
            <div x-show="createModalOpen" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-[#24130A]/55 p-3 backdrop-blur-sm sm:p-6" @click.self="createModalOpen = false" @keydown.escape.window="createModalOpen = false">
                <div role="dialog" aria-modal="true" class="flex max-h-[calc(100dvh-2rem)] min-h-0 w-full max-w-2xl flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-[#F7F4F0] shadow-2xl">
                    <div class="flex shrink-0 items-center justify-between border-b border-[#E7DDD3] bg-white px-6 py-4">
                        <h3 class="font-display text-lg font-bold tracking-tight text-[#3B2114]">Tambah Mata Lomba</h3>
                        <button type="button" @click="createModalOpen = false" aria-label="Tutup modal tambah lomba" class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-[#EDE7E0] text-[#4A2C1D] transition hover:bg-[#E2D6CA]">
                            <i data-lucide="x" class="h-4 w-4"></i>
                        </button>
                    </div>

                    <form method="POST" action="{{ route('panitia.lomba.store') }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Tambahkan Lomba Baru?', text: 'Mata lomba baru dibuat tanpa juri. Anda dapat mengatur deskripsi, rubrik, dan juri lewat tombol Detail.' })" class="flex min-h-0 flex-1 flex-col">
                        @csrf
                        <input type="hidden" name="category" value="Umum">
                        <div class="p-5 sm:p-6">
                            <div class="grid grid-cols-1 gap-3.5 rounded-[22px] border border-[#E7DDD3] bg-white p-5 text-xs shadow-xs sm:grid-cols-2">
                                <div>
                                    <label class="block font-semibold text-slate-700">Nama Mata Lomba <span class="text-[#B51F20]">*</span></label>
                                    <input name="name" required placeholder="Nama lomba..." class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#1E293B]">
                                </div>
                                <div>
                                    <label class="block font-semibold text-slate-700">Pos Lokasi <span class="font-normal text-slate-500">(Opsional)</span></label>
                                    <input name="location_post" placeholder="Boleh menyusul" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#1E293B]">
                                </div>

                                <div>
                                    <label class="block font-semibold text-slate-700">PIC Lomba <span class="font-normal text-slate-500">(Opsional)</span></label>
                                    <input name="pic_name" placeholder="Boleh menyusul" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#1E293B]">
                                </div>
                                <div>
                                    <label class="block font-semibold text-slate-700">No. HP PIC <span class="font-normal text-slate-500">(Opsional)</span></label>
                                    <input name="pic_phone" placeholder="0812-xxxx-xxxx" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#1E293B]">
                                </div>

                                <div class="grid grid-cols-3 gap-3 sm:col-span-2">
                                    <div>
                                        <label class="block font-semibold text-slate-700">Hari</label>
                                        <select name="day_number" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#1E293B]">
                                            <option value="">Menyusul</option>
                                            <option value="1">Hari 1</option>
                                            <option value="2">Hari 2</option>
                                            <option value="3">Hari 3</option>
                                            <option value="4">Hari 4</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block font-semibold text-slate-700">Mulai</label>
                                        <input type="time" name="start_time" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#1E293B]">
                                    </div>
                                    <div>
                                        <label class="block font-semibold text-slate-700">Selesai</label>
                                        <input type="time" name="end_time" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#1E293B]">
                                    </div>
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="block font-semibold text-slate-700">Deskripsi Lomba <span class="font-normal text-slate-500">(Opsional)</span></label>
                                    <textarea name="description" rows="2" placeholder="Deskripsi singkat mata lomba..." class="mt-1 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] p-3 text-sm font-medium text-[#1E293B]"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center justify-end gap-2.5 border-t border-[#E7DDD3] bg-white px-6 py-3.5">
                            <button type="button" @click="createModalOpen = false" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-5 text-xs font-semibold text-[#2E1A0F] transition hover:bg-[#FAF8F5]">Batal</button>
                            <button type="submit" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-6 text-xs font-semibold text-white transition hover:bg-[#3B2114]">Simpan Lomba</button>
                        </div>
                    </form>
                </div>
            </div>
        </template>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function kwardaLombaManager() {
        return {
            competitions: @json($competitions),
            allJudges: @json($judges),
            dayFilter: 0,
            search: '',

            createModalOpen: false,
            detailModalOpen: false,
            activeComp: null,
            detailForm: { id: null, code: '', name: '', day_number: '', location_post: '', pic_name: '', pic_phone: '', start_time: '', end_time: '', description: '', instructions: '' },
            selectedJudgeIds: [],

            init() {
                const openId = @json($openLombaId ?? null);
                if (openId) {
                    const target = this.competitions.find((c) => Number(c.id) === Number(openId));
                    if (target) {
                        this.openDetailModal(target);
                    }
                }
            },

            get filteredCompetitions() {
                return this.competitions.filter((c) => {
                    if (this.dayFilter !== 0 && Number(c.day_number) !== this.dayFilter) return false;
                    if (this.search.trim() !== '') {
                        const q = this.search.toLowerCase();
                        return (c.code || '').toLowerCase().includes(q)
                            || (c.name || '').toLowerCase().includes(q)
                            || (c.location_post || '').toLowerCase().includes(q)
                            || (c.pic_name || '').toLowerCase().includes(q);
                    }
                    return true;
                });
            },

            get totalRubricWeight() {
                if (!this.activeComp) return 0;
                return (this.activeComp.criteria || []).reduce((acc, item) => acc + Number(item.weight_percent || 0), 0);
            },

            openCreateModal() {
                this.createModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            openDetailModal(c) {
                this.activeComp = c;
                this.detailForm = {
                    id: c.id,
                    code: c.code || '',
                    name: c.name || '',
                    day_number: c.day_number ?? '',
                    location_post: c.location_post || '',
                    pic_name: c.pic_name || '',
                    pic_phone: c.pic_phone || '',
                    start_time: c.start_time || '',
                    end_time: c.end_time || '',
                    description: c.description || '',
                    instructions: c.instructions || '',
                };
                this.selectedJudgeIds = (c.judges || []).map((j) => String(j.user_id));
                this.detailModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            addJudgeSlot() {
                if (this.selectedJudgeIds.length >= 5) return;
                this.selectedJudgeIds.push('');
                this.$nextTick(() => window.refreshLucide?.());
            },

            removeJudgeSlot(idx) {
                this.selectedJudgeIds.splice(idx, 1);
            },

            submitDeleteRubric(crit) {
                const form = this.$refs.deleteRubricForm;
                if (!form || !this.activeComp) return;
                form.action = '/panitia/lomba/' + this.activeComp.id + '/rubrik/' + crit.id;
                if (typeof window.lt4ConfirmSubmit === 'function') {
                    window.lt4ConfirmSubmit(
                        { target: form, preventDefault() {} },
                        { title: 'Hapus Indikator?', text: 'Indikator "' + crit.name + '" akan dihapus dari lomba ini.', confirmText: 'Ya, Hapus' }
                    );
                } else {
                    form.submit();
                }
            },

            statusLabel(status) {
                return { selesai: 'Final', input_nilai: 'Input Nilai', eskalasi_telat: 'Terkunci', berlangsung: 'Berlangsung', terjadwal: 'Terjadwal' }[status] || status;
            },

            statusBadge(status) {
                return { selesai: 'bg-emerald-50 text-[#15803D]', input_nilai: 'bg-amber-50 text-[#B45309]', eskalasi_telat: 'bg-red-50 text-red-700', berlangsung: 'bg-sky-50 text-sky-700', terjadwal: 'bg-slate-100 text-slate-600' }[status] || 'bg-slate-100 text-slate-600';
            }
        };
    }
</script>
@endpush
