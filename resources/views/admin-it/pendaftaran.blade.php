@extends('layouts.dashboard')

@section('title', 'Manajemen Pendaftaran & Dokumen · Admin IT')
@section('page-heading', 'Manajemen Pendaftaran & Buka Kunci Dokumen')

@section('content')
<div x-data="{ tplModalOpen: false }" class="space-y-6">

    {{-- SESSION 1: BANNER MANAJEMEN PENDAFTARAN --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-gradient-to-r from-[#3B2114] via-[#4A2C1D] to-[#24130A] p-6 text-white shadow-[0_20px_50px_-28px_rgba(36,19,10,0.35)] sm:p-7">
        <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#FCD34D]">
                    <i data-lucide="folder-down" class="h-3.5 w-3.5"></i>
                    <span>Kendali Pendaftaran, Template &amp; Validasi · Admin IT</span>
                </span>
                <h2 class="mt-2 font-[Nunito] text-2xl font-black text-white">Manajemen Pendaftaran &amp; Dokumen Sah</h2>
                <p class="mt-0.5 text-xs font-medium text-amber-100/85">
                    Atur jadwal buka/tutup pendaftaran beserta batas usia Penggalang, kelola template resmi PDF, dan buka kunci dokumen yang sudah disahkan.
                </p>
            </div>

            <button type="button" @click="tplModalOpen = true" class="inline-flex h-10 w-fit shrink-0 items-center justify-center rounded-xl bg-[#F59E0B] px-4 text-xs font-bold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                Unggah Template Baru
            </button>
        </div>
    </section>

    {{-- JADWAL PENDAFTARAN & TEMPLATE RESMI --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <section class="rounded-[26px] border border-black/[0.08] bg-white p-6 shadow-xs">
            <h3 class="text-base font-bold text-[#4A2C1D]">Jadwal Buka / Tutup &amp; Batas Usia</h3>
            <form method="POST" action="{{ route('admin.pendaftaran.jadwal') }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Jadwal Pendaftaran?', text: 'Pengaturan berlaku seketika bagi 23 Kwarcab.' })" class="mt-4 space-y-3 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-bold text-slate-700">Tanggal Buka</label>
                    <input type="datetime-local" name="registration_open_at" value="{{ $activeEvent->registration_open_at?->timezone('Asia/Jakarta')->format('Y-m-d\TH:i') }}" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700">Tanggal Tutup</label>
                    <input type="datetime-local" name="registration_close_at" value="{{ $activeEvent->registration_close_at?->timezone('Asia/Jakarta')->format('Y-m-d\TH:i') }}" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700">Usia Min</label>
                        <input type="number" name="min_age_years" value="{{ $activeEvent->min_age_years ?? 11 }}" min="9" max="14" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700">Usia Maks</label>
                        <input type="number" name="max_age_years" value="{{ $activeEvent->max_age_years ?? 15 }}" min="12" max="17" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                    </div>
                </div>
                <button type="submit" class="inline-flex h-10 w-full items-center justify-center rounded-full bg-[#4A2C1D] font-bold text-white hover:bg-[#3B2114]">Simpan Jadwal</button>
            </form>
        </section>

        <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs lg:col-span-2">
            <div class="h-1 w-full bg-gradient-to-r from-[#15803D] via-[#F59E0B] to-[#C81E1E]"></div>
            <div class="flex items-center justify-between border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4">
                <h3 class="text-base font-bold text-[#4A2C1D]">Template Resmi Pendaftaran ({{ $templates->count() }})</h3>
                <button type="button" @click="tplModalOpen = true" class="rounded-full bg-[#4A2C1D] px-4 py-1.5 text-[11px] font-bold text-white">Unggah Template</button>
            </div>
            <div class="divide-y divide-black/[0.05]">
                @forelse ($templates as $tpl)
                    <div class="flex items-center justify-between gap-3 px-6 py-3.5 text-xs">
                        <div>
                            <p class="font-bold text-[#1E293B]">{{ $tpl->title }}</p>
                            <p class="text-[11px] text-slate-500">{{ strtoupper($tpl->category) }} · {{ $tpl->original_filename }}</p>
                        </div>
                        <div class="flex shrink-0 items-center gap-2">
                            <a href="{{ route('template.unduh', $tpl) }}" class="inline-flex h-8 items-center rounded-full border border-black/15 bg-white px-3 text-[11px] font-bold text-[#4A2C1D]">Unduh</a>
                            <form method="POST" action="{{ route('admin.pendaftaran.template.destroy', $tpl) }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Arsipkan Template?', text: 'Template {{ $tpl->title }} masuk ke Arsip & Pemulihan.', confirmText: 'Ya, Arsipkan' })">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex h-8 items-center rounded-full border border-red-200 bg-red-50 px-3 text-[11px] font-bold text-red-700 hover:bg-red-600 hover:text-white">Arsipkan</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-xs text-slate-400">Belum ada template pendaftaran.</div>
                @endforelse
            </div>
        </section>
    </div>

    {{-- BUKA KUNCI VALIDASI DOKUMEN TERVERIFIKASI --}}
    <section class="overflow-hidden rounded-[26px] border border-black/[0.08] bg-white shadow-xs">
        <div class="border-b border-black/[0.06] bg-[#FAF8F5] px-6 py-4">
            <h3 class="text-base font-bold text-[#4A2C1D]">Buka Kunci Validasi Dokumen Terverifikasi ({{ count($lockedDocs) }})</h3>
            <p class="text-xs text-slate-500">Hanya Admin IT yang dapat mereset dokumen yang sudah dinyatakan Valid atau Sesuai Fisik apabila terjadi perbaikan resmi.</p>
        </div>
        <div class="divide-y divide-black/[0.05]">
            @forelse ($lockedDocs as $ld)
                <div class="flex flex-col justify-between gap-3 px-6 py-3.5 text-xs sm:flex-row sm:items-center">
                    <div>
                        <p class="font-bold text-[#1E293B]">{{ $ld['doc_label'] }} · {{ $ld['owner_label'] }}</p>
                        <p class="text-[11px] text-slate-500">Berkas: {{ $ld['verifier_name'] ?: '-' }} · Lapangan: {{ $ld['stage2_verifier_name'] ?: '-' }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.dokumen.reset', $ld['id']) }}" @submit.prevent="lt4RejectPrompt($event, 'note', { title: 'Buka Kunci Dokumen?', placeholder: 'Alasan pembukaan kunci validasi...' })">
                        @csrf
                        <input type="hidden" name="note" value="">
                        <button type="submit" class="inline-flex h-8 items-center rounded-full bg-amber-50 px-3.5 text-[11px] font-bold text-[#B45309] ring-1 ring-amber-200 hover:bg-amber-100">
                            Buka Kunci
                        </button>
                    </form>
                </div>
            @empty
                <div class="px-6 py-8 text-center text-xs text-slate-400">Tidak ada dokumen terkunci saat ini.</div>
            @endforelse
        </div>
    </section>

    {{-- MODAL UNGGAH TEMPLATE --}}
    <div x-show="tplModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-sm" @keydown.escape.window="tplModalOpen = false">
        <div @click.outside="tplModalOpen = false" class="w-full max-w-md overflow-hidden rounded-[28px] border border-black/[0.08] bg-white shadow-2xl">
            <div class="flex items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <h3 class="text-base font-bold">Unggah Template Pendaftaran</h3>
                <button type="button" @click="tplModalOpen = false" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white"><i data-lucide="x" class="h-4 w-4"></i></button>
            </div>
            <form method="POST" action="{{ route('admin.pendaftaran.template.store') }}" enctype="multipart/form-data" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Unggah Template?', text: 'Template akan tersedia di portal publik dan 23 Kwarcab.' })" class="space-y-3.5 p-6 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700">Judul Template</label>
                    <input name="title" required class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700">Kategori</label>
                    <select name="category" class="mt-1 h-10 w-full rounded-xl border border-black/15 bg-[#FAF8F5] px-3 font-semibold text-[#1E293B]">
                        <option value="juknis">Juknis</option>
                        <option value="kontingen">Dokumen Pendukung Kwarcab</option>
                        <option value="regu">Dokumen Pendamping Pelengkap Regu</option>
                        <option value="bindamping">Bindamping</option>
                        <option value="peserta">Peserta</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700">File PDF/DOCX</label>
                    <input type="file" name="file" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="mt-1 block w-full rounded-xl border border-black/15 bg-[#FAF8F5] p-2">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="tplModalOpen = false" class="rounded-full border border-black/10 bg-white px-4 py-2 font-bold text-slate-600">Batal</button>
                    <button type="submit" class="rounded-full bg-[#4A2C1D] px-5 py-2 font-bold text-white">Unggah</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
