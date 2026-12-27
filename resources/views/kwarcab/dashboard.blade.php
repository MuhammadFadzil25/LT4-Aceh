@extends('layouts.kwarcab')

@section('title', 'Kontingen ' . $cleanName)
@section('page-heading', 'Kontingen ' . $cleanName)

@section('content')
<div
    x-data="{
        awardTab: 'putra',
        awards: @js($awardSummary),
        agendaDays: @js($agendaDays),
        agendaDay: {{ $activeAgendaDay }},
        agendaFilter: 'semua',
        get currentAward() {
            return this.awards[this.awardTab] || { gold_count: 0, silver_count: 0, bronze_count: 0, completed_count: 0, items: [] };
        },
        get currentAgendaDay() {
            return this.agendaDays.find(d => Number(d.day_number) === Number(this.agendaDay)) || this.agendaDays[0] || { items: [], total: 0, completed: 0, theme: '', full_date: '-', time_span: '' };
        },
        get filteredAgendaItems() {
            const items = this.currentAgendaDay.items || [];
            if (this.agendaFilter === 'semua') return items;
            if (this.agendaFilter === 'aktif') return items.filter(i => ['berlangsung', 'input_nilai', 'eskalasi_telat'].includes(i.status));
            return items.filter(i => i.status === this.agendaFilter);
        },
        agendaStatusBadge(status, kind = 'lomba') {
            if (status === 'selesai') return 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200';
            if (kind === 'lomba' && ['input_nilai', 'eskalasi_telat'].includes(status)) return 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200';
            if (status === 'berlangsung') return 'bg-sky-50 text-sky-700 ring-1 ring-sky-200';
            return 'bg-slate-100 text-slate-600';
        },
        agendaStatusText(status, kind = 'lomba') {
            if (status === 'selesai') return 'Selesai';
            if (kind === 'lomba' && ['input_nilai', 'eskalasi_telat'].includes(status)) return 'Penilaian';
            if (status === 'berlangsung') return 'Berlangsung';
            return 'Terjadwal';
        }
    }"
    class="space-y-5 font-[Figtree] sm:space-y-6"
