@php
    $s1Valid = $doc['stage1_status'] === 'valid';
    $s1Tolak = $doc['stage1_status'] === 'tolak';
    $s2Sesuai = $doc['stage2_status'] === 'sesuai_fisik';
    $s2Tolak = $doc['stage2_status'] === 'tidak_sesuai';
    $hasFile = $doc['file_info']['uploaded'] ?? false;
    $canVerify = ($canManageAdmin ?? (auth()->user()?->hasKwardaPermission('kelola_administrasi') ?? false)) && $hasFile;
    $canVerifyS1 = $canVerify && ! $s1Valid;
    $canVerifyS2 = $canVerify && $s1Valid && ! $s2Sesuai;
    $activeTabKey = $tabKey ?? 'putra';
    $verifyUrl = route('panitia.administrasi.document.verify', $doc['id']);

    $previewPayload = [
        'id' => $doc['id'],
        'doc_label' => $doc['doc_label'],
        'owner_name' => $ownerName,
        'owner_sub' => $ownerSub,
        'view_url' => $doc['view_url'],
        'download_url' => $doc['download_url'],
        'is_image' => $doc['file_info']['is_image'] ?? false,
        'size_label' => $doc['file_info']['size_label'] ?? '-',
        'stage1_status' => $doc['stage1_status'],
        'stage1_note' => $doc['stage1_note'],
        'stage1_verifier_name' => $doc['stage1_verifier_name'],
        'stage2_status' => $doc['stage2_status'],
        'stage2_note' => $doc['stage2_note'],
        'stage2_verifier_name' => $doc['stage2_verifier_name'],
        'verify_url' => $verifyUrl,
        'tab_key' => $activeTabKey,
        'can_verify_s1' => $canVerifyS1,
        'can_verify_s2' => $canVerifyS2,
        'photoOnly' => false,
    ];
@endphp

