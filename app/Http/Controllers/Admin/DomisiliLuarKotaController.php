<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KartuKeluarga;
use App\Models\Umat;
use Illuminate\Http\Request;

class DomisiliLuarKotaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $jk = $request->query('jk', '');

        $records = Umat::with('kartuKeluarga')
            ->where('is_domisili_luar_kota', true)
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('keterangan_luar_kota', 'like', "%{$search}%");
                });
            })
            ->when(in_array($jk, ['L', 'P'], true), fn ($q) => $q->where('jenis_kelamin', $jk))
            ->orderBy('nama')
            ->paginate(25)
            ->withQueryString();

        $existingCandidates = Umat::where('is_domisili_luar_kota', false)
            ->orderBy('nama')
            ->get(['id', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'kartu_keluarga_id']);

        $kkOptions = KartuKeluarga::orderBy('nomor_urut')->orderBy('nama_kepala_keluarga')->get(['id', 'nama_kepala_keluarga']);

        return view('admin.domisili-luar-kota.index', [
            'records' => $records,
            'existingCandidates' => $existingCandidates,
            'kkOptions' => $kkOptions,
            'filters' => compact('search', 'jk'),
            'summary' => [
                'total' => Umat::where('is_domisili_luar_kota', true)->count(),
                'l' => Umat::where('is_domisili_luar_kota', true)->where('jenis_kelamin', 'L')->count(),
                'p' => Umat::where('is_domisili_luar_kota', true)->where('jenis_kelamin', 'P')->count(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $existingId = $request->input('existing_umat_id');

        if ($existingId) {
            $request->validate([
                'existing_umat_id' => ['required', 'exists:umats,id'],
                'keterangan_luar_kota' => ['required', 'string', 'max:255'],
            ]);

            $umat = Umat::findOrFail($existingId);
            $umat->update([
                'is_domisili_luar_kota' => true,
                'keterangan_luar_kota' => $request->input('keterangan_luar_kota'),
            ]);

            return back()->with('success', "{$umat->nama} ditandai berdomisili luar kota.");
        }

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date'],
            'kartu_keluarga_id' => ['nullable', 'exists:kartu_keluargas,id'],
            'keterangan_luar_kota' => ['required', 'string', 'max:255'],
        ]);

        $data['is_domisili_luar_kota'] = true;
        Umat::create($data);

        return back()->with('success', 'Data umat domisili luar kota berhasil ditambahkan.');
    }

    public function update(Request $request, Umat $umat)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date'],
            'kartu_keluarga_id' => ['nullable', 'exists:kartu_keluargas,id'],
            'keterangan_luar_kota' => ['required', 'string', 'max:255'],
        ]);

        $umat->update($data);

        return back()->with('success', 'Data domisili luar kota berhasil diperbarui.');
    }

    public function markReturned(Umat $umat)
    {
        $umat->update([
            'is_domisili_luar_kota' => false,
            'keterangan_luar_kota' => null,
        ]);

        return back()->with('success', "{$umat->nama} telah ditandai kembali ke wilayah lingkungan.");
    }
}
