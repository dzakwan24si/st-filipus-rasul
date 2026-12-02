<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KartuKeluarga;
use App\Models\Umat;
use Illuminate\Http\Request;

class UmatController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $usia = $request->query('usia', '');
        $jk = $request->query('jk', '');
        $baptis = $request->query('baptis', '');
        $krisma = $request->query('krisma', '');
        $luarKota = $request->query('luar_kota', '');
        $statusUmat = $request->query('status_umat', '');

        $umats = Umat::with('kartuKeluarga')
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('tempat_lahir', 'like', "%{$search}%")
                        ->orWhereHas('kartuKeluarga', fn ($kk) => $kk->where('nama_kepala_keluarga', 'like', "%{$search}%"));
                });
            })
            ->when(in_array($usia, ['dewasa', 'anak', 'lansia'], true), fn ($q) => $q->where('kategori_usia', $usia))
            ->when(in_array($jk, ['L', 'P'], true), fn ($q) => $q->where('jenis_kelamin', $jk))
            ->when(in_array($baptis, ['katolik', 'belum_baptis', 'non_katolik'], true), fn ($q) => $q->where('status_baptis', $baptis))
            ->when($krisma === '1' || $krisma === '0', fn ($q) => $q->where('sudah_krisma', $krisma === '1'))
            ->when($luarKota === '1' || $luarKota === '0', fn ($q) => $q->where('is_domisili_luar_kota', $luarKota === '1'))
            ->when(in_array($statusUmat, ['aktif', 'tidak_aktif', 'meninggal', 'pindah', 'pindah_agama'], true), fn ($q) => $q->where('status_umat', $statusUmat))
            ->orderBy('kartu_keluarga_id')
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        $kkOptions = KartuKeluarga::orderBy('nomor_urut')->orderBy('nama_kepala_keluarga')->get(['id', 'nomor_urut', 'nama_kepala_keluarga']);

        return view('admin.umat.index', [
            'umats' => $umats,
            'kkOptions' => $kkOptions,
            'filters' => [
                'search' => $search,
                'usia' => $usia,
                'jk' => $jk,
                'baptis' => $baptis,
                'krisma' => $krisma,
                'luar_kota' => $luarKota,
                'status_umat' => $statusUmat,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        Umat::create($data);

        return back()->with('success', 'Data umat berhasil ditambahkan.');
    }

    public function update(Request $request, Umat $umat)
    {
        $data = $this->validateData($request);
        $umat->update($data);

        return back()->with('success', 'Data umat berhasil diperbarui.');
    }

    public function destroy(Umat $umat)
    {
        $umat->delete();

        return back()->with('success', 'Data umat berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        $data = $request->validate([
            'kartu_keluarga_id' => ['nullable', 'exists:kartu_keluargas,id'],
            'nama' => ['required', 'string', 'max:255'],
            'hubungan_keluarga' => ['nullable', 'string', 'max:50'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date'],
            'kategori_usia' => ['nullable', 'in:dewasa,anak,lansia'],
            'status_baptis' => ['required', 'in:katolik,belum_baptis,non_katolik'],
            'status_pernikahan' => ['nullable', 'in:katolik,non_katolik,belum_menikah,janda_duda'],
            'status_umat' => ['required', 'in:aktif,tidak_aktif,meninggal,pindah,pindah_agama'],
            'keterangan_luar_kota' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $data['sudah_krisma'] = $request->boolean('sudah_krisma');
        $data['is_domisili_luar_kota'] = $request->boolean('is_domisili_luar_kota');
        if (! $data['is_domisili_luar_kota']) {
            $data['keterangan_luar_kota'] = null;
        }

        return $data;
    }
}
