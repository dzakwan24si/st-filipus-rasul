<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KartuKeluarga;
use App\Models\KasTransaction;
use App\Models\Umat;
use App\Models\UmatMeninggal;
use App\Models\UmatPindah;
use App\Models\UmatPindahAgama;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKk = KartuKeluarga::count();
        $bidukAda = KartuKeluarga::where('status_kk_biduk', 'ada')->count();
        $bidukPersen = $totalKk > 0 ? round(($bidukAda / $totalKk) * 100) : 0;

        $totalUmat = Umat::count();
        $dewasaL = Umat::where('kategori_usia', 'dewasa')->where('jenis_kelamin', 'L')->count();
        $dewasaP = Umat::where('kategori_usia', 'dewasa')->where('jenis_kelamin', 'P')->count();
        $anakL = Umat::where('kategori_usia', 'anak')->where('jenis_kelamin', 'L')->count();
        $anakP = Umat::where('kategori_usia', 'anak')->where('jenis_kelamin', 'P')->count();
        $lansiaL = Umat::where('kategori_usia', 'lansia')->where('jenis_kelamin', 'L')->count();
        $lansiaP = Umat::where('kategori_usia', 'lansia')->where('jenis_kelamin', 'P')->count();

        $sudahBaptis = Umat::where('status_baptis', 'katolik')->count();
        $belumBaptis = Umat::where('status_baptis', 'belum_baptis')->count();
        $nonKatolik = Umat::where('status_baptis', 'non_katolik')->count();
        $sudahKrisma = Umat::where('sudah_krisma', true)->count();

        $luarKotaL = Umat::where('is_domisili_luar_kota', true)->where('jenis_kelamin', 'L')->count();
        $luarKotaP = Umat::where('is_domisili_luar_kota', true)->where('jenis_kelamin', 'P')->count();

        $totalMasuk = (int) KasTransaction::where('jenis', 'masuk')->sum('nominal');
        $totalKeluar = (int) KasTransaction::where('jenis', 'keluar')->sum('nominal');
        $saldoKas = $totalMasuk - $totalKeluar;

        $kasLabels = [];
        $kasMasukSeries = [];
        $kasKeluarSeries = [];

        for ($i = 5; $i >= 0; $i--) {
            $m = Carbon::now('Asia/Jakarta')->subMonths($i);
            $kasLabels[] = $m->translatedFormat('M Y');
            $kasMasukSeries[] = (int) KasTransaction::where('jenis', 'masuk')
                ->whereYear('tanggal', $m->year)
                ->whereMonth('tanggal', $m->month)
                ->sum('nominal');
            $kasKeluarSeries[] = (int) KasTransaction::where('jenis', 'keluar')
                ->whereYear('tanggal', $m->year)
                ->whereMonth('tanggal', $m->month)
                ->sum('nominal');
        }

        $latestKas = KasTransaction::query()
            ->latest('tanggal')
            ->latest('id')
            ->take(5)
            ->get();

        $latestLuarKota = Umat::with('kartuKeluarga')
            ->where('is_domisili_luar_kota', true)
            ->latest('id')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'kpi' => [
                'total_kk' => $totalKk,
                'biduk_ada' => $bidukAda,
                'biduk_belum' => $totalKk - $bidukAda,
                'biduk_persen' => $bidukPersen,
                'total_umat' => $totalUmat,
                'dewasa' => $dewasaL + $dewasaP,
                'anak' => $anakL + $anakP,
                'lansia' => $lansiaL + $lansiaP,
                'sudah_baptis' => $sudahBaptis,
                'belum_baptis' => $belumBaptis,
                'non_katolik' => $nonKatolik,
                'sudah_krisma' => $sudahKrisma,
                'total_masuk' => $totalMasuk,
                'total_keluar' => $totalKeluar,
                'saldo_kas' => $saldoKas,
                'luar_kota_total' => $luarKotaL + $luarKotaP,
                'luar_kota_l' => $luarKotaL,
                'luar_kota_p' => $luarKotaP,
                'pindah_total' => UmatPindah::count(),
                'meninggal_total' => UmatMeninggal::count(),
                'pindah_agama_total' => UmatPindahAgama::count(),
            ],
            'charts' => [
                'usia_l' => [$dewasaL, $anakL, $lansiaL],
                'usia_p' => [$dewasaP, $anakP, $lansiaP],
                'sakramen' => [$sudahBaptis, $belumBaptis, $nonKatolik, $sudahKrisma],
                'kas_labels' => $kasLabels,
                'kas_masuk' => $kasMasukSeries,
                'kas_keluar' => $kasKeluarSeries,
            ],
            'latestKas' => $latestKas,
            'latestLuarKota' => $latestLuarKota,
        ]);
    }
}
