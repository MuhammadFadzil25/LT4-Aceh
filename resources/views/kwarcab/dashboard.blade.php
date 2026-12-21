@extends('layouts.dashboard')

@section('title', 'Kontingen ' . $cleanName)
@section('page-heading', 'Kontingen ' . $cleanName)

@section('content')
<div
    x-data="{
        agendaDays: @js($agendaDays),
        agendaDay: {{ $activeAgendaDay }},
        agendaFilter: 'semua',
        get currentAgendaDay() {
            return this.agendaDays.find(d => Number(d.day_number) === Number(this.agendaDay)) || this.agendaDays[0] || { items: [], total: 0, completed: 0, theme: '' };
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
            if (kind === 'lomba' && ['input_nilai', 'eskalasi_telat'].includes(status)) return 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200';
            if (status === 'berlangsung') return 'bg-sky-50 text-sky-700 ring-1 ring-sky-200';
            return 'bg-slate-100 text-slate-700';
        },
        agendaStatusText(status, kind = 'lomba') {
            if (status === 'selesai') return 'Selesai';
            if (kind === 'lomba' && ['input_nilai', 'eskalasi_telat'].includes(status)) return 'Menunggu Input Nilai';
            if (status === 'berlangsung') return 'Berlangsung';
            return 'Terjadwal';
        }
    }"
    class="space-y-5 font-[Figtree] sm:space-y-6"
