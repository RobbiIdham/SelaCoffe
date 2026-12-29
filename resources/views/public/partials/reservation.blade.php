@php
    $contact = $settings['contact'] ?? [];
    $areas = \App\Enums\ReservationArea::cases();
    $selectedArea = old('area_preference', $areas[0]->value ?? 'Work Corner');
    $eventMessage = filled($contact['whatsapp_event_message'] ?? null)
        ? $contact['whatsapp_event_message']
        : 'Halo Sela Coffee Space, saya ingin tanya ketersediaan acara khusus.';
    $waEventLink = wa_link($contact['whatsapp_number'] ?? null, $eventMessage);
@endphp

<!-- 6. Reservasi Meja / Inquiry + Fallback WhatsApp -->
<section id="reservasi" class="max-w-7xl mx-auto px-gutter-lg lg:px-page-margin py-section scroll-mt-24">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        <!-- Left Info & WA Fallback -->
        <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm">
                <span class="font-mono text-mono-sm text-light-secondary">RESERVASI MEJA</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance">
                    Amankan Meja Favorit Anda Sebelum Tiba
                </h2>
                <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                    Pilih area Indoor, Outdoor Patio, atau Work Corner untuk 1 hingga 20 tamu. Setelah mengirim formulir, Anda langsung mendapatkan kode referensi unik dan tautan konfirmasi WhatsApp.
                </p>
            </div>

            <div class="p-gutter-lg rounded-xl bg-light-surface-container border border-light-outline-variant flex flex-col gap-gutter-md">
                <div class="flex items-center gap-gutter-sm text-light-primary">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">groups</span>
                    <h3 class="font-title text-title-md text-light-on-surface">Butuh Acara Khusus (&gt; 20 Tamu)?</h3>
                </div>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Untuk reservasi grup besar, rapat komunitas, atau sewa area penuh, hubungi tim operasional kami langsung melalui WhatsApp.
                </p>
                <a href="{{ $waEventLink }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded-full bg-light-secondary-container text-light-on-secondary-container font-label transition-opacity duration-state-change hover:opacity-90 w-fit">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat</span>
                    <span class="text-label-lg">Chat WhatsApp Event</span>
                </a>
            </div>

            @if ($openStatus['state'] === 'temporarily_closed')
                <div class="flex items-start gap-gutter-md p-gutter-md rounded-lg bg-warning-container text-on-warning-container" role="alert">
                    <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">event_busy</span>
                    <p class="font-body text-body-md">
                        <strong>Tutup Sementara:</strong> {{ $openStatus['detail'] }}
                    </p>
                </div>
            @endif
        </div>

        <!-- Right Reservation Form -->
        <div class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-lg lg:p-gutter-xl">
            @if ($errors->any())
                <div id="reservation-errors" class="mb-5 flex items-start gap-gutter-sm p-gutter-md rounded-lg bg-light-error-container text-light-on-error-container" role="alert">
                    <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">error</span>
                    <div class="flex flex-col gap-gutter-xs">
                        <p class="font-label text-label-lg font-semibold">Reservasi belum dapat dikirim:</p>
                        <ul class="list-disc pl-5 font-body text-body-md space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form id="reservation-form" method="POST" action="{{ route('reservations.store') }}" class="flex flex-col gap-gutter-md" novalidate>
                @csrf
                <div class="hidden" aria-hidden="true">
                    <label for="res-website">Jangan isi kolom ini</label>
                    <input id="res-website" type="text" name="website" tabindex="-1" autocomplete="off" value="">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-lg text-light-on-surface">Nama Lengkap</span>
                        <input id="res-name" name="guest_name" type="text" required minlength="2" maxlength="100" value="{{ old('guest_name') }}" placeholder="Contoh: Nadia Kusuma" autocomplete="name" class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-sm text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </label>

                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-lg text-light-on-surface">Nomor WhatsApp</span>
                        <input id="res-wa" name="whatsapp_number" type="tel" inputmode="numeric" required value="{{ old('whatsapp_number') }}" placeholder="0812xxxxxxxx" autocomplete="tel" class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-sm text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-lg text-light-on-surface">Jumlah Tamu</span>
                        <input id="res-guests" name="party_size" type="number" min="1" max="{{ config('sela.limits.max_party_size', 20) }}" value="{{ old('party_size', 2) }}" required class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-sm text-body-md text-light-on-surface tabular-nums focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </label>

                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-lg text-light-on-surface">Tanggal Kunjungan</span>
                        <input id="res-date" name="reservation_date" type="date" min="{{ $todayDate }}" value="{{ old('reservation_date', $defaultDate) }}" required class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-sm text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </label>

                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-lg text-light-on-surface">Jam Kedatangan</span>
                        <input id="res-time" name="reservation_time" type="time" value="{{ old('reservation_time', $defaultTime) }}" required class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-sm text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </label>
                </div>

                <fieldset class="flex flex-col gap-gutter-xs">
                    <legend class="font-label text-label-lg text-light-on-surface mb-gutter-xs">Preferensi Area</legend>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-sm">
                        @foreach ($areas as $area)
                            <label class="flex items-center gap-gutter-sm p-gutter-sm rounded-DEFAULT border border-light-outline-variant cursor-pointer hover:bg-light-surface-container">
                                <input type="radio" name="area_preference" value="{{ $area->value }}" @checked($selectedArea === $area->value) class="text-light-primary focus:ring-light-primary">
                                <span class="font-body text-body-md text-light-on-surface">{{ $area->value }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Catatan Tambahan (Opsional)</span>
                    <textarea id="res-notes" name="notes" rows="2" maxlength="500" placeholder="Misal: butuh kursi dekat colokan listrik atau baby chair" class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-sm text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">{{ old('notes') }}</textarea>
                </label>

                <div class="pt-gutter-sm flex flex-wrap items-center justify-between gap-gutter-md">
                    <span class="font-label text-label-sm text-light-on-surface-variant">Maksimal 20 tamu per pengajuan online.</span>
                    <button type="submit" id="res-submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-gutter-md rounded-full bg-light-primary text-light-on-primary font-label transition-colors duration-state-change ease-state-change hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary disabled:cursor-not-allowed disabled:opacity-60">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">event_seat</span>
                        <span class="text-label-lg">Ajukan Reservasi Meja</span>
                    </button>
                </div>
                <p class="font-label text-label-sm text-light-on-surface-variant">
                    Dengan mengirim formulir, Anda akan diarahkan ke halaman konfirmasi berisi kode referensi dan tautan WhatsApp.
                </p>
            </form>
        </div>
    </div>
</section>
