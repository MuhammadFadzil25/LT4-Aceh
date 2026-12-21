@extends('layouts.dashboard')

@section('title', 'Rubrik & Panduan Pos · Dewan Juri')
@section('page-heading', $competition ? 'Rubrik & Panduan Pos · ' . $competition->code : 'Rubrik & Panduan Pos')

@section('content')
@php
    $criteriaPayload = $criteria ?? [];
@endphp
<div x-data="juriRubrikSimulator()" class="space-y-6">
    @if (! $competition)
        <section class="rounded-[26px] border border-black/[0.08] bg-white p-8 text-center shadow-xs">
            <h2 class="font-[Nunito] text-xl font-black text-[#4A2C1D]">Belum Ada Penugasan Mata Lomba</h2>
            <p class="mt-2 text-xs font-medium text-slate-500">
                Hubungi Admin IT atau Koordinator Kwarda untuk penugasan akun Anda ke salah satu cabang lomba LT-IV Aceh.
            </p>
        </section>
    @else
        <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] p-6 text-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.35)]">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F59E0B] px-3 py-1 text-[11px] font-bold text-[#24130A]">
                        <i data-lucide="layers" class="h-3.5 w-3.5"></i>
                        <span>Standar Penilaian Resmi</span>
                    </span>
                    <h2 class="mt-2.5 font-[Nunito] text-2xl font-black text-white">
                        {{ $competition->code }} — {{ $competition->name }}
                    </h2>
                    <p class="mt-1 text-xs font-medium text-amber-100/85">
                        Pos Lomba: {{ $competition->location_post }} · PIC Lomba: {{ $competition->pic_name ?: 'Tim Lomba Kwarda' }} · Panel {{ $panelJudgesCount }} Juri
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ $formUrls['pdf'] }}" class="inline-flex h-10 items-center gap-1.5 rounded-xl border border-white/20 bg-white/10 px-4 text-xs font-bold text-white transition hover:bg-white/20">
                        <i data-lucide="download" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                        <span>Unduh Form PDF</span>
                    </a>
                    <a href="{{ route('juri.penilaian') }}" class="inline-flex h-10 w-fit shrink-0 items-center rounded-xl bg-[#F59E0B] px-5 text-xs font-bold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                        Buka Form Input Nilai
                    </a>
                </div>
            </div>
        </section>

        {{-- 2 Skema Template Form Resmi --}}
        <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white p-6 shadow-xs">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                    <h3 class="text-base font-extrabold text-[#4A2C1D]">2 Skema Template Form Penilaian Pos</h3>
                    <p class="text-xs text-slate-500">Pilih format unduhan mandiri (PDF/A4 Tabel) atau blanko kartu individual yang disediakan panitia pada Hari-H.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ $formUrls['pdf'] }}" class="inline-flex h-9 items-center rounded-full bg-[#4A2C1D] px-4 text-xs font-bold text-white hover:bg-[#3B2114]">Unduh PDF Blanko</a>
                    <a href="{{ $formUrls['rekap'] }}" target="_blank" class="inline-flex h-9 items-center rounded-full border border-black/15 bg-white px-4 text-xs font-bold text-[#4A2C1D] hover:bg-[#FAF7F4]">Cetak Rekap Pos</a>
                    <a href="{{ $formUrls['kartu'] }}" target="_blank" class="inline-flex h-9 items-center rounded-full bg-[#F59E0B] px-4 text-xs font-bold text-[#24130A] hover:bg-[#FCD34D]">Cetak Kartu Per Regu</a>
                </div>
            </div>
        </section>

        {{-- Daftar Indikator Rubrik + Simulasi Kalibrasi Skor --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs lg:col-span-7">
                <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
                <div class="border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4">
                    <h3 class="text-base font-extrabold text-[#4A2C1D]">Standar Rubrik Penilaian ({{ count($criteria) }} Indikator)</h3>
                    <p class="text-xs text-slate-500">Sistem menolak input di luar rentang Min–Max setiap indikator untuk menjaga objektivitas antar juri.</p>
                </div>
                <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-2">
                    @foreach ($criteria as $c)
                        <div class="rounded-2xl border border-black/[0.08] bg-[#FCFBF9] p-5 text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-full bg-[#4A2C1D] px-3 py-1 text-[11px] font-bold text-[#FCD34D]">Bobot {{ (int) round($c['weight'] * 100) }}%</span>
                                <span class="font-bold tabular-nums text-[#B45309]">Rentang {{ (int) $c['min_score'] }} – {{ (int) $c['max_score'] }}</span>
                            </div>
                            <p class="mt-3 text-sm font-bold text-[#1E293B]">{{ $c['name'] }}</p>
                            <p class="mt-1 leading-relaxed text-slate-500">{{ $c['description'] ?: 'Penilaian mengacu pada Petunjuk Teknis LT-IV Aceh.' }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Kalkulator Kalibrasi Rubrik --}}
            <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs lg:col-span-5">
                <div class="border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4">
                    <h3 class="text-base font-extrabold text-[#4A2C1D]">Simulasi Kalibrasi Pembobotan</h3>
                    <p class="text-xs text-slate-500">Uji perhitungan skor mentah ke nilai terbobot sebelum melakukan penilaian lapangan.</p>
                </div>
                <div class="space-y-3 p-6 text-xs">
                    @foreach ($criteria as $c)
                        <div class="rounded-xl border border-black/[0.07] bg-[#FCFBF9] p-3">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-[#1E293B]">{{ $c['name'] }}</span>
                                <span class="font-extrabold tabular-nums text-[#4A2C1D]" x-text="simValues[{{ $c['id'] }}]"></span>
                            </div>
                            <input type="range" min="{{ $c['min_score'] }}" max="{{ $c['max_score'] }}" step="0.5" x-model="simValues[{{ $c['id'] }}]" class="mt-2 w-full accent-[#4A2C1D]">
                        </div>
                    @endforeach

                    <div>
                        <label class="block font-bold text-slate-700">Simulasi Pengurangan Penalti</label>
                        <input type="number" min="0" max="50" step="0.5" x-model="simPenalty" class="mt-1 h-9 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-bold tabular-nums text-[#1E293B]">
                    </div>

                    <div class="flex items-center justify-between rounded-2xl border border-[#D97706]/30 bg-amber-50 px-4 py-3">
                        <span class="font-bold text-[#92400E]">Hasil Simulasi Nilai Akhir</span>
                        <span class="text-xl font-extrabold tabular-nums text-[#4A2C1D]" x-text="simulatedTotal"></span>
                    </div>
                </div>
            </section>
        </div>

        {{-- Aturan Anti-Bias & Jendela Waktu --}}
        <section class="rounded-[26px] border border-black/[0.08] bg-white p-6 shadow-xs">
            <h3 class="text-base font-extrabold text-[#4A2C1D]">Panduan Pos &amp; Ketentuan Anti-Bias</h3>
            <div class="mt-4 grid grid-cols-1 gap-4 text-xs sm:grid-cols-3">
                <div class="rounded-2xl border border-black/[0.07] bg-[#FAF8F5] p-4">
                    <p class="font-bold text-[#4A2C1D]">1. Penilaian Kode Regu</p>
                    <p class="mt-1 leading-relaxed text-slate-600">Dewan juri hanya melihat Kode Regu tanpa nama sekolah atau kabupaten untuk menjaga netralitas penuh.</p>
                </div>
                <div class="rounded-2xl border border-black/[0.07] bg-[#FAF8F5] p-4">
                    <p class="font-bold text-[#4A2C1D]">2. Independensi Antar Juri</p>
                    <p class="mt-1 leading-relaxed text-slate-600">Nilai yang Anda masukkan bersifat rahasia bagi juri lain hingga seluruh juri menuntaskan pengisian.</p>
                </div>
                <div class="rounded-2xl border border-black/[0.07] bg-[#FAF8F5] p-4">
                    <p class="font-bold text-[#4A2C1D]">3. Penguncian Waktu &amp; Foto</p>
                    <p class="mt-1 leading-relaxed text-slate-600">Setelah batas jendela berakhir, form terkunci otomatis. Hanya Admin IT yang dapat membuka kembali atau melakukan override darurat.</p>
                </div>
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function juriRubrikSimulator() {
        const criteria = @json($criteriaPayload);
        const initial = {};
        for (const c of criteria) {
            initial[c.id] = Math.round(((Number(c.min_score) + Number(c.max_score)) / 2) * 10) / 10;
        }

        return {
            simValues: initial,
            simPenalty: 0,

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
                const gross = weighted / weightSum;
                return Math.max(0, gross - (parseFloat(this.simPenalty) || 0)).toFixed(2);
            }
        };
    }
</script>
@endpush