>

    {{-- HERO KONTINGEN (GAYA DEWAN JURI: TANPA LABEL DI ATAS JUDUL) --}}
    <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_20px_48px_-26px_rgba(36,19,10,0.45)] sm:rounded-[24px]">
        <div class="h-1 w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

        <div class="px-4 py-5 sm:px-7 sm:py-6">
            <div class="flex flex-col justify-between gap-4 border-b border-white/15 pb-4 lg:flex-row lg:items-center lg:pb-5">
                <div class="min-w-0">
                    <h2 class="font-[Nunito] text-2xl font-black leading-tight tracking-tight text-white sm:text-[1.95rem]">
                        Kontingen {{ $cleanName }}
                    </h2>
                    <p class="mt-1.5 text-sm font-medium text-amber-100/90">
                        {{ $todayLabel }} · {{ $window['status_label'] }} · Usia Penggalang {{ $minAge }}–{{ $maxAge }} tahun
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center">
                    <a href="{{ route('kwarcab.data.index') }}" class="inline-flex h-10 items-center justify-center rounded-xl bg-[#F59E0B] px-4 text-xs font-bold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                        Mulai Lengkapi
                    </a>
                    <a href="{{ route('kwarcab.template') }}" class="inline-flex h-10 items-center justify-center gap-1.5 rounded-xl border border-white/25 bg-[#2B170D]/80 px-4 text-xs font-bold text-amber-50 transition hover:bg-white/15">
                        <i data-lucide="folder-down" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                        <span>Alur &amp; Template</span>
                    </a>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-2.5 sm:gap-3 lg:grid-cols-4">
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-3.5 py-3 sm:px-4">
                    <p class="text-[11px] font-bold text-amber-100/90">Regu Putra</p>
                    <p class="mt-1 text-xl font-extrabold tabular-nums text-white sm:text-2xl">{{ $stats['putra_count'] }} <span class="text-xs font-semibold text-amber-100/75 sm:text-sm">/ {{ $stats['putra_max'] ?? 8 }} org</span></p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-3.5 py-3 sm:px-4">
                    <p class="text-[11px] font-bold text-amber-100/90">Regu Putri</p>
                    <p class="mt-1 text-xl font-extrabold tabular-nums text-[#FCD34D] sm:text-2xl">{{ $stats['putri_count'] }} <span class="text-xs font-semibold text-amber-100/75 sm:text-sm">/ {{ $stats['putri_max'] ?? 8 }} org</span></p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-3.5 py-3 sm:px-4">
                    <p class="text-[11px] font-bold text-amber-100/90">Berkas Terunggah</p>
                    <p class="mt-1 text-xl font-extrabold tabular-nums text-white sm:text-2xl">{{ $stats['uploaded_docs'] }} <span class="text-xs font-semibold text-amber-100/75 sm:text-sm">/ {{ $stats['expected_docs'] }}</span></p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-3.5 py-3 sm:px-4">
                    <p class="text-[11px] font-bold text-emerald-300">Sudah Dicek Kwarda</p>
                    <p class="mt-1 text-xl font-extrabold tabular-nums text-white sm:text-2xl">{{ $stats['checked_docs'] }} <span class="text-xs font-semibold text-amber-100/75 sm:text-sm">/ {{ $stats['uploaded_docs'] }}</span></p>
                </div>
            </div>
        </div>
    </section>

    {{-- PERINGATAN BERKAS DITOLAK --}}
    @if ($rejectedItems->count() > 0)
        <section class="rounded-[22px] border border-red-200 bg-red-50 p-4 text-xs text-red-900 sm:p-5">
            <div class="flex items-start gap-3">
                <i data-lucide="alert-circle" class="mt-0.5 h-5 w-5 shrink-0 text-[#B51F20]"></i>
                <div class="min-w-0 flex-1 space-y-2">
                    <p class="text-sm font-extrabold text-[#7F1D1D]">Ada {{ $rejectedItems->count() }} Hasil Validasi Perlu Ditindaklanjuti</p>
                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                        @foreach ($rejectedItems as $rej)
                            <a href="{{ $rej['url'] }}" class="flex items-center justify-between gap-2 rounded-xl border border-red-200 bg-white px-3.5 py-2.5 text-xs font-semibold text-red-900 transition hover:bg-red-100/60">
                                <span class="truncate"><strong>{{ $rej['scope'] }}{{ ! empty($rej['participant_name']) ? ' · '.$rej['participant_name'] : '' }} · {{ $rej['label'] }}:</strong> {{ $rej['note'] ?: 'Mohon periksa kembali.' }}</span>
                                <span class="shrink-0 font-bold text-[#B51F20] underline">Buka</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- NOTIFIKASI MASUK DARI PANITIA KWARDA --}}
    @if (isset($notifications) && $notifications->isNotEmpty())
        <section class="overflow-hidden rounded-[22px] border border-[#E7DDD1] bg-white shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#E7DDD1] bg-[#FAF6F0] px-4 py-3.5 sm:px-5">
                <div class="flex items-center gap-2">
                    <h3 class="text-sm font-extrabold text-[#4A2C1D]">Notifikasi Panitia Kwarda</h3>
                    @if (($unreadNotificationsCount ?? 0) > 0)
                        <span class="rounded-full bg-[#B51F20] px-2.5 py-0.5 text-[10px] font-bold text-white">{{ $unreadNotificationsCount }} baru</span>
                    @endif
                </div>
                @if (($unreadNotificationsCount ?? 0) > 0)
                    <form method="POST" action="{{ route('kwarcab.notifikasi.baca_semua') }}">
                        @csrf
                        <button type="submit" class="cursor-pointer rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-[11px] font-bold text-[#4A2C1D] transition hover:bg-[#FAF8F5]">
                            Tandai semua dibaca
                        </button>
                    </form>
                @endif
            </div>
            <div class="divide-y divide-slate-200/80">
                @foreach ($notifications as $notif)
                    <div class="flex flex-col justify-between gap-2 px-4 py-3.5 text-xs sm:flex-row sm:items-center sm:px-5 {{ ! $notif->is_read ? 'bg-amber-50/50' : 'bg-white' }}">
                        <div class="min-w-0">
                            <p class="font-bold text-slate-900">{{ $notif->title }}</p>
                            <p class="mt-0.5 text-[11px] leading-relaxed text-slate-600">{{ $notif->message }}</p>
                            <p class="mt-1 text-[10px] font-semibold text-slate-500">{{ $notif->actor_name }} · {{ $notif->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i') }} WIB</p>
                        </div>
                        @if ($notif->target_url)
                            <a href="{{ $notif->target_url }}" class="inline-flex h-9 w-full shrink-0 items-center justify-center rounded-xl border border-slate-300 bg-white px-3.5 text-[11px] font-bold text-[#4A2C1D] transition hover:bg-[#4A2C1D] hover:text-white sm:w-auto">
                                Buka
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- SECTION 2: PROSES PENDAFTARAN (6 LANGKAH BERURUTAN) --}}
    <section aria-labelledby="proses-pendaftaran-kwarcab" class="overflow-hidden rounded-[22px] border border-[#E7DDD1] bg-white shadow-xs sm:rounded-[24px]">
        <div class="h-1 w-full bg-gradient-to-r from-[#4A2C1D] via-[#F59E0B] to-[#15803D]"></div>
        <div class="flex items-center justify-between gap-3 border-b border-[#E7DDD1] bg-[#FAF6F0] px-4 py-3.5 sm:px-6">
            <h3 id="proses-pendaftaran-kwarcab" class="text-base font-extrabold text-[#4A2C1D]">Proses Pendaftaran</h3>
            <span class="shrink-0 rounded-full bg-[#4A2C1D] px-3 py-1 text-[11px] font-bold text-[#FCD34D]">6 Langkah</span>
        </div>
        @php
            $prosesSteps = [
                ['01', 'Lengkapi Data Kwarcab'],
                ['02', 'Lengkapi Data Regu (Sekolah)'],
                ['03', 'Lengkapi Dokumen Bindamping'],
                ['04', 'Lengkapi Dokumen Pinkoncab'],
                ['05', 'Lengkapi Data Siswa & Berkas'],
                ['06', 'Submit Pendaftaran'],
            ];
        @endphp
        <div class="p-4 sm:p-6">
            <ol class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
                @foreach ($prosesSteps as [$num, $title])
                    <li class="flex flex-col items-center rounded-2xl border border-[#E7DDD1] bg-[#FAF8F5] px-3 py-3.5 text-center">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#4A2C1D] text-xs font-extrabold tabular-nums text-[#FCD34D]">{{ $num }}</span>
                        <p class="mt-2.5 text-xs font-bold leading-snug text-[#3B2114]">{{ $title }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- SECTION 3: 5 KARTU PROGRES PENDAFTARAN (DATA KWARCAB, BINDAMPING, PINKONCAB, REGU PUTRA, REGU PUTRI) --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($fiveSteps as $card)
            @php
                $badgeCls = match ($card['status']) {
                    'selesai' => 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-300',
                    'proses' => 'bg-amber-50 text-[#92400E] ring-1 ring-amber-300',
                    default => 'bg-slate-100 text-slate-700 ring-1 ring-slate-200',
                };
                $barColor = $card['status'] === 'selesai' ? 'bg-[#15803D]' : 'bg-[#D97706]';
                $topAccent = match ($card['step']) {
                    '05' => 'bg-[#B51F20]',
                    '04' => 'bg-[#D97706]',
                    default => 'bg-[#4A2C1D]',
                };
            @endphp
            <div class="flex flex-col overflow-hidden rounded-[22px] border border-black/[0.08] bg-white shadow-xs">
                <div class="h-1 w-full {{ $topAccent }}"></div>
                <div class="flex flex-1 flex-col p-5">
                    <div class="flex items-start justify-between gap-2.5">
                        <div class="flex min-w-0 items-center gap-2.5">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-[#4A2C1D] text-xs font-extrabold tabular-nums text-[#FCD34D]">{{ $card['step'] }}</span>
                            <h3 class="truncate text-base font-extrabold text-slate-900">{{ $card['title'] }}</h3>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-bold {{ $badgeCls }}">
                            {{ $card['status_label'] }}
                        </span>
                    </div>

                    <p class="mt-2.5 truncate text-xs font-semibold text-slate-700">{{ $card['subtitle'] }}</p>
                    <p class="mt-0.5 text-[11px] font-medium text-slate-500">{{ $card['detail'] }}</p>

                    <div class="mt-4">
                        <div class="flex items-center justify-between text-[11px] font-bold">
                            <span class="text-slate-600">{{ $card['meta'] }}</span>
                            <span class="tabular-nums text-[#4A2C1D]">{{ $card['percent'] }}%</span>
                        </div>
                        <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-slate-200">
                            <div class="h-full rounded-full transition-all duration-300 {{ $barColor }}" style="width: {{ $card['percent'] }}%"></div>
                        </div>
                    </div>

                    @if (($card['issue_count'] ?? 0) > 0)
                        <p class="mt-2.5 rounded-xl bg-red-50 px-3 py-1.5 text-[11px] font-bold text-[#B51F20] ring-1 ring-red-200">
                            {{ $card['issue_count'] }} item perlu diperbaiki
                        </p>
                    @endif

                    <div class="mt-auto pt-4">
                        <a href="{{ $card['url'] }}" class="inline-flex h-10 w-full items-center justify-center gap-1.5 rounded-xl {{ $card['step'] === '05' ? 'bg-[#B51F20] hover:bg-[#8F1718]' : 'bg-[#4A2C1D] hover:bg-[#3B2114]' }} px-4 text-xs font-bold text-white transition">
                            <span>{{ $card['cta'] }}</span>
                            <i data-lucide="arrow-right" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </section>

    {{-- SECTION 4: RUNDOWN KEGIATAN LT-IV (H-1 S.D. HARI 4 · MODE LIHAT SAJA) --}}
    <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-white shadow-xs sm:rounded-[24px]">
        <div class="flex flex-col lg:flex-row">
            <aside class="w-full shrink-0 bg-gradient-to-b from-[#3B2114] via-[#4A2C1D] to-[#24130A] p-3 text-white lg:w-56">
                <div class="mb-2 flex items-center justify-between px-1">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-amber-100/90">Rundown LT-IV</h3>
                    <span class="rounded-full bg-[#F59E0B]/20 px-2 py-0.5 text-[10px] font-bold text-[#FCD34D] ring-1 ring-[#F59E0B]/30">
                        {{ $isEventDay ? 'Aktif' : 'H-1 s.d. H4' }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-1.5 sm:grid-cols-5 lg:grid-cols-1">
                    @foreach ($agendaDays as $ad)
                        <button
                            type="button"
                            @click="agendaDay = {{ $ad['day_number'] }}; agendaFilter = 'semua'"
                            class="w-full cursor-pointer rounded-xl border px-3 py-1.5 text-left transition"
                            :class="agendaDay === {{ $ad['day_number'] }}
                                ? 'border-[#F59E0B] bg-[#F59E0B] text-[#24130A] shadow-sm'
                                : 'border-white/20 bg-[#2B170D]/80 text-white hover:border-[#F59E0B]/50 hover:bg-[#3F2315]'"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-extrabold">{{ $ad['label'] }}</span>
                                <span
                                    class="rounded-md px-1.5 py-0.5 text-[10px] font-bold tabular-nums"
                                    :class="agendaDay === {{ $ad['day_number'] }}
                                        ? 'bg-[#24130A]/15 text-[#24130A]'
                                        : 'bg-white/15 text-[#FCD34D]'"
                                >
                                    {{ $ad['completed'] }}/{{ $ad['total'] }}
                                </span>
                            </div>
                            <p
                                class="text-[11px] font-medium"
                                :class="agendaDay === {{ $ad['day_number'] }} ? 'text-[#24130A]/80' : 'text-amber-100/80'"
                            >
                                {{ $ad['date_label'] }}
                            </p>
                        </button>
                    @endforeach
                </div>
            </aside>

            <div class="flex min-w-0 flex-1 flex-col bg-white">
                <div class="flex flex-col justify-between gap-2 border-b border-black/[0.06] px-4 py-3 sm:flex-row sm:items-center sm:px-5">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-sm font-extrabold text-[#4A2C1D] sm:text-base" x-text="'Rundown Kegiatan · ' + currentAgendaDay.full_date"></h3>
                            <span class="rounded-full bg-[#FAF6F0] px-2.5 py-0.5 text-[11px] font-bold tabular-nums text-[#7A523B]" x-text="currentAgendaDay.time_span"></span>
                        </div>
                        <p class="mt-0.5 truncate text-[11px] font-medium text-slate-600" x-text="currentAgendaDay.theme"></p>
                    </div>

                    <div class="flex shrink-0 flex-wrap items-center gap-2">
                        <div class="inline-flex rounded-xl border border-black/[0.07] bg-[#FAF8F5] p-0.5 text-[11px]">
                            @foreach (['semua' => 'Semua', 'aktif' => 'Berjalan', 'selesai' => 'Selesai', 'terjadwal' => 'Terjadwal'] as $afKey => $afLabel)
                                <button
                                    type="button"
                                    @click="agendaFilter = '{{ $afKey }}'"
                                    class="cursor-pointer rounded-lg px-2.5 py-1 font-bold transition"
                                    :class="agendaFilter === '{{ $afKey }}' ? 'bg-[#4A2C1D] text-white' : 'text-slate-700 hover:bg-white'"
                                >
                                    {{ $afLabel }}
                                </button>
                            @endforeach
                        </div>
                        <span class="inline-flex h-8 items-center rounded-xl bg-[#FAF8F5] px-3 text-[11px] font-semibold text-slate-600">Hanya Lihat</span>
                    </div>
                </div>

                <div class="max-h-[24rem] space-y-1.5 overflow-y-auto overscroll-contain p-3">
                    <template x-for="item in activeRundownItems" :key="'kw-active-' + item.item_key">
                        <div class="flex flex-col gap-2 rounded-2xl border border-black/[0.07] bg-[#FCFBF9] px-3.5 py-2.5 sm:flex-row sm:items-center">
                            <div class="flex shrink-0 items-center gap-2.5 sm:w-28">
                                <span class="h-8 w-1 shrink-0 rounded-full" :class="agendaAccentBar(item.status, item.kind)"></span>
                                <div>
                                    <p class="text-sm font-extrabold leading-none tabular-nums text-[#4A2C1D]" x-text="item.start_time"></p>
                                    <p class="mt-0.5 text-[11px] font-semibold tabular-nums text-slate-500" x-text="'s.d. ' + item.end_time"></p>
                                </div>
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span
                                        class="rounded-md px-2 py-0.5 text-[10px] font-extrabold"
                                        :class="item.kind === 'umum' ? 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200' : 'bg-[#F5EFE9] text-[#4A2C1D]'"
                                        x-text="item.kind === 'umum' ? item.category : item.code"
                                    ></span>
                                    <p class="truncate text-sm font-bold text-slate-900" x-text="item.name"></p>
                                </div>
                                <p x-show="item.description" class="mt-0.5 truncate text-[11px] text-slate-600" x-text="item.description"></p>
                                <div class="mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-0.5 text-[11px] font-medium text-slate-600">
                                    <span>Lokasi: <strong class="font-semibold text-slate-800" x-text="item.location_post"></strong></span>
                                    <span x-show="item.pic_name">PIC: <strong class="font-semibold text-[#4A2C1D]" x-text="item.pic_name"></strong></span>
                                </div>
                            </div>

                            <div class="flex shrink-0 items-center justify-end">
                                <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold" :class="agendaStatusBadge(item.status, item.kind)" x-text="agendaStatusText(item.status, item.kind)"></span>
                            </div>
                        </div>
                    </template>

                    <template x-if="completedRundownItems.length > 0">
                        <div class="space-y-1.5 pt-1">
                            <div class="flex items-center gap-2.5 px-1">
                                <span class="h-px flex-1 bg-black/[0.07]"></span>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500" x-text="'Sudah Selesai (' + completedRundownItems.length + ')'"></span>
                                <span class="h-px flex-1 bg-black/[0.07]"></span>
                            </div>

                            <template x-for="item in completedRundownItems" :key="'kw-done-' + item.item_key">
                                <div class="flex flex-col gap-2 rounded-2xl border border-black/[0.06] bg-[#FAF8F5]/70 px-3.5 py-2 opacity-80 sm:flex-row sm:items-center">
                                    <div class="flex shrink-0 items-center gap-2.5 sm:w-28">
                                        <span class="h-8 w-1 shrink-0 rounded-full" :class="agendaAccentBar(item.status, item.kind)"></span>
                                        <div>
                                            <p class="text-sm font-extrabold leading-none tabular-nums text-slate-700" x-text="item.start_time"></p>
                                            <p class="mt-0.5 text-[11px] font-semibold tabular-nums text-slate-500" x-text="'s.d. ' + item.end_time"></p>
                                        </div>
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span
                                                class="rounded-md px-2 py-0.5 text-[10px] font-extrabold ring-1"
                                                :class="item.kind === 'umum' ? 'bg-amber-50 text-[#92400E] ring-amber-200' : 'bg-white text-slate-700 ring-black/[0.06]'"
                                                x-text="item.kind === 'umum' ? item.category : item.code"
                                            ></span>
                                            <p class="truncate text-sm font-bold text-slate-800" x-text="item.name"></p>
                                        </div>
                                        <div class="mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-0.5 text-[11px] font-medium text-slate-600">
                                            <span>Lokasi: <strong class="font-semibold text-slate-700" x-text="item.location_post"></strong></span>
                                            <span x-show="item.pic_name">PIC: <strong class="font-semibold text-slate-800" x-text="item.pic_name"></strong></span>
                                        </div>
                                    </div>

                                    <div class="flex shrink-0 items-center justify-end">
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold" :class="agendaStatusBadge(item.status, item.kind)" x-text="agendaStatusText(item.status, item.kind)"></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>

                    <div x-show="filteredAgendaItems.length === 0" x-cloak class="rounded-2xl border border-dashed border-black/10 px-5 py-6 text-center text-xs font-semibold text-slate-500">
                        Tidak ada kegiatan yang sesuai filter pada hari ini.
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
