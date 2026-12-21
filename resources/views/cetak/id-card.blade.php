<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak ID Card · {{ $kwarcabTitle }} {{ $team->gender === 'putra' ? 'Putra' : 'Putri' }}</title>
    <style>
        @page { size: A4 portrait; margin: 10mm; }
        body { font-family: Arial, Helvetica, sans-serif; background: #FAF8F5; color: #1E293B; margin: 0; padding: 20px; }
        .toolbar { max-width: 820px; margin: 0 auto 14px; display: flex; justify-content: space-between; align-items: center; }
        .btn { display: inline-flex; align-items: center; padding: 9px 18px; border-radius: 999px; font-size: 12px; font-weight: 700; text-decoration: none; cursor: pointer; border: 0; }
        .btn-brown { background: #4A2C1D; color: #FFFFFF; }
        .btn-outline { background: #FFFFFF; color: #4A2C1D; border: 1px solid #DFD2C5; }
        .grid { max-width: 820px; margin: 0 auto; display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
        .id-card { background: #FFFFFF; border: 2px solid #4A2C1D; border-radius: 16px; overflow: hidden; break-inside: avoid; display: flex; flex-direction: column; }
        .card-head { background: linear-gradient(120deg, #3B2114, #4A2C1D); color: #FFFFFF; padding: 10px 14px; display: flex; align-items: center; justify-content: space-between; }
        .card-body { padding: 14px; display: flex; gap: 12px; align-items: center; }
        .photo { width: 72px; height: 88px; border-radius: 10px; object-fit: cover; border: 2px solid #D97706; background: #FAF8F5; flex-shrink: 0; }
        .role-pill { display: inline-block; font-size: 9px; font-weight: 800; padding: 3px 8px; border-radius: 999px; letter-spacing: 0.05em; }
        .bg-amber { background: #F59E0B; color: #24130A; }
        .bg-brown { background: #4A2C1D; color: #FCD34D; }
        .card-foot { background: #FAF8F5; border-top: 1px solid #E7DDD3; padding: 8px 14px; display: flex; justify-content: space-between; align-items: center; font-size: 10px; font-weight: 700; color: #7A523B; }
        @media print {
            body { background: #FFFFFF; padding: 0; }
            .toolbar { display: none !important; }
            .grid { gap: 10px; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="javascript:history.back()" class="btn btn-outline">← Kembali</a>
        <button type="button" onclick="window.print()" class="btn btn-brown">Cetak Semua ID Card ({{ $cards->count() }})</button>
    </div>

    <div class="grid">
        @foreach ($cards as $card)
            <div class="id-card">
                <div class="card-head">
                    <div>
                        <div style="font-size: 11px; font-weight: 800; color: #FCD34D;">LT-IV KWARDA ACEH 2027</div>
                        <div style="font-size: 10px; color: #FDE68A;">Seulawah Scout Camp · Saree</div>
                    </div>
                    <img src="{{ asset('images/logos/logo-gerakan-pramuka-tunas-kelapa.svg') }}" alt="Logo" style="width: 24px; height: 24px;">
                </div>

                <div class="card-body">
                    <img src="{{ $card['photo'] }}" alt="{{ $card['name'] }}" class="photo">
                    <div style="min-width: 0; flex: 1;">
                        <span class="role-pill {{ str_contains($card['badge_cls'], 'F59E0B') || str_contains($card['badge_cls'], 'amber') ? 'bg-amber' : 'bg-brown' }}">
                            {{ $card['role'] }}
                        </span>
                        <div style="font-size: 14px; font-weight: 800; color: #1E293B; margin-top: 6px;">{{ $card['name'] }}</div>
                        <div style="font-size: 11px; font-weight: 700; color: #4A2C1D; margin-top: 2px;">{{ $kwarcabTitle }}</div>
                        <div style="font-size: 10px; color: #64748B; margin-top: 2px;">{{ $card['sub'] }}</div>
                        <div style="font-size: 11px; font-family: monospace; font-weight: 700; color: #B45309; margin-top: 6px;">{{ $card['number'] }}</div>
                    </div>
                    <svg width="48" height="48" viewBox="0 0 9 9" style="border: 1px solid #E2E8F0; padding: 3px; flex-shrink: 0;">
                        @foreach ($card['qr'] as $rIdx => $row)
                            @foreach ($row as $cIdx => $on)
                                @if ($on)
                                    <rect x="{{ $cIdx }}" y="{{ $rIdx }}" width="1" height="1" fill="#1E293B"/>
                                @endif
                            @endforeach
                        @endforeach
                    </svg>
                </div>

                <div class="card-foot">
                    <span>Regu {{ $team->gender === 'putra' ? 'Putra' : 'Putri' }} · {{ $team->camp_plot ?: 'Kapling -' }}</span>
                    <span>Kode {{ $team->code }}</span>
                </div>
            </div>
        @endforeach
    </div>
</body>
</html>
