@extends('layouts.kwarcab')

@section('title', 'Bindamping · ' . $kwarcabTitle)
@section('page-heading', 'Bindamping')

@section('content')
@php
    $blocks = [
        'putra' => ['label' => 'Putra', 'data' => $putraData],
        'putri' => ['label' => 'Putri', 'data' => $putriData],
    ];
    $activeDocKeys = array_keys($docMeta ?? []);
    $putraAdv = $putraData['advisor'] ?? null;
    $putriAdv = $putriData['advisor'] ?? null;
    $putraDocsAll = collect($putraData['advisor_docs'] ?? [])
        ->filter(fn ($d) => empty($activeDocKeys) || in_array($d['doc_type'], $activeDocKeys, true) || ! empty($d['file_path']));
    $putriDocsAll = collect($putriData['advisor_docs'] ?? [])
        ->filter(fn ($d) => empty($activeDocKeys) || in_array($d['doc_type'], $activeDocKeys, true) || ! empty($d['file_path']));
    $putraTot = max(count($activeDocKeys), $putraDocsAll->count());
    $putriTot = max(count($activeDocKeys), $putriDocsAll->count());
    $putraUp = $putraDocsAll->filter(fn ($d) => ! empty($d['file_path']))->count();
    $putriUp = $putriDocsAll->filter(fn ($d) => ! empty($d['file_path']))->count();
    $allComplete = $putraAdv && $putriAdv && $putraUp >= $putraTot && $putriUp >= $putriTot;

    $f = $formFields ?? [];
    $fVisible = fn (string $k) => $f[$k]['is_visible'] ?? true;
    $fReq = fn (string $k) => ! empty($f[$k]['is_required']);
    $fLabel = fn (string $k, string $fallback) => $f[$k]['label'] ?? $fallback;
    $fPh = fn (string $k, string $fallback = '') => $f[$k]['placeholder'] ?? $fallback;
@endphp
<div
    x-data="{
        docModalOpen: false,
        docPreview: null,
        previewZoom: 100,
        previewRotation: 0,
        openDocModal(data) {
            this.previewZoom = 100;
            this.previewRotation = 0;
            this.docPreview = data;
            this.docModalOpen = true;
            this.$nextTick(() => window.refreshLucide?.());
        }
    }"
    class="space-y-5 font-[Figtree] sm:space-y-6"
