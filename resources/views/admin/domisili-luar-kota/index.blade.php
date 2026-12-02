@extends('layouts.admin')

@section('title', 'Domisili Luar Kota')
@section('page_title', 'Umat Domisili Luar Kota')
@section('page_subtitle', 'Daftar umat Lingkungan St. Filipus Rasul yang bekerja atau belajar di luar daerah')

@section('content')
<div
    x-data="{
        showCreate: false,
        existingId: '',
        editItem: null,
        openEdit(r) {
            this.editItem = {
                ...r,
                tanggal_lahir_str: r.tanggal_lahir ? r.tanggal_lahir.substring(0, 10) : '',
            };
        }
    }"
    @keydown.escape.window="showCreate = false; editItem = null"
    class="space-y-6"
>
    <div class="flex flex-col gap-4 rounded-xl border border-line bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-5">
        <div class="grid grid-cols-3 gap-3 sm:flex sm:flex-wrap sm:gap-6">
            <div>
                <div class="text-[11px] font-bold uppercase text-muted sm:text-xs">Total Luar Kota</div>
                <div class="font-display text-2xl font-bold tabular-nums text-crimson sm:text-3xl">{{ $summary['total'] }} Jiwa</div>
            </div>
            <div class="border-l border-line pl-3 sm:pl-6">
                <div class="text-[11px] font-bold uppercase text-muted sm:text-xs">Laki-laki</div>
                <div class="font-display text-2xl font-bold tabular-nums text-ink sm:text-3xl">{{ $summary['l'] }}</div>
            </div>
            <div class="border-l border-line pl-3 sm:pl-6">
                <div class="text-[11px] font-bold uppercase text-muted sm:text-xs">Perempuan</div>
                <div class="font-display text-2xl font-bold tabular-nums text-ink sm:text-3xl">{{ $summary['p'] }}</div>
            </div>
        </div>

        <button type="button" @click="showCreate = true" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-crimson px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-crimson-dark sm:w-auto">
            + Tambah Umat Luar Kota
        </button>
    </div>

    <form method="GET" action="{{ route('admin.domisili-luar-kota.index') }}" class="flex flex-col gap-2.5 rounded-xl border border-line bg-white p-4 shadow-sm sm:flex-row sm:items-center">
        <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Cari nama atau keterangan luar kota…" class="min-w-0 flex-1 rounded-lg border border-line bg-ground/40 px-3.5 py-2.5 text-sm">
        <div class="flex gap-2">
            <select name="jk" class="flex-1 rounded-lg border border-line bg-ground/40 px-3.5 py-2.5 text-sm sm:flex-none">
                <option value="">Semua L/P</option>
                <option value="L" @selected($filters['jk'] === 'L')>Laki-laki</option>
                <option value="P" @selected($filters['jk'] === 'P')>Perempuan</option>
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
                        <th class="px-4 py-3.5 text-center">L/P</th>
                        <th class="px-4 py-3.5">Tempat & Tgl Lahir</th>
                        <th class="px-4 py-3.5">Kepala Keluarga</th>
                        <th class="px-4 py-3.5">Keterangan Domisili</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($records as $r)
                        <tr class="hover:bg-ground/50">
                            <td class="px-4 py-3 font-bold text-ink">{{ $r->nama }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-block rounded px-2 py-0.5 text-xs font-bold {{ $r->jenis_kelamin === 'L' ? 'bg-sky-50 text-sky-800' : 'bg-amber-50 text-amber-800' }}">
                                    {{ $r->jenis_kelamin }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                {{ $r->tempat_lahir ?: '-' }}, {{ $r->tanggal_lahir?->format('d M Y') ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-xs">{{ $r->kartuKeluarga?->nama_kepala_keluarga ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-block rounded bg-gold-soft px-2.5 py-1 text-xs font-semibold text-[#6F4F18]">
                                    {{ $r->keterangan_luar_kota ?: 'Luar Kota' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <button type="button" @click="openEdit(@js($r))" class="rounded border border-line px-2.5 py-1 text-xs font-bold text-ink hover:bg-surface">Ubah</button>
                                <form method="POST" action="{{ route('admin.domisili-luar-kota.return', $r) }}" class="inline" onsubmit="return confirm('Tandai umat ini sudah kembali ke kota?');">
                                    @csrf
                                    <button type="submit" class="rounded border border-emerald-300 bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-800 hover:bg-emerald-600 hover:text-white">
                                        Sudah Kembali
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-muted">Tidak ada data domisili luar kota.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-line bg-ground/40 px-4 py-3">
            {{ $records->links() }}
        </div>
    </div>

    {{-- Create Modal --}}
    <div x-show="showCreate" x-cloak style="overscroll-behavior: contain;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" @click.self="showCreate = false">
        <div class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl border border-line bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-line pb-3">
                <h3 class="font-display text-2xl font-bold text-ink">Tambah Umat Domisili Luar Kota</h3>
                <button type="button" @click="showCreate = false" class="rounded px-2.5 py-1 text-sm font-bold text-muted">Tutup</button>
            </div>
            <form method="POST" action="{{ route('admin.domisili-luar-kota.store') }}" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-ink">Pilih dari Umat yang Sudah Ada (Opsional)</label>
                    <select name="existing_umat_id" x-model="existingId" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                        <option value="">-- Atau isi baru di bawah --</option>
                        @foreach($existingCandidates as $cand)
                            <option value="{{ $cand->id }}">{{ $cand->nama }} ({{ $cand->jenis_kelamin }})</option>
                        @endforeach
                    </select>
                </div>

                <div x-show="existingId === ''" class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-bold text-ink">Nama Lengkap *</label>
                        <input type="text" name="nama" :required="existingId === ''" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-ink">Jenis Kelamin *</label>
                        <select name="jenis_kelamin" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                            <option value="L">Laki-laki (L)</option>
                            <option value="P">Perempuan (P)</option>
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
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-bold text-ink">Kartu Keluarga</label>
                        <select name="kartu_keluarga_id" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                            <option value="">-- Pilih KK --</option>
                            @foreach($kkOptions as $kk)
                                <option value="{{ $kk->id }}">{{ $kk->nama_kepala_keluarga }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-ink">Keterangan Domisili (Tugas / Belajar) *</label>
                    <input type="text" name="keterangan_luar_kota" required placeholder="Contoh: Kuliah di Medan / Dinas Kerja Luar Kota" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>

                <div class="flex justify-end gap-2 pt-2">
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
                <h3 class="font-display text-2xl font-bold text-ink">Ubah Data Domisili Luar Kota</h3>
                <button type="button" @click="editItem = null" class="rounded px-2.5 py-1 text-sm font-bold text-muted">Tutup</button>
            </div>
            <form method="POST" :action="'/admin/domisili-luar-kota/' + editItem.id" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-bold text-ink">Nama Umat *</label>
                    <input type="text" name="nama" x-model="editItem.nama" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" x-model="editItem.jenis_kelamin" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="L">Laki-laki (L)</option>
                        <option value="P">Perempuan (P)</option>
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
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Keterangan Domisili *</label>
                    <input type="text" name="keterangan_luar_kota" x-model="editItem.keterangan_luar_kota" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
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
