@extends('layouts.dashboard')

@section('title', 'Regu ' . $genderLabel . ' · ' . $kwarcabTitle)
@section('page-heading', 'Regu ' . $genderLabel . ' ' . $kwarcabTitle)

@section('content')
@php
    $team = $teamData['model'];
    $editable = $teamData['editable'];
    $isDraftRegu = $team->registration_status === 'draft';
    $rSum = $teamData['regu_docs_summary'];
    $schoolReady = filled($team->school_name) && filled($team->name);
    $isPutri = $gender === 'putri';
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
        'emergency_contact_name' => $team->emergency_contact_name ?? '',
        'emergency_contact_phone' => $team->emergency_contact_phone ?? '',
        'health_notes' => $team->health_notes ?? '',
    ];

    $registrationSteps = $teamData['readiness']['steps'];
    $completedSteps = collect($registrationSteps)->where('complete', true)->count();
@endphp

<div x-data="kwarcabReguPage({{ $openParticipantId ?: 'null' }})" class="space-y-5 font-[Figtree]">

    {{-- HERO SEDERHANA GAYA DEWAN JURI (TANPA LABEL DI ATAS JUDUL, 3 TOMBOL UTAMA) --}}
    <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_20px_48px_-26px_rgba(36,19,10,0.45)] sm:rounded-[24px]">
        <div class="h-1 w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

        <div class="px-4 py-5 sm:px-7 sm:py-6">
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                <div class="min-w-0">
                    <h2 class="font-[Nunito] text-xl font-black leading-tight tracking-tight text-white sm:text-[1.95rem]">
                        Regu {{ $genderLabel }} Kuartir Cabang {{ $cleanName }}
                    </h2>
                    <div class="mt-2.5 flex flex-col gap-1 text-sm text-amber-100/95 sm:flex-row sm:flex-wrap sm:gap-x-5 sm:gap-y-1">
                        <p>
                            <span class="font-bold text-[#FCD34D]">Sekolah:</span>
                            <span class="font-semibold text-white">{{ $team->school_name ?: 'Belum diisi' }}</span>
                        </p>
                        <p>
                            <span class="font-bold text-[#FCD34D]">Regu:</span>
                            <span class="font-semibold text-white">{{ $team->name ?: 'Belum diisi' }}</span>
                        </p>
                        <p>
                            <span class="font-bold text-[#FCD34D]">Status:</span>
                            <span class="font-semibold text-white">{{ $teamData['status_ui']['label'] }}</span>
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-2 sm:flex sm:flex-wrap sm:items-center">
                    @if ($editable)
                        <button
                            type="button"
                            @click="handleDaftarSiswa()"
                            class="inline-flex h-10 cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-white/25 bg-[#2B170D]/80 px-4 text-xs font-bold text-amber-50 transition hover:bg-white/15"
                        >
                            <i data-lucide="user-plus" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                            <span>Daftar Siswa</span>
                        </button>
                    @endif
                    <a
                        href="{{ route('cetak.bukti', $team) }}"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex h-10 items-center justify-center gap-1.5 rounded-xl border border-white/25 bg-[#2B170D]/80 px-4 text-xs font-bold text-amber-50 transition hover:bg-white/15"
                    >
                        <i data-lucide="file-text" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                        <span>Cetak Bukti</span>
                    </a>
                    @if ($editable)
                        <button
                            type="button"
                            @click="submitModalOpen = true"
                            class="inline-flex h-10 cursor-pointer items-center justify-center gap-1.5 rounded-xl bg-[#F59E0B] px-4 text-xs font-bold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]"
                        >
                            <i data-lucide="check-circle-2" class="h-3.5 w-3.5"></i>
                            <span>Submit Pendaftaran</span>
                        </button>
                    @endif
                    @if (in_array($team->registration_status, ['tahap_1_sah', 'tahap_2_sah'], true))
                        <a href="{{ route('cetak.idcard', $team) }}" target="_blank" rel="noopener" class="inline-flex h-10 items-center justify-center rounded-xl bg-[#F59E0B] px-4 text-xs font-bold text-[#24130A] hover:bg-[#FCD34D]">Cetak ID Card</a>
                        <a href="{{ route('cetak.piagam', $team) }}" target="_blank" rel="noopener" class="inline-flex h-10 items-center justify-center rounded-xl border border-white/25 bg-[#2B170D]/80 px-4 text-xs font-bold text-white hover:bg-white/15">Piagam</a>
                    @endif
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-1 border-t border-white/15 pt-3 text-xs font-semibold text-amber-100/85">
                <span>Nomor Urut: <strong class="text-white">{{ $team->order_number ? '#' . str_pad((string) $team->order_number, 2, '0', STR_PAD_LEFT) : '—' }}</strong></span>
                <span>Kapling Tenda: <strong class="text-white">{{ $team->camp_plot ?: '—' }}</strong></span>
                <span>SIM-P / SIM-T: <strong class="text-white">{{ $team->simp_number ?: '—' }} / {{ $team->simt_number ?: '—' }}</strong></span>
                @if (! $team->order_number)
                    <span class="text-amber-200/80">(Muncul setelah verifikasi dokumen)</span>
                @endif
            </div>
        </div>
    </section>

    {{-- SECTION 2: IDENTITAS SEKOLAH & DOKUMEN PENDUKUNG SEKOLAH --}}
    <section class="overflow-hidden rounded-[22px] border {{ $schoolReady ? 'border-black/[0.08]' : 'border-amber-400' }} bg-white shadow-xs sm:rounded-[24px]">
        <div class="h-1 w-full {{ $isPutri ? 'bg-[#B51F20]' : 'bg-[#D97706]' }}"></div>
        <div class="flex flex-col justify-between gap-4 p-4 sm:flex-row sm:items-center sm:px-6 sm:py-4">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h3 class="text-sm font-extrabold {{ $isPutri ? 'text-[#7F1D1D]' : 'text-[#4A2C1D]' }} sm:text-base">
                        Asal Sekolah &amp; Dokumen Regu {{ $genderLabel }}
                    </h3>
                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $schoolReady ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-300' : 'bg-amber-100 text-[#92400E] ring-1 ring-amber-300' }}">
                        {{ $schoolReady ? 'Tersimpan' : 'Wajib Diisi Dulu' }}
                    </span>
                </div>
                <p class="mt-1 text-xs font-medium text-slate-600">
                    Sekolah: <strong class="text-slate-900">{{ $team->school_name ?: 'Belum diisi' }}</strong>
                    · Gudep: <strong class="text-slate-900">{{ $team->school_gudep_number ?: 'Belum diisi' }}</strong>
                    · Nama Regu: <strong class="text-slate-900">{{ $team->name ?: 'Belum diisi' }}</strong>
                </p>
            </div>

            <div class="grid grid-cols-2 gap-2 sm:flex sm:shrink-0 sm:items-center">
                <button
                    type="button"
                    @click="teamModalOpen = true"
                    class="inline-flex h-10 cursor-pointer items-center justify-center gap-1.5 rounded-xl {{ $isPutri ? 'bg-[#B51F20] hover:bg-[#8F1718]' : 'bg-[#4A2C1D] hover:bg-[#3B2114]' }} px-4 text-xs font-bold text-white transition"
                >
                    <span>{{ $schoolReady ? 'Ubah Data Sekolah' : 'Isi Data Sekolah' }}</span>
                </button>
                <button
                    type="button"
                    @click="documentsModalOpen = true"
                    class="inline-flex h-10 cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-slate-300 bg-white px-4 text-xs font-bold text-slate-800 transition hover:bg-[#FAF8F5]"
                >
                    <span>Dokumen Sekolah ({{ $rSum['uploaded'] }}/{{ $rSum['total'] }})</span>
                </button>
            </div>
        </div>
    </section>

    {{-- SECTION 3: DAFTAR PESERTA REGU (6 INTI + 2 CADANGAN = 8 ORANG, TANPA TOMBOL TAMBAH DI HEADER TABEL) --}}
    <section id="data-siswa" class="scroll-mt-5 overflow-hidden rounded-[22px] border border-black/[0.08] bg-white shadow-xs sm:rounded-[24px]">
        <div class="h-1 w-full {{ $isPutri ? 'bg-[#B51F20]' : 'bg-[#D97706]' }}"></div>

        <div class="flex flex-wrap items-center justify-between gap-2 border-b {{ $isPutri ? 'border-[#F3D8D8] bg-[#FDF5F5]' : 'border-[#E7DDD1] bg-[#FAF6F0]' }} px-4 py-4 sm:px-6">
            <div>
                <h3 class="text-base font-extrabold {{ $isPutri ? 'text-[#7F1D1D]' : 'text-[#4A2C1D]' }} sm:text-lg">
                    Daftar Peserta Regu {{ $genderLabel }} ({{ $teamData['participants_count'] }}/{{ $maxParticipants }} Org)
                </h3>
                <p class="mt-0.5 text-xs font-medium text-slate-600">
                    Kuota regu: 6 Inti (PINRU + 5 Inti) dan 2 Cadangan. Klik <strong>Daftar Siswa</strong> di atas untuk menambah peserta.
                </p>
            </div>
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
                    ];
                @endphp
                <div class="space-y-3 p-4 {{ $hasIssue ? 'bg-red-50/30' : 'bg-white' }}">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex min-w-0 items-center gap-3">
                            <img src="{{ $row['photo_url'] }}" alt="{{ $p->full_name }}" class="h-12 w-12 shrink-0 rounded-xl border border-black/10 bg-[#FAF8F5] object-cover">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-extrabold text-slate-900">{{ $p->full_name }}</p>
                                <p class="mt-0.5 text-[11px] font-medium text-slate-600">{{ $slotRoleLabel }} · {{ $row['uploaded_docs'] }}/{{ $row['total_docs'] }} berkas</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $p->is_pinru ? 'bg-[#F59E0B] text-[#24130A]' : ($p->slot_type === 'cadangan' ? 'bg-slate-200 text-slate-700' : 'bg-[#FAF6F0] text-[#4A2C1D] ring-1 ring-[#E7DDD1]') }}">
                            {{ $slotRoleLabel }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-[11px]">
                        <div class="rounded-xl border border-black/[0.06] bg-[#FAF8F5] px-3 py-2">
                            <p class="font-bold text-slate-500">Validasi Berkas</p>
                            <p class="mt-0.5 font-extrabold {{ $isDraftRegu ? 'text-slate-700' : ($isAllValid ? 'text-[#15803D]' : ($hasIssue ? 'text-[#B51F20]' : 'text-[#92400E]')) }}">
                                {{ $isDraftRegu ? 'Menunggu Submit' : ($isAllValid ? '✓ Valid' : ($hasIssue ? '✗ Ganti Cadangan' : 'Menunggu Cek')) }}
                            </p>
                        </div>
                        <div class="rounded-xl border border-black/[0.06] bg-[#FAF8F5] px-3 py-2">
                            <p class="font-bold text-slate-500">Validasi Lapangan</p>
                            <p class="mt-0.5 font-extrabold {{ $isDraftRegu ? 'text-slate-700' : ($isStage2Valid ? 'text-[#15803D]' : ($isStage2Bad ? 'text-[#B51F20]' : 'text-slate-700')) }}">
                                {{ $isDraftRegu ? 'Menunggu Submit' : ($isStage2Valid ? '✓ Valid' : ($isStage2Bad ? '✗ Tidak Sesuai' : 'Menunggu Hari-H')) }}
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <button
                            type="button"
                            @click="toggleParticipant({{ $p->id }})"
                            class="inline-flex h-10 flex-1 cursor-pointer items-center justify-center gap-1.5 rounded-xl {{ $isPutri ? 'bg-[#B51F20] hover:bg-[#8F1718]' : 'bg-[#4A2C1D] hover:bg-[#3B2114]' }} px-4 text-xs font-bold text-white transition"
                        >
                            <span>{{ $isDraftRegu ? 'Unggah Berkas' : 'Detail Berkas' }}</span>
                            <i data-lucide="chevron-down" class="h-3.5 w-3.5 transition-transform" :class="expandedId === {{ $p->id }} ? 'rotate-180' : ''"></i>
                        </button>
                        @if ($editable)
                            <button type="button" @click="openEditParticipant({{ Js::from($editPayload) }})" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl border border-slate-300 bg-white px-3.5 text-xs font-bold text-slate-800 hover:bg-slate-50">Edit</button>
                        @endif
                        @if ($canDeleteDraft)
                            <form method="POST" action="{{ route('kwarcab.peserta.destroy', $p) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Hapus Peserta?', text: 'Peserta {{ addslashes($p->full_name) }} akan dihapus dari slot.', confirmText: 'Ya, Hapus' })">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl border border-red-200 bg-red-50 px-3.5 text-xs font-bold text-[#B51F20]">Hapus</button>
                            </form>
                        @endif
                        @if ($canPromote)
                            <button type="button" @click="openPromoteModal({{ $p->id }}, @json($p->full_name))" class="inline-flex h-10 w-full cursor-pointer items-center justify-center rounded-xl bg-amber-100 px-3 text-xs font-bold text-[#92400E]">Ganti Cadangan</button>
                        @endif
                    </div>

                    {{-- Panel Unggah / Detail Berkas Mobile --}}
                    <div x-show="expandedId === {{ $p->id }}" x-cloak class="rounded-2xl border border-slate-200 bg-[#FAF8F5] p-3">
                        <form
                            x-data="{
                                selectedCount: 0,
                                refreshCount(el) {
                                    this.selectedCount = Array.from(el.querySelectorAll('input[type=file]')).filter(i => i.files && i.files.length > 0).length;
                                }
                            }"
                            @change="refreshCount($el)"
                            method="POST"
                            action="{{ route('kwarcab.peserta.berkas.batch', $p) }}"
                            enctype="multipart/form-data"
                            @submit.prevent="if (selectedCount === 0) { window.Lt4Toast?.fire({ icon: 'warning', title: 'Pilih minimal 1 berkas terlebih dahulu.' }); return; } lt4ConfirmSubmit($event, { title: 'Simpan ' + selectedCount + ' Berkas?', text: 'Berkas untuk {{ addslashes($p->full_name) }} akan diunggah.', confirmText: 'Ya, Simpan' })"
                            class="space-y-2.5"
                        >
                            @csrf
                            <p class="text-xs font-extrabold text-[#4A2C1D]">
                                Kelengkapan: {{ $row['uploaded_docs'] }}/{{ $row['total_docs'] }} Diunggah
                                @if (! $isDraftRegu)
                                    · {{ $row['valid_docs'] }}/{{ $row['total_docs'] }} Sah
                                @endif
                            </p>

                            <div class="rounded-xl border border-slate-200 bg-white p-3 text-xs">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold text-slate-900">Cek Usia &amp; Identitas (Sistem)</span>
                                    <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $row['age_valid'] && $row['identity_check']['valid'] ? 'bg-emerald-50 text-[#15803D]' : 'bg-red-50 text-[#B51F20]' }}">
                                        {{ $row['age_valid'] && $row['identity_check']['valid'] ? '✓ Valid' : '✗ Periksa' }}
                                    </span>
                                </div>
                                <p class="mt-0.5 text-[11px] text-slate-600">{{ $row['age_label'] }} · {{ $row['identity_check']['summary'] }}</p>
                            </div>

                            @foreach ($row['docs'] as $doc)
                                @php
                                    $dv = $doc['status'] === 'valid';
                                    $dr = $doc['status'] === 'tolak';
                                    $hasDocFile = ! empty($doc['file_path']);
                                    $canInputDoc = ! $dv && ($editable || $dr);
                                    $previewItem = [
                                        'doc_label' => $doc['doc_label'],
                                        'owner_name' => $p->full_name,
                                        'view_url' => $doc['view_url'],
                                        'download_url' => $doc['download_url'],
                                        'is_image' => $doc['file_info']['is_image'] ?? false,
                                        'size_label' => $doc['file_info']['size_label'] ?? '-',
                                    ];
                                @endphp
                                <div class="space-y-2 rounded-xl border {{ $dr ? 'border-red-300 bg-red-50/40' : 'border-slate-200 bg-white' }} p-3 text-xs">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-900">{{ $doc['doc_label'] }}</p>
                                            <p class="text-[11px] {{ $hasDocFile ? 'text-slate-600' : 'text-[#92400E]' }}">{{ $doc['file_info']['size_label'] ?? 'Belum diunggah' }}</p>
                                        </div>
                                        <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-bold {{ $dv ? 'bg-emerald-50 text-[#15803D]' : ($dr ? 'bg-red-50 text-[#B51F20]' : ($hasDocFile ? 'bg-amber-50 text-[#92400E]' : 'bg-slate-100 text-slate-700')) }}">
                                            {{ $dv ? '✓ Valid' : ($dr ? '✗ Perbaiki' : ($hasDocFile ? ($isDraftRegu ? 'Terunggah' : 'Proses') : 'Kosong')) }}
                                        </span>
                                    </div>
                                    @if ($doc['note'])
                                        <p class="text-[11px] font-semibold text-[#B51F20]">{{ $doc['note'] }}</p>
                                    @endif
                                    @if ($hasDocFile)
                                        <button type="button" @click="openDocModal({{ Js::from($previewItem) }})" class="inline-flex h-9 w-full cursor-pointer items-center justify-center rounded-lg border border-slate-300 bg-white text-[11px] font-bold text-slate-800">Lihat File</button>
                                    @endif
                                    @if ($canInputDoc)
                                        <input type="file" name="files[{{ $doc['id'] }}]" accept=".pdf,.jpg,.jpeg,.png,.webp" onchange="window.lt4CompressFileInput?.(this)" class="w-full rounded-lg border border-slate-300 bg-[#FAF8F5] p-1.5 text-[11px] text-slate-700 file:mr-2 file:rounded file:border-0 file:bg-[#4A2C1D] file:px-2.5 file:py-1 file:text-[11px] file:font-bold file:text-white">
                                    @endif
                                </div>
                            @endforeach

                            @if ($editable || $row['rejected_docs'] > 0)
                                <button type="submit" class="inline-flex h-10 w-full cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] text-xs font-bold text-white hover:bg-[#3B2114]">
                                    Simpan Berkas <span x-show="selectedCount > 0" class="ml-1" x-text="'(' + selectedCount + ' file)'"></span>
                                </button>
                            @endif
                        </form>
                    </div>
                </div>
            @empty
                <div class="px-5 py-10 text-center text-xs font-semibold text-slate-500">
                    Belum ada peserta terdaftar. Klik tombol <strong>Daftar Siswa</strong> di atas untuk mulai mengisi.
                </div>
            @endforelse
        </div>

        {{-- TAMPILAN TABLET / DESKTOP (TABEL BERSIH) --}}
        <div class="hidden overflow-x-auto md:block">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-black/[0.08] {{ $isPutri ? 'bg-[#FDF7F7] text-[#7F1D1D]' : 'bg-[#FAF8F5] text-[#4A2C1D]' }} text-xs font-bold uppercase tracking-wider">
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
                            ];
                        @endphp
                        <tr class="transition {{ $hasIssue ? 'bg-red-50/30' : 'bg-white hover:bg-[#FAF8F5]/70' }}">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $row['photo_url'] }}" alt="{{ $p->full_name }}" class="h-11 w-11 shrink-0 rounded-xl border border-black/10 bg-[#FAF8F5] object-cover">
                                    <div>
                                        <p class="text-sm font-bold text-slate-900">{{ $p->full_name }}</p>
                                        <p class="mt-0.5 text-[11px] text-slate-600">{{ $p->slot_label }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $p->is_pinru ? 'bg-[#F59E0B] text-[#24130A]' : ($p->slot_type === 'cadangan' ? 'bg-slate-200 text-slate-700' : 'bg-[#FAF6F0] text-[#4A2C1D] ring-1 ring-[#E7DDD1]') }}">
                                    {{ $slotRoleLabel }}
                                </span>
                            </td>

                            <td class="px-4 py-4">
                                <p class="font-bold tabular-nums text-slate-900">{{ $row['uploaded_docs'] }}/{{ $row['total_docs'] }} Diunggah</p>
                                @if (! $isDraftRegu)
                                    <p class="mt-0.5 text-[11px] tabular-nums {{ $isAllValid ? 'font-bold text-[#15803D]' : 'text-slate-600' }}">
                                        {{ $row['valid_docs'] }}/{{ $row['total_docs'] }} Berkas Sah
                                    </p>
                                @endif
                            </td>

                            <td class="px-4 py-4">
                                @if ($isDraftRegu)
                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-bold text-slate-700 ring-1 ring-slate-200">Menunggu Submit</span>
                                @else
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $isAllValid ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-300' : ($hasIssue ? 'bg-red-50 text-[#B51F20] ring-1 ring-red-300' : 'bg-amber-50 text-[#92400E] ring-1 ring-amber-300') }}">
                                        {{ $isAllValid ? '✓ Valid' : ($hasIssue ? '✗ Perlu Ganti Cadangan' : 'Menunggu Cek') }}
                                    </span>
                                    @if (count($row['stage1_verifiers']) > 0)
                                        <p class="mt-1 text-[11px] text-slate-500">{{ implode(', ', $row['stage1_verifiers']) }}</p>
                                    @endif
                                @endif
                            </td>

                            <td class="px-4 py-4">
                                @if ($isDraftRegu)
                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-bold text-slate-700 ring-1 ring-slate-200">Menunggu Submit</span>
                                @elseif ($isStage2Valid)
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-[#15803D] ring-1 ring-emerald-300">✓ Valid</span>
                                @elseif ($isStage2Bad)
                                    <span class="inline-flex rounded-full bg-red-50 px-2.5 py-0.5 text-[11px] font-bold text-[#B51F20] ring-1 ring-red-300">✗ Perlu Ganti Cadangan</span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-bold text-slate-700">Menunggu Hari-H</span>
                                @endif
                                @if (! $isDraftRegu && count($row['stage2_verifiers']) > 0)
                                    <p class="mt-1 text-[11px] text-slate-500">{{ implode(', ', $row['stage2_verifiers']) }}</p>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    @if ($canPromote)
                                        <button type="button" @click="openPromoteModal({{ $p->id }}, @json($p->full_name))" class="inline-flex h-9 cursor-pointer items-center rounded-xl bg-amber-100 px-3 text-xs font-bold text-[#92400E] hover:bg-amber-200">
                                            Ganti Cadangan
                                        </button>
                                    @endif

                                    @if ($editable)
                                        <button type="button" @click="openEditParticipant({{ Js::from($editPayload) }})" class="inline-flex h-9 cursor-pointer items-center rounded-xl border border-slate-300 bg-white px-3 text-xs font-bold text-slate-800 hover:bg-slate-50">
                                            Edit
                                        </button>
                                    @endif

                                    @if ($canDeleteDraft)
                                        <form method="POST" action="{{ route('kwarcab.peserta.destroy', $p) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Hapus Peserta?', text: 'Peserta {{ addslashes($p->full_name) }} akan dihapus dari slot.', confirmText: 'Ya, Hapus' })">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex h-9 cursor-pointer items-center rounded-xl border border-red-200 bg-red-50 px-3 text-xs font-bold text-[#B51F20] hover:bg-[#B51F20] hover:text-white">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif

                                    <button
                                        type="button"
                                        @click="toggleParticipant({{ $p->id }})"
                                        class="inline-flex h-9 cursor-pointer items-center gap-1 rounded-xl px-3.5 text-xs font-bold transition"
                                        :class="expandedId === {{ $p->id }} ? 'bg-[#24130A] text-[#FCD34D]' : '{{ $isPutri ? 'bg-[#B51F20] text-white hover:bg-[#8F1718]' : 'bg-[#4A2C1D] text-white hover:bg-[#3B2114]' }}'"
                                    >
                                        <span>{{ $isDraftRegu ? 'Unggah Berkas' : 'Detail Berkas' }}</span>
                                        <i data-lucide="chevron-down" class="h-3.5 w-3.5 transition-transform" :class="expandedId === {{ $p->id }} ? 'rotate-180' : ''"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        {{-- SEMI-TABEL DETAIL / UNGGAH BERKAS PER SISWA --}}
                        <tr x-show="expandedId === {{ $p->id }}" x-cloak class="bg-[#FAF8F5]">
                            <td colspan="6" class="px-6 py-5">
                                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-[#FAF6F0] px-5 py-3 text-xs">
                                        <p class="font-bold text-[#4A2C1D]">
                                            {{ $p->full_name }} · Tgl Lahir: {{ $p->birth_date?->translatedFormat('d M Y') ?: '-' }} · NISN: {{ $p->nisn ?: '-' }} · BPJS: {{ $p->bpjs_number ?: '-' }}
                                        </p>
                                        <span class="font-bold {{ $isAllValid ? 'text-[#15803D]' : 'text-[#4A2C1D]' }}">
                                            Kelengkapan: {{ $row['uploaded_docs'] }}/{{ $row['total_docs'] }} Diunggah
                                            @if (! $isDraftRegu)
                                                · {{ $row['valid_docs'] }}/{{ $row['total_docs'] }} Sah
                                            @endif
                                        </span>
                                    </div>

                                    <form
                                        x-data="{
                                            selectedCount: 0,
                                            refreshCount(el) {
                                                this.selectedCount = Array.from(el.querySelectorAll('input[type=file]')).filter(i => i.files && i.files.length > 0).length;
                                            }
                                        }"
                                        @change="refreshCount($el)"
                                        method="POST"
                                        action="{{ route('kwarcab.peserta.berkas.batch', $p) }}"
                                        enctype="multipart/form-data"
                                        @submit.prevent="if (selectedCount === 0) { window.Lt4Toast?.fire({ icon: 'warning', title: 'Pilih minimal 1 berkas terlebih dahulu.' }); return; } lt4ConfirmSubmit($event, { title: 'Simpan ' + selectedCount + ' Berkas?', text: 'Berkas untuk {{ addslashes($p->full_name) }} akan diunggah.', confirmText: 'Ya, Simpan' })"
                                    >
                                        @csrf
                                        <div class="overflow-x-auto">
                                            <table class="w-full text-left text-xs">
                                                <thead class="border-b border-slate-200 bg-white text-[11px] font-bold uppercase tracking-wider text-[#4A2C1D]">
                                                    <tr>
                                                        <th class="px-5 py-2.5">Dokumen</th>
                                                        <th class="px-4 py-2.5">Validasi Berkas</th>
                                                        <th class="px-4 py-2.5">Pemeriksa</th>
                                                        <th class="px-4 py-2.5">Lapangan Hari-H</th>
                                                        <th class="px-5 py-2.5 text-right">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="divide-y divide-slate-200/80">
                                                    <tr class="bg-white">
                                                        <td class="px-5 py-3">
                                                            <p class="font-bold text-slate-900">Verifikasi Usia &amp; Identitas (Sistem)</p>
                                                            <p class="mt-0.5 text-[11px] text-slate-600">{{ $row['age_label'] }} · {{ $row['identity_check']['summary'] }}</p>
                                                        </td>
                                                        <td class="px-4 py-3">
                                                            @if ($row['age_valid'] && $row['identity_check']['valid'])
                                                                <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-[#15803D] ring-1 ring-emerald-300">✓ Valid</span>
                                                            @else
                                                                <span class="inline-flex rounded-full bg-red-50 px-2.5 py-0.5 text-[11px] font-bold text-[#B51F20] ring-1 ring-red-300">✗ Perlu Ganti Cadangan</span>
                                                            @endif
                                                        </td>
                                                        <td class="px-4 py-3 text-[11px] text-slate-600">Sistem</td>
                                                        <td class="px-4 py-3 text-[11px] text-slate-400">—</td>
                                                        <td class="px-5 py-3 text-right text-[11px] text-slate-400">—</td>
                                                    </tr>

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
                                                                'view_url' => $doc['view_url'],
                                                                'download_url' => $doc['download_url'],
                                                                'is_image' => $doc['file_info']['is_image'] ?? false,
                                                                'size_label' => $doc['file_info']['size_label'] ?? '-',
                                                                'status' => $doc['status'],
                                                            ];
                                                        @endphp
                                                        <tr class="{{ $dr || $s2r ? 'bg-red-50/40' : 'bg-white hover:bg-[#FAF8F5]/60' }}">
                                                            <td class="px-5 py-3">
                                                                <p class="font-bold text-slate-900">{{ $doc['doc_label'] }}</p>
                                                                <p class="mt-0.5 text-[11px] {{ $hasDocFile ? 'text-slate-600' : 'text-[#92400E]' }}">
                                                                    {{ $doc['file_info']['size_label'] ?? 'Belum diunggah' }}
                                                                </p>
                                                                @if ($doc['note'])
                                                                    <p class="mt-1 text-[11px] font-semibold text-[#B51F20]">{{ $doc['note'] }}</p>
                                                                @endif
                                                            </td>
                                                            <td class="px-4 py-3">
                                                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $dv ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-300' : ($dr ? 'bg-red-50 text-[#B51F20] ring-1 ring-red-300' : ($hasDocFile ? 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200' : 'bg-slate-100 text-slate-700')) }}">
                                                                    {{ $dv ? '✓ Valid' : ($dr ? '✗ Perlu Perbaikan' : ($hasDocFile ? ($isDraftRegu ? 'Terunggah' : 'Proses') : 'Kosong')) }}
                                                                </span>
                                                            </td>
                                                            <td class="px-4 py-3 text-[11px] text-slate-600">
                                                                @if ($doc['verifier_name'])
                                                                    <p class="font-semibold text-slate-900">{{ $doc['verifier_name'] }}</p>
                                                                    @if (! empty($doc['verified_at_label']))
                                                                        <p class="text-[10px] text-slate-500">{{ $doc['verified_at_label'] }}</p>
                                                                    @endif
                                                                @else
                                                                    <span class="text-slate-400">—</span>
                                                                @endif
                                                            </td>
                                                            <td class="px-4 py-3 text-[11px]">
                                                                @if ($isDraftRegu)
                                                                    <span class="text-slate-500">Menunggu Submit</span>
                                                                @elseif ($s2v)
                                                                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 font-bold text-[#15803D] ring-1 ring-emerald-300">✓ Valid</span>
                                                                    @if ($doc['stage2_verifier_name'])
                                                                        <p class="mt-0.5 text-[10px] text-slate-500">{{ $doc['stage2_verifier_name'] }}</p>
                                                                    @endif
                                                                @elseif ($s2r)
                                                                    <span class="inline-flex rounded-full bg-red-50 px-2.5 py-0.5 font-bold text-[#B51F20] ring-1 ring-red-300">✗ Perlu Perbaikan</span>
                                                                    @if ($doc['stage2_verifier_name'])
                                                                        <p class="mt-0.5 text-[10px] text-slate-500">{{ $doc['stage2_verifier_name'] }}</p>
                                                                    @endif
                                                                @else
                                                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 font-bold text-slate-700">Proses</span>
                                                                @endif
                                                            </td>
                                                            <td class="px-5 py-3 text-right">
                                                                <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                                                    @if ($hasDocFile)
                                                                        <button type="button" @click="openDocModal({{ Js::from($previewItem) }})" class="inline-flex h-8 cursor-pointer items-center rounded-lg border border-slate-300 bg-white px-3 text-[11px] font-bold text-slate-800 hover:bg-[#4A2C1D] hover:text-white">
                                                                            Lihat
                                                                        </button>
                                                                    @endif
                                                                    @if ($canInputDoc)
                                                                        <input
                                                                            type="file"
                                                                            name="files[{{ $doc['id'] }}]"
                                                                            accept=".pdf,.jpg,.jpeg,.png,.webp"
                                                                            onchange="window.lt4CompressFileInput?.(this)"
                                                                            class="w-44 rounded-lg border border-slate-300 bg-[#FAF8F5] p-1 text-[10px] font-semibold text-slate-700 file:mr-1.5 file:rounded file:border-0 file:bg-[#4A2C1D] file:px-2 file:py-0.5 file:text-[10px] file:font-bold file:text-white"
                                                                        >
                                                                    @endif
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>

                                        @if ($editable || $row['rejected_docs'] > 0)
                                            <div class="flex items-center justify-between gap-3 border-t border-slate-200 bg-[#FAF6F0] px-5 py-3">
                                                <span class="text-[11px] font-medium text-slate-600">Pilih berkas lalu klik Simpan Berkas.</span>
                                                <button type="submit" class="inline-flex h-9 cursor-pointer items-center rounded-xl bg-[#4A2C1D] px-5 text-xs font-bold text-white hover:bg-[#3B2114]">
                                                    Simpan Berkas <span x-show="selectedCount > 0" class="ml-1" x-text="'(' + selectedCount + ' file)'"></span>
                                                </button>
                                            </div>
                                        @endif
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-xs font-semibold text-slate-500">
                                Belum ada peserta terdaftar. Klik tombol <strong>Daftar Siswa</strong> di atas untuk mulai mengisi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- MODAL DOKUMEN SEKOLAH / REGU --}}
    <div x-show="documentsModalOpen" x-cloak class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/60 p-0 backdrop-blur-xs sm:items-center sm:p-4" @keydown.escape.window="documentsModalOpen = false">
        <div @click.outside="documentsModalOpen = false" class="flex max-h-[92dvh] w-full max-w-3xl flex-col overflow-hidden rounded-t-[24px] bg-white shadow-2xl sm:rounded-[26px]">
            <div class="flex shrink-0 items-center justify-between gap-3 bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-5 py-4 text-white">
                <div>
                    <h3 class="text-base font-extrabold text-white">Dokumen Sekolah / Regu {{ $genderLabel }}</h3>
                    <p class="text-xs text-amber-100/85">{{ $team->school_name ?: $kwarcabTitle }} · {{ $rSum['uploaded'] }}/{{ $rSum['total'] }} diunggah</p>
                </div>
                <button type="button" @click="documentsModalOpen = false" class="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-xl bg-white/15 text-white hover:bg-white/25"><i data-lucide="x" class="h-5 w-5"></i></button>
            </div>
            <div class="flex-1 overflow-y-auto p-4 sm:p-6">
                <div class="overflow-x-auto rounded-2xl border border-slate-200">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-slate-200 bg-[#FAF6F0] text-[11px] font-bold uppercase tracking-wider text-[#4A2C1D]">
                            <tr>
                                <th class="px-5 py-3">Dokumen</th>
                                <th class="px-4 py-3">Validasi</th>
                                <th class="px-4 py-3">Pemeriksa</th>
                                <th class="px-4 py-3">Lapangan</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/80">
                            @foreach ($teamData['regu_docs'] as $doc)
                                @include('partials.kartu-berkas-kwarcab', ['doc' => $doc, 'ownerName' => $team->name ?: 'Regu '.$genderLabel, 'editable' => $editable, 'tabKey' => $gender])
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="flex shrink-0 justify-end border-t border-slate-200 bg-[#FAF8F5] px-5 py-3.5">
                <button type="button" @click="documentsModalOpen = false" class="h-10 cursor-pointer rounded-xl bg-[#4A2C1D] px-5 text-xs font-bold text-white">Tutup</button>
            </div>
        </div>
    </div>

    {{-- MODAL KONFIRMASI SUBMIT PENDAFTARAN --}}
    <div x-show="submitModalOpen" x-cloak class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/60 p-0 backdrop-blur-xs sm:items-center sm:p-4" @keydown.escape.window="submitModalOpen = false">
        <div @click.outside="submitModalOpen = false" class="flex max-h-[92dvh] w-full max-w-xl flex-col overflow-hidden rounded-t-[24px] bg-white shadow-2xl sm:rounded-[26px]">
            <div class="flex shrink-0 items-center justify-between gap-3 bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-5 py-4 text-white">
                <div>
                    <h3 class="text-base font-extrabold text-white">Submit Pendaftaran Regu {{ $genderLabel }}</h3>
                    <p class="text-xs text-amber-100/85">{{ $completedSteps }}/{{ count($registrationSteps) }} langkah lengkap</p>
                </div>
                <button type="button" @click="submitModalOpen = false" class="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-xl bg-white/15 text-white hover:bg-white/25"><i data-lucide="x" class="h-5 w-5"></i></button>
            </div>

            <div class="flex-1 space-y-2.5 overflow-y-auto p-4 sm:p-6">
                @foreach ($registrationSteps as $stepKey => $step)
                    <div class="flex items-start justify-between gap-3 rounded-2xl border px-4 py-3 text-xs {{ $step['complete'] ? 'border-emerald-200 bg-emerald-50/60' : 'border-amber-300 bg-amber-50/60' }}">
                        <div class="min-w-0 flex-1">
                            <p class="font-bold {{ $step['complete'] ? 'text-[#15803D]' : 'text-[#92400E]' }}">
                                {{ $step['complete'] ? '✓ ' : '• ' }}{{ $step['label'] }}
                            </p>
                            @if (! $step['complete'])
                                <p class="mt-0.5 text-[11px] font-medium text-slate-700">{{ $step['missing'][0] ?? 'Belum lengkap.' }}</p>
                                @if (count($step['missing']) > 1)
                                    <p class="mt-0.5 text-[10px] font-semibold text-slate-500">+{{ count($step['missing']) - 1 }} kekurangan lain</p>
                                @endif
                            @endif
                        </div>
                        @if (! $step['complete'] && ! empty($step['url']))
                            <a href="{{ $step['url'] }}" class="shrink-0 rounded-xl bg-white px-3 py-1.5 text-[11px] font-bold text-[#4A2C1D] ring-1 ring-black/10 hover:bg-[#4A2C1D] hover:text-white">Lengkapi</a>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="flex shrink-0 flex-col-reverse gap-2 border-t border-slate-200 bg-[#FAF8F5] px-5 py-3.5 sm:flex-row sm:justify-end">
                <button type="button" @click="submitModalOpen = false" class="h-10 w-full cursor-pointer rounded-xl border border-slate-300 bg-white px-5 text-xs font-bold text-slate-800 sm:w-auto">Tutup</button>
                @if ($teamData['readiness']['ready'])
                    <form method="POST" action="{{ route('kwarcab.regu.submit', $team) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Submit Pendaftaran?', text: 'Pendaftaran Regu {{ $genderLabel }} akan dikirim dan dikunci untuk diverifikasi Panitia Kwarda.', confirmText: 'Ya, Submit' })">
                        @csrf
                        <button type="submit" class="h-10 w-full cursor-pointer rounded-xl bg-[#15803D] px-6 text-xs font-bold text-white hover:bg-[#166534] sm:w-auto">
                            Ya, Submit Sekarang
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- MODAL EDIT SEKOLAH & NAMA REGU --}}
    <div x-show="teamModalOpen" x-cloak class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/60 p-0 backdrop-blur-xs sm:items-center sm:p-4" @keydown.escape.window="teamModalOpen = false">
        <div @click.outside="teamModalOpen = false" class="flex max-h-[92dvh] w-full max-w-md flex-col overflow-hidden rounded-t-[24px] bg-white shadow-2xl sm:rounded-[26px]">
            <div class="flex shrink-0 items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-5 py-4 text-white">
                <h3 class="text-base font-extrabold text-white">Data Sekolah &amp; Regu {{ $genderLabel }}</h3>
                <button type="button" @click="teamModalOpen = false" class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl bg-white/15 text-white hover:bg-white/25"><i data-lucide="x" class="h-5 w-5"></i></button>
            </div>
            <form method="POST" action="{{ route('kwarcab.regu.update', $team) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Data Sekolah?', text: 'Perubahan asal sekolah dan nama regu akan disimpan.' })" class="flex-1 space-y-3.5 overflow-y-auto p-5 text-xs">
                @csrf
                @method('PUT')
                <fieldset @disabled(! $editable) class="space-y-3.5">
                    <div>
                        <label class="block font-bold text-slate-800">Asal Sekolah (SMP/MTs) <span class="text-[#B51F20]">*</span></label>
                        <input name="school_name" x-model="teamForm.school_name" required class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-medium text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-800">Nomor Gugusdepan <span class="text-[#B51F20]">*</span></label>
                        <input name="school_gudep_number" x-model="teamForm.school_gudep_number" required maxlength="60" class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-medium text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                        <p class="mt-1 text-[11px] text-slate-500">Otomatis dipakai oleh seluruh siswa pada regu ini.</p>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-800">Nama Regu {{ $genderLabel }} <span class="text-[#B51F20]">*</span></label>
                        <input name="name" x-model="teamForm.name" required class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-medium text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                    </div>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label class="block font-bold text-slate-800">Kontak Darurat Regu</label>
                            <input name="emergency_contact_name" x-model="teamForm.emergency_contact_name" placeholder="Nama penanggung jawab" class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-medium text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-800">No. HP Darurat</label>
                            <input name="emergency_contact_phone" x-model="teamForm.emergency_contact_phone" placeholder="08xx-xxxx-xxxx" class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-medium text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-800">Catatan Kesehatan / Alergi (Opsional)</label>
                        <textarea name="health_notes" x-model="teamForm.health_notes" rows="2" placeholder="mis. Alergi makanan laut, asma ringan, dll." class="mt-1.5 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] p-3 text-base font-medium text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm"></textarea>
                    </div>
                </fieldset>
                <div class="flex flex-col-reverse gap-2 border-t border-slate-200 pt-3 sm:flex-row sm:justify-end">
                    <button type="button" @click="teamModalOpen = false" class="h-10 w-full cursor-pointer rounded-xl border border-slate-300 bg-white px-4 font-bold text-slate-800 sm:w-auto">Batal</button>
                    @if ($editable)
                        <button type="submit" class="h-10 w-full cursor-pointer rounded-xl bg-[#4A2C1D] px-5 font-bold text-white hover:bg-[#3B2114] sm:w-auto">Simpan</button>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL TAMBAH / EDIT PESERTA (RAMPING: TANPA KELAS, NO GUDEP, NO KTA, SKU) --}}
    <div x-show="participantModalOpen" x-cloak class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/60 p-0 backdrop-blur-xs sm:items-center sm:p-4" @keydown.escape.window="participantModalOpen = false">
        <div @click.outside="participantModalOpen = false" class="flex max-h-[92dvh] w-full max-w-lg flex-col overflow-hidden rounded-t-[24px] bg-white shadow-2xl sm:rounded-[26px]">
            <div class="flex shrink-0 items-center justify-between px-5 py-4 text-white {{ $isPutri ? 'bg-gradient-to-r from-[#7F1D1D] to-[#B51F20]' : 'bg-gradient-to-r from-[#3B2114] to-[#4A2C1D]' }}">
                <h3 class="text-base font-extrabold text-white" x-text="participantEditMode ? 'Edit Biodata Siswa' : 'Daftar Siswa Regu {{ $genderLabel }}'"></h3>
                <button type="button" @click="participantModalOpen = false" class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl bg-white/15 text-white hover:bg-white/25"><i data-lucide="x" class="h-5 w-5"></i></button>
            </div>
            <form
                method="POST"
                :action="participantEditMode ? '/kwarcab/peserta/' + pForm.id : '{{ route('kwarcab.peserta.store', $team) }}'"
                enctype="multipart/form-data"
                @submit.prevent="lt4ConfirmSubmit($event, { title: participantEditMode ? 'Simpan Perubahan?' : 'Simpan Siswa?', text: 'Biodata siswa akan disimpan ke regu ini.' })"
                class="flex-1 space-y-3.5 overflow-y-auto p-5 text-xs"
            >
                @csrf
                <template x-if="participantEditMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <template x-if="!participantEditMode">
                    <div>
                        <label class="block font-bold text-slate-800">Posisi Slot <span class="text-[#B51F20]">*</span></label>
                        <select name="slot_number" x-model="pForm.slot_number" required class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-semibold text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                            @foreach ($missingSlots as $ms)
                                <option value="{{ $ms }}">{{ $ms === 1 ? 'PINRU (Slot 1)' : ($ms <= 6 ? 'Inti ' . $ms : 'Cadangan ' . ($ms - 6)) }}</option>
                            @endforeach
                        </select>
                    </div>
                </template>

                <div class="rounded-xl border border-[#E7DDD1] bg-[#FAF6F0] px-3.5 py-2.5">
                    <p class="text-[11px] font-bold text-slate-600">Asal Sekolah (Otomatis)</p>
                    <p class="mt-0.5 text-sm font-bold text-[#4A2C1D]">{{ $team->school_name ?: 'Belum diisi' }}</p>
                </div>

                <div>
                    <label class="block font-bold text-slate-800">Nama Lengkap Siswa <span class="text-[#B51F20]">*</span></label>
                    <input name="full_name" x-model="pForm.full_name" required class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-medium text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="block font-bold text-slate-800">Tempat Lahir</label>
                        <input name="birth_place" x-model="pForm.birth_place" maxlength="120" class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-medium text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                    </div>
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <label class="font-bold text-slate-800">Tanggal Lahir <span class="text-[#B51F20]">*</span></label>
                            <span class="rounded-full px-2 py-0.5 text-[10px] font-bold" :class="modalAgeFeedback.ok ? 'bg-emerald-50 text-[#15803D]' : 'bg-red-50 text-[#B51F20]'" x-text="modalAgeFeedback.text"></span>
                        </div>
                        <input type="date" name="birth_date" x-model="pForm.birth_date" required class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-medium text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <div class="flex items-center justify-between">
                            <label class="font-bold text-slate-800">NISN (10 Digit) <span class="text-[#B51F20]">*</span></label>
                            <span class="text-[11px] font-bold tabular-nums" :class="(pForm.nisn || '').length === 10 ? 'text-[#15803D]' : 'text-[#92400E]'" x-text="(pForm.nisn || '').length + '/10'"></span>
                        </div>
                        <input name="nisn" x-model="pForm.nisn" required pattern="\d{10}" maxlength="10" inputmode="numeric" class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-medium tabular-nums text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                    </div>
                    <div>
                        <div class="flex items-center justify-between">
                            <label class="font-bold text-slate-800">No. BPJS (13 Digit) <span class="text-[#B51F20]">*</span></label>
                            <span class="text-[11px] font-bold tabular-nums" :class="(pForm.bpjs_number || '').length === 13 ? 'text-[#15803D]' : 'text-[#92400E]'" x-text="(pForm.bpjs_number || '').length + '/13'"></span>
                        </div>
                        <input name="bpjs_number" x-model="pForm.bpjs_number" required pattern="\d{13}" maxlength="13" inputmode="numeric" class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-medium tabular-nums text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-800">Pas Foto Berseragam (Opsional)</label>
                    <input type="file" name="photo" accept="image/*" onchange="window.lt4CompressFileInput?.(this)" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-[#FAF8F5] p-2 text-xs font-medium text-slate-700 file:mr-2 file:rounded-lg file:border-0 file:bg-[#4A2C1D] file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                </div>

                <div class="flex flex-col-reverse gap-2 border-t border-slate-200 pt-3 sm:flex-row sm:justify-end">
                    <button type="button" @click="participantModalOpen = false" class="h-10 w-full cursor-pointer rounded-xl border border-slate-300 bg-white px-4 font-bold text-slate-800 sm:w-auto">Batal</button>
                    <button type="submit" class="h-10 w-full cursor-pointer rounded-xl {{ $isPutri ? 'bg-[#B51F20] hover:bg-[#8F1718]' : 'bg-[#4A2C1D] hover:bg-[#3B2114]' }} px-5 font-bold text-white sm:w-auto">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL PRATINJAU FILE --}}
    <div x-show="docModalOpen" x-cloak class="fixed inset-0 z-[60] flex items-end justify-center bg-slate-900/60 p-0 backdrop-blur-xs sm:items-center sm:p-4" @keydown.escape.window="docModalOpen = false">
        <template x-if="docPreview">
            <div @click.outside="docModalOpen = false" class="flex max-h-[92dvh] w-full max-w-3xl flex-col overflow-hidden rounded-t-[24px] bg-white shadow-2xl sm:rounded-[26px]">
                <div class="flex shrink-0 items-center justify-between gap-3 bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-5 py-4 text-white">
                    <div class="min-w-0">
                        <h3 class="truncate text-base font-extrabold text-white" x-text="docPreview.doc_label"></h3>
                        <p class="truncate text-xs text-amber-100/85" x-text="docPreview.owner_name + ' · ' + docPreview.size_label"></p>
                    </div>
                    <button type="button" @click="docModalOpen = false" class="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-xl bg-white/15 text-white hover:bg-white/25"><i data-lucide="x" class="h-5 w-5"></i></button>
                </div>
                <div class="flex-1 overflow-auto bg-[#FAF8F5] p-4">
                    <template x-if="docPreview.is_image">
                        <img :src="docPreview.view_url" :alt="docPreview.doc_label" class="mx-auto max-h-[65vh] rounded-2xl border border-slate-200 bg-white object-contain">
                    </template>
                    <template x-if="!docPreview.is_image">
                        <iframe :src="docPreview.view_url" class="h-[65vh] w-full rounded-2xl border border-slate-200 bg-white"></iframe>
                    </template>
                </div>
                <div class="flex shrink-0 justify-end gap-2 border-t border-slate-200 bg-white px-5 py-3.5 text-xs">
                    <a :href="docPreview.download_url" class="inline-flex h-10 items-center rounded-xl border border-slate-300 bg-white px-4 font-bold text-slate-800 hover:bg-slate-50">Unduh</a>
                    <button type="button" @click="docModalOpen = false" class="inline-flex h-10 cursor-pointer items-center rounded-xl bg-[#4A2C1D] px-5 font-bold text-white">Tutup</button>
                </div>
            </div>
        </template>
    </div>

    {{-- MODAL GANTI DENGAN CADANGAN --}}
    <div x-show="promoteModalOpen" x-cloak class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/60 p-0 backdrop-blur-xs sm:items-center sm:p-4" @keydown.escape.window="promoteModalOpen = false">
        <div @click.outside="promoteModalOpen = false" class="w-full max-w-md overflow-hidden rounded-t-[24px] bg-white shadow-2xl sm:rounded-[26px]">
            <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-5 py-4 text-white">
                <h3 class="truncate text-base font-extrabold text-white" x-text="'Ganti Dengan Cadangan · ' + promoteTargetName"></h3>
                <button type="button" @click="promoteModalOpen = false" class="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-xl bg-white/15 text-white hover:bg-white/25"><i data-lucide="x" class="h-5 w-5"></i></button>
            </div>
            <form method="POST" action="{{ route('kwarcab.regu.promosi', $team) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Naikkan Peserta Cadangan?', text: 'Peserta cadangan terpilih akan menempati slot inti ini.' })" class="space-y-4 p-5 text-xs">
                @csrf
                <input type="hidden" name="target_participant_id" :value="promoteTargetId">
                <div>
                    <label class="block font-bold text-slate-800">Pilih Peserta Cadangan</label>
                    <select name="reserve_participant_id" required class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3 text-sm font-semibold text-slate-900">
                        @foreach ($teamData['reserves_available'] as $resRow)
                            <option value="{{ $resRow['model']->id }}">{{ $resRow['model']->full_name }} ({{ $resRow['model']->slot_label }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col-reverse gap-2 pt-2 sm:flex-row sm:justify-end">
                    <button type="button" @click="promoteModalOpen = false" class="h-10 w-full cursor-pointer rounded-xl border border-slate-300 bg-white px-4 font-bold text-slate-800 sm:w-auto">Batal</button>
                    <button type="submit" class="h-10 w-full cursor-pointer rounded-xl bg-[#4A2C1D] px-5 font-bold text-white sm:w-auto">Promosikan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function kwarcabReguPage(initialExpandedId) {
        const schoolReady = @json($schoolReady);
        const hasMissingSlots = @json(count($missingSlots) > 0);
        return {
            expandedId: initialExpandedId,
            documentsModalOpen: false,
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
                if (!schoolReady) {
                    if (window.Lt4Swal) {
                        window.Lt4Swal.fire({
                            icon: 'warning',
                            title: 'Isi Data Sekolah Terlebih Dahulu',
                            text: 'Silakan lengkapi Asal Sekolah, Nomor Gugusdepan, dan Nama Regu sebelum mendaftarkan siswa.',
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
                };
                this.participantModalOpen = true;
            },

            openEditParticipant(payload) {
                this.participantEditMode = true;
                this.pForm = { ...payload };
                this.participantModalOpen = true;
            },

            openDocModal(payload) {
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
