@extends(auth()->user()?->effectiveRole() === 'admin_it' ? 'layouts.admin-it' : 'layouts.panitia')

@section('title', 'Kelola Administrasi ' . $kwarcabTitle . ' · LT4 Aceh')
@section('page-heading', 'Administrasi ' . $kwarcabTitle)

@section('content')
@php
    $canManageAdmin = auth()->user()?->hasKwardaPermission('kelola_administrasi') ?? false;
    $summarizeDocuments = static function (array $documents): array {
        $docs = collect($documents);
        $uploadedDocs = $docs->filter(fn (array $d) => (bool) ($d['file_info']['uploaded'] ?? false));

        return [
            'total' => $docs->count(),
            'uploaded' => $uploadedDocs->count(),
            'valid' => $docs->where('stage1_status', 'valid')->count(),
            'rejected' => $docs->where('stage1_status', 'tolak')->count(),
            'needs_check' => $uploadedDocs->whereNotIn('stage1_status', ['valid', 'tolak'])->count(),
            'pending' => $docs->whereNotIn('stage1_status', ['valid', 'tolak'])->count(),
            'lapangan_valid' => $docs->where('stage2_status', 'sesuai_fisik')->count(),
        ];
    };
    $docSignal = static function (array $sum): array {
        if ($sum['rejected'] > 0) {
            return [
                'label' => $sum['rejected'].' ditolak · perlu revisi',
                'cls' => 'border-red-300/40 bg-red-500/25 text-red-100',
                'dot' => 'bg-red-300',
                'ring' => 'border-red-400/50 bg-red-500/15',
            ];
        }
        if ($sum['needs_check'] > 0) {
            return [
                'label' => 'Sudah diinput · '.$sum['needs_check'].' perlu cek',
                'cls' => 'border-[#FCD34D]/55 bg-[#F59E0B]/25 text-[#FEF3C7]',
                'dot' => 'bg-[#FCD34D] animate-pulse',
                'ring' => 'border-[#FCD34D]/60 bg-[#F59E0B]/15',
            ];
        }
        if ($sum['total'] > 0 && $sum['valid'] === $sum['total']) {
            return [
                'label' => 'Semua valid',
                'cls' => 'border-emerald-300/45 bg-emerald-500/25 text-emerald-100',
                'dot' => 'bg-emerald-300',
                'ring' => 'border-emerald-300/35 bg-white/[0.09]',
            ];
        }
        if ($sum['uploaded'] > 0) {
            return [
                'label' => $sum['uploaded'].'/'.$sum['total'].' diunggah',
                'cls' => 'border-white/20 bg-white/10 text-amber-100',
                'dot' => 'bg-amber-200',
                'ring' => 'border-white/15 bg-white/[0.08]',
            ];
        }

        return [
            'label' => 'Belum diunggah',
            'cls' => 'border-white/15 bg-white/[0.07] text-amber-100/75',
            'dot' => 'bg-white/40',
            'ring' => 'border-white/15 bg-white/[0.07]',
        ];
    };
    $documentSummaries = [
        'kwarcab' => $summarizeDocuments($kontingenDocs),
        'putra' => $summarizeDocuments($putraData['regu_docs'] ?? []),
        'putri' => $summarizeDocuments($putriData['regu_docs'] ?? []),
        'putra_bindamping' => $summarizeDocuments($putraData['advisor_docs'] ?? []),
        'putri_bindamping' => $summarizeDocuments($putriData['advisor_docs'] ?? []),
    ];
@endphp

