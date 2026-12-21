<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Salinan Rekap Nilai Juri · {{ $competition->code }} {{ $competition->name }}</title>
    <style>
        @page { size: A4 portrait; margin: 14mm; }
        body { font-family: Arial, Helvetica, sans-serif; color: #1E293B; background: #FAF8F5; margin: 0; padding: 24px; }
        .toolbar { max-width: 820px; margin: 0 auto 14px; display: flex; justify-content: space-between; align-items: center; }
        .btn { display: inline-flex; padding: 9px 18px; border-radius: 999px; font-size: 12px; font-weight: 700; text-decoration: none; cursor: pointer; border: 0; }
        .btn-brown { background: #4A2C1D; color: #FFFFFF; }
        .btn-outline { background: #FFFFFF; color: #4A2C1D; border: 1px solid #DFD2C5; }
        .sheet { max-width: 820px; margin: 0 auto; background: #FFFFFF; border: 2px solid #4A2C1D; border-radius: 16px; padding: 26px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 11px; }
        th, td { border: 1px solid #E2E8F0; padding: 7px 8px; text-align: left; }
        th { background: #4A2C1D; color: #FFFFFF; font-size: 10px; text-transform: uppercase; }
        @media print {
            body { background: #FFFFFF; padding: 0; }
            .toolbar { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="javascript:history.back()" class="btn btn-outline">← Kembali</a>
        <button type="button" onclick="window.print()" class="btn btn-brown">Cetak Salinan Rekap Nilai (PDF)</button>
    </div>

    <div class="sheet">
        <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:3px solid #4A2C1D; padding-bottom:12px;">
            <div>
                <h1 style="margin:0; font-size:16px; color:#4A2C1D;">SALINAN ARSIP PENILAIAN PRIBADI DEWAN JURI</h1>
                <p style="margin:4px 0 0; font-size:12px;">
                    <strong>{{ $competition->code }} — {{ $competition->name }}</strong> · {{ $assignment->initial_label }} ({{ $assignment->user?->name }})
                </p>
                <p style="margin:2px 0 0; font-size:11px; color:#64748B;">
                    {{ $event->name }} · Pos: {{ $competition->location_post }} · Dicetak {{ now()->timezone('Asia/Jakarta')->translatedFormat('d M Y · H:i') }} WIB
                </p>
            </div>
            <div style="text-align:center;">
                <svg width="54" height="54" viewBox="0 0 9 9" style="border:1px solid #CBD5E1; padding:3px;">
                    @foreach ($qrGrid as $rIdx => $row)
                        @foreach ($row as $cIdx => $on)
                            @if ($on)
                                <rect x="{{ $cIdx }}" y="{{ $rIdx }}" width="1" height="1" fill="#1E293B"/>
                            @endif
                        @endforeach
                    @endforeach
                </svg>
                <div style="font-size:9px; font-weight:700; color:#4A2C1D;">{{ $verificationCode }}</div>
            </div>
        </div>

        @foreach (['putra' => 'Regu Putra', 'putri' => 'Regu Putri'] as $gk => $gl)
            <h3 style="margin:18px 0 6px; font-size:13px; color:#4A2C1D;">{{ $gl }} — Daftar Skor Tercatat</h3>
            <table>
                <thead>
                    <tr>
                        <th>Kode Regu</th>
                        @foreach ($criteria as $c)
                            <th>{{ $c->name }}</th>
                        @endforeach
                        <th>Penalti</th>
                        <th>Skor Terbobot</th>
                        <th>Status &amp; Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($teamsByGender[$gk] as $t)
                        @php
                            $sc = $scoresByTeam->get($t->id);
                        @endphp
                        <tr>
                            <td><strong>{{ $t->code }}</strong></td>
                            @foreach ($criteria as $c)
                                @php
                                    $item = $sc?->items?->firstWhere('rubric_criteria_id', $c->id);
                                @endphp
                                <td>{{ $item ? number_format((float) $item->raw_value, 1) : '-' }}</td>
                            @endforeach
                            <td>{{ $sc ? ($sc->is_disqualified ? 'DQ' : ($sc->penalty_points > 0 ? '-' . $sc->penalty_points : '0')) : '-' }}</td>
                            <td><strong>{{ $sc && $sc->weighted_total !== null ? number_format((float) $sc->weighted_total, 2) : '-' }}</strong></td>
                            <td>{{ $sc ? strtoupper($sc->status) . ($sc->submitted_at ? ' · ' . $sc->submitted_at->timezone('Asia/Jakarta')->format('H:i') . ' WIB' : '') : 'Belum Dinilai' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach

        <div style="margin-top:24px; display:flex; justify-content:space-between; align-items:flex-end; font-size:11px;">
            <p style="margin:0; color:#64748B; max-width:480px;">
                Dokumen ini hanya menampilkan rekap penilaian pribadi {{ $assignment->initial_label }} pada sistem anti-bias Kode Regu dan tidak memuat nilai dari anggota panel juri lainnya.
            </p>
            <div style="text-align:center; min-width:210px;">
                <div style="font-weight:700; color:#4A2C1D;">Tanda Tangan Dewan Juri</div>
                <div style="height:44px;"></div>
                <div style="font-weight:700;">{{ $assignment->user?->name }}</div>
                <div style="font-size:10px; color:#64748B;">{{ $assignment->user?->identity_number ?: $assignment->initial_label }}</div>
            </div>
        </div>
    </div>
</body>
</html>
