<?php

namespace Database\Seeders;

use App\Models\KartuKeluarga;
use App\Models\Umat;
use App\Models\UmatMeninggal;
use App\Models\UmatPindah;
use App\Models\UmatPindahAgama;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UmatSeeder extends Seeder
{
    private function parseExcelDate(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            $serial = (int) round((float) $value);
            if ($serial <= 0) {
                return null;
            }

            return Carbon::create(1899, 12, 30)->addDays($serial)->toDateString();
        }

        $str = trim((string) $value);
        if ($str === '') {
            return null;
        }

        // Handle non-leap typo 2/29/95
        if ($str === '2/29/95') {
            return '1995-02-28';
        }

        $months = [
            'januari' => '01', 'jan' => '01',
            'februari' => '02', 'feb' => '02',
            'maret' => '03', 'mar' => '03',
            'april' => '04', 'apr' => '04',
            'mei' => '05',
            'juni' => '06', 'jun' => '06',
            'juli' => '07', 'jul' => '07',
            'agustus' => '08', 'agt' => '08', 'agu' => '08',
            'september' => '09', 'sep' => '09',
            'oktober' => '10', 'okt' => '10',
            'november' => '11', 'nov' => '11',
            'desember' => '12', 'des' => '12',
        ];

        $lower = strtolower($str);
        foreach ($months as $idMonth => $num) {
            if (preg_match('/^(\d{1,2})\s+' . $idMonth . '\s+(\d{4})$/i', $lower, $m)) {
                return sprintf('%04d-%s-%02d', (int) $m[2], $num, (int) $m[1]);
            }
        }

        try {
            return Carbon::parse($str)->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }

    public function run(): void
    {
        if (KartuKeluarga::count() > 0) {
            return;
        }

        DB::transaction(function (): void {
            $this->seedAllData();
        });
    }

    private function seedAllData(): void
    {

        // Exact 42 individuals from Sheet 1 (Domisili Luar Kota: 19 L, 23 P)
        $luarKotaLookup = [
            'regina abby ayugatha vinastika' => 'Belajar Keluar Daerah',
            'brigita ruyi vinastika' => 'Belajar Keluar Daerah',
            'heppy kristina natalia' => 'Kerja Luar Pekanbaru',
            'bernadete yolanda grace' => 'Belajar Keluar Daerah',
            'agnes harsa alteleria' => 'Belajar Luar Kota',
            'chatarine angelica zega' => 'Belajar Luar Kota',
            'arseterius darsono situmorang' => 'Stay Minas',
            'florentin sureiny zofresia br. tarigan' => 'Stay Minas',
            'francesco given alvaro situmorang' => 'Stay Minas',
            'axel william situmorang' => 'Stay Minas',
            'filippo pedro situmorang' => 'Stay Minas',
            'claire situmorang' => 'Stay Minas',
            'fransiska berlian anita sari tamba' => 'Bekerja Luar Kota',
            'robert christianto' => 'Bekerja Luar Kota',
            'frengki crisyunianto' => 'Bekerja Luar Kota',
            'oktri cris prakoso wibowo' => 'Bekerja Luar Kota',
            'elisabbeth kasih matrione g.' => 'Kuliah di Medan',
            'fransiska suciati' => 'Jawa',
            'patrisius jodi sigiro' => 'Dinas Kerja Luar Kota',
            'sisilia angeline marisca' => 'Kuliah di Semarang',
            'arnoldus satria kurniawan lagam' => 'Kuliah di Medan',
            'yohanes patty raja' => 'Dinas Kerja Luar Kota',
            'yohana amanda' => 'Dinas Kerja Luar Kota',
            'yonathan sahala wibowo manurung' => 'Dinas Kerja Luar Kota',
            'yolanda cecilia' => 'Dinas Kerja Luar Kota',
            'magdalena nada cristine' => 'Menikah 8 Agustus 2026 / Luar Kota',
            'jhon wesley siregar' => 'Menikah 04/07/2026 dengan Wini Kristiani / Luar Kota',
            'marshal wilanmer sirilus sigiro' => 'Dinas Kerja Luar Kota',
            'martina widya margereta sigiro' => 'Dinas Kerja Luar Kota',
            'firginia angelia ruga' => 'Dinas Kerja Luar Kota',
            'clarita aviliani gracia susanti' => 'Luar Kota',
            'rafael malona sitinjak' => 'Study ke luar kota',
            'yohana melisa' => 'Dinas Kerja Luar Kota',
            'petrus bayu kristianto' => 'Dinas Kerja Luar Kota',
            'felis sianus telaumbanua' => 'Dinas Luar Kota',
            'periani zalukhu' => 'Luar Kota',
            'geno allveva telaumbanua' => 'Ikut Orang tua luar kota',
            'vexia lonika telaumbanua' => 'Ikut Orang tua luar kota',
            'arsenio geve telaumbanua' => 'Ikut Orang tua luar kota',
            'yeshara geva telaumbanua' => 'Ikut Orang tua luar kota',
            'leonard bima antasari' => 'Luar Kota',
            'agnes stephani tanuwijaya' => 'Luar Kota',
        ];

        $families = $this->getFamiliesData();
        $umatByName = [];

        foreach ($families as $fam) {
            $kk = KartuKeluarga::create([
                'nomor_urut' => $fam['no'],
                'nama_kepala_keluarga' => $fam['kk_name'],
                'status_kk_biduk' => $fam['biduk'] ? 'ada' : 'belum',
                'nomor_kk_biduk' => $fam['no_biduk'],
                'nomor_kontak' => $fam['kontak'],
                'alamat' => $fam['alamat'],
                'status_keaktifan' => $fam['keaktifan'] ?? 'aktif',
                'keterangan' => $fam['ket'] ?? null,
            ]);

            foreach ($fam['members'] as $m) {
                // Tuple: [nama, hub, tempat, tgl, jk, usia, baptis, krisma, nikah, status_umat, ket]
                $nama = $m[0];
                $norm = strtolower(preg_replace('/\s+/', ' ', trim($nama)));
                $isLuar = array_key_exists($norm, $luarKotaLookup);
                $ketLuar = $isLuar ? $luarKotaLookup[$norm] : null;

                $umat = Umat::create([
                    'kartu_keluarga_id' => $kk->id,
                    'nama' => $nama,
                    'hubungan_keluarga' => $m[1],
                    'jenis_kelamin' => $m[4],
                    'tempat_lahir' => $m[2],
                    'tanggal_lahir' => $this->parseExcelDate($m[3]),
                    'kategori_usia' => $m[5],
                    'status_baptis' => $m[6],
                    'sudah_krisma' => (bool) $m[7],
                    'status_pernikahan' => $m[8],
                    'status_umat' => $m[9] ?? 'aktif',
                    'is_domisili_luar_kota' => $isLuar,
                    'keterangan_luar_kota' => $ketLuar,
                    'keterangan' => $m[10] ?? null,
                ]);

                $umatByName[$norm] = $umat;
            }
        }

        // Sheet 4: Umat Meninggal (9 records)
        $meninggalData = [
            ['ANTONIUS SUDARMAN', null, null, 'Pekanbaru', 44886.0, 'PSKP St. Yusup Palas', null],
            ['Rini Arsanti', null, null, 'Pekanbaru', 44827.0, 'PSKP St. Yusup Palas', null],
            ['Armen Gudila', null, null, 'Pekanbaru', 45544.0, 'PSKP St. Yusup Palas', null],
            ['PINGKI PRIYANTO TELAUMBANUA', null, null, 'Pekanbaru', null, 'Pemakaman Uka', null],
            ['Ibu Uli Lumban Gaol', null, null, 'Pekanbaru', 44076.0, 'PSKP St. Yusup Palas', null],
            ['Rame Surtisno', null, null, 'Pekanbaru', 44748.0, 'PSKP St. Yusup Palas', null],
            ['Fredewinda Sumarni', null, null, 'Pekanbaru', 45244.0, 'PSKP St. Yusup Palas', null],
            ['F.X. (Pak Gatot)', null, null, 'Jawa', null, 'Jawa', null],
            ['F.X. Supanut', 'Solo', '9 maret 1944', 'Pekanbaru', '5 okt 2026', null, 'Duda'],
        ];

        foreach ($meninggalData as $row) {
            $norm = strtolower(preg_replace('/\s+/', ' ', trim($row[0])));
            $linked = $umatByName[$norm] ?? null;

            UmatMeninggal::create([
                'umat_id' => $linked?->id,
                'nama_umat' => $row[0],
                'tempat_lahir' => $row[1],
                'tanggal_lahir' => $this->parseExcelDate($row[2]),
                'tempat_meninggal' => $row[3],
                'tanggal_meninggal' => $this->parseExcelDate($row[4]),
                'tempat_pemakaman' => $row[5],
                'keterangan' => $row[6],
            ]);
        }

        // Sheet 3: Umat Pindah (21 records)
        $pindahData = [
            ['Tiersinna Sihotang (opung)', 'Stasi St. Agata Tarai Bangun', '0813 9619 4128', null],
            ['GATIARO HALAWA', 'Paroki St. Paulus Pekanbaru', '0823 8657 1755', null],
            ['Rita Roslina Ndruru', 'Paroki St. Paulus Pekanbaru', null, null],
            ['Supriono Halawa', 'Stasi St. Agata Tarai Bangun', null, null],
            ['ASMARA MERINTAN PANJAITAN', 'Paroki St. Paulus Pekanbaru', null, null],
            ['Rafael Cristian Sitorus', 'Paroki St. Paulus Pekanbaru', null, null],
            ['Laura Nathalia Sitorus', 'Paroki St. Paulus Pekanbaru', null, null],
            ['Ruth Yuliana Sitorus', 'Paroki St. Paulus Pekanbaru', null, null],
            ['EVI LAUREN', 'Jambi', null, null],
            ['MEVITA LAUREN', 'Jambi', null, null],
            ['SISILIA WARNIYATI', 'Air Molek', null, null],
            ['HERICH GUNAWAN', 'Air Molek', null, null],
            ['WIKARIUS ZALUKHU', 'Pasir Putih', null, null],
            ['MARTA EPIYANI BAEHA', 'Pasir Putih', null, null],
            ['WILBERTUS WEDIUS ZALUKHU', 'Pasir Putih', null, null],
            ['ROSA RESNIDAR ZALUKHU', 'Pasir Putih', null, null],
            ['Benediktus Erikson Sianipar', 'Stasi St. Agata Tarai Bangun', null, null],
            ['Neni Irawati Br. Siringoringo', 'Stasi St. Agata Tarai Bangun', null, null],
            ['Kezia Davina Angeline Sianipar', 'Stasi St. Agata Tarai Bangun', null, null],
            ['Kevin Christian Andhika Sianipar', 'Stasi St. Agata Tarai Bangun', null, null],
            ['Leonard Bima Antasari', 'Sleman, Yogyakarta', null, null],
        ];

        foreach ($pindahData as $row) {
            UmatPindah::create([
                'umat_id' => null, // Preserve Sheet 1 luar kota count intact; historical pindah list
                'nama_umat' => $row[0],
                'alamat_pindah' => $row[1],
                'nomor_kontak' => $row[2],
                'tanggal_pindah' => null,
                'keterangan' => $row[3],
            ]);
        }

        // Sheet 2: Umat Pindah Agama (6 records)
        $pindahAgamaData = [
            ['PERINGATAN GEA', 'Perum. Kelapa Gading No. 34-D Kubang', 'Protestan', 'Pindah Protestan'],
            ['RUTINI WARUWU', 'Perum. Kelapa Gading No. 34-D Kubang', 'Protestan', null],
            ['DESRANTO GEA', 'Perum. Kelapa Gading No. 34-D Kubang', 'Protestan', null],
            ['ABRISAM RAINAN GEA', 'Perum. Kelapa Gading No. 34-D Kubang', 'Protestan', null],
            ['Vinsensius Angga', 'Jalan Hunter', 'Islam', 'Pindah Islam'],
            ['Very Silaban', 'Jalan Hunter', 'Protestan', 'Pindah Protestan'],
        ];

        foreach ($pindahAgamaData as $row) {
            UmatPindahAgama::create([
                'umat_id' => null,
                'nama_umat' => $row[0],
                'alamat_atau_kontak' => $row[1],
                'agama_baru' => $row[2],
                'tanggal_pencatatan' => null,
                'keterangan' => $row[3],
            ]);
        }
    }

    /**
     * All 72 KK and their members from Sheet 5 (Periode 2018 - 2026).
     */
    private function getFamiliesData(): array
    {
        return [
            ['no' => 1, 'kk_name' => 'Benyamin Basuki Yulianto', 'biduk' => true, 'no_biduk' => 'K000590168', 'kontak' => '0812 7521 598', 'alamat' => 'Komp. Panca Surya Garden Kubang Raya', 'members' => [
                ['Benyamin Basuki Yulianto', 'Suami', 'Gunung Kidul', 26808, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['Eikanina Munthe', 'Istri', 'Medan', 26841, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['Regina Abby Ayugatha Vinastika', 'Anak', 'Medan', 38460, 'P', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', 'Belajar Keluar Daerah'],
                ['Brigita Ruyi Vinastika', 'Anak', 'Pekanbaru', 39668, 'P', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', 'Belajar Keluar Daerah'],
            ]],
            ['no' => 2, 'kk_name' => 'Figueredo Bertolomeus Dasilva', 'biduk' => true, 'no_biduk' => 'K000288167', 'kontak' => '0812 7610 0644', 'alamat' => 'Perum Taman Anggrek D-5 Jl. Ramba Raya Kubang', 'members' => [
                ['Figueredo Bertolomeus Dasilva', 'Suami', 'Carh-ai', 26275, 'L', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['Fransiska Duma Sari Manullang', 'Istri', 'Pekanbaru', 27577, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['Heppy Kristina Natalia', 'Anak', 'Pekanbaru', 36148, 'P', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', 'Kerja Luar Pekanbaru'],
                ['Bernadete Yolanda Grace', 'Anak', 'Pekanbaru', 37141, 'P', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', 'Belajar Keluar Daerah'],
            ]],
            ['no' => 3, 'kk_name' => 'Rafael Heri Sutrisno', 'biduk' => true, 'no_biduk' => 'K000517121', 'kontak' => null, 'alamat' => 'Perum Citramas Colourland, Jl. Sialang Indah Siak Hulu', 'members' => [
                ['Rafael Heri Sutrisno', 'Suami', 'Solo', 25256, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['Yustina Hani Suryani', 'Istri', 'Magelang', 27144, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
            ]],
            ['no' => 4, 'kk_name' => 'Margareta Siti Supari (bu de Narto)', 'biduk' => true, 'no_biduk' => 'K000618314', 'kontak' => null, 'alamat' => 'Jl. Arengka Ujung Dusun II Keramat Sakti Siak Hulu', 'members' => [
                ['Margareta Siti Supari (bu de Narto)', 'KK', 'Solo', 19308, 'P', 'lansia', 'katolik', false, 'katolik', 'aktif', null],
                ['Agnes Harsa Alteleria', 'Cucu', 'Pekanbaru', 37048, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', 'Belajar Luar Kota'],
                ['Mukti Oktaviando', 'Cucu', 'Pekanbaru', 38289, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 5, 'kk_name' => 'Marihot Padang Antonius', 'biduk' => true, 'no_biduk' => 'K000558963', 'kontak' => '082169848544', 'alamat' => 'Dusun IV Kasang Kulim - Kubang', 'ket' => 'Nikah Beda gereja (Perkawinan perlu dibereskan)', 'members' => [
                ['Marihot Padang Antonius', 'Suami', 'Mungkur', 29175, 'L', 'dewasa', 'katolik', false, 'non_katolik', 'aktif', 'Nikah Beda gereja'],
                ['Mariance Theresia Naibaho', 'Istri', 'Medan', 28807, 'P', 'dewasa', 'katolik', true, 'non_katolik', 'aktif', null],
                ['Ardhiani Arie Syaputra Padang', 'Anak', 'Sidikalang', 37612, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
                ['Marco Olihta Padang', 'Anak', 'Medan', 39954, 'L', 'anak', 'katolik', true, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 6, 'kk_name' => 'Metodius Gea', 'biduk' => true, 'no_biduk' => 'K000549998', 'kontak' => '0821 7253 7890', 'alamat' => 'Jl. Kubang Raya Dusun II Kramat Sakti Siak Hulu', 'members' => [
                ['Metodius Gea', 'Suami', 'Boroganju', 23519, 'L', 'lansia', 'katolik', true, 'katolik', 'aktif', null],
                ['Rosmaini', 'Istri', 'Padang', 25203, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['Fransisco Antoni Gea', 'Anak', 'Pekanbaru', 34931, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
                ['Agnesia Liliyanti Gea', 'Anak', 'Pekanbaru', 36758, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 7, 'kk_name' => 'Timotius Otani Zega', 'biduk' => true, 'no_biduk' => 'K000558952', 'kontak' => '0812 6804 8259', 'alamat' => 'Perum Grand Gaza Al-Hadi Blok L/14 Kubang', 'members' => [
                ['Timotius Otani Zega', 'Suami', 'Aramo', 27084, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['Rosalina Harefa', 'Istri', "Loloana'a", 29997, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['Bernadeth Nadine Zega', 'Anak', 'Aramo', 39191, 'P', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', 'Belajar Luar Kota'],
                ['Chatarine Angelica Zega', 'Anak', 'Palangkaraya', 39567, 'P', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', 'Belajar Luar Kota'],
                ['Stefani Carolina Zega', 'Anak', 'Kampar', 40173, 'P', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['Roberto Rofan Zega', 'Anak', 'Pekanbaru', 40570, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['Guido Alfons Zega', 'Anak', 'Pekanbaru', 41583, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['Maria Fortees Zega', 'Anak', 'Kampar', 43540, 'P', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 8, 'kk_name' => 'Arseterius Darsono Situmorang', 'biduk' => true, 'no_biduk' => 'K000587479', 'kontak' => '0822 7332 2888', 'alamat' => 'Perum Mutiara Sialang Indah Blok A/9 Siak Hulu', 'members' => [
                ['Arseterius Darsono Situmorang', 'Suami', 'Tarutung Baru', 27935, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', 'Stay Minas'],
                ['Florentin Sureiny Zofresia Br. Tarigan', 'Istri', 'Kabanjahe', 31893, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', 'Stay Minas'],
                ['Francesco Given Alvaro Situmorang', 'Anak', 'Pekanbaru', 39583, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', 'Stay Minas'],
                ['Axel William Situmorang', 'Anak', 'Pekanbaru', 40661, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', 'Stay Minas'],
                ['Filippo Pedro Situmorang', 'Anak', 'Pekanbaru', 43715, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', 'Stay Minas'],
                ['Claire Situmorang', 'Anak', 'Pekanbaru', 44460, 'P', 'anak', 'katolik', false, 'belum_menikah', 'aktif', 'Stay Minas'],
            ]],
            ['no' => 9, 'kk_name' => 'ADE NOVERI GOGO SARAGIH', 'biduk' => true, 'no_biduk' => null, 'kontak' => '081371683104 / 081372778458', 'alamat' => 'Perumahan Bukit Permai IV Blok L, Jl. Purnama Ujung', 'members' => [
                ['ADE NOVERI GOGO SARAGIH', 'Suami', 'Ujung Batu', 32108, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['Meity Ernita Putriani Sitorus', 'Istri', 'Pangkalan Susu', 31927, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['Imanuel Hasiholan Saragih', 'Anak', 'Pekanbaru', 42019, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['Theresia Uli Artha Saragih', 'Anak', 'Pekanbaru', 43194, 'P', 'anak', 'belum_baptis', false, 'belum_menikah', 'aktif', null],
                ['Amiel Cristo Benedictus Saragih', 'Anak', 'Pekanbaru', 43914, 'L', 'anak', 'belum_baptis', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 10, 'kk_name' => 'Agustinus Sumarno', 'biduk' => true, 'no_biduk' => 'K000558940', 'kontak' => '08136551980', 'alamat' => 'Jl. Intan Blok F No. 15 Perumahan Sidomulyo Residence Kartama', 'members' => [
                ['Agustinus Sumarno', 'Suami', 'Ngawi', 27121, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['Theresia Sri Krismiati', 'Istri', 'Banjarmasin', 29389, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['Fransiska Agrisha Dian Maylinda', 'Anak', 'Pekanbaru', 40313, 'P', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['Rafael Arya Aditya', 'Anak', 'Merangin', 41916, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 11, 'kk_name' => 'Kornelius Ary Utomo', 'biduk' => true, 'no_biduk' => 'K000662677', 'kontak' => null, 'alamat' => null, 'members' => [
                ['Kornelius Ary Utomo', 'KK', 'Pekanbaru', 36250, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
                ['Patricia Endah Septiana', 'Adik', 'Pekanbaru', 37158, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
                ['Angelina Ayu Utama', 'Adik', 'Pekanbaru', 38048, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 12, 'kk_name' => 'ATER ANTONIUS TAMBA', 'biduk' => false, 'no_biduk' => null, 'kontak' => '08126800253', 'alamat' => 'Pahlawan Kerja No 32 Marpoyan Damai', 'members' => [
                ['ATER ANTONIUS TAMBA', 'Suami', 'Simbolon', null, 'L', 'lansia', 'katolik', true, 'katolik', 'aktif', null],
                ['Dorlin Simanullang', 'Istri', 'Lubuk Pakam', null, 'P', 'lansia', 'katolik', true, 'katolik', 'aktif', null],
                ['Fransiska Berlian Anita Sari Tamba', 'Anak', 'Pekanbaru', null, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', 'Bekerja Luar Kota'],
            ]],
            ['no' => 13, 'kk_name' => 'DAMIANUS JULIET', 'biduk' => true, 'no_biduk' => null, 'kontak' => '081275492274', 'alamat' => 'Jalan KH. Nasution Kubang Jaya', 'members' => [
                ['DAMIANUS JULIET', 'Suami', null, 24253, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['Heningsih', 'Istri', 'Pekanbaru', 27376, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['Robert Christianto', 'Anak', 'Pekanbaru', 33180, 'L', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', 'Bekerja Luar Kota'],
                ['Frengki Crisyunianto', 'Anak', 'Pekanbaru', 33615, 'L', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', 'Bekerja Luar Kota'],
                ['Oktri Cris Prakoso Wibowo', 'Anak', 'Pekanbaru', 36438, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', 'Bekerja Luar Kota'],
            ]],
            ['no' => 14, 'kk_name' => 'DAVID KIA HELAN', 'biduk' => true, 'no_biduk' => 'K000558958', 'kontak' => '08127690907', 'alamat' => 'Jalan Purnama Gang Pinang, Desa Pandau Jaya, Siak Hulu', 'members' => [
                ['DAVID KIA HELAN', 'Suami', 'Labanuba', 25556, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['Riana Ester', 'Istri', 'Palembang', 25193, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['Paskalis Pati Gowin', 'Anak', 'Pekanbaru', 41356, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 15, 'kk_name' => 'DENNY SANDRA', 'biduk' => false, 'no_biduk' => null, 'kontak' => '085215741549', 'alamat' => 'Jalan KH. Nasution (Bintang Rezeki Motor)', 'members' => [
                ['DENNY SANDRA', 'Suami', null, null, 'L', 'lansia', 'katolik', false, 'katolik', 'aktif', null],
                ['DIONISIA', 'Istri', 'Padang', 18972, 'P', 'lansia', 'katolik', true, 'katolik', 'aktif', null],
            ]],
            ['no' => 16, 'kk_name' => 'VINSENTIUS (dokter)', 'biduk' => true, 'no_biduk' => 'K000558946', 'kontak' => '081371469207', 'alamat' => 'Jalan KH. Nasution No. 27 C Marpoyan Damai', 'members' => [
                ['VINSENTIUS (dokter)', 'Suami', 'T. Balai Karimun', 24073, 'L', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['SURYANI', 'Istri', 'Padang Panjang', 24864, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['JOSHUA TANUWIJAYA', 'Anak', 'Lipat Kain', 36254, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
                ['AGNES STEPHANI TANUWIJAYA', 'Anak', 'Pekanbaru', 37489, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', 'Luar Kota'],
            ]],
            ['no' => 17, 'kk_name' => 'ELIAS KARIAMAN PARDINGOTAN GIRSANG', 'biduk' => true, 'no_biduk' => null, 'kontak' => '081362356021 / 081267268117', 'alamat' => 'Perum BMP IV Blok A No. 37 Jalan Purnama Ujung Siak Hulu', 'members' => [
                ['ELIAS KARIAMAN PARDINGOTAN GIRSANG', 'Suami', 'Labanuba', 25497, 'L', 'dewasa', 'belum_baptis', false, 'katolik', 'aktif', 'Suami Belum Baptis katolik'],
                ['ERNA RISMAWATI SARAGAI', 'Istri', 'Panetonga', 25866, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['ELISABBETH KASIH MATRIONE G.', 'Anak', 'Pekanbaru', 38807, 'P', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', 'Kuliah di Medan'],
            ]],
            ['no' => 18, 'kk_name' => 'FRANSISKA SUCIATI', 'biduk' => true, 'no_biduk' => 'K000587835', 'kontak' => '081371161855', 'alamat' => 'Jalan KH. Nasution Gang Cendana No. 78', 'members' => [
                ['FRANSISKA SUCIATI', 'KK', 'Tulung Agung', 21217, 'P', 'lansia', 'katolik', true, 'janda_duda', 'aktif', 'Janda'],
            ]],
            ['no' => 19, 'kk_name' => 'F.X. SUPANUT', 'biduk' => true, 'no_biduk' => 'K000558960', 'kontak' => '081268786745', 'alamat' => 'Jalan Kuaran Marpoyan', 'members' => [
                ['F.X. SUPANUT', 'KK', 'Solo', 16140, 'L', 'lansia', 'katolik', false, 'janda_duda', 'meninggal', 'Duda'],
                ['ANIK. S', 'Anak', 'Pekanbaru', 25962, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
                ['AYU MARVANINGSIH', 'Cucu', 'Pekanbaru', 41430, 'P', 'anak', 'katolik', false, 'belum_menikah', 'aktif', 'Belum terdaftar dalam KK Biduk'],
            ]],
            ['no' => 20, 'kk_name' => 'FERDINANDUS NIPA', 'biduk' => true, 'no_biduk' => 'K000558964', 'kontak' => '08126828789', 'alamat' => 'Jalan Karya Cipta Blok A No. 3', 'members' => [
                ['FERDINANDUS NIPA', 'Suami', 'Ende', 29063, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['TIURMA FRANSISKA SITANGGANG', 'Istri', 'Sibolga', 31003, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['BERNADETTE FILIA KAIRA NIPA', 'Anak', 'Pekanbaru', 40284, 'P', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['LEANDER FINNEGAN KENAN NIPA', 'Anak', 'Pekanbaru', 40966, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 21, 'kk_name' => 'GERARDUS GEREN SIGIRO', 'biduk' => true, 'no_biduk' => 'K000518705', 'kontak' => '085363822812', 'alamat' => 'Jalan Purnama X Pandau Jaya', 'members' => [
                ['GERARDUS GEREN SIGIRO', 'Suami', 'Binjai', 31215, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['RESTI VERENA BR. SIJABAT', 'Istri', 'Samosir', 25571, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['REGINA NOVIANTI BR. SIGIRO', 'Anak', 'Pekanbaru', 37036, 'P', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['PATRISIUS JODI SIGIRO', 'Anak', 'Pekanbaru', 37709, 'L', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', 'Dinas Kerja Luar Kota'],
                ['CECILIA NOVELA BR. SIGIRO', 'Anak', 'Pekanbaru', 39389, 'P', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['KATARINA ANGELIA BR. SIGIRO', 'Anak', 'Pekanbaru', 40008, 'P', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 22, 'kk_name' => 'HAPOSAN TUMANGGOR', 'biduk' => true, 'no_biduk' => 'K000587836', 'kontak' => '081269218413 / 085271815576', 'alamat' => 'Jalan Pahlawan Kerja Gang Dame', 'members' => [
                ['HAPOSAN TUMANGGOR', 'Suami', 'Batu Tunggal', 28478, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['HINTAWI HASUGIAN', 'Istri', 'Amborang', 30276, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['CHARLOS DOMELO TUMANGGOR', 'Anak', 'Pekanbaru', 39446, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
                ['CHACHA CEROL TUMANGGOR', 'Anak', 'Pekanbaru', 40742, 'P', 'anak', 'katolik', true, 'belum_menikah', 'aktif', null],
                ['CHARDO PASKAH', 'Anak', 'Pekanbaru', 44289, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 23, 'kk_name' => 'HARTANTO', 'biduk' => true, 'no_biduk' => 'K000662679', 'kontak' => '08117313333 / 081372024455', 'alamat' => 'Jalan KH. Nasution (Global Plastik)', 'members' => [
                ['HARTANTO', 'Suami', 'Pekanbaru', 32432, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['MONICA HALIM', 'Istri', 'Pekanbaru', 32758, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['FELIX ALPHONSUS KWOK', 'Anak', 'Pekanbaru', 43593, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['OLIVIA FAUSTIN KWOK', 'Anak', 'Pekanbaru', 44380, 'P', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 24, 'kk_name' => 'HERBERT ERWIN NOVIANTO SIREGAR', 'biduk' => true, 'no_biduk' => 'K000588154', 'kontak' => '085379993340', 'alamat' => 'Jl. Nurkarmila No. 7 Kartama Marpoyan Damai', 'members' => [
                ['HERBERT ERWIN NOVIANTO SIREGAR', 'Suami', 'Medan', 29542, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['MARTUTUR SIHOL MARITO SIMBOLON', 'Istri', 'Palipi', 31005, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['DANIEL MATHEW', 'Anak', 'Jakarta', 39611, 'L', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 25, 'kk_name' => 'HOTBIN SILABAN', 'biduk' => true, 'no_biduk' => 'K000557801', 'kontak' => '085278223575', 'alamat' => 'Jalan Kartama I, Marpoyan Damai', 'members' => [
                ['HOTBIN SILABAN', 'Suami', 'Sidikalang', 25678, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['LAMBAS THERESIA SIMAMORA', 'Istri', 'Dolok Sanggul', 30130, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['FERNANDO GUSLIAN SILABAN', 'Anak', 'Pekanbaru', 38202, 'L', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['ARI CHRISTIAN SILABAN', 'Anak', 'Pekanbaru', 39092, 'L', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['IRENE SANTA BRIGITA SILABAN', 'Anak', 'Pekanbaru', 41103, 'P', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 26, 'kk_name' => 'HOTMATUA BENEDIKTUS L. BATU', 'biduk' => true, 'no_biduk' => 'K000558948', 'kontak' => null, 'alamat' => 'Perumahan Perdana Blok M No. 5 Jalan Ramba Raya Kubang', 'members' => [
                ['HOTMATUA BENEDIKTUS L. BATU', 'Suami', 'Hutagodang', 25936, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['ROSPINA SIMANJUNTAK', 'Istri', 'Nagasaribu', 25621, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['BENGET FREZKY LUMBAN BATU', 'Anak', 'Pekanbaru', 35591, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 27, 'kk_name' => 'JAIMAR PANJAITAN', 'biduk' => true, 'no_biduk' => 'K000587458', 'kontak' => '081223667341 / 082268488572', 'alamat' => 'Jl. Pahlawan Kerja No. (Pasar Kaget) Marpoyan Damai', 'members' => [
                ['JAIMAR PANJAITAN', 'Suami', 'Lumban Tala', 22892, 'L', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['SERSER SIANTURI', 'Istri', 'Lumban Tala', 25914, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['THERESIA PANJAITAN', 'Anak', 'Pekanbaru', 35757, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
                ['JHON WEDY PANJAITAN', 'Anak', 'Pekanbaru', 36415, 'L', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['JHON ABEL PANJAITAN', 'Anak', 'Pekanbaru', 37234, 'L', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['JHON WELSIUS PANJAITAN', 'Anak', 'Pekanbaru', 40678, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 28, 'kk_name' => 'JHONI EFFENDI BOIOLIFU DUHA', 'biduk' => false, 'no_biduk' => null, 'kontak' => '082170475878 / 082389362976', 'alamat' => 'Jalan Alamanda Ujung (Kartama)', 'members' => [
                ['JHONI EFFENDI BOIOLIFU DUHA', 'Suami', null, 27922, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['YUSNIWATI LAOWO', 'Istri', null, 31694, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['SALVATORE BOIOLIFU DUHA', 'Anak', null, 42170, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['BENEDIKTUS CAVIN BOIOFILI DUHA', 'Anak', null, 42716, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 29, 'kk_name' => 'LAMBERTUS BURI RAIN', 'biduk' => true, 'no_biduk' => null, 'kontak' => '0812 7627 045', 'alamat' => 'Jalan Purnama Gang Pinang Siak Hulu', 'members' => [
                ['LAMBERTUS BURI RAIN', 'Suami', 'Nihaone', 23867, 'L', 'lansia', 'katolik', true, 'katolik', 'aktif', null],
                ['MONIKA YONA ESTER', 'Istri', null, 25407, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['ANNEKE INABOLEN BURI RAIN', 'Anak', 'Pekanbaru', 38884, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 30, 'kk_name' => 'LUSIANUS OTANI TELAUMBANUA', 'biduk' => true, 'no_biduk' => 'K000558912', 'kontak' => '081275350888', 'alamat' => 'Perumahan Pandau Permai Blok A-7/25 Siak Hulu', 'members' => [
                ['LUSIANUS OTANI TELAUMBANUA', 'Suami', 'Tuhemberau', 27323, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['LITINA GULO', 'Istri', 'Hayo Nias', 28072, 'P', 'dewasa', 'belum_baptis', false, 'katolik', 'aktif', null],
                ['MELVA MULIANA TELAUMBANUA', 'Anak', 'Pekanbaru', 37449, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
                ['HAGGA KIANO HIERONYMUS TELAUMBANUA', 'Anak', 'Pekanbaru', 43869, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 31, 'kk_name' => 'PARLIN HALOMOAN SINAGA', 'biduk' => true, 'no_biduk' => 'K000587843', 'kontak' => '08126814579', 'alamat' => 'Komplek BBI Holtikultura Marpoyan Jalan KH. Nasution', 'members' => [
                ['PARLIN HALOMOAN SINAGA', 'Suami', 'Lumban Uruk', 26726, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['HOTMAULI SILALAHI', 'Istri', 'Repa', 28239, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['NATHAN ALVARO H. SINAGA', 'Anak', 'Medan', 41158, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['FEBIOLA ANASTASIA SINAGA', 'Anak', 'Pekanbaru', 41671, 'P', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 32, 'kk_name' => 'MARIUS JUMARI', 'biduk' => true, 'no_biduk' => 'K000557799', 'kontak' => '08127686660', 'alamat' => 'Perum Citra Mas Colour Land C-8 Siak Hulu', 'members' => [
                ['MARIUS JUMARI', 'Suami', 'Pekanbaru', 28155, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['VERONIKA SIMANJUNTAK', 'Istri', 'Huta Bulu', 32145, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['SISILIA ANGELINE MARISCA', 'Anak', 'Pekanbaru', 39097, 'P', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', 'Kuliah di Semarang'],
                ['LAURENSIA', 'Anak', 'Pekanbaru', 40379, 'P', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['NATHANAEL SUBASTIAN', 'Anak', 'Pekanbaru', 42712, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 33, 'kk_name' => 'MATEUS LAGAM', 'biduk' => true, 'no_biduk' => 'K000558968', 'kontak' => '081260300627', 'alamat' => 'Jalan KH. Nasution Gang Damai', 'members' => [
                ['MATEUS LAGAM', 'Suami', 'Manggarai', 25102, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['Veronica Ardiyah Trisyani', 'Istri', 'Solo Baru', 27325, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['Christine Jeni Verlanda Omba', 'Anak', 'Yogyakarta', 37007, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
                ['Arnoldus Satria Kurniawan Lagam', 'Anak', 'Pekanbaru', 37912, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', 'Kuliah di Medan'],
                ['Valencia Gracia Putri Japang', 'Anak', 'Pekanbaru', 38620, 'P', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 34, 'kk_name' => 'MIAN TAMBUNAN', 'biduk' => true, 'no_biduk' => 'K000558926', 'kontak' => '081371922605', 'alamat' => 'Jalan Pahlawan Kerja Gang Dame', 'members' => [
                ['MIAN TAMBUNAN', 'KK', 'Gomit', 26070, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['SANTA ANGELIA', 'Anak', 'Pekanbaru', 36255, 'P', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', 'Anak Belum Masuk KK (NIK Double)'],
            ]],
            ['no' => 35, 'kk_name' => 'LEONARDO ARMINTO LUMBAN BATU', 'biduk' => true, 'no_biduk' => null, 'kontak' => null, 'alamat' => 'Jalan Pahlawan Kerja Gang Dame', 'members' => [
                ['LEONARDO ARMINTO LUMBAN BATU', 'Suami', 'Pekanbaru', '06 Juli 1995', 'L', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['Erni (Theodora)', 'Istri', 'Kelepuk', 34588, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
            ]],
            ['no' => 36, 'kk_name' => 'OPEN DARWIN SINAGA', 'biduk' => true, 'no_biduk' => 'K000514945', 'kontak' => '081380613852', 'alamat' => 'Perumahan Ginting II Blok B 11 No. 18 Kubang Jaya', 'members' => [
                ['OPEN DARWIN SINAGA', 'Suami', 'Lumban Sorit', 30593, 'L', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['KLARA BR. SIRINGO-RINGO', 'Istri', 'P. Sidempuan', 29006, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['SILVIA GRACIA FEBIOLA SINAGA', 'Anak', 'Kubang', 40591, 'P', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['Alexander Fransiskus Satria Sinaga', 'Anak', 'Kubang', 41359, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['NOEL CARLOS MARCELINO SINAGA', 'Anak', 'Pekanbaru', 42480, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 37, 'kk_name' => 'PAULUS BIGMAN JOHNSON MANURUNG', 'biduk' => true, 'no_biduk' => 'K000588188', 'kontak' => '0813 7175 9949', 'alamat' => 'Jalan KH. Nasution (Belakang bank BNI)', 'members' => [
                ['PAULUS BIGMAN JOHNSON MANURUNG', 'Suami', 'Rengat', 23319, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['NURHAIDA', 'Istri', 'Pekanbaru', 25410, 'P', 'dewasa', 'belum_baptis', false, 'katolik', 'aktif', 'Istri baptis HKBP (Belum baptis Katolik)'],
                ['Yohanes Patty Raja', 'Anak', 'Jakarta', 35965, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', 'Dinas Kerja Luar Kota'],
                ['Yohana Amanda', 'Anak', 'Jakarta', 33582, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', 'Dinas Kerja Luar Kota'],
                ['Yonathan Sahala Wibowo Manurung', 'Anak', 'Pekanbaru', 35214, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', 'Dinas Kerja Luar Kota'],
                ['Yolanda Cecilia', 'Anak', 'Pekanbaru', 36557, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', 'Dinas Kerja Luar Kota'],
                ['Yoel Kethleen Amelia', 'Anak', 'Pekanbaru', 37213, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
                ['YOSE ARMANDO MANURUNG', 'Anak', 'Pekanbaru', 33948, 'L', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 38, 'kk_name' => 'PAULUS KELO SILA', 'biduk' => true, 'no_biduk' => null, 'kontak' => '081371395961 / 081268780662', 'alamat' => 'Jalan Purnama IV Gang Panut Siak Hulu', 'ket' => 'Belum Daftar KK Biduk', 'members' => [
                ['PAULUS KELO SILA', 'Suami', null, null, 'L', 'lansia', 'katolik', true, 'katolik', 'aktif', null],
                ['ENI SUSILOWATI', 'Istri', null, null, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['CHRISTANO FISHER AMSILA', 'Anak', null, null, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
                ['BASTIAN JULIO AMSILA', 'Anak', null, null, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 39, 'kk_name' => 'YOSEPH FREINADEMETZ AMSILA', 'biduk' => false, 'no_biduk' => null, 'kontak' => null, 'alamat' => null, 'members' => [
                ['YOSEPH FREINADEMETZ AMSILA', 'KK', 'Pekanbaru', '2/29/95', 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', 'Tanggal lahir asli tercatat 2/29/95'],
                ['ESTER LIANA AMSILA', 'Adik', null, null, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', 'Menikah Februari 2026'],
            ]],
            ['no' => 40, 'kk_name' => 'MEIWAN FRISKA PUTRI HIA (Alm. Pingki)', 'biduk' => true, 'no_biduk' => 'K000558417', 'kontak' => null, 'alamat' => 'Perumahan Pandau Permai Blok A-7/25 Siak Hulu', 'members' => [
                ['MEIWAN FRISKA PUTRI HIA (Alm. Pingki)', 'KK', 'Gunung Tuah', 36665, 'P', 'dewasa', 'belum_baptis', false, 'katolik', 'aktif', 'Protestan'],
                ['NOAH ATHANASIUS TELAUMBANUA', 'Anak', 'Pekanbaru', 43979, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 41, 'kk_name' => 'RAFLES SINAMBELA', 'biduk' => true, 'no_biduk' => 'K000588177', 'kontak' => '081276459680', 'alamat' => 'Perumahan Griya Kencana Blok G / 17 Kubang Siak Hulu', 'members' => [
                ['RAFLES SINAMBELA', 'Suami', 'Padang Nabidan', 26397, 'L', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['LINDA SITUMORANG', 'Istri', 'Tebing Tinggi', 27545, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['MAGDALENA NADA CRISTINE', 'Anak', 'Pekanbaru', 36035, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', 'Menikah 8 Agustus 2026 / Luar Kota'],
                ['YOHANES TAMAMA', 'Anak', 'Pekanbaru', 36462, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
                ['ANDREAS ADE JOU HARTA', 'Anak', 'Kubang', 38377, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
                ['Magdalena Rada Mutiara Sari', 'Anak', 'Kubang', 39358, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 42, 'kk_name' => 'RAMSES REMIGIUS SIREGAR', 'biduk' => true, 'no_biduk' => 'K000558429', 'kontak' => '082172512071', 'alamat' => 'Dusun III Bencah Pudu Permai - Kubang', 'members' => [
                ['RAMSES REMIGIUS SIREGAR', 'Suami', 'Pematang Siantar', 22440, 'L', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['DANNI BR. SITINJAK', 'Istri', 'Lumban Gaol', 26147, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['JHON WESLEY SIREGAR', 'Anak', 'Pekanbaru', 35936, 'L', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', 'Menikah 04/07/2026 dengan Wini Kristiani / Luar Kota'],
                ['EKO SEBASTIAN SIREGAR', 'Anak', 'Pekanbaru', 36987, 'L', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['JOAN MICHAEL SIREGAR', 'Anak', 'Pekanbaru', 37794, 'L', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 43, 'kk_name' => 'RANTO PANAHATAN BARIMBING', 'biduk' => true, 'no_biduk' => 'K000549981', 'kontak' => '082384881699 / 087893843313', 'alamat' => 'Perum Citra Mas Colours Land C / 14 Siak Hulu', 'members' => [
                ['RANTO PANAHATAN BARIMBING', 'Suami', null, 29884, 'L', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['RASKANINA BR. GINTING', 'Istri', null, 30207, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['KRISTABEL FEBIOLA BR. BARIMBING', 'Anak', 'Pekanbaru', 40411, 'P', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['KATRIEL BARIMBING', 'Anak', 'Pekanbaru', 42955, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['Marvin Valentinus Barimbing', 'Anak', 'Pekanbaru', 44972, 'L', 'anak', 'belum_baptis', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 44, 'kk_name' => 'ROHANI SITUMORANG', 'biduk' => true, 'no_biduk' => 'K000587862', 'kontak' => '081365539372', 'alamat' => 'Perum Kharisma Blok C 11 Jalan Purnama Ujung Siak Hulu', 'members' => [
                ['ROHANI SITUMORANG', 'KK', 'Medan', 26331, 'P', 'dewasa', 'katolik', false, 'janda_duda', 'aktif', 'Single Parents'],
                ['BRIQZIDA ALVES PUTRI', 'Anak', 'Pekanbaru', 37106, 'P', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['ALLESANDRO ALVES', 'Anak', 'Pekanbaru', 38443, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
                ['MARGARETH JACQUALINE ALVES', 'Anak', 'Pekanbaru', 39751, 'P', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 45, 'kk_name' => 'SANTINO GOMES', 'biduk' => true, 'no_biduk' => 'K000558919', 'kontak' => '0812 7773 0350', 'alamat' => 'Jalan Ketapang No. 18 Marpoyan Damai', 'members' => [
                ['SANTINO GOMES', 'Suami', 'Lospalos', 29373, 'L', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['EMILIANA ARUM SASONGKO', 'Istri', 'Tanjung Pinang', 31225, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['GABRIEL DEVANITO GOMES', 'Anak', 'Pekanbaru', 40464, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['BRIGITA AHALIA GOMES', 'Anak', 'Pekanbaru', 41924, 'P', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 46, 'kk_name' => 'SAUT MARTUA LANDU ALDUS SIGIRO', 'biduk' => true, 'no_biduk' => 'K000557807', 'kontak' => '08119408221', 'alamat' => 'Perum Gading Marpoyan Blok A5/11 Pandau Jaya, Siak Hulu - Kampar', 'members' => [
                ['SAUT MARTUA LANDU ALDUS SIGIRO', 'Suami', 'Binjai', 25729, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['Yessie Angraini Monika Magdalena', 'Istri', 'Bangkinang', 31792, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['MARSHAL WILANMER Sirilus Sigiro', 'Anak', 'Pekanbaru', 36704, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', 'Dinas Kerja Luar Kota'],
                ['Martina Widya Margereta Sigiro', 'Anak', 'Pekanbaru', 37286, 'P', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', 'Dinas Kerja Luar Kota'],
                ['Genelbe Sandy Eleanora Sigiro', 'Anak', 'Pekanbaru', 43501, 'P', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['Hinsa Andika Jalasve Hieronimus Sigiro', 'Anak', 'Pekanbaru', 44094, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 47, 'kk_name' => 'SIPRIANUS RATA', 'biduk' => true, 'no_biduk' => 'K000558929', 'kontak' => '081364138986', 'alamat' => 'Jalan Purnama IV Gang Panut Siak Hulu', 'members' => [
                ['SIPRIANUS RATA', 'Suami', 'Ende', 26019, 'L', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['MARIA EMI SRI REJEKI', 'Istri', null, 26424, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['FIRGINIA ANGELIA RUGA', 'Anak', 'Pekanbaru', 38497, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', 'Dinas Kerja Luar Kota'],
            ]],
            ['no' => 48, 'kk_name' => 'STEFANUS ABADAO', 'biduk' => true, 'no_biduk' => null, 'kontak' => '081268701866', 'alamat' => 'Jalan Purnama Gang Pinang Siak Hulu', 'members' => [
                ['STEFANUS ABADAO', 'Suami', 'Flores', 26659, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['AAN SUGIANINGSIH', 'Istri', 'Purworejo', 28716, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['Yudas Tadeus Eugene Nara Manuk', 'Anak', 'Purworejo', 37862, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
                ['Clarita Aviliani Gracia Susanti', 'Anak', 'Pekanbaru', 38510, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', 'Luar Kota'],
            ]],
            ['no' => 49, 'kk_name' => 'HELENA SUWARTI', 'biduk' => true, 'no_biduk' => 'K000559354', 'kontak' => '081371888191', 'alamat' => 'Komplek Pertanian BLPP Marpoyan', 'ket' => 'Suami dan Anak-Anak Protestan', 'members' => [
                ['HELENA SUWARTI', 'KK', 'Gd. Meneng', 26173, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', 'Suami dan Anak-Anak Protestan'],
            ]],
            ['no' => 50, 'kk_name' => 'THAMRIN SITINJAK', 'biduk' => true, 'no_biduk' => 'K000518758', 'kontak' => '081371838130 / 081276709707', 'alamat' => 'Perum Griya Kubang Lestari Blok G/2', 'members' => [
                ['THAMRIN SITINJAK', 'Suami', 'Lumban Sitinjak', 26494, 'L', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['DORMARITA MARBUN', 'Istri', 'Parmonangan', 33846, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['KRISTIAN TAMAPO SITINJAK', 'Anak', 'Pekanbaru', 37322, 'L', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['RAFAEL MALONA SITINJAK', 'Anak', 'Pekanbaru', 38569, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', 'Study ke luar kota'],
                ['GILBERT NICOLAS SITINJAK', 'Anak', 'Pekanbaru', 38896, 'L', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['CESILIA MARGARETH SITINJAK', 'Anak', 'Pekanbaru', 40263, 'P', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 51, 'kk_name' => 'THEODORE GAZALI', 'biduk' => true, 'no_biduk' => 'K000558407', 'kontak' => '081332056222', 'alamat' => 'Perum Kartama Raya Blok F-23', 'keaktifan' => 'tidak_aktif', 'ket' => 'Tidak aktif', 'members' => [
                ['THEODORE GAZALI', 'Suami', 'Padang', 29021, 'L', 'dewasa', 'katolik', true, 'katolik', 'tidak_aktif', 'Tidak aktif'],
                ['SILVIA WULANDINI', 'Istri', 'Padang', 29707, 'P', 'dewasa', 'katolik', true, 'katolik', 'tidak_aktif', null],
                ['ANGELA LOUISE GAZALI', 'Anak', 'Pekanbaru', 41442, 'P', 'anak', 'katolik', false, 'belum_menikah', 'tidak_aktif', null],
            ]],
            ['no' => 52, 'kk_name' => 'YOHANES BAMBANG TRI ATMOKO', 'biduk' => true, 'no_biduk' => 'K000568729', 'kontak' => '082390545694', 'alamat' => 'Jl. Kartama, Perumahan Bambu Residen No. 11 Marpoyan Damai', 'members' => [
                ['YOHANES BAMBANG TRI ATMOKO', 'Suami', 'Klaten', 25074, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['HESTY RONNY ROMAULI TAMBA', 'Istri', 'Pekanbaru', 25851, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['ALOYSIUS CHRIATIAN FERNANDO', 'Anak', 'Pekanbaru', 36818, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
                ['ELISABETH BRACIA TRIHAPSARI', 'Anak', 'Pekanbaru', 40805, 'P', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 53, 'kk_name' => 'YOHANES JOKO SASMITO', 'biduk' => true, 'no_biduk' => 'K000558970', 'kontak' => '085355729999', 'alamat' => 'Jalan KH. Nasution Gang Cendana No. 2', 'members' => [
                ['YOHANES JOKO SASMITO', 'Suami', 'Pekanbaru', 27192, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['TOLIANA HUTABARAT', 'Istri', 'Patumpangan', 27619, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['YOHANA MELISA', 'Anak', 'Pekanbaru', 37037, 'P', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', 'Dinas Kerja Luar Kota'],
                ['DANIEL ALFONSO', 'Anak', 'Pekanbaru', 38477, 'L', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 54, 'kk_name' => 'RAMINA SUARTI', 'biduk' => true, 'no_biduk' => 'K000559347', 'kontak' => null, 'alamat' => 'Jalan KH. Nasution Gang Cendana No. 2', 'ket' => 'Tidak diikutkan dalam iuran sosial karena sudah Lansia', 'members' => [
                ['RAMINA SUARTI', 'KK', 'Malang', 15811, 'P', 'lansia', 'katolik', false, 'janda_duda', 'aktif', 'Lansia'],
            ]],
            ['no' => 55, 'kk_name' => 'YOHANES SUMANTRI IBRAHIM', 'biduk' => true, 'no_biduk' => 'K000558939', 'kontak' => '085363277661', 'alamat' => 'Jalan KH. Nasution No. 33', 'members' => [
                ['YOHANES SUMANTRI IBRAHIM', 'Suami', 'Padang', 24604, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['KLARA GUSTINA', 'Istri', 'Pekanbaru', 26891, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['ANGELA', 'Anak', 'Pekanbaru', 35434, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
                ['ANGELO ADRIAN', 'Anak', 'Pekanbaru', 37644, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 56, 'kk_name' => 'YUSUP LUBIS', 'biduk' => true, 'no_biduk' => 'K000518274', 'kontak' => '0823 8330 2770', 'alamat' => 'Jalan Hunter Kartama, Marpoyan Damai', 'members' => [
                ['YUSUP LUBIS', 'Suami', 'Pematang Siantar', 23134, 'L', 'lansia', 'katolik', true, 'katolik', 'aktif', null],
                ['NETTY TARULINA Br. MARBUN', 'Istri', 'Medan', 25884, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['YOHANES PERIYANTO LUBIS', 'Anak', 'Pekanbaru', 35836, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
                ['YUSLIANTI MADALENA LUBIS', 'Anak', 'Pekanbaru', 36797, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
                ['ADINATA JEMS YOEL LUBIS', 'Anak', 'Pekanbaru', 40552, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 57, 'kk_name' => 'ERIC HAMEXRYAN', 'biduk' => true, 'no_biduk' => null, 'kontak' => '082174332420', 'alamat' => 'Perum Residence Sidomulyo Pekanbaru', 'members' => [
                ['ERIC HAMEXRYAN', 'Suami', null, 31381, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['Krisna Natalia Sitompul', 'Istri', null, 31761, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['Aurora Belicia Panggabean', 'Anak', null, 44094, 'P', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 58, 'kk_name' => 'NGIRO LEO AGUNG', 'biduk' => true, 'no_biduk' => 'K00557796', 'kontak' => null, 'alamat' => null, 'members' => [
                ['NGIRO LEO AGUNG', 'Suami', 'Yogyakarta', 20833, 'L', 'lansia', 'katolik', true, 'katolik', 'aktif', null],
                ['ENDANG SRI W. MARTINA', 'Istri', 'Nganjuk', 20491, 'P', 'lansia', 'katolik', false, 'katolik', 'aktif', null],
                ['PETRUS BAYU KRISTIANTO', 'Anak', 'Nganjuk', 32220, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', 'Dinas Kerja Luar Kota'],
                ['FRANSISKA EVIROSARIANA', 'Anak', 'Tanjung Pinang', 30602, 'P', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 59, 'kk_name' => 'EMERENSIANUS SANGUR', 'biduk' => true, 'no_biduk' => 'K000662668', 'kontak' => '08117529970', 'alamat' => 'Jl. Kedondong IV Perumahan Pandau Permai Blok C. 11 No. 30 Siak Hulu', 'members' => [
                ['EMERENSIANUS SANGUR', 'KK', 'Maluku', 27281, 'L', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['Yohana Suryani Br. Bagariang', 'Istri', 'Perawang', 33451, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['Elya Meylanie Yosephine Benedicte Sangur', 'Anak', 'Serdang', 40312, 'P', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['Sean Paskalish Jinathan Heatubun', 'Anak', 'Pekanbaru', 44662, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 60, 'kk_name' => 'MARTINUS ALEXANDER SURYANTO', 'biduk' => false, 'no_biduk' => null, 'kontak' => '085355666888', 'alamat' => 'Jl. KH. Nasution', 'ket' => 'Pindah dari Padang (Daftar KK 22/6/26)', 'members' => [
                ['MARTINUS ALEXANDER SURYANTO', 'KK', null, 30767, 'L', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['IGNASIA SYLVIA ARISCA SUTJIPTO', 'Istri', null, 31520, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['CORNELIS IVANDER SURYANTO', 'Anak', null, 40971, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['IRENNA ALEVIA SURYANTO', 'Anak', null, 42558, 'P', 'anak', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 61, 'kk_name' => 'STEFANUS ADITYA BRAM PRANADJAYA', 'biduk' => true, 'no_biduk' => 'K000588183', 'kontak' => '087888881607', 'alamat' => 'Perumahan Griya Idaman Arengka 1, Jl. Pribadi No. 2', 'members' => [
                ['STEFANUS ADITYA BRAM PRANADJAYA', 'KK', 'Palembang', 32608, 'L', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['JESSICA GUNAWAN', 'Istri', 'Air Molek', 32512, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
            ]],
            ['no' => 62, 'kk_name' => 'FELIS SIANUS TELAUMBANUA', 'biduk' => true, 'no_biduk' => 'K000557794', 'kontak' => '081265857585', 'alamat' => 'Gading Marpoyan Blok A 10 No. 20', 'members' => [
                ['FELIS SIANUS TELAUMBANUA', 'KK', 'Fadoro', 31705, 'L', 'dewasa', 'katolik', false, 'katolik', 'aktif', 'Dinas Luar Kota'],
                ['PERIANI ZALUKHU', 'Istri', 'Ononamolotumula', 33469, 'P', 'dewasa', 'belum_baptis', false, 'katolik', 'aktif', 'Istri Protestan'],
                ['GENO ALLVEVA TELAUMBANUA', 'Anak', 'Sp. Basrah', 42894, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', 'Ikut Orang tua luar kota'],
                ['VEXIA LONIKA TELAUMBANUA', 'Anak', 'Sp. Basrah', 43227, 'P', 'anak', 'katolik', false, 'belum_menikah', 'aktif', 'Ikut Orang tua luar kota'],
                ['ARSENIO GEVE TELAUMBANUA', 'Anak', 'Sp. Basrah', 44159, 'L', 'anak', 'katolik', false, 'belum_menikah', 'aktif', 'Ikut Orang tua luar kota'],
                ['YESHARA GEVA TELAUMBANUA', 'Anak', 'Pandau Jaya', 45057, 'P', 'anak', 'belum_baptis', false, 'belum_menikah', 'aktif', 'Ikut Orang tua luar kota'],
            ]],
            ['no' => 63, 'kk_name' => 'IMELDA PRICILLA TANDIONO', 'biduk' => true, 'no_biduk' => 'K000617214', 'kontak' => '085365730088', 'alamat' => 'Perum Yusuf Town House Jl. Andalas Blok C No. 1', 'ket' => 'Pindah dari 6A St. Maria 19/6/26', 'members' => [
                ['IMELDA PRICILLA TANDIONO', 'KK', null, 27449, 'P', 'dewasa', 'katolik', true, 'janda_duda', 'aktif', 'Pindah dari 6A St. Maria 19/6/26'],
                ['KEVIN WIJAYA', 'Anak', null, 37796, 'L', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', null],
                ['KENJI OTTO WIJAYA', 'Anak', null, 38271, 'L', 'dewasa', 'katolik', false, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 64, 'kk_name' => 'TALIZIDUHU NDURU', 'biduk' => true, 'no_biduk' => 'K000587474', 'kontak' => '081397573126', 'alamat' => 'Jl. Kuansing Gang Kenanga', 'keaktifan' => 'tidak_aktif', 'ket' => 'Tidak Aktif', 'members' => [
                ['TALIZIDUHU NDURU', 'KK', 'Buhao', 27466, 'L', 'dewasa', 'katolik', false, 'katolik', 'tidak_aktif', 'Tidak Aktif'],
                ['SABINA SYAMINA TELAUMBANUA', 'Istri', 'Fadoro Sawo', 28814, 'P', 'dewasa', 'katolik', false, 'katolik', 'tidak_aktif', null],
                ['KURNIAWAN NDURU', 'Anak', 'Pekanbaru', 35999, 'L', 'dewasa', 'belum_baptis', false, 'belum_menikah', 'tidak_aktif', null],
                ['FEBY ALPRIANI NDURU', 'Anak', 'Pekanbaru', 37009, 'P', 'dewasa', 'katolik', false, 'belum_menikah', 'tidak_aktif', null],
            ]],
            ['no' => 65, 'kk_name' => 'RISKI GUNAWAN', 'biduk' => true, 'no_biduk' => 'K000662666', 'kontak' => null, 'alamat' => 'Jl. Mujahirin / Harapan', 'members' => [
                ['RISKI GUNAWAN', 'KK', 'Pekanbaru', 36427, 'L', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
                ['STEFANI NONI MINANTI', 'Istri', 'Bagan Batu', 34594, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
            ]],
            ['no' => 66, 'kk_name' => 'RAMLANSIUS TUMANGGOR', 'biduk' => true, 'no_biduk' => 'K000588161', 'kontak' => null, 'alamat' => 'Perum Purnama Residence Blok B-7', 'members' => [
                ['RAMLANSIUS TUMANGGOR', 'KK', 'Perawang', 34072, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['PRISCILLA ASTRID PURBA', 'Istri', 'Pekanbaru', 33869, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
            ]],
            ['no' => 67, 'kk_name' => 'BONAR SIANTURI', 'biduk' => true, 'no_biduk' => 'K000587852', 'kontak' => null, 'alamat' => 'Perum Purnama Residence Blok B-7', 'members' => [
                ['BONAR SIANTURI', 'KK', 'Medan', 31488, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['NORMA YULITA SITANGGANG', 'Istri', 'Lubuk Sikaping', 32450, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
            ]],
            ['no' => 68, 'kk_name' => 'JACKSON LIBERT (VINSENSIUS)', 'biduk' => true, 'no_biduk' => 'K000587826', 'kontak' => null, 'alamat' => 'Jalan K.H. Nasution', 'keaktifan' => 'tidak_aktif', 'ket' => 'Tidak pernah aktif (Hanya mendaftar saja)', 'members' => [
                ['JACKSON LIBERT (VINSENSIUS)', 'KK', 'Padang', 32675, 'L', 'dewasa', 'katolik', true, 'katolik', 'tidak_aktif', 'Tidak pernah aktif'],
                ['GABRIELA FRISKA SOFIAN', 'Istri', 'Jakarta', 33164, 'P', 'dewasa', 'katolik', false, 'katolik', 'tidak_aktif', null],
                ['EUGENIE NATHANIA', 'Anak', 'Pekanbaru', 44426, 'P', 'anak', 'katolik', false, 'belum_menikah', 'tidak_aktif', null],
            ]],
            ['no' => 69, 'kk_name' => 'KARDI SILABAN', 'biduk' => true, 'no_biduk' => 'K000557815', 'kontak' => null, 'alamat' => 'Jl. Pahlawan Kerja', 'members' => [
                ['KARDI SILABAN', 'KK', null, 27143, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', null],
            ]],
            ['no' => 70, 'kk_name' => 'SIMON SUGIARTO', 'biduk' => true, 'no_biduk' => 'K000558953', 'kontak' => null, 'alamat' => 'Jalan K.H. Nasution', 'members' => [
                ['SIMON SUGIARTO', 'KK', 'Ambon', 22217, 'L', 'lansia', 'katolik', false, 'katolik', 'aktif', null],
                ['SILVIA KRISWATI', 'Istri', 'Kendal', 23703, 'P', 'lansia', 'katolik', false, 'katolik', 'aktif', null],
                ['LEONARD BIMA ANTASARI', 'Anak', 'Balikpapan', 33448, 'L', 'dewasa', 'katolik', true, 'belum_menikah', 'aktif', 'Luar Kota'],
            ]],
            ['no' => 71, 'kk_name' => 'SAUT MARUBA TUA MATONDANG', 'biduk' => true, 'no_biduk' => 'K000588145', 'kontak' => null, 'alamat' => 'Kubang Jaya', 'members' => [
                ['SAUT MARUBA TUA MATONDANG', 'Suami', 'Muara Bolak', 30031, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
                ['NORMA YULITA SITANGGANG', 'Istri', 'Lubuk Sikaping', 32450, 'P', 'dewasa', 'katolik', false, 'katolik', 'aktif', null],
            ]],
            ['no' => 72, 'kk_name' => 'MUSA FINIT', 'biduk' => false, 'no_biduk' => null, 'kontak' => null, 'alamat' => null, 'ket' => 'Menikah 8 Agustus 2026', 'members' => [
                ['MUSA FINIT', 'KK', 'Oekabiti', 34218, 'L', 'dewasa', 'katolik', true, 'katolik', 'aktif', 'Menikah 8 Agustus 2026'],
                ['SCOLASTIKA PRENADIS NENA WATI', 'Istri', 'Pekanbaru', 35450, 'P', 'dewasa', 'katolik', true, 'katolik', 'aktif', null],
            ]],
        ];
    }
}
