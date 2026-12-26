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

    @php
        $rawTitle = trim($__env->yieldContent('title'));
        $seoTitle = $rawTitle !== ''
            ? (str_contains($rawTitle, 'LT4') || str_contains($rawTitle, 'LT-IV') ? $rawTitle : $rawTitle.' — LT4 Aceh')
            : 'LT4 Aceh — Seulawah Scout Camp, Pidie, Aceh';
        $seoDescription = trim($__env->yieldContent('meta_description'))
            ?: 'Portal resmi Lomba Tingkat IV (LT-IV) Pramuka Penggalang Aceh di Seulawah Scout Camp, Pidie, Aceh.';
        $seoRobots = trim($__env->yieldContent('meta_robots')) ?: 'index, follow';
        $seoCanonical = request()->routeIs('tv-mode') ? route('live-score') : url()->current();
        $seoImage = asset('images/gallery/seulawah-drone-panorama.jpg');
        $seoEvent = $activeEvent ?? null;
        $seoEventStart = $seoEvent?->start_date?->copy()->timezone('Asia/Jakarta');
        $seoEventEnd = $seoEvent?->end_date?->copy()->timezone('Asia/Jakarta');
    @endphp

    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="robots" content="{{ $seoRobots }}">
    <link rel="canonical" href="{{ $seoCanonical }}">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="LT4 Aceh — Kwarda Aceh">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:image" content="{{ $seoImage }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">

    @if (! str_contains($seoRobots, 'noindex'))
        @php
            $landingUrl = route('landing');
            $orgNode = [
                '@type' => 'Organization',
                '@id' => $landingUrl.'#organization',
                'name' => 'Kwartir Daerah Gerakan Pramuka Aceh',
                'url' => 'https://pramukaaceh.id',
                'logo' => asset('images/logos/logo-kwarda-aceh.png'),
                'sameAs' => ['https://pramukaaceh.id'],
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => 'Banda Aceh',
                    'addressRegion' => 'Aceh',
                    'addressCountry' => 'ID',
                ],
            ];
            $websiteNode = [
                '@type' => 'WebSite',
                '@id' => $landingUrl.'#website',
                'name' => 'LT4 Aceh',
                'url' => $landingUrl,
                'inLanguage' => 'id-ID',
                'publisher' => ['@id' => $landingUrl.'#organization'],
            ];
            $eventNode = [
                '@type' => 'Event',
                '@id' => $landingUrl.'#event',
                'name' => $seoEvent?->name ?: 'Lomba Tingkat IV Pramuka Penggalang Aceh',
                'description' => $seoDescription,
                'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
                'eventStatus' => 'https://schema.org/EventScheduled',
                'location' => [
                    '@type' => 'Place',
                    'name' => $seoEvent?->location ?: 'Seulawah Scout Camp, Pidie, Aceh',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => 'Pidie',
                        'addressRegion' => 'Aceh',
                        'addressCountry' => 'ID',
                    ],
                ],
                'image' => [$seoImage],
                'organizer' => ['@id' => $landingUrl.'#organization'],
                'url' => $landingUrl,
            ];
            if ($seoEventStart) {
                $eventNode['startDate'] = $seoEventStart->toIso8601String();
            }
            if ($seoEventEnd) {
                $eventNode['endDate'] = $seoEventEnd->toIso8601String();
            }
            $jsonLd = [
                '@context' => 'https://schema.org',
                '@graph' => [$orgNode, $websiteNode, $eventNode],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif

    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="preload" as="style" href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|plus-jakarta-sans:700&display=swap" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|plus-jakarta-sans:700&display=swap" rel="stylesheet"></noscript>

    @stack('head')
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
                        LT-IV Pramuka Penggalang Aceh &middot; {{ $activeEvent->location ?? 'Seulawah Scout Camp, Pidie, Aceh' }}
                    </span>
                </div>
                <span class="hidden items-center gap-2 text-[11px] font-semibold tracking-wide text-amber-100/85 sm:inline-flex">
                    <span>{{ $eventDateRange ?? '4–7 April 2027' }}</span>
                    <span class="h-1 w-1 rounded-full bg-amber-300/60"></span>
                    <span>{{ $stats['kwarcabs_count'] ?? 23 }} Kwarcab Se-Aceh</span>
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
                        <img src="{{ asset('images/logos/logo-kwarda-aceh.webp') }}" alt="Logo Kwarda Aceh" width="35" height="44" decoding="async" class="h-full w-full object-contain">
                    </div>
                    <span class="h-7 w-px bg-slate-200"></span>
                    <div class="flex h-10 shrink-0 items-center justify-center">
                        <img src="{{ asset('images/logos/logo-lt4.webp') }}" alt="Logo Resmi LT-IV Aceh" width="50" height="40" decoding="async" class="h-full w-auto object-contain">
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
        {{-- FOOTER RESMI LT4 ACEH (DARK WARM SCOUT COCOA · PENUTUP ELEGAN & SERASI HERO) --}}
        <footer class="relative overflow-hidden border-t border-[#4A2C1D] bg-gradient-to-b from-[#2A170D] via-[#221209] to-[#180C06] text-amber-50">
            <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

            {{-- Ambient Glow Halus --}}
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-[#F59E0B]/12 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-20 h-80 w-80 rounded-full bg-[#B51F20]/14 blur-3xl"></div>

            <div class="relative mx-auto max-w-7xl px-4 pb-10 pt-14 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                    {{-- Kolom 1: Identitas & Kapsul Logo Resmi --}}
                    <div class="lg:col-span-4">
                        <a href="{{ route('landing') }}" class="inline-block">
                            <span class="font-display text-3xl font-bold tracking-tight text-white">
                                LT4<span class="text-[#FCD34D]">Aceh</span>
                            </span>
                        </a>
                        <p class="mt-1.5 text-xs font-semibold uppercase tracking-[0.14em] text-amber-200/80">
                            Kwartir Daerah Gerakan Pramuka Aceh
                        </p>
                        <p class="mt-3 max-w-md text-sm font-normal leading-relaxed text-amber-100/70">
                            Portal resmi pendaftaran kontingen, katalog perlombaan, jadwal kegiatan, dan papan skor Lomba Tingkat IV Aceh.
                        </p>

                        <div class="mt-6 inline-flex flex-wrap items-center gap-3.5 rounded-full border border-white/20 bg-white/95 px-5 py-2.5 shadow-[0_14px_34px_-12px_rgba(0,0,0,0.45)] sm:gap-4 sm:px-6">
                            <img src="{{ asset('images/logos/logo-kwarnas-pramuka.webp') }}" alt="Logo Kwarnas" width="26" height="36" loading="lazy" decoding="async" class="h-8 w-8 object-contain sm:h-9 sm:w-9">
                            <span class="h-6 w-px bg-[#5B3A29]/20"></span>
                            <img src="{{ asset('images/logos/logo-gerakan-pramuka-tunas-kelapa.svg') }}" alt="Logo Tunas Kelapa" width="36" height="36" loading="lazy" decoding="async" class="h-8 w-8 object-contain sm:h-9 sm:w-9">
                            <span class="h-6 w-px bg-[#5B3A29]/20"></span>
                            <img src="{{ asset('images/logos/logo-kwarda-aceh.webp') }}" alt="Logo Kwarda Aceh" width="29" height="36" loading="lazy" decoding="async" class="h-8 w-8 object-contain sm:h-9 sm:w-9">
                            <span class="h-6 w-px bg-[#5B3A29]/20"></span>
                            <img src="{{ asset('images/logos/logo-lt4.webp') }}" alt="Logo Resmi LT-IV Aceh" width="45" height="36" loading="lazy" decoding="async" class="h-8 w-auto object-contain sm:h-9">
                            <span class="h-6 w-px bg-[#5B3A29]/20"></span>
                            <img src="{{ asset('images/logos/logo-wosm-scout-2024.svg') }}" alt="Logo WOSM Scout" width="36" height="36" loading="lazy" decoding="async" class="h-8 w-8 object-contain sm:h-9 sm:w-9">
                        </div>
                    </div>

                    {{-- Kolom 2: Halaman --}}
                    <div class="lg:col-span-2">
                        <h3 class="text-xs font-semibold uppercase tracking-[0.12em] text-[#FCD34D]/85">Halaman</h3>
                        <ul class="mt-4 space-y-2.5 text-sm font-medium text-amber-100/75">
                            <li><a href="{{ route('landing') }}" class="transition hover:text-white">Beranda</a></li>
                            <li><a href="{{ route('perlombaan') }}" class="transition hover:text-white">Perlombaan</a></li>
                            <li><a href="{{ route('pendaftaran') }}" class="transition hover:text-white">Pendaftaran</a></li>
                            <li><a href="{{ route('jadwal') }}" class="transition hover:text-white">Jadwal</a></li>
                            <li><a href="{{ route('berita') }}" class="transition hover:text-white">Berita</a></li>
                        </ul>
                    </div>

                    {{-- Kolom 3: Layanan --}}
                    <div class="lg:col-span-2">
                        <h3 class="text-xs font-semibold uppercase tracking-[0.12em] text-[#FCD34D]/85">Layanan</h3>
                        <ul class="mt-4 space-y-2.5 text-sm font-medium text-amber-100/75">
                            <li><a href="{{ route('tv-mode') }}" class="transition hover:text-white">Live Score</a></li>
                            <li><a href="{{ route('klasemen') }}" class="transition hover:text-white">Klasemen Medali</a></li>
                            <li><a href="https://pramukaaceh.id" target="_blank" rel="noopener noreferrer" class="transition hover:text-white">Kwarda Aceh</a></li>
                            <li><a href="{{ route('login') }}" class="transition hover:text-white">Masuk Portal</a></li>
                        </ul>
                    </div>

                    {{-- Kolom 4: Kartu Google Maps 2 Lokasi (Dark Glass) --}}
                    <div class="lg:col-span-4" x-data="{ mapLoc: 'camp' }">
                        <div class="overflow-hidden rounded-2xl border border-white/12 bg-white/[0.06] p-4 backdrop-blur-md">
                            <div class="flex items-center gap-1.5 rounded-xl border border-white/10 bg-black/25 p-1">
                                <button
                                    type="button"
                                    @click="mapLoc = 'camp'"
                                    class="flex-1 cursor-pointer rounded-lg px-2.5 py-1.5 text-[11px] font-semibold transition"
                                    :class="mapLoc === 'camp' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/75 hover:text-white'"
                                >
                                    Seulawah Camp
                                </button>
                                <button
                                    type="button"
                                    @click="mapLoc = 'kwarda'"
                                    class="flex-1 cursor-pointer rounded-lg px-2.5 py-1.5 text-[11px] font-semibold transition"
                                    :class="mapLoc === 'kwarda' ? 'bg-[#F59E0B] text-[#24130A]' : 'text-amber-100/75 hover:text-white'"
                                >
                                    Kwarda Aceh
                                </button>
                            </div>

                            <div class="mt-3 overflow-hidden rounded-xl border border-white/10 bg-[#1B0E07]">
                                <iframe
                                    title="Peta Lokasi Seulawah Scout Camp"
                                    x-show="mapLoc === 'camp'"
                                    src="https://maps.google.com/maps?q=Seulawah+Scout+Camp+Saree+Aceh&t=&z=13&ie=UTF8&iwloc=&output=embed"
                                    class="h-40 w-full border-0"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                ></iframe>
                                <iframe
                                    title="Peta Lokasi Kwartir Daerah Gerakan Pramuka Aceh"
                                    x-show="mapLoc === 'kwarda'"
                                    x-cloak
                                    src="https://maps.google.com/maps?q=Kwartir+Daerah+Gerakan+Pramuka+Aceh+Banda+Aceh&t=&z=15&ie=UTF8&iwloc=&output=embed"
                                    class="h-40 w-full border-0"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                ></iframe>
                            </div>

                            <div class="mt-3 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-semibold text-white" x-text="mapLoc === 'camp' ? @js($activeEvent->location ?? 'Seulawah Scout Camp, Pidie, Aceh') : 'Kwarda Gerakan Pramuka Aceh, Banda Aceh'"></p>
                                </div>
                                <a
                                    :href="mapLoc === 'camp' ? 'https://www.google.com/maps/search/?api=1&query=Seulawah+Scout+Camp+Saree+Aceh' : 'https://www.google.com/maps/search/?api=1&query=Kwartir+Daerah+Gerakan+Pramuka+Aceh+Banda+Aceh'"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex shrink-0 items-center gap-1 rounded-lg border border-white/15 bg-white/10 px-2.5 py-1 text-[11px] font-semibold text-[#FCD34D] transition hover:bg-white/20"
                                >
                                    <span>Buka Google Maps</span>
                                    <i data-lucide="arrow-up-right" class="h-3 w-3"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Bottom Copyright & Location Bar --}}
                <div class="mt-12 flex flex-col justify-between gap-3 border-t border-white/10 pt-6 text-xs font-normal text-amber-100/60 sm:flex-row sm:items-center">
                    <p>&copy; {{ date('Y') }} Kwartir Daerah Gerakan Pramuka Aceh &middot; LT-IV Aceh</p>
                    <p class="inline-flex items-center gap-2">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#F59E0B]"></span>
                        <span>{{ $activeEvent->location ?? 'Seulawah Scout Camp, Pidie, Aceh' }}</span>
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
