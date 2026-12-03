@extends('layouts.public')

@section('content')
@php
    $heroImage = \App\Support\MediaStorage::settingUrl($settings, 'hero_image', 'cms/gereja-tampak-depan.webp');
    $aboutImage = \App\Support\MediaStorage::settingUrl($settings, 'about_image', 'cms/gereja-tampak-samping.webp');
    $pastorImage = \App\Support\MediaStorage::settingUrl($settings, 'pastor_image', 'cms/pastor-otto-hasugian.jpg');
    $showStats = ($settings['show_public_stats'] ?? '1') === '1';

    $galleryCategories = $galleryItems->pluck('category')->filter()->unique()->values()->all();
    $galleryPayload = $galleryItems->values()->map(fn ($p) => [
        'src' => \App\Support\MediaStorage::galleryUrl($p),
        'title' => $p->title,
        'caption' => $p->caption ?? '',
        'category' => $p->category ?? 'Kegiatan',
    ])->all();
@endphp

{{-- 1. HERO SECTION --}}
<section id="beranda" class="relative overflow-hidden border-b border-line bg-[#1F1715] text-white">
    <div class="absolute inset-0 overflow-hidden" data-hero-parallax>
        <img
            src="{{ $heroImage }}"
            alt="{{ $settings['hero_title'] ?? 'Gereja Katolik Kristus Raja Semesta Alam Pasir Putih' }}"
            width="1600"
            height="900"
            class="hero-ken-burns h-full w-full object-cover object-center opacity-55"
        >
        <div class="absolute inset-0 bg-[#1F1715]/60"></div>
    </div>

    <div class="relative mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16 lg:py-24">
        <div class="max-w-3xl space-y-5 sm:space-y-6">
            <div class="hero-animate hero-delay-1 inline-block border-l-4 border-gold pl-3 text-[11px] font-bold uppercase tracking-widest text-gold-light sm:text-xs">
                {{ $settings['hero_badge'] ?? 'Kuasi Paroki Pasir Putih · Keuskupan Padang' }}
            </div>

            <h1 class="hero-animate hero-delay-2 font-display text-3xl font-bold leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl">
                {{ $settings['hero_title'] ?? 'Gereja Katolik Kristus Raja Semesta Alam Pasir Putih' }}
            </h1>

            <p class="hero-animate hero-delay-3 max-w-2xl text-sm leading-relaxed text-[#EFEAE0] sm:text-lg">
                {{ $settings['hero_subtitle'] ?? 'Portal informasi umat, jadwal pelayanan ekaristi, galeri kegiatan, dan arsip pastoral Lingkungan St. Filipus Rasul.' }}
            </p>

            <div class="hero-animate hero-delay-4 flex flex-col gap-3 pt-2 sm:flex-row sm:flex-wrap sm:items-center">
                <a
                    href="#jadwal"
                    class="group inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-lg bg-crimson px-6 py-3 text-sm font-bold text-white shadow-md transition-[background-color,transform,box-shadow] duration-200 hover:-translate-y-0.5 hover:bg-crimson-dark hover:shadow-lg sm:w-auto"
                >
                    <span>{{ $settings['hero_cta_text'] ?? 'Lihat Jadwal Misa' }}</span>
                    <span class="transition-transform duration-200 group-hover:translate-x-1">&rarr;</span>
                </a>
                <a
                    href="#profil"
                    class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-lg border border-white/40 bg-white/10 px-6 py-3 text-sm font-bold text-white transition-[background-color,transform] duration-200 hover:-translate-y-0.5 hover:bg-white/20 sm:w-auto"
                >
                    <span>{{ $settings['hero_cta_secondary_text'] ?? 'Profil & Sejarah Gereja' }}</span>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- 2. STATISTIK LINGKUNGAN (LIVE ANIMATED COUNTERS) --}}
