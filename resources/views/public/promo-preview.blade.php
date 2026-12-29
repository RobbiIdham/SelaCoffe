@extends('layouts.public')

@section('title', 'Pratinjau Promo: '.$promotion->title.' — Sela Coffee Space')

@section('content')
    @php
        $media = $promotion->media;
        $startsAt = $promotion->starts_at->copy()->timezone(config('sela.timezone'));
        $endsAt = $promotion->ends_at->copy()->timezone(config('sela.timezone'));
    @endphp

    <section class="max-w-4xl mx-auto px-gutter-lg lg:px-page-margin py-section flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-sm p-gutter-md rounded-lg bg-light-surface-container border border-light-outline-variant">
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <span class="font-mono text-mono-sm text-light-secondary">PRATINJAU TERBATAS (SIGNED URL)</span>
                <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-sm {{ $promotion->stateBadgeClass() }}">
                    {{ $promotion->stateLabel() }}
                </span>
            </div>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Halaman ini hanya dapat dibuka melalui tautan bertanda tangan dari CMS. Tampilan di bawah adalah pratinjau kartu promo sebelum/sesudah diterbitkan.
                Tayang: {{ $startsAt->translatedFormat('d M Y, H.i') }} WIB &ndash; {{ $endsAt->translatedFormat('d M Y, H.i') }} WIB.
                @if (! $promotion->isLive())
                    <strong>Promo ini sedang tidak tayang di halaman publik.</strong>
                @endif
            </p>
        </div>

        <article class="rounded-xl p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg {{ $promotion->is_featured ? 'bg-light-primary-container text-light-on-primary-container' : 'bg-light-surface-container-lowest border border-light-outline-variant' }}">
            <div class="flex flex-col gap-gutter-sm">
                <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                    <span class="inline-flex items-center px-gutter-md py-gutter-xs rounded-full font-mono text-mono-sm {{ $promotion->is_featured ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-surface-variant text-light-primary' }}">
                        {{ filled($promotion->badge_text) ? $promotion->badge_text : 'BERLAKU S/D '.mb_strtoupper($endsAt->translatedFormat('d M Y')) }}
                    </span>
                    @if (filled($promotion->schedule_note))
                        <span class="font-label text-label-sm {{ $promotion->is_featured ? 'text-light-on-primary-container' : 'text-light-on-surface-variant' }}">
                            {{ $promotion->schedule_note }}
                        </span>
                    @endif
                </div>

                @if ($media)
                    <div class="rounded-lg overflow-hidden border {{ $promotion->is_featured ? 'border-light-primary' : 'border-light-outline-variant' }} h-56">
                        <img
                            src="{{ $media->url() }}"
                            alt="{{ $media->alt_text ?: $promotion->title }}"
                            class="w-full h-full object-cover"
                            onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}';"
                        >
                    </div>
                @endif

                <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg {{ $promotion->is_featured ? 'text-light-on-primary' : 'text-light-primary' }}">
                    {{ $promotion->title }}
                </h1>
                <p class="font-body text-body-lg text-pretty {{ $promotion->is_featured ? 'text-light-on-primary-container' : 'text-light-on-surface-variant' }}">
                    {{ $promotion->content }}
                </p>
            </div>

            <footer class="flex flex-wrap items-center justify-between gap-gutter-md pt-gutter-md border-t {{ $promotion->is_featured ? 'border-light-primary' : 'border-light-outline-variant' }}">
                <span class="font-mono text-title-lg tabular-nums {{ $promotion->is_featured ? 'text-light-on-primary' : 'text-light-primary' }}">
                    {{ $promotion->price_label ?: 'Hubungi Kami' }}
                </span>
                <span class="inline-flex items-center gap-gutter-xs px-gutter-lg py-gutter-sm rounded-full font-label {{ $promotion->is_featured ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-primary text-light-on-primary' }}">
                    <span class="text-label-lg">{{ $promotion->cta_label ?: 'Reservasi Sekarang' }}</span>
                </span>
            </footer>
        </article>

        <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline w-fit">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            Kembali ke Beranda
        </a>
    </section>
@endsection