<div x-data="kwardaKwarcabDetail()" class="space-y-5">

    {{-- SECTION 1: HERO TERINTEGRASI + SWITCHER REGU + 4 KPI CARD SEMI-BUTTON --}}
    <section class="overflow-hidden rounded-[24px] border border-black/[0.08] bg-gradient-to-br from-[#3B2114] via-[#4A2C1D] to-[#24130A] text-white shadow-[0_16px_40px_-24px_rgba(36,19,10,0.45)]">
        <div class="h-[3px] w-full" style="background: linear-gradient(90deg, #4A2C1D 0%, #B51F20 35%, #F59E0B 70%, #15803D 100%);"></div>
        <div class="px-5 py-4 sm:px-6 sm:py-5">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div class="flex min-w-0 items-center gap-3">
                    <a href="{{ route('panitia.administrasi') }}" aria-label="Kembali ke daftar Kwarcab"
                       class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-white/20 bg-white/10 text-amber-100 transition hover:bg-white/20">
                        <i data-lucide="arrow-left" class="h-4 w-4"></i>
                    </a>
                    <div class="min-w-0">
                        <h2 class="truncate font-display text-2xl font-bold tracking-tight text-white sm:text-[1.75rem]">
                            {{ $kwarcabTitle }}
                        </h2>
                        <p class="truncate text-xs font-medium text-amber-100/80">
                            Narahubung: {{ $kwarcab->contact_person ?: $cleanName }} · {{ $kwarcab->contact_phone ?: '-' }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a x-show="activeTeamId" x-cloak :href="'/cetak/regu/' + activeTeamId + '/bukti'" target="_blank" rel="noopener"
                        class="inline-flex h-9.5 items-center justify-center gap-1.5 rounded-xl border border-white/20 bg-white/10 px-4 text-xs font-semibold text-white transition hover:bg-white/20">
                        <i data-lucide="file-text" class="h-3.5 w-3.5 text-[#FCD34D]"></i>
                        <span>Cetak Bukti</span>
                    </a>
                </div>
            </div>

            {{-- Switcher Regu Putra / Putri --}}
            <div class="mt-4 grid grid-cols-1 gap-2.5 border-t border-white/10 pt-3.5 sm:grid-cols-2">
                @foreach (['putra' => $putraData, 'putri' => $putriData] as $genderKey => $teamData)
                    <button
                        type="button"
                        @click="switchTab('{{ $genderKey }}')"
                        @disabled(! $teamData)
                        class="group flex min-w-0 cursor-pointer items-center justify-between gap-3 rounded-2xl border px-4 py-3 text-left transition disabled:cursor-not-allowed disabled:opacity-45"
                        :class="activeTab === '{{ $genderKey }}'
                            ? 'border-[#FCD34D] bg-[#F59E0B] text-[#24130A] shadow-sm'
                            : 'border-white/15 bg-white/[0.08] text-white hover:border-[#FCD34D]/50 hover:bg-white/[0.14]'"
                    >
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-display text-base font-bold">Regu {{ ucfirst($genderKey) }}</span>
                                @if ($teamData)
                                    <span
                                        class="rounded-full px-2 py-0.5 text-[10px] font-semibold"
                                        :class="activeTab === '{{ $genderKey }}' ? 'bg-[#24130A]/15 text-[#24130A]' : 'bg-white/15 text-[#FCD34D]'"
                                    >
                                        {{ $teamData['status_ui']['label'] }}
                                    </span>
                                @endif
                            </div>
                            <p
                                class="mt-0.5 truncate text-xs font-medium"
                                :class="activeTab === '{{ $genderKey }}' ? 'text-[#3B2114]/85' : 'text-amber-100/75'"
                            >
                                {{ $teamData ? (($teamData['model']->school_name ?: 'Sekolah belum diisi').' · '.$teamData['participants']->count().' peserta') : 'Belum tersedia' }}
                            </p>
                        </div>
                        <i data-lucide="chevron-right" class="h-4 w-4 shrink-0" :class="activeTab === '{{ $genderKey }}' ? 'text-[#24130A]' : 'text-amber-100/70'"></i>
                    </button>
                @endforeach
            </div>

            {{-- 4 KPI CARD SEMI-BUTTON DI DALAM HERO (DI BAWAH SWITCHER REGU) --}}
            @foreach (['putra' => $putraData, 'putri' => $putriData] as $genderKey => $teamData)
                @php
                    $kwSum = $documentSummaries['kwarcab'];
                    $kwSig = $docSignal($kwSum);
                    $kwPct = $kwSum['total'] ? (int) round(100 * $kwSum['valid'] / $kwSum['total']) : 0;

                    $rgSum = $documentSummaries[$genderKey];
                    $rgSig = $docSignal($rgSum);
                    $rgPct = $rgSum['total'] ? (int) round(100 * $rgSum['valid'] / $rgSum['total']) : 0;

                    $bdSum = $documentSummaries[$genderKey.'_bindamping'];
                    $bdSig = $docSignal($bdSum);
                    $bdPct = $bdSum['total'] ? (int) round(100 * $bdSum['valid'] / $bdSum['total']) : 0;
                    $adv = $teamData['advisor'] ?? null;
                @endphp
                <div x-show="activeTab === '{{ $genderKey }}'" @if ($genderKey === 'putri') x-cloak @endif class="mt-3.5 grid grid-cols-1 gap-2.5 sm:grid-cols-2 xl:grid-cols-4">
                    {{-- KPI 1: Nomor Kapling + Tombol Berikan Nomor Kapling --}}
                    <div class="flex flex-col justify-between rounded-2xl border border-white/15 bg-white/[0.09] p-3.5 backdrop-blur-md">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-medium text-amber-100/80">Nomor Kapling</span>
                                @if ($teamData && $teamData['model']->order_number)
                                    <span class="rounded-full bg-white/15 px-2 py-0.5 text-[10px] font-semibold tabular-nums text-[#FCD34D]">No. Urut #{{ str_pad($teamData['model']->order_number, 2, '0', STR_PAD_LEFT) }}</span>
                                @endif
                            </div>
                            <p class="mt-1 truncate font-display text-lg font-bold leading-snug text-white">
                                {{ $teamData && $teamData['model']->camp_plot ? $teamData['model']->camp_plot : 'Belum Ditetapkan' }}
                            </p>
                        </div>

                        @if ($canManageAdmin && $teamData)
                            <button
                                type="button"
                                @click="openAssignModal()"
                                class="mt-3 inline-flex h-8.5 w-full cursor-pointer items-center justify-center rounded-xl bg-[#F59E0B] px-3 text-xs font-semibold text-[#24130A] transition hover:bg-[#FCD34D]"
                            >
                                {{ $teamData['model']->camp_plot ? 'Ubah Nomor Kapling' : 'Berikan Nomor Kapling' }}
                            </button>
                        @else
                            <p class="mt-3 text-[11px] font-medium text-amber-100/70">Ditetapkan oleh Panitia</p>
                        @endif
                    </div>

                    {{-- KPI 2: Dokumen Kwarcab --}}
                    <button
                        type="button"
                        x-ref="kwarcabDocumentsButton"
                        @click="openDocuments('kwarcab')"
                        class="group flex cursor-pointer flex-col justify-between rounded-2xl border p-3.5 text-left backdrop-blur-md transition hover:-translate-y-0.5 hover:border-[#FCD34D]/70 hover:bg-white/[0.15] {{ $kwSig['ring'] }}"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-[11px] font-medium text-amber-100/80">Dokumen Kwarcab</p>
                                <p class="mt-1 font-display text-lg font-bold leading-snug tabular-nums text-white">
                                    {{ $kwSum['uploaded'] }}/{{ $kwSum['total'] }} <span class="font-sans text-xs font-medium text-amber-100/75">diunggah</span>
                                </p>
                            </div>
                            <i data-lucide="chevron-right" class="h-4 w-4 shrink-0 text-amber-100/70 transition group-hover:translate-x-0.5 group-hover:text-white"></i>
                        </div>

                        <div class="mt-2.5 space-y-1.5">
                            <span class="inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[10px] font-semibold {{ $kwSig['cls'] }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $kwSig['dot'] }}"></span>
                                <span>{{ $kwSig['label'] }}</span>
                            </span>
                            <div class="flex items-center justify-between text-[10px] font-medium text-amber-100/75">
                                <span>{{ $kwSum['valid'] }}/{{ $kwSum['total'] }} valid</span>
                                <span class="tabular-nums">{{ $kwPct }}%</span>
                            </div>
                            <div class="h-1.5 overflow-hidden rounded-full bg-white/15">
                                <div class="h-full rounded-full {{ $kwSum['rejected'] > 0 ? 'bg-red-400' : ($kwPct === 100 ? 'bg-emerald-400' : 'bg-[#F59E0B]') }}" style="width: {{ $kwPct }}%"></div>
                            </div>
                        </div>
                    </button>

                    {{-- KPI 3: Dokumen Sekolah --}}
                    <button
                        type="button"
                        x-ref="reguDocumentsButton"
                        @click="openDocuments('regu')"
                        @disabled(! $teamData)
                        class="group flex cursor-pointer flex-col justify-between rounded-2xl border p-3.5 text-left backdrop-blur-md transition hover:-translate-y-0.5 hover:border-[#FCD34D]/70 hover:bg-white/[0.15] disabled:cursor-not-allowed disabled:opacity-45 {{ $rgSig['ring'] }}"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-[11px] font-medium text-amber-100/80">Dokumen Sekolah</p>
                                <p class="mt-1 truncate text-sm font-semibold text-white">
                                    {{ $teamData && $teamData['model']->school_name ? $teamData['model']->school_name : 'Sekolah belum diisi' }}
                                </p>
                            </div>
                            <i data-lucide="chevron-right" class="h-4 w-4 shrink-0 text-amber-100/70 transition group-hover:translate-x-0.5 group-hover:text-white"></i>
                        </div>

                        <div class="mt-2.5 space-y-1.5">
                            <span class="inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[10px] font-semibold {{ $rgSig['cls'] }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $rgSig['dot'] }}"></span>
                                <span>{{ $rgSig['label'] }}</span>
                            </span>
                            <div class="flex items-center justify-between text-[10px] font-medium text-amber-100/75">
                                <span>{{ $rgSum['uploaded'] }}/{{ $rgSum['total'] }} diunggah · {{ $rgSum['valid'] }} valid</span>
                                <span class="tabular-nums">{{ $rgPct }}%</span>
                            </div>
                            <div class="h-1.5 overflow-hidden rounded-full bg-white/15">
                                <div class="h-full rounded-full {{ $rgSum['rejected'] > 0 ? 'bg-red-400' : ($rgPct === 100 ? 'bg-emerald-400' : 'bg-[#F59E0B]') }}" style="width: {{ $rgPct }}%"></div>
                            </div>
                        </div>
                    </button>

                    {{-- KPI 4: Bindamping --}}
                    <button
                        type="button"
                        x-ref="bindampingDocumentsButton"
                        @click="openDocuments('bindamping')"
                        @disabled(! $teamData)
                        class="group flex cursor-pointer flex-col justify-between rounded-2xl border p-3.5 text-left backdrop-blur-md transition hover:-translate-y-0.5 hover:border-[#FCD34D]/70 hover:bg-white/[0.15] disabled:cursor-not-allowed disabled:opacity-45 {{ $bdSig['ring'] }}"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-[11px] font-medium text-amber-100/80">Bindamping {{ ucfirst($genderKey) }}</p>
                                <p class="mt-1 truncate text-sm font-semibold text-white">
                                    {{ $adv?->full_name ?: 'Belum diisi' }}
                                </p>
                            </div>
                            <i data-lucide="chevron-right" class="h-4 w-4 shrink-0 text-amber-100/70 transition group-hover:translate-x-0.5 group-hover:text-white"></i>
                        </div>

                        <div class="mt-2.5 space-y-1.5">
                            <span class="inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[10px] font-semibold {{ $bdSig['cls'] }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $bdSig['dot'] }}"></span>
                                <span>{{ $bdSig['label'] }}</span>
                            </span>
                            <div class="flex items-center justify-between text-[10px] font-medium text-amber-100/75">
                                <span>{{ $bdSum['uploaded'] }}/{{ $bdSum['total'] }} diunggah · {{ $bdSum['valid'] }} valid</span>
                                <span class="tabular-nums">{{ $bdPct }}%</span>
                            </div>
                            <div class="h-1.5 overflow-hidden rounded-full bg-white/15">
                                <div class="h-full rounded-full {{ $bdSum['rejected'] > 0 ? 'bg-red-400' : ($bdPct === 100 ? 'bg-emerald-400' : 'bg-[#F59E0B]') }}" style="width: {{ $bdPct }}%"></div>
                            </div>
                        </div>
                    </button>
                </div>
            @endforeach
        </div>
    </section>

    {{-- MODAL DOKUMEN KWARCAB / REGU / BINDAMPING --}}
    <template x-teleport="body">
        <div x-show="documentGroup" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-[#24130A]/55 p-3 backdrop-blur-sm sm:p-6"
             @click.self="closeDocuments()" @keydown.escape.stop="if (!docModalOpen) closeDocuments()">
            <div x-ref="documentsDialog" role="dialog" aria-modal="true" :aria-labelledby="documentGroup === 'bindamping' ? 'advisor-dialog-title' : 'documents-dialog-title'" tabindex="-1"
                 class="flex max-h-[calc(100dvh-2rem)] min-h-0 w-full max-w-5xl flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-[#F7F4F0] shadow-2xl focus:outline-none">

                {{-- Header Bersih macOS Sheet --}}
                <div class="flex shrink-0 items-center justify-between gap-3 border-b border-[#E7DDD3] bg-white px-5 py-3.5 sm:px-6">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#7A523B]" x-text="@js($kwarcabTitle) + (documentGroup !== 'kwarcab' ? ' · Regu ' + (activeTab === 'putra' ? 'Putra' : 'Putri') : '')"></p>
                        <h3 :id="documentGroup === 'bindamping' ? 'advisor-dialog-title' : 'documents-dialog-title'" class="font-display text-lg font-bold tracking-tight text-[#3B2114] sm:text-xl"
                            x-text="documentGroup === 'kwarcab' ? 'Dokumen Pendukung Kwarcab' : (documentGroup === 'bindamping' ? 'Identitas & Berkas Bindamping' : 'Data & Dokumen Sekolah')"></h3>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="hidden rounded-full bg-[#FAF8F5] px-3 py-1 text-[11px] font-bold text-[#4A2C1D] ring-1 ring-[#E7DDD3] sm:inline-flex"
                              x-text="'Berkas ' + currentDocumentSummary.valid + '/' + currentDocumentSummary.total + ' · Lapangan ' + currentDocumentSummary.lapangan_valid + '/' + currentDocumentSummary.total"></span>
                        <button type="button" @click="closeDocuments()" aria-label="Tutup modal"
                                class="flex h-9 w-9 items-center justify-center rounded-full bg-[#EDE7E0] text-[#4A2C1D] transition hover:bg-[#E2D6CA]">
                            <i data-lucide="x" class="h-4 w-4"></i>
                        </button>
                    </div>
                </div>

                <div class="min-h-0 overflow-y-auto overscroll-contain p-4 sm:p-5 space-y-4">
                    {{-- Profil Bindamping (khusus modal Bindamping) --}}
                    @foreach (['putra' => $putraData, 'putri' => $putriData] as $genderKey => $teamData)
                        @if ($teamData && $teamData['advisor'])
                            @php $advisor = $teamData['advisor']; @endphp
                            <div x-show="documentGroup === 'bindamping' && activeTab === '{{ $genderKey }}'" class="rounded-[22px] border border-[#E7DDD3] bg-white p-4 shadow-xs sm:p-5">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                                    <button type="button" aria-label="Perbesar foto {{ $advisor->full_name }}"
                                            @click="openDocModal(@js([
                                                'owner_name' => $advisor->full_name,
                                                'owner_sub' => 'Bindamping '.ucfirst($genderKey),
                                                'doc_label' => 'Foto Bindamping',
                                                'view_url' => $teamData['advisor_photo_url'],
                                                'is_image' => true,
                                                'photoOnly' => true,
                                            ]))"
                                            class="group relative w-28 shrink-0 overflow-hidden rounded-2xl border border-[#E7DDD3] bg-[#F4F0EB] sm:w-32">
                                        <img src="{{ $teamData['advisor_photo_url'] }}" alt="Foto {{ $advisor->full_name }}" class="aspect-[3/4] w-full object-cover transition group-hover:scale-[1.03]">
                                        <span class="absolute bottom-1.5 right-1.5 rounded-full bg-[#3B2114]/75 px-2 py-0.5 text-[10px] font-bold text-white">Perbesar</span>
                                    </button>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h4 class="font-display text-xl font-bold text-[#3B2114] sm:text-2xl">{{ $advisor->full_name }}</h4>
                                            <span class="rounded-full bg-[#FAF8F5] px-2.5 py-0.5 text-[11px] font-bold text-[#7A523B] ring-1 ring-[#E7DDD3]">Bindamping {{ ucfirst($genderKey) }}</span>
                                        </div>
                                        <p class="mt-0.5 text-xs font-medium text-slate-500">{{ $teamData['model']->school_name ?: 'Asal sekolah belum diisi' }}</p>

                                        <dl class="mt-3.5 grid grid-cols-2 gap-3 border-t border-black/[0.06] pt-3 sm:grid-cols-4 text-xs">
                                            @foreach (['NTA' => $advisor->nta_number, 'Kualifikasi' => $advisor->qualification, 'No. WhatsApp' => $advisor->phone, 'No. BPJS' => $advisor->bpjs_number] as $label => $value)
                                                <div class="min-w-0">
                                                    <dt class="text-[11px] font-medium text-slate-500">{{ $label }}</dt>
                                                    <dd class="mt-0.5 break-words font-bold text-[#1E293B]">{{ $value ?: 'Belum diisi' }}</dd>
                                                </div>
                                            @endforeach
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach

                    {{-- Tabel Dokumen Kwarcab --}}
                    <div x-show="documentGroup === 'kwarcab'" class="overflow-hidden rounded-[20px] border border-[#E7DDD3] bg-white shadow-xs">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="border-b border-black/[0.06] bg-[#FAF8F5] text-[10px] font-bold uppercase tracking-[0.14em] text-[#7A523B]">
                                    <tr>
                                        <th class="px-5 py-3">Dokumen Kwarcab</th>
                                        <th class="px-4 py-3">Validasi Berkas</th>
                                        <th class="px-4 py-3">Validasi Lapangan</th>
                                        <th class="px-5 py-3 text-right">Dokumen</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-black/[0.05]">
                                    @foreach ($kontingenDocs as $doc)
                                        @include('partials.baris-dokumen-kwarda', ['doc' => $doc, 'ownerName' => $kwarcabTitle, 'ownerSub' => 'Dokumen Pendukung Kwarcab', 'tabKey' => $initialTab, 'isAdminOverride' => $isAdminOverride, 'canManageAdmin' => $canManageAdmin])
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Tabel Dokumen Sekolah & Bindamping --}}
                    @foreach (['putra' => $putraData, 'putri' => $putriData] as $genderKey => $teamData)
                        @if ($teamData)
                            <div x-show="documentGroup === 'regu' && activeTab === '{{ $genderKey }}'" class="space-y-4">
                                {{-- Ringkasan Identitas Sekolah --}}
                                <div class="rounded-[20px] border border-[#E7DDD3] bg-white p-4 shadow-xs sm:p-5">
                                    <dl class="grid grid-cols-2 gap-3 text-xs sm:grid-cols-4">
                                        <div>
                                            <dt class="text-[11px] font-medium text-slate-500">Asal Sekolah</dt>
                                            <dd class="mt-0.5 font-semibold text-[#1E293B]">{{ $teamData['model']->school_name ?: 'Belum diisi' }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-[11px] font-medium text-slate-500">No. Gugusdepan</dt>
                                            <dd class="mt-0.5 font-semibold tabular-nums text-[#1E293B]">{{ $teamData['model']->school_gudep_number ?: '-' }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-[11px] font-medium text-slate-500">Nama Regu</dt>
                                            <dd class="mt-0.5 font-semibold text-[#1E293B]">{{ $teamData['model']->name ?: 'Belum diisi' }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-[11px] font-medium text-slate-500">Status Regu</dt>
                                            <dd class="mt-0.5">
                                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $teamData['status_ui']['badge'] ?? 'bg-amber-50 text-[#B45309]' }}">
                                                    {{ $teamData['status_ui']['label'] }}
                                                </span>
                                            </dd>
                                        </div>
                                    </dl>
                                </div>

                                <div class="overflow-hidden rounded-[20px] border border-[#E7DDD3] bg-white shadow-xs">
                                    <div class="overflow-x-auto">
                                        <table class="w-full text-left text-xs">
                                            <thead class="border-b border-black/[0.06] bg-[#FAF8F5] text-[10px] font-bold uppercase tracking-[0.14em] text-[#7A523B]">
                                                <tr>
                                                    <th class="px-5 py-3">Dokumen Sekolah</th>
                                                    <th class="px-4 py-3">Validasi Berkas</th>
                                                    <th class="px-4 py-3">Validasi Lapangan</th>
                                                    <th class="px-5 py-3 text-right">Dokumen</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-black/[0.05]">
                                                @foreach ($teamData['regu_docs'] as $doc)
                                                    @include('partials.baris-dokumen-kwarda', ['doc' => $doc, 'ownerName' => $teamData['model']->school_name ?: ($teamData['model']->name ?: 'Regu '.ucfirst($genderKey)), 'ownerSub' => $kwarcabTitle.' · Regu '.ucfirst($genderKey), 'tabKey' => $genderKey, 'isAdminOverride' => $isAdminOverride, 'canManageAdmin' => $canManageAdmin])
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div x-show="documentGroup === 'bindamping' && activeTab === '{{ $genderKey }}'" class="overflow-hidden rounded-[20px] border border-[#E7DDD3] bg-white shadow-xs">
                                @if ($teamData['advisor'] && count($teamData['advisor_docs']) > 0)
                                    <div class="overflow-x-auto">
                                        <table class="w-full text-left text-xs">
                                            <thead class="border-b border-black/[0.06] bg-[#FAF8F5] text-[10px] font-bold uppercase tracking-[0.14em] text-[#7A523B]">
                                                <tr>
                                                    <th class="px-5 py-3">Dokumen Bindamping</th>
                                                    <th class="px-4 py-3">Validasi Berkas</th>
                                                    <th class="px-4 py-3">Validasi Lapangan</th>
                                                    <th class="px-5 py-3 text-right">Dokumen</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-black/[0.05]">
                                                @foreach ($teamData['advisor_docs'] as $doc)
                                                    @include('partials.baris-dokumen-kwarda', ['doc' => $doc, 'ownerName' => $teamData['advisor']->full_name, 'ownerSub' => 'Bindamping '.$cleanName.' '.ucfirst($genderKey), 'tabKey' => $genderKey, 'isAdminOverride' => $isAdminOverride, 'canManageAdmin' => $canManageAdmin])
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <p class="px-5 py-10 text-center text-xs font-semibold text-slate-500">Data dan dokumen Bindamping belum diunggah oleh {{ $kwarcabTitle }}.</p>
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </template>

    {{-- SECTION 3: TABEL DAFTAR PESERTA REGU --}}
    @foreach (['putra' => $putraData, 'putri' => $putriData] as $genderKey => $teamData)
        <div x-show="activeTab === '{{ $genderKey }}'" @if ($genderKey === 'putri') x-cloak @endif class="space-y-4">
            @if ($teamData)
                <section class="overflow-hidden rounded-[24px] border border-[#E7DDD3] bg-white shadow-xs">
                    <div class="flex flex-col justify-between gap-3 border-b border-black/[0.06] bg-[#FAF8F5] px-5 py-3.5 sm:flex-row sm:items-center sm:px-6">
                        <div>
                            <h3 class="text-sm font-extrabold text-[#4A2C1D] sm:text-base">
                                Peserta Regu {{ ucfirst($genderKey) }}
                            </h3>
                            <p class="text-[11px] font-medium text-slate-500">
                                {{ $teamData['model']->name ?: 'Nama regu belum diisi' }} · {{ $teamData['inti_passed_count'] }}/{{ $teamData['inti_total_count'] }} siswa inti lolos
                            </p>
                        </div>

                        <div class="inline-flex flex-wrap rounded-xl border border-black/10 bg-white p-0.5 text-[11px]">
                            @foreach (['semua' => 'Semua', 'inti' => 'Inti', 'cadangan' => 'Cadangan', 'perhatian' => 'Perlu Perhatian'] as $pfKey => $pfLabel)
                                <button
                                    type="button"
                                    @click="participantFilter = '{{ $pfKey }}'"
                                    class="rounded-lg px-2.5 py-1 font-bold transition"
                                    :class="participantFilter === '{{ $pfKey }}' ? 'bg-[#4A2C1D] text-white' : 'text-slate-600 hover:text-[#4A2C1D]'"
                                >
                                    {{ $pfLabel }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    @if ($teamData['participants']->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="border-b border-black/[0.06] bg-white text-[10px] font-bold uppercase tracking-[0.14em] text-[#7A523B]">
                                    <tr>
                                        <th class="px-5 py-3">Peserta</th>
                                        <th class="px-4 py-3">Posisi</th>
                                        <th class="px-4 py-3">Verifikasi Berkas</th>
                                        <th class="px-4 py-3">Verifikasi Lapangan</th>
                                        <th class="px-4 py-3">Status</th>
                                        <th class="px-5 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-black/[0.05]">
                                    @foreach ($teamData['participants'] as $row)
                                        @php
                                            $p = $row['model'];
                                            $totalD = $row['total_docs'];
                                            $bValid = $row['berkas_valid'];
                                            $bTolak = $row['berkas_tolak'];
                                            $lSesuai = $row['lapangan_sesuai'];
                                            $lTolak = $row['lapangan_tolak'];
                                            $hasIssue = $p->stage1_status === 'ditolak' || $bTolak > 0 || $lTolak > 0 || ! $row['age_valid'] || ! $row['identity_complete'];

                                            if ($p->stage1_status === 'diganti_cadangan') {
                                                $overallUi = ['label' => 'Diganti Cadangan', 'cls' => 'bg-amber-50 text-[#B45309] ring-1 ring-amber-200'];
                                            } elseif ($hasIssue) {
                                                $overallUi = ['label' => 'Tidak Memenuhi Syarat · Ganti Cadangan', 'cls' => 'bg-red-50 text-red-700 ring-1 ring-red-200'];
                                            } elseif ($p->stage2_status === 'sah_fisik') {
                                                $overallUi = ['label' => 'Lolos Administrasi Lapangan', 'cls' => 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200'];
                                            } elseif ($p->stage1_status === 'sah') {
                                                $overallUi = ['label' => 'Lolos Administrasi', 'cls' => 'bg-sky-50 text-sky-700 ring-1 ring-sky-200'];
                                            } else {
                                                $overallUi = ['label' => 'Proses Verifikasi', 'cls' => 'bg-amber-50 text-[#B45309] ring-1 ring-amber-200'];
                                            }
                                            $berkasVerifier = collect($row['docs'])->pluck('stage1_verifier_name')->filter()->unique()->implode(', ');
                                            $lapanganVerifier = collect($row['docs'])->pluck('stage2_verifier_name')->filter()->unique()->implode(', ');
                                            $filterSlot = $p->slot_type === 'cadangan' ? 'cadangan' : 'inti';
                                        @endphp

                                        <tr
                                            x-show="matchesParticipantFilter('{{ $filterSlot }}', {{ $hasIssue ? 'true' : 'false' }})"
                                            class="transition hover:bg-[#FAF8F5]/80"
                                        >
                                            <td class="px-5 py-3">
                                                <div class="flex items-center gap-3">
                                                    <img src="{{ $row['photo_url'] }}" alt="{{ $p->full_name }}" class="h-10 w-10 shrink-0 rounded-xl border border-black/10 bg-[#FAF8F5] object-cover">
                                                    <div class="min-w-0">
                                                        <p class="truncate text-sm font-bold text-[#1E293B]">{{ $p->full_name }}</p>
                                                        <p class="text-[11px] font-medium text-slate-500">{{ $row['slot_subtitle'] }}</p>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="px-4 py-3">
                                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $p->is_pinru ? 'bg-[#F59E0B] text-[#24130A]' : ($p->slot_type === 'cadangan' ? 'bg-slate-100 text-slate-700' : 'bg-[#FAF8F5] text-[#4A2C1D] ring-1 ring-black/[0.08]') }}">
                                                    {{ $row['position_label'] }}
                                                </span>
                                            </td>

                                            <td class="px-4 py-3">
                                                <div class="flex items-center gap-2">
                                                    <span class="font-bold tabular-nums {{ $bTolak > 0 ? 'text-red-700' : ($bValid === $totalD && $totalD > 0 ? 'text-[#15803D]' : 'text-[#4A2C1D]') }}">
                                                        {{ $bValid }}/{{ $totalD }}
                                                    </span>
                                                    @if ($bTolak > 0)
                                                        <span class="text-[10px] font-bold text-red-700">{{ $bTolak }} ditolak</span>
                                                    @endif
                                                </div>
                                                <div class="mt-1 h-1 max-w-24 overflow-hidden rounded-full bg-slate-100">
                                                    <div class="h-full rounded-full {{ $bTolak > 0 ? 'bg-red-500' : ($bValid === $totalD && $totalD > 0 ? 'bg-[#15803D]' : 'bg-[#D97706]') }}" style="width: {{ $totalD ? round(100 * $bValid / $totalD) : 0 }}%"></div>
                                                </div>
                                                @if ($berkasVerifier)
                                                    <p class="mt-1 text-[10px] text-slate-500">{{ $berkasVerifier }}</p>
                                                @endif
                                            </td>

                                            <td class="px-4 py-3">
                                                <div class="flex items-center gap-2">
                                                    <span class="font-bold tabular-nums {{ $lTolak > 0 ? 'text-red-700' : ($lSesuai === $totalD && $totalD > 0 ? 'text-[#15803D]' : 'text-slate-600') }}">
                                                        {{ $lSesuai }}/{{ $totalD }}
                                                    </span>
                                                    @if ($lTolak > 0)
                                                        <span class="text-[10px] font-bold text-red-700">{{ $lTolak }} ditolak</span>
                                                    @endif
                                                </div>
                                                <div class="mt-1 h-1 max-w-24 overflow-hidden rounded-full bg-slate-100">
                                                    <div class="h-full rounded-full {{ $lTolak > 0 ? 'bg-red-500' : ($lSesuai === $totalD && $totalD > 0 ? 'bg-[#15803D]' : 'bg-slate-300') }}" style="width: {{ $totalD ? round(100 * $lSesuai / $totalD) : 0 }}%"></div>
                                                </div>
                                                @if ($lapanganVerifier)
                                                    <p class="mt-1 text-[10px] text-slate-500">{{ $lapanganVerifier }}</p>
                                                @endif
                                            </td>

                                            <td class="px-4 py-3">
                                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $overallUi['cls'] }}">
                                                    {{ $overallUi['label'] }}
                                                </span>
                                            </td>

                                            <td class="px-5 py-3 text-right">
                                                <button
                                                    type="button"
                                                    @click="openParticipant({{ $p->id }}, $event)"
                                                    class="inline-flex h-8 items-center gap-1 rounded-lg bg-[#4A2C1D] px-3.5 text-xs font-bold text-[#FCD34D] transition hover:bg-[#3B2114]"
                                                >
                                                    <span>Detail</span>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- MODAL SISWA (NAVIGASI CEPAT + CEK OTOMATIS + 1-KLIK SAHKAN) --}}
                        @foreach ($teamData['participants'] as $row)
                            @php
                                $p = $row['model'];
                                $totalD = $row['total_docs'];
                                $hasStudentIssue = $p->stage1_status !== 'diganti_cadangan' && ($p->stage1_status === 'ditolak' || $row['berkas_tolak'] > 0 || $row['lapangan_tolak'] > 0 || ! $row['age_valid'] || ! $row['identity_complete']);
                            @endphp
                            <template x-teleport="body">
                                <div x-show="expandedId === {{ $p->id }}" x-cloak
                                     class="fixed inset-0 z-[55] flex items-center justify-center bg-[#24130A]/55 p-3 backdrop-blur-sm sm:p-6"
                                     @click.self="closeParticipant()" @keydown.escape.stop="if (!docModalOpen) closeParticipant()">
                                    <div id="participant-dialog-{{ $p->id }}" role="dialog" aria-modal="true" aria-labelledby="participant-title-{{ $p->id }}" tabindex="-1"
                                         class="flex max-h-[calc(100dvh-1.5rem)] min-h-0 w-full max-w-5xl flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-[#F7F4F0] shadow-2xl focus:outline-none">

                                        {{-- Sticky Header Bersih (Tanpa Tombol Sebelumnya / Berikutnya) --}}
                                        <div class="flex shrink-0 items-center justify-between gap-3 border-b border-[#E7DDD3] bg-white px-5 py-3.5 sm:px-6">
                                            <div>
                                                <p class="text-[11px] font-bold uppercase tracking-wider text-[#7A523B]">{{ $kwarcabTitle }} · Regu {{ ucfirst($genderKey) }}</p>
                                                <h3 id="participant-title-{{ $p->id }}" class="font-display text-lg font-bold tracking-tight text-[#3B2114] sm:text-xl">Identitas Siswa</h3>
                                            </div>
                                            <button type="button" @click="closeParticipant()" aria-label="Tutup detail siswa"
                                                    class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#EDE7E0] text-[#4A2C1D] transition hover:bg-[#E2D6CA]">
                                                <i data-lucide="x" class="h-4 w-4"></i>
                                            </button>
                                        </div>

                                        <div class="min-h-0 overflow-y-auto overscroll-contain p-4 sm:p-5 space-y-4">
                                            {{-- Kartu Profil & Biodata Siswa --}}
                                            <div class="rounded-[22px] border border-[#E7DDD3] bg-white p-4 shadow-xs sm:p-5">
                                                <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                                                    <div class="w-28 shrink-0 overflow-hidden rounded-2xl border border-[#E7DDD3] bg-[#F4F0EB] sm:w-32">
                                                        <img src="{{ $row['photo_url'] }}" alt="Foto {{ $p->full_name }}" class="aspect-[3/4] w-full object-cover">
                                                    </div>

                                                    <div class="min-w-0 flex-1">
                                                        <div class="flex flex-wrap items-center gap-2">
                                                            <h4 class="font-display text-xl font-bold text-[#3B2114] sm:text-2xl">{{ $p->full_name }}</h4>
                                                            <span class="rounded-full bg-[#F5EFE7] px-2.5 py-0.5 text-[11px] font-bold text-[#704A33]">{{ $row['position_label'] }}</span>
                                                            @if ($p->is_emergency_replacement)
                                                                <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-[#B45309]">Pengganti Hari-H</span>
                                                            @endif
                                                        </div>
                                                        <p class="mt-0.5 text-xs font-medium text-slate-500">{{ $teamData['model']->school_name ?: 'Asal sekolah belum diisi' }} · {{ $row['slot_subtitle'] }}</p>

                                                        <dl class="mt-3.5 grid grid-cols-2 gap-x-4 gap-y-2.5 border-t border-black/[0.06] pt-3 sm:grid-cols-3 text-xs">
                                                            @foreach ([
                                                                'Tempat & Tgl Lahir' => trim(($p->birth_place ?: '-').', '.$row['birth_date_label']),
                                                                'Kelas' => $p->school_class,
                                                                'No. Gudep' => $p->gudep_number,
                                                                'No. Peserta' => $p->participant_number,
                                                                'KTA Pramuka' => $p->kta_number,
                                                                'SKU / TKU' => $p->sku_level,
                                                                'Catatan Kesehatan / Alergi' => $p->health_notes ?: 'Tidak ada',
                                                            ] as $label => $value)
                                                                <div class="min-w-0">
                                                                    <dt class="text-[11px] font-medium text-slate-500">{{ $label }}</dt>
                                                                    <dd class="mt-0.5 break-words font-bold text-[#1E293B]">{{ $value ?: 'Belum diisi' }}</dd>
                                                                </div>
                                                            @endforeach
                                                        </dl>
                                                    </div>
                                                </div>

                                                {{-- 2 Kartu Cek Otomatis Sistem --}}
                                                <div class="mt-4 grid grid-cols-1 gap-2.5 border-t border-black/[0.06] pt-3.5 sm:grid-cols-2">
                                                    <div class="rounded-xl border px-3.5 py-2.5 text-xs {{ $row['age_valid'] ? 'border-emerald-200 bg-emerald-50/70' : 'border-red-200 bg-red-50/70' }}">
                                                        <div class="flex items-center justify-between gap-2">
                                                            <span class="font-bold text-[#1E293B]">Cek Usia Penggalang (Sistem)</span>
                                                            <span class="font-bold {{ $row['age_valid'] ? 'text-[#15803D]' : 'text-red-700' }}">{{ $row['age_valid'] ? 'Valid' : 'Tidak Sesuai' }}</span>
                                                        </div>
                                                        <p class="mt-0.5 text-[11px] text-slate-600">{{ $row['age_label'] }}</p>
                                                    </div>
                                                    <div class="rounded-xl border px-3.5 py-2.5 text-xs {{ $row['identity_complete'] ? 'border-emerald-200 bg-emerald-50/70' : 'border-red-200 bg-red-50/70' }}">
                                                        <div class="flex items-center justify-between gap-2">
                                                            <span class="font-bold text-[#1E293B]">Cek NISN &amp; BPJS (Sistem)</span>
                                                            <span class="font-bold {{ $row['identity_complete'] ? 'text-[#15803D]' : 'text-red-700' }}">{{ $row['identity_complete'] ? 'Valid & Unik' : 'Perlu Perbaikan' }}</span>
                                                        </div>
                                                        <p class="mt-0.5 text-[11px] tabular-nums text-slate-600">NISN: {{ $p->nisn ?: '-' }} · BPJS: {{ $p->bpjs_number ?: '-' }}</p>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Banner Peringatan Penggantian Cadangan --}}
                                            @if ($hasStudentIssue)
                                                <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-800">
                                                    Peserta ini memiliki berkas atau syarat yang tidak sesuai dan wajib diganti dari daftar cadangan. Kwarcab tetap dapat mengikuti LT-IV.
                                                </div>
                                            @endif

                                            {{-- Checklist 8 Berkas Siswa + Tombol 1-Klik Sahkan Semua --}}
                                            <div class="overflow-hidden rounded-[22px] border border-[#E7DDD3] bg-white shadow-xs">
                                                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-black/[0.06] bg-[#FAF8F5] px-5 py-3">
                                                    <div>
                                                        <h4 class="text-sm font-extrabold text-[#3B2114]">Checklist Berkas &amp; Verifikasi Siswa</h4>
                                                        <p class="text-[11px] font-semibold text-slate-500">Berkas {{ $row['berkas_valid'] }}/{{ $totalD }} · Lapangan {{ $row['lapangan_sesuai'] }}/{{ $totalD }}</p>
                                                    </div>

                                                    <div class="flex flex-wrap items-center gap-2">
                                                        @if ($canManageAdmin && $row['can_bulk_berkas'])
                                                            <form method="POST" action="{{ route('panitia.administrasi.participant.checklist', $p) }}"
                                                                  @submit.prevent="lt4ConfirmSubmit($event, { title: 'Sahkan Semua Berkas?', text: 'Nyatakan {{ count($row['pending_berkas_ids']) }} berkas terunggah milik {{ $p->full_name }} Valid.', confirmText: 'Ya, Sahkan Semua' })">
                                                                @csrf
                                                                <input type="hidden" name="stage" value="berkas">
                                                                @foreach ($row['pending_berkas_ids'] as $docId)
                                                                    <input type="hidden" name="documents[]" value="{{ $docId }}">
                                                                @endforeach
                                                                <button type="submit" class="inline-flex h-8.5 items-center rounded-lg bg-[#4A2C1D] px-3.5 text-xs font-bold text-[#FCD34D] transition hover:bg-[#3B2114]">
                                                                    Sahkan Semua Berkas
                                                                </button>
                                                            </form>
                                                        @endif

                                                        @if ($canManageAdmin && $row['can_bulk_field'])
                                                            <form method="POST" action="{{ route('panitia.administrasi.participant.bulk_field', $p) }}"
                                                                  @submit.prevent="lt4ConfirmSubmit($event, { title: 'Sahkan Semua Berkas Fisik?', text: 'Nyatakan seluruh {{ $totalD }} dokumen fisik milik {{ $p->full_name }} sesuai di Posko Saree.', confirmText: 'Ya, Sesuai Semua' })">
                                                                @csrf
                                                                <button type="submit" class="inline-flex h-8.5 items-center rounded-lg bg-[#15803D] px-3.5 text-xs font-bold text-white transition hover:brightness-110">
                                                                    Sahkan Fisik Semua
                                                                </button>
                                                            </form>
                                                        @elseif ($p->stage2_status === 'sah_fisik')
                                                            <span class="inline-flex h-8.5 items-center rounded-lg bg-emerald-50 px-3 text-xs font-bold text-[#15803D] ring-1 ring-emerald-200">
                                                                Lolos Administrasi Lapangan
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="overflow-x-auto">
                                                    <table class="w-full text-left text-xs">
                                                        <thead class="border-b border-black/[0.06] bg-white text-[10px] font-bold uppercase tracking-[0.14em] text-[#7A523B]">
                                                            <tr>
                                                                <th class="px-5 py-3">Dokumen Siswa</th>
                                                                <th class="px-4 py-3">Validasi Berkas</th>
                                                                <th class="px-4 py-3">Validasi Lapangan</th>
                                                                <th class="px-5 py-3 text-right">Dokumen</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="divide-y divide-black/[0.05]">
                                                            @foreach ($row['docs'] as $doc)
                                                                @include('partials.baris-dokumen-kwarda', ['doc' => $doc, 'ownerName' => $p->full_name, 'ownerSub' => $row['slot_subtitle'], 'tabKey' => $genderKey, 'isAdminOverride' => $isAdminOverride, 'canManageAdmin' => $canManageAdmin])
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        @endforeach
                    @else
                        <div class="px-6 py-12 text-center">
                            <p class="text-sm font-bold text-[#4A2C1D]">Belum ada peserta yang diinput {{ $kwarcabTitle }}</p>
                            <p class="mt-1 text-xs text-slate-500">Daftar peserta Regu {{ ucfirst($genderKey) }} akan muncul di sini setelah diisi.</p>
                        </div>
                    @endif
                </section>
            @endif
        </div>
    @endforeach

    {{-- MODAL PRATINJAU DOKUMEN (QUICKLOOK DIPERBESAR + ZOOM + PUTAR + VERIFIKASI LANGSUNG) --}}
    <template x-teleport="body">
        <div x-show="docModalOpen" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center bg-[#24130A]/65 p-3 backdrop-blur-sm sm:p-6" @keydown.escape.stop="closeDocModal()">
            <template x-if="selectedDoc">
                <div x-ref="previewDialog" role="dialog" aria-modal="true" aria-label="Pratinjau dokumen" tabindex="-1" @click.outside="closeDocModal()"
                     style="height: calc(100dvh - 1.5rem);"
                     class="flex max-h-[calc(100dvh-1.5rem)] min-h-0 w-full max-w-5xl flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-[#F7F4F0] shadow-2xl focus:outline-none">
                    <div class="flex shrink-0 flex-wrap items-center justify-between gap-2 border-b border-[#E7DDD3] bg-white px-4 py-3 sm:px-5">
                        <div class="min-w-0">
                            <p class="truncate text-[11px] font-semibold uppercase tracking-wider text-[#7A523B]" x-text="selectedDoc.owner_name + (selectedDoc.owner_sub ? ' · ' + selectedDoc.owner_sub : '')"></p>
                            <h3 class="truncate font-display text-sm font-bold tracking-tight text-[#3B2114] sm:text-base" x-text="selectedDoc.size_label ? selectedDoc.doc_label + ' (' + selectedDoc.size_label + ')' : selectedDoc.doc_label"></h3>
                        </div>
                        <div class="flex flex-wrap items-center gap-1.5">
                            <template x-if="selectedDoc.is_image">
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
                            <a :href="selectedDoc.view_url" target="_blank" rel="noopener" class="inline-flex h-8.5 items-center rounded-xl border border-[#D8C9BA] bg-white px-3 text-[11px] font-semibold text-[#4A2C1D] transition hover:bg-[#FAF8F5]">
                                Buka Tab Baru
                            </a>
                            <a x-show="selectedDoc.download_url" :href="selectedDoc.download_url" class="inline-flex h-8.5 items-center rounded-xl bg-[#4A2C1D] px-3 text-[11px] font-semibold text-white transition hover:bg-[#3B2114]">
                                Unduh
                            </a>
                            <button type="button" @click="closeDocModal()" aria-label="Tutup pratinjau" class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-[#EDE7E0] text-[#4A2C1D] transition hover:bg-[#E2D6CA]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex min-h-0 flex-1 items-center justify-center overflow-auto bg-[#F4F0EB] p-2 sm:p-3">
                        <template x-if="selectedDoc.is_image">
                            <img :src="selectedDoc.view_url" :alt="selectedDoc.doc_label"
                                 :style="'width: ' + previewZoom + '%; max-width: ' + (previewZoom <= 100 && previewRotation % 180 === 0 ? '100%' : 'none') + '; transform: rotate(' + previewRotation + 'deg);'"
                                 class="rounded-xl bg-white object-contain shadow-md transition-transform duration-150">
                        </template>
                        <template x-if="!selectedDoc.is_image">
                            <iframe :src="selectedDoc.view_url" style="min-height: 100%;" class="h-full w-full rounded-xl border border-[#E7DDD3] bg-white shadow-xs" title="Pratinjau Dokumen PDF"></iframe>
                        </template>
                    </div>

                    {{-- Footer Pratinjau + Aksi Verifikasi Langsung --}}
                    <div x-show="!selectedDoc.photoOnly" class="flex shrink-0 flex-col justify-between gap-3 border-t border-[#E7DDD3] bg-white px-4 py-3 text-xs sm:flex-row sm:items-center sm:px-5">
                        <div class="flex flex-wrap items-center gap-x-5 gap-y-1">
                            <div>
                                <span class="text-slate-500">Berkas:</span>
                                <strong class="ml-1" :class="selectedDoc.stage1_status === 'valid' ? 'text-[#15803D]' : (selectedDoc.stage1_status === 'tolak' ? 'text-red-700' : 'text-[#B45309]')"
                                        x-text="selectedDoc.stage1_status === 'valid' ? 'Valid' : (selectedDoc.stage1_status === 'tolak' ? 'Ditolak' : 'Menunggu')"></strong>
                                <span x-show="selectedDoc.stage1_verifier_name" class="text-slate-400" x-text="' · ' + selectedDoc.stage1_verifier_name"></span>
                            </div>
                            <div>
                                <span class="text-slate-500">Lapangan:</span>
                                <strong class="ml-1" :class="selectedDoc.stage2_status === 'sesuai_fisik' ? 'text-[#15803D]' : (selectedDoc.stage2_status === 'tidak_sesuai' ? 'text-red-700' : 'text-slate-600')"
                                        x-text="selectedDoc.stage2_status === 'sesuai_fisik' ? 'Sesuai Fisik' : (selectedDoc.stage2_status === 'tidak_sesuai' ? 'Ditolak' : 'Menunggu')"></strong>
                                <span x-show="selectedDoc.stage2_verifier_name" class="text-slate-400" x-text="' · ' + selectedDoc.stage2_verifier_name"></span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <template x-if="selectedDoc.can_verify_s1 && selectedDoc.verify_url">
                                <div class="flex items-center gap-2">
                                    <form method="POST" :action="selectedDoc.verify_url">
                                        @csrf
                                        <input type="hidden" name="stage" value="berkas">
                                        <input type="hidden" name="decision" value="valid">
                                        <input type="hidden" name="tab" :value="selectedDoc.tab_key">
                                        <button type="submit" class="inline-flex h-10 cursor-pointer items-center rounded-xl bg-[#15803D] px-5 text-xs font-semibold text-white transition hover:brightness-110">
                                            Sahkan Valid
                                        </button>
                                    </form>
                                    <form method="POST" :action="selectedDoc.verify_url"
                                          @submit.prevent="lt4RejectPrompt($event, 'note', { title: 'Tolak Berkas?', placeholder: 'Tuliskan alasan penolakan berkas...' })">
                                        @csrf
                                        <input type="hidden" name="stage" value="berkas">
                                        <input type="hidden" name="decision" value="tolak">
                                        <input type="hidden" name="tab" :value="selectedDoc.tab_key">
                                        <input type="hidden" name="note" value="">
                                        <button type="submit" class="inline-flex h-10 cursor-pointer items-center rounded-xl border border-red-200 bg-red-50 px-5 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            </template>
                            <template x-if="selectedDoc.can_verify_s2 && selectedDoc.verify_url">
                                <div class="flex items-center gap-2">
                                    <form method="POST" :action="selectedDoc.verify_url">
                                        @csrf
                                        <input type="hidden" name="stage" value="lapangan">
                                        <input type="hidden" name="decision" value="sesuai_fisik">
                                        <input type="hidden" name="tab" :value="selectedDoc.tab_key">
                                        <button type="submit" class="inline-flex h-10 cursor-pointer items-center rounded-xl bg-[#15803D] px-5 text-xs font-semibold text-white transition hover:brightness-110">
                                            Sesuai Fisik
                                        </button>
                                    </form>
                                    <form method="POST" :action="selectedDoc.verify_url"
                                          @submit.prevent="lt4RejectPrompt($event, 'note', { title: 'Tolak Fisik Hari-H?', placeholder: 'Tuliskan alasan ketidaksesuaian fisik...' })">
                                        @csrf
                                        <input type="hidden" name="stage" value="lapangan">
                                        <input type="hidden" name="decision" value="tidak_sesuai">
                                        <input type="hidden" name="tab" :value="selectedDoc.tab_key">
                                        <input type="hidden" name="note" value="">
                                        <button type="submit" class="inline-flex h-10 cursor-pointer items-center rounded-xl border border-red-200 bg-red-50 px-5 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                                            Tidak Sesuai
                                        </button>
                                    </form>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </template>

    {{-- MODAL INPUT NOMOR KAPLING (MACOS SHEET) --}}
    <template x-teleport="body">
        <div x-show="assignModalOpen" x-cloak class="fixed inset-0 z-[65] flex items-center justify-center bg-[#24130A]/55 p-3 backdrop-blur-sm sm:p-6" @click.self="assignModalOpen = false" @keydown.escape.window="assignModalOpen = false">
            <div role="dialog" aria-modal="true" aria-label="Nomor kapling regu" class="flex w-full max-w-md flex-col overflow-hidden rounded-[26px] border border-[#E7DDD3] bg-[#F7F4F0] shadow-2xl">
                <div class="flex shrink-0 items-center justify-between gap-3 border-b border-[#E7DDD3] bg-white px-5 py-3.5 sm:px-6">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7A523B]" x-text="@js($kwarcabTitle) + ' · Regu ' + (activeTab === 'putra' ? 'Putra' : 'Putri')"></p>
                        <h3 class="font-display text-lg font-bold tracking-tight text-[#3B2114]">Berikan Nomor Kapling</h3>
                    </div>
                    <button type="button" @click="assignModalOpen = false" aria-label="Tutup modal nomor kapling" class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[#EDE7E0] text-[#4A2C1D] transition hover:bg-[#E2D6CA]">
                        <i data-lucide="x" class="h-4 w-4"></i>
                    </button>
                </div>

                <form
                    method="POST"
                    :action="'/panitia/administrasi/regu/' + activeTeamId + '/tetapkan'"
                    @submit.prevent="lt4ConfirmSubmit($event, { title: 'Simpan Nomor Kapling?', text: 'Nomor kapling tenda regu akan langsung diperbarui dan dikirim ke Kwarcab.' })"
                    class="space-y-4 p-5 text-xs sm:p-6"
                >
                    @csrf
                    <input type="hidden" name="registration_status" :value="assignForm.status">

                    <div class="space-y-3.5 rounded-[20px] border border-[#E7DDD3] bg-white p-4">
                        <div>
                            <label for="input-camp-plot" class="block font-semibold text-[#3B2114]">Nomor Kapling</label>
                            <input
                                id="input-camp-plot"
                                type="text"
                                name="camp_plot"
                                x-model="assignForm.camp_plot"
                                placeholder="mis. Kapling PA-A01"
                                class="mt-1.5 h-11 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 text-sm font-semibold text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none"
                            >
                        </div>

                        <div>
                            <label for="input-order-number" class="block font-semibold text-slate-600">Nomor Urut (Opsional)</label>
                            <input
                                id="input-order-number"
                                type="number"
                                min="1"
                                max="99"
                                name="order_number"
                                x-model="assignForm.order_number"
                                placeholder="mis. 1"
                                class="mt-1.5 h-10 w-full rounded-xl border border-[#D8C9BA] bg-[#FAF8F5] px-3.5 font-semibold text-[#1E293B] focus:border-[#4A2C1D] focus:bg-white focus:outline-none"
                            >
                        </div>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" @click="assignModalOpen = false" class="inline-flex h-9.5 cursor-pointer items-center justify-center rounded-xl border border-[#D8C9BA] bg-white px-4 font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                        <button type="submit" class="inline-flex h-9.5 cursor-pointer items-center justify-center rounded-xl bg-[#4A2C1D] px-5 font-semibold text-white hover:bg-[#3B2114]">Simpan Kapling</button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>
@endsection

@push('scripts')
@php
    $kwardaTeamMapPayload = [
        'putra' => $putraData ? [
            'id' => $putraData['model']->id,
            'status' => $putraData['model']->registration_status,
            'order_number' => $putraData['model']->order_number,
            'camp_plot' => $putraData['model']->camp_plot,
        ] : null,
        'putri' => $putriData ? [
            'id' => $putriData['model']->id,
            'status' => $putriData['model']->registration_status,
            'order_number' => $putriData['model']->order_number,
            'camp_plot' => $putriData['model']->camp_plot,
        ] : null,
    ];
@endphp
<script>
    function kwardaKwarcabDetail() {
        const teamMap = @json($kwardaTeamMapPayload);
        const initialTab = @json($initialTab);

        return {
            activeTab: initialTab,
            activeTeamId: teamMap[initialTab]?.id || teamMap.putra?.id || null,
            expandedId: @json($openParticipantId),
            documentGroup: @json($openDocGroup),
            participantFilter: 'semua',
            documentSummaries: @js($documentSummaries),
            assignModalOpen: false,
            assignForm: { status: 'draft', order_number: '', camp_plot: '' },
            docModalOpen: false,
            selectedDoc: null,
            previewZoom: 100,
            previewRotation: 0,

            get currentDocumentSummary() {
                const key = this.documentGroup === 'kwarcab'
                    ? 'kwarcab'
                    : (this.documentGroup === 'bindamping' ? this.activeTab + '_bindamping' : this.activeTab);
                return this.documentSummaries[key] || { total: 0, uploaded: 0, valid: 0, rejected: 0, needs_check: 0, pending: 0, lapangan_valid: 0 };
            },

            matchesParticipantFilter(slotType, hasIssue) {
                if (this.participantFilter === 'semua') return true;
                if (this.participantFilter === 'perhatian') return hasIssue;
                return slotType === this.participantFilter;
            },

            openDocuments(group) {
                this.documentGroup = group;
                this.$nextTick(() => {
                    this.$refs.documentsDialog?.focus();
                    window.refreshLucide?.();
                });
            },

            closeDocuments() {
                const group = this.documentGroup;
                this.documentGroup = null;
                const ref = group === 'kwarcab' ? 'kwarcabDocumentsButton' : (group === 'bindamping' ? 'bindampingDocumentsButton' : 'reguDocumentsButton');
                this.$nextTick(() => this.$refs[ref]?.focus());
            },

            switchTab(tab) {
                this.activeTab = tab;
                this.activeTeamId = teamMap[tab]?.id || null;
                this.participantFilter = 'semua';
                this.$nextTick(() => window.refreshLucide?.());
            },

            openParticipant(id, event) {
                this.participantTrigger = event?.currentTarget || null;
                this.expandedId = id;
                this.$nextTick(() => {
                    document.getElementById('participant-dialog-' + id)?.focus();
                    window.refreshLucide?.();
                });
            },

            closeParticipant() {
                this.expandedId = null;
                this.$nextTick(() => this.participantTrigger?.focus());
            },

            openDocModal(doc) {
                this.previewTrigger = document.activeElement;
                this.selectedDoc = doc;
                this.previewZoom = 100;
                this.previewRotation = 0;
                this.docModalOpen = true;
                this.$nextTick(() => {
                    this.$refs.previewDialog?.focus();
                    window.refreshLucide?.();
                });
            },

            closeDocModal() {
                this.docModalOpen = false;
                this.$nextTick(() => this.previewTrigger?.focus());
            },

            openAssignModal() {
                const t = teamMap[this.activeTab];
                if (!t) return;
                this.activeTeamId = t.id;
                this.assignForm = {
                    status: t.status || 'draft',
                    order_number: t.order_number || '',
                    camp_plot: t.camp_plot || '',
                };
                this.assignModalOpen = true;
                this.$nextTick(() => {
                    document.getElementById('input-camp-plot')?.focus();
                    window.refreshLucide?.();
                });
            }
        };
    }
</script>
@endpush
