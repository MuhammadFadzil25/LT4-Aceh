@extends('layouts.layout')

@section('title', 'Verifikasi Dokumen Resmi · LT-IV Aceh')

@section('content')
<div class="bg-[#FAF8F5] py-14">
    <div class="mx-auto max-w-2xl px-4 sm:px-6">
        <div class="overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-[0_24px_60px_-28px_rgba(36,19,10,0.2)]">
            <div class="h-1.5 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>

            <div class="p-7 text-center sm:p-8">
                @if ($officialResult || $team || $competition)
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-[#15803D]">
                        <i data-lucide="badge-check" class="h-8 w-8"></i>
                    </div>
                    <span class="mt-4 inline-flex rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-black uppercase tracking-wider text-[#15803D]">
                        {{ $officialResult ? 'Piagam & Hasil Resmi Terverifikasi' : 'Dokumen / Identitas Terverifikasi Resmi' }}
                    </span>
                    <h1 class="mt-2 font-[Nunito] text-2xl font-black text-[#4A2C1D]">Kode {{ $code }}</h1>

                    @if ($officialResult)
                        <div class="mt-5 rounded-2xl border border-emerald-200 bg-[#FAF8F5] p-5 text-left text-xs space-y-1.5">
                            <p><strong>Edisi:</strong> {{ $officialResult->event?->name }}</p>
                            <p><strong>Kategori Hasil:</strong> {{ $officialResult->competition ? ($officialResult->competition->code . ' — ' . $officialResult->competition->name) : 'Klasemen Umum Kontingen' }} ({{ ucfirst($officialResult->gender) }})</p>
                            <p><strong>Kontingen / Regu:</strong> {{ $officialResult->team?->kwarcab?->displayTitle() }} — {{ $officialResult->team?->name }}</p>
                            <p><strong>Asal Sekolah:</strong> {{ $officialResult->team?->school_name ?: '-' }}</p>
                            <p><strong>Peringkat Resmi:</strong> #{{ $officialResult->rank }}{{ $officialResult->is_tied ? ' (Seri Resmi)' : '' }} &middot; {{ $officialResult->predicate }}</p>
                            <p><strong>Nilai Akhir / Rata-Rata:</strong> {{ number_format((float) $officialResult->final_score, 2) }}</p>
                            <p><strong>Diterbitkan Resmi:</strong> {{ $officialResult->published_at?->timezone('Asia/Jakarta')->translatedFormat('d F Y · H:i') }} WIB</p>
                        </div>
                    @elseif ($participant)
                        <div class="mt-5 rounded-2xl border border-black/[0.08] bg-[#FAF8F5] p-5 text-left text-xs space-y-1.5">
                            <p><strong>Nama Peserta:</strong> {{ $participant->full_name }}</p>
                            <p><strong>Nomor Peserta:</strong> {{ $participant->participant_number }}</p>
                            <p><strong>Regu / Kontingen:</strong> {{ $team->name }} · {{ $team->kwarcab?->displayTitle() }}</p>
                            <p><strong>Asal Sekolah:</strong> {{ $team->school_name ?: '-' }}</p>
                            <p><strong>Status Berkas &amp; Fisik:</strong> {{ strtoupper($participant->stage1_status) }} / {{ strtoupper($participant->stage2_status) }}</p>
                        </div>
                    @elseif ($team)
                        <div class="mt-5 rounded-2xl border border-black/[0.08] bg-[#FAF8F5] p-5 text-left text-xs space-y-1.5">
                            <p><strong>Kontingen:</strong> {{ $team->kwarcab?->displayTitle() }} (Regu {{ ucfirst($team->gender) }})</p>
                            <p><strong>Nama Regu:</strong> {{ $team->name }}</p>
                            <p><strong>Asal Sekolah:</strong> {{ $team->school_name ?: '-' }}</p>
                            <p><strong>No. Urut &amp; Kapling:</strong> {{ $team->order_number ? '#' . str_pad($team->order_number, 2, '0', STR_PAD_LEFT) : '-' }} · {{ $team->camp_plot ?: '-' }}</p>
                            <p><strong>SIM-P / SIM-T:</strong> {{ $team->simp_number ?: '-' }} / {{ $team->simt_number ?: '-' }}</p>
                            <p><strong>Pembina Pendamping:</strong> {{ $team->advisor?->full_name ?: '-' }}</p>
                        </div>
                    @elseif ($competition)
                        <div class="mt-5 rounded-2xl border border-black/[0.08] bg-[#FAF8F5] p-5 text-left text-xs space-y-1.5">
                            <p><strong>Mata Lomba:</strong> {{ $competition->code }} — {{ $competition->name }}</p>
                            <p><strong>Pos Lomba:</strong> {{ $competition->location_post }}</p>
                            <p><strong>Status Lomba:</strong> {{ strtoupper($competition->status) }}</p>
                        </div>
                    @endif

                    @if (isset($achievements) && $achievements->isNotEmpty())
                        <div class="mt-5 rounded-2xl border border-black/[0.08] bg-white p-5 text-left">
                            <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#4A2C1D]">Catatan Prestasi Resmi Terverifikasi</p>
                            <div class="mt-3 space-y-2 text-xs">
                                @foreach ($achievements as $ach)
                                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-black/[0.06] bg-[#FAF8F5] px-3.5 py-2.5">
                                        <div>
                                            <p class="font-bold text-[#1E293B]">
                                                {{ $ach->competition ? ($ach->competition->code . ' — ' . $ach->competition->name) : 'Klasemen Umum ' . ucfirst($ach->gender) }}
                                            </p>
                                            <p class="text-[11px] text-slate-500">Kode Verifikasi: {{ $ach->verification_code }} &middot; {{ $ach->predicate }}</p>
                                        </div>
                                        <span class="rounded-full bg-[#4A2C1D] px-3 py-1 text-[11px] font-bold text-[#FCD34D]">
                                            Peringkat #{{ $ach->rank }}{{ $ach->is_tied ? ' (Seri)' : '' }} · {{ number_format((float) $ach->final_score, 2) }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @else
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50 text-red-600">
                        <i data-lucide="x-circle" class="h-8 w-8"></i>
                    </div>
                    <span class="mt-4 inline-flex rounded-full bg-red-50 px-3 py-1 text-[11px] font-black uppercase tracking-wider text-red-700">
                        Kode Tidak Ditemukan
                    </span>
                    <h1 class="mt-2 font-[Nunito] text-2xl font-black text-[#4A2C1D]">{{ $code }}</h1>
                    <p class="mt-2 text-xs text-slate-500">Kode tersebut tidak terdaftar pada arsip resmi {{ $activeEvent->name }}.</p>
                @endif

                <div class="mt-6">
                    <a href="{{ route('landing') }}" class="inline-flex h-10 items-center gap-2 rounded-full bg-[#4A2C1D] px-6 text-xs font-extrabold text-white hover:bg-[#3B2114]">
                        <i data-lucide="arrow-left" class="h-4 w-4 text-[#FCD34D]"></i>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
