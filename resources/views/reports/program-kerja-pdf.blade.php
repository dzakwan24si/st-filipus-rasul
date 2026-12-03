<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Program Kerja Lingkungan St. Filipus Rasul</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 9px; color: #1f1b18; }
        .header { text-align: center; }
        .header h1 { margin: 0; font-size: 13px; color: #7A1C24; text-transform: uppercase; }
        .header h2 { margin: 2px 0 0; font-size: 11px; font-weight: normal; }
        .header p { margin: 3px 0 0; font-size: 9px; color: #555; }
        .summary { width: 100%; margin-bottom: 10px; border-collapse: collapse; }
        .summary td { border: 1px solid #d6cec0; padding: 5px 8px; background: #faf7f2; font-size: 9px; }
        table.data { width: 100%; border-collapse: collapse; table-layout: fixed; }
        table.data th { background: #7A1C24; color: #fff; padding: 5px 4px; text-align: left; border: 1px solid #7A1C24; font-size: 8.5px; }
        table.data td { padding: 4px; border: 1px solid #d6cec0; vertical-align: top; word-wrap: break-word; }
        table.data tr.even td { background: #fdfbf7; }
        .center { text-align: center; }
        .right { text-align: right; }
        .total-row td { background: #EFEAE0; font-weight: bold; }
        .footer { margin-top: 12px; font-size: 8px; color: #666; text-align: right; }
    </style>
</head>
<body>
    @php
        $logoParokiPath = public_path('images/logo-paroki-pdf.jpg');
        $logoLingkunganPath = public_path('images/logo-lingkungan-pdf.jpg');
        $logoParokiSrc = file_exists($logoParokiPath) ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logoParokiPath)) : null;
        $logoLingkunganSrc = file_exists($logoLingkunganPath) ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logoLingkunganPath)) : null;
    @endphp
    <table style="width: 100%; border-bottom: 2px solid #7A1C24; padding-bottom: 8px; margin-bottom: 10px; border-collapse: collapse;">
        <tr>
            <td style="width: 60px; text-align: left; vertical-align: middle;">
                @if($logoParokiSrc)
                    <img src="{{ $logoParokiSrc }}" style="width: 50px; height: 50px;" alt="Logo Kuasi Paroki">
                @endif
            </td>
            <td class="header">
                <h1>Program Kerja Lingkungan St. Filipus Rasul</h1>
                <h2>Kuasi Paroki Kristus Raja Semesta Alam Pasir Putih — Keuskupan Padang</h2>
                <p>Periode: {{ $tahun ?: 'Semua Tahun' }} · Dicetak pada {{ $generatedAt }}</p>
            </td>
            <td style="width: 60px; text-align: right; vertical-align: middle;">
                @if($logoLingkunganSrc)
                    <img src="{{ $logoLingkunganSrc }}" style="width: 50px; height: 50px;" alt="Logo Lingkungan">
                @endif
            </td>
        </tr>
    </table>

    <table class="summary">
        <tr>
            <td><strong>Total Program:</strong> {{ $programs->count() }} Kegiatan</td>
            <td><strong>Berjalan:</strong> {{ $programs->where('status', 'berjalan')->count() }}</td>
            <td><strong>Selesai:</strong> {{ $programs->where('status', 'selesai')->count() }}</td>
            <td><strong>Total Estimasi Anggaran:</strong> Rp {{ number_format($totalAnggaran, 0, ',', '.') }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th class="center" style="width: 3%;">No</th>
                <th class="center" style="width: 5%;">Thn</th>
                <th style="width: 15%;">Bidang Pelayanan</th>
                <th style="width: 22%;">Nama Program / Kegiatan</th>
                <th style="width: 14%;">Jadwal</th>
                <th style="width: 13%;">Penanggung Jawab</th>
                <th style="width: 12%;">Sasaran / Lokasi</th>
                <th class="right" style="width: 9%;">Anggaran</th>
                <th class="center" style="width: 7%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($programs as $i => $p)
                <tr class="{{ $loop->even ? 'even' : '' }}">
                    <td class="center">{{ $i + 1 }}</td>
                    <td class="center">{{ $p->tahun }}</td>
                    <td>{{ $p->bidang }}</td>
                    <td>
                        <strong>{{ $p->nama_program }}</strong>
                        @if($p->keterangan)
                            <div style="color: #555; font-size: 8px; margin-top: 2px;">{{ $p->keterangan }}</div>
                        @endif
                    </td>
                    <td>{{ $p->jadwal_pelaksanaan ?: '-' }}</td>
                    <td>{{ $p->penanggung_jawab ?: '-' }}</td>
                    <td>{{ $p->sasaran_lokasi ?: '-' }}</td>
                    <td class="right">Rp {{ number_format($p->estimasi_anggaran, 0, ',', '.') }}</td>
                    <td class="center">{{ $p->status_label }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="center">Belum ada program kerja tercatat.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="7" class="right">TOTAL ESTIMASI ANGGARAN</td>
                <td class="right">Rp {{ number_format($totalAnggaran, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Dokumen Program Kerja Lingkungan St. Filipus Rasul — Kuasi Paroki Kristus Raja Semesta Alam Pasir Putih
    </div>
</body>
</html>
