@php
    $isValid = $doc['status'] === 'valid';
    $isRejected = $doc['status'] === 'tolak';
    $hasFile = ! empty($doc['file_path']);
    $canUpload = ! $isValid && (($editable ?? false) || $isRejected);
    $stage2Status = $doc['stage2_status'] ?? 'belum_cek';
    $stage2Ok = $stage2Status === 'sesuai_fisik';
    $stage2Bad = $stage2Status === 'tidak_sesuai';
    $docPreviewData = [
        'doc_label' => $doc['doc_label'],
        'owner_name' => $ownerName,
        'view_url' => $doc['view_url'],
        'download_url' => $doc['download_url'],
        'is_image' => $doc['file_info']['is_image'] ?? false,
        'size_label' => $doc['file_info']['size_label'] ?? '-',
        'status' => $doc['status'],
    ];
@endphp

<tr class="transition {{ $isRejected || $stage2Bad ? 'bg-red-50/40' : 'hover:bg-[#FAF8F5]/70' }}">
    <td class="px-5 py-3.5">
        <p class="font-bold text-[#1E293B]">{{ $doc['doc_label'] }}</p>
        <p class="mt-0.5 text-[11px] font-medium {{ $hasFile ? 'text-slate-500' : 'text-amber-700' }}">
            {{ $doc['file_info']['size_label'] ?? 'Belum diunggah' }}
        </p>
        @if ($doc['note'])
            <p class="mt-1 text-[11px] font-semibold text-red-600">{{ $doc['note'] }}</p>
        @endif
        @if (! empty($doc['stage2_note']) && $stage2Bad)
            <p class="mt-0.5 text-[11px] font-semibold text-red-600">{{ $doc['stage2_note'] }}</p>
        @endif
    </td>

    <td class="px-4 py-3.5">
        <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $isValid ? 'bg-emerald-50 text-[#15803D] ring-1 ring-emerald-200' : ($isRejected ? 'bg-red-50 text-red-700 ring-1 ring-red-200' : ($hasFile ? 'bg-amber-50 text-[#B45309]' : 'bg-slate-100 text-slate-500')) }}">
            {{ $isValid ? '✓ Valid' : ($isRejected ? '✗ Tidak Valid' : ($hasFile ? 'Menunggu' : 'Kosong')) }}
        </span>
    </td>

    <td class="px-4 py-3.5 text-[11px] text-slate-600">
        @if ($doc['verifier_name'])
            <p class="font-semibold text-[#1E293B]">{{ $doc['verifier_name'] }}</p>
            @if (! empty($doc['verified_at_label']))
                <p class="text-[10px] text-slate-400">{{ $doc['verified_at_label'] }}</p>
            @endif
        @else
            <span class="text-slate-400">—</span>
        @endif
    </td>

    <td class="px-4 py-3.5 text-[11px]">
        @if ($stage2Ok)
            <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 font-bold text-[#15803D] ring-1 ring-emerald-200">✓ Sesuai</span>
            @if ($doc['stage2_verifier_name'])
                <p class="mt-0.5 text-[10px] text-slate-500">{{ $doc['stage2_verifier_name'] }}</p>
            @endif
        @elseif ($stage2Bad)
            <span class="inline-flex rounded-full bg-red-50 px-2.5 py-0.5 font-bold text-red-700 ring-1 ring-red-200">✗ Tidak Sesuai</span>
            @if ($doc['stage2_verifier_name'])
                <p class="mt-0.5 text-[10px] text-slate-500">{{ $doc['stage2_verifier_name'] }}</p>
            @endif
        @else
            <span class="text-slate-400">—</span>
        @endif
    </td>

    <td class="px-5 py-3.5 text-right">
        <div class="inline-flex flex-wrap items-center justify-end gap-2">
            @if ($hasFile)
                <button
                    type="button"
                    @click="openDocModal({{ Js::from($docPreviewData) }})"
                    class="inline-flex h-8 items-center rounded-full border border-black/15 bg-white px-3 text-[11px] font-bold text-[#4A2C1D] hover:bg-[#4A2C1D] hover:text-white"
                >
                    Lihat
                </button>
            @endif

            @if ($canUpload)
                <form method="POST" action="{{ route('kwarcab.dokumen.upload', $doc['id']) }}" enctype="multipart/form-data" @submit.prevent="lt4ConfirmSubmit($event, { title: 'Unggah Berkas?', text: 'Kirim file {{ $doc['doc_label'] }} sekarang?', confirmText: 'Ya, Unggah' })" class="inline-flex items-center gap-1.5">
                    @csrf
                    <input type="hidden" name="tab" value="{{ $tabKey ?? 'putra' }}">
                    <input
                        type="file"
                        name="file"
                        required
                        accept=".pdf,.jpg,.jpeg,.png,.webp"
                        onchange="window.lt4CompressFileInput?.(this)"
                        class="w-36 rounded-lg border border-black/10 bg-[#FAF8F5] p-1 text-[10px] font-semibold text-slate-600 file:mr-1.5 file:rounded file:border-0 file:bg-[#4A2C1D] file:px-2 file:py-0.5 file:text-[10px] file:font-bold file:text-white"
                    >
                    <button type="submit" class="inline-flex h-8 items-center rounded-full {{ $isRejected ? 'bg-red-600' : 'bg-[#4A2C1D]' }} px-3 text-[11px] font-bold text-white hover:brightness-110">
                        {{ $isRejected ? 'Perbaiki' : 'Unggah' }}
                    </button>
                </form>
            @endif
        </div>
    </td>
</tr>
