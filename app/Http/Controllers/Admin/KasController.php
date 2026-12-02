<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KasTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KasController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->query('jenis', '');
        $kategori = $request->query('kategori', '');
        $from = $request->query('from', '');
        $to = $request->query('to', '');
        $search = trim((string) $request->query('search', ''));

        $baseQuery = KasTransaction::with('pencatat')
            ->when($from !== '', fn ($q) => $q->whereDate('tanggal', '>=', $from))
            ->when($to !== '', fn ($q) => $q->whereDate('tanggal', '<=', $to))
            ->when($kategori !== '', fn ($q) => $q->where('kategori', $kategori))
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('keterangan', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%");
                });
            });

        $totalMasuk = (int) (clone $baseQuery)->where('jenis', 'masuk')->sum('nominal');
        $totalKeluar = (int) (clone $baseQuery)->where('jenis', 'keluar')->sum('nominal');
        $saldo = $totalMasuk - $totalKeluar;

        $transactions = (clone $baseQuery)
            ->when(in_array($jenis, ['masuk', 'keluar'], true), fn ($q) => $q->where('jenis', $jenis))
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $categories = KasTransaction::query()
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('admin.kas.index', [
            'transactions' => $transactions,
            'categories' => $categories,
            'summary' => compact('totalMasuk', 'totalKeluar', 'saldo'),
            'filters' => compact('jenis', 'kategori', 'from', 'to', 'search'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'jenis' => ['required', 'in:masuk,keluar'],
            'kategori' => ['required', 'string', 'max:120'],
            'nominal' => ['required', 'integer', 'min:1'],
            'keterangan' => ['required', 'string'],
            'bukti_transaksi' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('bukti_transaksi')) {
            $data['bukti_transaksi'] = $request->file('bukti_transaksi')->store('kas-bukti', 'public');
        }

        $data['dicatat_oleh'] = $request->user()->id;

        KasTransaction::create($data);

        return back()->with('success', 'Transaksi kas berhasil dicatat.');
    }

    public function update(Request $request, KasTransaction $kasTransaction)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'jenis' => ['required', 'in:masuk,keluar'],
            'kategori' => ['required', 'string', 'max:120'],
            'nominal' => ['required', 'integer', 'min:1'],
            'keterangan' => ['required', 'string'],
            'bukti_transaksi' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('bukti_transaksi')) {
            if ($kasTransaction->bukti_transaksi) {
                Storage::disk('public')->delete($kasTransaction->bukti_transaksi);
            }
            $data['bukti_transaksi'] = $request->file('bukti_transaksi')->store('kas-bukti', 'public');
        }

        $kasTransaction->update($data);

        return back()->with('success', 'Transaksi kas berhasil diperbarui.');
    }

    public function destroy(KasTransaction $kasTransaction)
    {
        if ($kasTransaction->bukti_transaksi) {
            Storage::disk('public')->delete($kasTransaction->bukti_transaksi);
        }

        $kasTransaction->delete();

        return back()->with('success', 'Transaksi kas berhasil dihapus.');
    }
}