>

    {{-- HERO SERAGAM + 4 KARTU KPI TERPADU --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_45px_-26px_rgba(36,19,10,0.4)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

        <div class="px-5 py-5 sm:px-7 sm:py-6">
            <div class="flex flex-col justify-between gap-4 border-b border-white/15 pb-4 lg:flex-row lg:items-center lg:pb-5">
                <div class="min-w-0">
                    <h2 class="font-display text-2xl font-bold leading-tight tracking-tight text-white sm:text-[1.95rem]">
                        Data Bindamping
                    </h2>
                    <p class="mt-1.5 text-xs font-medium text-amber-100/85 sm:text-sm">
                        {{ $kwarcabTitle }} · Lengkapi biodata dan berkas Bindamping Putra serta Putri.
                    </p>
                </div>
                <span class="w-fit shrink-0 rounded-full px-3 py-1 text-[11px] font-semibold {{ $allComplete ? 'bg-emerald-500/20 text-emerald-200 ring-1 ring-emerald-400/35' : 'bg-amber-400/20 text-[#FCD34D] ring-1 ring-amber-300/35' }}">
                    {{ $allComplete ? 'Lengkap' : 'Perlu Dilengkapi' }}
                </span>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-2.5 sm:gap-3 lg:grid-cols-4">
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                    <p class="text-[11px] font-medium text-amber-100/85">Bindamping Putra</p>
                    <p class="mt-1 font-display text-xl font-bold leading-tight text-white sm:text-2xl">{{ $putraAdv ? 'Tersimpan' : 'Kosong' }}</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                    <p class="text-[11px] font-medium text-amber-100/85">Berkas Putra</p>
                    <p class="mt-1 font-display text-xl font-bold leading-tight tabular-nums text-[#FCD34D] sm:text-2xl">{{ $putraUp }} <span class="font-[Figtree] text-xs font-medium text-amber-100/75">/ {{ $putraTot }}</span></p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                    <p class="text-[11px] font-medium text-amber-100/85">Bindamping Putri</p>
                    <p class="mt-1 font-display text-xl font-bold leading-tight text-white sm:text-2xl">{{ $putriAdv ? 'Tersimpan' : 'Kosong' }}</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                    <p class="text-[11px] font-medium text-amber-100/85">Berkas Putri</p>
                    <p class="mt-1 font-display text-xl font-bold leading-tight tabular-nums text-[#FCD34D] sm:text-2xl">{{ $putriUp }} <span class="font-[Figtree] text-xs font-medium text-amber-100/75">/ {{ $putriTot }}</span></p>
                </div>
            </div>
        </div>
    </section>

    {{-- PUTRA & PUTRI: 2 KARTU TERPISAH DALAM GRID 4 KOLOM (PUTRA 2, PUTRI 2) --}}
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-4">
        @foreach ($blocks as $gKey => $block)
            @php
                $tData = $block['data'];
                $team = $tData['model'] ?? null;
                $adv = $tData['advisor'] ?? null;
                $editable = (bool) ($tData['editable'] ?? false);
                $docs = collect($tData['advisor_docs'] ?? [])
                    ->filter(fn ($d) => empty($activeDocKeys) || in_array($d['doc_type'], $activeDocKeys, true) || ! empty($d['file_path']))
                    ->values()
                    ->all();
                $docsTotal = max(count($activeDocKeys), count($docs));
                $docsUploaded = collect($docs)->filter(fn ($d) => ! empty($d['file_path']))->count();
                $isComplete = $adv && $docsUploaded >= $docsTotal;
                $hasUploadableDocs = collect($docs)->contains(fn ($d) => ($d['status'] ?? '') !== 'valid' && ($editable || ($d['status'] ?? '') === 'tolak'));
                $isPutri = $gKey === 'putri';
            @endphp
            <section class="flex flex-col overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-[0_12px_32px_-20px_rgba(46,26,15,0.18)] lg:col-span-2">
                <div class="h-[3px] w-full {{ $isPutri ? 'bg-[#B51F20]' : 'bg-[#4A2C1D]' }}"></div>

                <div class="flex items-center justify-between gap-3 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4 sm:px-6">
                    <div class="flex min-w-0 items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $isPutri ? 'bg-[#B51F20]/10 text-[#B51F20]' : 'bg-[#4A2C1D]/10 text-[#4A2C1D]' }}">
                            <i data-lucide="user-round-check" class="h-5 w-5"></i>
                        </div>
                        <h3 class="truncate font-display text-base font-bold text-[#3B2114]">Bindamping {{ $block['label'] }}</h3>
                    </div>
                    <span class="shrink-0 rounded-full px-3 py-1 text-[11px] font-semibold {{ $isComplete ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200' : ($adv ? 'bg-sky-50 text-sky-700 ring-1 ring-sky-200' : 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200') }}">
                        {{ $isComplete ? 'Lengkap' : ($adv ? 'Tersimpan' : 'Belum Diisi') }}
                    </span>
                </div>

                @if (! $team)
                    <div class="px-6 py-12 text-center text-xs font-medium text-slate-600">
                        Data Regu {{ $block['label'] }} belum tersedia untuk kontingen ini.
                    </div>
                @else
                    {{-- Form Biodata --}}
                    <form method="POST" action="{{ route('kwarcab.bindamping.save', $team) }}" enctype="multipart/form-data" x-data="{ bpjs: @js($adv?->bpjs_number ?? '') }" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Bindamping?', text: 'Biodata Bindamping {{ $block['label'] }} akan disimpan.' })" class="flex flex-col">
                        @csrf
                        <div class="p-5 sm:p-6">
                            <div class="mb-4 flex items-center gap-3.5 rounded-2xl border border-[#EFE6DC] bg-[#FAF8F5]/80 p-3.5">
                                <div class="h-14 w-14 shrink-0 overflow-hidden rounded-2xl border border-[#E7DDD3] bg-white shadow-xs">
                                    <img src="{{ $tData['advisor_photo_url'] }}" alt="Foto Bindamping {{ $block['label'] }}" class="h-full w-full object-cover">
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-[#2E1A0F]">{{ $adv?->full_name ?: 'Belum diisi' }}</p>
                                    <p class="mt-0.5 truncate text-[11px] font-medium text-slate-600">NTA: {{ $adv?->nta_number ?: '—' }} · {{ $adv?->phone ?: '—' }}</p>
                                </div>
                            </div>

                            <fieldset @disabled(! $editable) class="grid grid-cols-1 gap-3.5 text-xs sm:grid-cols-2">
                                @if ($fVisible('full_name'))
                                    <div class="sm:col-span-2">
                                        <label class="block font-semibold text-[#2E1A0F]">{{ $fLabel('full_name', 'Nama Lengkap Pembina') }} @if ($fReq('full_name'))<span class="text-[#B51F20]">*</span>@endif</label>
                                        <input name="full_name" value="{{ old('full_name', $adv?->full_name) }}" @required($fReq('full_name')) placeholder="{{ $fPh('full_name', 'Nama lengkap sesuai KTA/KTP') }}" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                    </div>
                                @endif
                                @if ($fVisible('nta_number'))
                                    <div>
                                        <label class="block font-semibold text-[#2E1A0F]">{{ $fLabel('nta_number', 'Nomor NTA') }} @if ($fReq('nta_number'))<span class="text-[#B51F20]">*</span>@else<span class="font-normal text-slate-500">(Opsional)</span>@endif</label>
                                        <input name="nta_number" value="{{ old('nta_number', $adv?->nta_number) }}" @required($fReq('nta_number')) placeholder="{{ $fPh('nta_number', 'Nomor Tanda Anggota') }}" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                    </div>
                                @endif
                                @if ($fVisible('phone'))
                                    <div>
                                        <label class="block font-semibold text-[#2E1A0F]">{{ $fLabel('phone', 'No. HP / WhatsApp') }} @if ($fReq('phone'))<span class="text-[#B51F20]">*</span>@endif</label>
                                        <input name="phone" value="{{ old('phone', $adv?->phone) }}" @required($fReq('phone')) placeholder="{{ $fPh('phone', '08xx-xxxx-xxxx') }}" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                    </div>
                                @endif
                                @if ($fVisible('bpjs_number'))
                                    <div>
                                        <div class="flex items-center justify-between">
                                            <label class="font-semibold text-[#2E1A0F]">{{ $fLabel('bpjs_number', 'No. BPJS (13 Digit)') }} @if ($fReq('bpjs_number'))<span class="text-[#B51F20]">*</span>@endif</label>
                                            <span class="text-[10px] font-semibold tabular-nums" :class="bpjs.length === 13 ? 'text-[#15803D]' : 'text-[#92400E]'" x-text="bpjs.length + '/13'"></span>
                                        </div>
                                        <input name="bpjs_number" x-model="bpjs" @required($fReq('bpjs_number')) pattern="\d{13}" maxlength="13" inputmode="numeric" placeholder="{{ $fPh('bpjs_number', '13 digit angka BPJS') }}" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium tabular-nums text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                    </div>
                                @endif
                                @if ($fVisible('photo'))
                                    <div>
                                        <label class="block font-semibold text-[#2E1A0F]">{{ $fLabel('photo', 'Pas Foto Pendamping') }} @if ($fReq('photo'))<span class="text-[#B51F20]">*</span>@else<span class="font-normal text-slate-500">(Opsional)</span>@endif</label>
                                        <input type="file" name="photo" accept="image/*" @required($fReq('photo') && ! $adv?->photo_path) onchange="window.lt4CompressFileInput?.(this)" class="mt-1 block w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] p-1.5 text-xs font-medium text-slate-700 file:mr-2.5 file:rounded-lg file:border-0 file:bg-[#4A2C1D] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                                    </div>
                                @endif
                            </fieldset>

                            @if (! $editable)
                                <p class="mt-4 rounded-xl bg-amber-50 px-3.5 py-2 text-xs font-medium text-[#92400E] ring-1 ring-amber-200">
                                    Data Bindamping {{ $block['label'] }} terkunci karena regu sudah dikirim ke Kwarda.
                                </p>
                            @endif
                        </div>

                        @if ($editable)
                            <div class="flex justify-end border-t border-[#EFE6DC] bg-[#FAF8F5]/70 px-5 py-3.5 sm:px-6">
                                <button type="submit" class="inline-flex h-10 w-full cursor-pointer items-center justify-center gap-2 rounded-xl {{ $isPutri ? 'bg-[#B51F20] hover:bg-[#8F1718]' : 'bg-[#4A2C1D] hover:bg-[#3B2114]' }} px-5 text-xs font-semibold text-white transition sm:w-auto">
                                    <i data-lucide="save" class="h-4 w-4 text-[#FCD34D]"></i>
                                    <span>Simpan Bindamping {{ $block['label'] }}</span>
                                </button>
                            </div>
                        @endif
                    </form>

                    {{-- Dokumen Bindamping (Grid 2 Kolom + Unduh Template) --}}
                    <div
                        x-data="{
                            selectedCount: 0,
                            fileNames: {},
                            onFilePicked(docId, input) {
                                window.lt4CompressFileInput?.(input);
                                if (input.files && input.files.length > 0) {
                                    this.fileNames[docId] = input.files[0].name;
                                } else {
                                    delete this.fileNames[docId];
                                }
                                this.selectedCount = Object.keys(this.fileNames).length;
                            }
                        }"
                        class="flex flex-1 flex-col border-t border-[#EFE6DC]"
                    >
                        <div class="flex items-center justify-between gap-2 bg-[#FAF8F5] px-5 py-3.5 sm:px-6">
                            <h4 class="font-display text-sm font-bold text-[#3B2114]">Dokumen Bindamping {{ $block['label'] }}</h4>
                            <span class="shrink-0 rounded-full bg-[#F5EFE9] px-2.5 py-0.5 text-[11px] font-semibold tabular-nums text-[#4A2C1D]">{{ $docsUploaded }}/{{ $docsTotal }}</span>
                        </div>

                        @if (! $adv)
                            <div class="flex flex-1 flex-col p-5 sm:p-6">
                                <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50/70 px-3.5 py-2.5 text-xs font-medium text-[#92400E]">
                                    Simpan biodata terlebih dahulu untuk mulai mengunggah berkas. Template dokumen sudah dapat diunduh sekarang.
                                </div>
                                <div class="grid flex-1 grid-cols-1 gap-3.5 sm:grid-cols-2">
                                    @forelse ($docMeta ?? [] as $docType => $meta)
                                        <div class="flex flex-col justify-between rounded-2xl border border-[#E7DDD3] bg-[#FCFBF9] p-3.5 text-xs">
                                            <div>
                                                <div class="flex items-start justify-between gap-2">
                                                    <p class="text-sm font-bold leading-snug text-[#2E1A0F]">{{ $meta['doc_label'] ?? $docType }}</p>
                                                    <span class="shrink-0 rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600">Kosong</span>
                                                </div>
                                                @if (! empty($meta['description']))
                                                    <p class="mt-1 text-[11px] leading-snug text-slate-500">{{ $meta['description'] }}</p>
                                                @endif
                                                <p class="mt-1 text-[11px] text-[#92400E]">Belum diunggah</p>
                                                @if (! empty($meta['template_url']))
                                                    <a href="{{ $meta['template_url'] }}" class="mt-1.5 inline-flex items-center gap-1 text-[11px] font-semibold text-[#4A2C1D] underline decoration-[#D8C9BA] underline-offset-2 hover:text-[#B51F20]">
                                                        <i data-lucide="download" class="h-3 w-3"></i>
                                                        <span>Unduh Template</span>
                                                    </a>
                                                @endif
                                            </div>
                                            <div class="mt-3">
                                                <button type="button" disabled class="inline-flex h-9 w-full cursor-not-allowed items-center justify-center rounded-xl bg-slate-200 px-2.5 text-[11px] font-semibold text-slate-500">
                                                    Pilih File
                                                </button>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="col-span-full py-6 text-center text-xs font-medium text-slate-500">Belum ada syarat dokumen Bindamping.</p>
                                    @endforelse
                                </div>
                            </div>
                        @else
                            <form
                                method="POST"
                                action="{{ route('kwarcab.bindamping.berkas.batch', $team) }}"
                                enctype="multipart/form-data"
                                @submit.prevent="if (selectedCount === 0) { window.Lt4Swal?.warning('Pilih minimal 1 berkas terlebih dahulu.'); return; } lt4ConfirmSubmit($event, { title: 'Unggah ' + selectedCount + ' Dokumen?', text: 'Dokumen Bindamping {{ $block['label'] }} yang dipilih akan diunggah.', confirmText: 'Ya, Unggah' })"
                                class="flex flex-1 flex-col"
                            >
                                @csrf
                                <div class="grid flex-1 grid-cols-1 gap-3.5 p-5 sm:grid-cols-2 sm:p-6">
                                    @foreach ($docs as $doc)
                                        @php
                                            $dv = ($doc['status'] ?? '') === 'valid';
                                            $dr = ($doc['status'] ?? '') === 'tolak';
                                            $hasDocFile = ! empty($doc['file_path']);
                                            $canInputDoc = ! $dv && ($editable || $dr);
                                            $meta = $docMeta[$doc['doc_type']] ?? null;
                                            $previewItem = [
                                                'doc_label' => $meta['doc_label'] ?? $doc['doc_label'],
                                                'owner_name' => $adv->full_name,
                                                'view_url' => $doc['view_url'],
                                                'download_url' => $doc['download_url'],
                                                'is_image' => $doc['file_info']['is_image'] ?? false,
                                                'size_label' => $doc['file_info']['size_label'] ?? '-',
                                            ];
                                        @endphp
                                        <div class="flex flex-col justify-between rounded-2xl border p-3.5 text-xs transition {{ $dr ? 'border-red-200 bg-red-50/40' : 'border-[#E7DDD3] bg-[#FCFBF9] hover:border-[#D8C9BA] hover:bg-white' }}">
                                            <div>
                                                <div class="flex items-start justify-between gap-2">
                                                    <p class="text-sm font-bold leading-snug text-[#2E1A0F]">{{ $meta['doc_label'] ?? $doc['doc_label'] }}</p>
                                                    <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $dv ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200' : ($dr ? 'bg-red-50 text-[#B51F20] ring-1 ring-red-200' : ($hasDocFile ? 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200' : 'bg-slate-100 text-slate-600')) }}">
                                                        {{ $dv ? '✓ Valid' : ($dr ? '✗ Perbaiki' : ($hasDocFile ? 'Proses' : 'Kosong')) }}
                                                    </span>
                                                </div>
                                                @if (! empty($meta['description']))
                                                    <p class="mt-1 text-[11px] leading-snug text-slate-500">{{ $meta['description'] }}</p>
                                                @endif
                                                <p class="mt-1 text-[11px] {{ $hasDocFile ? 'text-slate-600' : 'text-[#92400E]' }}">{{ $doc['file_info']['size_label'] ?? 'Belum diunggah' }}</p>
                                                @if (! empty($meta['template_url']))
                                                    <a href="{{ $meta['template_url'] }}" class="mt-1.5 inline-flex items-center gap-1 text-[11px] font-semibold text-[#4A2C1D] underline decoration-[#D8C9BA] underline-offset-2 hover:text-[#B51F20]">
                                                        <i data-lucide="download" class="h-3 w-3"></i>
                                                        <span>Unduh Template</span>
                                                    </a>
                                                @endif
                                                <p x-show="fileNames[{{ $doc['id'] }}]" x-cloak class="mt-1 truncate text-[10px] font-semibold text-[#15803D]" x-text="'Siap: ' + (fileNames[{{ $doc['id'] }}] || '')"></p>
                                                @if (! empty($doc['note']))
                                                    <p class="mt-1 text-[10px] font-semibold text-[#B51F20]">{{ $doc['note'] }}</p>
                                                @endif
                                            </div>

                                            <div class="mt-3 flex items-center gap-2">
                                                @if ($hasDocFile)
                                                    <button type="button" @click="openDocModal({{ Js::from($previewItem) }})" class="inline-flex h-9 flex-1 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-2.5 text-[11px] font-semibold text-[#4A2C1D] transition hover:bg-[#FAF8F5]">Lihat</button>
                                                @endif
                                                @if ($canInputDoc)
                                                    <label
                                                        class="inline-flex h-9 flex-1 cursor-pointer items-center justify-center rounded-xl px-2.5 text-[11px] font-semibold transition {{ $hasDocFile ? 'border border-[#D8C9BA] bg-[#FAF8F5] text-[#4A2C1D] hover:bg-[#F1E8DE]' : 'bg-[#4A2C1D] text-white hover:bg-[#3B2114]' }}"
                                                        :class="fileNames[{{ $doc['id'] }}] ? '!border-[#15803D] !bg-emerald-50 !text-[#15803D]' : ''"
                                                    >
                                                        <span x-text="fileNames[{{ $doc['id'] }}] ? 'Terpilih' : '{{ $hasDocFile ? 'Ganti' : 'Pilih File' }}'"></span>
                                                        <input type="file" name="files[{{ $doc['id'] }}]" accept=".pdf,.jpg,.jpeg,.png,.webp" class="sr-only" @change="onFilePicked({{ $doc['id'] }}, $event.target)">
                                                    </label>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                @if ($hasUploadableDocs)
                                    <div class="mt-auto flex items-center justify-between gap-2 border-t border-[#EFE6DC] bg-[#FAF8F5] px-5 py-3.5 sm:px-6">
                                        <span class="text-[11px] font-medium text-slate-500" x-text="selectedCount > 0 ? selectedCount + ' berkas dipilih' : 'PDF/JPG/PNG maks. 2 MB'"></span>
                                        <button type="submit" :disabled="selectedCount === 0" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-5 text-xs font-semibold text-white transition hover:bg-[#3B2114] disabled:cursor-not-allowed disabled:bg-slate-300 disabled:text-slate-500">
                                            Unggah Dokumen
                                        </button>
                                    </div>
                                @endif
                            </form>
                        @endif
                    </div>
                @endif
            </section>
        @endforeach
    </div>

    {{-- MODAL PRATINJAU FILE QUICKLOOK + ZOOM + PUTAR --}}
    <template x-teleport="body">
        <div
            x-show="docModalOpen"
            x-cloak
            class="fixed inset-0 z-[70] flex items-center justify-center bg-[#24130A]/65 p-3 backdrop-blur-sm sm:p-6"
            @click.self="docModalOpen = false"
            @keydown.escape.window="docModalOpen = false"
        >
            <template x-if="docPreview">
                <div role="dialog" aria-modal="true" style="height: calc(100dvh - 1.5rem);" class="flex max-h-[calc(100dvh-1.5rem)] min-h-0 w-full max-w-5xl flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-[#F7F4F0] shadow-2xl">
                    <div class="flex shrink-0 flex-wrap items-center justify-between gap-2 border-b border-[#E7DDD3] bg-white px-4 py-3 sm:px-5">
                        <div class="min-w-0">
                            <p class="truncate text-[11px] font-semibold uppercase tracking-wider text-[#7A523B]" x-text="docPreview.owner_name + ' · ' + docPreview.size_label"></p>
                            <h3 class="truncate font-display text-sm font-bold tracking-tight text-[#3B2114] sm:text-base" x-text="docPreview.doc_label"></h3>
                        </div>
                        <div class="flex flex-wrap items-center gap-1.5">
                            <template x-if="docPreview.is_image">
                                <div class="inline-flex items-center gap-0.5 rounded-xl border border-[#E7DDD3] bg-[#FAF8F5] p-0.5 text-[11px] font-semibold text-[#4A2C1D]">
                                    <button type="button" @click="previewZoom = Math.max(60, previewZoom - 20)" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg hover:bg-white">-</button>
                                    <span class="min-w-[3.2rem] text-center tabular-nums" x-text="previewZoom + '%'"></span>
                                    <button type="button" @click="previewZoom = Math.min(250, previewZoom + 20)" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg hover:bg-white">+</button>
                                    <button type="button" @click="previewRotation = (previewRotation + 90) % 360" class="flex h-7 cursor-pointer items-center gap-1 rounded-lg px-2 hover:bg-white">Putar</button>
                                    <button type="button" @click="previewZoom = 100; previewRotation = 0" class="cursor-pointer rounded-lg px-2 py-1 text-[10px] hover:bg-white">Reset</button>
                                </div>
                            </template>
                            <a :href="docPreview.view_url" target="_blank" rel="noopener" class="inline-flex h-8.5 items-center rounded-xl border border-[#D8C9BA] bg-white px-3 text-[11px] font-semibold text-[#4A2C1D] transition hover:bg-[#FAF8F5]">Buka Tab Baru</a>
                            <a :href="docPreview.download_url" class="inline-flex h-8.5 items-center rounded-xl bg-[#4A2C1D] px-3 text-[11px] font-semibold text-white transition hover:bg-[#3B2114]">Unduh</a>
                            <button type="button" @click="docModalOpen = false" aria-label="Tutup pratinjau" class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#EDE7E0] text-[#4A2C1D] transition hover:bg-[#E2D6CA]">
                                <i data-lucide="x" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </div>
                    <div class="flex min-h-0 flex-1 items-center justify-center overflow-auto overscroll-contain bg-[#F4F0EB] p-2 sm:p-3">
                        <template x-if="docPreview.is_image">
                            <img :src="docPreview.view_url" :alt="docPreview.doc_label"
                                 :style="'width: ' + previewZoom + '%; max-width: ' + (previewZoom <= 100 && previewRotation % 180 === 0 ? '100%' : 'none') + '; transform: rotate(' + previewRotation + 'deg);'"
                                 class="rounded-xl border border-[#E7DDD3] bg-white object-contain shadow-md transition-transform duration-150">
                        </template>
                        <template x-if="!docPreview.is_image">
                            <iframe :src="docPreview.view_url" style="min-height: 100%;" class="h-full w-full rounded-xl border border-[#E7DDD3] bg-white shadow-xs" title="Pratinjau Dokumen PDF"></iframe>
                        </template>
                    </div>
                    <div class="flex shrink-0 items-center justify-between gap-2 border-t border-[#E7DDD3] bg-white px-4 py-3 text-xs sm:px-5">
                        <p class="text-[11px] font-medium text-slate-600" x-text="docPreview.size_label ? 'Ukuran: ' + docPreview.size_label : ''"></p>
                        <button type="button" @click="docModalOpen = false" class="inline-flex h-9 cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-5 font-semibold text-white transition hover:bg-[#3B2114]">Tutup</button>
                    </div>
                </div>
            </template>
        </div>
    </template>
</div>
@endsection
