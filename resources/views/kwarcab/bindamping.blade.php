@extends('layouts.kwarcab')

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

    {{-- HERO DATA BINDAMPING + SWITCHER PUTRA / PUTRI --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_45px_-26px_rgba(36,19,10,0.4)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

        <div class="px-5 py-5 sm:px-7 sm:py-6">
            <div>
                <h2 class="font-display text-xl font-bold leading-tight tracking-tight text-white sm:text-2xl">
                    Data Pembina Pendamping
                </h2>
                <p class="mt-1.5 text-xs font-medium text-amber-100/85 sm:text-sm">
                    {{ $kwarcabTitle }} · Biodata dan dokumen Bindamping Regu Putra &amp; Putri
                </p>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-2.5 sm:gap-3">
                <button
                    type="button"
                    @click="activeTab = 'putra'"
                    class="flex cursor-pointer flex-col items-start justify-between gap-1 rounded-2xl border px-4 py-3 text-left transition sm:flex-row sm:items-center sm:px-5"
                    :class="activeTab === 'putra'
                        ? 'border-[#FDE68A] bg-[#F59E0B] text-[#24130A] shadow-sm'
                        : 'border-white/15 bg-white/[0.08] text-amber-50 hover:bg-white/[0.14]'"
                >
                    <span class="text-sm font-semibold leading-tight">Bindamping Putra</span>
                    <span class="text-[11px] font-medium tabular-nums" :class="activeTab === 'putra' ? 'text-[#24130A]/80' : 'text-amber-100/80'">
                        {{ (int) ($putraData['advisor_summary']['uploaded'] ?? 0) }}/{{ (int) ($putraData['advisor_summary']['total'] ?? 4) }} berkas
                    </span>
                </button>

                <button
                    type="button"
                    @click="activeTab = 'putri'"
                    class="flex cursor-pointer flex-col items-start justify-between gap-1 rounded-2xl border px-4 py-3 text-left transition sm:flex-row sm:items-center sm:px-5"
                    :class="activeTab === 'putri'
                        ? 'border-[#FDE68A] bg-[#F59E0B] text-[#24130A] shadow-sm'
                        : 'border-white/15 bg-white/[0.08] text-amber-50 hover:bg-white/[0.14]'"
                >
                    <span class="text-sm font-semibold leading-tight">Bindamping Putri</span>
                    <span class="text-[11px] font-medium tabular-nums" :class="activeTab === 'putri' ? 'text-[#24130A]/80' : 'text-amber-100/80'">
                        {{ (int) ($putriData['advisor_summary']['uploaded'] ?? 0) }}/{{ (int) ($putriData['advisor_summary']['total'] ?? 4) }} berkas
                    </span>
                </button>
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
            $hasUploadableDocs = collect($docs)->contains(fn ($d) => ($d['status'] ?? '') !== 'valid' && ($editable || ($d['status'] ?? '') === 'tolak'));
        @endphp
        <div x-show="activeTab === '{{ $gKey }}'" @if ($gKey !== $initialTab) x-cloak @endif class="space-y-5">
            @if (! $team)
                <section class="rounded-[24px] border border-[#E7DDD3] bg-white px-6 py-10 text-center text-xs font-medium text-slate-600">
                    Data Regu {{ $block['label'] }} belum tersedia untuk kontingen ini.
                </section>
            @else
                {{-- FORM BIODATA BINDAMPING --}}
                <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4 sm:px-6">
                        <h3 class="font-display text-base font-bold text-[#3B2114]">Biodata Pembina Pendamping {{ $block['label'] }}</h3>
                        <span class="rounded-full px-3 py-1 text-[11px] font-semibold {{ $adv ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200' : 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200' }}">
                            {{ $adv ? 'Biodata Tersimpan' : 'Belum Diisi' }}
                        </span>
                    </div>

                    <form method="POST" action="{{ route('kwarcab.bindamping.save', $team) }}" enctype="multipart/form-data" x-data="{ bpjs: @js($adv?->bpjs_number ?? '') }" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Pembina Pendamping?', text: 'Biodata Bindamping {{ $block['label'] }} akan disimpan.' })" class="p-5 sm:p-6">
                        @csrf
                        <div class="mb-5 flex items-center gap-4 rounded-2xl border border-[#E7DDD3] bg-[#FAF8F5] p-3.5">
                            <div class="h-16 w-16 shrink-0 overflow-hidden rounded-2xl border border-[#E7DDD3] bg-white">
                                <img src="{{ $tData['advisor_photo_url'] }}" alt="Foto Bindamping {{ $block['label'] }}" class="h-full w-full object-cover">
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-[#2E1A0F]">{{ $adv?->full_name ?: 'Belum diisi' }}</p>
                                <p class="mt-0.5 text-xs font-medium text-slate-600">NTA: {{ $adv?->nta_number ?: '—' }} · {{ $adv?->qualification ?: 'KML' }}</p>
                            </div>
                        </div>

                        <fieldset @disabled(! $editable) class="grid grid-cols-1 gap-4 text-xs sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-[#2E1A0F]">Nama Lengkap Pembina <span class="text-[#B51F20]">*</span></label>
                                <input name="full_name" value="{{ old('full_name', $adv?->full_name) }}" required class="mt-1.5 h-11 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                            </div>
                            <div>
                                <label class="block font-semibold text-[#2E1A0F]">Nomor NTA <span class="text-[#B51F20]">*</span></label>
                                <input name="nta_number" value="{{ old('nta_number', $adv?->nta_number) }}" required class="mt-1.5 h-11 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                            </div>
                            <div>
                                <label class="block font-semibold text-[#2E1A0F]">No. HP / WhatsApp <span class="text-[#B51F20]">*</span></label>
                                <input name="phone" value="{{ old('phone', $adv?->phone) }}" required class="mt-1.5 h-11 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                            </div>
                            <div>
                                <label class="block font-semibold text-[#2E1A0F]">Kualifikasi <span class="text-[#B51F20]">*</span></label>
                                <select name="qualification" required class="mt-1.5 h-11 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                    @foreach (['KMD', 'KML', 'KPD', 'KPL'] as $qual)
                                        <option value="{{ $qual }}" @selected(old('qualification', $adv?->qualification ?? 'KML') === $qual)>{{ $qual }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <div class="flex items-center justify-between">
                                    <label class="font-semibold text-[#2E1A0F]">No. BPJS (13 Digit) <span class="text-[#B51F20]">*</span></label>
                                    <span class="text-[11px] font-semibold tabular-nums" :class="bpjs.length === 13 ? 'text-[#15803D]' : 'text-[#92400E]'" x-text="bpjs.length + '/13'"></span>
                                </div>
                                <input name="bpjs_number" x-model="bpjs" required pattern="\d{13}" maxlength="13" inputmode="numeric" class="mt-1.5 h-11 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium tabular-nums text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-[#2E1A0F]">Pas Foto Pendamping (Opsional)</label>
                                <input type="file" name="photo" accept="image/*" onchange="window.lt4CompressFileInput?.(this)" class="mt-1.5 block w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] p-2 text-xs font-medium text-slate-700 file:mr-2.5 file:rounded-lg file:border-0 file:bg-[#4A2C1D] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                            </div>
                        </fieldset>

                        @if ($editable)
                            <div class="mt-5 flex justify-end border-t border-[#EFE6DC] pt-4">
                                <button type="submit" class="inline-flex h-10 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#4A2C1D] px-6 text-xs font-semibold text-white transition hover:bg-[#3B2114] sm:w-auto">
                                    <i data-lucide="save" class="h-4 w-4 text-[#FCD34D]"></i>
                                    <span>Simpan Bindamping {{ $block['label'] }}</span>
                                </button>
                            </div>
                        @else
                            <p class="mt-4 rounded-xl bg-amber-50 px-4 py-2.5 text-xs font-medium text-[#92400E] ring-1 ring-amber-200">
                                Data Bindamping {{ $block['label'] }} terkunci karena regu sudah dikirim ke Kwarda.
                            </p>
                        @endif
                    </form>
                </section>

                {{-- DOKUMEN BINDAMPING (BATCH UPLOAD TUNGGAL) --}}
                <section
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
                    class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4 sm:px-6">
                        <h3 class="font-display text-base font-bold text-[#3B2114]">Dokumen Bindamping {{ $block['label'] }}</h3>
                        <p class="text-xs font-semibold tabular-nums text-[#7A523B]">Diunggah {{ $docsUploaded }}/{{ $docsTotal }}</p>
                    </div>

                    @if (! $adv)
                        <div class="px-6 py-10 text-center text-xs font-medium text-slate-600">
                            Simpan biodata Pembina Pendamping {{ $block['label'] }} terlebih dahulu agar daftar dokumen muncul.
                        </div>
                    @else
                        <form
                            id="bindamping-docs-form-{{ $gKey }}"
                            method="POST"
                            action="{{ route('kwarcab.bindamping.berkas.batch', $team) }}"
                            enctype="multipart/form-data"
                            @submit.prevent="if (selectedCount === 0) { window.Lt4Toast?.fire({ icon: 'warning', title: 'Pilih minimal 1 berkas terlebih dahulu.' }); return; } lt4ConfirmSubmit($event, { title: 'Unggah ' + selectedCount + ' Dokumen?', text: 'Dokumen Bindamping {{ $block['label'] }} yang dipilih akan diunggah.', confirmText: 'Ya, Unggah' })"
                        >
                            @csrf

                            <div class="hidden grid-cols-12 items-center gap-3 border-b border-black/[0.06] bg-white px-6 py-2.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-[#7A523B] md:grid">
                                <div class="col-span-4">Dokumen</div>
                                <div class="col-span-2">Validasi Berkas</div>
                                <div class="col-span-2">Pemeriksa</div>
                                <div class="col-span-2">Lapangan Hari-H</div>
                                <div class="col-span-2 text-right">Aksi</div>
                            </div>

                            <div class="divide-y divide-[#EFE6DC]">
                                @foreach ($docs as $doc)
                                    @php
                                        $dv = ($doc['status'] ?? '') === 'valid';
                                        $dr = ($doc['status'] ?? '') === 'tolak';
                                        $hasDocFile = ! empty($doc['file_path']);
                                        $canInputDoc = ! $dv && ($editable || $dr);
                                        $s2v = ($doc['stage2_status'] ?? '') === 'sesuai_fisik';
                                        $s2r = ($doc['stage2_status'] ?? '') === 'tidak_sesuai';
                                        $previewItem = [
                                            'doc_label' => $doc['doc_label'],
                                            'owner_name' => $adv->full_name,
                                            'view_url' => $doc['view_url'],
                                            'download_url' => $doc['download_url'],
                                            'is_image' => $doc['file_info']['is_image'] ?? false,
                                            'size_label' => $doc['file_info']['size_label'] ?? '-',
                                        ];
                                    @endphp
                                    <div class="grid grid-cols-1 gap-3 px-4 py-3.5 text-xs transition md:grid-cols-12 md:items-center md:px-6 {{ $dr || $s2r ? 'bg-red-50/40' : 'bg-white hover:bg-[#FAF8F5]/60' }}">
                                        <div class="min-w-0 md:col-span-4">
                                            <div class="flex items-start justify-between gap-2 md:block">
                                                <p class="font-semibold text-[#2E1A0F]">{{ $doc['doc_label'] }}</p>
                                                <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold md:hidden {{ $dv ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200' : ($dr ? 'bg-red-50 text-[#B51F20] ring-1 ring-red-200' : ($hasDocFile ? 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200' : 'bg-slate-100 text-slate-600')) }}">
                                                    {{ $dv ? '✓ Valid' : ($dr ? '✗ Perbaiki' : ($hasDocFile ? 'Proses' : 'Kosong')) }}
                                                </span>
                                            </div>
                                            <p class="mt-0.5 text-[11px] {{ $hasDocFile ? 'text-slate-600' : 'text-[#92400E]' }}">
                                                {{ $doc['file_info']['size_label'] ?? 'Belum diunggah' }}
                                            </p>
                                            <p
                                                x-show="fileNames[{{ $doc['id'] }}]"
                                                x-cloak
                                                class="mt-1 truncate text-[11px] font-semibold text-[#15803D]"
                                                x-text="'Siap diunggah: ' + (fileNames[{{ $doc['id'] }}] || '')"
                                            ></p>
                                            @if (! empty($doc['note']))
                                                <p class="mt-1 text-[11px] font-semibold text-[#B51F20]">{{ $doc['note'] }}</p>
                                            @endif
                                        </div>

                                        <div class="hidden md:col-span-2 md:block">
                                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $dv ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200' : ($dr ? 'bg-red-50 text-[#B51F20] ring-1 ring-red-200' : ($hasDocFile ? 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200' : 'bg-slate-100 text-slate-600')) }}">
                                                {{ $dv ? '✓ Valid' : ($dr ? '✗ Perlu Perbaikan' : ($hasDocFile ? 'Proses' : 'Kosong')) }}
                                            </span>
                                        </div>

                                        <div class="hidden text-[11px] text-slate-600 md:col-span-2 md:block">
                                            @if (! empty($doc['verifier_name']))
                                                <p class="font-semibold text-[#2E1A0F]">{{ $doc['verifier_name'] }}</p>
                                                @if (! empty($doc['verified_at_label']))
                                                    <p class="text-[10px] text-slate-500">{{ $doc['verified_at_label'] }}</p>
                                                @endif
                                            @else
                                                <span class="text-slate-400">—</span>
                                            @endif
                                        </div>

                                        <div class="hidden text-[11px] md:col-span-2 md:block">
                                            @if ($s2v)
                                                <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 font-semibold text-[#15803D] ring-1 ring-emerald-200">✓ Valid</span>
                                                @if (! empty($doc['stage2_verifier_name']))
                                                    <p class="mt-0.5 text-[10px] text-slate-500">{{ $doc['stage2_verifier_name'] }}</p>
                                                @endif
                                            @elseif ($s2r)
                                                <span class="inline-flex rounded-full bg-red-50 px-2.5 py-0.5 font-semibold text-[#B51F20] ring-1 ring-red-200">✗ Perlu Perbaikan</span>
                                                @if (! empty($doc['stage2_verifier_name']))
                                                    <p class="mt-0.5 text-[10px] text-slate-500">{{ $doc['stage2_verifier_name'] }}</p>
                                                @endif
                                            @else
                                                <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 font-semibold text-slate-600">Menunggu</span>
                                            @endif
                                        </div>

                                        <div class="flex items-center gap-2 md:col-span-2 md:justify-end">
                                            @if ($hasDocFile)
                                                <button
                                                    type="button"
                                                    @click="openDocModal({{ Js::from($previewItem) }})"
                                                    class="inline-flex h-9 flex-1 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-3 text-[11px] font-semibold text-[#4A2C1D] transition hover:border-[#4A2C1D] hover:bg-[#FAF8F5] md:h-8.5 md:flex-none"
                                                >
                                                    Lihat
                                                </button>
                                            @endif

                                            @if ($canInputDoc)
                                                <label
                                                    class="inline-flex h-9 flex-1 cursor-pointer items-center justify-center gap-1.5 rounded-xl px-3 text-[11px] font-semibold transition md:h-8.5 md:flex-none {{ $hasDocFile ? 'border border-[#D8C9BA] bg-[#FAF8F5] text-[#4A2C1D] hover:border-[#4A2C1D] hover:bg-[#F1E8DE]' : 'bg-[#4A2C1D] text-white hover:bg-[#3B2114]' }}"
                                                    :class="fileNames[{{ $doc['id'] }}] ? '!border-[#15803D] !bg-emerald-50 !text-[#15803D]' : ''"
                                                >
                                                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                        <polyline points="17 8 12 3 7 8"></polyline>
                                                        <line x1="12" x2="12" y1="3" y2="15"></line>
                                                    </svg>
                                                    <span x-text="fileNames[{{ $doc['id'] }}] ? 'Terpilih' : '{{ $hasDocFile ? 'Ganti' : 'Pilih File' }}'"></span>
                                                    <input
                                                        type="file"
                                                        name="files[{{ $doc['id'] }}]"
                                                        accept=".pdf,.jpg,.jpeg,.png,.webp"
                                                        class="sr-only"
                                                        @change="onFilePicked({{ $doc['id'] }}, $event.target)"
                                                    >
                                                </label>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            @if ($hasUploadableDocs)
                                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#EFE6DC] bg-[#FAF8F5] px-5 py-3.5 sm:px-6">
                                    <p class="text-[11px] font-medium text-slate-600" x-text="selectedCount > 0 ? selectedCount + ' berkas siap diunggah' : 'PDF, JPG, PNG, atau WEBP maks. 2 MB per berkas.'"></p>
                                    <button
                                        type="submit"
                                        :disabled="selectedCount === 0"
                                        class="inline-flex h-10 w-full cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-6 text-xs font-semibold text-white transition hover:bg-[#3B2114] disabled:cursor-not-allowed disabled:bg-slate-300 disabled:text-slate-500 sm:w-auto"
                                    >
                                        Unggah
                                    </button>
                                </div>
                            @endif
                        </form>
                    @endif
                </section>
            @endif
        </div>
    @endforeach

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
                                    <button type="button" @click="previewZoom = Math.max(60, previewZoom - 20)" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg hover:bg-white" aria-label="Perkecil">-</button>
                                    <span class="min-w-[3.2rem] text-center tabular-nums" x-text="previewZoom + '%'"></span>
                                    <button type="button" @click="previewZoom = Math.min(250, previewZoom + 20)" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg hover:bg-white" aria-label="Perbesar">+</button>
                                    <button type="button" @click="previewRotation = (previewRotation + 90) % 360" class="flex h-7 cursor-pointer items-center gap-1 rounded-lg px-2 hover:bg-white" aria-label="Putar 90 derajat" title="Putar 90°">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8"></path><path d="M21 3v5h-5"></path></svg>
                                        <span class="hidden sm:inline">Putar</span>
                                    </button>
                                    <button type="button" @click="previewZoom = 100; previewRotation = 0" class="cursor-pointer rounded-lg px-2 py-1 text-[10px] hover:bg-white">Reset</button>
                                </div>
                            </template>
                            <a :href="docPreview.view_url" target="_blank" rel="noopener" class="inline-flex h-8.5 items-center rounded-xl border border-[#D8C9BA] bg-white px-3 text-[11px] font-semibold text-[#4A2C1D] transition hover:bg-[#FAF8F5]">Buka Tab Baru</a>
                            <a :href="docPreview.download_url" class="inline-flex h-8.5 items-center rounded-xl bg-[#4A2C1D] px-3 text-[11px] font-semibold text-white transition hover:bg-[#3B2114]">Unduh</a>
                            <button type="button" @click="docModalOpen = false" aria-label="Tutup modal pratinjau dokumen" class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#EDE7E0] text-[#4A2C1D] transition hover:bg-[#E2D6CA]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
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
                        <button type="button" @click="docModalOpen = false" class="inline-flex h-9 cursor-pointer items-center rounded-xl bg-[#4A2C1D] px-5 font-semibold text-white transition hover:bg-[#3B2114]">Tutup</button>
                    </div>
                </div>
            </template>
        </div>
    </template>
</div>
@endsection
