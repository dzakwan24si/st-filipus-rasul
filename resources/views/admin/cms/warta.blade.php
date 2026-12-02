@extends('layouts.admin')

@section('title', 'Warta & Pengumuman')
@section('page_title', 'Warta & Pengumuman Lingkungan')
@section('page_subtitle', 'Kelola berita, warta paroki, dan pengumuman kegiatan yang tampil di halaman depan')

@section('content')
<div
    x-data="{
        showCreate: false,
        editItem: null,
        openEdit(a) {
            this.editItem = {
                ...a,
                published_at_str: a.published_at ? a.published_at.substring(0, 10) : '',
                is_published: !!a.is_published,
            };
        }
    }"
    @keydown.escape.window="showCreate = false; editItem = null"
    class="space-y-6"
>
    <div class="flex items-center justify-between rounded-xl border border-line bg-white p-5 shadow-sm">
        <div class="text-sm text-muted">Total <strong class="text-ink">{{ $announcements->total() }}</strong> warta & pengumuman.</div>
        <button type="button" @click="showCreate = true" class="rounded-lg bg-crimson px-5 py-2.5 text-sm font-bold text-white hover:bg-crimson-dark">
            + Buat Warta Baru
        </button>
    </div>

    <div class="grid gap-6 md:grid-cols-3">
        @foreach($announcements as $a)
            <article class="flex flex-col justify-between overflow-hidden rounded-xl border border-line bg-white shadow-sm">
                <div>
                    @if($a->cover_image)
                        <img src="{{ \App\Support\MediaStorage::url($a->cover_image) }}" alt="{{ $a->title }}" class="h-40 w-full object-cover">
                    @endif
                    <div class="p-5">
                        <div class="flex items-center justify-between text-xs font-bold">
                            <span class="text-crimson">{{ $a->category }}</span>
                            <span class="{{ $a->is_published ? 'text-emerald-700' : 'text-muted' }}">{{ $a->is_published ? 'Tayang' : 'Draft' }}</span>
                        </div>
                        <h3 class="mt-2 font-display text-2xl font-bold text-ink">{{ $a->title }}</h3>
                        <p class="mt-2 text-xs text-muted">{{ $a->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($a->content), 110) }}</p>
                    </div>
                </div>
                <div class="flex items-center justify-between border-t border-line px-5 py-3">
                    <span class="text-xs text-muted">{{ $a->published_at?->format('d M Y') }}</span>
                    <div class="flex gap-2">
                        <button type="button" @click="openEdit(@js($a))" class="rounded border border-line px-3 py-1 text-xs font-bold text-ink hover:bg-surface">Ubah</button>
                        <form method="POST" action="{{ route('admin.cms.warta.destroy', $a) }}" onsubmit="return confirm('Hapus warta ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded border border-rose-200 px-3 py-1 text-xs font-bold text-rose-700 hover:bg-rose-50">Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    {{ $announcements->links() }}

    {{-- Create Modal --}}
    <div x-show="showCreate" x-cloak style="overscroll-behavior: contain;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" @click.self="showCreate = false">
        <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-line bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-line pb-3">
                <h3 class="font-display text-2xl font-bold text-ink">Buat Warta / Pengumuman Baru</h3>
                <button type="button" @click="showCreate = false" class="rounded px-2.5 py-1 text-sm font-bold text-muted">Tutup</button>
            </div>
            <form method="POST" action="{{ route('admin.cms.warta.store') }}" enctype="multipart/form-data" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Judul Pengumuman *</label>
                    <input type="text" name="title" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Kategori *</label>
                    <input type="text" name="category" value="Warta Lingkungan" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tanggal Terbit</label>
                    <input type="date" name="published_at" value="{{ date('Y-m-d') }}" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Ringkasan Singkat</label>
                    <textarea name="excerpt" rows="2" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm"></textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Isi Lengkap Warta *</label>
                    <textarea name="content" rows="5" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm"></textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Foto Cover (Opsional)</label>
                    <input type="file" name="cover_image" accept="image/*" class="mt-1 w-full rounded-lg border border-line bg-ground/40 px-3 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold">
                        <input type="checkbox" name="is_published" value="1" checked class="h-4 w-4 rounded text-crimson">
                        <span>Publikasikan langsung di Website</span>
                    </label>
                </div>
                <div class="flex justify-end gap-2 sm:col-span-2 pt-2">
                    <button type="button" @click="showCreate = false" class="rounded-lg border border-line px-4 py-2 text-sm font-bold">Batal</button>
                    <button type="submit" class="rounded-lg bg-crimson px-5 py-2 text-sm font-bold text-white">Terbitkan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div x-show="editItem !== null" x-cloak style="overscroll-behavior: contain;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" @click.self="editItem = null">
        <template x-if="editItem">
            <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-line bg-white p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-line pb-3">
                <h3 class="font-display text-2xl font-bold text-ink">Ubah Warta</h3>
                <button type="button" @click="editItem = null" class="rounded px-2.5 py-1 text-sm font-bold text-muted">Tutup</button>
            </div>
            <form method="POST" :action="'/admin/cms/warta/' + editItem.id" enctype="multipart/form-data" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PUT')
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Judul Pengumuman *</label>
                    <input type="text" name="title" x-model="editItem.title" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Kategori *</label>
                    <input type="text" name="category" x-model="editItem.category" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tanggal Terbit</label>
                    <input type="date" name="published_at" x-model="editItem.published_at_str" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Ringkasan Singkat</label>
                    <textarea name="excerpt" x-model="editItem.excerpt" rows="2" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm"></textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Isi Lengkap Warta *</label>
                    <textarea name="content" x-model="editItem.content" rows="5" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2 text-sm"></textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Ganti Foto Cover (Opsional)</label>
                    <input type="file" name="cover_image" accept="image/*" class="mt-1 w-full rounded-lg border border-line bg-ground/40 px-3 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold">
                        <input type="checkbox" name="is_published" value="1" x-model="editItem.is_published" class="h-4 w-4 rounded text-crimson">
                        <span>Publikasikan di Website</span>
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
