@php
    $promos = $content['promotions'] ?? [];
@endphp

@if ($promos !== [])
    <!-- 3. Promo & Event Berbasis Waktu (Auto-Expire) -->
    <section id="promo" class="bg-light-surface-container-low border-y border-light-outline-variant py-section scroll-mt-24">
        <div class="max-w-7xl mx-auto px-gutter-lg lg:px-page-margin flex flex-col gap-gutter-xl">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-mono text-mono-sm text-light-secondary">PROMO &amp; AGENDA BERBATAS WAKTU</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">
                        Penawaran Aktif Minggu Ini
                    </h2>
                </div>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
                    Promo di bawah ini aktif sesuai jadwal CMS dan otomatis berakhir saat masa berlaku selesai.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg items-stretch">
                @foreach ($promos as $promo)
                    @php
                        $isDark = $loop->first;
                        $endsAt = local_time($promo['ends_at']);
                        $badge = filled($promo['badge_text'] ?? null)
                            ? $promo['badge_text']
                            : 'BERLAKU S/D '.mb_strtoupper($endsAt->translatedFormat('d M Y'));
                        $ctaLabel = filled($promo['cta_label'] ?? null) ? $promo['cta_label'] : 'Reservasi Sekarang';
                        $promoMedia = $promo['media'] ?? null;
                    @endphp
                    <article class="h-full flex flex-col justify-between rounded-xl p-gutter-lg sm:p-gutter-xl gap-gutter-lg {{ $isDark ? 'bg-light-primary-container text-light-on-primary-container' : 'bg-light-surface-container-lowest border border-light-outline-variant' }}">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                                <span class="inline-flex items-center px-gutter-md py-gutter-xs rounded-full font-mono text-mono-sm {{ $isDark ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-surface-variant text-light-primary' }}">
                                    {{ $badge }}
                                </span>
                                @if (! empty($promo['schedule_note']))
                                    <span class="font-label text-label-sm {{ $isDark ? 'text-light-on-primary-container' : 'text-light-on-surface-variant' }}">
                                        {{ $promo['schedule_note'] }}
                                    </span>
                                @endif
                            </div>

                            @if ($promoMedia && ! empty($promoMedia['path']))
                                <div class="rounded-lg overflow-hidden border {{ $isDark ? 'border-light-primary' : 'border-light-outline-variant' }} h-40">
                                    <img
                                        src="{{ media_url($promoMedia['path']) }}"
                                        alt="{{ $promoMedia['alt_text'] ?? $promo['title'] }}"
                                        class="w-full h-full object-cover"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}';"
                                    >
                                </div>
                            @endif

                            <h3 class="font-headline text-headline-md mt-gutter-xs {{ $isDark ? 'text-light-on-primary' : 'text-light-primary' }}">
                                {{ $promo['title'] }}
                            </h3>
                            <p class="font-body text-body-lg text-pretty {{ $isDark ? 'text-light-on-primary-container' : 'text-light-on-surface-variant' }}">
                                {{ $promo['content'] }}
                            </p>
                        </div>
                        <footer class="flex flex-wrap items-center justify-between gap-gutter-md pt-gutter-md border-t {{ $isDark ? 'border-light-primary' : 'border-light-outline-variant' }}">
                            @if (! empty($promo['price_label']))
                                <span class="font-mono text-title-lg tabular-nums {{ $isDark ? 'text-light-on-primary' : 'text-light-primary' }}">{{ $promo['price_label'] }}</span>
                            @else
                                <span></span>
                            @endif
                            <a href="#reservasi" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-gutter-sm rounded-full font-label transition-colors duration-state-change {{ $isDark ? 'bg-light-secondary-container text-light-on-secondary-container hover:opacity-90' : 'bg-light-primary text-light-on-primary hover:bg-light-primary-container' }}">
                                <span class="text-label-lg">{{ $ctaLabel }}</span>
                            </a>
                        </footer>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
