@extends('layouts.layout')
@section('title', 'LT4-Aceh | Pendaftaran Kontingen')

@section('content')
@php
    $isOpen = (bool) ($registrationWindow['is_open'] ?? true);
    $periodLabel = $registrationWindow['period_label'] ?? 'Sesuai Jadwal Resmi Kwarda Aceh';
    $flowSteps = [
        ['num' => '01', 'period' => 'Tahap 1', 'status' => 'Persiapan', 'tone' => 'active', 'title' => 'Siapkan Berkas', 'desc' => 'Unduh template & himpun dokumen sekolah'],
        ['num' => '02', 'period' => 'Tahap 2', 'status' => 'Operator', 'tone' => 'normal', 'title' => 'Input Draft', 'desc' => 'Simpan bertahap per siswa di portal'],
        ['num' => '03', 'period' => 'Tahap 3', 'status' => 'Kwarda', 'tone' => 'normal', 'title' => 'Verifikasi Online', 'desc' => 'Cek dokumen & ganti cadangan bila perlu'],
        ['num' => '04', 'period' => 'Tahap 4', 'status' => 'Hari-H', 'tone' => 'peak', 'title' => 'Daftar Ulang', 'desc' => 'Cocokkan berkas asli & ambil kit tenda'],
    ];
@endphp

