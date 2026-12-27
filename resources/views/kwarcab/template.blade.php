@extends('layouts.kwarcab')

@section('title', 'Informasi & Template form pendaftaran · ' . $kwarcabTitle)
@section('page-heading', 'Alur & Template')

@section('content')
<div class="space-y-6 font-[Figtree]">

    {{-- HERO RINGKAS --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_45px_-26px_rgba(36,19,10,0.4)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="px-6 py-5 sm:px-7">
            <h2 class="truncate font-display text-2xl font-bold tracking-tight text-white">
                Alur &amp; Template Pendaftaran
            </h2>
            <p class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-medium text-amber-100/85">
                <span>{{ $kwarcabTitle }}</span>
            </p>
        </div>
    </section>

    {{-- ALUR PENDAFTARAN (5 LANGKAH SIMPEL + TOMBOL LANGSUNG) --}}
    <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4 sm:px-6">
            <h3 class="font-display text-base font-bold text-[#3B2114]">Alur Pendaftaran</h3>
        </div>

        <div class="grid grid-cols-1 gap-3.5 p-4 sm:grid-cols-2 sm:p-6 lg:grid-cols-5">
            {{-- 01. Data Kwarcab --}}
            <div class="flex flex-col justify-between gap-4 rounded-2xl border border-[#E7DDD3] bg-[#FCFBF9] p-4 transition hover:border-[#D97706] hover:bg-white hover:shadow-xs">
                <div>
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-[#4A2C1D] font-display text-xs font-bold tabular-nums text-[#FCD34D]">01</span>
                    <p class="mt-3 text-sm font-semibold leading-snug text-[#2E1A0F]">Mengisi Data Kwarcab</p>
                </div>
                <a href="{{ route('kwarcab.data.index') }}" class="mt-auto inline-flex h-9 w-full items-center justify-center gap-1.5 rounded-xl bg-[#4A2C1D] px-3 text-xs font-semibold text-white transition hover:bg-[#3B2114]">
                    <span>Isi Data Kwarcab</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                </a>
            </div>

            {{-- 02. Data Sekolah Putra & Putri --}}
            <div class="flex flex-col justify-between gap-4 rounded-2xl border border-[#E7DDD3] bg-[#FCFBF9] p-4 transition hover:border-[#D97706] hover:bg-white hover:shadow-xs">
                <div>
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-[#4A2C1D] font-display text-xs font-bold tabular-nums text-[#FCD34D]">02</span>
                    <p class="mt-3 text-sm font-semibold leading-snug text-[#2E1A0F]">Mengisi Data Sekolah Putra &amp; Putri</p>
                </div>
                <a href="{{ route('kwarcab.pendaftaran.regu', 'putra') }}" class="mt-auto inline-flex h-9 w-full items-center justify-center gap-1.5 rounded-xl bg-[#4A2C1D] px-3 text-xs font-semibold text-white transition hover:bg-[#3B2114]">
                    <span>Isi Data Sekolah</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                </a>
            </div>

            {{-- 03. Data Bindamping Putra & Putri --}}
            <div class="flex flex-col justify-between gap-4 rounded-2xl border border-[#E7DDD3] bg-[#FCFBF9] p-4 transition hover:border-[#D97706] hover:bg-white hover:shadow-xs">
                <div>
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-[#4A2C1D] font-display text-xs font-bold tabular-nums text-[#FCD34D]">03</span>
                    <p class="mt-3 text-sm font-semibold leading-snug text-[#2E1A0F]">Mengisi Data Bindamping Putra &amp; Putri</p>
                </div>
                <a href="{{ route('kwarcab.bindamping.index') }}" class="mt-auto inline-flex h-9 w-full items-center justify-center gap-1.5 rounded-xl bg-[#4A2C1D] px-3 text-xs font-semibold text-white transition hover:bg-[#3B2114]">
                    <span>Isi Data Bindamping</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                </a>
            </div>

            {{-- 04. Data Pinkon Putra & Putri --}}
            <div class="flex flex-col justify-between gap-4 rounded-2xl border border-[#E7DDD3] bg-[#FCFBF9] p-4 transition hover:border-[#D97706] hover:bg-white hover:shadow-xs">
                <div>
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-[#4A2C1D] font-display text-xs font-bold tabular-nums text-[#FCD34D]">04</span>
                    <p class="mt-3 text-sm font-semibold leading-snug text-[#2E1A0F]">Mengisi Data Pinkon Putra &amp; Putri</p>
                </div>
                <a href="{{ route('kwarcab.pinkoncab.index') }}" class="mt-auto inline-flex h-9 w-full items-center justify-center gap-1.5 rounded-xl bg-[#4A2C1D] px-3 text-xs font-semibold text-white transition hover:bg-[#3B2114]">
                    <span>Isi Data Pinkon</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                </a>
            </div>

            {{-- 05. Data Peserta Regu Putra & Putri --}}
            <div class="flex flex-col justify-between gap-4 rounded-2xl border border-[#E7DDD3] bg-[#FCFBF9] p-4 transition hover:border-[#D97706] hover:bg-white hover:shadow-xs">
                <div>
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-[#4A2C1D] font-display text-xs font-bold tabular-nums text-[#FCD34D]">05</span>
                    <p class="mt-3 text-sm font-semibold leading-snug text-[#2E1A0F]">Mengisi Data Peserta Regu Putra &amp; Putri</p>
                </div>
                <a href="{{ route('kwarcab.pendaftaran.regu', 'putra') }}" class="mt-auto inline-flex h-9 w-full items-center justify-center gap-1.5 rounded-xl bg-[#4A2C1D] px-3 text-xs font-semibold text-white transition hover:bg-[#3B2114]">
                    <span>Isi Data Peserta</span>
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                </a>
            </div>
        </div>
    </section>

    {{-- DAFTAR TEMPLATE RESMI KWARDA --}}
    <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="flex flex-col gap-3 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h3 class="font-display text-base font-bold text-[#3B2114]">Daftar Template Resmi Kwarda ({{ $templates->count() }})</h3>
                <p class="mt-0.5 text-xs font-normal text-slate-600">Unduh format resmi, isi dan tanda tangani, lalu unggah kembali sesuai menu masing-masing.</p>
            </div>
        </div>

        @if ($templates->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="font-display text-sm font-bold text-[#2E1A0F]">Belum Ada Template Tersedia</p>
                <p class="mx-auto mt-1 max-w-md text-xs font-normal text-slate-500">Formulir resmi pendaftaran sedang disiapkan oleh Kwarda Aceh. Silakan cek kembali secara berkala.</p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-3.5 p-4 sm:p-6 md:grid-cols-2">
                @foreach ($templates as $tpl)
                    @php
                        $catLabel = match ($tpl->category ?: 'umum') {
                            'kontingen' => 'Data Kwarcab',
                            'regu' => 'Sekolah / Regu',
                            'bindamping' => 'Data Bindamping',
                            'pinkoncab' => 'Data Pinkon',
                            'peserta' => 'Per Siswa',
                            default => 'Panduan Umum',
                        };
                        $extLabel = strtoupper(pathinfo($tpl->file_path ?? '', PATHINFO_EXTENSION) ?: 'PDF');
                    @endphp
                    <div class="flex flex-col justify-between gap-4 rounded-2xl border border-[#E7DDD3] bg-[#FCFBF9] p-4 transition hover:border-[#D97706] hover:bg-white hover:shadow-xs sm:flex-row sm:items-center sm:p-5">
                        <div class="flex min-w-0 items-start gap-3.5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#FAF3EA] font-display text-xs font-bold tabular-nums text-[#4A2C1D] ring-1 ring-[#E7DDD3]">
                                {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold leading-snug text-[#2E1A0F]">{{ $tpl->title }}</p>
                                <p class="mt-0.5 text-[11px] font-medium text-[#7A523B]">{{ $catLabel }} · {{ $extLabel }}</p>
                                @if ($tpl->description)
                                    <p class="mt-1.5 text-xs font-normal leading-relaxed text-slate-600">{{ $tpl->description }}</p>
                                @endif
                            </div>
                        </div>

                        <a
                            href="{{ route('template.unduh', $tpl) }}"
                            class="inline-flex h-10 w-full shrink-0 items-center justify-center gap-1.5 rounded-xl bg-[#4A2C1D] px-4 text-xs font-semibold text-white transition hover:bg-[#3B2114] sm:w-auto"
                        >
                            <i data-lucide="download" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                            <span>Unduh Berkas</span>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

</div>
@endsection
