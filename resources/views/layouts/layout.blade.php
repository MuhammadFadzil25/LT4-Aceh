<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#4A2C1D">

    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="shortcut icon" href="{{ asset('images/logos/logo-kwarda-aceh.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logos/logo-kwarda-aceh.png') }}">

    <title>
        @hasSection('title')
            @yield('title') — LT4 Aceh
        @else
            LT4 Aceh — Seulawah Scout Camp, Pidie, Aceh
        @endif
    </title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900|plus-jakarta-sans:600,700,800|nunito:600,700,800,900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="min-h-screen bg-white font-[Figtree] text-[#1E293B] antialiased selection:bg-[#4A2C1D] selection:text-white">

    @unless (View::hasSection('hide-chrome'))
        {{-- TOP INSTITUTIONAL STRIP --}}
        <div class="bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#3B2114] text-white">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-1.5 px-4 py-2 text-xs font-semibold sm:flex-row sm:px-6 lg:px-8">
                <div class="flex items-center gap-2 text-center sm:text-left">
                    <span class="inline-flex h-1.5 w-1.5 rounded-full bg-[#F59E0B]"></span>
                    <span class="tracking-wide text-amber-50">
                        LT-IV Pramuka Penggalang Aceh &middot; Seulawah Scout Camp, Pidie
                    </span>
                </div>
                <span class="hidden items-center gap-2 text-[11px] font-semibold tracking-wide text-amber-100/85 sm:inline-flex">
                    <span>4 &ndash; 8 April 2027</span>
                    <span class="h-1 w-1 rounded-full bg-amber-300/60"></span>
                    <span>23 Kwarcab Se-Aceh</span>
                </span>
            </div>
            <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        </div>



        <header
            x-data="{ mobileNavOpen: false, scrolled: false }"
            @scroll.window="scrolled = window.scrollY > 12"
            :class="scrolled ? 'border-[#E7DDD3] bg-white/88 shadow-[0_10px_30px_-18px_rgba(46,26,15,0.22)]' : 'border-slate-200/75 bg-white/95'"
            class="sticky top-0 z-40 border-b backdrop-blur-xl transition-all duration-200"
        >
            <div class="mx-auto flex h-[74px] max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">


                <a href="{{ route('landing') }}" class="group flex items-center gap-2.5">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center">
                        <img src="{{ asset('images/logos/logo-kwarda-aceh.png') }}" alt="Logo Kwarda Aceh" class="h-full w-full object-contain">
                    </div>
                    <span class="h-7 w-px bg-slate-200"></span>
                    <div class="flex h-10 shrink-0 items-center justify-center">
                        <img src="{{ asset('images/logos/logo-lt4.png') }}" alt="Logo Resmi LT-IV Aceh" class="h-full w-auto object-contain">
                    </div>
                    <div class="hidden leading-tight sm:block">
                        <span class="block font-display text-xl font-extrabold tracking-tight lg:text-2xl">
                            <span class="text-[#3B2114]">LT4</span><span class="text-[#B51F20]">Aceh</span>
                        </span>
                        <span class="block text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500">
                            Seulawah Scout Camp, Pidie
                        </span>
                    </div>
                </a>

                {{-- Desktop Menu --}}
                <nav class="hidden items-center gap-1 lg:flex">
                    <a href="{{ route('landing') }}" class="rounded-xl px-3.5 py-2 text-sm font-bold transition {{ request()->routeIs('landing') ? 'bg-[#FDF2F2] text-[#B51F20]' : 'text-slate-700 hover:bg-[#FAF7F4] hover:text-[#3B2114]' }}">
                        Beranda
                    </a>
                    <a href="{{ route('perlombaan') }}" class="rounded-xl px-3.5 py-2 text-sm font-bold transition {{ request()->routeIs('perlombaan') ? 'bg-[#FDF2F2] text-[#B51F20]' : 'text-slate-700 hover:bg-[#FAF7F4] hover:text-[#3B2114]' }}">
                        Perlombaan
                    </a>
                    <a href="{{ route('pendaftaran') }}" class="rounded-xl px-3.5 py-2 text-sm font-bold transition {{ request()->routeIs('pendaftaran') ? 'bg-[#FDF2F2] text-[#B51F20]' : 'text-slate-700 hover:bg-[#FAF7F4] hover:text-[#3B2114]' }}">
                        Pendaftaran
                    </a>
                    <a href="{{ route('jadwal') }}" class="rounded-xl px-3.5 py-2 text-sm font-bold transition {{ request()->routeIs('jadwal') ? 'bg-[#FDF2F2] text-[#B51F20]' : 'text-slate-700 hover:bg-[#FAF7F4] hover:text-[#3B2114]' }}">
                        Jadwal
                    </a>
                    <a href="{{ route('berita') }}" class="rounded-xl px-3.5 py-2 text-sm font-bold transition {{ request()->routeIs('berita') ? 'bg-[#FDF2F2] text-[#B51F20]' : 'text-slate-700 hover:bg-[#FAF7F4] hover:text-[#3B2114]' }}">
                        Berita
                    </a>
                </nav>

                {{-- Right Actions --}}
                <div class="flex items-center gap-3">
                    <a href="{{ route('tv-mode') }}" class="lt4-press hidden items-center rounded-xl border border-[#F59E0B]/45 bg-[#FFFBEB] px-4 py-2.5 text-sm font-extrabold text-[#92400E] transition hover:border-[#D97706] hover:bg-[#FEF3C7] sm:inline-flex">
                        <span class="mr-2 h-2 w-2 rounded-full bg-[#B51F20]"></span>
                        <span>Live Score</span>
                    </a>

                    <a href="{{ route('login') }}" class="lt4-press inline-flex h-10 items-center gap-2 rounded-xl bg-gradient-to-b from-[#4A2C1D] to-[#2E1A0F] px-4 text-sm font-extrabold text-white shadow-sm transition hover:brightness-110">
                        <i data-lucide="log-in" class="h-4 w-4 text-[#FCD34D]"></i>
                        <span>Masuk</span>
                    </a>

                    <button type="button" @click="mobileNavOpen = !mobileNavOpen" class="lt4-press inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 lg:hidden" aria-label="Menu">
                        <i data-lucide="menu" class="h-5 w-5"></i>
                    </button>
                </div>
            </div>

            {{-- Mobile Nav Drawer --}}
            <div
                x-show="mobileNavOpen"
                x-cloak
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-1.5"
                class="border-t border-slate-200 bg-white px-4 py-3 lg:hidden"
            >
                <div class="grid grid-cols-2 gap-2 text-sm font-bold">
                    <a @click="mobileNavOpen = false" href="{{ route('landing') }}" class="lt4-press rounded-xl px-3 py-2.5 transition {{ request()->routeIs('landing') ? 'bg-[#FDF2F2] text-[#B51F20] ring-1 ring-[#B51F20]/15' : 'bg-[#FAF7F4] text-[#3B2114]' }}">Beranda</a>
                    <a @click="mobileNavOpen = false" href="{{ route('perlombaan') }}" class="lt4-press rounded-xl px-3 py-2.5 transition {{ request()->routeIs('perlombaan') ? 'bg-[#FDF2F2] text-[#B51F20] ring-1 ring-[#B51F20]/15' : 'bg-[#FAF7F4] text-[#3B2114]' }}">Perlombaan</a>
                    <a @click="mobileNavOpen = false" href="{{ route('pendaftaran') }}" class="lt4-press rounded-xl px-3 py-2.5 transition {{ request()->routeIs('pendaftaran') ? 'bg-[#FDF2F2] text-[#B51F20] ring-1 ring-[#B51F20]/15' : 'bg-[#FAF7F4] text-[#3B2114]' }}">Pendaftaran</a>
                    <a @click="mobileNavOpen = false" href="{{ route('jadwal') }}" class="lt4-press rounded-xl px-3 py-2.5 transition {{ request()->routeIs('jadwal') ? 'bg-[#FDF2F2] text-[#B51F20] ring-1 ring-[#B51F20]/15' : 'bg-[#FAF7F4] text-[#3B2114]' }}">Jadwal</a>
                    <a @click="mobileNavOpen = false" href="{{ route('berita') }}" class="lt4-press rounded-xl px-3 py-2.5 transition {{ request()->routeIs('berita') ? 'bg-[#FDF2F2] text-[#B51F20] ring-1 ring-[#B51F20]/15' : 'bg-[#FAF7F4] text-[#3B2114]' }}">Berita</a>
                    <a @click="mobileNavOpen = false" href="{{ route('klasemen') }}" class="lt4-press rounded-xl bg-amber-50 px-3 py-2.5 text-[#92400E]">Klasemen Medali</a>
                    <a @click="mobileNavOpen = false" href="{{ route('tv-mode') }}" class="lt4-press col-span-2 flex items-center justify-center gap-2 rounded-xl border border-slate-200 px-3 py-2.5 text-slate-700">
                        <i data-lucide="tv" class="h-4 w-4 text-[#D97706]"></i>
                        <span>Live Score</span>
                    </a>
                </div>
            </div>
        </header>
    @endunless

    {{-- KONTEN HALAMAN --}}
    <main>
        @yield('content')
    </main>

    @unless (View::hasSection('hide-chrome'))
        {{-- FOOTER RESMI LT4 ACEH (GRADASI COKELAT HANGAT KE PUTIH + POLESAN KWARDA ACEH & LT-4) --}}
        <footer class="relative overflow-hidden border-t border-[#E5D7C8] bg-gradient-to-b from-[#EFE6DC] via-[#FAF7F3] to-white text-[#3B2114]">
            <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

            {{-- Dekorasi Halus --}}
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full border border-[#4A2C1D]/[0.06]"></div>
            <div class="pointer-events-none absolute -right-10 top-0 h-72 w-72 rounded-full bg-[#F59E0B]/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-16 -left-16 h-72 w-72 rounded-full bg-[#B51F20]/[0.07] blur-3xl"></div>

            <div class="relative mx-auto max-w-7xl px-4 pb-10 pt-14 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                    {{-- Kolom 1: Identitas & Kapsul Logo Resmi --}}
                    <div class="lg:col-span-5">
                        <a href="{{ route('landing') }}" class="inline-block">
                            <span class="font-display text-3xl font-extrabold tracking-tight text-[#3B2114]">
                                LT4<span class="text-[#B51F20]">Aceh</span>
                            </span>
                        </a>
                        <p class="mt-1 text-xs font-extrabold uppercase tracking-[0.16em] text-[#7A523B]">
                            Kwartir Daerah Gerakan Pramuka Aceh
                        </p>
                        <p class="mt-3 max-w-md text-sm font-medium leading-relaxed text-slate-600">
                            Portal resmi pendaftaran kontingen, jadwal 32 mata lomba, dan papan skor transparan Lomba Tingkat IV Aceh di Seulawah Scout Camp, Pidie, Aceh.
                        </p>

                        <div class="mt-5 inline-flex flex-wrap items-center gap-3.5 rounded-full border border-[#E7DDD3] bg-white px-5 py-2.5 shadow-sm sm:gap-4 sm:px-6">
                            <img src="{{ asset('images/logos/logo-kwarnas-pramuka.png') }}" alt="Logo Kwarnas" class="h-8 w-8 object-contain sm:h-9 sm:w-9">
                            <span class="h-6 w-[1.5px] rounded-full bg-[#5B3A29]/25"></span>
                            <img src="{{ asset('images/logos/logo-gerakan-pramuka-tunas-kelapa.svg') }}" alt="Logo Tunas Kelapa" class="h-8 w-8 object-contain sm:h-9 sm:w-9">
                            <span class="h-6 w-[1.5px] rounded-full bg-[#5B3A29]/25"></span>
                            <img src="{{ asset('images/logos/logo-kwarda-aceh.png') }}" alt="Logo Kwarda Aceh" class="h-8 w-8 object-contain sm:h-9 sm:w-9">
                            <span class="h-6 w-[1.5px] rounded-full bg-[#5B3A29]/25"></span>
                            <img src="{{ asset('images/logos/logo-lt4.png') }}" alt="Logo Resmi LT-IV Aceh" class="h-8 w-auto object-contain sm:h-9">
                            <span class="h-6 w-[1.5px] rounded-full bg-[#5B3A29]/25"></span>
                            <img src="{{ asset('images/logos/logo-wosm-scout-2024.svg') }}" alt="Logo WOSM Scout" class="h-8 w-8 object-contain sm:h-9 sm:w-9">
                        </div>
                    </div>

                    {{-- Kolom 2: Navigasi Publik --}}
                    <div class="lg:col-span-2">
                        <h3 class="text-[11px] font-black uppercase tracking-[0.18em] text-[#7A523B]">Navigasi</h3>
                        <ul class="mt-4 space-y-2.5 text-sm font-semibold text-slate-600">
                            <li><a href="{{ route('landing') }}" class="transition hover:text-[#B51F20] hover:underline">Beranda</a></li>
                            <li><a href="{{ route('perlombaan') }}" class="transition hover:text-[#B51F20] hover:underline">Perlombaan</a></li>
                            <li><a href="{{ route('pendaftaran') }}" class="transition hover:text-[#B51F20] hover:underline">Pendaftaran</a></li>
                            <li><a href="{{ route('jadwal') }}" class="transition hover:text-[#B51F20] hover:underline">Jadwal</a></li>
                            <li><a href="{{ route('berita') }}" class="transition hover:text-[#B51F20] hover:underline">Berita</a></li>
                        </ul>
                    </div>

                    {{-- Kolom 3: Portal Resmi --}}
                    <div class="lg:col-span-2">
                        <h3 class="text-[11px] font-black uppercase tracking-[0.18em] text-[#7A523B]">Portal Resmi</h3>
                        <ul class="mt-4 space-y-2.5 text-sm font-semibold text-slate-600">
                            <li><a href="{{ route('tv-mode') }}" class="transition hover:text-[#B51F20] hover:underline">Live Score</a></li>
                            <li><a href="{{ route('klasemen') }}" class="transition hover:text-[#B51F20] hover:underline">Klasemen Medali</a></li>
                            <li><a href="{{ route('login') }}" class="transition hover:text-[#B51F20] hover:underline">Masuk Portal</a></li>
                        </ul>
                    </div>

                    {{-- Kolom 4: Kartu Lokasi & Pelaksanaan --}}
                    <div class="lg:col-span-3">
                        <div class="rounded-2xl border border-[#E7DDD3] bg-white/90 p-5 shadow-xs backdrop-blur-md">
                            <div class="flex items-start gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#FDF2F2] text-[#B51F20]">
                                    <i data-lucide="map-pin" class="h-4 w-4"></i>
                                </span>
                                <div>
                                    <p class="font-display text-sm font-extrabold text-[#3B2114]">Seulawah Scout Camp</p>
                                    <p class="mt-0.5 text-xs font-medium text-slate-500">Pidie, Aceh</p>
                                </div>
                            </div>

                            <div class="mt-4 flex items-start gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#FEF3C7] text-[#B45309]">
                                    <i data-lucide="calendar-clock" class="h-4 w-4"></i>
                                </span>
                                <div>
                                    <p class="font-display text-sm font-extrabold text-[#3B2114]">4 – 7 April 2027</p>
                                    <p class="mt-0.5 text-xs font-medium text-slate-500">23 Kwarcab Se-Aceh · 32 Mata Lomba</p>
                                </div>
                            </div>

                            <a href="{{ route('jadwal') }}" class="mt-4 inline-flex w-full items-center justify-between rounded-xl bg-[#4A2C1D] px-3.5 py-2.5 text-xs font-extrabold text-white transition hover:bg-[#3B2114]">
                                <span>Lihat Jadwal 4 Hari</span>
                                <i data-lucide="arrow-up-right" class="h-4 w-4 text-[#FCD34D]"></i>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Bottom Copyright & Location Bar --}}
                <div class="mt-12 flex flex-col justify-between gap-3 border-t border-[#E5D7C8] pt-6 text-xs font-medium text-slate-500 sm:flex-row sm:items-center">
                    <p>&copy; {{ date('Y') }} Kwartir Daerah Gerakan Pramuka Aceh · LT-IV Aceh</p>
                    <p class="inline-flex items-center gap-2">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#B51F20]"></span>
                        <span>Seulawah Scout Camp, Pidie, Aceh</span>
                    </p>
                </div>
            </div>
        </footer>
    @endunless

    @stack('scripts')

    @if (session('success') || session('status') || session('error') || $errors->any())
        <script id="lt4-flash-data" type="application/json">@json([
            'success' => session('success') ?: session('status'),
            'error' => session('error') ?: ($errors->any() ? $errors->first() : null),
        ])</script>
    @endif

</body>
</html>
