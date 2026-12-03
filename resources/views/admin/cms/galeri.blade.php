@extends('layouts.admin')

@section('title', 'Galeri Foto')
@section('page_title', 'Galeri Foto Gereja & Kegiatan')
@section('page_subtitle', 'Unggah, ubah keterangan, atau atur urutan foto yang tampil di galeri Landing Page')

@section('content')
<div
    x-data="{
        showCreate: false,
        editItem: null,
        openEdit(g) {
            this.editItem = {
                ...g,
                taken_date_str: g.taken_date ? g.taken_date.substring(0, 10) : '',
                is_active: !!g.is_active,
            };
        }
    }"
    @keydown.escape.window="showCreate = false; editItem = null"
    class="space-y-6"
>
    <div class="flex flex-col gap-3 rounded-xl border border-line bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-5">
        <div class="text-sm text-muted">Total <strong class="text-ink">{{ $items->count() }}</strong> foto di galeri.</div>
        <button type="button" @click="showCreate = true" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-crimson px-5 py-2.5 text-sm font-bold text-white hover:bg-crimson-dark sm:w-auto">
            + Tambah Foto Galeri
        </button>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($items as $g)
            <div class="flex flex-col justify-between overflow-hidden rounded-xl border border-line bg-white shadow-sm">
                <div>
                    <img src="{{ \App\Support\MediaStorage::galleryUrl($g) }}" alt="{{ $g->title }}" loading="lazy" class="h-48 w-full object-cover">
                    <div class="p-4">
                        <div class="flex items-center justify-between text-xs font-bold">
                            <span class="text-crimson">{{ $g->category }}</span>
                            <span class="{{ $g->is_active ? 'text-emerald-700' : 'text-muted' }}">{{ $g->is_active ? 'Tayang' : 'Disembunyikan' }}</span>
                        </div>
                        <h3 class="mt-1 line-clamp-2 font-display text-xl font-bold text-ink">{{ $g->title }}</h3>
                        @if($g->caption)
                            <p class="mt-1 line-clamp-3 text-xs text-muted">{{ $g->caption }}</p>
                        @endif
                    </div>
                </div>
                <div class="flex items-center justify-between border-t border-line px-4 py-3">
                    <span class="text-xs text-muted">Urutan: {{ $g->sort_order }}</span>
                    <div class="flex gap-2">
                        <button type="button" @click="openEdit(@js($g))" class="rounded border border-line px-3 py-1 text-xs font-bold text-ink hover:bg-surface">Ubah</button>
                        <form method="POST" action="{{ route('admin.cms.galeri.destroy', $g) }}" onsubmit="return confirm('Hapus foto ini dari galeri?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded border border-rose-200 px-3 py-1 text-xs font-bold text-rose-700 hover:bg-rose-50">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Create Modal --}}
    <div x-show="showCreate" x-cloak style="overscroll-behavior: contain;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" @click.self="showCreate = false">
        <div class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl border border-line bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-line pb-3">
                <h3 class="font-display text-2xl font-bold text-ink">Tambah Foto Galeri</h3>
                <button type="button" @click="showCreate = false" class="rounded px-2.5 py-1 text-sm font-bold text-muted">Tutup</button>
            </div>
            <form method="POST" action="{{ route('admin.cms.galeri.store') }}" enctype="multipart/form-data" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Judul Foto *</label>
                    <input type="text" name="title" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Kategori *</label>
                    <input type="text" name="category" value="Kegiatan" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Urutan Tampil</label>
                    <input type="number" name="sort_order" value="0" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Tanggal Foto</label>
                    <input type="date" name="taken_date" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Keterangan Singkat</label>
                    <textarea name="caption" rows="2" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm"></textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">File Foto (JPG/PNG, maks 5 MB) *</label>
                    <input type="file" name="image" accept="image/*" required class="mt-1 w-full rounded-lg border border-line bg-ground/40 px-3 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold">
                        <input type="checkbox" name="is_active" value="1" checked class="h-4 w-4 rounded text-crimson">
                        <span>Tampilkan di Landing Page</span>
                    </label>
                </div>
                <div class="flex justify-end gap-2 sm:col-span-2 pt-2">
                    <button type="button" @click="showCreate = false" class="rounded-lg border border-line px-4 py-2 text-sm font-bold">Batal</button>
                    <button type="submit" class="rounded-lg bg-crimson px-5 py-2 text-sm font-bold text-white">Unggah Foto</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div x-show="editItem !== null" x-cloak style="overscroll-behavior: contain;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" @click.self="editItem = null">
        <template x-if="editItem">
            <div class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl border border-line bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-line pb-3">
                <h3 class="font-display text-2xl font-bold text-ink">Ubah Foto Galeri</h3>
                <button type="button" @click="editItem = null" class="rounded px-2.5 py-1 text-sm font-bold text-muted">Tutup</button>
            </div>
            <form method="POST" :action="'/admin/cms/galeri/' + editItem.id" enctype="multipart/form-data" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PUT')
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Judul Foto *</label>
                    <input type="text" name="title" x-model="editItem.title" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Kategori *</label>
                    <input type="text" name="category" x-model="editItem.category" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Urutan Tampil</label>
                    <input type="number" name="sort_order" x-model="editItem.sort_order" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Tanggal Foto</label>
                    <input type="date" name="taken_date" x-model="editItem.taken_date_str" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Keterangan Singkat</label>
                    <textarea name="caption" x-model="editItem.caption" rows="2" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm"></textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Ganti Foto (Opsional)</label>
                    <input type="file" name="image" accept="image/*" class="mt-1 w-full rounded-lg border border-line bg-ground/40 px-3 py-2 text-sm">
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
