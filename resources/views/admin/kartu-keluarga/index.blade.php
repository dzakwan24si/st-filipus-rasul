@extends('layouts.admin')

@section('title', 'Kartu Keluarga (KK)')
@section('page_title', 'Kartu Keluarga (KK)')
@section('page_subtitle', 'Buku Induk Keluarga Lingkungan St. Filipus Rasul')

@section('content')
<div
    x-data="{
        showCreate: false,
        editItem: null,
        openEdit(item) { this.editItem = { ...item }; }
    }"
    @keydown.escape.window="showCreate = false; editItem = null"
    class="space-y-6"
>
    {{-- Top Summary & Actions --}}
    <div class="flex flex-col gap-4 rounded-xl border border-line bg-white p-4 shadow-sm sm:p-5 lg:flex-row lg:items-center lg:justify-between">
        <div class="grid grid-cols-3 gap-3 sm:flex sm:flex-wrap sm:gap-6">
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-muted sm:text-xs">Total KK</div>
                <div class="font-display text-2xl font-bold tabular-nums text-crimson sm:text-3xl">{{ $summary['total'] }} KK</div>
            </div>
            <div class="border-l border-line pl-3 sm:pl-6">
                <div class="text-[11px] font-bold uppercase tracking-wider text-muted sm:text-xs">BIDUK Ada</div>
                <div class="font-display text-2xl font-bold tabular-nums text-emerald-700 sm:text-3xl">{{ $summary['biduk_ada'] }}</div>
            </div>
            <div class="border-l border-line pl-3 sm:pl-6">
                <div class="text-[11px] font-bold uppercase tracking-wider text-muted sm:text-xs">KK Aktif</div>
                <div class="font-display text-2xl font-bold tabular-nums text-ink sm:text-3xl">{{ $summary['aktif'] }}</div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:gap-2.5">
            <a href="{{ route('admin.reports.umat.excel') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-emerald-600 bg-emerald-50 px-3.5 py-2 text-center text-xs font-bold text-emerald-800 hover:bg-emerald-600 hover:text-white sm:px-4 sm:text-sm">
                Export Excel
            </a>
            <a href="{{ route('admin.reports.umat.pdf') }}" target="_blank" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-line bg-ground px-3.5 py-2 text-center text-xs font-bold text-ink hover:bg-surface sm:px-4 sm:text-sm">
                Cetak PDF
            </a>
            <button
                type="button"
                @click="showCreate = true"
                class="col-span-2 inline-flex min-h-[44px] items-center justify-center rounded-lg bg-crimson px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-crimson-dark sm:col-span-1"
            >
                + Tambah Kartu Keluarga
            </button>
        </div>
    </div>

    {{-- Search & Filter --}}
    <form method="GET" action="{{ route('admin.kartu-keluarga.index') }}" class="rounded-xl border border-line bg-white p-4 shadow-sm">
        <div class="grid gap-3 md:grid-cols-4">
            <input
                type="text"
                name="search"
                value="{{ $filters['search'] }}"
                placeholder="Cari nama KK, no. BIDUK, alamat, atau HP…"
                class="rounded-lg border border-line bg-ground/40 px-3.5 py-2.5 text-sm text-ink focus:border-crimson focus:bg-white focus:outline-none md:col-span-2"
            >
            <select name="biduk" class="rounded-lg border border-line bg-ground/40 px-3.5 py-2.5 text-sm text-ink focus:border-crimson focus:bg-white focus:outline-none">
                <option value="">Semua Status BIDUK</option>
                <option value="ada" @selected($filters['biduk'] === 'ada')>Sudah Ada KK BIDUK</option>
                <option value="belum" @selected($filters['biduk'] === 'belum')>Belum BIDUK</option>
            </select>
            <div class="flex gap-2">
                <select name="keaktifan" class="w-full rounded-lg border border-line bg-ground/40 px-3.5 py-2.5 text-sm text-ink focus:border-crimson focus:bg-white focus:outline-none">
                    <option value="">Semua Keaktifan</option>
                    <option value="aktif" @selected($filters['keaktifan'] === 'aktif')>Aktif</option>
                    <option value="tidak_aktif" @selected($filters['keaktifan'] === 'tidak_aktif')>Tidak Aktif</option>
                    <option value="pindah" @selected($filters['keaktifan'] === 'pindah')>Pindah</option>
                </select>
                <button type="submit" class="shrink-0 rounded-lg bg-ink px-4 py-2.5 text-sm font-bold text-white hover:bg-crimson">
                    Cari
                </button>
            </div>
        </div>
    </form>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-line bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-line bg-surface text-xs font-bold uppercase tracking-wider text-ink">
                    <tr>
                        <th class="px-4 py-3.5 text-center">No</th>
                        <th class="px-4 py-3.5">Kepala Keluarga</th>
                        <th class="px-4 py-3.5">KK BIDUK</th>
                        <th class="px-4 py-3.5 text-center">Anggota</th>
                        <th class="px-4 py-3.5">Kontak & Alamat</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($kartuKeluargas as $kk)
                        <tr class="hover:bg-ground/50">
                            <td class="px-4 py-3.5 text-center font-bold tabular-nums text-muted">{{ $kk->nomor_urut ?? '-' }}</td>
                            <td class="px-4 py-3.5">
                                <a href="{{ route('admin.kartu-keluarga.show', $kk) }}" class="font-bold text-crimson hover:underline">
                                    {{ $kk->nama_kepala_keluarga }}
                                </a>
                                @if($kk->keterangan)
                                    <div class="mt-0.5 text-xs text-muted">{{ $kk->keterangan }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                @if($kk->status_kk_biduk === 'ada')
                                    <span class="inline-block rounded bg-emerald-50 px-2 py-0.5 text-xs font-bold text-emerald-800">Ada</span>
                                    <div class="mt-0.5 text-xs font-mono text-ink">{{ $kk->nomor_kk_biduk ?: '-' }}</div>
                                @else
                                    <span class="inline-block rounded bg-amber-50 px-2 py-0.5 text-xs font-bold text-amber-800">Belum</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="inline-block rounded-full bg-crimson-soft px-3 py-1 text-xs font-bold tabular-nums text-crimson">
                                    {{ $kk->umats_count }} Jiwa
                                </span>
                            </td>
                            <td class="px-4 py-3.5 max-w-xs">
                                <div class="font-medium text-ink">{{ $kk->nomor_kontak ?: '-' }}</div>
                                <div class="text-xs text-muted">{{ $kk->alamat ?: '-' }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-block rounded px-2.5 py-1 text-xs font-bold {{ $kk->status_keaktifan === 'aktif' ? 'bg-emerald-50 text-emerald-800' : 'bg-stone-100 text-stone-700' }}">
                                    {{ ucfirst(str_replace('_', ' ', $kk->status_keaktifan)) }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.kartu-keluarga.show', $kk) }}" class="rounded-md border border-crimson/30 bg-crimson-soft px-2.5 py-1.5 text-xs font-bold text-crimson hover:bg-crimson hover:text-white">
                                        Detail KK
                                    </a>
                                    <button
                                        type="button"
                                        @click="openEdit(@js($kk))"
                                        class="rounded-md border border-line bg-white px-2.5 py-1.5 text-xs font-bold text-ink hover:bg-surface"
                                    >
                                        Ubah
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-muted">Tidak ada Kartu Keluarga yang sesuai pencarian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-line bg-ground/40 px-4 py-3">
            {{ $kartuKeluargas->links() }}
        </div>
    </div>

    {{-- Create Modal --}}
    <div x-show="showCreate" x-cloak style="overscroll-behavior: contain;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" @click.self="showCreate = false">
        <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-line bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-line pb-3">
                <h3 class="font-display text-2xl font-bold text-ink">Tambah Kartu Keluarga Baru</h3>
                <button type="button" @click="showCreate = false" class="rounded px-2.5 py-1 text-sm font-bold text-muted hover:bg-surface">Tutup</button>
            </div>
            <form method="POST" action="{{ route('admin.kartu-keluarga.store') }}" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-ink">Nomor Urut</label>
                    <input type="number" name="nomor_urut" min="1" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Nama Kepala Keluarga *</label>
                    <input type="text" name="nama_kepala_keluarga" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Status KK BIDUK</label>
                    <select name="status_kk_biduk" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                        <option value="belum">Belum Terdaftar BIDUK</option>
                        <option value="ada">Sudah Ada KK BIDUK</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Nomor KK BIDUK</label>
                    <input type="text" name="nomor_kk_biduk" placeholder="Contoh: K000590168" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Nomor HP / WhatsApp</label>
                    <input type="text" name="nomor_kontak" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Status Keaktifan</label>
                    <select name="status_keaktifan" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                        <option value="aktif">Aktif</option>
                        <option value="tidak_aktif">Tidak Aktif</option>
                        <option value="pindah">Pindah</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Alamat Lengkap</label>
                    <textarea name="alamat" rows="2" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm"></textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Keterangan</label>
                    <textarea name="keterangan" rows="2" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-2 sm:col-span-2 pt-2">
                    <button type="button" @click="showCreate = false" class="rounded-lg border border-line px-4 py-2.5 text-sm font-bold text-ink">Batal</button>
                    <button type="submit" class="rounded-lg bg-crimson px-5 py-2.5 text-sm font-bold text-white hover:bg-crimson-dark">Simpan KK</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div x-show="editItem !== null" x-cloak style="overscroll-behavior: contain;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" @click.self="editItem = null">
        <template x-if="editItem">
            <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-line bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-line pb-3">
                <h3 class="font-display text-2xl font-bold text-ink">Ubah Kartu Keluarga</h3>
                <button type="button" @click="editItem = null" class="rounded px-2.5 py-1 text-sm font-bold text-muted hover:bg-surface">Tutup</button>
            </div>
            <form method="POST" :action="'/admin/kartu-keluarga/' + editItem.id" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-bold text-ink">Nomor Urut</label>
                    <input type="number" name="nomor_urut" x-model="editItem.nomor_urut" min="1" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Nama Kepala Keluarga *</label>
                    <input type="text" name="nama_kepala_keluarga" x-model="editItem.nama_kepala_keluarga" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Status KK BIDUK</label>
                    <select name="status_kk_biduk" x-model="editItem.status_kk_biduk" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                        <option value="belum">Belum Terdaftar BIDUK</option>
                        <option value="ada">Sudah Ada KK BIDUK</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Nomor KK BIDUK</label>
                    <input type="text" name="nomor_kk_biduk" x-model="editItem.nomor_kk_biduk" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Nomor HP / WhatsApp</label>
                    <input type="text" name="nomor_kontak" x-model="editItem.nomor_kontak" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Status Keaktifan</label>
                    <select name="status_keaktifan" x-model="editItem.status_keaktifan" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                        <option value="aktif">Aktif</option>
                        <option value="tidak_aktif">Tidak Aktif</option>
                        <option value="pindah">Pindah</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Alamat Lengkap</label>
                    <textarea name="alamat" x-model="editItem.alamat" rows="2" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm"></textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Keterangan</label>
                    <textarea name="keterangan" x-model="editItem.keterangan" rows="2" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-2 sm:col-span-2 pt-2">
                    <button type="button" @click="editItem = null" class="rounded-lg border border-line px-4 py-2.5 text-sm font-bold text-ink">Batal</button>
                    <button type="submit" class="rounded-lg bg-crimson px-5 py-2.5 text-sm font-bold text-white hover:bg-crimson-dark">Simpan Perubahan</button>
                </div>
            </form>
            </div>
        </template>
    </div>
</div>
@endsection
