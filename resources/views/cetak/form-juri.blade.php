<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Template Form Penilaian Juri · {{ $competition->code }} {{ $competition->name }}</title>
    <style>
        @page { size: A4 portrait; margin: 12mm; }
        body { font-family: Arial, Helvetica, sans-serif; color: #1E293B; background: #FAF8F5; margin: 0; padding: 20px; }
        .toolbar { max-width: 840px; margin: 0 auto 14px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 8px; }
        .btn-group { display: flex; flex-wrap: wrap; gap: 6px; }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 999px; font-size: 12px; font-weight: 700; text-decoration: none; cursor: pointer; border: 0; }
        .btn-brown { background: #4A2C1D; color: #FFFFFF; }
        .btn-amber { background: #F59E0B; color: #24130A; }
        .btn-outline { background: #FFFFFF; color: #4A2C1D; border: 1px solid #DFD2C5; }
        .sheet { max-width: 840px; margin: 0 auto 20px; background: #FFFFFF; border: 2px solid #4A2C1D; border-radius: 14px; padding: 24px; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #4A2C1D; padding-bottom: 12px; gap: 16px; }
        .badge { display: inline-block; background: #FEF3C7; color: #92400E; padding: 3px 10px; border-radius: 999px; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; }
        .meta-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; margin-top: 12px; font-size: 11px; }
        .meta-box { border: 1px solid #E7DDD3; background: #FAF8F5; border-radius: 8px; padding: 8px 10px; }
        .meta-lbl { font-size: 9px; text-transform: uppercase; color: #7A523B; font-weight: 700; }
        .meta-val { margin-top: 2px; font-weight: 700; color: #1E293B; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 11px; }
        th, td { border: 1px solid #CBD5E1; padding: 7px 8px; text-align: left; }
        th { background: #4A2C1D; color: #FFFFFF; font-size: 10px; text-transform: uppercase; }
        .num { text-align: center; }
        .card-grid { display: grid; grid-template-columns: 1fr; gap: 16px; margin-top: 16px; }
        .score-card { border: 1.5px solid #4A2C1D; border-radius: 12px; padding: 16px; page-break-inside: avoid; }
        .sigs { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-top: 24px; }
        .sig-box { border: 1px dashed #CBD5E1; border-radius: 10px; padding: 10px; text-align: center; font-size: 11px; background: #FAF8F5; }
        @media print {
            body { background: #FFFFFF; padding: 0; }
            .toolbar { display: none !important; }
            .sheet { border-width: 1.5px; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <div class="btn-group">
            <a href="javascript:history.back()" class="btn btn-outline">← Kembali</a>
            <a href="{{ route('cetak.form_juri', ['competition' => $competition->id, 'skema' => 'rekap']) }}" class="btn {{ $schema === 'rekap' ? 'btn-brown' : 'btn-outline' }}">
                Skema Rekap Pos (Tabel)
            </a>
            <a href="{{ route('cetak.form_juri', ['competition' => $competition->id, 'skema' => 'kartu']) }}" class="btn {{ $schema === 'kartu' ? 'btn-brown' : 'btn-outline' }}">
                Skema Kartu Per Kode Regu
            </a>
        </div>
        <div class="btn-group">
            <a href="{{ route('cetak.form_juri_pdf', $competition) }}" class="btn btn-amber">Unduh File PDF</a>
            <button type="button" onclick="window.print()" class="btn btn-brown">Cetak Form A4</button>
        </div>
    </div>

    <div class="sheet">
        <div class="header">
            <div>
                <span class="badge">
                    {{ $isCommitteeMode ? 'Skema 2 · Form Kerja Panitia Hari-H' : 'Skema 1 · Template Unduhan Dewan Juri' }} · Anti-Bias Kode Regu
                </span>
                <h1 style="margin:6px 0 0; font-size:16px; color:#4A2C1D;">
                    LEMBAR FORMULIR PENILAIAN DEWAN JURI LT-IV ACEH
                </h1>
                <p style="margin:3px 0 0; font-size:12px;">
                    <strong>{{ $competition->code }} — {{ $competition->name }}</strong> ({{ $competition->category }})
                </p>
                <p style="margin:2px 0 0; font-size:11px; color:#64748B;">
                    {{ $event->name }} · {{ $event->location }}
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

        <div class="meta-grid">
            <div class="meta-box">
                <div class="meta-lbl">Hari &amp; Jam</div>
                <div class="meta-val">Hari {{ $competition->day_number }} · {{ $competition->start_at?->format('H:i') }}–{{ $competition->end_at?->format('H:i') }} WIB</div>
            </div>
            <div class="meta-box">
                <div class="meta-lbl">Pos Penilaian</div>
                <div class="meta-val">{{ $competition->location_post }}</div>
            </div>
            <div class="meta-box">
                <div class="meta-lbl">Penanggung Jawab (PIC)</div>
                <div class="meta-val">{{ $competition->pic_name ?: 'Tim Lomba Kwarda' }}</div>
            </div>
            <div class="meta-box">
                <div class="meta-lbl">Identitas Juri</div>
                <div class="meta-val">{{ $assignment ? $assignment->initial_label . ' · ' . Auth::user()?->name : 'Juri 1 / Juri 2 / Juri 3' }}</div>
            </div>
        </div>

        <h3 style="margin:16px 0 4px; font-size:12px; color:#4A2C1D;">Panduan Indikator Rubrik &amp; Rentang Nilai Sah</h3>
        <table>
            <thead>
                <tr>
                    <th style="width:36px;">No</th>
                    <th>Indikator Penilaian</th>
                    <th>Keterangan Teknis Lapangan</th>
                    <th class="num" style="width:90px;">Rentang</th>
                    <th class="num" style="width:70px;">Bobot</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($criteria as $idx => $c)
                    <tr>
                        <td class="num"><strong>{{ $idx + 1 }}</strong></td>
                        <td><strong>{{ $c->name }}</strong></td>
                        <td>{{ $c->description ?: 'Mengacu Petunjuk Teknis LT-IV Aceh.' }}</td>
                        <td class="num">{{ (int) $c->min_score }} – {{ (int) $c->max_score }}</td>
                        <td class="num"><strong>{{ (int) round((float) $c->weight * 100) }}%</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if ($schema === 'rekap')
            @foreach (['putra' => 'Regu Putra (Kode Regu Tanpa Identitas Kontingen)', 'putri' => 'Regu Putri (Kode Regu Tanpa Identitas Kontingen)'] as $gk => $gl)
                <h3 style="margin:16px 0 4px; font-size:12px; color:#4A2C1D;">{{ $gl }}</h3>
                <table>
                    <thead>
                        <tr>
                            <th style="width:30px;">No</th>
                            <th style="width:78px;">Kode Regu</th>
                            @foreach ($criteria as $idx => $c)
                                <th class="num">Ind {{ $idx + 1 }}<br><span style="font-weight:400; font-size:9px;">({{ (int) $c->min_score }}–{{ (int) $c->max_score }})</span></th>
                            @endforeach
                            <th class="num" style="width:60px;">Penalti</th>
                            <th class="num" style="width:68px;">Total</th>
                            <th>Catatan Juri / Paraf</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($teamsByGender[$gk] as $i => $t)
                            <tr>
                                <td class="num">{{ $i + 1 }}</td>
                                <td><strong>{{ $t->code }}</strong></td>
                                @foreach ($criteria as $c)
                                    <td style="height:22px;"></td>
                                @endforeach
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $criteria->count() + 5 }}" class="num" style="color:#64748B;">Belum ada kode regu terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @endforeach
        @else
            @foreach (['putra' => 'Kartu Penilaian Individual — Regu Putra', 'putri' => 'Kartu Penilaian Individual — Regu Putri'] as $gk => $gl)
                <h3 style="margin:16px 0 4px; font-size:12px; color:#4A2C1D;">{{ $gl }}</h3>
                <div class="card-grid">
                    @foreach ($teamsByGender[$gk] as $t)
                        <div class="score-card">
                            <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #E7DDD3; padding-bottom:6px; margin-bottom:8px;">
                                <strong style="font-size:13px; color:#4A2C1D;">KODE REGU: {{ $t->code }} ({{ strtoupper($gk) }})</strong>
                                <span style="font-size:10px; color:#64748B;">Lomba {{ $competition->code }} · {{ $assignment ? $assignment->initial_label : 'Nama/Kode Juri: ____________' }}</span>
                            </div>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Indikator Penilaian</th>
                                        <th class="num" style="width:85px;">Rentang</th>
                                        <th class="num" style="width:65px;">Bobot</th>
                                        <th class="num" style="width:90px;">Nilai Mentah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($criteria as $c)
                                        <tr>
                                            <td>{{ $c->name }}</td>
                                            <td class="num">{{ (int) $c->min_score }} – {{ (int) $c->max_score }}</td>
                                            <td class="num">{{ (int) round((float) $c->weight * 100) }}%</td>
                                            <td style="height:20px;"></td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan="3"><strong>Pengurangan Penalti / Status DQ (Jika Ada)</strong></td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                            <p style="margin:8px 0 0; font-size:10px; color:#475569;">Catatan Evaluasi Lapangan: ____________________________________________________________</p>
                        </div>
                    @endforeach
                </div>
            @endforeach
        @endif

        <div class="sigs">
            <div class="sig-box">
                <div style="font-weight:700; color:#4A2C1D;">Dewan Juri Menilai</div>
                <div style="height:44px;"></div>
                <div style="font-weight:700;">{{ $assignment ? Auth::user()?->name : '( ______________________ )' }}</div>
                <div style="font-size:10px; color:#64748B;">{{ $assignment?->initial_label ?? 'Inisial Juri' }}</div>
            </div>
            <div class="sig-box">
                <div style="font-weight:700; color:#4A2C1D;">PIC / Koordinator Pos</div>
                <div style="height:44px;"></div>
                <div style="font-weight:700;">{{ $competition->pic_name ?: '( ______________________ )' }}</div>
                <div style="font-size:10px; color:#64748B;">Pos {{ $competition->location_post }}</div>
            </div>
            <div class="sig-box">
                <div style="font-weight:700; color:#4A2C1D;">Saksi Pengumpul Lembar</div>
                <div style="height:44px;"></div>
                <div style="font-weight:700;">( ______________________ )</div>
                <div style="font-size:10px; color:#64748B;">Panitia Bidang Lomba Kwarda</div>
            </div>
        </div>
    </div>
</body>
</html>
