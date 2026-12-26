@extends('layouts.dashboard')

@section('title', 'Koreksi Nilai · Admin IT')
@section('page-heading', 'Koreksi Nilai')

@section('content')
<div x-data="adminNilaiManager()" class="space-y-6">

    {{-- SESSION 1: BANNER KOREKSI NILAI --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.35)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="flex flex-col justify-between gap-4 p-6 sm:p-7 lg:flex-row lg:items-center">
            <div>
                <h2 class="font-display text-2xl font-bold text-white">Koreksi Nilai</h2>
                <p class="mt-1 text-xs font-medium text-amber-100/85">
                    Perpanjang batas waktu input juri, koreksi nilai terkunci, dan pantau riwayat audit skor.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex h-10 items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 text-xs font-semibold text-white transition hover:bg-white/20">
                    <i data-lucide="tv" class="h-4 w-4 text-[#FCD34D]"></i>
                    <span>Kendali Tayang di Dashboard</span>
                </a>
                <div class="rounded-2xl border border-white/15 bg-black/25 px-4 py-2 text-xs">
                    <p class="text-[10px] font-medium uppercase tracking-wider text-amber-100/75">Antrean Form Terkunci</p>
                    <p class="mt-0.5 font-display text-lg font-bold leading-tight tabular-nums text-white">{{ $lockedScores->count() }} Form</p>
                </div>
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
            <p class="text-xs text-slate-500">Rekam jejak otomatis setiap submit dewan juri, perpanjangan jendela, dan koreksi nilai Admin IT.</p>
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
            overrideModalOpen: false,
            overrideData: null,

            openOverrideModal(payload) {
                this.overrideData = payload;
                this.overrideModalOpen = true;
            }
        };
    }
</script>
@endpush
