@extends('layouts.kwarcab')

@section('title', 'Informasi Perlombaan · ' . $kwarcabTitle)
@section('page-heading', 'Informasi Perlombaan')

@section('content')
@php
    $mappedComps = $competitions->map(fn ($c) => [
        'id' => $c->id,
        'code' => $c->code,
        'name' => $c->name,
        'day_number' => $c->day_number,
        'date_label' => $c->start_at?->timezone('Asia/Jakarta')->translatedFormat('j F Y') ?? ('Hari ' . $c->day_number),
        'time_label' => ($c->start_at?->format('H:i') ?? '08:00') . '–' . ($c->end_at?->format('H:i') ?? '10:00') . ' WIB',
        'location_post' => $c->location_post,
        'pic_name' => $c->pic_name,
        'instructions' => $c->instructions,
        'required_docs' => $c->required_docs ?? [],
        'criteria' => $c->rubricCriteria->map(fn ($r) => [
            'id' => $r->id,
            'name' => $r->name,
            'min_score' => $r->min_score,
            'max_score' => $r->max_score,
            'weight_percent' => (int) round($r->weight * 100),
        ])->values()->all(),
    ])->values()->all();
@endphp
<div x-data="kwarcabLombaPage()" class="space-y-5 font-[Figtree]">

    {{-- HERO GAYA DEWAN JURI (TANPA LABEL DI ATAS JUDUL) + SWITCHER PUTRA / PUTRI --}}
    <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_20px_48px_-26px_rgba(36,19,10,0.45)] sm:rounded-[24px]">
        <div class="h-1 w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

        <div class="px-4 py-5 sm:px-7 sm:py-6">
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                <div class="min-w-0">
                    <h2 class="font-display text-xl font-bold leading-tight tracking-tight text-white sm:text-[1.95rem]">
                        Informasi Perlombaan dan Juknis Lomba
                    </h2>
                    <p class="mt-1.5 text-sm font-medium text-amber-100/90">
                        {{ $kwarcabTitle }} · {{ $competitions->count() }} mata lomba resmi LT-IV Aceh diikuti otomatis oleh Regu Putra &amp; Putri.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- DAFTAR MATA LOMBA & RUBRIK PENILAIAN --}}
    <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-white shadow-xs sm:rounded-[24px]">
        <div class="h-1 w-full bg-[#4A2C1D]"></div>
        <div class="flex flex-col justify-between gap-3 border-b border-[#E7DDD1] bg-[#FAF6F0] px-4 py-4 sm:flex-row sm:items-center sm:px-6">
            <div class="inline-flex flex-wrap gap-1 rounded-xl border border-slate-200 bg-white p-1">
                <template x-for="d in [0,1,2,3,4]" :key="'kld-'+d">
                    <button type="button" @click="dayFilter = d" class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-bold transition" :class="dayFilter === d ? 'bg-[#4A2C1D] text-white' : 'text-slate-700 hover:bg-[#FAF8F5]'" x-text="d === 0 ? 'Semua' : 'Hari ' + d"></button>
                </template>
            </div>
            <div class="relative w-full sm:w-64">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-500"></i>
                <input type="text" x-model="search" placeholder="Cari lomba atau lokasi pos..." class="h-10 w-full rounded-xl border border-slate-300 bg-white pl-8.5 pr-3 text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:border-[#4A2C1D] focus:outline-none sm:h-9 sm:text-xs">
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3.5 p-4 sm:gap-4 sm:p-6 md:grid-cols-2">
            <template x-for="c in filteredCompetitions" :key="'klc-'+c.id">
                <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-[#FAF8F5] p-4 sm:p-5">
                    <div>
                        <p class="text-[11px] font-bold text-[#92400E]" x-text="'Hari ' + c.day_number + ' · ' + c.date_label"></p>
                        <h3 class="mt-1 text-base font-extrabold text-slate-900" x-text="c.code + ' — ' + c.name"></h3>
                        <div class="mt-2.5 space-y-1 text-xs font-medium text-slate-700">
                            <p>Waktu: <strong class="text-slate-900" x-text="c.time_label"></strong></p>
                            <p>Lokasi: <strong class="text-slate-900" x-text="c.location_post"></strong></p>
                            <p>PIC: <strong class="text-[#4A2C1D]" x-text="c.pic_name || 'Panitia Lapangan'"></strong></p>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-between gap-2 border-t border-slate-200 pt-3">
                        <span class="text-[11px] font-bold text-slate-600" x-text="c.criteria.length + ' indikator penilaian'"></span>
                        <button type="button" @click="openRubricModal(c)" class="inline-flex h-9 cursor-pointer items-center rounded-xl bg-[#4A2C1D] px-4 text-xs font-bold text-white transition hover:bg-[#3B2114]">
                            Lihat Rubrik
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </section>

    {{-- MODAL RUBRIK LOMBA --}}
    <div x-show="rubricModalOpen" x-cloak class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/60 p-0 backdrop-blur-xs sm:items-center sm:p-4" @keydown.escape.window="rubricModalOpen = false">
        <template x-if="activeComp">
            <div @click.outside="rubricModalOpen = false" class="flex max-h-[90dvh] w-full max-w-lg flex-col overflow-hidden rounded-t-[24px] bg-white shadow-2xl sm:rounded-[26px]">
                <div class="flex shrink-0 items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-5 py-4 text-white">
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold text-[#FCD34D]" x-text="activeComp.code + ' · Hari ' + activeComp.day_number"></p>
                        <h3 class="truncate text-base font-extrabold text-white" x-text="activeComp.name"></h3>
                    </div>
                    <button type="button" @click="rubricModalOpen = false" class="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-xl bg-white/15 text-white hover:bg-white/25"><i data-lucide="x" class="h-5 w-5"></i></button>
                </div>
                <div class="flex-1 space-y-4 overflow-y-auto p-5 text-xs">
                    <div class="rounded-2xl border border-[#E7DDD1] bg-[#FAF6F0] p-4">
                        <p class="font-bold text-[#4A2C1D]">Instruksi &amp; Kelengkapan Regu</p>
                        <p class="mt-1 leading-relaxed text-slate-700" x-text="activeComp.instructions || '-'"></p>
                    </div>
                    <div>
                        <p class="mb-2 font-bold text-[#4A2C1D]">Indikator Rubrik Penilaian</p>
                        <div class="divide-y divide-slate-200 overflow-hidden rounded-2xl border border-slate-200">
                            <template x-for="cr in activeComp.criteria" :key="'krc-'+cr.id">
                                <div class="flex items-center justify-between gap-2 bg-white px-4 py-3">
                                    <span class="font-semibold text-slate-900" x-text="cr.name"></span>
                                    <span class="shrink-0 font-bold tabular-nums text-[#92400E]" x-text="cr.min_score + '–' + cr.max_score + ' (' + cr.weight_percent + '%)'"></span>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
                <div class="flex shrink-0 justify-end border-t border-slate-200 bg-[#FAF8F5] px-5 py-3.5">
                    <button type="button" @click="rubricModalOpen = false" class="h-10 w-full cursor-pointer rounded-xl bg-[#4A2C1D] px-5 text-xs font-bold text-white sm:w-auto">Tutup</button>
                </div>
            </div>
        </template>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function kwarcabLombaPage() {
        return {
            resultTab: 'putra',
            dayFilter: 0,
            search: '',
            competitions: @json($mappedComps),
            rubricModalOpen: false,
            activeComp: null,

            get filteredCompetitions() {
                const q = this.search.trim().toLowerCase();
                return this.competitions.filter((c) => {
                    if (this.dayFilter !== 0 && c.day_number !== this.dayFilter) return false;
                    if (!q) return true;
                    return c.code.toLowerCase().includes(q)
                        || c.name.toLowerCase().includes(q)
                        || c.location_post.toLowerCase().includes(q);
                });
            },

            openRubricModal(c) {
                this.activeComp = c;
                this.rubricModalOpen = true;
            }
        };
    }
</script>
@endpush
