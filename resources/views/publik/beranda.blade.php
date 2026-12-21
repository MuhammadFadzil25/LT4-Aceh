@extends('layouts.layout')
@section('title', 'LT4-Aceh | Beranda')


@section('content')

<div x-data="lt4Landing()" x-init="init()" class="bg-white">

    {{-- HERO: RATA TENGAH (LOMBA TINGKAT IV -> LOKASI -> COUNTDOWN -> STATS -> 3 LOGO) --}}
    <section class="relative flex min-h-[590px] items-center justify-center overflow-hidden bg-[#24130A] sm:min-h-[640px]">
        <template x-for="(slide, idx) in heroSlides" :key="idx">
            <div class="absolute inset-0 transform-gpu transition-[opacity,transform] duration-[1200ms] ease-out"
                :class="heroIndex === idx ? 'opacity-100 scale-[1.03] z-0' : 'opacity-0 scale-100 pointer-events-none'">
                <img :src="slide.image" :alt="slide.caption" class="h-full w-full object-cover object-center">
            </div>
        </template>

        <div class="absolute inset-0 z-10" style="background: linear-gradient(180deg, rgba(36, 19, 10, 0.82) 0%, rgba(54, 30, 18, 0.64) 58%, rgba(74, 44, 29, 0.34) 84%, rgba(255, 255, 255, 0.98) 100%);"></div>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 z-10 h-32 bg-gradient-to-t from-white via-white/70 to-transparent"></div>
        <div class="pointer-events-none absolute -right-20 top-10 z-10 h-72 w-72 rounded-full bg-[#F59E0B]/22 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-24 top-1/4 z-10 h-72 w-72 rounded-full bg-[#B51F20]/22 blur-3xl"></div>

        <div class="relative z-20 mx-auto flex max-w-4xl flex-col items-center px-4 py-12 text-center sm:px-6 sm:py-16 lg:py-20">

            <h1 class="font-display text-4xl font-extrabold leading-[1.06] tracking-tight text-white sm:text-5xl lg:text-[3.75rem]">
                <span class="block">Lomba Tingkat IV</span>
                <span class="relative inline-block">
                    <span class="relative z-10 bg-gradient-to-r from-[#FDE047] via-[#F59E0B] to-[#FB923C] bg-clip-text text-transparent drop-shadow-[0_4px_14px_rgba(0,0,0,0.4)]">
                        LT4Aceh
                    </span>

                    {{-- Coretan Kuas Cat Natural (Polished LT-4 Merah -> Emas -> Hijau Kwarda Aceh) --}}
                    <svg
                        class="pointer-events-none relative z-0 mx-auto -mt-4 h-6 w-[114%] -ml-[7%] max-w-[340px] sm:h-7"
                        viewBox="0 0 360 32"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                        aria-hidden="true"
                    >
                        <defs>
                            <linearGradient id="lt4BrushGrad" x1="0" y1="16" x2="360" y2="16" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#B51F20" />
                                <stop offset="45%" stop-color="#F59E0B" />
                                <stop offset="100%" stop-color="#16A34A" />
                            </linearGradient>
                        </defs>
                        {{-- Badan utama sapuan kuas --}}
                        <path
                            d="M14 19.5C72 9.5 198 6.5 344 13.8C349 14.1 352 16.4 347 18.2C341 20.1 325 18.5 316 20.4C226 14.5 92 17.5 24 25.5C15 26.5 6 22.8 14 19.5Z"
                            fill="url(#lt4BrushGrad)"
                        />
                        {{-- Serat bulu kuas ujung kiri & kanan --}}
                        <path d="M2 23.8C18 19.8 38 17.2 66 15.2" stroke="#B51F20" stroke-width="2.1" stroke-linecap="round" opacity="0.85" />
                        <path d="M312 11.4C334 11.8 349 13.1 358 15.1" stroke="#22C55E" stroke-width="2" stroke-linecap="round" opacity="0.85" />
                        <path d="M324 20.8C340 20.2 351 19.4 357 18.4" stroke="#FACC15" stroke-width="1.6" stroke-linecap="round" opacity="0.75" />
                        <path d="M38 25.8C136 19.6 244 17.4 330 22.2" stroke="#FDE047" stroke-width="1.8" stroke-linecap="round" opacity="0.65" />
                    </svg>
                </span>
            </h1>

            {{-- 2. Lokasi: Dari Pengaturan Event Aktif (Padding Top ditambah agar berjarak nyaman dari kuas cat) --}}
            <div class="pt-3 sm:pt-4">
                <div class="inline-flex items-center gap-2 rounded-full border border-[#F59E0B]/50 bg-[#F59E0B]/20 px-4 py-1.5 text-xs font-extrabold uppercase tracking-[0.14em] text-[#FDE68A] backdrop-blur-md sm:text-sm">
                    <i data-lucide="map-pin" class="h-4 w-4 text-[#F59E0B]"></i>
                    <span>{{ $activeEvent->location }}</span>
                </div>
            </div>

            {{-- 3. Countdown (Tanpa Background Kotak, Hanya Divider + Angka Lebih Besar) --}}
            <div class="mt-7 w-full max-w-2xl">
                <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-amber-100/90 sm:text-sm">
                    Hitung Mundur Pelaksanaan · {{ $countdownLabel }}
                </p>

                <div class="mt-3 grid grid-cols-[1fr_auto_1fr_auto_1fr_auto_1fr] items-center text-center">
                    <div class="px-1.5 py-1 sm:px-4">
                        <p class="font-display text-4xl font-extrabold leading-none tracking-[-0.04em] tabular-nums text-white drop-shadow-[0_6px_18px_rgba(0,0,0,0.35)] sm:text-6xl lg:text-[4.25rem]" x-text="countdown.days">00</p>
                        <p class="mt-2.5 text-[11px] font-extrabold uppercase tracking-[0.18em] text-amber-100/85 sm:text-xs">Hari</p>
                    </div>

                    <div class="-mt-5 flex flex-col items-center justify-center gap-2 px-1 sm:-mt-6 sm:gap-3 sm:px-2" aria-hidden="true">
                        <span class="h-1.5 w-1.5 rounded-full bg-white/55 ring-1 ring-white/20 backdrop-blur-sm sm:h-2 sm:w-2"></span>
                        <span class="h-1.5 w-1.5 rounded-full bg-white/55 ring-1 ring-white/20 backdrop-blur-sm sm:h-2 sm:w-2"></span>
                    </div>

                    <div class="px-1.5 py-1 sm:px-4">
                        <p class="font-display text-4xl font-extrabold leading-none tracking-[-0.04em] tabular-nums text-white drop-shadow-[0_6px_18px_rgba(0,0,0,0.35)] sm:text-6xl lg:text-[4.25rem]" x-text="countdown.hours">00</p>
                        <p class="mt-2.5 text-[11px] font-extrabold uppercase tracking-[0.18em] text-amber-100/85 sm:text-xs">Jam</p>
                    </div>

                    <div class="-mt-5 flex flex-col items-center justify-center gap-2 px-1 sm:-mt-6 sm:gap-3 sm:px-2" aria-hidden="true">
                        <span class="h-1.5 w-1.5 rounded-full bg-white/55 ring-1 ring-white/20 backdrop-blur-sm sm:h-2 sm:w-2"></span>
                        <span class="h-1.5 w-1.5 rounded-full bg-white/55 ring-1 ring-white/20 backdrop-blur-sm sm:h-2 sm:w-2"></span>
                    </div>

                    <div class="px-1.5 py-1 sm:px-4">
                        <p class="font-display text-4xl font-extrabold leading-none tracking-[-0.04em] tabular-nums text-white drop-shadow-[0_6px_18px_rgba(0,0,0,0.35)] sm:text-6xl lg:text-[4.25rem]" x-text="countdown.minutes">00</p>
                        <p class="mt-2.5 text-[11px] font-extrabold uppercase tracking-[0.18em] text-amber-100/85 sm:text-xs">Menit</p>
                    </div>

                    <div class="-mt-5 flex flex-col items-center justify-center gap-2 px-1 sm:-mt-6 sm:gap-3 sm:px-2" aria-hidden="true">
                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-[#FCD34D]/85 ring-1 ring-[#FCD34D]/30 sm:h-2 sm:w-2"></span>
                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-[#FCD34D]/85 ring-1 ring-[#FCD34D]/30 sm:h-2 sm:w-2"></span>
                    </div>

                    <div class="px-1.5 py-1 sm:px-4">
                        <p class="font-display text-4xl font-extrabold leading-none tracking-[-0.04em] tabular-nums text-[#FCD34D] drop-shadow-[0_6px_18px_rgba(0,0,0,0.35)] sm:text-6xl lg:text-[4.25rem]" x-text="countdown.seconds">00</p>
                        <p class="mt-2.5 text-[11px] font-extrabold uppercase tracking-[0.18em] text-[#FDE68A] sm:text-xs">Detik</p>
                    </div>
                </div>
            </div>

            {{-- 3b. Dual CTA Hero (Seimbang: Daftar Sekarang & Buat Twibbon) --}}
            <div class="mt-6 flex w-full max-w-md flex-col items-center justify-center gap-3 sm:max-w-none sm:flex-row sm:gap-4">
                <a
                    href="{{ route('pendaftaran') }}"
                    class="lt4-press inline-flex w-full items-center justify-center gap-2 rounded-full bg-gradient-to-b from-[#F59E0B] to-[#D97706] px-7 py-3.5 text-sm font-black text-[#24130A] shadow-[inset_0_1px_0_rgba(255,255,255,0.45),0_14px_30px_-10px_rgba(245,158,11,0.55)] transition hover:-translate-y-0.5 hover:brightness-105 active:scale-[0.98] sm:w-auto sm:min-w-[205px]"
                >
                    <i data-lucide="user-round-check" class="h-4 w-4"></i>
                    <span>Daftar Sekarang</span>
                </a>

                <button
                    type="button"
                    @click="openTwibbonModal()"
                    class="lt4-press inline-flex w-full items-center justify-center gap-2 rounded-full border border-white/30 bg-white/15 px-7 py-3.5 text-sm font-black text-white shadow-lg backdrop-blur-md transition hover:-translate-y-0.5 hover:border-[#FCD34D]/70 hover:bg-white/25 active:scale-[0.98] sm:w-auto sm:min-w-[205px]"
                >
                    <i data-lucide="sparkles" class="h-4 w-4 text-[#FCD34D]"></i>
                    <span>Buat Twibbon</span>
                </button>
            </div>

            {{-- 4. Baris 4 Logo Resmi (Kapsul putih bersih menyambung ke gradasi putih bawah hero) --}}
            <div class="mt-4 mb-8 inline-flex flex-wrap items-center justify-center gap-4 rounded-full border border-[#DFCBB8] bg-white/95 px-7 py-3 shadow-[0_14px_34px_-12px_rgba(46,26,15,0.18)] backdrop-blur-md sm:mt-6 sm:gap-6 sm:px-10">
                <img src="{{ asset('images/logos/logo-kwarnas-pramuka.png') }}" alt="Logo Kwarnas" class="h-10 w-10 object-contain sm:h-11 sm:w-11">
                <span class="h-7 w-[1.5px] rounded-full bg-[#5B3A29]/25"></span>
                <img src="{{ asset('images/logos/logo-gerakan-pramuka-tunas-kelapa.svg') }}" alt="Tunas Kelapa" class="h-10 w-10 object-contain sm:h-11 sm:w-11">
                <span class="h-7 w-[1.5px] rounded-full bg-[#5B3A29]/25"></span>
                <img src="{{ asset('images/logos/logo-kwarda-aceh.png') }}" alt="Logo Kwarda Aceh" class="h-10 w-10 object-contain sm:h-11 sm:w-11">
                <span class="h-7 w-[1.5px] rounded-full bg-[#5B3A29]/25"></span>
                <img src="{{ asset('images/logos/logo-wosm-scout-2024.svg') }}" alt="WOSM Scout" class="h-10 w-10 object-contain sm:h-11 sm:w-11">
            </div>
        </div>
    </section>

    {{-- SECTION 1: LAUNCHING LOGO RESMI LT-IV ACEH 2027 (WARM BLUSH GRADIENT) --}}
    <section id="launching-logo" class="relative overflow-hidden bg-gradient-to-b from-white via-[#FFF9F5] to-[#FDF3EB] py-16 sm:py-20">
        <div class="pointer-events-none absolute -right-24 top-8 h-72 w-72 rounded-full bg-[#B51F20]/[0.06] blur-3xl"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
                {{-- Kiri: Interactive Museum Pedestal --}}
                <div data-reveal class="lg:col-span-5">
                    <div
                        class="relative overflow-hidden rounded-[28px] border p-6 text-center shadow-[0_24px_60px_-32px_rgba(46,26,15,0.22)] transition-colors duration-300 sm:p-8"
                        :class="logoPreviewBg === 'dark'
                            ? 'border-[#4A2C1D] bg-gradient-to-br from-[#2B170D] via-[#3B2114] to-[#24130A]'
                            : (logoPreviewBg === 'light'
                                ? 'border-[#E7DDD3] bg-white'
                                : 'border-[#EBCFC2] bg-gradient-to-br from-[#FDEEE7] via-[#FFF9F2] to-white')"
                    >
                        <div class="lt4-dot-grid pointer-events-none absolute inset-0 transition-opacity duration-300" :class="logoPreviewBg === 'dark' ? 'opacity-10' : 'opacity-60'"></div>
                        <div class="pointer-events-none absolute -right-12 -top-12 h-40 w-40 rounded-full bg-[#B51F20]/10 blur-3xl"></div>
                        <div class="pointer-events-none absolute -bottom-12 -left-12 h-40 w-40 rounded-full bg-[#F59E0B]/12 blur-3xl"></div>

                        {{-- Concentric Subtle Showcase Ring --}}
                        <span
                            class="pointer-events-none absolute left-1/2 top-1/2 h-56 w-56 -translate-x-1/2 -translate-y-1/2 rounded-full border transition-colors duration-300 sm:h-64 sm:w-64"
                            :class="logoPreviewBg === 'dark' ? 'border-white/10' : 'border-[#B51F20]/15'"
                            aria-hidden="true"
                        ></span>

                        {{-- Logo Showcase --}}
                        <div class="relative flex items-center justify-center py-9 sm:py-11">
                            <img
                                src="{{ asset('images/logos/logo-lt4.png') }}"
                                alt="Logo Resmi Lomba Tingkat IV Aceh 2027"
                                class="h-44 w-auto transform-gpu object-contain transition-[transform,filter] duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] hover:scale-[1.03] sm:h-52"
                                :class="logoPreviewBg === 'dark' ? 'brightness-0 invert drop-shadow-[0_12px_28px_rgba(0,0,0,0.45)]' : 'drop-shadow-[0_14px_28px_rgba(181,31,32,0.16)]'"
                            >
                        </div>

                        {{-- Bar Kontrol: Palet Resmi & Switcher Latar Pratinjau --}}
                        <div class="relative flex items-center justify-between gap-3 rounded-full border border-[#E7DDD3]/90 bg-white/95 px-4 py-2 shadow-xs backdrop-blur-sm">
                            <div class="flex items-center gap-1.5" aria-label="Palet warna resmi LT-IV Aceh">
                                <span class="h-2.5 w-2.5 rounded-full bg-[#4A2C1D] ring-1 ring-black/10" title="Cokelat Pramuka #4A2C1D"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-[#B51F20] ring-1 ring-black/10" title="Merah Penggalang #B51F20"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-[#F59E0B] ring-1 ring-black/10" title="Emas Kwarda #F59E0B"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-[#15803D] ring-1 ring-black/10" title="Hijau Aceh #15803D"></span>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#6B5B4E]" x-text="logoPreviewBg === 'dark' ? 'Gelap' : (logoPreviewBg === 'light' ? 'Putih' : 'Krem')"></span>
                                <div class="flex items-center gap-1.5" role="group" aria-label="Pilih latar pratinjau logo">
                                <button
                                    type="button"
                                    @click="logoPreviewBg = 'warm'"
                                    aria-label="Latar Krem"
                                    title="Latar Krem"
                                    class="lt4-press h-5 w-5 cursor-pointer rounded-full border border-[#D8C9BA] bg-gradient-to-br from-[#F6EFE8] to-[#EFE4D7] transition"
                                    :class="logoPreviewBg === 'warm' ? 'ring-2 ring-[#B51F20] ring-offset-1' : 'opacity-75 hover:opacity-100'"
                                ></button>
                                <button
                                    type="button"
                                    @click="logoPreviewBg = 'light'"
                                    aria-label="Latar Putih"
                                    title="Latar Putih"
                                    class="lt4-press h-5 w-5 cursor-pointer rounded-full border border-slate-300 bg-white transition"
                                    :class="logoPreviewBg === 'light' ? 'ring-2 ring-[#B51F20] ring-offset-1' : 'opacity-75 hover:opacity-100'"
                                ></button>
                                <button
                                    type="button"
                                    @click="logoPreviewBg = 'dark'"
                                    aria-label="Latar Gelap (Versi Putih)"
                                    title="Latar Gelap (Versi Putih)"
                                    class="lt4-press h-5 w-5 cursor-pointer rounded-full border border-[#24130A] bg-[#3B2114] transition"
                                    :class="logoPreviewBg === 'dark' ? 'ring-2 ring-[#B51F20] ring-offset-1' : 'opacity-75 hover:opacity-100'"
                                ></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kanan: Narasi Editorial & Daftar Filosofi Hairline --}}
                <div data-reveal data-reveal-delay="1" class="lg:col-span-7">

                    <h2 class="mt-3 font-display text-2xl font-extrabold tracking-[-0.025em] text-[#2E1A0F] sm:text-3xl lg:text-[2.25rem] lg:leading-[1.15]">
                        Logo Resmi Lomba Tingkat IV <span class="text-[#B51F20]">Aceh 2027</span>
                    </h2>

                    <p class="mt-3 max-w-2xl text-sm font-medium leading-relaxed text-[#6B5B4E] sm:text-[15px]">
                        Diperkenalkan secara resmi oleh Kwartir Daerah Gerakan Pramuka Aceh sebagai identitas tunggal seluruh kegiatan, atribut regu, publikasi, dan dokumen menuju LT-V Nasional.
                    </p>

                    <dl class="mt-6 divide-y divide-[#EFE6DC] border-y border-[#EFE6DC]">
                        <div class="-mx-3 flex items-start gap-4 rounded-xl px-3 py-3.5 transition hover:bg-white/80">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-[#4A2C1D] font-display text-[11px] font-extrabold tabular-nums text-[#FCD34D]">01</span>
                            <div class="flex flex-col gap-0.5 sm:flex-row sm:items-baseline sm:gap-2">
                                <dt class="font-display text-sm font-extrabold text-[#2E1A0F] sm:w-48 sm:shrink-0">Monogram Geometris LT4</dt>
                                <dd class="text-sm font-medium text-[#6B5B4E]">Bentuk saling mengait melambangkan sinergi 23 Kwarcab se-Aceh.</dd>
                            </div>
                        </div>
                        <div class="-mx-3 flex items-start gap-4 rounded-xl px-3 py-3.5 transition hover:bg-white/80">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-[#B51F20] font-display text-[11px] font-extrabold tabular-nums text-white">02</span>
                            <div class="flex flex-col gap-0.5 sm:flex-row sm:items-baseline sm:gap-2">
                                <dt class="font-display text-sm font-extrabold text-[#2E1A0F] sm:w-48 sm:shrink-0">Merah Penggalang</dt>
                                <dd class="text-sm font-medium text-[#6B5B4E]">Warna utama identitas LT-IV menegaskan keberanian dan sportivitas regu.</dd>
                            </div>
                        </div>
                        <div class="-mx-3 flex items-start gap-4 rounded-xl px-3 py-3.5 transition hover:bg-white/80">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-[#15803D] font-display text-[11px] font-extrabold tabular-nums text-white">03</span>
                            <div class="flex flex-col gap-0.5 sm:flex-row sm:items-baseline sm:gap-2">
                                <dt class="font-display text-sm font-extrabold text-[#2E1A0F] sm:w-48 sm:shrink-0">Edisi 2027 Kwarda Aceh</dt>
                                <dd class="text-sm font-medium text-[#6B5B4E]">Penanda resmi seluruh atribut regu, publikasi, dan jalan menuju LT-V Nasional.</dd>
                            </div>
                        </div>
                    </dl>

                </div>
            </div>
        </div>
    </section>


    {{-- SECTION 2: KONTINGEN ACEH & TARGET LT-V NASIONAL (WARM SAND-GOLD) --}}
    <section class="border-y border-[#E6D5C3] bg-gradient-to-b from-[#F4E7D8] via-[#FAF3EA] to-[#FDF9F4] py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Split Editorial Header --}}
            <div data-reveal class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div class="max-w-2xl">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#8C5E44]">
                        Kwarda Aceh &middot; Menuju LT-V Nasional
                    </p>
                    <h2 class="mt-2 font-display text-2xl font-extrabold leading-tight tracking-[-0.025em] text-[#2E1A0F] sm:text-3xl lg:text-4xl">
                        Memperebutkan Tiket Menuju <span class="text-[#B51F20]">LT-V Nasional</span>
                    </h2>
                    <p class="mt-2 text-sm font-medium leading-relaxed text-[#6B5B4E] sm:text-base">
                        Regu Putra &amp; Putri terbaik dari 23 kabupaten/kota di Aceh akan membawa nama Provinsi Aceh ke panggung <strong class="font-bold text-[#2E1A0F]">Lomba Tingkat V Nasional</strong>.
                    </p>
                </div>

            </div>

            {{-- Unified White Editorial Metric Deck --}}
            <div data-reveal data-reveal-delay="1" class="lt4-card-elevated mt-8 overflow-hidden rounded-[24px] border border-[#E6D5C3] bg-white">
                <div class="grid grid-cols-2 divide-y divide-[#EFE6DC] sm:divide-y-0 lg:grid-cols-4 lg:divide-x">
                    <div class="bg-gradient-to-b from-[#F9F1E8] via-white to-white px-6 py-6 transition hover:from-[#F4E8DA] sm:px-7">
                        <span class="block h-[2.5px] w-7 rounded-full bg-[#4A2C1D]"></span>
                        <p class="mt-3 font-display text-4xl font-extrabold leading-none tracking-[-0.04em] tabular-nums text-[#2E1A0F] sm:text-[2.75rem]">{{ $stats['kwarcabs_count'] }}</p>
                        <p class="mt-2.5 text-sm font-extrabold text-[#2E1A0F]">Kabupaten / Kota</p>
                        <p class="mt-0.5 text-xs font-medium text-[#6B5B4E]">{{ $stats['kota_count'] }} Kota &amp; {{ $stats['kabupaten_count'] }} Kabupaten</p>
                    </div>

                    <div class="bg-gradient-to-b from-[#FEF2F2] via-white to-white px-6 py-6 transition hover:from-[#FDE8E8] sm:px-7">
                        <span class="block h-[2.5px] w-7 rounded-full bg-[#B51F20]"></span>
                        <p class="mt-3 font-display text-4xl font-extrabold leading-none tracking-[-0.04em] tabular-nums text-[#B51F20] sm:text-[2.75rem]">{{ $stats['teams_count'] }}</p>
                        <p class="mt-2.5 text-sm font-extrabold text-[#2E1A0F]">Regu Peserta</p>
                        <p class="mt-0.5 text-xs font-medium text-[#6B5B4E]">{{ $stats['teams_putra_count'] }} Putra &amp; {{ $stats['teams_putri_count'] }} Putri</p>
                    </div>

                    <div class="bg-gradient-to-b from-[#ECFDF5] via-white to-white px-6 py-6 transition hover:from-[#DCFCE7] sm:px-7">
                        <span class="block h-[2.5px] w-7 rounded-full bg-[#15803D]"></span>
                        <p class="mt-3 font-display text-4xl font-extrabold leading-none tracking-[-0.04em] tabular-nums text-[#15803D] sm:text-[2.75rem]">{{ $stats['competitions_count'] }}</p>
                        <p class="mt-2.5 text-sm font-extrabold text-[#2E1A0F]">Mata Lomba</p>
                        <p class="mt-0.5 text-xs font-medium text-[#6B5B4E]">4 Hari &middot; {{ $eventDateRange }}</p>
                    </div>

                    <div class="bg-gradient-to-b from-[#FFFBEB] via-white to-white px-6 py-6 transition hover:from-[#FEF3C7] sm:px-7">
                        <span class="block h-[2.5px] w-7 rounded-full bg-[#D97706]"></span>
                        <div class="mt-3 flex items-baseline gap-2">
                            <p class="font-display text-4xl font-extrabold leading-none tracking-[-0.04em] tabular-nums text-[#B45309] sm:text-[2.75rem]">2</p>
                            <span class="rounded-full bg-[#FEF3C7] px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-[#92400E]">Putra &amp; Putri</span>
                        </div>
                        <p class="mt-2.5 text-sm font-extrabold text-[#2E1A0F]">Tiket LT-V Nasional</p>
                        <p class="mt-0.5 text-xs font-medium text-[#6B5B4E]">Juara Utama Putra &amp; Putri</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- SECTION TIMELINE KLASIK MENYAMPING (DESEMBER 2026 - APRIL 2027) --}}
    @php
        $timelineSteps = [
            [
                'num' => '01',
                'period' => 'Des 2026',
                'status' => 'Berjalan',
                'tone' => 'active',
                'title' => 'Rilis Juknis',
                'desc' => 'Akun Kwarcab & Guide Book',
            ],
            [
                'num' => '02',
                'period' => 'Jan – Feb 2027',
                'status' => 'Berikutnya',
                'tone' => 'normal',
                'title' => 'Pendaftaran',
                'desc' => '23 Kwarcab · 8 Inti + 2 Cad',
            ],
            [
                'num' => '03',
                'period' => 'Awal Mar 2027',
                'status' => 'Terjadwal',
                'tone' => 'normal',
                'title' => 'Verifikasi Tahap 1',
                'desc' => 'Seleksi Berkas & Kunci Mutlak',
            ],
            [
                'num' => '04',
                'period' => 'Akhir Mar 2027',
                'status' => 'Terjadwal',
                'tone' => 'normal',
                'title' => 'Kapling & SIM-T',
                'desc' => 'Nomor Urut, Tenda & Uji Juri',
            ],
            [
                'num' => '05',
                'period' => '4 – 8 Apr 2027',
                'status' => 'Puncak Acara',
                'tone' => 'peak',
                'title' => 'Pelaksanaan LT-IV',
                'desc' => 'Seulawah Scout Camp, Pidie',
            ],
        ];
    @endphp
    <section class="bg-gradient-to-b from-white via-[#FFFDFB] to-[#FAF4EC]/70 py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header Editorial Timeline --}}
            <div class="flex items-end justify-between gap-4">
                <div>
                    <h2 class="mt-2 font-display text-2xl font-extrabold tracking-[-0.025em] text-[#2E1A0F] sm:text-3xl">
                        Timeline LT-IV Aceh
                    </h2>
                </div>

                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2 lg:hidden">
                        <button type="button" @click="$refs.timelineTrack.scrollBy({ left: -260, behavior: 'smooth' })" class="lt4-press flex h-9 w-9 items-center justify-center rounded-xl border border-[#DFD2C5] bg-white text-[#4A2C1D] shadow-xs transition hover:bg-[#4A2C1D] hover:text-white" aria-label="Geser timeline ke kiri">
                            <i data-lucide="chevron-left" class="h-4 w-4"></i>
                        </button>
                        <button type="button" @click="$refs.timelineTrack.scrollBy({ left: 260, behavior: 'smooth' })" class="lt4-press flex h-9 w-9 items-center justify-center rounded-xl border border-[#DFD2C5] bg-white text-[#4A2C1D] shadow-xs transition hover:bg-[#4A2C1D] hover:text-white" aria-label="Geser timeline ke kanan">
                            <i data-lucide="chevron-right" class="h-4 w-4"></i>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Horizontal Classic Track --}}
            <div data-reveal x-ref="timelineTrack" class="mt-10 overflow-x-auto pb-3 scroll-smooth snap-x snap-mandatory lg:overflow-visible lg:pb-0">
                <div class="relative min-w-[1080px] lg:min-w-0">
                    {{-- Garis Rel Horizontal Klasik Presisi di Tengah Medali --}}
                    <div class="pointer-events-none absolute left-[10%] right-[10%] top-[44px] h-[2px] bg-[#E7DDD3]">
                        <span class="absolute -left-1 top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-[#4A2C1D]"></span>
                        <div class="h-full w-1/4 rounded-full bg-gradient-to-r from-[#4A2C1D] via-[#B51F20] to-[#F59E0B]"></div>
                        <span class="absolute -right-1 top-1/2 h-2 w-2 -translate-y-1/2 rounded-full bg-[#D97706]"></span>
                    </div>

                    <div class="grid grid-cols-5 items-stretch gap-4">
                        @foreach($timelineSteps as $step)
                            @php
                                $isActive = $step['tone'] === 'active';
                                $isPeak = $step['tone'] === 'peak';
                            @endphp
                            <div class="group relative flex h-full flex-col items-center snap-center text-center">
                                {{-- Atas Garis: Periode Bulan --}}
                                <p class="text-[11px] font-extrabold uppercase tracking-[0.14em] {{ $isPeak ? 'text-[#B45309]' : ($isActive ? 'text-[#B51F20]' : 'text-[#6B5B4E]') }}">
                                    {{ $step['period'] }}
                                </p>

                                {{-- Pada Garis: Medali Nomor Klasik --}}
                                <div class="relative z-10 mt-2 flex h-11 w-11 items-center justify-center rounded-full font-display text-sm font-extrabold transition duration-300 group-hover:scale-105 {{ $isActive ? 'bg-[#B51F20] text-white ring-4 ring-[#B51F20]/15 shadow-[0_10px_24px_-6px_rgba(181,31,32,0.45)]' : ($isPeak ? 'bg-[#2E1A0F] text-[#FCD34D] ring-4 ring-[#F59E0B]/25 shadow-[0_10px_24px_-6px_rgba(217,119,6,0.38)]' : 'border-2 border-[#C8B6A6] bg-white text-[#4A2C1D] ring-4 ring-white group-hover:border-[#B51F20]') }}">
                                    {{ $step['num'] }}
                                </div>

                                {{-- Penghubung Vertikal Halus --}}
                                <div class="h-4 w-px {{ $isPeak ? 'bg-[#D97706]/55' : ($isActive ? 'bg-[#B51F20]/45' : 'bg-[#DFD2C5]') }}"></div>

                                {{-- Bawah Garis: Kartu Klasik Minim Kata & Tinggi Seragam --}}
                                <div class="lt4-card-elevated lt4-smooth-card flex w-full flex-1 flex-col items-center justify-center rounded-2xl border border-t-[3px] px-4.5 py-5 group-hover:-translate-y-0.5 group-hover:shadow-md {{ $isPeak ? 'border-[#F59E0B]/45 border-t-[#F59E0B] bg-gradient-to-b from-[#3B2114] to-[#24130A] text-white' : ($isActive ? 'border-[#F3BFC0] border-t-[#B51F20] bg-gradient-to-b from-[#FFF5F5] to-white' : 'border-[#E7DDD3] border-t-[#7A523B] bg-gradient-to-b from-[#FCF8F3] to-white') }}">
                                    <p class="inline-flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-[0.14em] {{ $isActive ? 'rounded-full bg-[#FEE2E2] px-2.5 py-0.5 text-[#B51F20]' : ($isPeak ? 'rounded-full bg-[#F59E0B]/20 px-2.5 py-0.5 text-[#FCD34D]' : 'text-[#8C7A6B]') }}">
                                        @if($isActive || $isPeak)
                                            <span class="h-1.5 w-1.5 rounded-full {{ $isActive ? 'animate-pulse bg-[#B51F20]' : 'bg-[#F59E0B]' }}"></span>
                                        @endif
                                        <span>{{ $step['status'] }}</span>
                                    </p>
                                    <h3 class="mt-2 font-display text-[15px] font-extrabold leading-snug {{ $isPeak ? 'text-white' : 'text-[#2E1A0F]' }}">
                                        {{ $step['title'] }}
                                    </h3>
                                    <p class="mt-1 text-xs font-medium {{ $isPeak ? 'text-amber-100/85' : 'text-[#6B5B4E]' }}">
                                        {{ $step['desc'] }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- SECTION 4: ALUR TERPADU LT-IV (DEEP WARM SCOUT COCOA ANCHOR) --}}
    <section class="relative overflow-hidden border-y border-[#4A2C1D] bg-gradient-to-br from-[#3B2114] via-[#2E190E] to-[#211109] text-white">
        <img
            src="{{ asset('images/gallery/seulawah-drone-panorama.jpg') }}"
            alt=""
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-[0.11]"
        >
        <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-[#F59E0B]/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/4 h-72 w-72 rounded-full bg-[#B51F20]/20 blur-3xl"></div>

        <div data-reveal class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div class="max-w-2xl">
                    <h2 class="mt-3 font-display text-2xl font-extrabold leading-tight tracking-[-0.025em] text-white sm:text-4xl">
                        4 Tahapan Untuk LT-IV Aceh 2027
                    </h2>
                </div>
            </div>

            {{-- CONNECTED CLICK-ONLY STEPPER --}}
            <div class="mt-9">
                <div class="relative mb-5 hidden h-1.5 overflow-hidden rounded-full bg-white/15 sm:block">
                    <div
                        class="h-full rounded-full transition-all duration-300"
                        style="background: linear-gradient(90deg, #B51F20 0%, #F59E0B 55%, #FDE047 100%);"
                        :style="'width: ' + ((alurIndex + 1) * 25) + '%; background: linear-gradient(90deg, #B51F20 0%, #F59E0B 55%, #FDE047 100%);'"
                    ></div>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <template x-for="(step, idx) in alurSteps" :key="'alur-'+idx">
                        <button
                            type="button"
                            @click="alurIndex = idx"
                            class="lt4-press lt4-smooth-card flex cursor-pointer items-center gap-3 rounded-2xl border px-3.5 py-3.5 text-left active:scale-[0.98] sm:px-4"
                            :class="alurIndex === idx
                                ? 'border-[#F59E0B]/70 bg-gradient-to-b from-[#C82324] to-[#991B1B] text-white shadow-[0_14px_30px_-10px_rgba(181,31,32,0.7)]'
                                : 'border-white/15 bg-white/[0.08] text-amber-50 backdrop-blur-sm hover:border-[#F59E0B]/50 hover:bg-white/[0.14]'"
                        >
                            <span
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl font-display text-xs font-extrabold transition"
                                :class="alurIndex === idx ? 'bg-[#F59E0B] text-[#24130A]' : 'bg-white/15 text-[#FCD34D]'"
                                x-text="step.step"
                            ></span>
                            <div class="min-w-0">
                                <span class="block truncate text-xs font-extrabold sm:text-sm" x-text="step.label"></span>
                                <span class="mt-0.5 block truncate text-[10px] font-semibold" :class="alurIndex === idx ? 'text-amber-100/90' : 'text-amber-100/70'" x-text="step.sub"></span>
                            </div>
                        </button>
                    </template>
                </div>

                <template x-for="panel in [activeAlur]" :key="'alur-panel-' + alurIndex">
                    <div class="lt4-fade-swap relative mt-5 overflow-hidden rounded-[26px] border border-white/15 bg-white p-6 text-[#2E1A0F] shadow-[0_28px_70px_-24px_rgba(0,0,0,0.55)] sm:p-8">
                        <div class="absolute inset-x-0 top-0 h-[3px]" style="background: linear-gradient(90deg, #B51F20 0%, #F59E0B 100%);"></div>
                        <span class="pointer-events-none absolute right-6 top-3 select-none font-display text-7xl font-black leading-none tracking-tighter text-[#4A2C1D]/[0.05] sm:text-8xl" aria-hidden="true" x-text="panel.step"></span>
                        <div class="relative z-10 flex flex-col justify-between gap-6 lg:flex-row lg:items-center">
                            <div class="max-w-3xl">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span class="inline-flex rounded-lg bg-[#B51F20] px-3 py-1 text-[11px] font-black uppercase tracking-wider text-white" x-text="'Tahap ' + panel.step + ' — ' + panel.label"></span>
                                    <span class="text-xs font-bold text-[#8C5E44]" x-text="panel.role"></span>
                                </div>
                                <p class="mt-3.5 border-l-2 border-[#B51F20]/30 pl-4 text-base font-medium leading-relaxed text-[#334155] sm:text-[17px]" x-text="panel.desc"></p>
                                <div class="mt-5 grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                                    <template x-for="(point, pIdx) in panel.highlights" :key="'ap-'+pIdx">
                                        <div class="flex items-start gap-2 rounded-xl border border-[#BBF7D0]/80 bg-[#F0FDF4] px-3.5 py-2.5 text-xs font-bold text-[#14532D]">
                                            <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-[#15803D]"></i>
                                            <span x-text="point"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <a :href="panel.ctaUrl" class="lt4-press inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#B51F20] to-[#8F1718] px-6 py-3 text-xs font-black text-white shadow-sm transition hover:brightness-110 active:scale-[0.98]">
                                <span x-text="panel.ctaLabel"></span>
                                <i data-lucide="arrow-up-right" class="h-4 w-4 text-[#FCD34D]"></i>
                            </a>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>


    {{-- SECTION 5: AGENDA PELAKSANAAN 4 HARI (MACOS CALENDAR SHEET) --}}
    <section class="bg-gradient-to-b from-white via-[#FFFDF9] to-[#FAF4EC] py-14 sm:py-16">
        <div data-reveal class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Header Editorial Ringkas --}}
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#8C5E44]">
                        Jadwal Resmi
                    </p>
                    <h2 class="mt-2 font-display text-2xl font-extrabold tracking-[-0.025em] text-[#2E1A0F] sm:text-3xl">
                        Agenda Pelaksanaan LT-IV Aceh
                    </h2>
                    <p class="mt-1.5 text-sm font-medium text-[#6B5B4E]">
                        <strong class="font-bold text-[#2E1A0F]">{{ $scheduleSpan }}</strong> &middot; Seulawah Scout Camp, Pidie, Aceh
                    </p>
                </div>

                <a href="{{ route('jadwal') }}" class="lt4-press inline-flex h-10 shrink-0 items-center gap-1.5 rounded-full border border-[#E7DDD3] bg-[#FAF7F3] px-4 text-xs font-extrabold text-[#2E1A0F] shadow-xs transition hover:border-[#D97706]/50 hover:bg-white">
                    <span>Jadwal Lengkap 4 Hari</span>
                    <i data-lucide="chevron-right" class="h-4 w-4 text-[#D97706]"></i>
                </a>
            </div>

            {{-- Tab H-1 + 4 Hari Terpisah (Rata Tengah · Gaya Ikon Kalender macOS) --}}
            <div class="mt-8 flex justify-center">
                <div class="grid w-full max-w-4xl grid-cols-2 gap-3 sm:grid-cols-5 sm:gap-3.5">
                    <template x-for="day in scheduleDays" :key="'seg-'+day.day_number">
                        <button
                            type="button"
                            @click="selectScheduleDay(day.day_number)"
                            class="lt4-press group flex cursor-pointer flex-col items-center focus:outline-none active:scale-[0.97]"
                        >
                            <div
                                class="lt4-smooth-card w-full transform-gpu overflow-hidden rounded-[22px] border text-center"
                                :class="scheduleDay === day.day_number
                                    ? '-translate-y-1 border-[#B51F20] bg-white text-[#2E1A0F] shadow-[0_18px_36px_-14px_rgba(181,31,32,0.28)] ring-2 ring-[#B51F20]/15'
                                    : 'border-[#E7DDD3] bg-white text-[#4A2C1D] shadow-[0_8px_22px_-14px_rgba(36,19,10,0.12)] hover:-translate-y-0.5 hover:border-[#B51F20]/45 hover:shadow-md'"
                            >
                                {{-- Strip Header Kalender macOS (Merah LT-4) --}}
                                <div
                                    class="relative flex items-center justify-between px-3.5 py-1.5 text-[10px] font-black uppercase tracking-[0.18em] transition"
                                    :class="scheduleDay === day.day_number
                                        ? 'bg-gradient-to-r from-[#C82324] to-[#991B1B] text-white'
                                        : 'bg-[#EFE1D2] text-[#4A2C1D] group-hover:bg-[#FDE8E8] group-hover:text-[#B51F20]'"
                                >
                                    <span class="pointer-events-none absolute inset-x-0 top-0 h-px bg-white/30"></span>
                                    <span class="h-1 w-1 rounded-full bg-current opacity-45" aria-hidden="true"></span>
                                    <span x-text="day.day_badge"></span>
                                    <span class="h-1 w-1 rounded-full bg-current opacity-45" aria-hidden="true"></span>
                                </div>

                                {{-- Isi Tanggal Besar & Hari --}}
                                <div class="px-2.5 py-4 sm:py-4.5">
                                    <p class="font-display text-3xl font-extrabold leading-none tracking-tight tabular-nums text-[#2E1A0F] sm:text-4xl" x-text="day.day_of_month"></p>
                                    <p
                                        class="mt-1.5 font-display text-sm font-extrabold leading-none sm:text-[15px]"
                                        :class="scheduleDay === day.day_number ? 'text-[#B51F20]' : 'text-[#7A523B]'"
                                        x-text="day.day_name"
                                    ></p>
                                </div>
                            </div>

                            {{-- Indikator Aktif di Bawah Kartu --}}
                            <span
                                class="mt-2 h-1 rounded-full transition-all duration-200"
                                :class="scheduleDay === day.day_number ? 'w-10 bg-[#B51F20]' : 'w-0 bg-transparent'"
                            ></span>
                        </button>
                    </template>
                </div>
            </div>

            {{-- macOS Calendar Sheet Container --}}
            <div class="mt-5 overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.16)]">
                {{-- Header Toolbar Bergaya macOS Lembut --}}
                <div class="flex flex-col gap-3.5 border-b border-[#E7DDD3] bg-gradient-to-r from-[#F6E8DA] via-[#FDF7F0] to-[#FFFBF5] px-5 py-4 text-[#2E1A0F] sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div class="flex items-center gap-3.5">
                        {{-- Mini Kalender macOS --}}
                        <div class="flex h-11 w-11 shrink-0 flex-col overflow-hidden rounded-xl border border-[#E7DDD3] bg-white text-center shadow-xs">
                            <span class="bg-[#B51F20] py-0.5 text-[9px] font-black uppercase leading-none tracking-[0.16em] text-white" x-text="activeScheduleDay?.short_month_upper"></span>
                            <span class="flex flex-1 items-center justify-center font-display text-base font-extrabold leading-none tabular-nums text-[#2E1A0F]" x-text="activeScheduleDay?.day_of_month"></span>
                        </div>

                        <div>
                            <h3 class="font-display text-base font-extrabold text-[#2E1A0F] sm:text-lg" x-text="activeScheduleDay?.full_date"></h3>
                        </div>
                    </div>

                    {{-- Session Segmented Control (Clean macOS Light Pill) --}}
                    <div class="inline-flex self-start rounded-xl border border-[#E7DDD3] bg-[#EFE6DC]/75 p-1 sm:self-auto">
                        <template x-for="tab in scheduleSessionTabs" :key="'st-'+tab.key">
                            <button
                                type="button"
                                @click="scheduleSession = tab.key"
                                class="cursor-pointer rounded-lg px-3 py-1.5 text-[11px] font-extrabold transition"
                                :class="scheduleSession === tab.key
                                    ? 'bg-[#3B2114] text-white shadow-xs'
                                    : 'text-[#6B4A36] hover:text-[#2E1A0F]'"
                                x-text="tab.label + ' (' + sessionCount(tab.key) + ')'"
                            ></button>
                        </template>
                    </div>
                </div>

                {{-- Column Header Sub-Row --}}
                <div class="hidden items-center justify-between border-b border-[#EFE6DC] bg-white px-6 py-2.5 text-[10px] font-black uppercase tracking-[0.16em] text-[#8C7A6B] sm:flex">
                    <span class="w-44 shrink-0">Waktu (WIB)</span>
                    <span class="flex-1">Kegiatan / Mata Lomba &amp; Pos Lokasi</span>
                    <span class="shrink-0 text-right">Bidang &amp; Status</span>
                </div>

                {{-- Clean Hairline-Divided Agenda Rows --}}
                <div class="divide-y divide-[#EFE6DC]" x-show="activeScheduleDay">
                    <template x-for="item in filteredScheduleItems" :key="scheduleDay + '-' + scheduleSession + '-' + item.item_key">
                        <div class="lt4-fade-swap flex flex-col gap-2 border-l-2 border-transparent px-5 py-4 transition-[background-color,border-color] duration-200 hover:border-l-[#B51F20] hover:bg-[#FAF8F5] sm:flex-row sm:items-center sm:justify-between sm:px-6">
                            {{-- Time & Live Dot --}}
                            <div class="flex items-center sm:w-48 sm:shrink-0">
                                <span class="inline-flex items-center gap-2 rounded-lg bg-[#F8EFE6] px-2.5 py-1 ring-1 ring-[#E6D4C2]">
                                    <span class="h-2 w-2 shrink-0 rounded-full" :class="scheduleStatusDotClass(item.status)"></span>
                                    <span class="font-display text-xs font-extrabold tabular-nums text-[#4A2C1D] sm:text-[13px]" x-text="item.start_time + ' – ' + item.end_time"></span>
                                    <span class="text-[10px] font-bold text-slate-400">WIB</span>
                                </span>
                            </div>

                            {{-- Competition Title & Quiet Info Line --}}
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span
                                        x-show="item.kind === 'umum'"
                                        class="rounded-md bg-amber-50 px-2 py-0.5 text-[10px] font-extrabold text-[#B45309] ring-1 ring-amber-200/80"
                                    >Umum</span>
                                    <h3 class="font-display text-sm font-extrabold text-[#2E1A0F] sm:text-[15px]" x-text="item.name"></h3>
                                    <span class="text-[11px] font-bold text-slate-400" x-text="item.code"></span>
                                </div>
                                <p
                                    class="mt-0.5 text-xs font-medium text-[#6B5B4E]"
                                    x-text="item.kind === 'umum'
                                        ? (item.location_post + ' · Jadwal Umum')
                                        : (item.location_post + ' · ' + item.assigned_judges_count + ' Juri · Nilai s.d. ' + item.window_end_time + ' WIB (+' + item.scoring_window_minutes + ' mnt)')"
                                ></p>
                            </div>

                            {{-- Category Chip & Status Pill --}}
                            <div class="flex shrink-0 items-center gap-2 sm:justify-end">
                                <span class="rounded-full bg-[#FAF7F3] px-2.5 py-1 text-[11px] font-semibold text-[#6B5B4E]" x-text="item.category"></span>
                                <span class="rounded-full px-2.5 py-1 text-[11px] font-bold" :class="scheduleStatusClass(item.status)" x-text="scheduleStatusLabel(item.status)"></span>
                            </div>
                        </div>
                    </template>

                    <div x-show="filteredScheduleItems.length === 0" x-cloak class="px-6 py-10 text-center">
                        <p class="font-display text-sm font-extrabold text-[#2E1A0F]">Tidak ada agenda pada sesi ini</p>
                        <p class="mt-1 text-xs font-medium text-[#6B5B4E]">Pilih tab "Semua" atau pilih hari lain pada bilah tanggal di atas.</p>
                    </div>
                </div>

                {{-- Bottom Frosted Status Bar --}}
                <div class="flex flex-col justify-between gap-2.5 border-t border-[#EFE6DC] bg-[#FAF7F4]/90 px-5 py-3.5 text-xs sm:flex-row sm:items-center sm:px-6" x-show="activeScheduleDay">
                    <span class="font-medium text-[#6B5B4E]" x-text="(activeScheduleDay?.full_date || '') + ' · ' + (activeScheduleDay?.time_range || '') + ' · ' + filteredScheduleItems.length + ' dari ' + (activeScheduleDay?.total_count || 0) + ' Agenda'"></span>
                    <div class="flex flex-wrap items-center gap-4">
                        <a :href="'{{ route('jadwal') }}?hari=' + scheduleDay" class="inline-flex items-center gap-1 font-extrabold text-[#4A2C1D] transition hover:text-[#B51F20]">
                            <span x-text="'Buka Detail ' + (activeScheduleDay?.day_badge || '')"></span>
                            <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 6: GALERI SEULAWAH SCOUT CAMP (SOFT SEULAWAH SAGE-IVORY) --}}
    <section class="border-t border-[#DCE8DF] bg-gradient-to-b from-[#F1F7F3] via-[#F9FCF9] to-[#FAF7F3] py-14 sm:py-16">
        <div data-reveal class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#15803D]">
                        Lokasi Kegiatan
                    </p>
                    <h2 class="mt-2 font-display text-2xl font-extrabold tracking-[-0.025em] text-[#2E1A0F] sm:text-3xl">
                        Galeri Seulawah Scout Camp
                    </h2>
                    <p class="mt-1.5 text-sm font-medium text-[#6B5B4E]">
                        Tampilan Drone View, Gerbang Utama, dan kawasan Seulawah Scout Camp, Pidie, Aceh.
                    </p>
                </div>

                {{-- Segmented Filter Tab macOS --}}
                <div class="inline-flex flex-wrap self-start rounded-2xl border border-[#D3E5D8] bg-[#E6F1E9]/85 p-1 lg:self-auto">
                    <template x-for="tab in galleryTabs" :key="'gt-'+tab.key">
                        <button
                            type="button"
                            @click="galleryFilter = tab.key"
                            class="lt4-press rounded-xl px-3.5 py-2 text-xs font-extrabold transition"
                            :class="galleryFilter === tab.key
                                ? 'bg-[#15803D] text-white shadow-sm'
                                : 'text-[#166534] hover:text-[#14532D]'"
                            x-text="tab.label + ' · ' + galleryCount(tab.key)"
                        ></button>
                    </template>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="(item, idx) in filteredGallery" :key="galleryFilter + '-' + item.image">
                    <button
                        type="button"
                        @click="openGalleryModal(idx)"
                        class="lt4-smooth-card lt4-fade-swap group relative cursor-pointer overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-[#24130A] text-left shadow-sm hover:-translate-y-0.5 hover:border-[#B51F20]/50 hover:shadow-xl"
                        :class="galleryFilter === 'semua' && idx === 0 ? 'sm:col-span-2 lg:col-span-2 lg:row-span-2 min-h-[260px] lg:min-h-[380px]' : 'aspect-[16/10]'"
                    >
                        <img
                            :src="item.image"
                            :alt="item.title"
                            loading="lazy"
                            class="h-full w-full transform-gpu object-cover object-center transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.06]"
                        >
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#1A0E07]/85 via-[#1A0E07]/20 to-transparent"></div>

                        <div class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-xl border border-white/25 bg-black/30 text-white opacity-80 backdrop-blur-md transition group-hover:bg-[#F59E0B] group-hover:text-[#24130A] group-hover:opacity-100">
                            <i data-lucide="maximize-2" class="h-4 w-4"></i>
                        </div>

                        <div class="absolute inset-x-0 bottom-0" :class="galleryFilter === 'semua' && idx === 0 ? 'p-5 sm:p-7' : 'p-4 sm:p-5'">
                            <span class="inline-flex rounded-lg bg-[#F59E0B]/95 px-2.5 py-0.5 text-[10px] font-black uppercase tracking-wider text-[#24130A]" x-text="item.categoryLabel"></span>
                            <h3 class="mt-1.5 font-display font-extrabold leading-snug text-white" :class="galleryFilter === 'semua' && idx === 0 ? 'text-lg sm:text-2xl' : 'text-base sm:text-lg'" x-text="item.title"></h3>
                            <p class="mt-1 text-xs font-medium text-amber-100/85" :class="galleryFilter === 'semua' && idx === 0 ? 'line-clamp-2 max-w-xl sm:text-sm' : 'line-clamp-1'" x-text="item.caption"></p>
                        </div>
                    </button>
                </template>
            </div>
        </div>
    </section>

    {{-- SECTION 7: FLYER UTAMA & 3 BERITA TERBARU (BG WHITE) --}}
    <section class="border-t border-[#E7DDD3] bg-white py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12">
                {{-- Flyer Utama --}}
                <div data-reveal class="lg:col-span-4">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#B51F20]">Poster Resmi</p>
                    <h2 class="mt-1.5 font-display text-2xl font-extrabold tracking-[-0.025em] text-[#2E1A0F]">Flyer Utama {{ $activeEvent->short_name ?? 'LT4' }}</h2>
                    <p class="mt-1 text-xs font-medium text-[#6B5B4E]">Klik poster untuk memperbesar &amp; unduh.</p>
                    <div @click="openFlyerModal()" class="lt4-card-elevated lt4-smooth-card group relative mt-5 cursor-pointer overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white ring-1 ring-[#B51F20]/10 hover:-translate-y-0.5 hover:shadow-xl">
                        <div class="relative aspect-[3/4] w-full overflow-hidden">
                            <img src="{{ asset($flyerPath) }}" alt="Flyer Utama {{ $activeEvent->short_name }}" class="h-full w-full transform-gpu object-cover transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.03]">
                            <div class="absolute inset-x-0 top-0 bg-gradient-to-b from-white/92 via-white/60 to-transparent px-6 pb-10 pt-6 text-center">
                                <div class="mx-auto mb-2 inline-flex items-center gap-2 rounded-full bg-white/95 px-3.5 py-1 shadow-xs ring-1 ring-black/[0.06]">
                                    <img src="{{ asset('images/logos/logo-kwarnas-pramuka.png') }}" alt="Kwarnas" class="h-4 w-4 object-contain">
                                    <img src="{{ asset('images/logos/logo-kwarda-aceh.png') }}" alt="Kwarda Aceh" class="h-5 w-5 object-contain">
                                    <img src="{{ asset('images/logos/logo-lt4.png') }}" alt="LT-IV Aceh" class="h-4.5 w-auto object-contain">
                                    <img src="{{ asset('images/logos/logo-wosm-scout-2024.svg') }}" alt="WOSM" class="h-4 w-4 object-contain">
                                </div>
                                <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-[#B51F20]">Kwartir Daerah Gerakan Pramuka Aceh</p>
                                <h3 class="mt-1 font-display text-2xl font-extrabold text-[#2E1A0F]">LT-IV ACEH 2027</h3>
                                <div class="mx-auto mt-2 inline-block rounded-lg border-b-2 border-[#B51F20] bg-[#3B2114] px-3 py-1 text-[11px] font-extrabold text-[#FCD34D]">
                                    {{ $eventDateRange }} &middot; {{ $activeEvent->location }}
                                </div>
                            </div>
                            <div class="absolute inset-x-4 bottom-4 flex items-center justify-center">
                                <span class="inline-flex items-center gap-2 rounded-full border border-[#F59E0B]/40 bg-gradient-to-r from-[#3B2114]/90 to-[#24130A]/90 px-4 py-2 text-xs font-extrabold text-white shadow-lg backdrop-blur-md transition group-hover:brightness-110">
                                    <i data-lucide="maximize-2" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                                    <span>Perbesar &amp; Unduh Poster</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 3 Berita Terbaru --}}
                <div data-reveal data-reveal-delay="1" class="flex flex-col lg:col-span-8">
                    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                        <div>
                            <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#15803D]">Kabar Lapangan</p>
                            <h2 class="mt-1.5 font-display text-2xl font-extrabold tracking-[-0.025em] text-[#2E1A0F]">Berita &amp; Dokumentasi Terbaru</h2>
                            <p class="mt-1 text-xs font-medium text-[#6B5B4E]">Liputan resmi dari pos-pos lomba Seulawah Scout Camp, Pidie, Aceh.</p>
                        </div>
                        <a href="{{ route('berita') }}" class="inline-flex items-center gap-1.5 text-xs font-extrabold text-[#4A2C1D] transition hover:text-[#B51F20] hover:underline">
                            <span>Lihat Semua Berita</span>
                            <i data-lucide="arrow-up-right" class="h-4 w-4 text-[#D97706]"></i>
                        </a>
                    </div>

                    @if($newsPosts->isNotEmpty())
                        @php
                            $featuredNews = $newsPosts->first();
                            $secondaryNews = $newsPosts->slice(1);
                        @endphp
                        <div class="mt-5 flex flex-1 flex-col gap-4">
                            {{-- Berita Utama (Featured Horizontal) --}}
                            <article
                                @click="openNewsModal({{ Js::from([
                                    'title' => $featuredNews->title,
                                    'category' => $featuredNews->category,
                                    'image' => asset($featuredNews->image_path ?? 'images/hero/saree-1.jpg'),
                                    'published' => $featuredNews->published_at?->translatedFormat('d M Y · H:i') . ' WIB',
                                    'content' => $featuredNews->content,
                                ]) }})"
                                class="lt4-card-elevated lt4-smooth-card group grid cursor-pointer grid-cols-1 overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white hover:-translate-y-0.5 hover:border-[#B51F20]/60 hover:shadow-md sm:grid-cols-12"
                            >
                                <div class="aspect-[16/10] w-full overflow-hidden bg-[#FAF7F3] sm:col-span-5 sm:aspect-auto sm:h-full">
                                    <img src="{{ asset($featuredNews->image_path ?? 'images/hero/saree-1.jpg') }}" alt="{{ $featuredNews->title }}" class="h-full w-full transform-gpu object-cover transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-105">
                                </div>
                                <div class="flex flex-col justify-between p-5 sm:col-span-7 sm:p-6">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2.5">
                                            <span class="rounded-md bg-[#B51F20] px-2.5 py-0.5 text-[10px] font-extrabold uppercase text-white">{{ $featuredNews->category }}</span>
                                            <span class="text-[11px] font-semibold text-[#8C7A6B]">{{ $featuredNews->published_at?->translatedFormat('d M Y') }}</span>
                                        </div>
                                        <h3 class="mt-3 font-display text-base font-extrabold leading-snug text-[#2E1A0F] transition-colors group-hover:text-[#B51F20] sm:text-lg">
                                            {{ $featuredNews->title }}
                                        </h3>
                                        <p class="mt-2 line-clamp-3 text-xs font-medium leading-relaxed text-[#6B5B4E] sm:text-sm">
                                            {{ $featuredNews->excerpt }}
                                        </p>
                                    </div>
                                    <p class="mt-4 inline-flex items-center gap-1.5 text-xs font-extrabold text-[#4A2C1D] transition-colors group-hover:text-[#B51F20]">
                                        <span>Baca selengkapnya</span>
                                        <i data-lucide="arrow-right" class="h-3.5 w-3.5 transition-transform duration-200 ease-out group-hover:translate-x-1"></i>
                                    </p>
                                </div>
                            </article>

                            {{-- Berita Pendamping (2 Grid Bawah) --}}
                            @if($secondaryNews->isNotEmpty())
                                <div class="grid flex-1 grid-cols-1 gap-4 sm:grid-cols-2">
                                    @foreach($secondaryNews as $post)
                                        <article
                                            @click="openNewsModal({{ Js::from([
                                                'title' => $post->title,
                                                'category' => $post->category,
                                                'image' => asset($post->image_path ?? 'images/hero/saree-1.jpg'),
                                                'published' => $post->published_at?->translatedFormat('d M Y · H:i') . ' WIB',
                                                'content' => $post->content,
                                            ]) }})"
                                            class="lt4-smooth-card group flex h-full cursor-pointer flex-col overflow-hidden rounded-[20px] border border-[#E7DDD3] bg-white shadow-xs hover:-translate-y-0.5 hover:border-[#B51F20]/45 hover:shadow-md"
                                        >
                                            <div class="aspect-[16/10] w-full shrink-0 overflow-hidden bg-[#FAF7F3]">
                                                <img src="{{ asset($post->image_path ?? 'images/hero/saree-1.jpg') }}" alt="{{ $post->title }}" class="h-full w-full transform-gpu object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                                            </div>
                                            <div class="flex flex-1 flex-col p-4">
                                                <span class="self-start rounded-md bg-[#FDF2F2] px-2 py-0.5 text-[10px] font-extrabold uppercase text-[#B51F20] ring-1 ring-[#B51F20]/15">{{ $post->category }}</span>
                                                <h3 class="mt-2 line-clamp-2 font-display text-sm font-extrabold leading-snug text-[#2E1A0F] group-hover:text-[#B51F20]">
                                                    {{ $post->title }}
                                                </h3>
                                                <p class="mt-1.5 line-clamp-2 flex-1 text-xs font-medium text-[#6B5B4E]">
                                                    {{ $post->excerpt }}
                                                </p>
                                                <p class="mt-3 flex items-center gap-1.5 border-t border-[#F2EAE2] pt-2.5 text-[11px] font-semibold text-[#8C7A6B]">
                                                    <i data-lucide="calendar" class="h-3 w-3"></i>
                                                    <span>{{ $post->published_at?->translatedFormat('d M Y') }}</span>
                                                </p>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 8: LOGO SPONSOR & PENYELENGGARA (FLOATING LOGO DOCK) --}}
    <section id="sponsor-mitra" class="border-t border-[#E6D5C3] bg-gradient-to-b from-[#F5EAE0] via-[#FAF4EC] to-[#EFE6DC] py-12 sm:py-14">
        <div data-reveal class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-xl text-center">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#8C5E44]">
                    Penyelenggara &amp; Sponsor
                </p>
                <h2 class="mt-2 font-display text-2xl font-extrabold tracking-[-0.025em] text-[#2E1A0F] sm:text-3xl">
                    Didukung &amp; Diselenggarakan Oleh
                </h2>
            </div>

            <div class="mt-7 overflow-hidden rounded-[28px] border border-[#E7DDD3] bg-white shadow-[0_18px_46px_-28px_rgba(46,26,15,0.16)]">
                <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
                <div class="grid grid-cols-2 divide-y divide-[#F0E8DF] sm:grid-cols-3 lg:grid-cols-5 lg:divide-x lg:divide-y-0">
                    <div class="group flex flex-col items-center justify-center px-5 py-7 text-center transition hover:bg-[#FFF9F2]">
                        <img src="{{ asset('images/logos/logo-kwarnas-pramuka.png') }}" alt="Kwartir Nasional" class="h-14 w-14 transform-gpu object-contain transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-105 sm:h-16 sm:w-16">
                        <p class="mt-3 text-xs font-extrabold text-[#2E1A0F]">Kwartir Nasional</p>
                    </div>
                    <div class="group flex flex-col items-center justify-center px-5 py-7 text-center transition hover:bg-[#FFF9F2]">
                        <img src="{{ asset('images/logos/logo-kwarda-aceh.png') }}" alt="Kwartir Daerah Aceh" class="h-14 w-14 transform-gpu object-contain transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-105 sm:h-16 sm:w-16">
                        <p class="mt-3 text-xs font-extrabold text-[#2E1A0F]">Kwartir Daerah Aceh</p>
                    </div>
                    <div class="group flex flex-col items-center justify-center px-5 py-7 text-center transition hover:bg-[#FFF9F2]">
                        <img src="{{ asset('images/logos/logo-lt4.png') }}" alt="LT-IV Aceh 2027" class="h-14 w-auto transform-gpu object-contain transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-105 sm:h-16">
                        <p class="mt-3 text-xs font-extrabold text-[#2E1A0F]">LT-IV Aceh 2027</p>
                    </div>
                    <div class="group flex flex-col items-center justify-center px-5 py-7 text-center transition hover:bg-[#FFF9F2]">
                        <img src="{{ asset('images/logos/logo-gerakan-pramuka-tunas-kelapa.svg') }}" alt="Gerakan Pramuka" class="h-14 w-14 transform-gpu object-contain transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-105 sm:h-16 sm:w-16">
                        <p class="mt-3 text-xs font-extrabold text-[#2E1A0F]">Gerakan Pramuka</p>
                    </div>
                    <div class="group col-span-2 flex flex-col items-center justify-center px-5 py-7 text-center transition hover:bg-[#FFF9F2] sm:col-span-1">
                        <img src="{{ asset('images/logos/logo-wosm-scout-2024.svg') }}" alt="WOSM" class="h-14 w-14 transform-gpu object-contain transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-105 sm:h-16 sm:w-16">
                        <p class="mt-3 text-xs font-extrabold text-[#2E1A0F]">WOSM</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MODAL FLYER UTAMA --}}
    <div
        x-show="flyerModalOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm"
        @keydown.escape.window="flyerModalOpen = false"
    >
        <div
            x-show="flyerModalOpen"
            x-transition:enter="transition ease-[cubic-bezier(0.22,1,0.36,1)] duration-250"
            x-transition:enter-start="opacity-0 scale-[0.96] translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-[0.97] translate-y-1"
            @click.outside="flyerModalOpen = false"
            class="w-full max-w-lg overflow-hidden rounded-3xl border border-[#E7DDD3] bg-white shadow-2xl"
        >
            <div class="flex items-center justify-between border-b border-[#EFE6DC] bg-[#FAF7F4] px-5 py-3.5">
                <h3 class="font-display text-base font-extrabold text-[#2E1A0F]">Flyer Utama LT-IV Aceh 2027</h3>
                <button type="button" @click="flyerModalOpen = false" class="lt4-press flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-[#E7DDD3] bg-white text-slate-500 transition hover:bg-red-50 hover:text-red-500">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
            <div class="relative aspect-[3/4] w-full overflow-hidden bg-[#FAF7F4]">
                <img src="{{ asset($flyerPath) }}" alt="Flyer {{ $activeEvent->short_name }}" class="h-full w-full object-cover">
                <div class="absolute inset-x-0 top-0 bg-gradient-to-b from-white/92 via-white/60 to-transparent px-8 pb-10 pt-7 text-center">
                    <div class="mx-auto mb-2.5 inline-flex items-center gap-2 rounded-full bg-white/95 px-3.5 py-1 shadow-xs ring-1 ring-black/[0.06]">
                        <img src="{{ asset('images/logos/logo-kwarnas-pramuka.png') }}" alt="Kwarnas" class="h-4 w-4 object-contain">
                        <img src="{{ asset('images/logos/logo-kwarda-aceh.png') }}" alt="Kwarda Aceh" class="h-5 w-5 object-contain">
                        <img src="{{ asset('images/logos/logo-lt4.png') }}" alt="LT-IV Aceh" class="h-4.5 w-auto object-contain">
                        <img src="{{ asset('images/logos/logo-wosm-scout-2024.svg') }}" alt="WOSM" class="h-4 w-4 object-contain">
                    </div>
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-[#B51F20]">Kwartir Daerah Gerakan Pramuka Aceh</p>
                    <h4 class="mt-1 font-display text-3xl font-extrabold text-[#2E1A0F]">LT-IV ACEH 2027</h4>
                    <p class="mt-1.5 inline-block rounded-lg border-b-2 border-[#B51F20] bg-[#3B2114] px-3 py-1 text-[11px] font-extrabold text-[#FCD34D]">{{ $eventDateRange }} &middot; {{ $activeEvent->location }}</p>
                </div>
            </div>
            <div class="flex items-center justify-between gap-3 border-t border-[#EFE6DC] bg-[#FAF7F4] px-5 py-3.5">
                <a href="{{ asset($flyerPath) }}" download="Flyer-{{ $activeEvent->short_name ?? 'LT4' }}-Aceh.jpg" class="lt4-press inline-flex items-center gap-2 rounded-full bg-[#3B2114] px-5 py-2.5 text-xs font-extrabold text-white transition hover:bg-[#2E1A0F]">
                    <i data-lucide="download" class="h-4 w-4 text-[#FCD34D]"></i>
                    <span>Unduh Gambar</span>
                </a>
                <button type="button" @click="shareFlyer()" class="lt4-press inline-flex cursor-pointer items-center gap-2 rounded-full border border-[#DFD2C5] bg-white px-5 py-2.5 text-xs font-extrabold text-[#4A2C1D] transition hover:bg-[#FAF7F3]">
                    <i data-lucide="share-2" class="h-4 w-4 text-[#D97706]"></i>
                    <span>Bagikan Link</span>
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL GALERI LIGHTBOX --}}
    <div
        x-show="galleryModalOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center bg-[#180C06]/85 p-4 backdrop-blur-md"
        @keydown.escape.window="galleryModalOpen = false"
        @keydown.arrow-right.window="if (galleryModalOpen) nextGallery()"
        @keydown.arrow-left.window="if (galleryModalOpen) prevGallery()"
    >
        <template x-if="activeGalleryItem">
            <div @click.outside="galleryModalOpen = false" class="lt4-fade-swap w-full max-w-4xl overflow-hidden rounded-3xl border border-white/15 bg-[#24130A] text-white shadow-2xl">
                <div class="relative aspect-video w-full overflow-hidden bg-black">
                    <img :src="activeGalleryItem.image" :alt="activeGalleryItem.title" class="h-full w-full object-cover">

                    <button type="button" @click="galleryModalOpen = false" class="lt4-press absolute right-4 top-4 flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl border border-white/20 bg-black/50 text-white backdrop-blur-md transition hover:bg-red-500">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>

                    <button type="button" @click="prevGallery()" class="lt4-press absolute left-3 top-1/2 flex h-10 w-10 -translate-y-1/2 cursor-pointer items-center justify-center rounded-xl border border-white/20 bg-black/50 text-white backdrop-blur-md transition hover:bg-[#F59E0B] hover:text-[#24130A]" aria-label="Foto sebelumnya">
                        <i data-lucide="chevron-left" class="h-5 w-5"></i>
                    </button>
                    <button type="button" @click="nextGallery()" class="lt4-press absolute right-3 top-1/2 flex h-10 w-10 -translate-y-1/2 cursor-pointer items-center justify-center rounded-xl border border-white/20 bg-black/50 text-white backdrop-blur-md transition hover:bg-[#F59E0B] hover:text-[#24130A]" aria-label="Foto berikutnya">
                        <i data-lucide="chevron-right" class="h-5 w-5"></i>
                    </button>
                </div>

                <div class="flex flex-col justify-between gap-3 border-t border-white/10 px-6 py-4 sm:flex-row sm:items-center">
                    <div>
                        <span class="inline-flex rounded-md bg-[#F59E0B]/20 px-2.5 py-0.5 text-[10px] font-black uppercase tracking-wider text-[#FCD34D]" x-text="activeGalleryItem.categoryLabel"></span>
                        <h3 class="mt-1 font-display text-lg font-black text-white" x-text="activeGalleryItem.title"></h3>
                        <p class="mt-0.5 text-xs font-medium text-amber-100/80" x-text="activeGalleryItem.caption"></p>
                    </div>
                    <span class="shrink-0 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-extrabold text-amber-100" x-text="(activeGalleryIndex + 1) + ' / ' + filteredGallery.length"></span>
                </div>
            </div>
        </template>
    </div>

    {{-- MODAL BERITA --}}
    <div
        x-show="newsModalOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm"
        @keydown.escape.window="newsModalOpen = false"
    >
        <template x-if="selectedNews">
            <div @click.outside="newsModalOpen = false" class="lt4-fade-swap w-full max-w-2xl overflow-hidden rounded-3xl border border-[#E7DDD3] bg-white shadow-2xl">
                <div class="relative aspect-video w-full overflow-hidden bg-slate-100">
                    <img :src="selectedNews.image" :alt="selectedNews.title" class="h-full w-full object-cover">
                    <button type="button" @click="newsModalOpen = false" class="lt4-press absolute right-4 top-4 flex h-9 w-9 cursor-pointer items-center justify-center rounded-xl bg-white/90 text-slate-700 shadow transition hover:bg-white">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>
                <div class="p-6">
                    <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
                        <span class="rounded-lg bg-amber-50 px-2.5 py-0.5 text-[#B45309]" x-text="selectedNews.category"></span>
                        <span class="text-slate-400" x-text="selectedNews.published"></span>
                    </div>
                    <h3 class="mt-2 font-display text-xl font-black text-[#1E293B]" x-text="selectedNews.title"></h3>
                    <p class="mt-3 text-sm font-medium leading-relaxed text-slate-600" x-text="selectedNews.content"></p>
                </div>
            </div>
        </template>
    </div>

    {{-- MODAL STUDIO TWIBBON LT-IV ACEH 2027 (GAYA MACOS PHOTO STUDIO 2-PANE) --}}
    <div
        x-show="twibbonModalOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center bg-[#180C06]/80 p-3 backdrop-blur-md sm:p-5"
        @keydown.escape.window="twibbonModalOpen = false"
    >
        <div
            x-show="twibbonModalOpen"
            x-transition:enter="transition ease-[cubic-bezier(0.22,1,0.36,1)] duration-250"
            x-transition:enter-start="opacity-0 scale-[0.96] translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-[0.97] translate-y-1"
            @click.outside="twibbonModalOpen = false"
            class="grid max-h-[92vh] w-full max-w-[920px] grid-cols-1 overflow-y-auto rounded-[30px] border border-white/20 bg-white shadow-[0_32px_90px_-20px_rgba(15,8,4,0.65)] lg:grid-cols-12 lg:overflow-hidden"
        >
            {{-- Panel Kiri: Panggung Pratinjau Studio (IG 4:5) --}}
            <div class="relative flex flex-col items-center justify-center overflow-hidden bg-gradient-to-b from-[#2B170D] via-[#211109] to-[#170B05] p-5 sm:p-7 lg:col-span-6">
                <div class="pointer-events-none absolute left-1/2 top-1/2 h-80 w-80 -translate-x-1/2 -translate-y-1/2 rounded-full bg-[#F59E0B]/15 blur-3xl"></div>
                <div class="pointer-events-none absolute -left-16 bottom-6 h-52 w-52 rounded-full bg-[#B51F20]/15 blur-3xl"></div>

                {{-- Status & Dimensi Atas Kanvas --}}
                <div class="relative z-10 mb-3 flex w-full max-w-[330px] items-center justify-between gap-2 sm:max-w-[355px]">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-white backdrop-blur-md">
                        <span class="h-1.5 w-1.5 rounded-full" :class="twibbonUserImage ? 'bg-emerald-400' : 'bg-[#FCD34D]'"></span>
                        <span x-text="twibbonUserImage ? 'Foto Siap Diunduh' : 'Contoh Pratinjau'"></span>
                    </span>
                    <span class="rounded-full border border-white/10 bg-black/35 px-2.5 py-1 text-[10px] font-bold tabular-nums text-amber-100/75">
                        1080×1350 · 4:5
                    </span>
                </div>

                {{-- Bingkai Pratinjau Portrait 4:5 --}}
                <div class="relative z-10 aspect-[4/5] w-full max-w-[330px] overflow-hidden rounded-2xl bg-[#24130A] shadow-[0_24px_60px_-15px_rgba(0,0,0,0.75)] ring-1 ring-white/15 sm:max-w-[355px]">
                    <canvas
                        x-ref="twibbonCanvas"
                        width="1080"
                        height="1350"
                        class="h-full w-full touch-none select-none"
                        :class="twibbonUserImage ? 'cursor-grab active:cursor-grabbing' : 'cursor-default'"
                        @pointerdown="startTwibbonDrag($event)"
                        @pointermove="moveTwibbonDrag($event)"
                        @pointerup="endTwibbonDrag()"
                        @pointerleave="endTwibbonDrag()"
                    ></canvas>
                </div>

                {{-- Panduan Geser / Bilah Kontrol Zoom Ramah Sentuh --}}
                <p x-show="!twibbonUserImage" class="relative z-10 mt-3 text-center text-[11px] font-medium text-amber-100/70">
                    Unggah foto di sebelah kanan untuk menggeser dan mengatur ukuran.
                </p>

                <div x-show="twibbonUserImage" x-cloak class="relative z-10 mt-3.5 w-full max-w-[355px] rounded-2xl border border-white/15 bg-white/10 px-3.5 py-2.5 text-white backdrop-blur-md">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="text-[11px] font-extrabold uppercase tracking-wider text-amber-100">Ukuran Foto</span>
                            <span class="rounded-md bg-black/35 px-1.5 py-0.5 text-[10px] font-bold tabular-nums text-[#FCD34D]" x-text="Math.round(twibbonZoom * 100) + '%'"></span>
                        </div>
                        <button type="button" @click="resetTwibbonPosition()" class="lt4-press inline-flex cursor-pointer items-center gap-1 rounded-lg border border-white/15 bg-white/10 px-2.5 py-1 text-[11px] font-bold text-white transition hover:bg-white/20">
                            <i data-lucide="rotate-ccw" class="h-3 w-3 text-[#FCD34D]"></i>
                            <span>Reset Posisi</span>
                        </button>
                    </div>
                    <div class="mt-2.5 flex items-center gap-2.5">
                        <button type="button" @click="stepTwibbonZoom(-0.1)" aria-label="Perkecil foto" class="lt4-press flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-lg border border-white/15 bg-white/10 text-white transition hover:bg-white/20">
                            <i data-lucide="minus" class="h-3.5 w-3.5"></i>
                        </button>
                        <input
                            id="twibbonZoomInput"
                            type="range"
                            min="0.6"
                            max="2.5"
                            step="0.02"
                            x-model.number="twibbonZoom"
                            @input="twibbonGenerated = false; renderTwibbon()"
                            class="h-1.5 w-full cursor-pointer appearance-none rounded-lg bg-white/25 accent-[#F59E0B]"
                        >
                        <button type="button" @click="stepTwibbonZoom(0.1)" aria-label="Perbesar foto" class="lt4-press flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-lg border border-white/15 bg-white/10 text-white transition hover:bg-white/20">
                            <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Panel Kanan: Studio Pengaturan Bersih & Ramah Pengguna --}}
            <div class="flex flex-col justify-between gap-5 bg-[#FFFEFC] p-6 sm:p-7 lg:col-span-6 lg:overflow-y-auto">
                <div>
                    {{-- Header Studio --}}
                    <div class="flex items-start justify-between gap-3 border-b border-[#EFE6DC] pb-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl border border-[#E7DDD3] bg-white p-1.5 shadow-xs">
                                <img src="{{ asset('images/logos/logo-lt4.png') }}" alt="LT-IV Aceh" class="h-full w-auto object-contain">
                            </span>
                            <div>
                                <h3 class="font-display text-lg font-extrabold tracking-tight text-[#2E1A0F] sm:text-xl">Studio Twibbon LT-IV Aceh 2027</h3>
                                <p class="mt-0.5 text-xs font-medium text-[#6B5B4E]">Gratis &amp; aman · Foto diproses langsung di HP/laptop Anda</p>
                            </div>
                        </div>
                        <button type="button" @click="twibbonModalOpen = false" class="lt4-press flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#E7DDD3] bg-white text-slate-600 transition hover:bg-red-50 hover:text-red-600" aria-label="Tutup studio twibbon">
                            <i data-lucide="x" class="h-4 w-4"></i>
                        </button>
                    </div>

                    <div class="mt-5 space-y-5">
                        {{-- Langkah 1: Pilih Foto --}}
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <label class="text-xs font-extrabold uppercase tracking-wider text-[#2E1A0F]">1. Pilih Foto Anda</label>
                                <button
                                    type="button"
                                    x-show="twibbonUserImage"
                                    x-cloak
                                    @click="clearTwibbonPhoto()"
                                    class="cursor-pointer text-[11px] font-bold text-[#B51F20] hover:underline"
                                >
                                    Hapus Foto
                                </button>
                            </div>

                            <label
                                @dragover.prevent="twibbonDragOver = true"
                                @dragleave.prevent="twibbonDragOver = false"
                                @drop.prevent="twibbonDragOver = false; handleTwibbonDrop($event)"
                                class="mt-2 flex cursor-pointer items-center gap-3.5 rounded-2xl border-2 border-dashed px-4 py-3.5 transition"
                                :class="twibbonDragOver ? 'border-[#B51F20] bg-[#FEF2F2]/70' : 'border-[#DFD2C5] bg-[#FAF7F4] hover:border-[#D97706] hover:bg-white'"
                            >
                                <input x-ref="twibbonFileInput" type="file" accept="image/*" @change="handleTwibbonFile($event)" class="sr-only">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-b from-[#4A2C1D] to-[#2E1A0F] text-[#FCD34D] shadow-sm">
                                    <i data-lucide="camera" class="h-5 w-5"></i>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-xs font-extrabold text-[#2E1A0F]" x-text="twibbonFileName ? twibbonFileName : 'Ketuk untuk unggah foto terbaik Anda'"></p>
                                    <p class="mt-0.5 text-[11px] font-medium text-[#6B5B4E]" x-text="twibbonUserImage ? 'Ketuk lagi untuk ganti foto lain (JPG / PNG / WEBP)' : 'Tidak diunggah ke server — langsung siap pakai'"></p>
                                </div>
                            </label>
                        </div>

                        {{-- Langkah 2: Pilih Desain Bingkai (3 Gaya Resmi) --}}
                        <div>
                            <label class="block text-xs font-extrabold uppercase tracking-wider text-[#2E1A0F]">2. Pilih Desain Bingkai</label>
                            <div class="mt-2 grid grid-cols-3 gap-2.5">
                                <button
                                    type="button"
                                    @click="twibbonFrame = 'editorial'; twibbonGenerated = false; renderTwibbon()"
                                    class="lt4-press flex cursor-pointer flex-col items-center gap-2 rounded-2xl border p-2.5 text-center transition"
                                    :class="twibbonFrame === 'editorial'
                                        ? 'border-[#B51F20] bg-[#FEF2F2] text-[#2E1A0F] shadow-sm ring-2 ring-[#B51F20]/15'
                                        : 'border-[#E7DDD3] bg-white text-[#4A2C1D] hover:border-[#D97706]/50 hover:bg-[#FAF7F4]'"
                                >
                                    <span class="relative flex h-14 w-11 flex-col justify-end overflow-hidden rounded-lg bg-gradient-to-b from-[#5B3A29] via-[#3B2114] to-[#24130A] p-1.5 ring-1 ring-black/10">
                                        <span class="h-3.5 w-0.5 rounded-full bg-[#B51F20]"></span>
                                        <span class="mt-0.5 h-0.5 w-6 rounded-full bg-[#F59E0B]"></span>
                                        <span class="mt-0.5 h-1 w-7 rounded-full bg-white"></span>
                                    </span>
                                    <span class="font-display text-[11px] font-extrabold leading-tight">Editorial LT-4</span>
                                </button>

                                <button
                                    type="button"
                                    @click="twibbonFrame = 'polaroid'; twibbonGenerated = false; renderTwibbon()"
                                    class="lt4-press flex cursor-pointer flex-col items-center gap-2 rounded-2xl border p-2.5 text-center transition"
                                    :class="twibbonFrame === 'polaroid'
                                        ? 'border-[#4A2C1D] bg-[#FAF3EA] text-[#2E1A0F] shadow-sm ring-2 ring-[#4A2C1D]/15'
                                        : 'border-[#E7DDD3] bg-white text-[#4A2C1D] hover:border-[#4A2C1D]/45 hover:bg-[#FAF7F4]'"
                                >
                                    <span class="flex h-14 w-11 flex-col items-center justify-between overflow-hidden rounded-lg border border-[#DFD2C5] bg-[#FCF9F4] p-1.5">
                                        <span class="h-7 w-full rounded bg-[#4A2C1D]/85"></span>
                                        <span class="flex w-full items-center justify-between">
                                            <span class="h-1 w-4 rounded-full bg-[#4A2C1D]"></span>
                                            <span class="h-2 w-2 rounded-sm bg-[#B51F20]"></span>
                                        </span>
                                    </span>
                                    <span class="font-display text-[11px] font-extrabold leading-tight">Poster Bingkai</span>
                                </button>

                                <button
                                    type="button"
                                    @click="twibbonFrame = 'stage'; twibbonGenerated = false; renderTwibbon()"
                                    class="lt4-press flex cursor-pointer flex-col items-center gap-2 rounded-2xl border p-2.5 text-center transition"
                                    :class="twibbonFrame === 'stage'
                                        ? 'border-[#15803D] bg-[#F0FDF4] text-[#14532D] shadow-sm ring-2 ring-[#15803D]/15'
                                        : 'border-[#E7DDD3] bg-white text-[#4A2C1D] hover:border-[#15803D]/45 hover:bg-[#FAF7F4]'"
                                >
                                    <span class="flex h-14 w-11 flex-col overflow-hidden rounded-lg border border-[#E7DDD3] bg-white">
                                        <span class="h-1.5 w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></span>
                                        <span class="m-1 flex-1 rounded bg-[#EFE4D7]"></span>
                                        <span class="h-3 w-full bg-[#B51F20]"></span>
                                    </span>
                                    <span class="font-display text-[11px] font-extrabold leading-tight">Panggung</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Langkah 3: Unduh Langsung 1-Klik & Salin Caption --}}
                <div class="space-y-2.5 border-t border-[#EFE6DC] pt-4">
                    <button
                        type="button"
                        @click="downloadTwibbon()"
                        class="lt4-press inline-flex h-12 w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#B51F20] to-[#8F1718] px-5 text-sm font-extrabold text-white shadow-[0_12px_26px_-8px_rgba(181,31,32,0.55)] transition hover:brightness-110"
                    >
                        <i data-lucide="download" class="h-4 w-4"></i>
                        <span>Unduh Twibbon (PNG HD)</span>
                    </button>

                    <button
                        type="button"
                        @click="copyTwibbonCaption()"
                        class="lt4-press inline-flex h-10 w-full cursor-pointer items-center justify-center gap-2 rounded-full border border-[#DFD2C5] bg-white px-4 text-xs font-extrabold text-[#4A2C1D] transition hover:bg-[#FAF7F4]"
                    >
                        <i data-lucide="copy" class="h-3.5 w-3.5 text-[#D97706]"></i>
                        <span>Salin Caption IG / WA</span>
                    </button>
                    <p class="text-center text-[11px] font-medium text-[#8C7A6B]">
                        Hasil akhir berukuran <strong>1080×1350 px (HD)</strong> siap diunggah ke Instagram &amp; WhatsApp.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function lt4Landing() {
        return {
            heroIndex: 0,
            heroSlides: [
                { image: '{{ asset("images/gallery/seulawah-drone-panorama.jpg") }}', caption: 'Drone View · Panorama Seulawah Scout Camp, Pidie, Aceh' },
                { image: '{{ asset("images/gallery/seulawah-gerbang-utama.jpg") }}', caption: 'Gerbang Utama Ikonik Seulawah Scout Camp, Pidie, Aceh' },
                { image: '{{ asset("images/gallery/seulawah-drone-arena.jpg") }}', caption: 'Drone View · Arena Lomba & Pionering LT-IV Aceh' },
                { image: '{{ asset("images/gallery/seulawah-drone-senja.jpg") }}', caption: 'Drone View · Suasana Senja Perkemahan Seulawah' },
            ],
            countdown: { days: '00', hours: '00', minutes: '00', seconds: '00' },
            logoPreviewBg: 'warm',

            alurIndex: 0,
            alurSteps: [
                {
                    step: '01',
                    label: 'Siapkan Regu & Berkas',
                    sub: '8 Inti + 2 Cadangan',
                    desc: 'Setiap kabupaten/kota mengirimkan 1 Regu Putra dan 1 Regu Putri terbaik (8 anggota inti dipimpin PINRU + 2 cadangan). Pastikan usia peserta tidak melewati batas maksimal 15 tahun dan nama di Akta Lahir, Kartu Pelajar, serta BPJS sama persis karena pendaftaran regu dikunci setelah finalisasi Kwarcab dan setiap koreksi memerlukan pengajuan sanggahan resmi ke Kwarda Aceh.',
                    highlights: ['Batas Usia Maks. 15 Tahun', 'Nama Akta, Kartu Pelajar & BPJS Sama', '2 Cadangan Siaga Jika Inti Gugur'],
                    ctaLabel: 'Cek Syarat & Berkas',
                    ctaUrl: '{{ route("pendaftaran") }}',
                },
                {
                    step: '02',
                    label: 'Lolos Berkas & Daftar Ulang',
                    sub: 'Online & Cek Fisik Saree',
                    desc: 'Berkas peserta diperiksa panitia Kwarda dua kali: seleksi online sebelum berangkat, lalu pencocokan dokumen asli saat tiba di Seulawah Scout Camp, Pidie, Aceh. Regu yang dinyatakan sah langsung menerima Nomor Urut tampil, Kode Regu, Nomor Peserta, dan lokasi kapling tenda.',
                    highlights: ['Wajib Bawa Dokumen Asli ke Saree', 'Dapat Nomor Urut & Kode Regu', 'Penetapan Kapling Tenda Resmi'],
                    ctaLabel: 'Panduan Daftar Ulang',
                    ctaUrl: '{{ route("pendaftaran") }}',
                },
                {
                    step: '03',
                    label: 'Berlomba di 32 Mata Lomba',
                    sub: '4 Hari · 4–7 April 2027',
                    desc: 'Selama 4 hari di Seulawah Scout Camp, Pidie, Aceh, regu bertanding di 32 mata lomba mulai dari Morse, Pionering, Penjelajahan Kompas, hingga Seni Budaya Aceh. Dewan juri menilai murni berdasarkan Kode Regu tanpa melihat asal sekolah atau kabupaten agar hasil benar-benar objektif dan adil.',
                    highlights: ['Hadir 15 Menit Sebelum Jadwal', 'Dinilai Murni Pakai Kode Regu', 'Nilai Juri Masuk Maks. 60 Menit'],
                    ctaLabel: 'Lihat Jadwal 4 Hari',
                    ctaUrl: '{{ route("jadwal") }}',
                },
                {
                    step: '04',
                    label: 'Pantau Skor & Menuju LT-V',
                    sub: 'Terbuka & Transparan',
                    desc: 'Regu, pembina, dan orang tua dapat memantau progres penilaian juri secara langsung dari HP maupun layar di posko utama. Nilai akhir tiap lomba baru muncul setelah seluruh juri selesai menilai—regu berprestasi tinggi akan mewakili Provinsi Aceh ke LT-V Nasional.',
                    highlights: ['Skor Muncul Setelah Semua Juri Input', 'Bisa Dipantau Orang Tua & Pembina', 'Tiket Wakil Aceh ke LT-V Nasional'],
                    ctaLabel: 'Buka Live Score',
                    ctaUrl: '{{ route("tv-mode") }}',
                },
            ],

            galleryFilter: 'semua',
            galleryTabs: [
                { key: 'semua', label: 'Semua' },
                { key: 'drone', label: 'Drone View' },
                { key: 'gerbang', label: 'Gerbang & Area' },
                { key: 'suasana', label: 'Suasana Kemah' },
            ],
            galleryItems: [
                {
                    image: '{{ asset("images/gallery/seulawah-drone-panorama.jpg") }}',
                    category: 'drone',
                    categoryLabel: 'Drone View',
                    title: 'Panorama Kawasan Seulawah Scout Camp, Pidie, Aceh',
                    caption: 'Tampak udara 82 hektare dataran tinggi Saree dengan pendopo utama, lapangan upacara, blok tenda kontingen, dan latar Gunung Seulawah Agam.',
                },
                {
                    image: '{{ asset("images/gallery/seulawah-gerbang-utama.jpg") }}',
                    category: 'gerbang',
                    categoryLabel: 'Gerbang Utama',
                    title: 'Gerbang Utama Seulawah Scout Camp',
                    caption: 'Ikon pintu masuk utama kawasan perkemahan pramuka Kwarda Aceh di Saree berpadu ornamen arsitektur Aceh yang asri.',
                },
                {
                    image: '{{ asset("images/gallery/seulawah-drone-arena.jpg") }}',
                    category: 'drone',
                    categoryLabel: 'Drone View',
                    title: 'Arena Pionering & Lapangan Upacara LT-IV',
                    caption: 'Sudut pandang udara menara pionering bambu, jembatan tali, formasi apel regu, dan terasering tenda di bukit pinus.',
                },
                {
                    image: '{{ asset("images/gallery/seulawah-drone-senja.jpg") }}',
                    category: 'suasana',
                    categoryLabel: 'Suasana Senja',
                    title: 'Lentera Malam & Api Unggun Seulawah',
                    caption: 'Pencahayaan tenda-tenda kontingen dan pelataran api unggun saat senja di kaki Gunung Seulawah Agam.',
                },
                {
                    image: '{{ asset("images/hero/saree-1.jpg") }}',
                    category: 'suasana',
                    categoryLabel: 'Suasana Pagi',
                    title: 'Kabut Pagi Kaki Gunung Seulawah',
                    caption: 'Suasana sejuk pagi hari di kawasan Saree sebelum dimulainya apel pagi dan rangkaian lomba hari pertama.',
                },
                {
                    image: '{{ asset("images/hero/saree-2.jpg") }}',
                    category: 'gerbang',
                    categoryLabel: 'Tapak Kemah',
                    title: 'Sektor Kapling Regu Putra & Putri',
                    caption: 'Penataan sektor perkemahan antar-Kwarcab yang terhubung jalur akses posko administrasi dan posko juri.',
                },
            ],
            galleryModalOpen: false,
            activeGalleryIndex: 0,

            scheduleDays: @json($scheduleDays),
            scheduleDay: 0,
            scheduleSession: 'semua',
            scheduleSessionTabs: [
                { key: 'semua', label: 'Semua' },
                { key: 'pagi', label: 'Pagi' },
                { key: 'siang', label: 'Siang' },
                { key: 'malam', label: 'Malam' },
            ],

            flyerModalOpen: false,
            newsModalOpen: false,
            selectedNews: null,

            twibbonModalOpen: false,
            twibbonFrame: 'editorial',
            twibbonFileName: '',
            twibbonZoom: 1,
            twibbonOffsetX: 0,
            twibbonOffsetY: 0,
            twibbonDragging: false,
            twibbonDragOver: false,
            twibbonDragStartX: 0,
            twibbonDragStartY: 0,
            twibbonUserImage: null,
            twibbonAssetsLoaded: false,
            twibbonAssets: { sample: null, logos: [] },
            twibbonGenerated: false,
            twibbonDataUrl: '',

            init() {
                setInterval(() => this.nextSlide(), 5000);
                this.startCountdown();
                this.$watch('alurIndex', () => this.$nextTick(() => window.refreshLucide?.()));
                this.$watch('galleryFilter', () => this.$nextTick(() => window.refreshLucide?.()));
                this.$watch('scheduleDay', () => this.$nextTick(() => window.refreshLucide?.()));
                this.$watch('scheduleSession', () => this.$nextTick(() => window.refreshLucide?.()));
                this.$watch('flyerModalOpen', () => this.syncBodyScroll());
                this.$watch('galleryModalOpen', () => this.syncBodyScroll());
                this.$watch('newsModalOpen', () => this.syncBodyScroll());
                this.$watch('twibbonModalOpen', () => this.syncBodyScroll());
                this.$nextTick(() => window.refreshLucide?.());
            },

            syncBodyScroll() {
                const anyOpen = this.flyerModalOpen || this.galleryModalOpen || this.newsModalOpen || this.twibbonModalOpen;
                document.body.style.overflow = anyOpen ? 'hidden' : '';
            },

            get activeScheduleDay() {
                return this.scheduleDays.find((d) => d.day_number === this.scheduleDay) || this.scheduleDays[0] || null;
            },

            get filteredScheduleItems() {
                const items = this.activeScheduleDay?.items || [];
                if (this.scheduleSession === 'semua') return items;
                return items.filter((item) => item.session === this.scheduleSession);
            },

            sessionCount(key) {
                const items = this.activeScheduleDay?.items || [];
                if (key === 'semua') return items.length;
                return items.filter((item) => item.session === key).length;
            },

            selectScheduleDay(dayNum) {
                this.scheduleDay = dayNum;
                this.scheduleSession = 'semua';
            },

            scheduleStatusLabel(status) {
                return { selesai: 'Final', input_nilai: 'Input Nilai', eskalasi_telat: 'Eskalasi Telat', berlangsung: 'Berlangsung', terjadwal: 'Terjadwal' }[status] || status;
            },

            scheduleStatusClass(status) {
                return {
                    selesai: 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200',
                    input_nilai: 'bg-amber-50 text-[#B45309] ring-1 ring-amber-200',
                    eskalasi_telat: 'bg-red-50 text-red-700 ring-1 ring-red-200',
                    berlangsung: 'bg-sky-50 text-sky-700 ring-1 ring-sky-200',
                    terjadwal: 'bg-slate-100 text-slate-600',
                }[status] || 'bg-slate-100 text-slate-600';
            },

            scheduleStatusDotClass(status) {
                return {
                    selesai: 'bg-emerald-500',
                    input_nilai: 'bg-amber-500',
                    eskalasi_telat: 'bg-red-500',
                    berlangsung: 'bg-sky-500',
                    terjadwal: 'bg-slate-300',
                }[status] || 'bg-slate-300';
            },

            get activeAlur() {
                return this.alurSteps[this.alurIndex] || this.alurSteps[0];
            },

            galleryCount(key) {
                if (key === 'semua') return this.galleryItems.length;
                return this.galleryItems.filter((item) => item.category === key).length;
            },

            get filteredGallery() {
                if (this.galleryFilter === 'semua') return this.galleryItems;
                return this.galleryItems.filter((item) => item.category === this.galleryFilter);
            },

            get activeGalleryItem() {
                const list = this.filteredGallery;
                return list[this.activeGalleryIndex] || list[0] || null;
            },

            openGalleryModal(idx) {
                this.activeGalleryIndex = idx;
                this.galleryModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            nextGallery() {
                const len = this.filteredGallery.length;
                if (!len) return;
                this.activeGalleryIndex = (this.activeGalleryIndex + 1) % len;
            },

            prevGallery() {
                const len = this.filteredGallery.length;
                if (!len) return;
                this.activeGalleryIndex = (this.activeGalleryIndex - 1 + len) % len;
            },

            nextSlide() {
                this.heroIndex = (this.heroIndex + 1) % this.heroSlides.length;
            },

            prevSlide() {
                this.heroIndex = (this.heroIndex - 1 + this.heroSlides.length) % this.heroSlides.length;
            },

            startCountdown() {
                const target = new Date('{{ $activeEvent->start_date->toIso8601String() }}').getTime();
                const update = () => {
                    const diff = Math.max(0, target - Date.now());
                    this.countdown = {
                        days: String(Math.floor(diff / (1000 * 60 * 60 * 24))).padStart(2, '0'),
                        hours: String(Math.floor((diff / (1000 * 60 * 60)) % 24)).padStart(2, '0'),
                        minutes: String(Math.floor((diff / (1000 * 60)) % 60)).padStart(2, '0'),
                        seconds: String(Math.floor((diff / 1000) % 60)).padStart(2, '0'),
                    };
                };
                update();
                setInterval(update, 1000);
            },

            openFlyerModal() {
                this.flyerModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            openNewsModal(post) {
                this.selectedNews = post;
                this.newsModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
            },

            async shareFlyer() {
                const url = '{{ route("berita") }}';
                navigator.clipboard?.writeText(url);
                window.Lt4Toast?.fire({ icon: 'success', title: 'Link Flyer Utama disalin!' });
            },

            async openTwibbonModal() {
                this.twibbonModalOpen = true;
                this.$nextTick(() => window.refreshLucide?.());
                await this.preloadTwibbonAssets();
                this.$nextTick(() => this.renderTwibbon());
            },

            preloadTwibbonAssets() {
                if (this.twibbonAssetsLoaded) return Promise.resolve();

                const loadImg = (src) => new Promise((resolve) => {
                    const img = new Image();
                    img.onload = () => resolve(img);
                    img.onerror = () => resolve(null);
                    img.src = src;
                });

                return Promise.all([
                    loadImg('{{ asset("images/gallery/seulawah-drone-arena.jpg") }}'),
                    loadImg('{{ asset("images/logos/logo-kwarnas-pramuka.png") }}'),
                    loadImg('{{ asset("images/logos/logo-kwarda-aceh.png") }}'),
                    loadImg('{{ asset("images/logos/logo-lt4.png") }}'),
                    loadImg('{{ asset("images/logos/logo-wosm-scout-2024.svg") }}'),
                ]).then(([sample, logoKwarnas, logoKwarda, logoLt4, logoWosm]) => {
                    this.twibbonAssets = {
                        sample,
                        lt4Logo: logoLt4,
                        logos: [logoKwarnas, logoKwarda, logoWosm].filter(Boolean),
                    };
                    this.twibbonAssetsLoaded = true;
                });
            },

            handleTwibbonFile(event) {
                const file = event?.target?.files?.[0];
                if (!file) return;
                this.readTwibbonFile(file);
            },

            handleTwibbonDrop(event) {
                const file = event?.dataTransfer?.files?.[0];
                if (!file) return;
                this.readTwibbonFile(file);
            },

            readTwibbonFile(file) {
                if (!file.type || !file.type.startsWith('image/')) {
                    window.Lt4Toast?.fire({ icon: 'error', title: 'Pilih berkas gambar (JPG, PNG, WEBP).' });
                    return;
                }

                this.twibbonFileName = file.name;
                const reader = new FileReader();
                reader.onload = (e) => {
                    const img = new Image();
                    img.onload = () => {
                        this.twibbonUserImage = img;
                        this.twibbonZoom = 1;
                        this.twibbonOffsetX = 0;
                        this.twibbonOffsetY = 0;
                        this.twibbonGenerated = false;
                        this.renderTwibbon();
                    };
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            },

            stepTwibbonZoom(delta) {
                const next = Math.min(2.5, Math.max(0.6, Math.round((this.twibbonZoom + delta) * 100) / 100));
                this.twibbonZoom = next;
                this.twibbonGenerated = false;
                this.renderTwibbon();
            },

            resetTwibbonPosition() {
                this.twibbonZoom = 1;
                this.twibbonOffsetX = 0;
                this.twibbonOffsetY = 0;
                this.twibbonGenerated = false;
                this.renderTwibbon();
            },

            clearTwibbonPhoto() {
                this.twibbonUserImage = null;
                this.twibbonFileName = '';
                this.twibbonZoom = 1;
                this.twibbonOffsetX = 0;
                this.twibbonOffsetY = 0;
                this.twibbonGenerated = false;
                this.twibbonDataUrl = '';
                if (this.$refs.twibbonFileInput) {
                    this.$refs.twibbonFileInput.value = '';
                }
                this.renderTwibbon();
            },

            startTwibbonDrag(event) {
                if (!this.twibbonUserImage) return;
                this.twibbonDragging = true;
                this.twibbonDragStartX = event.clientX;
                this.twibbonDragStartY = event.clientY;
            },

            moveTwibbonDrag(event) {
                if (!this.twibbonDragging || !this.twibbonUserImage) return;
                const canvas = this.$refs.twibbonCanvas;
                if (!canvas) return;
                const rect = canvas.getBoundingClientRect();
                const ratio = canvas.width / Math.max(rect.width, 1);
                this.twibbonOffsetX += (event.clientX - this.twibbonDragStartX) * ratio;
                this.twibbonOffsetY += (event.clientY - this.twibbonDragStartY) * ratio;
                this.twibbonDragStartX = event.clientX;
                this.twibbonDragStartY = event.clientY;
                this.twibbonGenerated = false;
                this.renderTwibbon();
            },

            endTwibbonDrag() {
                this.twibbonDragging = false;
            },

            drawRoundedRectPath(ctx, x, y, width, height, radius) {
                ctx.beginPath();
                if (typeof ctx.roundRect === 'function') {
                    ctx.roundRect(x, y, width, height, radius);
                    return;
                }
                const r = Math.min(radius, width / 2, height / 2);
                ctx.moveTo(x + r, y);
                ctx.arcTo(x + width, y, x + width, y + height, r);
                ctx.arcTo(x + width, y + height, x, y + height, r);
                ctx.arcTo(x, y + height, x, y, r);
                ctx.arcTo(x, y, x + width, y, r);
                ctx.closePath();
            },

            renderTwibbon() {
                const canvas = this.$refs.twibbonCanvas;
                if (!canvas) return;
                const ctx = canvas.getContext('2d');
                if (!ctx) return;

                const W = 1080;
                const H = 1350;
                const photo = this.twibbonUserImage || this.twibbonAssets.sample;
                const logos = this.twibbonAssets.logos || [];
                const lt4Logo = this.twibbonAssets.lt4Logo || null;
                const displayFont = '"Plus Jakarta Sans", Figtree, sans-serif';

                const drawLogoStrip = (startX, y, slotH, gap, dividerColor) => {
                    let lx = startX;
                    logos.forEach((logo, idx) => {
                        const aspect = logo.width && logo.height ? logo.width / logo.height : 1;
                        const targetW = Math.min(54, slotH * aspect);
                        const finalH = targetW / aspect;
                        ctx.drawImage(logo, lx, y + (slotH - finalH) / 2, targetW, finalH);
                        lx += targetW + gap;
                        if (idx < logos.length - 1) {
                            ctx.fillStyle = dividerColor;
                            ctx.fillRect(lx - gap / 2 - 1, y + slotH * 0.2, 2, slotH * 0.6);
                        }
                    });
                };

                const drawPhotoInBox = (bx, by, bw, bh) => {
                    if (!photo || !photo.width || !photo.height) return;
                    const baseScale = Math.max(bw / photo.width, bh / photo.height);
                    const scale = this.twibbonUserImage ? baseScale * this.twibbonZoom : baseScale;
                    const drawW = photo.width * scale;
                    const drawH = photo.height * scale;
                    const offsetX = this.twibbonUserImage ? this.twibbonOffsetX : 0;
                    const offsetY = this.twibbonUserImage ? this.twibbonOffsetY : 0;
                    const drawX = bx + (bw - drawW) / 2 + offsetX;
                    const drawY = by + (bh - drawH) / 2 + offsetY;
                    ctx.drawImage(photo, drawX, drawY, drawW, drawH);
                };

                ctx.clearRect(0, 0, W, H);

                if (this.twibbonFrame === 'stage') {
                    // GAYA C: PANGGUNG KONTINGEN (MODERN NATIONAL CHAMPIONSHIP 4-COLOR)
                    ctx.fillStyle = '#FFFFFF';
                    ctx.fillRect(0, 0, W, H);

                    // Top 4-color official bar
                    const topBar = ctx.createLinearGradient(0, 0, W, 0);
                    topBar.addColorStop(0, '#4A2C1D');
                    topBar.addColorStop(0.35, '#B51F20');
                    topBar.addColorStop(0.7, '#F59E0B');
                    topBar.addColorStop(1, '#15803D');
                    ctx.fillStyle = topBar;
                    ctx.fillRect(0, 0, W, 20);

                    // Header strip
                    if (logos.length > 0) {
                        drawLogoStrip(52, 42, 46, 20, '#E0D2C5');
                    }
                    this.drawRoundedRectPath(ctx, W - 52 - 330, 44, 330, 42, 21);
                    ctx.fillStyle = '#FEF2F2';
                    ctx.fill();
                    ctx.strokeStyle = '#FECACA';
                    ctx.lineWidth = 2;
                    ctx.stroke();
                    ctx.fillStyle = '#B51F20';
                    ctx.font = '800 16px ' + displayFont;
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText('SIAP SUKSESKAN LT-IV ACEH', W - 52 - 165, 66);

                    // Main framed photo
                    const fx = 52;
                    const fy = 118;
                    const fw = W - 104;
                    const fh = 944;
                    ctx.save();
                    ctx.shadowColor = 'rgba(46, 26, 15, 0.16)';
                    ctx.shadowBlur = 28;
                    ctx.shadowOffsetY = 10;
                    this.drawRoundedRectPath(ctx, fx, fy, fw, fh, 32);
                    ctx.fillStyle = '#24130A';
                    ctx.fill();
                    ctx.restore();

                    ctx.save();
                    this.drawRoundedRectPath(ctx, fx, fy, fw, fh, 32);
                    ctx.clip();
                    drawPhotoInBox(fx, fy, fw, fh);
                    ctx.restore();

                    // Official bottom championship footer
                    const footGrad = ctx.createLinearGradient(0, 1094, W, H);
                    footGrad.addColorStop(0, '#3B2114');
                    footGrad.addColorStop(0.65, '#8F1718');
                    footGrad.addColorStop(1, '#B51F20');
                    ctx.fillStyle = footGrad;
                    ctx.fillRect(0, 1094, W, H - 1094);

                    if (lt4Logo && lt4Logo.width && lt4Logo.height) {
                        const lh = 132;
                        const lw = lh * (lt4Logo.width / lt4Logo.height);
                        this.drawRoundedRectPath(ctx, 52, 1134, lw + 42, 174, 24);
                        ctx.fillStyle = 'rgba(255, 255, 255, 0.96)';
                        ctx.fill();
                        ctx.drawImage(lt4Logo, 73, 1155, lw, lh);
                    }

                    const tx = lt4Logo ? 290 : 56;
                    ctx.textAlign = 'left';
                    ctx.textBaseline = 'middle';
                    ctx.fillStyle = '#FCD34D';
                    ctx.font = '800 20px ' + displayFont;
                    ctx.fillText('KWARDA GERAKAN PRAMUKA ACEH', tx, 1166);
                    ctx.fillStyle = '#FFFFFF';
                    ctx.font = '800 58px ' + displayFont;
                    ctx.fillText('LT-IV ACEH 2027', tx, 1226);
                    ctx.fillStyle = 'rgba(255, 248, 235, 0.9)';
                    ctx.font = '600 20px ' + displayFont;
                    ctx.fillText('4–7 April 2027 · Seulawah Scout Camp, Pidie', tx, 1278);

                    return;
                }

                if (this.twibbonFrame === 'polaroid') {
                    // GAYA B: POSTER BINGKAI (GALERI IVORY PORTRAIT 4:5 · BERSIH TANPA MENUTUPI FOTO)
                    const bgGrad = ctx.createLinearGradient(0, 0, 0, H);
                    bgGrad.addColorStop(0, '#FCF9F4');
                    bgGrad.addColorStop(1, '#F3E9DB');
                    ctx.fillStyle = bgGrad;
                    ctx.fillRect(0, 0, W, H);

                    ctx.strokeStyle = 'rgba(74, 44, 29, 0.12)';
                    ctx.lineWidth = 2;
                    ctx.strokeRect(18, 18, W - 36, H - 36);

                    if (logos.length > 0) {
                        drawLogoStrip(50, 42, 48, 18, '#D9C8B6');
                    }

                    const topPillW = 294;
                    const topPillH = 44;
                    this.drawRoundedRectPath(ctx, W - 48 - topPillW, 45, topPillW, topPillH, 22);
                    ctx.fillStyle = '#3B2114';
                    ctx.fill();
                    ctx.fillStyle = '#FCD34D';
                    ctx.font = '800 16px ' + displayFont;
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText('KWARDA ACEH · 2027', W - 48 - topPillW / 2, 45 + topPillH / 2 + 1);

                    const fx = 46;
                    const fy = 120;
                    const fw = 988;
                    const fh = 954;

                    ctx.save();
                    ctx.shadowColor = 'rgba(59, 33, 20, 0.14)';
                    ctx.shadowBlur = 24;
                    ctx.shadowOffsetY = 8;
                    this.drawRoundedRectPath(ctx, fx, fy, fw, fh, 34);
                    ctx.fillStyle = '#24130A';
                    ctx.fill();
                    ctx.restore();

                    ctx.save();
                    this.drawRoundedRectPath(ctx, fx, fy, fw, fh, 34);
                    ctx.clip();
                    drawPhotoInBox(fx, fy, fw, fh);
                    ctx.restore();

                    ctx.save();
                    this.drawRoundedRectPath(ctx, fx, fy, fw, fh, 34);
                    ctx.strokeStyle = 'rgba(74, 44, 29, 0.14)';
                    ctx.lineWidth = 3;
                    ctx.stroke();
                    ctx.restore();

                    // Footer Editorial Di Bawah Foto
                    ctx.textAlign = 'left';
                    ctx.textBaseline = 'middle';

                    ctx.fillStyle = '#B51F20';
                    ctx.font = '800 20px ' + displayFont;
                    ctx.fillText('SIAP SUKSESKAN · LOMBA TINGKAT IV', 50, 1138);

                    ctx.fillStyle = '#2E1A0F';
                    ctx.font = '800 66px ' + displayFont;
                    ctx.fillText('LT-IV ACEH 2027', 50, 1202);

                    ctx.fillStyle = '#7A523B';
                    ctx.font = '600 21px ' + displayFont;
                    ctx.fillText('Seulawah Scout Camp, Pidie, Aceh', 50, 1264);

                    // Badge Kalender macOS Merah LT-4 di Kanan Bawah
                    const bx = W - 50 - 126;
                    const by = 1134;
                    const bw = 126;
                    const bh = 132;

                    ctx.save();
                    ctx.shadowColor = 'rgba(59, 33, 20, 0.20)';
                    ctx.shadowBlur = 20;
                    ctx.shadowOffsetY = 6;
                    this.drawRoundedRectPath(ctx, bx, by, bw, bh, 24);
                    ctx.fillStyle = '#FFFFFF';
                    ctx.fill();
                    ctx.restore();

                    ctx.save();
                    this.drawRoundedRectPath(ctx, bx, by, bw, bh, 24);
                    ctx.clip();
                    ctx.fillStyle = '#B51F20';
                    ctx.fillRect(bx, by, bw, 36);
                    ctx.restore();

                    this.drawRoundedRectPath(ctx, bx, by, bw, bh, 24);
                    ctx.strokeStyle = '#E7DDD3';
                    ctx.lineWidth = 2;
                    ctx.stroke();

                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillStyle = '#FFFFFF';
                    ctx.font = '800 13px ' + displayFont;
                    ctx.fillText('APRIL 2027', bx + bw / 2, by + 19);

                    ctx.fillStyle = '#2E1A0F';
                    ctx.font = '800 44px ' + displayFont;
                    ctx.fillText('4–7', bx + bw / 2, by + 79);

                    ctx.fillStyle = '#B51F20';
                    ctx.font = '800 12px ' + displayFont;
                    ctx.fillText('PIDIE', bx + bw / 2, by + 114);

                    return;
                }

                // GAYA A: EDITORIAL LT-4 (FULL-BLEED 4:5 · LOGO LT-4 & KWARDA ACEH)
                ctx.fillStyle = '#24130A';
                ctx.fillRect(0, 0, W, H);
                drawPhotoInBox(0, 0, W, H);

                const topGrad = ctx.createLinearGradient(0, 0, 0, 190);
                topGrad.addColorStop(0, 'rgba(24, 13, 7, 0.62)');
                topGrad.addColorStop(1, 'rgba(24, 13, 7, 0)');
                ctx.fillStyle = topGrad;
                ctx.fillRect(0, 0, W, 190);

                const botGrad = ctx.createLinearGradient(0, 740, 0, H);
                botGrad.addColorStop(0, 'rgba(26, 14, 7, 0)');
                botGrad.addColorStop(0.38, 'rgba(26, 14, 7, 0.56)');
                botGrad.addColorStop(0.75, 'rgba(26, 14, 7, 0.92)');
                botGrad.addColorStop(1, '#1E1008');
                ctx.fillStyle = botGrad;
                ctx.fillRect(0, 740, W, H - 740);

                ctx.strokeStyle = 'rgba(252, 211, 77, 0.28)';
                ctx.lineWidth = 4;
                ctx.strokeRect(20, 20, W - 40, H - 40);

                // Pojok Kiri Atas: Kapsul Logo Resmi
                const pillX = 48;
                const pillY = 44;
                const pillW = 248;
                const pillH = 60;

                ctx.save();
                ctx.shadowColor = 'rgba(0, 0, 0, 0.25)';
                ctx.shadowBlur = 16;
                ctx.shadowOffsetY = 4;
                this.drawRoundedRectPath(ctx, pillX, pillY, pillW, pillH, 30);
                ctx.fillStyle = 'rgba(255, 255, 255, 0.96)';
                ctx.fill();
                ctx.restore();

                if (logos.length > 0) {
                    const slotW = (pillW - 36) / logos.length;
                    logos.forEach((logo, idx) => {
                        const targetH = 38;
                        const aspect = logo.width && logo.height ? logo.width / logo.height : 1;
                        const targetW = Math.min(slotW - 10, targetH * aspect);
                        const finalH = targetW / aspect;
                        const cx = pillX + 18 + slotW * idx + slotW / 2;
                        const cy = pillY + pillH / 2;
                        ctx.drawImage(logo, cx - targetW / 2, cy - finalH / 2, targetW, finalH);

                        if (idx < logos.length - 1) {
                            const divX = pillX + 18 + slotW * (idx + 1);
                            ctx.fillStyle = '#BFA792';
                            ctx.fillRect(divX, pillY + 16, 1.5, pillH - 32);
                        }
                    });
                }

                // Pojok Kanan Atas: Tag Tanggal Event
                const tagW = 276;
                const tagH = 52;
                const tagX = W - 48 - tagW;
                const tagY = 48;

                this.drawRoundedRectPath(ctx, tagX, tagY, tagW, tagH, 26);
                ctx.fillStyle = 'rgba(28, 15, 8, 0.72)';
                ctx.fill();
                ctx.strokeStyle = 'rgba(245, 158, 11, 0.6)';
                ctx.lineWidth = 2;
                ctx.stroke();

                ctx.fillStyle = '#FCD34D';
                ctx.font = '800 16px ' + displayFont;
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillText('4–7 APR 2027 · PIDIE', tagX + tagW / 2, tagY + tagH / 2 + 1);

                // Pita Aksen Vertikal Merah Penggalang → Emas + Lockup Tipografi
                const accentGrad = ctx.createLinearGradient(0, 1054, 0, 1252);
                accentGrad.addColorStop(0, '#B51F20');
                accentGrad.addColorStop(1, '#F59E0B');
                this.drawRoundedRectPath(ctx, 60, 1054, 8, 198, 4);
                ctx.fillStyle = accentGrad;
                ctx.fill();

                ctx.textAlign = 'left';
                ctx.textBaseline = 'middle';

                ctx.fillStyle = '#FCD34D';
                ctx.font = '800 21px ' + displayFont;
                ctx.fillText('SIAP SUKSESKAN · KWARDA ACEH', 90, 1072);

                ctx.fillStyle = '#FFFFFF';
                ctx.font = '800 62px ' + displayFont;
                ctx.fillText('LOMBA TINGKAT IV', 90, 1134);

                ctx.fillStyle = '#FCD34D';
                ctx.font = '800 50px ' + displayFont;
                ctx.fillText('LT-IV ACEH 2027', 90, 1196);

                ctx.fillStyle = 'rgba(255, 248, 235, 0.88)';
                ctx.font = '600 21px ' + displayFont;
                ctx.fillText('Seulawah Scout Camp, Pidie, Aceh', 90, 1244);

                ctx.fillStyle = 'rgba(255, 255, 255, 0.16)';
                ctx.fillRect(60, 1278, W - 120, 1.5);

                ctx.fillStyle = 'rgba(255, 248, 235, 0.7)';
                ctx.font = '700 16px ' + displayFont;
                ctx.fillText('KWARTIR DAERAH GERAKAN PRAMUKA ACEH', 60, 1306);

                ctx.textAlign = 'right';
                ctx.fillStyle = 'rgba(252, 211, 77, 0.9)';
                ctx.font = '800 17px ' + displayFont;
                ctx.fillText('#LT4ACEH2027', W - 60, 1306);
            },

            generateTwibbon() {
                this.renderTwibbon();
                const canvas = this.$refs.twibbonCanvas;
                if (!canvas) return;
                this.twibbonDataUrl = canvas.toDataURL('image/png');
                this.twibbonGenerated = true;
                this.$nextTick(() => window.refreshLucide?.());
                window.Lt4Toast?.fire({ icon: 'success', title: 'Twibbon IG 4:5 siap diunduh!' });
            },

            downloadTwibbon() {
                this.renderTwibbon();
                const canvas = this.$refs.twibbonCanvas;
                if (!canvas) return;
                this.twibbonDataUrl = canvas.toDataURL('image/png');
                this.twibbonGenerated = true;
                const link = document.createElement('a');
                link.href = this.twibbonDataUrl;
                link.download = 'Twibbon-LT4-Aceh-2027-' + this.twibbonFrame + '.png';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                window.Lt4Toast?.fire({ icon: 'success', title: 'Twibbon HD berhasil diunduh!' });
            },

            copyTwibbonCaption() {
                const text = `Saya siap menyukseskan Lomba Tingkat Regu Pramuka Penggalang IV (LT-IV) Kwarda Aceh 2027!\n\n📅 4–7 April 2027\n📍 Seulawah Scout Camp, Pidie, Aceh\n\n#LT4Aceh2027 #PramukaAceh #SeulawahScoutCamp #PramukaPenggalang`;
                navigator.clipboard?.writeText(text);
                window.Lt4Toast?.fire({ icon: 'success', title: 'Caption media sosial disalin!' });
            }
        };
    }
</script>
@endpush
