@extends('layouts.admin')

@section('title', 'Umat Meninggal Dunia')
@section('page_title', 'Data Umat Meninggal Dunia')
@section('page_subtitle', 'Catatan arsip In Memoriam Lingkungan St. Filipus Rasul (2018 – 2026)')

@section('content')
<div
    x-data="{
        showCreate: false,
        editItem: null,
        selectedUmatId: '',
        createNama: '',
        createTempatLahir: '',
        createTglLahir: '',
        umats: @js($umatOptions->mapWithKeys(fn($u) => [$u->id => ['nama' => $u->nama, 'tempat_lahir' => $u->tempat_lahir, 'tanggal_lahir' => $u->tanggal_lahir?->format('Y-m-d')]])),
        fillFromUmat() {
            const u = this.umats[this.selectedUmatId];
            if (u) {
                this.createNama = u.nama || '';
                this.createTempatLahir = u.tempat_lahir || '';
                this.createTglLahir = u.tanggal_lahir || '';
            }
        },
        openEdit(r) {
            this.editItem = {
                ...r,
                tanggal_lahir_str: r.tanggal_lahir ? r.tanggal_lahir.substring(0, 10) : '',
                tanggal_meninggal_str: r.tanggal_meninggal ? r.tanggal_meninggal.substring(0, 10) : '',
            };
        }
    }"
    @keydown.escape.window="showCreate = false; editItem = null"
    class="space-y-6"