@if($showStats)
    <section class="border-b border-line bg-white">
        <div class="mx-auto max-w-6xl px-4 py-7 sm:px-6 sm:py-9">
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-5 lg:grid-cols-5 lg:gap-0 lg:divide-x lg:divide-line">
                <div data-reveal data-reveal-delay="0" class="rounded-lg border border-line/70 bg-ground/40 p-3.5 lg:rounded-none lg:border-0 lg:bg-transparent lg:p-0 lg:pr-5">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-muted sm:text-xs">Kepala Keluarga</div>
                    <div
                        data-counter
                        data-target="{{ $stats['total_kk'] }}"
                        data-suffix=" KK"
                        class="mt-1 font-display text-2xl font-bold tabular-nums text-crimson sm:text-3xl lg:text-4xl"
                    >{{ $stats['total_kk'] }} KK</div>
                </div>
                <div data-reveal data-reveal-delay="80" class="rounded-lg border border-line/70 bg-ground/40 p-3.5 lg:rounded-none lg:border-0 lg:bg-transparent lg:p-0 lg:px-6">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-muted sm:text-xs">Total Jiwa</div>
                    <div
                        data-counter
                        data-target="{{ $stats['total_umat'] }}"
                        data-suffix=" Jiwa"
                        class="mt-1 font-display text-2xl font-bold tabular-nums text-ink sm:text-3xl lg:text-4xl"
                    >{{ $stats['total_umat'] }} Jiwa</div>
                </div>
                <div data-reveal data-reveal-delay="160" class="rounded-lg border border-line/70 bg-ground/40 p-3.5 lg:rounded-none lg:border-0 lg:bg-transparent lg:p-0 lg:px-6">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-muted sm:text-xs">Umat Dewasa</div>
                    <div
                        data-counter
                        data-target="{{ $stats['dewasa'] }}"
                        class="mt-1 font-display text-2xl font-bold tabular-nums text-ink sm:text-3xl lg:text-4xl"
                    >{{ $stats['dewasa'] }}</div>
                </div>
                <div data-reveal data-reveal-delay="240" class="rounded-lg border border-line/70 bg-ground/40 p-3.5 lg:rounded-none lg:border-0 lg:bg-transparent lg:p-0 lg:px-6">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-muted sm:text-xs">Anak-anak</div>
                    <div
                        data-counter
                        data-target="{{ $stats['anak'] }}"
                        class="mt-1 font-display text-2xl font-bold tabular-nums text-ink sm:text-3xl lg:text-4xl"
                    >{{ $stats['anak'] }}</div>
                </div>
                <div data-reveal data-reveal-delay="320" class="col-span-2 rounded-lg border border-line/70 bg-ground/40 p-3.5 sm:col-span-1 lg:rounded-none lg:border-0 lg:bg-transparent lg:p-0 lg:pl-6">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-muted sm:text-xs">Lansia</div>
                    <div
                        data-counter
                        data-target="{{ $stats['lansia'] }}"
                        class="mt-1 font-display text-2xl font-bold tabular-nums text-ink sm:text-3xl lg:text-4xl"
                    >{{ $stats['lansia'] }}</div>
                </div>
            </div>
        </div>
    </section>
@endif

