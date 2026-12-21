@extends('layouts.dashboard')

@section('title', 'Eskalasi & Override Nilai · Admin IT')
@section('page-heading', 'Eskalasi Juri Telat & Override Nilai')

@section('content')
<div x-data="adminNilaiManager()" class="space-y-6">

    {{-- SESSION 1: BANNER ESKALASI & OVERRIDE NILAI --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] p-6 text-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.35)] sm:p-7">
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#FCD34D]">
                    <i data-lucide="shield-alert" class="h-3.5 w-3.5"></i>
                    <span>Kendali Darurat Nilai &amp; Live Score · Admin IT</span>
                </span>
                <h2 class="mt-2 font-display text-2xl font-extrabold text-white">Kendali Nilai, Jendela Juri &amp; Live Score</h2>
                <p class="mt-0.5 text-xs font-medium text-amber-100/85">
                    Atur penayangan Live Score Hari Terakhir untuk kejutan Malam Penutupan, perpanjang jendela input juri, atau lakukan override resmi.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('tv-mode') }}" target="_blank" class="inline-flex h-10 items-center gap-2 rounded-full border border-[#F59E0B]/40 bg-[#F59E0B]/15 px-4 text-xs font-extrabold text-[#FCD34D] transition hover:bg-[#F59E0B] hover:text-[#24130A]">
                    <i data-lucide="tv" class="h-4 w-4"></i>
                    <span>Buka Layar Live Score</span>
                </a>
                <div class="rounded-2xl border border-white/15 bg-black/25 px-4 py-2 text-xs">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-amber-100/75">Antrean Form Terkunci</p>
                    <p class="mt-0.5 text-lg font-extrabold leading-tight tabular-nums text-white">{{ $lockedScores->count() }} Form</p>
                </div>
            </div>
        </div>
    </section>

    {{-- KENDALI TAYANG LIVE SCORE & MODE MALAM PENUTUPAN --}}
    @php
        $day4Comps = collect($allCompetitions ?? [])->where('day_number', 4);
        $day4Total = $day4Comps->count();
        $day4Hidden = $day4Comps->where('is_embargoed', true)->count();
        $day4Live = $day4Total - $day4Hidden;
    @endphp
    <section class="overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="h-1 w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

        <div class="flex flex-col justify-between gap-4 border-b border-black/[0.06] bg-gradient-to-r from-[#FAF3EA] via-[#FFF9F2] to-white px-6 py-5 lg:flex-row lg:items-center">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FEF2F2] px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-[#B51F20] ring-1 ring-[#B51F20]/15">
                        <i data-lucide="lock" class="h-3 w-3"></i>
                        <span>Mode Malam Penutupan</span>
                    </span>
                    <span class="text-xs font-bold text-[#6B5B4E]">
                        Hari 4: <strong class="text-[#B51F20]">{{ $day4Hidden }} Ditutup</strong> &middot; <strong class="text-[#15803D]">{{ $day4Live }} Tayang Live</strong> (dari {{ $day4Total }} lomba)
                    </span>
                </div>
                <h3 class="mt-1.5 font-display text-lg font-extrabold text-[#2E1A0F]">Kendali Tayang Live Score &amp; Mode Malam Penutupan</h3>
                <p class="mt-0.5 text-xs text-slate-500">
                    Saat ditutup, skor mentah, nilai akhir, dan urutan peringkat disembunyikan total dari publik hingga diumumkan pada Malam Penutupan.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <form method="POST" action="{{ route('admin.lomba.embargo_day') }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Tutup Live Score Hari 4?', text: 'Seluruh lomba Hari 4 akan disembunyikan dari Live Score publik dan Klasemen hingga Anda membukanya kembali pada Malam Penutupan.', icon: 'warning', confirmText: 'Ya, Tutup Hari 4' })">
                    @csrf
                    <input type="hidden" name="day_number" value="4">
                    <input type="hidden" name="action" value="tutup">
                    <button type="submit" class="inline-flex h-10 cursor-pointer items-center gap-2 rounded-full bg-[#B51F20] px-5 text-xs font-extrabold text-white shadow-sm transition hover:bg-[#8F1718]">
                        <i data-lucide="lock" class="h-3.5 w-3.5"></i>
                        <span>Tutup Live Score Hari 4 (Malam Penutupan)</span>
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.lomba.embargo_day') }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Buka Semua Live Score Hari 4?', text: 'Seluruh hasil lomba Hari 4 yang sudah final akan langsung tampil di Live Score publik dan Klasemen Medali.', icon: 'question', confirmText: 'Ya, Buka Hari 4' })">
                    @csrf
                    <input type="hidden" name="day_number" value="4">
                    <input type="hidden" name="action" value="buka">
                    <button type="submit" class="inline-flex h-10 cursor-pointer items-center gap-2 rounded-full bg-[#15803D] px-5 text-xs font-extrabold text-white shadow-sm transition hover:bg-[#166534]">
                        <i data-lucide="unlock" class="h-3.5 w-3.5"></i>
                        <span>Buka Semua Live Score Hari 4</span>
                    </button>
                </form>
            </div>
        </div>

        {{-- Tab Filter Cepat Per Hari --}}
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-black/[0.05] bg-[#FAF8F5] px-6 py-3">
            <div class="inline-flex flex-wrap gap-1 rounded-xl border border-[#E7DDD3] bg-[#EFE6DC]/70 p-1">
                <button type="button" @click="liveDay = 4" class="cursor-pointer rounded-lg px-3.5 py-1.5 text-xs font-extrabold transition" :class="liveDay === 4 ? 'bg-[#B51F20] text-white shadow-xs' : 'text-[#6B5B4E] hover:text-[#2E1A0F]'">
                    Hari 4 (Hari Terakhir)
                </button>
                <button type="button" @click="liveDay = 1" class="cursor-pointer rounded-lg px-3.5 py-1.5 text-xs font-extrabold transition" :class="liveDay === 1 ? 'bg-[#3B2114] text-white shadow-xs' : 'text-[#6B5B4E] hover:text-[#2E1A0F]'">
                    Hari 1
                </button>
                <button type="button" @click="liveDay = 2" class="cursor-pointer rounded-lg px-3.5 py-1.5 text-xs font-extrabold transition" :class="liveDay === 2 ? 'bg-[#3B2114] text-white shadow-xs' : 'text-[#6B5B4E] hover:text-[#2E1A0F]'">
                    Hari 2
                </button>
                <button type="button" @click="liveDay = 3" class="cursor-pointer rounded-lg px-3.5 py-1.5 text-xs font-extrabold transition" :class="liveDay === 3 ? 'bg-[#3B2114] text-white shadow-xs' : 'text-[#6B5B4E] hover:text-[#2E1A0F]'">
                    Hari 3
                </button>
            </div>
            <span class="text-[11px] font-semibold text-[#6B5B4E]" x-text="'Menampilkan ' + filteredLiveComps.length + ' mata lomba pada Hari ' + liveDay"></span>
        </div>

        <div class="divide-y divide-black/[0.05]">
            <template x-for="comp in filteredLiveComps" :key="'emb-' + comp.id">
                <div class="flex flex-col justify-between gap-3 px-6 py-3.5 text-xs transition hover:bg-[#FAF8F5]/70 sm:flex-row sm:items-center">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-md bg-[#FAF3EA] px-2 py-0.5 text-[11px] font-extrabold text-[#4A2C1D]" x-text="comp.code"></span>
                            <p class="text-sm font-bold text-[#1E293B]" x-text="comp.name"></p>
                            <span
                                class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[10px] font-extrabold"
                                :class="comp.is_embargoed ? 'bg-[#FEF2F2] text-[#B51F20] ring-1 ring-[#FECACA]' : 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200'"
                            >
                                <span class="h-1.5 w-1.5 rounded-full" :class="comp.is_embargoed ? 'bg-[#B51F20]' : 'bg-[#15803D]'"></span>
                                <span x-text="comp.is_embargoed ? 'Ditutup · Malam Penutupan' : 'Tayang Live'"></span>
                            </span>
                        </div>
                        <p class="mt-0.5 text-[11px] text-slate-500" x-text="(comp.start_time || '-') + '–' + (comp.end_time || '-') + ' WIB · Pos ' + (comp.location_post || '-') + ' · ' + comp.scored_teams_count + ' input juri masuk'"></p>
                    </div>

                    <form :action="'/admin/lomba/' + comp.id + '/embargo'" method="POST" class="shrink-0">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="redirect_to" value="nilai">
                        <button
                            type="submit"
                            class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-full px-4 text-[11px] font-extrabold transition"
                            :class="comp.is_embargoed
                                ? 'bg-[#15803D] text-white hover:bg-[#166534]'
                                : 'border border-[#FECACA] bg-[#FEF2F2] text-[#B51F20] hover:bg-[#B51F20] hover:text-white'"
                        >
                            <span x-text="comp.is_embargoed ? 'Buka Live Score' : 'Tutup / Sembunyikan'"></span>
                        </button>
                    </form>
                </div>
            </template>

            <div x-show="filteredLiveComps.length === 0" x-cloak class="px-6 py-8 text-center text-xs text-slate-400">
                Belum ada mata lomba pada hari ini.
            </div>
        </div>
    </section>

    {{-- PERPANJANG JENDELA INPUT NILAI --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
        <div class="border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4">
            <h3 class="text-base font-bold text-[#4A2C1D]">Perpanjang Jendela Input Nilai Lomba ({{ $lateCompetitions->count() }})</h3>
            <p class="text-xs text-slate-500">Membuka kembali akses form penilaian bagi lomba dalam status Input Nilai atau Terkunci Telat.</p>
        </div>
        <div class="divide-y divide-black/[0.05]">
            @forelse ($lateCompetitions as $lc)
                <div class="flex flex-col justify-between gap-3 px-6 py-4 text-xs sm:flex-row sm:items-center">
                    <div>
                        <p class="text-sm font-bold text-[#1E293B]">{{ $lc->code }} · {{ $lc->name }}</p>
                        <p class="text-[11px] text-slate-500">Status: <strong>{{ strtoupper($lc->status) }}</strong> · Pos: {{ $lc->location_post }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.lomba.extend', $lc) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Perpanjang Jendela Input?', text: 'Form juri telat pada {{ $lc->code }} akan dibuka kembali.' })" class="flex flex-wrap items-center gap-2">
                        @csrf
                        <input name="reason" placeholder="Catatan perpanjangan (opsional)..." class="h-9 w-48 rounded-xl border border-black/15 bg-[#FAF8F5] px-3 text-xs font-semibold text-[#1E293B]">
                        <select name="minutes" class="h-9 rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-bold text-[#1E293B]">
                            <option value="30">+30 Menit</option>
                            <option value="45">+45 Menit</option>
                            <option value="60">+60 Menit</option>
                        </select>
                        <button type="submit" class="inline-flex h-9 items-center rounded-full bg-[#4A2C1D] px-4 font-bold text-white hover:bg-[#3B2114]">Buka Jendela</button>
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
            <h3 class="text-base font-bold text-[#4A2C1D]">Antrean Form Juri Terkunci ({{ $lockedScores->count() }})</h3>
            <p class="text-xs text-slate-500">Pilih salah satu form untuk mengisi atau menimpa nilai juri secara resmi atas nama Admin IT.</p>
        </div>
        <div class="divide-y divide-black/[0.05]">
            @forelse ($lockedScores as $ls)
                @php
                    $payload = [
                        'competition_id' => $ls->competition_id,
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
                        ])->values()->all() ?? [],
                    ];
                @endphp
                <div class="flex flex-col justify-between gap-3 px-6 py-4 text-xs sm:flex-row sm:items-center">
                    <div>
                        <p class="text-sm font-bold text-red-700">{{ $ls->competition?->code }} · Kode Regu {{ $ls->team?->code }} ({{ $ls->judgeAssignment?->initial_label }})</p>
                        <p class="text-[11px] text-slate-500">Juri: {{ $ls->judgeAssignment?->user?->name }} · {{ $ls->notes }}</p>
                    </div>
                    <button type="button" @click="openOverrideModal({{ Js::from($payload) }})" class="inline-flex h-9 items-center rounded-full bg-red-600 px-4 font-bold text-white hover:bg-red-700">
                        Input / Override Nilai
                    </button>
                </div>
            @empty
                <div class="px-6 py-8 text-center text-xs text-slate-400">Tidak ada penilaian terkunci.</div>
            @endforelse
        </div>
    </section>

    {{-- RIWAYAT PERUBAHAN & AUDIT NILAI --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4">
            <h3 class="text-base font-bold text-[#4A2C1D]">Riwayat Perubahan &amp; Audit Nilai ({{ $revisions->count() }})</h3>
            <p class="text-xs text-slate-500">Rekam jejak otomatis setiap submit dewan juri, perpanjangan jendela, override Admin IT, dan putusan protes.</p>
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
                                    <p class="text-[11px] text-slate-500">{{ $rev->judgeAssignment->initial_label }} ({{ $rev->judgeAssignment->user?->name ?? '-' }})</p>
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

    {{-- MODAL OVERRIDE NILAI DARURAT --}}
    <div x-show="overrideModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="overrideModalOpen = false">
        <template x-if="overrideData">
            <div @click.outside="overrideModalOpen = false" class="w-full max-w-lg overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
                <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                    <div>
                        <p class="text-[11px] font-bold text-[#FCD34D]" x-text="overrideData.competition_label"></p>
                        <h3 class="text-base font-bold" x-text="'Override · Kode Regu ' + overrideData.team_code"></h3>
                    </div>
                    <button type="button" @click="overrideModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white"><i data-lucide="x" class="h-4 w-4"></i></button>
                </div>
                <form method="POST" action="{{ route('admin.nilai.override') }}" enctype="multipart/form-data" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Override Nilai?', text: 'Nilai darurat dicatat atas nama Admin IT dan direkam ke riwayat audit.' })" class="space-y-3.5 p-6 text-xs">
                    @csrf
                    <input type="hidden" name="competition_id" :value="overrideData.competition_id">
                    <input type="hidden" name="team_id" :value="overrideData.team_id">
                    <input type="hidden" name="judge_assignment_id" :value="overrideData.judge_assignment_id">
                    <template x-for="c in overrideData.criteria" :key="'ovc-'+c.id">
                        <div>
                            <label class="block font-bold text-slate-700" x-text="c.name + ' (' + c.min_score + '–' + c.max_score + ')'"></label>
                            <input type="number" step="0.1" :min="c.min_score" :max="c.max_score" :name="'scores[' + c.id + ']'" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-bold text-[#4A2C1D]">
                        </div>
                    </template>
                    <div>
                        <label class="block font-bold text-slate-700">Alasan Eskalasi / Override</label>
                        <input name="reason" required placeholder="mis. Berita acara juri terlambat akibat gangguan sinyal..." class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Lampiran Bukti Berita Acara (Opsional, PDF/JPG/PNG maks 5MB)</label>
                        <input type="file" name="evidence" accept=".pdf,image/jpeg,image/png" class="mt-1 block w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 py-2 text-xs font-semibold text-slate-700">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="overrideModalOpen = false" class="rounded-full border border-black/10 bg-white px-4 py-2 font-bold text-slate-600">Batal</button>
                        <button type="submit" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white">Simpan Nilai Override</button>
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
        return {
            liveDay: 4,
            allCompetitions: @json($allCompetitions ?? []),
            overrideModalOpen: false,
            overrideData: null,

            get filteredLiveComps() {
                return this.allCompetitions.filter((c) => Number(c.day_number) === Number(this.liveDay));
            },

            openOverrideModal(payload) {
                this.overrideData = payload;
                this.overrideModalOpen = true;
            }
        };
    }
</script>
@endpush
