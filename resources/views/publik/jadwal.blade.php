@extends('layouts.layout')

@section('title', 'LT4-Aceh | Jadwal Perlombaan')
@section('meta_description', 'Jadwal resmi kegiatan dan rundown harian Lomba Tingkat IV (LT-IV) Pramuka Penggalang Aceh di Seulawah Scout Camp, Pidie.')

@section('content')
<div x-data="lt4Jadwal()" x-init="init()" class="bg-white">

    {{-- HERO RINGKAS RATA TENGAH --}}
    <section class="relative flex min-h-[280px] items-center justify-center overflow-hidden bg-[#24130A] sm:min-h-[320px]">
        <div class="absolute inset-0">
            <img src="{{ asset('images/gallery/seulawah-drone-arena.webp') }}" alt="Arena LT-IV Seulawah Scout Camp" width="1200" height="675" fetchpriority="high" decoding="async" class="h-full w-full object-cover object-center">
        </div>
        <div class="absolute inset-0 z-10" style="background: linear-gradient(180deg, rgba(36, 19, 10, 0.80) 0%, rgba(46, 26, 15, 0.72) 55%, rgba(30, 16, 8, 0.86) 100%);"></div>
        <div class="pointer-events-none absolute -right-20 top-8 z-10 h-64 w-64 rounded-full bg-[#F59E0B]/18 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-20 top-1/3 z-10 h-64 w-64 rounded-full bg-[#B51F20]/18 blur-3xl"></div>

        <div class="relative z-20 mx-auto flex max-w-4xl flex-col items-center px-4 py-16 text-center sm:px-6 sm:py-20 lg:py-24">
            <h1 class="font-display text-3xl font-bold leading-tight tracking-[-0.02em] text-white sm:text-5xl">
                Jadwal Perlombaan
            </h1>

            @if($scheduleSpan)
                <p class="mt-2.5 max-w-2xl text-xs font-medium text-amber-50/90 sm:text-sm">
                    {{ $scheduleSpan }}
                </p>
            @endif

            <div class="mt-4 inline-flex items-center gap-2 rounded-full border border-[#F59E0B]/45 bg-[#F59E0B]/20 px-4 py-1 text-xs font-semibold tracking-wide text-[#FDE68A] backdrop-blur-md">
                <i data-lucide="map-pin" class="h-3.5 w-3.5 text-[#F59E0B]"></i>
                <span>{{ $activeEvent->location }}</span>
            </div>
        </div>

        <div class="pointer-events-none absolute inset-x-0 bottom-0 z-20 h-[3px]" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
    </section>

    @includeWhen(!empty($publicNotice) && ($publicNotice['mode'] ?? '') === 'updating', 'partials.pemberitahuan-publik', ['notice' => $publicNotice])

    {{-- BAGIAN 1: RINGKASAN PROGRAM (WARM SAND-GOLD METRIC DECK) --}}
    <section class="border-y border-[#E6D5C3] bg-gradient-to-b from-[#F4E7D8] via-[#FAF3EA] to-[#FDF9F4] py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="max-w-2xl">
                <h2 class="font-display text-2xl font-bold leading-tight tracking-[-0.02em] text-[#2E1A0F] sm:text-3xl">
                    Ringkasan Program <span class="text-[#B51F20]">H-1 &amp; 4 Hari</span>
                </h2>
            </div>

            <div data-reveal data-reveal-delay="1" class="lt4-card-elevated mt-7 overflow-hidden rounded-[24px] border border-[#E6D5C3] bg-white">
                <div class="grid grid-cols-2 divide-y divide-[#EFE6DC] sm:divide-y-0 lg:grid-cols-4 lg:divide-x">
                    <div class="bg-gradient-to-b from-[#F9F1E8] via-white to-white px-6 py-6 sm:px-7">
                        <p class="mt-1 font-display text-4xl font-bold leading-none tracking-[-0.03em] tabular-nums text-[#2E1A0F] sm:text-[2.75rem]">5</p>
                        <p class="mt-2.5 text-sm font-semibold text-[#2E1A0F]">Hari Pelaksanaan</p>
                        <p class="mt-0.5 text-xs font-normal text-[#6B5B4E]">H-1 Kedatangan + 4 Hari</p>
                    </div>

                    <div class="bg-gradient-to-b from-[#FEF2F2] via-white to-white px-6 py-6 sm:px-7">
                        <p class="mt-1 font-display text-4xl font-bold leading-none tracking-[-0.03em] tabular-nums text-[#B51F20] sm:text-[2.75rem]">{{ $competitionsCount }}</p>
                        <p class="mt-2.5 text-sm font-semibold text-[#2E1A0F]">Mata Lomba</p>
                        <p class="mt-0.5 text-xs font-normal text-[#6B5B4E]">Tersebar di Pos Seulawah</p>
                    </div>

                    <div class="bg-gradient-to-b from-[#ECFDF5] via-white to-white px-6 py-6 sm:px-7">
                        <p class="mt-1 font-display text-4xl font-bold leading-none tracking-[-0.03em] tabular-nums text-[#15803D] sm:text-[2.75rem]">3</p>
                        <p class="mt-2.5 text-sm font-semibold text-[#2E1A0F]">Sesi Harian</p>
                        <p class="mt-0.5 text-xs font-normal text-[#6B5B4E]">Pagi &middot; Siang &middot; Malam</p>
                    </div>

                    <div class="bg-gradient-to-b from-[#FFFBEB] via-white to-white px-6 py-6 sm:px-7">
                        <p class="mt-1 font-display text-4xl font-bold leading-none tracking-[-0.03em] tabular-nums text-[#B45309] sm:text-[2.75rem]">{{ $totalAgendaItems }}</p>
                        <p class="mt-2.5 text-sm font-semibold text-[#2E1A0F]">Total Agenda</p>
                        <p class="mt-0.5 text-xs font-normal text-[#6B5B4E]">{{ $generalCount }} Umum &amp; {{ $competitionsCount }} Lomba</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- BAGIAN 2: DAFTAR JADWAL HARIAN SEDERHANA & MUDAH DIPAHAMI --}}
    <section class="bg-gradient-to-b from-white via-[#FFFDF9] to-[#FAF4EC] py-12 sm:py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if(($totalAgendaItems ?? 0) === 0)
                <div class="rounded-[24px] border border-dashed border-[#DFD2C5] bg-white px-6 py-16 text-center shadow-xs">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FAF3EA] text-[#B45309] ring-1 ring-[#E7DDD3]">
                        <i data-lucide="calendar-clock" class="h-6 w-6"></i>
                    </span>
                    <h2 class="mt-4 font-display text-lg font-bold text-[#2E1A0F]">{{ $publicNotice['title'] ?? 'Jadwal Resmi Belum Dipublikasikan' }}</h2>
                    <p class="mx-auto mt-1.5 max-w-md text-sm font-normal leading-relaxed text-[#6B5B4E]">
                        {{ $publicNotice['message'] ?? 'Penjadwalan kegiatan dan mata lomba sedang disusun oleh Panitia Kwarda Aceh. Silakan cek secara berkala untuk jadwal resminya.' }}
                    </p>
                </div>
            @else
                {{-- Bar Tab Hari Sederhana --}}
                <div role="tablist" aria-label="Pilih hari jadwal" class="flex items-center gap-2 overflow-x-auto pb-1 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                    @foreach($scheduleDays as $day)
                        @php $dNum = (int) $day['day_number']; @endphp
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="activeDay === {{ $dNum }}"
                            @click="selectDay({{ $dNum }})"
                            class="lt4-press flex shrink-0 cursor-pointer items-center gap-2.5 rounded-2xl border px-4 py-2.5 text-left transition focus:outline-none"
                            :class="activeDay === {{ $dNum }}
                                ? 'border-[#B51F20] bg-[#B51F20] text-white shadow-xs'
                                : 'border-[#E7DDD3] bg-white text-[#4A2C1D] hover:border-[#B51F20]/40 hover:bg-[#FAF7F3]'"
                        >
                            <span class="text-xs font-bold">{{ $dNum === 0 ? 'H-1' : 'Hari ' . $dNum }}</span>
                            <span class="text-xs font-normal" :class="activeDay === {{ $dNum }} ? 'text-white/85' : 'text-[#8C7A6B]'">
                                {{ $day['day_name'] }}, {{ $day['day_of_month'] }} {{ ucfirst(strtolower($day['short_month_upper'])) }}
                            </span>
                        </button>
                    @endforeach
                </div>

                {{-- 1 Kartu Daftar Jadwal Harian --}}
                <div class="lt4-card-elevated mt-5 overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white">
                    <div class="flex flex-col justify-between gap-4 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4 sm:px-6 lg:flex-row lg:items-center">
                        @foreach($scheduleDays as $day)
                            @php $dNum = (int) $day['day_number']; @endphp
                            <div x-show="activeDay === {{ $dNum }}" x-cloak>
                                <h2 class="font-display text-lg font-bold tracking-[-0.015em] text-[#2E1A0F] sm:text-xl">
                                    {{ $day['full_date'] }}
                                </h2>
                                @if(!empty($day['theme']))
                                    <p class="mt-0.5 text-xs font-normal text-[#6B5B4E]">{{ $day['theme'] }}</p>
                                @endif
                            </div>
                        @endforeach

                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                            <div class="inline-flex rounded-xl border border-[#E7DDD3] bg-white p-1">
                                <button
                                    type="button"
                                    @click="kindFilter = 'semua'"
                                    class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                                    :class="kindFilter === 'semua' ? 'bg-[#3B2114] text-white' : 'text-[#6B4A36] hover:text-[#2E1A0F]'"
                                >Semua</button>
                                <button
                                    type="button"
                                    @click="kindFilter = 'lomba'"
                                    class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                                    :class="kindFilter === 'lomba' ? 'bg-[#B51F20] text-white' : 'text-[#6B4A36] hover:text-[#2E1A0F]'"
                                >Lomba</button>
                                <button
                                    type="button"
                                    @click="kindFilter = 'umum'"
                                    class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                                    :class="kindFilter === 'umum' ? 'bg-[#D97706] text-white' : 'text-[#6B4A36] hover:text-[#2E1A0F]'"
                                >Umum</button>
                            </div>

                            <div class="relative w-full sm:w-56">
                                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#8C7A6B]"></i>
                                <input
                                    type="text"
                                    x-model="search"
                                    placeholder="Cari kegiatan atau lokasi..."
                                    class="h-9 w-full rounded-xl border border-[#E7DDD3] bg-white pl-8.5 pr-3 text-xs font-medium text-[#2E1A0F] placeholder:text-[#A39386] focus:border-[#4A2C1D] focus:outline-none"
                                >
                            </div>
                        </div>
                    </div>

                    @foreach($scheduleDays as $day)
                        @php $dNum = (int) $day['day_number']; @endphp
                        <div x-show="activeDay === {{ $dNum }}" x-cloak class="divide-y divide-[#F1EAE1]">
                            @foreach($day['items'] as $item)
                                @php
                                    $itemKind = ($item['kind'] ?? 'umum') === 'lomba' ? 'lomba' : 'umum';
                                    $status = $item['status'] ?? 'terjadwal';
                                    $dotColor = match ($status) {
                                        'selesai' => 'bg-[#15803D]',
                                        'input_nilai' => 'bg-[#D97706]',
                                        'eskalasi_telat' => 'bg-[#B51F20]',
                                        'berlangsung' => 'bg-sky-500 animate-pulse',
                                        default => 'bg-[#C8B9AA]',
                                    };
                                    $badgeStyle = match ($status) {
                                        'selesai' => 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200',
                                        'input_nilai' => 'bg-amber-50 text-[#B45309] ring-1 ring-amber-200',
                                        'eskalasi_telat' => 'bg-red-50 text-[#B51F20] ring-1 ring-red-200',
                                        'berlangsung' => 'bg-sky-50 text-sky-700 ring-1 ring-sky-200',
                                        default => 'bg-[#FAF7F3] text-[#6B5B4E] ring-1 ring-[#E7DDD3]',
                                    };
                                    $badgeText = match ($status) {
                                        'selesai' => 'Selesai',
                                        'input_nilai' => 'Menunggu Nilai',
                                        'eskalasi_telat' => 'Perlu Eskalasi',
                                        'berlangsung' => 'Berlangsung',
                                        default => 'Terjadwal',
                                    };
                                    $haystack = strtolower(($item['code'] ?? '') . ' ' . ($item['name'] ?? '') . ' ' . ($item['location_post'] ?? ''));
                                @endphp
                                <div
                                    x-show="matchesItem('{{ $itemKind }}', {{ Js::from($haystack) }})"
                                    class="flex flex-col gap-2 px-5 py-4 transition hover:bg-[#FCFBF9] sm:flex-row sm:items-center sm:gap-6 sm:px-6"
                                >
                                    <div class="flex shrink-0 items-center gap-2.5 sm:w-40">
                                        <span class="h-2 w-2 shrink-0 rounded-full {{ $dotColor }}" aria-hidden="true"></span>
                                        <span class="text-sm font-semibold tabular-nums text-[#2E1A0F]">{{ $item['start_time'] }} – {{ $item['end_time'] }}</span>
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-semibold text-[#2E1A0F]">{{ $item['name'] }}</p>
                                        <p class="mt-0.5 text-xs font-normal text-[#6B5B4E]">
                                            <span>{{ $item['location_post'] ?: 'Area Perkemahan' }}</span>
                                            <span class="mx-1.5 text-[#D6C7B8]">&middot;</span>
                                            <span class="font-medium {{ $itemKind === 'lomba' ? 'text-[#B51F20]' : 'text-[#B45309]' }}">
                                                {{ $itemKind === 'lomba' ? 'Lomba' : 'Kegiatan Umum' }}
                                            </span>
                                        </p>
                                    </div>

                                    <span class="shrink-0 self-start rounded-full px-3 py-1 text-xs font-semibold sm:self-center {{ $badgeStyle }}">{{ $badgeText }}</span>
                                </div>
                            @endforeach

                            <div x-show="dayVisibleCount({{ $dNum }}) === 0" x-cloak class="px-6 py-12 text-center">
                                <p class="text-sm font-semibold text-[#2E1A0F]">Tidak ada agenda yang sesuai filter</p>
                                <button type="button" @click="resetFilters()" class="lt4-press mt-3 inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-full border border-[#DFD2C5] bg-[#FAF7F3] px-4 text-xs font-semibold text-[#4A2C1D] hover:bg-[#EFE6DC]">
                                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                                    <span>Reset Filter</span>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</div>
@endsection

@push('scripts')
@php
    $scheduleIndexData = collect($scheduleDays)->mapWithKeys(fn ($d) => [
        $d['day_number'] => collect($d['items'])->map(fn ($it) => [
            'kind' => ($it['kind'] ?? 'umum') === 'lomba' ? 'lomba' : 'umum',
            'hay' => strtolower(($it['code'] ?? '') . ' ' . ($it['name'] ?? '') . ' ' . ($it['location_post'] ?? '')),
        ])->values()->all(),
    ])->all();
@endphp
<script>
    function lt4Jadwal() {
        const indexData = @json($scheduleIndexData);

        return {
            activeDay: {{ (int) $initialDay }},
            kindFilter: 'semua',
            search: '',
            indexData,

            init() {
                this.$nextTick(() => window.refreshLucide?.());
            },

            selectDay(dayNum) {
                this.activeDay = dayNum;
                const url = new URL(window.location.href);
                url.searchParams.set('hari', dayNum);
                window.history.replaceState({}, '', url);
                this.$nextTick(() => window.refreshLucide?.());
            },

            matchesItem(kind, hay) {
                if (this.kindFilter !== 'semua' && kind !== this.kindFilter) {
                    return false;
                }
                const q = this.search.trim().toLowerCase();
                if (q !== '' && !hay.includes(q)) {
                    return false;
                }
                return true;
            },

            dayVisibleCount(dayNum) {
                const list = this.indexData[dayNum] || [];
                return list.filter((it) => this.matchesItem(it.kind, it.hay)).length;
            },

            resetFilters() {
                this.kindFilter = 'semua';
                this.search = '';
            },
        };
    }
</script>
@endpush
