<?php

namespace App\Http\Controllers;

use App\Models\KartuKeluarga;
use App\Models\KasTransaction;
use App\Models\Umat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function umatPdf()
    {
        abort_unless(auth()->user()?->canManageUmat(), 403);

        $umats = Umat::with('kartuKeluarga')
            ->orderBy('kartu_keluarga_id')
            ->orderBy('id')
            ->get();

        $summary = [
            'total_kk' => KartuKeluarga::count(),
            'total_jiwa' => $umats->count(),
            'baptis_katolik' => $umats->where('status_baptis', 'katolik')->count(),
            'belum_baptis' => $umats->where('status_baptis', 'belum_baptis')->count(),
            'sudah_krisma' => $umats->where('sudah_krisma', true)->count(),
            'luar_kota' => $umats->where('is_domisili_luar_kota', true)->count(),
        ];

        $fontDir = (string) config('dompdf.options.font_dir', storage_path('fonts'));
        if (! is_dir($fontDir)) {
            @mkdir($fontDir, 0755, true);
        }

        $pdf = Pdf::loadView('reports.umat-pdf', [
            'umats' => $umats,
            'summary' => $summary,
            'generatedAt' => now()->translatedFormat('d F Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('data-umat-st-filipus-rasul.pdf');
    }

    public function umatExcel(): StreamedResponse
    {
        abort_unless(auth()->user()?->canManageUmat(), 403);

        $umats = Umat::with('kartuKeluarga')
            ->orderBy('kartu_keluarga_id')
            ->orderBy('id')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Umat');

        $sheet->setCellValue('A1', 'DAFTAR UMAT LINGKUNGAN ST. FILIPUS RASUL');
        $sheet->setCellValue('A2', 'KUASI PAROKI KRISTUS RAJA SEMESTA ALAM PASIR PUTIH — KEUSKUPAN PADANG');
        $sheet->mergeCells('A1:M1');
        $sheet->mergeCells('A2:M2');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(10);

        $headers = [
            'No', 'No. KK', 'Kepala Keluarga', 'No. KK BIDUK', 'Nama Umat',
            'Hub. Keluarga', 'L/P', 'Tempat Lahir', 'Tanggal Lahir',
            'Kelompok Usia', 'Baptis', 'Krisma', 'Status / Ket',
        ];

        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '4', $header);
            $col++;
        }

        $sheet->getStyle('A4:M4')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '7A1C24']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $rowNum = 5;
        foreach ($umats as $index => $umat) {
            $sheet->setCellValue('A' . $rowNum, $index + 1);
            $sheet->setCellValue('B' . $rowNum, $umat->kartuKeluarga?->nomor_urut ?? '-');
            $sheet->setCellValue('C' . $rowNum, $umat->kartuKeluarga?->nama_kepala_keluarga ?? '-');
            $sheet->setCellValue('D' . $rowNum, $umat->kartuKeluarga?->nomor_kk_biduk ?? '-');
            $sheet->setCellValue('E' . $rowNum, $umat->nama);
            $sheet->setCellValue('F' . $rowNum, $umat->hubungan_keluarga ?? '-');
            $sheet->setCellValue('G' . $rowNum, $umat->jenis_kelamin);
            $sheet->setCellValue('H' . $rowNum, $umat->tempat_lahir ?? '-');
            $sheet->setCellValue('I' . $rowNum, $umat->tanggal_lahir?->format('d-m-Y') ?? '-');
            $sheet->setCellValue('J' . $rowNum, ucfirst((string) $umat->kategori_usia));
            $sheet->setCellValue('K' . $rowNum, $umat->status_baptis === 'katolik' ? 'Katolik' : 'Belum/Non');
            $sheet->setCellValue('L' . $rowNum, $umat->sudah_krisma ? 'Sudah' : 'Belum');
            $ket = trim(implode(' | ', array_filter([
                $umat->is_domisili_luar_kota ? 'Luar Kota: ' . $umat->keterangan_luar_kota : null,
                $umat->keterangan,
            ])));
            $sheet->setCellValue('M' . $rowNum, $ket ?: '-');
            $rowNum++;
        }

        foreach (range('A', 'M') as $columnId) {
            $sheet->getColumnDimension($columnId)->setAutoSize(true);
        }

        return response()->streamDownload(function () use ($spreadsheet): void {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 'data-umat-st-filipus-rasul.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function kasPdf(Request $request)
    {
        abort_unless(auth()->user()?->canManageKas(), 403);

        $from = $request->query('from');
        $to = $request->query('to');

        $transactions = KasTransaction::with('pencatat')
            ->when($from, fn ($q) => $q->whereDate('tanggal', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('tanggal', '<=', $to))
            ->orderBy('tanggal', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $totalMasuk = (int) $transactions->where('jenis', 'masuk')->sum('nominal');
        $totalKeluar = (int) $transactions->where('jenis', 'keluar')->sum('nominal');
        $saldo = $totalMasuk - $totalKeluar;

        $fontDir = (string) config('dompdf.options.font_dir', storage_path('fonts'));
        if (! is_dir($fontDir)) {
            @mkdir($fontDir, 0755, true);
        }

        $pdf = Pdf::loadView('reports.kas-pdf', [
            'transactions' => $transactions,
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'saldo' => $saldo,
            'from' => $from,
            'to' => $to,
            'generatedAt' => now()->translatedFormat('d F Y'),
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-kas-st-filipus-rasul.pdf');
    }

    public function kasExcel(Request $request): StreamedResponse
    {
        abort_unless(auth()->user()?->canManageKas(), 403);

        $from = $request->query('from');
        $to = $request->query('to');

        $transactions = KasTransaction::with('pencatat')
            ->when($from, fn ($q) => $q->whereDate('tanggal', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('tanggal', '<=', $to))
            ->orderBy('tanggal', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Kas Lingkungan');

        $sheet->setCellValue('A1', 'LAPORAN KAS LINGKUNGAN ST. FILIPUS RASUL');
        $sheet->setCellValue('A2', 'KUASI PAROKI KRISTUS RAJA SEMESTA ALAM PASIR PUTIH — KEUSKUPAN PADANG');
        $sheet->mergeCells('A1:G1');
        $sheet->mergeCells('A2:G2');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(10);

        $headers = ['No', 'Tanggal', 'Jenis', 'Kategori', 'Uraian / Keterangan', 'Uang Masuk (Rp)', 'Uang Keluar (Rp)'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '4', $header);
            $col++;
        }

        $sheet->getStyle('A4:G4')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '7A1C24']],
        ]);

        $rowNum = 5;
        $totalMasuk = 0;
        $totalKeluar = 0;

        foreach ($transactions as $index => $tx) {
            $masuk = $tx->jenis === 'masuk' ? $tx->nominal : 0;
            $keluar = $tx->jenis === 'keluar' ? $tx->nominal : 0;
            $totalMasuk += $masuk;
            $totalKeluar += $keluar;

            $sheet->setCellValue('A' . $rowNum, $index + 1);
            $sheet->setCellValue('B' . $rowNum, $tx->tanggal?->format('d-m-Y'));
            $sheet->setCellValue('C' . $rowNum, $tx->jenis === 'masuk' ? 'Uang Masuk' : 'Uang Keluar');
            $sheet->setCellValue('D' . $rowNum, $tx->kategori);
            $sheet->setCellValue('E' . $rowNum, $tx->keterangan);
            $sheet->setCellValue('F' . $rowNum, $masuk);
            $sheet->setCellValue('G' . $rowNum, $keluar);
            $rowNum++;
        }

        $sheet->setCellValue('E' . $rowNum, 'TOTAL');
        $sheet->setCellValue('F' . $rowNum, $totalMasuk);
        $sheet->setCellValue('G' . $rowNum, $totalKeluar);
        $sheet->getStyle("E{$rowNum}:G{$rowNum}")->getFont()->setBold(true);

        $saldoRow = $rowNum + 1;
        $sheet->setCellValue('E' . $saldoRow, 'SALDO AKHIR KAS');
        $sheet->setCellValue('F' . $saldoRow, $totalMasuk - $totalKeluar);
        $sheet->getStyle("E{$saldoRow}:F{$saldoRow}")->getFont()->setBold(true);

        foreach (range('A', 'G') as $columnId) {
            $sheet->getColumnDimension($columnId)->setAutoSize(true);
        }

        return response()->streamDownload(function () use ($spreadsheet): void {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 'laporan-kas-st-filipus-rasul.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
