@extends('layouts.public')

@section('title', $announcement->title . ' — ' . ($settings['site_name'] ?? 'Lingkungan St. Filipus Rasul'))

@section('content')
<article class="py-12 sm:py-16">
    <div class="mx-auto max-w-4xl px-4 sm:px-6">
        <a
            href="{{ route('landing.index') }}#warta"
            class="inline-flex items-center gap-1.5 text-sm font-bold text-crimson hover:text-crimson-dark"
        >
            &larr; Kembali ke Beranda
        </a>

        <div class="mt-6 space-y-3">
            <div class="flex flex-wrap items-center gap-3 text-xs font-bold uppercase tracking-wider text-muted">
                <span class="rounded bg-crimson-soft px-2.5 py-1 text-crimson">{{ $announcement->category }}</span>
                @if($announcement->published_at)
                    <time datetime="{{ $announcement->published_at->toDateString() }}">
                        {{ $announcement->published_at->translatedFormat('d F Y') }}
                    </time>
                @endif
            </div>

            <h1 class="font-display text-3xl font-bold leading-tight text-ink sm:text-5xl">
                {{ $announcement->title }}
            </h1>
        </div>

        @if($announcement->cover_image)
            <div class="mt-8 overflow-hidden rounded-xl border border-line bg-white shadow-sm">
                <img
                    src="{{ \App\Support\MediaStorage::url($announcement->cover_image) }}"
                    alt="{{ $announcement->title }}"
                    width="1200"
                    height="675"
                    class="max-h-[460px] w-full object-cover"
                >
            </div>
        @endif

        <div class="prose prose-stone mt-8 max-w-none rounded-xl border border-line bg-white p-6 shadow-sm sm:p-10">
            {!! $announcement->content !!}
        </div>

        @if($recentAnnouncements->isNotEmpty())
            <section class="mt-14 border-t border-line pt-10">
                <h2 class="font-display text-2xl font-bold text-ink">Warta Lainnya</h2>
                <div class="mt-6 grid gap-6 sm:grid-cols-3">
                    @foreach($recentAnnouncements as $recent)
                        <a
                            href="{{ route('landing.announcement', $recent->slug) }}"
                            class="rounded-xl border border-line bg-white p-5 shadow-sm transition-shadow hover:shadow-md"
                        >
                            <div class="text-xs font-bold text-crimson">{{ $recent->category }}</div>
                            <h3 class="mt-2 font-display text-xl font-bold text-ink">{{ $recent->title }}</h3>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</article>
@endsection
