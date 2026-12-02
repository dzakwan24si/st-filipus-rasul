<?php

namespace Database\Seeders;

use App\Models\KasTransaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class KasSeeder extends Seeder
{
    public function run(): void
    {
        if (KasTransaction::count() > 0) {
            return;
        }

        $bendaharaId = User::where('role', User::ROLE_BENDAHARA)->value('id')
            ?? User::value('id');

        $transactions = [
            [
                'tanggal' => '2026-07-01',
                'jenis' => 'masuk',
                'kategori' => 'Saldo Awal',
                'nominal' => 4500000,
                'keterangan' => 'Saldo awal Kas Lingkungan St. Filipus Rasul Semester II 2026',
            ],
            [
                'tanggal' => '2026-07-12',
                'jenis' => 'masuk',
                'kategori' => 'Kolekte Ibadat Lingkungan',
                'nominal' => 485000,
                'keterangan' => 'Kolekte ibadat & doa lingkungan bulan Juli 2026',
            ],
            [
                'tanggal' => '2026-07-20',
                'jenis' => 'keluar',
                'kategori' => 'Konsumsi & Tuan Rumah',
                'nominal' => 250000,
                'keterangan' => 'Bantuan konsumsi pertemuan dan doa lingkungan bulan Juli',
            ],
            [
                'tanggal' => '2026-08-09',
                'jenis' => 'masuk',
                'kategori' => 'Iuran Sosial Lingkungan',
                'nominal' => 900000,
                'keterangan' => 'Penerimaan iuran sosial umat Lingkungan St. Filipus Rasul bulan Agustus',
            ],
            [
                'tanggal' => '2026-08-17',
                'jenis' => 'keluar',
                'kategori' => 'Kegiatan Lingkungan',
                'nominal' => 350000,
                'keterangan' => 'Partisipasi kegiatan kemerdekaan dan lomba antar lingkungan paroki',
            ],
            [
                'tanggal' => '2026-09-06',
                'jenis' => 'masuk',
                'kategori' => 'Kolekte Ibadat Lingkungan',
                'nominal' => 520000,
                'keterangan' => 'Kolekte ibadat lingkungan bulan September (BKSN)',
            ],
            [
                'tanggal' => '2026-09-18',
                'jenis' => 'keluar',
                'kategori' => 'Operasional & ATK',
                'nominal' => 175000,
                'keterangan' => 'Cetak buku panduan BKSN dan perlengkapan doa lingkungan',
            ],
            [
                'tanggal' => '2026-10-05',
                'jenis' => 'keluar',
                'kategori' => 'Diakonia & Duka',
                'nominal' => 1000000,
                'keterangan' => 'Dana duka & penghiburan keluarga Alm. Bpk. F.X. Supanut',
            ],
            [
                'tanggal' => '2026-10-18',
                'jenis' => 'masuk',
                'kategori' => 'Kolekte Ibadat Lingkungan',
                'nominal' => 640000,
                'keterangan' => 'Kolekte doa Rosario bulan Oktober (Pertemuan I & II)',
            ],
            [
                'tanggal' => '2026-10-28',
                'jenis' => 'masuk',
                'kategori' => 'Sumbangan / Donasi',
                'nominal' => 750000,
                'keterangan' => 'Sumbangan sukarela umat untuk kas diakonia lingkungan',
            ],
            [
                'tanggal' => '2026-11-08',
                'jenis' => 'masuk',
                'kategori' => 'Iuran Sosial Lingkungan',
                'nominal' => 850000,
                'keterangan' => 'Penerimaan iuran sosial umat bulan November 2026',
            ],
            [
                'tanggal' => '2026-11-15',
                'jenis' => 'keluar',
                'kategori' => 'Diakonia & Kunjungan Sakit',
                'nominal' => 400000,
                'keterangan' => 'Bingkisan kasih kunjungan lansia dan umat yang sakit',
            ],
            [
                'tanggal' => '2026-11-29',
                'jenis' => 'masuk',
                'kategori' => 'Kolekte Ibadat Lingkungan',
                'nominal' => 560000,
                'keterangan' => 'Kolekte ibadat lingkungan Minggu Adven I',
            ],
            [
                'tanggal' => '2026-12-01',
                'jenis' => 'keluar',
                'kategori' => 'Persiapan Liturgi',
                'nominal' => 300000,
                'keterangan' => 'Kontribusi dekorasi dan persiapan perayaan Natal Kuasi Paroki',
            ],
        ];

        foreach ($transactions as $tx) {
            KasTransaction::create(array_merge($tx, [
                'dicatat_oleh' => $bendaharaId,
            ]));
        }
    }
}
