<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kas Lingkungan St. Filipus Rasul</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 10px; color: #1f1b18; }
        .header { text-align: center; border-bottom: 2px solid #7A1C24; padding-bottom: 10px; margin-bottom: 14px; }
        .header h1 { margin: 0; font-size: 14px; color: #7A1C24; text-transform: uppercase; }
        .header h2 { margin: 2px 0 0; font-size: 11px; font-weight: normal; }
        .header p { margin: 4px 0 0; font-size: 9.5px; color: #555; }
        .summary-box { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .summary-box td { border: 1px solid #d6cec0; padding: 7px 10px; background: #faf7f2; width: 33.33%; }
        .summary-label { font-size: 8.5px; text-transform: uppercase; color: #666; display: block; }
        .summary-value { font-size: 12px; font-weight: bold; margin-top: 2px; display: block; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #7A1C24; color: #fff; padding: 6px 5px; text-align: left; border: 1px solid #7A1C24; font-size: 9px; }
        table.data td { padding: 5px; border: 1px solid #d6cec0; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #fdfbf7; }
        .right { text-align: right; }
        .center { text-align: center; }
        .total-row td { background: #EFEAE0 !important; font-weight: bold; }
        .signatures { width: 100%; margin-top: 28px; }
        .signatures td { width: 50%; text-align: center; vertical-align: top; font-size: 10px; }
        .sig-space { height: 55px; }
    </style>
</head>
<body>
    @php
        $logoParokiPath = public_path('images/logo-paroki-pdf.jpg');
        $logoLingkunganPath = public_path('images/logo-lingkungan-pdf.jpg');
        $logoParokiSrc = file_exists($logoParokiPath) ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logoParokiPath)) : null;
        $logoLingkunganSrc = file_exists($logoLingkunganPath) ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logoLingkunganPath)) : null;
    @endphp
    <table style="width: 100%; border-bottom: 2px solid #7A1C24; padding-bottom: 10px; margin-bottom: 14px; border-collapse: collapse;">
        <tr>
            <td style="width: 64px; text-align: left; vertical-align: middle;">
                @if($logoParokiSrc)
                    <img src="{{ $logoParokiSrc }}" style="width: 54px; height: 54px;" alt="Logo Kuasi Paroki">
                @endif
            </td>
            <td class="header" style="border-bottom: none; padding-bottom: 0; margin-bottom: 0;">
                <h1>Laporan Kas Lingkungan St. Filipus Rasul</h1>
                <h2>Kuasi Paroki Kristus Raja Semesta Alam Pasir Putih — Keuskupan Padang</h2>
                <p>
                    Periode:
                    @if($from || $to)
                        {{ $from ? \Carbon\Carbon::parse($from)->format('d/m/Y') : 'Awal' }} s/d {{ $to ? \Carbon\Carbon::parse($to)->format('d/m/Y') : 'Sekarang' }}
                    @else
                        Seluruh Transaksi Tercatat
                    @endif
                    · Tanggal Cetak: {{ $generatedAt }}
                </p>
            </td>
            <td style="width: 64px; text-align: right; vertical-align: middle;">
                @if($logoLingkunganSrc)
                    <img src="{{ $logoLingkunganSrc }}" style="width: 54px; height: 54px;" alt="Logo Lingkungan">
                @endif
            </td>
        </tr>
    </table>

    <table class="summary-box">
        <tr>
            <td>
                <span class="summary-label">Total Uang Masuk</span>
                <span class="summary-value" style="color: #15803D;">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</span>
            </td>
            <td>
                <span class="summary-label">Total Uang Keluar</span>
                <span class="summary-value" style="color: #B91C1C;">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</span>
            </td>
            <td>
                <span class="summary-label">Saldo Akhir Kas</span>
                <span class="summary-value" style="color: #7A1C24;">Rp {{ number_format($saldo, 0, ',', '.') }}</span>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th class="center" style="width: 24px;">No</th>
                <th style="width: 65px;">Tanggal</th>
                <th style="width: 105px;">Kategori</th>
                <th>Uraian / Keterangan</th>
                <th class="right" style="width: 82px;">Masuk (Rp)</th>
                <th class="right" style="width: 82px;">Keluar (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $i => $tx)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $tx->tanggal?->format('d/m/Y') }}</td>
                    <td>{{ $tx->kategori }}</td>
                    <td>{{ $tx->keterangan }}</td>
                    <td class="right">{{ $tx->jenis === 'masuk' ? number_format($tx->nominal, 0, ',', '.') : '-' }}</td>
                    <td class="right">{{ $tx->jenis === 'keluar' ? number_format($tx->nominal, 0, ',', '.') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">Belum ada transaksi kas pada periode ini.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="4" class="right">JUMLAH TOTAL</td>
                <td class="right">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</td>
            </tr>
            <tr class="total-row">
                <td colspan="4" class="right">SALDO AKHIR KAS LINGKUNGAN</td>
                <td colspan="2" class="center">Rp {{ number_format($saldo, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <table class="signatures">
        <tr>
            <td>
                Mengetahui,<br>Ketua Lingkungan St. Filipus Rasul
                <div class="sig-space"></div>
                <strong>( __________________________ )</strong>
            </td>
            <td>
                Pasir Putih, {{ $generatedAt }}<br>Bendahara Lingkungan
                <div class="sig-space"></div>
                <strong>( __________________________ )</strong>
            </td>
        </tr>
    </table>
</body>
</html>
