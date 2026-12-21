@extends('layouts.layout')
@section('title', 'LT4-Aceh | Perlombaan & Rubrik')

@section('content')
@php
    $categories = collect($scoreboardData)->pluck('category')->filter()->unique()->values()->all();
    $dayCounts = collect($scoreboardData)->groupBy('day_number')->map->count()->all();
@endphp

<div x-data="lt4Perlombaan()" x-init="init()" class="bg-white">

    {{-- HERO RINGKAS RATA TENGAH (GAYA BERANDA) --}}
    <section class="relative flex min-h-[340px] items-center justify-center overflow-hidden bg-[#24130A] sm:min-h-[380px]">
        <div class="absolute inset-0">
            <img src="{{ asset('images/gallery/seulawah-drone-panorama.jpg') }}" alt="Panorama Seulawah Scout Camp" class="h-full w-full object-cover object-center">
        </div>
        <div class="absolute inset-0 z-10" style="background: linear-gradient(180deg, rgba(36, 19, 10, 0.84) 0%, rgba(54, 30, 18, 0.66) 62%, rgba(74, 44, 29, 0.34) 85%, rgba(255, 255, 255, 0.98) 100%);"></div>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 z-10 h-24 bg-gradient-to-t from-white via-white/75 to-transparent"></div>
        <div class="pointer-events-none absolute -right-20 top-8 z-10 h-64 w-64 rounded-full bg-[#F59E0B]/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-20 top-1/3 z-10 h-64 w-64 rounded-full bg-[#B51F20]/20 blur-3xl"></div>

        <div class="relative z-20 mx-auto flex max-w-4xl flex-col items-center px-4 pb-12 pt-10 text-center sm:px-6 sm:pb-14 sm:pt-12">
            <div class="mb-3 inline-flex items-center gap-3 text-[10px] font-bold uppercase tracking-[0.22em] text-amber-100/85 sm:text-[11px]">
                <span class="h-px w-6 bg-amber-200/45" aria-hidden="true"></span>
                <span>Kwartir Daerah Aceh &middot; 2027</span>
                <span class="h-px w-6 bg-amber-200/45" aria-hidden="true"></span>
            </div>

            <h1 class="font-display text-3xl font-extrabold leading-tight tracking-[-0.03em] text-white sm:text-5xl">
                Perlombaan &amp; Katalog Rubrik
            </h1>

            <div class="mt-4 inline-flex items-center gap-2 rounded-full border border-[#F59E0B]/45 bg-[#F59E0B]/20 px-4 py-1 text-xs font-extrabold uppercase tracking-[0.12em] text-[#FDE68A] backdrop-blur-md">
                <i data-lucide="map-pin" class="h-3.5 w-3.5 text-[#F59E0B]"></i>
                <span>{{ $activeEvent->location }}</span>
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('tv-mode') }}" class="lt4-press inline-flex h-11 items-center gap-2 rounded-full bg-gradient-to-b from-[#F59E0B] to-[#D97706] px-6 text-xs font-black text-[#24130A] shadow-[inset_0_1px_0_rgba(255,255,255,0.45),0_12px_26px_-8px_rgba(245,158,11,0.55)] transition hover:-translate-y-0.5 hover:brightness-105">
                    <i data-lucide="monitor-play" class="h-4 w-4"></i>
                    <span>Buka Live Score</span>
                </a>
                <button type="button" @click="shareCatalog()" class="lt4-press inline-flex h-11 cursor-pointer items-center gap-2 rounded-full border border-white/30 bg-white/15 px-6 text-xs font-black text-white backdrop-blur-md transition hover:-translate-y-0.5 hover:border-[#FCD34D]/70 hover:bg-white/25">
                    <i data-lucide="share-2" class="h-4 w-4 text-[#FCD34D]"></i>
                    <span>Bagikan Katalog</span>
                </button>
            </div>
        </div>
    </section>

    @includeWhen(!empty($publicNotice), 'partials.pemberitahuan-publik', ['notice' => $publicNotice])

    {{-- BAGIAN 1: RINGKASAN SKALA LOMBA (WARM SAND-GOLD METRIC DECK) --}}
    <section class="border-y border-[#E6D5C3] bg-gradient-to-b from-[#F4E7D8] via-[#FAF3EA] to-[#FDF9F4] py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="max-w-2xl">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#8C5E44]">Struktur Kompetisi</p>
                <h2 class="mt-2 font-display text-2xl font-extrabold leading-tight tracking-[-0.025em] text-[#2E1A0F] sm:text-3xl">
                    Ringkasan Mata Lomba <span class="text-[#B51F20]">LT-IV Aceh</span>
                </h2>
            </div>

            <div data-reveal data-reveal-delay="1" class="lt4-card-elevated mt-7 overflow-hidden rounded-[24px] border border-[#E6D5C3] bg-white">
                <div class="grid grid-cols-2 divide-y divide-[#EFE6DC] sm:divide-y-0 lg:grid-cols-4 lg:divide-x">
                    <div class="bg-gradient-to-b from-[#F9F1E8] via-white to-white px-6 py-6 sm:px-7">
                        <span class="block h-[2.5px] w-7 rounded-full bg-[#4A2C1D]"></span>
                        <p class="mt-3 font-display text-4xl font-extrabold leading-none tracking-[-0.04em] tabular-nums text-[#2E1A0F] sm:text-[2.75rem]">{{ count($scoreboardData) }}</p>
                        <p class="mt-2.5 text-sm font-extrabold text-[#2E1A0F]">Mata Lomba</p>
                        <p class="mt-0.5 text-xs font-medium text-[#6B5B4E]">4 Hari Pelaksanaan</p>
                    </div>

                    <div class="bg-gradient-to-b from-[#FEF2F2] via-white to-white px-6 py-6 sm:px-7">
                        <span class="block h-[2.5px] w-7 rounded-full bg-[#B51F20]"></span>
                        <p class="mt-3 font-display text-4xl font-extrabold leading-none tracking-[-0.04em] tabular-nums text-[#B51F20] sm:text-[2.75rem]">{{ count($categories) }}</p>
                        <p class="mt-2.5 text-sm font-extrabold text-[#2E1A0F]">Bidang Lomba</p>
                        <p class="mt-0.5 text-xs font-medium text-[#6B5B4E]">Pengetahuan hingga Budaya</p>
                    </div>

                    <div class="bg-gradient-to-b from-[#ECFDF5] via-white to-white px-6 py-6 sm:px-7">
                        <span class="block h-[2.5px] w-7 rounded-full bg-[#15803D]"></span>
                        <p class="mt-3 font-display text-4xl font-extrabold leading-none tracking-[-0.04em] tabular-nums text-[#15803D] sm:text-[2.75rem]">3–5</p>
                        <p class="mt-2.5 text-sm font-extrabold text-[#2E1A0F]">Juri Independen</p>
                        <p class="mt-0.5 text-xs font-medium text-[#6B5B4E]">Penilaian Multi-Juri Objektif</p>
                    </div>

                    <div class="bg-gradient-to-b from-[#FFFBEB] via-white to-white px-6 py-6 sm:px-7">
                        <span class="block h-[2.5px] w-7 rounded-full bg-[#D97706]"></span>
                        <p class="mt-3 font-display text-4xl font-extrabold leading-none tracking-[-0.04em] tabular-nums text-[#B45309] sm:text-[2.75rem]">30–60</p>
                        <p class="mt-2.5 text-sm font-extrabold text-[#2E1A0F]">Menit Jendela Nilai</p>
                        <p class="mt-0.5 text-xs font-medium text-[#6B5B4E]">Terkunci Otomatis Server</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- BAGIAN 2: DIREKTORI MASTER-DETAIL 2 PANEL (CLEAN WHITE -> IVORY) --}}
    <section class="bg-gradient-to-b from-white via-[#FFFDF9] to-[#FAF4EC] py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#B51F20]">Katalog Resmi</p>
                    <h2 class="mt-2 font-display text-2xl font-extrabold tracking-[-0.025em] text-[#2E1A0F] sm:text-3xl">
                        Pilih Cabang &amp; Cek Rubrik
                    </h2>
                </div>
                <p class="text-xs font-semibold text-[#6B5B4E]">
                    Menampilkan <strong class="tabular-nums text-[#2E1A0F]" x-text="filteredCount">{{ count($scoreboardData) }}</strong> dari {{ count($scoreboardData) }} mata lomba
                </p>
            </div>

            {{-- Filter Bar 1 Baris Rapi --}}
            <div class="mt-6 flex flex-col gap-3 rounded-2xl border border-[#E7DDD3] bg-white p-2.5 shadow-xs lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center gap-1 overflow-x-auto pb-0.5 lg:pb-0">
                    <button
                        type="button"
                        @click="catalogDay = 0"
                        class="shrink-0 cursor-pointer rounded-xl px-3.5 py-2 text-xs font-extrabold transition"
                        :class="catalogDay === 0 ? 'bg-[#B51F20] text-white shadow-xs' : 'text-[#6B4A36] hover:bg-[#FAF7F3] hover:text-[#2E1A0F]'"
                    >
                        Semua ({{ count($scoreboardData) }})
                    </button>
                    @foreach([1, 2, 3, 4] as $d)
                        <button
                            type="button"
                            @click="catalogDay = {{ $d }}"
                            class="shrink-0 cursor-pointer rounded-xl px-3.5 py-2 text-xs font-extrabold transition"
                            :class="catalogDay === {{ $d }} ? 'bg-[#B51F20] text-white shadow-xs' : 'text-[#6B4A36] hover:bg-[#FAF7F3] hover:text-[#2E1A0F]'"
                        >
                            Hari {{ $d }} ({{ $dayCounts[$d] ?? 0 }})
                        </button>
                    @endforeach
                </div>

                <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                    <select
                        x-model="catalogCategory"
                        aria-label="Filter kategori lomba"
                        class="h-9 cursor-pointer rounded-xl border border-[#E7DDD3] bg-[#FAF8F5] px-3 text-xs font-bold text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none"
                    >
                        <option value="all">Semua Bidang</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>

                    <div class="relative w-full sm:w-56">
                        <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#8C7A6B]"></i>
                        <input
                            type="text"
                            x-model="catalogSearch"
                            placeholder="Cari kode atau lomba..."
                            class="h-9 w-full rounded-xl border border-[#E7DDD3] bg-[#FAF8F5] pl-8.5 pr-3.5 text-xs font-semibold text-[#2E1A0F] placeholder:text-[#A39386] focus:border-[#4A2C1D] focus:bg-white focus:outline-none"
                        >
                    </div>
                </div>
            </div>

            {{-- Workspace Master-Detail 2 Panel --}}
            @if(count($scoreboardData) === 0)
                <div class="mt-6 rounded-[24px] border border-dashed border-[#DFD2C5] bg-white px-6 py-16 text-center shadow-xs">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FAF3EA] text-[#B45309] ring-1 ring-[#E7DDD3]">
                        <i data-lucide="clock" class="h-6 w-6"></i>
                    </span>
                    <h3 class="mt-4 font-display text-lg font-extrabold text-[#2E1A0F]">Daftar Perlombaan Belum Tersedia</h3>
                    <p class="mx-auto mt-1.5 max-w-md text-xs font-medium leading-relaxed text-[#6B5B4E] sm:text-sm">
                        Data mata lomba dan rubrik penilaian sedang disiapkan oleh Panitia Kwarda Aceh. Silakan cek secara berkala.
                    </p>
                </div>
            @else
            <div class="mt-6 grid grid-cols-1 items-start gap-6 lg:grid-cols-12">

                {{-- Panel Kiri: Indeks Lomba (Server-Rendered) --}}
                <aside class="lt4-card-elevated overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white lg:col-span-5">
                    <div class="flex items-center justify-between border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-3 text-[11px] font-extrabold uppercase tracking-[0.14em] text-[#6B5B4E]">
                        <span>Cabang Lomba</span>
                        <span>Hari</span>
                    </div>

                    <div class="divide-y divide-[#F1EAE1] lg:max-h-[calc(100vh-11rem)] lg:overflow-y-auto">
                        @foreach($scoreboardData as $comp)
                            @php
                                $compId = (int) $comp['id'];
                                $dayNum = (int) $comp['day_number'];
                                $statusVal = $comp['status'] ?? 'terjadwal';
                                $dotClass = match ($statusVal) {
                                    'selesai' => 'bg-[#15803D]',
                                    'input_nilai' => 'bg-[#D97706]',
                                    'eskalasi_telat' => 'bg-[#B51F20]',
                                    'berlangsung' => 'bg-sky-500 animate-pulse',
                                    default => 'bg-[#D6C7B8]',
                                };
                            @endphp
                            <button
                                type="button"
                                x-show="matchesComp({{ $dayNum }}, {{ Js::from($comp['category']) }}, {{ Js::from(strtolower($comp['code'] . ' ' . $comp['name'] . ' ' . $comp['category'] . ' ' . ($comp['location_post'] ?? ''))) }})"
                                @click="selectCompById({{ $compId }})"
                                class="group flex w-full cursor-pointer items-center gap-3.5 border-l-4 px-4.5 py-3.5 text-left transition-colors focus:outline-none"
                                :class="activeId === {{ $compId }}
                                    ? 'border-l-[#B51F20] bg-[#FEF5F2]'
                                    : 'border-l-transparent bg-white hover:bg-[#FAF7F3]'"
                            >
                                <span
                                    class="inline-flex h-9 w-11 shrink-0 items-center justify-center rounded-xl text-[11px] font-extrabold tabular-nums transition"
                                    :class="activeId === {{ $compId }}
                                        ? 'bg-[#B51F20] text-white shadow-xs'
                                        : 'bg-[#FAF3EA] text-[#4A2C1D] ring-1 ring-[#E7DDD3] group-hover:bg-white'"
                                >{{ $comp['code'] }}</span>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $dotClass }}" aria-hidden="true"></span>
                                        <p class="truncate font-display text-sm font-extrabold text-[#2E1A0F] group-hover:text-[#B51F20]">
                                            {{ $comp['name'] }}
                                        </p>
                                    </div>
                                    <p class="mt-0.5 truncate text-[11px] font-medium text-[#7A6A5C]">{{ $comp['category'] }}</p>
                                </div>

                                <span class="shrink-0 text-right text-[11px] font-bold tabular-nums text-[#6B5B4E]">
                                    H{{ $dayNum }} &middot; {{ $comp['start_time'] ?: '--:--' }}
                                </span>
                            </button>
                        @endforeach

                        <div x-show="filteredCount === 0" x-cloak class="px-5 py-12 text-center">
                            <p class="font-display text-sm font-extrabold text-[#2E1A0F]">Tidak ada lomba yang cocok</p>
                            <button type="button" @click="resetFilters()" class="lt4-press mt-3 inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-full border border-[#DFD2C5] bg-[#FAF7F3] px-4 text-xs font-extrabold text-[#4A2C1D] hover:bg-[#EFE6DC]">
                                <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                                <span>Reset Filter</span>
                            </button>
                        </div>
                    </div>
                </aside>

                {{-- Panel Kanan: Detail & Rubrik (Sticky Desktop) --}}
                <div class="hidden lg:col-span-7 lg:block lg:sticky lg:top-24">
                    <template x-if="activeComp">
                        <article :key="'detail-' + activeComp.id" class="lt4-card-elevated lt4-fade-swap overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-white">
                            <div class="h-1.5 w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

                            <div class="border-b border-[#EFE6DC] bg-gradient-to-br from-[#FAF6F1] via-white to-[#FFFBF6] p-6 sm:p-7">
                                <div class="flex flex-wrap items-start justify-between gap-4">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="rounded-lg bg-[#2E1A0F] px-2.5 py-1 text-xs font-extrabold tabular-nums text-[#FCD34D]" x-text="activeComp.code"></span>
                                            <span class="rounded-full px-3 py-1 text-[11px] font-extrabold" :class="statusBadgeClass(activeComp.status)" x-text="statusLabel(activeComp.status)"></span>
                                        </div>
                                        <h3 class="mt-3 font-display text-2xl font-extrabold leading-tight tracking-[-0.025em] text-[#2E1A0F]" x-text="activeComp.name"></h3>
                                        <p class="mt-1 text-xs font-semibold text-[#8C5E44]" x-text="activeComp.category + ' · ' + (activeComp.location_post || 'Area Perkemahan')"></p>
                                    </div>

                                    <a href="{{ route('tv-mode') }}" class="lt4-press inline-flex h-9 shrink-0 items-center gap-1.5 rounded-full border border-[#B51F20]/25 bg-[#FEF2F2] px-4 text-xs font-extrabold text-[#B51F20] transition hover:bg-[#B51F20] hover:text-white">
                                        <span>Live Score</span>
                                        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                                    </a>
                                </div>

                                <div class="mt-5 grid grid-cols-3 gap-3">
                                    <div class="rounded-xl border border-[#EFE6DC] bg-white px-3.5 py-2.5">
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#8C7A6B]">Jadwal</p>
                                        <p class="mt-0.5 text-xs font-extrabold tabular-nums text-[#2E1A0F]" x-text="'Hari ' + activeComp.day_number + ' · ' + (activeComp.start_time || '-') + '–' + (activeComp.end_time || '-')"></p>
                                    </div>
                                    <div class="rounded-xl border border-[#EFE6DC] bg-white px-3.5 py-2.5">
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#8C7A6B]">Dewan Juri</p>
                                        <p class="mt-0.5 text-xs font-extrabold tabular-nums text-[#2E1A0F]" x-text="activeComp.assigned_judges_count + ' Juri'"></p>
                                    </div>
                                    <div class="rounded-xl border border-[#EFE6DC] bg-white px-3.5 py-2.5">
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#8C7A6B]">Jendela Nilai</p>
                                        <p class="mt-0.5 text-xs font-extrabold tabular-nums text-[#B45309]" x-text="'+' + (activeComp.scoring_window_minutes || 45) + ' Menit'"></p>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-6 p-6 sm:p-7">
                                <p class="text-sm font-medium leading-relaxed text-[#475569]" x-text="activeComp.description"></p>

                                {{-- Rubrik Bobot Proporsional --}}
                                <div>
                                    <div class="mb-3 flex items-center justify-between">
                                        <h4 class="font-display text-sm font-extrabold uppercase tracking-[0.1em] text-[#2E1A0F]">Rubrik Penilaian</h4>
                                        <span class="text-xs font-bold text-[#8C7A6B]" x-text="activeComp.criteria.length + ' Indikator'"></span>
                                    </div>
                                    <div class="space-y-2.5">
                                        <template x-for="(crit, idx) in activeComp.criteria" :key="'rc-' + crit.id">
                                            <div class="rounded-2xl border border-[#EFE6DC] bg-[#FCFBF9] p-4">
                                                <div class="flex items-start justify-between gap-3">
                                                    <div class="min-w-0">
                                                        <p class="text-sm font-extrabold text-[#2E1A0F]" x-text="crit.name"></p>
                                                        <p class="mt-0.5 text-xs font-medium text-[#6B5B4E]" x-text="crit.description"></p>
                                                    </div>
                                                    <span class="shrink-0 rounded-full bg-[#2E1A0F] px-2.5 py-0.5 text-[11px] font-extrabold tabular-nums text-[#FCD34D]" x-text="Math.round(crit.weight * 100) + '%'"></span>
                                                </div>
                                                <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-[#EFE6DC]">
                                                    <div class="h-full rounded-full transition-all duration-500 ease-out" :class="barColor(idx)" :style="'width: ' + Math.min(100, Math.max(4, Math.round(crit.weight * 100))) + '%'"></div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <div x-show="activeComp.required_docs && activeComp.required_docs.length > 0" class="flex flex-wrap gap-2">
                                    <template x-for="doc in activeComp.required_docs" :key="'doc-' + doc">
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#BBF7D0] bg-[#F0FDF4] px-3 py-1 text-xs font-bold text-[#14532D]">
                                            <i data-lucide="check" class="h-3.5 w-3.5 text-[#15803D]"></i>
                                            <span x-text="doc"></span>
                                        </span>
                                    </template>
                                </div>
                            </div>
                        </article>
                    </template>
                </div>
            </div>
            @endif
        </div>
    </section>

    {{-- BAGIAN 3: SISTEM PENILAIAN RESMI (DEEP WARM SCOUT COCOA ANCHOR — GAYA SECTION 4 BERANDA) --}}
    <section class="relative overflow-hidden border-y border-[#4A2C1D] bg-gradient-to-br from-[#3B2114] via-[#2E190E] to-[#211109] text-white">
        <img src="{{ asset('images/gallery/seulawah-drone-panorama.jpg') }}" alt="" aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-[0.11]">
        <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-[#F59E0B]/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/4 h-72 w-72 rounded-full bg-[#B51F20]/20 blur-3xl"></div>

        <div data-reveal class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="max-w-2xl">
                <p class="inline-flex rounded-full border border-[#F59E0B]/35 bg-[#F59E0B]/15 px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#FCD34D]">
                    Transparansi &amp; Integritas
                </p>
                <h2 class="mt-3 font-display text-2xl font-extrabold leading-tight tracking-[-0.025em] text-white sm:text-3xl">
                    Sistem Penilaian Resmi LT-IV
                </h2>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-3">
                <template x-for="(tab, idx) in scoringTabs" :key="'sct-' + idx">
                    <button
                        type="button"
                        @click="scoringIndex = idx"
                        class="lt4-press lt4-smooth-card flex cursor-pointer items-center gap-3 rounded-2xl border px-4 py-3.5 text-left"
                        :class="scoringIndex === idx
                            ? 'border-[#F59E0B]/70 bg-gradient-to-b from-[#C82324] to-[#991B1B] text-white shadow-[0_14px_30px_-10px_rgba(181,31,32,0.7)]'
                            : 'border-white/15 bg-white/[0.08] text-amber-50 backdrop-blur-sm hover:border-[#F59E0B]/50 hover:bg-white/[0.14]'"
                    >
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl font-display text-xs font-extrabold" :class="scoringIndex === idx ? 'bg-[#F59E0B] text-[#24130A]' : 'bg-white/15 text-[#FCD34D]'" x-text="tab.step"></span>
                        <div class="min-w-0">
                            <span class="block truncate text-sm font-extrabold" x-text="tab.label"></span>
                            <span class="block truncate text-[11px] font-semibold" :class="scoringIndex === idx ? 'text-amber-100/90' : 'text-amber-100/70'" x-text="tab.sub"></span>
                        </div>
                    </button>
                </template>
            </div>

            <template x-for="panel in [activeScoringTab]" :key="'scp-' + scoringIndex">
                <div class="lt4-fade-swap relative mt-5 overflow-hidden rounded-[26px] border border-white/15 bg-white p-6 text-[#2E1A0F] shadow-[0_28px_70px_-24px_rgba(0,0,0,0.55)] sm:p-8">
                    <div class="absolute inset-x-0 top-0 h-[3px]" style="background: linear-gradient(90deg, #B51F20 0%, #F59E0B 100%);"></div>
                    <span class="pointer-events-none absolute right-6 top-3 select-none font-display text-7xl font-black leading-none text-[#4A2C1D]/[0.05] sm:text-8xl" aria-hidden="true" x-text="panel.step"></span>
                    <div class="relative z-10 flex flex-col justify-between gap-6 lg:flex-row lg:items-center">
                        <div class="max-w-3xl">
                            <span class="inline-flex rounded-lg bg-[#B51F20] px-3 py-1 text-[11px] font-black uppercase tracking-wider text-white" x-text="panel.label"></span>
                            <p class="mt-3.5 border-l-2 border-[#B51F20]/30 pl-4 text-base font-medium leading-relaxed text-[#334155]" x-text="panel.desc"></p>
                            <div class="mt-5 grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                                <template x-for="pt in panel.points" :key="pt">
                                    <div class="flex items-start gap-2 rounded-xl border border-[#BBF7D0]/80 bg-[#F0FDF4] px-3.5 py-2.5 text-xs font-bold text-[#14532D]">
                                        <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-[#15803D]"></i>
                                        <span x-text="pt"></span>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <a href="{{ route('tv-mode') }}" class="lt4-press inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#B51F20] to-[#8F1718] px-6 py-3 text-xs font-black text-white shadow-sm transition hover:brightness-110">
                            <span>Pantau Live Score</span>
                            <i data-lucide="arrow-up-right" class="h-4 w-4 text-[#FCD34D]"></i>
                        </a>
                    </div>
                </div>
            </template>
        </div>
    </section>

    {{-- BAGIAN 4: ARAH CEPAT (SOFT SAGE-IVORY) --}}
    <section class="border-t border-[#DCE8DF] bg-gradient-to-b from-[#F1F7F3] via-[#F9FCF9] to-[#FAF7F3] py-12 sm:py-14">
        <div data-reveal class="mx-auto grid max-w-7xl grid-cols-1 gap-4 px-4 sm:px-6 md:grid-cols-2 lg:px-8">
            <a href="{{ route('jadwal') }}" class="lt4-smooth-card group flex items-center justify-between gap-4 rounded-[22px] border border-[#D3E5D8] bg-white p-6 shadow-xs hover:-translate-y-0.5 hover:border-[#15803D]/50 hover:shadow-md">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-[#15803D]">Agenda Harian</p>
                    <h3 class="mt-1 font-display text-lg font-extrabold text-[#2E1A0F]">Lihat Jadwal 5 Hari</h3>
                </div>
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#ECFDF5] text-[#15803D] transition group-hover:bg-[#15803D] group-hover:text-white">
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </span>
            </a>

            <a href="{{ route('pendaftaran') }}" class="lt4-smooth-card group flex items-center justify-between gap-4 rounded-[22px] border border-[#E7DDD3] bg-white p-6 shadow-xs hover:-translate-y-0.5 hover:border-[#B51F20]/45 hover:shadow-md">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] text-[#B51F20]">Kontingen Kwarcab</p>
                    <h3 class="mt-1 font-display text-lg font-extrabold text-[#2E1A0F]">Panduan &amp; Template Pendaftaran</h3>
                </div>
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FEF2F2] text-[#B51F20] transition group-hover:bg-[#B51F20] group-hover:text-white">
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </span>
            </a>
        </div>
    </section>

    {{-- MOBILE DETAIL SHEET MODAL (HANYA < LG) --}}
    <div
        x-show="mobileDetailOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-end justify-center bg-[#180C06]/65 p-0 backdrop-blur-sm sm:items-center sm:p-4 lg:hidden"
        @keydown.escape.window="closeMobileDetail()"
    >
        <template x-if="activeComp">
            <div @click.outside="closeMobileDetail()" class="flex max-h-[88vh] w-full max-w-2xl flex-col overflow-hidden rounded-t-[26px] border border-[#E7DDD3] bg-white shadow-2xl sm:rounded-[26px]">
                <div class="h-1.5 w-full shrink-0" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
                <div class="flex shrink-0 items-start justify-between gap-3 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4">
                    <div class="min-w-0">
                        <span class="rounded-md bg-[#2E1A0F] px-2 py-0.5 text-[11px] font-extrabold text-[#FCD34D]" x-text="activeComp.code"></span>
                        <h3 class="mt-1.5 font-display text-lg font-extrabold leading-snug text-[#2E1A0F]" x-text="activeComp.name"></h3>
                        <p class="text-[11px] font-semibold text-[#6B5B4E]" x-text="'Hari ' + activeComp.day_number + ' · ' + (activeComp.start_time || '-') + '–' + (activeComp.end_time || '-') + ' WIB · ' + (activeComp.location_post || '-')"></p>
                    </div>
                    <button type="button" @click="closeMobileDetail()" class="lt4-press flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#E7DDD3] bg-white text-[#4A2C1D]">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>
                <div class="flex-1 space-y-5 overflow-y-auto p-5">
                    <p class="text-sm font-medium leading-relaxed text-[#334155]" x-text="activeComp.description"></p>
                    <div class="space-y-2.5">
                        <template x-for="(crit, idx) in activeComp.criteria" :key="'mc-' + crit.id">
                            <div class="rounded-2xl border border-[#EFE6DC] bg-[#FCFBF9] p-3.5">
                                <div class="flex items-start justify-between gap-2">
                                    <p class="text-xs font-extrabold text-[#2E1A0F]" x-text="crit.name"></p>
                                    <span class="shrink-0 rounded-full bg-[#2E1A0F] px-2 py-0.5 text-[10px] font-extrabold tabular-nums text-[#FCD34D]" x-text="Math.round(crit.weight * 100) + '%'"></span>
                                </div>
                                <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-[#EFE6DC]">
                                    <div class="h-full rounded-full" :class="barColor(idx)" :style="'width: ' + Math.min(100, Math.max(4, Math.round(crit.weight * 100))) + '%'"></div>
                                </div>
                            </div>
                        </template>
                    </div>
                    <a href="{{ route('tv-mode') }}" class="lt4-press flex h-11 w-full items-center justify-center gap-2 rounded-full bg-[#2E1A0F] text-xs font-extrabold text-white">
                        <i data-lucide="monitor-play" class="h-4 w-4 text-[#FCD34D]"></i>
                        <span>Buka Live Score</span>
                    </a>
                </div>
            </div>
        </template>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function lt4Perlombaan() {
        const comps = @json($scoreboardData);

        return {
            competitions: comps,
            activeId: comps.length > 0 ? comps[0].id : null,
            catalogDay: 0,
            catalogCategory: 'all',
            catalogSearch: '',
            mobileDetailOpen: false,
            scoringIndex: 0,
            scoringTabs: [
                {
                    step: '01',
                    label: 'Multi-Juri & Bobot',
                    sub: 'Rata-rata Objektif',
                    desc: 'Nilai umum baru terbuka ke publik setelah seluruh dewan juri pada cabang lomba menyelesaikan input sesuai bobot indikator.',
                    points: ['Identitas regu anonim bagi juri', 'Bobot rubrik terhitung otomatis', 'Perbarui Live Score real-time'],
                },
                {
                    step: '02',
                    label: 'Aturan Nilai Seri',
                    sub: 'Standar Nasional',
                    desc: 'Jika dua regu meraih total nilai identik, pemeringkatan diputuskan secara resmi mengikuti aturan seri tanpa bergantung pada nomor urut.',
                    points: ['Prioritas nilai indikator utama', 'Status seri dicatat transparan', 'Bebas intervensi urutan daftar'],
                },
                {
                    step: '03',
                    label: 'Kunci & Bukti Fisik',
                    sub: 'Audit Hukum Resmi',
                    desc: 'Setiap cabang lomba memiliki batas input 30–60 menit setelah selesai, wajib melampirkan foto lembar penilaian asli bertanda tangan.',
                    points: ['Terkunci otomatis oleh server', 'Arsip foto lembar nilai wajib', 'Riwayat revisi terekam penuh'],
                },
            ],

            init() {
                this.$watch('mobileDetailOpen', (open) => {
                    document.body.classList.toggle('overflow-hidden', open);
                });
                this.$nextTick(() => window.refreshLucide?.());
            },

            get activeComp() {
                return this.competitions.find((c) => c.id === this.activeId) || this.competitions[0] || null;
            },

            get activeScoringTab() {
                return this.scoringTabs[this.scoringIndex] || this.scoringTabs[0];
            },

            matchesComp(day, category, haystack) {
                if (this.catalogDay !== 0 && day !== this.catalogDay) {
                    return false;
                }
                if (this.catalogCategory !== 'all' && category !== this.catalogCategory) {
                    return false;
                }
                const q = this.catalogSearch.trim().toLowerCase();
                if (q !== '' && !haystack.includes(q)) {
                    return false;
                }
                return true;
            },

            get filteredCount() {
                const q = this.catalogSearch.trim().toLowerCase();
                return this.competitions.filter((c) => {
                    if (this.catalogDay !== 0 && c.day_number !== this.catalogDay) {
                        return false;
                    }
                    if (this.catalogCategory !== 'all' && c.category !== this.catalogCategory) {
                        return false;
                    }
                    if (q !== '') {
                        const hay = `${c.code} ${c.name} ${c.category} ${c.location_post || ''}`.toLowerCase();
                        return hay.includes(q);
                    }
                    return true;
                }).length;
            },

            selectCompById(id) {
                this.activeId = id;
                if (window.innerWidth < 1024) {
                    this.mobileDetailOpen = true;
                }
                this.$nextTick(() => window.refreshLucide?.());
            },

            closeMobileDetail() {
                this.mobileDetailOpen = false;
            },

            resetFilters() {
                this.catalogDay = 0;
                this.catalogCategory = 'all';
                this.catalogSearch = '';
            },

            statusLabel(status) {
                return {
                    selesai: 'Final',
                    input_nilai: 'Menunggu Nilai',
                    eskalasi_telat: 'Perlu Eskalasi',
                    berlangsung: 'Berlangsung',
                    terjadwal: 'Terjadwal',
                }[status] || status;
            },

            statusBadgeClass(status) {
                return {
                    selesai: 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200',
                    input_nilai: 'bg-amber-50 text-[#B45309] ring-1 ring-amber-200',
                    eskalasi_telat: 'bg-red-50 text-[#B51F20] ring-1 ring-red-200',
                    berlangsung: 'bg-sky-50 text-sky-700 ring-1 ring-sky-200',
                    terjadwal: 'bg-slate-100 text-slate-600',
                }[status] || 'bg-slate-100 text-slate-600';
            },

            barColor(idx) {
                return ['bg-[#B51F20]', 'bg-[#D97706]', 'bg-[#15803D]', 'bg-[#4A2C1D]'][idx % 4];
            },

            async shareCatalog() {
                const text = `Katalog 32 Mata Lomba & Rubrik LT-IV Aceh 2027: ${window.location.href}`;
                if (navigator.share) {
                    try {
                        await navigator.share({ title: 'Perlombaan LT-IV Aceh', text, url: window.location.href });
                        return;
                    } catch (e) {}
                }
                navigator.clipboard?.writeText(text);
                window.Lt4Toast?.fire({ icon: 'success', title: 'Tautan katalog lomba disalin!' });
            },
        };
    }
</script>
@endpush
