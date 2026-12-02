<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CmsGaleriController extends Controller
{
    public function index()
    {
        $items = GalleryItem::orderBy('sort_order')->orderByDesc('id')->get();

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

        $data['image'] = $request->file('image')->store('cms/galeri', 'public');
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
            if ($galleryItem->image && str_starts_with($galleryItem->image, 'cms/galeri/')) {
                Storage::disk('public')->delete($galleryItem->image);
            }
            $data['image'] = $request->file('image')->store('cms/galeri', 'public');
        }

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        $galleryItem->update($data);

        return back()->with('success', 'Data foto galeri berhasil diperbarui.');
    }

    public function destroy(GalleryItem $galleryItem)
    {
        if ($galleryItem->image && str_starts_with($galleryItem->image, 'cms/galeri/')) {
            Storage::disk('public')->delete($galleryItem->image);
        }

        $galleryItem->delete();

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }
}
