@extends('layouts.admin-it')

@section('title', 'Form Pendaftaran · Admin IT')
@section('page-heading', 'Form Pendaftaran')

@section('content')
@php
    $currentFields = $fieldsByScope[$activeScope] ?? [];
    $currentDocs = $docsByScope[$activeScope] ?? [];
    $visibleFieldCount = collect($currentFields)->where('is_visible', true)->count();
    $requiredFieldCount = collect($currentFields)->where('is_required', true)->count();
    $activeDocCount = collect($currentDocs)->where('is_active', true)->count();
    $linkedTemplateCount = collect($currentDocs)->filter(fn ($d) => ! empty($d['template_id']))->count();
    $lockedVisibleKeys = ['chairperson_name', 'contact_person', 'contact_phone', 'full_name', 'nta_number', 'phone'];
@endphp
<div
    x-data="{
        addDocOpen: false,
        editDocOpen: false,
        editDoc: {
            id: null,
            doc_label: '',
            description: '',
            template_id: '',
            template_title: '',
            template_filename: '',
            is_required: true,
            is_active: true,
            action: ''
        },
        openEditDoc(doc) {
            this.editDoc = {
                id: doc.id,
                doc_label: doc.doc_label || '',
                description: doc.description || '',
                template_id: doc.template_id ? String(doc.template_id) : '',
                template_title: doc.template_title || '',
                template_filename: doc.template_filename || '',
                is_required: !!doc.is_required,
                is_active: !!doc.is_active,
                action: doc.update_url || ''
            };
            this.editDocOpen = true;
            this.$nextTick(() => window.refreshLucide?.());
        }
    }"
    class="space-y-5 font-[Figtree]"
