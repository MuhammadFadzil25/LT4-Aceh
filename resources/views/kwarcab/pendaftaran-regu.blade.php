@extends('layouts.kwarcab')

@section('title', 'Regu ' . $genderLabel . ' · ' . $kwarcabTitle)
@section('page-heading', 'Regu ' . $genderLabel . ' ' . $kwarcabTitle)

@section('content')
@php
    $team = $teamData['model'];
    $editable = $teamData['editable'];
    $isDraftRegu = $team->registration_status === 'draft';
    $rSum = $teamData['regu_docs_summary'];
    $schoolReady = filled($team->school_name) && filled($team->school_gudep_number);
    $schoolDocsComplete = $rSum['total'] > 0 ? ($rSum['uploaded'] >= $rSum['total'] && ($rSum['rejected'] ?? 0) === 0) : true;
    $schoolComplete = $schoolReady && $schoolDocsComplete;
    $isPutri = $gender === 'putri';
    $studentLabel = $isPutri ? 'Siswi' : 'Siswa';
    $studentLabelLower = $isPutri ? 'siswi' : 'siswa';
    $maxParticipants = 8;

    $cutoffParts = explode('-', $cutoffDate);
    $cutoffYear = (int) ($cutoffParts[0] ?? 2027);
    $cutoffMonth = (int) ($cutoffParts[1] ?? 4);
    $cutoffDay = (int) ($cutoffParts[2] ?? 4);

    $teamModalPayload = [
        'id' => $team->id,
        'school_name' => $team->school_name ?? '',
        'school_gudep_number' => $team->school_gudep_number ?? '',
        'name' => $team->name ?? '',
    ];

    $registrationSteps = $teamData['readiness']['steps'];
    $completedSteps = collect($registrationSteps)->where('complete', true)->count();
    $participantIds = $teamData['participants']->pluck('model.id')->values()->all();
@endphp

