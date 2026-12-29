@php
    $adminUser = auth()->user();
    $isOwner = $adminUser?->isOwner() ?? false;
    $roleLabel = $adminUser?->role?->shortLabel() ?? '';

    $navLink = function (bool $active): string {
        return 'flex items-center gap-gutter-sm rounded-md px-3 py-2 font-label text-label-lg transition-colors duration-state-change '
            .($active
                ? 'bg-light-primary text-light-on-primary font-semibold'
                : 'text-light-on-primary-container hover:bg-light-primary');
    };

    $menuActive = request()->routeIs('admin.menu.*');
    $ownerContentActive = request()->routeIs('admin.categories.*')
        || request()->routeIs('admin.promotions.*')
        || request()->routeIs('admin.galleries.*')
        || request()->routeIs('admin.testimonials.*');
    $ownerOpsActive = request()->routeIs('admin.media.*')
        || request()->routeIs('admin.settings.*')
        || request()->routeIs('admin.users.*')
        || request()->routeIs('admin.audit-logs.*');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — CMS Sela Coffee Space</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Alata&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased selection:bg-light-secondary-container selection:text-light-on-secondary-container">
    <div class="min-h-screen lg:flex" data-admin-shell>
        <div id="admin-sidebar-overlay" class="fixed inset-0 z-30 bg-black/50 hidden lg:hidden" data-sidebar-close></div>

        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen bg-light-primary-container text-light-on-primary-container flex flex-col shrink-0 transition-transform duration-surface-enter ease-surface-enter">
            <div class="px-gutter-lg py-gutter-md border-b border-light-primary flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm">
                    <span class="w-9 h-9 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">coffee</span>
                    </span>
                    <span class="flex flex-col leading-tight">
                        <span class="font-headline text-title-lg text-light-on-primary">sela.</span>
                        <span class="font-mono text-mono-sm text-light-on-primary-container">CUSTOM CMS</span>
                    </span>
                </a>
                <button type="button" class="lg:hidden p-1 rounded-full hover:bg-light-primary" data-sidebar-close aria-label="Tutup menu">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 flex flex-col gap-5" aria-label="Navigasi CMS">
                <div class="flex flex-col gap-1">
                    <span class="px-3 pb-1 font-mono text-mono-sm text-light-on-primary-container/70 uppercase">Utama</span>
                    <a href="{{ route('admin.dashboard') }}" class="{{ $navLink(request()->routeIs('admin.dashboard')) }}">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.menu.index') }}" class="{{ $navLink($menuActive) }}">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">restaurant_menu</span>
                        <span>Menu &amp; Stok</span>
                    </a>
                    @if ($isOwner)
                        <a href="{{ route('admin.categories.index') }}" class="{{ $navLink(request()->routeIs('admin.categories.*')) }}">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">category</span>
                            <span>Kategori Menu</span>
                        </a>
                    @endif
                    <a href="{{ route('admin.reservations.index') }}" class="{{ $navLink(request()->routeIs('admin.reservations.*')) }}">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">event_seat</span>
                        <span>Inbox Reservasi</span>
                    </a>
                </div>

                @if ($isOwner)
                    <div class="flex flex-col gap-1">
                        <span class="px-3 pb-1 font-mono text-mono-sm text-light-on-primary-container/70 uppercase">Konten</span>
                        <a href="{{ route('admin.promotions.index') }}" class="{{ $navLink(request()->routeIs('admin.promotions.*')) }}">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">campaign</span>
                            <span>Promo &amp; Event</span>
                        </a>
                        <a href="{{ route('admin.galleries.index') }}" class="{{ $navLink(request()->routeIs('admin.galleries.*')) }}">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">photo_library</span>
                            <span>Galeri</span>
                        </a>
                        <a href="{{ route('admin.testimonials.index') }}" class="{{ $navLink(request()->routeIs('admin.testimonials.*')) }}">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">reviews</span>
                            <span>Testimoni</span>
                        </a>
                        <a href="{{ route('admin.media.index') }}" class="{{ $navLink(request()->routeIs('admin.media.*')) }}">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">perm_media</span>
                            <span>Media Library</span>
                        </a>
                    </div>

                    <div class="flex flex-col gap-1">
                        <span class="px-3 pb-1 font-mono text-mono-sm text-light-on-primary-container/70 uppercase">Administrasi</span>
                        <a href="{{ route('admin.settings.edit') }}" class="{{ $navLink(request()->routeIs('admin.settings.*')) }}">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">settings</span>
                            <span>Site Settings</span>
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="{{ $navLink(request()->routeIs('admin.users.*')) }}">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">manage_accounts</span>
                            <span>Akun Staf</span>
                        </a>
                        <a href="{{ route('admin.audit-logs.index') }}" class="{{ $navLink(request()->routeIs('admin.audit-logs.*')) }}">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">history</span>
                            <span>Audit Log</span>
                        </a>
                    </div>
                @else
                    <div class="px-3 py-3 rounded-lg bg-light-primary/60 font-body text-body-md text-light-on-primary-container">
                        <p class="text-light-on-primary font-label text-label-lg mb-1">Akses Staf Operasional</p>
                        Anda dapat memperbarui stok menu dan memproses inbox reservasi. Perubahan konten, pengaturan, dan akun dikelola oleh Owner.
                    </div>
                @endif
            </nav>

            <div class="px-gutter-md py-gutter-md border-t border-light-primary flex flex-col gap-gutter-sm">
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-gutter-sm px-2 py-1.5 rounded-md font-label text-label-lg text-light-on-primary hover:bg-light-primary transition-colors">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                    <span>Lihat Halaman Publik</span>
                </a>
                <div class="flex items-center gap-gutter-sm px-2">
                    <span class="w-9 h-9 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center font-label text-label-sm shrink-0">{{ $adminUser?->initials() }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="font-label text-label-lg text-light-on-primary truncate">{{ $adminUser?->name }}</p>
                        <p class="font-mono text-mono-sm text-light-on-primary-container truncate">{{ $roleLabel }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="sticky top-0 z-20 bg-light-surface/95 backdrop-blur border-b border-light-outline-variant">
                <div class="px-4 sm:px-6 lg:px-8 py-gutter-sm flex items-center justify-between gap-gutter-md min-h-16">
                    <div class="flex items-center gap-gutter-sm min-w-0">
                        <button type="button" class="lg:hidden p-2 -ml-2 rounded-full hover:bg-light-surface-container" data-sidebar-toggle aria-label="Buka menu CMS">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
                        </button>
                        <div class="min-w-0">
                            <p class="font-mono text-mono-sm text-light-secondary uppercase truncate">@yield('eyebrow', 'Custom CMS')</p>
                            <h1 class="font-headline text-title-lg sm:text-headline-md text-light-primary truncate">@yield('heading', 'Dashboard')</h1>
                        </div>
                    </div>

                    <div class="flex items-center gap-gutter-sm sm:gap-gutter-md shrink-0">
                        @yield('actions')
                        <span class="hidden sm:inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-surface-container border border-light-outline-variant font-label text-label-sm text-light-on-surface">
                            {{ $adminUser?->name }} • {{ $roleLabel }}
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-label text-label-sm hover:bg-light-surface-container transition-colors">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                                <span class="hidden sm:inline">Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6 flex flex-col gap-gutter-lg">
                @if (session('success'))
                    <div class="flex items-start gap-gutter-sm p-gutter-md rounded-lg bg-success-container text-on-success-container" role="status">
                        <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span>
                        <p class="font-body text-body-md">{{ session('success') }}</p>
                    </div>
                @endif

                @if (session('error'))
                    <div class="flex items-start gap-gutter-sm p-gutter-md rounded-lg bg-light-error-container text-light-on-error-container" role="alert">
                        <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">error</span>
                        <p class="font-body text-body-md">{{ session('error') }}</p>
                    </div>
                @endif

                @if (session('warning'))
                    <div class="flex items-start gap-gutter-sm p-gutter-md rounded-lg bg-warning-container text-on-warning-container" role="alert">
                        <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">warning</span>
                        <p class="font-body text-body-md">{{ session('warning') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="flex items-start gap-gutter-sm p-gutter-md rounded-lg bg-light-error-container text-light-on-error-container" role="alert">
                        <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">error</span>
                        <div class="flex flex-col gap-1">
                            <p class="font-label text-label-lg">Periksa kembali isian berikut:</p>
                            <ul class="list-disc pl-5 font-body text-body-md space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Media Picker Dialog (dipakai bersama oleh Menu, Promo, Galeri, Site Settings) --}}
    <dialog id="media-picker-dialog" data-placeholder="{{ asset('images/placeholder.svg') }}" class="w-full max-w-4xl rounded-xl border border-light-outline-variant bg-light-surface text-light-on-surface p-0 backdrop:bg-black/50">
        <div class="flex flex-col max-h-[85vh]">
            <div class="flex items-center justify-between gap-gutter-md px-gutter-lg py-gutter-md border-b border-light-outline-variant">
                <div>
                    <h2 class="font-headline text-title-lg text-light-primary">Pilih Media</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Pilih dari Media Library atau unggah aset baru di halaman Media Library.</p>
                </div>
                <button type="button" class="p-2 rounded-full hover:bg-light-surface-container" data-media-close aria-label="Tutup pemilih media">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                </button>
            </div>
            <div class="px-gutter-lg py-gutter-sm border-b border-light-outline-variant">
                <label class="relative flex items-center">
                    <span class="sr-only">Cari media</span>
                    <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">search</span>
                    <input type="search" data-media-search placeholder="Cari nama file atau alt text..." class="w-full rounded-full border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-gutter-md py-gutter-xs text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                </label>
            </div>
            <div class="p-gutter-lg overflow-y-auto">
                <div data-media-grid class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-gutter-md"></div>
                <p data-media-empty hidden class="text-center py-gutter-xl font-body text-body-md text-light-on-surface-variant">Belum ada media yang cocok. Unggah gambar di Media Library terlebih dahulu.</p>
            </div>
            <div class="flex items-center justify-between gap-gutter-md px-gutter-lg py-gutter-md border-t border-light-outline-variant">
                <p class="font-label text-label-sm text-light-on-surface-variant">JPG, PNG, atau WEBP maks. 2 MB.</p>
                <div class="flex items-center gap-gutter-sm">
                    <button type="button" class="sela-btn-ghost border border-light-outline-variant" data-media-clear>Kosongkan Pilihan</button>
                    <button type="button" class="sela-btn-secondary" data-media-close>Tutup</button>
                </div>
            </div>
        </div>
    </dialog>

    @php
        $mediaAssetsPayload = $adminMediaAssets->map(fn ($asset) => [
            'id' => $asset->id,
            'path' => $asset->path,
            'url' => $asset->url(),
            'alt' => $asset->alt_text ?: $asset->original_name ?: basename($asset->path),
            'name' => $asset->original_name ?: basename($asset->path),
        ])->values();
    @endphp
    <script>
        window.__mediaAssets = {!! json_encode($mediaAssetsPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!};
    </script>
    @stack('scripts')
</body>
</html>
