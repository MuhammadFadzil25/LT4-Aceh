@extends('layouts.dashboard')

@section('title', 'Alur & Template Pendaftaran · ' . $kwarcabTitle)
@section('page-heading', 'Alur & Template')

@section('content')
<div class="space-y-5 font-[Figtree]">

    {{-- HERO GAYA DEWAN JURI (TANPA LABEL DI ATAS JUDUL) --}}
    <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_20px_48px_-26px_rgba(36,19,10,0.45)] sm:rounded-[24px]">
        <div class="h-1 w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

        <div class="px-4 py-5 sm:px-7 sm:py-6">
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                <div class="min-w-0">
                    <h2 class="font-[Nunito] text-xl font-black leading-tight tracking-tight text-white sm:text-[1.95rem]">
                        Alur &amp; Template Pendaftaran
                    </h2>
                    <p class="mt-1.5 text-sm font-medium text-amber-100/90">
                        Periode: {{ $window['period_label'] }} · Syarat usia {{ $minAge }}–{{ $maxAge }} tahun · Kuota 6 Inti + 2 Cadangan (8 siswa per regu).
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center">
                    <a href="{{ route('kwarcab.data.index') }}" class="inline-flex h-10 items-center justify-center rounded-xl bg-[#F59E0B] px-4 text-xs font-bold text-[#24130A] shadow-sm transition hover:bg-[#FCD34D]">
                        Data Kwarcab
                    </a>
                    <a href="{{ route('kwarcab.pendaftaran.regu', 'putra') }}" class="inline-flex h-10 items-center justify-center rounded-xl border border-white/25 bg-[#2B170D]/80 px-4 text-xs font-bold text-amber-50 transition hover:bg-white/15">
                        Regu Putra
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ALUR PENDAFTARAN 5 LANGKAH BERURUTAN --}}
    <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-white shadow-xs sm:rounded-[24px]">
        <div class="h-1 w-full bg-[#4A2C1D]"></div>
        <div class="border-b border-[#E7DDD1] bg-[#FAF6F0] px-4 py-3.5 sm:px-6">
            <h3 class="text-base font-extrabold text-[#4A2C1D]">Urutan Pendaftaran Kontingen</h3>
        </div>
        <div class="grid grid-cols-1 gap-3 p-4 text-xs sm:grid-cols-2 sm:p-6 lg:grid-cols-5">
            @foreach ([
                ['01', 'Data Kwarcab', 'Isi identitas & kontak Kwarcab, lalu unggah 2 dokumen resmi Kwarcab.', route('kwarcab.data.index')],
                ['02', 'Data Bindamping', 'Lengkapi biodata & 4 dokumen Pembina Pendamping Putra dan Putri.', route('kwarcab.bindamping.index')],
                ['03', 'Data Pinkoncab', 'Lengkapi biodata & 3 dokumen Pimpinan Kontingen Putra dan Putri.', route('kwarcab.pinkoncab.index')],
                ['04', 'Regu Putra & Putri', 'Isi asal sekolah, 2 dokumen sekolah, dan daftarkan 6 Inti + 2 Cadangan.', route('kwarcab.pendaftaran.regu', 'putra')],
                ['05', 'Upload & Submit', 'Unggah seluruh berkas tiap siswa lalu klik Submit Pendaftaran.', route('kwarcab.pendaftaran.regu', 'putri')],
            ] as [$num, $title, $desc, $link])
                <a href="{{ $link }}" class="flex flex-col rounded-2xl border border-[#E7DDD1] bg-[#FAF8F5] p-4 transition hover:border-[#D97706]">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-[#4A2C1D] text-xs font-extrabold tabular-nums text-[#FCD34D]">{{ $num }}</span>
                    <p class="mt-2.5 text-sm font-extrabold text-slate-900">{{ $title }}</p>
                    <p class="mt-1 leading-relaxed text-slate-600">{{ $desc }}</p>
                </a>
            @endforeach
        </div>
    </section>

    {{-- DAFTAR TEMPLATE RESMI KWARDA --}}
    <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-white shadow-xs sm:rounded-[24px]">
        <div class="h-1 w-full bg-[#D97706]"></div>
        <div class="border-b border-[#E7DDD1] bg-[#FAF6F0] px-4 py-3.5 sm:px-6">
            <h3 class="text-base font-extrabold text-[#4A2C1D]">Daftar Template Resmi Kwarda ({{ $templates->count() }})</h3>
            <p class="mt-0.5 text-xs font-medium text-slate-600">Unduh format resmi, isi dan tanda tangani, lalu unggah kembali sesuai menu masing-masing.</p>
        </div>

        {{-- Mobile Cards --}}
        <div class="divide-y divide-slate-200/80 md:hidden">
            @forelse ($templates as $tpl)
                @php
                    $catLabel = match ($tpl->category) {
                        'kontingen' => 'Data Kwarcab',
                        'regu' => 'Sekolah / Regu',
                        'bindamping' => 'Data Bindamping',
                        'pinkoncab' => 'Data Pinkoncab',
                        'peserta' => 'Per Siswa',
                        default => 'Panduan Umum',
                    };
                @endphp
                <div class="space-y-2.5 bg-white p-4">
                    <div class="flex items-start justify-between gap-2">
                        <p class="text-sm font-bold text-slate-900">{{ $tpl->title }}</p>
                        <span class="shrink-0 rounded-full bg-[#FAF6F0] px-2.5 py-0.5 text-[10px] font-bold text-[#92400E] ring-1 ring-[#E7DDD1]">{{ $catLabel }}</span>
                    </div>
                    <p class="text-xs text-slate-600">{{ $tpl->description ?: '-' }}</p>
                    <a href="{{ route('template.unduh', $tpl) }}" class="inline-flex h-10 w-full items-center justify-center gap-1.5 rounded-xl bg-[#4A2C1D] text-xs font-bold text-white hover:bg-[#3B2114]">
                        <i data-lucide="download" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                        <span>Unduh PDF</span>
                    </a>
                </div>
            @empty
                <div class="px-5 py-8 text-center text-xs text-slate-500">Belum ada template tersedia.</div>
            @endforelse
        </div>

        {{-- Desktop Table --}}
        <div class="hidden overflow-x-auto md:block">
            <table class="w-full text-left text-xs">
                <thead class="border-b border-black/[0.06] bg-white text-xs font-bold uppercase tracking-wider text-[#4A2C1D]">
                    <tr>
                        <th class="px-6 py-3">Nama Dokumen / Template</th>
                        <th class="px-4 py-3">Peruntukan</th>
                        <th class="px-4 py-3">Keterangan</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/80">
                    @forelse ($templates as $tpl)
                        @php
                            $catLabel = match ($tpl->category) {
                                'kontingen' => 'Data Kwarcab',
                                'regu' => 'Sekolah / Regu',
                                'bindamping' => 'Data Bindamping',
                                'pinkoncab' => 'Data Pinkoncab',
                                'peserta' => 'Per Siswa',
                                default => 'Panduan Umum',
                            };
                        @endphp
                        <tr class="bg-white hover:bg-[#FAF8F5]/70">
                            <td class="px-6 py-3.5 font-bold text-slate-900">{{ $tpl->title }}</td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex rounded-full bg-[#FAF6F0] px-2.5 py-0.5 text-[11px] font-bold text-[#92400E] ring-1 ring-[#E7DDD1]">{{ $catLabel }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $tpl->description ?: '-' }}</td>
                            <td class="px-6 py-3.5 text-right">
                                <a href="{{ route('template.unduh', $tpl) }}" class="inline-flex h-9 items-center gap-1.5 rounded-xl bg-[#4A2C1D] px-4 text-xs font-bold text-white hover:bg-[#3B2114]">
                                    <i data-lucide="download" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                                    <span>Unduh PDF</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-xs text-slate-500">Belum ada template tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- CHECKLIST DOKUMEN WAJIB DINAMIS DARI SISTEM --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ([
            ['title' => 'Data Kwarcab', 'docs' => $docRequirements['kontingen'] ?? []],
            ['title' => 'Sekolah & Regu', 'docs' => $docRequirements['regu'] ?? []],
            ['title' => 'Pembina Pendamping', 'docs' => $docRequirements['bindamping'] ?? []],
            ['title' => 'Pimpinan Kontingen (Pinkoncab)', 'docs' => $docRequirements['pinkoncab'] ?? []],
            ['title' => 'Wajib Per Siswa', 'docs' => $docRequirements['peserta'] ?? []],
        ] as $group)
            <div class="rounded-[22px] border border-black/[0.08] bg-white p-5 text-xs shadow-xs {{ $group['title'] === 'Wajib Per Siswa' ? 'sm:col-span-2 lg:col-span-2' : '' }}">
                <h4 class="text-sm font-extrabold text-[#4A2C1D]">{{ $group['title'] }} ({{ count($group['docs']) }})</h4>
                <ol class="mt-2.5 grid grid-cols-1 gap-1.5 font-medium text-slate-700 {{ count($group['docs']) > 4 ? 'sm:grid-cols-2' : '' }}">
                    @foreach (array_values($group['docs']) as $idx => $docLabel)
                        <li>{{ $idx + 1 }}. {{ $docLabel }}</li>
                    @endforeach
                </ol>
            </div>
        @endforeach
    </section>
</div>
@endsection
