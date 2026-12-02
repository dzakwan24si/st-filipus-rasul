<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Umat Lingkungan St. Filipus Rasul</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #1f1b18; }
        .header { text-align: center; border-bottom: 2px solid #7A1C24; padding-bottom: 8px; margin-bottom: 10px; }
        .header h1 { margin: 0; font-size: 13px; color: #7A1C24; text-transform: uppercase; }
        .header h2 { margin: 2px 0 0; font-size: 11px; font-weight: normal; }
        .header p { margin: 2px 0 0; font-size: 9px; color: #555; }
        .summary { width: 100%; margin-bottom: 10px; border-collapse: collapse; }
        .summary td { border: 1px solid #d6cec0; padding: 4px 6px; background: #faf7f2; font-size: 9px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #7A1C24; color: #fff; padding: 5px 4px; text-align: left; border: 1px solid #7A1C24; font-size: 8.5px; }
        table.data td { padding: 4px; border: 1px solid #d6cec0; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #fdfbf7; }
        .text-center { text-align: center; }
        .footer { margin-top: 10px; font-size: 8px; color: #666; text-align: right; }
    </style>
</head>
<body>
    @php
        $logoParokiPath = public_path('images/Logo Kuasi Paroki.png');
        $logoLingkunganPath = public_path('images/Logo.png');
        $logoParokiSrc = file_exists($logoParokiPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoParokiPath)) : null;
        $logoLingkunganSrc = file_exists($logoLingkunganPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoLingkunganPath)) : null;
    @endphp
    <table style="width: 100%; border-bottom: 2px solid #7A1C24; padding-bottom: 8px; margin-bottom: 10px; border-collapse: collapse;">
        <tr>
            <td style="width: 60px; text-align: left; vertical-align: middle;">
                @if($logoParokiSrc)
                    <img src="{{ $logoParokiSrc }}" style="width: 50px; height: 50px;" alt="Logo Kuasi Paroki">
                @endif
            </td>
            <td class="header" style="border-bottom: none; padding-bottom: 0; margin-bottom: 0;">
                <h1>Lingkungan St. Filipus Rasul</h1>
                <h2>Kuasi Paroki Kristus Raja Semesta Alam Pasir Putih — Keuskupan Padang</h2>
                <p>Daftar Rekapitulasi Data Umat Lingkungan · Dicetak pada {{ $generatedAt }}</p>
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
            <td><strong>Total KK:</strong> {{ $summary['total_kk'] }} KK</td>
            <td><strong>Total Umat:</strong> {{ $summary['total_jiwa'] }} Jiwa</td>
            <td><strong>Baptis Katolik:</strong> {{ $summary['baptis_katolik'] }}</td>
            <td><strong>Belum Baptis:</strong> {{ $summary['belum_baptis'] }}</td>
            <td><strong>Sudah Krisma:</strong> {{ $summary['sudah_krisma'] }}</td>
            <td><strong>Domisili Luar Kota:</strong> {{ $summary['luar_kota'] }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th class="text-center" style="width: 24px;">No</th>
                <th style="width: 115px;">Kepala Keluarga</th>
                <th style="width: 65px;">No. BIDUK</th>
                <th style="width: 125px;">Nama Umat</th>
                <th style="width: 45px;">Hub.</th>
                <th class="text-center" style="width: 22px;">L/P</th>
                <th style="width: 75px;">Tempat Lahir</th>
                <th style="width: 56px;">Tgl. Lahir</th>
                <th style="width: 40px;">Usia</th>
                <th style="width: 45px;">Baptis</th>
                <th class="text-center" style="width: 35px;">Krisma</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($umats as $i => $umat)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $umat->kartuKeluarga?->nama_kepala_keluarga ?? '-' }}</td>
                    <td>{{ $umat->kartuKeluarga?->nomor_kk_biduk ?? '-' }}</td>
                    <td><strong>{{ $umat->nama }}</strong></td>
                    <td>{{ $umat->hubungan_keluarga ?? '-' }}</td>
                    <td class="text-center">{{ $umat->jenis_kelamin }}</td>
                    <td>{{ $umat->tempat_lahir ?? '-' }}</td>
                    <td>{{ $umat->tanggal_lahir?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ ucfirst((string) $umat->kategori_usia) }}</td>
                    <td>{{ $umat->status_baptis === 'katolik' ? 'Katolik' : 'Belum' }}</td>
                    <td class="text-center">{{ $umat->sudah_krisma ? 'Ya' : '-' }}</td>
                    <td>
                        {{ $umat->is_domisili_luar_kota ? 'Luar Kota: ' . $umat->keterangan_luar_kota : ($umat->keterangan ?? '-') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dokumen Administrasi Lingkungan St. Filipus Rasul — Kuasi Paroki Kristus Raja Semesta Alam Pasir Putih
    </div>
</body>
</html>
