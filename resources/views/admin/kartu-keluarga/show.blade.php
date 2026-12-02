@extends('layouts.admin')

@section('title', 'Detail KK: ' . $kk->nama_kepala_keluarga)
@section('page_title', 'Buku Induk Keluarga — ' . $kk->nama_kepala_keluarga)
@section('page_subtitle', 'Detail Kartu Keluarga beserta seluruh anggota keluarga')

@section('content')
<div
    x-data="{
        showAddMember: false,
        editMember: null,
        openEditMember(m) {
            this.editMember = {
                ...m,
                tanggal_lahir_str: m.tanggal_lahir ? m.tanggal_lahir.substring(0, 10) : '',
                sudah_krisma: !!m.sudah_krisma,
                is_domisili_luar_kota: !!m.is_domisili_luar_kota,
            };
        }
    }"
    @keydown.escape.window="showAddMember = false; editMember = null"
    class="space-y-6"
>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.kartu-keluarga.index') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-white px-4 py-2 text-sm font-bold text-ink hover:bg-surface">
            &larr; Kembali ke Daftar KK
        </a>

        <form method="POST" action="{{ route('admin.kartu-keluarga.destroy', $kk) }}" onsubmit="return confirm('Hapus Kartu Keluarga ini? Anggota di dalamnya tidak terhapus namun terlepas dari KK.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="rounded-lg border border-rose-300 bg-rose-50 px-4 py-2 text-sm font-bold text-rose-800 hover:bg-rose-600 hover:text-white">
                Hapus Kartu Keluarga
            </button>
        </form>
    </div>

    {{-- KK Info Card --}}
    <div class="rounded-xl border border-line bg-white p-4 shadow-sm sm:p-6">
        <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-4 md:gap-6">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-muted">No. Urut & Kepala Keluarga</div>
                <div class="mt-1 font-display text-2xl font-bold text-crimson">
                    #{{ $kk->nomor_urut ?? '-' }} · {{ $kk->nama_kepala_keluarga }}
                </div>
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-muted">Status & Nomor BIDUK</div>
                <div class="mt-1 text-base font-bold text-ink">
                    {{ $kk->status_kk_biduk === 'ada' ? 'Ada — ' . ($kk->nomor_kk_biduk ?: '-') : 'Belum Terdaftar BIDUK' }}
                </div>
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-muted">Nomor Kontak</div>
                <div class="mt-1 text-base font-semibold text-ink">{{ $kk->nomor_kontak ?: '-' }}</div>
            </div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-muted">Status Keaktifan</div>
                <div class="mt-1">
                    <span class="inline-block rounded bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-800">
                        {{ ucfirst(str_replace('_', ' ', $kk->status_keaktifan)) }}
                    </span>
                </div>
            </div>
            <div class="md:col-span-2">
                <div class="text-xs font-bold uppercase tracking-wider text-muted">Alamat</div>
                <div class="mt-1 text-sm text-ink">{{ $kk->alamat ?: '-' }}</div>
            </div>
            <div class="md:col-span-2">
                <div class="text-xs font-bold uppercase tracking-wider text-muted">Catatan Pastoral</div>
                <div class="mt-1 text-sm text-ink">{{ $kk->keterangan ?: '-' }}</div>
            </div>
        </div>
    </div>

    {{-- Members Table --}}
    <div class="overflow-hidden rounded-xl border border-line bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-line px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h3 class="font-display text-xl font-bold text-ink sm:text-2xl">Anggota Keluarga ({{ $kk->umats->count() }} Jiwa)</h3>
                <p class="text-xs text-muted">Kelola anggota keluarga yang terdaftar dalam Kartu Keluarga ini</p>
            </div>
            <button
                type="button"
                @click="showAddMember = true"
                class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-crimson px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-crimson-dark sm:w-auto"
            >
                + Tambah Anggota Keluarga
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-line bg-surface text-xs font-bold uppercase text-ink">
                    <tr>
                        <th class="px-4 py-3">Nama Umat</th>
                        <th class="px-4 py-3">Hubungan</th>
                        <th class="px-4 py-3 text-center">L/P</th>
                        <th class="px-4 py-3">Tempat & Tgl Lahir</th>
                        <th class="px-4 py-3">Usia</th>
                        <th class="px-4 py-3">Sakramen</th>
                        <th class="px-4 py-3">Status & Domisili</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($kk->umats as $member)
                        <tr class="hover:bg-ground/50">
                            <td class="px-4 py-3 font-bold text-ink">{{ $member->nama }}</td>
                            <td class="px-4 py-3">{{ $member->hubungan_keluarga ?: '-' }}</td>
                            <td class="px-4 py-3 text-center font-semibold">{{ $member->jenis_kelamin }}</td>
                            <td class="px-4 py-3">
                                {{ $member->tempat_lahir ?: '-' }},
                                {{ $member->tanggal_lahir?->format('d M Y') ?? '-' }}
                            </td>
                            <td class="px-4 py-3">{{ ucfirst((string) $member->kategori_usia) }}</td>
                            <td class="px-4 py-3 text-xs">
                                <div>Baptis: <strong>{{ $member->status_baptis === 'katolik' ? 'Katolik' : 'Belum/Non' }}</strong></div>
                                <div>Krisma: <strong>{{ $member->sudah_krisma ? 'Sudah' : 'Belum' }}</strong></div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <span class="inline-block rounded bg-stone-100 px-2 py-0.5 font-bold">{{ ucfirst(str_replace('_', ' ', $member->status_umat)) }}</span>
                                @if($member->is_domisili_luar_kota)
                                    <div class="mt-1 text-amber-800 font-semibold">Luar Kota: {{ $member->keterangan_luar_kota }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <button type="button" @click="openEditMember(@js($member))" class="rounded border border-line px-2.5 py-1 text-xs font-bold text-ink hover:bg-surface">Ubah</button>
                                <form method="POST" action="{{ route('admin.umat.destroy', $member) }}" class="inline" onsubmit="return confirm('Hapus anggota ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded border border-rose-200 px-2.5 py-1 text-xs font-bold text-rose-700 hover:bg-rose-50">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-muted">Belum ada anggota keluarga tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Add Member Modal --}}
    <div x-show="showAddMember" x-cloak style="overscroll-behavior: contain;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" @click.self="showAddMember = false">
        <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-line bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-line pb-3">
                <h3 class="font-display text-2xl font-bold text-ink">Tambah Anggota Keluarga</h3>
                <button type="button" @click="showAddMember = false" class="rounded px-2.5 py-1 text-sm font-bold text-muted">Tutup</button>
            </div>
            <form method="POST" action="{{ route('admin.umat.store') }}" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                <input type="hidden" name="kartu_keluarga_id" value="{{ $kk->id }}">
                <div>
                    <label class="block text-sm font-bold text-ink">Nama Lengkap *</label>
                    <input type="text" name="nama" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Hubungan Keluarga</label>
                    <select name="hubungan_keluarga" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="Suami">Suami</option>
                        <option value="Istri">Istri</option>
                        <option value="Anak" selected>Anak</option>
                        <option value="KK">Kepala Keluarga (KK)</option>
                        <option value="Cucu">Cucu</option>
                        <option value="Adik">Adik</option>
                        <option value="Lainnya">Lainnya</option>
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
                    <label class="block text-sm font-bold text-ink">Kelompok Usia (Opsional)</label>
                    <select name="kategori_usia" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="">Otomatis dari Tanggal Lahir</option>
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
                <div class="flex items-center gap-6 sm:col-span-2 pt-1">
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
                    <input type="text" name="keterangan_luar_kota" placeholder="Isi jika domisili luar kota" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div class="flex justify-end gap-2 sm:col-span-2 pt-2">
                    <button type="button" @click="showAddMember = false" class="rounded-lg border border-line px-4 py-2 text-sm font-bold">Batal</button>
                    <button type="submit" class="rounded-lg bg-crimson px-5 py-2 text-sm font-bold text-white">Simpan Anggota</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Member Modal --}}
    <div x-show="editMember !== null" x-cloak style="overscroll-behavior: contain;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" @click.self="editMember = null">
        <template x-if="editMember">
            <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-line bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-line pb-3">
                <h3 class="font-display text-2xl font-bold text-ink">Ubah Data Anggota</h3>
                <button type="button" @click="editMember = null" class="rounded px-2.5 py-1 text-sm font-bold text-muted">Tutup</button>
            </div>
            <form method="POST" :action="'/admin/umat/' + editMember.id" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PUT')
                <input type="hidden" name="kartu_keluarga_id" value="{{ $kk->id }}">
                <div>
                    <label class="block text-sm font-bold text-ink">Nama Lengkap *</label>
                    <input type="text" name="nama" x-model="editMember.nama" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Hubungan Keluarga</label>
                    <input type="text" name="hubungan_keluarga" x-model="editMember.hubungan_keluarga" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" x-model="editMember.jenis_kelamin" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="L">Laki-laki (L)</option>
                        <option value="P">Perempuan (P)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Kelompok Usia</label>
                    <select name="kategori_usia" x-model="editMember.kategori_usia" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="dewasa">Dewasa</option>
                        <option value="anak">Anak-anak</option>
                        <option value="lansia">Lansia</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" x-model="editMember.tempat_lahir" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" x-model="editMember.tanggal_lahir_str" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Status Baptis</label>
                    <select name="status_baptis" x-model="editMember.status_baptis" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="katolik">Baptis Katolik</option>
                        <option value="belum_baptis">Belum Baptis Katolik</option>
                        <option value="non_katolik">Non-Katolik</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Status Umat</label>
                    <select name="status_umat" x-model="editMember.status_umat" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="aktif">Aktif</option>
                        <option value="tidak_aktif">Tidak Aktif</option>
                        <option value="meninggal">Meninggal</option>
                        <option value="pindah">Pindah</option>
                        <option value="pindah_agama">Pindah Agama</option>
                    </select>
                </div>
                <div class="flex items-center gap-6 sm:col-span-2 pt-1">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold">
                        <input type="checkbox" name="sudah_krisma" value="1" x-model="editMember.sudah_krisma" class="h-4 w-4 rounded text-crimson">
                        <span>Sudah Krisma</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm font-semibold">
                        <input type="checkbox" name="is_domisili_luar_kota" value="1" x-model="editMember.is_domisili_luar_kota" class="h-4 w-4 rounded text-crimson">
                        <span>Domisili Luar Kota</span>
                    </label>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Keterangan Luar Kota</label>
                    <input type="text" name="keterangan_luar_kota" x-model="editMember.keterangan_luar_kota" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div class="flex justify-end gap-2 sm:col-span-2 pt-2">
                    <button type="button" @click="editMember = null" class="rounded-lg border border-line px-4 py-2 text-sm font-bold">Batal</button>
                    <button type="submit" class="rounded-lg bg-crimson px-5 py-2 text-sm font-bold text-white">Simpan Perubahan</button>
                </div>
            </form>
            </div>
        </template>
    </div>
</div>
@endsection
