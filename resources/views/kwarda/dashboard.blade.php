@extends('layouts.dashboard')

@section('title', 'Ringkasan Kwarda')
@section('page-heading', 'Dashboard Kwarda')

@section('content')
<div
    x-data="{
        feed: @js($activityFeed),
        notifications: @js($notifications),
        agendaDays: @js($agendaDays),
        agendaDay: {{ $activeAgendaDay }},
        agendaFilter: 'semua',
        history: [],
        historyHasMore: null,
        historyError: false,
        regSearch: '',
        roleFilter: 'semua',
        notifCategory: 'semua',
        get currentAgendaDay() {
            return this.agendaDays.find(d => Number(d.day_number) === Number(this.agendaDay)) || this.agendaDays[0] || { items: [], total: 0, completed: 0, waiting_count: 0, late_count: 0, percent: 0 };
        },
        get filteredAgendaItems() {
            const items = this.currentAgendaDay.items || [];
            if (this.agendaFilter === 'semua') return items;
            if (this.agendaFilter === 'aktif') return items.filter(i => ['berlangsung', 'input_nilai', 'eskalasi_telat'].includes(i.status));
            return items.filter(i => i.status === this.agendaFilter);
        },
        get activeRundownItems() {
            return this.filteredAgendaItems.filter(i => i.status !== 'selesai');
        },
        get completedRundownItems() {
            return this.filteredAgendaItems.filter(i => i.status === 'selesai');
        },
        agendaAccentBar(status, kind = 'lomba') {
            if (status === 'selesai') return 'bg-[#15803D]';
            if (kind === 'lomba' && ['input_nilai', 'eskalasi_telat'].includes(status)) return 'bg-[#D97706]';
            if (status === 'berlangsung') return 'bg-sky-500';
            return 'bg-[#DFD2C5]';
        },
        agendaStatusBadge(status, kind = 'lomba') {
            if (status === 'selesai') return 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200';
            if (kind === 'lomba' && ['input_nilai', 'eskalasi_telat'].includes(status)) return 'bg-amber-50 text-[#B45309] ring-1 ring-amber-200';
            if (status === 'berlangsung') return 'bg-sky-50 text-sky-700 ring-1 ring-sky-200';
            return 'bg-slate-100 text-slate-600';
        },
        agendaStatusText(status, kind = 'lomba') {
            if (status === 'selesai') return 'Selesai';
            if (kind === 'lomba' && ['input_nilai', 'eskalasi_telat'].includes(status)) return 'Menunggu Proses Input Nilai';
            if (status === 'berlangsung') return 'Berlangsung';
            return 'Terjadwal';
        },
        get filteredRegistrations() {
            const q = this.regSearch.trim().toLowerCase();
            if (!q) return this.feed.registrations;
            return this.feed.registrations.filter(r =>
                (r.name || '').toLowerCase().includes(q) ||
                (r.regu_info || '').toLowerCase().includes(q) ||
                (r.verify_badge || '').toLowerCase().includes(q)
            );
        },
        get activities() {
            const rows = [...this.feed.activities, ...this.history];
            return rows.filter((row, index) => rows.findIndex(item => item.id === row.id) === index);
        },
        get filteredActivities() {
            if (this.roleFilter === 'semua') return this.activities;
            return this.activities.filter(row => (row.role || '').toLowerCase() === this.roleFilter);
        },
        get filteredNotifications() {
            if (this.notifCategory === 'semua') return this.notifications;
            return this.notifications.filter(n => (n.category || '').toLowerCase() === this.notifCategory);
        },
        async loadHistory() {
            const last = this.activities.at(-1);
            if (!last) return;
            try {
                const response = await fetch(@js(route('kwarda.dashboard.aktivitas')) + '?before=' + last.id, { headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error();
                const data = await response.json();
                this.history.push(...data.activities);
                this.historyHasMore = data.hasMore;
                this.historyError = false;
            } catch (error) {
                this.historyError = true;
            }
        }
    }"
    x-init="setInterval(async () => {
        if (document.visibilityState !== 'visible' || !navigator.onLine) return;
        try {
            const response = await fetch(@js(route('kwarda.dashboard.aktivitas')), { headers: { Accept: 'application/json' } });
            if (response.ok) feed = await response.json();
        } catch (error) {}
    }, 15000)"
    class="space-y-6"
