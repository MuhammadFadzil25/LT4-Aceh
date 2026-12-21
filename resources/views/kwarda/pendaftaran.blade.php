@extends('layouts.dashboard')

@section('title', 'Manajemen Pendaftaran · Kwarda')
@section('page-heading', 'Manajemen Pendaftaran')

@section('content')
@php
    $canManagePendaftaran = auth()->user()?->hasKwardaPermission('kelola_pendaftaran') ?? false;
    $activeTemplateCount = $templates->where('is_active', true)->count();
    $pendingAppealsCount = $appeals->where('status', 'menunggu')->count();
@endphp
<div x-data="{ tplModalOpen: false }" class="space-y-6">

    {{-- HERO TERINTEGRASI + 4 KPI --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] px-5 py-4 text-white shadow-[0_18px_42px_-26px_rgba(36,19,10,0.35)] sm:px-6 sm:py-5">
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
            <div class="max-w-2xl">
                <h2 class="font-[Nunito] text-2xl font-black text-white sm:text-[1.75rem]">
                    Manajemen Pendaftaran &amp; Template
                </h2>
                <p class="mt-0.5 text-xs font-medium text-amber-100/80">
                    Periode otomatis: {{ $window['period_label'] }} · Syarat usia {{ $activeEvent->min_age_years ?? 11 }}–{{ $activeEvent->max_age_years ?? 15 }} tahun.
                </p>
            </div>

            @if ($canManagePendaftaran)
                <button type="button" @click="tplModalOpen = true" class="inline-flex h-10 w-fit shrink-0 items-center rounded-xl bg-[#F59E0B] px-5 text-xs font-bold text-[#24130A] shadow-md transition hover:bg-[#FCD34D]">
                    Unggah Template
                </button>
            @endif
        </div>

        <div class="mt-4 grid grid-cols-2 gap-2.5 border-t border-white/10 pt-3.5 lg:grid-cols-4">
            <div class="rounded-2xl border border-white/15 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-md">
                <p class="text-[11px] font-bold text-amber-100/80">Status Pendaftaran</p>
                <p class="mt-0.5 text-lg font-extrabold leading-tight {{ $window['open'] ? 'text-emerald-300' : 'text-red-300' }}">{{ $window['open'] ? 'Dibuka' : 'Ditutup' }}</p>
                <p class="mt-0.5 text-[11px] font-medium text-amber-100/70">Otomatis sistem WIB</p>
            </div>
            <div class="rounded-2xl border border-white/15 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-md">
                <p class="text-[11px] font-bold text-amber-100/80">Template Aktif</p>
                <p class="mt-0.5 text-2xl font-extrabold leading-tight tabular-nums text-white">{{ $activeTemplateCount }} <span class="text-xs font-semibold text-amber-100/55">/ {{ $templates->count() }}</span></p>
                <p class="mt-0.5 text-[11px] font-medium text-amber-100/70">Tampil di Kwarcab &amp; publik</p>
            </div>
            <div class="rounded-2xl border border-white/15 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-md">
                <p class="text-[11px] font-bold text-amber-100/80">Sanggahan Menunggu</p>
                <p class="mt-0.5 text-2xl font-extrabold leading-tight tabular-nums text-[#FCD34D]">{{ $pendingAppealsCount }}</p>
                <p class="mt-0.5 text-[11px] font-medium text-amber-100/70">Dari {{ $appeals->count() }} pengajuan</p>
            </div>
            <div class="rounded-2xl border border-white/15 bg-white/[0.08] px-3.5 py-2.5 backdrop-blur-md">
                <p class="text-[11px] font-bold text-amber-100/80">Rentang Usia</p>
                <p class="mt-0.5 text-2xl font-extrabold leading-tight tabular-nums text-white">{{ $activeEvent->min_age_years ?? 11 }}–{{ $activeEvent->max_age_years ?? 15 }}</p>
                <p class="mt-0.5 text-[11px] font-medium text-amber-100/70">Tahun (otomatis)</p>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- JADWAL BUKA / TUTUP OTOMATIS (DIKELOLA ADMIN IT) --}}
        <section class="rounded-[26px] border border-black/[0.08] bg-white p-5 shadow-xs sm:p-6">
            <h3 class="text-sm font-extrabold text-[#4A2C1D] sm:text-base">Jadwal Pendaftaran (Otomatis)</h3>
            <p class="mt-1 text-xs leading-relaxed text-slate-500">
                Pendaftaran dibuka dan ditutup otomatis berdasarkan waktu server WIB. Perubahan tanggal hanya dapat dilakukan melalui Admin IT.
            </p>

            <dl class="mt-4 space-y-2.5 text-xs">
                <div class="rounded-xl border border-black/[0.06] bg-[#FAF8F5] px-3.5 py-2.5">
                    <dt class="text-[11px] font-semibold text-slate-500">Status Saat Ini</dt>
                    <dd class="mt-0.5 font-bold {{ $window['open'] ? 'text-[#15803D]' : 'text-red-700' }}">{{ $window['status_label'] }}</dd>
                </div>
                <div class="rounded-xl border border-black/[0.06] bg-[#FAF8F5] px-3.5 py-2.5">
                    <dt class="text-[11px] font-semibold text-slate-500">Mulai Dibuka</dt>
                    <dd class="mt-0.5 font-bold tabular-nums text-[#1E293B]">{{ $activeEvent->registration_open_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i') ?? 'Belum diatur' }} WIB</dd>
                </div>
                <div class="rounded-xl border border-black/[0.06] bg-[#FAF8F5] px-3.5 py-2.5">
                    <dt class="text-[11px] font-semibold text-slate-500">Ditutup Otomatis</dt>
                    <dd class="mt-0.5 font-bold tabular-nums text-[#1E293B]">{{ $activeEvent->registration_close_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i') ?? 'Belum diatur' }} WIB</dd>
                </div>
                <div class="rounded-xl border border-black/[0.06] bg-[#FAF8F5] px-3.5 py-2.5">
                    <dt class="text-[11px] font-semibold text-slate-500">Batas Usia Penggalang</dt>
                    <dd class="mt-0.5 font-bold text-[#1E293B]">{{ $activeEvent->min_age_years ?? 11 }}–{{ $activeEvent->max_age_years ?? 15 }} tahun</dd>
                </div>
            </dl>
        </section>

        {{-- DAFTAR TEMPLATE DOKUMEN RESMI (SEDERHANA & CLEAN) --}}
        <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs lg:col-span-2">
            <div class="flex items-center justify-between gap-2 border-b border-black/[0.06] bg-[#FAF8F5] px-5 py-3.5 sm:px-6">
                <h3 class="text-sm font-extrabold text-[#4A2C1D] sm:text-base">Form &amp; Template Resmi ({{ $templates->count() }})</h3>
                <span class="text-[11px] font-semibold text-slate-500">Sinkron ke Kwarcab &amp; Publik</span>
            </div>

            <div class="divide-y divide-black/[0.05]">
                @forelse ($templates as $tpl)
                    <div class="flex flex-col justify-between gap-3 px-5 py-3 text-xs sm:flex-row sm:items-center sm:px-6">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#7A523B]">{{ $tpl->category }}</span>
                                <p class="truncate text-sm font-bold text-[#1E293B]">{{ $tpl->title }}</p>
                                <span class="text-[10px] font-bold {{ $tpl->is_active ? 'text-[#15803D]' : 'text-slate-400' }}">
                                    {{ $tpl->is_active ? '· Aktif' : '· Nonaktif' }}
                                </span>
                            </div>
                            <p class="mt-0.5 truncate text-[11px] text-slate-500">{{ $tpl->original_filename }}</p>
                        </div>

                        <div class="flex shrink-0 items-center gap-1.5">
                            <a href="{{ route('template.unduh', $tpl) }}" class="inline-flex h-8 items-center rounded-lg border border-black/15 bg-white px-3 font-bold text-[#4A2C1D] transition hover:bg-[#FAF7F4]">
                                Unduh
                            </a>
                            @if ($canManagePendaftaran)
                                <form method="POST" action="{{ route('kwarda.pendaftaran.template.toggle', $tpl) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex h-8 items-center rounded-lg border border-black/10 bg-[#FAF8F5] px-3 font-semibold text-slate-600 transition hover:bg-slate-100">
                                        {{ $tpl->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('kwarda.pendaftaran.template.destroy', $tpl) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Hapus Template?', text: 'Template {{ $tpl->title }} akan diarsipkan.' })">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex h-8 items-center rounded-lg border border-red-200 bg-red-50 px-3 font-bold text-red-700 transition hover:bg-red-600 hover:text-white">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-xs text-slate-400">Belum ada template diunggah.</div>
                @endforelse
            </div>
        </section>
    </div>

    {{-- ANTREAN SANGGAHAN RESMI DARI 23 KWARCAB --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="border-b border-black/[0.06] bg-[#FAF8F5] px-5 py-3.5 sm:px-6">
            <h3 class="text-sm font-extrabold text-[#4A2C1D] sm:text-base">Pengajuan Sanggahan Kwarcab ({{ $appeals->count() }})</h3>
        </div>

        <div class="divide-y divide-black/[0.05]">
            @forelse ($appeals as $appeal)
                <div class="flex flex-col justify-between gap-3 px-5 py-3.5 text-xs sm:flex-row sm:items-center sm:px-6">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-bold text-[#4A2C1D]">
                                Kwarcab {{ preg_replace('/^(Kota|Kab\.)\s+/u', '', $appeal->team?->kwarcab?->name ?? '-') }} · Regu {{ ucfirst($appeal->team?->gender ?? '-') }}
                            </span>
                            <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $appeal->status === 'disetujui' ? 'bg-emerald-50 text-[#15803D]' : ($appeal->status === 'ditolak' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-[#B45309]') }}">
                                {{ ucfirst($appeal->status) }}
                            </span>
                        </div>
                        <p class="mt-0.5 font-semibold text-[#1E293B]">{{ $appeal->reason }}</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">
                            Diajukan {{ $appeal->requester?->name }} · {{ $appeal->created_at?->diffForHumans() }}
                            @if ($appeal->reviewer)
                                · Diproses {{ $appeal->reviewer->name }}
                            @endif
                        </p>
                    </div>

                    @if ($canManagePendaftaran && $appeal->status === 'menunggu')
                        <div class="flex shrink-0 items-center gap-2">
                            <form method="POST" action="{{ route('kwarda.pendaftaran.sanggahan.resolve', $appeal) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Setujui & Buka Kunci Regu?', text: 'Kwarcab dapat memperbarui data siswa setelah sanggahan disetujui.', confirmText: 'Ya, Setujui' })">
                                @csrf
                                <input type="hidden" name="decision" value="disetujui">
                                <button type="submit" class="rounded-lg bg-[#15803D] px-3.5 py-2 font-bold text-white">Setujui &amp; Buka</button>
                            </form>
                            <form method="POST" action="{{ route('kwarda.pendaftaran.sanggahan.resolve', $appeal) }}" @submit.prevent="lt4RejectPrompt($event, 'review_note', { title: 'Tolak Sanggahan?', placeholder: 'Tuliskan alasan penolakan...' })">
                                @csrf
                                <input type="hidden" name="decision" value="ditolak">
                                <input type="hidden" name="review_note" value="">
                                <button type="submit" class="rounded-lg border border-red-200 bg-white px-3.5 py-2 font-bold text-red-600 hover:bg-red-50">Tolak</button>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <div class="px-6 py-8 text-center text-xs text-slate-400">Belum ada pengajuan sanggahan dari Kwarcab.</div>
            @endforelse
        </div>
    </section>

    {{-- MODAL UNGGAH TEMPLATE (SEDERHANA) --}}
    <div x-show="tplModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="tplModalOpen = false">
        <div @click.outside="tplModalOpen = false" class="w-full max-w-md overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-2xl">
            <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <h3 class="text-base font-bold">Unggah Template Resmi</h3>
                <button type="button" @click="tplModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <form method="POST" action="{{ route('kwarda.pendaftaran.template.store') }}" enctype="multipart/form-data" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Unggah Template?', text: 'Template akan tampil di dashboard 23 Kwarcab dan halaman publik.' })" class="space-y-3.5 p-6 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700">Judul Dokumen</label>
                    <input type="text" name="title" required placeholder="Contoh: Form Surat Tugas Sekolah" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700">Kategori</label>
                    <select name="category" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                        <option value="juknis">Juknis &amp; Panduan</option>
                        <option value="kontingen">Dokumen Pendukung Kwarcab</option>
                        <option value="regu">Dokumen Pendamping Pelengkap Regu</option>
                        <option value="bindamping">Pembina Pendamping</option>
                        <option value="peserta">Level Peserta</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700">File Template (PDF/DOCX/JPG maks. 5 MB)</label>
                    <input type="file" name="file" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="mt-1 block w-full rounded-xl border border-black/15 bg-[#FAF8F5] p-2 text-xs">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="tplModalOpen = false" class="rounded-lg border border-black/10 bg-white px-4 py-2 font-bold text-slate-600">Batal</button>
                    <button type="submit" class="rounded-lg bg-[#4A2C1D] px-5 py-2 font-bold text-white">Simpan Template</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
