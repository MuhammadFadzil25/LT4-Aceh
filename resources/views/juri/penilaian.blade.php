@extends('layouts.dashboard')

@section('title', $competition ? $competition->name . ' · Dewan Juri' : 'Input Nilai · Dewan Juri')
@section('page-heading', $competition ? $competition->name : 'Input Nilai')

@section('content')
@php
    $criteriaPayload = $criteria ?? [];
    $panelJudgesPayload = $panelJudges ?? [];
    $teamsByGenderPayload = $teamsByGender ?? ['putra' => [], 'putri' => []];
    $windowInfoPayload = $windowInfo ?? [
        'state' => 'belum_mulai',
        'can_input' => false,
        'badge_label' => 'Belum Mulai',
        'banner_title' => 'Belum Masuk Proses Input Nilai',
        'banner_message' => '',
    ];
    $syncedTeamId = session('synced_team_id');
    $statusFeedUrl = $competition ? route('juri.penilaian.status', ['lomba' => $competition->code]) : '';
    $compDateLabel = $competition?->start_at?->timezone('Asia/Jakarta')->translatedFormat('d F Y');
    $compTimeRange = ($competition?->start_at?->timezone('Asia/Jakarta')->format('H:i') ?? '--:--').'–'.($competition?->end_at?->timezone('Asia/Jakarta')->format('H:i') ?? '--:--').' WIB';
