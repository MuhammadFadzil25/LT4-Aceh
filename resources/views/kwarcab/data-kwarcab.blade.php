@extends('layouts.kwarcab')

@section('title', 'Data Kwarcab · ' . $kwarcabTitle)
@section('page-heading', 'Data Kwarcab')

@section('content')
@php
    $hasUploadableDocs = collect($kontingenDocs)->contains(fn ($d) => ($d['status'] ?? '') !== 'valid' && ($editable || ($d['status'] ?? '') === 'tolak'));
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
    class="space-y-5 font-[Figtree]"
>

    {{-- HERO RINGKAS + FORM IDENTITAS & DOKUMEN KWARCAB (1 KESATUAN) --}}
    <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        {{-- Header Gelap Cokelat Pramuka --}}
        <div class="bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white">
            <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
            <div class="flex flex-col justify-between gap-3 px-5 py-4 sm:flex-row sm:items-center sm:px-6 sm:py-5">
                <div class="min-w-0">
                    <h2 class="font-display text-xl font-bold leading-tight tracking-tight text-white sm:text-2xl">
                        Data Kwarcab {{ $cleanName }}
                    </h2>
                    <p class="mt-1 text-xs font-medium text-amber-100/85">
                        {{ $kwarcabTitle }} · Kode {{ $kwarcab->code }} · Dokumen {{ $docsUploaded }}/{{ $docsTotal }} · {{ $isComplete ? 'Lengkap' : 'Belum lengkap' }}
                    </p>
                </div>
                <span class="w-fit shrink-0 rounded-full px-3 py-1 text-[11px] font-semibold {{ $isComplete ? 'bg-emerald-500/20 text-emerald-200 ring-1 ring-emerald-400/35' : 'bg-amber-400/20 text-[#FCD34D] ring-1 ring-amber-300/35' }}">
                    {{ $isComplete ? 'Data Lengkap' : 'Perlu Dilengkapi' }}
                </span>
            </div>
        </div>

        {{-- Isi 12-Kolom: Kiri Identitas Kwarcab (8 kol), Kanan Dokumen Wajib Kwarcab (4 kol) --}}
        <div class="grid grid-cols-1 divide-y divide-[#EFE6DC] lg:grid-cols-12 lg:divide-x lg:divide-y-0">

            {{-- KIRI: IDENTITAS KWARCAB --}}
            <div class="lg:col-span-8">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-3.5 sm:px-6">
                    <div>
                        <h3 class="font-display text-base font-bold text-[#3B2114]">Identitas Kwarcab</h3>
                        <p class="mt-0.5 text-xs font-normal text-slate-600">Silakan lengkapi data kwarcab dengan baik dan benar.</p>
                    </div>
                    <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $bioComplete ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200' : 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200' }}">
                        {{ $bioComplete ? 'Sudah Diisi' : 'Belum Lengkap' }}
                    </span>
                </div>

                <form method="POST" action="{{ route('kwarcab.data.save') }}" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Identitas Kwarcab?', text: 'Perubahan identitas dan kontak Kwarcab akan disimpan.' })" class="p-5 sm:p-6">
                    @csrf
                    @method('PUT')
                    <fieldset @disabled(! $editable) class="grid grid-cols-1 gap-3.5 text-xs sm:grid-cols-2">
                        <div>
                            <label class="block font-semibold text-[#2E1A0F]">Nama Ketua Kwarcab <span class="text-[#B51F20]">*</span></label>
                            <input name="chairperson_name" value="{{ old('chairperson_name', $kwarcab->chairperson_name) }}" required placeholder="mis. Drs. H. Ahmad Zaki" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-semibold text-[#2E1A0F]">No. Tanda Pengenal Ketua <span class="font-normal text-slate-500">(Opsional)</span></label>
                            <input name="chairperson_id_number" value="{{ old('chairperson_id_number', $kwarcab->chairperson_id_number) }}" placeholder="NTA / KTP / NIP" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                        </div>

                        <div>
                            <label class="block font-semibold text-[#2E1A0F]">Nama Sekretaris Kwarcab <span class="text-[#B51F20]">*</span></label>
                            <input name="secretary_name" value="{{ old('secretary_name', $kwarcab->secretary_name) }}" required placeholder="mis. Cut Rahmawati, S.Pd" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-semibold text-[#2E1A0F]">No. Tanda Pengenal Sekretaris <span class="font-normal text-slate-500">(Opsional)</span></label>
                            <input name="secretary_id_number" value="{{ old('secretary_id_number', $kwarcab->secretary_id_number) }}" placeholder="NTA / KTP / NIP" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                        </div>

                        <div>
                            <label class="block font-semibold text-[#2E1A0F]">Penanggung Jawab Kontingen <span class="text-[#B51F20]">*</span></label>
                            <input name="contact_person" value="{{ old('contact_person', $kwarcab->contact_person) }}" required placeholder="Nama lengkap penanggung jawab" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-semibold text-[#2E1A0F]">No. HP Penanggung Jawab Kontingen <span class="text-[#B51F20]">*</span></label>
                            <input name="contact_phone" value="{{ old('contact_phone', $kwarcab->contact_phone) }}" required placeholder="08xx-xxxx-xxxx" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                        </div>

                        <div>
                            <label class="block font-semibold text-[#2E1A0F]">Email <span class="font-normal text-slate-500">(Opsional)</span></label>
                            <input type="email" name="office_email" value="{{ old('office_email', $kwarcab->office_email) }}" placeholder="sekretariat@kwarcab.id" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-semibold text-[#2E1A0F]">Provinsi</label>
                            <input type="text" value="Aceh" readonly class="mt-1 h-10 w-full cursor-not-allowed rounded-xl border border-[#E7DDD3] bg-[#F3EEE8] px-3.5 text-sm font-semibold text-[#4A2C1D]">
                        </div>

                        <div>
                            <label class="block font-semibold text-[#2E1A0F]">Kabupaten / Kota</label>
                            <input type="text" value="{{ $kwarcab->name }}" readonly class="mt-1 h-10 w-full cursor-not-allowed rounded-xl border border-[#E7DDD3] bg-[#F3EEE8] px-3.5 text-sm font-semibold text-[#4A2C1D]">
                        </div>
                        <div>
                            <label class="block font-semibold text-[#2E1A0F]">Kecamatan</label>
                            <select name="district" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                                <option value="">-- Pilih Kecamatan --</option>
                                @foreach ($districts ?? [] as $kec)
                                    <option value="{{ $kec }}" @selected(old('district', $kwarcab->district) === $kec)>{{ $kec }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block font-semibold text-[#2E1A0F]">Alamat Detail Sekretariat</label>
                            <input name="secretariat_address" value="{{ old('secretariat_address', $kwarcab->secretariat_address) }}" placeholder="Nama jalan, nomor kantor, atau gampong/kelurahan" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                        </div>
                    </fieldset>

                    @if ($editable)
                        <div class="mt-5 flex justify-end border-t border-[#EFE6DC] pt-4">
                            <button type="submit" class="inline-flex h-10 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#4A2C1D] px-6 text-xs font-semibold text-white transition hover:bg-[#3B2114] sm:w-auto">
                                <i data-lucide="save" class="h-4 w-4 text-[#FCD34D]"></i>
                                <span>Simpan Identitas Kwarcab</span>
                            </button>
                        </div>
                    @else
                        <p class="mt-4 rounded-xl bg-amber-50 px-4 py-2.5 text-xs font-medium text-[#92400E] ring-1 ring-amber-200">
                            Data Kwarcab sedang terkunci karena ada regu yang sudah dikirim ke Kwarda.
                        </p>
                    @endif
                </form>
            </div>

            {{-- KANAN: DOKUMEN WAJIB KWARCAB (RINGKAS & TERPISAH TOMBOLNYA) --}}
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
                class="flex flex-col lg:col-span-4"
            >
                <div class="flex items-center justify-between gap-2 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-3.5">
                    <div>
                        <h3 class="font-display text-base font-bold text-[#3B2114]">Dokumen Wajib Kwarcab</h3>
                        <p class="mt-0.5 text-[11px] font-medium tabular-nums text-[#7A523B]">Diunggah {{ $docsUploaded }}/{{ $docsTotal }} · PDF/JPG/PNG maks. 2 MB</p>
                    </div>
                </div>

                <form
                    id="kwarcab-docs-form"
                    method="POST"
                    action="{{ route('kwarcab.data.berkas.batch') }}"
                    enctype="multipart/form-data"
                    @submit.prevent="if (selectedCount === 0) { window.Lt4Swal?.warning('Pilih minimal 1 berkas terlebih dahulu.'); return; } lt4ConfirmSubmit($event, { title: 'Unggah ' + selectedCount + ' Dokumen?', text: 'Dokumen wajib Kwarcab yang dipilih akan diunggah.', confirmText: 'Ya, Unggah' })"
                    class="flex flex-1 flex-col"
                >
                    @csrf
                    <div class="flex-1 space-y-3 p-4 sm:p-5">
                        @forelse ($kontingenDocs as $doc)
                            @php
                                $dv = ($doc['status'] ?? '') === 'valid';
                                $dr = ($doc['status'] ?? '') === 'tolak';
                                $hasDocFile = ! empty($doc['file_path']);
                                $canInputDoc = ! $dv && ($editable || $dr);
                                $previewItem = [
                                    'doc_label' => $doc['doc_label'],
                                    'owner_name' => $kwarcabTitle,
                                    'view_url' => $doc['view_url'],
                                    'download_url' => $doc['download_url'],
                                    'is_image' => $doc['file_info']['is_image'] ?? false,
                                    'size_label' => $doc['file_info']['size_label'] ?? '-',
                                ];
                            @endphp
                            <div class="rounded-2xl border p-3.5 text-xs transition {{ $dr ? 'border-red-200 bg-red-50/40' : 'border-[#E7DDD3] bg-[#FCFBF9]' }}">
                                <div class="flex items-start justify-between gap-2">
                                    <p class="font-semibold leading-snug text-[#2E1A0F]">{{ $doc['doc_label'] }}</p>
                                    <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $dv ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200' : ($dr ? 'bg-red-50 text-[#B51F20] ring-1 ring-red-200' : ($hasDocFile ? 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200' : 'bg-slate-100 text-slate-600')) }}">
                                        {{ $dv ? '✓ Valid' : ($dr ? '✗ Perbaiki' : ($hasDocFile ? 'Proses' : 'Kosong')) }}
                                    </span>
                                </div>
                                <p class="mt-1 text-[11px] {{ $hasDocFile ? 'text-slate-600' : 'text-[#92400E]' }}">
                                    {{ $doc['file_info']['size_label'] ?? 'Belum diunggah' }}
                                    @if (! empty($doc['verifier_name']))
                                        · {{ $doc['verifier_name'] }}
                                    @endif
                                </p>
                                <p x-show="fileNames[{{ $doc['id'] }}]" x-cloak class="mt-1 truncate text-[11px] font-semibold text-[#15803D]" x-text="'Siap: ' + (fileNames[{{ $doc['id'] }}] || '')"></p>
                                @if (! empty($doc['note']))
                                    <p class="mt-1 text-[11px] font-semibold text-[#B51F20]">{{ $doc['note'] }}</p>
                                @endif

                                <div class="mt-3 flex items-center gap-2">
                                    @if ($hasDocFile)
                                        <button type="button" @click="openDocModal({{ Js::from($previewItem) }})" class="inline-flex h-8.5 flex-1 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-3 text-[11px] font-semibold text-[#4A2C1D] transition hover:bg-[#FAF8F5]">
                                            Lihat
                                        </button>
                                    @endif
                                    @if ($canInputDoc)
                                        <label
                                            class="inline-flex h-8.5 flex-1 cursor-pointer items-center justify-center gap-1.5 rounded-xl px-3 text-[11px] font-semibold transition {{ $hasDocFile ? 'border border-[#D8C9BA] bg-[#FAF8F5] text-[#4A2C1D] hover:bg-[#F1E8DE]' : 'bg-[#4A2C1D] text-white hover:bg-[#3B2114]' }}"
                                            :class="fileNames[{{ $doc['id'] }}] ? '!border-[#15803D] !bg-emerald-50 !text-[#15803D]' : ''"
                                        >
                                            <span x-text="fileNames[{{ $doc['id'] }}] ? 'Terpilih' : '{{ $hasDocFile ? 'Ganti' : 'Pilih File' }}'"></span>
                                            <input type="file" name="files[{{ $doc['id'] }}]" accept=".pdf,.jpg,.jpeg,.png,.webp" class="sr-only" @change="onFilePicked({{ $doc['id'] }}, $event.target)">
                                        </label>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="py-6 text-center text-xs font-medium text-slate-500">Belum ada daftar dokumen wajib Kwarcab.</p>
                        @endforelse
                    </div>

                    @if ($hasUploadableDocs)
                        <div class="mt-auto border-t border-[#EFE6DC] bg-[#FAF8F5] px-5 py-3.5">
                            <button
                                type="submit"
                                :disabled="selectedCount === 0"
                                class="inline-flex h-10 w-full cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-5 text-xs font-semibold text-white transition hover:bg-[#3B2114] disabled:cursor-not-allowed disabled:bg-slate-300 disabled:text-slate-500"
                            >
                                <span>Unggah Dokumen</span>
                                <span x-show="selectedCount > 0" class="ml-1 tabular-nums text-[#FCD34D]" x-text="'(' + selectedCount + ')'"></span>
                            </button>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </section>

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
                                        <span class="hidden sm:inline">Putar</span>
                                    </button>
                                    <button type="button" @click="previewZoom = 100; previewRotation = 0" class="cursor-pointer rounded-lg px-2 py-1 text-[10px] hover:bg-white">Reset</button>
                                </div>
                            </template>
                            <a :href="docPreview.view_url" target="_blank" rel="noopener" class="inline-flex h-8.5 items-center rounded-xl border border-[#D8C9BA] bg-white px-3 text-[11px] font-semibold text-[#4A2C1D] transition hover:bg-[#FAF8F5]">Buka Tab Baru</a>
                            <a :href="docPreview.download_url" class="inline-flex h-8.5 items-center rounded-xl bg-[#4A2C1D] px-3 text-[11px] font-semibold text-white transition hover:bg-[#3B2114]">Unduh</a>
                            <button type="button" @click="docModalOpen = false" aria-label="Tutup modal pratinjau dokumen" class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#EDE7E0] text-[#4A2C1D] transition hover:bg-[#E2D6CA]">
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
