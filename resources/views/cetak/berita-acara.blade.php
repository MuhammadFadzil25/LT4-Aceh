<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Berita Acara Hasil Lomba · {{ $competition->code }} {{ $competition->name }}</title>
    <style>
        @page { size: A4 portrait; margin: 14mm; }
        body { font-family: Arial, Helvetica, sans-serif; color: #1E293B; background: #FAF8F5; margin: 0; padding: 24px; }
        .sheet { max-width: 820px; margin: 0 auto; background: #FFFFFF; border: 2px solid #4A2C1D; border-radius: 16px; padding: 28px; }
        .toolbar { max-width: 820px; margin: 0 auto 14px; display: flex; justify-content: space-between; align-items: center; }
        .btn { display: inline-flex; padding: 9px 18px; border-radius: 999px; font-size: 12px; font-weight: 700; text-decoration: none; cursor: pointer; border: 0; }
        .btn-brown { background: #4A2C1D; color: #FFFFFF; }
        .btn-outline { background: #FFFFFF; color: #4A2C1D; border: 1px solid #DFD2C5; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 11px; }
        th, td { border: 1px solid #E2E8F0; padding: 7px 9px; text-align: left; }
        th { background: #4A2C1D; color: #FFFFFF; text-transform: uppercase; font-size: 10px; }
        .sigs { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 24px; }
        .sig-box { border: 1px solid #E7DDD3; border-radius: 10px; padding: 10px; text-align: center; font-size: 11px; background: #FAF8F5; }
        .sig-img { height: 48px; object-fit: contain; margin: 6px auto; display: block; }
        @media print {
            body { background: #FFFFFF; padding: 0; }
            .toolbar { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="javascript:history.back()" class="btn btn-outline">← Kembali</a>
        <button type="button" onclick="window.print()" class="btn btn-brown">Cetak Berita Acara (PDF)</button>
    </div>

    <div class="sheet">
        <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:3px solid #4A2C1D; padding-bottom:12px;">
            <div>
                <h1 style="margin:0; font-size:17px; color:#4A2C1D;">BERITA ACARA HASIL PENILAIAN MATA LOMBA LT-IV ACEH</h1>
                <p style="margin:4px 0 0; font-size:12px;">
                    <strong>{{ $competition->code }} — {{ $competition->name }}</strong> · Hari ke-{{ $competition->day_number }} · Pos: {{ $competition->location_post }}
                </p>
                <p style="margin:2px 0 0; font-size:11px; color:#64748B;">{{ $event->name }} · {{ $event->location }}</p>
            </div>
            <div style="text-align:center;">
                <svg width="56" height="56" viewBox="0 0 9 9" style="border:1px solid #CBD5E1; padding:3px;">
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
            <h3 style="margin:18px 0 6px; font-size:13px; color:#4A2C1D;">Hasil Penilaian — {{ $gl }}</h3>
            <table>
                <thead>
                    <tr>
                        <th>Peringkat</th>
                        <th>Kode Regu</th>
                        <th>Kontingen</th>
                        @foreach ($compData['judges'] ?? [] as $j)
                            <th>{{ $j['label'] }}</th>
                        @endforeach
                        <th>Penalti</th>
                        <th>Skor Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($compData['standings'][$gk] ?? [] as $row)
                        <tr>
                            <td><strong>{{ $row['is_disqualified'] ? 'DQ' : ($row['rank'] ? '#' . $row['rank'] : '-') }}</strong></td>
                            <td>{{ $row['team_code'] }}</td>
                            <td><strong>{{ $row['display_name'] }}</strong> ({{ $row['team_name'] }})</td>
                            @foreach ($row['judge_cells'] as $cell)
                                <td>{{ $cell['display'] }}</td>
                            @endforeach
                            <td>{{ $row['total_penalty'] > 0 ? '-' . $row['total_penalty'] : '0' }}</td>
                            <td><strong>{{ $row['public_final_score'] !== null ? number_format($row['public_final_score'], 2) : 'Belum Lengkap' }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach

        <h3 style="margin:20px 0 6px; font-size:13px; color:#4A2C1D;">Pengesahan Dewan Juri Bertugas</h3>
        <div class="sigs">
            @foreach ($judges as $j)
                @php
                    $sampleSig = collect($compData['standings']['putra'] ?? [])->flatMap->judge_cells->where('judge_index', $j->judge_index)->pluck('signature_data')->filter()->first();
                @endphp
                <div class="sig-box">
                    <div style="font-weight:700; color:#B45309;">{{ $j->initial_label }}</div>
                    @if ($sampleSig)
                        <img src="{{ $sampleSig }}" alt="Tanda Tangan" class="sig-img">
                    @else
                        <div style="height:48px; line-height:48px; color:#94A3B8; font-size:10px;">(Terverifikasi Sistem)</div>
                    @endif
                    <div style="font-weight:700; color:#1E293B;">{{ $j->user?->name }}</div>
                    <div style="font-size:10px; color:#64748B;">{{ $j->user?->identity_number }}</div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
