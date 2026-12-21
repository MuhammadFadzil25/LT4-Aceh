@extends('layouts.dashboard')

@section('title', 'Dashboard Admin IT')
@section('page-heading', 'Pusat Kendali Admin IT')

@section('content')
<div class="space-y-6">

    {{-- SESSION 1: BANNER ADMIN IT + 4 KPI + AKSES CEPAT LOG & ARSIP --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] p-6 text-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.35)] sm:p-7">
        <div class="flex flex-col justify-between gap-4 border-b border-white/10 pb-5 lg:flex-row lg:items-center">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#FCD34D]">
                    <i data-lucide="shield-check" class="h-3.5 w-3.5"></i>
                    <span>Pusat Kendali Penuh · {{ $activeEvent?->short_name ?? 'LT4' }} Aceh</span>
                </span>
                <h2 class="mt-2 font-[Nunito] text-2xl font-black text-white sm:text-3xl">
                    {{ $user->name }}
                </h2>
                <p class="mt-1 text-xs font-medium text-amber-100/85">
                    Event Aktif: <strong>{{ $activeEvent?->name }}</strong> · Seluruh modul manajemen tersedia pada menu sidebar kiri.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.log.index') }}" class="inline-flex h-10 items-center justify-center rounded-xl bg-[#F59E0B] px-4 text-xs font-bold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                    Buka Log Aktivitas
                </a>
                <a href="{{ route('admin.arsip.index') }}" class="inline-flex h-10 items-center justify-center rounded-xl border border-white/20 bg-white/10 px-4 text-xs font-bold text-white transition hover:bg-white/20">
                    Arsip &amp; Pemulihan ({{ $stats['trashed_count'] ?? 0 }})
                </a>
            </div>
        </div>

        <div class="mt-5 grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div class="rounded-2xl border border-white/12 bg-black/20 p-4">
                <p class="text-[11px] font-bold text-amber-100/80">Pengguna Aktif</p>
                <p class="mt-1 text-2xl font-extrabold tabular-nums text-white">{{ $stats['users_count'] ?? 0 }}</p>
            </div>
            <div class="rounded-2xl border border-white/12 bg-black/20 p-4">
                <p class="text-[11px] font-bold text-emerald-200">Regu Terverifikasi</p>
                <p class="mt-1 text-2xl font-extrabold tabular-nums text-white">{{ $stats['verified_teams'] ?? 0 }} / 46</p>
            </div>
            <div class="rounded-2xl border border-white/12 bg-black/20 p-4">
                <p class="text-[11px] font-bold text-[#FCD34D]">Peserta &amp; Lomba</p>
                <p class="mt-1 text-2xl font-extrabold tabular-nums text-white">{{ $stats['participants_count'] ?? 0 }} <span class="text-xs font-semibold text-amber-100/70">/ {{ $stats['competitions_count'] ?? 32 }} Lomba</span></p>
            </div>
            <div class="rounded-2xl border border-white/12 bg-black/20 p-4">
                <p class="text-[11px] font-bold text-red-200">Juri Terkunci / Log Error</p>
                <p class="mt-1 text-2xl font-extrabold tabular-nums text-white">{{ $stats['locked_late_count'] ?? 0 }} <span class="text-xs font-semibold text-red-200/80">/ {{ $stats['logs_error_count'] ?? 0 }} err</span></p>
            </div>
        </div>
    </section>

    {{-- ROLE SWITCHER + RINGKASAN STATUS MODUL --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <section class="rounded-[26px] border border-black/[0.08] bg-white p-6 shadow-xs lg:col-span-5">
            <h3 class="text-base font-bold text-[#4A2C1D]">Role Switcher Admin IT</h3>
            <p class="mt-1 text-xs text-slate-500">Masuk ke tampilan operasional peran lain secara instan untuk membantu tim di lapangan:</p>
            <div class="mt-4 flex flex-wrap gap-2">
                @foreach(['kwarda_panitia' => 'Kwarda / Panitia', 'kwarcab' => 'Kwarcab', 'juri' => 'Dewan Juri', 'reset' => 'Admin IT (Default)'] as $rKey => $rLabel)
                    <form method="POST" action="{{ route('dashboard.switch-role') }}">
                        @csrf
                        <input type="hidden" name="role" value="{{ $rKey }}">
                        <button type="submit" class="rounded-xl border border-[#DFD2C5] bg-[#FAF8F5] px-4 py-2.5 text-xs font-bold text-[#4A2C1D] transition hover:bg-[#4A2C1D] hover:text-white">
                            {{ $rLabel }}
                        </button>
                    </form>
                @endforeach
            </div>
        </section>

        <section class="rounded-[26px] border border-black/[0.08] bg-white p-6 shadow-xs lg:col-span-7">
            <h3 class="text-base font-bold text-[#4A2C1D]">Ringkasan Status Sistem &amp; Antrean</h3>
            <p class="mt-1 text-xs text-slate-500">Pilih menu manajemen di sidebar kiri untuk menjalankan operasi tambah, ubah, eskalasi, atau pemulihan data.</p>
            <div class="mt-4 grid grid-cols-1 gap-3 text-xs sm:grid-cols-2">
                <a href="{{ route('admin.event.index') }}" class="flex items-center justify-between rounded-2xl border border-black/[0.08] bg-[#FAF8F5] px-4 py-3.5 transition hover:border-[#D97706]">
                    <div>
                        <p class="font-bold text-[#4A2C1D]">Manajemen Event</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">{{ $stats['events_count'] ?? 1 }} agenda terdaftar</p>
                    </div>
                    <span class="rounded-full bg-white px-3 py-1 text-[11px] font-bold text-[#4A2C1D] ring-1 ring-black/10">Kelola</span>
                </a>

                <a href="{{ route('admin.nilai.index') }}" class="flex items-center justify-between rounded-2xl border border-black/[0.08] bg-[#FAF8F5] px-4 py-3.5 transition hover:border-[#D97706]">
                    <div>
                        <p class="font-bold text-[#4A2C1D]">Eskalasi &amp; Override Nilai</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">{{ $stats['locked_late_count'] ?? 0 }} form juri terkunci</p>
                    </div>
                    <span class="rounded-full bg-white px-3 py-1 text-[11px] font-bold text-red-700 ring-1 ring-red-200">Periksa</span>
                </a>

                <a href="{{ route('admin.pendaftaran.index') }}" class="flex items-center justify-between rounded-2xl border border-black/[0.08] bg-[#FAF8F5] px-4 py-3.5 transition hover:border-[#D97706]">
                    <div>
                        <p class="font-bold text-[#4A2C1D]">Manajemen Pendaftaran</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">{{ $stats['pending_appeals'] ?? 0 }} sanggahan menunggu</p>
                    </div>
                    <span class="rounded-full bg-white px-3 py-1 text-[11px] font-bold text-[#4A2C1D] ring-1 ring-black/10">Buka</span>
                </a>

                <a href="{{ route('admin.arsip.index') }}" class="flex items-center justify-between rounded-2xl border border-black/[0.08] bg-[#FAF8F5] px-4 py-3.5 transition hover:border-[#D97706]">
                    <div>
                        <p class="font-bold text-[#4A2C1D]">Arsip &amp; Pemulihan</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">{{ $stats['trashed_count'] ?? 0 }} data tersimpan di arsip</p>
                    </div>
                    <span class="rounded-full bg-white px-3 py-1 text-[11px] font-bold text-[#B45309] ring-1 ring-amber-200">Lihat</span>
                </a>
            </div>
        </section>
    </div>

</div>
@endsection
