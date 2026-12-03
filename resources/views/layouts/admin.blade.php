<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Pengurus') — Lingkungan St. Filipus Rasul</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/Logo%20Kuasi%20Paroki.svg') }}">
    <link rel="alternate icon" type="image/png" href="{{ asset('images/Logo%20Kuasi%20Paroki.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-ground text-ink antialiased" x-data="{ sidebarOpen: false }">
    @php
        $user = auth()->user();
    @endphp

    <div class="flex min-h-screen">
        {{-- Mobile Backdrop --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition:enter="transition-opacity ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-black/60 lg:hidden"
        ></div>

        {{-- Sidebar --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            style="overscroll-behavior: contain;"
            class="fixed inset-y-0 left-0 z-50 flex w-[82vw] max-w-72 shrink-0 flex-col bg-[#251715] text-[#EFEAE0] transition-transform duration-200 lg:static lg:w-72 lg:translate-x-0"
        >
            {{-- Sidebar Brand --}}
            <div class="flex items-center justify-between border-b border-white/10 px-5 py-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <div class="flex items-center gap-1 shrink-0">
                        <img
                            src="{{ asset('images/Logo%20Kuasi%20Paroki.png') }}"
                            alt="Logo Kuasi Paroki"
                            class="h-9 w-9 rounded-full bg-white object-contain p-0.5"
                        >
                        <img
                            src="{{ asset('images/Logo.png') }}"
                            alt="Logo St. Filipus Rasul"
                            class="h-9 w-9 rounded-full object-contain"
                        >
                    </div>
                    <div class="leading-tight">
                        <div class="font-display text-lg font-bold text-white">St. Filipus Rasul</div>
                        <div class="text-[11px] font-medium text-gold-light">Kuasi Paroki Pasir Putih</div>
                    </div>
                </a>

                <button
                    type="button"
                    @click="sidebarOpen = false"
                    aria-label="Tutup menu"
                    class="inline-flex min-h-[40px] min-w-[40px] items-center justify-center rounded-md p-1.5 text-white/80 hover:bg-white/10 hover:text-white lg:hidden"
                >
                    ✕
                </button>
            </div>

            {{-- Navigation --}}
            <nav aria-label="Menu Pengurus" class="flex-1 space-y-6 overflow-y-auto px-3.5 py-5 text-sm">
                <div class="space-y-1">
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 font-semibold transition-[background-color,transform] duration-200 hover:translate-x-0.5 {{ request()->routeIs('admin.dashboard') ? 'bg-crimson text-white shadow-sm' : 'text-[#E7DFD3] hover:bg-white/10' }}"
                    >
                        <span class="relative flex h-2 w-2">
                            @if(request()->routeIs('admin.dashboard'))
                                <span class="live-pulse-ring absolute inline-flex h-full w-full rounded-full bg-gold-light"></span>
                            @endif
                            <span class="relative inline-flex h-2 w-2 rounded-full {{ request()->routeIs('admin.dashboard') ? 'bg-gold-light' : 'bg-white/40' }}"></span>
                        </span>
                        <span>Dashboard Utama</span>
                    </a>
                    <a
                        href="{{ route('admin.program-kerja.index') }}"
                        class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 font-semibold transition-[background-color,transform] duration-200 hover:translate-x-0.5 {{ request()->routeIs('admin.program-kerja.*') ? 'bg-crimson text-white shadow-sm' : 'text-[#E7DFD3] hover:bg-white/10' }}"
                    >
                        <span class="h-2 w-2 rounded-full {{ request()->routeIs('admin.program-kerja.*') ? 'bg-gold-light' : 'bg-white/40' }}"></span>
                        <span>Program Kerja</span>
                    </a>
                </div>

                @if($user?->canManageUmat())
                    <div class="space-y-1">
                        <div class="px-3.5 pb-1 text-[11px] font-bold uppercase tracking-widest text-gold-light">
                            Data Umat & Mutasi
                        </div>
                        @php
                            $umatLinks = [
                                ['route' => 'admin.kartu-keluarga.*', 'href' => route('admin.kartu-keluarga.index'), 'label' => 'Kartu Keluarga (KK)'],
                                ['route' => 'admin.umat.*', 'href' => route('admin.umat.index'), 'label' => 'Data Umat'],
                                ['route' => 'admin.domisili-luar-kota.*', 'href' => route('admin.domisili-luar-kota.index'), 'label' => 'Domisili Luar Kota'],
                                ['route' => 'admin.umat-meninggal.*', 'href' => route('admin.umat-meninggal.index'), 'label' => 'Umat Meninggal'],
                                ['route' => 'admin.umat-pindah.*', 'href' => route('admin.umat-pindah.index'), 'label' => 'Umat Pindah'],
                                ['route' => 'admin.pindah-agama.*', 'href' => route('admin.pindah-agama.index'), 'label' => 'Pindah Agama'],
                            ];
                        @endphp
                        @foreach($umatLinks as $link)
                            <a
                                href="{{ $link['href'] }}"
                                class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 font-medium transition-colors {{ request()->routeIs($link['route']) ? 'bg-crimson text-white font-semibold shadow-sm' : 'text-[#E7DFD3] hover:bg-white/10' }}"
                            >
                                <span class="h-2 w-2 rounded-full {{ request()->routeIs($link['route']) ? 'bg-gold-light' : 'bg-white/30' }}"></span>
                                <span>{{ $link['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif

                @if($user?->canManageKas())
                    <div class="space-y-1">
                        <div class="px-3.5 pb-1 text-[11px] font-bold uppercase tracking-widest text-gold-light">
                            Keuangan
                        </div>
                        <a
                            href="{{ route('admin.kas.index') }}"
                            class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 font-medium transition-colors {{ request()->routeIs('admin.kas.*') ? 'bg-crimson text-white font-semibold shadow-sm' : 'text-[#E7DFD3] hover:bg-white/10' }}"
                        >
                            <span class="h-2 w-2 rounded-full {{ request()->routeIs('admin.kas.*') ? 'bg-gold-light' : 'bg-white/30' }}"></span>
                            <span>Kas Masuk & Keluar</span>
                        </a>
                    </div>
                @endif

                @if($user?->canManageCms())
                    <div class="space-y-1">
                        <div class="px-3.5 pb-1 text-[11px] font-bold uppercase tracking-widest text-gold-light">
                            CMS Website
                        </div>
                        @php
                            $cmsLinks = [
                                ['route' => 'admin.cms.landing-page*', 'href' => route('admin.cms.landing-page'), 'label' => 'Konten & Foto Landing Page'],
                                ['route' => 'admin.cms.jadwal.*', 'href' => route('admin.cms.jadwal.index'), 'label' => 'Jadwal Misa & Kegiatan'],
                                ['route' => 'admin.cms.galeri.*', 'href' => route('admin.cms.galeri.index'), 'label' => 'Galeri Foto'],
                            ];
                        @endphp
                        @foreach($cmsLinks as $link)
                            <a
                                href="{{ $link['href'] }}"
                                class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 font-medium transition-colors {{ request()->routeIs($link['route']) ? 'bg-crimson text-white font-semibold shadow-sm' : 'text-[#E7DFD3] hover:bg-white/10' }}"
                            >
                                <span class="h-2 w-2 rounded-full {{ request()->routeIs($link['route']) ? 'bg-gold-light' : 'bg-white/30' }}"></span>
                                <span>{{ $link['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif

                @if($user?->canManageUsers())
                    <div class="space-y-1">
                        <div class="px-3.5 pb-1 text-[11px] font-bold uppercase tracking-widest text-gold-light">
                            Administrasi
                        </div>
                        <a
                            href="{{ route('admin.users.index') }}"
                            class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 font-medium transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-crimson text-white font-semibold shadow-sm' : 'text-[#E7DFD3] hover:bg-white/10' }}"
                        >
                            <span class="h-2 w-2 rounded-full {{ request()->routeIs('admin.users.*') ? 'bg-gold-light' : 'bg-white/30' }}"></span>
                            <span>Manajemen Pengguna</span>
                        </a>
                    </div>
                @endif
            </nav>

            {{-- Sidebar Footer --}}
            <div class="border-t border-white/10 p-4 text-xs text-[#C8BEB0]">
                <div class="font-semibold text-white">{{ $user?->name }}</div>
                <div class="mt-0.5 text-gold-light">{{ $user?->role_label }}</div>
            </div>
        </aside>

        {{-- Main Area --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Topbar --}}
            <header class="sticky top-0 z-30 border-b border-line bg-white/95 backdrop-blur">
                <div class="flex items-center justify-between gap-2.5 px-3.5 py-2.5 sm:gap-3 sm:px-6 sm:py-3.5 lg:px-8">
                    <div class="flex min-w-0 flex-1 items-center gap-2.5 sm:gap-3">
                        <button
                            type="button"
                            @click="sidebarOpen = true"
                            aria-label="Buka menu navigasi"
                            class="inline-flex min-h-[44px] shrink-0 items-center justify-center gap-1.5 rounded-lg border border-line bg-ground px-2.5 text-xs font-bold text-ink transition-colors hover:bg-surface lg:hidden"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                            <span>Menu</span>
                        </button>
                        <div class="min-w-0 flex-1">
                            <h1 class="truncate font-display text-lg font-bold leading-tight text-ink sm:text-2xl lg:text-3xl">
                                @yield('page_title', 'Dashboard Pengurus')
                            </h1>
                            @hasSection('page_subtitle')
                                <p class="hidden truncate text-xs text-muted sm:block sm:text-sm">@yield('page_subtitle')</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-1.5 sm:gap-2.5">
                        <a
                            href="{{ route('landing.index') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="Lihat Website Publik"
                            class="inline-flex min-h-[40px] items-center gap-1.5 whitespace-nowrap rounded-lg border border-gold/60 bg-gold-soft px-2.5 py-2 text-xs font-semibold text-[#6F4F18] transition-colors hover:bg-gold hover:text-white sm:px-3.5 sm:text-sm"
                        >
                            <span class="sm:hidden">Web</span>
                            <span class="hidden sm:inline">Lihat Website Publik</span>
                        </a>

                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex min-h-[40px] items-center gap-1.5 whitespace-nowrap rounded-lg border border-line bg-white px-2.5 py-2 text-xs font-semibold text-ink transition-colors hover:border-crimson hover:bg-crimson-soft hover:text-crimson sm:px-3.5 sm:text-sm"
                            >
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            {{-- Content --}}
            <main class="min-w-0 flex-1 p-3.5 sm:p-6 lg:p-8">
                @if(session('success'))
                    <div
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                        class="animate-toast mb-6 flex items-center justify-between gap-3 rounded-xl border border-emerald-300 bg-emerald-50 px-5 py-3.5 text-sm font-semibold text-emerald-900 shadow-sm"
                    >
                        <span>{{ session('success') }}</span>
                        <button type="button" @click="show = false" aria-label="Tutup pesan" class="rounded px-2 py-0.5 text-xs font-bold text-emerald-800 hover:bg-emerald-100">Tutup</button>
                    </div>
                @endif

                @if(session('error'))
                    <div
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                        class="animate-toast mb-6 flex items-center justify-between gap-3 rounded-xl border border-rose-300 bg-rose-50 px-5 py-3.5 text-sm font-semibold text-rose-900 shadow-sm"
                    >
                        <span>{{ session('error') }}</span>
                        <button type="button" @click="show = false" aria-label="Tutup pesan" class="rounded px-2 py-0.5 text-xs font-bold text-rose-800 hover:bg-rose-100">Tutup</button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 rounded-xl border border-rose-300 bg-rose-50 px-5 py-4 text-sm text-rose-900 shadow-sm">
                        <div class="font-bold">Mohon periksa kembali isian berikut:</div>
                        <ul class="mt-1 list-disc pl-5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
