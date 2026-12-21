@extends('layouts.dashboard')

@section('title', 'Lomba & Capaian · ' . $kwarcabTitle)
@section('page-heading', 'Lomba & Capaian')

@section('content')
@php
    $mappedComps = $competitions->map(fn ($c) => [
        'id' => $c->id,
        'code' => $c->code,
        'name' => $c->name,
        'day_number' => $c->day_number,
        'date_label' => $c->start_at?->timezone('Asia/Jakarta')->translatedFormat('j F Y') ?? ('Hari ' . $c->day_number),
        'time_label' => ($c->start_at?->format('H:i') ?? '08:00') . '–' . ($c->end_at?->format('H:i') ?? '10:00') . ' WIB',
        'location_post' => $c->location_post,
        'pic_name' => $c->pic_name,
        'instructions' => $c->instructions,
        'required_docs' => $c->required_docs ?? [],
        'criteria' => $c->rubricCriteria->map(fn ($r) => [
            'id' => $r->id,
            'name' => $r->name,
            'min_score' => $r->min_score,
            'max_score' => $r->max_score,
            'weight_percent' => (int) round($r->weight * 100),
        ])->values()->all(),
    ])->values()->all();
@endphp
<div x-data="kwarcabLombaPage()" class="space-y-5 font-[Figtree]">

    {{-- HERO GAYA DEWAN JURI (TANPA LABEL DI ATAS JUDUL) + SWITCHER PUTRA / PUTRI --}}
    <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_20px_48px_-26px_rgba(36,19,10,0.45)] sm:rounded-[24px]">
        <div class="h-1 w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>

        <div class="px-4 py-5 sm:px-7 sm:py-6">
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                <div class="min-w-0">
                    <h2 class="font-[Nunito] text-xl font-black leading-tight tracking-tight text-white sm:text-[1.95rem]">
                        Daftar Lomba Diikuti &amp; Capaian
                    </h2>
                    <p class="mt-1.5 text-sm font-medium text-amber-100/90">
                        {{ $kwarcabTitle }} · {{ $competitions->count() }} mata lomba resmi LT-IV Aceh diikuti otomatis oleh Regu Putra &amp; Putri.
                    </p>
                </div>

                <a href="{{ route('kwarcab.dashboard') }}" class="inline-flex h-10 w-full shrink-0 items-center justify-center rounded-xl border border-white/25 bg-[#2B170D]/80 px-4 text-xs font-bold text-amber-50 transition hover:bg-white/15 sm:w-auto">
                    Dashboard
                </a>
            </div>

            <div class="mt-4 border-t border-white/15 pt-4">
                <p class="mb-2 text-xs font-bold text-[#FCD34D]">Pilih Capaian Regu:</p>
                <div class="grid grid-cols-2 gap-2.5 sm:gap-3">
                    <button
                        type="button"
                        @click="resultTab = 'putra'"
                        class="flex cursor-pointer flex-col items-start justify-between gap-2 rounded-2xl border-2 px-3.5 py-3 text-left transition sm:flex-row sm:items-center sm:px-5 sm:py-3.5"
                        :class="resultTab === 'putra'
                            ? 'border-[#FDE68A] bg-[#F59E0B] text-[#24130A] shadow-md'
                            : 'border-white/25 bg-[#2B170D]/90 text-amber-50 hover:border-[#FCD34D]/60 hover:bg-[#3F2315]'"
                    >
                        <div class="min-w-0">
                            <p class="text-sm font-extrabold sm:text-base" :class="resultTab === 'putra' ? 'text-[#24130A]' : 'text-white'">Regu Putra</p>
                            <p class="mt-0.5 text-[11px] font-semibold sm:text-xs" :class="resultTab === 'putra' ? 'text-[#24130A]/80' : 'text-amber-200/85'">{{ count($putraResults['results']) }} hasil terbuka</p>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider sm:px-3 sm:py-1" :class="resultTab === 'putra' ? 'bg-[#24130A] text-[#FCD34D]' : 'bg-white/15 text-[#FCD34D]'" x-text="resultTab === 'putra' ? 'AKTIF' : 'PILIH'"></span>
                    </button>

                    <button
                        type="button"
                        @click="resultTab = 'putri'"
                        class="flex cursor-pointer flex-col items-start justify-between gap-2 rounded-2xl border-2 px-3.5 py-3 text-left transition sm:flex-row sm:items-center sm:px-5 sm:py-3.5"
                        :class="resultTab === 'putri'
                            ? 'border-[#F59E0B] bg-white text-[#4A2C1D] shadow-md'
                            : 'border-white/25 bg-[#2B170D]/90 text-amber-50 hover:border-[#FCD34D]/60 hover:bg-[#3F2315]'"
                    >
                        <div class="min-w-0">
                            <p class="text-sm font-extrabold sm:text-base" :class="resultTab === 'putri' ? 'text-[#4A2C1D]' : 'text-white'">Regu Putri</p>
                            <p class="mt-0.5 text-[11px] font-semibold sm:text-xs" :class="resultTab === 'putri' ? 'text-slate-600' : 'text-amber-200/85'">{{ count($putriResults['results']) }} hasil terbuka</p>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider sm:px-3 sm:py-1" :class="resultTab === 'putri' ? 'bg-[#B51F20] text-white' : 'bg-white/15 text-[#FCD34D]'" x-text="resultTab === 'putri' ? 'AKTIF' : 'PILIH'"></span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- CAPAIAN REGU PUTRA & PUTRI + RIWAYAT PROTES --}}
    <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-white shadow-xs sm:rounded-[24px]">
        <div class="h-1 w-full transition-colors duration-200" :class="resultTab === 'putra' ? 'bg-[#D97706]' : 'bg-[#B51F20]'"></div>
        <div class="flex flex-col justify-between gap-3 border-b px-4 py-3.5 sm:flex-row sm:items-center sm:px-6" :class="resultTab === 'putra' ? 'border-[#E7DDD1] bg-[#FAF6F0]' : 'border-[#F3D8D8] bg-[#FDF5F5]'">
            <h3 class="text-base font-extrabold" :class="resultTab === 'putra' ? 'text-[#4A2C1D]' : 'text-[#7F1D1D]'" x-text="resultTab === 'putra' ? 'Capaian Regu Putra' : 'Capaian Regu Putri'"></h3>

            <div class="flex flex-wrap gap-2">
                @if ($putraTeam)
                    <button type="button" x-show="resultTab === 'putra'" @click="openProtestModal({{ $putraTeam->id }}, 'Putra')" class="inline-flex h-9 w-full cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-red-300 bg-red-50 px-4 text-xs font-bold text-[#B51F20] hover:bg-red-100 sm:w-auto">
                        <i data-lucide="alert-circle" class="h-3.5 w-3.5"></i>
                        <span>Ajukan Protes Nilai Putra</span>
                    </button>
                @endif
                @if ($putriTeam)
                    <button type="button" x-show="resultTab === 'putri'" x-cloak @click="openProtestModal({{ $putriTeam->id }}, 'Putri')" class="inline-flex h-9 w-full cursor-pointer items-center justify-center gap-1.5 rounded-xl border border-red-300 bg-red-50 px-4 text-xs font-bold text-[#B51F20] hover:bg-red-100 sm:w-auto">
                        <i data-lucide="alert-circle" class="h-3.5 w-3.5"></i>
                        <span>Ajukan Protes Nilai Putri</span>
                    </button>
                @endif
            </div>
        </div>

        @foreach (['putra' => $putraResults, 'putri' => $putriResults] as $gKey => $resBlock)
            <div x-show="resultTab === '{{ $gKey }}'" @if ($gKey === 'putri') x-cloak @endif class="grid grid-cols-1 gap-5 p-4 sm:p-6 lg:grid-cols-2">
                <div>
                    <div class="mb-3 flex items-center justify-between">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-[#4A2C1D]">Hasil Lomba Selesai ({{ count($resBlock['results']) }})</p>
                        <span class="text-[11px] font-bold text-[#15803D]">Hadir Pos: {{ $resBlock['checkins_count'] }}</span>
                    </div>
                    <div class="space-y-2">
                        @forelse ($resBlock['results'] as $res)
                            <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 bg-[#FAF8F5] px-4 py-3 text-xs">
                                <span class="min-w-0 truncate font-bold text-slate-900">{{ $res['code'] }} · {{ $res['name'] }}</span>
                                <span class="shrink-0 font-extrabold tabular-nums text-[#4A2C1D]">
                                    {{ $res['is_disqualified'] ? 'DQ' : ($res['rank'] ? 'Juara #' . $res['rank'] . ' (' . number_format($res['score'], 2) . ')' : number_format($res['score'], 2)) }}
                                </span>
                            </div>
                        @empty
                            <p class="rounded-xl border border-dashed border-slate-300 p-6 text-center text-xs font-medium text-slate-500">Belum ada hasil akhir mata lomba yang terbuka.</p>
                        @endforelse
                    </div>
                </div>

                <div>
                    <p class="mb-3 text-xs font-extrabold uppercase tracking-wider text-[#4A2C1D]">Riwayat Protes Nilai ({{ $resBlock['protests']->count() }})</p>
                    <div class="space-y-2">
                        @forelse ($resBlock['protests'] as $pr)
                            <div class="rounded-xl border border-slate-200 bg-[#FAF8F5] px-4 py-3 text-xs">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-extrabold text-[#4A2C1D]">{{ $pr->competition?->code }} · {{ $pr->competition?->name }}</span>
                                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $pr->status === 'diterima' ? 'bg-emerald-50 text-[#15803D]' : ($pr->status === 'ditolak' ? 'bg-red-50 text-[#B51F20]' : 'bg-amber-50 text-[#92400E]') }}">{{ strtoupper($pr->status) }}</span>
                                </div>
                                <p class="mt-1 text-slate-700">{{ $pr->reason }}</p>
                                @if ($pr->resolution_note)
                                    <p class="mt-1 text-[11px] font-semibold text-[#15803D]">Putusan: {{ $pr->resolution_note }}</p>
                                @endif
                            </div>
                        @empty
                            <p class="rounded-xl border border-dashed border-slate-300 p-6 text-center text-xs font-medium text-slate-500">Tidak ada protes nilai diajukan.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @endforeach
    </section>

    {{-- DAFTAR MATA LOMBA & RUBRIK PENILAIAN --}}
    <section class="overflow-hidden rounded-[22px] border border-black/[0.08] bg-white shadow-xs sm:rounded-[24px]">
        <div class="h-1 w-full bg-[#4A2C1D]"></div>
        <div class="flex flex-col justify-between gap-3 border-b border-[#E7DDD1] bg-[#FAF6F0] px-4 py-4 sm:flex-row sm:items-center sm:px-6">
            <div class="inline-flex flex-wrap gap-1 rounded-xl border border-slate-200 bg-white p-1">
                <template x-for="d in [0,1,2,3,4]" :key="'kld-'+d">
                    <button type="button" @click="dayFilter = d" class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-bold transition" :class="dayFilter === d ? 'bg-[#4A2C1D] text-white' : 'text-slate-700 hover:bg-[#FAF8F5]'" x-text="d === 0 ? 'Semua' : 'Hari ' + d"></button>
                </template>
            </div>
            <div class="relative w-full sm:w-64">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-500"></i>
                <input type="text" x-model="search" placeholder="Cari lomba atau lokasi pos..." class="h-10 w-full rounded-xl border border-slate-300 bg-white pl-8.5 pr-3 text-sm font-medium text-slate-800 placeholder:text-slate-400 focus:border-[#4A2C1D] focus:outline-none sm:h-9 sm:text-xs">
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3.5 p-4 sm:gap-4 sm:p-6 md:grid-cols-2">
            <template x-for="c in filteredCompetitions" :key="'klc-'+c.id">
                <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-[#FAF8F5] p-4 sm:p-5">
                    <div>
                        <p class="text-[11px] font-bold text-[#92400E]" x-text="'Hari ' + c.day_number + ' · ' + c.date_label"></p>
                        <h3 class="mt-1 text-base font-extrabold text-slate-900" x-text="c.code + ' — ' + c.name"></h3>
                        <div class="mt-2.5 space-y-1 text-xs font-medium text-slate-700">
                            <p>Waktu: <strong class="text-slate-900" x-text="c.time_label"></strong></p>
                            <p>Lokasi: <strong class="text-slate-900" x-text="c.location_post"></strong></p>
                            <p>PIC: <strong class="text-[#4A2C1D]" x-text="c.pic_name || 'Panitia Lapangan'"></strong></p>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-between gap-2 border-t border-slate-200 pt-3">
                        <span class="text-[11px] font-bold text-slate-600" x-text="c.criteria.length + ' indikator penilaian'"></span>
                        <button type="button" @click="openRubricModal(c)" class="inline-flex h-9 cursor-pointer items-center rounded-xl bg-[#4A2C1D] px-4 text-xs font-bold text-white transition hover:bg-[#3B2114]">
                            Lihat Rubrik
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </section>

    {{-- MODAL RUBRIK LOMBA --}}
    <div x-show="rubricModalOpen" x-cloak class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/60 p-0 backdrop-blur-xs sm:items-center sm:p-4" @keydown.escape.window="rubricModalOpen = false">
        <template x-if="activeComp">
            <div @click.outside="rubricModalOpen = false" class="flex max-h-[90dvh] w-full max-w-lg flex-col overflow-hidden rounded-t-[24px] bg-white shadow-2xl sm:rounded-[26px]">
                <div class="flex shrink-0 items-center justify-between bg-gradient-to-r from-[#3B2114] to-[#4A2C1D] px-5 py-4 text-white">
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold text-[#FCD34D]" x-text="activeComp.code + ' · Hari ' + activeComp.day_number"></p>
                        <h3 class="truncate text-base font-extrabold text-white" x-text="activeComp.name"></h3>
                    </div>
                    <button type="button" @click="rubricModalOpen = false" class="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-xl bg-white/15 text-white hover:bg-white/25"><i data-lucide="x" class="h-5 w-5"></i></button>
                </div>
                <div class="flex-1 space-y-4 overflow-y-auto p-5 text-xs">
                    <div class="rounded-2xl border border-[#E7DDD1] bg-[#FAF6F0] p-4">
                        <p class="font-bold text-[#4A2C1D]">Instruksi &amp; Kelengkapan Regu</p>
                        <p class="mt-1 leading-relaxed text-slate-700" x-text="activeComp.instructions || '-'"></p>
                    </div>
                    <div>
                        <p class="mb-2 font-bold text-[#4A2C1D]">Indikator Rubrik Penilaian</p>
                        <div class="divide-y divide-slate-200 overflow-hidden rounded-2xl border border-slate-200">
                            <template x-for="cr in activeComp.criteria" :key="'krc-'+cr.id">
                                <div class="flex items-center justify-between gap-2 bg-white px-4 py-3">
                                    <span class="font-semibold text-slate-900" x-text="cr.name"></span>
                                    <span class="shrink-0 font-bold tabular-nums text-[#92400E]" x-text="cr.min_score + '–' + cr.max_score + ' (' + cr.weight_percent + '%)'"></span>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
                <div class="flex shrink-0 justify-end border-t border-slate-200 bg-[#FAF8F5] px-5 py-3.5">
                    <button type="button" @click="rubricModalOpen = false" class="h-10 w-full cursor-pointer rounded-xl bg-[#4A2C1D] px-5 text-xs font-bold text-white sm:w-auto">Tutup</button>
                </div>
            </div>
        </template>
    </div>

    {{-- MODAL AJUKAN PROTES NILAI --}}
    <div x-show="protestModalOpen" x-cloak class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/60 p-0 backdrop-blur-xs sm:items-center sm:p-4" @keydown.escape.window="protestModalOpen = false">
        <div @click.outside="protestModalOpen = false" class="w-full max-w-md overflow-hidden rounded-t-[24px] bg-white shadow-2xl sm:rounded-[26px]">
            <div class="flex items-center justify-between bg-gradient-to-r from-[#7F1D1D] to-[#B51F20] px-5 py-4 text-white">
                <h3 class="text-base font-extrabold text-white" x-text="'Ajukan Protes Nilai · Regu ' + protestGender"></h3>
                <button type="button" @click="protestModalOpen = false" class="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-xl bg-white/15 text-white hover:bg-white/25"><i data-lucide="x" class="h-5 w-5"></i></button>
            </div>
            <form method="POST" :action="'/kwarcab/regu/' + protestTeamId + '/protes'" enctype="multipart/form-data" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Kirim Protes Resmi?', text: 'Protes nilai akan ditinjau oleh Dewan Hakim Kwarda.' })" class="space-y-4 p-5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-800">Mata Lomba</label>
                    <select name="competition_id" required class="mt-1.5 h-11 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] px-3 text-sm font-semibold text-slate-900">
                        @foreach ($competitions as $comp)
                            <option value="{{ $comp->id }}">{{ $comp->code }} · {{ $comp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-800">Alasan Keberatan (Minimal 10 karakter)</label>
                    <textarea name="reason" rows="3" required minlength="10" placeholder="Jelaskan kronologi keberatan nilai..." class="mt-1.5 w-full rounded-xl border border-slate-300 bg-[#FAF8F5] p-3 text-base font-medium text-slate-900 sm:text-sm"></textarea>
                </div>
                <div>
                    <label class="block font-bold text-slate-800">Bukti Pendukung (Opsional, PDF/Foto)</label>
                    <input type="file" name="evidence" accept=".pdf,.jpg,.jpeg,.png" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-[#FAF8F5] p-2 text-xs">
                </div>
                <div class="flex flex-col-reverse gap-2 pt-2 sm:flex-row sm:justify-end">
                    <button type="button" @click="protestModalOpen = false" class="h-10 w-full cursor-pointer rounded-xl border border-slate-300 bg-white px-4 font-bold text-slate-800 sm:w-auto">Batal</button>
                    <button type="submit" class="h-10 w-full cursor-pointer rounded-xl bg-[#B51F20] px-5 font-bold text-white hover:bg-[#8F1718] sm:w-auto">Kirim Protes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function kwarcabLombaPage() {
        return {
            resultTab: 'putra',
            dayFilter: 0,
            search: '',
            competitions: @json($mappedComps),
            rubricModalOpen: false,
            activeComp: null,
            protestModalOpen: false,
            protestTeamId: '',
            protestGender: 'Putra',

            get filteredCompetitions() {
                const q = this.search.trim().toLowerCase();
                return this.competitions.filter((c) => {
                    if (this.dayFilter !== 0 && c.day_number !== this.dayFilter) return false;
                    if (!q) return true;
                    return c.code.toLowerCase().includes(q)
                        || c.name.toLowerCase().includes(q)
                        || c.location_post.toLowerCase().includes(q);
                });
            },

            openRubricModal(c) {
                this.activeComp = c;
                this.rubricModalOpen = true;
            },

            openProtestModal(teamId, gender) {
                this.protestTeamId = teamId;
                this.protestGender = gender;
                this.protestModalOpen = true;
            }
        };
    }
</script>
@endpush
