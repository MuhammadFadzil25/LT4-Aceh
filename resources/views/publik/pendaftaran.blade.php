@extends('layouts.layout')
@section('title', 'LT4-Aceh | Pendaftaran')
@section('meta_description', 'Ketentuan resmi pendaftaran kontingen Kwartir Cabang, alur pengiriman berkas regu, dan unduhan template administrasi LT-IV Aceh.')

@section('content')
@php
    $isOpen = (bool) ($registrationWindow['open'] ?? false);
    $statusLabel = $registrationWindow['status_label'] ?? ($isOpen ? 'Pendaftaran Dibuka' : 'Pendaftaran Ditutup');
@endphp

<div x-data="lt4Pendaftaran()" x-init="init()" class="bg-white">

    {{-- HERO RINGKAS RATA TENGAH --}}
    <section class="relative flex min-h-[280px] items-center justify-center overflow-hidden bg-[#24130A] sm:min-h-[320px]">
        <div class="absolute inset-0">
            <img src="{{ asset('images/gallery/seulawah-gerbang-utama.webp') }}" alt="Gerbang Utama Seulawah Scout Camp" width="1200" height="675" fetchpriority="high" decoding="async" class="h-full w-full object-cover object-center">
        </div>
        <div class="absolute inset-0 z-10" style="background: linear-gradient(180deg, rgba(36, 19, 10, 0.80) 0%, rgba(46, 26, 15, 0.72) 55%, rgba(30, 16, 8, 0.86) 100%);"></div>
        <div class="pointer-events-none absolute -right-20 top-8 z-10 h-64 w-64 rounded-full bg-[#F59E0B]/18 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-20 top-1/3 z-10 h-64 w-64 rounded-full bg-[#B51F20]/18 blur-3xl"></div>

        <div class="relative z-20 mx-auto flex max-w-4xl flex-col items-center px-4 py-16 text-center sm:px-6 sm:py-20 lg:py-24">
            <h1 class="font-display text-3xl font-bold leading-tight tracking-[-0.02em] text-white sm:text-5xl">
                Pendaftaran LT-IV Aceh
            </h1>

            <div class="mt-4 inline-flex flex-wrap items-center justify-center gap-2 rounded-full border px-4 py-1 text-xs font-semibold tracking-wide backdrop-blur-md {{ $isOpen ? 'border-[#F59E0B]/45 bg-[#F59E0B]/20 text-[#FDE68A]' : 'border-red-300/45 bg-red-500/20 text-red-100' }}">
                <i data-lucide="calendar" class="h-3.5 w-3.5 {{ $isOpen ? 'text-[#F59E0B]' : 'text-red-200' }}"></i>
                <span>{{ $statusLabel }}</span>
                <span class="opacity-60">&middot;</span>
                <span>{{ $registrationPeriodShort }}</span>
            </div>
        </div>

        <div class="pointer-events-none absolute inset-x-0 bottom-0 z-20 h-[3px]" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
    </section>

    {{-- BAGIAN 1: KETENTUAN KONTINGEN (WARM SAND-GOLD METRIC DECK) --}}
    <section class="border-y border-[#E6D5C3] bg-gradient-to-b from-[#F4E7D8] via-[#FAF3EA] to-[#FDF9F4] py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="max-w-2xl">
                <h2 class="font-display text-2xl font-bold leading-tight tracking-[-0.02em] text-[#2E1A0F] sm:text-3xl">
                    Ketentuan Resmi <span class="text-[#B51F20]">Kontingen Kwarcab</span>
                </h2>
            </div>

            <div data-reveal data-reveal-delay="1" class="lt4-card-elevated mt-7 overflow-hidden rounded-[24px] border border-[#E6D5C3] bg-white">
                <div class="grid grid-cols-2 divide-y divide-[#EFE6DC] sm:divide-y-0 lg:grid-cols-4 lg:divide-x">
                    <div class="bg-gradient-to-b from-[#F9F1E8] via-white to-white px-6 py-6 sm:px-7">
                        <p class="mt-1 font-display text-4xl font-bold leading-none tracking-[-0.03em] tabular-nums text-[#2E1A0F] sm:text-[2.75rem]">2</p>
                        <p class="mt-2.5 text-sm font-semibold text-[#2E1A0F]">Regu per Kwarcab</p>
                        <p class="mt-0.5 text-xs font-normal text-[#6B5B4E]">1 Putra &amp; 1 Putri</p>
                    </div>

                    <div class="bg-gradient-to-b from-[#FEF2F2] via-white to-white px-6 py-6 sm:px-7">
                        <p class="mt-1 font-display text-4xl font-bold leading-none tracking-[-0.03em] tabular-nums text-[#B51F20] sm:text-[2.75rem]">8</p>
                        <p class="mt-2.5 text-sm font-semibold text-[#2E1A0F]">Anggota per Regu</p>
                        <p class="mt-0.5 text-xs font-normal text-[#6B5B4E]">6 Inti (PINRU) + 2 Cadangan</p>
                    </div>

                    <div class="bg-gradient-to-b from-[#ECFDF5] via-white to-white px-6 py-6 sm:px-7">
                        <p class="mt-1 font-display text-4xl font-bold leading-none tracking-[-0.03em] tabular-nums text-[#15803D] sm:text-[2.75rem]">{{ $activeEvent->min_age_years ?? 11 }}–{{ $activeEvent->max_age_years ?? 15 }}</p>
                        <p class="mt-2.5 text-sm font-semibold text-[#2E1A0F]">Tahun Usia</p>
                        <p class="mt-0.5 text-xs font-normal text-[#6B5B4E]">Penggalang Aktif &middot; Cek Akta</p>
                    </div>

                    <div class="bg-gradient-to-b from-[#FFFBEB] via-white to-white px-6 py-6 sm:px-7">
                        <p class="mt-1 font-display text-4xl font-bold leading-none tracking-[-0.03em] tabular-nums text-[#B45309] sm:text-[2.75rem]">4</p>
                        <p class="mt-2.5 text-sm font-semibold text-[#2E1A0F]">Pendamping Kontingen</p>
                        <p class="mt-0.5 text-xs font-normal text-[#6B5B4E]">2 Pinkoncab &amp; 2 Bindamping</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- BAGIAN 2: DOKUMEN WAJIB & TEMPLATE RESMI (DIATAS STANDAR KELENGKAPAN AGAR MUDAH DIUNDUH) --}}
    <section id="dokumen-template" class="scroll-mt-20 bg-gradient-to-b from-white via-[#FFFDF9] to-[#FAF4EC] py-14 sm:py-16">
        <div data-reveal class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <h2 class="font-display text-2xl font-bold tracking-[-0.02em] text-[#2E1A0F] sm:text-3xl">
                    Dokumen Wajib &amp; Template Resmi
                </h2>
                @if($templates->isNotEmpty())
                    <p class="text-xs font-medium text-[#6B5B4E]">
                        <strong class="font-semibold tabular-nums text-[#2E1A0F]">{{ $templates->count() }}</strong> berkas resmi siap diunduh
                    </p>
                @endif
            </div>

            @if($templates->isEmpty())
                <div class="mt-7 rounded-[24px] border border-dashed border-[#DFD2C5] bg-white px-6 py-14 text-center shadow-xs">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FAF3EA] text-[#B45309] ring-1 ring-[#E7DDD3]">
                        <i data-lucide="file-text" class="h-6 w-6"></i>
                    </span>
                    <h3 class="mt-4 font-display text-lg font-bold text-[#2E1A0F]">Template &amp; Dokumen Pendaftaran Belum Dipublikasikan</h3>
                    <p class="mx-auto mt-1.5 max-w-md text-sm font-normal text-[#6B5B4E]">
                        Petunjuk teknis dan formulir pendaftaran sedang disiapkan oleh Panitia Kwarda Aceh. Silakan cek secara berkala.
                    </p>
                </div>
            @else
                <div class="mt-7 grid grid-cols-1 gap-4 md:grid-cols-2">
                    @foreach($templates as $tpl)
                        <div class="lt4-smooth-card flex flex-col justify-between gap-4 rounded-[22px] border border-[#E7DDD3] bg-white p-5 shadow-xs hover:border-[#B51F20]/40 hover:shadow-md sm:flex-row sm:items-center">
                            <div class="flex min-w-0 items-start gap-3.5">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#FEF2F2] text-xs font-bold tabular-nums text-[#B51F20] ring-1 ring-[#B51F20]/15">
                                    {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2 text-[11px]">
                                        <span class="rounded-md bg-[#FAF3EA] px-2 py-0.5 font-semibold capitalize text-[#4A2C1D] ring-1 ring-[#E7DDD3]">{{ $tpl->category ?: 'Umum' }}</span>
                                        <span class="font-medium uppercase text-[#8C7A6B]">{{ strtoupper(pathinfo($tpl->file_path ?? '', PATHINFO_EXTENSION) ?: 'PDF') }}</span>
                                    </div>
                                    <h3 class="mt-1.5 text-sm font-semibold leading-snug text-[#2E1A0F]">{{ $tpl->title }}</h3>
                                    @if($tpl->description)
                                        <p class="mt-1 line-clamp-2 text-xs font-normal leading-relaxed text-[#6B5B4E]">{{ $tpl->description }}</p>
                                    @endif
                                </div>
                            </div>

                            <a href="{{ route('template.unduh', $tpl) }}" class="lt4-press inline-flex h-10 shrink-0 items-center justify-center gap-2 rounded-full bg-[#B51F20] px-4 text-xs font-semibold text-white transition hover:bg-[#8F1718]">
                                <i data-lucide="download" class="h-3.5 w-3.5"></i>
                                <span>Unduh Berkas</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- BAGIAN 3: STANDAR KELENGKAPAN BERKAS (MASTER-DETAIL 2 PANEL) --}}
    <section class="border-t border-[#EFE6DC] bg-white py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <h2 class="font-display text-2xl font-bold tracking-[-0.02em] text-[#2E1A0F] sm:text-3xl">
                    Standar Kelengkapan Berkas
                </h2>
                <p class="text-xs font-medium text-[#6B5B4E]">
                    Total <strong class="font-semibold tabular-nums text-[#2E1A0F]">{{ $totalRequiredDocs }}</strong> jenis dokumen pada {{ count($docLevels) }} level
                </p>
            </div>

            <div class="mt-6 grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
                {{-- Panel Kiri: Daftar Level Berkas --}}
                <aside class="lt4-card-elevated overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white lg:col-span-5">
                    <div class="flex items-center justify-between border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-3 text-[11px] font-semibold uppercase tracking-[0.08em] text-[#7A6A5C]">
                        <span>Level Berkas</span>
                        <span>Jumlah</span>
                    </div>

                    <div class="divide-y divide-[#F1EAE1]">
                        @foreach($docLevels as $idx => $lvl)
                            <button
                                type="button"
                                @click="docLevelIndex = {{ $idx }}"
                                class="group flex w-full cursor-pointer items-center gap-3.5 border-l-4 px-4.5 py-3.5 text-left transition-colors focus:outline-none"
                                :class="docLevelIndex === {{ $idx }}
                                    ? 'border-l-[#B51F20] bg-[#FEF5F2]'
                                    : 'border-l-transparent bg-white hover:bg-[#FAF7F3]'"
                            >
                                <span
                                    class="inline-flex h-9 w-11 shrink-0 items-center justify-center rounded-xl text-xs font-semibold tabular-nums transition"
                                    :class="docLevelIndex === {{ $idx }}
                                        ? 'bg-[#B51F20] text-white shadow-xs'
                                        : 'bg-[#FAF3EA] text-[#4A2C1D] ring-1 ring-[#E7DDD3] group-hover:bg-white'"
                                >{{ $lvl['step'] }}</span>

                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold tracking-[-0.01em] text-[#2E1A0F] group-hover:text-[#B51F20]">
                                        {{ $lvl['label'] }}
                                    </p>
                                    <p class="mt-0.5 truncate text-xs font-normal text-[#7A6A5C]">{{ $lvl['owner'] }}</p>
                                </div>

                                <span class="shrink-0 text-right text-xs font-medium tabular-nums text-[#6B5B4E]">
                                    {{ count($lvl['items']) }} Berkas
                                </span>
                            </button>
                        @endforeach
                    </div>
                </aside>

                {{-- Panel Kanan: Detail Berkas Wajib --}}
                <div class="lg:col-span-7 lg:sticky lg:top-24">
                    <template x-if="activeDocLevel">
                        <article :key="'doc-detail-' + activeDocLevel.step" class="lt4-card-elevated lt4-fade-swap overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-white">
                            <div class="h-1.5 w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

                            <div class="border-b border-[#EFE6DC] bg-gradient-to-br from-[#FAF6F1] via-white to-[#FFFBF6] p-6 sm:p-7">
                                <h3 class="font-display text-xl font-bold leading-tight tracking-[-0.02em] text-[#2E1A0F] sm:text-2xl" x-text="activeDocLevel.label"></h3>

                                <div class="mt-5 grid grid-cols-2 gap-3">
                                    <div class="rounded-xl border border-[#EFE6DC] bg-white px-4 py-3">
                                        <p class="text-[11px] font-medium text-[#7A6A5C]">Jumlah Berkas</p>
                                        <p class="mt-1 text-sm font-semibold tabular-nums text-[#2E1A0F]" x-text="activeDocLevel.items.length + ' Dokumen Wajib'"></p>
                                    </div>
                                    <div class="rounded-xl border border-[#EFE6DC] bg-white px-4 py-3">
                                        <p class="text-[11px] font-medium text-[#7A6A5C]">Penanggung Jawab</p>
                                        <p class="mt-1 truncate text-sm font-semibold text-[#2E1A0F]" x-text="activeDocLevel.owner"></p>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-5 p-6 sm:p-7">
                                <p class="text-sm font-normal leading-relaxed text-[#475569]" x-text="activeDocLevel.desc"></p>

                                <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                                    <template x-for="item in activeDocLevel.items" :key="item">
                                        <div class="flex items-center gap-2.5 rounded-xl border border-[#EFE6DC] bg-[#FCFBF9] px-4 py-3 text-sm font-medium text-[#2E1A0F]">
                                            <i data-lucide="check-circle-2" class="h-4 w-4 shrink-0 text-[#15803D]"></i>
                                            <span x-text="item"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </article>
                    </template>
                </div>
            </div>
        </div>
    </section>

    {{-- BAGIAN 4: ALUR PENDAFTARAN (DEEP WARM SCOUT COCOA ANCHOR — IDENTIK SECTION 4 BERANDA & BAGIAN 3 PERLOMBAAN) --}}
    <section class="relative overflow-hidden border-y border-[#4A2C1D] bg-gradient-to-br from-[#3B2114] via-[#2E190E] to-[#211109] text-white">
        <img src="{{ asset('images/gallery/seulawah-gerbang-utama.webp') }}" alt="" width="1200" height="675" loading="lazy" decoding="async" aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-[0.11]">
        <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-[#F59E0B]/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/4 h-72 w-72 rounded-full bg-[#B51F20]/20 blur-3xl"></div>

        <div data-reveal class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="max-w-2xl">
                <h2 class="font-display text-2xl font-bold leading-tight tracking-[-0.02em] text-white sm:text-3xl">
                    Alur Pendaftaran
                </h2>
            </div>

            <div class="mt-9">
                <div class="relative mb-5 hidden h-1.5 overflow-hidden rounded-full bg-white/15 sm:block">
                    <div
                        class="h-full rounded-full transition-all duration-300"
                        :style="'width: ' + ((flowIndex + 1) * 25) + '%; background: linear-gradient(90deg, #B51F20 0%, #F59E0B 55%, #FDE047 100%);'"
                    ></div>
                </div>

                <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                    <template x-for="(step, idx) in flowSteps" :key="'fs-' + idx">
                        <button
                            type="button"
                            @click="flowIndex = idx"
                            class="lt4-press lt4-smooth-card flex cursor-pointer items-center gap-3 rounded-2xl border px-3.5 py-3.5 text-left active:scale-[0.98] sm:px-4"
                            :class="flowIndex === idx
                                ? 'border-[#F59E0B]/70 bg-gradient-to-b from-[#C82324] to-[#991B1B] text-white shadow-[0_14px_30px_-10px_rgba(181,31,32,0.7)]'
                                : 'border-white/15 bg-white/[0.08] text-amber-50 backdrop-blur-sm hover:border-[#F59E0B]/50 hover:bg-white/[0.14]'"
                        >
                            <span
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-xs font-semibold tabular-nums transition"
                                :class="flowIndex === idx ? 'bg-[#F59E0B] text-[#24130A]' : 'bg-white/15 text-[#FCD34D]'"
                                x-text="step.step"
                            ></span>
                            <span class="min-w-0 truncate text-sm font-semibold" x-text="step.label"></span>
                        </button>
                    </template>
                </div>

                <template x-for="panel in [activeFlowStep]" :key="'fsp-' + flowIndex">
                    <div class="lt4-fade-swap relative mt-5 overflow-hidden rounded-[26px] border border-white/15 bg-white p-6 text-[#2E1A0F] shadow-[0_28px_70px_-24px_rgba(0,0,0,0.55)] sm:p-8">
                        <div class="absolute inset-x-0 top-0 h-[3px]" style="background: linear-gradient(90deg, #B51F20 0%, #F59E0B 100%);"></div>
                        <span class="pointer-events-none absolute right-6 top-3 select-none font-display text-7xl font-bold leading-none text-[#4A2C1D]/[0.05] sm:text-8xl" aria-hidden="true" x-text="panel.step"></span>
                        <div class="relative z-10 max-w-3xl">
                            <span class="inline-flex text-sm font-semibold uppercase tracking-wide text-[#2E1A0F]" x-text="'Tahap ' + panel.step + ' — ' + panel.label"></span>
                            <p class="mt-3.5 border-l-2 border-[#B51F20]/30 pl-4 text-base font-normal leading-relaxed text-[#334155] sm:text-[17px]" x-text="panel.desc"></p>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    function lt4Pendaftaran() {
        return {
            docLevelIndex: 0,
            flowIndex: 0,
            docLevels: @json($docLevels),
            flowSteps: @json($flowSteps),
            init() {
                this.$watch('docLevelIndex', () => this.$nextTick(() => window.refreshLucide?.()));
                this.$watch('flowIndex', () => this.$nextTick(() => window.refreshLucide?.()));
                this.$nextTick(() => window.refreshLucide?.());
            },
            get activeDocLevel() {
                return this.docLevels[this.docLevelIndex] || this.docLevels[0];
            },
            get activeFlowStep() {
                return this.flowSteps[this.flowIndex] || this.flowSteps[0];
            },
        };
    }
</script>
@endpush
