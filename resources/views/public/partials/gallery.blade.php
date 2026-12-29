@php
    $galleries = $content['galleries'] ?? [];
    $testimonials = $content['testimonials'] ?? [];
@endphp

@if ($galleries !== [] || $testimonials !== [])
    <!-- 5. Galeri Suasana & Testimoni Terkurasi -->
    <section id="galeri" class="bg-light-primary-container text-light-on-primary-container py-section scroll-mt-24">
        <div class="max-w-7xl mx-auto px-gutter-lg lg:px-page-margin flex flex-col gap-gutter-xl">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-mono text-mono-sm text-light-secondary-container">GALERI &amp; CERITA TAMU</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-primary">
                        Suasana Sela &amp; Kata Mereka
                    </h2>
                </div>
                <span class="font-body text-body-md text-light-on-primary-container">
                    Foto terkurasi dari sudut kerja hingga taman belakang
                </span>
            </div>

            @if ($galleries !== [])
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">
                    @foreach ($galleries as $gallery)
                        @php
                            $media = $gallery['media'] ?? null;
                            $alt = ($media['alt_text'] ?? null) ?: $gallery['caption'];
                        @endphp
                        <figure class="flex flex-col gap-gutter-sm">
                            <div class="rounded-lg overflow-hidden border border-light-primary bg-light-primary">
                                <img
                                    src="{{ media_url($media['path'] ?? null) }}"
                                    alt="{{ $alt }}"
                                    class="w-full h-64 object-cover"
                                    loading="lazy"
                                    onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}';"
                                >
                            </div>
                            <figcaption class="font-body text-body-md text-light-on-primary">
                                {{ $gallery['caption'] }}
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            @endif

            @if ($testimonials !== [])
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg pt-gutter-md">
                    @foreach ($testimonials as $testimonial)
                        @php
                            $rating = max(1, min(5, (int) ($testimonial['rating'] ?? 5)));
                        @endphp
                        <blockquote class="bg-light-surface-container-lowest text-light-on-surface rounded-lg p-gutter-lg flex flex-col justify-between gap-gutter-md">
                            <div class="flex flex-col gap-gutter-sm">
                                <div class="flex items-center gap-gutter-xs text-light-secondary" aria-label="Rating {{ $rating }} dari 5">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <span class="material-symbols-outlined text-title-md {{ $i <= $rating ? 'is-filled text-light-secondary' : 'text-light-outline-variant' }}" aria-hidden="true">star</span>
                                    @endfor
                                </div>
                                <p class="font-body text-body-md text-light-on-surface text-pretty">
                                    &ldquo;{{ $testimonial['quote'] }}&rdquo;
                                </p>
                            </div>
                            <footer class="font-label text-label-sm text-light-on-surface-variant">
                                {{ $testimonial['author_name'] }}@if (! empty($testimonial['author_role'])) &mdash; {{ $testimonial['author_role'] }}@endif
                            </footer>
                        </blockquote>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
