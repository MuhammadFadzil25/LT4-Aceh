@extends('layouts.dashboard')

@section('title', 'Arsip & Pemulihan Data · Admin IT')
@section('page-heading', 'Pusat Arsip & Pemulihan (Soft Delete)')

@section('content')
<div x-data="{ typeFilter: 'all' }" class="space-y-6">

    {{-- SESSION 1: BANNER PUSAT ARSIP --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] p-6 text-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.35)] sm:p-7">
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#FCD34D]">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                    <span>Pemulihan Data Terhapus · PostgreSQL</span>
                </span>
                <h2 class="mt-2 font-[Nunito] text-2xl font-black text-white">Pusat Arsip / Soft Delete ({{ $trashedItems->count() }} Data)</h2>
                <p class="mt-0.5 text-xs font-medium text-amber-100/85">
                    Data akun, peserta, lomba, berita, template, maupun event yang diarsipkan tersimpan aman di sini. Pilih <strong>Pulihkan</strong> atau <strong>Hapus Permanen</strong> langsung tanpa membuka terminal.
                </p>
            </div>
        </div>
    </section>

    {{-- TABEL ARSIP / SOFT DELETE --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
        <div class="flex flex-col justify-between gap-3 border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4 sm:flex-row sm:items-center">
            <div>
                <h3 class="text-base font-bold text-[#4A2C1D]">Daftar Data Dalam Arsip</h3>
                <p class="text-xs text-slate-500">Filter menurut jenis data sebelum memulihkan atau menghapus tuntas.</p>
            </div>
            <div class="inline-flex flex-wrap gap-1 rounded-xl border border-black/10 bg-white p-1 text-[11px]">
                <button type="button" @click="typeFilter = 'all'" class="rounded-lg px-3 py-1.5 font-bold" :class="typeFilter === 'all' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Semua</button>
                <button type="button" @click="typeFilter = 'user'" class="rounded-lg px-3 py-1.5 font-bold" :class="typeFilter === 'user' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Akun</button>
                <button type="button" @click="typeFilter = 'participant'" class="rounded-lg px-3 py-1.5 font-bold" :class="typeFilter === 'participant' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Peserta</button>
                <button type="button" @click="typeFilter = 'competition'" class="rounded-lg px-3 py-1.5 font-bold" :class="typeFilter === 'competition' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Lomba</button>
                <button type="button" @click="typeFilter = 'news'" class="rounded-lg px-3 py-1.5 font-bold" :class="typeFilter === 'news' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Berita</button>
                <button type="button" @click="typeFilter = 'template'" class="rounded-lg px-3 py-1.5 font-bold" :class="typeFilter === 'template' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Template</button>
                <button type="button" @click="typeFilter = 'event'" class="rounded-lg px-3 py-1.5 font-bold" :class="typeFilter === 'event' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600'">Event</button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-black/[0.06] bg-white text-[10px] font-bold uppercase tracking-[0.14em] text-[#7A523B]">
                    <tr>
                        <th class="px-6 py-3">Jenis Data</th>
                        <th class="px-4 py-3">Judul / Nama</th>
                        <th class="px-4 py-3">Waktu Diarsipkan</th>
                        <th class="px-6 py-3 text-right">Aksi Admin IT</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/[0.05]">
                    @forelse ($trashedItems as $item)
                        <tr x-show="typeFilter === 'all' || typeFilter === '{{ $item['type'] }}'" class="hover:bg-[#FAF8F5]/70">
                            <td class="px-6 py-3.5">
                                <span class="rounded-full bg-[#FAF8F5] px-2.5 py-0.5 text-[10px] font-bold text-[#4A2C1D] ring-1 ring-black/[0.08]">{{ $item['type_label'] }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="font-bold text-[#1E293B]">{{ $item['title'] }}</p>
                                <p class="text-[11px] text-slate-500">{{ $item['subtitle'] }}</p>
                            </td>
                            <td class="px-4 py-3.5 font-semibold tabular-nums text-slate-500">{{ $item['deleted_at'] }}</td>
                            <td class="px-6 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <form method="POST" action="{{ route('admin.arsip.restore', ['type' => $item['type'], 'id' => $item['id']]) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Pulihkan Data?', text: 'Data {{ $item['title'] }} akan diaktifkan kembali seperti semula.', confirmText: 'Ya, Pulihkan' })">
                                        @csrf
                                        <button type="submit" class="inline-flex h-8 items-center rounded-full bg-emerald-50 px-3.5 text-[11px] font-bold text-[#15803D] ring-1 ring-emerald-200 hover:bg-[#15803D] hover:text-white">
                                            Pulihkan
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.arsip.force_destroy', ['type' => $item['type'], 'id' => $item['id']]) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Hapus Permanen?', text: 'PERINGATAN: {{ $item['title'] }} akan dihapus selamanya dari database PostgreSQL dan tidak dapat dipulihkan.', confirmText: 'Ya, Hapus Permanen' })">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex h-8 items-center rounded-full border border-red-200 bg-red-50 px-3.5 text-[11px] font-bold text-red-700 hover:bg-red-600 hover:text-white">
                                            Hapus Permanen
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-xs text-slate-400">Tempat sampah / arsip kosong.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
