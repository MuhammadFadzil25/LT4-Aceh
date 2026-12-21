@extends('layouts.layout')

@section('title', 'Akses Ditolak · 403')
@section('hide-chrome', true)

@section('content')
<div class="flex min-h-[100dvh] items-center justify-center bg-[#FAF8F5] px-4 py-12">
    <div class="w-full max-w-md overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.22)]">
        <div class="h-1.5 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>

        <div class="p-8 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50 text-red-600 ring-1 ring-red-200">
                <i data-lucide="shield-alert" class="h-7 w-7"></i>
            </div>

            <p class="mt-5 text-xs font-bold uppercase tracking-[0.2em] text-[#B45309]">Error 403</p>
            <h1 class="mt-1 font-[Nunito] text-2xl font-black text-[#4A2C1D]">Akses Role Terbatas</h1>
            <p class="mt-2 text-sm font-medium leading-relaxed text-slate-600">
                Akun atau mode role Anda saat ini tidak memiliki izin untuk membuka halaman tersebut.
            </p>

            <div class="mt-6 flex justify-center">
                <a
                    href="{{ auth()->check() ? route(auth()->user()->dashboardRouteName()) : route('landing') }}"
                    class="inline-flex h-11 items-center gap-2 rounded-full bg-[#4A2C1D] px-6 text-xs font-extrabold text-white transition hover:bg-[#3B2114]"
                >
                    <i data-lucide="arrow-left" class="h-4 w-4 text-[#FCD34D]"></i>
                    <span>Kembali ke Dashboard Anda</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
