<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramKerja;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProgramKerjaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $tahun = (string) $request->query('tahun', '');
        $bidang = (string) $request->query('bidang', '');
        $status = (string) $request->query('status', '');

        $baseQuery = ProgramKerja::query()
            ->when($tahun !== '', fn ($q) => $q->where('tahun', (int) $tahun))
            ->when($bidang !== '', fn ($q) => $q->where('bidang', $bidang))
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('nama_program', 'like', "%{$search}%")
                        ->orWhere('penanggung_jawab', 'like', "%{$search}%")
                        ->orWhere('sasaran_lokasi', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%");
                });
            });

        $agg = (clone $baseQuery)
            ->selectRaw("
                COUNT(*) as total,
                COALESCE(SUM(CASE WHEN status = 'direncanakan' THEN 1 ELSE 0 END), 0) as direncanakan,
                COALESCE(SUM(CASE WHEN status = 'berjalan' THEN 1 ELSE 0 END), 0) as berjalan,
                COALESCE(SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END), 0) as selesai,
                COALESCE(SUM(estimasi_anggaran), 0) as total_anggaran
            ")
            ->first();

        $programs = (clone $baseQuery)
            ->with('pembuat')
            ->when(in_array($status, array_keys(ProgramKerja::statusOptions()), true), fn ($q) => $q->where('status', $status))
            ->orderByDesc('tahun')
            ->orderByRaw("FIELD(status, 'berjalan', 'direncanakan', 'selesai', 'ditunda')")
            ->orderBy('tanggal_mulai')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $years = ProgramKerja::query()
            ->select('tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');

        return view('admin.program-kerja.index', [
            'programs' => $programs,
            'years' => $years,
            'bidangOptions' => ProgramKerja::bidangOptions(),
            'statusOptions' => ProgramKerja::statusOptions(),
            'filters' => compact('search', 'tahun', 'bidang', 'status'),
            'summary' => [
                'total' => (int) ($agg->total ?? 0),
                'direncanakan' => (int) ($agg->direncanakan ?? 0),
                'berjalan' => (int) ($agg->berjalan ?? 0),
                'selesai' => (int) ($agg->selesai ?? 0),
                'total_anggaran' => (int) ($agg->total_anggaran ?? 0),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateProgram($request);
        $data['dibuat_oleh'] = $request->user()->id;

        ProgramKerja::create($data);

        return back()->with('success', 'Program kerja berhasil ditambahkan.');
    }

    public function update(Request $request, ProgramKerja $programKerja)
    {
        $data = $this->validateProgram($request);
        $programKerja->update($data);

        return back()->with('success', 'Program kerja berhasil diperbarui.');
    }

    public function destroy(ProgramKerja $programKerja)
    {
        $programKerja->delete();

        return back()->with('success', 'Program kerja berhasil dihapus.');
    }

    private function validateProgram(Request $request): array
    {
        $data = $request->validate([
            'tahun' => ['required', 'integer', 'min:2020', 'max:2100'],
            'bidang' => ['required', 'string', 'max:100'],
            'nama_program' => ['required', 'string', 'max:255'],
            'jadwal_pelaksanaan' => ['nullable', 'string', 'max:180'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'penanggung_jawab' => ['nullable', 'string', 'max:150'],
            'sasaran_lokasi' => ['nullable', 'string', 'max:255'],
            'estimasi_anggaran' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(array_keys(ProgramKerja::statusOptions()))],
            'keterangan' => ['nullable', 'string'],
        ]);

        $data['estimasi_anggaran'] = (int) ($data['estimasi_anggaran'] ?? 0);

        return $data;
    }
}
