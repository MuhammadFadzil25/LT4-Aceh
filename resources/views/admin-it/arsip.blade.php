@extends('layouts.admin-it')

@section('title', 'Arsip & Pemulihan Data · Admin IT')
@section('page-heading', 'Arsip & Pemulihan')

@section('content')
<div x-data="{ typeFilter: 'all' }" class="space-y-6 font-[Figtree]">

    {{-- HERO SERAGAM --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_45px_-26px_rgba(36,19,10,0.4)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="px-5 py-5 sm:px-7 sm:py-6">
            <h2 class="font-display text-2xl font-bold leading-tight tracking-tight text-white sm:text-[1.95rem]">Arsip &amp; Pemulihan ({{ $trashedItems->count() }} Data)</h2>
            <p class="mt-1.5 text-xs font-medium text-amber-100/85 sm:text-sm">
                Data akun, peserta, lomba, berita, template, maupun event yang diarsipkan tersimpan aman di sini. Pilih Pulihkan atau Hapus Permanen.
            </p>
        </div>
    </section>

    {{-- TABEL ARSIP / SOFT DELETE --}}
    <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="flex flex-col justify-between gap-3 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4 sm:flex-row sm:items-center sm:px-6">
            <div>
                <h3 class="font-display text-base font-bold text-[#3B2114]">Daftar Data Dalam Arsip</h3>
                <p class="text-xs text-slate-600">Filter menurut jenis data sebelum memulihkan atau menghapus tuntas.</p>
            </div>
            <div class="inline-flex flex-wrap gap-1 rounded-xl border border-[#D8C9BA] bg-white p-1 text-[11px]">
                <button type="button" @click="typeFilter = 'all'" class="cursor-pointer rounded-lg px-3 py-1.5 font-semibold" :class="typeFilter === 'all' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Semua</button>
                <button type="button" @click="typeFilter = 'user'" class="cursor-pointer rounded-lg px-3 py-1.5 font-semibold" :class="typeFilter === 'user' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Akun</button>
                <button type="button" @click="typeFilter = 'participant'" class="cursor-pointer rounded-lg px-3 py-1.5 font-semibold" :class="typeFilter === 'participant' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Peserta</button>
                <button type="button" @click="typeFilter = 'competition'" class="cursor-pointer rounded-lg px-3 py-1.5 font-semibold" :class="typeFilter === 'competition' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Lomba</button>
                <button type="button" @click="typeFilter = 'news'" class="cursor-pointer rounded-lg px-3 py-1.5 font-semibold" :class="typeFilter === 'news' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Berita</button>
                <button type="button" @click="typeFilter = 'template'" class="cursor-pointer rounded-lg px-3 py-1.5 font-semibold" :class="typeFilter === 'template' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Template</button>
                <button type="button" @click="typeFilter = 'event'" class="cursor-pointer rounded-lg px-3 py-1.5 font-semibold" :class="typeFilter === 'event' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Event</button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-[#EFE6DC] bg-white text-[10px] font-semibold uppercase tracking-[0.14em] text-[#7A523B]">
                    <tr>
                        <th class="px-6 py-3">Jenis Data</th>
                        <th class="px-4 py-3">Judul / Nama</th>
                        <th class="px-4 py-3">Waktu Diarsipkan</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3ECE4]">
                    @forelse ($trashedItems as $item)
                        <tr x-show="typeFilter === 'all' || typeFilter === '{{ $item['type'] }}'" class="hover:bg-[#FAF8F5]/70">
                            <td class="px-6 py-3.5">
                                <span class="rounded-full bg-[#FAF8F5] px-2.5 py-0.5 text-[10px] font-semibold text-[#4A2C1D] ring-1 ring-[#E7DDD3]">{{ $item['type_label'] }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="font-semibold text-[#2E1A0F]">{{ $item['title'] }}</p>
                                <p class="text-[11px] text-slate-500">{{ $item['subtitle'] }}</p>
                            </td>
                            <td class="px-4 py-3.5 font-medium tabular-nums text-slate-500">{{ $item['deleted_at'] }}</td>
                            <td class="px-6 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <form method="POST" action="{{ route('admin.arsip.restore', ['type' => $item['type'], 'id' => $item['id']]) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Pulihkan Data?', text: 'Data {{ $item['title'] }} akan diaktifkan kembali seperti semula.', confirmText: 'Ya, Pulihkan' })">
                                        @csrf
                                        <button type="submit" class="inline-flex h-9 cursor-pointer items-center justify-center rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 text-xs font-semibold text-[#15803D] transition hover:bg-[#15803D] hover:text-white">
                                            Pulihkan
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.arsip.force_destroy', ['type' => $item['type'], 'id' => $item['id']]) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Hapus Permanen?', text: 'PERINGATAN: {{ $item['title'] }} akan dihapus selamanya dari database dan tidak dapat dipulihkan.', confirmText: 'Ya, Hapus Permanen' })">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex h-9 cursor-pointer items-center justify-center rounded-xl border border-red-200 bg-red-50 px-3.5 text-xs font-semibold text-[#B51F20] transition hover:bg-[#B51F20] hover:text-white">
                                            Hapus Permanen
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-xs font-medium text-slate-400">Tempat sampah / arsip kosong.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
