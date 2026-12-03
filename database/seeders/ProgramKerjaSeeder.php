<?php

namespace Database\Seeders;

use App\Models\ProgramKerja;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProgramKerjaSeeder extends Seeder
{
    public function run(): void
    {
        if (ProgramKerja::count() > 0) {
            return;
        }

        $adminId = User::where('role', User::ROLE_SUPER_ADMIN)->value('id') ?? User::value('id');

        $items = [
            [
                'tahun' => 2026,
                'bidang' => 'Liturgi & Peribadatan',
                'nama_program' => 'Doa Rosario Keliling Bulan Maria & Bulan Rosario',
                'jadwal_pelaksanaan' => 'Mei & Oktober 2026 (Pkl 19.00 WIB)',
                'tanggal_mulai' => '2026-05-01',
                'tanggal_selesai' => '2026-10-31',
                'penanggung_jawab' => 'Seksi Liturgi Lingkungan',
                'sasaran_lokasi' => 'Rumah Umat Bergilir (72 KK)',
                'estimasi_anggaran' => 500000,
                'status' => 'selesai',
                'keterangan' => 'Pelaksanaan doa rosario bersama bergilir antar rumah keluarga Katolik di Lingkungan St. Filipus Rasul.',
            ],
            [
                'tahun' => 2026,
                'bidang' => 'Pewartaan & Katekese',
                'nama_program' => 'Pendalaman Iman APP & Bulan Kitab Suci Nasional (BKSN)',
                'jadwal_pelaksanaan' => 'Masa Prapaskah & September 2026',
                'tanggal_mulai' => '2026-03-01',
                'tanggal_selesai' => '2026-09-30',
                'penanggung_jawab' => 'Seksi Pewartaan & Katekese',
                'sasaran_lokasi' => 'Seluruh Umat Lingkungan St. Filipus Rasul',
                'estimasi_anggaran' => 750000,
                'status' => 'selesai',
                'keterangan' => 'Pertemuan pendalaman iman mingguan menggunakan panduan resmi Keuskupan Padang.',
            ],
            [
                'tahun' => 2026,
                'bidang' => 'Persekutuan & Paguyuban',
                'nama_program' => 'Kepanitiaan HUT ke-48 & Pesta Pelindung Kuasi Paroki',
                'jadwal_pelaksanaan' => 'November 2026 (Puncak 22 Nov 2026)',
                'tanggal_mulai' => '2026-10-15',
                'tanggal_selesai' => '2026-11-22',
                'penanggung_jawab' => 'Ketua Lingkungan & Panitia Pelaksana',
                'sasaran_lokasi' => 'Gereja Kristus Raja Semesta Alam Pasir Putih',
                'estimasi_anggaran' => 2500000,
                'status' => 'selesai',
                'keterangan' => 'Lingkungan St. Filipus Rasul bertugas sebagai panitia perayaan HUT ke-48 sekaligus Pesta Pelindung Kuasi Paroki.',
            ],
            [
                'tahun' => 2026,
                'bidang' => 'Diakonia / Sosial & Karitatif',
                'nama_program' => 'Kunjungan Pastoral Umat Sakit, Lansia & Bantuan Duka',
                'jadwal_pelaksanaan' => 'Rutin Sepanjang Tahun 2026',
                'tanggal_mulai' => '2026-01-01',
                'tanggal_selesai' => '2026-12-31',
                'penanggung_jawab' => 'Seksi Sosial / PSE Lingkungan',
                'sasaran_lokasi' => 'Umat Lansia (16 Jiwa) & Keluarga Terdampak',
                'estimasi_anggaran' => 1500000,
                'status' => 'berjalan',
                'keterangan' => 'Pendampingan doa, kunjungan kasih bagi umat lansia/sakit, serta penyaluran tali kasih duka cita.',
            ],
            [
                'tahun' => 2026,
                'bidang' => 'Administrasi & Pendataan Umat',
                'nama_program' => 'Pemutakhiran Buku Induk Keluarga & Data KK BIDUK',
                'jadwal_pelaksanaan' => 'Semester II 2026',
                'tanggal_mulai' => '2026-07-01',
                'tanggal_selesai' => '2026-12-20',
                'penanggung_jawab' => 'Sekretaris Lingkungan',
                'sasaran_lokasi' => '72 Kepala Keluarga (Fokus 6 KK Belum BIDUK)',
                'estimasi_anggaran' => 300000,
                'status' => 'berjalan',
                'keterangan' => 'Digitalisasi data umat, status sakramen baptis/krisma, serta pendataan umat domisili luar kota.',
            ],
            [
                'tahun' => 2026,
                'bidang' => 'Keuangan & Sarana Prasarana',
                'nama_program' => 'Kerja Bakti Gereja & Evaluasi Laporan Kas Akhir Tahun',
                'jadwal_pelaksanaan' => 'Desember 2026 (Menjelang Natal)',
                'tanggal_mulai' => '2026-12-12',
                'tanggal_selesai' => '2026-12-28',
                'penanggung_jawab' => 'Bendahara & Pengurus Lingkungan',
                'sasaran_lokasi' => 'Kompleks Gereja Pasir Putih & Pengurus',
                'estimasi_anggaran' => 600000,
                'status' => 'direncanakan',
                'keterangan' => 'Pembersihan lingkungan gereja menjelang Perayaan Natal serta penyampaian laporan kas tahunan transparan.',
            ],
        ];

        foreach ($items as $item) {
            ProgramKerja::create(array_merge($item, ['dibuat_oleh' => $adminId]));
        }
    }
}
