@extends('layouts.layout')

@section('title', 'Live Score · LT-IV Aceh 2027')
@section('hide-chrome', true)

@section('content')
<div x-data="lt4LiveScore()" x-init="init()" class="min-h-screen bg-[#150B06] text-white">

    {{-- TOP BROADCAST HEADER (NATIONAL & INTERNATIONAL CHAMPIONSHIP STYLE) --}}
    <header class="sticky top-0 z-30 border-b border-white/10 bg-[#1F1009]/92 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-2 rounded-2xl border border-white/15 bg-white/95 px-2.5 py-1.5 shadow-md">
                    <img src="{{ asset('images/logos/logo-kwarda-aceh.png') }}" alt="Logo Kwarda Aceh" class="h-8 w-8 object-contain">
                    <span class="h-6 w-px bg-[#4A2C1D]/20"></span>
                    <img src="{{ asset('images/logos/logo-lt4.png') }}" alt="Logo Resmi LT-IV Aceh" class="h-7 w-auto object-contain">
                </div>
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#FCD34D]">Posko Utama Seulawah Scout Camp, Pidie, Aceh</p>
                    <h1 class="font-display text-lg font-extrabold tracking-tight text-white sm:text-xl">
                        Live Score <span class="text-[#F59E0B]">LT-IV Aceh 2027</span>
                    </h1>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-2 rounded-full border border-emerald-400/30 bg-emerald-500/12 px-3.5 py-1.5 text-[11px] font-extrabold text-emerald-300">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                    </span>
                    <span x-text="'LIVE · ' + updatedAt"></span>
                </span>

                <button
                    type="button"
                    @click="refreshFeed(true)"
                    class="lt4-press inline-flex h-9 cursor-pointer items-center gap-1.5 rounded-full border border-white/15 bg-white/[0.06] px-3.5 text-xs font-extrabold text-amber-100 transition hover:bg-white/15"
                >
                    <i data-lucide="refresh-cw" class="h-3.5 w-3.5" :class="loadingFeed ? 'animate-spin' : ''"></i>
                    <span class="hidden sm:inline">Perbarui</span>
                </button>

                <button
                    type="button"
                    @click="autoSlide = !autoSlide"
                    class="lt4-press inline-flex h-9 cursor-pointer items-center gap-1.5 rounded-full border px-3.5 text-xs font-extrabold transition"
                    :class="autoSlide ? 'border-[#F59E0B] bg-[#F59E0B] text-[#24130A]' : 'border-white/15 bg-white/[0.06] text-amber-100 hover:bg-white/15'"
                >
                    <i data-lucide="play" x-show="!autoSlide" class="h-3.5 w-3.5"></i>
                    <i data-lucide="pause" x-show="autoSlide" x-cloak class="h-3.5 w-3.5"></i>
                    <span x-text="autoSlide ? 'Auto-Slide On' : 'Auto-Slide'"></span>
                </button>

                <div class="inline-flex rounded-full border border-white/15 bg-black/35 p-0.5">
                    <button
                        type="button"
                        @click="pageTab = 'skor'"
                        class="cursor-pointer rounded-full px-3.5 py-1.5 text-xs font-extrabold transition"
                        :class="pageTab === 'skor' ? 'bg-[#B51F20] text-white shadow-sm' : 'text-amber-100/75 hover:text-white'"
                    >
                        Skor Lomba
                    </button>
                    <button
                        type="button"
                        @click="pageTab = 'klasemen'"
                        class="cursor-pointer rounded-full px-3.5 py-1.5 text-xs font-extrabold transition"
                        :class="pageTab === 'klasemen' ? 'bg-[#F59E0B] text-[#24130A] shadow-sm' : 'text-amber-100/75 hover:text-white'"
                    >
                        Klasemen Medali
                    </button>
                </div>

                <a href="{{ route('landing') }}" class="lt4-press inline-flex h-9 items-center gap-1.5 rounded-full border border-white/15 bg-white/[0.06] px-3.5 text-xs font-extrabold text-white transition hover:bg-white/15">
                    <i data-lucide="arrow-left" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                    <span class="hidden sm:inline">Beranda</span>
                </a>
            </div>
        </div>
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
    </header>

    <main class="relative mx-auto max-w-7xl px-4 py-7 sm:px-6 lg:px-8 lg:py-9">
        {{-- Ambient Broadcast Glow --}}
        <div class="pointer-events-none absolute -top-10 left-1/4 h-72 w-72 rounded-full bg-[#B51F20]/12 blur-3xl"></div>
        <div class="pointer-events-none absolute right-10 top-10 h-72 w-72 rounded-full bg-[#F59E0B]/10 blur-3xl"></div>

        {{-- ============================================================
             MODE 2: KLASEMEN MEDALI & WIMPEL (REAL-TIME REACTIVE)
             ============================================================ --}}
        <section x-show="pageTab === 'klasemen'" x-cloak class="relative space-y-6">
            {{-- Header Klasemen --}}
            <div class="overflow-hidden rounded-[26px] border border-white/12 bg-gradient-to-r from-[#2D170D] via-[#3B2114] to-[#211109] p-6 shadow-xl sm:p-7">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#F59E0B]/30 bg-[#F59E0B]/15 px-3 py-1 text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#FCD34D]">
                            <i data-lucide="trophy" class="h-3.5 w-3.5"></i>
                            <span>Rekapitulasi Resmi Menuju LT-V Nasional</span>
                        </span>
                        <h2 class="mt-2.5 font-display text-2xl font-extrabold text-white sm:text-3xl">Klasemen Medali &amp; Wimpel LT-IV</h2>
                        <p class="mt-1 text-xs font-medium text-amber-100/75" x-text="(overall.completed_count || 0) + ' dari ' + (overall.total_count || 32) + ' mata lomba telah final' + ((overall.embargo_count || 0) > 0 ? ' · ' + overall.embargo_count + ' lomba dirahasiakan untuk Malam Penutupan' : '')"></p>
                    </div>

                    <div class="inline-flex w-fit rounded-2xl border border-white/15 bg-black/35 p-1">
                        <button type="button" @click="gender = 'putra'" class="cursor-pointer rounded-xl px-5 py-2 text-xs font-extrabold transition" :class="gender === 'putra' ? 'bg-[#F59E0B] text-[#24130A] shadow-sm' : 'text-amber-100/80 hover:text-white'">
                            Regu Putra
                        </button>
                        <button type="button" @click="gender = 'putri'" class="cursor-pointer rounded-xl px-5 py-2 text-xs font-extrabold transition" :class="gender === 'putri' ? 'bg-[#F59E0B] text-[#24130A] shadow-sm' : 'text-amber-100/80 hover:text-white'">
                            Regu Putri
                        </button>
                    </div>
                </div>
            </div>

            {{-- Notice Bila Ada Lomba Ditutup Untuk Malam Penutupan --}}
            <template x-if="(overall.embargo_count || 0) > 0">
                <div class="flex items-start gap-3 rounded-2xl border border-[#F59E0B]/30 bg-gradient-to-r from-[#3B2114] to-[#2B170D] px-5 py-3.5 text-xs text-amber-100 shadow-sm">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-[#F59E0B]/20 text-[#FCD34D]">
                        <i data-lucide="lock" class="h-4 w-4"></i>
                    </span>
                    <div class="leading-relaxed">
                        <p class="font-extrabold text-[#FCD34D]" x-text="overall.embargo_count + ' Mata Lomba Sedang Dirahasiakan (Mode Malam Penutupan)'"></p>
                        <p class="mt-0.5 text-amber-100/80">Perolehan medali dari lomba tersebut belum dimasukkan ke klasemen publik dan akan diumumkan resmi saat Malam Penutupan.</p>
                    </div>
                </div>
            </template>

            {{-- Top 3 Podium Klasemen Umum --}}
            <template x-if="overallTopThree.length > 0">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <template x-for="(p, idx) in overallTopThree" :key="'op-' + gender + '-' + p.team_id">
                        <div
                            class="relative overflow-hidden rounded-[24px] border p-5 shadow-lg transition"
                            :class="p.rank === 1
                                ? 'border-[#F59E0B]/60 bg-gradient-to-b from-[#4B2B15] via-[#341B0F] to-[#221109] md:order-2 md:-translate-y-1'
                                : (p.rank === 2
                                    ? 'border-slate-300/35 bg-gradient-to-b from-[#332118] to-[#20120B] md:order-1'
                                    : 'border-amber-600/40 bg-gradient-to-b from-[#331E12] to-[#20120B] md:order-3')"
                        >
                            <div class="h-1 inset-x-0 top-0 absolute" :class="p.rank === 1 ? 'bg-gradient-to-r from-[#F59E0B] via-[#FDE047] to-[#F59E0B]' : (p.rank === 2 ? 'bg-slate-300/70' : 'bg-amber-600/80')"></div>
                            <div class="flex items-start justify-between gap-2">
                                <span
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-xl font-display text-sm font-extrabold tabular-nums"
                                    :class="p.rank === 1 ? 'bg-[#F59E0B] text-[#24130A]' : (p.rank === 2 ? 'bg-slate-200 text-slate-900' : 'bg-amber-700 text-amber-50')"
                                    x-text="'#' + p.rank + (p.is_tied ? '=' : '')"
                                ></span>
                                <span x-show="p.rank === 1" class="inline-flex items-center gap-1 rounded-full bg-emerald-500/20 px-2.5 py-0.5 text-[10px] font-extrabold text-emerald-300 ring-1 ring-emerald-400/30">
                                    Menuju LT-V Nasional
                                </span>
                            </div>
                            <p class="mt-3 font-display text-lg font-extrabold text-white" x-text="p.display_name"></p>
                            <p class="truncate text-xs text-amber-100/65" x-text="p.school_name"></p>
                            <div class="mt-4 grid grid-cols-4 gap-1.5 border-t border-white/10 pt-3 text-center">
                                <div>
                                    <p class="font-display text-base font-extrabold tabular-nums text-[#FCD34D]" x-text="p.gold"></p>
                                    <p class="text-[9px] font-bold uppercase text-amber-100/55">Emas</p>
                                </div>
                                <div>
                                    <p class="font-display text-base font-extrabold tabular-nums text-slate-200" x-text="p.silver"></p>
                                    <p class="text-[9px] font-bold uppercase text-amber-100/55">Perak</p>
                                </div>
                                <div>
                                    <p class="font-display text-base font-extrabold tabular-nums text-amber-500" x-text="p.bronze"></p>
                                    <p class="text-[9px] font-bold uppercase text-amber-100/55">Prg</p>
                                </div>
                                <div>
                                    <p class="font-display text-base font-extrabold tabular-nums text-emerald-300" x-text="Number(p.average_score || 0).toFixed(1)"></p>
                                    <p class="text-[9px] font-bold uppercase text-amber-100/55">Rata</p>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </template>

            {{-- Tabel Klasemen Medali Reaktif --}}
            <div class="overflow-hidden rounded-[26px] border border-white/12 bg-[#2B170E] shadow-xl">
                <div class="h-1 w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-white/10 bg-black/30 text-[10px] font-bold uppercase tracking-[0.16em] text-amber-200/75">
                            <tr>
                                <th class="px-6 py-4">Peringkat</th>
                                <th class="px-4 py-4">Kontingen &amp; Sekolah</th>
                                <th class="px-4 py-4 text-center">Emas</th>
                                <th class="px-4 py-4 text-center">Perak</th>
                                <th class="px-4 py-4 text-center">Perunggu</th>
                                <th class="px-4 py-4 text-center">Poin</th>
                                <th class="px-6 py-4 text-right">Rata-Rata</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/[0.06]">
                            <template x-for="row in overallRows" :key="'ov-' + gender + '-' + row.team_id">
                                <tr class="transition hover:bg-white/[0.04]" :class="row.rank === 1 ? 'bg-[#F59E0B]/[0.08]' : ''">
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex h-9 w-9 items-center justify-center rounded-xl font-display text-sm font-extrabold tabular-nums"
                                            :class="row.rank === 1 ? 'bg-[#F59E0B] text-[#24130A]' : (row.rank === 2 ? 'bg-slate-200 text-slate-900' : (row.rank === 3 ? 'bg-amber-700 text-amber-50' : 'bg-white/5 text-amber-100/65'))"
                                            x-text="'#' + row.rank + (row.is_tied ? '=' : '')"
                                        ></span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <p class="text-[15px] font-extrabold text-white" x-text="row.display_name"></p>
                                        <p class="text-xs font-medium text-amber-100/65" x-text="row.team_name + ' · ' + row.school_name"></p>
                                    </td>
                                    <td class="px-4 py-4 text-center font-display text-base font-extrabold tabular-nums text-[#FCD34D]" x-text="row.gold"></td>
                                    <td class="px-4 py-4 text-center font-display text-base font-extrabold tabular-nums text-slate-300" x-text="row.silver"></td>
                                    <td class="px-4 py-4 text-center font-display text-base font-extrabold tabular-nums text-amber-500" x-text="row.bronze"></td>
                                    <td class="px-4 py-4 text-center font-display text-base font-extrabold tabular-nums text-white" x-text="row.points"></td>
                                    <td class="px-6 py-4 text-right font-display text-base font-extrabold tabular-nums text-emerald-300" x-text="Number(row.average_score || 0).toFixed(2)"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ATURAN RESMI KLASEMEN --}}
            <div class="rounded-[26px] border border-white/12 bg-[#2B170E] p-6 text-xs text-amber-100/85">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-3">
                    <h3 class="font-display text-base font-extrabold text-[#FCD34D]">Aturan Resmi Klasemen &amp; Penentuan Seri</h3>
                    <span class="rounded-full bg-white/10 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-200">Standar Dewan Hakim Kwarda Aceh</span>
                </div>
                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div class="rounded-2xl border border-white/10 bg-black/25 p-4">
                        <p class="font-extrabold text-[#FCD34D]">Bobot Poin Medali</p>
                        <ul class="mt-2 space-y-1">
                            @foreach ($rankingRules['medal_points'] as $label => $pts)
                                <li class="flex justify-between"><span>{{ $label }}</span><strong class="text-white">{{ $pts }} Poin</strong></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/25 p-4">
                        <p class="font-extrabold text-[#FCD34D]">Pemecah Seri Mata Lomba</p>
                        <ul class="mt-2 space-y-1 leading-relaxed">
                            @foreach ($rankingRules['competition_tie_breakers'] as $rule)
                                <li>{{ $rule }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/25 p-4">
                        <p class="font-extrabold text-[#FCD34D]">DQ &amp; Lomba Belum Final</p>
                        <p class="mt-2 leading-relaxed">{{ $rankingRules['dq_and_pending_policy'] }}</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- ============================================================
             MODE 1: LIVE SCORE PER MATA LOMBA
             ============================================================ --}}
        <div x-show="pageTab === 'skor'" class="relative">
            {{-- FILTER 1: 4 KARTU KALENDER BROADCAST HARIAN --}}
            <div class="flex justify-center">
                <div class="grid w-full max-w-3xl grid-cols-2 gap-3.5 sm:grid-cols-4 sm:gap-4">
                    <template x-for="day in scheduleDays" :key="'lsd-'+day.day_number">
                        <button
                            type="button"
                            @click="selectDay(day.day_number)"
                            class="lt4-press group flex cursor-pointer flex-col items-center focus:outline-none"
                        >
                            <div
                                class="lt4-smooth-card relative w-full overflow-hidden rounded-[22px] border text-center"
                                :class="selectedDay === day.day_number
                                    ? '-translate-y-1 border-[#F59E0B]/80 bg-gradient-to-b from-[#543220] to-[#2E190E] text-white shadow-[0_18px_36px_-14px_rgba(245,158,11,0.32)] ring-2 ring-[#F59E0B]/25'
                                    : 'border-white/10 bg-[#2A170D] text-amber-50 hover:-translate-y-0.5 hover:border-[#F59E0B]/40 hover:bg-[#361E11]'"
                            >
                                <div
                                    class="flex items-center justify-between px-3 py-1.5 text-[10px] font-black uppercase tracking-[0.16em]"
                                    :class="selectedDay === day.day_number ? 'bg-gradient-to-r from-[#C82324] to-[#991B1B] text-white' : 'bg-white/[0.06] text-amber-200/70'"
                                >
                                    <span class="h-1 w-1 rounded-full bg-current opacity-40"></span>
                                    <span x-text="day.day_badge"></span>
                                    <span class="h-1 w-1 rounded-full bg-current opacity-40"></span>
                                </div>

                                <div class="px-2.5 py-3.5 sm:py-4">
                                    <p class="font-display text-3xl font-extrabold leading-none tracking-tight tabular-nums sm:text-4xl" x-text="day.day_of_month"></p>
                                    <p class="mt-1.5 font-display text-sm font-extrabold leading-none" :class="selectedDay === day.day_number ? 'text-[#FCD34D]' : 'text-amber-100/80'" x-text="day.day_name"></p>
                                    <span
                                        x-show="dayHiddenCount(day.day_number) > 0"
                                        class="mt-2 inline-flex items-center gap-1 rounded-full bg-[#B51F20]/25 px-2 py-0.5 text-[9px] font-extrabold uppercase tracking-wider text-red-200 ring-1 ring-red-400/30"
                                    >
                                        <i data-lucide="lock" class="h-2.5 w-2.5"></i>
                                        <span x-text="dayHiddenCount(day.day_number) === dayTotalCount(day.day_number) ? 'Penutupan' : dayHiddenCount(day.day_number) + ' Ditutup'"></span>
                                    </span>
                                </div>
                            </div>
                        </button>
                    </template>
                </div>
            </div>

            {{-- FILTER 2: TAB MATA LOMBA PADA HARI TERPILIH --}}
            <div class="mt-6 flex flex-wrap items-center justify-center gap-2">
                <template x-for="comp in dayCompetitions" :key="'lstab-'+comp.id">
                    <button
                        type="button"
                        @click="selectCompetition(comp.id)"
                        class="lt4-press inline-flex cursor-pointer items-center gap-2 rounded-full border px-4 py-2 text-xs font-extrabold transition"
                        :class="selectedCompId === comp.id
                            ? 'border-[#F59E0B] bg-[#F59E0B] text-[#24130A] shadow-lg shadow-amber-900/30'
                            : (comp.is_embargoed
                                ? 'border-red-400/30 bg-[#321515]/80 text-red-200 hover:border-red-300/60'
                                : 'border-white/12 bg-[#2B170E] text-amber-100/85 hover:border-white/25 hover:bg-[#381F13] hover:text-white')"
                    >
                        <template x-if="comp.is_embargoed">
                            <i data-lucide="lock" class="h-3 w-3 shrink-0"></i>
                        </template>
                        <template x-if="!comp.is_embargoed">
                            <span class="h-2 w-2 shrink-0 rounded-full" :class="statusDotClass(comp.status, selectedCompId === comp.id)"></span>
                        </template>
                        <span class="text-[11px] opacity-80" x-text="comp.code"></span>
                        <span x-text="comp.name"></span>
                    </button>
                </template>
            </div>

            {{-- SCOREBOARD SHEET --}}
            <template x-if="activeComp">
                <section class="lt4-fade-swap mt-6 overflow-hidden rounded-[26px] border border-white/12 bg-[#2B170E] shadow-[0_24px_60px_-24px_rgba(0,0,0,0.75)]">
                    <div class="h-1 w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

                    {{-- Sheet Header Bar --}}
                    <div class="flex flex-col justify-between gap-4 border-b border-white/10 bg-gradient-to-r from-[#24130A] via-[#3D2215] to-[#24130A] px-5 py-5 sm:px-6 lg:flex-row lg:items-center">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-[#F59E0B] px-2.5 py-0.5 text-[11px] font-extrabold text-[#24130A]" x-text="activeComp.code"></span>
                                <span
                                    class="rounded-full px-2.5 py-0.5 text-[11px] font-bold"
                                    :class="activeComp.is_embargoed ? 'bg-[#B51F20]/30 text-red-200 ring-1 ring-red-400/30' : statusBadgeClass(activeComp.status)"
                                    x-text="activeComp.is_embargoed ? 'Dirahasiakan · Malam Penutupan' : statusLabel(activeComp.status)"
                                ></span>
                                <span class="text-xs font-medium text-amber-100/70" x-text="'Hari ' + activeComp.day_number + ' · ' + (activeComp.start_time || '-') + '–' + (activeComp.end_time || '-') + ' WIB · ' + activeComp.location_post"></span>
                            </div>
                            <h2 class="mt-2 font-display text-xl font-extrabold text-white sm:text-2xl" x-text="activeComp.name"></h2>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5" x-show="!activeComp.is_embargoed">
                            <div class="relative w-full sm:w-52">
                                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-amber-100/55"></i>
                                <input
                                    type="text"
                                    x-model="searchTeam"
                                    placeholder="Cari nama kontingen..."
                                    class="h-9 w-full rounded-xl border border-white/15 bg-black/30 pl-8.5 pr-3 text-xs font-semibold text-white placeholder:text-amber-100/50 focus:border-[#F59E0B] focus:outline-none"
                                >
                            </div>

                            <div class="inline-flex rounded-xl border border-white/15 bg-black/35 p-1">
                                <button
                                    type="button"
                                    @click="gender = 'putra'"
                                    class="cursor-pointer rounded-lg px-4 py-1.5 text-xs font-extrabold transition"
                                    :class="gender === 'putra' ? 'bg-[#F59E0B] text-[#24130A] shadow-xs' : 'text-amber-100/80 hover:text-white'"
                                >
                                    Putra
                                </button>
                                <button
                                    type="button"
                                    @click="gender = 'putri'"
                                    class="cursor-pointer rounded-lg px-4 py-1.5 text-xs font-extrabold transition"
                                    :class="gender === 'putri' ? 'bg-[#F59E0B] text-[#24130A] shadow-xs' : 'text-amber-100/80 hover:text-white'"
                                >
                                    Putri
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- KONDISI A: CLOSING CEREMONY SUSPENSE CARD (SAAT DITUTUP ADMIN IT) --}}
                    <template x-if="activeComp.is_embargoed">
                        <div class="relative overflow-hidden px-6 py-16 text-center sm:px-10 sm:py-20">
                            <div class="pointer-events-none absolute left-1/2 top-1/2 h-80 w-80 -translate-x-1/2 -translate-y-1/2 rounded-full bg-[#F59E0B]/15 blur-3xl"></div>
                            <div class="pointer-events-none absolute bottom-0 right-1/4 h-56 w-56 rounded-full bg-[#B51F20]/15 blur-3xl"></div>

                            <div class="relative mx-auto max-w-xl">
                                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl border border-[#F59E0B]/40 bg-gradient-to-br from-[#F59E0B]/25 to-[#B51F20]/20 text-[#FCD34D] shadow-[0_18px_45px_-12px_rgba(245,158,11,0.45)]">
                                    <i data-lucide="trophy" class="h-9 w-9"></i>
                                </div>

                                <span class="mt-5 inline-flex items-center gap-1.5 rounded-full border border-[#F59E0B]/35 bg-[#F59E0B]/15 px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#FCD34D]">
                                    <i data-lucide="lock" class="h-3.5 w-3.5"></i>
                                    <span>Malam Penutupan &middot; LT-IV Aceh 2027</span>
                                </span>

                                <h3 class="mt-4 font-display text-2xl font-extrabold text-white sm:text-3xl">
                                    Hasil Lomba Ini Dirahasiakan Sementara
                                </h3>

                                <p class="mt-3 text-sm font-medium leading-relaxed text-amber-100/80">
                                    Seluruh nilai dan perankingan untuk mata lomba ini disimpan aman oleh Panitia &amp; Admin IT dan akan diumumkan secara meriah pada <strong class="text-[#FCD34D]">Malam Penutupan LT-IV Aceh 2027</strong>.
                                </p>

                                <div class="mt-7 inline-flex items-center gap-3 rounded-2xl border border-white/12 bg-black/30 px-5 py-3 text-xs">
                                    <span class="h-2.5 w-2.5 rounded-full bg-[#F59E0B]"></span>
                                    <span class="font-semibold text-amber-100/80">Progres Penilaian Dewan Juri:</span>
                                    <strong class="font-display text-sm font-extrabold tabular-nums text-white" x-text="compJudgeEntryProgress(activeComp)"></strong>
                                </div>
                            </div>
                        </div>
                    </template>

                    {{-- KONDISI B: LOMBA TAYANG LIVE --}}
                    <template x-if="!activeComp.is_embargoed">
                        <div>
                            {{-- Notice Status --}}
                            <template x-if="activeComp.status === 'input_nilai'">
                                <div class="flex items-center gap-2.5 border-b border-amber-400/20 bg-amber-500/10 px-5 py-2.5 text-xs font-semibold text-amber-200 sm:px-6">
                                    <i data-lucide="clock" class="h-4 w-4 shrink-0 text-[#F59E0B]"></i>
                                    <span>Sebagian juri sudah menginput nilai. <strong>Nilai Umum</strong> terbuka otomatis setelah seluruh juri selesai menilai.</span>
                                </div>
                            </template>
                            <template x-if="activeComp.status === 'eskalasi_telat'">
                                <div class="flex items-center gap-2.5 border-b border-red-400/20 bg-red-500/10 px-5 py-2.5 text-xs font-semibold text-red-200 sm:px-6">
                                    <i data-lucide="shield-alert" class="h-4 w-4 shrink-0 text-red-400"></i>
                                    <span>Batas waktu input juri telah berakhir; nilai terkait terkunci dan dipantau oleh Kwarda &amp; Admin IT.</span>
                                </div>
                            </template>

                            {{-- Championship Top 3 Podium Strip --}}
                            <template x-if="topThreeRows.length > 0">
                                <div class="border-b border-white/10 bg-black/20 px-5 py-5 sm:px-6">
                                    <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                                        <template x-for="p in topThreeRows" :key="'pod-' + activeComp.id + '-' + gender + '-' + p.team_id">
                                            <div
                                                class="relative flex items-center justify-between gap-3 overflow-hidden rounded-2xl border px-4 py-3.5"
                                                :class="p.rank === 1
                                                    ? 'border-[#F59E0B]/55 bg-gradient-to-r from-[#4A2C16] to-[#321B0F] md:order-2'
                                                    : (p.rank === 2
                                                        ? 'border-slate-300/30 bg-white/[0.06] md:order-1'
                                                        : 'border-amber-600/35 bg-white/[0.04] md:order-3')"
                                            >
                                                <div class="flex min-w-0 items-center gap-3">
                                                    <span
                                                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl font-display text-sm font-extrabold tabular-nums"
                                                        :class="p.rank === 1 ? 'bg-[#F59E0B] text-[#24130A]' : (p.rank === 2 ? 'bg-slate-200 text-slate-900' : 'bg-amber-700 text-amber-50')"
                                                        x-text="'#' + p.rank + (p.is_tied ? '=' : '')"
                                                    ></span>
                                                    <div class="min-w-0">
                                                        <p class="truncate font-display text-sm font-extrabold text-white" x-text="p.display_name"></p>
                                                        <p class="truncate text-[11px] text-amber-100/65" x-text="p.school_name || p.team_name"></p>
                                                    </div>
                                                </div>
                                                <span class="shrink-0 font-display text-xl font-extrabold tabular-nums" :class="p.rank === 1 ? 'text-[#FCD34D]' : 'text-emerald-300'" x-text="Number(p.public_final_score).toFixed(2)"></span>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            {{-- Desktop Ranking Table --}}
                            <div class="hidden overflow-x-auto md:block">
                                <table class="w-full text-left text-sm">
                                    <thead class="border-b border-white/10 bg-black/30 text-[10px] font-black uppercase tracking-[0.16em] text-amber-200/75">
                                        <tr>
                                            <th class="w-20 px-6 py-3.5 text-center">Rank</th>
                                            <th class="px-4 py-3.5">Kontingen</th>
                                            <template x-for="j in activeComp.judges" :key="'lsj-'+j.index">
                                                <th class="px-4 py-3.5 text-center" x-text="j.label"></th>
                                            </template>
                                            <th class="bg-amber-500/10 px-4 py-3.5 text-center text-[#FCD34D]">Nilai Umum</th>
                                            <th class="px-6 py-3.5 text-right">Rincian</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-white/[0.06]">
                                        <template x-for="row in filteredRows" :key="'lsr-'+row.team_id">
                                            <tr class="transition hover:bg-white/[0.04]" :class="row.rank === 1 ? 'bg-[#F59E0B]/[0.06]' : ''">
                                                <td class="px-6 py-3.5 text-center">
                                                    <span
                                                        class="inline-flex h-8 w-8 items-center justify-center rounded-xl font-display text-sm font-extrabold tabular-nums"
                                                        :class="row.is_disqualified ? 'bg-red-500/20 text-red-300 text-[11px]' : (row.rank === 1 ? 'bg-[#F59E0B] text-[#24130A]' : (row.rank === 2 ? 'bg-slate-200 text-slate-900' : (row.rank === 3 ? 'bg-amber-700 text-amber-50' : (row.rank ? 'bg-white/10 text-amber-100' : 'bg-white/5 text-amber-100/45'))))"
                                                        x-text="row.is_disqualified ? 'DQ' : (row.rank ? '#' + row.rank + (row.is_tied ? '=' : '') : '—')"
                                                    ></span>
                                                </td>

                                                <td class="px-4 py-3.5">
                                                    <p class="text-[15px] font-bold text-white" x-text="row.display_name"></p>
                                                    <p class="text-xs font-medium text-amber-100/60" x-text="row.school_name || row.team_name"></p>
                                                </td>

                                                <template x-for="cell in row.judge_cells" :key="'lsc-'+row.team_id+'-'+cell.judge_index">
                                                    <td class="px-4 py-3.5 text-center">
                                                        <template x-if="cell.status === 'submitted' || cell.status === 'overridden'">
                                                            <span class="text-sm font-extrabold tabular-nums text-white" x-text="cell.display"></span>
                                                        </template>
                                                        <template x-if="cell.status === 'locked_late'">
                                                            <span class="inline-flex rounded-full bg-red-500/15 px-2.5 py-0.5 text-[11px] font-bold text-red-300">Terkunci</span>
                                                        </template>
                                                        <template x-if="cell.status === 'pending' || cell.status === 'draft'">
                                                            <span class="inline-flex rounded-full bg-white/5 px-2.5 py-0.5 text-[11px] font-semibold text-amber-100/45">Menunggu</span>
                                                        </template>
                                                    </td>
                                                </template>

                                                <td class="bg-amber-500/[0.06] px-4 py-3.5 text-center">
                                                    <template x-if="row.all_judges_submitted && row.public_final_score !== null">
                                                        <span class="inline-flex rounded-xl bg-emerald-500/15 px-3 py-1 font-display text-base font-extrabold tabular-nums text-emerald-300 ring-1 ring-emerald-400/30" x-text="Number(row.public_final_score).toFixed(2)"></span>
                                                    </template>
                                                    <template x-if="!row.all_judges_submitted || row.public_final_score === null">
                                                        <div class="inline-flex flex-col items-center gap-1">
                                                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold" :class="row.has_late_lock ? 'bg-red-500/15 text-red-300' : 'bg-amber-500/15 text-[#FCD34D]'" x-text="row.has_late_lock ? 'Terkunci' : row.submitted_count + '/' + row.total_judges + ' Juri'"></span>
                                                            <div class="h-1 w-14 overflow-hidden rounded-full bg-white/10" x-show="!row.has_late_lock">
                                                                <div class="h-full rounded-full bg-[#F59E0B] transition-all" :style="'width: ' + (row.total_judges ? Math.round((row.submitted_count / row.total_judges) * 100) : 0) + '%'"></div>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </td>

                                                <td class="px-6 py-3.5 text-right">
                                                    <button type="button" @click="openDetail(row)" class="lt4-press inline-flex cursor-pointer items-center gap-1 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-xs font-bold text-amber-100 transition hover:bg-[#F59E0B] hover:text-[#24130A]">
                                                        <span>Detail</span>
                                                        <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>

                            {{-- Mobile Cards --}}
                            <div class="divide-y divide-white/[0.07] md:hidden">
                                <template x-for="row in filteredRows" :key="'lsm-'+row.team_id">
                                    <div class="p-4">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="flex items-start gap-3">
                                                <span
                                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl font-display text-sm font-extrabold tabular-nums"
                                                    :class="row.is_disqualified ? 'bg-red-500/20 text-red-300 text-[11px]' : (row.rank === 1 ? 'bg-[#F59E0B] text-[#24130A]' : (row.rank ? 'bg-white/15 text-[#FCD34D]' : 'bg-white/5 text-white/40'))"
                                                    x-text="row.is_disqualified ? 'DQ' : (row.rank ? '#' + row.rank : '—')"
                                                ></span>
                                                <div>
                                                    <p class="text-sm font-bold text-white" x-text="row.display_name"></p>
                                                    <p class="text-xs font-medium text-amber-100/60" x-text="row.school_name || row.team_name"></p>
                                                </div>
                                            </div>

                                            <template x-if="row.all_judges_submitted && row.public_final_score !== null">
                                                <span class="rounded-xl bg-emerald-500/15 px-2.5 py-1 font-display text-base font-extrabold tabular-nums text-emerald-300" x-text="Number(row.public_final_score).toFixed(2)"></span>
                                            </template>
                                            <template x-if="!row.all_judges_submitted || row.public_final_score === null">
                                                <span class="rounded-full bg-amber-500/15 px-2.5 py-1 text-[10px] font-bold text-[#FCD34D]" x-text="row.has_late_lock ? 'Terkunci' : row.submitted_count + '/' + row.total_judges + ' Juri'"></span>
                                            </template>
                                        </div>

                                        <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                                            <div class="flex flex-wrap gap-1.5">
                                                <template x-for="cell in row.judge_cells" :key="'lsmc-'+row.team_id+'-'+cell.judge_index">
                                                    <span class="rounded-full border border-white/10 bg-white/5 px-2.5 py-0.5 text-[11px] font-semibold text-amber-100/80" x-text="cell.label + ': ' + cell.display"></span>
                                                </template>
                                            </div>
                                            <button type="button" @click="openDetail(row)" class="cursor-pointer rounded-full bg-white/10 px-3 py-1 text-xs font-bold text-[#FCD34D]">
                                                Detail
                                            </button>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            {{-- Empty State --}}
                            <div x-show="filteredRows.length === 0" x-cloak class="px-6 py-12 text-center">
                                <p class="text-sm font-bold text-amber-100">Belum ada data kontingen pada filter ini</p>
                            </div>

                            {{-- Sheet Footer --}}
                            <div class="flex flex-col justify-between gap-2 border-t border-white/10 bg-black/30 px-5 py-3 text-xs text-amber-100/65 sm:flex-row sm:items-center sm:px-6">
                                <span>Nilai Umum terbuka otomatis setelah 100% dewan juri menginput penilaian. Diperbarui real-time setiap 8 detik.</span>
                                <span class="font-semibold text-[#FCD34D]" x-text="'Regu ' + (gender === 'putra' ? 'Putra' : 'Putri') + ' · ' + filteredRows.length + ' Kontingen'"></span>
                            </div>
                        </div>
                    </template>
                </section>
            </template>
        </div>
    </main>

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
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm"
        @keydown.escape.window="detailModalOpen = false"
    >
        <template x-if="selectedRow">
            <div @click.outside="detailModalOpen = false" class="lt4-fade-swap w-full max-w-2xl overflow-hidden rounded-[28px] border border-white/15 bg-[#2B170E] text-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-white/10 bg-[#1F1009] px-6 py-4">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#FCD34D]" x-text="activeComp ? activeComp.code + ' · ' + activeComp.name : ''"></p>
                        <h3 class="font-display text-lg font-extrabold text-white" x-text="selectedRow.display_name"></h3>
                    </div>
                    <button type="button" @click="detailModalOpen = false" class="lt4-press flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <div class="max-h-[65vh] space-y-3 overflow-y-auto p-6">
                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            <p class="text-[11px] font-bold text-amber-100/65">Kelengkapan Juri</p>
                            <p class="mt-1 font-display text-lg font-extrabold tabular-nums text-white" x-text="selectedRow.submitted_count + ' / ' + selectedRow.total_judges + ' Juri'"></p>
                        </div>
                        <div class="rounded-2xl border border-emerald-400/25 bg-emerald-500/10 p-4">
                            <p class="text-[11px] font-bold text-emerald-300">Nilai Umum</p>
                            <p class="mt-1 font-display text-xl font-extrabold tabular-nums text-emerald-300" x-text="(selectedRow.all_judges_submitted && selectedRow.public_final_score !== null) ? Number(selectedRow.public_final_score).toFixed(2) : 'Menunggu Lengkap'"></p>
                        </div>
                    </div>

                    <template x-for="cell in selectedRow.judge_cells" :key="'modj-'+cell.judge_index">
                        <div class="rounded-2xl border border-white/10 bg-black/25 p-4">
                            <div class="flex items-center justify-between border-b border-white/10 pb-2">
                                <span class="text-sm font-extrabold tabular-nums text-[#FCD34D]" x-text="cell.label + ' — ' + cell.display"></span>
                                <span class="text-[11px] font-medium text-amber-100/60" x-text="cell.submitted_at || ''"></span>
                            </div>

                            <template x-if="cell.items && cell.items.length > 0">
                                <div class="mt-2.5 space-y-1.5">
                                    <template x-for="it in cell.items" :key="it.criterion_name">
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="font-medium text-amber-100/80" x-text="it.criterion_name + ' (' + it.min_score + '–' + it.max_score + ')'"></span>
                                            <span class="text-sm font-extrabold tabular-nums text-white" x-text="it.raw_value"></span>
                                        </div>
                                    </template>
                                </div>
                            </template>
                            <template x-if="!cell.items || cell.items.length === 0">
                                <p class="mt-2 text-xs text-amber-100/60" x-text="cell.notes || 'Menunggu penilaian dari ' + cell.label + '.'"></p>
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
            selectedDay: days.length ? days[0].day_number : 1,
            selectedCompId: initialComps.length ? initialComps[0].id : null,
            gender: 'putra',
            searchTeam: '',
            autoSlide: false,
            loadingFeed: false,
            scoreVersion: @json($scoreVersion ?? ''),
            updatedAt: @json($updatedAt),
            detailModalOpen: false,
            selectedRow: null,
            pollTimer: null,
            slideTimer: null,

            init() {
                this.$nextTick(() => window.refreshLucide?.());

                this.pollTimer = setInterval(() => {
                    this.refreshFeed(false);
                }, 8000);

                this.slideTimer = setInterval(() => {
                    if (!this.autoSlide || this.dayCompetitions.length === 0) return;
                    if (this.gender === 'putra') {
                        this.gender = 'putri';
                    } else {
                        this.gender = 'putra';
                        const idx = this.dayCompetitions.findIndex((c) => c.id === this.selectedCompId);
                        const nextIdx = (idx + 1) % this.dayCompetitions.length;
                        this.selectedCompId = this.dayCompetitions[nextIdx].id;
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

            get dayCompetitions() {
                return this.competitions.filter((c) => c.day_number === this.selectedDay);
            },

            dayHiddenCount(dayNum) {
                return this.competitions.filter((c) => c.day_number === dayNum && c.is_embargoed).length;
            },

            dayTotalCount(dayNum) {
                return this.competitions.filter((c) => c.day_number === dayNum).length;
            },

            selectDay(dayNum) {
                this.selectedDay = dayNum;
                const firstComp = this.dayCompetitions[0];
                this.selectedCompId = firstComp ? firstComp.id : null;
                this.$nextTick(() => window.refreshLucide?.());
            },

            selectCompetition(compId) {
                this.selectedCompId = compId;
                this.$nextTick(() => window.refreshLucide?.());
            },

            get activeComp() {
                return this.dayCompetitions.find((c) => c.id === this.selectedCompId) || this.dayCompetitions[0] || null;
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

            get topThreeRows() {
                if (!this.activeComp || this.activeComp.is_embargoed) return [];
                const rows = this.activeComp.standings[this.gender] || [];
                return rows
                    .filter((r) => r.rank !== null && r.rank <= 3 && r.public_final_score !== null && !r.is_disqualified)
                    .slice(0, 3);
            },

            get overallRows() {
                return this.overall?.standings?.[this.gender] || [];
            },

            get overallTopThree() {
                return this.overallRows
                    .filter((r) => r.rank !== null && r.rank <= 3 && (r.completed_competitions || 0) > 0)
                    .slice(0, 3);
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

            statusDotClass(status, isActive) {
                if (isActive) return 'bg-[#24130A]';
                return {
                    selesai: 'bg-emerald-400',
                    input_nilai: 'bg-[#F59E0B]',
                    eskalasi_telat: 'bg-red-400',
                    berlangsung: 'bg-sky-400',
                    terjadwal: 'bg-white/30',
                }[status] || 'bg-white/30';
            },

            statusBadgeClass(status) {
                return {
                    selesai: 'bg-emerald-500/20 text-emerald-300',
                    input_nilai: 'bg-amber-500/20 text-[#FCD34D]',
                    eskalasi_telat: 'bg-red-500/20 text-red-300',
                    berlangsung: 'bg-sky-500/20 text-sky-300',
                    terjadwal: 'bg-white/10 text-amber-100/75',
                }[status] || 'bg-white/10 text-amber-100/75';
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
