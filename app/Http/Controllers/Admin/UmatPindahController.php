<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umat;
use App\Models\UmatPindah;
use Illuminate\Http\Request;

class UmatPindahController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $records = UmatPindah::with('umat')
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('nama_umat', 'like', "%{$search}%")
                        ->orWhere('alamat_pindah', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $umatOptions = Umat::with('kartuKeluarga')->orderBy('nama')->get();

        return view('admin.umat-pindah.index', [
            'records' => $records,
            'umatOptions' => $umatOptions,
            'search' => $search,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'umat_id' => ['nullable', 'exists:umats,id'],
            'nama_umat' => ['required', 'string', 'max:255'],
            'alamat_pindah' => ['nullable', 'string', 'max:255'],
            'nomor_kontak' => ['nullable', 'string', 'max:100'],
            'tanggal_pindah' => ['nullable', 'date'],
            'keterangan' => ['nullable', 'string'],
        ]);

        UmatPindah::create($data);

        return back()->with('success', 'Data umat pindah berhasil dicatat.');
    }

    public function update(Request $request, UmatPindah $umatPindah)
    {
        $data = $request->validate([
            'umat_id' => ['nullable', 'exists:umats,id'],
            'nama_umat' => ['required', 'string', 'max:255'],
            'alamat_pindah' => ['nullable', 'string', 'max:255'],
            'nomor_kontak' => ['nullable', 'string', 'max:100'],
            'tanggal_pindah' => ['nullable', 'date'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $umatPindah->update($data);

        return back()->with('success', 'Data umat pindah berhasil diperbarui.');
    }

    public function destroy(UmatPindah $umatPindah)
    {
        $umatPindah->delete();

        return back()->with('success', 'Data umat pindah berhasil dihapus.');
    }
}
