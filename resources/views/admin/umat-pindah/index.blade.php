@extends('layouts.admin')

@section('title', 'Umat Pindah')
@section('page_title', 'Umat Pindah Lingkungan / Stasi / Paroki')
@section('page_subtitle', 'Daftar umat yang berpindah ke lingkungan, stasi, paroki, atau keuskupan lain')

@section('content')
<div
    x-data="{
        showCreate: false,
        editItem: null,
        selectedUmatId: '',
        createNama: '',
        createKontak: '',
        umats: @js($umatOptions->mapWithKeys(fn($u) => [$u->id => ['nama' => $u->nama, 'kontak' => $u->kartuKeluarga?->nomor_kontak]])),
        fillFromUmat() {
            const u = this.umats[this.selectedUmatId];
            if (u) {
                this.createNama = u.nama || '';
                this.createKontak = u.kontak || '';
            }
        },
        openEdit(r) {
            this.editItem = {
                ...r,
                tanggal_pindah_str: r.tanggal_pindah ? r.tanggal_pindah.substring(0, 10) : '',
            };
        }
    }"
    @keydown.escape.window="showCreate = false; editItem = null"
    class="space-y-6"
>
    <div class="flex flex-col gap-3 rounded-xl border border-line bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-5">
        <div>
            <div class="text-xs font-bold uppercase text-muted">Total Umat Pindah</div>
            <div class="font-display text-2xl font-bold tabular-nums text-ink sm:text-3xl">{{ $records->total() }} Jiwa</div>
        </div>
        <button type="button" @click="showCreate = true" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-crimson px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-crimson-dark sm:w-auto">
            + Catat Umat Pindah
        </button>
    </div>

    <form method="GET" action="{{ route('admin.umat-pindah.index') }}" class="flex flex-col gap-2.5 rounded-xl border border-line bg-white p-4 shadow-sm sm:flex-row">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama umat atau tujuan pindah…" class="min-w-0 flex-1 rounded-lg border border-line bg-ground/40 px-3.5 py-2.5 text-sm">
        <button type="submit" class="min-h-[44px] shrink-0 rounded-lg bg-ink px-5 py-2 text-sm font-bold text-white hover:bg-crimson">Cari</button>
    </form>

    <div class="overflow-hidden rounded-xl border border-line bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-line bg-surface text-xs font-bold uppercase text-ink">
                    <tr>
                        <th class="px-4 py-3.5">Nama Umat / KK</th>
                        <th class="px-4 py-3.5">Tujuan / Alamat Pindah</th>
                        <th class="px-4 py-3.5">Nomor Kontak</th>
                        <th class="px-4 py-3.5">Tgl. Pindah</th>
                        <th class="px-4 py-3.5">Keterangan</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($records as $r)
                        <tr class="hover:bg-ground/50">
                            <td class="px-4 py-3 font-bold text-ink">{{ $r->nama_umat }}</td>
                            <td class="px-4 py-3">{{ $r->alamat_pindah ?: '-' }}</td>
                            <td class="px-4 py-3 text-xs">{{ $r->nomor_kontak ?: '-' }}</td>
                            <td class="px-4 py-3 text-xs">{{ $r->tanggal_pindah?->format('d M Y') ?? '-' }}</td>
                            <td class="px-4 py-3 text-xs text-muted">{{ $r->keterangan ?: '-' }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <button type="button" @click="openEdit(@js($r))" class="rounded border border-line px-2.5 py-1 text-xs font-bold text-ink hover:bg-surface">Ubah</button>
                                <form method="POST" action="{{ route('admin.umat-pindah.destroy', $r) }}" class="inline" onsubmit="return confirm('Hapus catatan pindah ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded border border-rose-200 px-2.5 py-1 text-xs font-bold text-rose-700 hover:bg-rose-50">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-muted">Belum ada data umat pindah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-line bg-ground/40 px-4 py-3">{{ $records->links() }}</div>
    </div>

    {{-- Create Modal --}}
    <div x-show="showCreate" x-cloak style="overscroll-behavior: contain;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" @click.self="showCreate = false">
        <div class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl border border-line bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-line pb-3">
                <h3 class="font-display text-2xl font-bold text-ink">Catat Umat Pindah</h3>
                <button type="button" @click="showCreate = false" class="rounded px-2.5 py-1 text-sm font-bold text-muted">Tutup</button>
            </div>
            <form method="POST" action="{{ route('admin.umat-pindah.store') }}" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Pilih dari Data Umat (Opsional)</label>
                    <select name="umat_id" x-model="selectedUmatId" @change="fillFromUmat()" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="">-- Input manual / arsip lama --</option>
                        @foreach($umatOptions as $u)
                            <option value="{{ $u->id }}">{{ $u->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Nama Umat / KK *</label>
                    <input type="text" name="nama_umat" x-model="createNama" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tujuan / Alamat Pindah</label>
                    <input type="text" name="alamat_pindah" placeholder="Paroki / Stasi / Kota tujuan" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Nomor Kontak</label>
                    <input type="text" name="nomor_kontak" x-model="createKontak" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tanggal Pindah</label>
                    <input type="date" name="tanggal_pindah" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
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
            <div class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl border border-line bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-line pb-3">
                <h3 class="font-display text-2xl font-bold text-ink">Ubah Data Umat Pindah</h3>
                <button type="button" @click="editItem = null" class="rounded px-2.5 py-1 text-sm font-bold text-muted">Tutup</button>
            </div>
            <form method="POST" :action="'/admin/umat-pindah/' + editItem.id" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-bold text-ink">Nama Umat / KK *</label>
                    <input type="text" name="nama_umat" x-model="editItem.nama_umat" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tujuan / Alamat Pindah</label>
                    <input type="text" name="alamat_pindah" x-model="editItem.alamat_pindah" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Nomor Kontak</label>
                    <input type="text" name="nomor_kontak" x-model="editItem.nomor_kontak" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tanggal Pindah</label>
                    <input type="date" name="tanggal_pindah" x-model="editItem.tanggal_pindah_str" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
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
