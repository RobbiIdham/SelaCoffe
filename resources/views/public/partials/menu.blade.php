@php
    $categories = $content['categories'] ?? [];
    $tagOptions = config('sela.menu_tags', ['Signature', 'Less Sugar', 'Dairy-Free']);
    $totalMenus = $content['menu_count'] ?? 0;
@endphp

<!-- 4. Katalog Menu Dinamis -->
<section id="menu" class="max-w-7xl mx-auto px-gutter-lg lg:px-page-margin py-section flex flex-col gap-gutter-xl scroll-mt-24">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-lg">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-mono text-mono-sm text-light-secondary">KATALOG MENU REAL-TIME</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">
                Menu Seduhan &amp; Sajian Hari Ini
            </h2>
            <p class="font-body text-body-md text-light-on-surface-variant max-w-prose">
                Status ketersediaan diperbarui langsung oleh barista. Menu bertanda Habis tetap kami tampilkan sebagai informasi ragam sajian.
            </p>
        </div>

        <!-- Search Input -->
        <div class="w-full lg:w-80">
            <label class="flex flex-col gap-gutter-xs">
                <span class="sr-only">Cari menu</span>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3.5 text-light-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">search</span>
                    <input
                        id="menu-search"
                        type="search"
                        placeholder="Cari kopi, matcha, croissant..."
                        autocomplete="off"
                        class="w-full rounded-full border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-gutter-md py-gutter-sm text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                    >
                </div>
            </label>
        </div>
    </div>

    @if ($totalMenus === 0)
        <p class="text-center py-gutter-xl font-body text-body-lg text-light-on-surface-variant">
            Katalog menu sedang diperbarui. Silakan kembali beberapa saat lagi atau hubungi kami via WhatsApp.
        </p>
    @else
        <!-- Category Tabs & Dietary Filter Chips -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md pb-gutter-sm border-b border-light-outline-variant">
            <div role="tablist" aria-label="Kategori Menu" class="flex flex-wrap items-center gap-gutter-sm" id="category-tabs">
                <button
                    type="button"
                    role="tab"
                    aria-selected="true"
                    data-category="all"
                    class="category-tab px-gutter-lg py-gutter-sm rounded-full bg-light-primary text-light-on-primary font-label transition-colors duration-state-change ease-state-change"
                >
                    <span class="text-label-lg">Semua Menu</span>
                </button>
                @foreach ($categories as $category)
                    <button
                        type="button"
                        role="tab"
                        aria-selected="false"
                        data-category="{{ $category['slug'] }}"
                        class="category-tab px-gutter-lg py-gutter-sm rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-label transition-colors duration-state-change ease-state-change hover:bg-light-surface-container"
                    >
                        <span class="text-label-lg">{{ $category['name'] }}</span>
                    </button>
                @endforeach
            </div>

            <!-- Preference Filter Chips -->
            <div class="flex flex-wrap items-center gap-gutter-sm" aria-label="Filter Preferensi">
                <span class="font-label text-label-sm text-light-on-surface-variant">Preferensi:</span>
                @foreach ($tagOptions as $tag)
                    <button
                        type="button"
                        data-tag="{{ $tag }}"
                        aria-pressed="false"
                        class="tag-filter px-gutter-md py-gutter-xs rounded-full border border-light-outline-variant bg-light-surface-container-lowest font-label text-label-sm text-light-on-surface transition-colors duration-state-change hover:bg-light-surface-container"
                    >
                        {{ $tag }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Menu Grid -->
        <div id="menu-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($categories as $category)
                @foreach ($category['menu_items'] ?? [] as $item)
                    @php
                        $stock = \App\Enums\StockStatus::tryFrom($item['stock_status'] ?? 'available') ?? \App\Enums\StockStatus::Available;
                        $isSoldOut = $stock === \App\Enums\StockStatus::SoldOut;
                        $itemTags = $item['tags'] ?? [];
                        $itemMedia = $item['media'] ?? null;
                        $itemAlt = ($itemMedia['alt_text'] ?? null) ?: $item['name'];
                        $searchText = mb_strtolower(trim($item['name'].' '.($item['description'] ?? '')));
                    @endphp
                    <article
                        class="menu-card h-full flex flex-col justify-between border border-light-outline-variant rounded-lg p-gutter-md gap-gutter-md transition-transform duration-surface-enter ease-surface-enter {{ $isSoldOut ? 'bg-light-surface-container-low opacity-80' : 'bg-light-surface-container-lowest hover:-translate-y-1' }}"
                        data-category="{{ $category['slug'] }}"
                        data-tags="{{ implode(',', $itemTags) }}"
                        data-name="{{ $searchText }}"
                    >
                        <div class="flex flex-col gap-gutter-md">
                            <div class="relative w-full h-56 rounded-md bg-light-surface-container overflow-hidden">
                                <img
                                    src="{{ media_url($itemMedia['path'] ?? null) }}"
                                    alt="{{ $itemAlt }}"
                                    class="w-full h-full object-cover {{ $isSoldOut ? 'grayscale' : '' }}"
                                    loading="lazy"
                                    onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}';"
                                >
                                <span role="status" class="absolute top-3 left-3 inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-full {{ $stock->badgeClass() }}" data-stock-status="{{ $stock->value }}">
                                    <span class="w-2 h-2 rounded-full {{ $stock->dotClass() }}" aria-hidden="true"></span>
                                    <span class="font-label text-label-sm">{{ $stock->label() }}</span>
                                </span>
                            </div>
                            <div class="flex flex-col gap-gutter-xs">
                                <header class="flex items-start justify-between gap-gutter-sm">
                                    <h3 class="font-title text-title-lg text-light-on-surface">{{ $item['name'] }}</h3>
                                    <span class="font-mono text-mono-md tabular-nums shrink-0 {{ $isSoldOut ? 'text-light-on-surface-variant' : 'text-light-primary' }}">{{ format_rupiah($item['price']) }}</span>
                                </header>
                                @if (! empty($item['description']))
                                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $item['description'] }}</p>
                                @endif
                            </div>
                        </div>
                        @if ($itemTags !== [])
                            <div class="flex flex-wrap items-center gap-gutter-xs pt-gutter-sm border-t {{ $isSoldOut ? 'border-light-outline-variant' : 'border-light-surface-container' }}">
                                @foreach ($itemTags as $tag)
                                    <span class="px-gutter-sm py-gutter-xs rounded-full bg-light-surface-container font-label text-label-sm text-light-on-surface-variant">{{ $tag }}</span>
                                @endforeach
                            </div>
                        @endif
                    </article>
                @endforeach
            @endforeach
        </div>

        <p id="menu-empty" hidden class="text-center py-gutter-xl font-body text-body-lg text-light-on-surface-variant">
            Tidak ada menu yang sesuai dengan pencarian atau filter Anda. Coba reset filter kategori.
        </p>
        <noscript>
            <style>.menu-card[hidden] { display: flex !important; }</style>
        </noscript>
    @endif
</section>