<div x-data="kwarcabReguPage({{ $openParticipantId ?: 'null' }})" class="space-y-5 font-[Figtree]">

    {{-- HERO REGU PUTRA / PUTRI --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_45px_-26px_rgba(36,19,10,0.4)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

        <div class="px-5 py-5 sm:px-7 sm:py-6">
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                <div class="min-w-0">
                    <h2 class="font-sans text-lg font-bold leading-snug tracking-tight text-white sm:text-2xl">
                        Regu {{ $genderLabel }}
                        <span class="block text-sm font-medium text-amber-100/85 sm:text-base">Kwarcab {{ $cleanName }}</span>
                    </h2>
                </div>

                <div class="grid grid-cols-1 gap-2 sm:flex sm:flex-wrap sm:items-center">
                    <button
                        type="button"
                        @disabled(! $editable)
                        @if ($editable) @click="teamModalOpen = true" @endif
                        @if (! $editable) title="Pendaftaran regu sudah disubmit dan dikunci" @endif
                        class="inline-flex h-10 items-center justify-center gap-1.5 rounded-xl px-4 text-xs font-semibold transition {{ $editable ? 'cursor-pointer bg-[#F59E0B] text-[#24130A] hover:bg-[#FCD34D]' : 'cursor-not-allowed border border-white/15 bg-white/10 text-white/45' }}"
                    >
                        @if (! $editable)
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        @endif
                        <span>{{ $schoolReady ? 'Ubah Data Sekolah' : 'Tambah Data Sekolah' }}</span>
                    </button>
                    <button
                        type="button"
                        @disabled(! $editable)
                        @if ($editable) @click="handleDaftarSiswa()" @endif
                        @if (! $editable) title="Pendaftaran regu sudah disubmit dan dikunci" @endif
                        class="inline-flex h-10 items-center justify-center gap-1.5 rounded-xl px-4 text-xs font-semibold transition {{ $editable ? 'cursor-pointer bg-[#F59E0B] text-[#24130A] hover:bg-[#FCD34D]' : 'cursor-not-allowed border border-white/15 bg-white/10 text-white/45' }}"
                    >
                        @if (! $editable)
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        @endif
                        <span>Tambah {{ $studentLabel }}</span>
                    </button>
                    <button
                        type="button"
                        @click="submitModalOpen = true"
                        class="inline-flex h-10 cursor-pointer items-center justify-center gap-1.5 rounded-xl px-4 text-xs font-semibold transition {{ $editable ? 'bg-[#F59E0B] text-[#24130A] hover:bg-[#FCD34D]' : 'border border-emerald-400/35 bg-emerald-500/20 text-emerald-200 hover:bg-emerald-500/30' }}"
                    >
                        @if (! $editable)
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
                            <span>Sudah Disubmit · Regu {{ $genderLabel }}</span>
                        @else
                            <span>Submit Pendaftaran Regu {{ $genderLabel }}</span>
                        @endif
                    </button>
                </div>
            </div>

            <div class="mt-5 grid grid-cols-2 gap-3 border-t border-white/15 pt-4 lg:grid-cols-4">
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3.5">
                    <p class="text-[11px] font-medium text-amber-100/85">Nomor Urut</p>
                    <p class="mt-1 font-display text-xl font-bold tabular-nums text-white sm:text-2xl">
                        {{ $team->order_number ? '#' . str_pad((string) $team->order_number, 2, '0', STR_PAD_LEFT) : '—' }}
                    </p>
                    <p class="mt-1 text-[11px] font-normal text-amber-100/70">
                        {{ $team->order_number ? 'Nomor undian resmi' : 'Diberikan setelah verifikasi' }}
                    </p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3.5">
                    <p class="text-[11px] font-medium text-amber-100/85">Kapling Tenda</p>
                    <p class="mt-1 font-display text-xl font-bold tabular-nums text-[#FCD34D] sm:text-2xl">
                        {{ $team->camp_plot ?: '—' }}
                    </p>
                    <p class="mt-1 text-[11px] font-normal text-amber-100/70">
                        {{ $team->camp_plot ? 'Lokasi tenda resmi regu' : 'Diberikan setelah lolos verifikasi berkas' }}
                    </p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3.5">
                    <p class="text-[11px] font-medium text-amber-100/85">Status</p>
                    <p class="mt-1 font-display text-lg font-bold leading-snug text-white sm:text-xl">
                        {{ $teamData['status_ui']['label'] }}
                    </p>
                    <p class="mt-1 text-[11px] font-normal text-amber-100/70">
                        {{ $teamData['participants_count'] }}/{{ $maxParticipants }} {{ $studentLabelLower }} · {{ $completedSteps }}/{{ count($registrationSteps) }} langkah
                    </p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3.5">
                    <p class="text-[11px] font-medium text-emerald-300">Sudah Dicek Kwarda</p>
                    <p class="mt-1 font-display text-xl font-bold tabular-nums text-white sm:text-2xl">
                        {{ $teamData['checked_docs'] }}/{{ $teamData['total_docs'] }}
                    </p>
                    <p class="mt-1 text-[11px] font-normal text-amber-100/70">
                        {{ $isDraftRegu ? 'Menunggu submit pendaftaran' : ($teamData['participants_count'] > 0 ? $teamData['students_sah_count'] . '/' . $teamData['participants_count'] . ' peserta sah berkas' : 'Belum ada peserta') }}
                    </p>
                </div>
            </div>

            {{-- DATA SEKOLAH (SIMPEL, DI BAWAH 4 KPI CARD) --}}
            <div class="mt-3 rounded-2xl border {{ $schoolComplete ? 'border-white/15' : 'border-[#F59E0B]/60' }} bg-[#2B170D]/80 px-4 py-3.5 sm:px-5">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div class="grid flex-1 grid-cols-2 gap-3 sm:grid-cols-4">
                        <div class="min-w-0">
                            <p class="text-[11px] font-medium text-amber-100/75">Asal Sekolah</p>
                            <p class="mt-0.5 truncate text-sm font-semibold text-white">{{ $team->school_name ?: 'Belum diisi' }}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-medium text-amber-100/75">Nomor Gugusdepan</p>
                            <p class="mt-0.5 truncate text-sm font-semibold tabular-nums text-white">{{ $team->school_gudep_number ?: 'Belum diisi' }}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-medium text-amber-100/75">Nama Regu</p>
                            <p class="mt-0.5 truncate text-sm font-semibold text-white">{{ $team->name ?: '—' }}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-medium text-amber-100/75">Status</p>
                            <p class="mt-0.5 truncate text-sm font-semibold {{ $schoolComplete ? 'text-emerald-300' : 'text-[#FCD34D]' }}">
                                {{ $schoolComplete ? 'Lengkap' : 'Tidak Lengkap' }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center lg:shrink-0">
                        <button
                            type="button"
                            @click="documentsModalOpen = true"
                            class="inline-flex h-9 w-full cursor-pointer items-center justify-center rounded-xl border border-white/25 bg-white/10 px-4 text-xs font-semibold text-white transition hover:bg-white/20 lg:w-auto"
                        >
                            Detail
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 3: DAFTAR PESERTA REGU (6 INTI + 2 CADANGAN = 8 ORANG) --}}
    <section id="data-siswa" class="scroll-mt-5 overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="h-[3px] w-full {{ $isPutri ? 'bg-[#B51F20]' : 'bg-[#4A2C1D]' }}"></div>

        <div class="flex flex-wrap items-center justify-between gap-2 border-b {{ $isPutri ? 'border-[#F3D8D8] bg-[#FDF6F6]' : 'border-[#EFE6DC] bg-[#FAF8F5]' }} px-5 py-4 sm:px-6">
            <h3 class="font-display text-base font-bold {{ $isPutri ? 'text-[#7F1D1D]' : 'text-[#3B2114]' }} sm:text-lg">
                Daftar Peserta Regu {{ $genderLabel }}
            </h3>
            <p class="text-xs font-medium tabular-nums text-slate-600">
                {{ $teamData['participants_count'] }}/{{ $maxParticipants }} {{ $studentLabel }} (6 Inti + 2 Cadangan)
            </p>
        </div>

        {{-- TAMPILAN MOBILE / IPHONE (KARTU TUMPUK) --}}
        <div class="divide-y divide-slate-200/80 md:hidden">
            @forelse ($teamData['participants'] as $row)
                @php
                    $p = $row['model'];
                    $hasIssue = count($row['issues']) > 0;
                    $isAllValid = $p->stage1_status === 'sah' && ! $hasIssue;
                    $isStage2Valid = $p->stage2_status === 'sah_fisik';
                    $isStage2Bad = $p->stage2_status === 'tidak_sesuai';
                    $canPromote = $p->slot_type === 'inti' && ($p->stage1_status === 'ditolak' || $isStage2Bad || ! $row['age_valid'] || $row['rejected_docs'] > 0 || $row['stage2_rejected_docs'] > 0) && $teamData['reserves_available']->count() > 0;
                    $canDeleteDraft = $isDraftRegu && $p->stage1_status !== 'sah';
                    $slotRoleLabel = $p->is_pinru ? 'PINRU' : ($p->slot_type === 'cadangan' ? 'Cadangan ' . max(1, $p->slot_number - 6) : 'Inti ' . $p->slot_number);
                    $editPayload = [
                        'id' => $p->id,
                        'full_name' => $p->full_name,
                        'birth_date' => $p->birth_date?->format('Y-m-d') ?? '2013-06-15',
                        'birth_place' => $p->birth_place ?? '',
                        'nisn' => $p->nisn ?? '',
                        'bpjs_number' => $p->bpjs_number ?? '',
                        'health_notes' => $p->health_notes ?? '',
                    ];
                @endphp
                <div class="space-y-3 p-4 {{ $hasIssue ? 'bg-red-50/30' : 'bg-white' }}">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex min-w-0 items-center gap-3">
                            <img src="{{ $row['photo_url'] }}" alt="{{ $p->full_name }}" class="h-12 w-12 shrink-0 rounded-xl border border-black/10 bg-[#FAF8F5] object-cover">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-[#2E1A0F]">{{ $p->full_name }}</p>
                                <p class="mt-0.5 text-[11px] font-medium text-slate-600">{{ $slotRoleLabel }} · {{ $row['uploaded_docs'] }}/{{ $row['total_docs'] }} berkas</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $p->is_pinru ? 'bg-[#F59E0B] text-[#24130A]' : ($p->slot_type === 'cadangan' ? 'bg-slate-200 text-slate-700' : 'bg-[#FAF6F0] text-[#4A2C1D] ring-1 ring-[#E7DDD1]') }}">
                            {{ $slotRoleLabel }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-[11px]">
                        <div class="rounded-xl border border-black/[0.06] bg-[#FAF8F5] px-3 py-2">
                            <p class="font-medium text-slate-500">Validasi Berkas</p>
                            <p class="mt-0.5 font-semibold {{ $isDraftRegu ? 'text-slate-700' : ($isAllValid ? 'text-[#15803D]' : ($hasIssue ? 'text-[#B51F20]' : 'text-[#92400E]')) }}">
                                {{ $isDraftRegu ? 'Menunggu Submit' : ($isAllValid ? '✓ Valid' : ($hasIssue ? '✗ Ganti Cadangan' : 'Menunggu Cek')) }}
                            </p>
                        </div>
                        <div class="rounded-xl border border-black/[0.06] bg-[#FAF8F5] px-3 py-2">
                            <p class="font-medium text-slate-500">Validasi Lapangan</p>
                            <p class="mt-0.5 font-semibold {{ $isDraftRegu ? 'text-slate-700' : ($isStage2Valid ? 'text-[#15803D]' : ($isStage2Bad ? 'text-[#B51F20]' : 'text-slate-700')) }}">
                                {{ $isDraftRegu ? 'Menunggu Submit' : ($isStage2Valid ? '✓ Valid' : ($isStage2Bad ? '✗ Tidak Sesuai' : 'Menunggu Hari-H')) }}
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <button
                            type="button"
                            @click="openParticipant({{ $p->id }})"
                            class="inline-flex h-10 flex-1 cursor-pointer items-center justify-center rounded-xl {{ $isPutri ? 'bg-[#B51F20] hover:bg-[#8F1718]' : 'bg-[#4A2C1D] hover:bg-[#3B2114]' }} px-4 text-xs font-semibold text-white transition"
                        >
                            <span>{{ $isDraftRegu ? 'Unggah Berkas' : 'Detail Berkas' }}</span>
                        </button>
                        @if ($editable)
                            <button type="button" @click="openEditParticipant({{ Js::from($editPayload) }})" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-3.5 text-xs font-semibold text-[#2E1A0F] hover:bg-[#FAF8F5]">Edit</button>
                        @endif
                        @if ($canDeleteDraft)
                            <form method="POST" action="{{ route('kwarcab.peserta.destroy', $p) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Hapus Peserta?', text: 'Peserta {{ addslashes($p->full_name) }} akan dihapus dari slot.', confirmText: 'Ya, Hapus' })">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl border border-red-200 bg-red-50 px-3.5 text-xs font-semibold text-[#B51F20]">Hapus</button>
                            </form>
                        @endif
                        @if ($canPromote)
                            <button type="button" @click="openPromoteModal({{ $p->id }}, @json($p->full_name))" class="inline-flex h-10 w-full cursor-pointer items-center justify-center rounded-xl bg-amber-100 px-3 text-xs font-semibold text-[#92400E]">Ganti Cadangan</button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-5 py-10 text-center text-xs font-medium text-slate-500">
                    Belum ada {{ $studentLabelLower }} terdaftar. Klik tombol <strong class="font-semibold text-[#2E1A0F]">Tambah {{ $studentLabel }}</strong> di atas untuk mulai mengisi.
                </div>
            @endforelse
        </div>

        {{-- TAMPILAN TABLET / DESKTOP (TABEL BERSIH) --}}
        <div class="hidden overflow-x-auto md:block">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-[#EFE6DC] {{ $isPutri ? 'bg-[#FDF7F7] text-[#7F1D1D]' : 'bg-[#FAF8F5] text-[#4A2C1D]' }} text-[11px] font-semibold uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3.5">Peserta</th>
                        <th class="px-4 py-3.5">Posisi</th>
                        <th class="px-4 py-3.5">Kelengkapan Berkas</th>
                        <th class="px-4 py-3.5">Validasi Berkas</th>
                        <th class="px-4 py-3.5">Validasi Lapangan</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80">
                    @forelse ($teamData['participants'] as $row)
                        @php
                            $p = $row['model'];
                            $hasIssue = count($row['issues']) > 0;
                            $isAllValid = $p->stage1_status === 'sah' && ! $hasIssue;
                            $isStage2Valid = $p->stage2_status === 'sah_fisik';
                            $isStage2Bad = $p->stage2_status === 'tidak_sesuai';
                            $canPromote = $p->slot_type === 'inti' && ($p->stage1_status === 'ditolak' || $isStage2Bad || ! $row['age_valid'] || $row['rejected_docs'] > 0 || $row['stage2_rejected_docs'] > 0) && $teamData['reserves_available']->count() > 0;
                            $canDeleteDraft = $isDraftRegu && $p->stage1_status !== 'sah';
                            $slotRoleLabel = $p->is_pinru ? 'PINRU' : ($p->slot_type === 'cadangan' ? 'Cadangan ' . max(1, $p->slot_number - 6) : 'Inti ' . $p->slot_number);
                            $editPayload = [
                                'id' => $p->id,
                                'full_name' => $p->full_name,
                                'birth_date' => $p->birth_date?->format('Y-m-d') ?? '2013-06-15',
                                'birth_place' => $p->birth_place ?? '',
                                'nisn' => $p->nisn ?? '',
                                'bpjs_number' => $p->bpjs_number ?? '',
                                'health_notes' => $p->health_notes ?? '',
                            ];
                        @endphp
                        <tr class="transition {{ $hasIssue ? 'bg-red-50/30' : 'bg-white hover:bg-[#FAF8F5]/70' }}">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $row['photo_url'] }}" alt="{{ $p->full_name }}" class="h-11 w-11 shrink-0 rounded-xl border border-black/10 bg-[#FAF8F5] object-cover">
                                    <div>
                                        <p class="text-sm font-semibold text-[#2E1A0F]">{{ $p->full_name }}</p>
                                        <p class="mt-0.5 text-[11px] font-medium text-slate-600">{{ $p->slot_label }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $p->is_pinru ? 'bg-[#F59E0B] text-[#24130A]' : ($p->slot_type === 'cadangan' ? 'bg-slate-200 text-slate-700' : 'bg-[#FAF6F0] text-[#4A2C1D] ring-1 ring-[#E7DDD1]') }}">
                                    {{ $slotRoleLabel }}
                                </span>
                            </td>

                            <td class="px-4 py-4">
                                <p class="font-semibold tabular-nums text-[#2E1A0F]">{{ $row['uploaded_docs'] }}/{{ $row['total_docs'] }} Diunggah</p>
                                @if (! $isDraftRegu)
                                    <p class="mt-0.5 text-[11px] tabular-nums {{ $isAllValid ? 'font-semibold text-[#15803D]' : 'text-slate-600' }}">
                                        {{ $row['valid_docs'] }}/{{ $row['total_docs'] }} Berkas Sah
                                    </p>
                                @endif
                            </td>

                            <td class="px-4 py-4">
                                @if ($isDraftRegu)
                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700 ring-1 ring-slate-200">Menunggu Submit</span>
                                @else
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $isAllValid ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-300' : ($hasIssue ? 'bg-red-50 text-[#B51F20] ring-1 ring-red-300' : 'bg-amber-50 text-[#92400E] ring-1 ring-amber-300') }}">
                                        {{ $isAllValid ? '✓ Valid' : ($hasIssue ? '✗ Perlu Ganti Cadangan' : 'Menunggu Cek') }}
                                    </span>
                                    @if (count($row['stage1_verifiers']) > 0)
                                        <p class="mt-1 text-[11px] text-slate-500">{{ implode(', ', $row['stage1_verifiers']) }}</p>
                                    @endif
                                @endif
                            </td>

                            <td class="px-4 py-4">
                                @if ($isDraftRegu)
                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700 ring-1 ring-slate-200">Menunggu Submit</span>
                                @elseif ($isStage2Valid)
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-[#15803D] ring-1 ring-emerald-300">✓ Valid</span>
                                @elseif ($isStage2Bad)
                                    <span class="inline-flex rounded-full bg-red-50 px-2.5 py-0.5 text-[11px] font-semibold text-[#B51F20] ring-1 ring-red-300">✗ Perlu Ganti Cadangan</span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700">Menunggu Hari-H</span>
                                @endif
                                @if (! $isDraftRegu && count($row['stage2_verifiers']) > 0)
                                    <p class="mt-1 text-[11px] text-slate-500">{{ implode(', ', $row['stage2_verifiers']) }}</p>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    @if ($canPromote)
                                        <button type="button" @click="openPromoteModal({{ $p->id }}, @json($p->full_name))" class="inline-flex h-9 cursor-pointer items-center rounded-xl bg-amber-100 px-3 text-xs font-semibold text-[#92400E] hover:bg-amber-200">
                                            Ganti Cadangan
                                        </button>
                                    @endif

                                    @if ($editable)
                                        <button type="button" @click="openEditParticipant({{ Js::from($editPayload) }})" class="inline-flex h-9 cursor-pointer items-center rounded-xl border border-[#D8C9BA] bg-white px-3 text-xs font-semibold text-[#2E1A0F] hover:bg-[#FAF8F5]">
                                            Edit
                                        </button>
                                    @endif

                                    @if ($canDeleteDraft)
                                        <form method="POST" action="{{ route('kwarcab.peserta.destroy', $p) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Hapus Peserta?', text: 'Peserta {{ addslashes($p->full_name) }} akan dihapus dari slot.', confirmText: 'Ya, Hapus' })">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex h-9 cursor-pointer items-center rounded-xl border border-red-200 bg-red-50 px-3 text-xs font-semibold text-[#B51F20] hover:bg-[#B51F20] hover:text-white">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif

                                    <button
                                        type="button"
                                        @click="openParticipant({{ $p->id }})"
                                        class="inline-flex h-9 cursor-pointer items-center justify-center rounded-xl px-3.5 text-xs font-semibold text-white transition {{ $isPutri ? 'bg-[#B51F20] hover:bg-[#8F1718]' : 'bg-[#4A2C1D] hover:bg-[#3B2114]' }}"
                                    >
                                        <span>{{ $isDraftRegu ? 'Unggah Berkas' : 'Detail Berkas' }}</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-xs font-medium text-slate-500">
                                Belum ada {{ $studentLabelLower }} terdaftar. Klik tombol <strong class="font-semibold text-[#2E1A0F]">Tambah {{ $studentLabel }}</strong> di atas untuk mulai mengisi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- MODAL IDENTITAS & BERKAS PER SISWA (GAYA KWARDA / MACOS SHEET) --}}
    @foreach ($teamData['participants'] as $row)
        @php
            $p = $row['model'];
            $hasIssue = count($row['issues']) > 0;
            $isAllValid = $p->stage1_status === 'sah' && ! $hasIssue;
            $canPromote = $p->slot_type === 'inti' && ($p->stage1_status === 'ditolak' || $p->stage2_status === 'tidak_sesuai' || ! $row['age_valid'] || $row['rejected_docs'] > 0 || $row['stage2_rejected_docs'] > 0) && $teamData['reserves_available']->count() > 0;
            $slotRoleLabel = $p->is_pinru ? 'PINRU' : ($p->slot_type === 'cadangan' ? 'Cadangan ' . max(1, $p->slot_number - 6) : 'Inti ' . $p->slot_number);
            $editPayload = [
                'id' => $p->id,
                'full_name' => $p->full_name,
                'birth_date' => $p->birth_date?->format('Y-m-d') ?? '2013-06-15',
                'birth_place' => $p->birth_place ?? '',
                'nisn' => $p->nisn ?? '',
                'bpjs_number' => $p->bpjs_number ?? '',
                'health_notes' => $p->health_notes ?? '',
            ];
            $birthDateLabel = $p->birth_date ? $p->birth_date->translatedFormat('d M Y') : '-';
        @endphp
        <template x-teleport="body">
            <div
                x-show="expandedId === {{ $p->id }}"
                x-cloak
                class="fixed inset-0 z-[55] flex items-center justify-center bg-[#24130A]/55 p-3 backdrop-blur-sm sm:p-6"
                @click.self="closeParticipant()"
                @keydown.escape.window="if (!docModalOpen) closeParticipant()"
            >
                <div
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="kwarcab-participant-title-{{ $p->id }}"
                    x-data="{
                        selectedCount: 0,
                        fileNames: {},
                        onFilePicked(docId, input) {
                            window.lt4CompressFileInput?.(input);
                            if (input.files && input.files.length > 0) {
                                this.fileNames[docId] = input.files[0].name;
                            } else {
                                delete this.fileNames[docId];
                            }
                            this.selectedCount = Object.keys(this.fileNames).length;
                        }
                    }"
                    class="flex max-h-[calc(100dvh-1.5rem)] min-h-0 w-full max-w-5xl flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-[#F7F4F0] shadow-2xl"
                >
                    {{-- Sticky Header --}}
                    <div class="flex shrink-0 items-center justify-between gap-3 border-b border-[#E7DDD3] bg-white px-5 py-3.5 sm:px-6">
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7A523B]">{{ $kwarcabTitle }} · Regu {{ $genderLabel }}</p>
                            <h3 id="kwarcab-participant-title-{{ $p->id }}" class="truncate font-display text-lg font-bold tracking-tight text-[#3B2114] sm:text-xl">Identitas &amp; Berkas {{ $studentLabel }}</h3>
                        </div>
                        <button
                            type="button"
                            @click="closeParticipant()"
                            aria-label="Tutup detail {{ $studentLabelLower }}"
                            class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#EDE7E0] text-[#4A2C1D] transition hover:bg-[#E2D6CA]"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
                        </button>
                    </div>

                    <div class="min-h-0 flex-1 space-y-4 overflow-y-auto overscroll-contain p-4 sm:p-5">
                        {{-- Kartu Profil & Biodata Siswa --}}
                        <div class="rounded-[22px] border border-[#E7DDD3] bg-white p-4 shadow-xs sm:p-5">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                                <div class="w-24 shrink-0 overflow-hidden rounded-2xl border border-[#E7DDD3] bg-[#F4F0EB] sm:w-28">
                                    <img src="{{ $row['photo_url'] }}" alt="Foto {{ $p->full_name }}" class="aspect-[3/4] w-full object-cover">
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <h4 class="font-display text-xl font-bold text-[#3B2114] sm:text-2xl">{{ $p->full_name }}</h4>
                                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $p->is_pinru ? 'bg-[#F59E0B] text-[#24130A]' : 'bg-[#F5EFE7] text-[#704A33]' }}">{{ $slotRoleLabel }}</span>
                                            </div>
                                            <p class="mt-0.5 text-xs font-medium text-slate-500">
                                                {{ $team->school_name ?: 'Asal sekolah belum diisi' }} · Gudep {{ $team->school_gudep_number ?: '-' }}
                                            </p>
                                        </div>
                                        @if ($editable)
                                            <button
                                                type="button"
                                                @click="closeParticipant(); openEditParticipant({{ Js::from($editPayload) }})"
                                                class="inline-flex h-8.5 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-3.5 text-xs font-semibold text-[#4A2C1D] transition hover:border-[#4A2C1D] hover:bg-[#FAF8F5]"
                                            >
                                                Edit Biodata
                                            </button>
                                        @endif
                                    </div>

                                    <dl class="mt-3.5 grid grid-cols-2 gap-x-4 gap-y-2.5 border-t border-black/[0.06] pt-3 text-xs sm:grid-cols-3">
                                        <div class="min-w-0">
                                            <dt class="text-[11px] font-medium text-slate-500">Tempat &amp; Tgl Lahir</dt>
                                            <dd class="mt-0.5 break-words font-semibold text-[#2E1A0F]">{{ trim(($p->birth_place ?: '-') . ', ' . $birthDateLabel) }}</dd>
                                        </div>
                                        <div class="min-w-0">
                                            <dt class="text-[11px] font-medium text-slate-500">NISN</dt>
                                            <dd class="mt-0.5 break-words font-semibold tabular-nums text-[#2E1A0F]">{{ $p->nisn ?: 'Belum diisi' }}</dd>
                                        </div>
                                        <div class="min-w-0">
                                            <dt class="text-[11px] font-medium text-slate-500">No. BPJS</dt>
                                            <dd class="mt-0.5 break-words font-semibold tabular-nums text-[#2E1A0F]">{{ $p->bpjs_number ?: 'Belum diisi' }}</dd>
                                        </div>
                                        <div class="min-w-0">
                                            <dt class="text-[11px] font-medium text-slate-500">Asal Sekolah</dt>
                                            <dd class="mt-0.5 break-words font-semibold text-[#2E1A0F]">{{ $team->school_name ?: 'Belum diisi' }}</dd>
                                        </div>
                                        <div class="min-w-0">
                                            <dt class="text-[11px] font-medium text-slate-500">No. Gugusdepan</dt>
                                            <dd class="mt-0.5 break-words font-semibold tabular-nums text-[#2E1A0F]">{{ $team->school_gudep_number ?: 'Belum diisi' }}</dd>
                                        </div>
                                        <div class="min-w-0">
                                            <dt class="text-[11px] font-medium text-slate-500">Kelengkapan Berkas</dt>
                                            <dd class="mt-0.5 font-semibold tabular-nums {{ $row['uploaded_docs'] >= $row['total_docs'] ? 'text-[#15803D]' : 'text-[#92400E]' }}">
                                                {{ $row['uploaded_docs'] }}/{{ $row['total_docs'] }} Diunggah
                                                @if (! $isDraftRegu)
                                                    · {{ $row['valid_docs'] }}/{{ $row['total_docs'] }} Sah
                                                @endif
                                            </dd>
                                        </div>
                                        <div class="col-span-2 min-w-0 sm:col-span-3">
                                            <dt class="text-[11px] font-medium text-slate-500">Catatan Kesehatan / Alergi</dt>
                                            <dd class="mt-0.5 break-words font-semibold text-[#2E1A0F]">{{ $p->health_notes ?: 'Tidak ada' }}</dd>
                                        </div>
                                    </dl>
                                </div>
                            </div>

                            {{-- 2 Kartu Cek Otomatis Sistem --}}
                            <div class="mt-4 grid grid-cols-1 gap-2.5 border-t border-black/[0.06] pt-3.5 sm:grid-cols-2">
                                <div class="rounded-xl border px-3.5 py-2.5 text-xs {{ $row['age_valid'] ? 'border-emerald-200 bg-emerald-50/70' : 'border-red-200 bg-red-50/70' }}">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-semibold text-[#2E1A0F]">Cek Usia Penggalang (Sistem)</span>
                                        <span class="font-semibold {{ $row['age_valid'] ? 'text-[#15803D]' : 'text-[#B51F20]' }}">{{ $row['age_valid'] ? 'Valid' : 'Tidak Sesuai' }}</span>
                                    </div>
                                    <p class="mt-0.5 text-[11px] text-slate-600">{{ $row['age_label'] }}</p>
                                </div>
                                <div class="rounded-xl border px-3.5 py-2.5 text-xs {{ $row['identity_check']['valid'] ? 'border-emerald-200 bg-emerald-50/70' : 'border-red-200 bg-red-50/70' }}">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-semibold text-[#2E1A0F]">Cek NISN &amp; BPJS (Sistem)</span>
                                        <span class="font-semibold {{ $row['identity_check']['valid'] ? 'text-[#15803D]' : 'text-[#B51F20]' }}">{{ $row['identity_check']['valid'] ? 'Valid & Unik' : 'Perlu Perbaikan' }}</span>
                                    </div>
                                    <p class="mt-0.5 text-[11px] tabular-nums text-slate-600">{{ $row['identity_check']['summary'] }}</p>
                                </div>
                            </div>
                        </div>

                        @if ($hasIssue)
                            <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-800">
                                <span>Peserta ini memiliki berkas atau syarat yang perlu diperbaiki atau diganti dengan peserta cadangan.</span>
                                @if ($canPromote)
                                    <button type="button" @click="closeParticipant(); openPromoteModal({{ $p->id }}, @json($p->full_name))" class="inline-flex h-8 cursor-pointer items-center rounded-lg bg-[#B51F20] px-3 text-[11px] font-semibold text-white hover:bg-[#8F1718]">
                                        Ganti Cadangan
                                    </button>
                                @endif
                            </div>
                        @endif

                        {{-- Kartu Dokumen Peserta --}}
                        <form
                            id="participant-docs-form-{{ $p->id }}"
                            method="POST"
                            action="{{ route('kwarcab.peserta.berkas.batch', $p) }}"
                            enctype="multipart/form-data"
                            @submit.prevent="if (selectedCount === 0) { window.Lt4Toast?.fire({ icon: 'warning', title: 'Pilih minimal 1 berkas terlebih dahulu.' }); return; } lt4ConfirmSubmit($event, { title: 'Unggah ' + selectedCount + ' Berkas?', text: 'Berkas untuk {{ addslashes($p->full_name) }} akan diunggah.', confirmText: 'Ya, Unggah' })"
                            class="overflow-hidden rounded-[22px] border border-[#E7DDD3] bg-white shadow-xs"
                        >
                            @csrf
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-black/[0.06] bg-[#FAF8F5] px-5 py-3">
                                <h4 class="font-display text-sm font-bold text-[#3B2114]">Dokumen Peserta</h4>
                                <p class="text-[11px] font-medium tabular-nums text-slate-600">
                                    Diunggah {{ $row['uploaded_docs'] }}/{{ $row['total_docs'] }}
                                    @if (! $isDraftRegu)
                                        · Sah {{ $row['valid_docs'] }}/{{ $row['total_docs'] }}
                                    @endif
                                </p>
                            </div>

                            {{-- Header Kolom Desktop --}}
                            <div class="hidden grid-cols-12 items-center gap-3 border-b border-black/[0.06] bg-white px-5 py-2.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-[#7A523B] md:grid">
                                <div class="col-span-4">Dokumen</div>
                                <div class="col-span-2">Validasi Berkas</div>
                                <div class="col-span-2">Pemeriksa</div>
                                <div class="col-span-2">Lapangan Hari-H</div>
                                <div class="col-span-2 text-right">Aksi</div>
                            </div>

                            {{-- Daftar Dokumen Responsif Tunggal (Tanpa Duplikasi Input File) --}}
                            <div class="divide-y divide-[#EFE6DC]">
                                @foreach ($row['docs'] as $doc)
                                    @php
                                        $dv = $doc['status'] === 'valid';
                                        $dr = $doc['status'] === 'tolak';
                                        $hasDocFile = ! empty($doc['file_path']);
                                        $canInputDoc = ! $dv && ($editable || $dr);
                                        $s2v = ($doc['stage2_status'] ?? '') === 'sesuai_fisik';
                                        $s2r = ($doc['stage2_status'] ?? '') === 'tidak_sesuai';
                                        $previewItem = [
                                            'doc_label' => $doc['doc_label'],
                                            'owner_name' => $p->full_name,
                                            'owner_sub' => $slotRoleLabel . ' · Regu ' . $genderLabel,
                                            'view_url' => $doc['view_url'],
                                            'download_url' => $doc['download_url'],
                                            'is_image' => $doc['file_info']['is_image'] ?? false,
                                            'size_label' => $doc['file_info']['size_label'] ?? '-',
                                            'status' => $doc['status'],
                                        ];
                                    @endphp
                                    <div class="grid grid-cols-1 gap-3 px-4 py-3.5 text-xs transition md:grid-cols-12 md:items-center md:px-5 {{ $dr || $s2r ? 'bg-red-50/40' : 'bg-white hover:bg-[#FAF8F5]/60' }}">
                                        {{-- Dokumen --}}
                                        <div class="min-w-0 md:col-span-4">
                                            <div class="flex items-start justify-between gap-2 md:block">
                                                <p class="font-semibold text-[#2E1A0F]">{{ $doc['doc_label'] }}</p>
                                                <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold md:hidden {{ $dv ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200' : ($dr ? 'bg-red-50 text-[#B51F20] ring-1 ring-red-200' : ($hasDocFile ? 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200' : 'bg-slate-100 text-slate-600')) }}">
                                                    {{ $dv ? '✓ Valid' : ($dr ? '✗ Perbaiki' : ($hasDocFile ? ($isDraftRegu ? 'Terunggah' : 'Proses') : 'Kosong')) }}
                                                </span>
                                            </div>
                                            <p class="mt-0.5 text-[11px] {{ $hasDocFile ? 'text-slate-600' : 'text-[#92400E]' }}">
                                                {{ $doc['file_info']['size_label'] ?? 'Belum diunggah' }}
                                            </p>
                                            <p
                                                x-show="fileNames[{{ $doc['id'] }}]"
                                                x-cloak
                                                class="mt-1 truncate text-[11px] font-semibold text-[#15803D]"
                                                x-text="'Siap diunggah: ' + (fileNames[{{ $doc['id'] }}] || '')"
                                            ></p>
                                            @if ($doc['note'])
                                                <p class="mt-1 text-[11px] font-semibold text-[#B51F20]">{{ $doc['note'] }}</p>
                                            @endif
                                        </div>

                                        {{-- Validasi Berkas (Desktop) --}}
                                        <div class="hidden md:col-span-2 md:block">
                                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $dv ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200' : ($dr ? 'bg-red-50 text-[#B51F20] ring-1 ring-red-200' : ($hasDocFile ? 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200' : 'bg-slate-100 text-slate-600')) }}">
                                                {{ $dv ? '✓ Valid' : ($dr ? '✗ Perlu Perbaikan' : ($hasDocFile ? ($isDraftRegu ? 'Terunggah' : 'Proses') : 'Kosong')) }}
                                            </span>
                                        </div>

                                        {{-- Pemeriksa (Desktop) --}}
                                        <div class="hidden text-[11px] text-slate-600 md:col-span-2 md:block">
                                            @if ($doc['verifier_name'])
                                                <p class="font-semibold text-[#2E1A0F]">{{ $doc['verifier_name'] }}</p>
                                                @if (! empty($doc['verified_at_label']))
                                                    <p class="text-[10px] text-slate-500">{{ $doc['verified_at_label'] }}</p>
                                                @endif
                                            @else
                                                <span class="text-slate-400">—</span>
                                            @endif
                                        </div>

                                        {{-- Lapangan Hari-H (Desktop) --}}
                                        <div class="hidden text-[11px] md:col-span-2 md:block">
                                            @if ($isDraftRegu)
                                                <span class="text-slate-500">Menunggu Submit</span>
                                            @elseif ($s2v)
                                                <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 font-semibold text-[#15803D] ring-1 ring-emerald-200">✓ Valid</span>
                                                @if ($doc['stage2_verifier_name'])
                                                    <p class="mt-0.5 text-[10px] text-slate-500">{{ $doc['stage2_verifier_name'] }}</p>
                                                @endif
                                            @elseif ($s2r)
                                                <span class="inline-flex rounded-full bg-red-50 px-2.5 py-0.5 font-semibold text-[#B51F20] ring-1 ring-red-200">✗ Perlu Perbaikan</span>
                                                @if ($doc['stage2_verifier_name'])
                                                    <p class="mt-0.5 text-[10px] text-slate-500">{{ $doc['stage2_verifier_name'] }}</p>
                                                @endif
                                            @else
                                                <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 font-semibold text-slate-600">Proses</span>
                                            @endif
                                        </div>

                                        {{-- Aksi: Lihat & Ganti (jika sudah diunggah) / Pilih File (jika kosong) --}}
                                        <div class="flex items-center gap-2 md:col-span-2 md:justify-end">
                                            @if ($hasDocFile)
                                                <button
                                                    type="button"
                                                    @click="openDocModal({{ Js::from($previewItem) }})"
                                                    class="inline-flex h-9 flex-1 cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-[#D8C9BA] bg-white px-3 text-[11px] font-semibold text-[#4A2C1D] transition hover:border-[#4A2C1D] hover:bg-[#FAF8F5] md:h-8.5 md:flex-none"
                                                >
                                                    <span>Lihat</span>
                                                </button>
                                            @endif

                                            @if ($canInputDoc)
                                                <label
                                                    class="inline-flex h-9 flex-1 cursor-pointer items-center justify-center gap-1.5 rounded-xl px-3 text-[11px] font-semibold transition md:h-8.5 md:flex-none {{ $hasDocFile ? 'border border-[#D8C9BA] bg-[#FAF8F5] text-[#4A2C1D] hover:border-[#4A2C1D] hover:bg-[#F1E8DE]' : 'bg-[#4A2C1D] text-white hover:bg-[#3B2114]' }}"
                                                    :class="fileNames[{{ $doc['id'] }}] ? '!border-[#15803D] !bg-emerald-50 !text-[#15803D]' : ''"
                                                >
                                                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                        <polyline points="17 8 12 3 7 8"></polyline>
                                                        <line x1="12" x2="12" y1="3" y2="15"></line>
                                                    </svg>
                                                    <span x-text="fileNames[{{ $doc['id'] }}] ? 'Terpilih' : '{{ $hasDocFile ? 'Ganti' : 'Pilih File' }}'"></span>
                                                    <input
                                                        type="file"
                                                        name="files[{{ $doc['id'] }}]"
                                                        accept=".pdf,.jpg,.jpeg,.png,.webp"
                                                        class="sr-only"
                                                        @change="onFilePicked({{ $doc['id'] }}, $event.target)"
                                                    >
                                                </label>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </form>
                    </div>

                    <div class="flex shrink-0 flex-wrap items-center justify-between gap-2 border-t border-[#E7DDD3] bg-white px-5 py-3.5 sm:px-6">
                        <p class="text-[11px] font-medium tabular-nums text-slate-500">
                            {{ $studentLabel }} {{ $loop->iteration }} dari {{ $teamData['participants']->count() }}
                        </p>
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($editable)
                                <button
                                    type="button"
                                    @click="closeParticipant(); openEditParticipant({{ Js::from($editPayload) }})"
                                    class="inline-flex h-9.5 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-4 text-xs font-semibold text-[#4A2C1D] transition hover:bg-[#FAF8F5]"
                                >
                                    Edit Biodata
                                </button>
                            @endif
                            @if ($editable || $row['rejected_docs'] > 0)
                                <button
                                    type="submit"
                                    form="participant-docs-form-{{ $p->id }}"
                                    class="inline-flex h-9.5 cursor-pointer items-center justify-center rounded-xl px-5 text-xs font-semibold text-white transition"
                                    :class="selectedCount > 0 ? 'bg-[#15803D] hover:bg-[#166534]' : 'bg-[#4A2C1D] hover:bg-[#3B2114]'"
                                >
                                    Unggah <span x-show="selectedCount > 0" class="ml-1 tabular-nums text-emerald-100" x-text="'(' + selectedCount + ' file)'"></span>
                                </button>
                            @endif
                            <button
                                type="button"
                                @click="closeParticipant()"
                                class="inline-flex h-9.5 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-4 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                            >
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    @endforeach

    {{-- MODAL DETAIL DATA SEKOLAH (GAYA MODAL SISWA KWARDA / MACOS SHEET) --}}
    <template x-teleport="body">
        <div
            x-show="documentsModalOpen"
            x-cloak
            class="fixed inset-0 z-[55] flex items-center justify-center bg-[#24130A]/55 p-3 backdrop-blur-sm sm:p-6"
            @click.self="documentsModalOpen = false"
            @keydown.escape.window="if (!docModalOpen) documentsModalOpen = false"
        >
            <div
                role="dialog"
                aria-modal="true"
                aria-labelledby="school-detail-dialog-title"
                x-data="{
                    selectedCount: 0,
                    fileNames: {},
                    onFilePicked(docId, input) {
                        window.lt4CompressFileInput?.(input);
                        if (input.files && input.files.length > 0) {
                            this.fileNames[docId] = input.files[0].name;
                        } else {
                            delete this.fileNames[docId];
                        }
                        this.selectedCount = Object.keys(this.fileNames).length;
                    }
                }"
                class="flex max-h-[calc(100dvh-2rem)] min-h-0 w-full max-w-4xl flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-[#F7F4F0] shadow-2xl"
            >
                <div class="flex shrink-0 items-center justify-between gap-3 border-b border-[#E7DDD3] bg-white px-5 py-3.5 sm:px-6">
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7A523B]">{{ $kwarcabTitle }} · Regu {{ $genderLabel }}</p>
                        <h3 id="school-detail-dialog-title" class="font-display text-lg font-bold tracking-tight text-[#3B2114] sm:text-xl">Detail Data Sekolah</h3>
                    </div>
                    <div class="flex shrink-0 items-center gap-2.5">
                        <span class="hidden rounded-full px-3 py-1 text-[11px] font-semibold sm:inline-flex {{ $schoolComplete ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200' : 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200' }}">
                            {{ $schoolComplete ? 'Lengkap' : 'Tidak Lengkap' }}
                        </span>
                        <button
                            type="button"
                            @click="documentsModalOpen = false"
                            aria-label="Tutup detail data sekolah"
                            class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-[#EDE7E0] text-[#4A2C1D] transition hover:bg-[#E2D6CA]"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
                        </button>
                    </div>
                </div>

                <div class="min-h-0 flex-1 space-y-4 overflow-y-auto overscroll-contain p-4 sm:p-5">
                    {{-- Kartu Identitas Sekolah & Regu --}}
                    <div class="rounded-[22px] border border-[#E7DDD3] bg-white p-4 shadow-xs sm:p-5">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div class="flex min-w-0 items-start gap-3.5">
                                <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#FAF3EA] text-[#4A2C1D] ring-1 ring-[#E7DDD3]">
                                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M14 22v-4a2 2 0 1 0-4 0v4"></path>
                                        <path d="m18 10 4 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-8l4-2"></path>
                                        <path d="M18 5v17"></path>
                                        <path d="m4 6 8-4 8 4"></path>
                                        <path d="M6 5v17"></path>
                                        <circle cx="12" cy="9" r="2"></circle>
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h4 class="font-display text-xl font-bold text-[#3B2114]">{{ $team->school_name ?: 'Asal sekolah belum diisi' }}</h4>
                                        <span class="rounded-full bg-[#F5EFE7] px-2.5 py-0.5 text-[11px] font-semibold text-[#704A33]">Regu {{ $genderLabel }}</span>
                                    </div>
                                    <p class="mt-0.5 text-xs font-medium text-slate-500">
                                        {{ $team->name ? $team->name . ' · ' : '' }}Gudep {{ $team->school_gudep_number ?: '-' }}
                                    </p>
                                </div>
                            </div>
                            @if ($editable)
                                <button
                                    type="button"
                                    @click="documentsModalOpen = false; teamModalOpen = true"
                                    class="inline-flex h-8.5 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-3.5 text-xs font-semibold text-[#4A2C1D] transition hover:border-[#4A2C1D] hover:bg-[#FAF8F5]"
                                >
                                    Ubah Data
                                </button>
                            @endif
                        </div>

                        <dl class="mt-4 grid grid-cols-1 gap-x-4 gap-y-3 border-t border-black/[0.06] pt-3.5 text-xs sm:grid-cols-3">
                            <div class="min-w-0">
                                <dt class="text-[11px] font-medium text-slate-500">Asal Sekolah</dt>
                                <dd class="mt-0.5 break-words font-semibold text-[#2E1A0F]">{{ $team->school_name ?: 'Belum diisi' }}</dd>
                            </div>
                            <div class="min-w-0">
                                <dt class="text-[11px] font-medium text-slate-500">Nomor Gugusdepan</dt>
                                <dd class="mt-0.5 break-words font-semibold tabular-nums text-[#2E1A0F]">{{ $team->school_gudep_number ?: 'Belum diisi' }}</dd>
                            </div>
                            <div class="min-w-0">
                                <dt class="text-[11px] font-medium text-slate-500">Nama Regu</dt>
                                <dd class="mt-0.5 break-words font-semibold text-[#2E1A0F]">{{ $team->name ?: '— (Opsional)' }}</dd>
                            </div>
                        </dl>

                        <div class="mt-4 grid grid-cols-1 gap-2.5 border-t border-black/[0.06] pt-3.5 sm:grid-cols-2">
                            <div class="rounded-xl border px-3.5 py-2.5 text-xs {{ $schoolReady ? 'border-emerald-200 bg-emerald-50/70' : 'border-amber-200 bg-amber-50/70' }}">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-semibold text-[#2E1A0F]">Identitas Sekolah</span>
                                    <span class="font-semibold {{ $schoolReady ? 'text-[#15803D]' : 'text-[#92400E]' }}">{{ $schoolReady ? 'Lengkap' : 'Belum Lengkap' }}</span>
                                </div>
                                <p class="mt-0.5 text-[11px] text-slate-600">{{ $schoolReady ? 'Asal sekolah dan nomor gugusdepan sudah tersimpan.' : 'Lengkapi asal sekolah dan nomor gugusdepan terlebih dahulu.' }}</p>
                            </div>
                            <div class="rounded-xl border px-3.5 py-2.5 text-xs {{ $schoolDocsComplete ? 'border-emerald-200 bg-emerald-50/70' : 'border-amber-200 bg-amber-50/70' }}">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-semibold text-[#2E1A0F]">Dokumen Sekolah ({{ $rSum['uploaded'] }}/{{ $rSum['total'] }})</span>
                                    <span class="font-semibold {{ $schoolDocsComplete ? 'text-[#15803D]' : 'text-[#92400E]' }}">{{ $schoolDocsComplete ? 'Lengkap' : 'Belum Lengkap' }}</span>
                                </div>
                                <p class="mt-0.5 text-[11px] text-slate-600">
                                    {{ ($rSum['rejected'] ?? 0) > 0 ? $rSum['rejected'] . ' dokumen perlu diperbaiki.' : ($schoolDocsComplete ? 'Seluruh dokumen sekolah sudah terunggah.' : 'Masih ada dokumen sekolah yang belum diunggah.') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Kartu Dokumen Sekolah (Batch Upload Seragam Gaya Peserta) --}}
                    <form
                        id="school-docs-form-{{ $team->id }}"
                        method="POST"
                        action="{{ route('kwarcab.regu.berkas.batch', $team) }}"
                        enctype="multipart/form-data"
                        @submit.prevent="if (selectedCount === 0) { window.Lt4Toast?.fire({ icon: 'warning', title: 'Pilih minimal 1 dokumen terlebih dahulu.' }); return; } lt4ConfirmSubmit($event, { title: 'Unggah ' + selectedCount + ' Dokumen?', text: 'Dokumen sekolah Regu {{ $genderLabel }} akan diunggah sekaligus.', confirmText: 'Ya, Unggah' })"
                        class="overflow-hidden rounded-[22px] border border-[#E7DDD3] bg-white shadow-xs"
                    >
                        @csrf
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-black/[0.06] bg-[#FAF8F5] px-5 py-3">
                            <div>
                                <h4 class="font-display text-sm font-bold text-[#3B2114]">Dokumen Sekolah</h4>
                                <p class="text-[11px] font-medium tabular-nums text-slate-600">
                                    Diunggah {{ $rSum['uploaded'] }}/{{ $rSum['total'] }}
                                    @if (! $isDraftRegu)
                                        · Sah {{ $rSum['valid'] }}/{{ $rSum['total'] }}
                                    @endif
                                </p>
                            </div>
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $schoolDocsComplete ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200' : 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200' }}">
                                {{ $schoolDocsComplete ? 'Lengkap' : 'Perlu Dilengkapi' }}
                            </span>
                        </div>

                        <div class="hidden grid-cols-12 items-center gap-3 border-b border-black/[0.06] bg-white px-5 py-2.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-[#7A523B] md:grid">
                            <div class="col-span-4">Dokumen</div>
                            <div class="col-span-2">Validasi Berkas</div>
                            <div class="col-span-2">Pemeriksa</div>
                            <div class="col-span-2">Lapangan Hari-H</div>
                            <div class="col-span-2 text-right">Aksi</div>
                        </div>

                        <div class="divide-y divide-[#EFE6DC]">
                            @foreach ($teamData['regu_docs'] as $doc)
                                @php
                                    $dv = $doc['status'] === 'valid';
                                    $dr = $doc['status'] === 'tolak';
                                    $hasDocFile = ! empty($doc['file_path']);
                                    $canInputDoc = ! $dv && ($editable || $dr);
                                    $s2v = ($doc['stage2_status'] ?? '') === 'sesuai_fisik';
                                    $s2r = ($doc['stage2_status'] ?? '') === 'tidak_sesuai';
                                    $previewItem = [
                                        'doc_label' => $doc['doc_label'],
                                        'owner_name' => $team->school_name ?: ($team->name ?: 'Regu ' . $genderLabel),
                                        'owner_sub' => 'Dokumen Sekolah · Regu ' . $genderLabel,
                                        'view_url' => $doc['view_url'],
                                        'download_url' => $doc['download_url'],
                                        'is_image' => $doc['file_info']['is_image'] ?? false,
                                        'size_label' => $doc['file_info']['size_label'] ?? '-',
                                        'status' => $doc['status'],
                                    ];
                                @endphp
                                <div class="grid grid-cols-1 gap-3 px-4 py-3.5 text-xs transition md:grid-cols-12 md:items-center md:px-5 {{ $dr || $s2r ? 'bg-red-50/40' : 'bg-white hover:bg-[#FAF8F5]/60' }}">
                                    <div class="min-w-0 md:col-span-4">
                                        <div class="flex items-start justify-between gap-2 md:block">
                                            <p class="font-semibold text-[#2E1A0F]">{{ $doc['doc_label'] }}</p>
                                            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold md:hidden {{ $dv ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200' : ($dr ? 'bg-red-50 text-[#B51F20] ring-1 ring-red-200' : ($hasDocFile ? 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200' : 'bg-slate-100 text-slate-600')) }}">
                                                {{ $dv ? '✓ Valid' : ($dr ? '✗ Perbaiki' : ($hasDocFile ? ($isDraftRegu ? 'Terunggah' : 'Proses') : 'Kosong')) }}
                                            </span>
                                        </div>
                                        <p class="mt-0.5 text-[11px] {{ $hasDocFile ? 'text-slate-600' : 'text-[#92400E]' }}">
                                            {{ $doc['file_info']['size_label'] ?? 'Belum diunggah' }}
                                        </p>
                                        <p
                                            x-show="fileNames[{{ $doc['id'] }}]"
                                            x-cloak
                                            class="mt-1 truncate text-[11px] font-semibold text-[#15803D]"
                                            x-text="'Siap diunggah: ' + (fileNames[{{ $doc['id'] }}] || '')"
                                        ></p>
                                        @if ($doc['note'])
                                            <p class="mt-1 text-[11px] font-semibold text-[#B51F20]">{{ $doc['note'] }}</p>
                                        @endif
                                    </div>

                                    <div class="hidden md:col-span-2 md:block">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $dv ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200' : ($dr ? 'bg-red-50 text-[#B51F20] ring-1 ring-red-200' : ($hasDocFile ? 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200' : 'bg-slate-100 text-slate-600')) }}">
                                            {{ $dv ? '✓ Valid' : ($dr ? '✗ Perlu Perbaikan' : ($hasDocFile ? ($isDraftRegu ? 'Terunggah' : 'Proses') : 'Kosong')) }}
                                        </span>
                                    </div>

                                    <div class="hidden text-[11px] text-slate-600 md:col-span-2 md:block">
                                        @if ($doc['verifier_name'])
                                            <p class="font-semibold text-[#2E1A0F]">{{ $doc['verifier_name'] }}</p>
                                            @if (! empty($doc['verified_at_label']))
                                                <p class="text-[10px] text-slate-500">{{ $doc['verified_at_label'] }}</p>
                                            @endif
                                        @else
                                            <span class="text-slate-400">—</span>
                                        @endif
                                    </div>

                                    <div class="hidden text-[11px] md:col-span-2 md:block">
                                        @if ($isDraftRegu)
                                            <span class="text-slate-500">Menunggu Submit</span>
                                        @elseif ($s2v)
                                            <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 font-semibold text-[#15803D] ring-1 ring-emerald-200">✓ Valid</span>
                                            @if ($doc['stage2_verifier_name'])
                                                <p class="mt-0.5 text-[10px] text-slate-500">{{ $doc['stage2_verifier_name'] }}</p>
                                            @endif
                                        @elseif ($s2r)
                                            <span class="inline-flex rounded-full bg-red-50 px-2.5 py-0.5 font-semibold text-[#B51F20] ring-1 ring-red-200">✗ Perlu Perbaikan</span>
                                            @if ($doc['stage2_verifier_name'])
                                                <p class="mt-0.5 text-[10px] text-slate-500">{{ $doc['stage2_verifier_name'] }}</p>
                                            @endif
                                        @else
                                            <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 font-semibold text-slate-600">Proses</span>
                                        @endif
                                    </div>

                                    <div class="flex items-center gap-2 md:col-span-2 md:justify-end">
                                        @if ($hasDocFile)
                                            <button
                                                type="button"
                                                @click="openDocModal({{ Js::from($previewItem) }})"
                                                class="inline-flex h-9 flex-1 cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-[#D8C9BA] bg-white px-3 text-[11px] font-semibold text-[#4A2C1D] transition hover:border-[#4A2C1D] hover:bg-[#FAF8F5] md:h-8.5 md:flex-none"
                                            >
                                                <span>Lihat</span>
                                            </button>
                                        @endif

                                        @if ($canInputDoc)
                                            <label
                                                class="inline-flex h-9 flex-1 cursor-pointer items-center justify-center gap-1.5 rounded-xl px-3 text-[11px] font-semibold transition md:h-8.5 md:flex-none {{ $hasDocFile ? 'border border-[#D8C9BA] bg-[#FAF8F5] text-[#4A2C1D] hover:border-[#4A2C1D] hover:bg-[#F1E8DE]' : 'bg-[#4A2C1D] text-white hover:bg-[#3B2114]' }}"
                                                :class="fileNames[{{ $doc['id'] }}] ? '!border-[#15803D] !bg-emerald-50 !text-[#15803D]' : ''"
                                            >
                                                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                    <polyline points="17 8 12 3 7 8"></polyline>
                                                    <line x1="12" x2="12" y1="3" y2="15"></line>
                                                </svg>
                                                <span x-text="fileNames[{{ $doc['id'] }}] ? 'Terpilih' : '{{ $hasDocFile ? 'Ganti' : 'Pilih File' }}'"></span>
                                                <input
                                                    type="file"
                                                    name="files[{{ $doc['id'] }}]"
                                                    accept=".pdf,.jpg,.jpeg,.png,.webp"
                                                    class="sr-only"
                                                    @change="onFilePicked({{ $doc['id'] }}, $event.target)"
                                                >
                                            </label>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </form>
                </div>

                <div class="flex shrink-0 flex-wrap items-center justify-end gap-2 border-t border-[#E7DDD3] bg-white px-5 py-3.5 sm:px-6">
                    @if ($editable)
                        <button
                            type="button"
                            @click="documentsModalOpen = false; teamModalOpen = true"
                            class="inline-flex h-9.5 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-4 text-xs font-semibold text-[#4A2C1D] transition hover:bg-[#FAF8F5]"
                        >
                            Ubah Data Sekolah
                        </button>
                    @endif
                    @if (! $isDraftRegu)
                        <a
                            href="{{ route('cetak.bukti', $team) }}"
                            target="_blank"
                            rel="noopener"
                            class="inline-flex h-9.5 items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-4 text-xs font-semibold text-[#4A2C1D] transition hover:bg-[#FAF8F5]"
                        >
                            Cetak Bukti
                        </a>
                    @endif
                    @if ($editable || ($rSum['rejected'] ?? 0) > 0)
                        <button
                            type="submit"
                            form="school-docs-form-{{ $team->id }}"
                            class="inline-flex h-9.5 cursor-pointer items-center justify-center rounded-xl px-5 text-xs font-semibold text-white transition"
                            :class="selectedCount > 0 ? 'bg-[#15803D] hover:bg-[#166534]' : 'bg-[#4A2C1D] hover:bg-[#3B2114]'"
                        >
                            Unggah <span x-show="selectedCount > 0" class="ml-1 tabular-nums text-emerald-100" x-text="'(' + selectedCount + ' file)'"></span>
                        </button>
                    @endif
                    <button
                        type="button"
                        @click="documentsModalOpen = false"
                        class="inline-flex h-9.5 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-4 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </template>

    {{-- MODAL KONFIRMASI SUBMIT PENDAFTARAN (GAYA KWARDA / MACOS SHEET) --}}
    <template x-teleport="body">
        <div
            x-show="submitModalOpen"
            x-cloak
            class="fixed inset-0 z-[55] flex items-center justify-center bg-[#24130A]/55 p-3 backdrop-blur-sm sm:p-6"
            @click.self="submitModalOpen = false"
            @keydown.escape.window="submitModalOpen = false"
        >
            <div role="dialog" aria-modal="true" class="flex max-h-[calc(100dvh-2rem)] min-h-0 w-full max-w-xl flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-[#F7F4F0] shadow-2xl">
                <div class="flex shrink-0 items-center justify-between gap-3 border-b border-[#E7DDD3] bg-white px-5 py-3.5 sm:px-6">
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7A523B]">{{ $kwarcabTitle }} · Regu {{ $genderLabel }}</p>
                        <h3 class="font-display text-lg font-bold tracking-tight text-[#3B2114]">Submit Pendaftaran Regu {{ $genderLabel }}</h3>
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        <span class="hidden rounded-full bg-[#FAF8F5] px-3 py-1 text-[11px] font-semibold tabular-nums text-[#4A2C1D] ring-1 ring-[#E7DDD3] sm:inline-flex">
                            {{ $completedSteps }}/{{ count($registrationSteps) }} langkah
                        </span>
                        <button type="button" @click="submitModalOpen = false" aria-label="Tutup modal submit pendaftaran" class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-[#EDE7E0] text-[#4A2C1D] transition hover:bg-[#E2D6CA]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
                        </button>
                    </div>
                </div>

                <div class="min-h-0 flex-1 space-y-2.5 overflow-y-auto overscroll-contain p-4 sm:p-5">
                    @foreach ($registrationSteps as $stepKey => $step)
                        <div class="flex items-start justify-between gap-3 rounded-2xl border px-4 py-3 text-xs {{ $step['complete'] ? 'border-emerald-200 bg-white' : 'border-amber-300 bg-white' }}">
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold {{ $step['complete'] ? 'text-[#15803D]' : 'text-[#92400E]' }}">
                                    {{ $step['complete'] ? '✓ ' : '• ' }}{{ $step['label'] }}
                                </p>
                                @if (! $step['complete'])
                                    <p class="mt-0.5 text-[11px] font-medium text-slate-700">{{ $step['missing'][0] ?? 'Belum lengkap.' }}</p>
                                    @if (count($step['missing']) > 1)
                                        <p class="mt-0.5 text-[10px] font-medium text-slate-500">+{{ count($step['missing']) - 1 }} kekurangan lain</p>
                                    @endif
                                @endif
                            </div>
                            @if (! $step['complete'] && ! empty($step['url']))
                                <a href="{{ $step['url'] }}" class="shrink-0 rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 py-1.5 text-[11px] font-semibold text-[#4A2C1D] transition hover:bg-[#4A2C1D] hover:text-white">Lengkapi</a>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="flex shrink-0 flex-col-reverse gap-2 border-t border-[#E7DDD3] bg-white px-5 py-3.5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    @if (! $editable)
                        <p class="text-[11px] font-medium text-slate-600">
                            Pendaftaran Regu {{ $genderLabel }} sudah disubmit dan dikunci.
                        </p>
                    @else
                        <span class="hidden sm:block"></span>
                    @endif
                    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center">
                        <button type="button" @click="submitModalOpen = false" class="h-9 w-full cursor-pointer rounded-xl border border-[#D8C9BA] bg-white px-5 text-xs font-semibold text-[#2E1A0F] transition hover:bg-[#FAF8F5] sm:w-auto">Tutup</button>
                        @if ($editable && $teamData['readiness']['ready'])
                            <form method="POST" action="{{ route('kwarcab.regu.submit', $team) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Submit Pendaftaran?', text: 'Pendaftaran Regu {{ $genderLabel }} akan dikirim dan dikunci untuk diverifikasi Panitia Kwarda.', confirmText: 'Ya, Submit' })">
                                @csrf
                                <button type="submit" class="h-9 w-full cursor-pointer rounded-xl bg-[#15803D] px-5 text-xs font-semibold text-white transition hover:bg-[#166534] sm:w-auto">
                                    Ya, Submit Sekarang
                                </button>
                            </form>
                        @elseif (! $editable)
                            <a href="{{ route('cetak.bukti', $team) }}" target="_blank" rel="noopener" class="inline-flex h-9 w-full items-center justify-center rounded-xl bg-[#4A2C1D] px-5 text-xs font-semibold text-white transition hover:bg-[#3B2114] sm:w-auto">
                                Cetak Bukti Pendaftaran
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </template>

    {{-- MODAL EDIT SEKOLAH & NAMA REGU (GAYA KWARDA / MACOS SHEET) --}}
    <template x-teleport="body">
        <div
            x-show="teamModalOpen"
            x-cloak
            class="fixed inset-0 z-[55] flex items-center justify-center bg-[#24130A]/55 p-3 backdrop-blur-sm sm:p-6"
            @click.self="teamModalOpen = false"
            @keydown.escape.window="teamModalOpen = false"
        >
            <div role="dialog" aria-modal="true" class="flex max-h-[calc(100dvh-2rem)] min-h-0 w-full max-w-lg flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-[#F7F4F0] shadow-2xl">
                <div class="flex shrink-0 items-center justify-between gap-3 border-b border-[#E7DDD3] bg-white px-5 py-3.5 sm:px-6">
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7A523B]">{{ $kwarcabTitle }} · Regu {{ $genderLabel }}</p>
                        <h3 class="font-display text-lg font-bold tracking-tight text-[#3B2114]">Data Sekolah</h3>
                    </div>
                    <button type="button" @click="teamModalOpen = false" aria-label="Tutup modal data sekolah" class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#EDE7E0] text-[#4A2C1D] transition hover:bg-[#E2D6CA]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
                    </button>
                </div>
                <form method="POST" action="{{ route('kwarcab.regu.update', $team) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Data Sekolah?', text: 'Asal sekolah dan nomor gugusdepan akan disimpan.' })" class="flex min-h-0 flex-1 flex-col">
                    @csrf
                    @method('PUT')
                    <div class="min-h-0 flex-1 overflow-y-auto overscroll-contain p-4 sm:p-5">
                        <fieldset @disabled(! $editable) class="space-y-4 rounded-[22px] border border-[#E7DDD3] bg-white p-5 text-xs shadow-xs">
                            <div>
                                <label class="block font-semibold text-[#2E1A0F]">Asal Sekolah (SMP/MTs) <span class="text-[#B51F20]">*</span></label>
                                <input name="school_name" x-model="teamForm.school_name" required placeholder="mis. SMP Negeri 1 Banda Aceh" class="mt-1.5 h-11 w-full rounded-xl border border-[#D8C9BA] bg-[#FCFBF9] px-3.5 text-base font-medium text-[#2E1A0F] placeholder:text-slate-400 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                            </div>
                            <div>
                                <label class="block font-semibold text-[#2E1A0F]">Nomor Gugusdepan <span class="text-[#B51F20]">*</span></label>
                                <input name="school_gudep_number" x-model="teamForm.school_gudep_number" required maxlength="60" placeholder="mis. 01.001 / 01.002" class="mt-1.5 h-11 w-full rounded-xl border border-[#D8C9BA] bg-[#FCFBF9] px-3.5 text-base font-medium text-[#2E1A0F] placeholder:text-slate-400 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                                <p class="mt-1 text-[11px] font-normal text-slate-500">Otomatis dipakai oleh seluruh {{ $studentLabelLower }} pada regu ini.</p>
                            </div>
                            <div>
                                <label class="block font-semibold text-[#2E1A0F]">Nama Regu {{ $genderLabel }} <span class="font-normal text-slate-500">(Opsional)</span></label>
                                <input name="name" x-model="teamForm.name" maxlength="120" placeholder="mis. Regu Elang / Regu Melati" class="mt-1.5 h-11 w-full rounded-xl border border-[#D8C9BA] bg-[#FCFBF9] px-3.5 text-base font-medium text-[#2E1A0F] placeholder:text-slate-400 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                            </div>
                        </fieldset>
                    </div>
                    <div class="flex shrink-0 flex-col-reverse gap-2 border-t border-[#E7DDD3] bg-white px-5 py-3.5 sm:flex-row sm:justify-end sm:px-6">
                        <button type="button" @click="teamModalOpen = false" class="h-9.5 w-full cursor-pointer rounded-xl border border-[#D8C9BA] bg-white px-4 text-xs font-semibold text-[#2E1A0F] transition hover:bg-[#FAF8F5] sm:w-auto">Batal</button>
                        @if ($editable)
                            <button type="submit" class="h-9.5 w-full cursor-pointer rounded-xl bg-[#4A2C1D] px-5 text-xs font-semibold text-white transition hover:bg-[#3B2114] sm:w-auto">Simpan</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </template>

    {{-- MODAL TAMBAH / EDIT PESERTA (GAYA KWARDA / MACOS SHEET) --}}
    <template x-teleport="body">
        <div
            x-show="participantModalOpen"
            x-cloak
            class="fixed inset-0 z-[55] flex items-center justify-center bg-[#24130A]/55 p-3 backdrop-blur-sm sm:p-6"
            @click.self="participantModalOpen = false"
            @keydown.escape.window="participantModalOpen = false"
        >
            <div role="dialog" aria-modal="true" class="flex max-h-[calc(100dvh-2rem)] min-h-0 w-full max-w-lg flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-[#F7F4F0] shadow-2xl">
                <div class="flex shrink-0 items-center justify-between gap-3 border-b border-[#E7DDD3] bg-white px-5 py-3.5 sm:px-6">
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7A523B]">{{ $kwarcabTitle }} · Regu {{ $genderLabel }}</p>
                        <h3 class="font-display text-lg font-bold tracking-tight text-[#3B2114]" x-text="participantEditMode ? 'Edit Biodata {{ $studentLabel }}' : 'Tambah {{ $studentLabel }}'"></h3>
                    </div>
                    <button type="button" @click="participantModalOpen = false" aria-label="Tutup modal peserta" class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#EDE7E0] text-[#4A2C1D] transition hover:bg-[#E2D6CA]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
                    </button>
                </div>
                <form
                    method="POST"
                    :action="participantEditMode ? '/kwarcab/peserta/' + pForm.id : '{{ route('kwarcab.peserta.store', $team) }}'"
                    enctype="multipart/form-data"
                    @submit.prevent="lt4ConfirmSubmit($event, { title: participantEditMode ? 'Simpan Perubahan?' : 'Simpan {{ $studentLabel }}?', text: 'Biodata {{ $studentLabelLower }} akan disimpan ke regu ini.' })"
                    class="flex min-h-0 flex-1 flex-col"
                >
                    @csrf
                    <template x-if="participantEditMode">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="min-h-0 flex-1 overflow-y-auto overscroll-contain p-4 sm:p-5">
                        <div class="space-y-4 rounded-[22px] border border-[#E7DDD3] bg-white p-5 text-xs shadow-xs">
                            <template x-if="!participantEditMode">
                                <div>
                                    <label class="block font-semibold text-[#2E1A0F]">Posisi Slot <span class="text-[#B51F20]">*</span></label>
                                    <select name="slot_number" x-model="pForm.slot_number" required class="mt-1.5 h-11 w-full rounded-xl border border-[#D8C9BA] bg-[#FCFBF9] px-3.5 text-base font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                                        @foreach ($missingSlots as $ms)
                                            <option value="{{ $ms }}">{{ $ms === 1 ? 'PINRU (Slot 1)' : ($ms <= 6 ? 'Inti ' . $ms : 'Cadangan ' . ($ms - 6)) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </template>

                            <div class="rounded-xl border border-[#E7DDD3] bg-[#FAF8F5] px-3.5 py-2.5">
                                <p class="text-[11px] font-medium text-slate-500">Asal Sekolah (Otomatis)</p>
                                <p class="mt-0.5 text-sm font-semibold text-[#3B2114]">{{ $team->school_name ?: 'Belum diisi' }}</p>
                            </div>

                            <div>
                                <label class="block font-semibold text-[#2E1A0F]">Nama Lengkap {{ $studentLabel }} <span class="text-[#B51F20]">*</span></label>
                                <input name="full_name" x-model="pForm.full_name" required class="mt-1.5 h-11 w-full rounded-xl border border-[#D8C9BA] bg-[#FCFBF9] px-3.5 text-base font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                            </div>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="block font-semibold text-[#2E1A0F]">Tempat Lahir</label>
                                    <input name="birth_place" x-model="pForm.birth_place" maxlength="120" class="mt-1.5 h-11 w-full rounded-xl border border-[#D8C9BA] bg-[#FCFBF9] px-3.5 text-base font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                                </div>
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <label class="font-semibold text-[#2E1A0F]">Tanggal Lahir <span class="text-[#B51F20]">*</span></label>
                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold" :class="modalAgeFeedback.ok ? 'bg-emerald-50 text-[#15803D]' : 'bg-red-50 text-[#B51F20]'" x-text="modalAgeFeedback.text"></span>
                                    </div>
                                    <input type="date" name="birth_date" x-model="pForm.birth_date" required class="mt-1.5 h-11 w-full rounded-xl border border-[#D8C9BA] bg-[#FCFBF9] px-3.5 text-base font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <label class="font-semibold text-[#2E1A0F]">NISN (10 Digit) <span class="text-[#B51F20]">*</span></label>
                                        <span class="text-[11px] font-semibold tabular-nums" :class="(pForm.nisn || '').length === 10 ? 'text-[#15803D]' : 'text-[#92400E]'" x-text="(pForm.nisn || '').length + '/10'"></span>
                                    </div>
                                    <input name="nisn" x-model="pForm.nisn" required pattern="\d{10}" maxlength="10" inputmode="numeric" class="mt-1.5 h-11 w-full rounded-xl border border-[#D8C9BA] bg-[#FCFBF9] px-3.5 text-base font-medium tabular-nums text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                                </div>
                                <div>
                                    <div class="flex items-center justify-between">
                                        <label class="font-semibold text-[#2E1A0F]">No. BPJS (13 Digit) <span class="text-[#B51F20]">*</span></label>
                                        <span class="text-[11px] font-semibold tabular-nums" :class="(pForm.bpjs_number || '').length === 13 ? 'text-[#15803D]' : 'text-[#92400E]'" x-text="(pForm.bpjs_number || '').length + '/13'"></span>
                                    </div>
                                    <input name="bpjs_number" x-model="pForm.bpjs_number" required pattern="\d{13}" maxlength="13" inputmode="numeric" class="mt-1.5 h-11 w-full rounded-xl border border-[#D8C9BA] bg-[#FCFBF9] px-3.5 text-base font-medium tabular-nums text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                                </div>
                            </div>

                            <div>
                                <label class="block font-semibold text-[#2E1A0F]">Catatan Kesehatan / Alergi <span class="font-normal text-slate-500">(Opsional)</span></label>
                                <textarea name="health_notes" x-model="pForm.health_notes" rows="2" maxlength="600" placeholder="mis. Alergi makanan laut, asma ringan, dll." class="mt-1.5 w-full rounded-xl border border-[#D8C9BA] bg-[#FCFBF9] p-3 text-base font-medium text-[#2E1A0F] placeholder:text-slate-400 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm"></textarea>
                            </div>

                            <div>
                                <label class="block font-semibold text-[#2E1A0F]">Pas Foto Berseragam <span class="font-normal text-slate-500">(Opsional)</span></label>
                                <input type="file" name="photo" accept="image/*" onchange="window.lt4CompressFileInput?.(this)" class="mt-1.5 block w-full rounded-xl border border-[#D8C9BA] bg-[#FCFBF9] p-2 text-xs font-medium text-slate-700 file:mr-2 file:rounded-lg file:border-0 file:bg-[#4A2C1D] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                            </div>
                        </div>
                    </div>

                    <div class="flex shrink-0 flex-col-reverse gap-2 border-t border-[#E7DDD3] bg-white px-5 py-3.5 sm:flex-row sm:justify-end sm:px-6">
                        <button type="button" @click="participantModalOpen = false" class="h-9.5 w-full cursor-pointer rounded-xl border border-[#D8C9BA] bg-white px-4 text-xs font-semibold text-[#2E1A0F] transition hover:bg-[#FAF8F5] sm:w-auto">Batal</button>
                        <button type="submit" class="h-9.5 w-full cursor-pointer rounded-xl bg-[#4A2C1D] px-5 text-xs font-semibold text-white transition hover:bg-[#3B2114] sm:w-auto">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </template>

    {{-- MODAL PRATINJAU FILE QUICKLOOK + ZOOM + PUTAR (GAYA KWARDA / MACOS SHEET) --}}
    <template x-teleport="body">
        <div
            x-show="docModalOpen"
            x-cloak
            class="fixed inset-0 z-[70] flex items-center justify-center bg-[#24130A]/65 p-3 backdrop-blur-sm sm:p-6"
            @click.self="docModalOpen = false"
            @keydown.escape.stop="docModalOpen = false"
        >
            <template x-if="docPreview">
                <div role="dialog" aria-modal="true" style="height: calc(100dvh - 1.5rem);" class="flex max-h-[calc(100dvh-1.5rem)] min-h-0 w-full max-w-5xl flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-[#F7F4F0] shadow-2xl">
                    <div class="flex shrink-0 flex-wrap items-center justify-between gap-2 border-b border-[#E7DDD3] bg-white px-4 py-3 sm:px-5">
                        <div class="min-w-0">
                            <p class="truncate text-[11px] font-semibold uppercase tracking-wider text-[#7A523B]" x-text="(docPreview.owner_name || '') + (docPreview.owner_sub ? ' · ' + docPreview.owner_sub : (docPreview.size_label ? ' · ' + docPreview.size_label : ''))"></p>
                            <h3 class="truncate font-display text-sm font-bold tracking-tight text-[#3B2114] sm:text-base" x-text="docPreview.doc_label"></h3>
                        </div>
                        <div class="flex flex-wrap items-center gap-1.5">
                            <template x-if="docPreview.is_image">
                                <div class="inline-flex items-center gap-0.5 rounded-xl border border-[#E7DDD3] bg-[#FAF8F5] p-0.5 text-[11px] font-semibold text-[#4A2C1D]">
                                    <button type="button" @click="previewZoom = Math.max(60, previewZoom - 20)" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg hover:bg-white" aria-label="Perkecil">-</button>
                                    <span class="min-w-[3.2rem] text-center tabular-nums" x-text="previewZoom + '%'"></span>
                                    <button type="button" @click="previewZoom = Math.min(250, previewZoom + 20)" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg hover:bg-white" aria-label="Perbesar">+</button>
                                    <button type="button" @click="previewRotation = (previewRotation + 90) % 360" class="flex h-7 cursor-pointer items-center gap-1 rounded-lg px-2 hover:bg-white" aria-label="Putar 90 derajat" title="Putar 90°">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8"></path><path d="M21 3v5h-5"></path></svg>
                                        <span class="hidden sm:inline">Putar</span>
                                    </button>
                                    <button type="button" @click="previewZoom = 100; previewRotation = 0" class="cursor-pointer rounded-lg px-2 py-1 text-[10px] hover:bg-white">Reset</button>
                                </div>
                            </template>
                            <a :href="docPreview.view_url" target="_blank" rel="noopener" class="inline-flex h-8.5 items-center rounded-xl border border-[#D8C9BA] bg-white px-3 text-[11px] font-semibold text-[#4A2C1D] transition hover:bg-[#FAF8F5]">
                                Buka Tab Baru
                            </a>
                            <a x-show="docPreview.download_url" :href="docPreview.download_url" class="inline-flex h-8.5 items-center rounded-xl bg-[#4A2C1D] px-3 text-[11px] font-semibold text-white transition hover:bg-[#3B2114]">
                                Unduh
                            </a>
                            <button type="button" @click="docModalOpen = false" aria-label="Tutup modal pratinjau dokumen" class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#EDE7E0] text-[#4A2C1D] transition hover:bg-[#E2D6CA]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
                            </button>
                        </div>
                    </div>
                    <div class="flex min-h-0 flex-1 items-center justify-center overflow-auto overscroll-contain bg-[#F4F0EB] p-2 sm:p-3">
                        <template x-if="docPreview.is_image">
                            <img
                                :src="docPreview.view_url"
                                :alt="docPreview.doc_label"
                                :style="'width: ' + previewZoom + '%; max-width: ' + (previewZoom <= 100 && previewRotation % 180 === 0 ? '100%' : 'none') + '; transform: rotate(' + previewRotation + 'deg);'"
                                class="rounded-xl border border-[#E7DDD3] bg-white object-contain shadow-md transition-transform duration-150"
                            >
                        </template>
                        <template x-if="!docPreview.is_image">
                            <iframe :src="docPreview.view_url" style="min-height: 100%;" class="h-full w-full rounded-xl border border-[#E7DDD3] bg-white shadow-xs" title="Pratinjau Dokumen PDF"></iframe>
                        </template>
                    </div>
                    <div class="flex shrink-0 flex-wrap items-center justify-between gap-2 border-t border-[#E7DDD3] bg-white px-4 py-3 text-xs sm:px-5">
                        <p class="text-[11px] font-medium text-slate-600" x-text="docPreview.size_label ? 'Ukuran: ' + docPreview.size_label : ''"></p>
                        <button type="button" @click="docModalOpen = false" class="inline-flex h-9 cursor-pointer items-center rounded-xl bg-[#4A2C1D] px-5 font-semibold text-white transition hover:bg-[#3B2114]">Tutup</button>
                    </div>
                </div>
            </template>
        </div>
    </template>

    {{-- MODAL GANTI DENGAN CADANGAN (GAYA KWARDA / MACOS SHEET) --}}
    <template x-teleport="body">
        <div
            x-show="promoteModalOpen"
            x-cloak
            class="fixed inset-0 z-[55] flex items-center justify-center bg-[#24130A]/55 p-3 backdrop-blur-sm sm:p-6"
            @click.self="promoteModalOpen = false"
            @keydown.escape.window="promoteModalOpen = false"
        >
            <div role="dialog" aria-modal="true" class="flex max-h-[calc(100dvh-2rem)] w-full max-w-md flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-[#F7F4F0] shadow-2xl">
                <div class="flex shrink-0 items-center justify-between gap-3 border-b border-[#E7DDD3] bg-white px-5 py-3.5 sm:px-6">
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7A523B]">Promosi Cadangan</p>
                        <h3 class="truncate font-display text-lg font-bold tracking-tight text-[#3B2114]" x-text="promoteTargetName"></h3>
                    </div>
                    <button type="button" @click="promoteModalOpen = false" aria-label="Tutup modal promosi cadangan" class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#EDE7E0] text-[#4A2C1D] transition hover:bg-[#E2D6CA]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
                    </button>
                </div>
                <form method="POST" action="{{ route('kwarcab.regu.promosi', $team) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Naikkan Peserta Cadangan?', text: 'Peserta cadangan terpilih akan menempati slot inti ini.' })" class="flex flex-col">
                    @csrf
                    <input type="hidden" name="target_participant_id" :value="promoteTargetId">
                    <div class="p-4 sm:p-5">
                        <div class="rounded-[22px] border border-[#E7DDD3] bg-white p-4 text-xs shadow-xs sm:p-5">
                            <label class="block font-semibold text-[#2E1A0F]">Pilih Peserta Cadangan</label>
                            <select name="reserve_participant_id" required class="mt-1.5 h-11 w-full rounded-xl border border-[#D8C9BA] bg-[#FCFBF9] px-3 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                @foreach ($teamData['reserves_available'] as $resRow)
                                    <option value="{{ $resRow['model']->id }}">{{ $resRow['model']->full_name }} ({{ $resRow['model']->slot_label }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="flex shrink-0 flex-col-reverse gap-2 border-t border-[#E7DDD3] bg-white px-5 py-3.5 sm:flex-row sm:justify-end sm:px-6">
                        <button type="button" @click="promoteModalOpen = false" class="h-9 w-full cursor-pointer rounded-xl border border-[#D8C9BA] bg-white px-4 text-xs font-semibold text-[#2E1A0F] transition hover:bg-[#FAF8F5] sm:w-auto">Batal</button>
                        <button type="submit" class="h-9 w-full cursor-pointer rounded-xl bg-[#4A2C1D] px-5 text-xs font-semibold text-white transition hover:bg-[#3B2114] sm:w-auto">Promosikan</button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>
@endsection

@push('scripts')
<script>
    function kwarcabReguPage(initialExpandedId) {
        const isEditable = @json($editable);
        const schoolReady = @json($schoolReady);
        const hasMissingSlots = @json(count($missingSlots) > 0);
        const participantIds = @json($participantIds);
        return {
            expandedId: initialExpandedId,
            participantIds,
            previewZoom: 100,
            previewRotation: 0,
            documentsModalOpen: @json((bool) ($openSchoolModal ?? false)),
            submitModalOpen: @json((bool) session('registration_missing')),
            teamModalOpen: false,
            teamForm: @json($teamModalPayload),
            participantModalOpen: false,
            participantEditMode: false,
            pForm: {
                id: null,
                slot_number: {{ $missingSlots[0] ?? 1 }},
                full_name: '',
                birth_date: '2013-06-15',
                birth_place: '',
                nisn: '',
                bpjs_number: '',
                health_notes: '',
            },
            docModalOpen: false,
            docPreview: null,
            promoteModalOpen: false,
            promoteTargetId: null,
            promoteTargetName: '',

            get modalAgeFeedback() {
                if (!this.pForm.birth_date) return { ok: false, text: 'Isi tanggal lahir' };
                const parts = this.pForm.birth_date.split('-').map(Number);
                if (parts.length !== 3) return { ok: false, text: 'Format tidak valid' };
                const [by, bm, bd] = parts;
                let age = {{ $cutoffYear }} - by;
                if ({{ $cutoffMonth }} < bm || ({{ $cutoffMonth }} === bm && {{ $cutoffDay }} < bd)) age--;
                const ok = age >= {{ $minAge }} && age <= {{ $maxAge }};
                return { ok, text: age + ' thn (' + (ok ? 'Sesuai' : 'Di luar {{ $minAge }}–{{ $maxAge }} thn') + ')' };
            },

            handleDaftarSiswa() {
                if (!isEditable) {
                    window.Lt4Toast?.fire({ icon: 'info', title: 'Pendaftaran Regu {{ $genderLabel }} sudah disubmit dan dikunci.' });
                    return;
                }
                if (!schoolReady) {
                    if (window.Lt4Swal) {
                        window.Lt4Swal.fire({
                            icon: 'warning',
                            title: 'Isi Data Sekolah Terlebih Dahulu',
                            text: 'Silakan lengkapi Asal Sekolah dan Nomor Gugusdepan sebelum mendaftarkan {{ $studentLabelLower }}.',
                            showCancelButton: true,
                            confirmButtonText: 'Isi Data Sekolah',
                            cancelButtonText: 'Nanti',
                            reverseButtons: true,
                        }).then((res) => {
                            if (res.isConfirmed) this.teamModalOpen = true;
                        });
                    } else {
                        this.teamModalOpen = true;
                    }
                    return;
                }
                if (!hasMissingSlots) {
                    window.Lt4Toast?.fire({ icon: 'info', title: 'Seluruh 8 slot regu (6 Inti + 2 Cadangan) sudah terisi.' });
                    return;
                }
                this.openAddParticipant();
            },

            openParticipant(id) {
                this.expandedId = id;
            },

            closeParticipant() {
                this.expandedId = null;
            },

            canNavigateParticipant(dir) {
                const idx = this.participantIds.indexOf(Number(this.expandedId));
                if (idx === -1) return false;
                const next = idx + dir;
                return next >= 0 && next < this.participantIds.length;
            },

            navigateParticipant(dir) {
                const idx = this.participantIds.indexOf(Number(this.expandedId));
                if (idx === -1) return;
                const next = idx + dir;
                if (next >= 0 && next < this.participantIds.length) {
                    this.expandedId = this.participantIds[next];
                }
            },

            toggleParticipant(id) {
                this.expandedId = this.expandedId === id ? null : id;
            },

            openAddParticipant() {
                this.participantEditMode = false;
                this.pForm = {
                    id: null,
                    slot_number: {{ $missingSlots[0] ?? 1 }},
                    full_name: '',
                    birth_date: '2013-06-15',
                    birth_place: '',
                    nisn: '',
                    bpjs_number: '',
                    health_notes: '',
                };
                this.participantModalOpen = true;
            },

            openEditParticipant(payload) {
                this.participantEditMode = true;
                this.pForm = { ...payload };
                this.participantModalOpen = true;
            },

            openDocModal(payload) {
                this.previewZoom = 100;
                this.previewRotation = 0;
                this.docPreview = payload;
                this.docModalOpen = true;
            },

            openPromoteModal(targetId, targetName) {
                this.promoteTargetId = targetId;
                this.promoteTargetName = targetName;
                this.promoteModalOpen = true;
            }
        };
    }
</script>
@endpush
