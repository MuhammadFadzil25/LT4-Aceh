@extends('layouts.dashboard')

@section('title', 'Dashboard Dewan Juri')
@section('page-heading', 'Dashboard Dewan Juri')

@section('content')
@php
    $competitionsPayload = $competitions ?? [];
    $dayNumbersPayload = $dayNumbers ?? [];
    $openCompList = collect($competitionsPayload)->filter(fn ($c) => ($c['window_info']['state'] ?? '') === 'buka')->values();
    $overallPercent = ($stats['total_target'] ?? 0) > 0
        ? (int) min(100, round((($stats['total_submitted'] ?? 0) / $stats['total_target']) * 100))
        : 0;
@endphp
<div x-data="juriDashboard()" class="space-y-4 font-[Figtree] sm:space-y-6">

    {{-- HERO DEWAN JURI (CLEAN & RESPONSIF) --}}
    <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_45px_-26px_rgba(36,19,10,0.45)] sm:rounded-[24px]">
        <div class="h-1 w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

        <div class="px-4 py-5 sm:px-7 sm:py-6">
            <div class="flex flex-col justify-between gap-4 border-b border-white/15 pb-4 sm:flex-row sm:items-center sm:pb-5">
                <div class="min-w-0">
                    <h2 class="font-[Nunito] text-xl font-black tracking-tight text-white sm:text-3xl">
                        {{ $user->name }}
                    </h2>
                    <p class="mt-1 text-xs font-medium text-amber-100/90 sm:text-sm">
                        Dewan Juri · {{ $activeEvent->name }} · {{ $activeEvent->location }}
                    </p>
                </div>

                <div class="shrink-0">
                    @if (count($competitionsPayload) > 0)
                        <button
                            type="button"
                            @click="openPickModal()"
                            class="inline-flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#F59E0B] px-6 text-xs font-extrabold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D] sm:w-auto"
                        >
                            <i data-lucide="clipboard-check" class="h-4 w-4"></i>
                            <span>Input Nilai</span>
                        </button>
                    @endif
                </div>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-2.5 sm:gap-3 lg:grid-cols-4">
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-3.5 py-3 sm:px-4">
                    <p class="text-[11px] font-bold text-amber-100/90">Lomba Ditugaskan</p>
                    <p class="mt-1 text-xl font-extrabold tabular-nums text-white sm:text-2xl">{{ $stats['total_competitions'] }}</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-3.5 py-3 sm:px-4">
                    <p class="text-[11px] font-bold text-emerald-300">Lomba Dibuka</p>
                    <p class="mt-1 text-xl font-extrabold tabular-nums text-white sm:text-2xl">{{ $stats['open_competitions'] }}</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-3.5 py-3 sm:px-4">
                    <p class="text-[11px] font-bold text-[#FCD34D]">Nilai Final Anda</p>
                    <p class="mt-1 text-xl font-extrabold tabular-nums text-white sm:text-2xl">
                        {{ $stats['total_submitted'] }} <span class="text-xs font-semibold text-amber-100/75 sm:text-sm">/ {{ $stats['total_target'] }}</span>
                    </p>
                    <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-white/15">
                        <div class="h-full rounded-full bg-[#F59E0B]" style="width: {{ $overallPercent }}%"></div>
                    </div>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-3.5 py-3 sm:px-4">
                    <p class="text-[11px] font-bold text-amber-100/90">Berkas Diarsipkan</p>
                    <p class="mt-1 text-xl font-extrabold tabular-nums text-white sm:text-2xl">
                        {{ $stats['uploaded_sheets_count'] }} <span class="text-xs font-semibold text-amber-100/75 sm:text-sm">/ {{ $stats['total_competitions'] }}</span>
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- SPOTLIGHT: LOMBA YANG SEDANG DIBUKA SEKARANG --}}
    @if ($openCompList->isNotEmpty())
        @php
            $activeSpot = $openCompList->first();
        @endphp
        <section class="flex flex-col justify-between gap-3.5 rounded-[22px] border border-emerald-300 bg-gradient-to-r from-emerald-50 via-white to-emerald-50/50 px-4 py-4 shadow-xs sm:flex-row sm:items-center sm:rounded-[24px] sm:px-6">
            <div class="flex min-w-0 items-center gap-3">
                <span class="flex h-11 w-12 shrink-0 items-center justify-center rounded-xl bg-[#15803D] text-xs font-extrabold text-white">
                    {{ $activeSpot['code'] }}
                </span>
                <div class="min-w-0">
                    <p class="text-[10px] font-black uppercase tracking-[0.14em] text-[#15803D]">
                        Sedang Dibuka Sekarang
                        @if ($openCompList->count() > 1)
                            · +{{ $openCompList->count() - 1 }} lomba lain
                        @endif
                    </p>
                    <p class="truncate text-sm font-extrabold text-slate-900">{{ $activeSpot['name'] }}</p>
                    <p class="text-[11px] font-medium text-slate-600">
                        Hari {{ $activeSpot['day_number'] }} · {{ $activeSpot['time_range'] }} · {{ $activeSpot['location_post'] }} · {{ $activeSpot['submitted_count'] }}/{{ $activeSpot['total_teams'] }} regu final
                    </p>
                </div>
            </div>
            <a href="{{ $activeSpot['url'] }}" class="inline-flex h-10 w-full shrink-0 items-center justify-center gap-2 rounded-xl bg-[#15803D] px-5 text-xs font-extrabold text-white shadow-xs transition hover:bg-[#166534] sm:w-auto">
                <span>Mulai Input Nilai</span>
                <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
            </a>
        </section>
    @endif

    {{-- JADWAL LOMBA TUGAS ANDA --}}
    <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-white shadow-xs sm:rounded-[24px]">
        <div class="flex flex-col justify-between gap-3 border-b border-[#E7DDD1] bg-[#FAF6F0] px-4 py-4 sm:flex-row sm:items-center sm:px-6">
            <div>
                <h3 class="text-base font-extrabold text-[#4A2C1D]">Jadwal Lomba Tugas Anda</h3>
                <p class="text-xs font-medium text-slate-600">Pilih mata lomba untuk membuka form input nilai, status panel juri, dan rubrik pos.</p>
            </div>

            @if (count($dayNumbersPayload) > 1)
                <div class="inline-flex flex-wrap gap-1 rounded-xl border border-slate-200 bg-white p-1 text-xs">
                    <button
                        type="button"
                        @click="dayFilter = 0"
                        class="cursor-pointer rounded-lg px-3 py-1.5 font-bold transition"
                        :class="dayFilter === 0 ? 'bg-[#4A2C1D] text-white' : 'text-slate-700 hover:bg-[#FAF8F5] hover:text-[#4A2C1D]'"
                    >
                        Semua Hari
                    </button>
                    @foreach ($dayNumbersPayload as $d)
                        <button
                            type="button"
                            @click="dayFilter = {{ (int) $d }}"
                            class="cursor-pointer rounded-lg px-3 py-1.5 font-bold transition"
                            :class="dayFilter === {{ (int) $d }} ? 'bg-[#4A2C1D] text-white' : 'text-slate-700 hover:bg-[#FAF8F5] hover:text-[#4A2C1D]'"
                        >
                            Hari {{ $d }}
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        @if (count($competitionsPayload) === 0)
            <div class="px-6 py-12 text-center">
                <p class="text-sm font-bold text-[#4A2C1D]">Belum Ada Penugasan Mata Lomba</p>
                <p class="mt-1 text-xs text-slate-600">Hubungi Admin IT atau Koordinator Kwarda untuk penugasan cabang lomba Anda.</p>
            </div>
        @else
            {{-- TAMPILAN MOBILE / IPHONE --}}
            <div class="divide-y divide-slate-200/80 md:hidden">
                @foreach ($competitionsPayload as $comp)
                    @php
                        $state = $comp['window_info']['state'];
                        $statusCls = match ($state) {
                            'buka' => 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-300',
                            'belum_mulai' => 'bg-amber-50 text-[#92400E] ring-1 ring-amber-300',
                            'selesai' => 'bg-slate-100 text-slate-700 ring-1 ring-slate-200',
                            default => 'bg-red-50 text-[#B51F20] ring-1 ring-red-300',
                        };
                    @endphp
                    <div x-show="dayFilter === 0 || dayFilter === {{ (int) $comp['day_number'] }}" class="space-y-3 bg-white p-4">
                        <div class="flex items-start justify-between gap-2.5">
                            <div class="flex min-w-0 items-center gap-2.5">
                                <span class="inline-flex h-10 w-11 shrink-0 items-center justify-center rounded-xl bg-[#4A2C1D] text-xs font-extrabold text-[#FCD34D]">
                                    {{ $comp['code'] }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-extrabold text-slate-900">{{ $comp['name'] }}</p>
                                    <p class="mt-0.5 text-[11px] font-medium text-slate-600">
                                        Hari {{ $comp['day_number'] }} · {{ $comp['time_range'] }}
                                    </p>
                                </div>
                            </div>
                            <span class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-bold {{ $statusCls }}">
                                {{ $comp['window_info']['badge_label'] }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between gap-2 text-xs font-medium text-slate-600">
                            <span class="truncate">{{ $comp['location_post'] }}</span>
                            <span class="shrink-0 font-bold tabular-nums text-[#4A2C1D]">{{ $comp['submitted_count'] }}/{{ $comp['total_teams'] }} final</span>
                        </div>

                        <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-200">
                            <div class="h-full rounded-full bg-[#15803D]" style="width: {{ $comp['progress_percent'] }}%"></div>
                        </div>

                        <a href="{{ $comp['url'] }}" class="inline-flex h-10 w-full items-center justify-center gap-1.5 rounded-xl bg-[#4A2C1D] px-4 text-xs font-bold text-white transition hover:bg-[#3B2114]">
                            <span>Buka Penilaian</span>
                            <i data-lucide="arrow-right" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                        </a>
                    </div>
                @endforeach
            </div>

            {{-- TAMPILAN TABLET / DESKTOP --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-black/[0.06] bg-white text-xs font-bold uppercase tracking-wider text-[#4A2C1D]">
                        <tr>
                            <th class="px-6 py-3.5">Lomba</th>
                            <th class="px-4 py-3.5">Jadwal</th>
                            <th class="px-4 py-3.5">Lokasi Pos</th>
                            <th class="px-4 py-3.5 text-center">Progres</th>
                            <th class="px-4 py-3.5 text-center">Berkas Asli</th>
                            <th class="px-4 py-3.5 text-center">Status</th>
                            <th class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/80">
                        @foreach ($competitionsPayload as $comp)
                            @php
                                $state = $comp['window_info']['state'];
                                $statusCls = match ($state) {
                                    'buka' => 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-300',
                                    'belum_mulai' => 'bg-amber-50 text-[#92400E] ring-1 ring-amber-300',
                                    'selesai' => 'bg-slate-100 text-slate-700 ring-1 ring-slate-200',
                                    default => 'bg-red-50 text-[#B51F20] ring-1 ring-red-300',
                                };
                            @endphp
                            <tr x-show="dayFilter === 0 || dayFilter === {{ (int) $comp['day_number'] }}" class="bg-white transition hover:bg-[#FAF8F5]/70">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="inline-flex h-10 w-11 shrink-0 items-center justify-center rounded-xl bg-[#4A2C1D] text-xs font-extrabold text-[#FCD34D]">
                                            {{ $comp['code'] }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-bold text-slate-900">{{ $comp['name'] }}</p>
                                            <p class="mt-0.5 text-[11px] font-medium text-slate-600">
                                                Bertugas sebagai <strong class="text-[#4A2C1D]">{{ $comp['judge_initial'] }}</strong> · Panel {{ $comp['panel_count'] }} juri
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4">
                                    <p class="font-bold text-slate-900">Hari {{ $comp['day_number'] }} · {{ $comp['date_label'] }}</p>
                                    <p class="mt-0.5 text-[11px] tabular-nums text-slate-600">{{ $comp['time_range'] }}</p>
                                </td>
                                <td class="px-4 py-4 font-semibold text-slate-700">
                                    {{ $comp['location_post'] }}
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <p class="font-extrabold tabular-nums text-[#4A2C1D]">
                                        {{ $comp['submitted_count'] }} / {{ $comp['total_teams'] }}
                                    </p>
                                    <div class="mx-auto mt-1 h-1.5 w-20 overflow-hidden rounded-full bg-slate-200">
                                        <div class="h-full rounded-full bg-[#15803D]" style="width: {{ $comp['progress_percent'] }}%"></div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-center">
                                    @if ($comp['official_sheet_uploaded'])
                                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold text-[#15803D] ring-1 ring-emerald-300">Diarsipkan</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-bold text-slate-700">Belum</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-center">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-bold {{ $statusCls }}">
                                        {{ $comp['window_info']['badge_label'] }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <a href="{{ $comp['url'] }}" class="inline-flex h-9 items-center gap-1.5 rounded-xl bg-[#4A2C1D] px-4 text-xs font-bold text-white transition hover:bg-[#3B2114]">
                                        <span>Buka Lomba</span>
                                        <i data-lucide="arrow-right" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    {{-- MODAL PILIH LOMBA (RESPONSIF MOBILE SHEET / DESKTOP MODAL) --}}
    <div x-show="pickModalOpen" x-cloak class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/60 p-0 backdrop-blur-xs sm:items-center sm:p-4" @keydown.escape.window="pickModalOpen = false">
        <div @click.outside="pickModalOpen = false" class="flex max-h-[88dvh] w-full max-w-lg flex-col overflow-hidden rounded-t-[24px] bg-white shadow-2xl sm:rounded-[26px]">
            <div class="flex shrink-0 items-center justify-between border-b border-[#E7DDD1] bg-[#FAF6F0] px-4 py-4 sm:px-6">
                <div class="min-w-0">
                    <h3 class="text-base font-extrabold text-[#4A2C1D]">Pilih Mata Lomba</h3>
                    <p class="text-xs font-medium text-slate-600">Pilih cabang lomba yang ingin Anda buka untuk input nilai.</p>
                </div>
                <button type="button" @click="pickModalOpen = false" class="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-slate-300 bg-white text-slate-700 hover:bg-slate-50" aria-label="Tutup modal">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <div class="flex-1 divide-y divide-slate-200/80 overflow-y-auto">
                @foreach ($competitionsPayload as $comp)
                    @php
                        $st = $comp['window_info']['state'];
                        $pillCls = match ($st) {
                            'buka' => 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-300',
                            'belum_mulai' => 'bg-amber-50 text-[#92400E] ring-1 ring-amber-300',
                            'selesai' => 'bg-slate-100 text-slate-700 ring-1 ring-slate-200',
                            default => 'bg-red-50 text-[#B51F20] ring-1 ring-red-300',
                        };
                    @endphp
                    <a href="{{ $comp['url'] }}" class="flex items-center justify-between gap-3 bg-white px-4 py-4 transition hover:bg-[#FAF8F5] sm:px-6">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="inline-flex h-10 w-11 shrink-0 items-center justify-center rounded-xl bg-[#4A2C1D] text-xs font-extrabold text-[#FCD34D]">
                                {{ $comp['code'] }}
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-slate-900">{{ $comp['name'] }}</p>
                                <p class="mt-0.5 truncate text-[11px] font-medium text-slate-600">
                                    Hari {{ $comp['day_number'] }} · {{ $comp['time_range'] }} · {{ $comp['location_post'] }}
                                </p>
                            </div>
                        </div>

                        <div class="flex shrink-0 flex-col items-end gap-1">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $pillCls }}">
                                {{ $comp['window_info']['badge_label'] }}
                            </span>
                            <span class="text-[10px] font-semibold tabular-nums text-slate-600">
                                {{ $comp['submitted_count'] }}/{{ $comp['total_teams'] }} final
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function juriDashboard() {
        return {
            dayFilter: 0,
            pickModalOpen: false,

            openPickModal() {
                this.pickModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            }
        };
    }
</script>
@endpush