@endphp
<div x-data="juriWorkspace()" class="space-y-5 font-[Figtree]">

    @if (! $competition)
        <section class="rounded-[24px] border border-slate-200 bg-white p-10 text-center shadow-xs">
            <h2 class="font-display text-xl font-bold text-[#4A2C1D]">Belum Ada Penugasan Mata Lomba</h2>
            <p class="mt-2 text-sm font-medium text-slate-600">
                Hubungi Admin IT atau Koordinator Kwarda untuk penugasan akun Anda ke mata lomba LT-IV Aceh.
            </p>
        </section>
    @else
        {{-- SECTION 1: HERO LOMBA + STATUS GEMBOK + TOMBOL GAYA KWARDA + SWITCHER PUTRA/PUTRI --}}
        <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_20px_48px_-26px_rgba(36,19,10,0.45)] sm:rounded-[24px]">
            <div class="h-1 w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

            <div class="px-4 py-5 sm:px-7 sm:py-6">
                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center lg:gap-5">
                    {{-- Kiri: Nama Lomba + Lokasi / Waktu / PIC (Tanpa Ikon & Tanpa 4 Indikator) --}}
                    <div class="min-w-0 flex-1">
                        <h2 class="font-display text-xl font-bold leading-tight tracking-tight text-white sm:text-[1.95rem]">
                            {{ $competition->name }}
                        </h2>

                        <div class="mt-2.5 flex flex-col gap-1 text-sm leading-relaxed text-amber-100/95 sm:mt-3 sm:flex-row sm:flex-wrap sm:gap-x-5 sm:gap-y-1.5 sm:text-[15px]">
                            <p>
                                <span class="font-bold text-[#FCD34D]">Lokasi:</span>
                                <span class="font-semibold text-white">{{ $competition->location_post }}</span>
                            </p>
                            <p>
                                <span class="font-bold text-[#FCD34D]">Waktu:</span>
                                <span class="font-semibold text-white">Hari {{ $competition->day_number }}@if ($compDateLabel) · {{ $compDateLabel }}@endif · {{ $compTimeRange }}</span>
                            </p>
                            <p>
                                <span class="font-bold text-[#FCD34D]">PIC:</span>
                                <span class="font-semibold text-white">{{ $competition->pic_name ?: 'Panitia Pos Lomba' }}</span>
                            </p>
                        </div>
                    </div>

                    {{-- Kanan: Status Gembok / Countdown Besar + 2 Tombol Terpisah Gaya Kwarda --}}
                    <div class="flex w-full flex-col items-stretch gap-3 lg:w-auto lg:min-w-[320px] lg:items-end">
                        <template x-if="!windowInfo.can_input">
                            <div
                                class="flex w-full items-center gap-3 rounded-2xl border px-4 py-3 sm:px-5 sm:py-3.5 lg:w-auto"
                                :class="windowInfo.state === 'belum_mulai'
                                    ? 'border-[#FCD34D]/60 bg-[#2B170D]/90'
                                    : 'border-red-300/50 bg-[#5C1213]/90'"
                            >
                                <span
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl sm:h-11 sm:w-11"
                                    :class="windowInfo.state === 'belum_mulai'
                                        ? 'bg-[#F59E0B] text-[#24130A]'
                                        : 'bg-[#B51F20] text-white'"
                                >
                                    <i data-lucide="lock" class="h-5 w-5"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-extrabold leading-snug text-white sm:text-[15px]" x-text="windowInfo.banner_title"></p>
                                    <p class="mt-0.5 text-xs font-medium text-amber-100/90" x-text="windowInfo.state === 'belum_mulai' ? 'Form terbuka otomatis saat jadwal dimulai' : 'Seluruh nilai lomba ini telah dikunci'"></p>
                                </div>
                            </div>
                        </template>

                        <template x-if="windowInfo.can_input">
                            <div class="flex w-full items-center gap-3 rounded-2xl border border-emerald-400/50 bg-[#0D3320]/90 px-4 py-3 sm:px-5 sm:py-3.5 lg:w-auto">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#15803D] text-white shadow-sm sm:h-11 sm:w-11">
                                    <i data-lucide="clock" class="h-5 w-5"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-200">Input Nilai Dibuka</p>
                                    <p class="text-base font-extrabold tabular-nums leading-snug text-white" x-text="countdownLabel"></p>
                                </div>
                            </div>
                        </template>

                        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center sm:gap-2.5 lg:justify-end">
                            <button
                                type="button"
                                @click="activeSection = 'nilai'"
                                class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl px-3 text-xs font-bold transition sm:px-4"
                                :class="activeSection === 'nilai'
                                    ? 'bg-white text-[#4A2C1D] shadow-sm hover:bg-amber-50'
                                    : 'border border-white/25 bg-[#2B170D]/80 text-amber-50 hover:bg-white/15'"
                            >
                                Input Nilai &amp; Panel
                            </button>
                            <button
                                type="button"
                                @click="activeSection = 'rubrik'"
                                class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl px-3 text-xs font-bold transition sm:px-4"
                                :class="activeSection === 'rubrik'
                                    ? 'bg-white text-[#4A2C1D] shadow-sm hover:bg-amber-50'
                                    : 'border border-white/25 bg-[#2B170D]/80 text-amber-50 hover:bg-white/15'"
                            >
                                Rubrik &amp; Panduan Pos
                            </button>
                        </div>
                    </div>
                </div>

                {{-- SWITCHER PUTRA / PUTRI HARMONIS PALET LT-IV (KONTRAS TINGGI AAA) --}}
                <div x-show="activeSection === 'nilai'" class="mt-4 border-t border-white/15 pt-4">
                    <p class="mb-2 text-xs font-bold text-[#FCD34D]">Pilih Kategori Regu:</p>
                    <div class="grid grid-cols-2 gap-2.5 sm:gap-3">
                        <button
                            type="button"
                            @click="activeTab = 'putra'"
                            class="flex cursor-pointer flex-col items-start justify-between gap-2 rounded-2xl border-2 px-3.5 py-3 text-left transition sm:flex-row sm:items-center sm:px-5 sm:py-3.5"
                            :class="activeTab === 'putra'
                                ? 'border-[#FDE68A] bg-[#F59E0B] text-[#24130A] shadow-md'
                                : 'border-white/25 bg-[#2B170D]/90 text-amber-50 hover:border-[#FCD34D]/60 hover:bg-[#3F2315]'"
                        >
                            <div class="min-w-0">
                                <p class="text-sm font-extrabold leading-tight sm:text-base" :class="activeTab === 'putra' ? 'text-[#24130A]' : 'text-white'">Regu Putra</p>
                                <p class="mt-0.5 text-[11px] font-semibold sm:text-xs" :class="activeTab === 'putra' ? 'text-[#24130A]/80' : 'text-amber-200/85'" x-text="putraSubmittedCount + '/' + teamsByGender.putra.length + ' regu'"></p>
                            </div>
                            <span
                                class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider sm:px-3 sm:py-1"
                                :class="activeTab === 'putra' ? 'bg-[#24130A] text-[#FCD34D]' : 'bg-white/15 text-[#FCD34D]'"
                                x-text="activeTab === 'putra' ? 'AKTIF' : 'PILIH'"
                            ></span>
                        </button>

                        <button
                            type="button"
                            @click="activeTab = 'putri'"
                            class="flex cursor-pointer flex-col items-start justify-between gap-2 rounded-2xl border-2 px-3.5 py-3 text-left transition sm:flex-row sm:items-center sm:px-5 sm:py-3.5"
                            :class="activeTab === 'putri'
                                ? 'border-[#F59E0B] bg-white text-[#4A2C1D] shadow-md'
                                : 'border-white/25 bg-[#2B170D]/90 text-amber-50 hover:border-[#FCD34D]/60 hover:bg-[#3F2315]'"
                        >
                            <div class="min-w-0">
                                <p class="text-sm font-extrabold leading-tight sm:text-base" :class="activeTab === 'putri' ? 'text-[#4A2C1D]' : 'text-white'">Regu Putri</p>
                                <p class="mt-0.5 text-[11px] font-semibold sm:text-xs" :class="activeTab === 'putri' ? 'text-slate-600' : 'text-amber-200/85'" x-text="putriSubmittedCount + '/' + teamsByGender.putri.length + ' regu'"></p>
                            </div>
                            <span
                                class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider sm:px-3 sm:py-1"
                                :class="activeTab === 'putri' ? 'bg-[#B51F20] text-white' : 'bg-white/15 text-[#FCD34D]'"
                                x-text="activeTab === 'putri' ? 'AKTIF' : 'PILIH'"
                            ></span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        {{-- TAB 1: INPUT NILAI & STATUS PANEL JURI --}}
        <div x-show="activeSection === 'nilai'" class="space-y-4 sm:space-y-5">

            {{-- BANNER STATUS OFFLINE (MUNCUL SAAT SINYAL HILANG) --}}
            <section x-show="!isOnline" x-cloak class="flex items-center gap-2.5 rounded-[20px] border border-amber-300 bg-amber-50 px-4 py-3 text-xs font-bold text-[#92400E]">
                <i data-lucide="alert-circle" class="h-4 w-4 shrink-0 text-[#D97706]"></i>
                <span>Sinyal terputus (mode offline). Nilai yang Anda ketik otomatis tersimpan aman di perangkat dan bisa disinkronkan saat sinyal kembali.</span>
            </section>

            {{-- BANNER ANTREAN OFFLINE (HANYA MUNCUL BILA ADA DRAFT LOKAL) --}}
            <section
                x-show="offlineCount > 0"
                x-cloak
                class="flex flex-col justify-between gap-3 rounded-[20px] border p-4 text-xs sm:flex-row sm:items-center"
                :class="isOnline ? 'border-emerald-300 bg-emerald-50' : 'border-amber-300 bg-amber-50'"
            >
                <div class="flex items-center gap-2.5 font-bold" :class="isOnline ? 'text-[#166534]' : 'text-[#92400E]'">
                    <i data-lucide="check-circle-2" x-show="isOnline" class="h-4 w-4 shrink-0 text-[#15803D]"></i>
                    <i data-lucide="alert-circle" x-show="!isOnline" class="h-4 w-4 shrink-0 text-[#D97706]"></i>
                    <span x-text="isOnline ? ('Koneksi kembali! Ada ' + offlineCount + ' penilaian siap disinkronkan ke server.') : ('Ada ' + offlineCount + ' penilaian tersimpan sementara di perangkat ini.')"></span>
                </div>
                <button
                    type="button"
                    @click="syncOfflineQueue()"
                    :disabled="syncingQueue || !isOnline"
                    class="inline-flex h-10 w-full shrink-0 cursor-pointer items-center justify-center gap-1.5 rounded-xl px-4 text-xs font-bold text-white transition disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto"
                    :class="isOnline ? 'bg-[#15803D] hover:bg-[#166534]' : 'bg-[#4A2C1D] hover:bg-[#3B2114]'"
                >
                    <i data-lucide="refresh-cw" class="h-3.5 w-3.5" :class="syncingQueue ? 'animate-spin' : ''"></i>
                    <span x-text="syncingQueue ? 'Menyinkronkan...' : (isOnline ? 'Sinkronkan Sekarang' : 'Menunggu Sinyal')"></span>
                </button>
            </section>

            {{-- SECTION UTAMA INPUT NILAI --}}
            <section id="input-nilai" class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-white shadow-xs sm:rounded-[24px]">
                <div
                    class="h-1 w-full transition-colors duration-200"
                    :class="activeTab === 'putra' ? 'bg-[#D97706]' : 'bg-[#B51F20]'"
                ></div>

                <div
                    class="flex flex-col gap-3 border-b px-4 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between"
                    :class="activeTab === 'putra' ? 'border-[#E7DDD1] bg-[#FAF6F0]' : 'border-[#F3D8D8] bg-[#FDF5F5]'"
                >
                    <h3
                        class="text-base font-extrabold leading-tight sm:text-lg"
                        :class="activeTab === 'putra' ? 'text-[#4A2C1D]' : 'text-[#7F1D1D]'"
                        x-text="activeTab === 'putra' ? 'Daftar Penilaian Regu Putra' : 'Daftar Penilaian Regu Putri'"
                    ></h3>

                    <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">
                        <div class="relative w-full sm:w-56">
                            <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-500"></i>
                            <input
                                type="text"
                                x-model="searchQuery"
                                placeholder="Cari nama regu..."
                                class="h-10 w-full rounded-xl border border-slate-300 bg-white pl-8.5 pr-3 text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:border-[#4A2C1D] focus:outline-none sm:h-9 sm:text-xs"
                            >
                        </div>
                        <div class="grid grid-cols-2 gap-2 sm:flex sm:items-center">
                            <select x-model="statusFilter" class="h-10 rounded-xl border border-slate-300 bg-white px-3 text-xs font-bold text-slate-800 focus:border-[#4A2C1D] focus:outline-none sm:h-9">
                                <option value="all">Semua Status</option>
                                <option value="pending">Belum Dinilai</option>
                                <option value="draft">Draft</option>
                                <option value="submitted">Sudah Final</option>
                            </select>
                            <button
                                type="button"
                                @click="refreshStatus()"
                                :disabled="refreshing"
                                class="inline-flex h-10 cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-slate-300 bg-white px-3.5 text-xs font-bold text-[#4A2C1D] transition hover:bg-[#FAF8F5] disabled:opacity-50 sm:h-9"
                            >
                                <i data-lucide="refresh-cw" class="h-3.5 w-3.5" :class="refreshing ? 'animate-spin' : ''"></i>
                                <span>Segarkan</span>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- TAMPILAN MOBILE / IPHONE (KARTU TUMPUK RESPONSIF) --}}
                <div class="divide-y divide-slate-200/80 md:hidden">
                    <template x-for="row in filteredTeamRows" :key="'mob-'+row.team_id">
                        <div class="space-y-3 bg-white p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="h-5 w-1 shrink-0 rounded-full" :class="row.gender === 'putra' ? 'bg-[#D97706]' : 'bg-[#B51F20]'"></span>
                                        <p class="truncate text-sm font-extrabold text-slate-900" x-text="row.display_name || row.code"></p>
                                    </div>
                                    <p class="mt-0.5 pl-3 text-[11px] font-medium text-slate-600" x-text="row.checkin_count > 0 ? ('Hadir di pos (' + row.checkin_count + ' org)') : 'Belum check-in pos'"></p>
                                </div>
                                <span
                                    class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-bold"
                                    :class="myStatusBadgeClass(row.status)"
                                    x-text="myStatusLabel(row.status)"
                                ></span>
                            </div>

                            <div class="grid grid-cols-3 gap-2">
                                <template x-for="ps in row.peer_statuses" :key="'mcell-'+row.team_id+'-'+ps.judge_index">
                                    <div class="rounded-xl border border-black/[0.06] bg-[#FAF8F5] px-2 py-2 text-center">
                                        <p class="truncate text-[10px] font-bold text-slate-600" x-text="ps.is_me ? (ps.initial + ' (Anda)') : ps.initial"></p>
                                        <template x-if="ps.is_me">
                                            <p class="mt-0.5 text-xs font-extrabold tabular-nums" :class="ps.status === 'submitted' || ps.status === 'overridden' ? 'text-[#15803D]' : (ps.status === 'draft' ? 'text-[#92400E]' : 'text-slate-500')" x-text="ps.weighted_total !== null && (ps.status === 'submitted' || ps.status === 'overridden' || ps.status === 'draft') ? Number(ps.weighted_total).toFixed(1) : '—'"></p>
                                        </template>
                                        <template x-if="!ps.is_me">
                                            <p class="mt-0.5 text-[11px] font-bold" :class="ps.status === 'submitted' || ps.status === 'overridden' ? 'text-[#15803D]' : (ps.status === 'draft' ? 'text-[#92400E]' : 'text-slate-500')" x-text="peerBadgeLabel(ps.status)"></p>
                                        </template>
                                    </div>
                                </template>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div class="flex items-center gap-1.5">
                                    <template x-if="row.has_photo && row.photo_url">
                                        <a :href="row.photo_url" target="_blank" rel="noopener" class="inline-flex h-10 shrink-0 items-center justify-center rounded-xl border border-emerald-300 bg-emerald-50 px-3 text-xs font-bold text-[#15803D] transition hover:bg-emerald-100" aria-label="Lihat foto">
                                            <i data-lucide="eye" class="h-4 w-4"></i>
                                        </a>
                                    </template>
                                    <template x-if="windowInfo.state !== 'belum_mulai'">
                                        <label
                                            class="inline-flex h-10 flex-1 cursor-pointer items-center justify-center gap-1.5 rounded-xl border px-3 text-xs font-bold transition"
                                            :class="uploadingPhotoTeamId === row.team_id
                                                ? 'border-amber-300 bg-amber-100 text-[#92400E]'
                                                : 'border-slate-300 bg-white text-slate-800 hover:bg-slate-50'"
                                        >
                                            <i data-lucide="camera" class="h-3.5 w-3.5 shrink-0" x-show="uploadingPhotoTeamId !== row.team_id"></i>
                                            <i data-lucide="refresh-cw" class="h-3.5 w-3.5 shrink-0 animate-spin" x-show="uploadingPhotoTeamId === row.team_id"></i>
                                            <span class="truncate" x-text="uploadingPhotoTeamId === row.team_id ? 'Unggah...' : (row.has_photo ? 'Ganti Foto' : 'Foto / Upload')"></span>
                                            <input
                                                type="file"
                                                accept="image/*,.pdf"
                                                class="sr-only"
                                                :disabled="uploadingPhotoTeamId === row.team_id"
                                                @change="uploadRowPhoto(row, $event)"
                                            >
                                        </label>
                                    </template>
                                    <template x-if="windowInfo.state === 'belum_mulai' && !row.has_photo">
                                        <span class="inline-flex h-10 flex-1 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-[11px] font-semibold text-slate-500">Belum Ada Foto</span>
                                    </template>
                                </div>

                                <div>
                                    <template x-if="row.status === 'submitted' || row.status === 'overridden'">
                                        <button type="button" @click="openScoreModal(row, true)" class="inline-flex h-10 w-full cursor-pointer items-center justify-center rounded-xl border border-slate-300 bg-slate-100 px-3 text-xs font-bold text-slate-800 transition hover:bg-slate-200">
                                            Lihat Nilai
                                        </button>
                                    </template>
                                    <template x-if="row.status !== 'submitted' && row.status !== 'overridden' && !windowInfo.can_input">
                                        <button type="button" disabled class="inline-flex h-10 w-full cursor-not-allowed items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-slate-100 px-3 text-xs font-bold text-slate-500">
                                            <i data-lucide="lock" class="h-3.5 w-3.5"></i>
                                            <span x-text="windowInfo.state === 'belum_mulai' ? 'Belum Mulai' : 'Selesai'"></span>
                                        </button>
                                    </template>
                                    <template x-if="row.status !== 'submitted' && row.status !== 'overridden' && windowInfo.can_input">
                                        <button
                                            type="button"
                                            @click="openScoreModal(row, false)"
                                            class="inline-flex h-10 w-full cursor-pointer items-center justify-center rounded-xl px-3 text-xs font-bold text-white shadow-xs transition"
                                            :class="row.gender === 'putra' ? 'bg-[#4A2C1D] hover:bg-[#3B2114]' : 'bg-[#B51F20] hover:bg-[#8F1718]'"
                                            x-text="row.status === 'draft' ? 'Lanjutkan' : 'Input Nilai'"
                                        ></button>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>

                    <div x-show="filteredTeamRows.length === 0" class="px-4 py-10 text-center text-sm font-semibold text-slate-500">
                        Tidak ada regu yang sesuai pencarian atau filter.
                    </div>
                </div>

                {{-- TAMPILAN TABLET / DESKTOP (TABEL BERSIH) --}}
                <div class="hidden overflow-x-auto md:block">
                    <table class="w-full text-left text-xs">
                        <thead
                            class="border-b border-black/[0.08] text-xs font-bold uppercase tracking-wider"
                            :class="activeTab === 'putra' ? 'bg-[#FAF8F5] text-[#4A2C1D]' : 'bg-[#FDF7F7] text-[#7F1D1D]'"
                        >
                            <tr>
                                <th class="px-6 py-3.5">Nama Regu</th>
                                <template x-for="pj in panelJudges" :key="'th-'+pj.assignment_id">
                                    <th class="whitespace-nowrap px-3.5 py-3.5 text-center" x-text="pj.is_me ? (pj.initial + ' (Anda)') : pj.initial"></th>
                                </template>
                                <th class="px-4 py-3.5 text-center">Status</th>
                                <th class="px-4 py-3.5 text-center">Foto Berkas</th>
                                <th class="px-6 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/80">
                            <template x-for="row in filteredTeamRows" :key="'tr-'+row.team_id">
                                <tr class="bg-white transition hover:bg-[#FAF8F5]/70">
                                    <td class="whitespace-nowrap px-6 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <span
                                                class="h-8 w-1.5 shrink-0 rounded-full"
                                                :class="row.gender === 'putra' ? 'bg-[#D97706]' : 'bg-[#B51F20]'"
                                            ></span>
                                            <div>
                                                <p class="text-sm font-bold text-slate-900" x-text="row.display_name || row.code"></p>
                                                <p class="text-[11px] font-medium text-slate-600" x-text="row.checkin_count > 0 ? ('Hadir di pos (' + row.checkin_count + ' org)') : 'Belum check-in pos'"></p>
                                            </div>
                                        </div>
                                    </td>

                                    <template x-for="ps in row.peer_statuses" :key="'cell-'+row.team_id+'-'+ps.judge_index">
                                        <td class="whitespace-nowrap px-3.5 py-3.5 text-center">
                                            <template x-if="ps.is_me">
                                                <div>
                                                    <template x-if="ps.weighted_total !== null && (ps.status === 'submitted' || ps.status === 'overridden')">
                                                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-extrabold tabular-nums text-[#15803D] ring-1 ring-emerald-300" x-text="Number(ps.weighted_total).toFixed(2)"></span>
                                                    </template>
                                                    <template x-if="ps.status === 'draft'">
                                                        <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-[#92400E] ring-1 ring-amber-300" x-text="ps.weighted_total !== null ? ('Draft ' + Number(ps.weighted_total).toFixed(1)) : 'Draft'"></span>
                                                    </template>
                                                    <template x-if="ps.status === 'locked_late'">
                                                        <span class="inline-flex items-center rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-[#B51F20] ring-1 ring-red-300">Telat</span>
                                                    </template>
                                                    <template x-if="ps.status === 'pending'">
                                                        <span class="text-xs font-semibold text-slate-400">—</span>
                                                    </template>
                                                </div>
                                            </template>
                                            <template x-if="!ps.is_me">
                                                <span
                                                    class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-bold"
                                                    :class="peerBadgeClass(ps.status)"
                                                    x-text="peerBadgeLabel(ps.status)"
                                                ></span>
                                            </template>
                                        </td>
                                    </template>

                                    <td class="whitespace-nowrap px-4 py-3.5 text-center">
                                        <span
                                            class="inline-flex items-center rounded-full px-3 py-1 text-[11px] font-bold"
                                            :class="myStatusBadgeClass(row.status)"
                                            x-text="myStatusLabel(row.status)"
                                        ></span>
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3.5 text-center">
                                        <div class="inline-flex items-center justify-center gap-1.5">
                                            <template x-if="row.has_photo && row.photo_url">
                                                <a :href="row.photo_url" target="_blank" rel="noopener" class="inline-flex h-9 items-center gap-1.5 rounded-xl border border-emerald-300 bg-emerald-50 px-3 text-xs font-bold text-[#15803D] transition hover:bg-emerald-100">
                                                    <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                                    <span>Lihat</span>
                                                </a>
                                            </template>

                                            <template x-if="windowInfo.state !== 'belum_mulai'">
                                                <label
                                                    class="inline-flex h-9 cursor-pointer items-center gap-1.5 rounded-xl border px-3 text-xs font-bold transition"
                                                    :class="uploadingPhotoTeamId === row.team_id
                                                        ? 'border-amber-300 bg-amber-100 text-[#92400E]'
                                                        : 'border-slate-300 bg-white text-slate-800 hover:bg-slate-50'"
                                                >
                                                    <i data-lucide="camera" class="h-3.5 w-3.5" x-show="uploadingPhotoTeamId !== row.team_id"></i>
                                                    <i data-lucide="refresh-cw" class="h-3.5 w-3.5 animate-spin" x-show="uploadingPhotoTeamId === row.team_id"></i>
                                                    <span x-text="uploadingPhotoTeamId === row.team_id ? 'Unggah...' : (row.has_photo ? 'Ganti' : 'Foto / Upload')"></span>
                                                    <input
                                                        type="file"
                                                        accept="image/*,.pdf"
                                                        class="sr-only"
                                                        :disabled="uploadingPhotoTeamId === row.team_id"
                                                        @change="uploadRowPhoto(row, $event)"
                                                    >
                                                </label>
                                            </template>

                                            <template x-if="windowInfo.state === 'belum_mulai' && !row.has_photo">
                                                <span class="text-xs font-medium text-slate-400">—</span>
                                            </template>
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-3.5 text-right">
                                        <template x-if="row.status === 'submitted' || row.status === 'overridden'">
                                            <button type="button" @click="openScoreModal(row, true)" class="inline-flex h-9 cursor-pointer items-center rounded-xl border border-slate-300 bg-slate-100 px-4 text-xs font-bold text-slate-800 transition hover:bg-slate-200">
                                                Lihat Nilai
                                            </button>
                                        </template>
                                        <template x-if="row.status !== 'submitted' && row.status !== 'overridden' && !windowInfo.can_input">
                                            <button type="button" disabled class="inline-flex h-9 cursor-not-allowed items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-100 px-3.5 text-xs font-bold text-slate-500">
                                                <i data-lucide="lock" class="h-3.5 w-3.5"></i>
                                                <span x-text="windowInfo.state === 'belum_mulai' ? 'Belum Mulai' : 'Selesai'"></span>
                                            </button>
                                        </template>
                                        <template x-if="row.status !== 'submitted' && row.status !== 'overridden' && windowInfo.can_input">
                                            <button
                                                type="button"
                                                @click="openScoreModal(row, false)"
                                                class="inline-flex h-9 cursor-pointer items-center rounded-xl px-4 text-xs font-bold text-white shadow-xs transition"
                                                :class="row.gender === 'putra' ? 'bg-[#4A2C1D] hover:bg-[#3B2114]' : 'bg-[#B51F20] hover:bg-[#8F1718]'"
                                                x-text="row.status === 'draft' ? 'Lanjutkan' : 'Input Nilai'"
                                            ></button>
                                        </template>
                                    </td>
                                </tr>
                            </template>

                            <tr x-show="filteredTeamRows.length === 0">
                                <td :colspan="panelJudges.length + 4" class="px-6 py-10 text-center text-sm font-semibold text-slate-500">
                                    Tidak ada regu yang sesuai pencarian atau filter.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 border-t border-black/[0.06] bg-[#FAF8F5] px-4 py-2.5 text-[11px] font-medium text-slate-600 sm:px-6 sm:text-xs">
                    <span>Auto-refresh 20 detik · <strong class="tabular-nums text-[#4A2C1D]" x-text="updatedAt"></strong></span>
                    <span x-text="'Menampilkan ' + filteredTeamRows.length + ' regu'"></span>
                </div>
            </section>

            {{-- STATUS PANEL JURI & ARSIP BERKAS ASLI --}}
            <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-white shadow-xs sm:rounded-[24px]">
                <div class="h-1 w-full bg-gradient-to-r from-[#4A2C1D] via-[#F59E0B] to-[#15803D]"></div>

                <div class="border-b border-black/[0.06] bg-[#FAF8F5] px-4 py-3.5 sm:px-6 sm:py-4">
                    <h3 class="text-sm font-extrabold text-[#4A2C1D] sm:text-base">Status Panel Juri &amp; Berkas Asli</h3>
                    <p class="text-xs font-medium text-slate-600">Pantau kelengkapan input nilai dan unggahan berkas asli seluruh juri panel.</p>
                </div>

                {{-- Mobile Cards Status Panel --}}
                <div class="divide-y divide-slate-200/80 md:hidden">
                    <template x-for="pj in panelJudges" :key="'mpj-'+pj.assignment_id">
                        <div class="space-y-2.5 p-4" :class="pj.is_me ? 'bg-amber-50/60' : 'bg-white'">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-extrabold text-slate-900" x-text="pj.initial"></span>
                                    <span x-show="pj.is_me" class="rounded-full bg-[#4A2C1D] px-2 py-0.5 text-[10px] font-bold text-[#FCD34D]">Anda</span>
                                </div>
                                <span
                                    class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-bold"
                                    :class="pj.official_sheet_uploaded ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-300' : 'bg-slate-100 text-slate-700 ring-1 ring-slate-200'"
                                    x-text="pj.official_sheet_uploaded ? 'Sudah Unggah' : 'Belum Unggah'"
                                ></span>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-200">
                                    <div
                                        class="h-full rounded-full transition-all"
                                        :class="pj.submitted_count >= pj.total_teams && pj.total_teams > 0 ? 'bg-[#15803D]' : 'bg-[#D97706]'"
                                        :style="'width: ' + (pj.total_teams > 0 ? Math.min(100, Math.round((pj.submitted_count / pj.total_teams) * 100)) : 0) + '%'"
                                    ></div>
                                </div>
                                <span class="shrink-0 text-xs font-bold tabular-nums text-slate-800" x-text="pj.submitted_count + ' / ' + pj.total_teams + ' Regu'"></span>
                            </div>
                            <p x-show="pj.official_sheet_uploaded_at" class="text-[11px] font-medium text-slate-600" x-text="'Diunggah: ' + pj.official_sheet_uploaded_at"></p>
                        </div>
                    </template>
                </div>

                {{-- Desktop Table Status Panel --}}
                <div class="hidden overflow-x-auto md:block">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-black/[0.07] bg-white text-xs font-bold uppercase tracking-wider text-[#4A2C1D]">
                            <tr>
                                <th class="px-6 py-3">Juri Panel</th>
                                <th class="px-4 py-3 text-center">Progres Input Nilai</th>
                                <th class="px-4 py-3 text-center">Berkas Asli Penilaian</th>
                                <th class="px-6 py-3 text-right">Waktu Unggah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/80">
                            <template x-for="pj in panelJudges" :key="'pj-'+pj.assignment_id">
                                <tr :class="pj.is_me ? 'bg-amber-50/70' : 'bg-white hover:bg-[#FAF8F5]'">
                                    <td class="px-6 py-3.5">
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm font-bold text-slate-900" x-text="pj.initial"></span>
                                            <span x-show="pj.is_me" class="rounded-full bg-[#4A2C1D] px-2.5 py-0.5 text-[10px] font-bold text-[#FCD34D]">Anda</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="mx-auto flex max-w-[160px] flex-col items-center gap-1">
                                            <span class="text-xs font-bold tabular-nums text-slate-900" x-text="pj.submitted_count + ' / ' + pj.total_teams + ' Regu'"></span>
                                            <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-200">
                                                <div
                                                    class="h-full rounded-full transition-all"
                                                    :class="pj.submitted_count >= pj.total_teams && pj.total_teams > 0 ? 'bg-[#15803D]' : 'bg-[#D97706]'"
                                                    :style="'width: ' + (pj.total_teams > 0 ? Math.min(100, Math.round((pj.submitted_count / pj.total_teams) * 100)) : 0) + '%'"
                                                ></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 text-center">
                                        <span
                                            class="inline-flex items-center rounded-full px-3 py-1 text-[11px] font-bold"
                                            :class="pj.official_sheet_uploaded ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-300' : 'bg-slate-100 text-slate-700 ring-1 ring-slate-200'"
                                            x-text="pj.official_sheet_uploaded ? 'Sudah Diunggah' : 'Belum Diunggah'"
                                        ></span>
                                    </td>
                                    <td class="px-6 py-3.5 text-right text-xs font-medium tabular-nums text-slate-600" x-text="pj.official_sheet_uploaded_at || '—'"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                {{-- Unggah Berkas Asli Anda (Drag & Drop Desktop + Kamera Mobile) --}}
                <div
                    @dragover.prevent="sheetDragOver = true"
                    @dragleave.prevent="sheetDragOver = false"
                    @drop.prevent="handleOfficialSheetDrop($event)"
                    class="flex flex-col gap-3 border-t px-4 py-4 text-xs transition-colors sm:flex-row sm:items-center sm:justify-between sm:px-6"
                    :class="sheetDragOver ? 'border-[#15803D] bg-emerald-50/70' : 'border-black/[0.06] bg-[#FAF8F5]'"
                >
                    <div class="min-w-0">
                        <p class="flex flex-wrap items-center gap-1.5 text-sm font-bold text-[#4A2C1D]">
                            <span>Berkas Penilaian Asli Anda (Juri {{ $assignment->judge_index }})</span>
                            @if ($officialSheet['uploaded'])
                                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-[#15803D] ring-1 ring-emerald-300">Tersimpan</span>
                            @endif
                        </p>
                        <p class="mt-0.5 truncate text-xs font-medium text-slate-600">
                            {{ $officialSheet['uploaded'] ? ($officialSheet['filename'] . ' · ' . $officialSheet['uploaded_at']) : 'Tarik & lepas file di sini (laptop), foto langsung dari kamera (HP), atau pilih file (JPG/PNG/PDF).' }}
                        </p>
                        <p x-show="officialSheetStatus" x-cloak class="mt-1 text-[11px] font-bold text-[#15803D]" x-text="officialSheetStatus"></p>
                    </div>
                    <form id="juriOfficialSheetForm" method="POST" action="{{ route('juri.berkas_asli') }}" enctype="multipart/form-data" class="flex w-full flex-col gap-2 sm:w-auto sm:shrink-0 sm:flex-row sm:items-center">
                        @csrf
                        <input type="hidden" name="competition_id" value="{{ $competition->id }}">
                        <input type="hidden" name="lomba" value="{{ $competition->code }}">
                        <input type="hidden" name="scoring_scheme" value="{{ $scoringScheme }}">
                        <input type="file" x-ref="officialSheetInput" name="official_sheet" accept="image/*,.pdf" class="sr-only" @change="handleOfficialSheetUpload($event)">

                        @if ($officialSheet['uploaded'])
                            <a href="{{ $officialSheet['view_url'] }}" target="_blank" rel="noopener" class="inline-flex h-10 w-full items-center justify-center gap-1.5 rounded-xl border border-slate-300 bg-white px-4 text-xs font-bold text-slate-800 transition hover:bg-slate-50 sm:w-auto">
                                <i data-lucide="file-text" class="h-4 w-4 text-[#15803D]"></i>
                                <span>Lihat Berkas</span>
                            </a>
                        @endif

                        <div class="grid grid-cols-2 gap-2 sm:flex sm:items-center">
                            <label class="inline-flex h-10 cursor-pointer items-center justify-center gap-1.5 rounded-xl bg-[#4A2C1D] px-3.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#3B2114]">
                                <i data-lucide="camera" class="h-4 w-4 shrink-0 text-[#FCD34D]"></i>
                                <span x-text="uploadingOfficialSheet ? 'Unggah...' : 'Foto Kamera'"></span>
                                <input type="file" accept="image/*" capture="environment" class="sr-only" :disabled="uploadingOfficialSheet" @change="pickOfficialSheetFile($event)">
                            </label>
                            <label class="inline-flex h-10 cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-[#4A2C1D] bg-white px-3.5 text-xs font-bold text-[#4A2C1D] transition hover:bg-amber-50">
                                <i data-lucide="upload" class="h-4 w-4 shrink-0"></i>
                                <span x-text="uploadingOfficialSheet ? 'Unggah...' : 'Pilih File'"></span>
                                <input type="file" accept="image/*,.pdf" class="sr-only" :disabled="uploadingOfficialSheet" @change="pickOfficialSheetFile($event)">
                            </label>
                        </div>
                    </form>
                </div>
            </section>
        </div>

        {{-- TAB 2: RUBRIK & PANDUAN POS (SPESIFIK LOMBA INI) --}}
        <div x-show="activeSection === 'rubrik'" x-cloak class="space-y-4 sm:space-y-6">
            <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-white shadow-xs sm:rounded-[24px]">
                <div class="h-1 w-full bg-gradient-to-r from-[#4A2C1D] via-[#F59E0B] to-[#15803D]"></div>
                <div class="border-b border-[#E7DDD1] bg-[#FAF6F0] px-4 py-4 sm:px-6">
                    <h3 class="text-base font-extrabold text-[#4A2C1D]">Panduan &amp; Batasan Nilai ({{ count($criteriaPayload) }} Indikator)</h3>
                    <p class="mt-0.5 text-xs font-medium text-slate-600">Acuan rentang nilai minimal–maksimal dan bobot penilaian untuk {{ $competition->name }}.</p>
                </div>

                {{-- Mobile Cards Panduan Nilai --}}
                <div class="divide-y divide-slate-200/80 md:hidden">
                    @foreach ($criteriaPayload as $c)
                        <div class="space-y-2 bg-white p-4">
                            <div class="flex items-start justify-between gap-2">
                                <p class="text-sm font-extrabold text-slate-900">{{ $c['name'] }}</p>
                                <span class="shrink-0 rounded-full bg-[#4A2C1D] px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#FCD34D]">
                                    {{ (int) round($c['weight'] * 100) }}%
                                </span>
                            </div>
                            <p class="text-xs font-bold text-[#92400E]">
                                Rentang Skor: <span class="tabular-nums text-slate-900">{{ (int) $c['min_score'] }} – {{ (int) $c['max_score'] }}</span>
                            </p>
                            <p class="text-xs font-medium leading-relaxed text-slate-700">
                                {{ $c['description'] ?: 'Mengacu pada Petunjuk Teknis LT-IV Aceh.' }}
                            </p>
                        </div>
                    @endforeach
                </div>

                {{-- Desktop Table Panduan Nilai --}}
                <div class="hidden overflow-x-auto md:block">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-black/[0.07] bg-white text-xs font-bold uppercase tracking-wider text-[#4A2C1D]">
                            <tr>
                                <th class="px-6 py-3">Indikator Penilaian</th>
                                <th class="px-4 py-3 text-center">Batas Min</th>
                                <th class="px-4 py-3 text-center">Batas Maks</th>
                                <th class="px-4 py-3 text-center">Bobot</th>
                                <th class="px-6 py-3">Catatan Juknis</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/80">
                            @foreach ($criteriaPayload as $c)
                                <tr class="bg-white hover:bg-[#FAF8F5]">
                                    <td class="px-6 py-3.5 text-sm font-bold text-slate-900">{{ $c['name'] }}</td>
                                    <td class="px-4 py-3.5 text-center text-sm font-bold tabular-nums text-slate-700">{{ (int) $c['min_score'] }}</td>
                                    <td class="px-4 py-3.5 text-center text-sm font-bold tabular-nums text-[#4A2C1D]">{{ (int) $c['max_score'] }}</td>
                                    <td class="px-4 py-3.5 text-center">
                                        <span class="rounded-full bg-[#4A2C1D] px-3 py-1 text-xs font-bold tabular-nums text-[#FCD34D]">
                                            {{ (int) round($c['weight'] * 100) }}%
                                        </span>
                                    </td>
                                    <td class="px-6 py-3.5 text-xs font-medium text-slate-700">{{ $c['description'] ?: 'Mengacu pada Petunjuk Teknis LT-IV Aceh.' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-5">
                <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-white shadow-xs sm:rounded-[24px]">
                    <div class="border-b border-[#E7DDD1] bg-[#FAF6F0] px-4 py-4 sm:px-6">
                        <h3 class="text-sm font-extrabold text-[#4A2C1D] sm:text-base">Simulasi Kalibrasi Pembobotan</h3>
                        <p class="mt-0.5 text-xs font-medium text-slate-600">Uji perhitungan skor mentah ke nilai akhir terbobot.</p>
                    </div>
                    <div class="space-y-4 p-4 text-xs sm:p-6">
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            @foreach ($criteriaPayload as $c)
                                <div class="rounded-xl border border-slate-200 bg-[#FAF8F5] p-3.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-bold text-slate-900">{{ $c['name'] }}</span>
                                        <span class="shrink-0 text-[11px] font-bold text-[#92400E]">{{ (int) round($c['weight'] * 100) }}%</span>
                                    </div>
                                    <input
                                        type="number"
                                        step="0.5"
                                        min="{{ $c['min_score'] }}"
                                        max="{{ $c['max_score'] }}"
                                        x-model="simValues[{{ $c['id'] }}]"
                                        class="mt-2 h-11 w-full rounded-xl border border-slate-300 bg-white px-3 text-base font-extrabold tabular-nums text-slate-900 focus:border-[#4A2C1D] focus:outline-none"
                                    >
                                    <input type="range" min="{{ $c['min_score'] }}" max="{{ $c['max_score'] }}" step="0.5" x-model="simValues[{{ $c['id'] }}]" class="mt-2 w-full accent-[#4A2C1D]">
                                </div>
                            @endforeach
                        </div>

                        <div class="flex items-center justify-between rounded-2xl bg-[#4A2C1D] px-5 py-4 text-white shadow-xs">
                            <span class="text-sm font-bold text-amber-100">Hasil Simulasi Nilai Akhir</span>
                            <span class="text-2xl font-extrabold tabular-nums text-[#FCD34D] sm:text-3xl" x-text="simulatedTotal"></span>
                        </div>
                    </div>
                </section>

                <section class="flex flex-col justify-between gap-4 rounded-[22px] border border-black/[0.08] bg-white p-4 shadow-xs sm:rounded-[24px] sm:p-6">
                    <div class="space-y-4">
                        <div>
                            <h3 class="text-sm font-extrabold text-[#4A2C1D] sm:text-base">Panduan Pos &amp; Pakta Integritas</h3>
                            <p class="mt-1.5 text-xs font-medium leading-relaxed text-slate-700 sm:text-[13px]">
                                {{ $competition->instructions ?: 'Regu hadir 15 menit sebelum lomba dimulai di pos perlombaan.' }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-[#E7DDD1] bg-[#FAF6F0] p-4 text-xs">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-bold text-[#4A2C1D]">Kesiapan Pos {{ $competition->location_post }}</span>
                                @if ($posReady)
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-[#15803D] ring-1 ring-emerald-300">Siap di Pos</span>
                                @endif
                            </div>
                            @if (! $posReady)
                                <form method="POST" action="{{ route('juri.kesiapan') }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Konfirmasi Pakta Integritas?', text: 'Anda menyatakan netral dan siap menilai pada {{ $competition->name }} di Pos {{ $competition->location_post }}.', confirmText: 'Ya, Saya Siap' })" class="mt-3">
                                    @csrf
                                    <input type="hidden" name="competition_id" value="{{ $competition->id }}">
                                    <input type="hidden" name="lomba" value="{{ $competition->code }}">
                                    <button type="submit" class="inline-flex h-10 w-full cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-4 text-xs font-bold text-white transition hover:bg-[#3B2114]">
                                        Konfirmasi Pakta Integritas
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div class="space-y-2.5 border-t border-black/[0.06] pt-4 text-xs">
                        <p class="font-bold text-[#4A2C1D]">Dokumen Blanko &amp; Salinan Nilai</p>
                        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                            <a href="{{ $formUrls['pdf'] }}" class="inline-flex h-10 items-center justify-center gap-1.5 rounded-xl bg-[#4A2C1D] px-4 font-bold text-white transition hover:bg-[#3B2114]">
                                <i data-lucide="download" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                                <span>Unduh Form PDF</span>
                            </a>
                            <a href="{{ $formUrls['rekap'] }}" target="_blank" rel="noopener" class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-300 bg-white px-4 font-bold text-slate-800 transition hover:bg-slate-50">
                                Blanko Rekap
                            </a>
                            <a href="{{ $formUrls['kartu'] }}" target="_blank" rel="noopener" class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-300 bg-white px-4 font-bold text-slate-800 transition hover:bg-slate-50">
                                Kartu Per Regu
                            </a>
                            <a href="{{ $formUrls['rekap_juri'] }}" target="_blank" rel="noopener" class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-300 bg-white px-4 font-bold text-slate-800 transition hover:bg-slate-50">
                                Salinan Nilai
                            </a>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        {{-- MODAL INPUT NILAI + TANDA TANGAN DIGITAL (MOBILE BOTTOM SHEET / DESKTOP MODAL) --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/60 p-0 backdrop-blur-xs sm:items-center sm:p-4" @keydown.escape.window="modalOpen = false">
            <template x-if="activeTeam">
                <div @click.outside="modalOpen = false" class="flex max-h-[92dvh] w-full max-w-2xl flex-col overflow-hidden rounded-t-[24px] bg-white shadow-2xl sm:rounded-[26px]">
                    <div
                        class="flex shrink-0 items-center justify-between gap-3 px-4 py-4 text-white sm:px-6"
                        :class="activeTeam.gender === 'putra' ? 'bg-gradient-to-r from-[#3B2114] to-[#4A2C1D]' : 'bg-gradient-to-r from-[#7F1D1D] to-[#B51F20]'"
                    >
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider" :class="activeTeam.gender === 'putra' ? 'bg-[#F59E0B] text-[#24130A]' : 'bg-white text-[#B51F20]'" x-text="activeTeam.gender === 'putra' ? 'REGU PUTRA' : 'REGU PUTRI'"></span>
                                <span class="text-xs font-bold text-white/90">Juri {{ $assignment->judge_index }}</span>
                            </div>
                            <h3 class="mt-1 truncate text-base font-extrabold text-white sm:text-lg" x-text="activeTeam.display_name || activeTeam.code"></h3>
                        </div>
                        <button type="button" @click="modalOpen = false" class="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-xl bg-white/15 text-white hover:bg-white/25" aria-label="Tutup modal">
                            <i data-lucide="x" class="h-5 w-5"></i>
                        </button>
                    </div>

                    <form
                        id="juriScoreForm"
                        method="POST"
                        :action="'/juri/nilai/' + activeTeam.team_id"
                        enctype="multipart/form-data"
                        class="flex min-h-0 flex-1 flex-col"
                    >
                        @csrf
                        <input type="hidden" name="competition_id" value="{{ $competition->id }}">
                        <input type="hidden" name="lomba" value="{{ $competition->code }}">
                        <input type="hidden" name="mode" x-model="submitMode">
                        <input type="hidden" name="signature_data" x-model="signatureData">

                        <div class="flex-1 space-y-4 overflow-y-auto px-4 py-4 text-xs sm:px-6 sm:py-5">
                            <div class="space-y-3">
                                @foreach ($criteriaPayload as $c)
                                    <div class="rounded-2xl border border-slate-200 bg-[#FAF8F5] p-3.5 sm:p-4">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <label class="text-sm font-bold text-slate-900">{{ $c['name'] }}</label>
                                            <span class="rounded-full bg-white px-2.5 py-0.5 text-[11px] font-bold text-[#92400E] ring-1 ring-amber-300">
                                                {{ (int) $c['min_score'] }}–{{ (int) $c['max_score'] }} · Bobot {{ (int) round($c['weight'] * 100) }}%
                                            </span>
                                        </div>
                                        <input
                                            type="number"
                                            step="0.1"
                                            min="{{ $c['min_score'] }}"
                                            max="{{ $c['max_score'] }}"
                                            name="scores[{{ $c['id'] }}]"
                                            data-score-input
                                            x-model="formScores[{{ $c['id'] }}]"
                                            @input="scheduleLocalDraftSave()"
                                            @keydown.enter.prevent="focusNextScoreInput($event)"
                                            :readonly="readOnlyMode"
                                            required
                                            placeholder="Masukkan nilai {{ (int) $c['min_score'] }} s.d. {{ (int) $c['max_score'] }}"
                                            class="mt-2 h-11 w-full rounded-xl border border-slate-300 bg-white px-4 text-base font-extrabold tabular-nums text-slate-900 focus:border-[#4A2C1D] focus:outline-none"
                                        >
                                    </div>
                                @endforeach
                            </div>

                            <div class="flex items-center justify-between rounded-2xl bg-[#4A2C1D] px-5 py-3.5 text-white">
                                <span class="text-xs font-bold text-amber-100 sm:text-sm">Estimasi Skor Terbobot</span>
                                <span class="text-2xl font-extrabold tabular-nums text-[#FCD34D]" x-text="computedWeightedTotal"></span>
                            </div>

                            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                <button type="button" @click="showPenalty = !showPenalty" class="flex w-full cursor-pointer items-center justify-between text-xs font-bold text-[#4A2C1D]">
                                    <span>Penalti Poin / Diskualifikasi &amp; Catatan</span>
                                    <i data-lucide="chevron-down" class="h-4 w-4 transition-transform" :class="showPenalty ? 'rotate-180' : ''"></i>
                                </button>

                                <div x-show="showPenalty" x-cloak class="mt-3 space-y-3 border-t border-slate-200 pt-3">
                                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                        <div>
                                            <label class="block font-bold text-slate-700">Pengurangan Poin (Penalti)</label>
                                            <input type="number" step="0.5" min="0" max="50" name="penalty_points" x-model="penaltyPoints" :readonly="readOnlyMode" class="mt-1 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3 text-base font-bold text-slate-900">
                                        </div>
                                        <label class="flex items-center gap-2 font-bold text-[#B51F20] sm:mt-5">
                                            <input type="checkbox" name="is_disqualified" value="1" x-model="isDisqualified" :disabled="readOnlyMode" class="h-4 w-4 rounded border-red-300 text-[#B51F20]">
                                            <span>Diskualifikasi Regu (DQ)</span>
                                        </label>
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-700">Alasan Penalti / DQ</label>
                                        <input type="text" name="penalty_reason" x-model="penaltyReason" :readonly="readOnlyMode" placeholder="mis. Terlambat hadir di pos > 10 menit" class="mt-1 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3 text-base font-medium text-slate-900 sm:text-sm">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-700">Catatan Evaluasi</label>
                                        <textarea name="notes" rows="2" x-model="notes" :readonly="readOnlyMode" placeholder="Catatan objektif untuk evaluasi..." class="mt-1 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] p-3 text-base font-medium text-slate-900 sm:text-sm"></textarea>
                                    </div>
                                </div>
                            </div>

                            <template x-if="readOnlyMode && activeTeam?.photo_url">
                                <div class="rounded-2xl border border-slate-200 bg-[#FAF8F5] p-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="font-bold text-[#4A2C1D]">Foto Lembar Fisik Terunggah</p>
                                        <a :href="activeTeam.photo_url" target="_blank" class="font-bold text-[#B45309] hover:underline">Buka Penuh</a>
                                    </div>
                                    <img :src="activeTeam.photo_url" alt="Foto Lembar Fisik" class="mt-2 max-h-56 w-full rounded-xl border border-slate-300 object-contain bg-white">
                                </div>
                            </template>

                            <template x-if="!readOnlyMode">
                                <div class="space-y-3">
                                    {{-- Upload / Foto Lembar Nilai Regu Opsional (Kamera HP & File Desktop) --}}
                                    <div class="rounded-2xl border border-slate-200 bg-[#FAF8F5] p-4">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <label class="font-bold text-[#4A2C1D]">Foto / Scan Lembar Nilai Regu (Opsional)</label>
                                            <button type="button" x-show="modalPhotoName" @click="clearModalPhoto()" class="cursor-pointer text-xs font-bold text-[#B51F20] hover:underline">Hapus</button>
                                        </div>
                                        <p class="mt-0.5 text-[11px] font-medium text-slate-600">Foto otomatis dikompres agar cepat terkirim di sinyal lemah.</p>

                                        <input type="file" x-ref="modalPhotoInput" name="form_photo" accept="image/*,.pdf" class="sr-only">

                                        <div class="mt-2.5 grid grid-cols-2 gap-2">
                                            <label class="inline-flex h-10 cursor-pointer items-center justify-center gap-1.5 rounded-xl bg-[#4A2C1D] px-3 text-xs font-bold text-white transition hover:bg-[#3B2114]">
                                                <i data-lucide="camera" class="h-4 w-4 shrink-0 text-[#FCD34D]"></i>
                                                <span>Ambil Foto Kamera</span>
                                                <input type="file" accept="image/*" capture="environment" class="sr-only" @change="handleModalPhotoSelect($event)">
                                            </label>
                                            <label class="inline-flex h-10 cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-slate-300 bg-white px-3 text-xs font-bold text-slate-800 transition hover:bg-slate-50">
                                                <i data-lucide="upload" class="h-4 w-4 shrink-0"></i>
                                                <span>Pilih File / Galeri</span>
                                                <input type="file" accept="image/*,.pdf" class="sr-only" @change="handleModalPhotoSelect($event)">
                                            </label>
                                        </div>

                                        <div x-show="modalPhotoName" x-cloak class="mt-3 flex items-center gap-3 rounded-xl border border-emerald-200 bg-white p-2.5">
                                            <img x-show="modalPhotoPreviewUrl" :src="modalPhotoPreviewUrl" alt="Pratinjau foto lembar nilai" class="h-14 w-14 shrink-0 rounded-lg border border-slate-200 object-cover">
                                            <div class="min-w-0 flex-1">
                                                <p class="truncate text-xs font-bold text-slate-900" x-text="modalPhotoName"></p>
                                                <p class="mt-0.5 text-[11px] font-bold text-[#15803D]" x-text="modalPhotoMeta"></p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="rounded-2xl border border-slate-200 bg-[#FAF8F5] p-4">
                                        <div class="flex items-center justify-between gap-2">
                                            <label class="font-bold text-[#4A2C1D]">Tanda Tangan Digital (Wajib untuk Finalisasi)</label>
                                            <button type="button" @click="clearSignature()" class="shrink-0 cursor-pointer text-xs font-bold text-[#B51F20] hover:underline">Bersihkan</button>
                                        </div>
                                        <canvas id="juriSignaturePad" width="520" height="140" class="mt-2 h-32 w-full touch-none rounded-xl border-2 border-dashed border-amber-500 bg-white sm:h-36"></canvas>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="flex shrink-0 flex-col-reverse gap-2.5 border-t border-slate-200 bg-[#FAF8F5] px-4 py-3.5 sm:flex-row sm:items-center sm:justify-end sm:px-6">
                            <button type="button" @click="modalOpen = false" class="h-11 w-full cursor-pointer rounded-xl border border-slate-300 bg-white px-5 text-xs font-bold text-slate-800 hover:bg-slate-50 sm:h-10 sm:w-auto">Batal</button>

                            <template x-if="!readOnlyMode">
                                <div class="grid grid-cols-2 gap-2 sm:flex sm:items-center">
                                    <button type="button" @click="submitScore('draft')" class="h-11 w-full cursor-pointer rounded-xl border border-[#4A2C1D] bg-white px-4 text-xs font-bold text-[#4A2C1D] hover:bg-amber-50 sm:h-10 sm:w-auto sm:px-5">
                                        Simpan Draft
                                    </button>
                                    <button
                                        type="button"
                                        @click="submitScore('submit')"
                                        class="inline-flex h-11 w-full cursor-pointer items-center justify-center gap-1.5 rounded-xl px-4 text-xs font-bold text-white shadow-sm transition sm:h-10 sm:w-auto sm:px-5"
                                        :class="activeTeam.gender === 'putra' ? 'bg-[#4A2C1D] hover:bg-[#3B2114]' : 'bg-[#B51F20] hover:bg-[#8F1718]'"
                                    >
                                        <i data-lucide="lock" class="h-4 w-4"></i>
                                        <span>Simpan Nilai</span>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </form>
                </div>
            </template>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function juriWorkspace() {
        const criteria = @json($criteriaPayload);
        const deadlineIso = @json($windowEndIso);
        const competitionId = @json($competition?->id);
        const competitionCode = @json($competition?->code);
        const syncedTeamId = @json($syncedTeamId);
        const statusFeedUrl = @json($statusFeedUrl);
        const storageKey = 'lt4_juri_offline_queue_{{ $competition?->code ?? "none" }}';

        const initialSim = {};
        for (const c of criteria) {
            initialSim[c.id] = Math.round(((Number(c.min_score) + Number(c.max_score)) / 2) * 10) / 10;
        }

        return {
            activeSection: 'nilai',
            activeTab: @json($initialTab),
            searchQuery: '',
            statusFilter: 'all',
            windowInfo: @json($windowInfoPayload),
            panelJudges: @json($panelJudgesPayload),
            teamsByGender: @json($teamsByGenderPayload),
            updatedAt: @json($updatedAt ?? ''),
            refreshing: false,
            uploadingPhotoTeamId: null,
            uploadingOfficialSheet: false,
            officialSheetStatus: '',
            sheetDragOver: false,
            modalPhotoName: '',
            modalPhotoMeta: '',
            modalPhotoPreviewUrl: '',
            isOnline: navigator.onLine,
            localDraftTimer: null,
            modalOpen: false,
            readOnlyMode: false,
            activeTeam: null,
            formScores: {},
            penaltyPoints: 0,
            penaltyReason: '',
            isDisqualified: false,
            notes: '',
            submitMode: 'draft',
            signatureData: '',
            showPenalty: false,
            countdownLabel: 'Memeriksa jadwal...',
            offlineCount: 0,
            syncingQueue: false,
            hasDrawnSignature: false,
            simValues: initialSim,

            init() {
                if (syncedTeamId) {
                    try {
                        const q = JSON.parse(localStorage.getItem(storageKey) || '{}');
                        if (q[syncedTeamId]) {
                            delete q[syncedTeamId];
                            localStorage.setItem(storageKey, JSON.stringify(q));
                        }
                    } catch (e) {}
                }

                this.refreshOfflineCount();
                this.updateCountdown();
                window.addEventListener('online', () => {
                    this.isOnline = true;
                    this.refreshOfflineCount();
                    if (!this.modalOpen && statusFeedUrl) this.refreshStatus();
                });
                window.addEventListener('offline', () => {
                    this.isOnline = false;
                });
                setInterval(() => this.updateCountdown(), 1000);
                if (statusFeedUrl) {
                    setInterval(() => {
                        if (!this.modalOpen && document.visibilityState === 'visible' && navigator.onLine) {
                            this.refreshStatus();
                        }
                    }, 20000);
                }
            },

            get putraSubmittedCount() {
                return (this.teamsByGender.putra || []).filter((r) => r.status === 'submitted' || r.status === 'overridden').length;
            },

            get putriSubmittedCount() {
                return (this.teamsByGender.putri || []).filter((r) => r.status === 'submitted' || r.status === 'overridden').length;
            },

            get filteredTeamRows() {
                const list = this.teamsByGender[this.activeTab] || [];
                const q = this.searchQuery.trim().toLowerCase();
                return list.filter((row) => {
                    const nameMatch = (row.display_name || '').toLowerCase().includes(q);
                    const codeMatch = (row.code || '').toLowerCase().includes(q);
                    if (q && !nameMatch && !codeMatch) return false;
                    if (this.statusFilter === 'submitted') return row.status === 'submitted' || row.status === 'overridden';
                    if (this.statusFilter !== 'all') return row.status === this.statusFilter;
                    return true;
                });
            },

            get simulatedTotal() {
                let weighted = 0;
                let weightSum = 0;
                for (const c of criteria) {
                    const val = parseFloat(this.simValues[c.id]);
                    if (!isNaN(val)) {
                        weighted += val * Number(c.weight);
                        weightSum += Number(c.weight);
                    }
                }
                if (weightSum === 0) return '0.00';
                return (weighted / weightSum).toFixed(2);
            },

            peerBadgeLabel(st) {
                if (st === 'submitted' || st === 'overridden') return 'Sudah Input';
                if (st === 'draft') return 'Draft';
                if (st === 'locked_late') return 'Telat';
                return 'Belum';
            },

            peerBadgeClass(st) {
                if (st === 'submitted' || st === 'overridden') return 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-300';
                if (st === 'draft') return 'bg-amber-50 text-[#92400E] ring-1 ring-amber-300';
                if (st === 'locked_late') return 'bg-red-50 text-red-700 ring-1 ring-red-300';
                return 'bg-slate-100 text-slate-600 ring-1 ring-slate-200';
            },

            myStatusLabel(st) {
                if (st === 'submitted' || st === 'overridden') return 'Sudah Final';
                if (st === 'draft') return 'Draft';
                if (st === 'locked_late') return 'Terkunci Telat';
                return 'Belum Dinilai';
            },

            myStatusBadgeClass(st) {
                if (st === 'submitted' || st === 'overridden') return 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-300';
                if (st === 'draft') return 'bg-amber-50 text-[#92400E] ring-1 ring-amber-300';
                if (st === 'locked_late') return 'bg-red-50 text-red-700 ring-1 ring-red-300';
                return 'bg-slate-100 text-slate-700 ring-1 ring-slate-200';
            },

            async handleOfficialSheetUpload(event) {
                const input = event.target;
                if (!input.files || !input.files.length) return;
                this.uploadingOfficialSheet = true;
                try {
                    if (window.lt4CompressFileInput) {
                        const info = await window.lt4CompressFileInput(input);
                        if (info) {
                            this.officialSheetStatus = info.compressed
                                ? ('Terkompres: ' + info.formatSize(info.originalSize) + ' → ' + info.formatSize(info.finalSize))
                                : ('Siap unggah (' + info.formatSize(info.finalSize) + ')');
                        }
                    }
                    if (!input.files || !input.files.length) {
                        this.uploadingOfficialSheet = false;
                        return;
                    }
                    document.getElementById('juriOfficialSheetForm')?.submit();
                } catch (e) {
                    this.uploadingOfficialSheet = false;
                }
            },

            pickOfficialSheetFile(event) {
                const file = event.target?.files?.[0];
                const target = this.$refs.officialSheetInput;
                if (!file || !target) return;
                const dt = new DataTransfer();
                dt.items.add(file);
                target.files = dt.files;
                event.target.value = '';
                this.handleOfficialSheetUpload({ target });
            },

            handleOfficialSheetDrop(event) {
                this.sheetDragOver = false;
                const file = event.dataTransfer?.files?.[0];
                const target = this.$refs.officialSheetInput;
                if (!file || !target) return;
                const dt = new DataTransfer();
                dt.items.add(file);
                target.files = dt.files;
                this.handleOfficialSheetUpload({ target });
            },

            async handleModalPhotoSelect(event) {
                const file = event.target?.files?.[0];
                const target = this.$refs.modalPhotoInput;
                if (!file || !target) return;

                const dt = new DataTransfer();
                dt.items.add(file);
                target.files = dt.files;
                event.target.value = '';

                if (this.modalPhotoPreviewUrl) {
                    URL.revokeObjectURL(this.modalPhotoPreviewUrl);
                    this.modalPhotoPreviewUrl = '';
                }

                let meta = null;
                if (window.lt4CompressFileInput) {
                    meta = await window.lt4CompressFileInput(target);
                }
                const finalFile = target.files?.[0];
                if (!finalFile) {
                    this.clearModalPhoto();
                    return;
                }

                this.modalPhotoName = finalFile.name;
                if (meta && meta.compressed) {
                    this.modalPhotoMeta = 'Terkompres: ' + meta.formatSize(meta.originalSize) + ' → ' + meta.formatSize(meta.finalSize);
                } else if (meta) {
                    this.modalPhotoMeta = 'Siap unggah (' + meta.formatSize(meta.finalSize) + ')';
                } else {
                    this.modalPhotoMeta = 'Siap unggah';
                }

                if (finalFile.type.startsWith('image/')) {
                    this.modalPhotoPreviewUrl = URL.createObjectURL(finalFile);
                }
            },

            clearModalPhoto() {
                if (this.modalPhotoPreviewUrl) {
                    URL.revokeObjectURL(this.modalPhotoPreviewUrl);
                    this.modalPhotoPreviewUrl = '';
                }
                this.modalPhotoName = '';
                this.modalPhotoMeta = '';
                if (this.$refs.modalPhotoInput) {
                    this.$refs.modalPhotoInput.value = '';
                }
            },

            focusNextScoreInput(event) {
                const inputs = Array.from(document.querySelectorAll('#juriScoreForm [data-score-input]'));
                const idx = inputs.indexOf(event.target);
                if (idx >= 0 && idx < inputs.length - 1) {
                    inputs[idx + 1].focus();
                    inputs[idx + 1].select?.();
                }
            },

            scheduleLocalDraftSave() {
                if (this.readOnlyMode || !this.activeTeam) return;
                clearTimeout(this.localDraftTimer);
                this.localDraftTimer = setTimeout(() => {
                    try {
                        const q = JSON.parse(localStorage.getItem(storageKey) || '{}');
                        q[this.activeTeam.team_id] = {
                            team_id: this.activeTeam.team_id,
                            team_code: this.activeTeam.code,
                            scores: { ...this.formScores },
                            penalty_points: this.penaltyPoints || 0,
                            penalty_reason: this.penaltyReason || '',
                            is_disqualified: !!this.isDisqualified,
                            notes: this.notes || '',
                            signature_data: this.signatureData || '',
                            mode: 'draft',
                            savedAt: Date.now(),
                        };
                        localStorage.setItem(storageKey, JSON.stringify(q));
                        this.refreshOfflineCount();
                    } catch (e) {}
                }, 450);
            },

            async uploadRowPhoto(row, event) {
                const input = event.target;
                const file = input.files?.[0];
                if (!file) return;

                this.uploadingPhotoTeamId = row.team_id;
                try {
                    if (window.lt4CompressFileInput && file.type.startsWith('image/')) {
                        await window.lt4CompressFileInput(input);
                    }
                    const finalFile = input.files?.[0] || file;
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
                    const fd = new FormData();
                    fd.append('_token', csrf);
                    fd.append('competition_id', competitionId || '');
                    fd.append('lomba', competitionCode || '');
                    fd.append('form_photo', finalFile);

                    const res = await fetch('/juri/nilai/' + row.team_id + '/foto', {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                        body: fd,
                    });
                    const data = await res.json();

                    if (res.ok && data.ok) {
                        row.has_photo = true;
                        row.photo_url = data.photo_url;
                        window.Lt4Toast?.fire({ icon: 'success', title: data.message || 'Foto berkas berhasil diunggah.' });
                        this.$nextTick(() => window.refreshLucide?.());
                    } else {
                        window.Lt4Swal?.fire({ icon: 'error', title: 'Gagal Mengunggah', text: data.message || 'Periksa format/ukuran berkas lalu coba lagi.' });
                    }
                } catch (e) {
                    window.Lt4Swal?.fire({ icon: 'error', title: 'Gagal Mengunggah', text: 'Koneksi bermasalah saat mengunggah foto.' });
                } finally {
                    this.uploadingPhotoTeamId = null;
                    input.value = '';
                }
            },

            async refreshStatus() {
                if (!statusFeedUrl || this.refreshing) return;
                this.refreshing = true;
                try {
                    const res = await fetch(statusFeedUrl, {
                        headers: { 'Accept': 'application/json' },
                        cache: 'no-store',
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    if (data.ok) {
                        this.panelJudges = data.panel_judges;
                        this.teamsByGender = data.teams_by_gender;
                        this.windowInfo = data.window_info;
                        this.updatedAt = data.updated_at;
                        this.updateCountdown();
                    }
                } catch (e) {} finally {
                    this.refreshing = false;
                }
            },

            refreshOfflineCount() {
                try {
                    const q = JSON.parse(localStorage.getItem(storageKey) || '{}');
                    this.offlineCount = Object.keys(q).length;
                } catch (e) {
                    this.offlineCount = 0;
                }
            },

            updateCountdown() {
                if (!this.windowInfo.can_input) {
                    this.countdownLabel = this.windowInfo.banner_title || this.windowInfo.badge_label;
                    return;
                }
                if (!deadlineIso) {
                    this.countdownLabel = 'Input Nilai Dibuka';
                    return;
                }
                const diff = new Date(deadlineIso).getTime() - Date.now();
                if (diff <= 0) {
                    this.countdownLabel = 'Batas Waktu Input Berakhir';
                    return;
                }
                const h = Math.floor(diff / 3600000);
                const m = Math.floor((diff % 3600000) / 60000);
                const s = Math.floor((diff % 60000) / 1000);
                this.countdownLabel = String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0') + ' tersisa';
            },

            get computedWeightedTotal() {
                let weighted = 0;
                let weightSum = 0;
                for (const c of criteria) {
                    const val = parseFloat(this.formScores[c.id]);
                    if (!isNaN(val)) {
                        weighted += val * c.weight;
                        weightSum += c.weight;
                    }
                }
                if (weightSum === 0) return '0.00';
                const gross = weighted / weightSum;
                const net = Math.max(0, gross - (parseFloat(this.penaltyPoints) || 0));
                return (this.isDisqualified ? 0 : net).toFixed(2);
            },

            openScoreModal(teamRow, isReadOnly) {
                clearTimeout(this.localDraftTimer);
                this.activeTeam = teamRow;
                this.readOnlyMode = isReadOnly;
                this.formScores = { ...teamRow.item_values };
                this.penaltyPoints = teamRow.penalty_points || 0;
                this.penaltyReason = teamRow.penalty_reason || '';
                this.isDisqualified = !!teamRow.is_disqualified;
                this.notes = teamRow.notes || '';
                this.showPenalty = this.penaltyPoints > 0 || this.isDisqualified;
                this.signatureData = '';
                this.hasDrawnSignature = false;
                this.clearModalPhoto();

                try {
                    const saved = JSON.parse(localStorage.getItem(storageKey) || '{}');
                    if (saved[teamRow.team_id] && !isReadOnly) {
                        const item = saved[teamRow.team_id];
                        Object.assign(this.formScores, item.scores || {});
                        this.penaltyPoints = item.penalty_points ?? this.penaltyPoints;
                        this.penaltyReason = item.penalty_reason ?? this.penaltyReason;
                        this.isDisqualified = !!item.is_disqualified;
                        this.notes = item.notes ?? this.notes;
                        this.showPenalty = this.penaltyPoints > 0 || this.isDisqualified;
                        window.Lt4Toast?.fire({ icon: 'info', title: 'Draft lokal pada perangkat dipulihkan.' });
                    }
                } catch (e) {}

                this.modalOpen = true;
                this.$nextTick(() => {
                    window.refreshLucide?.();
                    if (!isReadOnly) {
                        this.initSignatureCanvas();
                        const firstInput = document.querySelector('#juriScoreForm [data-score-input]');
                        if (firstInput) {
                            firstInput.focus();
                            firstInput.select?.();
                        }
                    }
                });
            },

            initSignatureCanvas() {
                const canvas = document.getElementById('juriSignaturePad');
                if (!canvas) return;
                const ctx = canvas.getContext('2d');
                ctx.lineWidth = 2.4;
                ctx.lineCap = 'round';
                ctx.strokeStyle = '#4A2C1D';
                let drawing = false;

                const getPos = (e) => {
                    const rect = canvas.getBoundingClientRect();
                    const clientX = e.touches ? e.touches[0].clientX : e.clientX;
                    const clientY = e.touches ? e.touches[0].clientY : e.clientY;
                    return {
                        x: (clientX - rect.left) * (canvas.width / rect.width),
                        y: (clientY - rect.top) * (canvas.height / rect.height),
                    };
                };

                const start = (e) => {
                    drawing = true;
                    const p = getPos(e);
                    ctx.beginPath();
                    ctx.moveTo(p.x, p.y);
                };
                const move = (e) => {
                    if (!drawing) return;
                    e.preventDefault();
                    this.hasDrawnSignature = true;
                    const p = getPos(e);
                    ctx.lineTo(p.x, p.y);
                    ctx.stroke();
                };
                const end = () => {
                    drawing = false;
                };

                canvas.onmousedown = start;
                canvas.onmousemove = move;
                window.onmouseup = end;
                canvas.ontouchstart = start;
                canvas.ontouchmove = move;
                canvas.ontouchend = end;
            },

            clearSignature() {
                const canvas = document.getElementById('juriSignaturePad');
                if (!canvas) return;
                canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
                this.hasDrawnSignature = false;
                this.signatureData = '';
            },

            submitScore(mode) {
                clearTimeout(this.localDraftTimer);
                for (const c of criteria) {
                    const v = parseFloat(this.formScores[c.id]);
                    if (isNaN(v) || v < c.min_score || v > c.max_score) {
                        window.Lt4Swal?.fire({
                            icon: 'warning',
                            title: 'Nilai di Luar Rentang',
                            text: c.name + ' wajib antara ' + c.min_score + ' hingga ' + c.max_score + '.',
                        });
                        return;
                    }
                }

                if (mode === 'submit') {
                    const canvas = document.getElementById('juriSignaturePad');
                    if (!this.hasDrawnSignature || !canvas) {
                        window.Lt4Swal?.fire({
                            icon: 'warning',
                            title: 'Tanda Tangan Diperlukan',
                            text: 'Silakan bubuhkan tanda tangan digital sebelum mengunci nilai final.',
                        });
                        return;
                    }
                    this.signatureData = canvas.toDataURL('image/png');
                }

                const snapshot = {
                    team_id: this.activeTeam.team_id,
                    team_code: this.activeTeam.code,
                    scores: { ...this.formScores },
                    penalty_points: this.penaltyPoints || 0,
                    penalty_reason: this.penaltyReason || '',
                    is_disqualified: !!this.isDisqualified,
                    notes: this.notes || '',
                    signature_data: this.signatureData || '',
                    mode: mode,
                    savedAt: Date.now(),
                };

                try {
                    const q = JSON.parse(localStorage.getItem(storageKey) || '{}');
                    q[this.activeTeam.team_id] = snapshot;
                    localStorage.setItem(storageKey, JSON.stringify(q));
                    this.refreshOfflineCount();
                } catch (e) {}

                if (!navigator.onLine) {
                    window.Lt4Toast?.fire({ icon: 'info', title: 'Koneksi terputus — nilai disimpan di antrean perangkat.' });
                    this.modalOpen = false;
                    return;
                }

                this.submitMode = mode;
                const form = document.getElementById('juriScoreForm');
                const teamName = this.activeTeam.display_name || this.activeTeam.code;
                this.$nextTick(() => {
                    window.lt4ConfirmSubmit(form, {
                        title: mode === 'submit' ? 'Kunci Nilai Final?' : 'Simpan Draft Nilai?',
                        text: mode === 'submit'
                            ? 'Apakah Anda yakin mengunci nilai ' + teamName + '? Nilai tidak dapat diubah setelah dikunci.'
                            : 'Draft nilai tersimpan dan dapat dilanjutkan selama waktu input masih terbuka.',
                        confirmText: mode === 'submit' ? 'Ya, Kunci Nilai' : 'Simpan Draft',
                    });
                });
            },

            async syncOfflineQueue() {
                if (!navigator.onLine || this.syncingQueue) return;
                this.syncingQueue = true;
                const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
                let synced = 0;
                let failed = 0;

                try {
                    const q = JSON.parse(localStorage.getItem(storageKey) || '{}');
                    for (const tid of Object.keys(q)) {
                        const entry = q[tid];
                        const fd = new FormData();
                        fd.append('_token', csrf);
                        fd.append('competition_id', competitionId || '');
                        fd.append('lomba', competitionCode || '');
                        fd.append('mode', entry.mode || 'draft');
                        fd.append('penalty_points', String(entry.penalty_points || 0));
                        fd.append('penalty_reason', entry.penalty_reason || '');
                        if (entry.is_disqualified) fd.append('is_disqualified', '1');
                        fd.append('notes', entry.notes || '');
                        if (entry.signature_data) fd.append('signature_data', entry.signature_data);
                        for (const [cid, val] of Object.entries(entry.scores || {})) {
                            fd.append('scores[' + cid + ']', String(val));
                        }

                        try {
                            const res = await fetch('/juri/nilai/' + tid, {
                                method: 'POST',
                                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                                body: fd,
                            });
                            if (res.ok) {
                                delete q[tid];
                                synced++;
                            } else {
                                failed++;
                            }
                        } catch (err) {
                            failed++;
                        }
                    }
                    localStorage.setItem(storageKey, JSON.stringify(q));
                    this.refreshOfflineCount();
                    if (synced > 0 && failed === 0) {
                        window.Lt4Swal?.fire({ icon: 'success', title: 'Sinkronisasi Selesai', text: synced + ' nilai terkirim ke server.' }).then(() => window.location.reload());
                    } else if (failed > 0) {
                        window.Lt4Swal?.fire({ icon: 'warning', title: 'Sebagian Belum Terkirim', text: synced + ' terkirim, ' + failed + ' gagal.' });
                    }
                } finally {
                    this.syncingQueue = false;
                }
            }
        };
    }
</script>
@endpush
