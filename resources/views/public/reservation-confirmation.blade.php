@extends('layouts.public')

@section('title', 'Konfirmasi Reservasi '.$reservation->reference_code.' — Sela Coffee Space')

@section('content')
    @php
        $when = $reservation->reserved_at->copy()->timezone(config('sela.timezone'));
        $contact = $settings['contact'] ?? [];
    @endphp

    <section class="max-w-3xl mx-auto px-gutter-lg lg:px-page-margin py-section">
        <div class="flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm">
                <span class="font-mono text-mono-sm text-light-secondary">KONFIRMASI RESERVASI</span>
                <div class="flex items-start gap-gutter-md">
                    <span class="w-12 h-12 rounded-full bg-success-container text-success flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">check_circle</span>
                    </span>
                    <div class="flex flex-col gap-gutter-xs">
                        <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">
                            Pengajuan Reservasi Tercatat
                        </h1>
                        <p class="font-body text-body-lg text-light-on-surface-variant">
                            @if (session('reservation_created'))
                                Terima kasih, {{ $reservation->guest_name }}. Simpan kode referensi berikut untuk ditunjukkan saat tiba.
                            @else
                                Ringkasan pengajuan reservasi Anda di Sela Coffee Space.
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
                <div class="p-gutter-md rounded-lg bg-light-surface-container border border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm text-light-on-surface-variant uppercase tracking-wide">Kode Referensi Reservasi</span>
                        <span class="font-mono text-headline-md text-light-primary tabular-nums">{{ $reservation->reference_code }}</span>
                    </div>
                    <span class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full font-label text-label-sm {{ $reservation->status->badgeClass() }}">
                        <span class="w-2 h-2 rounded-full {{ $reservation->status->dotClass() }}" aria-hidden="true"></span>
                        {{ $reservation->status->label() }}
                    </span>
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <dt class="font-label text-label-sm text-light-on-surface-variant">Nama Tamu</dt>
                        <dd class="font-body text-body-lg text-light-on-surface">{{ $reservation->guest_name }}</dd>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <dt class="font-label text-label-sm text-light-on-surface-variant">Jumlah Tamu</dt>
                        <dd class="font-body text-body-lg text-light-on-surface">{{ $reservation->party_size }} orang</dd>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <dt class="font-label text-label-sm text-light-on-surface-variant">Tanggal &amp; Jam Kedatangan</dt>
                        <dd class="font-body text-body-lg text-light-on-surface">
                            {{ $when->translatedFormat('l, d F Y') }} • {{ $when->format('H.i') }} WIB
                        </dd>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <dt class="font-label text-label-sm text-light-on-surface-variant">Preferensi Area</dt>
                        <dd class="font-body text-body-lg text-light-on-surface">{{ $reservation->area_preference->value }}</dd>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <dt class="font-label text-label-sm text-light-on-surface-variant">Nomor WhatsApp</dt>
                        <dd class="font-body text-body-lg text-light-on-surface">{{ $reservation->whatsapp_number }}</dd>
                    </div>
                    @if (! empty($reservation->notes))
                        <div class="flex flex-col gap-gutter-xs sm:col-span-2">
                            <dt class="font-label text-label-sm text-light-on-surface-variant">Catatan Tambahan</dt>
                            <dd class="font-body text-body-lg text-light-on-surface">{{ $reservation->notes }}</dd>
                        </div>
                    @endif
                </dl>

                <div class="pt-gutter-md border-t border-light-outline-variant flex flex-col gap-gutter-md">
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Tim barista kami akan mengonfirmasi ketersediaan meja melalui WhatsApp. Ingin konfirmasi lebih cepat? Kirim ringkasan reservasi Anda langsung ke WhatsApp kami.
                    </p>
                    <div class="flex flex-wrap items-center gap-gutter-md">
                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-full bg-light-secondary-container text-light-on-secondary-container font-label transition-opacity duration-state-change hover:opacity-90">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat</span>
                            <span class="text-label-lg">Konfirmasi Cepat via WhatsApp</span>
                        </a>
                        <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-label hover:bg-light-surface-container">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                            <span class="text-label-lg">Kembali ke Beranda</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="p-gutter-md rounded-lg bg-light-surface-container border border-light-outline-variant flex items-start gap-gutter-sm">
                <span class="material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">info</span>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Reservasi ini berstatus <strong>Menunggu Konfirmasi</strong>. Meja baru dianggap terpesan setelah staf kami mengonfirmasi melalui WhatsApp.
                    @if (! empty($contact['address']))
                        Alamat: {{ $contact['address'] }}.
                    @endif
                </p>
            </div>
        </div>
    </section>
@endsection
