@extends('layouts.dashboard')

@section('title', 'Data Bindamping · ' . $kwarcabTitle)
@section('page-heading', 'Data Bindamping')

@section('content')
@php
    $blocks = [
        'putra' => ['label' => 'Putra', 'data' => $putraData],
        'putri' => ['label' => 'Putri', 'data' => $putriData],
    ];
@endphp
<div
    x-data="{
        activeTab: @js($initialTab),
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

    {{-- HERO DATA BINDAMPING + SWITCHER PUTRA / PUTRI (GAYA DEWAN JURI) --}}
    <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_20px_48px_-26px_rgba(36,19,10,0.45)] sm:rounded-[24px]">
        <div class="h-1 w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

        <div class="px-4 py-5 sm:px-7 sm:py-6">
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                <div class="min-w-0">
                    <h2 class="font-[Nunito] text-xl font-black leading-tight tracking-tight text-white sm:text-[1.95rem]">
                        Data Pembina Pendamping
                    </h2>
                    <p class="mt-1.5 text-sm font-medium text-amber-100/90">
                        Langkah 2 dari 5 · Lengkapi biodata dan 4 dokumen Bindamping Putra &amp; Putri
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center">
                    <a href="{{ route('kwarcab.data.index') }}" class="inline-flex h-10 items-center justify-center rounded-xl border border-white/25 bg-[#2B170D]/80 px-4 text-xs font-bold text-amber-50 transition hover:bg-white/15">
                        Data Kwarcab
                    </a>
                    <a href="{{ route('kwarcab.pinkoncab.index') }}" class="inline-flex h-10 items-center justify-center gap-1.5 rounded-xl bg-[#F59E0B] px-4 text-xs font-bold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                        <span>Lanjut: Pinkoncab</span>
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                    </a>
                </div>
            </div>

            <div class="mt-4 border-t border-white/15 pt-4">
                <p class="mb-2 text-xs font-bold text-[#FCD34D]">Pilih Pembina Pendamping:</p>
                <div class="grid grid-cols-2 gap-2.5 sm:gap-3">
                    <button
                        type="button"
                        @click="activeTab = 'putra'"
                        class="flex cursor-pointer flex-col items-start justify-between gap-2 rounded-2xl border-2 px-3.5 py-3 text-left transition sm:flex-row sm:items-center sm:px-5 sm:py-3.5"
                        :class="activeTab === 'putra'
                            ? 'border-[#FDE68A] bg-[#F59E0B] text-[#24130A] shadow-md'
                            : 'border-white/25 bg-[#2B170D]/90 text-amber-50 hover:border-[#FCD34D]/60 hover:bg-[#3F2315]'"
                    >
                        <div class="min-w-0">
                            <p class="text-sm font-extrabold leading-tight sm:text-base" :class="activeTab === 'putra' ? 'text-[#24130A]' : 'text-white'">Bindamping Putra</p>
                            <p class="mt-0.5 text-[11px] font-semibold sm:text-xs" :class="activeTab === 'putra' ? 'text-[#24130A]/80' : 'text-amber-200/85'">
                                {{ (int) ($putraData['advisor_summary']['uploaded'] ?? 0) }}/{{ (int) ($putraData['advisor_summary']['total'] ?? 4) }} berkas
                            </p>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider sm:px-3 sm:py-1" :class="activeTab === 'putra' ? 'bg-[#24130A] text-[#FCD34D]' : 'bg-white/15 text-[#FCD34D]'" x-text="activeTab === 'putra' ? 'AKTIF' : 'PILIH'"></span>
                    </button>

                    <button
                        type="button"
                        @click="activeTab = 'putri'"
                        class="flex cursor-pointer flex-col items-start justify-between gap-2 rounded-2xl border-2 px-3.5 py-3 text-left transition sm:flex-row sm:items-center sm:px-5 sm:py-3.5"
                        :class="activeTab === 'putri'
                            ? 'border-[#F59E0B] bg-white text-[#4A2C1D] shadow-md'
                            : 'border-white/25 bg-[#2B170D]/90 text-amber-50 hover:border-[#FCD34D]/60 hover:bg-[#3F2315]'"
                    >
                        <div class="min-w-0">
                            <p class="text-sm font-extrabold leading-tight sm:text-base" :class="activeTab === 'putri' ? 'text-[#4A2C1D]' : 'text-white'">Bindamping Putri</p>
                            <p class="mt-0.5 text-[11px] font-semibold sm:text-xs" :class="activeTab === 'putri' ? 'text-slate-600' : 'text-amber-200/85'">
                                {{ (int) ($putriData['advisor_summary']['uploaded'] ?? 0) }}/{{ (int) ($putriData['advisor_summary']['total'] ?? 4) }} berkas
                            </p>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider sm:px-3 sm:py-1" :class="activeTab === 'putri' ? 'bg-[#B51F20] text-white' : 'bg-white/15 text-[#FCD34D]'" x-text="activeTab === 'putri' ? 'AKTIF' : 'PILIH'"></span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    @foreach ($blocks as $gKey => $block)
        @php
            $tData = $block['data'];
            $team = $tData['model'] ?? null;
            $adv = $tData['advisor'] ?? null;
            $editable = (bool) ($tData['editable'] ?? false);
            $docs = $tData['advisor_docs'] ?? [];
            $docsTotal = count($docs) > 0 ? count($docs) : 4;
            $docsUploaded = (int) ($tData['advisor_summary']['uploaded'] ?? 0);
            $isPutri = $gKey === 'putri';
        @endphp
        <div x-show="activeTab === '{{ $gKey }}'" @if ($gKey !== $initialTab) x-cloak @endif class="space-y-5">
            @if (! $team)
                <section class="rounded-[22px] border border-slate-200 bg-white p-8 text-center text-sm font-semibold text-slate-600">
                    Data Regu {{ $block['label'] }} belum tersedia untuk kontingen ini.
                </section>
            @else
                {{-- FORM BIODATA BINDAMPING --}}
                <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-white shadow-xs sm:rounded-[24px]">
                    <div class="h-1 w-full {{ $isPutri ? 'bg-[#B51F20]' : 'bg-[#D97706]' }}"></div>
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b {{ $isPutri ? 'border-[#F3D8D8] bg-[#FDF5F5]' : 'border-[#E7DDD1] bg-[#FAF6F0]' }} px-4 py-3.5 sm:px-6">
                        <h3 class="text-base font-extrabold {{ $isPutri ? 'text-[#7F1D1D]' : 'text-[#4A2C1D]' }}">Biodata Pembina Pendamping {{ $block['label'] }}</h3>
                        <span class="rounded-full px-3 py-1 text-[11px] font-bold {{ $adv ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-300' : 'bg-amber-50 text-[#92400E] ring-1 ring-amber-300' }}">
                            {{ $adv ? 'Biodata Tersimpan' : 'Belum Diisi' }}
                        </span>
                    </div>

                    <form method="POST" action="{{ route('kwarcab.bindamping.save', $team) }}" enctype="multipart/form-data" x-data="{ bpjs: @js($adv?->bpjs_number ?? '') }" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Pembina Pendamping?', text: 'Biodata Bindamping {{ $block['label'] }} akan disimpan.' })" class="p-4 sm:p-6">
                        @csrf
                        <div class="mb-5 flex items-center gap-4 rounded-2xl border border-slate-200 bg-[#FAF8F5] p-3.5">
                            <img src="{{ $tData['advisor_photo_url'] }}" alt="Foto Bindamping {{ $block['label'] }}" class="h-16 w-16 shrink-0 rounded-2xl border border-black/10 bg-white object-cover">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-extrabold text-slate-900">{{ $adv?->full_name ?: 'Belum diisi' }}</p>
                                <p class="mt-0.5 text-xs font-medium text-slate-600">NTA: {{ $adv?->nta_number ?: '—' }} · {{ $adv?->qualification ?: 'KML' }}</p>
                            </div>
                        </div>

                        <fieldset @disabled(! $editable) class="grid grid-cols-1 gap-4 text-xs sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label class="block font-bold text-slate-800">Nama Lengkap Pembina <span class="text-[#B51F20]">*</span></label>
                                <input name="full_name" value="{{ old('full_name', $adv?->full_name) }}" required class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-medium text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-800">Nomor NTA <span class="text-[#B51F20]">*</span></label>
                                <input name="nta_number" value="{{ old('nta_number', $adv?->nta_number) }}" required class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-medium text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-800">No. HP / WhatsApp <span class="text-[#B51F20]">*</span></label>
                                <input name="phone" value="{{ old('phone', $adv?->phone) }}" required class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-medium text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-800">Kualifikasi <span class="text-[#B51F20]">*</span></label>
                                <select name="qualification" required class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-medium text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                                    @foreach (['KMD', 'KML', 'KPD', 'KPL'] as $qual)
                                        <option value="{{ $qual }}" @selected(old('qualification', $adv?->qualification ?? 'KML') === $qual)>{{ $qual }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <div class="flex items-center justify-between">
                                    <label class="font-bold text-slate-800">No. BPJS (13 Digit) <span class="text-[#B51F20]">*</span></label>
                                    <span class="text-[11px] font-bold tabular-nums" :class="bpjs.length === 13 ? 'text-[#15803D]' : 'text-[#92400E]'" x-text="bpjs.length + '/13'"></span>
                                </div>
                                <input name="bpjs_number" x-model="bpjs" required pattern="\d{13}" maxlength="13" inputmode="numeric" class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3.5 text-base font-medium tabular-nums text-slate-900 focus:border-[#4A2C1D] focus:bg-white focus:outline-none sm:text-sm">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block font-bold text-slate-800">Pas Foto Pendamping (Opsional)</label>
                                <input type="file" name="photo" accept="image/*" onchange="window.lt4CompressFileInput?.(this)" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-[#FAF8F5] p-2 text-xs font-medium text-slate-700 file:mr-2 file:rounded-lg file:border-0 file:bg-[#4A2C1D] file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                            </div>
                        </fieldset>

                        @if ($editable)
                            <div class="mt-5 flex justify-end border-t border-slate-200 pt-4">
                                <button type="submit" class="inline-flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-xl {{ $isPutri ? 'bg-[#B51F20] hover:bg-[#8F1718]' : 'bg-[#4A2C1D] hover:bg-[#3B2114]' }} px-6 text-xs font-bold text-white shadow-sm transition sm:h-10 sm:w-auto">
                                    <i data-lucide="save" class="h-4 w-4 text-[#FCD34D]"></i>
                                    <span>Simpan Bindamping {{ $block['label'] }}</span>
                                </button>
                            </div>
                        @endif
                    </form>
                </section>

                {{-- DOKUMEN BINDAMPING --}}
                <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-white shadow-xs sm:rounded-[24px]">
                    <div class="h-1 w-full {{ $isPutri ? 'bg-[#B51F20]' : 'bg-[#D97706]' }}"></div>
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b {{ $isPutri ? 'border-[#F3D8D8] bg-[#FDF5F5]' : 'border-[#E7DDD1] bg-[#FAF6F0]' }} px-4 py-3.5 sm:px-6">
                        <h3 class="text-base font-extrabold {{ $isPutri ? 'text-[#7F1D1D]' : 'text-[#4A2C1D]' }}">Dokumen Bindamping {{ $block['label'] }}</h3>
                        <span class="rounded-full bg-[#4A2C1D] px-3 py-1 text-[11px] font-bold tabular-nums text-[#FCD34D]">{{ $docsUploaded }}/{{ $docsTotal }} Diunggah</span>
                    </div>

                    @if (! $adv)
                        <div class="p-8 text-center text-xs font-semibold text-slate-600">
                            Simpan biodata Pembina Pendamping {{ $block['label'] }} terlebih dahulu agar daftar 4 dokumen muncul.
                        </div>
                    @else
                        {{-- Mobile Cards --}}
                        <div class="divide-y divide-slate-200/80 md:hidden">
                            @foreach ($docs as $doc)
                                @php
                                    $isValid = $doc['status'] === 'valid';
                                    $isRejected = $doc['status'] === 'tolak';
                                    $hasFile = ! empty($doc['file_path']);
                                    $canUpload = ! $isValid && ($editable || $isRejected);
                                    $previewData = [
                                        'doc_label' => $doc['doc_label'],
                                        'owner_name' => $adv->full_name,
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
                                            <button type="button" @click="openDocModal({{ Js::from($previewData) }})" class="inline-flex h-10 w-full cursor-pointer items-center justify-center rounded-xl border border-slate-300 bg-white text-xs font-bold text-slate-800 hover:bg-slate-50">Lihat Berkas</button>
                                        @endif
                                        @if ($canUpload)
                                            <form method="POST" action="{{ route('kwarcab.dokumen.upload', $doc['id']) }}" enctype="multipart/form-data" class="flex flex-col gap-2">
                                                @csrf
                                                <input type="hidden" name="tab" value="{{ $gKey }}">
                                                <input type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png,.webp" onchange="window.lt4CompressFileInput?.(this)" class="w-full rounded-xl border border-slate-300 bg-[#FAF8F5] p-2 text-xs font-medium text-slate-700 file:mr-2 file:rounded-lg file:border-0 file:bg-[#4A2C1D] file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                                                <button type="submit" class="inline-flex h-10 w-full cursor-pointer items-center justify-center rounded-xl {{ $isRejected ? 'bg-[#B51F20]' : ($isPutri ? 'bg-[#B51F20]' : 'bg-[#4A2C1D]') }} text-xs font-bold text-white">{{ $isRejected ? 'Unggah Perbaikan' : 'Unggah Dokumen' }}</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Desktop Table --}}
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
                                    @foreach ($docs as $doc)
                                        @include('partials.kartu-berkas-kwarcab', ['doc' => $doc, 'ownerName' => $adv->full_name, 'editable' => $editable, 'tabKey' => $gKey])
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>
            @endif
        </div>
    @endforeach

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
