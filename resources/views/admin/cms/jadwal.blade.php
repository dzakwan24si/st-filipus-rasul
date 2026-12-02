@extends('layouts.admin')

@section('title', 'Jadwal Misa & Kegiatan')
@section('page_title', 'Jadwal Misa & Kegiatan Umat')
@section('page_subtitle', 'Atur jadwal Perayaan Ekaristi Mingguan, Misa Harian, dan Doa Lingkungan yang tampil di website')

@section('content')
<div
    x-data="{
        showCreate: false,
        editItem: null,
        openEdit(s) { this.editItem = { ...s, is_active: !!s.is_active }; }
    }"
    @keydown.escape.window="showCreate = false; editItem = null"
    class="space-y-6"
>
    <div class="flex flex-col gap-3 rounded-xl border border-line bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-5">
        <div class="text-sm text-muted">Total <strong class="text-ink">{{ $schedules->count() }}</strong> jadwal terdaftar.</div>
        <button type="button" @click="showCreate = true" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-crimson px-5 py-2.5 text-sm font-bold text-white hover:bg-crimson-dark sm:w-auto">
            + Tambah Jadwal Misa / Kegiatan
        </button>
    </div>

    <div class="grid gap-5 md:grid-cols-3">
        @foreach($schedules as $s)
            <div class="flex flex-col justify-between rounded-xl border border-line bg-white p-6 shadow-sm">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="rounded bg-crimson-soft px-2.5 py-1 text-xs font-bold text-crimson">
                            {{ match($s->category) {
                                'misa_mingguan' => 'Misa Mingguan',
                                'misa_harian' => 'Misa Harian',
                                default => 'Kegiatan Lingkungan',
                            } }}
                        </span>
                        <span class="text-xs font-bold {{ $s->is_active ? 'text-emerald-700' : 'text-muted' }}">
                            {{ $s->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <h3 class="mt-3 font-display text-2xl font-bold text-ink">{{ $s->title }}</h3>
                    <div class="mt-2 font-bold text-crimson">{{ $s->day_text }} · {{ $s->time_text }}</div>
                    @if($s->location)
                        <p class="mt-2 text-xs text-muted">Lokasi: {{ $s->location }}</p>
                    @endif
                    @if($s->notes)
                        <p class="mt-2 text-xs text-ink">{{ $s->notes }}</p>
                    @endif
                </div>
                <div class="mt-5 flex justify-end gap-2 border-t border-line pt-3">
                    <button type="button" @click="openEdit(@js($s))" class="rounded border border-line px-3 py-1.5 text-xs font-bold text-ink hover:bg-surface">Ubah</button>
                    <form method="POST" action="{{ route('admin.cms.jadwal.destroy', $s) }}" onsubmit="return confirm('Hapus jadwal ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded border border-rose-200 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-50">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Create Modal --}}
    <div x-show="showCreate" x-cloak style="overscroll-behavior: contain;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" @click.self="showCreate = false">
        <div class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl border border-line bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-line pb-3">
                <h3 class="font-display text-2xl font-bold text-ink">Tambah Jadwal</h3>
                <button type="button" @click="showCreate = false" class="rounded px-2.5 py-1 text-sm font-bold text-muted">Tutup</button>
            </div>
            <form method="POST" action="{{ route('admin.cms.jadwal.store') }}" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Nama Perayaan / Kegiatan *</label>
                    <input type="text" name="title" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Kategori *</label>
                    <select name="category" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="misa_mingguan">Misa Mingguan</option>
                        <option value="misa_harian">Misa Harian</option>
                        <option value="kegiatan_lingkungan">Kegiatan Lingkungan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Urutan Tampil</label>
                    <input type="number" name="sort_order" value="0" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Hari *</label>
                    <input type="text" name="day_text" required placeholder="Contoh: Setiap Hari Minggu" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Waktu / Jam *</label>
                    <input type="text" name="time_text" required placeholder="Contoh: Pkl 09.00 WIB" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Lokasi</label>
                    <input type="text" name="location" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Catatan</label>
                    <input type="text" name="notes" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold">
                        <input type="checkbox" name="is_active" value="1" checked class="h-4 w-4 rounded text-crimson">
                        <span>Tampilkan di Landing Page</span>
                    </label>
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
                <h3 class="font-display text-2xl font-bold text-ink">Ubah Jadwal</h3>
                <button type="button" @click="editItem = null" class="rounded px-2.5 py-1 text-sm font-bold text-muted">Tutup</button>
            </div>
            <form method="POST" :action="'/admin/cms/jadwal/' + editItem.id" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PUT')
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Nama Perayaan / Kegiatan *</label>
                    <input type="text" name="title" x-model="editItem.title" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Kategori *</label>
                    <select name="category" x-model="editItem.category" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                        <option value="misa_mingguan">Misa Mingguan</option>
                        <option value="misa_harian">Misa Harian</option>
                        <option value="kegiatan_lingkungan">Kegiatan Lingkungan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Urutan Tampil</label>
                    <input type="number" name="sort_order" x-model="editItem.sort_order" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Hari *</label>
                    <input type="text" name="day_text" x-model="editItem.day_text" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Waktu / Jam *</label>
                    <input type="text" name="time_text" x-model="editItem.time_text" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Lokasi</label>
                    <input type="text" name="location" x-model="editItem.location" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Catatan</label>
                    <input type="text" name="notes" x-model="editItem.notes" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold">
                        <input type="checkbox" name="is_active" value="1" x-model="editItem.is_active" class="h-4 w-4 rounded text-crimson">
                        <span>Tampilkan di Landing Page</span>
                    </label>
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
