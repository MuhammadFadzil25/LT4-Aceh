@extends('layouts.layout')

@section('title', 'Masuk Portal LT4 Aceh')
@section('hide-chrome', true)

@section('content')
<div x-data="{ email: '{{ old('email', '') }}', password: '', showPassword: false }" class="min-h-[100dvh] w-full bg-[#24130A]">
    <main class="grid min-h-[100dvh] w-full grid-cols-1 lg:grid-cols-12">

        {{-- PANEL KIRI: IDENTITAS RINGKAS LT4 ACEH --}}
        <section class="relative flex flex-col justify-between overflow-hidden bg-gradient-to-br from-[#24130A] via-[#3B2114] to-[#211109] px-6 py-7 text-white sm:px-10 lg:col-span-5 lg:px-12">
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-[#F59E0B]/18 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-[#B51F20]/16 blur-3xl"></div>

            <div class="relative z-10 flex h-full flex-col justify-between">
                {{-- Navigasi Atas --}}
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <a href="{{ route('landing') }}" class="lt4-press inline-flex h-9 items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 text-xs font-extrabold text-amber-50 backdrop-blur-md transition hover:border-[#F59E0B]/50 hover:bg-white/20">
                        <i data-lucide="arrow-left" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                        <span>Beranda</span>
                    </a>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-[#F59E0B]/40 bg-[#F59E0B]/15 px-3.5 py-1 text-[11px] font-bold uppercase tracking-[0.14em] text-[#FDE68A]">
                        <i data-lucide="map-pin" class="h-3.5 w-3.5 text-[#F59E0B]"></i>
                        <span>4–8 Apr 2027 &middot; Pidie</span>
                    </span>
                </div>

                {{-- Brand Tengah Ringkas & Fokus --}}
                <div class="my-12 flex flex-col items-center text-center lg:my-0 lg:items-start lg:text-left">
                    <div class="inline-flex items-center gap-3.5 rounded-full border border-white/25 bg-white/95 px-5 py-2.5 shadow-lg backdrop-blur-md">
                        <img src="{{ asset('images/logos/logo-kwarnas-pramuka.webp') }}" alt="Logo Kwarnas" width="26" height="36" decoding="async" class="h-9 w-9 object-contain">
                        <span class="h-6 w-px bg-[#4A2C1D]/20"></span>
                        <img src="{{ asset('images/logos/logo-gerakan-pramuka-tunas-kelapa.svg') }}" alt="Tunas Kelapa" width="36" height="36" decoding="async" class="h-9 w-9 object-contain">
                        <span class="h-6 w-px bg-[#4A2C1D]/20"></span>
                        <img src="{{ asset('images/logos/logo-kwarda-aceh.webp') }}" alt="Logo Kwarda Aceh" width="29" height="36" decoding="async" class="h-9 w-9 object-contain">
                        <span class="h-6 w-px bg-[#4A2C1D]/20"></span>
                        <img src="{{ asset('images/logos/logo-lt4.webp') }}" alt="Logo Resmi LT-IV Aceh" width="40" height="32" decoding="async" class="h-8 w-auto object-contain">
                    </div>

                    <h1 class="mt-7 font-display text-4xl font-extrabold leading-none tracking-[-0.03em] text-[#FCD34D] sm:text-5xl lg:text-6xl">
                        LT4 ACEH
                    </h1>
                    <p class="mt-3 max-w-md font-display text-base font-bold text-amber-50/90 sm:text-lg">
                        Lomba Tingkat IV Pramuka Penggalang Aceh
                    </p>
                    <p class="mt-1.5 inline-flex items-center gap-1.5 text-sm font-medium text-amber-100/75">
                        <i data-lucide="compass" class="h-4 w-4 text-[#F59E0B]"></i>
                        <span>Seulawah Scout Camp, Pidie, Aceh</span>
                    </p>
                </div>

                {{-- Footer Kiri --}}
                <footer class="border-t border-white/10 pt-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs font-semibold text-amber-100/65">
                        <p>&copy; {{ date('Y') }} Kwarda Gerakan Pramuka Aceh</p>
                        <a href="{{ route('tv-mode') }}" class="inline-flex items-center gap-1 font-extrabold text-[#FCD34D] transition hover:text-white">
                            <span>Live Score</span>
                            <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </footer>
            </div>
        </section>

        {{-- PANEL KANAN: DRONE VIEW SEULAWAH + FROSTED GLASS LOGIN CARD --}}
        <section class="relative flex min-h-[540px] items-center justify-center overflow-hidden px-4 py-10 sm:px-6 lg:col-span-7 lg:min-h-0 lg:px-8">
            <div class="absolute inset-0">
                <img src="{{ asset('images/gallery/seulawah-drone-panorama.webp') }}" alt="Drone View Seulawah Scout Camp" width="1200" height="675" fetchpriority="high" decoding="async" class="h-full w-full object-cover object-center">
            </div>
            <div
                class="pointer-events-none absolute inset-0 z-[1]"
                style="background: linear-gradient(125deg, rgba(36, 19, 10, 0.74) 0%, rgba(59, 33, 20, 0.50) 48%, rgba(28, 15, 8, 0.34) 100%);"
            ></div>

            {{-- Frosted Glass Login Card --}}
            <div class="relative z-10 w-full max-w-[440px] overflow-hidden rounded-[28px] border border-white/60 bg-white/[0.97] shadow-[0_32px_85px_-22px_rgba(0,0,0,0.58)] backdrop-blur-2xl">
                <div class="h-1.5 w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

                <div class="p-6 sm:p-8">
                    <div class="text-center">
                        <div class="mx-auto mb-3.5 inline-flex items-center gap-3 rounded-2xl border border-[#E7DDD3] bg-[#FAF7F3] px-4 py-2">
                            <img src="{{ asset('images/logos/logo-kwarda-aceh.webp') }}" alt="Logo Kwarda Aceh" width="29" height="36" decoding="async" class="h-9 w-9 object-contain">
                            <span class="h-6 w-px bg-[#4A2C1D]/20"></span>
                            <img src="{{ asset('images/logos/logo-lt4.webp') }}" alt="Logo Resmi LT-IV Aceh" width="40" height="32" decoding="async" class="h-8 w-auto object-contain">
                        </div>

                        <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-[#B51F20]">
                            Portal Pengguna Resmi
                        </p>
                        <h2 class="mt-1 font-display text-2xl font-extrabold tracking-[-0.025em] text-[#2E1A0F] sm:text-3xl">
                            Selamat Datang
                        </h2>
                        <p class="mt-1 text-xs font-medium text-[#6B5B4E] sm:text-sm">
                            Masuk sesuai peran Anda pada Sistem LT-IV Aceh 2027.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div role="alert" class="mt-5 flex items-start gap-2.5 rounded-xl border border-[#FECACA] bg-[#FEF2F2] px-3.5 py-2.5 text-xs font-bold text-[#B51F20]">
                            <i data-lucide="alert-circle" class="mt-0.5 h-4 w-4 shrink-0"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.post') }}" class="mt-6 space-y-4">
                        @csrf

                        <div>
                            <label for="email" class="block text-xs font-extrabold uppercase tracking-wider text-[#4A2C1D]">Email Akun</label>
                            <div class="relative mt-1.5">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#8C7A6B]">
                                    <i data-lucide="mail" class="h-4 w-4"></i>
                                </div>
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    x-model="email"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="nama@lt4aceh.id"
                                    class="h-11 w-full rounded-xl border border-[#E7DDD3] bg-[#FAF8F5] pl-10 pr-4 text-sm font-semibold text-[#2E1A0F] transition placeholder:text-[#A39386] focus:border-[#4A2C1D] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#4A2C1D]/15"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-extrabold uppercase tracking-wider text-[#4A2C1D]">Kata Sandi</label>
                            <div class="relative mt-1.5">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#8C7A6B]">
                                    <i data-lucide="lock" class="h-4 w-4"></i>
                                </div>
                                <input
                                    id="password"
                                    :type="showPassword ? 'text' : 'password'"
                                    name="password"
                                    x-model="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan kata sandi"
                                    class="h-11 w-full rounded-xl border border-[#E7DDD3] bg-[#FAF8F5] pl-10 pr-11 text-sm font-semibold text-[#2E1A0F] transition placeholder:text-[#A39386] focus:border-[#4A2C1D] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#4A2C1D]/15"
                                >
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-0 flex cursor-pointer items-center pr-3.5 text-[#8C7A6B] transition hover:text-[#4A2C1D]"
                                    :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'"
                                >
                                    <i data-lucide="eye" x-show="!showPassword" class="h-4 w-4"></i>
                                    <i data-lucide="eye-off" x-show="showPassword" x-cloak class="h-4 w-4"></i>
                                </button>
                            </div>
                        </div>

                        <label class="flex cursor-pointer items-center gap-2 text-xs font-semibold text-[#6B5B4E]">
                            <input type="checkbox" name="remember" class="rounded border-[#DFD2C5] text-[#4A2C1D] focus:ring-[#4A2C1D]">
                            <span>Ingat sesi login di perangkat ini</span>
                        </label>

                        <button type="submit" class="lt4-press inline-flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-gradient-to-b from-[#4A2C1D] to-[#2E1A0F] px-6 text-sm font-extrabold text-white shadow-[0_12px_26px_-10px_rgba(46,26,15,0.5)] transition hover:brightness-110">
                            <i data-lucide="log-in" class="h-4 w-4 text-[#FCD34D]"></i>
                            <span>Masuk ke Dashboard</span>
                        </button>
                    </form>

                    @if (! empty($demoAccounts))
                        <div class="mt-5 border-t border-[#EFE6DC] pt-4">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-extrabold uppercase tracking-wider text-[#6B5B4E]">Pintasan Akun Operasional</span>
                                <span class="rounded-md bg-[#FEF3C7] px-2 py-0.5 text-[10px] font-extrabold text-[#92400E]">1-Klik Isi</span>
                            </div>

                            <div class="mt-2.5 grid grid-cols-1 gap-1.5 sm:grid-cols-2">
                                @foreach($demoAccounts as $acc)
                                    <button
                                        type="button"
                                        @click="email = '{{ $acc['email'] }}'; password = '{{ $acc['password'] }}'; window.Lt4Toast?.fire({ icon: 'info', title: 'Akun {{ $acc['role'] }} siap masuk' })"
                                        class="lt4-press group cursor-pointer rounded-xl border border-[#E7DDD3] bg-[#FAF7F3] px-3 py-2 text-left transition hover:border-[#D97706] hover:bg-[#FFFBEB]"
                                    >
                                        <div class="flex items-center justify-between gap-1.5">
                                            <span class="truncate text-xs font-extrabold text-[#2E1A0F]">{{ $acc['role'] }}</span>
                                            <span class="shrink-0 text-[9px] font-bold text-[#B45309]">{{ $acc['badge'] }}</span>
                                        </div>
                                        <p class="mt-0.5 truncate text-[10px] font-semibold text-[#6B5B4E]">{{ $acc['email'] }}</p>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    </main>
</div>
@endsection
