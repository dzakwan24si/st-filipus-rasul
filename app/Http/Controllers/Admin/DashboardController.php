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
        $kkAgg = KartuKeluarga::query()
            ->selectRaw("
                COUNT(*) as total_kk,
                COALESCE(SUM(CASE WHEN status_kk_biduk = 'ada' THEN 1 ELSE 0 END), 0) as biduk_ada
            ")
            ->first();
        $totalKk = (int) ($kkAgg->total_kk ?? 0);
        $bidukAda = (int) ($kkAgg->biduk_ada ?? 0);
        $bidukPersen = $totalKk > 0 ? round(($bidukAda / $totalKk) * 100) : 0;

        $umatAgg = Umat::query()
            ->selectRaw("
                COUNT(*) as total_umat,
                COALESCE(SUM(CASE WHEN kategori_usia = 'dewasa' AND jenis_kelamin = 'L' THEN 1 ELSE 0 END), 0) as dewasa_l,
                COALESCE(SUM(CASE WHEN kategori_usia = 'dewasa' AND jenis_kelamin = 'P' THEN 1 ELSE 0 END), 0) as dewasa_p,
                COALESCE(SUM(CASE WHEN kategori_usia = 'anak' AND jenis_kelamin = 'L' THEN 1 ELSE 0 END), 0) as anak_l,
                COALESCE(SUM(CASE WHEN kategori_usia = 'anak' AND jenis_kelamin = 'P' THEN 1 ELSE 0 END), 0) as anak_p,
                COALESCE(SUM(CASE WHEN kategori_usia = 'lansia' AND jenis_kelamin = 'L' THEN 1 ELSE 0 END), 0) as lansia_l,
                COALESCE(SUM(CASE WHEN kategori_usia = 'lansia' AND jenis_kelamin = 'P' THEN 1 ELSE 0 END), 0) as lansia_p,
                COALESCE(SUM(CASE WHEN status_baptis = 'katolik' THEN 1 ELSE 0 END), 0) as sudah_baptis,
                COALESCE(SUM(CASE WHEN status_baptis = 'belum_baptis' THEN 1 ELSE 0 END), 0) as belum_baptis,
                COALESCE(SUM(CASE WHEN status_baptis = 'non_katolik' THEN 1 ELSE 0 END), 0) as non_katolik,
                COALESCE(SUM(CASE WHEN sudah_krisma = 1 THEN 1 ELSE 0 END), 0) as sudah_krisma,
                COALESCE(SUM(CASE WHEN is_domisili_luar_kota = 1 AND jenis_kelamin = 'L' THEN 1 ELSE 0 END), 0) as luar_kota_l,
                COALESCE(SUM(CASE WHEN is_domisili_luar_kota = 1 AND jenis_kelamin = 'P' THEN 1 ELSE 0 END), 0) as luar_kota_p
            ")
            ->first();

        $totalUmat = (int) ($umatAgg->total_umat ?? 0);
        $dewasaL = (int) ($umatAgg->dewasa_l ?? 0);
        $dewasaP = (int) ($umatAgg->dewasa_p ?? 0);
        $anakL = (int) ($umatAgg->anak_l ?? 0);
        $anakP = (int) ($umatAgg->anak_p ?? 0);
        $lansiaL = (int) ($umatAgg->lansia_l ?? 0);
        $lansiaP = (int) ($umatAgg->lansia_p ?? 0);
        $sudahBaptis = (int) ($umatAgg->sudah_baptis ?? 0);
        $belumBaptis = (int) ($umatAgg->belum_baptis ?? 0);
        $nonKatolik = (int) ($umatAgg->non_katolik ?? 0);
        $sudahKrisma = (int) ($umatAgg->sudah_krisma ?? 0);
        $luarKotaL = (int) ($umatAgg->luar_kota_l ?? 0);
        $luarKotaP = (int) ($umatAgg->luar_kota_p ?? 0);

        $kasTotals = KasTransaction::query()
            ->selectRaw("
                COALESCE(SUM(CASE WHEN jenis = 'masuk' THEN nominal ELSE 0 END), 0) as total_masuk,
                COALESCE(SUM(CASE WHEN jenis = 'keluar' THEN nominal ELSE 0 END), 0) as total_keluar
            ")
            ->first();
        $totalMasuk = (int) ($kasTotals->total_masuk ?? 0);
        $totalKeluar = (int) ($kasTotals->total_keluar ?? 0);
        $saldoKas = $totalMasuk - $totalKeluar;

        $startMonth = Carbon::now('Asia/Jakarta')->subMonths(5)->startOfMonth();
        $monthlyRows = KasTransaction::query()
            ->selectRaw('YEAR(tanggal) as yr, MONTH(tanggal) as mo, jenis, COALESCE(SUM(nominal), 0) as total')
            ->whereDate('tanggal', '>=', $startMonth->toDateString())
            ->groupByRaw('YEAR(tanggal), MONTH(tanggal), jenis')
            ->get()
            ->keyBy(fn ($r) => sprintf('%04d-%02d-%s', $r->yr, $r->mo, $r->jenis));

        $kasLabels = [];
        $kasMasukSeries = [];
        $kasKeluarSeries = [];

        for ($i = 5; $i >= 0; $i--) {
            $m = Carbon::now('Asia/Jakarta')->subMonths($i);
            $ym = $m->format('Y-m');
            $kasLabels[] = $m->translatedFormat('M Y');
            $kasMasukSeries[] = (int) ($monthlyRows[$ym . '-masuk']->total ?? 0);
            $kasKeluarSeries[] = (int) ($monthlyRows[$ym . '-keluar']->total ?? 0);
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
