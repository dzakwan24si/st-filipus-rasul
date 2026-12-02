<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KartuKeluarga;
use Illuminate\Http\Request;

class KartuKeluargaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $biduk = $request->query('biduk', '');
        $keaktifan = $request->query('keaktifan', '');

        $query = KartuKeluarga::query()
            ->withCount('umats')
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('nama_kepala_keluarga', 'like', "%{$search}%")
                        ->orWhere('nomor_kk_biduk', 'like', "%{$search}%")
                        ->orWhere('alamat', 'like', "%{$search}%")
                        ->orWhere('nomor_kontak', 'like', "%{$search}%");
                });
            })
            ->when(in_array($biduk, ['ada', 'belum'], true), fn ($q) => $q->where('status_kk_biduk', $biduk))
            ->when(in_array($keaktifan, ['aktif', 'tidak_aktif', 'pindah'], true), fn ($q) => $q->where('status_keaktifan', $keaktifan))
            ->orderBy('nomor_urut')
            ->orderBy('id');

        $kartuKeluargas = $query->paginate(20)->withQueryString();

        return view('admin.kartu-keluarga.index', [
            'kartuKeluargas' => $kartuKeluargas,
            'filters' => compact('search', 'biduk', 'keaktifan'),
            'summary' => [
                'total' => KartuKeluarga::count(),
                'biduk_ada' => KartuKeluarga::where('status_kk_biduk', 'ada')->count(),
                'aktif' => KartuKeluarga::where('status_keaktifan', 'aktif')->count(),
            ],
        ]);
    }

    public function show(KartuKeluarga $kartuKeluarga)
    {
        $kartuKeluarga->load(['umats' => fn ($q) => $q->orderBy('id')]);

        return view('admin.kartu-keluarga.show', [
            'kk' => $kartuKeluarga,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_urut' => ['nullable', 'integer', 'min:1'],
            'nama_kepala_keluarga' => ['required', 'string', 'max:255'],
            'status_kk_biduk' => ['required', 'in:ada,belum'],
            'nomor_kk_biduk' => ['nullable', 'string', 'max:100'],
            'nomor_kontak' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'status_keaktifan' => ['required', 'in:aktif,tidak_aktif,pindah'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $kk = KartuKeluarga::create($data);

        return redirect()
            ->route('admin.kartu-keluarga.show', $kk)
            ->with('success', 'Kartu Keluarga berhasil ditambahkan.');
    }

    public function update(Request $request, KartuKeluarga $kartuKeluarga)
    {
        $data = $request->validate([
            'nomor_urut' => ['nullable', 'integer', 'min:1'],
            'nama_kepala_keluarga' => ['required', 'string', 'max:255'],
            'status_kk_biduk' => ['required', 'in:ada,belum'],
            'nomor_kk_biduk' => ['nullable', 'string', 'max:100'],
            'nomor_kontak' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'status_keaktifan' => ['required', 'in:aktif,tidak_aktif,pindah'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $kartuKeluarga->update($data);

        return back()->with('success', 'Data Kartu Keluarga berhasil diperbarui.');
    }

    public function destroy(KartuKeluarga $kartuKeluarga)
    {
        $kartuKeluarga->delete();

        return redirect()
            ->route('admin.kartu-keluarga.index')
            ->with('success', 'Kartu Keluarga berhasil dihapus.');
    }
}
