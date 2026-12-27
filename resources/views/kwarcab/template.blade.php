@extends('layouts.dashboard')

@section('title', 'Alur & Template Pendaftaran · ' . $kwarcabTitle)
@section('page-heading', 'Alur & Template')

@section('content')
@php
    // =========================================================================
    // PENGATURAN KONTEN HALAMAN (EDIT LANGSUNG DI SINI)
    // Seluruh isi alur, kategori template, dan daftar berkas wajib berada
    // dalam satu file ini agar mudah diubah sewaktu-waktu.
    // =========================================================================

    // 1. Urutan 5 Langkah Pendaftaran Kontingen Kwarcab
    $alurPendaftaran = [
        [
            'num' => '01',
            'title' => 'Data Kwarcab',
            'desc' => 'Lengkapi identitas & kontak Kwarcab, lalu unggah 2 dokumen resmi Kwarcab.',
            'url' => route('kwarcab.data.index'),
        ],
        [
            'num' => '02',
            'title' => 'Data Bindamping',
            'desc' => 'Lengkapi biodata & 4 dokumen Pembina Pendamping Putra dan Putri.',
            'url' => route('kwarcab.bindamping.index'),
        ],
        [
            'num' => '03',
            'title' => 'Data Pinkoncab',
            'desc' => 'Lengkapi biodata & 3 dokumen Pimpinan Kontingen Putra dan Putri.',
            'url' => route('kwarcab.pinkoncab.index'),
        ],
        [
            'num' => '04',
            'title' => 'Regu Putra & Putri',
            'desc' => 'Isi asal sekolah, 2 dokumen sekolah, dan daftarkan 6 Inti (termasuk PINRU) + 2 Cadangan.',
            'url' => route('kwarcab.pendaftaran.regu', 'putra'),
        ],
        [
            'num' => '05',
            'title' => 'Unggah Berkas & Submit',
            'desc' => 'Unggah seluruh berkas tiap siswa lalu klik Submit Pendaftaran.',
            'url' => route('kwarcab.pendaftaran.regu', 'putri'),
        ],
    ];

    // 2. Label Peruntukan Template Resmi
    $kategoriTemplate = [
        'kontingen' => 'Data Kwarcab',
        'regu' => 'Sekolah / Regu',
        'bindamping' => 'Data Bindamping',
        'pinkoncab' => 'Data Pinkoncab',
        'peserta' => 'Per Siswa',
        'umum' => 'Panduan Umum',
    ];

    // Kategori yang benar-benar ada pada data template (untuk filter)
    $filterKategoriAktif = $templates
        ->pluck('category')
        ->filter()
        ->unique()
        ->values();

    // 3. Daftar Kelengkapan Berkas Wajib (5 Tahap)
    // Mengambil data terbaru dari sistem, dengan cadangan daftar tertulis langsung di bawah.
    $kelengkapanBerkas = [
        'kontingen' => [
            'step' => '01',
            'label' => 'Berkas Kwarcab',
            'owner' => 'Pengurus Kwarcab',
            'desc' => 'Dokumen resmi tingkat Kwartir Cabang sebagai bukti kesediaan dan mandat pengiriman kontingen ke LT-IV Aceh.',
            'menu_label' => 'Buka Data Kwarcab',
            'menu_url' => route('kwarcab.data.index'),
            'items' => array_values($docRequirements['kontingen'] ?? [
                'Form Kesediaan Kwarcab',
                'Surat Pengantar / Mandat Resmi Kwarcab',
            ]),
        ],
        'regu' => [
            'step' => '02',
            'label' => 'Berkas Sekolah / Regu',
            'owner' => 'Pangkalan / Gugusdepan',
            'desc' => 'Dokumen penetapan juara tingkat cabang dan surat tugas sekolah untuk Regu Putra maupun Regu Putri.',
            'menu_label' => 'Buka Regu Putra',
            'menu_url' => route('kwarcab.pendaftaran.regu', 'putra'),
            'items' => array_values($docRequirements['regu'] ?? [
                'SK / Piagam Juara 1 LT-III',
                'Surat Tugas Gugusdepan / Sekolah',
            ]),
        ],
        'bindamping' => [
            'step' => '03',
            'label' => 'Berkas Bindamping',
            'owner' => 'Pembina Pendamping Putra & Putri',
            'desc' => 'Persyaratan administrasi dan kualifikasi Pembina Pendamping masing-masing regu.',
            'menu_label' => 'Buka Data Bindamping',
            'menu_url' => route('kwarcab.bindamping.index'),
            'items' => array_values($docRequirements['bindamping'] ?? [
                'Surat Tugas Pembina Pendamping',
                'KTA Pramuka Bindamping',
                'Ijazah / Sertifikat KMD atau KML',
                'Kartu BPJS & Surat Sehat Bindamping',
            ]),
        ],
        'pinkoncab' => [
            'step' => '04',
            'label' => 'Berkas Pinkoncab',
            'owner' => 'Pimpinan Kontingen Putra & Putri',
            'desc' => 'Dokumen penugasan dan kesehatan Pimpinan Kontingen Cabang Putra dan Putri.',
            'menu_label' => 'Buka Data Pinkoncab',
            'menu_url' => route('kwarcab.pinkoncab.index'),
            'items' => array_values($docRequirements['pinkoncab'] ?? [
                'Surat Tugas Pimpinan Kontingen',
                'KTA Pramuka Pimpinan Kontingen',
                'Kartu BPJS & Surat Sehat Pinkoncab',
            ]),
        ],
        'peserta' => [
            'step' => '05',
            'label' => 'Berkas Per Siswa',
            'owner' => '8 Peserta per Regu (6 Inti + 2 Cadangan)',
            'desc' => 'Wajib dilengkapi untuk setiap anggota regu sebelum pendaftaran di-submit final.',
            'menu_label' => 'Buka Daftar Regu',
            'menu_url' => route('kwarcab.pendaftaran.regu', 'putra'),
            'items' => array_values($docRequirements['peserta'] ?? [
                'Pas Foto Berseragam Pramuka',
                'Akta Kelahiran / Kartu Keluarga',
                'Kartu Pelajar / Bukti NISN',
                'KTA Pramuka / Surat Aktif Gudep',
                'Fotokopi SKU / TKU Penggalang',
                'Kartu BPJS Kesehatan / JKN Aktif',
                'Surat Keterangan Sehat Dokter',
                'Surat Izin Orang Tua / Wali',
            ]),
        ],
    ];

    $totalJenisBerkas = collect($kelengkapanBerkas)->sum(fn (array $group) => count($group['items']));
