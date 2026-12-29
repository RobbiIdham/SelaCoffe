@php
    $contact = $settings['contact'] ?? [];
    $announcement = $settings['announcement'] ?? [];
    $closure = $settings['temporary_closure'] ?? [];
@endphp

<!-- 7. Info Operasional & Lokasi -->
<section id="lokasi" class="bg-light-surface-container border-t border-light-outline-variant py-section scroll-mt-24">
    <div class="max-w-7xl mx-auto px-gutter-lg lg:px-page-margin flex flex-col gap-gutter-lg">
        @if (! empty($announcement['enabled']))
            <div class="flex items-start sm:items-center gap-gutter-md p-gutter-md rounded-lg bg-warning-container text-on-warning-container" role="status">
                <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">info</span>
                <p class="font-body text-body-md">
                    <strong>{{ $announcement['title'] ?? '' }}:</strong> {{ $announcement['text'] ?? '' }}
                </p>
            </div>
        @endif

        @if (! empty($closure['enabled']))
            <div class="flex items-start sm:items-center gap-gutter-md p-gutter-md rounded-lg bg-light-error-container text-light-on-error-container" role="alert">
                <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">event_busy</span>
                <p class="font-body text-body-md">
                    <strong>Tutup Sementara:</strong> {{ $closure['message'] ?? '' }}
                </p>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
            <div class="lg:col-span-5 bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-xl flex flex-col justify-between gap-gutter-lg">
                <div class="flex flex-col gap-gutter-md">
                    <span class="font-mono text-mono-sm text-light-secondary">LOKASI &amp; JAM BUKA</span>
                    <h2 class="font-headline text-headline-md text-light-primary">
                        Kunjungi Sela Coffee Space
                    </h2>
                    <div class="flex items-start gap-gutter-sm text-light-on-surface-variant">
                        <span class="material-symbols-outlined text-title-md text-light-primary shrink-0 mt-0.5" aria-hidden="true">location_on</span>
                        <p class="font-body text-body-md">{{ $contact['address'] ?? '' }}</p>
                    </div>
                    <div class="flex flex-col gap-gutter-xs pt-gutter-sm border-t border-light-surface-container">
                        @foreach ($groupedHours as $row)
                            <div class="flex items-center justify-between gap-gutter-sm font-body text-body-md">
                                <span class="text-light-on-surface-variant">{{ $row['label'] }}</span>
                                <span class="font-mono text-mono-md text-light-on-surface tabular-nums text-right">{{ $row['hours'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if (! empty($contact['maps_url']))
                    <a href="{{ $contact['maps_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-label hover:bg-light-surface-container w-fit">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">map</span>
                        <span class="text-label-lg">Buka di Google Maps</span>
                    </a>
                @endif
            </div>

            <div class="lg:col-span-7 rounded-xl overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest relative min-h-72 flex items-center justify-center">
                <img
                    src="{{ media_url($contact['map_image'] ?? null) }}"
                    alt="{{ $contact['map_image_alt'] ?? 'Lokasi Sela Coffee Space' }}"
                    class="w-full h-80 object-cover"
                    loading="lazy"
                    onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}';"
                >
                @if (! empty($contact['map_caption']) || ! empty($contact['map_note']))
                    <div class="absolute bottom-4 left-4 right-4 sm:right-auto bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md flex items-center justify-between gap-gutter-lg max-w-md">
                        <div class="flex flex-col gap-gutter-xs">
                            @if (! empty($contact['map_caption']))
                                <span class="font-title text-title-md text-light-primary">{{ $contact['map_caption'] }}</span>
                            @endif
                            @if (! empty($contact['map_note']))
                                <span class="font-label text-label-sm text-light-on-surface-variant">{{ $contact['map_note'] }}</span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
