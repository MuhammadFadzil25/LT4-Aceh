<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bukti Pendaftaran · {{ $kwarcabTitle }} {{ $team->gender === 'putra' ? 'Putra' : 'Putri' }}</title>
    <style>
        @page { size: A4 portrait; margin: 14mm; }
        body { font-family: Arial, Helvetica, sans-serif; color: #1E293B; background: #FAF8F5; margin: 0; padding: 24px; }
        .sheet { max-width: 820px; margin: 0 auto; background: #FFFFFF; border: 1px solid #E7DDD3; border-radius: 16px; padding: 28px; box-shadow: 0 10px 30px rgba(36, 19, 10, 0.08); }
        .toolbar { max-width: 820px; margin: 0 auto 14px; display: flex; justify-content: space-between; align-items: center; gap: 12px; }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; border-radius: 999px; font-size: 12px; font-weight: 700; text-decoration: none; cursor: pointer; border: 0; }
        .btn-brown { background: #4A2C1D; color: #FFFFFF; }
        .btn-outline { background: #FFFFFF; color: #4A2C1D; border: 1px solid #DFD2C5; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #4A2C1D; padding-bottom: 14px; gap: 16px; }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand img { width: 52px; height: 52px; object-fit: contain; }
        h1 { margin: 0; font-size: 18px; color: #4A2C1D; }
        .sub { margin: 2px 0 0; font-size: 12px; color: #64748B; }
        .qr-box { text-align: center; }
        .qr-svg { width: 64px; height: 64px; border: 1px solid #E2E8F0; padding: 4px; background: #FFF; }
        .meta-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin: 18px 0; }
        .meta-card { background: #FAF8F5; border: 1px solid #EAE0D5; border-radius: 10px; padding: 10px 14px; font-size: 12px; }
        .meta-card strong { display: block; color: #4A2C1D; font-size: 13px; margin-top: 2px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 12px; }
        th, td { border: 1px solid #E2E8F0; padding: 8px 10px; text-align: left; }
        th { background: #4A2C1D; color: #FFFFFF; font-size: 11px; text-transform: uppercase; letter-spacing: 0.04em; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 10px; font-weight: 700; }
        .badge-ok { background: #DCFCE7; color: #166534; }
        .badge-wait { background: #FEF3C7; color: #92400E; }
        .badge-err { background: #FEE2E2; color: #991B1B; }
        .footer { display: flex; justify-content: space-between; align-items: flex-end; margin-top: 26px; font-size: 12px; }
        @media print {
            body { background: #FFFFFF; padding: 0; }
            .toolbar { display: none !important; }
            .sheet { box-shadow: none; border: 0; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="javascript:history.back()" class="btn btn-outline">← Kembali ke Dashboard</a>
        <button type="button" onclick="window.print()" class="btn btn-brown">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        <div class="header">
            <div class="brand">
                <img src="{{ asset('images/logos/logo-gerakan-pramuka-tunas-kelapa.svg') }}" alt="Tunas Kelapa">
                <div>
                    <h1>TANDA BUKTI PENDAFTARAN KONTINGEN LT-IV ACEH</h1>
                    <p class="sub">{{ $event->name }} · {{ $event->location }}</p>
                    <p class="sub">Tanggal Kegiatan: 4–7 April 2027 · Kode Regu: <strong>{{ $team->code }}</strong></p>
                </div>
            </div>
            <div class="qr-box">
                <svg class="qr-svg" viewBox="0 0 9 9" xmlns="http://www.w3.org/2000/svg">
                    @foreach ($qrGrid as $rIdx => $row)
                        @foreach ($row as $cIdx => $on)
                            @if ($on)
                                <rect x="{{ $cIdx }}" y="{{ $rIdx }}" width="1" height="1" fill="#1E293B"/>
                            @endif
                        @endforeach
                    @endforeach
                </svg>
                <div style="font-size: 9px; font-weight: 700; color: #4A2C1D; margin-top: 3px;">{{ $verificationCode }}</div>
            </div>
        </div>

        <div class="meta-grid">
            <div class="meta-card">
                Kwartir Cabang &amp; Kategori Regu
                <strong>{{ $kwarcabTitle }} · Regu {{ $team->gender === 'putra' ? 'Putra' : 'Putri' }} ({{ $team->name }})</strong>
            </div>
            <div class="meta-card">
                Asal Gugusdepan / Sekolah
                <strong>{{ $team->school_name ?: 'Belum diisi' }}</strong>
            </div>
            <div class="meta-card">
                Pembina Pendamping (Bindamping)
                <strong>{{ $team->advisor?->full_name ?: 'Belum diisi' }} ({{ $team->advisor?->qualification ?? '-' }})</strong>
            </div>
            <div class="meta-card">
                Nomor Urut, Kapling &amp; Status
                <strong>No. Urut {{ $team->order_number ? '#' . str_pad($team->order_number, 2, '0', STR_PAD_LEFT) : 'Menunggu' }} · {{ $team->camp_plot ?: 'Menunggu Kapling' }}</strong>
            </div>
        </div>

        <h3 style="font-size: 13px; color: #4A2C1D; margin-bottom: 6px;">Daftar Peserta Regu (8 Inti PINRU + 2 Cadangan)</h3>
        <table>
            <thead>
                <tr>
                    <th>Slot</th>
                    <th>No. Peserta</th>
                    <th>Nama Lengkap</th>
                    <th>Tanggal Lahir</th>
                    <th>NISN</th>
                    <th>Status Berkas</th>
                    <th>Status Lapangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($participants as $p)
                    <tr>
                        <td>{{ $p->is_pinru ? 'PINRU (1)' : ($p->slot_type === 'cadangan' ? 'Cadangan ' . ($p->slot_number - 6) : 'Inti ' . $p->slot_number) }}</td>
                        <td>{{ $p->participant_number ?: '-' }}</td>
                        <td><strong>{{ $p->full_name }}</strong></td>
                        <td>{{ $p->birth_date?->translatedFormat('d M Y') ?? '-' }}</td>
                        <td>{{ $p->nisn ?: '-' }}</td>
                        <td>
                            <span class="badge {{ $p->stage1_status === 'sah' ? 'badge-ok' : ($p->stage1_status === 'ditolak' ? 'badge-err' : 'badge-wait') }}">
                                {{ $p->stage1_status === 'sah' ? 'Sah Berkas' : ($p->stage1_status === 'ditolak' ? 'Perlu Perbaikan' : 'Menunggu') }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $p->stage2_status === 'sah_fisik' ? 'badge-ok' : ($p->stage2_status === 'tidak_sesuai' ? 'badge-err' : 'badge-wait') }}">
                                {{ $p->stage2_status === 'sah_fisik' ? 'Sah Fisik' : ($p->stage2_status === 'tidak_sesuai' ? 'Tidak Sesuai' : 'Cek Hari-H') }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: #64748B;">Belum ada peserta terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer">
            <div>
                <p style="margin: 0; color: #64748B;">Dokumen ini dibawa saat daftar ulang fisik di Posko Utama Seulawah Scout Camp, Pidie, Aceh.</p>
                <p style="margin: 4px 0 0; font-size: 11px; color: #64748B;">Dicetak: {{ now()->timezone('Asia/Jakarta')->translatedFormat('d F Y · H:i') }} WIB</p>
            </div>
            <div style="text-align: center; min-width: 210px;">
                <p style="margin: 0 0 42px;">Mengetahui,<br><strong>Pembina Pendamping / {{ $kwarcabTitle }}</strong></p>
                <p style="margin: 0; border-top: 1px solid #1E293B; padding-top: 4px; font-weight: 700;">{{ $team->advisor?->full_name ?: '_________________________' }}</p>
            </div>
        </div>
    </div>
</body>
</html>