@endphp

<div x-data="{ templateFilter: 'semua', activeDocTab: 'kontingen' }" class="space-y-6 font-[Figtree]">

    {{-- 1. HERO RINGKAS --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_18px_45px_-26px_rgba(36,19,10,0.4)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="px-5 py-5 sm:px-7 sm:py-6">
            <h2 class="font-display text-2xl font-bold leading-tight tracking-tight text-white sm:text-[1.9rem]">
                Alur &amp; Template Pendaftaran
            </h2>
            <p class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-medium text-amber-100/85">
                <span>1 Regu = 8 Peserta (6 Inti termasuk PINRU + 2 Cadangan)</span>
                <span class="hidden text-amber-200/40 sm:inline">·</span>
                <span>Usia Penggalang {{ $minAge }}–{{ $maxAge }} Tahun</span>
            </p>
        </div>
    </section>

    {{-- 2. URUTAN PENDAFTARAN KONTINGEN (5 LANGKAH BERURUTAN) --}}
    <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4 sm:px-6">
            <h3 class="font-display text-base font-bold text-[#3B2114]">Urutan Pendaftaran Kontingen</h3>
        </div>
        <div class="grid grid-cols-1 gap-3 p-4 text-xs sm:grid-cols-2 sm:p-6 lg:grid-cols-5">
            @foreach ($alurPendaftaran as $step)
                <a
                    href="{{ $step['url'] }}"
                    class="group flex flex-col rounded-2xl border border-[#E7DDD3] bg-[#FCFBF9] p-4 transition hover:border-[#D97706] hover:bg-white"
                >
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-[#4A2C1D] font-display text-xs font-bold tabular-nums text-[#FCD34D] transition group-hover:bg-[#B51F20] group-hover:text-white">
                        {{ $step['num'] }}
                    </span>
                    <p class="mt-3 text-sm font-semibold text-[#2E1A0F] group-hover:text-[#B51F20]">{{ $step['title'] }}</p>
                    <p class="mt-1 font-normal leading-relaxed text-slate-600">{{ $step['desc'] }}</p>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 3. DAFTAR TEMPLATE RESMI KWARDA --}}
    <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="flex flex-col gap-3 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h3 class="font-display text-base font-bold text-[#3B2114]">
                    Daftar Template Resmi Kwarda ({{ $templates->count() }})
                </h3>
                <p class="mt-0.5 text-xs font-normal text-slate-600">
                    Unduh format resmi, isi dan tanda tangani, lalu unggah kembali sesuai menu masing-masing.
                </p>
            </div>

            @if ($templates->isNotEmpty() && $filterKategoriAktif->count() > 1)
                <div class="flex flex-wrap items-center gap-1.5">
                    <button
                        type="button"
                        @click="templateFilter = 'semua'"
                        class="cursor-pointer rounded-xl px-3 py-1.5 text-xs font-semibold transition"
                        :class="templateFilter === 'semua' ? 'bg-[#4A2C1D] text-white' : 'border border-[#DFD2C5] bg-white text-[#4A2C1D] hover:bg-[#FAF6F0]'"
                    >
                        Semua
                    </button>
                    @foreach ($filterKategoriAktif as $catKey)
                        <button
                            type="button"
                            @click="templateFilter = '{{ $catKey }}'"
                            class="cursor-pointer rounded-xl px-3 py-1.5 text-xs font-semibold transition"
                            :class="templateFilter === '{{ $catKey }}' ? 'bg-[#4A2C1D] text-white' : 'border border-[#DFD2C5] bg-white text-[#4A2C1D] hover:bg-[#FAF6F0]'"
                        >
                            {{ $kategoriTemplate[$catKey] ?? 'Panduan Umum' }}
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        @if ($templates->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="font-display text-sm font-bold text-[#2E1A0F]">Template Belum Dipublikasikan</p>
                <p class="mx-auto mt-1 max-w-md text-xs font-normal text-slate-500">
                    Formulir dan panduan resmi pendaftaran sedang disiapkan oleh Kwarda Aceh. Silakan cek kembali secara berkala.
                </p>
            </div>
        @else
            {{-- Tampilan Mobile (Kartu) --}}
            <div class="divide-y divide-[#EFE6DC] md:hidden">
                @foreach ($templates as $tpl)
                    @php
                        $catKey = $tpl->category ?: 'umum';
                        $catLabel = $kategoriTemplate[$catKey] ?? 'Panduan Umum';
                        $extLabel = strtoupper(pathinfo($tpl->file_path ?? '', PATHINFO_EXTENSION) ?: 'PDF');
                    @endphp
                    <div
                        x-show="templateFilter === 'semua' || templateFilter === '{{ $catKey }}'"
                        class="space-y-3 bg-white p-4"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-[#2E1A0F]">{{ $tpl->title }}</p>
                                <p class="mt-0.5 text-[11px] font-medium text-slate-500">{{ $catLabel }} · {{ $extLabel }}</p>
                            </div>
                        </div>
                        @if ($tpl->description)
                            <p class="text-xs font-normal leading-relaxed text-slate-600">{{ $tpl->description }}</p>
                        @endif
                        <a
                            href="{{ route('template.unduh', $tpl) }}"
                            class="inline-flex h-10 w-full items-center justify-center gap-1.5 rounded-xl bg-[#4A2C1D] text-xs font-semibold text-white transition hover:bg-[#3B2114]"
                        >
                            <i data-lucide="download" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                            <span>Unduh Berkas</span>
                        </a>
                    </div>
                @endforeach
            </div>

            {{-- Tampilan Desktop (Tabel) --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-[#EFE6DC] bg-white text-[11px] font-semibold uppercase tracking-wider text-[#7A523B]">
                        <tr>
                            <th class="px-6 py-3">Nama Dokumen / Template</th>
                            <th class="px-4 py-3">Peruntukan</th>
                            <th class="px-4 py-3">Keterangan</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3ECE4]">
                        @foreach ($templates as $tpl)
                            @php
                                $catKey = $tpl->category ?: 'umum';
                                $catLabel = $kategoriTemplate[$catKey] ?? 'Panduan Umum';
                                $extLabel = strtoupper(pathinfo($tpl->file_path ?? '', PATHINFO_EXTENSION) ?: 'PDF');
                            @endphp
                            <tr
                                x-show="templateFilter === 'semua' || templateFilter === '{{ $catKey }}'"
                                class="bg-white transition hover:bg-[#FAF8F5]"
                            >
                                <td class="px-6 py-3.5">
                                    <p class="font-semibold text-[#2E1A0F]">{{ $tpl->title }}</p>
                                    <p class="mt-0.5 text-[11px] font-medium text-slate-400">Format {{ $extLabel }}</p>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 font-medium text-[#4A2C1D]">
                                    {{ $catLabel }}
                                </td>
                                <td class="px-4 py-3.5 font-normal text-slate-600">
                                    {{ $tpl->description ?: '—' }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-right">
                                    <a
                                        href="{{ route('template.unduh', $tpl) }}"
                                        class="inline-flex h-9 items-center gap-1.5 rounded-xl bg-[#4A2C1D] px-4 text-xs font-semibold text-white transition hover:bg-[#3B2114]"
                                    >
                                        <i data-lucide="download" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                                        <span>Unduh Berkas</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    {{-- 4. KELENGKAPAN BERKAS WAJIB (MASTER-DETAIL 2 PANEL) --}}
    <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
        <div class="flex flex-col justify-between gap-2 border-b border-[#EFE6DC] bg-[#FAF8F5] px-5 py-4 sm:flex-row sm:items-center sm:px-6">
            <h3 class="font-display text-base font-bold text-[#3B2114]">Kelengkapan Berkas Wajib</h3>
            <p class="text-xs font-medium text-slate-600">
                Total <strong class="font-semibold tabular-nums text-[#2E1A0F]">{{ $totalJenisBerkas }}</strong> jenis berkas pada {{ count($kelengkapanBerkas) }} tahap · PDF/JPG/PNG maks. 2 MB
            </p>
        </div>

        <div class="grid grid-cols-1 divide-y divide-[#EFE6DC] lg:grid-cols-12 lg:divide-x lg:divide-y-0">
            {{-- Panel Kiri: Pilih Tahap Berkas --}}
            <aside class="divide-y divide-[#F3ECE4] lg:col-span-5">
                @foreach ($kelengkapanBerkas as $docKey => $group)
                    <button
                        type="button"
                        @click="activeDocTab = '{{ $docKey }}'"
                        class="flex w-full cursor-pointer items-center gap-3.5 border-l-4 px-5 py-4 text-left transition"
                        :class="activeDocTab === '{{ $docKey }}'
                            ? 'border-l-[#B51F20] bg-[#FEF5F2]'
                            : 'border-l-transparent bg-white hover:bg-[#FAF8F5]'"
                    >
                        <span
                            class="inline-flex h-9 w-10 shrink-0 items-center justify-center rounded-xl font-display text-xs font-bold tabular-nums transition"
                            :class="activeDocTab === '{{ $docKey }}'
                                ? 'bg-[#B51F20] text-white'
                                : 'bg-[#FAF3EA] text-[#4A2C1D] ring-1 ring-[#E7DDD3]'"
                        >
                            {{ $group['step'] }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-[#2E1A0F]">{{ $group['label'] }}</p>
                            <p class="mt-0.5 truncate text-xs font-normal text-slate-500">{{ $group['owner'] }}</p>
                        </div>
                        <span class="shrink-0 text-xs font-medium tabular-nums text-slate-600">
                            {{ count($group['items']) }} Berkas
                        </span>
                    </button>
                @endforeach
            </aside>

            {{-- Panel Kanan: Detail Daftar Berkas Tahap Aktif --}}
            <div class="p-5 sm:p-6 lg:col-span-7">
                @foreach ($kelengkapanBerkas as $docKey => $group)
                    <div x-show="activeDocTab === '{{ $docKey }}'" @if ($docKey !== 'kontingen') x-cloak @endif class="space-y-5">
                        <div class="flex flex-col justify-between gap-3 border-b border-[#EFE6DC] pb-4 sm:flex-row sm:items-center">
                            <div>
                                <h4 class="font-display text-lg font-bold text-[#2E1A0F]">{{ $group['label'] }}</h4>
                                <p class="mt-0.5 text-xs font-medium text-slate-500">{{ $group['owner'] }} · {{ count($group['items']) }} Dokumen Wajib</p>
                            </div>
                            <a
                                href="{{ $group['menu_url'] }}"
                                class="inline-flex h-9 w-fit shrink-0 items-center gap-1.5 rounded-xl bg-[#4A2C1D] px-4 text-xs font-semibold text-white transition hover:bg-[#3B2114]"
                            >
                                <span>{{ $group['menu_label'] }}</span>
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                            </a>
                        </div>

                        <p class="text-xs font-normal leading-relaxed text-slate-600">{{ $group['desc'] }}</p>

                        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                            @foreach ($group['items'] as $itemLabel)
                                <div class="flex items-center gap-2.5 rounded-xl border border-[#EFE6DC] bg-[#FCFBF9] px-4 py-3 text-xs font-medium text-[#2E1A0F]">
                                    <i data-lucide="check-circle-2" class="h-4 w-4 shrink-0 text-[#15803D]"></i>
                                    <span>{{ $itemLabel }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

</div>
@endsection