>

    {{-- HERO + TAB SCOPE + 3 KPI --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_45px_-26px_rgba(36,19,10,0.4)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="px-5 py-5 sm:px-7 sm:py-6">
            <div class="flex flex-col justify-between gap-4 border-b border-white/15 pb-4 lg:flex-row lg:items-center lg:pb-5">
                <div class="min-w-0">
                    <h2 class="font-display text-2xl font-bold leading-tight tracking-tight text-white sm:text-[1.95rem]">
                        Form Pendaftaran
                    </h2>
                    <p class="mt-1.5 text-xs font-medium text-amber-100/85 sm:text-sm">
                        Sesuaikan label input, status wajib/tampil, syarat dokumen, serta tautan template resmi untuk Kwarcab, Bindamping, dan Pinkoncab.
                    </p>
                </div>

                {{-- Switcher Scope --}}
                <div class="inline-flex w-fit shrink-0 flex-wrap items-center gap-1 rounded-2xl border border-white/15 bg-white/10 p-1 backdrop-blur-xs">
                    @foreach ($scopes as $scopeKey => $scopeLabel)
                        <a
                            href="{{ route('admin.form.index', ['scope' => $scopeKey]) }}"
                            class="inline-flex h-9 items-center justify-center rounded-xl px-3.5 text-xs font-semibold transition {{ $activeScope === $scopeKey ? 'bg-[#F59E0B] text-[#24130A] shadow-xs' : 'text-amber-50/90 hover:bg-white/10 hover:text-white' }}"
                        >
                            {{ $scopeKey === 'kwarcab' ? 'Form Kwarcab' : ($scopeKey === 'bindamping' ? 'Form Bindamping' : 'Form Pinkoncab') }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- 3 KPI Ringkas --}}
            <div class="mt-4 grid grid-cols-1 gap-2.5 sm:grid-cols-3 sm:gap-3">
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                    <p class="text-[11px] font-medium text-amber-100/85">Field Aktif</p>
                    <p class="mt-1 font-display text-2xl font-bold leading-none tabular-nums text-white">{{ $visibleFieldCount }} <span class="font-[Figtree] text-xs font-medium text-amber-100/75">/ {{ count($currentFields) }} · {{ $requiredFieldCount }} wajib</span></p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                    <p class="text-[11px] font-medium text-amber-100/85">Syarat Dokumen Aktif</p>
                    <p class="mt-1 font-display text-2xl font-bold leading-none tabular-nums text-white">{{ $activeDocCount }} <span class="font-[Figtree] text-xs font-medium text-amber-100/75">dari {{ count($currentDocs) }} dokumen</span></p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-[#2B170D]/80 px-4 py-3">
                    <p class="text-[11px] font-medium text-amber-100/85">Template Tertaut</p>
                    <p class="mt-1 font-display text-2xl font-bold leading-none tabular-nums text-[#FCD34D]">{{ $linkedTemplateCount }} <span class="font-[Figtree] text-xs font-medium text-amber-100/75">unduhan langsung</span></p>
                </div>
            </div>
        </div>
    </section>

    @if (! $tablesReady)
        <div class="rounded-2xl border border-amber-300 bg-amber-50 px-5 py-3.5 text-xs font-semibold text-[#92400E]">
            Tabel konfigurasi form belum dijalankan pada database. Tampilan di bawah masih memakai nilai bawaan sistem — jalankan <code class="rounded bg-amber-100 px-1.5 py-0.5 font-mono">php artisan migrate</code> agar perubahan dapat disimpan permanen.
        </div>
    @endif

    {{-- PANEL 1: PENGATURAN FIELD FORM --}}
    <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4 sm:px-6">
            <div>
                <h3 class="font-display text-base font-bold text-[#3B2114]">Pengaturan Field — {{ $scopes[$activeScope] ?? ucfirst($activeScope) }}</h3>
                <p class="mt-0.5 text-xs text-slate-600">Ubah teks label, placeholder, status tampil, atau kewajiban isi langsung pada tabel di bawah.</p>
            </div>
        </div>

        <form
            method="POST"
            action="{{ route('admin.form.fields.update', $activeScope) }}"
            @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Pengaturan Form?', text: 'Perubahan label dan aturan field langsung berlaku pada halaman Kwarcab.' })"
        >
            @csrf
            @method('PUT')
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#EFE6DC] text-left text-xs">
                    <thead class="bg-[#FCFBF9] text-[11px] font-semibold uppercase tracking-wider text-[#7A523B]">
                        <tr>
                            <th class="px-5 py-3">Urut</th>
                            <th class="px-4 py-3">Kode Field</th>
                            <th class="px-4 py-3">Label Tampil</th>
                            <th class="px-4 py-3">Placeholder / Petunjuk</th>
                            <th class="px-4 py-3 text-center">Wajib</th>
                            <th class="px-5 py-3 text-center">Tampil</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3ECE4]">
                        @foreach ($currentFields as $key => $field)
                            @php
                                $isLockedVisible = in_array($key, $lockedVisibleKeys, true);
                            @endphp
                            <tr class="hover:bg-[#FAF8F5]/60">
                                <td class="w-20 px-5 py-2.5">
                                    <input
                                        type="number"
                                        min="1"
                                        max="99"
                                        name="fields[{{ $key }}][sort_order]"
                                        value="{{ $field['sort_order'] }}"
                                        class="h-9 w-16 rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-2 text-center font-semibold tabular-nums text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none"
                                    >
                                </td>
                                <td class="px-4 py-2.5 font-mono text-[11px] font-medium text-slate-600">
                                    {{ $key }}
                                    @if ($isLockedVisible)
                                        <span class="ml-1 inline-flex rounded-md bg-amber-50 px-1.5 py-0.5 font-[Figtree] text-[10px] font-semibold text-[#92400E] ring-1 ring-amber-200">Utama</span>
                                    @endif
                                </td>
                                <td class="min-w-[210px] px-4 py-2.5">
                                    <input
                                        type="text"
                                        name="fields[{{ $key }}][label]"
                                        value="{{ $field['label'] }}"
                                        required
                                        class="h-9 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-xs font-semibold text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none"
                                    >
                                </td>
                                <td class="min-w-[220px] px-4 py-2.5">
                                    <input
                                        type="text"
                                        name="fields[{{ $key }}][placeholder]"
                                        value="{{ $field['placeholder'] }}"
                                        class="h-9 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-xs font-medium text-slate-700 focus:border-[#4A2C1D] focus:bg-white focus:outline-none"
                                    >
                                </td>
                                <td class="px-4 py-2.5 text-center">
                                    <input
                                        type="checkbox"
                                        name="fields[{{ $key }}][is_required]"
                                        value="1"
                                        @checked($field['is_required'])
                                        class="h-4 w-4 cursor-pointer rounded border-[#D8C9BA] text-[#4A2C1D] focus:ring-[#4A2C1D]"
                                    >
                                </td>
                                <td class="px-5 py-2.5 text-center">
                                    @if ($isLockedVisible)
                                        <input type="hidden" name="fields[{{ $key }}][is_visible]" value="1">
                                        <input type="checkbox" checked disabled class="h-4 w-4 rounded border-slate-300 text-slate-400">
                                    @else
                                        <input
                                            type="checkbox"
                                            name="fields[{{ $key }}][is_visible]"
                                            value="1"
                                            @checked($field['is_visible'])
                                            class="h-4 w-4 cursor-pointer rounded border-[#D8C9BA] text-[#15803D] focus:ring-[#15803D]"
                                        >
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex items-center justify-end border-t border-[#EFE6DC] bg-[#FAF8F5] px-5 py-3.5 sm:px-6">
                <button
                    type="submit"
                    @disabled(! $tablesReady)
                    class="inline-flex h-10 cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#4A2C1D] px-6 text-xs font-semibold text-white transition hover:bg-[#3B2114] disabled:cursor-not-allowed disabled:bg-slate-300 disabled:text-slate-500"
                >
                    <i data-lucide="save" class="h-4 w-4 text-[#FCD34D]"></i>
                    <span>Simpan Pengaturan Form</span>
                </button>
            </div>
        </form>
    </section>

    {{-- PANEL 2: SYARAT DOKUMEN & TEMPLATE --}}
    <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #15803D 0%, #F59E0B 50%, #B51F20 100%);"></div>
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4 sm:px-6">
            <div>
                <h3 class="font-display text-base font-bold text-[#3B2114]">Syarat Dokumen &amp; Template — {{ $scopes[$activeScope] ?? ucfirst($activeScope) }}</h3>
                <p class="mt-0.5 text-xs text-slate-600">Tambah dokumen baru, ubah nama/deskripsi, atau unggah &amp; tautkan file template yang dapat langsung diunduh Kwarcab.</p>
            </div>
            <button
                type="button"
                @click="addDocOpen = true"
                @disabled(! $tablesReady)
                class="inline-flex h-10 cursor-pointer items-center justify-center gap-1.5 rounded-xl bg-[#4A2C1D] px-4 text-xs font-semibold text-white transition hover:bg-[#3B2114] disabled:cursor-not-allowed disabled:bg-slate-300 disabled:text-slate-500"
            >
                <i data-lucide="plus" class="h-4 w-4 text-[#FCD34D]"></i>
                <span>Tambah Dokumen</span>
            </button>
        </div>

        <div class="divide-y divide-[#EFE6DC]">
            @forelse ($currentDocs as $doc)
                <div class="flex flex-col justify-between gap-3 px-5 py-4 text-xs sm:flex-row sm:items-center sm:px-6">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="text-sm font-semibold text-[#2E1A0F]">{{ $doc['doc_label'] }}</p>
                            <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $doc['is_active'] ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200' : 'bg-slate-100 text-slate-500' }}">
                                {{ $doc['is_active'] ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $doc['is_required'] ? 'bg-amber-50 text-[#92400E] ring-1 ring-amber-200' : 'bg-slate-100 text-slate-600' }}">
                                {{ $doc['is_required'] ? 'Wajib' : 'Opsional' }}
                            </span>
                        </div>
                        @if (! empty($doc['description']))
                            <p class="mt-1 text-xs text-slate-600">{{ $doc['description'] }}</p>
                        @endif
                        <div class="mt-1.5 flex flex-wrap items-center gap-2 text-[11px] text-slate-500">
                            <span class="font-mono">{{ $doc['doc_type'] }}</span>
                            <span>·</span>
                            @if (! empty($doc['template_url']))
                                <a href="{{ $doc['template_url'] }}" class="inline-flex items-center gap-1 font-semibold text-[#4A2C1D] underline decoration-[#D8C9BA] underline-offset-2 hover:text-[#B51F20]">
                                    <i data-lucide="download" class="h-3.5 w-3.5"></i>
                                    <span>Template: {{ $doc['template_title'] }}</span>
                                </a>
                            @else
                                <span class="text-slate-400">Belum ada file template tertaut</span>
                            @endif
                        </div>
                    </div>

                    @if (! empty($doc['id']))
                        <div class="flex shrink-0 items-center gap-2">
                            <button
                                type="button"
                                @click="openEditDoc({{ Js::from([
                                    'id' => $doc['id'],
                                    'doc_label' => $doc['doc_label'],
                                    'description' => $doc['description'],
                                    'template_id' => $doc['template_id'],
                                    'template_title' => $doc['template_title'],
                                    'template_filename' => $doc['template_filename'],
                                    'is_required' => $doc['is_required'],
                                    'is_active' => $doc['is_active'],
                                    'update_url' => route('admin.form.dokumen.update', $doc['id']),
                                ]) }})"
                                class="inline-flex h-9 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-[11px] font-semibold text-[#4A2C1D] transition hover:bg-[#F1E8DE]"
                            >
                                Edit / Ganti Template
                            </button>
                            <form
                                method="POST"
                                action="{{ route('admin.form.dokumen.destroy', $doc['id']) }}"
                                @submit.prevent="lt4ConfirmSubmit($event, { title: 'Hapus Syarat Dokumen?', text: 'Slot dokumen kosong {{ $doc['doc_label'] }} akan dihapus. Berkas yang sudah pernah diunggah tetap tersimpan aman.', confirmText: 'Ya, Hapus' })"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex h-9 cursor-pointer items-center justify-center rounded-xl border border-red-200 bg-red-50 px-3.5 text-[11px] font-semibold text-[#B51F20] transition hover:bg-[#B51F20] hover:text-white">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <div class="px-6 py-10 text-center text-xs font-medium text-slate-500">
                    Belum ada syarat dokumen untuk {{ $scopes[$activeScope] ?? ucfirst($activeScope) }}.
                </div>
            @endforelse
        </div>
    </section>

    {{-- MODAL TAMBAH SYARAT DOKUMEN --}}
    <div x-show="addDocOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-[#24130A]/65 p-4 backdrop-blur-sm" @keydown.escape.window="addDocOpen = false">
        <div @click.outside="addDocOpen = false" class="flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-white shadow-2xl">
            <div class="h-[3px] w-full shrink-0" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
            <div class="flex shrink-0 items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <h3 class="font-display text-base font-bold">Tambah Syarat Dokumen · {{ $scopes[$activeScope] ?? ucfirst($activeScope) }}</h3>
                <button type="button" @click="addDocOpen = false" class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20"><i data-lucide="x" class="h-4 w-4"></i></button>
            </div>
            <form method="POST" action="{{ route('admin.form.dokumen.store', $activeScope) }}" enctype="multipart/form-data" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Tambah Syarat Dokumen?', text: 'Slot unggah baru akan langsung ditambahkan ke seluruh entitas terkait.' })" class="flex min-h-0 flex-1 flex-col">
                @csrf
                <div class="grid flex-1 grid-cols-1 gap-4 overflow-y-auto p-6 text-xs sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-[#2E1A0F]">Nama Dokumen <span class="text-[#B51F20]">*</span></label>
                        <input name="doc_label" required placeholder="mis. Surat Rekomendasi Kwarda / SK Pengurus" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-[#2E1A0F]">Deskripsi / Petunjuk <span class="font-normal text-slate-400">(Opsional)</span></label>
                        <input name="description" placeholder="Catatan singkat untuk memudahkan pengunggahan berkas" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2E1A0F]">Tautkan Template yang Ada <span class="font-normal text-slate-400">(Opsional)</span></label>
                        <select name="template_id" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                            <option value="">-- Tanpa Template / Unggah Baru --</option>
                            @foreach ($templates as $tpl)
                                <option value="{{ $tpl->id }}">{{ $tpl->title }} ({{ strtoupper($tpl->category) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2E1A0F]">Atau Unggah File Template Baru</label>
                        <input type="file" name="template_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="mt-1 block w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] p-1.5 text-xs font-medium text-slate-700 file:mr-2.5 file:rounded-lg file:border-0 file:bg-[#4A2C1D] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-[#2E1A0F]">Judul Template Baru <span class="font-normal text-slate-400">(jika mengunggah file baru)</span></label>
                        <input name="template_title" placeholder="Kosongkan untuk memakai nama dokumen" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                    <div class="flex flex-wrap items-center gap-6 sm:col-span-2">
                        <label class="inline-flex cursor-pointer items-center gap-2 font-semibold text-[#2E1A0F]">
                            <input type="checkbox" name="is_required" value="1" checked class="h-4 w-4 rounded border-[#D8C9BA] text-[#4A2C1D]">
                            <span>Dokumen Wajib</span>
                        </label>
                        <label class="inline-flex cursor-pointer items-center gap-2 font-semibold text-[#2E1A0F]">
                            <input type="checkbox" name="is_active" value="1" checked class="h-4 w-4 rounded border-[#D8C9BA] text-[#15803D]">
                            <span>Aktifkan di Form Kwarcab</span>
                        </label>
                    </div>
                </div>
                <div class="flex shrink-0 items-center justify-end gap-2 border-t border-[#EFE6DC] bg-[#FAF8F5] px-6 py-3.5 text-xs">
                    <button type="button" @click="addDocOpen = false" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-5 font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-6 font-semibold text-white hover:bg-[#3B2114]">Simpan Dokumen</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL EDIT SYARAT DOKUMEN & GANTI TEMPLATE --}}
    <div x-show="editDocOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-[#24130A]/65 p-4 backdrop-blur-sm" @keydown.escape.window="editDocOpen = false">
        <div @click.outside="editDocOpen = false" class="flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-white shadow-2xl">
            <div class="h-[3px] w-full shrink-0" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
            <div class="flex shrink-0 items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-6 py-4 text-white">
                <h3 class="font-display text-base font-bold">Edit Syarat Dokumen &amp; Template</h3>
                <button type="button" @click="editDocOpen = false" class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20"><i data-lucide="x" class="h-4 w-4"></i></button>
            </div>
            <form method="POST" :action="editDoc.action" enctype="multipart/form-data" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Perbarui Syarat Dokumen?', text: 'Perubahan nama, status, dan template langsung berlaku bagi seluruh Kwarcab.' })" class="flex min-h-0 flex-1 flex-col">
                @csrf
                @method('PUT')
                <div class="grid flex-1 grid-cols-1 gap-4 overflow-y-auto p-6 text-xs sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-[#2E1A0F]">Nama Dokumen <span class="text-[#B51F20]">*</span></label>
                        <input name="doc_label" x-model="editDoc.doc_label" required class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-[#2E1A0F]">Deskripsi / Petunjuk <span class="font-normal text-slate-400">(Opsional)</span></label>
                        <input name="description" x-model="editDoc.description" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2E1A0F]">Tautan Template</label>
                        <select name="template_id" x-model="editDoc.template_id" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                            <option value="">-- Tanpa Template --</option>
                            @foreach ($templates as $tpl)
                                <option value="{{ $tpl->id }}">{{ $tpl->title }} ({{ strtoupper($tpl->category) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-[#2E1A0F]">Ganti / Unggah File Template</label>
                        <input type="file" name="template_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="mt-1 block w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] p-1.5 text-xs font-medium text-slate-700 file:mr-2.5 file:rounded-lg file:border-0 file:bg-[#4A2C1D] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                        <p x-show="editDoc.template_filename" class="mt-1 truncate text-[11px] text-slate-500" x-text="'Saat ini: ' + editDoc.template_filename"></p>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-[#2E1A0F]">Judul Template <span class="font-normal text-slate-400">(jika mengganti file)</span></label>
                        <input name="template_title" x-model="editDoc.template_title" class="mt-1 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-medium text-[#2E1A0F] focus:border-[#4A2C1D] focus:bg-white focus:outline-none">
                    </div>
                    <div class="flex flex-wrap items-center gap-6 sm:col-span-2">
                        <label class="inline-flex cursor-pointer items-center gap-2 font-semibold text-[#2E1A0F]">
                            <input type="checkbox" name="is_required" value="1" x-model="editDoc.is_required" class="h-4 w-4 rounded border-[#D8C9BA] text-[#4A2C1D]">
                            <span>Dokumen Wajib</span>
                        </label>
                        <label class="inline-flex cursor-pointer items-center gap-2 font-semibold text-[#2E1A0F]">
                            <input type="checkbox" name="is_active" value="1" x-model="editDoc.is_active" class="h-4 w-4 rounded border-[#D8C9BA] text-[#15803D]">
                            <span>Aktifkan di Form Kwarcab</span>
                        </label>
                    </div>
                </div>
                <div class="flex shrink-0 items-center justify-end gap-2 border-t border-[#EFE6DC] bg-[#FAF8F5] px-6 py-3.5 text-xs">
                    <button type="button" @click="editDocOpen = false" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-5 font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-6 font-semibold text-white hover:bg-[#3B2114]">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
