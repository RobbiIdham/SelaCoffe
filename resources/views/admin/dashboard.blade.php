@extends('layouts.admin')

@section('title', 'Dashboard')
@section('eyebrow', 'Ringkasan Operasional')
@section('heading', 'Dashboard')
@section('actions')
    <a href="{{ route('admin.menu.index') }}" class="hidden sm:inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-light-primary text-light-on-primary font-label text-label-sm hover:bg-light-primary-container transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">restaurant_menu</span>
        Kelola Stok Menu
    </a>
@endsection

@section('content')
    @php
        $statCards = [
            ['label' => 'Menu Aktif', 'value' => $stats['active_menus'], 'icon' => 'restaurant_menu', 'accent' => 'bg-light-surface-variant text-light-primary', 'hint' => 'Total item di katalog (tanpa arsip)'],
            ['label' => 'Menu Habis Hari Ini', 'value' => $stats['sold_out'], 'icon' => 'block', 'accent' => 'bg-light-error-container text-light-on-error-container', 'hint' => 'Tandai tersedia kembali lewat quick toggle'],
            ['label' => 'Reservasi Pending Hari Ini', 'value' => $stats['pending_today'], 'icon' => 'event_seat', 'accent' => 'bg-warning-container text-on-warning-container', 'hint' => 'Perlu konfirmasi staf hari ini'],
            ['label' => 'Promo Tayang', 'value' => $stats['active_promos'], 'icon' => 'campaign', 'accent' => 'bg-success-container text-on-success-container', 'hint' => 'Published dan dalam rentang tanggal'],
        ];
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-gutter-md">
        @foreach ($statCards as $card)
            <div class="sela-card p-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex items-start justify-between gap-gutter-sm">
                    <span class="font-label text-label-lg text-light-on-surface-variant">{{ $card['label'] }}</span>
                    <span class="w-9 h-9 rounded-full flex items-center justify-center shrink-0 {{ $card['accent'] }}">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $card['icon'] }}</span>
                    </span>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-mono text-headline-md text-light-primary tabular-nums">{{ $card['value'] }}</span>
                    <span class="font-body text-body-md text-light-on-surface-variant">{{ $card['hint'] }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-lg items-start">
        <section class="xl:col-span-7 sela-card overflow-hidden">
            <header class="px-gutter-lg py-gutter-md border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
                <div>
                    <h2 class="font-headline text-title-lg text-light-primary">Reservasi Mendatang</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Pending dan terkonfirmasi yang jadwalnya belum lewat.</p>
                </div>
                <a href="{{ route('admin.reservations.index') }}" class="font-label text-label-lg text-light-primary hover:underline">Lihat inbox →</a>
            </header>

            @if ($upcoming->isEmpty())
                <div class="p-gutter-xl text-center flex flex-col items-center gap-gutter-sm text-light-on-surface-variant">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">event_available</span>
                    <p class="font-body text-body-md">Belum ada reservasi mendatang yang menunggu diproses.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-light-surface-container-low font-mono text-mono-sm text-light-on-surface-variant uppercase">
                            <tr>
                                <th class="px-gutter-lg py-gutter-sm">Kode / Tamu</th>
                                <th class="px-gutter-lg py-gutter-sm">Jadwal</th>
                                <th class="px-gutter-lg py-gutter-sm">Tamu</th>
                                <th class="px-gutter-lg py-gutter-sm">Status</th>
                                <th class="px-gutter-lg py-gutter-sm"><span class="sr-only">Aksi</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            @foreach ($upcoming as $reservation)
                                @php $when = $reservation->reserved_at->copy()->timezone(config('sela.timezone')); @endphp
                                <tr class="hover:bg-light-surface-container-low">
                                    <td class="px-gutter-lg py-gutter-sm">
                                        <p class="font-mono text-mono-md text-light-primary">{{ $reservation->reference_code }}</p>
                                        <p class="font-body text-body-md text-light-on-surface">{{ $reservation->guest_name }}</p>
                                    </td>
                                    <td class="px-gutter-lg py-gutter-sm font-body text-body-md text-light-on-surface whitespace-nowrap">
                                        {{ $when->translatedFormat('d M Y') }}<br>
                                        <span class="font-mono text-mono-sm text-light-on-surface-variant">{{ $when->format('H.i') }} WIB</span>
                                    </td>
                                    <td class="px-gutter-lg py-gutter-sm font-body text-body-md text-light-on-surface whitespace-nowrap">{{ $reservation->party_size }} org • {{ $reservation->area_preference->value }}</td>
                                    <td class="px-gutter-lg py-gutter-sm">
                                        <span class="sela-chip {{ $reservation->status->badgeClass() }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $reservation->status->dotClass() }}" aria-hidden="true"></span>
                                            {{ $reservation->status->label() }}
                                        </span>
                                    </td>
                                    <td class="px-gutter-lg py-gutter-sm text-right">
                                        <a href="{{ route('admin.reservations.show', $reservation) }}" class="sela-btn-ghost border border-light-outline-variant">Proses</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <div class="xl:col-span-5 flex flex-col gap-gutter-lg">
            <section class="sela-card p-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <h2 class="font-headline text-title-lg text-light-primary">Menu Habis Hari Ini</h2>
                    <a href="{{ route('admin.menu.index', ['status' => 'sold_out']) }}" class="font-label text-label-lg text-light-primary hover:underline">Semua →</a>
                </div>
                @if ($soldOutItems->isEmpty())
                    <p class="font-body text-body-md text-light-on-surface-variant">Semua menu sedang tersedia. Mantap!</p>
                @else
                    <ul class="flex flex-col divide-y divide-light-outline-variant">
                        @foreach ($soldOutItems as $item)
                            <li class="py-gutter-sm first:pt-0 last:pb-0 flex items-center gap-gutter-sm">
                                <div class="w-12 h-12 rounded-DEFAULT overflow-hidden bg-light-surface-container shrink-0">
                                    <img src="{{ media_url($item->media?->path) }}" alt="{{ $item->media?->alt_text ?: $item->name }}" class="w-full h-full object-cover grayscale" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}';">
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="font-title text-title-md text-light-on-surface truncate">{{ $item->name }}</p>
                                    <p class="font-label text-label-sm text-light-on-surface-variant">{{ $item->category?->name }} • {{ format_rupiah($item->price) }}</p>
                                </div>
                                <span class="sela-chip bg-light-error-container text-light-on-error-container shrink-0">{{ $item->stock_status->label() }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="sela-card p-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <h2 class="font-headline text-title-lg text-light-primary">Promo Tayang</h2>
                    @if (auth()->user()->isOwner())
                        <a href="{{ route('admin.promotions.index') }}" class="font-label text-label-lg text-light-primary hover:underline">Kelola →</a>
                    @endif
                </div>
                @if ($livePromos->isEmpty())
                    <p class="font-body text-body-md text-light-on-surface-variant">Tidak ada promo yang sedang tayang saat ini.</p>
                @else
                    <ul class="flex flex-col gap-gutter-sm">
                        @foreach ($livePromos as $promo)
                            <li class="p-gutter-sm rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                                <div class="min-w-0">
                                    <p class="font-title text-title-md text-light-on-surface truncate">{{ $promo->title }}</p>
                                    <p class="font-mono text-mono-sm text-light-on-surface-variant">Berakhir {{ $promo->ends_at->copy()->timezone(config('sela.timezone'))->translatedFormat('d M Y, H.i') }} WIB</p>
                                </div>
                                <span class="sela-chip bg-success-container text-on-success-container shrink-0">Tayang</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>

    @if (auth()->user()->isOwner())
        <section class="sela-card overflow-hidden">
            <header class="px-gutter-lg py-gutter-md border-b border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                <div>
                    <h2 class="font-headline text-title-lg text-light-primary">Aktivitas Terbaru</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Jejak audit perubahan data CMS terakhir.</p>
                </div>
                <a href="{{ route('admin.audit-logs.index') }}" class="font-label text-label-lg text-light-primary hover:underline">Semua log →</a>
            </header>
            @if ($recentLogs->isEmpty())
                <p class="p-gutter-lg font-body text-body-md text-light-on-surface-variant">Belum ada aktivitas tercatat.</p>
            @else
                <ul class="divide-y divide-light-outline-variant">
                    @foreach ($recentLogs as $log)
                        <li class="px-gutter-lg py-gutter-sm flex flex-wrap items-center justify-between gap-gutter-sm">
                            <div class="flex items-center gap-gutter-sm min-w-0">
                                <span class="sela-chip shrink-0 {{ $log->actionBadgeClass() }}">{{ $log->actionLabel() }}</span>
                                <span class="font-body text-body-md text-light-on-surface truncate">{{ $log->targetLabel() }}</span>
                            </div>
                            <div class="flex items-center gap-gutter-sm font-label text-label-sm text-light-on-surface-variant">
                                <span>{{ $log->actor?->name ?? 'Sistem' }}</span>
                                <span>•</span>
                                <time datetime="{{ $log->created_at?->toIso8601String() }}">{{ $log->created_at?->copy()->timezone(config('sela.timezone'))->translatedFormat('d M Y, H.i') }} WIB</time>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endif
@endsection
