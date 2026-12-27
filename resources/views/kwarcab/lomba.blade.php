@extends('layouts.kwarcab')

@section('title', 'Informasi Lomba · ' . $kwarcabTitle)
@section('page-heading', 'Informasi Lomba')

@section('content')
@php
    $mappedComps = $competitions->map(function ($c) {
        $startWib = $c->start_at?->copy()->timezone('Asia/Jakarta');
        $endWib = $c->end_at?->copy()->timezone('Asia/Jakarta');

        if ($startWib && $endWib) {
            $scheduleLabel = $startWib->translatedFormat('j F Y') . ' · ' . $startWib->format('H:i') . '–' . $endWib->format('H:i') . ' WIB';
        } elseif ($startWib) {
            $scheduleLabel = $startWib->translatedFormat('j F Y') . ' · ' . $startWib->format('H:i') . ' WIB';
        } elseif ($c->day_number) {
            $scheduleLabel = 'Hari ' . $c->day_number . ' · Waktu menyusul';
        } else {
            $scheduleLabel = 'Menyusul';
        }

        return [
            'id' => $c->id,
            'code' => $c->code,
            'name' => $c->name,
            'day_number' => $c->day_number ? (int) $c->day_number : null,
            'day_label' => $c->day_number ? 'Hari ' . $c->day_number : 'Jadwal menyusul',
            'schedule_label' => $scheduleLabel,
            'location_post' => $c->location_post ?: 'Menyusul',
            'pic_name' => $c->pic_name ?: 'Belum ditetapkan',
            'pic_phone' => $c->pic_phone ?: null,
            'description' => $c->description,
            'instructions' => $c->instructions,
            'juknis_url' => route('perlombaan.juknis', $c),
            'rubrik_url' => route('perlombaan.rubrik', $c),
            'criteria' => $c->rubricCriteria->map(fn ($r) => [
                'id' => $r->id,
                'name' => $r->name,
                'min_score' => $r->min_score,
                'max_score' => $r->max_score,
                'weight_percent' => (int) round($r->weight * 100),
            ])->values()->all(),
        ];
    })->values()->all();

    $availableDays = $competitions
        ->pluck('day_number')
        ->filter(fn ($d) => $d !== null && $d !== '')
        ->map(fn ($d) => (int) $d)
        ->unique()
        ->sort()
        ->values()
        ->all();
@endphp

