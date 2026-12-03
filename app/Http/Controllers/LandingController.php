<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;
use App\Models\KartuKeluarga;
use App\Models\MassSchedule;
use App\Models\SiteSetting;
use App\Models\Umat;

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
            ->selectRaw("id, title, caption, category, taken_date, sort_order, is_active, updated_at, CASE WHEN image LIKE 'data:image/%' THEN '__db__' ELSE image END AS image")
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        $umatStats = Umat::query()
            ->selectRaw("
                COUNT(*) as total_umat,
                COALESCE(SUM(CASE WHEN kategori_usia = 'dewasa' THEN 1 ELSE 0 END), 0) as dewasa,
                COALESCE(SUM(CASE WHEN kategori_usia = 'anak' THEN 1 ELSE 0 END), 0) as anak,
                COALESCE(SUM(CASE WHEN kategori_usia = 'lansia' THEN 1 ELSE 0 END), 0) as lansia
            ")
            ->first();

        $stats = [
            'total_kk' => KartuKeluarga::count(),
            'total_umat' => (int) ($umatStats->total_umat ?? 0),
            'dewasa' => (int) ($umatStats->dewasa ?? 0),
            'anak' => (int) ($umatStats->anak ?? 0),
            'lansia' => (int) ($umatStats->lansia ?? 0),
        ];

        return view('landing.index', [
            'settings' => $settings,
            'schedules' => $schedules,
            'galleryItems' => $galleryItems,
            'stats' => $stats,
        ]);
    }
}
