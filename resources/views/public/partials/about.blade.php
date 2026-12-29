@php
    $about = $settings['about'] ?? [];
    $facilities = $settings['facilities'] ?? [];
@endphp

<!-- 2. Tentang Sela & Fasilitas -->
<section id="tentang" class="max-w-7xl mx-auto px-gutter-lg lg:px-page-margin py-section scroll-mt-24">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
        <div class="lg:col-span-5">
            <div class="rounded-xl overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
                <img
                    src="{{ media_url($about['image'] ?? null) }}"
                    alt="{{ $about['image_alt'] ?? 'Interior Sela Coffee Space' }}"
                    class="w-full h-80 lg:h-96 object-cover"
                    loading="lazy"
                    onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}';"
                >
            </div>
        </div>

        <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm">
                @if (! empty($about['eyebrow']))
                    <span class="font-mono text-mono-sm text-light-secondary">{{ $about['eyebrow'] }}</span>
                @endif
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance">
                    {{ $about['title'] ?? '' }}
                </h2>
                <p class="font-body text-body-lg text-light-on-surface-variant text-pretty max-w-prose">
                    {{ $about['body'] ?? '' }}
                </p>
            </div>

            @if ($facilities !== [])
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    @foreach ($facilities as $facility)
                        <div class="flex items-start gap-gutter-md p-gutter-md rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
                            <span class="w-10 h-10 rounded-DEFAULT bg-light-surface-variant text-light-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $facility['icon'] ?? 'check_circle' }}</span>
                            </span>
                            <div class="flex flex-col gap-gutter-xs">
                                <h3 class="font-title text-title-md text-light-on-surface">{{ $facility['title'] ?? '' }}</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility['description'] ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
