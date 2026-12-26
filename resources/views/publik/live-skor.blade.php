@extends('layouts.layout')

@section('title', 'Live Score · LT-IV Aceh ' . $eventYear)
@section('meta_description', 'Papan skor langsung dan klasemen medali resmi Lomba Tingkat IV (LT-IV) Pramuka Penggalang Aceh untuk Regu Putra dan Regu Putri.')
@section('hide-chrome', true)

@section('content')
<div x-data="lt4LiveScore()" x-init="init()" class="min-h-screen bg-[#FAF7F3] text-[#2E1A0F]">

    {{-- HEADER RESMI (DARK WARM SCOUT COCOA) --}}
    <header class="sticky top-0 z-30 border-b border-white/10 bg-[#24130A]/95 text-white backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <a href="{{ route('landing') }}" class="flex items-center gap-2 rounded-xl bg-white/95 px-2.5 py-1.5 shadow-sm">
                    <img src="{{ asset('images/logos/logo-kwarda-aceh.webp') }}" alt="Logo Kwarda Aceh" width="26" height="32" decoding="async" class="h-7 w-7 object-contain sm:h-8 sm:w-8">
                    <span class="h-5 w-px bg-[#4A2C1D]/20"></span>
                    <img src="{{ asset('images/logos/logo-lt4.webp') }}" alt="Logo Resmi LT-IV Aceh" width="35" height="28" decoding="async" class="h-6 w-auto object-contain sm:h-7">
                </a>
                <div class="min-w-0">
                    <h1 class="font-display text-base font-bold leading-tight tracking-tight text-white sm:text-lg">
                        Live Score LT-IV Aceh {{ $eventYear }}
                    </h1>
                    <p class="truncate text-[11px] font-medium text-amber-100/75">
                        Posko Utama Seulawah Scout Camp, Pidie, Aceh
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/35 bg-emerald-500/15 px-3 py-1 text-[11px] font-semibold text-emerald-200 tabular-nums">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                    </span>
                    <span x-text="updatedAt"></span>
                </span>

                <button
                    type="button"
                    @click="refreshFeed(true)"
                    title="Muat ulang nilai terbaru"
                    class="lt4-press inline-flex h-8.5 cursor-pointer items-center gap-1.5 rounded-full border border-white/15 bg-white/[0.08] px-3 text-xs font-semibold text-amber-50 transition hover:bg-white/15"
                >
                    <i data-lucide="refresh-cw" class="h-3.5 w-3.5" :class="loadingFeed ? 'animate-spin' : ''"></i>
                    <span class="hidden sm:inline">Perbarui</span>
                </button>

                <div class="inline-flex rounded-full border border-white/15 bg-black/30 p-0.5">
                    <button
                        type="button"
                        @click="pageTab = 'skor'"
                        class="cursor-pointer rounded-full px-3 py-1 text-xs font-semibold transition"
                        :class="pageTab === 'skor' ? 'bg-[#B51F20] text-white' : 'text-amber-100/75 hover:text-white'"
                    >
                        Skor Lomba
                    </button>
                    <button
                        type="button"
                        @click="pageTab = 'klasemen'"
                        class="cursor-pointer rounded-full px-3 py-1 text-xs font-semibold transition"
                        :class="pageTab === 'klasemen' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/75 hover:text-white'"
                    >
                        Klasemen Medali
                    </button>
                </div>

                <button
                    type="button"
                    x-show="pageTab === 'skor' && competitions.length > 0"
                    @click="autoSlide = !autoSlide"
                    class="lt4-press hidden h-8.5 cursor-pointer items-center gap-1.5 rounded-full border px-3 text-xs font-semibold transition md:inline-flex"
                    :class="autoSlide ? 'border-[#F59E0B] bg-[#F59E0B] text-[#24130A]' : 'border-white/15 bg-white/[0.08] text-amber-50 hover:bg-white/15'"
                >
                    <i data-lucide="play" x-show="!autoSlide" class="h-3 w-3"></i>
                    <i data-lucide="pause" x-show="autoSlide" x-cloak class="h-3 w-3"></i>
                    <span x-text="autoSlide ? 'Slide On' : 'Slide'"></span>
                </button>

                <a href="{{ route('landing') }}" class="lt4-press inline-flex h-8.5 items-center gap-1.5 rounded-full border border-white/15 bg-white/[0.08] px-3 text-xs font-semibold text-white transition hover:bg-white/15">
                    <i data-lucide="arrow-left" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                    <span class="hidden sm:inline">Beranda</span>
                </a>
            </div>
        </div>
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">

        {{-- ============================================================
             MODE 1: SKOR LOMBA (GAYA PORTAL PERINGKAT RESMI)
             ============================================================ --}}
        <section x-show="pageTab === 'skor'" class="space-y-5">

            {{-- EMPTY STATE PRODUCTION (SAAT BELUM ADA LOMBA / PENILAIAN) --}}
            <template x-if="competitions.length === 0">
                <div class="rounded-[24px] border border-dashed border-[#DFD2C5] bg-white px-6 py-20 text-center shadow-xs">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#FAF3EA] text-[#B45309] ring-1 ring-[#E7DDD3]">
                        <i data-lucide="trophy" class="h-7 w-7"></i>
                    </span>
                    <h2 class="mt-5 font-display text-xl font-bold text-[#2E1A0F] sm:text-2xl">
                        Live Score &amp; Penilaian Belum Dimulai
                    </h2>
                    <p class="mx-auto mt-2 max-w-lg text-sm font-normal leading-relaxed text-[#6B5B4E]">
                        Daftar mata lomba dan perolehan nilai akan tayang otomatis secara real-time setelah dipublikasikan oleh Panitia &amp; Dewan Juri Kwarda Aceh.
                    </p>
                    <a href="{{ route('landing') }}" class="lt4-press mt-6 inline-flex h-10 items-center gap-2 rounded-full bg-[#3B2114] px-5 text-xs font-semibold text-white transition hover:bg-[#2E1A0F]">
                        <i data-lucide="arrow-left" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            </template>

            {{-- BAR LOMBA AKTIF + PEMILIH LOMBA TERSEMBUNYI --}}
            <template x-if="activeComp">
                <div class="space-y-5">
                    <div class="flex flex-col justify-between gap-4 rounded-[20px] border border-[#E7DDD3] border-l-4 border-l-[#B51F20] bg-white p-5 shadow-xs sm:flex-row sm:items-center sm:px-6">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2 text-xs font-medium text-[#6B5B4E]">
                                <span class="font-semibold text-[#B51F20]" x-text="'Hari ' + activeComp.day_number"></span>
                                <span class="text-[#D6C7B8]">&middot;</span>
                                <span class="tabular-nums" x-text="(activeComp.start_time || '-') + '–' + (activeComp.end_time || '-') + ' WIB'"></span>
                                <span class="text-[#D6C7B8]">&middot;</span>
                                <span x-text="activeComp.location_post"></span>
                                <span
                                    class="ml-1 inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-semibold"
                                    :class="activeComp.is_embargoed ? 'bg-red-50 text-[#B51F20] ring-1 ring-red-200' : statusBadgeClass(activeComp.status)"
                                    x-text="activeComp.is_embargoed ? 'Malam Penutupan' : statusLabel(activeComp.status)"
                                ></span>
                            </div>
                            <h2 class="mt-1.5 font-display text-xl font-bold tracking-[-0.02em] text-[#2E1A0F] sm:text-2xl" x-text="activeComp.name"></h2>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
                            <button
                                type="button"
                                @click="stepCompetition(-1)"
                                aria-label="Mata lomba sebelumnya"
                                class="lt4-press flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl border border-[#E7DDD3] bg-[#FAF8F5] text-[#4A2C1D] transition hover:border-[#B51F20]/40 hover:bg-white hover:text-[#B51F20]"
                            >
                                <i data-lucide="chevron-left" class="h-4 w-4"></i>
                            </button>

                            <button
                                type="button"
                                @click="openCompPicker()"
                                class="lt4-press inline-flex h-10 cursor-pointer items-center gap-2 rounded-xl bg-[#2E1A0F] px-4 text-xs font-semibold text-white shadow-xs transition hover:bg-[#4A2C1D]"
                            >
                                <i data-lucide="list-filter" class="h-4 w-4 text-[#FCD34D]"></i>
                                <span>Ganti Mata Lomba</span>
                                <span class="rounded-md bg-white/15 px-1.5 py-0.5 text-[11px] font-semibold tabular-nums text-[#FCD34D]" x-text="competitions.length"></span>
                            </button>

                            <button
                                type="button"
                                @click="stepCompetition(1)"
                                aria-label="Mata lomba berikutnya"
                                class="lt4-press flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl border border-[#E7DDD3] bg-[#FAF8F5] text-[#4A2C1D] transition hover:border-[#B51F20]/40 hover:bg-white hover:text-[#B51F20]"
                            >
                                <i data-lucide="chevron-right" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </div>

                    {{-- KONDISI A: LOMBA DIRAHASIAKAN (MALAM PENUTUPAN) --}}
                    <template x-if="activeComp.is_embargoed">
                        <div class="rounded-[20px] border border-[#E7DDD3] bg-white px-6 py-16 text-center shadow-xs sm:px-10 sm:py-20">
                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#FEF2F2] text-[#B51F20] ring-1 ring-[#B51F20]/20">
                                <i data-lucide="lock" class="h-8 w-8"></i>
                            </div>
                            <h3 class="mt-5 font-display text-xl font-bold text-[#2E1A0F] sm:text-2xl">
                                Hasil Lomba Ini Dirahasiakan Sementara
                            </h3>
                            <p class="mx-auto mt-2 max-w-lg text-sm font-normal leading-relaxed text-[#6B5B4E]">
                                Seluruh nilai dan peringkat disimpan aman oleh Panitia &amp; Admin IT untuk diumumkan secara resmi pada <strong class="font-semibold text-[#2E1A0F]">Malam Penutupan LT-IV Aceh {{ $eventYear }}</strong>.
                            </p>
                            <div class="mt-6 inline-flex items-center gap-2.5 rounded-full border border-[#E7DDD3] bg-[#FAF8F5] px-4 py-2 text-xs text-[#5C4B3E]">
                                <span class="h-2 w-2 rounded-full bg-[#F59E0B]"></span>
                                <span>Progres Penilaian Juri:</span>
                                <strong class="font-semibold tabular-nums text-[#2E1A0F]" x-text="compJudgeEntryProgress(activeComp)"></strong>
                            </div>
                        </div>
                    </template>

                    {{-- KONDISI B: TABEL PERINGKAT RESMI 23 KWARCAB --}}
                    <template x-if="!activeComp.is_embargoed">
                        <div class="overflow-hidden rounded-[20px] border border-[#E7DDD3] bg-white shadow-xs">
                            {{-- Bar Fokus Utama: Tab Putra / Putri + Pencarian --}}
                            <div class="flex flex-col justify-between gap-3 border-b border-[#EFE6DC] bg-[#FAF8F5] px-4 py-3 sm:flex-row sm:items-center sm:px-6">
                                <div role="tablist" aria-label="Kategori Regu" class="inline-flex w-full rounded-xl border border-[#DFD2C5] bg-white p-1 sm:w-auto">
                                    <button
                                        type="button"
                                        role="tab"
                                        :aria-selected="gender === 'putra'"
                                        @click="gender = 'putra'"
                                        class="flex-1 cursor-pointer rounded-lg px-5 py-2 text-xs font-semibold transition sm:flex-none"
                                        :class="gender === 'putra' ? 'bg-[#B51F20] text-white shadow-xs' : 'text-[#5C4B3E] hover:text-[#2E1A0F]'"
                                    >
                                        Regu Putra
                                    </button>
                                    <button
                                        type="button"
                                        role="tab"
                                        :aria-selected="gender === 'putri'"
                                        @click="gender = 'putri'"
                                        class="flex-1 cursor-pointer rounded-lg px-5 py-2 text-xs font-semibold transition sm:flex-none"
                                        :class="gender === 'putri' ? 'bg-[#B51F20] text-white shadow-xs' : 'text-[#5C4B3E] hover:text-[#2E1A0F]'"
                                    >
                                        Regu Putri
                                    </button>
                                </div>

                                <div class="relative w-full sm:w-64">
                                    <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#8C7A6B]"></i>
                                    <input
                                        type="text"
                                        x-model="searchTeam"
                                        placeholder="Cari Kwarcab atau sekolah..."
                                        class="h-9 w-full rounded-xl border border-[#DFD2C5] bg-white pl-8.5 pr-3 text-xs font-medium text-[#2E1A0F] placeholder:text-[#A39386] focus:border-[#4A2C1D] focus:outline-none"
                                    >
                                </div>
                            </div>

                            {{-- Notice Input Nilai Berjalan --}}
                            <template x-if="activeComp.status === 'input_nilai'">
                                <div class="flex items-center gap-2 border-b border-amber-200 bg-amber-50/80 px-5 py-2.5 text-xs font-medium text-[#92400E] sm:px-6">
                                    <i data-lucide="clock" class="h-3.5 w-3.5 shrink-0 text-[#D97706]"></i>
                                    <span>Sebagian dewan juri sedang menginput nilai. Nilai Umum tayang otomatis setelah seluruh juri selesai menilai.</span>
                                </div>
                            </template>
                            <template x-if="activeComp.status === 'eskalasi_telat'">
                                <div class="flex items-center gap-2 border-b border-red-200 bg-red-50/80 px-5 py-2.5 text-xs font-medium text-[#991B1B] sm:px-6">
                                    <i data-lucide="shield-alert" class="h-3.5 w-3.5 shrink-0 text-[#B51F20]"></i>
                                    <span>Batas waktu input juri telah berakhir; nilai terkait terkunci dan dipantau oleh Kwarda &amp; Admin IT.</span>
                                </div>
                            </template>

                            {{-- Tabel Desktop Formal ala Kementerian / IPDN --}}
                            <div class="hidden overflow-x-auto md:block">
                                <table class="w-full border-collapse text-left text-sm">
                                    <thead class="bg-[#2E1A0F] text-[11px] font-semibold uppercase tracking-[0.06em] text-amber-50">
                                        <tr>
                                            <th class="w-20 px-5 py-3.5 text-center">Peringkat</th>
                                            <th class="px-4 py-3.5">Kontingen Kwarcab</th>
                                            <template x-for="j in activeComp.judges" :key="'lsj-'+j.index">
                                                <th class="px-4 py-3.5 text-center" x-text="j.label"></th>
                                            </template>
                                            <th class="bg-[#3B2114] px-4 py-3.5 text-center text-[#FCD34D]">Nilai Umum</th>
                                            <th class="w-28 px-5 py-3.5 text-right">Rincian</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#F0E8DF]">
                                        <template x-for="(row, idx) in filteredRows" :key="'lsr-'+row.team_id">
                                            <tr class="transition hover:bg-[#FAF7F3]" :class="idx % 2 === 1 ? 'bg-[#FCFBF9]' : 'bg-white'">
                                                <td class="px-5 py-3 text-center">
                                                    <span
                                                        class="inline-flex h-8 min-w-[2rem] items-center justify-center rounded-lg px-2 text-xs font-bold tabular-nums"
                                                        :class="row.is_disqualified
                                                            ? 'bg-red-100 text-[#B51F20]'
                                                            : (row.rank === 1
                                                                ? 'bg-[#F59E0B] text-[#24130A]'
                                                                : (row.rank === 2
                                                                    ? 'bg-slate-200 text-slate-900'
                                                                    : (row.rank === 3
                                                                        ? 'bg-amber-700 text-white'
                                                                        : 'bg-[#F4ECE3] text-[#4A2C1D]')))"
                                                        x-text="row.is_disqualified ? 'DQ' : (row.rank ? row.rank + (row.is_tied ? '=' : '') : '—')"
                                                    ></span>
                                                </td>

                                                <td class="px-4 py-3">
                                                    <p class="text-sm font-semibold text-[#2E1A0F]" x-text="row.display_name"></p>
                                                    <p class="text-xs font-normal text-[#6B5B4E]" x-text="row.school_name || row.team_name"></p>
                                                </td>

                                                <template x-for="cell in row.judge_cells" :key="'lsc-'+row.team_id+'-'+cell.judge_index">
                                                    <td class="px-4 py-3 text-center">
                                                        <template x-if="cell.status === 'submitted' || cell.status === 'overridden'">
                                                            <span class="text-sm font-semibold tabular-nums text-[#2E1A0F]" x-text="cell.display"></span>
                                                        </template>
                                                        <template x-if="cell.status === 'locked_late'">
                                                            <span class="text-xs font-semibold text-[#B51F20]">Terkunci</span>
                                                        </template>
                                                        <template x-if="cell.status === 'pending' || cell.status === 'draft'">
                                                            <span class="text-xs font-normal text-[#A39386]">—</span>
                                                        </template>
                                                    </td>
                                                </template>

                                                <td class="bg-[#FAF6F0]/70 px-4 py-3 text-center">
                                                    <template x-if="row.all_judges_submitted && row.public_final_score !== null">
                                                        <span class="font-display text-base font-bold tabular-nums text-[#15803D]" x-text="Number(row.public_final_score).toFixed(2)"></span>
                                                    </template>
                                                    <template x-if="!row.all_judges_submitted || row.public_final_score === null">
                                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold" :class="row.has_late_lock ? 'bg-red-50 text-[#B51F20]' : 'bg-amber-50 text-[#B45309]'" x-text="row.has_late_lock ? 'Terkunci' : row.submitted_count + '/' + row.total_judges + ' Juri'"></span>
                                                    </template>
                                                </td>

                                                <td class="px-5 py-3 text-right">
                                                    <button type="button" @click="openDetail(row)" class="lt4-press inline-flex cursor-pointer items-center gap-1 rounded-lg border border-[#E7DDD3] bg-white px-3 py-1.5 text-xs font-semibold text-[#4A2C1D] transition hover:border-[#B51F20]/50 hover:text-[#B51F20]">
                                                        <span>Detail</span>
                                                        <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>

                            {{-- Daftar Mobile Ringkas --}}
                            <div class="divide-y divide-[#F0E8DF] md:hidden">
                                <template x-for="row in filteredRows" :key="'lsm-'+row.team_id">
                                    <div class="p-4">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="flex min-w-0 items-start gap-3">
                                                <span
                                                    class="flex h-8 min-w-[2rem] shrink-0 items-center justify-center rounded-lg px-1.5 text-xs font-bold tabular-nums"
                                                    :class="row.is_disqualified ? 'bg-red-100 text-[#B51F20]' : (row.rank === 1 ? 'bg-[#F59E0B] text-[#24130A]' : (row.rank ? 'bg-[#F4ECE3] text-[#4A2C1D]' : 'bg-slate-100 text-slate-400'))"
                                                    x-text="row.is_disqualified ? 'DQ' : (row.rank ? row.rank : '—')"
                                                ></span>
                                                <div class="min-w-0">
                                                    <p class="truncate text-sm font-semibold text-[#2E1A0F]" x-text="row.display_name"></p>
                                                    <p class="truncate text-xs font-normal text-[#6B5B4E]" x-text="row.school_name || row.team_name"></p>
                                                </div>
                                            </div>

                                            <template x-if="row.all_judges_submitted && row.public_final_score !== null">
                                                <span class="shrink-0 font-display text-base font-bold tabular-nums text-[#15803D]" x-text="Number(row.public_final_score).toFixed(2)"></span>
                                            </template>
                                            <template x-if="!row.all_judges_submitted || row.public_final_score === null">
                                                <span class="shrink-0 rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-[#B45309]" x-text="row.has_late_lock ? 'Terkunci' : row.submitted_count + '/' + row.total_judges + ' Juri'"></span>
                                            </template>
                                        </div>

                                        <div class="mt-2.5 flex items-center justify-between gap-2 pl-11">
                                            <div class="flex flex-wrap gap-x-3 gap-y-1 text-[11px] text-[#6B5B4E]">
                                                <template x-for="cell in row.judge_cells" :key="'lsmc-'+row.team_id+'-'+cell.judge_index">
                                                    <span class="tabular-nums" x-text="cell.label + ': ' + cell.display"></span>
                                                </template>
                                            </div>
                                            <button type="button" @click="openDetail(row)" class="shrink-0 cursor-pointer text-xs font-semibold text-[#B51F20]">
                                                Detail
                                            </button>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            {{-- Empty Search State --}}
                            <div x-show="filteredRows.length === 0" x-cloak class="px-6 py-12 text-center">
                                <p class="text-sm font-semibold text-[#2E1A0F]">Tidak ada kontingen yang sesuai pencarian</p>
                            </div>

                            {{-- Footer Tabel --}}
                            <div class="flex flex-col justify-between gap-2 border-t border-[#EFE6DC] bg-[#FAF8F5] px-5 py-3 text-xs text-[#6B5B4E] sm:flex-row sm:items-center sm:px-6">
                                <span>Nilai Umum tampil setelah seluruh dewan juri menyelesaikan penilaian. Diperbarui otomatis setiap 8 detik.</span>
                                <span class="font-semibold text-[#2E1A0F]" x-text="'Regu ' + (gender === 'putra' ? 'Putra' : 'Putri') + ' · ' + filteredRows.length + ' Kwarcab'"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
        </section>

        {{-- ============================================================
             MODE 2: KLASEMEN MEDALI & WIMPEL
             ============================================================ --}}
        <section x-show="pageTab === 'klasemen'" x-cloak class="space-y-5">
            <div class="flex flex-col justify-between gap-4 rounded-[20px] border border-[#E7DDD3] border-l-4 border-l-[#F59E0B] bg-white p-5 shadow-xs sm:flex-row sm:items-center sm:px-6">
                <div>
                    <h2 class="font-display text-xl font-bold tracking-[-0.02em] text-[#2E1A0F] sm:text-2xl">Klasemen Medali &amp; Wimpel</h2>
                    <p class="mt-1 text-xs font-normal text-[#6B5B4E]" x-text="(overall.completed_count || 0) + ' dari ' + (overall.total_count || competitions.length || 0) + ' mata lomba telah selesai' + ((overall.embargo_count || 0) > 0 ? ' · ' + overall.embargo_count + ' lomba dirahasiakan untuk Malam Penutupan' : '')"></p>
                </div>

                <div role="tablist" aria-label="Kategori Klasemen" class="inline-flex w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] p-1 sm:w-auto">
                    <button
                        type="button"
                        @click="gender = 'putra'"
                        class="flex-1 cursor-pointer rounded-lg px-5 py-2 text-xs font-semibold transition sm:flex-none"
                        :class="gender === 'putra' ? 'bg-[#B51F20] text-white shadow-xs' : 'text-[#5C4B3E] hover:text-[#2E1A0F]'"
                    >
                        Regu Putra
                    </button>
                    <button
                        type="button"
                        @click="gender = 'putri'"
                        class="flex-1 cursor-pointer rounded-lg px-5 py-2 text-xs font-semibold transition sm:flex-none"
                        :class="gender === 'putri' ? 'bg-[#B51F20] text-white shadow-xs' : 'text-[#5C4B3E] hover:text-[#2E1A0F]'"
                    >
                        Regu Putri
                    </button>
                </div>
            </div>

            <template x-if="(overall.embargo_count || 0) > 0">
                <div class="flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50/90 px-5 py-3.5 text-xs text-[#78350F]">
                    <i data-lucide="lock" class="mt-0.5 h-4 w-4 shrink-0 text-[#B45309]"></i>
                    <div>
                        <p class="font-semibold" x-text="overall.embargo_count + ' mata lomba sedang dirahasiakan untuk Malam Penutupan'"></p>
                        <p class="mt-0.5 font-normal text-[#92400E]">Perolehan medali lomba tersebut belum masuk ke klasemen publik hingga pengumuman resmi.</p>
                    </div>
                </div>
            </template>

            <div class="overflow-hidden rounded-[20px] border border-[#E7DDD3] bg-white shadow-xs">
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm">
                        <thead class="bg-[#2E1A0F] text-[11px] font-semibold uppercase tracking-[0.06em] text-amber-50">
                            <tr>
                                <th class="w-20 px-5 py-3.5 text-center">Peringkat</th>
                                <th class="px-4 py-3.5">Kontingen &amp; Sekolah</th>
                                <th class="px-4 py-3.5 text-center">Emas</th>
                                <th class="px-4 py-3.5 text-center">Perak</th>
                                <th class="px-4 py-3.5 text-center">Perunggu</th>
                                <th class="px-4 py-3.5 text-center">Poin</th>
                                <th class="px-5 py-3.5 text-right">Rata-Rata</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0E8DF]">
                            <template x-for="(row, idx) in overallRows" :key="'ov-' + gender + '-' + row.team_id">
                                <tr class="transition hover:bg-[#FAF7F3]" :class="idx % 2 === 1 ? 'bg-[#FCFBF9]' : 'bg-white'">
                                    <td class="px-5 py-3 text-center">
                                        <span
                                            class="inline-flex h-8 min-w-[2rem] items-center justify-center rounded-lg px-2 text-xs font-bold tabular-nums"
                                            :class="row.rank === 1 ? 'bg-[#F59E0B] text-[#24130A]' : (row.rank === 2 ? 'bg-slate-200 text-slate-900' : (row.rank === 3 ? 'bg-amber-700 text-white' : 'bg-[#F4ECE3] text-[#4A2C1D]'))"
                                            x-text="row.rank + (row.is_tied ? '=' : '')"
                                        ></span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <p class="text-sm font-semibold text-[#2E1A0F]" x-text="row.display_name"></p>
                                        <p class="text-xs font-normal text-[#6B5B4E]" x-text="row.school_name || row.team_name"></p>
                                    </td>
                                    <td class="px-4 py-3 text-center font-semibold tabular-nums text-[#B45309]" x-text="row.gold"></td>
                                    <td class="px-4 py-3 text-center font-semibold tabular-nums text-slate-600" x-text="row.silver"></td>
                                    <td class="px-4 py-3 text-center font-semibold tabular-nums text-amber-800" x-text="row.bronze"></td>
                                    <td class="px-4 py-3 text-center font-bold tabular-nums text-[#2E1A0F]" x-text="row.points"></td>
                                    <td class="px-5 py-3 text-right font-display text-sm font-bold tabular-nums text-[#15803D]" x-text="Number(row.average_score || 0).toFixed(2)"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div x-show="overallRows.length === 0" x-cloak class="px-6 py-14 text-center text-sm font-medium text-[#6B5B4E]">
                    Belum ada data klasemen medali yang tersedia.
                </div>
            </div>

            {{-- Aturan Resmi Klasemen --}}
            <div class="rounded-[20px] border border-[#E7DDD3] bg-white p-5 text-xs text-[#4A2C1D] shadow-xs sm:p-6">
                <h3 class="font-display text-base font-bold text-[#2E1A0F]">Aturan Resmi Klasemen &amp; Penentuan Seri</h3>
                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div class="rounded-xl border border-[#EFE6DC] bg-[#FAF8F5] p-4">
                        <p class="font-semibold text-[#2E1A0F]">Bobot Poin Medali</p>
                        <ul class="mt-2 space-y-1 text-[#5C4B3E]">
                            @foreach ($rankingRules['medal_points'] as $label => $pts)
                                <li class="flex justify-between"><span>{{ $label }}</span><strong class="font-semibold text-[#2E1A0F]">{{ $pts }} Poin</strong></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="rounded-xl border border-[#EFE6DC] bg-[#FAF8F5] p-4">
                        <p class="font-semibold text-[#2E1A0F]">Pemecah Seri Mata Lomba</p>
                        <ul class="mt-2 space-y-1 leading-relaxed text-[#5C4B3E]">
                            @foreach ($rankingRules['competition_tie_breakers'] as $rule)
                                <li>{{ $rule }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="rounded-xl border border-[#EFE6DC] bg-[#FAF8F5] p-4">
                        <p class="font-semibold text-[#2E1A0F]">DQ &amp; Lomba Belum Final</p>
                        <p class="mt-2 leading-relaxed text-[#5C4B3E]">{{ $rankingRules['dq_and_pending_policy'] }}</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- MODAL / DRAWER PEMILIH MATA LOMBA (TERSEMBUNYI SECARA DEFAULT) --}}
    <div
        x-show="compPickerOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center bg-[#180C06]/65 p-4 backdrop-blur-sm"
        @keydown.escape.window="compPickerOpen = false"
    >
        <div
            @click.outside="compPickerOpen = false"
            class="flex max-h-[85vh] w-full max-w-2xl flex-col overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-2xl"
        >
            <div class="flex items-center justify-between border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4">
                <div>
                    <h3 class="font-display text-lg font-bold text-[#2E1A0F]">Pilih Mata Lomba</h3>
                    <p class="text-xs font-normal text-[#6B5B4E]" x-text="competitions.length + ' mata lomba tersedia'"></p>
                </div>
                <button type="button" @click="compPickerOpen = false" aria-label="Tutup pemilih lomba" class="lt4-press flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-[#E7DDD3] bg-white text-[#5C4B3E] hover:bg-red-50 hover:text-[#B51F20]">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <div class="space-y-3 border-b border-[#EFE6DC] bg-white px-5 py-3.5">
                <div class="flex items-center gap-1.5 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                    <button
                        type="button"
                        @click="pickerDay = 0"
                        class="shrink-0 cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                        :class="pickerDay === 0 ? 'bg-[#B51F20] text-white' : 'bg-[#FAF8F5] text-[#5C4B3E] hover:bg-[#EFE6DC]'"
                    >
                        Semua
                    </button>
                    <template x-for="day in scheduleDays" :key="'pkd-'+day.day_number">
                        <button
                            type="button"
                            @click="pickerDay = day.day_number"
                            class="shrink-0 cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                            :class="pickerDay === day.day_number ? 'bg-[#B51F20] text-white' : 'bg-[#FAF8F5] text-[#5C4B3E] hover:bg-[#EFE6DC]'"
                            x-text="'Hari ' + day.day_number"
                        ></button>
                    </template>
                </div>

                <div class="relative">
                    <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#8C7A6B]"></i>
                    <input
                        type="text"
                        x-model="pickerSearch"
                        placeholder="Cari nama atau lokasi lomba..."
                        class="h-9 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] pl-8.5 pr-3 text-xs font-medium text-[#2E1A0F] placeholder:text-[#A39386] focus:border-[#4A2C1D] focus:bg-white focus:outline-none"
                    >
                </div>
            </div>

            <div class="divide-y divide-[#F0E8DF] overflow-y-auto">
                <template x-for="comp in filteredPickerComps" :key="'pkc-'+comp.id">
                    <button
                        type="button"
                        @click="selectCompetitionFromPicker(comp)"
                        class="flex w-full cursor-pointer items-center justify-between gap-3 px-5 py-3.5 text-left transition hover:bg-[#FAF7F3]"
                        :class="selectedCompId === comp.id ? 'bg-[#FEF5F2]' : 'bg-white'"
                    >
                        <div class="flex min-w-0 items-center gap-3">
                            <span
                                class="flex h-8 w-11 shrink-0 items-center justify-center rounded-lg text-[11px] font-semibold tabular-nums"
                                :class="selectedCompId === comp.id ? 'bg-[#B51F20] text-white' : 'bg-[#FAF3EA] text-[#4A2C1D]'"
                                x-text="comp.code"
                            ></span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-[#2E1A0F]" x-text="comp.name"></p>
                                <p class="truncate text-xs font-normal text-[#6B5B4E]" x-text="'Hari ' + comp.day_number + ' · ' + (comp.start_time || '-') + '–' + (comp.end_time || '-') + ' WIB · ' + comp.location_post"></p>
                            </div>
                        </div>

                        <template x-if="comp.is_embargoed">
                            <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-red-50 px-2.5 py-0.5 text-[11px] font-semibold text-[#B51F20]">
                                <i data-lucide="lock" class="h-3 w-3"></i>
                                <span>Ditutup</span>
                            </span>
                        </template>
                        <template x-if="!comp.is_embargoed">
                            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-semibold" :class="statusBadgeClass(comp.status)" x-text="statusLabel(comp.status)"></span>
                        </template>
                    </button>
                </template>

                <div x-show="filteredPickerComps.length === 0" x-cloak class="px-6 py-10 text-center text-xs font-medium text-[#6B5B4E]">
                    Tidak ada mata lomba yang cocok.
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL NILAI JURI --}}
    <div
        x-show="detailModalOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center bg-[#180C06]/65 p-4 backdrop-blur-sm"
        @keydown.escape.window="detailModalOpen = false"
    >
        <template x-if="selectedRow">
            <div @click.outside="detailModalOpen = false" class="lt4-fade-swap w-full max-w-2xl overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-[#EFE6DC] bg-[#FAF8F5] px-6 py-4">
                    <div>
                        <p class="text-xs font-medium text-[#6B5B4E]" x-text="activeComp ? activeComp.name : ''"></p>
                        <h3 class="font-display text-lg font-bold text-[#2E1A0F]" x-text="selectedRow.display_name"></h3>
                    </div>
                    <button type="button" @click="detailModalOpen = false" aria-label="Tutup detail nilai" class="lt4-press flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-[#E7DDD3] bg-white text-[#5C4B3E] hover:bg-red-50 hover:text-[#B51F20]">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <div class="max-h-[65vh] space-y-3 overflow-y-auto p-6">
                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-xl border border-[#EFE6DC] bg-[#FAF8F5] p-4">
                            <p class="text-xs font-medium text-[#6B5B4E]">Kelengkapan Juri</p>
                            <p class="mt-1 font-display text-lg font-bold tabular-nums text-[#2E1A0F]" x-text="selectedRow.submitted_count + ' / ' + selectedRow.total_judges + ' Juri'"></p>
                        </div>
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                            <p class="text-xs font-medium text-[#166534]">Nilai Umum</p>
                            <p class="mt-1 font-display text-xl font-bold tabular-nums text-[#15803D]" x-text="(selectedRow.all_judges_submitted && selectedRow.public_final_score !== null) ? Number(selectedRow.public_final_score).toFixed(2) : 'Menunggu Lengkap'"></p>
                        </div>
                    </div>

                    <template x-for="cell in selectedRow.judge_cells" :key="'modj-'+cell.judge_index">
                        <div class="rounded-xl border border-[#EFE6DC] bg-white p-4">
                            <div class="flex items-center justify-between border-b border-[#F1EAE1] pb-2">
                                <span class="text-sm font-semibold tabular-nums text-[#2E1A0F]" x-text="cell.label + ' — ' + cell.display"></span>
                                <span class="text-xs font-normal text-[#8C7A6B]" x-text="cell.submitted_at || ''"></span>
                            </div>

                            <template x-if="cell.items && cell.items.length > 0">
                                <div class="mt-2.5 space-y-1.5">
                                    <template x-for="it in cell.items" :key="it.criterion_name">
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="font-normal text-[#5C4B3E]" x-text="it.criterion_name + ' (' + it.min_score + '–' + it.max_score + ')'"></span>
                                            <span class="text-sm font-semibold tabular-nums text-[#2E1A0F]" x-text="it.raw_value"></span>
                                        </div>
                                    </template>
                                </div>
                            </template>
                            <template x-if="!cell.items || cell.items.length === 0">
                                <p class="mt-2 text-xs font-normal text-[#8C7A6B]" x-text="cell.notes || 'Menunggu penilaian dari ' + cell.label + '.'"></p>
                            </template>
                        </div>
                    </template>
                </div>
            </div>
        </template>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function lt4LiveScore() {
        const initialComps = @json($tvCompetitions);
        const days = @json($scheduleDays);
        const initialOverall = @json($overall);

        return {
            pageTab: @json($initialMode ?? 'skor'),
            competitions: initialComps,
            overall: initialOverall,
            scheduleDays: days,
            selectedDay: initialComps.length ? initialComps[0].day_number : (days.length ? days[0].day_number : 1),
            selectedCompId: initialComps.length ? initialComps[0].id : null,
            gender: 'putra',
            searchTeam: '',
            compPickerOpen: false,
            pickerDay: 0,
            pickerSearch: '',
            autoSlide: false,
            loadingFeed: false,
            scoreVersion: @json($scoreVersion ?? ''),
            updatedAt: @json($updatedAt),
            detailModalOpen: false,
            selectedRow: null,
            pollTimer: null,
            slideTimer: null,

            init() {
                this.$watch('compPickerOpen', (open) => {
                    document.body.classList.toggle('overflow-hidden', open || this.detailModalOpen);
                    if (open) this.$nextTick(() => window.refreshLucide?.());
                });
                this.$watch('detailModalOpen', (open) => {
                    document.body.classList.toggle('overflow-hidden', open || this.compPickerOpen);
                });
                this.$nextTick(() => window.refreshLucide?.());

                this.pollTimer = setInterval(() => {
                    if (document.visibilityState !== 'visible' || !navigator.onLine) return;
                    this.refreshFeed(false);
                }, 8000);

                this.slideTimer = setInterval(() => {
                    if (!this.autoSlide || this.competitions.length === 0) return;
                    if (this.gender === 'putra') {
                        this.gender = 'putri';
                    } else {
                        this.gender = 'putra';
                        this.stepCompetition(1);
                    }
                }, 12000);
            },

            async refreshFeed(manual = false) {
                if (this.loadingFeed) return;
                this.loadingFeed = true;
                try {
                    const url = '{{ route("live-score.feed") }}' + (this.scoreVersion ? ('?since=' + encodeURIComponent(this.scoreVersion)) : '');
                    const res = await fetch(url, {
                        cache: 'no-store',
                        headers: { 'Accept': 'application/json', 'Cache-Control': 'no-cache' }
                    });
                    if (res.ok) {
                        const data = await res.json();
                        if (data.changed !== false && data.competitions) {
                            this.competitions = data.competitions;
                            if (data.overall) {
                                this.overall = data.overall;
                            }
                            if (!this.selectedCompId && this.competitions.length > 0) {
                                this.selectedCompId = this.competitions[0].id;
                                this.selectedDay = this.competitions[0].day_number;
                            }
                            if (this.detailModalOpen && this.selectedRow && this.activeComp) {
                                if (this.activeComp.is_embargoed) {
                                    this.detailModalOpen = false;
                                } else {
                                    const updatedRow = (this.activeComp.standings[this.gender] || []).find((r) => r.team_id === this.selectedRow.team_id);
                                    if (updatedRow) {
                                        this.selectedRow = updatedRow;
                                    }
                                }
                            }
                        }
                        this.scoreVersion = data.version || this.scoreVersion;
                        this.updatedAt = data.updated_at || this.updatedAt;
                        this.$nextTick(() => window.refreshLucide?.());
                        if (manual) {
                            window.Lt4Toast?.fire({ icon: 'success', title: 'Live Score terbaru dimuat!' });
                        }
                    }
                } catch (e) {
                } finally {
                    this.loadingFeed = false;
                }
            },

            get activeComp() {
                return this.competitions.find((c) => c.id === this.selectedCompId) || this.competitions[0] || null;
            },

            get filteredPickerComps() {
                const q = this.pickerSearch.trim().toLowerCase();
                return this.competitions.filter((c) => {
                    if (this.pickerDay !== 0 && c.day_number !== this.pickerDay) {
                        return false;
                    }
                    if (q !== '') {
                        const hay = `${c.code || ''} ${c.name || ''} ${c.location_post || ''}`.toLowerCase();
                        return hay.includes(q);
                    }
                    return true;
                });
            },

            openCompPicker() {
                this.pickerDay = 0;
                this.pickerSearch = '';
                this.compPickerOpen = true;
            },

            selectCompetitionFromPicker(comp) {
                this.selectedDay = comp.day_number;
                this.selectedCompId = comp.id;
                this.searchTeam = '';
                this.compPickerOpen = false;
                this.$nextTick(() => window.refreshLucide?.());
            },

            stepCompetition(dir) {
                if (this.competitions.length === 0) return;
                const idx = this.competitions.findIndex((c) => c.id === this.selectedCompId);
                const nextIdx = (idx + dir + this.competitions.length) % this.competitions.length;
                const next = this.competitions[nextIdx];
                this.selectedCompId = next.id;
                this.selectedDay = next.day_number;
                this.$nextTick(() => window.refreshLucide?.());
            },

            get filteredRows() {
                if (!this.activeComp || this.activeComp.is_embargoed) return [];
                const rows = this.activeComp.standings[this.gender] || [];
                if (this.searchTeam.trim() === '') return rows;
                const q = this.searchTeam.toLowerCase();
                return rows.filter((r) =>
                    (r.display_name || '').toLowerCase().includes(q)
                    || (r.school_name || '').toLowerCase().includes(q)
                );
            },

            get overallRows() {
                return this.overall?.standings?.[this.gender] || [];
            },

            compJudgeEntryProgress(comp) {
                if (!comp) return '0 / 0 Entri';
                const rows = [...(comp.standings?.putra || []), ...(comp.standings?.putri || [])];
                let done = 0;
                let total = 0;
                rows.forEach((r) => {
                    done += Number(r.submitted_count || 0);
                    total += Number(r.total_judges || 0);
                });
                return done + ' / ' + total + ' Entri Selesai';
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

            statusBadgeClass(status) {
                return {
                    selesai: 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200',
                    input_nilai: 'bg-amber-50 text-[#B45309] ring-1 ring-amber-200',
                    eskalasi_telat: 'bg-red-50 text-[#B51F20] ring-1 ring-red-200',
                    berlangsung: 'bg-sky-50 text-sky-700 ring-1 ring-sky-200',
                    terjadwal: 'bg-[#FAF7F3] text-[#6B5B4E] ring-1 ring-[#E7DDD3]',
                }[status] || 'bg-[#FAF7F3] text-[#6B5B4E] ring-1 ring-[#E7DDD3]';
            },

            openDetail(row) {
                if (this.activeComp?.is_embargoed) return;
                this.selectedRow = row;
                this.detailModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            }
        };
    }
</script>
@endpush