{{-- 3. PROFIL, SEJARAH & PASTOR --}}
<section id="profil" class="py-12 sm:py-16 lg:py-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="grid items-start gap-8 lg:grid-cols-12 lg:gap-12">
            <div data-reveal="left" class="space-y-6 lg:col-span-7">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-crimson">
                        {{ $settings['diocese_name'] ?? 'Keuskupan Padang — Kevikepan Riau' }}
                    </p>
                    <h2 class="mt-2 font-display text-3xl font-bold text-ink sm:text-4xl">
                        {{ $settings['about_title'] ?? 'Sejarah & Profil Kuasi Paroki' }}
                    </h2>
                </div>

                <div class="prose prose-stone max-w-none text-base leading-relaxed text-ink">
                    {!! $settings['about_content'] ?? '' !!}
                </div>

                @if(!empty($settings['vision_text']) || !empty($settings['mission_text']))
                    <div class="grid gap-5 pt-4 sm:grid-cols-2">
                        @if(!empty($settings['vision_text']))
                            <div
                                data-reveal
                                data-reveal-delay="120"
                                class="rounded-xl border border-line bg-white p-5 shadow-sm transition-[transform,box-shadow,border-color] duration-300 hover:-translate-y-1 hover:border-crimson/40 hover:shadow-md"
                            >
                                <h3 class="font-display text-xl font-bold text-crimson">Visi Pelayanan</h3>
                                <p class="mt-2 text-sm leading-relaxed text-muted">{{ $settings['vision_text'] }}</p>
                            </div>
                        @endif
                        @if(!empty($settings['mission_text']))
                            <div
                                data-reveal
                                data-reveal-delay="220"
                                class="rounded-xl border border-line bg-white p-5 shadow-sm transition-[transform,box-shadow,border-color] duration-300 hover:-translate-y-1 hover:border-crimson/40 hover:shadow-md"
                            >
                                <h3 class="font-display text-xl font-bold text-crimson">Misi Lingkungan</h3>
                                <p class="mt-2 text-sm leading-relaxed text-muted">{{ $settings['mission_text'] }}</p>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <div class="space-y-6 lg:col-span-5">
                <div
                    data-reveal="right"
                    class="group overflow-hidden rounded-xl border border-line bg-white shadow-sm transition-shadow duration-300 hover:shadow-md"
                >
                    <div class="overflow-hidden">
                        <img
                            src="{{ $aboutImage }}"
                            alt="{{ $settings['parish_name'] ?? 'Gedung Gereja Pasir Putih' }}"
                            width="800"
                            height="520"
                            loading="lazy"
                            class="h-60 w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
                        >
                    </div>
                    <div class="border-t border-line px-5 py-3 text-xs font-medium text-muted">
                        {{ $settings['parish_name'] ?? 'Kuasi Paroki Kristus Raja Semesta Alam Pasir Putih' }}
                    </div>
                </div>

                {{-- Sapaan Pastor --}}
                <div
                    data-reveal="right"
                    data-reveal-delay="160"
                    class="rounded-xl border border-gold/45 bg-white p-5 shadow-sm transition-[transform,box-shadow] duration-300 hover:-translate-y-1 hover:shadow-md sm:p-6"
                >
                    <div class="flex items-start gap-3.5 sm:gap-4">
                        <img
                            src="{{ $pastorImage }}"
                            alt="{{ $settings['pastor_name'] ?? 'P. Otto Procesus Hasugian, Pr.' }}"
                            width="160"
                            height="200"
                            loading="lazy"
                            class="h-20 w-16 shrink-0 rounded-lg border border-line object-cover object-top sm:h-24 sm:w-20"
                        >
                        <div class="min-w-0">
                            <div class="text-xs font-bold uppercase tracking-wider text-gold">Gembala Umat</div>
                            <h3 class="font-display text-xl font-bold leading-snug text-ink sm:text-2xl">
                                {{ $settings['pastor_name'] ?? 'P. Otto Procesus Hasugian, Pr.' }}
                            </h3>
                            <p class="text-xs font-medium text-muted">
                                {{ $settings['pastor_role'] ?? 'Pastor Kepala Kuasi Paroki' }}
                            </p>
                        </div>
                    </div>
                    @if(!empty($settings['pastor_quote']))
                        <blockquote class="mt-4 border-l-2 border-crimson pl-4 text-sm italic leading-relaxed text-ink">
                            “{{ $settings['pastor_quote'] }}”
                        </blockquote>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 4. JADWAL MISA & KEGIATAN --}}
