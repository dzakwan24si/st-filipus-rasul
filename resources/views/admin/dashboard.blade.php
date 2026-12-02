@extends('layouts.admin')

@section('title', 'Dashboard Utama')
@section('page_title', 'Dashboard Pengurus')
@section('page_subtitle', 'Ringkasan data umat, mutasi, dan keuangan Lingkungan St. Filipus Rasul')

@section('content')
@php
    $user = auth()->user();
@endphp

<div class="space-y-6">
    {{-- 1. Photo-backed Welcome Banner --}}
    <div class="relative overflow-hidden rounded-2xl border border-crimson-dark bg-[#251715] text-white shadow-md">
        <img
            src="{{ \App\Support\MediaStorage::url('cms/gereja-tampak-samping.webp') }}"
            alt="Gereja Katolik Pasir Putih"
            class="hero-ken-burns absolute inset-0 h-full w-full object-cover opacity-30"
        >
        <div class="absolute inset-0 bg-[#251715]/70"></div>

        <div class="relative z-10 flex flex-col gap-5 p-5 sm:gap-6 sm:p-8 lg:flex-row lg:items-center lg:justify-between">
            <div class="space-y-2">
                <div class="hero-animate hero-delay-1 flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-wider text-gold-light">
                    <span class="inline-flex items-center gap-2 rounded bg-white/10 px-2.5 py-1">
                        <span class="relative flex h-2 w-2">
                            <span class="live-pulse-ring absolute inline-flex h-full w-full rounded-full bg-gold-light"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-gold-light"></span>
                        </span>
                        <span>{{ $user?->role_label }}</span>
                    </span>
                    <span class="hidden sm:inline">·</span>
                    <span>{{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('l, d F Y') }}</span>
                </div>
                <h2 class="hero-animate hero-delay-2 font-display text-2xl font-bold text-white sm:text-4xl">
                    Selamat Datang, {{ $user?->name }}
                </h2>
                <p class="hero-animate hero-delay-3 max-w-2xl text-sm leading-relaxed text-[#EFEAE0]">
                    @if($user?->jabatan)
                        <strong>{{ $user->jabatan }}</strong> —
                    @endif
                    Kelola administrasi Kartu Keluarga, data umat, mutasi, kas lingkungan, serta konten landing page Kuasi Paroki Kristus Raja Semesta Alam Pasir Putih.
                </p>
            </div>

            <div class="hero-animate hero-delay-4 flex flex-col gap-2.5 sm:flex-row sm:flex-wrap">
                @if($user?->canManageUmat())
                    <a
                        href="{{ route('admin.kartu-keluarga.index') }}"
                        class="group inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg bg-crimson px-4 py-2.5 text-sm font-bold text-white shadow-sm transition-[background-color,transform,box-shadow] duration-200 hover:-translate-y-0.5 hover:bg-crimson-dark hover:shadow-md"
                    >
                        <span>Kelola KK & Umat</span>
                        <span class="transition-transform duration-200 group-hover:translate-x-0.5">&rarr;</span>
                    </a>
                @endif
                @if($user?->canManageKas())
                    <a
                        href="{{ route('admin.kas.index') }}"
                        class="group inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg border border-gold bg-gold px-4 py-2.5 text-sm font-bold text-white shadow-sm transition-[background-color,transform,box-shadow] duration-200 hover:-translate-y-0.5 hover:bg-[#8E6727] hover:shadow-md"
                    >
                        <span>Catat Kas Masuk/Keluar</span>
                    </a>
                @endif
                @if($user?->canManageCms())
                    <a
                        href="{{ route('admin.cms.landing-page') }}"
                        class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg border border-white/30 bg-white/15 px-4 py-2.5 text-sm font-bold text-white transition-[background-color,transform] duration-200 hover:-translate-y-0.5 hover:bg-white/25"
                    >
                        <span>Edit Konten Website</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- 2. Primary 4 KPI Cards --}}
    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        {{-- KK Card --}}
        <div
            data-reveal
            data-reveal-delay="0"
            class="rounded-xl border border-line bg-white p-5 shadow-sm transition-[transform,box-shadow,border-color] duration-300 hover:-translate-y-1 hover:border-crimson/40 hover:shadow-md"
        >
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-muted">Total Kepala Keluarga</span>
                <span class="rounded bg-crimson-soft px-2 py-0.5 text-xs font-bold text-crimson">BIDUK {{ $kpi['biduk_persen'] }}%</span>
            </div>
            <div
                data-counter
                data-target="{{ $kpi['total_kk'] }}"
                data-suffix=" KK"
                class="mt-2 font-display text-4xl font-bold tabular-nums text-ink"
            >{{ $kpi['total_kk'] }} KK</div>
            <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-surface">
                <div
                    data-progress="{{ $kpi['biduk_persen'] }}"
                    class="progress-bar-animated h-full rounded-full bg-crimson"
                    style="width: 0%"
                ></div>
            </div>
            <p class="mt-2 text-xs text-muted">
                BIDUK Ada: <strong class="text-ink">{{ $kpi['biduk_ada'] }}</strong> · Belum: <strong class="text-ink">{{ $kpi['biduk_belum'] }}</strong>
            </p>
        </div>

        {{-- Total Umat Card --}}
        <div
            data-reveal
            data-reveal-delay="90"
            class="rounded-xl border border-line bg-white p-5 shadow-sm transition-[transform,box-shadow,border-color] duration-300 hover:-translate-y-1 hover:border-crimson/40 hover:shadow-md"
        >
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-muted">Total Umat Terdata</span>
                <span class="rounded bg-gold-soft px-2 py-0.5 text-xs font-bold text-[#7A5617]">Aktif & Arsip</span>
            </div>
            <div
                data-counter
                data-target="{{ $kpi['total_umat'] }}"
                data-suffix=" Jiwa"
                class="mt-2 font-display text-4xl font-bold tabular-nums text-ink"
            >{{ $kpi['total_umat'] }} Jiwa</div>
            <div class="mt-4 grid grid-cols-3 gap-2 border-t border-line pt-3 text-center text-xs">
                <div>
                    <span class="block text-muted">Dewasa</span>
                    <strong data-counter data-target="{{ $kpi['dewasa'] }}" class="text-sm tabular-nums text-ink">{{ $kpi['dewasa'] }}</strong>
                </div>
                <div>
                    <span class="block text-muted">Anak</span>
                    <strong data-counter data-target="{{ $kpi['anak'] }}" class="text-sm tabular-nums text-ink">{{ $kpi['anak'] }}</strong>
                </div>
                <div>
                    <span class="block text-muted">Lansia</span>
                    <strong data-counter data-target="{{ $kpi['lansia'] }}" class="text-sm tabular-nums text-ink">{{ $kpi['lansia'] }}</strong>
                </div>
            </div>
        </div>

        {{-- Sakramen Card --}}
        <div
            data-reveal
            data-reveal-delay="180"
            class="rounded-xl border border-line bg-white p-5 shadow-sm transition-[transform,box-shadow,border-color] duration-300 hover:-translate-y-1 hover:border-crimson/40 hover:shadow-md"
        >
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-muted">Sakramen Baptis & Krisma</span>
                <span class="rounded bg-sky-50 px-2 py-0.5 text-xs font-bold text-sky-800">Sakramen</span>
            </div>
            <div
                data-counter
                data-target="{{ $kpi['sudah_baptis'] }}"
                data-suffix=" Baptis"
                class="mt-2 font-display text-4xl font-bold tabular-nums text-ink"
            >{{ $kpi['sudah_baptis'] }} Baptis</div>
            <div class="mt-4 grid grid-cols-2 gap-2 border-t border-line pt-3 text-xs">
                <div>
                    <span class="block text-muted">Sudah Krisma</span>
                    <strong data-counter data-target="{{ $kpi['sudah_krisma'] }}" data-suffix=" Jiwa" class="text-sm tabular-nums text-emerald-700">{{ $kpi['sudah_krisma'] }} Jiwa</strong>
                </div>
                <div>
                    <span class="block text-muted">Belum Baptis</span>
                    <strong data-counter data-target="{{ $kpi['belum_baptis'] }}" data-suffix=" Jiwa" class="text-sm tabular-nums text-amber-700">{{ $kpi['belum_baptis'] }} Jiwa</strong>
                </div>
            </div>
        </div>

        {{-- Saldo Kas Card --}}
        <div
            data-reveal
            data-reveal-delay="270"
            class="rounded-xl border border-line bg-white p-5 shadow-sm transition-[transform,box-shadow,border-color] duration-300 hover:-translate-y-1 hover:border-crimson/40 hover:shadow-md"
        >
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-muted">Saldo Kas Lingkungan</span>
                <span class="rounded bg-emerald-50 px-2 py-0.5 text-xs font-bold text-emerald-800">Keuangan</span>
            </div>
            <div
                data-counter
                data-target="{{ $kpi['saldo_kas'] }}"
                data-prefix="Rp "
                class="mt-2 font-display text-3xl font-bold tabular-nums {{ $kpi['saldo_kas'] >= 0 ? 'text-emerald-800' : 'text-rose-700' }}"
            >
                Rp {{ number_format($kpi['saldo_kas'], 0, ',', '.') }}
            </div>
            <div class="mt-4 space-y-1 border-t border-line pt-3 text-xs">
                <div class="flex justify-between">
                    <span class="text-muted">Total Masuk:</span>
                    <strong class="tabular-nums text-emerald-700">Rp {{ number_format($kpi['total_masuk'], 0, ',', '.') }}</strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-muted">Total Keluar:</span>
                    <strong class="tabular-nums text-crimson">Rp {{ number_format($kpi['total_keluar'], 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. Mutasi Quick Cards --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @php
            $mutasiCards = [
                ['label' => 'Domisili Luar Kota', 'target' => $kpi['luar_kota_total'], 'sub' => "L: {$kpi['luar_kota_l']} · P: {$kpi['luar_kota_p']}", 'url' => $user?->canManageUmat() ? route('admin.domisili-luar-kota.index') : null, 'badge' => 'Tugas / Kuliah', 'accent' => 'border-l-gold'],
                ['label' => 'Umat Pindah', 'target' => $kpi['pindah_total'], 'sub' => 'Lingkungan / Stasi / Paroki', 'url' => $user?->canManageUmat() ? route('admin.umat-pindah.index') : null, 'badge' => 'Mutasi Keluar', 'accent' => 'border-l-sky-600'],
                ['label' => 'Umat Meninggal Dunia', 'target' => $kpi['meninggal_total'], 'sub' => 'Periode 2018 – 2026', 'url' => $user?->canManageUmat() ? route('admin.umat-meninggal.index') : null, 'badge' => 'In Memoriam', 'accent' => 'border-l-stone-600'],
                ['label' => 'Pindah Agama', 'target' => $kpi['pindah_agama_total'], 'sub' => 'Tercatat dalam arsip', 'url' => $user?->canManageUmat() ? route('admin.pindah-agama.index') : null, 'badge' => 'Arsip Status', 'accent' => 'border-l-crimson'],
            ];
        @endphp
        @foreach($mutasiCards as $card)
            <div
                data-reveal
                data-reveal-delay="{{ $loop->index * 90 }}"
                class="group rounded-xl border border-line border-l-4 {{ $card['accent'] }} bg-white p-5 shadow-sm flex flex-col justify-between transition-[transform,box-shadow] duration-300 hover:-translate-y-1 hover:shadow-md"
            >
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-muted">{{ $card['label'] }}</span>
                        <span class="text-[11px] font-semibold text-muted">{{ $card['badge'] }}</span>
                    </div>
                    <div
                        data-counter
                        data-target="{{ $card['target'] }}"
                        data-suffix=" Jiwa"
                        class="mt-1.5 font-display text-3xl font-bold tabular-nums text-ink"
                    >{{ $card['target'] }} Jiwa</div>
                    <p class="mt-1 text-xs text-muted">{{ $card['sub'] }}</p>
                </div>
                @if($card['url'])
                    <div class="mt-3 pt-2 border-t border-line">
                        <a href="{{ $card['url'] }}" class="inline-flex items-center gap-1 text-xs font-bold text-crimson hover:underline">
                            <span>Buka Daftar</span>
                            <span class="transition-transform duration-200 group-hover:translate-x-1">&rarr;</span>
                        </a>
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    {{-- 4. Interactive Charts --}}
    <div class="grid gap-5 lg:grid-cols-12 lg:gap-6">
        <div
            data-reveal
            data-reveal-delay="0"
            class="min-w-0 rounded-xl border border-line bg-white p-4 shadow-sm transition-shadow duration-300 hover:shadow-md sm:p-6 lg:col-span-5"
        >
            <h3 class="font-display text-xl font-bold text-ink">Komposisi Usia & Jenis Kelamin</h3>
            <p class="text-xs text-muted">Perbandingan jumlah Laki-laki dan Perempuan per kelompok usia</p>
            <div class="mt-4 h-56 sm:h-64">
                <canvas id="chartUsiaGender"></canvas>
            </div>
        </div>

        <div
            data-reveal
            data-reveal-delay="120"
            class="min-w-0 rounded-xl border border-line bg-white p-4 shadow-sm transition-shadow duration-300 hover:shadow-md sm:p-6 lg:col-span-3"
        >
            <h3 class="font-display text-xl font-bold text-ink">Status Sakramen</h3>
            <p class="text-xs text-muted">Proporsi Baptis Katolik & Belum Baptis</p>
            <div class="mt-4 h-56 sm:h-64">
                <canvas id="chartSakramen"></canvas>
            </div>
        </div>

        <div
            data-reveal
            data-reveal-delay="240"
            class="min-w-0 rounded-xl border border-line bg-white p-4 shadow-sm transition-shadow duration-300 hover:shadow-md sm:p-6 lg:col-span-4"
        >
            <h3 class="font-display text-xl font-bold text-ink">Arus Kas 6 Bulan Terakhir</h3>
            <p class="text-xs text-muted">Perbandingan Uang Masuk vs Uang Keluar (Rp)</p>
            <div class="mt-4 h-56 sm:h-64">
                <canvas id="chartArusKas"></canvas>
            </div>
        </div>
    </div>

    {{-- 5. Bottom Recent Lists --}}
    <div class="grid gap-5 lg:grid-cols-12 lg:gap-6">
        {{-- Latest Kas --}}
        @if($user?->canManageKas())
            <div
                data-reveal="left"
                class="min-w-0 rounded-xl border border-line bg-white p-4 shadow-sm transition-shadow duration-300 hover:shadow-md sm:p-6 lg:col-span-7"
            >
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line pb-3">
                    <div>
                        <h3 class="font-display text-xl font-bold text-ink sm:text-2xl">5 Transaksi Kas Terbaru</h3>
                        <p class="text-xs text-muted">Pencatatan terakhir uang masuk dan uang keluar</p>
                    </div>
                    <a href="{{ route('admin.kas.index') }}" class="min-h-[36px] inline-flex items-center rounded-lg border border-line bg-ground px-3 py-1.5 text-xs font-bold text-crimson transition-colors hover:bg-crimson hover:text-white">
                        Lihat Semua Kas
                    </a>
                </div>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-line text-xs uppercase text-muted">
                                <th class="py-2 pr-3">Tanggal</th>
                                <th class="py-2 pr-3">Jenis</th>
                                <th class="py-2 pr-3">Keterangan</th>
                                <th class="py-2 text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @forelse($latestKas as $tx)
                                <tr class="transition-colors hover:bg-ground/60">
                                    <td class="py-2.5 pr-3 whitespace-nowrap text-xs font-medium text-muted">
                                        {{ $tx->tanggal?->format('d/m/Y') }}
                                    </td>
                                    <td class="py-2.5 pr-3">
                                        <span class="inline-block rounded px-2 py-0.5 text-xs font-bold {{ $tx->jenis === 'masuk' ? 'bg-emerald-50 text-emerald-800' : 'bg-rose-50 text-rose-800' }}">
                                            {{ $tx->jenis === 'masuk' ? 'Masuk' : 'Keluar' }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 pr-3">
                                        <div class="font-semibold text-ink">{{ $tx->kategori }}</div>
                                        <div class="text-xs text-muted">{{ \Illuminate\Support\Str::limit($tx->keterangan, 48) }}</div>
                                    </td>
                                    <td class="py-2.5 text-right font-bold tabular-nums {{ $tx->jenis === 'masuk' ? 'text-emerald-700' : 'text-crimson' }}">
                                        {{ $tx->jenis === 'masuk' ? '+' : '-' }} Rp {{ number_format($tx->nominal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-muted">Belum ada transaksi kas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- Latest Domisili Luar Kota --}}
        @if($user?->canManageUmat())
            <div
                data-reveal="right"
                class="min-w-0 rounded-xl border border-line bg-white p-4 shadow-sm transition-shadow duration-300 hover:shadow-md sm:p-6 {{ $user?->canManageKas() ? 'lg:col-span-5' : 'lg:col-span-12' }}"
            >
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line pb-3">
                    <div>
                        <h3 class="font-display text-xl font-bold text-ink sm:text-2xl">Domisili Luar Kota</h3>
                        <p class="text-xs text-muted">Umat yang sedang kuliah atau bekerja di luar kota</p>
                    </div>
                    <a href="{{ route('admin.domisili-luar-kota.index') }}" class="inline-flex min-h-[36px] items-center rounded-lg border border-line bg-ground px-3 py-1.5 text-xs font-bold text-crimson transition-colors hover:bg-crimson hover:text-white">
                        Lihat {{ $kpi['luar_kota_total'] }} Jiwa
                    </a>
                </div>
                <ul class="mt-4 divide-y divide-line text-sm">
                    @foreach($latestLuarKota as $luar)
                        <li class="flex flex-wrap items-center justify-between gap-2 rounded px-1.5 py-2.5 transition-colors hover:bg-ground/60">
                            <div class="min-w-0">
                                <div class="font-semibold text-ink">{{ $luar->nama }}</div>
                                <div class="text-xs text-muted">
                                    KK: {{ $luar->kartuKeluarga?->nama_kepala_keluarga ?? '-' }}
                                </div>
                            </div>
                            <span class="shrink-0 rounded bg-gold-soft px-2.5 py-1 text-xs font-semibold text-[#7A5617]">
                                {{ $luar->keterangan_luar_kota ?: 'Luar Kota' }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (!window.Chart) return;

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const chartAnim = prefersReduced
        ? { duration: 0 }
        : { duration: 950, easing: 'easeOutQuart' };

    const usiaCtx = document.getElementById('chartUsiaGender');
    if (usiaCtx) {
        new Chart(usiaCtx, {
            type: 'bar',
            data: {
                labels: ['Dewasa', 'Anak-anak', 'Lansia'],
                datasets: [
                    {
                        label: 'Laki-laki (L)',
                        data: @json($charts['usia_l']),
                        backgroundColor: '#7A1C24',
                        borderRadius: 6,
                    },
                    {
                        label: 'Perempuan (P)',
                        data: @json($charts['usia_p']),
                        backgroundColor: '#C9A255',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: chartAnim,
                plugins: { legend: { position: 'bottom' } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    const sakramenCtx = document.getElementById('chartSakramen');
    if (sakramenCtx) {
        new Chart(sakramenCtx, {
            type: 'doughnut',
            data: {
                labels: ['Baptis Katolik', 'Belum Baptis', 'Non-Katolik'],
                datasets: [{
                    data: [{{ $kpi['sudah_baptis'] }}, {{ $kpi['belum_baptis'] }}, {{ $kpi['non_katolik'] }}],
                    backgroundColor: ['#15803D', '#C9A255', '#78716C'],
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: prefersReduced ? { duration: 0 } : { duration: 1050, animateRotate: true, animateScale: true },
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }

    const kasCtx = document.getElementById('chartArusKas');
    if (kasCtx) {
        new Chart(kasCtx, {
            type: 'bar',
            data: {
                labels: @json($charts['kas_labels']),
                datasets: [
                    {
                        label: 'Masuk (Rp)',
                        data: @json($charts['kas_masuk']),
                        backgroundColor: '#15803D',
                        borderRadius: 5,
                    },
                    {
                        label: 'Keluar (Rp)',
                        data: @json($charts['kas_keluar']),
                        backgroundColor: '#7A1C24',
                        borderRadius: 5,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: chartAnim,
                plugins: { legend: { position: 'bottom' } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }
});
</script>
@endpush
