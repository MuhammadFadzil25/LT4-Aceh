@extends('layouts.layout')
@section('title', 'Akses Pratinjau · LT-IV Aceh')
@section('meta_robots', 'noindex, nofollow')
@section('hide-chrome', true)

@section('content')
<div x-data="{ showKey: false }" class="flex min-h-screen items-center justify-center bg-[#FAF7F3] px-4 py-12">
    <div class="w-full max-w-md overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-[0_24px_60px_-28px_rgba(46,26,15,0.22)]">
        <div class="h-[4px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

        <div class="p-7 sm:p-8">
            <div class="flex items-center justify-center gap-3">
                <img src="{{ asset('images/logos/logo-kwarda-aceh.webp') }}" alt="Logo Kwarda Aceh" width="35" height="44" fetchpriority="high" decoding="async" class="h-11 w-11 object-contain">
                <span class="h-7 w-px bg-[#E7DDD3]"></span>
                <img src="{{ asset('images/logos/logo-lt4.webp') }}" alt="Logo Resmi LT-IV Aceh" width="50" height="40" fetchpriority="high" decoding="async" class="h-10 w-auto object-contain">
            </div>

            <div class="mt-6 text-center">
                <h1 class="font-display text-2xl font-bold tracking-[-0.02em] text-[#2E1A0F]">
                    Akses Pratinjau LT-IV Aceh
                </h1>
                <p class="mt-2 text-sm font-normal leading-relaxed text-[#6B5B4E]">
                    Portal sedang dalam tahap penyesuaian internal. Masukkan kata sandi akses untuk melihat pratinjau.
                </p>
            </div>

            <form method="POST" action="{{ route('pratinjau.verify') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="access_key" class="block text-xs font-semibold text-[#4A2C1D]">
                        Kata Sandi Akses
                    </label>
                    <div class="relative mt-1.5">
                        <input
                            id="access_key"
                            name="access_key"
                            :type="showKey ? 'text' : 'password'"
                            autocomplete="current-password"
                            required
                            autofocus
                            placeholder="Masukkan kata sandi..."
                            class="h-11 w-full rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] pl-4 pr-11 text-sm font-medium text-[#2E1A0F] placeholder:text-[#A39386] transition focus:border-[#4A2C1D] focus:bg-white focus:outline-none @error('access_key') border-[#B51F20] bg-[#FEF7F6] @enderror"
                        >
                        <button
                            type="button"
                            @click="showKey = !showKey"
                            :aria-label="showKey ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                            class="absolute right-3 top-1/2 -translate-y-1/2 cursor-pointer text-[#8C7A6B] transition hover:text-[#2E1A0F]"
                        >
                            <i data-lucide="eye" x-show="!showKey" class="h-4 w-4"></i>
                            <i data-lucide="eye-off" x-show="showKey" x-cloak class="h-4 w-4"></i>
                        </button>
                    </div>

                    @error('access_key')
                        <p class="mt-1.5 text-xs font-medium text-[#B51F20]">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="lt4-press flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#B51F20] px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#991B1B]"
                >
                    <i data-lucide="lock-open" class="h-4 w-4"></i>
                    <span>Masuk Pratinjau</span>
                </button>
            </form>

            <p class="mt-6 text-center text-[11px] font-medium text-[#8C7A6B]">
                Kwartir Daerah Gerakan Pramuka Aceh
            </p>
        </div>
    </div>
</div>
@endsection
