<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Support\MediaStorage;
use Illuminate\Http\Request;

class CmsGaleriController extends Controller
{
    public function index()
    {
        $items = GalleryItem::query()
            ->selectRaw("id, title, caption, category, taken_date, sort_order, is_active, updated_at, CASE WHEN image LIKE 'data:image/%' THEN '__db__' ELSE image END AS image")
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('admin.cms.galeri', [
            'items' => $items,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'taken_date' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer'],
            'caption' => ['nullable', 'string'],
            'image' => ['required', 'image', 'max:5120'],
        ]);

        $data['image'] = MediaStorage::storeImage($request->file('image'), 'cms/galeri');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        GalleryItem::create($data);

        return back()->with('success', 'Foto berhasil ditambahkan ke Galeri.');
    }

    public function update(Request $request, GalleryItem $galleryItem)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'taken_date' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer'],
            'caption' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($request->hasFile('image')) {
            MediaStorage::delete($galleryItem->image, 'cms/galeri/');
            $data['image'] = MediaStorage::storeImage($request->file('image'), 'cms/galeri');
        }

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        $galleryItem->update($data);

        return back()->with('success', 'Data foto galeri berhasil diperbarui.');
    }

    public function destroy(GalleryItem $galleryItem)
    {
        MediaStorage::delete($galleryItem->image, 'cms/galeri/');

        $galleryItem->delete();

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }
}