<tr class="transition hover:bg-[#FAF8F5]/70">
    {{-- Kolom 1: Nama Dokumen --}}
    <td class="px-5 py-3.5 align-top">
        <p class="font-bold text-[#1E293B]">{{ $doc['doc_label'] }}</p>
        @if (! $hasFile)
            <p class="mt-0.5 text-[11px] font-semibold text-amber-700">Berkas belum diunggah</p>
        @elseif ($s1Tolak && ! empty($doc['stage1_note']))
            <p class="mt-0.5 text-[11px] font-medium text-red-700">Catatan berkas: {{ $doc['stage1_note'] }}</p>
        @elseif ($s2Tolak && ! empty($doc['stage2_note']))
            <p class="mt-0.5 text-[11px] font-medium text-red-700">Catatan lapangan: {{ $doc['stage2_note'] }}</p>
        @elseif (! empty($doc['original_filename']))
            <p class="mt-0.5 max-w-xs truncate text-[11px] text-slate-400">{{ $doc['original_filename'] }} · {{ $doc['file_info']['size_label'] ?? '-' }}</p>
        @endif
    </td>

    {{-- Kolom 2: Validasi Berkas (Tombol Langsung di Baris) --}}
    <td class="px-4 py-3.5 align-top">
        @if (! $hasFile)
            <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-500">Belum diunggah</span>
        @elseif ($canVerifyS1)
            <div class="flex flex-col items-start gap-1.5">
                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $s1Tolak ? 'bg-red-50 text-red-700 ring-1 ring-red-200' : 'bg-amber-50 text-[#B45309] ring-1 ring-amber-200' }}">
                    {{ $s1Tolak ? 'Ditolak' : 'Menunggu' }}
                </span>
                <div class="flex flex-wrap items-center gap-1.5">
                    <form method="POST" action="{{ $verifyUrl }}" class="inline">
                        @csrf
                        <input type="hidden" name="stage" value="berkas">
                        <input type="hidden" name="decision" value="valid">
                        <input type="hidden" name="tab" value="{{ $activeTabKey }}">
                        <button type="submit" class="inline-flex h-7 items-center rounded-lg bg-[#15803D] px-2.5 text-[11px] font-bold text-white transition hover:brightness-110">
                            Valid
                        </button>
                    </form>
                    <form method="POST" action="{{ $verifyUrl }}" class="inline"
                          @submit.prevent="lt4RejectPrompt($event, 'note', { title: 'Tolak Berkas?', placeholder: 'Tuliskan alasan penolakan berkas...' })">
                        @csrf
                        <input type="hidden" name="stage" value="berkas">
                        <input type="hidden" name="decision" value="tolak">
                        <input type="hidden" name="tab" value="{{ $activeTabKey }}">
                        <input type="hidden" name="note" value="">
                        <button type="submit" class="inline-flex h-7 items-center rounded-lg border border-red-200 bg-red-50 px-2.5 text-[11px] font-bold text-red-700 transition hover:bg-red-100">
                            Tolak
                        </button>
                    </form>
                </div>
                @if ($doc['stage1_verifier_name'])
                    <p class="text-[10px] font-medium text-slate-500">{{ $doc['stage1_verifier_name'] }}</p>
                @endif
            </div>
        @else
            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $s1Valid ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200' : ($s1Tolak ? 'bg-red-50 text-red-700 ring-1 ring-red-200' : 'bg-amber-50 text-[#B45309] ring-1 ring-amber-200') }}">
                {{ $s1Valid ? 'Valid' : ($s1Tolak ? 'Ditolak' : 'Menunggu') }}
            </span>
            @if ($doc['stage1_verifier_name'])
                <p class="mt-1 text-[11px] font-medium text-slate-600">{{ $doc['stage1_verifier_name'] }}</p>
                @if ($doc['stage1_verified_at'])
                    <p class="text-[10px] text-slate-400">{{ $doc['stage1_verified_at'] }}</p>
                @endif
            @endif
            @if ($isAdminOverride && $s1Valid)
                <form method="POST" action="{{ $verifyUrl }}"
                      @submit.prevent="lt4RejectPrompt($event, 'note', { title: 'Batalkan Validasi?', placeholder: 'Tuliskan alasan perubahan...' })" class="mt-1.5">
                    @csrf
                    <input type="hidden" name="stage" value="berkas">
                    <input type="hidden" name="decision" value="tolak">
                    <input type="hidden" name="tab" value="{{ $activeTabKey }}">
                    <input type="hidden" name="note" value="">
                    <button type="submit" class="text-[10px] font-bold text-[#B45309] underline">Override</button>
                </form>
            @endif
        @endif
    </td>

    {{-- Kolom 3: Validasi Lapangan (Tombol Langsung di Baris) --}}
    <td class="px-4 py-3.5 align-top">
        @if (! $hasFile || ! $s1Valid)
            <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-500">Menunggu Berkas</span>
        @elseif ($canVerifyS2)
            <div class="flex flex-col items-start gap-1.5">
                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $s2Tolak ? 'bg-red-50 text-red-700 ring-1 ring-red-200' : 'bg-amber-50 text-[#B45309] ring-1 ring-amber-200' }}">
                    {{ $s2Tolak ? 'Ditolak' : 'Menunggu' }}
                </span>
                <div class="flex flex-wrap items-center gap-1.5">
                    <form method="POST" action="{{ $verifyUrl }}" class="inline">
                        @csrf
                        <input type="hidden" name="stage" value="lapangan">
                        <input type="hidden" name="decision" value="sesuai_fisik">
                        <input type="hidden" name="tab" value="{{ $activeTabKey }}">
                        <button type="submit" class="inline-flex h-7 items-center rounded-lg bg-[#15803D] px-2.5 text-[11px] font-bold text-white transition hover:brightness-110">
                            Sesuai
                        </button>
                    </form>
                    <form method="POST" action="{{ $verifyUrl }}" class="inline"
                          @submit.prevent="lt4RejectPrompt($event, 'note', { title: 'Tolak Fisik Hari-H?', placeholder: 'Tuliskan alasan ketidaksesuaian fisik...' })">
                        @csrf
                        <input type="hidden" name="stage" value="lapangan">
                        <input type="hidden" name="decision" value="tidak_sesuai">
                        <input type="hidden" name="tab" value="{{ $activeTabKey }}">
                        <input type="hidden" name="note" value="">
                        <button type="submit" class="inline-flex h-7 items-center rounded-lg border border-red-200 bg-red-50 px-2.5 text-[11px] font-bold text-red-700 transition hover:bg-red-100">
                            Tolak
                        </button>
                    </form>
                </div>
                @if ($doc['stage2_verifier_name'])
                    <p class="text-[10px] font-medium text-slate-500">{{ $doc['stage2_verifier_name'] }}</p>
                @endif
            </div>
        @else
            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $s2Sesuai ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200' : ($s2Tolak ? 'bg-red-50 text-red-700 ring-1 ring-red-200' : 'bg-amber-50 text-[#B45309] ring-1 ring-amber-200') }}">
                {{ $s2Sesuai ? 'Sesuai Fisik' : ($s2Tolak ? 'Ditolak' : 'Menunggu') }}
            </span>
            @if ($doc['stage2_verifier_name'])
                <p class="mt-1 text-[11px] font-medium text-slate-600">{{ $doc['stage2_verifier_name'] }}</p>
                @if ($doc['stage2_verified_at'])
                    <p class="text-[10px] text-slate-400">{{ $doc['stage2_verified_at'] }}</p>
                @endif
            @endif
            @if ($isAdminOverride && $s2Sesuai)
                <form method="POST" action="{{ $verifyUrl }}"
                      @submit.prevent="lt4RejectPrompt($event, 'note', { title: 'Batalkan Validasi Fisik?', placeholder: 'Tuliskan alasan perubahan...' })" class="mt-1.5">
                    @csrf
                    <input type="hidden" name="stage" value="lapangan">
                    <input type="hidden" name="decision" value="tidak_sesuai">
                    <input type="hidden" name="tab" value="{{ $activeTabKey }}">
                    <input type="hidden" name="note" value="">
                    <button type="submit" class="text-[10px] font-bold text-[#B45309] underline">Override</button>
                </form>
            @endif
        @endif
    </td>

    {{-- Kolom 4: Dokumen (Pratinjau + Unduh + Status Kunci) --}}
    <td class="px-5 py-3.5 text-right align-top">
        @if ($hasFile)
            <div class="flex flex-wrap items-center justify-end gap-1.5">
                <button type="button"
                    @click="openDocModal({{ Js::from($previewPayload) }})"
                    class="inline-flex h-8 items-center gap-1 rounded-lg bg-[#4A2C1D] px-3 text-[11px] font-bold text-[#FCD34D] transition hover:bg-[#3B2114]">
                    Lihat
                </button>
                <a href="{{ $doc['download_url'] }}"
                    class="inline-flex h-8 items-center gap-1 rounded-lg border border-black/15 bg-white px-2.5 text-[11px] font-bold text-[#4A2C1D] transition hover:bg-[#FAF8F5]">
                    Unduh
                </a>
            </div>
            @if ($s1Valid && $s2Sesuai)
                <p class="mt-1.5 text-[10px] font-bold text-[#15803D]">✓ Terkunci</p>
            @endif
        @else
            <span class="text-[11px] font-semibold text-slate-400">Belum ada file</span>
        @endif
    </td>
</tr>
