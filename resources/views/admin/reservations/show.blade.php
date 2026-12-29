@extends('layouts.admin')

@section('title', 'Reservasi '.$reservation->reference_code)
@section('eyebrow', 'Inbox Reservasi')
@section('heading', 'Reservasi '.$reservation->reference_code)
@section('actions')
    <a href="{{ route('admin.reservations.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-label text-label-sm hover:bg-light-surface-container transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        Kembali
    </a>
@endsection

@section('content')
    @php
        $when = $reservation->reserved_at->copy()->timezone(config('sela.timezone'));
        $createdAt = $reservation->created_at?->copy()->timezone(config('sela.timezone'));
        $isFinal = $reservation->status->isFinal();
    @endphp

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-lg items-start">
        <div class="xl:col-span-7 flex flex-col gap-gutter-lg">
            <section class="sela-card p-gutter-lg flex flex-col gap-gutter-lg">
                <div class="flex flex-wrap items-start justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm text-light-on-surface-variant uppercase tracking-wide">Kode Referensi</span>
                        <span class="font-mono text-headline-md text-light-primary tabular-nums">{{ $reservation->reference_code }}</span>
                        <span class="font-body text-body-md text-light-on-surface-variant">Dibuat {{ $createdAt?->translatedFormat('d M Y, H.i') }} WIB</span>
                    </div>
                    <span class="sela-chip text-label-lg px-gutter-md py-gutter-sm {{ $reservation->status->badgeClass() }}">
                        <span class="w-2 h-2 rounded-full {{ $reservation->status->dotClass() }}" aria-hidden="true"></span>
                        {{ $reservation->status->label() }}
                    </span>
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-gutter-md border-t border-light-outline-variant">
                    <div class="flex flex-col gap-gutter-xs">
                        <dt class="font-label text-label-sm text-light-on-surface-variant">Nama Tamu</dt>
                        <dd class="font-title text-title-lg text-light-on-surface">{{ $reservation->guest_name }}</dd>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <dt class="font-label text-label-sm text-light-on-surface-variant">Nomor WhatsApp</dt>
                        <dd class="font-mono text-mono-md text-light-on-surface">{{ $reservation->whatsapp_number }}</dd>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <dt class="font-label text-label-sm text-light-on-surface-variant">Jumlah Tamu</dt>
                        <dd class="font-body text-body-lg text-light-on-surface">{{ $reservation->party_size }} orang</dd>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <dt class="font-label text-label-sm text-light-on-surface-variant">Preferensi Area</dt>
                        <dd class="font-body text-body-lg text-light-on-surface">{{ $reservation->area_preference->value }}</dd>
                        <dd class="font-label text-label-sm text-light-on-surface-variant">{{ $reservation->area_preference->description() }}</dd>
                    </div>
                    <div class="flex flex-col gap-gutter-xs sm:col-span-2">
                        <dt class="font-label text-label-sm text-light-on-surface-variant">Jadwal Kedatangan (WIB)</dt>
                        <dd class="font-title text-title-lg text-light-on-surface">{{ $when->translatedFormat('l, d F Y') }} • {{ $when->format('H.i') }} WIB</dd>
                    </div>
                    <div class="flex flex-col gap-gutter-xs sm:col-span-2">
                        <dt class="font-label text-label-sm text-light-on-surface-variant">Catatan Tamu</dt>
                        <dd class="font-body text-body-md text-light-on-surface whitespace-pre-line">{{ $reservation->notes ?: '—' }}</dd>
                    </div>
                    @if ($reservation->handler)
                        <div class="flex flex-col gap-gutter-xs sm:col-span-2">
                            <dt class="font-label text-label-sm text-light-on-surface-variant">Terakhir Ditangani Oleh</dt>
                            <dd class="font-body text-body-md text-light-on-surface">{{ $reservation->handler->name }} ({{ $reservation->handler->role->shortLabel() }})</dd>
                        </div>
                    @endif
                </dl>

                <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
                    <a href="{{ $waChatLink }}" target="_blank" rel="noopener noreferrer" class="sela-btn-amber">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat</span>
                        Chat Tamu via WhatsApp
                    </a>
                </div>
            </section>

            <section class="sela-card p-gutter-lg flex flex-col gap-gutter-md">
                <div>
                    <h2 class="font-headline text-title-lg text-light-primary">Alur Status Reservasi</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Pending → Confirmed / Cancelled. Confirmed → Completed / Cancelled. Completed dan Cancelled bersifat final dan tidak dapat dikembalikan ke Pending.
                    </p>
                </div>

                @if ($isFinal)
                    <div class="flex items-start gap-gutter-sm p-gutter-md rounded-lg bg-light-surface-container border border-light-outline-variant">
                        <span class="material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">lock</span>
                        <p class="font-body text-body-md text-light-on-surface">
                            Reservasi ini sudah berstatus final (<strong>{{ $reservation->status->label() }}</strong>) dan tidak dapat diubah lagi.
                        </p>
                    </div>
                @elseif ($nextStatuses === [])
                    <p class="font-body text-body-md text-light-on-surface-variant">Tidak ada transisi status yang tersedia.</p>
                @else
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        @foreach ($nextStatuses as $next)
                            <form method="POST" action="{{ route('admin.reservations.status', $reservation) }}" data-confirm="Ubah status reservasi {{ $reservation->reference_code }} menjadi &quot;{{ $next->label() }}&quot;?">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ $next->value }}">
                                <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-gutter-sm rounded-full font-label text-label-lg transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 {{ $next === \App\Enums\ReservationStatus::Cancelled ? 'border border-light-error text-light-error hover:bg-light-error-container' : 'bg-light-primary text-light-on-primary hover:bg-light-primary-container' }}">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">
                                        @switch($next)
                                            @case(\App\Enums\ReservationStatus::Confirmed) check_circle @break
                                            @case(\App\Enums\ReservationStatus::Completed) task_alt @break
                                            @case(\App\Enums\ReservationStatus::Cancelled) cancel @break
                                            @default sync
                                        @endswitch
                                    </span>
                                    {{ $next->actionLabel() }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <div class="xl:col-span-5 flex flex-col gap-gutter-lg">
            <section class="sela-card p-gutter-lg flex flex-col gap-gutter-md">
                <div>
                    <h2 class="font-headline text-title-lg text-light-primary">Catatan Internal Staf</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Hanya terlihat oleh staf CMS. Misal: nomor meja yang disiapkan atau permintaan khusus.</p>
                </div>
                <form method="POST" action="{{ route('admin.reservations.note', $reservation) }}" class="flex flex-col gap-gutter-sm">
                    @csrf
                    @method('PATCH')
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="sr-only">Catatan internal</span>
                        <textarea name="internal_note" rows="5" maxlength="1000" placeholder="Tulis catatan internal di sini..." class="sela-textarea">{{ old('internal_note', $reservation->internal_note) }}</textarea>
                    </label>
                    <div class="flex items-center justify-end">
                        <button type="submit" class="sela-btn-primary py-gutter-xs">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                            Simpan Catatan Internal
                        </button>
                    </div>
                </form>
            </section>

            <section class="sela-card p-gutter-md flex items-start gap-gutter-sm">
                <span class="material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">info</span>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Setiap perubahan status reservasi tercatat otomatis di Audit Log beserta nilai sebelum dan sesudahnya.
                </p>
            </section>
        </div>
    </div>
@endsection