>

    {{-- HERO KONTINGEN --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_45px_-26px_rgba(36,19,10,0.4)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

        <div class="px-5 py-5 sm:px-7 sm:py-6">
            <div class="flex flex-col justify-between gap-4 border-b border-white/15 pb-4 lg:flex-row lg:items-center lg:pb-5">
                <div class="min-w-0">
                    <h2 class="font-display text-2xl font-bold leading-tight tracking-tight text-white sm:text-[1.95rem]">
                        Kontingen {{ $cleanName }}
                    </h2>
                    <p class="mt-1.5 text-xs font-medium text-amber-100/85 sm:text-sm">
                        @if ($isPostRegistration)
                            {{ $todayLabel }} · Masa pendaftaran selesai · Mode Hari-H &amp; Capaian Lomba
                        @else
                            {{ $todayLabel }} · {{ $window['status_label'] }} · Usia Penggalang {{ $minAge }}–{{ $maxAge }} tahun
                        @endif
                    </p>
                </div>

                <div class="shrink-0">
                    @if ($isPostRegistration)
                        <a href="{{ route('kwarcab.lomba') }}" class="inline-flex h-10 w-full items-center justify-center gap-1.5 rounded-xl border border-white/25 bg-white/[0.08] px-4 text-xs font-semibold text-amber-50 transition hover:bg-white/[0.15] sm:w-auto">
                            <i data-lucide="award" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                            <span>Informasi Lomba</span>
                        </a>
                    @else
                        <a href="{{ route('kwarcab.template') }}" class="inline-flex h-10 w-full items-center justify-center gap-1.5 rounded-xl border border-white/25 bg-white/[0.08] px-4 text-xs font-semibold text-amber-50 transition hover:bg-white/[0.15] sm:w-auto">
                            <i data-lucide="folder-down" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                            <span>Alur &amp; Template</span>
                        </a>
                    @endif
                </div>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-2.5 sm:gap-3 lg:grid-cols-4">
                @if ($isPostRegistration)
                    <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                        <p class="text-[11px] font-medium text-[#FCD34D]">Emas (Juara 1)</p>
                        <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $stats['gold_total'] }}</p>
                    </div>
                    <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                        <p class="text-[11px] font-medium text-amber-100/85">Perak (Juara 2)</p>
                        <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $stats['silver_total'] }}</p>
                    </div>
                    <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                        <p class="text-[11px] font-medium text-amber-200/85">Perunggu (Juara 3)</p>
                        <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $stats['bronze_total'] }}</p>
                    </div>
                    <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                        <p class="text-[11px] font-medium text-emerald-300">Lomba Selesai Dinilai</p>
                        <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $stats['completed_total'] }}</p>
                    </div>
                @else
                    <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                        <p class="text-[11px] font-medium text-amber-100/85">Regu Putra</p>
                        <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $stats['putra_count'] }} <span class="font-[Figtree] text-xs font-medium text-amber-100/75">/ {{ $stats['putra_max'] ?? 8 }} org</span></p>
                    </div>
                    <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                        <p class="text-[11px] font-medium text-amber-100/85">Regu Putri</p>
                        <p class="mt-1 font-display text-2xl font-bold tabular-nums text-[#FCD34D]">{{ $stats['putri_count'] }} <span class="font-[Figtree] text-xs font-medium text-amber-100/75">/ {{ $stats['putri_max'] ?? 8 }} org</span></p>
                    </div>
                    <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                        <p class="text-[11px] font-medium text-amber-100/85">Berkas Terunggah</p>
                        <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $stats['uploaded_docs'] }} <span class="font-[Figtree] text-xs font-medium text-amber-100/75">/ {{ $stats['expected_docs'] }}</span></p>
                    </div>
                    <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                        <p class="text-[11px] font-medium text-emerald-300">Sudah Dicek Kwarda</p>
                        <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $stats['checked_docs'] }} <span class="font-[Figtree] text-xs font-medium text-amber-100/75">/ {{ $stats['uploaded_docs'] }}</span></p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- PERINGATAN BERKAS DITOLAK --}}
    @if ($rejectedItems->count() > 0)
        <section class="rounded-[24px] border border-red-200 bg-red-50/90 p-4 text-xs text-red-900 sm:p-5">
            <div class="flex items-start gap-3">
                <i data-lucide="alert-circle" class="mt-0.5 h-5 w-5 shrink-0 text-[#B51F20]"></i>
                <div class="min-w-0 flex-1 space-y-2.5">
                    <p class="font-display text-sm font-bold text-[#7F1D1D]">Ada {{ $rejectedItems->count() }} Hasil Validasi Perlu Ditindaklanjuti</p>
                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                        @foreach ($rejectedItems as $rej)
                            <a href="{{ $rej['url'] }}" class="flex items-center justify-between gap-2 rounded-xl border border-red-200 bg-white px-3.5 py-2.5 text-xs font-medium text-red-900 transition hover:bg-red-100/50">
                                <span class="truncate"><strong class="font-semibold">{{ $rej['scope'] }}{{ ! empty($rej['participant_name']) ? ' · '.$rej['participant_name'] : '' }} · {{ $rej['label'] }}:</strong> {{ $rej['note'] ?: 'Mohon periksa kembali.' }}</span>
                                <span class="shrink-0 font-semibold text-[#B51F20] underline">Buka</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- NOTIFIKASI MASUK DARI PANITIA KWARDA --}}
    @if (isset($notifications) && $notifications->isNotEmpty())
        <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-3.5 sm:px-6">
                <div class="flex items-center gap-2">
                    <h3 class="font-display text-sm font-bold text-[#3B2114]">Notifikasi Panitia Kwarda</h3>
                    @if (($unreadNotificationsCount ?? 0) > 0)
                        <span class="rounded-full bg-[#B51F20] px-2.5 py-0.5 text-[10px] font-semibold text-white">{{ $unreadNotificationsCount }} baru</span>
                    @endif
                </div>
                @if (($unreadNotificationsCount ?? 0) > 0)
                    <form method="POST" action="{{ route('kwarcab.notifikasi.baca_semua') }}">
                        @csrf
                        <button type="submit" class="cursor-pointer rounded-xl border border-[#D8C9BA] bg-white px-3 py-1.5 text-[11px] font-semibold text-[#4A2C1D] transition hover:bg-[#FAF8F5]">
                            Tandai semua dibaca
                        </button>
                    </form>
                @endif
            </div>
            <div class="divide-y divide-[#EFE6DC]">
                @foreach ($notifications as $notif)
                    <div class="flex flex-col justify-between gap-2 px-5 py-3.5 text-xs sm:flex-row sm:items-center sm:px-6 {{ ! $notif->is_read ? 'bg-amber-50/40' : 'bg-white' }}">
                        <div class="min-w-0">
                            <p class="font-semibold text-[#2E1A0F]">{{ $notif->title }}</p>
                            <p class="mt-0.5 text-[11px] leading-relaxed text-slate-600">{{ $notif->message }}</p>
                            <p class="mt-1 text-[10px] font-medium text-slate-500">{{ $notif->actor_name }} · {{ $notif->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i') }} WIB</p>
                        </div>
                        @if ($notif->target_url)
                            <a href="{{ $notif->target_url }}" class="inline-flex h-8.5 w-full shrink-0 items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-3.5 text-[11px] font-semibold text-[#4A2C1D] transition hover:bg-[#4A2C1D] hover:text-white sm:w-auto">
                                Buka
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if (! $isPostRegistration)
        {{-- STEPPER PROSES PENDAFTARAN (6 LANGKAH) --}}
        <section aria-labelledby="stepper-pendaftaran-kwarcab" class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4 sm:px-6">
                <h3 id="stepper-pendaftaran-kwarcab" class="font-display text-base font-bold text-[#3B2114]">Tahapan Pendaftaran</h3>
                @php
                    $completedStepCount = collect($registrationStepper)->where('status', 'selesai')->count();
                @endphp
                <span class="rounded-full bg-[#F5EFE9] px-3 py-1 text-[11px] font-semibold tabular-nums text-[#4A2C1D]">
                    {{ $completedStepCount }}/{{ count($registrationStepper) }} selesai
                </span>
            </div>

            <div class="p-5 sm:p-6">
                {{-- Desktop Horizontal Connected Stepper --}}
                <ol class="hidden grid-cols-6 gap-3 lg:grid">
                    @foreach ($registrationStepper as $item)
                        @php
                            $st = $item['status'];
                            $circleCls = match ($st) {
                                'selesai' => 'bg-[#15803D] text-white border-[#15803D]',
                                'proses' => 'bg-amber-50 text-[#92400E] border-[#F59E0B] ring-4 ring-amber-100',
                                default => 'bg-white text-slate-500 border-[#D8C9BA]',
                            };
                            $lineColor = $st === 'selesai' ? 'bg-[#15803D]' : 'bg-[#E7DDD3]';
                        @endphp
                        <li class="relative">
                            @if (! $loop->last)
                                <span aria-hidden="true" class="absolute left-[calc(50%+1.35rem)] right-[calc(-50%+0.65rem)] top-5 h-[2px] {{ $lineColor }}"></span>
                            @endif
                            <a href="{{ $item['url'] }}" class="group flex flex-col items-center rounded-2xl p-2 text-center transition hover:bg-[#FAF8F5]">
                                <span class="relative z-10 flex h-10 w-10 items-center justify-center rounded-full border-2 font-display text-xs font-bold tabular-nums transition {{ $circleCls }}">
                                    @if ($st === 'selesai')
                                        <i data-lucide="check" class="h-4 w-4"></i>
                                    @else
                                        {{ $item['step'] }}
                                    @endif
                                </span>
                                <p class="mt-3 text-xs font-semibold leading-snug text-[#2E1A0F] group-hover:text-[#4A2C1D]">{{ $item['title'] }}</p>
                                <p class="mt-1 text-[11px] font-medium tabular-nums {{ $st === 'selesai' ? 'text-[#15803D]' : ($st === 'proses' ? 'text-[#92400E]' : 'text-slate-500') }}">
                                    {{ $item['meta'] }}
                                </p>
                            </a>
                        </li>
                    @endforeach
                </ol>

                {{-- Mobile Vertical Connected Stepper --}}
                <ol class="space-y-0 lg:hidden">
                    @foreach ($registrationStepper as $item)
                        @php
                            $st = $item['status'];
                            $circleCls = match ($st) {
                                'selesai' => 'bg-[#15803D] text-white border-[#15803D]',
                                'proses' => 'bg-amber-50 text-[#92400E] border-[#F59E0B] ring-4 ring-amber-100',
                                default => 'bg-white text-slate-500 border-[#D8C9BA]',
                            };
                            $badgeCls = match ($st) {
                                'selesai' => 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200',
                                'proses' => 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200',
                                default => 'bg-slate-100 text-slate-600',
                            };
                            $badgeLabel = match ($st) {
                                'selesai' => 'Selesai',
                                'proses' => 'Proses',
                                default => 'Belum',
                            };
                        @endphp
                        <li class="relative flex gap-3.5 {{ $loop->last ? '' : 'pb-4' }}">
                            @if (! $loop->last)
                                <span aria-hidden="true" class="absolute bottom-0 left-[17px] top-9 w-[2px] {{ $st === 'selesai' ? 'bg-[#15803D]' : 'bg-[#E7DDD3]' }}"></span>
                            @endif
                            <span class="relative z-10 flex h-9 w-9 shrink-0 items-center justify-center rounded-full border-2 font-display text-[11px] font-bold tabular-nums {{ $circleCls }}">
                                @if ($st === 'selesai')
                                    <i data-lucide="check" class="h-4 w-4"></i>
                                @else
                                    {{ $item['step'] }}
                                @endif
                            </span>
                            <a href="{{ $item['url'] }}" class="flex min-w-0 flex-1 items-center justify-between gap-2 rounded-2xl border border-[#EFE6DC] bg-[#FAF8F5] px-3.5 py-2.5 transition hover:border-[#D8C9BA] hover:bg-white">
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-semibold text-[#2E1A0F]">{{ $item['title'] }}</p>
                                    <p class="mt-0.5 text-[11px] font-medium tabular-nums text-slate-600">{{ $item['meta'] }}</p>
                                </div>
                                <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $badgeCls }}">{{ $badgeLabel }}</span>
                            </a>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- RINGKASAN 2 REGU (PUTRA & PUTRI) --}}
        <section class="grid grid-cols-1 gap-4 md:grid-cols-2">
            @foreach ([['key' => 'putra', 'label' => 'Putra', 'data' => $putraData], ['key' => 'putri', 'label' => 'Putri', 'data' => $putriData]] as $rg)
                @php
                    $td = $rg['data'];
                    $tm = $td['model'] ?? null;
                    $regStatus = $tm?->registration_status ?? 'draft';
                    $isSubmitted = $regStatus !== 'draft';
                    $statusLabel = match ($regStatus) {
                        'sah' => 'Sah Administrasi',
                        'terkunci' => 'Sudah Disubmit',
                        'revisi' => 'Perlu Revisi',
                        default => 'Draft',
                    };
                    $statusCls = match ($regStatus) {
                        'sah' => 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200',
                        'terkunci' => 'bg-sky-50 text-sky-700 ring-1 ring-sky-200',
                        'revisi' => 'bg-red-50 text-[#B51F20] ring-1 ring-red-200',
                        default => 'bg-slate-100 text-slate-600',
                    };
                    $pCount = (int) ($td['participants_count'] ?? 0);
                    $schoolName = $tm?->school_name ?: 'Belum diisi';
                    $gudep = $tm?->school_gudep_number ? 'Gudep '.$tm->school_gudep_number : 'Gudep belum diisi';
                @endphp
                <div class="flex flex-col overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
                    <div class="flex items-center justify-between gap-2 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4">
                        <h3 class="font-display text-base font-bold text-[#3B2114]">Regu {{ $rg['label'] }}</h3>
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $statusCls }}">{{ $statusLabel }}</span>
                    </div>

                    <div class="flex flex-1 flex-col p-5">
                        <dl class="grid grid-cols-2 gap-x-4 gap-y-3 text-xs">
                            <div class="col-span-2">
                                <dt class="text-[11px] font-medium text-slate-500">Asal Sekolah</dt>
                                <dd class="mt-0.5 font-semibold text-[#2E1A0F]">{{ $schoolName }}</dd>
                                <dd class="text-[11px] text-slate-500">{{ $gudep }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-medium text-slate-500">Jumlah Siswa</dt>
                                <dd class="mt-0.5 font-semibold tabular-nums text-[#2E1A0F]">{{ $pCount }}/8 peserta</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-medium text-slate-500">Dokumen Sekolah</dt>
                                <dd class="mt-0.5 font-semibold tabular-nums text-[#2E1A0F]">{{ (int) ($td['team_docs_uploaded'] ?? 0) }}/{{ (int) ($td['team_docs_total'] ?? 0) }} berkas</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-medium text-slate-500">No. Urut / Kapling</dt>
                                <dd class="mt-0.5 font-semibold tabular-nums text-[#2E1A0F]">
                                    {{ $tm?->order_number ? 'No. '.$tm->order_number : 'Belum ditetapkan' }}
                                    @if ($tm?->camp_plot)
                                        · {{ $tm->camp_plot }}
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-medium text-slate-500">Bindamping</dt>
                                <dd class="mt-0.5 font-semibold text-[#2E1A0F]">{{ ! empty($td['advisor']) ? $td['advisor']->full_name : 'Belum diisi' }}</dd>
                            </div>
                        </dl>

                        <div class="mt-auto pt-5">
                            <a href="{{ route('kwarcab.pendaftaran.regu', $rg['key']) }}" class="inline-flex h-10 w-full items-center justify-center gap-1.5 rounded-xl {{ $rg['key'] === 'putri' ? 'bg-[#B51F20] hover:bg-[#8F1718]' : 'bg-[#4A2C1D] hover:bg-[#3B2114]' }} px-4 text-xs font-semibold text-white transition">
                                <span>{{ $isSubmitted ? 'Lihat' : 'Kelola' }} Regu {{ $rg['label'] }}</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </section>
    @else
        {{-- MODE HARI-H: CAPAIAN & PENGHARGAAN LOMBA (BY SISTEM) --}}
        <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
            <div class="flex flex-col justify-between gap-3 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4 sm:flex-row sm:items-center sm:px-6">
                <div>
                    <h3 class="font-display text-base font-bold text-[#3B2114]">Capaian &amp; Penghargaan Lomba</h3>
                    <p class="mt-0.5 text-[11px] font-medium text-slate-600">Dihitung otomatis dari mata lomba yang telah selesai dinilai dewan juri.</p>
                </div>

                <div class="inline-flex rounded-xl border border-[#D8C9BA] bg-white p-0.5 text-xs">
                    <button
                        type="button"
                        @click="awardTab = 'putra'"
                        class="cursor-pointer rounded-lg px-3.5 py-1.5 font-semibold transition"
                        :class="awardTab === 'putra' ? 'bg-[#4A2C1D] text-white' : 'text-slate-700 hover:bg-[#FAF8F5]'"
                    >
                        Regu Putra
                    </button>
                    <button
                        type="button"
                        @click="awardTab = 'putri'"
                        class="cursor-pointer rounded-lg px-3.5 py-1.5 font-semibold transition"
                        :class="awardTab === 'putri' ? 'bg-[#B51F20] text-white' : 'text-slate-700 hover:bg-[#FAF8F5]'"
                    >
                        Regu Putri
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3 border-b border-[#EFE6DC] px-5 py-4 sm:px-6">
                <div class="rounded-2xl border border-amber-200 bg-amber-50/70 px-3.5 py-3 text-center">
                    <p class="text-[11px] font-medium text-[#92400E]">Emas</p>
                    <p class="mt-0.5 font-display text-xl font-bold tabular-nums text-[#78350F]" x-text="currentAward.gold_count"></p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 px-3.5 py-3 text-center">
                    <p class="text-[11px] font-medium text-slate-600">Perak</p>
                    <p class="mt-0.5 font-display text-xl font-bold tabular-nums text-slate-800" x-text="currentAward.silver_count"></p>
                </div>
                <div class="rounded-2xl border border-orange-200 bg-orange-50/70 px-3.5 py-3 text-center">
                    <p class="text-[11px] font-medium text-orange-800">Perunggu</p>
                    <p class="mt-0.5 font-display text-xl font-bold tabular-nums text-orange-900" x-text="currentAward.bronze_count"></p>
                </div>
            </div>

            <div x-show="currentAward.items.length === 0" class="px-6 py-12 text-center">
                <p class="font-display text-sm font-bold text-[#2E1A0F]">Belum Ada Hasil Penilaian Final</p>
                <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">Hasil peringkat dan penghargaan regu akan tampil otomatis setelah seluruh dewan juri menyelesaikan penilaian mata lomba.</p>
            </div>

            <div x-show="currentAward.items.length > 0" x-cloak class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-black/[0.06] bg-white text-[10px] font-semibold uppercase tracking-[0.14em] text-[#7A523B]">
                        <tr>
                            <th class="px-5 py-3">Kode</th>
                            <th class="px-4 py-3">Mata Lomba</th>
                            <th class="px-4 py-3">Hari</th>
                            <th class="px-4 py-3 text-center">Peringkat</th>
                            <th class="px-4 py-3 text-right">Nilai Akhir</th>
                            <th class="px-5 py-3 text-right">Penghargaan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EFE6DC]">
                        <template x-for="row in currentAward.items" :key="awardTab + '-' + row.code">
                            <tr class="hover:bg-[#FAF8F5]/70">
                                <td class="px-5 py-3 font-semibold tabular-nums text-[#7A523B]" x-text="row.code"></td>
                                <td class="px-4 py-3 font-semibold text-[#2E1A0F]" x-text="row.name"></td>
                                <td class="px-4 py-3 text-slate-600" x-text="row.day_label"></td>
                                <td class="px-4 py-3 text-center font-bold tabular-nums text-[#3B2114]">
                                    <span x-text="'#' + row.rank"></span>
                                    <span x-show="row.is_tied" class="ml-1 text-[10px] font-medium text-slate-500">(Seri)</span>
                                </td>
                                <td class="px-4 py-3 text-right font-semibold tabular-nums text-[#2E1A0F]" x-text="row.score"></td>
                                <td class="px-5 py-3 text-right">
                                    <span
                                        x-show="row.medal"
                                        class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold"
                                        :class="row.rank === 1 ? 'bg-amber-100 text-[#92400E] ring-1 ring-amber-300' : (row.rank === 2 ? 'bg-slate-100 text-slate-700 ring-1 ring-slate-300' : 'bg-orange-100 text-orange-800 ring-1 ring-orange-300')"
                                        x-text="row.medal"
                                    ></span>
                                    <span x-show="!row.medal" class="text-slate-400">—</span>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- RUNDOWN KEGIATAN LT-IV (H-1 S.D. HARI 4) --}}
        <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
            <div class="flex flex-col justify-between gap-3 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4 lg:flex-row lg:items-center sm:px-6">
                <div>
                    <h3 class="font-display text-base font-bold text-[#3B2114]">Rundown Kegiatan LT-IV</h3>
                    <p class="mt-0.5 text-[11px] font-medium text-slate-600" x-text="currentAgendaDay.full_date + (currentAgendaDay.time_span ? ' · ' + currentAgendaDay.time_span : '')"></p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <div class="inline-flex flex-wrap gap-1 rounded-xl border border-[#D8C9BA] bg-white p-0.5 text-[11px]">
                        @foreach ($agendaDays as $ad)
                            <button
                                type="button"
                                @click="agendaDay = {{ $ad['day_number'] }}; agendaFilter = 'semua'"
                                class="cursor-pointer rounded-lg px-2.5 py-1 font-semibold transition"
                                :class="agendaDay === {{ $ad['day_number'] }} ? 'bg-[#4A2C1D] text-white' : 'text-slate-700 hover:bg-[#FAF8F5]'"
                            >
                                {{ $ad['label'] }}
                            </button>
                        @endforeach
                    </div>

                    <div class="inline-flex rounded-xl border border-[#D8C9BA] bg-white p-0.5 text-[11px]">
                        @foreach (['semua' => 'Semua', 'aktif' => 'Berjalan', 'selesai' => 'Selesai', 'terjadwal' => 'Terjadwal'] as $afKey => $afLabel)
                            <button
                                type="button"
                                @click="agendaFilter = '{{ $afKey }}'"
                                class="cursor-pointer rounded-lg px-2.5 py-1 font-semibold transition"
                                :class="agendaFilter === '{{ $afKey }}' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-slate-700 hover:bg-[#FAF8F5]'"
                            >
                                {{ $afLabel }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-black/[0.06] bg-white text-[10px] font-semibold uppercase tracking-[0.14em] text-[#7A523B]">
                        <tr>
                            <th class="px-5 py-3">Waktu</th>
                            <th class="px-4 py-3">Kegiatan</th>
                            <th class="px-4 py-3">Lokasi</th>
                            <th class="px-5 py-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EFE6DC]">
                        <template x-for="item in filteredAgendaItems" :key="'kw-run-' + item.item_key">
                            <tr class="hover:bg-[#FAF8F5]/70" :class="item.status === 'selesai' ? 'opacity-70' : ''">
                                <td class="whitespace-nowrap px-5 py-3 font-semibold tabular-nums text-[#3B2114]" x-text="item.start_time + ' – ' + item.end_time"></td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="rounded-md bg-[#F5EFE9] px-2 py-0.5 text-[10px] font-semibold text-[#4A2C1D]" x-text="item.kind === 'umum' ? 'Umum' : item.code"></span>
                                        <span class="font-semibold text-[#2E1A0F]" x-text="item.name"></span>
                                    </div>
                                    <p x-show="item.pic_name" class="mt-0.5 text-[11px] text-slate-500" x-text="'PIC: ' + item.pic_name"></p>
                                </td>
                                <td class="px-4 py-3 text-slate-600" x-text="item.location_post || '—'"></td>
                                <td class="whitespace-nowrap px-5 py-3 text-right">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-semibold" :class="agendaStatusBadge(item.status, item.kind)" x-text="agendaStatusText(item.status, item.kind)"></span>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <div x-show="filteredAgendaItems.length === 0" x-cloak class="px-6 py-10 text-center text-xs font-medium text-slate-500">
                Tidak ada jadwal yang sesuai filter pada hari ini.
            </div>
        </section>
    @endif

</div>
@endsection