<div x-data="lt4Pendaftaran()" class="bg-white">

    {{-- HERO RINGKAS RATA TENGAH (GAYA BERANDA) --}}
    <section class="relative flex min-h-[340px] items-center justify-center overflow-hidden bg-[#24130A] sm:min-h-[380px]">
        <div class="absolute inset-0">
            <img src="{{ asset('images/gallery/seulawah-gerbang-utama.jpg') }}" alt="Gerbang Utama Seulawah Scout Camp" class="h-full w-full object-cover object-center">
        </div>
        <div class="absolute inset-0 z-10" style="background: linear-gradient(180deg, rgba(36, 19, 10, 0.84) 0%, rgba(54, 30, 18, 0.66) 62%, rgba(74, 44, 29, 0.34) 85%, rgba(255, 255, 255, 0.98) 100%);"></div>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 z-10 h-24 bg-gradient-to-t from-white via-white/75 to-transparent"></div>
        <div class="pointer-events-none absolute -right-20 top-8 z-10 h-64 w-64 rounded-full bg-[#F59E0B]/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-20 top-1/3 z-10 h-64 w-64 rounded-full bg-[#B51F20]/20 blur-3xl"></div>

        <div class="relative z-20 mx-auto flex max-w-4xl flex-col items-center px-4 pb-12 pt-10 text-center sm:px-6 sm:pb-14 sm:pt-12">
            <div class="mb-3 inline-flex items-center gap-3 text-[10px] font-bold uppercase tracking-[0.22em] text-amber-100/85 sm:text-[11px]">
                <span class="h-px w-6 bg-amber-200/45" aria-hidden="true"></span>
                <span>Pendaftaran Kontingen</span>
                <span class="h-px w-6 bg-amber-200/45" aria-hidden="true"></span>
            </div>

            <h1 class="font-display text-3xl font-extrabold leading-tight tracking-[-0.03em] text-white sm:text-5xl">
                Panduan Pendaftaran <span class="text-[#FCD34D]">LT-IV Aceh 2027</span>
            </h1>

            <div class="mt-4 inline-flex items-center gap-2 rounded-full border px-4 py-1 text-xs font-extrabold uppercase tracking-[0.1em] backdrop-blur-md {{ $isOpen ? 'border-emerald-300/45 bg-emerald-500/20 text-emerald-100' : 'border-red-300/45 bg-red-500/20 text-red-100' }}">
                <span class="h-1.5 w-1.5 rounded-full {{ $isOpen ? 'bg-emerald-300' : 'bg-red-300' }}"></span>
                <span>{{ $periodLabel }}</span>
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('login') }}" class="lt4-press inline-flex h-11 items-center gap-2 rounded-full bg-gradient-to-b from-[#F59E0B] to-[#D97706] px-6 text-xs font-black text-[#24130A] shadow-[inset_0_1px_0_rgba(255,255,255,0.45),0_12px_26px_-8px_rgba(245,158,11,0.55)] transition hover:-translate-y-0.5 hover:brightness-105">
                    <i data-lucide="log-in" class="h-4 w-4"></i>
                    <span>Masuk Portal Kwarcab</span>
                </a>
                <a href="#dokumen-template" class="lt4-press inline-flex h-11 items-center gap-2 rounded-full border border-white/30 bg-white/15 px-6 text-xs font-black text-white backdrop-blur-md transition hover:-translate-y-0.5 hover:border-[#FCD34D]/70 hover:bg-white/25">
                    <i data-lucide="download" class="h-4 w-4 text-[#FCD34D]"></i>
                    <span>Unduh Template</span>
                </a>
            </div>
        </div>
    </section>

    {{-- BAGIAN 1: KETENTUAN KONTINGEN (WARM SAND-GOLD METRIC DECK) --}}
    <section class="border-y border-[#E6D5C3] bg-gradient-to-b from-[#F4E7D8] via-[#FAF3EA] to-[#FDF9F4] py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="max-w-2xl">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#8C5E44]">Syarat Dasar</p>
                <h2 class="mt-2 font-display text-2xl font-extrabold leading-tight tracking-[-0.025em] text-[#2E1A0F] sm:text-3xl">
                    Ketentuan Resmi <span class="text-[#B51F20]">Kontingen Kwarcab</span>
                </h2>
            </div>

            <div data-reveal data-reveal-delay="1" class="lt4-card-elevated mt-7 overflow-hidden rounded-[24px] border border-[#E6D5C3] bg-white">
                <div class="grid grid-cols-2 divide-y divide-[#EFE6DC] sm:divide-y-0 lg:grid-cols-4 lg:divide-x">
                    <div class="bg-gradient-to-b from-[#F9F1E8] via-white to-white px-6 py-6 sm:px-7">
                        <span class="block h-[2.5px] w-7 rounded-full bg-[#4A2C1D]"></span>
                        <p class="mt-3 font-display text-4xl font-extrabold leading-none tracking-[-0.04em] tabular-nums text-[#2E1A0F] sm:text-[2.75rem]">2</p>
                        <p class="mt-2.5 text-sm font-extrabold text-[#2E1A0F]">Regu per Kwarcab</p>
                        <p class="mt-0.5 text-xs font-medium text-[#6B5B4E]">1 Putra &amp; 1 Putri</p>
                    </div>

                    <div class="bg-gradient-to-b from-[#FEF2F2] via-white to-white px-6 py-6 sm:px-7">
                        <span class="block h-[2.5px] w-7 rounded-full bg-[#B51F20]"></span>
                        <p class="mt-3 font-display text-4xl font-extrabold leading-none tracking-[-0.04em] tabular-nums text-[#B51F20] sm:text-[2.75rem]">8</p>
                        <p class="mt-2.5 text-sm font-extrabold text-[#2E1A0F]">8 Peserta Inti</p>
                        <p class="mt-0.5 text-xs font-medium text-[#6B5B4E]">Mulai PINRU + 2 Cadangan</p>
                    </div>

                    <div class="bg-gradient-to-b from-[#ECFDF5] via-white to-white px-6 py-6 sm:px-7">
                        <span class="block h-[2.5px] w-7 rounded-full bg-[#15803D]"></span>
                        <p class="mt-3 font-display text-4xl font-extrabold leading-none tracking-[-0.04em] tabular-nums text-[#15803D] sm:text-[2.75rem]">{{ $activeEvent->min_age_years ?? 11 }}–{{ $activeEvent->max_age_years ?? 15 }}</p>
                        <p class="mt-2.5 text-sm font-extrabold text-[#2E1A0F]">Tahun Usia</p>
                        <p class="mt-0.5 text-xs font-medium text-[#6B5B4E]">Penggalang Aktif · Cek Akta</p>
                    </div>

                    <div class="bg-gradient-to-b from-[#FFFBEB] via-white to-white px-6 py-6 sm:px-7">
                        <span class="block h-[2.5px] w-7 rounded-full bg-[#D97706]"></span>
                        <p class="mt-3 font-display text-4xl font-extrabold leading-none tracking-[-0.04em] tabular-nums text-[#B45309] sm:text-[2.75rem]">2</p>
                        <p class="mt-2.5 text-sm font-extrabold text-[#2E1A0F]">Pembina Pendamping</p>
                        <p class="mt-0.5 text-xs font-medium text-[#6B5B4E]">1 Putra &amp; 1 Putri</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- BAGIAN 2: ALUR PENDAFTARAN (CLASSIC HORIZONTAL TRACK GAYA TIMELINE BERANDA) --}}
    <section class="bg-gradient-to-b from-white via-[#FFFDFB] to-[#FAF4EC]/70 py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal class="flex items-end justify-between gap-4">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#8C5E44]">Tahapan Resmi</p>
                    <h2 class="mt-2 font-display text-2xl font-extrabold tracking-[-0.025em] text-[#2E1A0F] sm:text-3xl">
                        Alur Pendaftaran
                    </h2>
                </div>
                <span class="hidden rounded-full border border-[#4A2C1D] bg-[#3B2114] px-4 py-1.5 text-[11px] font-extrabold uppercase tracking-[0.14em] text-[#FCD34D] lg:inline-flex">
                    4 Langkah Ringkas
                </span>
            </div>

            <div data-reveal class="mt-10 overflow-x-auto pb-3 lg:overflow-visible lg:pb-0">
                <div class="relative min-w-[780px] lg:min-w-0">
                    <div class="pointer-events-none absolute left-[12.5%] right-[12.5%] top-[44px] h-[2px] bg-[#E7DDD3]">
                        <span class="absolute -left-1 top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-[#4A2C1D]"></span>
                        <div class="h-full w-1/3 rounded-full bg-gradient-to-r from-[#4A2C1D] via-[#B51F20] to-[#F59E0B]"></div>
                        <span class="absolute -right-1 top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-[#D97706]"></span>
                    </div>

                    <div class="grid grid-cols-4 items-stretch gap-4">
                        @foreach($flowSteps as $step)
                            @php
                                $isActive = $step['tone'] === 'active';
                                $isPeak = $step['tone'] === 'peak';
                            @endphp
                            <div class="group relative flex h-full flex-col items-center text-center">
                                <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] {{ $isPeak ? 'text-[#B45309]' : ($isActive ? 'text-[#B51F20]' : 'text-[#6B5B4E]') }}">
                                    {{ $step['period'] }}
                                </p>

                                <div class="relative z-10 mt-2 flex h-11 w-11 items-center justify-center rounded-full font-display text-sm font-extrabold transition duration-300 group-hover:scale-105 {{ $isActive ? 'bg-[#B51F20] text-white ring-4 ring-[#B51F20]/15 shadow-[0_10px_24px_-6px_rgba(181,31,32,0.45)]' : ($isPeak ? 'bg-[#2E1A0F] text-[#FCD34D] ring-4 ring-[#F59E0B]/25 shadow-[0_10px_24px_-6px_rgba(217,119,6,0.38)]' : 'border-2 border-[#C8B6A6] bg-white text-[#4A2C1D] ring-4 ring-white group-hover:border-[#B51F20]') }}">
                                    {{ $step['num'] }}
                                </div>

                                <div class="h-4 w-px {{ $isPeak ? 'bg-[#D97706]/55' : ($isActive ? 'bg-[#B51F20]/45' : 'bg-[#DFD2C5]') }}"></div>

                                <div class="lt4-card-elevated lt4-smooth-card flex w-full flex-1 flex-col items-center justify-center rounded-2xl border border-t-[3px] px-4.5 py-5 group-hover:-translate-y-0.5 {{ $isPeak ? 'border-[#F59E0B]/45 border-t-[#F59E0B] bg-gradient-to-b from-[#3B2114] to-[#24130A] text-white' : ($isActive ? 'border-[#F3BFC0] border-t-[#B51F20] bg-gradient-to-b from-[#FFF5F5] to-white' : 'border-[#E7DDD3] border-t-[#7A523B] bg-gradient-to-b from-[#FCF8F3] to-white') }}">
                                    <p class="text-[10px] font-extrabold uppercase tracking-[0.14em] {{ $isActive ? 'rounded-full bg-[#FEE2E2] px-2.5 py-0.5 text-[#B51F20]' : ($isPeak ? 'rounded-full bg-[#F59E0B]/20 px-2.5 py-0.5 text-[#FCD34D]' : 'text-[#8C7A6B]') }}">
                                        {{ $step['status'] }}
                                    </p>
                                    <h3 class="mt-2 font-display text-[15px] font-extrabold {{ $isPeak ? 'text-white' : 'text-[#2E1A0F]' }}">{{ $step['title'] }}</h3>
                                    <p class="mt-1 text-xs font-medium {{ $isPeak ? 'text-amber-100/85' : 'text-[#6B5B4E]' }}">{{ $step['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- BAGIAN 3: CHECKLIST 3 LEVEL BERKAS (DEEP WARM SCOUT COCOA ANCHOR) --}}
    <section class="relative overflow-hidden border-y border-[#4A2C1D] bg-gradient-to-br from-[#3B2114] via-[#2E190E] to-[#211109] text-white">
        <img src="{{ asset('images/gallery/seulawah-gerbang-utama.jpg') }}" alt="" aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-[0.11]">
        <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-[#F59E0B]/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/4 h-72 w-72 rounded-full bg-[#B51F20]/20 blur-3xl"></div>

        <div data-reveal class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="max-w-2xl">
                <p class="inline-flex rounded-full border border-[#F59E0B]/35 bg-[#F59E0B]/15 px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#FCD34D]">
                    Standar Jambore
                </p>
                <h2 class="mt-3 font-display text-2xl font-extrabold leading-tight tracking-[-0.025em] text-white sm:text-3xl">
                    Standar Kelengkapan Berkas
                </h2>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-3">
                <template x-for="(lvl, idx) in docLevels" :key="'dl-' + idx">
                    <button
                        type="button"
                        @click="docLevelIndex = idx"
                        class="lt4-press lt4-smooth-card flex cursor-pointer items-center gap-3 rounded-2xl border px-4 py-3.5 text-left"
                        :class="docLevelIndex === idx
                            ? 'border-[#F59E0B]/70 bg-gradient-to-b from-[#C82324] to-[#991B1B] text-white shadow-[0_14px_30px_-10px_rgba(181,31,32,0.7)]'
                            : 'border-white/15 bg-white/[0.08] text-amber-50 backdrop-blur-sm hover:border-[#F59E0B]/50 hover:bg-white/[0.14]'"
                    >
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl font-display text-xs font-extrabold" :class="docLevelIndex === idx ? 'bg-[#F59E0B] text-[#24130A]' : 'bg-white/15 text-[#FCD34D]'" x-text="lvl.step"></span>
                        <div class="min-w-0">
                            <span class="block truncate text-sm font-extrabold" x-text="lvl.label"></span>
                            <span class="block truncate text-[11px] font-semibold" :class="docLevelIndex === idx ? 'text-amber-100/90' : 'text-amber-100/70'" x-text="lvl.items.length + ' Dokumen Wajib'"></span>
                        </div>
                    </button>
                </template>
            </div>

            <template x-for="panel in [activeDocLevel]" :key="'dlp-' + docLevelIndex">
                <div class="lt4-fade-swap relative mt-5 overflow-hidden rounded-[26px] border border-white/15 bg-white p-6 text-[#2E1A0F] shadow-[0_28px_70px_-24px_rgba(0,0,0,0.55)] sm:p-8">
                    <div class="absolute inset-x-0 top-0 h-[3px]" style="background: linear-gradient(90deg, #B51F20 0%, #F59E0B 100%);"></div>
                    <span class="pointer-events-none absolute right-6 top-3 select-none font-display text-7xl font-black leading-none text-[#4A2C1D]/[0.05] sm:text-8xl" aria-hidden="true" x-text="panel.step"></span>

                    <div class="relative z-10">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <span class="inline-flex rounded-lg bg-[#B51F20] px-3 py-1 text-[11px] font-black uppercase tracking-wider text-white" x-text="panel.label"></span>
                                <p class="mt-2 text-sm font-medium text-[#5C4B3E]" x-text="panel.desc"></p>
                            </div>
                            <a href="{{ route('login') }}" class="lt4-press inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#B51F20] to-[#8F1718] px-5 py-2.5 text-xs font-black text-white shadow-sm hover:brightness-110">
                                <span>Unggah di Portal</span>
                                <i data-lucide="arrow-up-right" class="h-4 w-4 text-[#FCD34D]"></i>
                            </a>
                        </div>

                        <div class="mt-5 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                            <template x-for="item in panel.items" :key="item">
                                <div class="flex items-center gap-2.5 rounded-xl border border-[#BBF7D0]/80 bg-[#F0FDF4] px-4 py-3 text-xs font-bold text-[#14532D] sm:text-sm">
                                    <i data-lucide="check-circle-2" class="h-4 w-4 shrink-0 text-[#15803D]"></i>
                                    <span x-text="item"></span>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </section>

    {{-- BAGIAN 4: DOKUMEN WAJIB & TEMPLATE RESMI (HAIRLINE LIST ALA LAUNCHING LOGO BERANDA) --}}
    <section id="dokumen-template" class="scroll-mt-20 bg-gradient-to-b from-white via-[#FFF9F5] to-[#FDF3EB] py-14 sm:py-16">
        <div data-reveal class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#B51F20]">Berkas Unduhan</p>
                    <h2 class="mt-2 font-display text-2xl font-extrabold tracking-[-0.025em] text-[#2E1A0F] sm:text-3xl">
                        Dokumen Wajib &amp; Template Resmi
                    </h2>
                </div>
                <span class="self-start rounded-full border border-[#E7DDD3] bg-white px-4 py-1.5 text-xs font-extrabold text-[#4A2C1D] sm:self-auto">
                    {{ $templates->count() }} Berkas Siap Unduh
                </span>
            </div>

            <dl class="mt-7 divide-y divide-[#EFE6DC] border-y border-[#EFE6DC] bg-white/70">
                @foreach($templates as $idx => $tpl)
                    <div class="flex flex-col justify-between gap-4 px-3 py-4 transition hover:bg-white sm:flex-row sm:items-center sm:px-5">
                        <div class="flex min-w-0 items-center gap-4">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl font-display text-xs font-extrabold tabular-nums {{ $idx % 3 === 0 ? 'bg-[#4A2C1D] text-[#FCD34D]' : ($idx % 3 === 1 ? 'bg-[#B51F20] text-white' : 'bg-[#15803D] text-white') }}">
                                {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <div class="min-w-0">
                                <dt class="truncate font-display text-sm font-extrabold text-[#2E1A0F] sm:text-[15px]">{{ $tpl->title }}</dt>
                                <dd class="mt-0.5 text-xs font-medium text-[#6B5B4E]">
                                    <span class="font-bold uppercase tracking-wider text-[#8C5E44]">{{ $tpl->category }}</span>
                                    @if($tpl->description)
                                        <span> &middot; {{ $tpl->description }}</span>
                                    @endif
                                </dd>
                            </div>
                        </div>

                        <a href="{{ route('template.unduh', $tpl) }}" class="lt4-press inline-flex h-9 shrink-0 items-center justify-center gap-1.5 self-start rounded-full bg-[#3B2114] px-5 text-xs font-extrabold text-white transition hover:bg-[#B51F20] sm:self-auto">
                            <i data-lucide="download" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                            <span>Unduh</span>
                        </a>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- BAGIAN 5: FAQ SINGKAT PEMBINA (SOFT SEULAWAH SAGE-IVORY) --}}
    <section class="border-t border-[#DCE8DF] bg-gradient-to-b from-[#F1F7F3] via-[#F9FCF9] to-[#FAF7F3] py-14 sm:py-16">
        <div data-reveal class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-4">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#15803D]">Tanya Jawab</p>
                <h2 class="mt-2 font-display text-2xl font-extrabold tracking-[-0.025em] text-[#2E1A0F] sm:text-3xl">
                    Pertanyaan Umum Pembina
                </h2>
            </div>

            <div class="space-y-3 lg:col-span-8">
                @foreach([
                    ['q' => 'Bagaimana jika berkas 1 siswa belum sah saat verifikasi?', 'a' => 'Kwarcab tetap sah mengikuti LT-IV. Hanya peserta bersangkutan yang digantikan dari peserta cadangan pilihan Kwarcab.'],
                    ['q' => 'Apakah data bisa disimpan dulu sebelum dikirim final?', 'a' => 'Ya. Simpan setiap siswa sebagai draft terlebih dahulu, lalu tekan kirim final setelah seluruh berkas regu lengkap.'],
                    ['q' => 'Apakah foto dokumen dari HP perlu diperkecil manual?', 'a' => 'Tidak perlu. Portal otomatis mengompres foto di browser agar cepat dan hemat kuota di lapangan.'],
                    ['q' => 'Kapan nomor urut dan kapling tenda diterbitkan?', 'a' => 'Nomor urut terbit setelah verifikasi berkas selesai; nomor kapling dan kit peserta diberikan saat daftar ulang hari-H.'],
                ] as $i => $faq)
                    <div class="overflow-hidden rounded-2xl border border-[#D3E5D8] bg-white shadow-xs">
                        <button type="button" @click="openFaq = openFaq === {{ $i }} ? null : {{ $i }}" class="flex w-full cursor-pointer items-center justify-between gap-4 px-5 py-4 text-left">
                            <span class="font-display text-sm font-extrabold text-[#2E1A0F]">{{ $faq['q'] }}</span>
                            <i data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-[#15803D] transition-transform duration-200" :class="openFaq === {{ $i }} ? 'rotate-180' : ''"></i>
                        </button>
                        <div x-show="openFaq === {{ $i }}" x-cloak class="border-t border-[#E6F1E9] px-5 pb-4 pt-3 text-xs font-medium leading-relaxed text-[#475569] sm:text-sm">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    function lt4Pendaftaran() {
        return {
            docLevelIndex: 0,
            openFaq: 0,
            docLevels: [
                {
                    step: '01',
                    label: 'Level Kwarcab',
                    desc: 'Dokumen resmi tingkat Kwartir Cabang sebagai dasar keikutsertaan kontingen.',
                    items: [
                        'Form Kesediaan Kwartir Cabang',
                        'Surat Pengantar Resmi dari Kwarcab',
                        'Surat Tugas Operator / Kontingen Cabang',
                    ],
                },
                {
                    step: '02',
                    label: 'Regu & Pembina',
                    desc: 'Dokumen penetapan regu perwakilan serta identitas Pembina Pendamping Putra & Putri.',
                    items: [
                        'SK Penetapan Regu Juara LT-III / Perwakilan',
                        'Surat Keterangan Asal Sekolah / Gugus Depan',
                        'Biodata & KTA Pembina Pendamping (Pa & Pi)',
                        'Surat Tugas & Surat Sehat Pembina Pendamping',
                    ],
                },
                {
                    step: '03',
                    label: 'Per Peserta',
                    desc: '8 berkas wajib per anggota regu (inti dan cadangan) sesuai standar Jambore.',
                    items: [
                        'Pas Foto Seragam Pramuka Terbaru',
                        'Akta Kelahiran (Validasi Usia Otomatis)',
                        'Kartu Pelajar / Surat Keterangan Aktif',
                        'KTA Gerakan Pramuka',
                        'Kartu BPJS / Jaminan Kesehatan Aktif',
                        'Surat Keterangan Sehat Dokter',
                        'Surat Izin Orang Tua / Wali',
                        'Formulir Biodata Peserta Resmi',
                    ],
                },
            ],
            get activeDocLevel() {
                return this.docLevels[this.docLevelIndex] || this.docLevels[0];
            },
        };
    }
</script>
@endpush