<section id="jadwal" class="border-y border-line bg-surface py-12 sm:py-16 lg:py-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div data-reveal class="max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-widest text-crimson">Pelayanan Liturgi & Lingkungan</p>
            <h2 class="mt-2 font-display text-3xl font-bold text-ink sm:text-4xl">
                Jadwal Misa & Kegiatan Umat
            </h2>
            <p class="mt-2 text-sm text-muted sm:text-base">
                Informasi waktu Perayaan Ekaristi mingguan, misa harian, dan kegiatan pembinaan iman di Lingkungan St. Filipus Rasul.
            </p>
        </div>

        <div class="mt-7 grid gap-5 sm:mt-10 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
            @forelse($schedules as $schedule)
                <article
                    data-reveal
                    data-reveal-delay="{{ $loop->index * 110 }}"
                    class="group relative flex flex-col justify-between overflow-hidden rounded-xl border border-line bg-white p-6 shadow-sm transition-[transform,box-shadow,border-color] duration-300 hover:-translate-y-1.5 hover:border-crimson/40 hover:shadow-lg"
                >
                    <div class="absolute inset-x-0 top-0 h-1 origin-left scale-x-0 bg-crimson transition-transform duration-300 group-hover:scale-x-100"></div>
                    <div>
                        <span class="inline-block rounded bg-crimson-soft px-2.5 py-1 text-xs font-bold text-crimson">
                            {{ match($schedule->category) {
                                'misa_mingguan' => 'Misa Mingguan',
                                'misa_harian' => 'Misa Harian',
                                default => 'Kegiatan Lingkungan',
                            } }}
                        </span>
                        <h3 class="mt-4 font-display text-2xl font-bold text-ink transition-colors group-hover:text-crimson">
                            {{ $schedule->title }}
                        </h3>
                        <div class="mt-3 space-y-1 text-base font-bold text-crimson">
                            <div>{{ $schedule->day_text }}</div>
                            <div class="text-xl tabular-nums text-ink">{{ $schedule->time_text }}</div>
                        </div>
                        @if($schedule->notes)
                            <p class="mt-3 text-sm leading-relaxed text-muted">
                                {{ $schedule->notes }}
                            </p>
                        @endif
                    </div>

                    @if($schedule->location)
                        <div class="mt-5 border-t border-line pt-3 text-xs font-semibold text-muted">
                            Lokasi: {{ $schedule->location }}
                        </div>
                    @endif
                </article>
            @empty
                <div class="col-span-3 rounded-xl border border-line bg-white p-8 text-center text-muted">
                    Jadwal belum diatur. Silakan tambahkan melalui panel admin CMS.
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- 5. GALERI KEGIATAN (INTERACTIVE CATEGORY FILTER & LIGHTBOX SLIDER) --}}
@if($galleryItems->isNotEmpty())
    <section
        id="galeri"
        x-data="{
            activeCategory: 'Semua',
            photos: @js($galleryPayload),
            activeIndex: null,
            get filteredPhotos() {
                if (this.activeCategory === 'Semua') return this.photos;
                return this.photos.filter(p => p.category === this.activeCategory);
            },
            openPhoto(src) {
                const idx = this.filteredPhotos.findIndex(p => p.src === src);
                this.activeIndex = idx >= 0 ? idx : 0;
            },
            prevPhoto() {
                if (this.activeIndex === null) return;
                this.activeIndex = (this.activeIndex - 1 + this.filteredPhotos.length) % this.filteredPhotos.length;
            },
            nextPhoto() {
                if (this.activeIndex === null) return;
                this.activeIndex = (this.activeIndex + 1) % this.filteredPhotos.length;
            }
        }"
        @keydown.escape.window="activeIndex = null"
        @keydown.arrow-left.window="if (activeIndex !== null) prevPhoto()"
        @keydown.arrow-right.window="if (activeIndex !== null) nextPhoto()"
        class="py-12 sm:py-16 lg:py-20"
    >
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div data-reveal class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div class="max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-widest text-crimson">Dokumentasi</p>
                    <h2 class="mt-2 font-display text-3xl font-bold text-ink sm:text-4xl">
                        Galeri Foto Gereja & Kegiatan
                    </h2>
                </div>

                @if(count($galleryCategories) > 1)
                    <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter kategori galeri">
                        <button
                            type="button"
                            @click="activeCategory = 'Semua'; activeIndex = null"
                            :class="activeCategory === 'Semua' ? 'bg-crimson text-white border-crimson shadow-sm' : 'bg-white text-ink border-line hover:border-crimson/50'"
                            class="min-h-[40px] rounded-lg border px-3.5 py-2 text-xs font-bold transition-colors"
                        >
                            Semua ({{ count($galleryPayload) }})
                        </button>
                        @foreach($galleryCategories as $cat)
                            <button
                                type="button"
                                @click="activeCategory = @js($cat); activeIndex = null"
                                :class="activeCategory === @js($cat) ? 'bg-crimson text-white border-crimson shadow-sm' : 'bg-white text-ink border-line hover:border-crimson/50'"
                                class="min-h-[40px] rounded-lg border px-3.5 py-2 text-xs font-bold transition-colors"
                            >
                                {{ $cat }}
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="mt-7 grid items-start gap-5 sm:mt-10 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                @foreach($galleryItems as $photo)
                    <button
                        type="button"
                        x-show="activeCategory === 'Semua' || activeCategory === @js($photo->category)"
                        x-transition:enter="transition ease-out duration-250"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        data-reveal="zoom"
                        data-reveal-delay="{{ ($loop->index % 3) * 100 }}"
                        @click="openPhoto(@js(\App\Support\MediaStorage::galleryUrl($photo)))"
                        class="group flex h-full w-full flex-col items-stretch justify-start overflow-hidden rounded-xl border border-line bg-white text-left shadow-sm transition-[transform,box-shadow,border-color] duration-300 hover:-translate-y-1.5 hover:border-crimson/40 hover:shadow-lg"
                    >
                        <div class="relative aspect-[16/10] w-full shrink-0 overflow-hidden bg-stone-200">
                            <img
                                src="{{ \App\Support\MediaStorage::galleryUrl($photo) }}"
                                alt="{{ $photo->title }}"
                                width="640"
                                height="400"
                                loading="lazy"
                                class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
                            >
                            <div class="pointer-events-none absolute inset-0 flex items-end justify-end bg-black/0 p-3 transition-colors duration-300 group-hover:bg-black/20">
                                <span class="translate-y-2 rounded-md bg-white/95 px-2.5 py-1 text-[11px] font-bold text-crimson opacity-0 shadow-sm transition-[opacity,transform] duration-200 group-hover:translate-y-0 group-hover:opacity-100">
                                    Perbesar & Baca
                                </span>
                            </div>
                        </div>
                        <div class="flex w-full flex-1 flex-col p-4">
                            <div class="text-xs font-bold text-crimson">{{ $photo->category }}</div>
                            <div class="mt-1 line-clamp-2 font-display text-xl font-bold leading-snug text-ink transition-colors group-hover:text-crimson">{{ $photo->title }}</div>
                            @if($photo->caption)
                                <p class="mt-1.5 line-clamp-3 text-xs leading-relaxed text-muted">{{ $photo->caption }}</p>
                            @endif
                            <div class="mt-auto pt-3 text-xs font-bold text-crimson">
                                Lihat Detail &rarr;
                            </div>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Modal Lightbox with Prev/Next Navigation --}}
        <div
            x-show="activeIndex !== null"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            role="dialog"
            aria-modal="true"
            aria-label="Pratinjau Foto Galeri"
            style="overscroll-behavior: contain;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 p-4"
            @click.self="activeIndex = null"
        >
            <template x-if="activeIndex !== null && filteredPhotos[activeIndex]">
                <div class="relative max-h-[92vh] w-full max-w-4xl overflow-auto rounded-2xl bg-white p-3.5 shadow-2xl sm:p-5">
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                        <span class="rounded bg-crimson-soft px-2.5 py-1 text-xs font-bold text-crimson tabular-nums" x-text="(activeIndex + 1) + ' / ' + filteredPhotos.length + ' · ' + filteredPhotos[activeIndex].category"></span>
                        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                            <button
                                type="button"
                                @click="prevPhoto()"
                                aria-label="Foto sebelumnya"
                                class="min-h-[40px] rounded-lg border border-line bg-ground px-3 py-1.5 text-xs font-bold text-ink transition-colors hover:bg-surface"
                            >
                                &larr; <span class="hidden sm:inline">Sebelumnya</span>
                            </button>
                            <button
                                type="button"
                                @click="nextPhoto()"
                                aria-label="Foto berikutnya"
                                class="min-h-[40px] rounded-lg border border-line bg-ground px-3 py-1.5 text-xs font-bold text-ink transition-colors hover:bg-surface"
                            >
                                <span class="hidden sm:inline">Berikutnya</span> &rarr;
                            </button>
                            <button
                                type="button"
                                @click="activeIndex = null"
                                aria-label="Tutup pratinjau foto"
                                class="min-h-[40px] rounded-lg bg-ink px-3 py-1.5 text-xs font-bold text-white transition-colors hover:bg-crimson"
                            >
                                Tutup
                            </button>
                        </div>
                    </div>

                    <img
                        :src="filteredPhotos[activeIndex].src"
                        :alt="filteredPhotos[activeIndex].title"
                        class="max-h-[68vh] w-full rounded-xl bg-stone-100 object-contain"
                    >

                    <div class="mt-3 px-1">
                        <h3 class="font-display text-2xl font-bold text-ink" x-text="filteredPhotos[activeIndex].title"></h3>
                        <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-muted" x-text="filteredPhotos[activeIndex].caption"></p>
                    </div>
                </div>
            </template>
        </div>
    </section>
