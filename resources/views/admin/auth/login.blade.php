<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Pengurus — Lingkungan St. Filipus Rasul</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/Logo%20Kuasi%20Paroki.svg') }}">
    <link rel="alternate icon" type="image/png" href="{{ asset('images/Logo%20Kuasi%20Paroki.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ground text-ink antialiased">
    <div class="grid min-h-screen lg:grid-cols-12">
        {{-- Left Visual Showcase --}}
        <div class="relative hidden overflow-hidden bg-[#251715] text-white lg:col-span-6 lg:flex lg:flex-col lg:justify-between">
            <img
                src="{{ \App\Support\MediaStorage::url('cms/gereja-tampak-depan.webp') }}"
                alt="Gereja Katolik Kristus Raja Semesta Alam Pasir Putih"
                class="absolute inset-0 h-full w-full object-cover opacity-40"
            >
            <div class="absolute inset-0 bg-[#251715]/65"></div>

            <div class="relative z-10 p-10">
                <div class="flex items-center gap-3">
                    <img
                        src="{{ asset('images/Logo%20Kuasi%20Paroki.png') }}"
                        alt="Logo Kuasi Paroki"
                        class="h-14 w-14 rounded-full bg-white object-contain p-1 shadow-md"
                    >
                    <img
                        src="{{ asset('images/Logo.png') }}"
                        alt="Logo St. Filipus Rasul"
                        class="h-14 w-14 rounded-full object-contain shadow-md"
                    >
                </div>
            </div>

            <div class="relative z-10 space-y-4 p-10">
                <div class="inline-block border-l-4 border-gold pl-3 text-xs font-bold uppercase tracking-widest text-gold-light">
                    Portal Administrasi Pengurus
                </div>
                <h1 class="font-display text-4xl font-bold leading-tight text-white">
                    Lingkungan St. Filipus Rasul
                </h1>
                <p class="max-w-md text-base leading-relaxed text-[#EFEAE0]">
                    Kuasi Paroki Kristus Raja Semesta Alam Pasir Putih — Keuskupan Padang. Sistem pengelolaan Data Umat, Mutasi, Kas Lingkungan, dan Konten Website.
                </p>
                <div class="pt-4">
                    <a
                        href="{{ route('landing.index') }}"
                        class="inline-flex items-center gap-2 rounded-lg border border-white/30 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-white/20"
                    >
                        &larr; Kembali ke Halaman Depan Website
                    </a>
                </div>
            </div>
        </div>

        {{-- Right Login Form --}}
        <div class="flex flex-col justify-center px-4 py-8 sm:px-12 sm:py-12 lg:col-span-6">
            <div class="mx-auto w-full max-w-md">
                <div class="mb-6 flex items-center gap-2.5 sm:mb-8 sm:gap-3 lg:hidden">
                    <img src="{{ asset('images/Logo%20Kuasi%20Paroki.png') }}" alt="Logo Paroki" class="h-10 w-10 shrink-0 rounded-full bg-white object-contain p-0.5 ring-1 ring-line sm:h-12 sm:w-12">
                    <img src="{{ asset('images/Logo.png') }}" alt="Logo Lingkungan" class="h-10 w-10 shrink-0 rounded-full object-contain sm:h-12 sm:w-12">
                    <div class="min-w-0">
                        <div class="truncate font-display text-lg font-bold text-ink sm:text-xl">St. Filipus Rasul</div>
                        <div class="truncate text-xs font-semibold text-crimson">Kuasi Paroki Pasir Putih</div>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-white p-6 shadow-sm sm:p-10">
                    <h2 class="font-display text-3xl font-bold text-ink">Masuk Pengurus</h2>
                    <p class="mt-2 text-sm text-muted">
                        Silakan masuk menggunakan akun pengurus lingkungan yang sudah terdaftar.
                    </p>

                    @if(session('success'))
                        <div class="mt-5 rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mt-5 rounded-lg border border-rose-300 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-900">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-6 space-y-5" x-data="{ showPass: false }">
                        @csrf

                        <div>
                            <label for="email" class="block text-sm font-bold text-ink">Alamat Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                placeholder="contoh: admin@stfilipusrasul.org"
                                class="mt-1.5 w-full rounded-lg border border-line bg-ground/40 px-4 py-3 text-base text-ink placeholder-muted/60 focus:border-crimson focus:bg-white focus:outline-none focus:ring-2 focus:ring-crimson/20"
                            >
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-bold text-ink">Kata Sandi</label>
                            <div class="relative mt-1.5">
                                <input
                                    id="password"
                                    name="password"
                                    :type="showPass ? 'text' : 'password'"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan kata sandi"
                                    class="w-full rounded-lg border border-line bg-ground/40 px-4 py-3 pr-12 text-base text-ink placeholder-muted/60 focus:border-crimson focus:bg-white focus:outline-none focus:ring-2 focus:ring-crimson/20"
                                >
                                <button
                                    type="button"
                                    @click="showPass = !showPass"
                                    :aria-label="showPass ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                    :title="showPass ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                    class="absolute right-2.5 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-lg text-muted transition-colors hover:bg-surface hover:text-crimson"
                                >
                                    {{-- Eye icon (show password) --}}
                                    <svg x-show="!showPass" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    {{-- Eye-slash icon (hide password) --}}
                                    <svg x-show="showPass" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <label class="flex cursor-pointer items-center gap-2.5 text-sm font-medium text-ink">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                class="h-4 w-4 rounded border-line text-crimson focus:ring-crimson"
                            >
                            <span>Ingat saya di perangkat ini</span>
                        </label>

                        <button
                            type="submit"
                            class="w-full rounded-lg bg-crimson px-5 py-3.5 text-base font-bold text-white shadow-sm transition-colors hover:bg-crimson-dark"
                        >
                            Masuk ke Dashboard Pengurus
                        </button>
                    </form>

                    <div class="mt-6 border-t border-line pt-5 text-center lg:hidden">
                        <a href="{{ route('landing.index') }}" class="text-sm font-semibold text-crimson hover:underline">
                            &larr; Kembali ke Website Publik
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
