<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umat;
use App\Models\UmatPindahAgama;
use Illuminate\Http\Request;

class UmatPindahAgamaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $records = UmatPindahAgama::with('umat')
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('nama_umat', 'like', "%{$search}%")
                        ->orWhere('agama_baru', 'like', "%{$search}%")
                        ->orWhere('alamat_atau_kontak', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $umatOptions = Umat::with('kartuKeluarga')->orderBy('nama')->get();

        return view('admin.pindah-agama.index', [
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
            'alamat_atau_kontak' => ['nullable', 'string', 'max:255'],
            'agama_baru' => ['nullable', 'string', 'max:100'],
            'tanggal_pencatatan' => ['nullable', 'date'],
            'keterangan' => ['nullable', 'string'],
        ]);

        UmatPindahAgama::create($data);

        return back()->with('success', 'Data umat pindah agama berhasil dicatat.');
    }

    public function update(Request $request, UmatPindahAgama $umatPindahAgama)
    {
        $data = $request->validate([
            'umat_id' => ['nullable', 'exists:umats,id'],
            'nama_umat' => ['required', 'string', 'max:255'],
            'alamat_atau_kontak' => ['nullable', 'string', 'max:255'],
            'agama_baru' => ['nullable', 'string', 'max:100'],
            'tanggal_pencatatan' => ['nullable', 'date'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $umatPindahAgama->update($data);

        return back()->with('success', 'Data umat pindah agama berhasil diperbarui.');
    }

    public function destroy(UmatPindahAgama $umatPindahAgama)
    {
        $umatPindahAgama->delete();

        return back()->with('success', 'Data umat pindah agama berhasil dihapus.');
    }
}
