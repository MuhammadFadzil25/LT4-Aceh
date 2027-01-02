@extends('layouts.admin-it')

@section('title', 'Manajemen Nilai · Admin IT')
@section('page-heading', 'Manajemen Nilai')

@section('content')
<div x-data="adminNilaiManager()" x-init="init()" class="space-y-6">

    {{-- HERO MANAJEMEN NILAI --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_45px_-26px_rgba(36,19,10,0.4)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="px-5 py-5 sm:px-7 sm:py-6">
            <div class="flex flex-col justify-between gap-4 border-b border-white/10 pb-5 lg:flex-row lg:items-center">
                <div>
                    <h2 class="font-display text-2xl font-bold text-white sm:text-3xl">Manajemen Nilai</h2>
                    <p class="mt-1 text-xs font-medium text-amber-100/85">
                        Pantau penilaian on-the-spot Dewan Juri, kendalikan tayang Live Score setiap lomba, dan kelola koreksi skor.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex h-10 items-center gap-2 rounded-xl border border-emerald-400/25 bg-emerald-500/15 px-3.5 text-[11px] font-semibold text-emerald-200">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                        </span>
                        <span x-text="'Live Sync · ' + updatedAt"></span>
                    </span>
                    <button type="button" @click="refreshFeed(true)" class="inline-flex h-10 cursor-pointer items-center gap-1.5 rounded-xl border border-white/20 bg-white/10 px-3.5 text-xs font-semibold text-white transition hover:bg-white/20">
                        <i data-lucide="refresh-cw" class="h-3.5 w-3.5" :class="loadingFeed ? 'animate-spin' : ''"></i>
                        <span>Perbarui</span>
                    </button>
                    <a href="{{ route('live-score') }}" target="_blank" class="inline-flex h-10 items-center gap-1.5 rounded-xl bg-[#F59E0B] px-4 text-xs font-semibold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                        <i data-lucide="tv" class="h-3.5 w-3.5"></i>
                        <span>Buka Live Score</span>
                    </a>
                </div>
            </div>

            {{-- 3 TAB UTAMA (1 HALAMAN TERPADU) --}}
            <div class="mt-4 flex flex-wrap gap-2">
                <button
                    type="button"
                    @click="mainTab = 'pantau'"
                    class="inline-flex h-9 cursor-pointer items-center gap-2 rounded-xl px-4 text-xs font-semibold transition"
                    :class="mainTab === 'pantau' ? 'bg-[#F59E0B] text-[#24130A] shadow-xs' : 'border border-white/20 bg-white/10 text-amber-50 hover:bg-white/20'"
                >
                    <span>Pantau &amp; Tayang Live</span>
                    <span x-show="runningCompetitions.length > 0" class="rounded-full bg-[#24130A]/15 px-2 py-0.5 text-[10px] font-bold tabular-nums" x-text="runningCompetitions.length + ' aktif'"></span>
                </button>
                <button
                    type="button"
                    @click="mainTab = 'terkunci'"
                    class="inline-flex h-9 cursor-pointer items-center gap-2 rounded-xl px-4 text-xs font-semibold transition"
                    :class="mainTab === 'terkunci' ? 'bg-[#F59E0B] text-[#24130A] shadow-xs' : 'border border-white/20 bg-white/10 text-amber-50 hover:bg-white/20'"
                >
                    <span>Perpanjangan &amp; Terkunci</span>
                    @if ($lockedScores->count() + $lateCompetitions->count() > 0)
                        <span class="rounded-full bg-[#B51F20] px-2 py-0.5 text-[10px] font-bold tabular-nums text-white">{{ $lockedScores->count() + $lateCompetitions->count() }}</span>
                    @endif
                </button>
                <button
                    type="button"
                    @click="mainTab = 'audit'"
                    class="inline-flex h-9 cursor-pointer items-center gap-2 rounded-xl px-4 text-xs font-semibold transition"
                    :class="mainTab === 'audit' ? 'bg-[#F59E0B] text-[#24130A] shadow-xs' : 'border border-white/20 bg-white/10 text-amber-50 hover:bg-white/20'"
                >
                    <span>Riwayat Audit Nilai ({{ $revisions->count() }})</span>
                </button>
            </div>
        </div>
    </section>

    {{-- ==================== TAB 1: PANTAU & TAYANG LIVE ==================== --}}
    <div x-show="mainTab === 'pantau'" class="space-y-6">

        {{-- HIGHLIGHT: LOMBA SEDANG BERLANGSUNG SESUAI RUNDOWN WIB --}}
        <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#EFE6DC] bg-[#FAF8F5] px-6 py-4">
                <div class="flex items-center gap-2.5">
                    <span class="relative flex h-2.5 w-2.5">
                        <span x-show="runningCompetitions.length > 0" class="absolute inline-flex h-full w-full animate-ping rounded-full bg-sky-400 opacity-75"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full" :class="runningCompetitions.length > 0 ? 'bg-sky-500' : 'bg-slate-300'"></span>
                    </span>
                    <h3 class="font-display text-base font-bold text-[#2E1A0F]">Sedang Berlangsung (Rundown WIB)</h3>
                </div>
                <span class="text-xs font-medium text-slate-500" x-text="runningCompetitions.length > 0 ? runningCompetitions.length + ' mata lomba aktif saat ini' : 'Standby'"></span>
            </div>

            <div class="p-5 sm:p-6">
                <template x-if="runningCompetitions.length > 0">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                        <template x-for="rc in runningCompetitions" :key="'run-' + rc.id">
                            <div
                                class="flex flex-col justify-between rounded-2xl border p-4 transition"
                                :class="currentComp && currentComp.id === rc.id ? 'border-[#4A2C1D] bg-[#FAF6F0] ring-2 ring-[#4A2C1D]/15' : 'border-[#E7DDD3] bg-white hover:border-[#D97706]'"
                            >
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <span class="rounded-md bg-[#4A2C1D] px-2 py-0.5 text-[11px] font-semibold tabular-nums text-[#FCD34D]" x-text="rc.code"></span>
                                        <div class="flex flex-wrap justify-end gap-1.5">
                                            <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-semibold" :class="statusBadge(rc.effective_status)">
                                                <span x-show="rc.effective_status === 'berlangsung'" class="h-1.5 w-1.5 animate-pulse rounded-full bg-sky-500"></span>
                                                <span x-text="statusLabel(rc.effective_status)"></span>
                                            </span>
                                            <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold" :class="rc.is_embargoed ? 'bg-red-50 text-[#B51F20]' : 'bg-emerald-50 text-[#15803D]'" x-text="rc.is_embargoed ? 'Disembunyikan' : 'Tayang'"></span>
                                        </div>
                                    </div>
                                    <h4 class="mt-2.5 text-sm font-semibold text-[#1E293B]" x-text="rc.name"></h4>
                                    <p class="mt-1 text-[11px] text-slate-500" x-text="(rc.start_time && rc.end_time ? rc.start_time + '–' + rc.end_time + ' WIB' : 'Jadwal menyusul') + ' · ' + (rc.location_post || 'Lokasi menyusul')"></p>

                                    <div class="mt-3">
                                        <div class="flex items-center justify-between text-[11px]">
                                            <span class="font-medium text-slate-500">Progres Nilai Masuk</span>
                                            <span class="font-semibold tabular-nums text-[#4A2C1D]" x-text="rc.completed_cells + '/' + rc.total_cells_expected + ' (' + rc.completion_percent + '%)'"></span>
                                        </div>
                                        <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-[#EFE6DC]">
                                            <div class="h-full rounded-full transition-all" :class="rc.ready_to_publish ? 'bg-[#15803D]' : 'bg-[#D97706]'" :style="'width: ' + rc.completion_percent + '%'"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4 flex items-center gap-2 border-t border-[#EFE6DC] pt-3">
                                    <button type="button" @click="selectCompetition(rc.code)" class="inline-flex h-8 flex-1 cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-3 text-[11px] font-semibold text-white transition hover:bg-[#3B2114]">
                                        Pantau Tabel
                                    </button>
                                    <form :action="'/admin/lomba/' + rc.id + '/embargo'" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="redirect_to" value="nilai">
                                        <input type="hidden" name="lomba" :value="rc.code">
                                        <input type="hidden" name="gender" :value="gender">
                                        <button
                                            type="submit"
                                            class="inline-flex h-8 cursor-pointer items-center justify-center rounded-xl px-3 text-[11px] font-semibold transition"
                                            :class="rc.is_embargoed ? 'bg-[#15803D] text-white hover:bg-[#166534]' : 'border border-[#FECACA] bg-[#FEF2F2] text-[#B51F20] hover:bg-[#B51F20] hover:text-white'"
                                            x-text="rc.is_embargoed ? 'Tayangkan' : 'Sembunyikan'"
                                        ></button>
                                    </form>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>

                <template x-if="runningCompetitions.length === 0">
                    <p class="rounded-xl border border-dashed border-[#DFD2C5] bg-[#FAF8F5] px-5 py-4 text-xs font-medium text-slate-600">
                        Saat ini belum ada mata lomba yang sedang berlangsung sesuai rundown WIB. Pilih mata lomba di bawah untuk memantau atau mengatur penayangan.
                    </p>
                </template>
            </div>
        </section>

        {{-- BAR PEMILIH SEMUA MATA LOMBA --}}
        <section class="rounded-[24px] border border-[#E7DDD3] bg-white p-4 shadow-xs sm:p-5">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div class="inline-flex flex-wrap gap-1 rounded-xl border border-[#E7DDD3] bg-[#FAF8F5] p-1">
                    <button type="button" @click="filterDay('all')" class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition" :class="dayFilter === 'all' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600 hover:text-[#2E1A0F]'">Semua</button>
                    <button type="button" @click="filterDay('berlangsung')" class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition" :class="dayFilter === 'berlangsung' ? 'bg-sky-700 text-white' : 'text-slate-600 hover:text-[#2E1A0F]'">Berlangsung</button>
                    @for ($d = 1; $d <= 4; $d++)
                        <button type="button" @click="filterDay('{{ $d }}')" class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition" :class="dayFilter === '{{ $d }}' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600 hover:text-[#2E1A0F]'">Hari {{ $d }}</button>
                    @endfor
                </div>

                <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                    <input type="text" x-model="searchComp" placeholder="Cari lomba..." class="h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3 text-xs font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:w-44">
                    <select x-model="selectedCompCode" class="h-10 w-full rounded-xl border border-[#DFD2C5] bg-white px-3 text-xs font-semibold text-[#2E1A0F] focus:border-[#4A2C1D] focus:outline-none sm:w-72">
                        <template x-for="c in filteredCompetitions" :key="'opt-' + c.id">
                            <option :value="c.code" x-text="c.code + ' — ' + c.name + (c.is_embargoed ? ' (Disembunyikan)' : ' (Tayang)')"></option>
                        </template>
                    </select>
                </div>
            </div>
        </section>

        {{-- EMPTY STATE JIKA BELUM ADA LOMBA --}}
        <template x-if="!currentComp">
            <section class="rounded-[24px] border border-[#E7DDD3] bg-white p-10 text-center shadow-xs">
                <h3 class="font-display text-lg font-bold text-[#4A2C1D]">Belum Ada Mata Lomba</h3>
                <p class="mt-1 text-xs text-slate-500">Tambahkan mata lomba terlebih dahulu melalui menu Manajemen Lomba.</p>
            </section>
        </template>

        {{-- PANEL KENDALI LOMBA TERPILIH --}}
        <template x-if="currentComp">
            <section class="overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-white shadow-xs">
                <div class="h-1 w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

                <div class="flex flex-col justify-between gap-4 border-b border-[#EFE6DC] bg-gradient-to-r from-[#FAF6F0] via-white to-white p-5 sm:p-6 xl:flex-row xl:items-center">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-md bg-[#4A2C1D] px-2.5 py-0.5 text-xs font-semibold tabular-nums text-[#FCD34D]" x-text="currentComp.code"></span>
                            <h3 class="font-display text-xl font-bold text-[#2E1A0F]" x-text="currentComp.name"></h3>
                            <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-semibold" :class="statusBadge(currentComp.effective_status)">
                                <span x-show="currentComp.effective_status === 'berlangsung'" class="h-1.5 w-1.5 animate-pulse rounded-full bg-sky-500"></span>
                                <span x-text="statusLabel(currentComp.effective_status)"></span>
                            </span>
                        </div>

                        <p class="mt-1.5 text-xs font-medium text-slate-600" x-text="(currentComp.day_number && currentComp.start_time && currentComp.end_time ? 'Hari ' + currentComp.day_number + ' · ' + currentComp.start_time + '–' + currentComp.end_time + ' WIB' : (currentComp.day_number ? 'Hari ' + currentComp.day_number + ' · Jam menyusul' : 'Jadwal menyusul')) + ' · ' + (currentComp.location_post || 'Lokasi menyusul')"></p>

                        <div class="mt-2.5 flex flex-wrap items-center gap-2">
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-semibold ring-1"
                                :class="currentComp.ready_to_publish ? 'bg-emerald-50 text-[#15803D] ring-emerald-200' : 'bg-amber-50 text-[#92400E] ring-amber-200'"
                                x-text="currentComp.ready_to_publish ? 'Siap Tayang · 100% Juri Final' : 'Progres ' + currentComp.completed_cells + '/' + currentComp.total_cells_expected + ' Input Juri (' + currentComp.completion_percent + '%)'"
                            ></span>

                            <template x-if="currentComp.anomaly_count > 0">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-[11px] font-semibold text-[#B51F20] ring-1 ring-red-200">
                                    <i data-lucide="alert-triangle" class="h-3.5 w-3.5"></i>
                                    <span x-text="currentComp.anomaly_count + ' selisih ekstrem antar juri (≥ 15 poin)'"></span>
                                </span>
                            </template>
                        </div>
                    </div>

                    <div class="flex shrink-0 flex-wrap items-center gap-2">
                        {{-- Saklar Utama Tayang Live Score --}}
                        <form :action="'/admin/lomba/' + currentComp.id + '/embargo'" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="redirect_to" value="nilai">
                            <input type="hidden" name="lomba" :value="currentComp.code">
                            <input type="hidden" name="gender" :value="gender">
                            <button
                                type="submit"
                                class="inline-flex h-10 cursor-pointer items-center gap-2 rounded-xl px-5 text-xs font-semibold text-white shadow-sm transition"
                                :class="currentComp.is_embargoed ? 'bg-[#15803D] hover:bg-[#166534]' : 'bg-[#B51F20] hover:bg-[#8F1718]'"
                            >
                                <i data-lucide="eye" x-show="currentComp.is_embargoed" class="h-4 w-4"></i>
                                <i data-lucide="eye-off" x-show="!currentComp.is_embargoed" class="h-4 w-4"></i>
                                <span x-text="currentComp.is_embargoed ? 'Tayangkan di Live Score' : 'Sembunyikan dari Publik'"></span>
                            </button>
                        </form>

                        {{-- Popover Perpanjang Waktu --}}
                        <div class="relative" x-data="{ extendOpen: false }">
                            <button type="button" @click="extendOpen = !extendOpen" class="inline-flex h-10 cursor-pointer items-center gap-1.5 rounded-xl border border-[#DFD2C5] bg-white px-3.5 text-xs font-semibold text-[#4A2C1D] hover:bg-[#FAF8F5]">
                                <i data-lucide="clock" class="h-3.5 w-3.5"></i>
                                <span>Perpanjang</span>
                            </button>
                            <div x-show="extendOpen" x-cloak @click.outside="extendOpen = false" class="absolute right-0 z-20 mt-2 w-64 rounded-2xl border border-[#E7DDD3] bg-white p-4 shadow-xl">
                                <form method="POST" :action="'/admin/lomba/' + currentComp.id + '/perpanjang'" class="space-y-2.5 text-xs">
                                    @csrf
                                    <input type="hidden" name="lomba" :value="currentComp.code">
                                    <input type="hidden" name="gender" :value="gender">
                                    <p class="font-semibold text-[#4A2C1D]">Perpanjang Waktu Input</p>
                                    <select name="minutes" class="h-9 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3 font-medium">
                                        <option value="30">+30 Menit</option>
                                        <option value="45">+45 Menit</option>
                                        <option value="60">+60 Menit</option>
                                    </select>
                                    <input name="reason" placeholder="Catatan (opsional)" class="h-9 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3 font-medium">
                                    <button type="submit" class="h-9 w-full cursor-pointer rounded-xl bg-[#4A2C1D] font-semibold text-white hover:bg-[#3B2114]">Buka Jendela</button>
                                </form>
                            </div>
                        </div>

                        <a :href="'/cetak/lomba/' + currentComp.id + '/form-juri?skema=rekap'" target="_blank" class="inline-flex h-10 items-center rounded-xl border border-[#DFD2C5] bg-white px-3.5 text-xs font-semibold text-[#4A2C1D] hover:bg-[#FAF8F5]">Form Juri</a>
                        <a :href="'/cetak/lomba/' + currentComp.id + '/berita-acara'" target="_blank" class="inline-flex h-10 items-center rounded-xl border border-[#DFD2C5] bg-white px-3.5 text-xs font-semibold text-[#4A2C1D] hover:bg-[#FAF8F5]">Berita Acara</a>
                    </div>
                </div>

                {{-- KARTU STATUS ON-THE-SPOT DEWAN JURI (NAMA ASLI) --}}
                <div class="p-5 sm:p-6">
                    <p class="mb-3 text-xs font-semibold text-[#4A2C1D]">Status On-the-Spot Dewan Juri (<span x-text="currentComp.judges.length"></span>)</p>
                    <template x-if="currentComp.judges.length > 0">
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            <template x-for="j in currentComp.judges" :key="'ajcard-' + j.id">
                                <div class="rounded-2xl border border-[#EFE6DC] bg-[#FCFBF9] p-4 text-xs">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="rounded-full bg-[#4A2C1D] px-2.5 py-0.5 text-[10px] font-semibold text-[#FCD34D]" x-text="j.label"></span>
                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold" :class="judgeStats(j.index).badgeClass" x-text="judgeStats(j.index).statusText"></span>
                                    </div>
                                    <p class="mt-2 text-sm font-semibold text-[#1E293B]" x-text="j.name || j.label"></p>
                                    <div class="mt-2.5">
                                        <div class="flex items-center justify-between text-[11px] text-slate-500">
                                            <span>Regu Dinilai</span>
                                            <span class="font-semibold tabular-nums text-[#4A2C1D]" x-text="judgeStats(j.index).done + '/' + judgeStats(j.index).total + (judgeStats(j.index).draft > 0 ? ' (+' + judgeStats(j.index).draft + ' draft)' : '')"></span>
                                        </div>
                                        <div class="mt-1 h-1.5 w-full overflow-hidden rounded-full bg-[#EFE6DC]">
                                            <div class="h-full rounded-full bg-[#15803D] transition-all" :style="'width: ' + judgeStats(j.index).percent + '%'"></div>
                                        </div>
                                    </div>
                                    <p class="mt-2.5 flex items-center gap-1.5 text-[11px] font-medium" :class="j.has_official_sheet ? 'text-[#15803D]' : 'text-slate-500'">
                                        <span class="h-1.5 w-1.5 rounded-full" :class="j.has_official_sheet ? 'bg-[#15803D]' : 'bg-slate-300'"></span>
                                        <span x-text="j.has_official_sheet ? 'Berkas Asli Terunggah' : 'Belum Unggah Berkas Asli'"></span>
                                    </p>
                                </div>
                            </template>
                        </div>
                    </template>
                    <template x-if="currentComp.judges.length === 0">
                        <p class="rounded-xl border border-dashed border-[#DFD2C5] p-4 text-xs font-medium text-slate-500">Belum ada Dewan Juri ditugaskan pada mata lomba ini.</p>
                    </template>
                </div>

                {{-- SWITCHER REGU PUTRA / PUTRI + TABEL MATRIX NILAI --}}
                <div class="flex flex-col justify-between gap-3 border-y border-[#EFE6DC] px-5 py-4 sm:flex-row sm:items-center sm:px-6" :class="gender === 'putra' ? 'bg-[#FAF6F0]' : 'bg-[#FDF5F5]'">
                    <div class="grid grid-cols-2 gap-2 sm:inline-flex">
                        <button
                            type="button"
                            @click="gender = 'putra'"
                            class="cursor-pointer rounded-xl border-2 px-5 py-2 text-xs font-semibold transition"
                            :class="gender === 'putra' ? 'border-[#D97706] bg-[#F59E0B] text-[#24130A] shadow-xs' : 'border-[#DFD2C5] bg-white text-[#4A2C1D] hover:bg-[#FAF8F5]'"
                        >
                            Regu Putra (<span x-text="(currentComp.standings?.putra || []).length"></span>)
                        </button>
                        <button
                            type="button"
                            @click="gender = 'putri'"
                            class="cursor-pointer rounded-xl border-2 px-5 py-2 text-xs font-semibold transition"
                            :class="gender === 'putri' ? 'border-[#B51F20] bg-[#B51F20] text-white shadow-xs' : 'border-[#DFD2C5] bg-white text-[#4A2C1D] hover:bg-[#FAF8F5]'"
                        >
                            Regu Putri (<span x-text="(currentComp.standings?.putri || []).length"></span>)
                        </button>
                    </div>

                    <input type="text" x-model="searchTeam" placeholder="Cari Kwarcab / Regu..." class="h-9 w-full rounded-xl border border-[#DFD2C5] bg-white px-3 text-xs font-medium text-[#1E293B] focus:border-[#4A2C1D] focus:outline-none sm:w-56">
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-[#EFE6DC] bg-white text-[10px] font-semibold uppercase tracking-[0.12em] text-[#7A523B]">
                            <tr>
                                <th class="px-5 py-3">Rank</th>
                                <th class="px-4 py-3">Kontingen / Regu</th>
                                <template x-for="j in currentComp.judges" :key="'thj-' + j.id">
                                    <th class="px-4 py-3">
                                        <span class="block text-[#4A2C1D]" x-text="j.name || j.label"></span>
                                        <span class="text-[9px] font-medium text-slate-400" x-text="j.label"></span>
                                    </th>
                                </template>
                                <th class="px-4 py-3">Nilai Akhir</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-black/[0.05]">
                            <template x-for="row in filteredStandings" :key="'row-' + row.team_id">
                                <tr class="hover:bg-[#FAF8F5]/70">
                                    <td class="px-5 py-3.5 font-display text-sm font-bold tabular-nums text-[#4A2C1D]" x-text="row.is_disqualified ? 'DQ' : (row.rank ? '#' + row.rank : '—')"></td>
                                    <td class="px-4 py-3.5">
                                        <p class="text-sm font-semibold text-[#1E293B]" x-text="row.display_name"></p>
                                        <p class="mt-0.5 text-[11px] text-slate-500" x-text="row.team_code + (row.team_name ? ' · ' + row.team_name : '')"></p>
                                    </td>
                                    <template x-for="cell in row.judge_cells" :key="'cell-' + row.team_id + '-' + cell.judge_index">
                                        <td class="px-4 py-3.5">
                                            <button
                                                type="button"
                                                @click="openOverrideFromCell(currentComp, row, cell)"
                                                title="Klik untuk koreksi nilai juri ini"
                                                class="inline-flex cursor-pointer items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold tabular-nums transition hover:ring-2 hover:ring-[#4A2C1D]/25"
                                                :class="cell.status === 'submitted' || cell.status === 'overridden' ? 'bg-emerald-50 text-[#15803D]' : (cell.status === 'locked_late' ? 'bg-red-50 text-[#B51F20]' : (cell.status === 'draft' ? 'bg-amber-50 text-[#B45309]' : 'bg-slate-100 text-slate-500'))"
                                                x-text="cell.display"
                                            ></button>
                                        </td>
                                    </template>
                                    <td class="px-4 py-3.5">
                                        <p class="font-display text-sm font-bold tabular-nums text-[#4A2C1D]" x-text="row.public_final_score !== null ? Number(row.public_final_score).toFixed(2) : '—'"></p>
                                        <template x-if="row.has_anomaly">
                                            <span class="mt-0.5 inline-flex rounded-full bg-red-50 px-2 py-0.5 text-[10px] font-semibold text-[#B51F20]" x-text="'Selisih ' + Number(row.score_spread).toFixed(1)"></span>
                                        </template>
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <button type="button" @click="openDetailModal(row)" class="inline-flex h-8 cursor-pointer items-center rounded-full border border-[#DFD2C5] bg-white px-3.5 text-[11px] font-semibold text-[#4A2C1D] transition hover:bg-[#4A2C1D] hover:text-white">
                                            Detail
                                        </button>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="filteredStandings.length === 0" x-cloak>
                                <td :colspan="currentComp.judges.length + 4" class="px-6 py-8 text-center text-xs text-slate-400">
                                    Belum ada regu yang cocok dengan pencarian.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </template>
    </div>

    {{-- ==================== TAB 2: PERPANJANGAN & TERKUNCI ==================== --}}
    <div x-show="mainTab === 'terkunci'" x-cloak class="space-y-6">

        {{-- PERPANJANG JENDELA INPUT NILAI --}}
        <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
            <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
            <div class="border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4">
                <h3 class="font-display text-base font-bold text-[#4A2C1D]">Perpanjang Jendela Input Nilai Lomba ({{ $lateCompetitions->count() }})</h3>
                <p class="text-xs text-slate-500">Membuka kembali akses form penilaian bagi lomba dalam status Input Nilai atau Terkunci Telat.</p>
            </div>
            <div class="divide-y divide-black/[0.05]">
                @forelse ($lateCompetitions as $lc)
                    <div class="flex flex-col justify-between gap-3 px-6 py-4 text-xs sm:flex-row sm:items-center">
                        <div>
                            <p class="text-sm font-semibold text-[#1E293B]">{{ $lc->code }} · {{ $lc->name }}</p>
                            <p class="text-[11px] text-slate-500">Status: <strong>{{ strtoupper($lc->status) }}</strong> · Pos: {{ $lc->location_post ?: 'Menyusul' }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.lomba.extend', $lc) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Perpanjang Jendela Input?', text: 'Form juri telat pada {{ $lc->code }} akan dibuka kembali.' })" class="flex flex-wrap items-center gap-2">
                            @csrf
                            <input type="hidden" name="lomba" value="{{ $lc->code }}">
                            <input name="reason" placeholder="Catatan perpanjangan (opsional)..." class="h-9 w-48 rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3 text-xs font-medium text-[#1E293B]">
                            <select name="minutes" class="h-9 rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                                <option value="30">+30 Menit</option>
                                <option value="45">+45 Menit</option>
                                <option value="60">+60 Menit</option>
                            </select>
                            <button type="submit" class="inline-flex h-9 cursor-pointer items-center rounded-full bg-[#4A2C1D] px-4 font-semibold text-white hover:bg-[#3B2114]">Buka Jendela</button>
                        </form>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-xs text-slate-400">Tidak ada lomba dalam status eskalasi.</div>
                @endforelse
            </div>
        </section>

        {{-- ANTREAN FORM JURI TERKUNCI --}}
        <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
            <div class="border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4">
                <h3 class="font-display text-base font-bold text-[#4A2C1D]">Antrean Form Juri Terkunci ({{ $lockedScores->count() }})</h3>
                <p class="text-xs text-slate-500">Pilih salah satu form untuk mengisi atau mengoreksi nilai juri secara resmi atas nama Admin IT.</p>
            </div>
            <div class="divide-y divide-black/[0.05]">
                @forelse ($lockedScores as $ls)
                    @php
                        $payload = [
                            'competition_id' => $ls->competition_id,
                            'competition_code' => $ls->competition?->code,
                            'competition_label' => $ls->competition?->code . ' · ' . $ls->competition?->name,
                            'team_id' => $ls->team_id,
                            'team_code' => $ls->team?->code,
                            'judge_assignment_id' => $ls->judge_assignment_id,
                            'judge_label' => $ls->judgeAssignment?->initial_label . ' (' . $ls->judgeAssignment?->user?->name . ')',
                            'criteria' => $ls->competition?->rubricCriteria->map(fn ($r) => [
                                'id' => $r->id,
                                'name' => $r->name,
                                'min_score' => $r->min_score,
                                'max_score' => $r->max_score,
                                'value' => '',
                            ])->values()->all() ?? [],
                        ];
                    @endphp
                    <div class="flex flex-col justify-between gap-3 px-6 py-4 text-xs sm:flex-row sm:items-center">
                        <div>
                            <p class="text-sm font-semibold text-[#B51F20]">{{ $ls->competition?->code }} · Kode Regu {{ $ls->team?->code }} ({{ $ls->judgeAssignment?->initial_label }})</p>
                            <p class="text-[11px] text-slate-500">Juri: {{ $ls->judgeAssignment?->user?->name }} · {{ $ls->notes }}</p>
                        </div>
                        <button type="button" @click="openOverrideModal({{ Js::from($payload) }})" class="inline-flex h-9 cursor-pointer items-center rounded-full bg-[#B51F20] px-4 font-semibold text-white hover:bg-[#8F1718]">
                            Koreksi Nilai
                        </button>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-xs text-slate-400">Tidak ada penilaian terkunci.</div>
                @endforelse
            </div>
        </section>
    </div>

    {{-- ==================== TAB 3: RIWAYAT AUDIT NILAI ==================== --}}
    <section x-show="mainTab === 'audit'" x-cloak class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4">
            <h3 class="font-display text-base font-bold text-[#4A2C1D]">Riwayat Perubahan &amp; Audit Nilai ({{ $revisions->count() }})</h3>
            <p class="text-xs text-slate-500">Rekam jejak otomatis setiap submit dewan juri, perpanjangan jendela, dan koreksi nilai Admin IT.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-black/[0.06] bg-white text-[10px] font-semibold uppercase tracking-[0.12em] text-[#7A523B]">
                    <tr>
                        <th class="px-5 py-3">Waktu</th>
                        <th class="px-4 py-3">Lomba &amp; Regu</th>
                        <th class="px-4 py-3">Aksi &amp; Pelaku</th>
                        <th class="px-4 py-3">Skor Lama &rarr; Baru</th>
                        <th class="px-4 py-3">Alasan</th>
                        <th class="px-5 py-3 text-right">Bukti</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/[0.05]">
                    @forelse ($revisions as $rev)
                        @php
                            $actionMap = [
                                'submit_juri' => ['label' => 'Submit Juri', 'cls' => 'bg-emerald-50 text-emerald-700'],
                                'override' => ['label' => 'Koreksi Admin IT', 'cls' => 'bg-red-50 text-red-700'],
                                'extend_unlock' => ['label' => 'Perpanjang Jendela', 'cls' => 'bg-amber-50 text-amber-800'],
                            ];
                            $act = $actionMap[$rev->action_type] ?? ['label' => strtoupper((string) $rev->action_type), 'cls' => 'bg-slate-100 text-slate-700'];
                        @endphp
                        <tr class="hover:bg-[#FAF8F5]/60">
                            <td class="whitespace-nowrap px-5 py-3 font-medium tabular-nums text-slate-600">{{ $rev->created_at?->timezone('Asia/Jakarta')->format('d/m H:i') }} WIB</td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-[#1E293B]">{{ $rev->competition?->code ?? '-' }} &middot; {{ $rev->team?->code ?? 'Semua Regu' }}</p>
                                @if ($rev->judgeAssignment)
                                    <p class="text-[11px] text-slate-500">{{ $rev->judgeAssignment->initial_label }} ({{ $rev->judgeAssignment->user?->name ?? '-' }})</p>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $act['cls'] }}">{{ $act['label'] }}</span>
                                <p class="mt-0.5 text-[11px] font-medium text-slate-600">{{ $rev->changedBy?->name ?? 'Sistem' }}</p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 font-semibold tabular-nums text-[#4A2C1D]">
                                {{ $rev->old_total !== null ? number_format((float) $rev->old_total, 2) : '—' }}
                                &rarr;
                                {{ $rev->new_total !== null ? number_format((float) $rev->new_total, 2) : '—' }}
                            </td>
                            <td class="max-w-xs px-4 py-3 text-[11px] text-slate-600">{{ $rev->reason ?: '—' }}</td>
                            <td class="px-5 py-3 text-right">
                                @if ($rev->evidence_path)
                                    <a href="{{ route('dokumen.bukti.revisi', $rev) }}" target="_blank" class="inline-flex rounded-full border border-black/15 bg-white px-3 py-1 text-[11px] font-semibold text-[#4A2C1D] hover:bg-[#FAF7F4]">Lihat Bukti</a>
                                @else
                                    <span class="text-[11px] text-slate-400">&mdash;</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-xs text-slate-400">Belum ada riwayat perubahan nilai yang tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- MODAL DETAIL PENILAIAN PER REGU (INDIKATOR, FOTO FISIK, TTD & KOREKSI) --}}
    <div x-show="detailModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="detailModalOpen = false">
        <template x-if="activeRow && currentComp">
            <div @click.outside="detailModalOpen = false" class="flex max-h-[90vh] w-full max-w-3xl flex-col overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
                <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                    <div>
                        <p class="text-[11px] font-semibold text-[#FCD34D]" x-text="currentComp.code + ' · ' + activeRow.team_code"></p>
                        <h3 class="font-display text-base font-bold" x-text="'Rincian Nilai — ' + activeRow.display_name"></h3>
                    </div>
                    <button type="button" @click="detailModalOpen = false" class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <div class="flex-1 space-y-4 overflow-y-auto p-6 text-xs">
                    <template x-for="cell in activeRow.judge_cells" :key="'det-' + cell.judge_index">
                        <div class="rounded-2xl border border-[#EFE6DC] bg-[#FCFBF9] p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#EFE6DC] pb-3">
                                <div>
                                    <p class="text-sm font-semibold text-[#1E293B]" x-text="cell.name || cell.label"></p>
                                    <p class="text-[11px] text-slate-500" x-text="cell.label + (cell.submitted_at ? ' · Dikirim ' + cell.submitted_at : '')"></p>
                                </div>
                                <div class="flex items-center gap-2.5">
                                    <div class="text-right">
                                        <span class="font-display text-base font-bold tabular-nums text-[#4A2C1D]" x-text="cell.display"></span>
                                        <template x-if="cell.penalty_points > 0">
                                            <p class="text-[10px] font-semibold text-[#B51F20]" x-text="'Penalti -' + cell.penalty_points + (cell.penalty_reason ? ' (' + cell.penalty_reason + ')' : '')"></p>
                                        </template>
                                    </div>
                                    <button type="button" @click="openOverrideFromCell(currentComp, activeRow, cell)" class="inline-flex h-8 cursor-pointer items-center rounded-full border border-[#FECACA] bg-[#FEF2F2] px-3 text-[11px] font-semibold text-[#B51F20] transition hover:bg-[#B51F20] hover:text-white">
                                        Koreksi
                                    </button>
                                </div>
                            </div>

                            <template x-if="cell.items && cell.items.length > 0">
                                <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
                                    <template x-for="it in cell.items" :key="'dit-' + cell.judge_index + '-' + it.criterion_name">
                                        <div class="flex items-center justify-between rounded-xl border border-[#EFE6DC] bg-white px-3 py-2">
                                            <span class="font-medium text-slate-700" x-text="it.criterion_name"></span>
                                            <span class="font-semibold tabular-nums text-[#4A2C1D]" x-text="it.raw_value"></span>
                                        </div>
                                    </template>
                                </div>
                            </template>

                            <template x-if="cell.notes">
                                <p class="mt-3 rounded-xl bg-white p-2.5 text-[11px] font-medium text-slate-600 ring-1 ring-black/[0.06]" x-text="'Catatan: ' + cell.notes"></p>
                            </template>

                            <div class="mt-3 flex flex-wrap items-center gap-3">
                                <template x-if="cell.photo_url">
                                    <a :href="cell.photo_url" target="_blank" class="inline-flex h-8 items-center rounded-full border border-[#DFD2C5] bg-white px-3.5 text-[11px] font-semibold text-[#4A2C1D] hover:bg-[#FAF7F4]">
                                        Lihat Foto Lembar Fisik
                                    </a>
                                </template>
                                <template x-if="cell.signature_data">
                                    <div class="flex items-center gap-2 rounded-xl border border-[#EFE6DC] bg-white px-3 py-1">
                                        <span class="text-[10px] font-semibold text-slate-500">TTD Juri:</span>
                                        <img :src="cell.signature_data" alt="TTD" class="h-8 object-contain">
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </template>
    </div>

    {{-- MODAL KOREKSI / OVERRIDE NILAI --}}
    <div x-show="overrideModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="overrideModalOpen = false">
        <template x-if="overrideData">
            <div @click.outside="overrideModalOpen = false" class="flex max-h-[90vh] w-full max-w-lg flex-col overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
                <div class="flex shrink-0 items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                    <div>
                        <p class="text-[11px] font-semibold text-[#FCD34D]" x-text="overrideData.competition_label"></p>
                        <h3 class="font-display text-base font-bold" x-text="'Koreksi Nilai · ' + overrideData.team_code + ' (' + overrideData.judge_label + ')'"></h3>
                    </div>
                    <button type="button" @click="overrideModalOpen = false" class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20"><i data-lucide="x" class="h-4 w-4"></i></button>
                </div>
                <form method="POST" action="{{ route('admin.nilai.override') }}" enctype="multipart/form-data" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Koreksi Nilai?', text: 'Perubahan dicatat atas nama Admin IT dan direkam ke riwayat audit.' })" class="flex-1 space-y-3.5 overflow-y-auto p-6 text-xs">
                    @csrf
                    <input type="hidden" name="competition_id" :value="overrideData.competition_id">
                    <input type="hidden" name="team_id" :value="overrideData.team_id">
                    <input type="hidden" name="judge_assignment_id" :value="overrideData.judge_assignment_id">
                    <input type="hidden" name="lomba" :value="overrideData.competition_code || (currentComp?.code || '')">
                    <input type="hidden" name="gender" :value="gender">

                    <template x-for="c in overrideData.criteria" :key="'ovc-' + c.id">
                        <div>
                            <label class="block font-semibold text-slate-700" x-text="c.name + ' (' + c.min_score + '–' + c.max_score + ')'"></label>
                            <input type="number" step="0.1" :min="c.min_score" :max="c.max_score" :name="'scores[' + c.id + ']'" :value="c.value" required class="mt-1 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3 font-semibold tabular-nums text-[#4A2C1D]">
                        </div>
                    </template>
                    <div>
                        <label class="block font-semibold text-slate-700">Alasan Koreksi</label>
                        <input name="reason" required minlength="5" placeholder="mis. Penyesuaian sesuai berita acara juri di lapangan..." class="mt-1 h-10 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3 font-medium text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700">Lampiran Bukti (Opsional, PDF/JPG/PNG maks 5MB)</label>
                        <input type="file" name="evidence" accept=".pdf,image/jpeg,image/png" class="mt-1 block w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-3 py-2 text-xs font-medium text-slate-700">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="overrideModalOpen = false" class="cursor-pointer rounded-full border border-[#DFD2C5] bg-white px-4 py-2 font-semibold text-slate-600">Batal</button>
                        <button type="submit" class="cursor-pointer rounded-full bg-[#4A2C1D] px-5 py-2 font-semibold text-white hover:bg-[#3B2114]">Simpan Koreksi</button>
                    </div>
                </form>
            </div>
        </template>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function adminNilaiManager() {
        const initialCompetitions = @json($liveCompetitions ?? []);
        const requestedCode = @json($selectedCompCode ?? null);
        const firstRunning = initialCompetitions.find((c) => !!c.is_running_now);
        const defaultCode = requestedCode || firstRunning?.code || initialCompetitions[0]?.code || '';

        return {
            mainTab: 'pantau',
            competitions: initialCompetitions,
            dayFilter: firstRunning && !requestedCode ? 'berlangsung' : 'all',
            searchComp: '',
            selectedCompCode: defaultCode,
            gender: @json($initialGender ?? 'putra'),
            searchTeam: '',

            detailModalOpen: false,
            activeRow: null,
            overrideModalOpen: false,
            overrideData: null,

            scoreVersion: @json($scoreVersion ?? ''),
            updatedAt: @json($updatedAt ?? now('Asia/Jakarta')->format('H:i:s').' WIB'),
            loadingFeed: false,
            pollTimer: null,

            init() {
                this.$nextTick(() => window.refreshLucide?.());
                this.pollTimer = setInterval(() => {
                    if (document.visibilityState !== 'visible' || !navigator.onLine) return;
                    this.refreshFeed(false);
                }, 10000);
            },

            async refreshFeed(manual = false) {
                if (this.loadingFeed) return;
                this.loadingFeed = true;
                try {
                    const url = '{{ route("admin.nilai.feed") }}' + (this.scoreVersion ? ('?since=' + encodeURIComponent(this.scoreVersion)) : '');
                    const res = await fetch(url, {
                        cache: 'no-store',
                        headers: { 'Accept': 'application/json', 'Cache-Control': 'no-cache' }
                    });
                    if (res.ok) {
                        const data = await res.json();
                        if (data.changed !== false && Array.isArray(data.competitions)) {
                            this.competitions = data.competitions;
                            if (this.detailModalOpen && this.activeRow && this.currentComp) {
                                const updatedRow = (this.currentComp.standings?.[this.gender] || []).find((r) => r.team_id === this.activeRow.team_id);
                                if (updatedRow) this.activeRow = updatedRow;
                            }
                        }
                        this.scoreVersion = data.version || this.scoreVersion;
                        this.updatedAt = data.updated_at || this.updatedAt;
                        if (manual) {
                            window.Lt4Toast?.fire({ icon: 'success', title: 'Data penilaian terbaru dimuat!' });
                        }
                    }
                } catch (e) {
                } finally {
                    this.loadingFeed = false;
                }
            },

            get runningCompetitions() {
                return this.competitions.filter((c) => !!c.is_running_now);
            },

            get filteredCompetitions() {
                const q = this.searchComp.trim().toLowerCase();
                return this.competitions.filter((c) => {
                    if (this.dayFilter === 'berlangsung' && !c.is_running_now) return false;
                    if (!['all', 'berlangsung'].includes(this.dayFilter) && Number(c.day_number) !== Number(this.dayFilter)) return false;
                    if (!q) return true;
                    return (c.code || '').toLowerCase().includes(q)
                        || (c.name || '').toLowerCase().includes(q)
                        || (c.location_post || '').toLowerCase().includes(q);
                });
            },

            get currentComp() {
                return this.competitions.find((c) => c.code === this.selectedCompCode)
                    || this.filteredCompetitions[0]
                    || this.competitions[0]
                    || null;
            },

            get filteredStandings() {
                const list = this.currentComp?.standings?.[this.gender] || [];
                const q = this.searchTeam.trim().toLowerCase();
                if (!q) return list;
                return list.filter((r) => (r.display_name || '').toLowerCase().includes(q) || (r.team_code || '').toLowerCase().includes(q));
            },

            filterDay(val) {
                this.dayFilter = val;
                const first = this.filteredCompetitions[0];
                if (first) this.selectedCompCode = first.code;
            },

            selectCompetition(code) {
                this.selectedCompCode = code;
                this.mainTab = 'pantau';
            },

            judgeStats(judgeIndex) {
                const rows = [...(this.currentComp?.standings?.putra || []), ...(this.currentComp?.standings?.putri || [])];
                const total = rows.length;
                let done = 0;
                let draft = 0;
                let locked = 0;

                for (const r of rows) {
                    const cell = (r.judge_cells || []).find((x) => Number(x.judge_index) === Number(judgeIndex));
                    if (!cell) continue;
                    if (cell.status === 'submitted' || cell.status === 'overridden') done++;
                    else if (cell.status === 'draft') draft++;
                    else if (cell.status === 'locked_late') locked++;
                }

                const percent = total > 0 ? Math.min(100, Math.round((done / total) * 100)) : 0;

                if (total > 0 && done === total) {
                    return { done, draft, locked, total, percent, statusText: 'Selesai', badgeClass: 'bg-emerald-50 text-[#15803D]' };
                }
                if (locked > 0) {
                    return { done, draft, locked, total, percent, statusText: locked + ' Terkunci', badgeClass: 'bg-red-50 text-[#B51F20]' };
                }
                if (done > 0 || draft > 0) {
                    return { done, draft, locked, total, percent, statusText: 'Sedang Mengisi', badgeClass: 'bg-amber-50 text-[#B45309]' };
                }
                return { done, draft, locked, total, percent, statusText: 'Belum Input', badgeClass: 'bg-slate-100 text-slate-600' };
            },

            statusLabel(status) {
                return { selesai: 'Selesai', input_nilai: 'Menunggu Nilai', eskalasi_telat: 'Terkunci', berlangsung: 'Berlangsung', terjadwal: 'Terjadwal' }[status] || status;
            },

            statusBadge(status) {
                return {
                    selesai: 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200',
                    input_nilai: 'bg-amber-50 text-[#B45309] ring-1 ring-amber-200',
                    eskalasi_telat: 'bg-red-50 text-[#B51F20] ring-1 ring-red-200',
                    berlangsung: 'bg-sky-50 text-sky-700 ring-1 ring-sky-200',
                    terjadwal: 'bg-slate-100 text-slate-600'
                }[status] || 'bg-slate-100 text-slate-600';
            },

            openDetailModal(row) {
                this.activeRow = row;
                this.detailModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            openOverrideModal(payload) {
                this.overrideData = payload;
                this.overrideModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            openOverrideFromCell(comp, row, cell) {
                if (!comp || !row || !cell || !cell.judge_assignment_id) return;
                const existingMap = {};
                for (const it of (cell.items || [])) {
                    existingMap[it.criterion_name] = it.raw_value;
                }
                this.detailModalOpen = false;
                this.overrideData = {
                    competition_id: comp.id,
                    competition_code: comp.code,
                    competition_label: comp.code + ' · ' + comp.name,
                    team_id: row.team_id,
                    team_code: row.team_code,
                    judge_assignment_id: cell.judge_assignment_id,
                    judge_label: cell.label + (cell.name ? ' (' + cell.name + ')' : ''),
                    criteria: (comp.criteria || []).map((cr) => ({
                        id: cr.id,
                        name: cr.name,
                        min_score: cr.min_score,
                        max_score: cr.max_score,
                        value: existingMap[cr.name] !== undefined ? existingMap[cr.name] : '',
                    })),
                };
                this.overrideModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            }
        };
    }
</script>
@endpush