>

    {{-- Banner Selamat Datang (Design System Resmi + Hairline 4 Warna) --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_42px_-26px_rgba(36,19,10,0.35)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="px-5 py-4 sm:px-6 sm:py-5">
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
            <div class="max-w-2xl">
                <h2 class="font-display text-2xl font-bold leading-tight text-white sm:text-[1.75rem]">
                    {{ $user->name }}
                </h2>
                <p class="mt-1 text-xs font-medium text-amber-100/85">
                    {{ $user->roleLabel($user->effectiveRole()) }}{{ $user->position ? ' · '.$user->position : '' }} · {{ $activeEvent->name }} · {{ $activeEvent->location }}
                </p>

                <div class="mt-2.5 flex flex-wrap items-center gap-2 text-[11px] font-medium">
                    <span class="rounded-lg border border-white/15 bg-black/20 px-2.5 py-1 text-[#FCD34D]">
                        {{ $activeEvent->start_date?->translatedFormat('d M') }} – {{ $activeEvent->end_date?->translatedFormat('d M Y') }} · {{ $countdownBadge }}
                    </span>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('kwarda.pendaftaran.index') }}" class="inline-flex h-10 items-center gap-2 rounded-xl bg-[#F59E0B] px-5 text-sm font-bold text-[#24130A] shadow-md transition hover:bg-[#FCD34D]">
                    Manajemen Pendaftaran
                </a>
                @if ($user->hasKwardaPermission('lihat_penilaian_juri'))
                    <a href="{{ route('kwarda.penilaian.index') }}" class="inline-flex h-10 items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-5 text-sm font-bold text-white transition hover:bg-white/20">
                        Penilaian Dewan Juri
                    </a>
                @else
                    <a href="{{ route('kwarda.publikasi.index') }}" class="inline-flex h-10 items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-5 text-sm font-bold text-white transition hover:bg-white/20">
                        Berita &amp; Publikasi
                    </a>
                @endif
            </div>
        </div>

        {{-- 4 KPI Ringkas di Dalam Hero (Koordinasi & Pengawasan Kwarda) --}}
        <div class="mt-3.5 grid grid-cols-2 gap-2.5 border-t border-white/10 pt-3.5 lg:grid-cols-4">
            <a href="{{ route('kwarda.pendaftaran.index') }}" class="rounded-2xl border border-white/15 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-md transition hover:border-[#F59E0B]/50 hover:bg-white/[0.12]">
                <span class="block truncate text-[11px] font-bold text-amber-100/80">Regu Terverifikasi</span>
                <p class="mt-0.5 text-2xl font-extrabold leading-tight tabular-nums text-white">
                    {{ $stats['verified_teams'] }} <span class="text-xs font-semibold text-amber-100/55">/ {{ $stats['total_teams'] }}</span>
                </p>
                <p class="mt-0.5 text-[11px] font-medium text-emerald-200">{{ $stats['verified_percent'] }}% sudah sah</p>
            </a>

            @if ($user->hasKwardaPermission('lihat_penilaian_juri'))
                <a href="{{ route('kwarda.penilaian.index') }}" class="rounded-2xl border border-white/15 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-md transition hover:border-[#F59E0B]/50 hover:bg-white/[0.12]">
                    <span class="block truncate text-[11px] font-bold text-amber-100/80">Mata Lomba LT-IV</span>
                    <p class="mt-0.5 text-2xl font-extrabold leading-tight tabular-nums text-white">
                        {{ $stats['completed_competitions'] }} <span class="text-xs font-semibold text-amber-100/55">/ {{ $stats['total_competitions'] }}</span>
                    </p>
                    <p class="mt-0.5 text-[11px] font-medium {{ $stats['late_competitions'] > 0 ? 'text-red-300' : 'text-amber-100/75' }}">
                        {{ $stats['late_competitions'] > 0 ? $stats['late_competitions'] . ' lomba terkunci telat' : 'Jadwal aman' }}
                    </p>
                </a>
            @else
                <div class="rounded-2xl border border-white/15 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-md">
                    <span class="block truncate text-[11px] font-bold text-amber-100/80">Mata Lomba LT-IV</span>
                    <p class="mt-0.5 text-2xl font-extrabold leading-tight tabular-nums text-white">
                        {{ $stats['completed_competitions'] }} <span class="text-xs font-semibold text-amber-100/55">/ {{ $stats['total_competitions'] }}</span>
                    </p>
                    <p class="mt-0.5 text-[11px] font-medium {{ $stats['late_competitions'] > 0 ? 'text-red-300' : 'text-amber-100/75' }}">
                        {{ $stats['late_competitions'] > 0 ? $stats['late_competitions'] . ' lomba terkunci telat' : 'Jadwal aman' }}
                    </p>
                </div>
            @endif

            <a href="{{ route('kwarda.petugas.index') }}" class="rounded-2xl border border-white/15 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-md transition hover:border-[#F59E0B]/50 hover:bg-white/[0.12]">
                <span class="block truncate text-[11px] font-bold text-amber-100/80">Kwarda &amp; Panitia</span>
                <p class="mt-0.5 text-2xl font-extrabold leading-tight tabular-nums text-[#FCD34D]">
                    {{ $stats['staff_count'] ?? 0 }}
                </p>
                <p class="mt-0.5 text-[11px] font-medium text-amber-100/75">Akun aktif bertugas</p>
            </a>

            <a href="{{ route('kwarda.publikasi.index') }}" class="rounded-2xl border border-white/15 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-md transition hover:border-[#F59E0B]/50 hover:bg-white/[0.12]">
                <span class="block truncate text-[11px] font-medium text-amber-100/80">Berita &amp; Liputan</span>
                <p class="mt-0.5 font-display text-2xl font-bold leading-tight tabular-nums text-white">{{ $stats['news_count'] }}</p>
                <p class="mt-0.5 text-[11px] font-normal text-amber-100/75">Artikel terbit</p>
            </a>
        </div>
        </div>
    </section>

    {{-- Rundown Kegiatan Hari-H (Sidebar Hero Dark + Berjalan di Atas, Selesai di Bawah) --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="flex flex-col lg:flex-row">
            {{-- Sidebar Pemisah Per Hari (Senada Design System Hero) --}}
            <aside class="w-full shrink-0 bg-[#3B2114] bg-gradient-to-b from-[#3B2114] via-[#4A2C1D] to-[#24130A] p-3 text-white lg:w-56">
                <div class="mb-2 flex items-center justify-between px-1">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-amber-100/90">Rundown Hari-H</h3>
                    <span class="rounded-full bg-[#F59E0B]/20 px-2 py-0.5 text-[10px] font-bold text-[#FCD34D] ring-1 ring-[#F59E0B]/30">
                        {{ $isEventDay ? 'Aktif' : 'H-1 s.d. H4' }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-1.5 sm:grid-cols-5 lg:grid-cols-1">
                    @foreach ($agendaDays as $ad)
                        <button
                            type="button"
                            @click="agendaDay = {{ $ad['day_number'] }}; agendaFilter = 'semua'"
                            class="w-full rounded-xl border px-3 py-1.5 text-left transition"
                            :class="agendaDay === {{ $ad['day_number'] }}
                                ? 'border-[#F59E0B] bg-[#F59E0B] text-[#24130A] shadow-sm'
                                : 'border-white/15 bg-white/[0.08] text-white hover:border-[#F59E0B]/50 hover:bg-white/[0.14]'"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-extrabold">{{ $ad['label'] }}</span>
                                <span
                                    class="rounded-md px-1.5 py-0.5 text-[10px] font-bold tabular-nums"
                                    :class="agendaDay === {{ $ad['day_number'] }}
                                        ? 'bg-[#24130A]/15 text-[#24130A]'
                                        : 'bg-white/10 text-[#FCD34D]'"
                                >
                                    {{ $ad['completed'] }}/{{ $ad['total'] }}
                                </span>
                            </div>
                            <p
                                class="text-[11px] font-medium"
                                :class="agendaDay === {{ $ad['day_number'] }} ? 'text-[#24130A]/80' : 'text-amber-100/75'"
                            >
                                {{ $ad['date_label'] }}
                            </p>
                        </button>
                    @endforeach
                </div>
            </aside>

            {{-- Panel Detail Rundown Kegiatan Per Hari --}}
            <div class="flex min-w-0 flex-1 flex-col bg-white">
                {{-- Header Ringkasan Hari Terpilih --}}
                <div class="flex flex-col justify-between gap-2 border-b border-black/[0.06] px-4 py-2.5 sm:flex-row sm:items-center sm:px-5">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-sm font-extrabold text-[#4A2C1D] sm:text-base" x-text="'Rundown Kegiatan · ' + currentAgendaDay.full_date"></h3>
                            <span class="rounded-full bg-[#FAF8F5] px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#7A523B]" x-text="currentAgendaDay.time_span"></span>
                        </div>
                        <p class="mt-0.5 truncate text-[11px] font-medium text-slate-500" x-text="currentAgendaDay.theme"></p>
                    </div>

                    <div class="flex shrink-0 flex-wrap items-center gap-2">
                        <div class="inline-flex rounded-xl border border-black/[0.07] bg-[#FAF8F5] p-0.5 text-[11px]">
                            @foreach (['semua' => 'Semua', 'aktif' => 'Berjalan', 'selesai' => 'Selesai', 'terjadwal' => 'Terjadwal'] as $afKey => $afLabel)
                                <button
                                    type="button"
                                    @click="agendaFilter = '{{ $afKey }}'"
                                    class="rounded-lg px-2.5 py-1 font-bold transition"
                                    :class="agendaFilter === '{{ $afKey }}' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600 hover:bg-white'"
                                >
                                    {{ $afLabel }}
                                </button>
                            @endforeach
                        </div>
                        <span class="inline-flex h-8 items-center rounded-xl bg-[#FAF8F5] px-3 text-[11px] font-semibold text-slate-500">Mode Lihat</span>
                    </div>
                </div>

                {{-- Daftar Rundown Berjalan (Aktif/Terjadwal di Atas, Selesai di Bawah) --}}
                <div class="max-h-[25rem] space-y-1.5 overflow-y-auto overscroll-contain p-3">
                    {{-- Kegiatan Belum Selesai (Sesuai Urutan Waktu Rundown) --}}
                    <template x-for="item in activeRundownItems" :key="'ag-active-' + item.item_key">
                        <div class="flex flex-col gap-2 rounded-2xl border border-black/[0.07] bg-[#FCFBF9] px-3.5 py-2 transition hover:border-[#D97706]/45 hover:bg-white sm:flex-row sm:items-center">
                            {{-- Kolom Waktu & Garis Status --}}
                            <div class="flex shrink-0 items-center gap-2.5 sm:w-28">
                                <span class="h-8 w-1 shrink-0 rounded-full" :class="agendaAccentBar(item.status, item.kind)"></span>
                                <div>
                                    <p class="text-sm font-extrabold leading-none tabular-nums text-[#4A2C1D]" x-text="item.start_time"></p>
                                    <p class="mt-0.5 text-[11px] font-semibold tabular-nums text-slate-400" x-text="'s.d. ' + item.end_time"></p>
                                </div>
                            </div>

                            {{-- Info Kegiatan, Keterangan Ringkas, Lokasi/Pos & PIC --}}
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span
                                        class="rounded-md px-2 py-0.5 text-[10px] font-extrabold"
                                        :class="item.kind === 'umum' ? 'bg-amber-50 text-[#B45309] ring-1 ring-amber-200/80' : 'bg-[#F5EFE9] text-[#4A2C1D]'"
                                        x-text="item.kind === 'umum' ? item.category : item.code"
                                    ></span>
                                    <p class="truncate text-sm font-bold text-[#1E293B]" x-text="item.name"></p>
                                    <span x-show="item.is_embargoed" class="rounded-full bg-slate-200/80 px-2 py-0.5 text-[10px] font-bold text-slate-700">Embargo</span>
                                </div>
                                <p x-show="item.description" class="mt-0.5 truncate text-[11px] text-slate-500" x-text="item.description"></p>
                                <div class="mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-0.5 text-[11px] font-medium text-slate-500">
                                    <span>Lokasi / Pos: <strong class="font-semibold text-slate-700" x-text="item.location_post"></strong></span>
                                    <template x-if="item.pic_name">
                                        <span>
                                            PIC: <strong class="font-semibold text-[#4A2C1D]" x-text="item.pic_name"></strong><span x-show="item.pic_phone" class="tabular-nums text-slate-400" x-text="' (' + item.pic_phone + ')'"></span>
                                        </span>
                                    </template>
                                    <template x-if="!item.pic_name">
                                        <span class="font-semibold text-[#B45309]">PIC: Belum ditetapkan</span>
                                    </template>
                                    <span x-show="item.kind === 'lomba' && item.status === 'input_nilai'" class="font-semibold text-[#B45309]">Jendela nilai 30–60 menit</span>
                                </div>
                            </div>

                            {{-- Status & Tombol Kelola --}}
                            <div class="flex shrink-0 items-center justify-between gap-2 sm:justify-end">
                                <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold" :class="agendaStatusBadge(item.status, item.kind)" x-text="agendaStatusText(item.status, item.kind)"></span>
                                @if ($canManageJadwal)
                                    <a x-show="item.manage_url" :href="item.manage_url" class="inline-flex h-7 items-center rounded-lg border border-black/10 bg-white px-3 text-[11px] font-bold text-[#4A2C1D] transition hover:border-[#D97706]/50 hover:bg-[#FAF8F5]">
                                        Kelola
                                    </a>
                                @endif
                            </div>
                        </div>
                    </template>

                    {{-- Pemisah & Daftar Kegiatan yang Sudah Selesai --}}
                    <template x-if="completedRundownItems.length > 0">
                        <div class="space-y-1.5 pt-1">
                            <div class="flex items-center gap-2.5 px-1">
                                <span class="h-px flex-1 bg-black/[0.07]"></span>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400" x-text="'Sudah Selesai (' + completedRundownItems.length + ')'"></span>
                                <span class="h-px flex-1 bg-black/[0.07]"></span>
                            </div>

                            <template x-for="item in completedRundownItems" :key="'ag-done-' + item.item_key">
                                <div class="flex flex-col gap-2 rounded-2xl border border-black/[0.06] bg-[#FAF8F5]/70 px-3.5 py-2 opacity-75 transition hover:border-emerald-200 hover:bg-white hover:opacity-100 sm:flex-row sm:items-center">
                                    {{-- Kolom Waktu & Garis Status --}}
                                    <div class="flex shrink-0 items-center gap-2.5 sm:w-28">
                                        <span class="h-8 w-1 shrink-0 rounded-full" :class="agendaAccentBar(item.status, item.kind)"></span>
                                        <div>
                                            <p class="text-sm font-extrabold leading-none tabular-nums text-slate-600" x-text="item.start_time"></p>
                                            <p class="mt-0.5 text-[11px] font-semibold tabular-nums text-slate-400" x-text="'s.d. ' + item.end_time"></p>
                                        </div>
                                    </div>

                                    {{-- Info Kegiatan, Keterangan Ringkas, Lokasi/Pos & PIC --}}
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span
                                                class="rounded-md px-2 py-0.5 text-[10px] font-extrabold ring-1"
                                                :class="item.kind === 'umum' ? 'bg-amber-50/80 text-[#B45309] ring-amber-200/70' : 'bg-white text-slate-600 ring-black/[0.06]'"
                                                x-text="item.kind === 'umum' ? item.category : item.code"
                                            ></span>
                                            <p class="truncate text-sm font-bold text-slate-700" x-text="item.name"></p>
                                            <span x-show="item.is_embargoed" class="rounded-full bg-slate-200/80 px-2 py-0.5 text-[10px] font-bold text-slate-700">Embargo</span>
                                        </div>
                                        <p x-show="item.description" class="mt-0.5 truncate text-[11px] text-slate-400" x-text="item.description"></p>
                                        <div class="mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-0.5 text-[11px] font-medium text-slate-500">
                                            <span>Lokasi / Pos: <strong class="font-semibold text-slate-600" x-text="item.location_post"></strong></span>
                                            <template x-if="item.pic_name">
                                                <span>
                                                    PIC: <strong class="font-semibold text-slate-700" x-text="item.pic_name"></strong><span x-show="item.pic_phone" class="tabular-nums text-slate-400" x-text="' (' + item.pic_phone + ')'"></span>
                                                </span>
                                            </template>
                                            <template x-if="!item.pic_name">
                                                <span class="font-semibold text-[#B45309]">PIC: Belum ditetapkan</span>
                                            </template>
                                        </div>
                                    </div>

                                    {{-- Status & Tombol Kelola --}}
                                    <div class="flex shrink-0 items-center justify-between gap-2 sm:justify-end">
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold" :class="agendaStatusBadge(item.status, item.kind)" x-text="agendaStatusText(item.status, item.kind)"></span>
                                        @if ($canManageJadwal)
                                            <a x-show="item.manage_url" :href="item.manage_url" class="inline-flex h-7 items-center rounded-lg border border-black/10 bg-white px-3 text-[11px] font-bold text-[#4A2C1D] transition hover:border-[#D97706]/50 hover:bg-[#FAF8F5]">
                                                Kelola
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>

                    <div x-show="filteredAgendaItems.length === 0" x-cloak class="rounded-2xl border border-dashed border-black/10 px-5 py-6 text-center text-xs font-semibold text-slate-400">
                        Tidak ada kegiatan yang sesuai filter pada hari ini.
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Timeline Proses LT-IV Sampai Selesai --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-white px-5 py-4 shadow-xs sm:px-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h3 class="text-sm font-extrabold text-[#4A2C1D]">Timeline Proses LT-IV Aceh</h3>
            <span class="text-[11px] font-bold text-[#7A523B]">
                {{ $activeEvent->start_date?->translatedFormat('d M Y') }} – {{ $activeEvent->end_date?->translatedFormat('d M Y') }}
            </span>
        </div>

        <div class="mt-5 overflow-x-auto pb-1">
            <div class="relative min-w-[780px]">
                <div class="pointer-events-none absolute left-[10%] right-[10%] top-5 h-[2px] bg-[#E7DDD3]">
                    <div class="h-full w-full bg-gradient-to-r from-[#4A2C1D] via-[#D97706] to-[#E7DDD3]"></div>
                </div>

                <div class="grid grid-cols-5 gap-3">
                    @foreach ($processTimeline as $step)
                        @php
                            $isDone = $step['state'] === 'selesai';
                            $isActive = $step['state'] === 'berjalan';
                        @endphp
                        @if ($step['url'])
                            <a href="{{ $step['url'] }}" class="group flex flex-col items-center text-center">
                                <span class="relative z-10 flex h-10 w-10 items-center justify-center rounded-full text-xs font-extrabold transition group-hover:scale-105 {{ $isDone ? 'bg-[#15803D] text-white ring-4 ring-emerald-50' : ($isActive ? 'bg-[#4A2C1D] text-[#FCD34D] ring-4 ring-[#F59E0B]/25 shadow-sm' : 'border-2 border-[#DFD2C5] bg-white text-slate-500 ring-4 ring-white') }}">
                                    @if ($isDone)
                                        <i data-lucide="check" class="h-4 w-4"></i>
                                    @else
                                        {{ $step['num'] }}
                                    @endif
                                </span>
                                <span class="mt-2.5 text-[10px] font-extrabold uppercase tracking-wider {{ $isDone ? 'text-[#15803D]' : ($isActive ? 'text-[#B45309]' : 'text-slate-400') }}">
                                    {{ $step['phase'] }}
                                </span>
                                <p class="mt-0.5 text-xs font-bold leading-snug text-[#1E293B] group-hover:text-[#4A2C1D]">
                                    {{ $step['title'] }}
                                </p>
                                <p class="mt-0.5 text-[11px] font-medium text-slate-500">
                                    {{ $step['meta'] }}
                                </p>
                            </a>
                        @else
                            <div class="flex flex-col items-center text-center">
                                <span class="relative z-10 flex h-10 w-10 items-center justify-center rounded-full text-xs font-extrabold {{ $isDone ? 'bg-[#15803D] text-white ring-4 ring-emerald-50' : ($isActive ? 'bg-[#4A2C1D] text-[#FCD34D] ring-4 ring-[#F59E0B]/25 shadow-sm' : 'border-2 border-[#DFD2C5] bg-white text-slate-500 ring-4 ring-white') }}">
                                    @if ($isDone)
                                        <i data-lucide="check" class="h-4 w-4"></i>
                                    @else
                                        {{ $step['num'] }}
                                    @endif
                                </span>
                                <span class="mt-2.5 text-[10px] font-extrabold uppercase tracking-wider {{ $isDone ? 'text-[#15803D]' : ($isActive ? 'text-[#B45309]' : 'text-slate-400') }}">
                                    {{ $step['phase'] }}
                                </span>
                                <p class="mt-0.5 text-xs font-bold leading-snug text-[#1E293B]">
                                    {{ $step['title'] }}
                                </p>
                                <p class="mt-0.5 text-[11px] font-medium text-slate-500">
                                    {{ $step['meta'] }}
                                </p>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 2 Panel Live Utama: Proses Pendaftaran & Aktivitas/Notifikasi --}}
    <div class="grid gap-4 lg:grid-cols-12">
        {{-- Kiri: Proses Pendaftaran --}}
        <section class="flex h-[29rem] flex-col self-start overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs lg:col-span-6">
            <div class="flex shrink-0 flex-wrap items-center justify-between gap-3 border-b border-black/[0.06] bg-[#3B2114] bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] px-6 py-4">
                <div class="flex items-center gap-2.5">
                    <h3 class="text-base font-bold text-white">Proses Pendaftaran</h3>
                    <span class="rounded-full bg-white/10 px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#FCD34D]">
                        <span x-text="feed.registrations.length"></span> / {{ $stats['total_kwarcabs'] }}
                    </span>
                </div>
                <a href="{{ route('kwarda.pendaftaran.index') }}" class="rounded-full bg-white/10 px-3 py-1 text-xs font-bold text-[#FCD34D] transition hover:bg-white/20 hover:underline">Lihat Semua</a>
            </div>

            <div class="shrink-0 border-b border-black/[0.05] bg-[#FAF8F5]/70 px-5 py-2.5">
                <div class="relative">
                    <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400"></i>
                    <input
                        type="search"
                        x-model="regSearch"
                        placeholder="Cari nama Kwarcab atau status..."
                        class="h-9 w-full rounded-xl border border-black/10 bg-white pl-9 pr-3 text-xs font-semibold text-[#1E293B] placeholder:text-slate-400 focus:border-[#D97706] focus:outline-none"
                    >
                </div>
            </div>

            <div class="min-h-0 flex-1 overflow-x-auto overflow-y-auto overscroll-contain">
                <table class="w-full text-left text-xs">
                    <thead class="sticky top-0 bg-[#FAF8F5] text-slate-500">
                        <tr>
                            <th scope="col" class="px-5 py-2.5 font-semibold">Nama Kwarcab</th>
                            <th scope="col" class="px-3 py-2.5 font-semibold">Status</th>
                            <th scope="col" class="px-3 py-2.5 font-semibold">Tanggal Submit</th>
                            <th scope="col" class="px-5 py-2.5 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/[0.05]">
                        <template x-for="row in filteredRegistrations" :key="row.name">
                            <tr class="transition hover:bg-[#FAF8F5]">
                                <td class="px-5 py-3">
                                    <p class="font-bold text-[#1E293B]" x-text="row.name"></p>
                                    <p class="mt-0.5 text-[11px] font-medium text-slate-500" x-text="row.regu_info || ''"></p>
                                </td>
                                <td class="px-3 py-3">
                                    <p class="text-[11px] font-bold" :class="row.verify_badge === 'Lolos Lapangan' ? 'text-[#15803D]' : (row.verify_badge === 'Lolos Administrasi' ? 'text-sky-700' : 'text-[#B45309]')" x-text="row.verify_badge || row.status"></p>
                                    <p class="mt-0.5 text-[10px] font-medium text-slate-500" x-text="row.status"></p>
                                </td>
                                <td class="whitespace-nowrap px-3 py-3 text-[11px] font-medium text-slate-500" x-text="row.date"></td>
                                <td class="whitespace-nowrap px-5 py-3 text-right">
                                    <template x-if="row.url">
                                        <a :href="row.url" class="inline-flex h-7.5 items-center rounded-lg bg-[#4A2C1D] px-3 text-[11px] font-bold text-[#FCD34D] transition hover:bg-[#3B2114]">
                                            Lihat
                                        </a>
                                    </template>
                                    <template x-if="!row.url">
                                        <span class="inline-flex h-7.5 items-center rounded-lg bg-[#FAF8F5] px-2.5 text-[10px] font-semibold text-slate-500">
                                            Pantauan
                                        </span>
                                    </template>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="filteredRegistrations.length === 0" x-cloak>
                            <td colspan="4" class="px-6 py-8 text-center font-semibold text-slate-500">
                                <span x-text="regSearch.trim() ? 'Tidak ada Kwarcab yang cocok dengan pencarian.' : 'Belum ada Kwarcab yang mengirim pendaftaran.'"></span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Kanan: Aktivitas Kegiatan (Spesifik Tugas Operasional) --}}
        <section class="flex h-[29rem] flex-col self-start overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs lg:col-span-6">
            <div class="flex shrink-0 items-center justify-between gap-3 border-b border-black/[0.06] bg-[#3B2114] bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] px-6 py-4">
                <h3 class="text-base font-bold text-white">Aktivitas Kegiatan</h3>
                <span class="text-xs font-bold text-[#FCD34D]">Operasional</span>
            </div>

            <div class="flex shrink-0 flex-wrap items-center gap-1.5 border-b border-black/[0.05] bg-[#FAF8F5]/70 px-5 py-2.5">
                @foreach (['semua' => 'Semua', 'panitia' => 'Panitia', 'kwarcab' => 'Kwarcab', 'juri' => 'Juri'] as $rKey => $rLabel)
                    <button
                        type="button"
                        @click="roleFilter = '{{ $rKey }}'"
                        class="rounded-lg px-2.5 py-1 text-[11px] font-bold transition"
                        :class="roleFilter === '{{ $rKey }}' ? 'bg-[#4A2C1D] text-white' : 'bg-white text-slate-600 ring-1 ring-black/[0.07] hover:bg-[#F5EFE9]'"
                    >
                        {{ $rLabel }}
                    </button>
                @endforeach
            </div>

            <div class="min-h-0 flex-1 overflow-x-auto overflow-y-auto overscroll-contain">
                <table class="w-full text-left text-xs">
                    <thead class="sticky top-0 bg-[#FAF8F5] text-slate-500">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-semibold">Nama / Bagian</th>
                            <th scope="col" class="px-3 py-3 font-semibold">Aktivitas</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/[0.05]">
                        <template x-for="row in filteredActivities" :key="row.id">
                            <tr class="align-top transition hover:bg-[#FAF8F5]">
                                <td class="px-4 py-3.5">
                                    <p class="font-bold text-[#1E293B]" x-text="row.name"></p>
                                    <span class="mt-1 inline-flex rounded-md bg-[#FAF8F5] px-2 py-0.5 text-[10px] font-bold text-[#4A2C1D] ring-1 ring-black/[0.06]" x-text="row.role"></span>
                                </td>
                                <td class="px-3 py-3.5 leading-relaxed text-slate-600" x-text="row.activity"></td>
                                <td class="whitespace-nowrap px-4 py-3.5 font-medium text-slate-500" x-text="row.time"></td>
                            </tr>
                        </template>
                        <tr x-show="filteredActivities.length === 0" x-cloak>
                            <td colspan="3" class="px-6 py-8 text-center font-semibold text-slate-500">Belum ada aktivitas tercatat untuk filter ini.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div x-show="historyHasMore ?? feed.hasMore" x-cloak class="shrink-0 border-t border-black/[0.05] px-4 py-3 text-center">
                <button type="button" @click="loadHistory()" class="rounded-full bg-[#FAF8F5] px-4 py-2 text-xs font-bold text-[#4A2C1D] transition hover:bg-amber-100">Muat aktivitas sebelumnya</button>
                <p x-show="historyError" class="mt-2 text-xs text-red-700">Riwayat gagal dimuat. Silakan coba lagi.</p>
            </div>
        </section>
    </div>

    {{-- Kartu Terpisah: Notifikasi Masuk --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-black/[0.06] bg-[#3B2114] bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] px-6 py-4">
            <div class="flex items-center gap-2.5">
                <h3 class="text-base font-bold text-white">Notifikasi Masuk</h3>
                @if ($unreadNotificationsCount > 0)
                    <span class="inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-[#F59E0B] px-1.5 text-[11px] font-bold text-[#24130A]">
                        {{ $unreadNotificationsCount }}
                    </span>
                @endif
            </div>

            <form method="POST" action="{{ route('kwarda.notifikasi.baca_semua') }}">
                @csrf
                <button type="submit" class="rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-bold text-[#FCD34D] transition hover:bg-white/20">
                    Tandai Semua Dibaca
                </button>
            </form>
        </div>

        <div class="flex flex-wrap items-center gap-1.5 border-b border-black/[0.05] bg-[#FAF8F5]/70 px-6 py-2.5">
            @foreach (['semua' => 'Semua', 'administrasi' => 'Administrasi', 'penilaian' => 'Penilaian'] as $nKey => $nLabel)
                <button
                    type="button"
                    @click="notifCategory = '{{ $nKey }}'"
                    class="rounded-full px-3 py-1 text-[11px] font-bold transition"
                    :class="notifCategory === '{{ $nKey }}' ? 'bg-[#4A2C1D] text-white' : 'bg-white text-slate-600 ring-1 ring-black/[0.07] hover:bg-[#F5EFE9]'"
                >
                    {{ $nLabel }}
                </button>
            @endforeach
        </div>

        <div class="max-h-[22rem] divide-y divide-black/[0.05] overflow-y-auto overscroll-contain">
            <template x-for="n in filteredNotifications" :key="'notif-'+n.id">
                <a
                    :href="n.target_url && !n.target_url.startsWith('/panitia') ? n.target_url : '{{ route('kwarda.pendaftaran.index') }}'"
                    class="block px-6 py-3.5 text-xs transition hover:bg-[#FAF8F5]"
                    :class="n.is_read ? 'bg-white' : 'bg-amber-50/45'"
                >
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span x-show="!n.is_read" class="h-2 w-2 shrink-0 rounded-full bg-[#D97706]"></span>
                            <p class="font-bold text-[#1E293B]" x-text="n.title"></p>
                        </div>
                        <span class="shrink-0 rounded-full bg-[#FAF8F5] px-2.5 py-0.5 text-[10px] font-bold capitalize text-[#4A2C1D]" x-text="n.category || 'umum'"></span>
                    </div>
                    <p class="mt-1 leading-relaxed text-slate-600" x-text="n.message"></p>
                    <p class="mt-1.5 text-[10px] font-semibold text-slate-400" x-text="(n.actor_name ? n.actor_name + ' · ' : '') + n.time_label"></p>
                </a>
            </template>
            <div x-show="filteredNotifications.length === 0" x-cloak class="px-6 py-10 text-center text-xs font-semibold text-slate-500">
                Belum ada notifikasi masuk untuk kategori ini.
            </div>
        </div>
    </section>
</div>
@endsection
