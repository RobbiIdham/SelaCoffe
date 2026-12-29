@php
    $hero = $settings['hero'] ?? [];
    $heroImage = media_url($hero['image'] ?? null);
    $heroAlt = $hero['image_alt'] ?? 'Sela Coffee Space';
    $highlights = $hero['highlights'] ?? [];
    $marquee = $hero['marquee'] ?? [];
    $availableCount = $content['available_count'] ?? 0;
@endphp

<!-- 1. Hero & Identitas Kafe -->
<section class="max-w-7xl mx-auto px-gutter-lg lg:px-page-margin py-gutter-xl lg:py-section">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
        <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
            @if (! empty($hero['badge']))
                <div class="flex items-center gap-gutter-sm">
                    <span class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-light-surface-container border border-light-outline-variant text-light-on-surface">
                        <span class="material-symbols-outlined text-label-lg text-light-primary" aria-hidden="true">local_cafe</span>
                        <span class="font-label text-label-sm">{{ $hero['badge'] }}</span>
                    </span>
                </div>
            @endif

            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-primary text-balance">
                {{ $hero['headline'] ?? 'Ruang Kopi & Jeda di Tengah Kota.' }}
            </h1>

            <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                {{ $hero['subheadline'] ?? '' }}
            </p>

            <div class="flex flex-wrap items-center gap-gutter-md">
                <a href="#reservasi" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-full bg-light-primary text-light-on-primary font-label transition-colors duration-state-change ease-state-change hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                    <span class="text-label-lg">Reservasi Meja</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>

                <a href="#menu" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-label transition-colors duration-state-change ease-state-change hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                    <span class="text-label-lg">Lihat Menu Hari Ini</span>
                </a>
            </div>

            @if ($highlights !== [])
                <div class="flex flex-wrap items-center gap-gutter-lg pt-gutter-sm text-light-on-surface-variant">
                    @foreach ($highlights as $highlight)
                        <div class="flex items-center gap-gutter-xs">
                            <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">{{ $highlight['icon'] ?? 'check_circle' }}</span>
                            <span class="font-label text-label-sm">{{ $highlight['label'] ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="lg:col-span-6">
            <div class="relative bg-light-primary-container rounded-xl p-gutter-lg lg:p-gutter-xl">
                <div class="rounded-t-full rounded-b-lg overflow-hidden border border-light-primary bg-light-primary">
                    <img
                        src="{{ $heroImage }}"
                        alt="{{ $heroAlt }}"
                        class="w-full h-80 sm:h-96 object-cover"
                        loading="eager"
                        fetchpriority="high"
                        onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}';"
                    >
                </div>
                <div class="mt-gutter-md flex flex-wrap items-center justify-between gap-gutter-sm text-light-on-primary-container">
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        @if (! empty($hero['fresh_label']))
                            <span class="inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-mono text-mono-sm">
                                {{ $hero['fresh_label'] }}
                            </span>
                        @endif
                        @if (! empty($hero['blend_note']))
                            <span class="font-body text-body-md text-light-on-primary">
                                {{ $hero['blend_note'] }}
                            </span>
                        @endif
                    </div>
                    <span class="font-mono text-mono-sm text-light-on-primary-container tabular-nums">
                        {{ $availableCount }} Menu Tersedia
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

@if ($marquee !== [])
    <!-- Signature Highlight Strip -->
    <div class="bg-light-primary-container text-light-on-primary py-gutter-md border-y border-light-primary" aria-hidden="true">
        <div class="max-w-7xl mx-auto px-gutter-lg lg:px-page-margin flex flex-wrap items-center justify-center md:justify-between gap-x-gutter-md gap-y-gutter-sm">
            @foreach ($marquee as $line)
                @if (! $loop->first)
                    <span class="font-mono text-mono-sm text-light-on-primary-container hidden sm:inline">•</span>
                @endif
                <span class="font-mono text-mono-sm {{ $loop->even ? 'text-light-on-primary' : 'text-light-secondary-container' }}">{{ $line }}</span>
            @endforeach
        </div>
    </div>
@endif