<div x-data="kwarcabLombaPage()" class="space-y-6 font-[Figtree]">

    {{-- HERO RINGKAS --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_45px_-26px_rgba(36,19,10,0.4)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="px-6 py-5 sm:px-7">
            <h2 class="truncate font-display text-2xl font-bold tracking-tight text-white">
                Informasi Lomba &amp; Juknis
            </h2>
            <p class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs font-medium text-amber-100/85">
                <span>{{ $kwarcabTitle }}</span>
                <span aria-hidden="true">·</span>
                <span>{{ $competitions->count() }} Mata Lomba Resmi LT-IV Aceh</span>
            </p>
        </div>
    </section>

    {{-- DAFTAR MATA LOMBA --}}
    <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="flex flex-col gap-3.5 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h3 class="font-display text-base font-bold text-[#3B2114]">Daftar Mata Lomba</h3>
                <p class="mt-0.5 text-xs font-normal text-slate-600" x-show="competitions.length > 0">
                    Menampilkan <span class="font-semibold tabular-nums text-[#2E1A0F]" x-text="filteredCompetitions.length"></span> dari <span class="font-semibold tabular-nums text-[#2E1A0F]" x-text="competitions.length"></span> lomba
                </p>
            </div>

            <div class="flex flex-col gap-2.5 sm:flex-row sm:items-center" x-show="competitions.length > 0">
                @if (count($availableDays) > 0)
                    <div class="inline-flex flex-wrap items-center gap-1 rounded-xl border border-[#E7DDD3] bg-white p-1">
                        <button
                            type="button"
                            @click="dayFilter = 0"
                            class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                            :class="dayFilter === 0 ? 'bg-[#4A2C1D] text-white' : 'text-slate-700 hover:bg-[#FAF8F5]'"
                        >
                            Semua
                        </button>
                        <template x-for="d in availableDays" :key="'kld-' + d">
                            <button
                                type="button"
                                @click="dayFilter = d"
                                class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                                :class="dayFilter === d ? 'bg-[#4A2C1D] text-white' : 'text-slate-700 hover:bg-[#FAF8F5]'"
                                x-text="'Hari ' + d"
                            ></button>
                        </template>
                    </div>
                @endif

                <div class="relative w-full sm:w-64">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.3-4.3"></path>
                    </svg>
                    <input
                        type="text"
                        x-model="search"
                        placeholder="Cari kode, nama lomba, lokasi, atau PIC..."
                        class="h-10 w-full rounded-xl border border-[#D8C9BA] bg-white pl-9 pr-3 text-xs font-medium text-[#2E1A0F] placeholder:text-slate-400 focus:border-[#4A2C1D] focus:outline-none sm:h-9"
                    >
                </div>
            </div>
        </div>

        {{-- EMPTY STATE: BELUM ADA LOMBA --}}
        <template x-if="competitions.length === 0">
            <div class="px-6 py-12 text-center">
                <p class="font-display text-sm font-bold text-[#2E1A0F]">Daftar Mata Lomba Belum Dipublikasikan</p>
                <p class="mx-auto mt-1 max-w-md text-xs font-normal text-slate-500">Daftar lomba, jadwal, dan dokumen juknis resmi sedang disiapkan oleh panitia Kwarda Aceh.</p>
            </div>
        </template>

        {{-- EMPTY STATE: PENCARIAN TIDAK COCOK --}}
        <template x-if="competitions.length > 0 && filteredCompetitions.length === 0">
            <div class="px-6 py-12 text-center">
                <p class="font-display text-sm font-bold text-[#2E1A0F]">Mata lomba tidak ditemukan</p>
                <p class="mx-auto mt-1 max-w-md text-xs font-normal text-slate-500">Coba ubah filter hari atau gunakan kata kunci pencarian lainnya.</p>
                <button
                    type="button"
                    @click="resetFilters()"
                    class="mt-4 inline-flex h-9 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-4 text-xs font-semibold text-[#4A2C1D] transition hover:bg-[#FAF8F5]"
                >
                    Reset Pencarian
                </button>
            </div>
        </template>

        {{-- GRID KARTU LOMBA --}}
        <div x-show="filteredCompetitions.length > 0" class="grid grid-cols-1 gap-4 p-4 sm:p-6 md:grid-cols-2">
            <template x-for="c in filteredCompetitions" :key="'klc-' + c.id">
                <article class="flex flex-col justify-between rounded-2xl border border-[#E7DDD3] bg-[#FCFBF9] p-5 transition hover:border-[#D97706] hover:bg-white hover:shadow-xs">
                    <div>
                        <div class="flex items-start gap-3.5">
                            <div class="min-w-0">
                                <h4 class="font-display text-base font-bold leading-snug text-[#2E1A0F]" x-text="c.name"></h4>
                            </div>
                        </div>

                        <dl class="mt-2 space-y-1.5 border-t border-[#EFE6DC] pt-3.5 text-xs">
                            <div class="flex gap-2">
                                <dt class="w-14 shrink-0 font-medium text-slate-500">Waktu</dt>
                                <dd class="min-w-0 font-semibold text-[#2E1A0F]" x-text="c.schedule_label"></dd>
                            </div>
                            <div class="flex gap-2">
                                <dt class="w-14 shrink-0 font-medium text-slate-500">Lokasi</dt>
                                <dd class="min-w-0 font-semibold text-[#2E1A0F]" x-text="c.location_post"></dd>
                            </div>
                            <div class="flex gap-2">
                                <dt class="w-14 shrink-0 font-medium text-slate-500">PIC</dt>
                                <dd class="min-w-0 font-semibold text-[#4A2C1D]">
                                    <span x-text="c.pic_name"></span>
                                    <span x-show="c.pic_phone" class="font-medium text-slate-500" x-text="' · ' + c.pic_phone"></span>
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-4 flex flex-col gap-3 border-t border-[#EFE6DC] pt-3.5 sm:flex-row sm:items-center sm:justify-between">
                        <span
                            class="text-xs font-medium text-slate-600"
                            x-text="c.criteria.length > 0 ? c.criteria.length + ' indikator penilaian' : 'Rubrik menyusul'"
                        ></span>

                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                            <button
                                type="button"
                                @click="openRubricModal(c)"
                                class="inline-flex h-9 w-full cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-3.5 text-xs font-semibold text-[#4A2C1D] transition hover:border-[#4A2C1D] hover:bg-[#FAF8F5] sm:w-auto"
                            >
                                Lihat Rubrik
                            </button>
                            <a
                                :href="c.juknis_url"
                                class="inline-flex h-9 w-full items-center justify-center gap-1.5 rounded-xl bg-[#4A2C1D] px-3.5 text-xs font-semibold text-white transition hover:bg-[#3B2114] sm:w-auto"
                            >
                                <svg class="h-3.5 w-3.5 shrink-0 text-[#FCD34D]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" x2="12" y1="15" y2="3"></line>
                                </svg>
                                <span>Unduh Juknis</span>
                            </a>
                        </div>
                    </div>
                </article>
            </template>
        </div>
    </section>

    {{-- MODAL RUBRIK & PANDUAN LOMBA (GAYA KWARDA / MACOS SHEET) --}}
    <template x-teleport="body">
        <div
            x-show="rubricModalOpen"
            x-cloak
            class="fixed inset-0 z-[55] flex items-center justify-center bg-[#24130A]/55 p-3 backdrop-blur-sm sm:p-6"
            @click.self="rubricModalOpen = false"
            @keydown.escape.window="rubricModalOpen = false"
        >
            <template x-if="activeComp">
                <div
                    role="dialog"
                    aria-modal="true"
                    class="flex max-h-[calc(100dvh-2rem)] min-h-0 w-full max-w-lg flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-[#F7F4F0] shadow-2xl"
                >
                    <div class="flex shrink-0 items-center justify-between gap-3 border-b border-[#E7DDD3] bg-white px-5 py-3.5 sm:px-6">
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7A523B]" x-text="activeComp.code + ' · ' + activeComp.day_label"></p>
                            <h3 class="truncate font-display text-lg font-bold tracking-tight text-[#3B2114]" x-text="activeComp.name"></h3>
                        </div>
                        <button
                            type="button"
                            @click="rubricModalOpen = false"
                            aria-label="Tutup modal rubrik"
                            class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#EDE7E0] text-[#4A2C1D] transition hover:bg-[#E2D6CA]"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 6 6 18"></path>
                                <path d="m6 6 12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="min-h-0 flex-1 space-y-4 overflow-y-auto overscroll-contain p-4 text-xs sm:p-5">
                        <dl class="grid grid-cols-1 gap-3 rounded-[22px] border border-[#E7DDD3] bg-white p-4 shadow-xs sm:grid-cols-3">
                            <div>
                                <dt class="text-[11px] font-medium text-slate-500">Waktu</dt>
                                <dd class="mt-0.5 font-semibold text-[#2E1A0F]" x-text="activeComp.schedule_label"></dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-medium text-slate-500">Lokasi</dt>
                                <dd class="mt-0.5 font-semibold text-[#2E1A0F]" x-text="activeComp.location_post"></dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-medium text-slate-500">PIC</dt>
                                <dd class="mt-0.5 font-semibold text-[#4A2C1D]" x-text="activeComp.pic_name"></dd>
                            </div>
                        </dl>

                        <div class="rounded-[22px] border border-[#E7DDD3] bg-white p-4 shadow-xs">
                            <p class="font-display text-xs font-bold text-[#3B2114]">Instruksi &amp; Kelengkapan Regu</p>
                            <p
                                class="mt-1.5 whitespace-pre-line font-normal leading-relaxed text-slate-700"
                                x-text="activeComp.instructions || activeComp.description || 'Instruksi teknis resmi akan diumumkan bersama juknis final dari Kwarda Aceh.'"
                            ></p>
                        </div>

                        <div class="rounded-[22px] border border-[#E7DDD3] bg-white p-4 shadow-xs">
                            <p class="mb-2 font-display text-xs font-bold text-[#3B2114]">Indikator Rubrik Penilaian</p>
                            <template x-if="activeComp.criteria.length > 0">
                                <div class="divide-y divide-[#EFE6DC] overflow-hidden rounded-xl border border-[#E7DDD3]">
                                    <template x-for="cr in activeComp.criteria" :key="'krc-' + cr.id">
                                        <div class="flex items-center justify-between gap-3 bg-[#FCFBF9] px-4 py-2.5">
                                            <span class="font-semibold text-[#2E1A0F]" x-text="cr.name"></span>
                                            <span
                                                class="shrink-0 font-semibold tabular-nums text-[#7A523B]"
                                                x-text="cr.min_score + '–' + cr.max_score + ' (' + cr.weight_percent + '%)'"
                                            ></span>
                                        </div>
                                    </template>
                                </div>
                            </template>
                            <template x-if="activeComp.criteria.length === 0">
                                <div class="rounded-xl border border-dashed border-[#D8C9BA] bg-[#FCFBF9] px-4 py-5 text-center text-xs font-normal text-slate-500">
                                    Indikator rubrik penilaian untuk mata lomba ini sedang disiapkan.
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="flex shrink-0 flex-col gap-2 border-t border-[#E7DDD3] bg-white px-5 py-3.5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                            <a
                                :href="activeComp.rubrik_url"
                                class="inline-flex h-9 w-full items-center justify-center gap-1.5 rounded-xl border border-[#D8C9BA] bg-white px-3.5 text-xs font-semibold text-[#4A2C1D] transition hover:border-[#4A2C1D] hover:bg-[#FAF8F5] sm:w-auto"
                            >
                                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" x2="12" y1="15" y2="3"></line>
                                </svg>
                                <span>Unduh Rubrik PDF</span>
                            </a>
                            <a
                                :href="activeComp.juknis_url"
                                class="inline-flex h-9 w-full items-center justify-center gap-1.5 rounded-xl bg-[#4A2C1D] px-3.5 text-xs font-semibold text-white transition hover:bg-[#3B2114] sm:w-auto"
                            >
                                <svg class="h-3.5 w-3.5 shrink-0 text-[#FCD34D]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" x2="12" y1="15" y2="3"></line>
                                </svg>
                                <span>Unduh Juknis</span>
                            </a>
                        </div>
                        <button
                            type="button"
                            @click="rubricModalOpen = false"
                            class="inline-flex h-9 w-full cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-4 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 sm:w-auto"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </template>
</div>
@endsection

@push('scripts')
<script>
    function kwarcabLombaPage() {
        return {
            dayFilter: 0,
            search: '',
            availableDays: @json($availableDays),
            competitions: @json($mappedComps),
            rubricModalOpen: false,
            activeComp: null,

            get filteredCompetitions() {
                const q = this.search.trim().toLowerCase();
                return this.competitions.filter((c) => {
                    if (this.dayFilter !== 0 && c.day_number !== this.dayFilter) {
                        return false;
                    }
                    if (!q) {
                        return true;
                    }
                    return (c.code || '').toLowerCase().includes(q)
                        || (c.name || '').toLowerCase().includes(q)
                        || (c.location_post || '').toLowerCase().includes(q)
                        || (c.pic_name || '').toLowerCase().includes(q);
                });
            },

            resetFilters() {
                this.dayFilter = 0;
                this.search = '';
            },

            openRubricModal(c) {
                this.activeComp = c;
                this.rubricModalOpen = true;
            },
        };
    }
</script>
@endpush
