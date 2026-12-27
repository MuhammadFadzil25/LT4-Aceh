@extends('layouts.dashboard')

@section('title', 'Manajemen Dewan Juri · Kwarda')
@section('page-heading', 'Manajemen Dewan Juri')

@section('content')
@php
    $canManageJudges = auth()->user()?->hasKwardaPermission('kelola_juri') ?? false;
@endphp
<div x-data="kwardaJuriManager()" class="space-y-6">

    {{-- SESSION PERTAMA: BANNER & 4 STATISTIK JURI --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_42px_-26px_rgba(36,19,10,0.35)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="px-5 py-4 sm:px-6 sm:py-5">
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
            <div>
                <h2 class="font-display text-2xl font-bold text-white sm:text-[1.75rem]">Manajemen Dewan Juri</h2>
                <p class="mt-0.5 text-xs font-normal text-amber-100/80">
                    Pembuatan akun dilakukan Admin IT. Atur penugasan dewan juri pada setiap cabang lomba di bawah ini.
                </p>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-2.5 border-t border-white/10 pt-3.5 lg:grid-cols-4">
            <div class="rounded-2xl border border-white/15 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-md">
                <p class="text-[11px] font-medium text-amber-100/80">Total Akun Juri</p>
                <p class="mt-0.5 font-display text-2xl font-bold leading-tight tabular-nums text-white">{{ $stats['total_judges'] }}</p>
            </div>
            <div class="rounded-2xl border border-white/15 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-md">
                <p class="text-[11px] font-medium text-emerald-200">Juri Aktif</p>
                <p class="mt-0.5 font-display text-2xl font-bold leading-tight tabular-nums text-white">{{ $stats['active_judges'] }}</p>
            </div>
            <div class="rounded-2xl border border-white/15 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-md">
                <p class="text-[11px] font-medium text-amber-100/80">Sudah Ditugaskan</p>
                <p class="mt-0.5 font-display text-2xl font-bold leading-tight tabular-nums text-[#FCD34D]">{{ $stats['assigned_judges'] }}</p>
            </div>
            <div class="rounded-2xl border border-white/15 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-md">
                <p class="text-[11px] font-medium text-emerald-200">Tersedia / Standby</p>
                <p class="mt-0.5 font-display text-2xl font-bold leading-tight tabular-nums text-white">{{ $stats['standby_judges'] }}</p>
            </div>
        </div>
        </div>
    </section>

    {{-- TAB SWITCHER: AKUN JURI vs PENUGASAN PER LOMBA --}}
    <div class="flex justify-center">
        <div class="inline-flex rounded-2xl border border-black/[0.08] bg-white p-1.5 shadow-xs">
            <button
                type="button"
                @click="activeTab = 'accounts'"
                class="rounded-xl px-5 py-2 text-xs font-bold transition"
                :class="activeTab === 'accounts' ? 'bg-[#4A2C1D] text-white shadow-xs' : 'text-slate-600 hover:bg-[#FAF8F5] hover:text-[#4A2C1D]'"
            >
                Daftar Akun Dewan Juri ({{ count($judgeUsers) }})
            </button>
            <button
                type="button"
                @click="activeTab = 'assignments'"
                class="rounded-xl px-5 py-2 text-xs font-bold transition"
                :class="activeTab === 'assignments' ? 'bg-[#4A2C1D] text-white shadow-xs' : 'text-slate-600 hover:bg-[#FAF8F5] hover:text-[#4A2C1D]'"
            >
                Penugasan per Cabang Lomba ({{ count($competitions) }})
            </button>
        </div>
    </div>

    {{-- TAB 1: DAFTAR AKUN DEWAN JURI (DETAIL SAJA) --}}
    <section x-show="activeTab === 'accounts'" class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.16)]">
        <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>

        <div class="flex flex-col justify-between gap-3 border-b border-black/[0.06] bg-[#FAF8F5] px-5 py-4 sm:flex-row sm:items-center sm:px-6">
            <div class="inline-flex flex-wrap gap-1 self-start rounded-xl border border-black/10 bg-white p-1 sm:self-auto">
                <button type="button" @click="judgeFilter = 'semua'" class="rounded-lg px-3 py-1 text-[11px] font-bold transition" :class="judgeFilter === 'semua' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Semua</button>
                <button type="button" @click="judgeFilter = 'assigned'" class="rounded-lg px-3 py-1 text-[11px] font-bold transition" :class="judgeFilter === 'assigned' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Bertugas</button>
                <button type="button" @click="judgeFilter = 'standby'" class="rounded-lg px-3 py-1 text-[11px] font-bold transition" :class="judgeFilter === 'standby' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Tersedia</button>
            </div>

            <div class="relative w-full sm:w-64">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400"></i>
                <input
                    type="text"
                    x-model="judgeSearch"
                    placeholder="Cari nama juri atau kode lomba..."
                    class="h-9 w-full rounded-xl border border-black/10 bg-white pl-8.5 pr-3 text-xs font-semibold text-[#1E293B]"
                >
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-black/[0.06] bg-white text-[10px] font-bold uppercase tracking-[0.15em] text-[#7A523B]">
                    <tr>
                        <th class="px-6 py-3.5">Nama Juri &amp; Email</th>
                        <th class="px-4 py-3.5">NTA &amp; Kontak</th>
                        <th class="px-4 py-3.5">Cabang Lomba (1 Lomba)</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/[0.05]">
                    <template x-for="j in filteredJudges" :key="'ju-'+j.id">
                        <tr class="transition hover:bg-[#FAF8F5]/80">
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-[#1E293B]" x-text="j.name"></p>
                                <p class="text-xs font-medium text-slate-500" x-text="j.email"></p>
                            </td>
                            <td class="px-4 py-4 text-xs">
                                <p class="font-semibold text-[#4A2C1D]" x-text="j.identity_number || '-'"></p>
                                <p class="text-slate-500" x-text="j.phone || '-'"></p>
                            </td>
                            <td class="px-4 py-4 text-xs">
                                <template x-if="j.assigned_competition_id">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FAF8F5] px-3 py-1 font-semibold text-[#4A2C1D] ring-1 ring-black/[0.08]">
                                        <span class="font-bold text-[#B45309]" x-text="j.assigned_competition_code"></span>
                                        <span x-text="j.assigned_competition_name"></span>
                                        <span class="text-slate-400" x-text="'(' + j.assigned_judge_label + ')'"></span>
                                    </span>
                                </template>
                                <template x-if="!j.assigned_competition_id">
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-[#15803D]">Tersedia (Belum Ditugaskan)</span>
                                </template>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold" :class="j.is_active ? 'bg-emerald-50 text-[#15803D]' : 'bg-slate-100 text-slate-500'" x-text="j.is_active ? 'Aktif' : 'Nonaktif'"></span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button type="button" @click="openJudgeDetail(j)" class="inline-flex h-8 items-center rounded-full border border-black/15 bg-white px-4 text-[11px] font-bold text-[#4A2C1D] transition hover:bg-[#4A2C1D] hover:text-white">
                                    Detail
                                </button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </section>

    {{-- TAB 2: PENUGASAN JURI PER LOMBA --}}
    <section x-show="activeTab === 'assignments'" x-cloak class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.16)]">
        <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>

        <div class="flex flex-col justify-between gap-3.5 border-b border-black/[0.06] bg-[#FAF8F5] px-5 py-4 sm:flex-row sm:items-center sm:px-6">
            <div class="inline-flex flex-wrap gap-1 self-start rounded-xl border border-black/10 bg-white p-1 sm:self-auto">
                <template x-for="d in [0,1,2,3,4]" :key="'jd-'+d">
                    <button
                        type="button"
                        @click="dayFilter = d"
                        class="rounded-lg px-3 py-1 text-[11px] font-bold transition"
                        :class="dayFilter === d ? 'bg-[#4A2C1D] text-white' : 'text-slate-600 hover:text-[#4A2C1D]'"
                        x-text="d === 0 ? 'Semua (32)' : 'Hari ' + d"
                    ></button>
                </template>
            </div>

            <div class="relative w-full sm:w-64">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400"></i>
                <input
                    type="text"
                    x-model="search"
                    placeholder="Cari lomba atau nama juri..."
                    class="h-9 w-full rounded-xl border border-black/10 bg-white pl-8.5 pr-3 text-xs font-semibold text-[#1E293B]"
                >
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-black/[0.06] bg-white text-[10px] font-bold uppercase tracking-[0.15em] text-[#7A523B]">
                    <tr>
                        <th class="px-6 py-3.5">Mata Lomba</th>
                        <th class="px-4 py-3.5">Susunan Dewan Juri (Eksklusif)</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/[0.05]">
                    <template x-for="c in filteredCompetitions" :key="'ja-'+c.id">
                        <tr class="transition hover:bg-[#FAF8F5]/80">
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-[#1E293B]" x-text="c.code + ' — ' + c.name"></p>
                                <p class="mt-0.5 text-[11px] font-medium text-slate-500" x-text="'Hari ' + c.day_number + ' · ' + c.location_post"></p>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap gap-1.5">
                                    <template x-for="j in c.judges" :key="'jp-'+c.id+'-'+j.index">
                                        <span class="inline-flex items-center gap-1 rounded-full border border-black/10 bg-[#FAF8F5] px-2.5 py-1 text-[11px] font-semibold text-[#1E293B]">
                                            <strong class="text-[#4A2C1D]" x-text="j.label + ':'"></strong>
                                            <span x-text="j.user_name"></span>
                                        </span>
                                    </template>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if ($canManageJudges)
                                    <button type="button" @click="openAssignModal(c)" class="inline-flex h-8.5 items-center rounded-full bg-[#4A2C1D] px-4 text-xs font-bold text-white transition hover:bg-[#3B2114]">
                                        Atur Juri
                                    </button>
                                @else
                                    <button type="button" @click="openAssignDetailModal(c)" class="inline-flex h-8.5 items-center rounded-full border border-black/15 bg-white px-4 text-xs font-bold text-[#4A2C1D] transition hover:bg-[#4A2C1D] hover:text-white">
                                        Detail
                                    </button>
                                @endif
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </section>

    {{-- MODAL DETAIL AKUN DEWAN JURI (READ-ONLY) --}}
    <div x-show="judgeDetailOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="judgeDetailOpen = false">
        <template x-if="selectedJudge">
            <div @click.outside="judgeDetailOpen = false" class="w-full max-w-md overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
                <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                    <div>
                        <p class="text-[11px] font-bold text-[#FCD34D]">Profil Resmi Dewan Juri</p>
                        <h3 class="text-base font-bold" x-text="selectedJudge.name"></h3>
                    </div>
                    <button type="button" @click="judgeDetailOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <div class="space-y-4 p-6 text-xs">
                    <div class="space-y-2 rounded-2xl border border-black/[0.07] bg-[#FAF8F5] p-4">
                        <div class="flex justify-between gap-2">
                            <span class="font-semibold text-slate-500">Email Login</span>
                            <span class="font-bold text-[#1E293B]" x-text="selectedJudge.email"></span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="font-semibold text-slate-500">NTA / Identitas</span>
                            <span class="font-bold text-[#1E293B]" x-text="selectedJudge.identity_number || '-'"></span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="font-semibold text-slate-500">No. WhatsApp</span>
                            <span class="font-bold text-[#1E293B]" x-text="selectedJudge.phone || '-'"></span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="font-semibold text-slate-500">Cabang Lomba</span>
                            <span class="text-right font-bold text-[#4A2C1D]" x-text="selectedJudge.assigned_competition_code ? (selectedJudge.assigned_competition_code + ' — ' + selectedJudge.assigned_competition_name + ' (' + selectedJudge.assigned_judge_label + ')') : 'Tersedia / Standby'"></span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="font-semibold text-slate-500">Status Akun</span>
                            <span class="font-bold" :class="selectedJudge.is_active ? 'text-[#15803D]' : 'text-red-700'" x-text="selectedJudge.is_active ? 'Aktif' : 'Nonaktif'"></span>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="button" @click="judgeDetailOpen = false" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white hover:bg-[#3B2114]">Tutup</button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    {{-- MODAL PENUGASAN JURI LOMBA (1 JURI = 1 LOMBA) --}}
    <div x-show="assignModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="assignModalOpen = false">
        <template x-if="activeComp">
            <div @click.outside="assignModalOpen = false" class="w-full max-w-md overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
                <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                    <div>
                        <p class="text-[11px] font-bold text-[#FCD34D]" x-text="activeComp.code + ' · Multi-Lomba · 3–5 Juri'"></p>
                        <h3 class="text-base font-bold" x-text="activeComp.name"></h3>
                    </div>
                    <button type="button" @click="assignModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                @if ($canManageJudges)
                    <form :action="'/panitia/lomba/' + activeComp.id + '/juri'" method="POST" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Penugasan Juri?', text: 'Susunan dewan juri akan berlaku khusus pada lomba ini.' })" class="space-y-4 p-6 text-xs">
                        @csrf
                        <div>
                            <label class="block font-bold text-slate-700">Jumlah Dewan Juri (3 – 5)</label>
                            <select x-model.number="slotsCount" @change="resizeSlots()" class="mt-1.5 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                                <option value="3">3 Dewan Juri</option>
                                <option value="4">4 Dewan Juri</option>
                                <option value="5">5 Dewan Juri</option>
                            </select>
                        </div>

                        <div class="space-y-2.5">
                            <template x-for="(uid, idx) in selectedIds" :key="'asg-'+idx">
                                <div class="flex items-center gap-3">
                                    <span class="w-16 shrink-0 font-bold text-[#4A2C1D]" x-text="'Juri ' + (idx + 1)"></span>
                                    <select name="judge_user_ids[]" x-model="selectedIds[idx]" class="h-10 flex-1 rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                                        <option value="">-- Pilih Juri Tersedia --</option>
                                        <template x-for="j in availableJudgesForComp" :key="'aj-'+idx+'-'+j.id">
                                            <option :value="j.id" x-text="j.name + (j.assigned_competitions_summary ? ' (' + j.assigned_competitions_summary + ')' : ' (Tersedia)')"></option>
                                        </template>
                                    </select>
                                </div>
                            </template>
                        </div>

                        <p class="text-[11px] font-medium text-slate-500">Satu akun juri dapat ditugaskan pada beberapa cabang lomba yang berbeda.</p>

                        <div class="flex justify-end gap-2 pt-1">
                            <button type="button" @click="assignModalOpen = false" class="rounded-full border border-black/10 bg-white px-4 py-2 font-bold text-slate-600">Batal</button>
                            <button type="submit" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white hover:bg-[#3B2114]">Simpan Juri</button>
                        </div>
                    </form>
                @else
                    <div class="space-y-3 p-6 text-xs">
                        <template x-for="j in activeComp.judges" :key="'ro-'+j.index">
                            <div class="flex items-center justify-between rounded-xl border border-black/[0.07] bg-[#FAF8F5] px-4 py-2.5">
                                <span class="font-bold text-[#4A2C1D]" x-text="j.label"></span>
                                <span class="font-semibold text-[#1E293B]" x-text="j.user_name"></span>
                            </div>
                        </template>
                        <div class="flex justify-end pt-2">
                            <button type="button" @click="assignModalOpen = false" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white">Tutup</button>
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
    function kwardaJuriManager() {
        const allJudges = @json($judgeUsers);

        return {
            activeTab: 'accounts',
            judgeUsers: allJudges,
            judgeFilter: 'semua',
            judgeSearch: '',

            competitions: @json($competitions),
            dayFilter: 0,
            search: '',

            judgeDetailOpen: false,
            selectedJudge: null,

            assignModalOpen: false,
            activeComp: null,
            slotsCount: 3,
            selectedIds: [],

            get filteredJudges() {
                return this.judgeUsers.filter((j) => {
                    if (this.judgeFilter === 'assigned' && !j.assigned_competition_id) return false;
                    if (this.judgeFilter === 'standby' && j.assigned_competition_id) return false;
                    if (this.judgeSearch.trim() !== '') {
                        const q = this.judgeSearch.toLowerCase();
                        return j.name.toLowerCase().includes(q)
                            || (j.email || '').toLowerCase().includes(q)
                            || (j.assigned_competition_code || '').toLowerCase().includes(q)
                            || (j.assigned_competition_name || '').toLowerCase().includes(q);
                    }
                    return true;
                });
            },

            get filteredCompetitions() {
                return this.competitions.filter((c) => {
                    if (this.dayFilter !== 0 && c.day_number !== this.dayFilter) return false;
                    if (this.search.trim() !== '') {
                        const q = this.search.toLowerCase();
                        const judgeMatch = (c.judges || []).some((j) => (j.user_name || '').toLowerCase().includes(q));
                        return c.code.toLowerCase().includes(q)
                            || c.name.toLowerCase().includes(q)
                            || judgeMatch;
                    }
                    return true;
                });
            },

            get availableJudgesForComp() {
                if (!this.activeComp) return [];
                return this.judgeUsers;
            },

            openJudgeDetail(j) {
                this.selectedJudge = j;
                this.judgeDetailOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            openAssignModal(c) {
                this.activeComp = c;
                const existingIds = (c.judges || []).map((j) => j.user_id);
                this.slotsCount = Math.max(3, Math.min(5, existingIds.length || 3));
                this.selectedIds = existingIds.slice(0, this.slotsCount);
                this.resizeSlots();
                this.assignModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            openAssignDetailModal(c) {
                this.activeComp = c;
                this.assignModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            resizeSlots() {
                const pool = this.availableJudgesForComp;
                while (this.selectedIds.length < this.slotsCount) {
                    const fallback = pool.find((j) => !this.selectedIds.includes(j.id));
                    this.selectedIds.push(fallback ? fallback.id : '');
                }
                if (this.selectedIds.length > this.slotsCount) {
                    this.selectedIds = this.selectedIds.slice(0, this.slotsCount);
                }
            }
        };
    }
</script>
@endpush
