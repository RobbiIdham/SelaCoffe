<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk CMS — Sela Coffee Space</title>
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
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        <aside class="hidden lg:flex lg:col-span-5 bg-light-primary-container text-light-on-primary-container flex-col justify-between p-12 border-r border-light-primary">
            <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm w-fit">
                <span class="w-10 h-10 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">coffee</span>
                </span>
                <span class="font-headline text-headline-md text-light-on-primary">sela.</span>
            </a>

            <div class="flex flex-col gap-gutter-md max-w-md">
                <span class="font-mono text-mono-sm text-light-secondary-container">CUSTOM CMS OPERASIONAL</span>
                <h1 class="font-headline text-display-md-mobile text-light-on-primary text-balance">
                    Kelola menu, promo, dan reservasi dari satu tempat.
                </h1>
                <p class="font-body text-body-lg text-light-on-primary-container">
                    Perbarui stok menu, jadwal promo, dan inbox reservasi Sela Coffee Space tanpa menyentuh kode.
                </p>
            </div>

            <p class="font-label text-label-sm text-light-on-primary-container">
                © {{ date('Y') }} Sela Coffee Space • Area Terbatas untuk Staf &amp; Owner
            </p>
        </aside>

        <main class="lg:col-span-7 flex items-center justify-center px-gutter-lg py-gutter-xl">
            <div class="w-full max-w-md flex flex-col gap-gutter-lg">
                <a href="{{ route('home') }}" class="lg:hidden flex items-center gap-gutter-sm w-fit">
                    <span class="w-9 h-9 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">coffee</span>
                    </span>
                    <span class="font-headline text-headline-md text-light-primary">sela.</span>
                </a>

                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-mono text-mono-sm text-light-secondary">PORTAL CMS</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Masuk ke Dashboard</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Gunakan akun staf atau owner yang diberikan oleh pemilik kafe.
                    </p>
                </div>

                @if (session('success'))
                    <div class="flex items-start gap-gutter-sm p-gutter-md rounded-lg bg-success-container text-on-success-container" role="status">
                        <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span>
                        <p class="font-body text-body-md">{{ session('success') }}</p>
                    </div>
                @endif

                @if (! empty($throttled))
                    <div class="flex items-start gap-gutter-sm p-gutter-md rounded-lg bg-warning-container text-on-warning-container" role="alert">
                        <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">hourglass_top</span>
                        <p class="font-body text-body-md">{{ $throttled }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="flex items-start gap-gutter-sm p-gutter-md rounded-lg bg-light-error-container text-light-on-error-container" role="alert">
                        <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">error</span>
                        <p class="font-body text-body-md">{{ $errors->first() }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-md">
                    @csrf

                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-lg text-light-on-surface">Email</span>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="nama@sela.coffee"
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-sm text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                        >
                    </label>

                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-lg text-light-on-surface">Kata Sandi</span>
                        <input
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-sm text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                        >
                    </label>

                    <label class="inline-flex items-center gap-gutter-sm cursor-pointer w-fit">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                        <span class="font-body text-body-md text-light-on-surface-variant">Ingat saya di perangkat ini</span>
                    </label>

                    <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-gutter-md rounded-full bg-light-primary text-light-on-primary font-label transition-colors duration-state-change ease-state-change hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                        <span class="text-label-lg">Masuk ke CMS</span>
                    </button>
                </form>

                <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline w-fit">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    Kembali ke halaman publik
                </a>
            </div>
        </main>
    </div>
</body>
</html>
