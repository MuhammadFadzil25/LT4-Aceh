@extends('layouts.admin-it')

@section('title', 'Jadwal & Template · Admin IT')
@section('page-heading', 'Jadwal & Template')

@section('content')
@php
    $now = now();
    $openAt = $activeEvent->registration_open_at;
    $closeAt = $activeEvent->registration_close_at;
    $regOpen = (! $openAt || $now->gte($openAt)) && (! $closeAt || $now->lte($closeAt));

    $catLabels = [
        'juknis' => 'Juknis',
        'kontingen' => 'Form Kwarcab',
        'bindamping' => 'Form Bindamping',
        'pinkoncab' => 'Form Pinkoncab',
        'regu' => 'Regu',
        'peserta' => 'Peserta',
    ];
    $catBadges = [
        'juknis' => 'bg-slate-100 text-slate-700',
        'kontingen' => 'bg-[#F5EFE9] text-[#4A2C1D] ring-1 ring-[#E7DDD3]',
        'bindamping' => 'bg-sky-50 text-sky-700 ring-1 ring-sky-200',
        'pinkoncab' => 'bg-red-50 text-[#B51F20] ring-1 ring-red-200',
        'regu' => 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200',
        'peserta' => 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200',
    ];

    $templatesPayload = $templates->map(fn ($tpl) => [
        'id' => $tpl->id,
        'title' => $tpl->title,
        'category' => $tpl->category,
        'description' => $tpl->description,
        'original_filename' => $tpl->original_filename,
        'download_url' => route('template.unduh', $tpl),
        'update_url' => route('admin.pendaftaran.template.update', $tpl),
        'delete_url' => route('admin.pendaftaran.template.destroy', $tpl),
    ])->values()->all();
@endphp
<div
    x-data="{
        catFilter: 'all',
        templates: @js($templatesPayload),
        lockedDocs: @js($lockedDocs),
        lockSearch: '',
        showAllLocked: false,
        catLabels: @js($catLabels),
        catBadges: @js($catBadges),
        tplModalOpen: false,
        editTplOpen: false,
        editTpl: { id: null, title: '', category: 'juknis', description: '', original_filename: '', action: '' },
        get filteredTemplates() {
            if (this.catFilter === 'all') return this.templates;
            return this.templates.filter((t) => t.category === this.catFilter);
        },
        get filteredLockedDocs() {
            const q = this.lockSearch.trim().toLowerCase();
            if (!q) return this.lockedDocs;
            return this.lockedDocs.filter((ld) =>
                (ld.doc_label || '').toLowerCase().includes(q)
                || (ld.owner_label || '').toLowerCase().includes(q)
                || (ld.verifier_name || '').toLowerCase().includes(q)
            );
        },
        get visibleLockedDocs() {
            return this.showAllLocked ? this.filteredLockedDocs : this.filteredLockedDocs.slice(0, 8);
        },
        openEditTpl(tpl) {
            this.editTpl = {
                id: tpl.id,
                title: tpl.title,
                category: tpl.category,
                description: tpl.description || '',
                original_filename: tpl.original_filename || '',
                action: tpl.update_url
            };
            this.editTplOpen = true;
            this.$nextTick(() => window.refreshLucide?.());
        }
    }"
    class="space-y-6 font-[Figtree]"