>
    <div class="flex flex-col gap-3 rounded-xl border border-line bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-5">
        <div>
            <div class="text-xs font-bold uppercase text-muted">Total Tercatat</div>
            <div class="font-display text-2xl font-bold tabular-nums text-ink sm:text-3xl">{{ $records->total() }} Jiwa</div>
        </div>
        <button type="button" @click="showCreate = true" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-crimson px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-crimson-dark sm:w-auto">
            + Catat Umat Meninggal
        </button>
    </div>

    <form method="GET" action="{{ route('admin.umat-meninggal.index') }}" class="flex flex-col gap-2.5 rounded-xl border border-line bg-white p-4 shadow-sm sm:flex-row sm:items-center">
        <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Cari nama atau tempat pemakaman…" class="min-w-0 flex-1 rounded-lg border border-line bg-ground/40 px-3.5 py-2.5 text-sm">
        <div class="flex gap-2">
            <select name="tahun" class="flex-1 rounded-lg border border-line bg-ground/40 px-3.5 py-2.5 text-sm sm:flex-none">
                <option value="">Semua Tahun</option>
                @foreach($years as $y)
                    <option value="{{ $y }}" @selected($filters['tahun'] == $y)>{{ $y }}</option>
                @endforeach
            </select>
            <button type="submit" class="min-h-[44px] shrink-0 rounded-lg bg-ink px-4 py-2 text-sm font-bold text-white hover:bg-crimson">Filter</button>
        </div>
    </form>

    <div class="overflow-hidden rounded-xl border border-line bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-line bg-surface text-xs font-bold uppercase text-ink">
                    <tr>
                        <th class="px-4 py-3.5">Nama Umat</th>
                        <th class="px-4 py-3.5">Lahir</th>
                        <th class="px-4 py-3.5">Meninggal</th>
                        <th class="px-4 py-3.5">Tempat Pemakaman</th>
                        <th class="px-4 py-3.5">Keterangan</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($records as $r)
                        <tr class="hover:bg-ground/50">
                            <td class="px-4 py-3 font-bold text-ink">{{ $r->nama_umat }}</td>
                            <td class="px-4 py-3 text-xs">{{ $r->tempat_lahir ?: '-' }}, {{ $r->tanggal_lahir?->format('d M Y') ?? '-' }}</td>
                            <td class="px-4 py-3 text-xs">
                                <div class="font-semibold text-ink">{{ $r->tempat_meninggal ?: '-' }}</div>
                                <div class="text-muted">{{ $r->tanggal_meninggal?->format('d M Y') ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs">{{ $r->tempat_pemakaman ?: '-' }}</td>
                            <td class="px-4 py-3 text-xs text-muted">{{ $r->keterangan ?: '-' }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <button type="button" @click="openEdit(@js($r))" class="rounded border border-line px-2.5 py-1 text-xs font-bold text-ink hover:bg-surface">Ubah</button>
                                <form method="POST" action="{{ route('admin.umat-meninggal.destroy', $r) }}" class="inline" onsubmit="return confirm('Hapus catatan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded border border-rose-200 px-2.5 py-1 text-xs font-bold text-rose-700 hover:bg-rose-50">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-muted">Belum ada data umat meninggal.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-line bg-ground/40 px-4 py-3">{{ $records->links() }}</div>
    </div>

    {{-- Create Modal --}}
    <div x-show="showCreate" x-cloak style="overscroll-behavior: contain;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" @click.self="showCreate = false">
        <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-line bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-line pb-3">
                <h3 class="font-display text-2xl font-bold text-ink">Catat Umat Meninggal Dunia</h3>
                <button type="button" @click="showCreate = false" class="rounded px-2.5 py-1 text-sm font-bold text-muted">Tutup</button>
            </div>
            <form method="POST" action="{{ route('admin.umat-meninggal.store') }}" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Pilih dari Data Umat (Opsional)</label>
                    <select name="umat_id" x-model="selectedUmatId" @change="fillFromUmat()" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="">-- Input manual / tidak terikat KK --</option>
                        @foreach($umatOptions as $u)
                            <option value="{{ $u->id }}">{{ $u->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Nama Umat *</label>
                    <input type="text" name="nama_umat" x-model="createNama" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tempat Pemakaman</label>
                    <input type="text" name="tempat_pemakaman" placeholder="Contoh: PSKP St. Yusup Palas" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" x-model="createTempatLahir" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" x-model="createTglLahir" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tempat Meninggal</label>
                    <input type="text" name="tempat_meninggal" placeholder="Contoh: Pekanbaru" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tanggal Meninggal</label>
                    <input type="date" name="tanggal_meninggal" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Keterangan</label>
                    <textarea name="keterangan" rows="2" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-2 sm:col-span-2 pt-2">
                    <button type="button" @click="showCreate = false" class="rounded-lg border border-line px-4 py-2 text-sm font-bold">Batal</button>
                    <button type="submit" class="rounded-lg bg-crimson px-5 py-2 text-sm font-bold text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div x-show="editItem !== null" x-cloak style="overscroll-behavior: contain;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" @click.self="editItem = null">
        <template x-if="editItem">
            <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-line bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-line pb-3">
                <h3 class="font-display text-2xl font-bold text-ink">Ubah Data Umat Meninggal</h3>
                <button type="button" @click="editItem = null" class="rounded px-2.5 py-1 text-sm font-bold text-muted">Tutup</button>
            </div>
            <form method="POST" :action="'/admin/umat-meninggal/' + editItem.id" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-bold text-ink">Nama Umat *</label>
                    <input type="text" name="nama_umat" x-model="editItem.nama_umat" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tempat Pemakaman</label>
                    <input type="text" name="tempat_pemakaman" x-model="editItem.tempat_pemakaman" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" x-model="editItem.tempat_lahir" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" x-model="editItem.tanggal_lahir_str" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tempat Meninggal</label>
                    <input type="text" name="tempat_meninggal" x-model="editItem.tempat_meninggal" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tanggal Meninggal</label>
                    <input type="date" name="tanggal_meninggal" x-model="editItem.tanggal_meninggal_str" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Keterangan</label>
                    <textarea name="keterangan" x-model="editItem.keterangan" rows="2" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-2 sm:col-span-2 pt-2">
                    <button type="button" @click="editItem = null" class="rounded-lg border border-line px-4 py-2 text-sm font-bold">Batal</button>
                    <button type="submit" class="rounded-lg bg-crimson px-5 py-2 text-sm font-bold text-white">Simpan Perubahan</button>
                </div>
            </form>
            </div>
        </template>
    </div>
</div>
@endsection
