@php
    $layoutSettings = $settings ?? app(\App\Services\PublicContentService::class)->settings();
    $layoutOpenStatus = $openStatus ?? app(\App\Services\OpeningStatusService::class)->current();
    $seo = $layoutSettings['seo'] ?? [];
    $contact = $layoutSettings['contact'] ?? [];
    $brandName = 'Sela Coffee Space';
    $seoTitle = $seo['title'] ?? 'Sela — Coffee Space & Ruang Jeda';
    $seoDescription = $seo['description'] ?? 'Sela Coffee Space di Kebayoran Baru, Jakarta Selatan.';
    $ogImage = media_url($seo['og_image'] ?? null);
    if (! str_starts_with($ogImage, 'http')) {
        $ogImage = url($ogImage);
    }
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', $seoTitle)</title>
  <meta name="description" content="{{ $seoDescription }}">
  <meta name="theme-color" content="#022617">
  <link rel="canonical" href="{{ url()->current() }}">

  {{-- Open Graph --}}
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="{{ $brandName }}">
  <meta property="og:title" content="@yield('title', $seoTitle)">
  <meta property="og:description" content="{{ $seoDescription }}">
  <meta property="og:image" content="{{ $ogImage }}">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:locale" content="id_ID">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="@yield('title', $seoTitle)">
  <meta name="twitter:description" content="{{ $seoDescription }}">
  <meta name="twitter:image" content="{{ $ogImage }}">

  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair:wght@700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Alata&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Spline+Sans+Mono:wght@500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @stack('head')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased selection:bg-light-secondary-container selection:text-light-on-secondary-container">
  <div class="min-h-screen flex flex-col">

    <!-- Top Navigation Bar -->
    <header class="sticky top-0 z-40 bg-light-surface/95 backdrop-blur border-b border-light-outline-variant">
      <div class="max-w-7xl mx-auto px-gutter-lg lg:px-page-margin py-gutter-md flex items-center justify-between gap-gutter-md">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm shrink-0" aria-label="{{ $brandName }} — Beranda">
          <span class="w-9 h-9 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">coffee</span>
          </span>
          <span class="font-headline text-headline-md text-light-primary tracking-tight">sela.</span>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-gutter-xl">
          <a href="#tentang" class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change">Tentang</a>
          <a href="#menu" class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change">Menu</a>
          <a href="#promo" class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change">Promo</a>
          <a href="#galeri" class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change">Galeri</a>
          <a href="#lokasi" class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change">Lokasi</a>
        </nav>

        <div class="flex items-center gap-gutter-md shrink-0">
          {{-- Live Open Status Pill (dihitung otomatis dari jam operasional) --}}
          <span
            role="status"
            title="{{ $layoutOpenStatus['detail'] }}"
            data-open-status="{{ $layoutOpenStatus['state'] }}"
            class="hidden sm:inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full {{ $layoutOpenStatus['is_open'] ? 'bg-success-container text-on-success-container' : 'bg-light-error-container text-light-on-error-container' }}"
          >
            <span class="w-2 h-2 rounded-full {{ $layoutOpenStatus['is_open'] ? 'bg-success' : 'bg-light-error' }}" aria-hidden="true"></span>
            <span class="font-label text-label-sm">{{ $layoutOpenStatus['label'] }}</span>
          </span>

          <a href="{{ route('home') }}#reservasi" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded-full bg-light-primary text-light-on-primary font-label transition-colors duration-state-change ease-state-change hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
            <span class="text-label-lg">Reservasi Meja</span>
          </a>
        </div>
      </div>
    </header>

    <main class="flex-1">
      @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-light-primary-container text-light-on-primary-container py-gutter-xl border-t border-light-primary">
      <div class="max-w-7xl mx-auto px-gutter-lg lg:px-page-margin flex flex-col gap-gutter-lg">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-lg">
          <div class="flex flex-col gap-gutter-xs">
            <span class="font-headline text-headline-md text-light-on-primary">sela.</span>
            <p class="font-body text-body-md text-light-on-primary-container">{{ $contact['footer_tagline'] ?? 'Coffee Space & Ruang Jeda • Kebayoran Baru, Jakarta Selatan' }}</p>
          </div>
          <div class="flex flex-wrap items-center gap-gutter-lg font-label text-label-lg">
            <a href="{{ route('home') }}#tentang" class="text-light-on-primary hover:text-light-secondary-container transition-colors">Tentang</a>
            <a href="{{ route('home') }}#menu" class="text-light-on-primary hover:text-light-secondary-container transition-colors">Menu</a>
            <a href="{{ route('home') }}#promo" class="text-light-on-primary hover:text-light-secondary-container transition-colors">Promo</a>
            <a href="{{ route('home') }}#reservasi" class="text-light-on-primary hover:text-light-secondary-container transition-colors">Reservasi</a>
            @if (! empty($contact['instagram_url']))
              <a href="{{ $contact['instagram_url'] }}" target="_blank" rel="noopener noreferrer" class="text-light-on-primary hover:text-light-secondary-container transition-colors">Instagram</a>
            @endif
            @if (! empty($contact['tiktok_url']))
              <a href="{{ $contact['tiktok_url'] }}" target="_blank" rel="noopener noreferrer" class="text-light-on-primary hover:text-light-secondary-container transition-colors">TikTok</a>
            @endif
          </div>
        </div>
        <div class="pt-gutter-md border-t border-light-primary flex flex-wrap items-center justify-between gap-gutter-md font-label text-label-sm">
          <span>© {{ date('Y') }} Sela Coffee Space. Seluruh konten dikelola melalui Custom CMS.</span>
          <span class="flex items-center gap-gutter-md">
            <a href="{{ route('login') }}" class="text-light-on-primary-container hover:text-light-secondary-container transition-colors underline underline-offset-4">Admin CMS</a>
            <span class="font-mono text-mono-sm">TZ: {{ config('sela.timezone') }}</span>
          </span>
        </div>
      </div>
    </footer>
  </div>
</body>
</html>
