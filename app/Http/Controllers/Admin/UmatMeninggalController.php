<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umat;
use App\Models\UmatMeninggal;
use Illuminate\Http\Request;

class UmatMeninggalController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $tahun = $request->query('tahun', '');

        $records = UmatMeninggal::with('umat')
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('nama_umat', 'like', "%{$search}%")
                        ->orWhere('tempat_pemakaman', 'like', "%{$search}%");
                });
            })
            ->when($tahun !== '', fn ($q) => $q->whereYear('tanggal_meninggal', $tahun))
            ->orderByDesc('tanggal_meninggal')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $years = UmatMeninggal::whereNotNull('tanggal_meninggal')
            ->selectRaw('YEAR(tanggal_meninggal) as y')
            ->distinct()
            ->orderByDesc('y')
            ->pluck('y');

        $umatOptions = Umat::orderBy('nama')->get(['id', 'nama', 'tempat_lahir', 'tanggal_lahir']);

        return view('admin.umat-meninggal.index', [
            'records' => $records,
            'years' => $years,
            'umatOptions' => $umatOptions,
            'filters' => compact('search', 'tahun'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'umat_id' => ['nullable', 'exists:umats,id'],
            'nama_umat' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date'],
            'tempat_meninggal' => ['nullable', 'string', 'max:255'],
            'tanggal_meninggal' => ['nullable', 'date'],
            'tempat_pemakaman' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        UmatMeninggal::create($data);

        return back()->with('success', 'Data umat meninggal dunia berhasil dicatat.');
    }

    public function update(Request $request, UmatMeninggal $umatMeninggal)
    {
        $data = $request->validate([
            'umat_id' => ['nullable', 'exists:umats,id'],
            'nama_umat' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date'],
            'tempat_meninggal' => ['nullable', 'string', 'max:255'],
            'tanggal_meninggal' => ['nullable', 'date'],
            'tempat_pemakaman' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $umatMeninggal->update($data);

        return back()->with('success', 'Data umat meninggal dunia berhasil diperbarui.');
    }

    public function destroy(UmatMeninggal $umatMeninggal)
    {
        $umatMeninggal->delete();

        return back()->with('success', 'Data umat meninggal berhasil dihapus.');
    }
}
