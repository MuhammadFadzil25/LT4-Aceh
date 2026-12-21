<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Piagam Digital · {{ $kwarcabTitle }} {{ ucfirst($team->gender) }}</title>
    <style>
        @page { size: A4 landscape; margin: 10mm; }
        body { font-family: Arial, Helvetica, sans-serif; color: #1E293B; background: #FAF8F5; margin: 0; padding: 20px; }
        .toolbar { max-width: 960px; margin: 0 auto 14px; display: flex; justify-content: space-between; align-items: center; }
        .btn { display: inline-flex; padding: 9px 18px; border-radius: 999px; font-size: 12px; font-weight: 700; text-decoration: none; cursor: pointer; border: 0; }
        .btn-brown { background: #4A2C1D; color: #FFFFFF; }
        .btn-outline { background: #FFFFFF; color: #4A2C1D; border: 1px solid #DFD2C5; }
        .cert { max-width: 960px; margin: 0 auto 24px; background: #FFFFFF; border: 8px solid #4A2C1D; outline: 3px solid #D97706; outline-offset: -14px; padding: 38px 48px; text-align: center; break-after: page; position: relative; }
        @media print {
            body { background: #FFFFFF; padding: 0; }
            .toolbar { display: none !important; }
            .cert { margin-bottom: 0; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="javascript:history.back()" class="btn btn-outline">← Kembali</a>
        <button type="button" onclick="window.print()" class="btn btn-brown">Cetak Semua Piagam ({{ $recipients->count() }})</button>
    </div>

    @foreach ($recipients as $rec)
        <div class="cert">
            <div style="display:flex; justify-content:center; align-items:center; gap:16px;">
                <img src="{{ asset('images/logos/logo-kwarnas-pramuka.png') }}" alt="Kwarnas" style="height:48px;">
                <img src="{{ asset('images/logos/logo-gerakan-pramuka-tunas-kelapa.svg') }}" alt="Tunas Kelapa" style="height:52px;">
            </div>

            <p style="margin:14px 0 4px; font-size:12px; font-weight:800; letter-spacing:0.2em; color:#B45309; text-transform:uppercase;">
                Kwartir Daerah Gerakan Pramuka Aceh
            </p>
            <h1 style="margin:0; font-size:32px; color:#4A2C1D; letter-spacing:0.06em;">PIAGAM PENGHARGAAN</h1>
            <p style="margin:4px 0 18px; font-size:12px; color:#64748B;">Nomor Verifikasi: {{ $verificationCode }} · {{ $rec['number'] }}</p>

            <p style="font-size:13px; margin:0;">Diberikan dengan bangga kepada:</p>
            <h2 style="margin:10px 0 4px; font-size:28px; color:#1E293B; border-bottom:2px solid #D97706; display:inline-block; padding:0 24px 6px;">
                {{ $rec['name'] }}
            </h2>
            <p style="margin:8px 0 0; font-size:14px; font-weight:700; color:#4A2C1D;">
                {{ $rec['role'] }} · {{ $kwarcabTitle }} ({{ $team->school_name ?: '-' }})
            </p>

            <p style="max-width:720px; margin:16px auto 0; font-size:13px; line-height:1.6; color:#334155;">
                Telah berpartisipasi aktif dan menjunjung tinggi Tri Satya serta Dasa Darma Pramuka pada
                <strong>{{ $event->name }}</strong> di {{ $event->location }} pada tanggal 4–7 April 2027.
            </p>

            @if (! empty($achievements))
                <p style="margin:12px auto 0; font-size:12px; font-weight:700; color:#15803D;">
                    Capaian Prestasi Regu: {{ implode(' · ', array_slice($achievements, 0, 4)) }}
                </p>
            @endif

            <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-top:28px; text-align:left; font-size:12px;">
                <div style="display:flex; align-items:center; gap:10px;">
                    <svg width="52" height="52" viewBox="0 0 9 9" style="border:1px solid #CBD5E1; padding:3px;">
                        @foreach ($qrGrid as $rIdx => $row)
                            @foreach ($row as $cIdx => $on)
                                @if ($on)
                                    <rect x="{{ $cIdx }}" y="{{ $rIdx }}" width="1" height="1" fill="#1E293B"/>
                                @endif
                            @endforeach
                        @endforeach
                    </svg>
                    <div style="font-size:10px; color:#64748B;">
                        Scan QR / Cek di portal:<br>
                        <strong>/verifikasi/{{ $team->code }}</strong>
                    </div>
                </div>

                <div style="text-align:center; min-width:240px;">
                    <p style="margin:0 0 42px;">Saree, 7 April 2027<br><strong>Kwartir Daerah Gerakan Pramuka Aceh</strong></p>
                    <p style="margin:0; border-top:1px solid #1E293B; padding-top:4px; font-weight:700;">Panitia Pelaksana LT-IV Aceh</p>
                </div>
            </div>
        </div>
    @endforeach
</body>
</html>
