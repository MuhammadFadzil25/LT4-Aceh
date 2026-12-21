@extends('layouts.dashboard')

@section('title', 'Data Regu · Dewan Juri')
@section('page-heading', 'Data Regu')

@section('content')
@php
    $teamsPayload = $teamsByGender ?? ['putra' => [], 'putri' => []];
@endphp
<div x-data="juriDataRegu()" class="space-y-5 font-[Figtree]">

    {{-- HERO RINGKAS + SWITCHER PUTRA / PUTRI HARMONIS LT-IV --}}
    <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_45px_-26px_rgba(36,19,10,0.45)] sm:rounded-[24px]">
        <div class="h-1 w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

        <div class="px-4 py-5 sm:px-7 sm:py-6">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div class="min-w-0">
                    <h2 class="font-[Nunito] text-xl font-black tracking-tight text-white sm:text-[1.95rem]">Data Regu Peserta</h2>
                    <p class="mt-1 text-xs font-medium text-amber-100/90 sm:text-sm">
                        Daftar Regu Putra &amp; Putri beserta rincian anggota peserta LT-IV Aceh.
                    </p>
                </div>
                <div class="flex items-center justify-between rounded-2xl border border-white/20 bg-[#2B170D]/80 px-4 py-3 sm:block sm:px-5 sm:text-center">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-amber-100/90">Total Peserta</p>
                    <p class="text-xl font-extrabold tabular-nums text-[#FCD34D] sm:mt-0.5 sm:text-2xl">{{ $stats['total_participants'] }}</p>
                </div>
            </div>

            {{-- SWITCHER PUTRA / PUTRI LANGSUNG DI DALAM HERO --}}
            <div class="mt-4 border-t border-white/15 pt-4">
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
                            <p class="mt-0.5 text-[11px] font-semibold sm:text-xs" :class="activeTab === 'putra' ? 'text-[#24130A]/80' : 'text-amber-200/85'">{{ $stats['putra_teams'] }} regu</p>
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
                            <p class="mt-0.5 text-[11px] font-semibold sm:text-xs" :class="activeTab === 'putri' ? 'text-slate-600' : 'text-amber-200/85'">{{ $stats['putri_teams'] }} regu</p>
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

    {{-- DAFTAR REGU PUTRA & PUTRI --}}
    <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-white shadow-xs sm:rounded-[24px]">
        <div class="h-1 w-full transition-colors duration-200" :class="activeTab === 'putra' ? 'bg-[#D97706]' : 'bg-[#B51F20]'"></div>

        <div
            class="flex flex-col justify-between gap-3 border-b px-4 py-4 sm:flex-row sm:items-center sm:px-6"
            :class="activeTab === 'putra' ? 'border-[#E7DDD1] bg-[#FAF6F0]' : 'border-[#F3D8D8] bg-[#FDF5F5]'"
        >
            <h3
                class="text-base font-extrabold sm:text-lg"
                :class="activeTab === 'putra' ? 'text-[#4A2C1D]' : 'text-[#7F1D1D]'"
                x-text="activeTab === 'putra' ? 'Daftar Regu Putra' : 'Daftar Regu Putri'"
            ></h3>

            <div class="relative w-full sm:w-56">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-500"></i>
                <input
                    type="text"
                    x-model="search"
                    placeholder="Cari nama regu..."
                    class="h-10 w-full rounded-xl border border-slate-300 bg-white pl-8.5 pr-3 text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:border-[#4A2C1D] focus:outline-none sm:h-9 sm:text-xs"
                >
            </div>
        </div>

        {{-- TAMPILAN MOBILE / IPHONE --}}
        <div class="divide-y divide-slate-200/80 md:hidden">
            <template x-for="team in filteredTeams" :key="'mregu-'+team.id">
                <div class="space-y-3 bg-white p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex min-w-0 items-center gap-2.5">
                            <span class="h-6 w-1 shrink-0 rounded-full" :class="team.gender === 'putra' ? 'bg-[#D97706]' : 'bg-[#B51F20]'"></span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-extrabold text-slate-900" x-text="team.display_name || team.code"></p>
                                <p class="mt-0.5 text-[11px] font-medium text-slate-600">
                                    <span x-text="team.order_number ? ('No. #' + String(team.order_number).padStart(2, '0')) : 'Tanpa nomor urut'"></span>
                                    <span> · </span>
                                    <span x-text="team.inti_count + ' Inti, ' + team.cadangan_count + ' Cadangan'"></span>
                                </p>
                            </div>
                        </div>
                        <span
                            class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-bold"
                            :class="statusClass(team.registration_status)"
                            x-text="team.status_label"
                        ></span>
                    </div>

                    <button
                        type="button"
                        @click="openDetail(team)"
                        class="inline-flex h-10 w-full cursor-pointer items-center justify-center gap-1.5 rounded-xl px-4 text-xs font-bold text-white transition"
                        :class="team.gender === 'putra' ? 'bg-[#4A2C1D] hover:bg-[#3B2114]' : 'bg-[#B51F20] hover:bg-[#8F1718]'"
                    >
                        <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                        <span>Lihat Anggota</span>
                    </button>
                </div>
            </template>

            <div x-show="filteredTeams.length === 0" class="px-4 py-10 text-center text-sm font-semibold text-slate-500">
                Belum ada data regu yang sesuai pencarian.
            </div>
        </div>

        {{-- TAMPILAN TABLET / DESKTOP --}}
        <div class="hidden overflow-x-auto md:block">
            <table class="w-full text-left text-xs">
                <thead
                    class="border-b border-black/[0.08] text-xs font-bold uppercase tracking-wider"
                    :class="activeTab === 'putra' ? 'bg-[#FAF8F5] text-[#4A2C1D]' : 'bg-[#FDF7F7] text-[#7F1D1D]'"
                >
                    <tr>
                        <th class="px-6 py-3.5">Nama Regu</th>
                        <th class="px-4 py-3.5 text-center">Nomor Urut</th>
                        <th class="px-4 py-3.5 text-center">Anggota</th>
                        <th class="px-4 py-3.5 text-center">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80">
                    <template x-for="team in filteredTeams" :key="'regu-'+team.id">
                        <tr class="bg-white transition hover:bg-[#FAF8F5]/70">
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="h-7 w-1.5 shrink-0 rounded-full" :class="team.gender === 'putra' ? 'bg-[#D97706]' : 'bg-[#B51F20]'"></span>
                                    <span class="text-sm font-bold text-slate-900" x-text="team.display_name || team.code"></span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-center text-sm font-bold tabular-nums text-slate-700" x-text="team.order_number ? ('#' + String(team.order_number).padStart(2, '0')) : '—'"></td>
                            <td class="px-4 py-3.5 text-center text-xs font-semibold text-slate-700">
                                <span x-text="team.inti_count + ' Inti'"></span>
                                <span class="text-slate-400"> · </span>
                                <span x-text="team.cadangan_count + ' Cadangan'"></span>
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <span
                                    class="inline-flex items-center rounded-full px-3 py-1 text-[11px] font-bold"
                                    :class="statusClass(team.registration_status)"
                                    x-text="team.status_label"
                                ></span>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <button
                                    type="button"
                                    @click="openDetail(team)"
                                    class="inline-flex h-9 cursor-pointer items-center gap-1.5 rounded-xl px-4 text-xs font-bold text-white transition"
                                    :class="team.gender === 'putra' ? 'bg-[#4A2C1D] hover:bg-[#3B2114]' : 'bg-[#B51F20] hover:bg-[#8F1718]'"
                                >
                                    <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                    <span>Lihat Anggota</span>
                                </button>
                            </td>
                        </tr>
                    </template>

                    <tr x-show="filteredTeams.length === 0">
                        <td colspan="5" class="px-6 py-10 text-center text-sm font-semibold text-slate-500">
                            Belum ada data regu yang sesuai pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    {{-- MODAL DETAIL ANGGOTA REGU (RESPONSIF MOBILE SHEET / DESKTOP MODAL) --}}
    <div x-show="detailOpen" x-cloak class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/60 p-0 backdrop-blur-xs sm:items-center sm:p-4" @keydown.escape.window="detailOpen = false">
        <template x-if="selectedTeam">
            <div @click.outside="detailOpen = false" class="flex max-h-[90dvh] w-full max-w-xl flex-col overflow-hidden rounded-t-[24px] bg-white shadow-2xl sm:rounded-[26px]">
                <div
                    class="flex shrink-0 items-center justify-between gap-3 px-4 py-4 text-white sm:px-6"
                    :class="selectedTeam.gender === 'putra' ? 'bg-gradient-to-r from-[#3B2114] to-[#4A2C1D]' : 'bg-gradient-to-r from-[#7F1D1D] to-[#B51F20]'"
                >
                    <div class="min-w-0">
                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider" :class="selectedTeam.gender === 'putra' ? 'bg-[#F59E0B] text-[#24130A]' : 'bg-white text-[#B51F20]'" x-text="(selectedTeam.gender === 'putra' ? 'REGU PUTRA' : 'REGU PUTRI') + ' · ' + selectedTeam.total_participants + ' PESERTA'"></span>
                        <h3 class="mt-1 truncate text-base font-extrabold text-white sm:text-lg" x-text="selectedTeam.display_name || selectedTeam.code"></h3>
                    </div>
                    <button type="button" @click="detailOpen = false" class="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-xl bg-white/15 text-white hover:bg-white/25" aria-label="Tutup modal">
                        <i data-lucide="x" class="h-5 w-5"></i>
                    </button>
                </div>

                <div class="flex-1 divide-y divide-slate-200/80 overflow-y-auto px-4 py-2 sm:px-6">
                    <template x-for="p in selectedTeam.participants" :key="'mem-'+p.id">
                        <div class="flex items-center justify-between gap-3 py-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <span
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-xs font-extrabold"
                                    :class="p.is_pinru ? 'bg-[#F59E0B] text-[#24130A]' : (p.is_reserve ? 'bg-slate-200 text-slate-700' : 'bg-[#FAF3EA] text-[#4A2C1D]')"
                                    x-text="p.initials"
                                ></span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-slate-900" x-text="p.full_name"></p>
                                    <p class="truncate text-xs font-medium text-slate-600">
                                        <span x-text="p.slot_label"></span>
                                        <span> · SKU </span>
                                        <span x-text="p.sku_level"></span>
                                    </p>
                                </div>
                            </div>
                            <span
                                class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-bold sm:px-3 sm:text-[11px]"
                                :class="p.is_pinru ? 'bg-amber-100 text-[#92400E] ring-1 ring-amber-300' : (p.is_reserve ? 'bg-slate-100 text-slate-700 ring-1 ring-slate-200' : 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-300')"
                                x-text="p.is_pinru ? 'PINRU' : (p.is_reserve ? 'Cadangan' : 'Inti')"
                            ></span>
                        </div>
                    </template>

                    <div x-show="!selectedTeam.participants || selectedTeam.participants.length === 0" class="py-8 text-center text-sm text-slate-500">
                        Belum ada anggota peserta terdaftar pada regu ini.
                    </div>
                </div>

                <div class="flex shrink-0 justify-end border-t border-slate-200 bg-[#FAF8F5] px-4 py-3.5 sm:px-6">
                    <button type="button" @click="detailOpen = false" class="h-11 w-full cursor-pointer rounded-xl border border-slate-300 bg-white px-5 text-xs font-bold text-slate-800 hover:bg-slate-50 sm:h-10 sm:w-auto">
                        Tutup
                    </button>
                </div>
            </div>
        </template>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function juriDataRegu() {
        const teamsByGender = @json($teamsPayload);

        return {
            activeTab: 'putra',
            search: '',
            detailOpen: false,
            selectedTeam: null,

            get filteredTeams() {
                const list = teamsByGender[this.activeTab] || [];
                const q = this.search.trim().toLowerCase();
                if (!q) return list;
                return list.filter((t) => (t.display_name || '').toLowerCase().includes(q) || (t.code || '').toLowerCase().includes(q));
            },

            statusClass(st) {
                if (st === 'tahap_2_sah') return 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-300';
                if (st === 'tahap_1_sah') return 'bg-amber-50 text-[#92400E] ring-1 ring-amber-300';
                if (st === 'tahap_1_revisi') return 'bg-red-50 text-red-700 ring-1 ring-red-300';
                return 'bg-slate-100 text-slate-700 ring-1 ring-slate-200';
            },

            openDetail(team) {
                this.selectedTeam = team;
                this.detailOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            }
        };
    }
</script>
@endpush
