@extends('layouts.admin')

@section('title', 'Kas Lingkungan')
@section('page_title', 'Kas Lingkungan (Uang Masuk & Keluar)')
@section('page_subtitle', 'Pencatatan keuangan Lingkungan St. Filipus Rasul beserta laporan PDF & Excel')

@section('content')
<div
    x-data="{
        showCreate: false,
        createJenis: 'masuk',
        editItem: null,
        previewNota: null,
        openCreate(jenis) {
            this.createJenis = jenis;
            this.showCreate = true;
        },
        openEdit(tx) {
            this.editItem = {
                ...tx,
                tanggal_str: tx.tanggal ? tx.tanggal.substring(0, 10) : '',
            };
        }
    }"
    @keydown.escape.window="showCreate = false; editItem = null; previewNota = null"
    class="space-y-6"
>
    {{-- 3 Big Financial Summary Cards --}}
    <div class="grid gap-4 md:grid-cols-3 md:gap-5">
        <div class="rounded-xl border border-emerald-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="text-xs font-bold uppercase tracking-wider text-emerald-700">Total Uang Masuk</div>
            <div class="mt-2 font-display text-2xl font-bold tabular-nums text-emerald-800 sm:text-3xl lg:text-4xl">
                Rp {{ number_format($summary['totalMasuk'], 0, ',', '.') }}
            </div>
            <p class="mt-1 text-xs text-muted">Akumulasi pemasukan sesuai filter aktif</p>
        </div>

        <div class="rounded-xl border border-rose-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="text-xs font-bold uppercase tracking-wider text-crimson">Total Uang Keluar</div>
            <div class="mt-2 font-display text-2xl font-bold tabular-nums text-crimson sm:text-3xl lg:text-4xl">
                Rp {{ number_format($summary['totalKeluar'], 0, ',', '.') }}
            </div>
            <p class="mt-1 text-xs text-muted">Akumulasi pengeluaran sesuai filter aktif</p>
        </div>

        <div class="rounded-xl border border-gold/50 bg-[#251715] p-5 text-white shadow-sm sm:p-6">
            <div class="text-xs font-bold uppercase tracking-wider text-gold-light">Saldo Kas Akhir</div>
            <div class="mt-2 font-display text-2xl font-bold tabular-nums text-white sm:text-3xl lg:text-4xl">
                Rp {{ number_format($summary['saldo'], 0, ',', '.') }}
            </div>
            <p class="mt-1 text-xs text-[#D7CEC0]">Selisih Uang Masuk − Uang Keluar</p>
        </div>
    </div>

    {{-- Action Bar & Filter Tabs --}}
    <div class="flex flex-col gap-4 rounded-xl border border-line bg-white p-4 shadow-sm sm:p-5 lg:flex-row lg:items-center lg:justify-between">
        <div class="grid grid-cols-3 gap-1.5 sm:flex sm:flex-wrap sm:gap-2">
            @php
                $baseParams = array_filter(['kategori' => $filters['kategori'], 'from' => $filters['from'], 'to' => $filters['to'], 'search' => $filters['search']]);
            @endphp
            <a href="{{ route('admin.kas.index', $baseParams) }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg px-2.5 py-2 text-center text-xs font-bold sm:px-4 sm:text-sm {{ $filters['jenis'] === '' ? 'bg-ink text-white' : 'bg-ground text-ink hover:bg-surface' }}">
                Semua
            </a>
            <a href="{{ route('admin.kas.index', array_merge($baseParams, ['jenis' => 'masuk'])) }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg px-2.5 py-2 text-center text-xs font-bold sm:px-4 sm:text-sm {{ $filters['jenis'] === 'masuk' ? 'bg-emerald-700 text-white' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }}">
                Uang Masuk
            </a>
            <a href="{{ route('admin.kas.index', array_merge($baseParams, ['jenis' => 'keluar'])) }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg px-2.5 py-2 text-center text-xs font-bold sm:px-4 sm:text-sm {{ $filters['jenis'] === 'keluar' ? 'bg-crimson text-white' : 'bg-rose-50 text-crimson hover:bg-rose-100' }}">
                Uang Keluar
            </a>
        </div>

        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:gap-2.5">
            <a href="{{ route('admin.reports.kas.excel', array_filter(['from' => $filters['from'], 'to' => $filters['to']])) }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-emerald-600 bg-emerald-50 px-3 py-2 text-center text-xs font-bold text-emerald-800 hover:bg-emerald-600 hover:text-white sm:px-3.5 sm:text-sm">
                Export Excel
            </a>
            <a href="{{ route('admin.reports.kas.pdf', array_filter(['from' => $filters['from'], 'to' => $filters['to']])) }}" target="_blank" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-line bg-ground px-3 py-2 text-center text-xs font-bold text-ink hover:bg-surface sm:px-3.5 sm:text-sm">
                Laporan PDF
            </a>
            <button type="button" @click="openCreate('masuk')" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-emerald-700 px-3.5 py-2 text-xs font-bold text-white shadow-sm hover:bg-emerald-800 sm:px-4 sm:text-sm">
                + Uang Masuk
            </button>
            <button type="button" @click="openCreate('keluar')" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-crimson px-3.5 py-2 text-xs font-bold text-white shadow-sm hover:bg-crimson-dark sm:px-4 sm:text-sm">
                + Uang Keluar
            </button>
        </div>
    </div>

    {{-- Date & Category Filter --}}
    <form method="GET" action="{{ route('admin.kas.index') }}" class="rounded-xl border border-line bg-white p-4 shadow-sm">
        <input type="hidden" name="jenis" value="{{ $filters['jenis'] }}">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Cari uraian transaksi…" class="rounded-lg border border-line bg-ground/40 px-3 py-2 text-sm">
            <select name="kategori" class="rounded-lg border border-line bg-ground/40 px-3 py-2 text-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" @selected($filters['kategori'] === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <input type="date" name="from" value="{{ $filters['from'] }}" title="Dari tanggal" class="rounded-lg border border-line bg-ground/40 px-3 py-2 text-sm">
            <input type="date" name="to" value="{{ $filters['to'] }}" title="Sampai tanggal" class="rounded-lg border border-line bg-ground/40 px-3 py-2 text-sm">
            <div class="flex gap-2">
                <button type="submit" class="w-full rounded-lg bg-ink px-4 py-2 text-sm font-bold text-white hover:bg-crimson">Terapkan</button>
                <a href="{{ route('admin.kas.index') }}" class="rounded-lg border border-line px-3 py-2 text-sm font-bold text-ink hover:bg-surface">Reset</a>
            </div>
        </div>
    </form>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-line bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-line bg-surface text-xs font-bold uppercase text-ink">
                    <tr>
                        <th class="px-4 py-3.5">Tanggal</th>
                        <th class="px-4 py-3.5">Jenis</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5">Keterangan</th>
                        <th class="px-4 py-3.5 text-right">Nominal (Rp)</th>
                        <th class="px-4 py-3.5 text-center">Bukti</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($transactions as $tx)
                        <tr class="hover:bg-ground/50">
                            <td class="px-4 py-3 whitespace-nowrap font-medium text-ink">{{ $tx->tanggal?->format('d M Y') }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-block rounded px-2.5 py-0.5 text-xs font-bold {{ $tx->jenis === 'masuk' ? 'bg-emerald-50 text-emerald-800' : 'bg-rose-50 text-crimson' }}">
                                    {{ $tx->jenis === 'masuk' ? 'Uang Masuk' : 'Uang Keluar' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-semibold text-ink">{{ $tx->kategori }}</td>
                            <td class="px-4 py-3 max-w-sm">
                                <div>{{ $tx->keterangan }}</div>
                                @if($tx->pencatat)
                                    <div class="text-xs text-muted">Dicatat oleh: {{ $tx->pencatat->name }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right font-bold tabular-nums whitespace-nowrap {{ $tx->jenis === 'masuk' ? 'text-emerald-700' : 'text-crimson' }}">
                                {{ $tx->jenis === 'masuk' ? '+' : '-' }} Rp {{ number_format($tx->nominal, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($tx->bukti_transaksi)
                                    <button type="button" @click="previewNota = @js(\App\Support\MediaStorage::url($tx->bukti_transaksi))" class="rounded border border-line bg-ground px-2 py-1 text-xs font-bold text-crimson hover:bg-surface">
                                        Lihat Nota
                                    </button>
                                @else
                                    <span class="text-xs text-muted">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <button type="button" @click="openEdit(@js($tx))" class="rounded border border-line px-2.5 py-1 text-xs font-bold text-ink hover:bg-surface">Ubah</button>
                                <form method="POST" action="{{ route('admin.kas.destroy', $tx) }}" class="inline" onsubmit="return confirm('Hapus transaksi kas ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded border border-rose-200 px-2.5 py-1 text-xs font-bold text-rose-700 hover:bg-rose-50">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-muted">Belum ada transaksi kas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-line bg-ground/40 px-4 py-3">{{ $transactions->links() }}</div>
    </div>

    {{-- Create Modal --}}
    <div x-show="showCreate" x-cloak style="overscroll-behavior: contain;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" @click.self="showCreate = false">
        <div class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl border border-line bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-line pb-3">
                <h3 class="font-display text-2xl font-bold text-ink" x-text="createJenis === 'masuk' ? 'Catat Uang Masuk' : 'Catat Uang Keluar'"></h3>
                <button type="button" @click="showCreate = false" class="rounded px-2.5 py-1 text-sm font-bold text-muted">Tutup</button>
            </div>
            <form method="POST" action="{{ route('admin.kas.store') }}" enctype="multipart/form-data" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-ink">Tanggal *</label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Jenis Transaksi *</label>
                    <select name="jenis" x-model="createJenis" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="masuk">Uang Masuk (+)</option>
                        <option value="keluar">Uang Keluar (-)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Kategori *</label>
                    <input type="text" name="kategori" list="kasKategoriList" required placeholder="Contoh: Kolekte Ibadat Lingkungan" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                    <datalist id="kasKategoriList">
                        <option value="Saldo Awal">
                        <option value="Kolekte Ibadat Lingkungan">
                        <option value="Iuran Sosial Lingkungan">
                        <option value="Sumbangan / Donasi">
                        <option value="Diakonia & Duka">
                        <option value="Diakonia & Kunjungan Sakit">
                        <option value="Konsumsi & Tuan Rumah">
                        <option value="Operasional & ATK">
                        <option value="Persiapan Liturgi">
                        <option value="Kegiatan Lingkungan">
                    </datalist>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Nominal (Rp) *</label>
                    <input type="number" name="nominal" min="1" required placeholder="Contoh: 250000" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Uraian / Keterangan *</label>
                    <textarea name="keterangan" rows="3" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm"></textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Upload Foto Nota / Bukti (Opsional)</label>
                    <input type="file" name="bukti_transaksi" accept="image/*" class="mt-1 w-full rounded-lg border border-line bg-ground/40 px-3 py-2 text-sm">
                </div>
                <div class="flex justify-end gap-2 sm:col-span-2 pt-2">
                    <button type="button" @click="showCreate = false" class="rounded-lg border border-line px-4 py-2 text-sm font-bold">Batal</button>
                    <button type="submit" class="rounded-lg bg-crimson px-5 py-2 text-sm font-bold text-white">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div x-show="editItem !== null" x-cloak style="overscroll-behavior: contain;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" @click.self="editItem = null">
        <template x-if="editItem">
            <div class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl border border-line bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-line pb-3">
                <h3 class="font-display text-2xl font-bold text-ink">Ubah Transaksi Kas</h3>
                <button type="button" @click="editItem = null" class="rounded px-2.5 py-1 text-sm font-bold text-muted">Tutup</button>
            </div>
            <form method="POST" :action="'/admin/kas/' + editItem.id" enctype="multipart/form-data" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-bold text-ink">Tanggal *</label>
                    <input type="date" name="tanggal" x-model="editItem.tanggal_str" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Jenis Transaksi *</label>
                    <select name="jenis" x-model="editItem.jenis" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="masuk">Uang Masuk (+)</option>
                        <option value="keluar">Uang Keluar (-)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Kategori *</label>
                    <input type="text" name="kategori" x-model="editItem.kategori" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Nominal (Rp) *</label>
                    <input type="number" name="nominal" x-model="editItem.nominal" min="1" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Uraian / Keterangan *</label>
                    <textarea name="keterangan" x-model="editItem.keterangan" rows="3" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm"></textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Ganti Foto Nota (Opsional)</label>
                    <input type="file" name="bukti_transaksi" accept="image/*" class="mt-1 w-full rounded-lg border border-line bg-ground/40 px-3 py-2 text-sm">
                </div>
                <div class="flex justify-end gap-2 sm:col-span-2 pt-2">
                    <button type="button" @click="editItem = null" class="rounded-lg border border-line px-4 py-2 text-sm font-bold">Batal</button>
                    <button type="submit" class="rounded-lg bg-crimson px-5 py-2 text-sm font-bold text-white">Simpan Perubahan</button>
                </div>
            </form>
            </div>
        </template>
    </div>

    {{-- Nota Lightbox --}}
    <div x-show="previewNota !== null" x-cloak style="overscroll-behavior: contain;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4" @click.self="previewNota = null">
        <div class="relative max-w-2xl rounded-xl bg-white p-4">
            <button type="button" @click="previewNota = null" class="mb-3 rounded bg-ink px-3 py-1 text-xs font-bold text-white">Tutup</button>
            <img :src="previewNota" alt="Bukti Nota" class="max-h-[75vh] w-full rounded object-contain">
        </div>
    </div>
</div>
@endsection
