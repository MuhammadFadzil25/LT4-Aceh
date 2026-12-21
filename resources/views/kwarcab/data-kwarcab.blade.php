@extends('layouts.dashboard')

@section('title', 'Data Kwarcab · ' . $kwarcabTitle)
@section('page-heading', 'Data Kwarcab')

@section('content')
<div
    x-data="{
        docModalOpen: false,
        docPreview: null,
        openDocModal(data) {
            this.docPreview = data;
            this.docModalOpen = true;
            this.$nextTick(() => window.refreshLucide?.());
        }
    }"
    class="space-y-5 font-[Figtree]"
>

    {{-- HERO DATA KWARCAB (GAYA DEWAN JURI, TANPA LABEL DI ATAS JUDUL) --}}
    <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_20px_48px_-26px_rgba(36,19,10,0.45)] sm:rounded-[24px]">
        <div class="h-1 w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

        <div class="px-4 py-5 sm:px-7 sm:py-6">
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                <div class="min-w-0">
                    <h2 class="font-[Nunito] text-xl font-black leading-tight tracking-tight text-white sm:text-[1.95rem]">
                        Data Kwarcab {{ $cleanName }}
                    </h2>
                    <p class="mt-1.5 text-sm font-medium text-amber-100/90">
                        Langkah 1 dari 5 · Kelengkapan dokumen {{ $docsUploaded }}/{{ $docsTotal }} · {{ $isComplete ? 'Siap ke langkah berikutnya' : 'Mohon lengkapi identitas & dokumen Kwarcab' }}
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center">
                    <a href="{{ route('kwarcab.dashboard') }}" class="inline-flex h-10 items-center justify-center rounded-xl border border-white/25 bg-[#2B170D]/80 px-4 text-xs font-bold text-amber-50 transition hover:bg-white/15">
                        Dashboard
                    </a>
                    <a href="{{ route('kwarcab.bindamping.index') }}" class="inline-flex h-10 items-center justify-center gap-1.5 rounded-xl bg-[#F59E0B] px-4 text-xs font-bold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                        <span>Lanjut: Bindamping</span>
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- FORM IDENTITAS & KONTAK KWARCAB --}}
    <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-white shadow-xs sm:rounded-[24px]">
        <div class="h-1 w-full bg-[#4A2C1D]"></div>
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#E7DDD1] bg-[#FAF6F0] px-4 py-3.5 sm:px-6">
            <h3 class="text-base font-extrabold text-[#4A2C1D]">Identitas &amp; Kontak Resmi Kwarcab</h3>
            <span class="rounded-full px-3 py-1 text-[11px] font-bold {{ $bioComplete ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-300' : 'bg-amber-50 text-[#92400E] ring-1 ring-amber-300' }}">
                {{ $bioComplete ? 'Sudah Diisi' : 'Belum Lengkap' }}
            </span>
        </div>

        <form method="POST" action="{{ route('kwarcab.data.save') }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Data Kwarcab?', text: 'Perubahan identitas dan kontak Kwarcab akan disimpan.' })" class="p-4 sm:p-6">
            @csrf
            @method('PUT')
            <fieldset @disabled(! $editable) class="grid grid-cols-1 gap-4 text-xs sm:grid-cols-2">
                <div>
                    <label class="block font-bold text-slate-800">Nama Ketua Kwarcab</label>
                    <input name="chairperson_name" value="{{ old('chairperson_name', $kwarcab->chairperson_name) }}" placeholder="mis. Drs. H. Ahmad Zaki" class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-medium text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                </div>
                <div>
                    <label class="block font-bold text-slate-800">Nama Sekretaris Kwarcab</label>
                    <input name="secretary_name" value="{{ old('secretary_name', $kwarcab->secretary_name) }}" placeholder="mis. Cut Rahmawati, S.Pd" class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-medium text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                </div>
                <div>
                    <label class="block font-bold text-slate-800">Penanggung Jawab / Kontak Kwarcab <span class="text-[#B51F20]">*</span></label>
                    <input name="contact_person" value="{{ old('contact_person', $kwarcab->contact_person) }}" required placeholder="Nama lengkap penanggung jawab" class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-medium text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                </div>
                <div>
                    <label class="block font-bold text-slate-800">No. HP / WhatsApp Aktif <span class="text-[#B51F20]">*</span></label>
                    <input name="contact_phone" value="{{ old('contact_phone', $kwarcab->contact_phone) }}" required placeholder="08xx-xxxx-xxxx" class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-medium text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                </div>
                <div>
                    <label class="block font-bold text-slate-800">Email Kantor Kwarcab</label>
                    <input type="email" name="office_email" value="{{ old('office_email', $kwarcab->office_email) }}" placeholder="sekretariat@kwarcab.id" class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-medium text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                </div>
                <div>
                    <label class="block font-bold text-slate-800">Alamat Sekretariat Kwarcab</label>
                    <input name="secretariat_address" value="{{ old('secretariat_address', $kwarcab->secretariat_address) }}" placeholder="Jalan, Kecamatan, Kabupaten/Kota" class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-medium text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                </div>
            </fieldset>

            @if ($editable)
                <div class="mt-5 flex justify-end border-t border-slate-200 pt-4">
                    <button type="submit" class="inline-flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#4A2C1D] px-6 text-xs font-bold text-white shadow-sm transition hover:bg-[#3B2114] sm:h-10 sm:w-auto">
                        <i data-lucide="save" class="h-4 w-4 text-[#FCD34D]"></i>
                        <span>Simpan Data Kwarcab</span>
                    </button>
                </div>
            @else
                <p class="mt-4 rounded-xl bg-amber-50 px-4 py-2.5 text-xs font-semibold text-[#92400E] ring-1 ring-amber-200">
                    Data Kwarcab sedang terkunci karena ada regu yang sudah dikirim ke Kwarda.
                </p>
            @endif
        </form>
    </section>

    {{-- DOKUMEN WAJIB KWARCAB --}}
    <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-white shadow-xs sm:rounded-[24px]">
        <div class="h-1 w-full bg-[#D97706]"></div>
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#E7DDD1] bg-[#FAF6F0] px-4 py-3.5 sm:px-6">
            <h3 class="text-base font-extrabold text-[#4A2C1D]">Dokumen Wajib Kwarcab</h3>
            <span class="rounded-full bg-[#4A2C1D] px-3 py-1 text-[11px] font-bold tabular-nums text-[#FCD34D]">{{ $docsUploaded }}/{{ $docsTotal }} Diunggah</span>
        </div>

        {{-- Kartu Mobile --}}
        <div class="divide-y divide-slate-200/80 md:hidden">
            @foreach ($kontingenDocs as $doc)
                @php
                    $isValid = $doc['status'] === 'valid';
                    $isRejected = $doc['status'] === 'tolak';
                    $hasFile = ! empty($doc['file_path']);
                    $canUpload = ! $isValid && ($editable || $isRejected);
                    $previewData = [
                        'doc_label' => $doc['doc_label'],
                        'owner_name' => $kwarcabTitle,
                        'view_url' => $doc['view_url'],
                        'download_url' => $doc['download_url'],
                        'is_image' => $doc['file_info']['is_image'] ?? false,
                        'size_label' => $doc['file_info']['size_label'] ?? '-',
                    ];
                @endphp
                <div class="space-y-3 bg-white p-4 {{ $isRejected ? 'bg-red-50/40' : '' }}">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900">{{ $doc['doc_label'] }}</p>
                            <p class="mt-0.5 text-[11px] font-medium {{ $hasFile ? 'text-slate-600' : 'text-[#92400E]' }}">{{ $doc['file_info']['size_label'] ?? 'Belum diunggah' }}</p>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $isValid ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-300' : ($isRejected ? 'bg-red-50 text-[#B51F20] ring-1 ring-red-300' : ($hasFile ? 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200' : 'bg-slate-100 text-slate-700')) }}">
                            {{ $isValid ? '✓ Valid' : ($isRejected ? '✗ Perbaiki' : ($hasFile ? 'Terunggah' : 'Kosong')) }}
                        </span>
                    </div>
                    @if ($doc['note'])
                        <p class="text-[11px] font-semibold text-[#B51F20]">{{ $doc['note'] }}</p>
                    @endif
                    <div class="flex flex-col gap-2">
                        @if ($hasFile)
                            <button type="button" @click="openDocModal({{ Js::from($previewData) }})" class="inline-flex h-10 w-full cursor-pointer items-center justify-center rounded-xl border border-slate-300 bg-white text-xs font-bold text-slate-800 hover:bg-slate-50">
                                Lihat Berkas
                            </button>
                        @endif
                        @if ($canUpload)
                            <form method="POST" action="{{ route('kwarcab.dokumen.upload', $doc['id']) }}" enctype="multipart/form-data" class="flex flex-col gap-2">
                                @csrf
                                <input type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png,.webp" onchange="window.lt4CompressFileInput?.(this)" class="w-full rounded-xl border border-slate-300 bg-[#FAF8F5] p-2 text-xs font-medium text-slate-700 file:mr-2 file:rounded-lg file:border-0 file:bg-[#4A2C1D] file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                                <button type="submit" class="inline-flex h-10 w-full cursor-pointer items-center justify-center rounded-xl {{ $isRejected ? 'bg-[#B51F20]' : 'bg-[#4A2C1D]' }} text-xs font-bold text-white">
                                    {{ $isRejected ? 'Unggah Perbaikan' : 'Unggah Dokumen' }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Tabel Desktop --}}
        <div class="hidden overflow-x-auto md:block">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-black/[0.06] bg-white text-xs font-bold uppercase tracking-wider text-[#4A2C1D]">
                    <tr>
                        <th class="px-5 py-3">Dokumen</th>
                        <th class="px-4 py-3">Validasi</th>
                        <th class="px-4 py-3">Pemeriksa</th>
                        <th class="px-4 py-3">Lapangan</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80">
                    @foreach ($kontingenDocs as $doc)
                        @include('partials.kartu-berkas-kwarcab', ['doc' => $doc, 'ownerName' => $kwarcabTitle, 'editable' => $editable, 'tabKey' => 'putra'])
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- MODAL PRATINJAU FILE --}}
    <div x-show="docModalOpen" x-cloak class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/60 p-0 backdrop-blur-xs sm:items-center sm:p-4" @keydown.escape.window="docModalOpen = false">
        <template x-if="docPreview">
            <div @click.outside="docModalOpen = false" class="flex max-h-[92dvh] w-full max-w-3xl flex-col overflow-hidden rounded-t-[24px] bg-white shadow-2xl sm:rounded-[26px]">
                <div class="flex shrink-0 items-center justify-between gap-3 bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-5 py-4 text-white">
                    <div class="min-w-0">
                        <h3 class="truncate text-base font-extrabold text-white" x-text="docPreview.doc_label"></h3>
                        <p class="truncate text-xs text-amber-100/85" x-text="docPreview.owner_name + ' · ' + docPreview.size_label"></p>
                    </div>
                    <button type="button" @click="docModalOpen = false" class="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-xl bg-white/15 text-white hover:bg-white/25"><i data-lucide="x" class="h-5 w-5"></i></button>
                </div>
                <div class="flex-1 overflow-auto bg-[#FAF8F5] p-4">
                    <template x-if="docPreview.is_image">
                        <img :src="docPreview.view_url" :alt="docPreview.doc_label" class="mx-auto max-h-[65vh] rounded-2xl border border-slate-200 bg-white object-contain">
                    </template>
                    <template x-if="!docPreview.is_image">
                        <iframe :src="docPreview.view_url" class="h-[65vh] w-full rounded-2xl border border-slate-200 bg-white"></iframe>
                    </template>
                </div>
                <div class="flex shrink-0 justify-end gap-2 border-t border-slate-200 bg-white px-5 py-3.5 text-xs">
                    <a :href="docPreview.download_url" class="inline-flex h-10 items-center rounded-xl border border-slate-300 bg-white px-4 font-bold text-slate-800 hover:bg-slate-50">Unduh</a>
                    <button type="button" @click="docModalOpen = false" class="inline-flex h-10 cursor-pointer items-center rounded-xl bg-[#4A2C1D] px-5 font-bold text-white hover:bg-[#3B2114]">Tutup</button>
                </div>
            </div>
        </template>
    </div>
</div>
@endsection
