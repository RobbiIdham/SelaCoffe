@extends('layouts.admin')

@section('title', 'Inbox Reservasi')
@section('eyebrow', 'Operasional Harian')
@section('heading', 'Inbox Reservasi')

@section('content')
    @php
        $statuses = \App\Enums\ReservationStatus::cases();
        $hasFilters = $filters['status'] !== '' || $filters['date'] !== '' || $filters['search'] !== '';
    @endphp

    <div class="grid grid-cols-2 lg:grid-cols-5 gap-gutter-sm">
        <a href="{{ route('admin.reservations.index') }}" class="sela-card p-gutter-md flex flex-col gap-1 hover:border-light-primary transition-colors {{ $filters['status'] === '' ? 'border-light-primary ring-1 ring-light-primary' : '' }}">
            <span class="font-label text-label-sm text-light-on-surface-variant">Semua Reservasi</span>
            <span class="font-mono text-headline-md text-light-primary tabular-nums">{{ $totalCount }}</span>
        </a>
        @foreach ($statuses as $status)
            <a href="{{ route('admin.reservations.index', ['status' => $status->value]) }}" class="sela-card p-gutter-md flex flex-col gap-1 hover:border-light-primary transition-colors {{ $filters['status'] === $status->value ? 'border-light-primary ring-1 ring-light-primary' : '' }}">
                <span class="font-label text-label-sm text-light-on-surface-variant">{{ $status->label() }}</span>
                <span class="font-mono text-headline-md text-light-primary tabular-nums">{{ (int) ($statusCounts[$status->value] ?? 0) }}</span>
            </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.reservations.index') }}" class="sela-card p-gutter-md flex flex-col md:flex-row md:items-end gap-gutter-md">
        <label class="flex-1 flex flex-col gap-gutter-xs min-w-0">
            <span class="font-label text-label-sm text-light-on-surface-variant">Cari nama, kode referensi, atau nomor WA</span>
            <input type="search" name="search" value="{{ $filters['search'] }}" placeholder="Misal: SL-20261229 atau Nadia" class="sela-input-sm">
        </label>
        <label class="flex flex-col gap-gutter-xs md:w-52">
            <span class="font-label text-label-sm text-light-on-surface-variant">Filter status</span>
            <select name="status" class="sela-input-sm">
                <option value="">Semua status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected($filters['status'] === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
        </label>
        <label class="flex flex-col gap-gutter-xs md:w-48">
            <span class="font-label text-label-sm text-light-on-surface-variant">Tanggal kunjungan</span>
            <input type="date" name="date" value="{{ $filters['date'] }}" class="sela-input-sm">
        </label>
        <div class="flex items-center gap-gutter-sm">
            <button type="submit" class="sela-btn-primary py-gutter-xs">Terapkan</button>
            @if ($hasFilters)
                <a href="{{ route('admin.reservations.index') }}" class="sela-btn-ghost border border-light-outline-variant">Reset</a>
            @endif
        </div>
    </form>

    <div class="sela-card overflow-hidden">
        @if ($reservations->isEmpty())
            <div class="p-gutter-xl text-center flex flex-col items-center gap-gutter-sm text-light-on-surface-variant">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">event_seat</span>
                <p class="font-body text-body-md">Belum ada reservasi yang sesuai dengan filter.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left align-middle">
                    <thead class="bg-light-surface-container-low font-mono text-mono-sm text-light-on-surface-variant uppercase">
                        <tr>
                            <th class="px-gutter-lg py-gutter-sm">Kode &amp; Tamu</th>
                            <th class="px-gutter-lg py-gutter-sm">WhatsApp</th>
                            <th class="px-gutter-lg py-gutter-sm">Jadwal Kedatangan</th>
                            <th class="px-gutter-lg py-gutter-sm">Tamu &amp; Area</th>
                            <th class="px-gutter-lg py-gutter-sm">Status</th>
                            <th class="px-gutter-lg py-gutter-sm text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($reservations as $reservation)
                            @php $when = $reservation->reserved_at->copy()->timezone(config('sela.timezone')); @endphp
                            <tr class="hover:bg-light-surface-container-low {{ $reservation->handler ? '' : '' }}">
                                <td class="px-gutter-lg py-gutter-sm">
                                    <p class="font-mono text-mono-md text-light-primary tabular-nums">{{ $reservation->reference_code }}</p>
                                    <p class="font-title text-title-md text-light-on-surface">{{ $reservation->guest_name }}</p>
                                    @if ($reservation->notes)
                                        <p class="font-label text-label-sm text-light-on-surface-variant line-clamp-1">Catatan tamu: {{ $reservation->notes }}</p>
                                    @endif
                                </td>
                                <td class="px-gutter-lg py-gutter-sm font-mono text-mono-sm text-light-on-surface whitespace-nowrap">{{ $reservation->whatsapp_number }}</td>
                                <td class="px-gutter-lg py-gutter-sm font-body text-body-md text-light-on-surface whitespace-nowrap">
                                    {{ $when->translatedFormat('l, d M Y') }}<br>
                                    <span class="font-mono text-mono-sm text-light-on-surface-variant">{{ $when->format('H.i') }} WIB</span>
                                </td>
                                <td class="px-gutter-lg py-gutter-sm font-body text-body-md text-light-on-surface whitespace-nowrap">
                                    {{ $reservation->party_size }} orang<br>
                                    <span class="text-light-on-surface-variant">{{ $reservation->area_preference->value }}</span>
                                </td>
                                <td class="px-gutter-lg py-gutter-sm">
                                    <span class="sela-chip {{ $reservation->status->badgeClass() }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $reservation->status->dotClass() }}" aria-hidden="true"></span>
                                        {{ $reservation->status->label() }}
                                    </span>
                                    @if ($reservation->handler)
                                        <p class="font-label text-label-sm text-light-on-surface-variant mt-1">oleh {{ $reservation->handler->name }}</p>
                                    @endif
                                </td>
                                <td class="px-gutter-lg py-gutter-sm text-right">
                                    <a href="{{ route('admin.reservations.show', $reservation) }}" class="sela-btn-primary py-gutter-xs">Detail &amp; Proses</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div>{{ $reservations->links() }}</div>
@endsection
