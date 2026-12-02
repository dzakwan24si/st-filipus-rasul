<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MassSchedule;
use Illuminate\Http\Request;

class CmsJadwalController extends Controller
{
    public function index()
    {
        $schedules = MassSchedule::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.cms.jadwal', [
            'schedules' => $schedules,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateSchedule($request);
        MassSchedule::create($data);

        return back()->with('success', 'Jadwal Misa / Kegiatan berhasil ditambahkan.');
    }

    public function update(Request $request, MassSchedule $massSchedule)
    {
        $data = $this->validateSchedule($request);
        $massSchedule->update($data);

        return back()->with('success', 'Jadwal Misa / Kegiatan berhasil diperbarui.');
    }

    public function destroy(MassSchedule $massSchedule)
    {
        $massSchedule->delete();

        return back()->with('success', 'Jadwal Misa / Kegiatan berhasil dihapus.');
    }

    private function validateSchedule(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:misa_mingguan,misa_harian,kegiatan_lingkungan'],
            'day_text' => ['required', 'string', 'max:255'],
            'time_text' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