>

    {{-- HERO SERAGAM + 3 KPI --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_45px_-26px_rgba(36,19,10,0.4)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="px-5 py-5 sm:px-7 sm:py-6">
            <div class="flex flex-col justify-between gap-4 border-b border-white/15 pb-4 lg:flex-row lg:items-center lg:pb-5">
                <div>
                    <h2 class="font-display text-2xl font-bold leading-tight tracking-tight text-white sm:text-[1.95rem]">Jadwal &amp; Template Pendaftaran</h2>
                    <p class="mt-1.5 text-xs font-medium text-amber-100/85 sm:text-sm">
                        Atur masa pendaftaran, kelola file template tiap form, dan buka kunci dokumen bila diperlukan.
                    </p>
                </div>

                <button type="button" @click="tplModalOpen = true" class="inline-flex h-10 w-fit shrink-0 cursor-pointer items-center justify-center gap-1.5 rounded-xl bg-[#F59E0B] px-5 text-xs font-semibold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    <span>Unggah Template</span>
                </button>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-2.5 sm:grid-cols-3 sm:gap-3">
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                    <p class="text-[11px] font-medium text-amber-100/85">Status Pendaftaran</p>
                    <p class="mt-1 font-display text-xl font-bold leading-tight {{ $regOpen ? 'text-emerald-300' : 'text-[#FCD34D]' }} sm:text-2xl">{{ $regOpen ? 'Dibuka' : 'Ditutup' }}</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                    <p class="text-[11px] font-medium text-amber-100/85">Template Tersedia</p>
                    <p class="mt-1 font-display text-2xl font-bold tabular-nums text-white">{{ $templates->count() }}</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                    <p class="text-[11px] font-medium text-amber-100/85">Dokumen Terverifikasi</p>
                    <p class="mt-1 font-display text-2xl font-bold tabular-nums text-[#FCD34D]">{{ count($lockedDocs) }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 1: JADWAL BUKA/TUTUP & BATAS USIA (RINGKAS HORIZONTAL) --}}
    <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-3.5 sm:px-6">
            <h3 class="font-display text-base font-bold text-[#3B2114]">Jadwal Buka / Tutup &amp; Batas Usia</h3>
        </div>
        <form method="POST" action="{{ route('admin.pendaftaran.jadwal') }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Jadwal Pendaftaran?', text: 'Pengaturan berlaku seketika bagi 23 Kwarcab.' })" class="grid grid-cols-1 items-end gap-3 p-5 text-xs sm:grid-cols-2 lg:grid-cols-5 sm:px-6">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-semibold text-[#2E1A0F]">Tanggal Buka</label>
                <input type="datetime-local" name="registration_open_at" value="{{ $activeEvent->registration_open_at?->timezone('Asia/Jakarta')->format('Y-m-d\TH:i') }}" required class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
            </div>
            <div>
                <label class="block font-semibold text-[#2E1A0F]">Tanggal Tutup</label>
                <input type="datetime-local" name="registration_close_at" value="{{ $activeEvent->registration_close_at?->timezone('Asia/Jakarta')->format('Y-m-d\TH:i') }}" required class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
            </div>
            <div>
                <label class="block font-semibold text-[#2E1A0F]">Usia Minimal</label>
                <input type="number" name="min_age_years" value="{{ $activeEvent->min_age_years ?? 11 }}" min="9" max="14" required class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium tabular-nums text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
            </div>
            <div>
                <label class="block font-semibold text-[#2E1A0F]">Usia Maksimal</label>
                <input type="number" name="max_age_years" value="{{ $activeEvent->max_age_years ?? 15 }}" min="12" max="17" required class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 font-medium tabular-nums text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
            </div>
            <button type="submit" class="inline-flex h-10 w-full cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-5 text-xs font-semibold text-white transition hover:bg-[#3B2114]">
                Simpan Jadwal
            </button>
        </form>
    </section>

    {{-- SECTION 2: TABEL TEMPLATE DENGAN BUTTON SWITCHER KATEGORI --}}
    <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="flex flex-col justify-between gap-3 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4 lg:flex-row lg:items-center sm:px-6">
            <div>
                <h3 class="font-display text-base font-bold text-[#3B2114]">Template &amp; Dokumen Pendaftaran</h3>
                <p class="mt-0.5 text-xs text-slate-600">Pilih kategori form untuk menyaring template, lalu ubah nama, jenis form, atau ganti file.</p>
            </div>
            <button type="button" @click="tplModalOpen = true" class="inline-flex h-9 w-fit shrink-0 cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-4 text-xs font-semibold text-white transition hover:bg-[#3B2114]">
                + Tambah Template
            </button>
        </div>

        <div class="border-b border-[#EFE6DC] bg-[#FCFBF9] px-5 py-3 sm:px-6">
            <div class="inline-flex flex-wrap gap-1.5 rounded-xl border border-[#E7DDD3] bg-white p-1 text-xs">
                <button type="button" @click="catFilter = 'all'" class="cursor-pointer rounded-lg px-3 py-1.5 font-semibold transition" :class="catFilter === 'all' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600 hover:text-[#4A2C1D]'">Semua ({{ $templates->count() }})</button>
                @foreach ($catLabels as $cKey => $cLabel)
                    <button type="button" @click="catFilter = '{{ $cKey }}'" class="cursor-pointer rounded-lg px-3 py-1.5 font-semibold transition" :class="catFilter === '{{ $cKey }}' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600 hover:text-[#4A2C1D]'">
                        {{ $cLabel }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-[#EFE6DC] bg-white text-[10px] font-semibold uppercase tracking-[0.14em] text-[#7A523B]">
                    <tr>
                        <th class="px-6 py-3">Nama Dokumen / Template</th>
                        <th class="px-4 py-3">Untuk Form</th>
                        <th class="px-4 py-3">File Saat Ini</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3ECE4]">
                    <template x-for="tpl in filteredTemplates" :key="'tpl-'+tpl.id">
                        <tr class="transition hover:bg-[#FAF8F5]/70">
                            <td class="px-6 py-3.5">
                                <p class="text-sm font-bold text-[#2E1A0F]" x-text="tpl.title"></p>
                                <p x-show="tpl.description" class="mt-0.5 text-[11px] text-slate-500" x-text="tpl.description"></p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold" :class="catBadges[tpl.category] || 'bg-slate-100 text-slate-600'" x-text="catLabels[tpl.category] || tpl.category"></span>
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="max-w-xs truncate font-medium text-slate-600" x-text="tpl.original_filename"></p>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <div class="inline-flex flex-nowrap items-center justify-end gap-1.5 whitespace-nowrap">
                                    <a :href="tpl.download_url" class="inline-flex h-9 items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-3 text-xs font-semibold text-[#4A2C1D] transition hover:bg-[#FAF8F5]">Unduh</a>
                                    <button type="button" @click="openEditTpl(tpl)" class="inline-flex h-9 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-xs font-semibold text-[#4A2C1D] transition hover:bg-[#F1E8DE]">Edit / Ganti File</button>
                                    <form method="POST" :action="tpl.delete_url" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Arsipkan Template?', text: 'Template ' + tpl.title + ' masuk ke Arsip & Pemulihan.', confirmText: 'Ya, Arsipkan' })">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex h-9 cursor-pointer items-center justify-center rounded-xl border border-red-200 bg-red-50 px-3 text-xs font-semibold text-[#B51F20] transition hover:bg-[#B51F20] hover:text-white">Arsipkan</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="filteredTemplates.length === 0" x-cloak>
                        <td colspan="4" class="px-6 py-10 text-center text-xs font-medium text-slate-400">
                            Belum ada template pada kategori ini.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    {{-- SECTION 3: BUKA KUNCI VALIDASI DOKUMEN (DISEDERHANAKAN) --}}
    <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="flex flex-col justify-between gap-3 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4 sm:flex-row sm:items-center sm:px-6">
            <div class="flex items-center gap-2.5">
                <h3 class="font-display text-base font-bold text-[#3B2114]">Buka Kunci Dokumen</h3>
                <span class="rounded-full bg-[#F5EFE9] px-2.5 py-0.5 text-[11px] font-semibold tabular-nums text-[#4A2C1D]" x-text="filteredLockedDocs.length"></span>
            </div>
            <div class="relative w-full sm:w-72">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400"></i>
                <input type="text" x-model="lockSearch" placeholder="Cari dokumen atau pemilik..." class="h-9 w-full rounded-xl border border-[#D8C9BA] bg-white pl-9 pr-3 text-xs font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:outline-none">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-[#EFE6DC] bg-white text-[10px] font-semibold uppercase tracking-[0.14em] text-[#7A523B]">
                    <tr>
                        <th class="px-6 py-3">Dokumen &amp; Pemilik</th>
                        <th class="px-4 py-3">Verifikator</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3ECE4]">
                    <template x-for="ld in visibleLockedDocs" :key="'ld-'+ld.id">
                        <tr class="hover:bg-[#FAF8F5]/70">
                            <td class="px-6 py-3">
                                <p class="font-semibold text-[#2E1A0F]" x-text="ld.doc_label"></p>
                                <p class="text-[11px] text-slate-500" x-text="ld.owner_label"></p>
                            </td>
                            <td class="px-4 py-3 text-slate-600" x-text="'Berkas: ' + (ld.verifier_name || '-') + ' · Lapangan: ' + (ld.stage2_verifier_name || '-')"></td>
                            <td class="px-6 py-3 text-right">
                                <form method="POST" :action="'/admin/dokumen/' + ld.id + '/reset'" @submit.prevent="lt4RejectPrompt($event, 'note', { title: 'Buka Kunci Dokumen?', placeholder: 'Alasan pembukaan kunci validasi...' })">
                                    @csrf
                                    <input type="hidden" name="note" value="">
                                    <button type="submit" class="inline-flex h-8.5 cursor-pointer items-center justify-center rounded-xl border border-amber-200 bg-amber-50 px-3.5 text-[11px] font-semibold text-[#92400E] transition hover:bg-amber-100">
                                        Buka Kunci
                                    </button>
                                </form>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="filteredLockedDocs.length === 0" x-cloak>
                        <td colspan="3" class="px-6 py-8 text-center text-xs font-medium text-slate-400">Tidak ada dokumen terkunci yang sesuai.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div x-show="filteredLockedDocs.length > 8" x-cloak class="flex items-center justify-center border-t border-[#EFE6DC] bg-[#FAF8F5] px-5 py-3">
            <button
                type="button"
                @click="showAllLocked = !showAllLocked"
                class="inline-flex h-9 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-4 text-xs font-semibold text-[#4A2C1D] transition hover:bg-[#F5EFE9]"
                x-text="showAllLocked ? 'Ringkas' : 'Tampilkan Semua (' + filteredLockedDocs.length + ')'"
            ></button>
        </div>
    </section>

    {{-- MODAL UNGGAH TEMPLATE --}}
    <div x-show="tplModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-[#24130A]/65 p-4 backdrop-blur-sm" @keydown.escape.window="tplModalOpen = false">
        <div @click.outside="tplModalOpen = false" class="flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-white shadow-2xl">
            <div class="h-[3px] w-full shrink-0" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
            <div class="flex shrink-0 items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <h3 class="font-display text-base font-bold">Unggah Template Pendaftaran</h3>
                <button type="button" @click="tplModalOpen = false" class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20"><i data-lucide="x" class="h-4 w-4"></i></button>
            </div>
            <form method="POST" action="{{ route('admin.pendaftaran.template.store') }}" enctype="multipart/form-data" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Unggah Template?', text: 'Template akan tersedia di portal publik dan 23 Kwarcab.' })" class="flex min-h-0 flex-1 flex-col">
                @csrf
                <div class="grid flex-1 grid-cols-1 gap-4 overflow-y-auto p-6 text-xs sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-[#2E1A0F]">Judul Template <span class="text-[#B51F20]">*</span></label>
                        <input name="title" required placeholder="mis. Form Kesediaan Kwarcab LT-IV 2027" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2E1A0F]">Untuk Form / Kategori <span class="text-[#B51F20]">*</span></label>
                        <select name="category" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                            @foreach ($catLabels as $cKey => $cLabel)
                                <option value="{{ $cKey }}">{{ $cLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2E1A0F]">File PDF / DOCX <span class="text-[#B51F20]">*</span></label>
                        <input type="file" name="file" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="mt-1 block w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] p-1.5 text-xs font-medium text-slate-700 file:mr-2.5 file:rounded-lg file:border-0 file:bg-[#4A2C1D] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-[#2E1A0F]">Keterangan Singkat <span class="font-normal text-slate-400">(Opsional)</span></label>
                        <input name="description" placeholder="Panduan singkat pengisian template" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                </div>
                <div class="flex shrink-0 items-center justify-end gap-2 border-t border-[#EFE6DC] bg-[#FAF8F5] px-6 py-3.5 text-xs">
                    <button type="button" @click="tplModalOpen = false" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-5 font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-6 font-semibold text-white hover:bg-[#3B2114]">Unggah Template</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL EDIT / GANTI FILE TEMPLATE --}}
    <div x-show="editTplOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-[#24130A]/65 p-4 backdrop-blur-sm" @keydown.escape.window="editTplOpen = false">
        <div @click.outside="editTplOpen = false" class="flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-white shadow-2xl">
            <div class="h-[3px] w-full shrink-0" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
            <div class="flex shrink-0 items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <h3 class="font-display text-base font-bold">Edit / Ganti File Template</h3>
                <button type="button" @click="editTplOpen = false" class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20"><i data-lucide="x" class="h-4 w-4"></i></button>
            </div>
            <form method="POST" :action="editTpl.action" enctype="multipart/form-data" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Perbarui Template?', text: 'Perubahan template akan langsung tersedia bagi seluruh Kwarcab.' })" class="flex min-h-0 flex-1 flex-col">
                @csrf
                @method('PUT')
                <div class="grid flex-1 grid-cols-1 gap-4 overflow-y-auto p-6 text-xs sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-[#2E1A0F]">Judul Template <span class="text-[#B51F20]">*</span></label>
                        <input name="title" x-model="editTpl.title" required class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2E1A0F]">Untuk Form / Kategori <span class="text-[#B51F20]">*</span></label>
                        <select name="category" x-model="editTpl.category" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                            @foreach ($catLabels as $cKey => $cLabel)
                                <option value="{{ $cKey }}">{{ $cLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2E1A0F]">Ganti File <span class="font-normal text-slate-400">(Opsional)</span></label>
                        <input type="file" name="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="mt-1 block w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] p-1.5 text-xs font-medium text-slate-700 file:mr-2.5 file:rounded-lg file:border-0 file:bg-[#4A2C1D] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                        <p class="mt-1 truncate text-[11px] text-slate-500" x-text="'Saat ini: ' + editTpl.original_filename"></p>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-[#2E1A0F]">Keterangan Singkat <span class="font-normal text-slate-400">(Opsional)</span></label>
                        <input name="description" x-model="editTpl.description" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                </div>
                <div class="flex shrink-0 items-center justify-end gap-2 border-t border-[#EFE6DC] bg-[#FAF8F5] px-6 py-3.5 text-xs">
                    <button type="button" @click="editTplOpen = false" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-5 font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-6 font-semibold text-white hover:bg-[#3B2114]">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
