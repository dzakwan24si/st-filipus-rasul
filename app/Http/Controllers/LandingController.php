<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;
use App\Models\KartuKeluarga;
use App\Models\MassSchedule;
use App\Models\SiteSetting;
use App\Models\Umat;
use Carbon\Carbon;

class LandingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::allCached();

        $schedules = MassSchedule::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $galleryItems = GalleryItem::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        $now = Carbon::now('Asia/Jakarta');
        $isSunday = $now->isSunday();

        $highlightSchedule = $isSunday
            ? $schedules->firstWhere('category', 'misa_mingguan')
            : $schedules->firstWhere('category', 'misa_harian');

        $highlightSchedule ??= $schedules->first();

        $stats = [
            'total_kk' => KartuKeluarga::count(),
            'total_umat' => Umat::count(),
            'dewasa' => Umat::where('kategori_usia', 'dewasa')->count(),
            'anak' => Umat::where('kategori_usia', 'anak')->count(),
            'lansia' => Umat::where('kategori_usia', 'lansia')->count(),
        ];

        return view('landing.index', [
            'settings' => $settings,
            'schedules' => $schedules,
            'highlightSchedule' => $highlightSchedule,
            'isSunday' => $isSunday,
            'galleryItems' => $galleryItems,
            'stats' => $stats,
        ]);
    }
}
