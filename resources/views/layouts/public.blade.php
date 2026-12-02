<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($settings['site_name'] ?? 'Lingkungan St. Filipus Rasul') . ' — ' . ($settings['parish_name'] ?? 'Kuasi Paroki Pasir Putih'))</title>
    <meta name="description" content="{{ $settings['hero_subtitle'] ?? 'Portal informasi Lingkungan St. Filipus Rasul, Kuasi Paroki Kristus Raja Semesta Alam Pasir Putih, Keuskupan Padang.' }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/Logo%20Kuasi%20Paroki.svg') }}">
    <link rel="alternate icon" type="image/png" href="{{ asset('images/Logo%20Kuasi%20Paroki.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="min-h-screen bg-ground text-ink antialiased flex flex-col"
    x-data="{ showTop: false }"
    @scroll.window="showTop = window.scrollY > 420"
>
    <header
        x-data="{ mobileOpen: false, scrolled: false }"
        @scroll.window="scrolled = window.scrollY > 24"
        :class="scrolled ? 'shadow-md bg-white/95 border-line' : 'bg-ground/95 border-line'"
        class="sticky top-0 z-40 border-b backdrop-blur transition-[background-color,box-shadow] duration-300"
    >
        {{-- Reading Progress Bar --}}
        <div class="h-0.5 w-full bg-line/40 overflow-hidden">
            <div
                id="scroll-progress"
                class="h-full w-full origin-left bg-crimson"
                style="transform: scaleX(0);"
            ></div>
        </div>

        <div
            :class="scrolled ? 'py-2 sm:py-2.5' : 'py-2.5 sm:py-3.5'"
            class="mx-auto flex max-w-6xl items-center justify-between gap-2.5 px-3.5 transition-[padding] duration-300 sm:gap-4 sm:px-6"
        >
            <a href="{{ route('landing.index') }}" class="group flex min-w-0 flex-1 items-center gap-2 sm:gap-3">
                <span class="flex shrink-0 items-center gap-1 sm:gap-1.5">
                    <img
                        src="{{ asset('images/Logo%20Kuasi%20Paroki.png') }}"
                        alt="Logo Kuasi Paroki Kristus Raja Semesta Alam Pasir Putih"
                        width="44"
                        height="44"
                        class="h-8 w-8 rounded-full bg-white object-contain p-0.5 ring-1 ring-line shadow-sm transition-transform duration-300 group-hover:scale-105 sm:h-10 sm:w-10 lg:h-11 lg:w-11"
                    >
                    <img
                        src="{{ asset('images/Logo.png') }}"
                        alt="Logo Lingkungan St. Filipus Rasul"
                        width="44"
                        height="44"
                        class="h-8 w-8 rounded-full object-contain shadow-sm transition-transform duration-300 group-hover:scale-105 sm:h-10 sm:w-10 lg:h-11 lg:w-11"
                    >
                </span>
                <span class="min-w-0 flex-1 leading-tight">
                    <span class="block truncate font-display text-base font-bold tracking-tight text-ink sm:text-xl">
                        {{ $settings['site_name'] ?? 'Lingkungan St. Filipus Rasul' }}
                    </span>
                    <span class="block truncate text-[11px] font-medium text-crimson sm:text-xs">
                        {{ $settings['parish_name'] ?? 'Kuasi Paroki Kristus Raja Semesta Alam Pasir Putih' }}
                    </span>
                </span>
            </a>

            <nav aria-label="Navigasi Utama" class="hidden shrink-0 items-center gap-6 text-sm font-semibold text-ink lg:flex">
                <a href="{{ route('landing.index') }}#beranda" data-nav-section="beranda" class="nav-link-editorial transition-colors hover:text-crimson">Beranda</a>
                <a href="{{ route('landing.index') }}#profil" data-nav-section="profil" class="nav-link-editorial transition-colors hover:text-crimson">Profil</a>
                <a href="{{ route('landing.index') }}#jadwal" data-nav-section="jadwal" class="nav-link-editorial transition-colors hover:text-crimson">Jadwal Misa</a>
                <a href="{{ route('landing.index') }}#galeri" data-nav-section="galeri" class="nav-link-editorial transition-colors hover:text-crimson">Galeri</a>
                <a href="{{ route('landing.index') }}#lokasi" data-nav-section="lokasi" class="nav-link-editorial transition-colors hover:text-crimson">Lokasi</a>
            </nav>

            <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                <a
                    href="{{ url('/admin') }}"
                    class="hidden shrink-0 items-center gap-2 whitespace-nowrap rounded-lg bg-crimson px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-[background-color,transform,box-shadow] duration-200 hover:-translate-y-0.5 hover:bg-crimson-dark hover:shadow-md md:inline-flex"
                >
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    <span>Masuk Pengurus</span>
                </a>

                <button
                    type="button"
                    @click="mobileOpen = !mobileOpen"
                    :aria-expanded="mobileOpen.toString()"
                    aria-label="Buka menu navigasi"
                    class="inline-flex min-h-[44px] shrink-0 items-center justify-center gap-1.5 rounded-lg border border-line bg-white px-3 text-xs font-bold text-ink transition-colors hover:bg-surface active:bg-surface lg:hidden"
                >
                    <svg x-show="!mobileOpen" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span x-text="mobileOpen ? 'Tutup' : 'Menu'">Menu</span>
                </button>
            </div>
        </div>

        <div
            x-show="mobileOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            @click.outside="mobileOpen = false"
            style="overscroll-behavior: contain;"
            class="border-t border-line bg-white px-4 py-4 shadow-lg lg:hidden"
        >
            <nav aria-label="Navigasi Seluler" class="flex flex-col gap-1 text-base font-semibold">
                <a @click="mobileOpen = false" href="{{ route('landing.index') }}#beranda" class="flex min-h-[44px] items-center rounded-lg px-3 py-2 transition-colors hover:bg-surface hover:text-crimson">Beranda</a>
                <a @click="mobileOpen = false" href="{{ route('landing.index') }}#profil" class="flex min-h-[44px] items-center rounded-lg px-3 py-2 transition-colors hover:bg-surface hover:text-crimson">Profil & Sejarah</a>
                <a @click="mobileOpen = false" href="{{ route('landing.index') }}#jadwal" class="flex min-h-[44px] items-center rounded-lg px-3 py-2 transition-colors hover:bg-surface hover:text-crimson">Jadwal Misa & Kegiatan</a>
                <a @click="mobileOpen = false" href="{{ route('landing.index') }}#galeri" class="flex min-h-[44px] items-center rounded-lg px-3 py-2 transition-colors hover:bg-surface hover:text-crimson">Galeri Foto</a>
                <a @click="mobileOpen = false" href="{{ route('landing.index') }}#lokasi" class="flex min-h-[44px] items-center rounded-lg px-3 py-2 transition-colors hover:bg-surface hover:text-crimson">Lokasi & Kontak</a>
                <div class="mt-2 border-t border-line pt-3 md:hidden">
                    <a
                        href="{{ url('/admin') }}"
                        class="flex min-h-[44px] w-full items-center justify-center gap-2 rounded-lg bg-crimson px-4 py-2.5 text-sm font-bold text-white shadow-sm transition-colors hover:bg-crimson-dark"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                        <span>Masuk Pengurus</span>
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Floating Back-to-Top Button --}}
    <button
        type="button"
        x-show="showTop"
        x-cloak
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0 translate-y-3"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-3"
        @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
        aria-label="Kembali ke atas halaman"
        title="Kembali ke atas"
        class="fixed bottom-6 right-6 z-40 flex h-12 w-12 items-center justify-center rounded-full border border-gold/60 bg-crimson text-white shadow-lg transition-[transform,background-color] duration-200 hover:-translate-y-1 hover:bg-crimson-dark"
    >
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </button>

    <footer class="border-t border-crimson-dark bg-[#251715] text-[#EFEAE0]">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
            <div class="grid gap-8 md:grid-cols-3">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center gap-1.5 shrink-0">
                            <img
                                src="{{ asset('images/Logo%20Kuasi%20Paroki.png') }}"
                                alt="Logo Kuasi Paroki Pasir Putih"
                                width="44"
                                height="44"
                                loading="lazy"
                                class="h-11 w-11 rounded-full bg-white object-contain p-0.5 shadow-sm"
                            >
                            <img
                                src="{{ asset('images/Logo.png') }}"
                                alt="Logo St. Filipus Rasul"
                                width="44"
                                height="44"
                                loading="lazy"
                                class="h-11 w-11 rounded-full object-contain shadow-sm"
                            >
                        </div>
                        <div>
                            <div class="font-display text-xl font-bold text-white">{{ $settings['site_name'] ?? 'Lingkungan St. Filipus Rasul' }}</div>
                            <div class="text-xs text-gold-light">{{ $settings['diocese_name'] ?? 'Keuskupan Padang — Kevikepan Riau' }}</div>
                        </div>
                    </div>
                    <p class="text-sm leading-relaxed text-[#D7CEC0]">
                        {{ $settings['footer_text'] ?? 'Lingkungan St. Filipus Rasul — Kuasi Paroki Kristus Raja Semesta Alam Pasir Putih, Keuskupan Padang.' }}
                    </p>
                </div>

                <div class="space-y-3">
                    <h3 class="font-display text-lg font-bold text-white">Navigasi</h3>
                    <ul class="space-y-2 text-sm text-[#D7CEC0]">
                        <li><a href="{{ route('landing.index') }}#profil" class="transition-colors hover:text-gold-light">Profil & Sejarah Gereja</a></li>
                        <li><a href="{{ route('landing.index') }}#jadwal" class="transition-colors hover:text-gold-light">Jadwal Misa & Kegiatan</a></li>
                        <li><a href="{{ route('landing.index') }}#galeri" class="transition-colors hover:text-gold-light">Galeri Kegiatan</a></li>
                        <li><a href="{{ route('landing.index') }}#lokasi" class="transition-colors hover:text-gold-light">Peta Lokasi & Sekretariat</a></li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h3 class="font-display text-lg font-bold text-white">Sekretariat Gereja</h3>
                    <p class="text-sm text-[#D7CEC0]">
                        {{ $settings['contact_address'] ?? 'Jl. Dagang, RT.01/RW.01, Tanah Merah, Siak Hulu, Kampar, Riau' }}
                    </p>
                    <p class="text-sm text-[#D7CEC0]">
                        {{ $settings['secretariat_hours'] ?? 'Minggu setelah Misa Pagi' }}
                    </p>
                    <div class="pt-1">
                        <a href="{{ url('/admin') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-gold-light underline-offset-4 hover:underline">
                            Portal Login Pengurus &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-10 border-t border-white/10 pt-6 text-center text-xs text-[#B5AAA0]">
                &copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'Lingkungan St. Filipus Rasul' }} · {{ $settings['parish_name'] ?? 'Kuasi Paroki Kristus Raja Semesta Alam Pasir Putih' }}.
            </div>
        </div>
    </footer>
</body>
</html>
