@extends('layouts.dashboard')

@section('title', 'Penilaian Dewan Juri · Kwarda')
@section('page-heading', 'Penilaian Dewan Juri (Nama Asli)')

@section('content')
<div x-data="kwardaPenilaianJuri()" x-init="init()" class="space-y-6">

    {{-- SESSION 1: HEADER + FILTER HARI + PILIH MATA LOMBA + TAB PUTRA/PUTRI --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] p-6 text-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.35)] sm:p-7">
        <div class="flex flex-col justify-between gap-4 border-b border-white/10 pb-5 lg:flex-row lg:items-center">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#FCD34D]">
                    <i data-lucide="award" class="h-3.5 w-3.5"></i>
                    <span>Akses Khusus · Dewan Hakim &amp; Koordinator Penilaian</span>
                </span>
                <h2 class="mt-2 font-[Nunito] text-2xl font-black text-white sm:text-3xl">
                    Pantauan Penilaian Dewan Juri (Nama Asli)
                </h2>
                <p class="mt-1 text-xs font-medium text-amber-100/85">
                    Menampilkan skor mentah per indikator, foto lembar fisik, dan tanda tangan dengan identitas asli Dewan Juri tanpa inisialisasi.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex h-10 items-center gap-2 rounded-xl border border-emerald-400/25 bg-emerald-500/15 px-3.5 text-[11px] font-extrabold text-emerald-200">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                    </span>
                    <span x-text="'Live Sync · ' + updatedAt"></span>
                </span>
                <button type="button" @click="refreshFeed(true)" class="inline-flex h-10 cursor-pointer items-center gap-1.5 rounded-xl border border-white/20 bg-white/10 px-3.5 text-xs font-bold text-white transition hover:bg-white/20">
                    <i data-lucide="refresh-cw" class="h-3.5 w-3.5" :class="loadingFeed ? 'animate-spin' : ''"></i>
                    <span>Perbarui</span>
                </button>
                <a :href="'/cetak/lomba/' + currentComp.id + '/form-juri?skema=rekap'" target="_blank" class="inline-flex h-10 items-center justify-center gap-1.5 rounded-xl border border-white/20 bg-white/10 px-4 text-xs font-bold text-white transition hover:bg-white/20">
                    <i data-lucide="file-text" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                    <span>Form Juri (Hari-H)</span>
                </a>
                <a :href="'/cetak/lomba/' + currentComp.id + '/berita-acara'" target="_blank" class="inline-flex h-10 items-center justify-center rounded-xl bg-[#F59E0B] px-4 text-xs font-bold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                    Cetak Berita Acara
                </a>
            </div>
        </div>

        <div class="mt-5 flex flex-col justify-between gap-3 lg:flex-row lg:items-center">
            <div class="flex flex-wrap items-center gap-2">
                <div class="inline-flex rounded-2xl border border-white/15 bg-black/25 p-1">
                    @for ($d = 1; $d <= 4; $d++)
                        <button type="button" @click="selectDay({{ $d }})" class="rounded-xl px-3.5 py-1.5 text-xs font-bold transition" :class="selectedDay === {{ $d }} ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/85 hover:text-white'">
                            Hari {{ $d }}
                        </button>
                    @endfor
                </div>

                <select x-model="selectedCompCode" class="h-9 rounded-xl border border-white/20 bg-black/30 px-3 text-xs font-bold text-white focus:border-[#F59E0B] focus:outline-none">
                    <template x-for="c in dayCompetitions" :key="'kc-'+c.id">
                        <option :value="c.code" class="text-slate-900" x-text="c.code + ' — ' + c.name"></option>
                    </template>
                </select>
            </div>

            <div class="inline-flex w-fit rounded-2xl border border-white/15 bg-black/25 p-1">
                <button type="button" @click="gender = 'putra'" class="rounded-xl px-4 py-1.5 text-xs font-bold transition" :class="gender === 'putra' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/85 hover:text-white'">
                    Regu Putra
                </button>
                <button type="button" @click="gender = 'putri'" class="rounded-xl px-4 py-1.5 text-xs font-bold transition" :class="gender === 'putri' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/85 hover:text-white'">
                    Regu Putri
                </button>
            </div>
        </div>
    </section>

    {{-- PANEL DEWAN JURI BERTUGAS (NAMA ASLI) --}}
    <template x-if="currentComp">
        <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white p-6 shadow-xs">
            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                <div>
                    <h3 class="text-base font-extrabold text-[#4A2C1D]" x-text="currentComp.code + ' — ' + currentComp.name"></h3>
                    <p class="text-xs text-slate-500" x-text="'Pos: ' + currentComp.location_post + ' · Jam ' + (currentComp.start_time || '-') + '–' + (currentComp.end_time || '-') + ' WIB · ' + currentComp.judges.length + ' Dewan Juri'"></p>
                </div>
                <span class="inline-flex w-fit rounded-full px-3 py-1 text-xs font-bold ring-1" :class="currentComp.is_embargoed ? 'bg-[#FEF2F2] text-[#B51F20] ring-[#FECACA]' : 'bg-emerald-50 text-[#15803D] ring-emerald-200'" x-text="currentComp.is_embargoed ? 'Live Score Publik Ditutup (Malam Penutupan)' : 'Live Score Publik Aktif'"></span>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="j in currentComp.judges" :key="'jn-'+j.id">
                    <div class="rounded-2xl border border-black/[0.07] bg-[#FCFBF9] p-4 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-full bg-[#4A2C1D] px-2.5 py-0.5 text-[10px] font-bold text-[#FCD34D]" x-text="'Penilai #' + j.index"></span>
                            <span class="font-bold text-[#15803D]" x-text="judgeProgress(j.index)"></span>
                        </div>
                        <p class="mt-2 text-sm font-bold text-[#1E293B]" x-text="j.name || j.label"></p>
                        <p class="mt-0.5 text-[11px] text-slate-500" x-text="'Kode Lapis Publik: ' + j.label"></p>
                    </div>
                </template>
            </div>
        </section>
    </template>

    {{-- TABEL PENILAIAN LENGKAP DENGAN NAMA ASLI JURI --}}
    <template x-if="currentComp">
        <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
            <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
            <div class="flex flex-col justify-between gap-2 border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4 sm:flex-row sm:items-center">
                <div>
                    <h3 class="text-base font-extrabold text-[#4A2C1D]" x-text="'Rincian Skor Dewan Juri · Regu ' + (gender === 'putra' ? 'Putra' : 'Putri')"></h3>
                    <p class="text-xs text-slate-500">Klik <strong>Detail</strong> untuk memeriksa nilai mentah tiap indikator, foto lembar fisik, dan tanda tangan Dewan Juri.</p>
                </div>
                <input type="text" x-model="searchTeam" placeholder="Cari Kwarcab / Kode..." class="h-9 w-56 rounded-xl border border-black/15 bg-white px-3 text-xs font-semibold text-[#1E293B] focus:border-[#D97706] focus:outline-none">
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-black/[0.06] bg-white text-[10px] font-bold uppercase tracking-[0.12em] text-[#7A523B]">
                        <tr>
                            <th class="px-5 py-3">Rank</th>
                            <th class="px-4 py-3">Kontingen &amp; Kode Regu</th>
                            <template x-for="j in currentComp.judges" :key="'th-'+j.id">
                                <th class="px-4 py-3">
                                    <span class="block text-[#4A2C1D]" x-text="j.name || j.label"></span>
                                    <span class="text-[9px] font-semibold text-slate-400" x-text="j.label"></span>
                                </th>
                            </template>
                            <th class="px-4 py-3">Nilai Akhir</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/[0.05]">
                        <template x-for="row in filteredStandings" :key="'st-'+row.team_id">
                            <tr class="hover:bg-[#FAF8F5]/70">
                                <td class="px-5 py-3.5 font-extrabold tabular-nums text-[#4A2C1D]" x-text="row.is_disqualified ? 'DQ' : (row.rank ? '#' + row.rank : '—')"></td>
                                <td class="px-4 py-3.5">
                                    <p class="text-sm font-bold text-[#1E293B]" x-text="row.display_name"></p>
                                    <p class="mt-0.5 text-[11px] text-slate-500" x-text="row.team_code + ' · ' + (row.team_name || '-')"></p>
                                </td>
                                <template x-for="cell in row.judge_cells" :key="'jc-'+row.team_id+'-'+cell.judge_index">
                                    <td class="px-4 py-3.5">
                                        <span
                                            class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold tabular-nums"
                                            :class="cell.status === 'submitted' || cell.status === 'overridden' ? 'bg-emerald-50 text-[#15803D]' : (cell.status === 'locked_late' ? 'bg-red-50 text-red-700' : (cell.status === 'draft' ? 'bg-amber-50 text-[#B45309]' : 'bg-slate-100 text-slate-500'))"
                                            x-text="cell.display"
                                        ></span>
                                    </td>
                                </template>
                                <td class="px-4 py-3.5 font-extrabold tabular-nums text-[#4A2C1D]" x-text="row.public_final_score !== null ? Number(row.public_final_score).toFixed(2) : 'Menunggu Lengkap'"></td>
                                <td class="px-5 py-3.5 text-right">
                                    <button type="button" @click="openDetailModal(row)" class="inline-flex h-8 items-center rounded-full border border-black/15 bg-white px-3.5 text-[11px] font-bold text-[#4A2C1D] hover:bg-[#4A2C1D] hover:text-white">
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </section>
    </template>

    {{-- RIWAYAT PERUBAHAN & AUDIT NILAI --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4">
            <h3 class="text-base font-extrabold text-[#4A2C1D]">Riwayat Perubahan &amp; Audit Nilai ({{ $revisions->count() }})</h3>
            <p class="text-xs text-slate-500">Jejak perubahan skor resmi (submit dewan juri, override Admin IT, perpanjangan waktu, dan putusan protes).</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-black/[0.06] bg-white text-[10px] font-bold uppercase tracking-[0.12em] text-[#7A523B]">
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
                                'override' => ['label' => 'Override Admin IT', 'cls' => 'bg-red-50 text-red-700'],
                                'extend_unlock' => ['label' => 'Perpanjang Jendela', 'cls' => 'bg-amber-50 text-amber-800'],
                                'protest_resolution' => ['label' => 'Putusan Protes', 'cls' => 'bg-sky-50 text-sky-700'],
                            ];
                            $act = $actionMap[$rev->action_type] ?? ['label' => strtoupper((string) $rev->action_type), 'cls' => 'bg-slate-100 text-slate-700'];
                        @endphp
                        <tr class="hover:bg-[#FAF8F5]/60">
                            <td class="whitespace-nowrap px-5 py-3 font-semibold text-slate-600 tabular-nums">{{ $rev->created_at?->timezone('Asia/Jakarta')->format('d/m H:i') }} WIB</td>
                            <td class="px-4 py-3">
                                <p class="font-bold text-[#1E293B]">{{ $rev->competition?->code ?? '-' }} &middot; {{ $rev->team?->code ?? 'Semua Regu' }}</p>
                                @if ($rev->judgeAssignment)
                                    <p class="text-[11px] text-slate-500">{{ $rev->judgeAssignment->user?->name ?? $rev->judgeAssignment->initial_label }} ({{ $rev->judgeAssignment->initial_label }})</p>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $act['cls'] }}">{{ $act['label'] }}</span>
                                <p class="mt-0.5 text-[11px] font-semibold text-slate-600">{{ $rev->changedBy?->name ?? 'Sistem' }}</p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 font-bold tabular-nums text-[#4A2C1D]">
                                {{ $rev->old_total !== null ? number_format((float) $rev->old_total, 2) : '—' }}
                                &rarr;
                                {{ $rev->new_total !== null ? number_format((float) $rev->new_total, 2) : '—' }}
                            </td>
                            <td class="max-w-xs px-4 py-3 text-[11px] text-slate-600">{{ $rev->reason ?: '—' }}</td>
                            <td class="px-5 py-3 text-right">
                                @if ($rev->evidence_path)
                                    <a href="{{ route('dokumen.bukti.revisi', $rev) }}" target="_blank" class="inline-flex rounded-full border border-black/15 bg-white px-3 py-1 text-[11px] font-bold text-[#4A2C1D] hover:bg-[#FAF7F4]">Lihat Bukti</a>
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

    {{-- MODAL DETAIL PENILAIAN PER JURI (INDIKATOR, FOTO FISIK & TTD) --}}
    <div x-show="detailModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="detailModalOpen = false">
        <template x-if="activeRow">
            <div @click.outside="detailModalOpen = false" class="flex max-h-[90vh] w-full max-w-3xl flex-col overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
                <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                    <div>
                        <p class="text-[11px] font-bold text-[#FCD34D]" x-text="currentComp.code + ' · ' + activeRow.team_code"></p>
                        <h3 class="text-base font-bold" x-text="'Rincian Nilai Dewan Juri — ' + activeRow.display_name"></h3>
                    </div>
                    <button type="button" @click="detailModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <div class="flex-1 space-y-4 overflow-y-auto p-6 text-xs">
                    <template x-for="cell in activeRow.judge_cells" :key="'md-'+cell.judge_index">
                        <div class="rounded-2xl border border-black/[0.08] bg-[#FCFBF9] p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-black/[0.06] pb-3">
                                <div>
                                    <p class="text-sm font-bold text-[#1E293B]" x-text="cell.name || cell.label"></p>
                                    <p class="text-[11px] text-slate-500" x-text="cell.label + (cell.submitted_at ? ' · Dikirim ' + cell.submitted_at : '')"></p>
                                </div>
                                <div class="text-right">
                                    <span class="text-base font-extrabold tabular-nums text-[#4A2C1D]" x-text="cell.display"></span>
                                    <template x-if="cell.penalty_points > 0">
                                        <p class="text-[10px] font-bold text-red-700" x-text="'Penalti -' + cell.penalty_points + (cell.penalty_reason ? ' (' + cell.penalty_reason + ')' : '')"></p>
                                    </template>
                                </div>
                            </div>

                            <template x-if="cell.items && cell.items.length > 0">
                                <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
                                    <template x-for="it in cell.items" :key="'it-'+cell.judge_index+'-'+it.criterion_name">
                                        <div class="flex items-center justify-between rounded-xl border border-black/[0.06] bg-white px-3 py-2">
                                            <span class="font-semibold text-slate-700" x-text="it.criterion_name"></span>
                                            <span class="font-extrabold tabular-nums text-[#4A2C1D]" x-text="it.raw_value"></span>
                                        </div>
                                    </template>
                                </div>
                            </template>

                            <template x-if="cell.notes">
                                <p class="mt-3 rounded-xl bg-white p-2.5 text-[11px] font-medium text-slate-600 ring-1 ring-black/[0.06]" x-text="'Catatan: ' + cell.notes"></p>
                            </template>

                            <div class="mt-3 flex flex-wrap items-center gap-3">
                                <template x-if="cell.photo_url">
                                    <a :href="cell.photo_url" target="_blank" class="inline-flex h-8 items-center gap-1.5 rounded-full border border-black/15 bg-white px-3.5 text-[11px] font-bold text-[#4A2C1D] hover:bg-[#FAF7F4]">
                                        Lihat Foto Lembar Fisik
                                    </a>
                                </template>
                                <template x-if="cell.signature_data">
                                    <div class="flex items-center gap-2 rounded-xl border border-black/[0.06] bg-white px-3 py-1">
                                        <span class="text-[10px] font-bold text-slate-500">TTD Juri:</span>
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
</div>
@endsection

@push('scripts')
<script>
    function kwardaPenilaianJuri() {
        const competitions = @json($competitions);
        const initialDay = @json($selectedDay);
        const initialCode = @json($selectedCompCode);

        const defaultDayComps = competitions.filter((c) => Number(c.day_number) === Number(initialDay));
        const resolvedCode = initialCode || (defaultDayComps[0]?.code ?? (competitions[0]?.code ?? ''));

        return {
            competitions,
            selectedDay: initialDay,
            selectedCompCode: resolvedCode,
            gender: @json($initialGender),
            searchTeam: '',
            detailModalOpen: false,
            activeRow: null,
            scoreVersion: @json($scoreVersion ?? ''),
            updatedAt: @json($updatedAt ?? now('Asia/Jakarta')->format('H:i:s').' WIB'),
            loadingFeed: false,
            pollTimer: null,

            init() {
                this.$nextTick(() => window.refreshLucide?.());
                this.pollTimer = setInterval(() => this.refreshFeed(false), 8000);
            },

            async refreshFeed(manual = false) {
                if (this.loadingFeed) return;
                this.loadingFeed = true;
                try {
                    const url = '{{ route("kwarda.penilaian.feed") }}' + (this.scoreVersion ? ('?since=' + encodeURIComponent(this.scoreVersion)) : '');
                    const res = await fetch(url, {
                        cache: 'no-store',
                        headers: { 'Accept': 'application/json', 'Cache-Control': 'no-cache' }
                    });
                    if (res.ok) {
                        const data = await res.json();
                        if (data.changed !== false && Array.isArray(data.competitions)) {
                            this.competitions = data.competitions;
                            if (this.detailModalOpen && this.activeRow) {
                                const updatedComp = this.currentComp;
                                const refreshedRow = (updatedComp?.standings?.[this.gender] || []).find((r) => r.team_id === this.activeRow.team_id);
                                if (refreshedRow) {
                                    this.activeRow = refreshedRow;
                                }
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

            get dayCompetitions() {
                return this.competitions.filter((c) => Number(c.day_number) === Number(this.selectedDay));
            },

            get currentComp() {
                return this.competitions.find((c) => c.code === this.selectedCompCode) || this.dayCompetitions[0] || this.competitions[0];
            },

            get filteredStandings() {
                const list = this.currentComp?.standings?.[this.gender] || [];
                const q = this.searchTeam.trim().toLowerCase();
                if (!q) return list;
                return list.filter((r) => (r.display_name || '').toLowerCase().includes(q) || (r.team_code || '').toLowerCase().includes(q));
            },

            selectDay(day) {
                this.selectedDay = day;
                const first = this.dayCompetitions[0];
                if (first) this.selectedCompCode = first.code;
            },

            judgeProgress(judgeIndex) {
                const rows = [...(this.currentComp?.standings?.putra || []), ...(this.currentComp?.standings?.putri || [])];
                if (!rows.length) return '0/0';
                let done = 0;
                for (const r of rows) {
                    const c = (r.judge_cells || []).find((x) => x.judge_index === judgeIndex);
                    if (c && (c.status === 'submitted' || c.status === 'overridden')) done++;
                }
                return done + '/' + rows.length + ' Selesai';
            },

            openDetailModal(row) {
                this.activeRow = row;
                this.detailModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            }
        };
    }
</script>
@endpush
