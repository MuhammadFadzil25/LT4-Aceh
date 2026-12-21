@extends('layouts.layout')

@section('title', 'LT4-Aceh | Jadwal Perlombaan')

@section('content')
<div x-data="lt4Jadwal()" x-init="init()" class="bg-white">

    {{-- HERO RINGKAS RATA TENGAH (GAYA BERANDA) --}}
    <section class="relative flex min-h-[340px] items-center justify-center overflow-hidden bg-[#24130A] sm:min-h-[380px]">
        <div class="absolute inset-0">
            <img src="{{ asset('images/gallery/seulawah-drone-arena.jpg') }}" alt="Arena LT-IV Seulawah Scout Camp" class="h-full w-full object-cover object-center">
        </div>
        <div class="absolute inset-0 z-10" style="background: linear-gradient(180deg, rgba(36, 19, 10, 0.84) 0%, rgba(54, 30, 18, 0.66) 62%, rgba(74, 44, 29, 0.34) 85%, rgba(255, 255, 255, 0.98) 100%);"></div>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 z-10 h-24 bg-gradient-to-t from-white via-white/75 to-transparent"></div>
        <div class="pointer-events-none absolute -right-20 top-8 z-10 h-64 w-64 rounded-full bg-[#F59E0B]/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-20 top-1/3 z-10 h-64 w-64 rounded-full bg-[#B51F20]/20 blur-3xl"></div>

        <div class="relative z-20 mx-auto flex max-w-4xl flex-col items-center px-4 pb-12 pt-10 text-center sm:px-6 sm:pb-14 sm:pt-12">
            <div class="mb-3 inline-flex items-center gap-3 text-[10px] font-bold uppercase tracking-[0.22em] text-amber-100/85 sm:text-[11px]">
                <span class="h-px w-6 bg-amber-200/45" aria-hidden="true"></span>
                <span>Program Resmi 5 Hari &middot; WIB</span>
                <span class="h-px w-6 bg-amber-200/45" aria-hidden="true"></span>
            </div>

            <h1 class="font-display text-3xl font-extrabold leading-tight tracking-[-0.03em] text-white sm:text-5xl">
                Jadwal Perlombaan
            </h1>

            <p class="mt-3 max-w-2xl text-xs font-semibold text-amber-50/90 sm:text-sm">
                {{ $scheduleSpan }}
            </p>

            <div class="mt-3 flex flex-wrap items-center justify-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-[#F59E0B]/45 bg-[#F59E0B]/20 px-3.5 py-1 text-[11px] font-extrabold text-[#FDE68A] backdrop-blur-md">
                    <i data-lucide="map-pin" class="h-3.5 w-3.5 text-[#F59E0B]"></i>
                    <span>{{ $activeEvent->location }}</span>
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-white/25 bg-white/15 px-3.5 py-1 text-[11px] font-extrabold text-white backdrop-blur-md">
                    <i data-lucide="clock" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                    <span>Jendela Nilai 30–60 Menit</span>
                </span>
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('tv-mode') }}" class="lt4-press inline-flex h-11 items-center gap-2 rounded-full bg-gradient-to-b from-[#F59E0B] to-[#D97706] px-6 text-xs font-black text-[#24130A] shadow-[inset_0_1px_0_rgba(255,255,255,0.45),0_12px_26px_-8px_rgba(245,158,11,0.55)] transition hover:-translate-y-0.5 hover:brightness-105">
                    <i data-lucide="monitor-play" class="h-4 w-4"></i>
                    <span>Buka Live Score</span>
                </a>
                <a href="{{ route('perlombaan') }}" class="lt4-press inline-flex h-11 items-center gap-2 rounded-full border border-white/30 bg-white/15 px-6 text-xs font-black text-white backdrop-blur-md transition hover:-translate-y-0.5 hover:border-[#FCD34D]/70 hover:bg-white/25">
                    <i data-lucide="trophy" class="h-4 w-4 text-[#FCD34D]"></i>
                    <span>Katalog Lomba</span>
                </a>
            </div>
        </div>
    </section>

    @includeWhen(!empty($publicNotice), 'partials.pemberitahuan-publik', ['notice' => $publicNotice])

    {{-- BAGIAN 1: RINGKASAN PROGRAM (WARM SAND-GOLD METRIC DECK) --}}
    <section class="border-y border-[#E6D5C3] bg-gradient-to-b from-[#F4E7D8] via-[#FAF3EA] to-[#FDF9F4] py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="max-w-2xl">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#8C5E44]">Ikhtisar Pelaksanaan</p>
                <h2 class="mt-2 font-display text-2xl font-extrabold leading-tight tracking-[-0.025em] text-[#2E1A0F] sm:text-3xl">
                    Ringkasan Program <span class="text-[#B51F20]">H-1 &amp; 4 Hari</span>
                </h2>
            </div>

            <div data-reveal data-reveal-delay="1" class="lt4-card-elevated mt-7 overflow-hidden rounded-[24px] border border-[#E6D5C3] bg-white">
                <div class="grid grid-cols-2 divide-y divide-[#EFE6DC] sm:divide-y-0 lg:grid-cols-4 lg:divide-x">
                    <div class="bg-gradient-to-b from-[#F9F1E8] via-white to-white px-6 py-6 sm:px-7">
                        <span class="block h-[2.5px] w-7 rounded-full bg-[#4A2C1D]"></span>
                        <p class="mt-3 font-display text-4xl font-extrabold leading-none tracking-[-0.04em] tabular-nums text-[#2E1A0F] sm:text-[2.75rem]">5</p>
                        <p class="mt-2.5 text-sm font-extrabold text-[#2E1A0F]">Hari Pelaksanaan</p>
                        <p class="mt-0.5 text-xs font-medium text-[#6B5B4E]">H-1 Kedatangan + 4 Hari</p>
                    </div>

                    <div class="bg-gradient-to-b from-[#FEF2F2] via-white to-white px-6 py-6 sm:px-7">
                        <span class="block h-[2.5px] w-7 rounded-full bg-[#B51F20]"></span>
                        <p class="mt-3 font-display text-4xl font-extrabold leading-none tracking-[-0.04em] tabular-nums text-[#B51F20] sm:text-[2.75rem]">{{ count($scoreboardData) }}</p>
                        <p class="mt-2.5 text-sm font-extrabold text-[#2E1A0F]">Mata Lomba</p>
                        <p class="mt-0.5 text-xs font-medium text-[#6B5B4E]">Tersebar di Pos Seulawah</p>
                    </div>

                    <div class="bg-gradient-to-b from-[#ECFDF5] via-white to-white px-6 py-6 sm:px-7">
                        <span class="block h-[2.5px] w-7 rounded-full bg-[#15803D]"></span>
                        <p class="mt-3 font-display text-4xl font-extrabold leading-none tracking-[-0.04em] tabular-nums text-[#15803D] sm:text-[2.75rem]">3</p>
                        <p class="mt-2.5 text-sm font-extrabold text-[#2E1A0F]">Sesi Harian</p>
                        <p class="mt-0.5 text-xs font-medium text-[#6B5B4E]">Pagi &middot; Siang/Sore &middot; Malam</p>
                    </div>

                    <div class="bg-gradient-to-b from-[#FFFBEB] via-white to-white px-6 py-6 sm:px-7">
                        <span class="block h-[2.5px] w-7 rounded-full bg-[#D97706]"></span>
                        <p class="mt-3 font-display text-4xl font-extrabold leading-none tracking-[-0.04em] tabular-nums text-[#B45309] sm:text-[2.75rem]">30–60</p>
                        <p class="mt-2.5 text-sm font-extrabold text-[#2E1A0F]">Menit Input Nilai</p>
                        <p class="mt-0.5 text-xs font-medium text-[#6B5B4E]">Batas Otomatis Server</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- BAGIAN 2: STICKY DAY SWITCHER + VERTICAL TIME-BLOCK TIMELINE (CLEAN WHITE -> IVORY) --}}
    <section class="bg-gradient-to-b from-white via-[#FFFDF9] to-[#FAF4EC]">
        <nav aria-label="Pilih hari jadwal" class="sticky top-[74px] z-20 border-b border-[#E7DDD3] bg-white/95 backdrop-blur-xl">
            <div class="mx-auto flex max-w-7xl items-center gap-1 overflow-x-auto px-4 sm:px-6 lg:px-8">
                @foreach($scheduleDays as $day)
                    @php $dNum = (int) $day['day_number']; @endphp
                    <button
                        type="button"
                        @click="selectDay({{ $dNum }})"
                        class="relative flex shrink-0 cursor-pointer items-center gap-2.5 border-b-[3px] px-4 py-3.5 text-left transition focus:outline-none sm:px-5"
                        :class="activeDay === {{ $dNum }}
                            ? 'border-b-[#B51F20] text-[#2E1A0F]'
                            : 'border-b-transparent text-[#7A6A5C] hover:text-[#2E1A0F]'"
                    >
                        <span
                            class="inline-flex h-7 min-w-[2.25rem] items-center justify-center rounded-lg px-2 text-[11px] font-extrabold transition"
                            :class="activeDay === {{ $dNum }}
                                ? 'bg-[#B51F20] text-white'
                                : 'bg-[#F5ECE2] text-[#6B4A36]'"
                        >{{ $dNum === 0 ? 'H-1' : 'H' . $dNum }}</span>
                        <span>
                            <span class="block font-display text-xs font-extrabold leading-tight sm:text-sm">{{ $day['day_name'] }}, {{ $day['day_of_month'] }} {{ ucfirst(strtolower($day['short_month_upper'])) }}</span>
                            <span class="block text-[10px] font-semibold text-[#8C7A6B]">{{ $day['total_count'] }} Agenda</span>
                        </span>
                    </button>
                @endforeach
            </div>
        </nav>

        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-12 lg:px-8">
            {{-- Filter Toolbar Ramping --}}
            <div class="flex flex-col gap-3 rounded-2xl border border-[#E7DDD3] bg-white p-3 shadow-xs lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-wrap items-center gap-2">
                    <div class="inline-flex rounded-xl border border-[#E7DDD3] bg-[#FAF8F5] p-1">
                        <template x-for="tab in sessionTabs" :key="'sess-' + tab.key">
                            <button
                                type="button"
                                @click="activeSession = tab.key"
                                class="cursor-pointer rounded-lg px-3 py-1.5 text-[11px] font-extrabold transition"
                                :class="activeSession === tab.key
                                    ? 'bg-[#3B2114] text-white shadow-xs'
                                    : 'text-[#6B4A36] hover:text-[#2E1A0F]'"
                                x-text="tab.label"
                            ></button>
                        </template>
                    </div>

                    <select
                        x-model="selectedCategory"
                        aria-label="Filter kategori jadwal"
                        class="h-9 cursor-pointer rounded-xl border border-[#E7DDD3] bg-[#FAF8F5] px-3 text-xs font-bold text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none"
                    >
                        <option value="semua">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="relative w-full lg:w-64">
                    <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#8C7A6B]"></i>
                    <input
                        type="text"
                        x-model="search"
                        placeholder="Cari kegiatan atau pos..."
                        class="h-9 w-full rounded-xl border border-[#E7DDD3] bg-[#FAF8F5] pl-8.5 pr-3.5 text-xs font-semibold text-[#2E1A0F] placeholder:text-[#A39386] focus:border-[#4A2C1D] focus:bg-white focus:outline-none"
                    >
                </div>
            </div>

            {{-- Vertical Time-Block Timeline (Server-Rendered) --}}
            @if(($totalAgendaItems ?? 0) === 0)
                <div class="mt-8 rounded-[24px] border border-dashed border-[#DFD2C5] bg-white px-6 py-16 text-center shadow-xs">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FAF3EA] text-[#B45309] ring-1 ring-[#E7DDD3]">
                        <i data-lucide="calendar-clock" class="h-6 w-6"></i>
                    </span>
                    <h3 class="mt-4 font-display text-lg font-extrabold text-[#2E1A0F]">Jadwal Resmi Belum Dipublikasikan</h3>
                    <p class="mx-auto mt-1.5 max-w-md text-xs font-medium leading-relaxed text-[#6B5B4E] sm:text-sm">
                        Penjadwalan lomba LT-IV Aceh 2027 sedang disusun oleh Panitia Kwarda Aceh. Silakan cek secara berkala untuk jadwal resminya.
                    </p>
                </div>
            @else
            <div class="mt-8">
                @foreach($scheduleDays as $day)
                    @php
                        $dNum = (int) $day['day_number'];
                        $groupedSessions = [
                            'pagi' => ['title' => 'Sesi Pagi', 'range' => '05:00 – 11:59 WIB', 'icon' => 'sparkles', 'items' => collect($day['items'])->where('session', 'pagi')->values()->all()],
                            'siang' => ['title' => 'Sesi Siang & Sore', 'range' => '12:00 – 17:59 WIB', 'icon' => 'compass', 'items' => collect($day['items'])->where('session', 'siang')->values()->all()],
                            'malam' => ['title' => 'Sesi Malam', 'range' => '18:00 – 23:00 WIB', 'icon' => 'tent', 'items' => collect($day['items'])->where('session', 'malam')->values()->all()],
                        ];
                    @endphp

                    <div x-show="activeDay === {{ $dNum }}" x-cloak class="lt4-fade-swap space-y-8">
                        <div class="flex flex-col justify-between gap-2 border-b border-[#E7DDD3] pb-4 sm:flex-row sm:items-end">
                            <div>
                                <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#B51F20]">
                                    {{ $dNum === 0 ? 'Hari Kedatangan (H-1)' : 'Hari Pelaksanaan 0' . $dNum }}
                                </p>
                                <h2 class="mt-1 font-display text-2xl font-extrabold tracking-[-0.025em] text-[#2E1A0F]">
                                    {{ $day['full_date'] }}
                                </h2>
                                <p class="mt-0.5 text-sm font-medium text-[#6B5B4E]">{{ $day['theme'] }}</p>
                            </div>
                            <span class="self-start rounded-full bg-[#EFE6DC] px-3.5 py-1 text-xs font-bold tabular-nums text-[#4A2C1D] sm:self-auto">
                                {{ $day['time_range'] }}
                            </span>
                        </div>

                        @foreach($groupedSessions as $sessionKey => $session)
                            @if(count($session['items']) > 0)
                                <div x-show="sessionHasVisible({{ $dNum }}, '{{ $sessionKey }}')" class="space-y-3">
                                    <div class="flex items-center gap-2.5">
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-[#2E1A0F] text-[#FCD34D]">
                                            <i data-lucide="{{ $session['icon'] }}" class="h-3.5 w-3.5"></i>
                                        </span>
                                        <h3 class="font-display text-sm font-extrabold uppercase tracking-[0.1em] text-[#2E1A0F]">{{ $session['title'] }}</h3>
                                        <span class="text-xs font-semibold text-[#8C7A6B]">{{ $session['range'] }}</span>
                                        <span class="h-px flex-1 bg-[#E7DDD3]" aria-hidden="true"></span>
                                    </div>

                                    <div class="space-y-3">
                                        @foreach($session['items'] as $item)
                                            @php
                                                $isLomba = ($item['kind'] ?? 'umum') === 'lomba';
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
                                                    default => 'bg-slate-100 text-slate-600',
                                                };
                                                $badgeText = match ($status) {
                                                    'selesai' => 'Selesai',
                                                    'input_nilai' => 'Menunggu Nilai',
                                                    'eskalasi_telat' => 'Perlu Eskalasi',
                                                    'berlangsung' => 'Berlangsung',
                                                    default => 'Terjadwal',
                                                };
                                                $haystack = strtolower(($item['code'] ?? '') . ' ' . ($item['name'] ?? '') . ' ' . ($item['location_post'] ?? '') . ' ' . ($item['category'] ?? ''));
                                            @endphp

                                            <div x-show="matchesItem('{{ $sessionKey }}', {{ Js::from($item['category']) }}, {{ Js::from($haystack) }})" class="flex flex-col gap-2 sm:flex-row sm:items-stretch sm:gap-4">
                                                <div class="flex items-center gap-3 sm:w-32 sm:shrink-0 sm:flex-col sm:items-end sm:justify-center sm:gap-0.5 sm:text-right">
                                                    <div class="flex items-center gap-2">
                                                        <span class="font-display text-lg font-extrabold leading-none tabular-nums text-[#2E1A0F]">{{ $item['start_time'] }}</span>
                                                        <span class="h-2.5 w-2.5 shrink-0 rounded-full ring-4 ring-[#FAF7F3] {{ $dotColor }}" aria-hidden="true"></span>
                                                    </div>
                                                    <span class="text-[11px] font-semibold tabular-nums text-[#8C7A6B]">s/d {{ $item['end_time'] }}</span>
                                                </div>

                                                <article class="flex flex-1 flex-col justify-between gap-3 rounded-2xl border border-[#E7DDD3] border-l-4 bg-white px-5 py-4 shadow-xs transition hover:shadow-md sm:flex-row sm:items-center {{ $isLomba ? 'border-l-[#B51F20]' : 'border-l-[#D97706]' }}">
                                                    <div class="min-w-0 flex-1">
                                                        <div class="flex flex-wrap items-center gap-2">
                                                            <span class="text-[10px] font-extrabold uppercase tracking-wider {{ $isLomba ? 'text-[#B51F20]' : 'text-[#B45309]' }}">
                                                                {{ $isLomba ? 'Lomba · ' . $item['code'] : 'Umum · ' . $item['code'] }}
                                                            </span>
                                                            <span class="text-[#D6C7B8]" aria-hidden="true">&middot;</span>
                                                            <span class="text-[11px] font-semibold text-[#7A6A5C]">{{ $item['location_post'] ?: 'Area Perkemahan' }}</span>
                                                        </div>
                                                        <h4 class="mt-1 font-display text-base font-extrabold leading-snug text-[#2E1A0F]">{{ $item['name'] }}</h4>
                                                    </div>

                                                    <div class="flex shrink-0 items-center gap-2.5 sm:justify-end">
                                                        <span class="rounded-full px-3 py-1 text-[11px] font-extrabold {{ $badgeStyle }}">{{ $badgeText }}</span>
                                                        @if($isLomba)
                                                            <a href="{{ route('tv-mode') }}" class="lt4-press inline-flex items-center gap-1 rounded-full border border-[#B51F20]/25 bg-[#FEF2F2] px-3 py-1 text-[11px] font-extrabold text-[#B51F20] transition hover:bg-[#B51F20] hover:text-white">
                                                                <span>Live Score</span>
                                                                <i data-lucide="arrow-right" class="h-3 w-3"></i>
                                                            </a>
                                                        @endif
                                                    </div>
                                                </article>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach

                        <div x-show="dayVisibleCount({{ $dNum }}) === 0" x-cloak class="rounded-2xl border border-dashed border-[#DFD2C5] bg-white px-6 py-12 text-center">
                            <p class="font-display text-sm font-extrabold text-[#2E1A0F]">Tidak ada agenda yang sesuai filter</p>
                            <button type="button" @click="resetFilters()" class="lt4-press mt-3 inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-full border border-[#DFD2C5] bg-[#FAF7F3] px-4 text-xs font-extrabold text-[#4A2C1D] hover:bg-[#EFE6DC]">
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

    {{-- BAGIAN 3: JENDELA PENILAIAN 30–60 MENIT (DEEP WARM SCOUT COCOA ANCHOR) --}}
    <section class="relative overflow-hidden border-t border-[#4A2C1D] bg-gradient-to-br from-[#3B2114] via-[#2E190E] to-[#211109] text-white">
        <img src="{{ asset('images/gallery/seulawah-drone-arena.jpg') }}" alt="" aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-[0.1]">
        <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-[#F59E0B]/20 blur-3xl"></div>

        <div data-reveal class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div class="max-w-xl">
                    <p class="inline-flex rounded-full border border-[#F59E0B]/35 bg-[#F59E0B]/15 px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#FCD34D]">
                        Aturan Penilaian Server
                    </p>
                    <h2 class="mt-3 font-display text-2xl font-extrabold text-white sm:text-3xl">
                        Jendela Penilaian 30–60 Menit
                    </h2>
                </div>
                <a href="{{ route('tv-mode') }}" class="lt4-press inline-flex h-10 shrink-0 items-center gap-2 self-start rounded-full bg-gradient-to-b from-[#F59E0B] to-[#D97706] px-5 text-xs font-black text-[#24130A] sm:self-auto">
                    <span>Pantau Live Score</span>
                    <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                </a>
            </div>

            <div class="mt-7 grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="rounded-[24px] border border-white/15 bg-black/25 p-6 backdrop-blur-md">
                    <div class="flex items-start gap-3.5">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-500/20 text-emerald-300">
                            <i data-lucide="check-circle-2" class="h-5 w-5"></i>
                        </span>
                        <div>
                            <h3 class="font-display text-base font-extrabold text-white">Input Tepat Waktu</h3>
                            <p class="mt-1 text-xs leading-relaxed text-amber-100/80 sm:text-sm">
                                Dewan juri memasukkan nilai memakai kode regu dan melampirkan foto lembar penilaian asli dari pos lomba.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="rounded-[24px] border border-white/15 bg-black/25 p-6 backdrop-blur-md">
                    <div class="flex items-start gap-3.5">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#F59E0B]/20 text-[#FCD34D]">
                            <i data-lucide="lock" class="h-5 w-5"></i>
                        </span>
                        <div>
                            <h3 class="font-display text-base font-extrabold text-white">Kunci Otomatis Server</h3>
                            <p class="mt-1 text-xs leading-relaxed text-amber-100/80 sm:text-sm">
                                Setelah tenggat lewat, form penilaian terkunci otomatis. Perpanjangan hanya melalui eskalasi resmi Panitia/Admin IT.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
@php
    $scheduleIndexData = collect($scheduleDays)->mapWithKeys(fn ($d) => [
        $d['day_number'] => collect($d['items'])->map(fn ($it) => [
            'session' => $it['session'],
            'category' => $it['category'],
            'hay' => strtolower(($it['code'] ?? '') . ' ' . ($it['name'] ?? '') . ' ' . ($it['location_post'] ?? '') . ' ' . ($it['category'] ?? '')),
        ])->values()->all(),
    ])->all();
@endphp
<script>
    function lt4Jadwal() {
        const indexData = @json($scheduleIndexData);

        return {
            activeDay: {{ (int) $initialDay }},
            activeSession: 'semua',
            selectedCategory: 'semua',
            search: '',
            sessionTabs: [
                { key: 'semua', label: 'Semua' },
                { key: 'pagi', label: 'Pagi' },
                { key: 'siang', label: 'Siang' },
                { key: 'malam', label: 'Malam' },
            ],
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

            matchesItem(session, category, hay) {
                if (this.activeSession !== 'semua' && session !== this.activeSession) {
                    return false;
                }
                if (this.selectedCategory !== 'semua' && category !== this.selectedCategory) {
                    return false;
                }
                const q = this.search.trim().toLowerCase();
                if (q !== '' && !hay.includes(q)) {
                    return false;
                }
                return true;
            },

            sessionHasVisible(dayNum, sessionKey) {
                if (this.activeSession !== 'semua' && this.activeSession !== sessionKey) {
                    return false;
                }
                const list = this.indexData[dayNum] || [];
                return list.some((it) => it.session === sessionKey && this.matchesItem(it.session, it.category, it.hay));
            },

            dayVisibleCount(dayNum) {
                const list = this.indexData[dayNum] || [];
                return list.filter((it) => this.matchesItem(it.session, it.category, it.hay)).length;
            },

            resetFilters() {
                this.activeSession = 'semua';
                this.selectedCategory = 'semua';
                this.search = '';
            },
        };
    }
</script>
@endpush
