@extends('layouts.admin')

@section('title', 'Data Umat')
@section('page_title', 'Data Umat Lingkungan')
@section('page_subtitle', 'Daftar seluruh jiwa umat beserta sakramen, kelompok usia, dan status keaktifan')

@section('content')
<div
    x-data="{
        showCreate: false,
        editItem: null,
        openEdit(u) {
            this.editItem = {
                ...u,
                tanggal_lahir_str: u.tanggal_lahir ? u.tanggal_lahir.substring(0, 10) : '',
                sudah_krisma: !!u.sudah_krisma,
                is_domisili_luar_kota: !!u.is_domisili_luar_kota,
            };
        }
    }"
    @keydown.escape.window="showCreate = false; editItem = null"
    class="space-y-6"
>
    <div class="flex flex-col gap-3 rounded-xl border border-line bg-white p-4 shadow-sm sm:flex-row sm:flex-wrap sm:items-center sm:justify-between sm:p-5">
        <div class="text-sm text-muted">
            Menampilkan <strong class="text-ink">{{ $umats->total() }}</strong> data umat sesuai filter.
        </div>
        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:gap-2.5">
            <a href="{{ route('admin.reports.umat.excel') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-emerald-600 bg-emerald-50 px-3.5 py-2 text-center text-xs font-bold text-emerald-800 hover:bg-emerald-600 hover:text-white sm:px-4 sm:text-sm">
                Export Excel
            </a>
            <a href="{{ route('admin.reports.umat.pdf') }}" target="_blank" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-line bg-ground px-3.5 py-2 text-center text-xs font-bold text-ink hover:bg-surface sm:px-4 sm:text-sm">
                Cetak PDF
            </a>
            <button type="button" @click="showCreate = true" class="col-span-2 inline-flex min-h-[44px] items-center justify-center rounded-lg bg-crimson px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-crimson-dark sm:col-span-1">
                + Tambah Umat
            </button>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.umat.index') }}" class="rounded-xl border border-line bg-white p-4 shadow-sm">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
            <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Cari nama umat atau KK…" class="rounded-lg border border-line bg-ground/40 px-3 py-2 text-sm lg:col-span-2">
            <select name="usia" class="rounded-lg border border-line bg-ground/40 px-3 py-2 text-sm">
                <option value="">Semua Usia</option>
                <option value="dewasa" @selected($filters['usia'] === 'dewasa')>Dewasa</option>
                <option value="anak" @selected($filters['usia'] === 'anak')>Anak-anak</option>
                <option value="lansia" @selected($filters['usia'] === 'lansia')>Lansia</option>
            </select>
            <select name="jk" class="rounded-lg border border-line bg-ground/40 px-3 py-2 text-sm">
                <option value="">L / P</option>
                <option value="L" @selected($filters['jk'] === 'L')>Laki-laki</option>
                <option value="P" @selected($filters['jk'] === 'P')>Perempuan</option>
            </select>
            <select name="baptis" class="rounded-lg border border-line bg-ground/40 px-3 py-2 text-sm">
                <option value="">Semua Baptis</option>
                <option value="katolik" @selected($filters['baptis'] === 'katolik')>Baptis Katolik</option>
                <option value="belum_baptis" @selected($filters['baptis'] === 'belum_baptis')>Belum Baptis</option>
                <option value="non_katolik" @selected($filters['baptis'] === 'non_katolik')>Non-Katolik</option>
            </select>
            <div class="flex gap-2">
                <select name="luar_kota" class="w-full rounded-lg border border-line bg-ground/40 px-3 py-2 text-sm">
                    <option value="">Semua Domisili</option>
                    <option value="1" @selected($filters['luar_kota'] === '1')>Luar Kota</option>
                    <option value="0" @selected($filters['luar_kota'] === '0')>Di Kota</option>
                </select>
                <button type="submit" class="shrink-0 rounded-lg bg-ink px-4 py-2 text-sm font-bold text-white hover:bg-crimson">Filter</button>
            </div>
        </div>
    </form>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-line bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-line bg-surface text-xs font-bold uppercase text-ink">
                    <tr>
                        <th class="px-4 py-3.5">Nama Umat</th>
                        <th class="px-4 py-3.5">Kepala Keluarga</th>
                        <th class="px-4 py-3.5 text-center">L/P</th>
                        <th class="px-4 py-3.5">Lahir</th>
                        <th class="px-4 py-3.5">Usia</th>
                        <th class="px-4 py-3.5">Sakramen</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($umats as $u)
                        <tr class="hover:bg-ground/50">
                            <td class="px-4 py-3">
                                <div class="font-bold text-ink">{{ $u->nama }}</div>
                                <div class="text-xs text-muted">{{ $u->hubungan_keluarga ?: '-' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                @if($u->kartuKeluarga)
                                    <a href="{{ route('admin.kartu-keluarga.show', $u->kartuKeluarga) }}" class="font-medium text-crimson hover:underline">
                                        {{ $u->kartuKeluarga->nama_kepala_keluarga }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center font-bold">{{ $u->jenis_kelamin }}</td>
                            <td class="px-4 py-3 text-xs">
                                <div>{{ $u->tempat_lahir ?: '-' }}</div>
                                <div class="text-muted">{{ $u->tanggal_lahir?->format('d M Y') ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-block rounded bg-stone-100 px-2 py-0.5 text-xs font-semibold">{{ ucfirst((string) $u->kategori_usia) }}</span>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <span class="inline-block rounded px-2 py-0.5 font-bold {{ $u->status_baptis === 'katolik' ? 'bg-emerald-50 text-emerald-800' : 'bg-amber-50 text-amber-800' }}">
                                    {{ $u->status_baptis === 'katolik' ? 'Baptis' : 'Belum/Non' }}
                                </span>
                                @if($u->sudah_krisma)
                                    <span class="ml-1 inline-block rounded bg-sky-50 px-2 py-0.5 font-bold text-sky-800">Krisma</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <span class="inline-block rounded px-2 py-0.5 font-bold {{ $u->status_umat === 'aktif' ? 'bg-emerald-50 text-emerald-800' : 'bg-stone-100 text-stone-700' }}">
                                    {{ ucfirst(str_replace('_', ' ', $u->status_umat)) }}
                                </span>
                                @if($u->is_domisili_luar_kota)
                                    <div class="mt-0.5 font-semibold text-amber-800">Luar Kota</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <button type="button" @click="openEdit(@js($u))" class="rounded border border-line px-2.5 py-1 text-xs font-bold text-ink hover:bg-surface">Ubah</button>
                                <form method="POST" action="{{ route('admin.umat.destroy', $u) }}" class="inline" onsubmit="return confirm('Hapus data umat ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded border border-rose-200 px-2.5 py-1 text-xs font-bold text-rose-700 hover:bg-rose-50">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-muted">Tidak ada data umat ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-line bg-ground/40 px-4 py-3">
            {{ $umats->links() }}
        </div>
    </div>

    {{-- Create Modal --}}
    <div x-show="showCreate" x-cloak style="overscroll-behavior: contain;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" @click.self="showCreate = false">
        <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-line bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-line pb-3">
                <h3 class="font-display text-2xl font-bold text-ink">Tambah Data Umat</h3>
                <button type="button" @click="showCreate = false" class="rounded px-2.5 py-1 text-sm font-bold text-muted">Tutup</button>
            </div>
            <form method="POST" action="{{ route('admin.umat.store') }}" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Kartu Keluarga (KK)</label>
                    <select name="kartu_keluarga_id" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="">-- Pilih Kepala Keluarga --</option>
                        @foreach($kkOptions as $opt)
                            <option value="{{ $opt->id }}">#{{ $opt->nomor_urut }} — {{ $opt->nama_kepala_keluarga }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Nama Lengkap *</label>
                    <input type="text" name="nama" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Hubungan Keluarga</label>
                    <select name="hubungan_keluarga" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="KK">Kepala Keluarga (KK)</option>
                        <option value="Suami">Suami</option>
                        <option value="Istri">Istri</option>
                        <option value="Anak">Anak</option>
                        <option value="Cucu">Cucu</option>
                        <option value="Adik">Adik</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="L">Laki-laki (L)</option>
                        <option value="P">Perempuan (P)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Kelompok Usia</label>
                    <select name="kategori_usia" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="">Otomatis dari Tgl. Lahir</option>
                        <option value="dewasa">Dewasa</option>
                        <option value="anak">Anak-anak</option>
                        <option value="lansia">Lansia</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Status Baptis</label>
                    <select name="status_baptis" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="katolik">Baptis Katolik</option>
                        <option value="belum_baptis">Belum Baptis Katolik</option>
                        <option value="non_katolik">Non-Katolik</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Status Umat</label>
                    <select name="status_umat" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="aktif">Aktif</option>
                        <option value="tidak_aktif">Tidak Aktif</option>
                    </select>
                </div>
                <div class="flex items-center gap-6 sm:col-span-2">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold">
                        <input type="checkbox" name="sudah_krisma" value="1" class="h-4 w-4 rounded text-crimson">
                        <span>Sudah Krisma</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm font-semibold">
                        <input type="checkbox" name="is_domisili_luar_kota" value="1" class="h-4 w-4 rounded text-crimson">
                        <span>Domisili Luar Kota</span>
                    </label>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Keterangan Luar Kota / Catatan</label>
                    <input type="text" name="keterangan_luar_kota" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div class="flex justify-end gap-2 sm:col-span-2 pt-2">
                    <button type="button" @click="showCreate = false" class="rounded-lg border border-line px-4 py-2 text-sm font-bold">Batal</button>
                    <button type="submit" class="rounded-lg bg-crimson px-5 py-2 text-sm font-bold text-white">Simpan Umat</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div x-show="editItem !== null" x-cloak style="overscroll-behavior: contain;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" @click.self="editItem = null">
        <template x-if="editItem">
            <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-line bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-line pb-3">
                <h3 class="font-display text-2xl font-bold text-ink">Ubah Data Umat</h3>
                <button type="button" @click="editItem = null" class="rounded px-2.5 py-1 text-sm font-bold text-muted">Tutup</button>
            </div>
            <form method="POST" :action="'/admin/umat/' + editItem.id" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PUT')
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Kartu Keluarga (KK)</label>
                    <select name="kartu_keluarga_id" x-model="editItem.kartu_keluarga_id" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="">-- Tidak Terikat KK --</option>
                        @foreach($kkOptions as $opt)
                            <option value="{{ $opt->id }}">#{{ $opt->nomor_urut }} — {{ $opt->nama_kepala_keluarga }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Nama Lengkap *</label>
                    <input type="text" name="nama" x-model="editItem.nama" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Hubungan Keluarga</label>
                    <input type="text" name="hubungan_keluarga" x-model="editItem.hubungan_keluarga" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" x-model="editItem.jenis_kelamin" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="L">Laki-laki (L)</option>
                        <option value="P">Perempuan (P)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Kelompok Usia</label>
                    <select name="kategori_usia" x-model="editItem.kategori_usia" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="dewasa">Dewasa</option>
                        <option value="anak">Anak-anak</option>
                        <option value="lansia">Lansia</option>
                    </select>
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
                    <label class="block text-sm font-bold text-ink">Status Baptis</label>
                    <select name="status_baptis" x-model="editItem.status_baptis" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="katolik">Baptis Katolik</option>
                        <option value="belum_baptis">Belum Baptis Katolik</option>
                        <option value="non_katolik">Non-Katolik</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Status Umat</label>
                    <select name="status_umat" x-model="editItem.status_umat" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="aktif">Aktif</option>
                        <option value="tidak_aktif">Tidak Aktif</option>
                        <option value="meninggal">Meninggal</option>
                        <option value="pindah">Pindah</option>
                        <option value="pindah_agama">Pindah Agama</option>
                    </select>
                </div>
                <div class="flex items-center gap-6 sm:col-span-2">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold">
                        <input type="checkbox" name="sudah_krisma" value="1" x-model="editItem.sudah_krisma" class="h-4 w-4 rounded text-crimson">
                        <span>Sudah Krisma</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm font-semibold">
                        <input type="checkbox" name="is_domisili_luar_kota" value="1" x-model="editItem.is_domisili_luar_kota" class="h-4 w-4 rounded text-crimson">
                        <span>Domisili Luar Kota</span>
                    </label>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Keterangan Luar Kota</label>
                    <input type="text" name="keterangan_luar_kota" x-model="editItem.keterangan_luar_kota" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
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