@endif

{{-- 7. LOKASI & KONTAK --}}
<section id="lokasi" class="border-t border-line bg-white py-12 sm:py-16 lg:py-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="grid gap-8 lg:grid-cols-12 lg:gap-10">
            <div data-reveal="left" class="space-y-5 lg:col-span-5 lg:space-y-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-crimson">Kunjungi Kami</p>
                    <h2 class="mt-2 font-display text-3xl font-bold text-ink sm:text-4xl">
                        Lokasi & Kontak Sekretariat
                    </h2>
                </div>

                <dl class="space-y-3.5 text-sm sm:space-y-4">
                    <div class="rounded-lg border border-line bg-ground p-4 transition-[transform,border-color] duration-200 hover:-translate-y-0.5 hover:border-crimson/40">
                        <dt class="text-xs font-bold uppercase tracking-wider text-muted">Alamat Gereja</dt>
                        <dd class="mt-1 break-words font-semibold text-ink">{{ $settings['contact_address'] ?? '-' }}</dd>
                    </div>
                    <div class="rounded-lg border border-line bg-ground p-4 transition-[transform,border-color] duration-200 hover:-translate-y-0.5 hover:border-crimson/40">
                        <dt class="text-xs font-bold uppercase tracking-wider text-muted">Pelayanan Sekretariat</dt>
                        <dd class="mt-1 break-words font-semibold text-ink">{{ $settings['secretariat_hours'] ?? '-' }}</dd>
                    </div>
                    <div class="rounded-lg border border-line bg-ground p-4 transition-[transform,border-color] duration-200 hover:-translate-y-0.5 hover:border-crimson/40">
                        <dt class="text-xs font-bold uppercase tracking-wider text-muted">Kontak & Email</dt>
                        <dd class="mt-1 space-y-1 break-words text-ink">
                            <div>Telp: <strong>{{ $settings['contact_phone'] ?? '-' }}</strong></div>
                            @if(!empty($settings['contact_email']))
                                <div>Email: <strong>{{ $settings['contact_email'] }}</strong></div>
                            @endif
                        </dd>
                    </div>
                </dl>

                @if(!empty($settings['maps_link_url']))
                    <a
                        href="{{ $settings['maps_link_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-lg bg-crimson px-5 py-3 text-sm font-bold text-white shadow-sm transition-[background-color,transform,box-shadow] duration-200 hover:-translate-y-0.5 hover:bg-crimson-dark hover:shadow-md sm:w-auto"
                    >
                        <span>Buka Petunjuk Arah di Google Maps</span>
                        <span class="transition-transform duration-200 group-hover:translate-x-1">&rarr;</span>
                    </a>
                @endif
            </div>

            <div data-reveal="right" class="lg:col-span-7">
                @if(!empty($settings['maps_embed_url']))
                    <div class="overflow-hidden rounded-xl border border-line bg-ground shadow-sm transition-shadow duration-300 hover:shadow-md">
                        <iframe
                            src="{{ $settings['maps_embed_url'] }}"
                            title="Peta Lokasi Gereja Katolik Kristus Raja Semesta Alam Pasir Putih"
                            class="h-[280px] w-full border-0 sm:h-[380px]"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                        ></iframe>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
