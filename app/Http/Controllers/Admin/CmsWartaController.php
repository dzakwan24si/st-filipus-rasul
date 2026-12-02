<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CmsWartaController extends Controller
{
    public function index()
    {
        $announcements = Announcement::orderByDesc('published_at')->orderByDesc('id')->paginate(15);

        return view('admin.cms.warta', [
            'announcements' => $announcements,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateAnnouncement($request);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('cms/warta', 'public');
        }

        $baseSlug = Str::slug($data['title']) ?: 'warta-' . time();
        $slug = $baseSlug;
        $i = 1;
        while (Announcement::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }
        $data['slug'] = $slug;

        Announcement::create($data);

        return back()->with('success', 'Warta & Pengumuman berhasil diterbitkan.');
    }

    public function update(Request $request, Announcement $announcement)
    {
        $data = $this->validateAnnouncement($request);

        if ($request->hasFile('cover_image')) {
            if ($announcement->cover_image && str_starts_with($announcement->cover_image, 'cms/warta/')) {
                Storage::disk('public')->delete($announcement->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('cms/warta', 'public');
        }

        $announcement->update($data);

        return back()->with('success', 'Warta & Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement)
    {
        if ($announcement->cover_image && str_starts_with($announcement->cover_image, 'cms/warta/')) {
            Storage::disk('public')->delete($announcement->cover_image);
        }

        $announcement->delete();

        return back()->with('success', 'Warta & Pengumuman berhasil dihapus.');
    }

    private function validateAnnouncement(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'published_at' => ['nullable', 'date'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
        ]);

        $data['published_at'] = $data['published_at'] ?? now()->toDateString();
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
