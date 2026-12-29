@extends('layouts.admin')

@section('title', 'Promo & Event')
@section('eyebrow', 'Konten')
@section('heading', 'Promo & Event')
@section('actions')
    <a href="{{ route('admin.promotions.create') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-light-primary text-light-on-primary font-label text-label-sm hover:bg-light-primary-container transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
        Buat Promo
    </a>
@endsection

@section('content')
    @php
        $stateOptions = ['Tayang', 'Terjadwal', 'Kedaluwarsa', 'Draft', 'Arsip'];
    @endphp

    <div class="p-gutter-md rounded-lg bg-light-surface-container border border-light-outline-variant flex items-start gap-gutter-sm">
        <span class="material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">schedule</span>
        <p class="font-body text-body-md text-light-on-surface-variant">
            Hanya promo berstatus <strong>Published</strong> dengan <code class="font-mono text-mono-sm">starts_at &le; sekarang &le; ends_at</code> yang tampil di landing page. Promo berstatus <strong>Published</strong> yang melewati <code class="font-mono text-mono-sm">ends_at</code> otomatis tersembunyi tanpa perlu diubah manual.
        </p>
    </div>

    <form method="GET" action="{{ route('admin.promotions.index') }}" class="sela-card p-gutter-md flex flex-col md:flex-row md:items-end gap-gutter-md">
        <label class="flex-1 flex flex-col gap-gutter-xs min-w-0">
            <span class="font-label text-label-sm text-light-on-surface-variant">Cari judul promo</span>
            <input type="search" name="search" value="{{ $filters['search'] }}" placeholder="Misal: cupping, paket kerja..." class="sela-input-sm">
        </label>
        <label class="flex flex-col gap-gutter-xs md:w-48">
            <span class="font-label text-label-sm text-light-on-surface-variant">Status</span>
            <select name="status" class="sela-input-sm">
                <option value="">Semua status</option>
                @foreach (\App\Enums\PromotionStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected($filters['status'] === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
        </label>
        <label class="flex flex-col gap-gutter-xs md:w-48">
            <span class="font-label text-label-sm text-light-on-surface-variant">Kondisi Tayang</span>
            <select name="state" class="sela-input-sm">
                <option value="">Semua kondisi</option>
                @foreach ($stateOptions as $state)
                    <option value="{{ $state }}" @selected($filters['state'] === $state)>{{ $state }}</option>
                @endforeach
            </select>
        </label>
        <div class="flex items-center gap-gutter-sm">
            <button type="submit" class="sela-btn-primary py-gutter-xs">Terapkan</button>
            @if ($filters['search'] !== '' || $filters['status'] !== '' || $filters['state'] !== '')
                <a href="{{ route('admin.promotions.index') }}" class="sela-btn-ghost border border-light-outline-variant">Reset</a>
            @endif
        </div>
    </form>

    <div class="sela-card overflow-hidden">
        @if ($promotions->isEmpty())
            <div class="p-gutter-xl text-center flex flex-col items-center gap-gutter-sm text-light-on-surface-variant">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">campaign</span>
                <p class="font-body text-body-md">Belum ada promo atau event yang sesuai filter.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left align-middle">
                    <thead class="bg-light-surface-container-low font-mono text-mono-sm text-light-on-surface-variant uppercase">
                        <tr>
                            <th class="px-gutter-lg py-gutter-sm">Promo</th>
                            <th class="px-gutter-lg py-gutter-sm">Status</th>
                            <th class="px-gutter-lg py-gutter-sm">Kondisi</th>
                            <th class="px-gutter-lg py-gutter-sm">Rentang Tayang (WIB)</th>
                            <th class="px-gutter-lg py-gutter-sm text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($promotions as $promotion)
                            @php
                                $startsAt = $promotion->starts_at->copy()->timezone(config('sela.timezone'));
                                $endsAt = $promotion->ends_at->copy()->timezone(config('sela.timezone'));
                                $previewUrl = \Illuminate\Support\Facades\URL::temporarySignedRoute('promos.preview', now()->addMinutes(30), ['promotion' => $promotion->id]);
                            @endphp
                            <tr class="hover:bg-light-surface-container-low">
                                <td class="px-gutter-lg py-gutter-sm">
                                    <div class="flex items-center gap-gutter-sm min-w-0">
                                        <div class="w-14 h-14 rounded-DEFAULT overflow-hidden bg-light-surface-container shrink-0 border border-light-outline-variant">
                                            @if ($promotion->media)
                                                <img src="{{ $promotion->media->url() }}" alt="{{ $promotion->media->alt_text ?: $promotion->title }}" class="w-full h-full object-cover" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}';">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-light-on-surface-variant">
                                                    <span class="material-symbols-outlined" aria-hidden="true">campaign</span>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-title text-title-md text-light-on-surface">{{ $promotion->title }}</p>
                                            <p class="font-mono text-mono-sm text-light-on-surface-variant truncate">{{ $promotion->slug }}</p>
                                            @if ($promotion->is_featured)
                                                <span class="sela-chip bg-light-secondary-container text-light-on-secondary-container mt-1">Kartu Utama (Gelap)</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-gutter-lg py-gutter-sm">
                                    <span class="sela-chip {{ $promotion->status->badgeClass() }}">{{ $promotion->status->label() }}</span>
                                </td>
                                <td class="px-gutter-lg py-gutter-sm">
                                    <span class="sela-chip {{ $promotion->stateBadgeClass() }}">{{ $promotion->stateLabel() }}</span>
                                </td>
                                <td class="px-gutter-lg py-gutter-sm font-mono text-mono-sm text-light-on-surface whitespace-nowrap tabular-nums">
                                    {{ $startsAt->translatedFormat('d M Y, H.i') }}<br>
                                    <span class="text-light-on-surface-variant">s/d {{ $endsAt->translatedFormat('d M Y, H.i') }}</span>
                                </td>
                                <td class="px-gutter-lg py-gutter-sm">
                                    <div class="flex flex-wrap items-center justify-end gap-gutter-xs">
                                        <a href="{{ $previewUrl }}" target="_blank" rel="noopener noreferrer" class="sela-btn-ghost border border-light-outline-variant">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">visibility</span>
                                            Pratinjau
                                        </a>
                                        <a href="{{ route('admin.promotions.edit', $promotion) }}" class="sela-btn-ghost border border-light-outline-variant">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.promotions.destroy', $promotion) }}" data-confirm="Hapus promo &quot;{{ $promotion->title }}&quot;? Tindakan ini tidak dapat dibatalkan.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="sela-btn-ghost border border-light-outline-variant text-light-error">
                                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <p class="font-label text-label-sm text-light-on-surface-variant">
        Tombol Pratinjau membuka Signed Preview URL yang berlaku 30 menit dan hanya bisa diakses dari tautan bertanda tangan.
    </p>
@endsection
