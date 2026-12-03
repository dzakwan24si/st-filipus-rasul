@extends('layouts.admin')

@section('title', 'Konten & Foto Landing Page')
@section('page_title', 'Pengaturan Konten & Foto Landing Page')
@section('page_subtitle', 'Ubah seluruh teks, sejarah, foto banner, foto pastor, dan alamat peta website publik')

@section('content')
<div x-data="{ tab: 'hero' }" class="space-y-6">
    {{-- Tabs Header --}}
    <div class="flex flex-col gap-3 rounded-xl border border-line bg-white p-4 shadow-sm lg:flex-row lg:items-center lg:justify-between">
        <div class="grid gap-2 sm:flex sm:flex-wrap">
            <button
                type="button"
                @click="tab = 'hero'"
                :class="tab === 'hero' ? 'bg-crimson text-white shadow-sm' : 'bg-ground text-ink hover:bg-surface'"
                class="min-h-[44px] rounded-lg px-4 py-2.5 text-left text-sm font-bold transition-colors sm:text-center"
            >
                1. Identitas & Banner Hero
            </button>
            <button
                type="button"
                @click="tab = 'about'"
                :class="tab === 'about' ? 'bg-crimson text-white shadow-sm' : 'bg-ground text-ink hover:bg-surface'"
                class="min-h-[44px] rounded-lg px-4 py-2.5 text-left text-sm font-bold transition-colors sm:text-center"
            >
                2. Profil, Sejarah & Pastor
            </button>
            <button
                type="button"
                @click="tab = 'contact'"
                :class="tab === 'contact' ? 'bg-crimson text-white shadow-sm' : 'bg-ground text-ink hover:bg-surface'"
                class="min-h-[44px] rounded-lg px-4 py-2.5 text-left text-sm font-bold transition-colors sm:text-center"
            >
                3. Kontak, Peta & Tampilan
            </button>
        </div>

        <a href="{{ route('landing.index') }}" target="_blank" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-gold/60 bg-gold-soft px-4 py-2 text-sm font-bold text-[#6F4F18] hover:bg-gold hover:text-white">
            Pratinjau Halaman Depan &rarr;
        </a>
    </div>

    <form method="POST" action="{{ route('admin.cms.landing-page.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- TAB 1: HERO --}}
        <div x-show="tab === 'hero'" class="rounded-xl border border-line bg-white p-6 shadow-sm space-y-5">
            <h3 class="border-b border-line pb-3 font-display text-2xl font-bold text-ink">Identitas & Banner Utama</h3>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-bold text-ink">Nama Lingkungan *</label>
                    <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? '') }}" required class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Nama Kuasi Paroki *</label>
                    <input type="text" name="parish_name" value="{{ old('parish_name', $settings['parish_name'] ?? '') }}" required class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Keuskupan / Kevikepan</label>
                    <input type="text" name="diocese_name" value="{{ old('diocese_name', $settings['diocese_name'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Label Kecil di Atas Judul Hero</label>
                    <input type="text" name="hero_badge" value="{{ old('hero_badge', $settings['hero_badge'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-ink">Tagline</label>
                    <input type="text" name="tagline" value="{{ old('tagline', $settings['tagline'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-ink">Judul Utama Banner (Hero Title) *</label>
                    <input type="text" name="hero_title" value="{{ old('hero_title', $settings['hero_title'] ?? '') }}" required class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-ink">Deskripsi Singkat Hero</label>
                    <textarea name="hero_subtitle" rows="3" class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">{{ old('hero_subtitle', $settings['hero_subtitle'] ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Teks Tombol Utama</label>
                    <input type="text" name="hero_cta_text" value="{{ old('hero_cta_text', $settings['hero_cta_text'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Teks Tombol Kedua</label>
                    <input type="text" name="hero_cta_secondary_text" value="{{ old('hero_cta_secondary_text', $settings['hero_cta_secondary_text'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>

                <div class="md:col-span-2 rounded-xl border border-line bg-ground/40 p-4">
                    <label class="block text-sm font-bold text-ink">Foto Utama Banner Gereja</label>
                    <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-center">
                        @if(!empty($settings['hero_image']))
                            <img src="{{ \App\Support\MediaStorage::settingUrl($settings, 'hero_image') }}" alt="Foto Hero Saat Ini" class="h-28 w-48 rounded-lg border border-line object-cover">
                        @endif
                        <div class="flex-1">
                            <input type="file" name="hero_image" accept="image/*" class="w-full rounded-lg border border-line bg-white px-3 py-2 text-sm">
                            <p class="mt-1 text-xs text-muted">Pilih file gambar baru (JPG/PNG, maks 5 MB) jika ingin mengganti foto banner.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB 2: ABOUT & PASTOR --}}
        <div x-show="tab === 'about'" x-cloak class="rounded-xl border border-line bg-white p-6 shadow-sm space-y-5">
            <h3 class="border-b border-line pb-3 font-display text-2xl font-bold text-ink">Profil, Sejarah & Sapaan Pastor</h3>

            <div class="grid gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-ink">Judul Bagian Profil & Sejarah *</label>
                    <input type="text" name="about_title" value="{{ old('about_title', $settings['about_title'] ?? '') }}" required class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-ink">Isi Sejarah & Profil Gereja (Mendukung tag HTML paragraf)</label>
                    <textarea name="about_content" rows="7" class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm font-mono">{{ old('about_content', $settings['about_content'] ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Visi Pelayanan</label>
                    <textarea name="vision_text" rows="3" class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">{{ old('vision_text', $settings['vision_text'] ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Misi Lingkungan</label>
                    <textarea name="mission_text" rows="3" class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">{{ old('mission_text', $settings['mission_text'] ?? '') }}</textarea>
                </div>

                <div class="rounded-xl border border-line bg-ground/40 p-4">
                    <label class="block text-sm font-bold text-ink">Foto Profil / Gedung Gereja</label>
                    @if(!empty($settings['about_image']))
                        <img src="{{ \App\Support\MediaStorage::settingUrl($settings, 'about_image') }}" alt="Foto Profil" class="mt-2 h-28 w-full rounded-lg border border-line object-cover">
                    @endif
                    <input type="file" name="about_image" accept="image/*" class="mt-3 w-full rounded-lg border border-line bg-white px-3 py-2 text-sm">
                </div>

                <div class="rounded-xl border border-line bg-ground/40 p-4">
                    <label class="block text-sm font-bold text-ink">Foto Pastor Kepala Paroki</label>
                    @if(!empty($settings['pastor_image']))
                        <img src="{{ \App\Support\MediaStorage::settingUrl($settings, 'pastor_image') }}" alt="Foto Pastor" class="mt-2 h-28 w-24 rounded-lg border border-line object-cover object-top">
                    @endif
                    <input type="file" name="pastor_image" accept="image/*" class="mt-3 w-full rounded-lg border border-line bg-white px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-bold text-ink">Nama Pastor Kepala Paroki</label>
                    <input type="text" name="pastor_name" value="{{ old('pastor_name', $settings['pastor_name'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Jabatan Pastor</label>
                    <input type="text" name="pastor_role" value="{{ old('pastor_role', $settings['pastor_role'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-ink">Sapaan / Kutipan Pastor</label>
                    <textarea name="pastor_quote" rows="3" class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">{{ old('pastor_quote', $settings['pastor_quote'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        {{-- TAB 3: CONTACT & MAPS --}}
        <div x-show="tab === 'contact'" x-cloak class="rounded-xl border border-line bg-white p-6 shadow-sm space-y-5">
            <h3 class="border-b border-line pb-3 font-display text-2xl font-bold text-ink">Kontak, Peta Lokasi & Tampilan</h3>

            <div class="grid gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-ink">Alamat Lengkap Gereja</label>
                    <textarea name="contact_address" rows="2" class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">{{ old('contact_address', $settings['contact_address'] ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Nomor Telepon Sekretariat</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Email Sekretariat</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-ink">Jam Pelayanan Sekretariat</label>
                    <input type="text" name="secretariat_hours" value="{{ old('secretariat_hours', $settings['secretariat_hours'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-ink">URL Embed Google Maps (src iframe)</label>
                    <textarea name="maps_embed_url" rows="3" class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-xs font-mono">{{ old('maps_embed_url', $settings['maps_embed_url'] ?? '') }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-ink">Link Tombol "Buka di Google Maps"</label>
                    <input type="url" name="maps_link_url" value="{{ old('maps_link_url', $settings['maps_link_url'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="inline-flex items-center gap-3 text-sm font-bold text-ink cursor-pointer">
                        <input type="checkbox" name="show_public_stats" value="1" @checked(($settings['show_public_stats'] ?? '1') === '1') class="h-4 w-4 rounded text-crimson">
                        <span>Tampilkan Ringkasan Jumlah KK & Umat secara otomatis di Landing Page</span>
                    </label>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-ink">Teks Footer Website</label>
                    <textarea name="footer_text" rows="2" class="mt-1.5 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">{{ old('footer_text', $settings['footer_text'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="rounded-xl bg-crimson px-7 py-3.5 text-base font-bold text-white shadow-sm hover:bg-crimson-dark">
                Simpan Seluruh Perubahan Landing Page
            </button>
        </div>
    </form>
</div>
@endsection
