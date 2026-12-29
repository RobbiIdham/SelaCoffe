@php
    $isEdit = $promotion->exists;
    $timezone = config('sela.timezone', 'Asia/Jakarta');
    $startsValue = old('starts_at', $promotion->starts_at?->copy()->timezone($timezone)->format('Y-m-d\TH:i'));
    $endsValue = old('ends_at', $promotion->ends_at?->copy()->timezone($timezone)->format('Y-m-d\TH:i'));
    $currentStatus = old('status', $promotion->status?->value ?? \App\Enums\PromotionStatus::Draft->value);
    $currentMedia = $promotion->media_id ? \App\Models\MediaAsset::query()->find($promotion->media_id) : null;
    $mediaUrl = $currentMedia ? $currentMedia->url() : null;
    $mediaAlt = $currentMedia?->alt_text ?: $promotion->title ?: 'Foto promo';
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.promotions.update', $promotion) : route('admin.promotions.store') }}" class="flex flex-col gap-gutter-lg">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
        <div class="lg:col-span-8 sela-card p-gutter-lg flex flex-col gap-gutter-md">
            <h2 class="font-headline text-title-lg text-light-primary">Konten Promo</h2>

            <label class="flex flex-col gap-gutter-xs">
                <span class="sela-label">Judul Promo <span class="text-light-error">*</span></span>
                <input type="text" name="title" value="{{ old('title', $promotion->title) }}" required maxlength="140" placeholder="Misal: Paket Kerja Pagi: V60 + Croissant" class="sela-input">
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="sela-label">Slug (opsional)</span>
                <input type="text" name="slug" value="{{ old('slug', $promotion->slug) }}" maxlength="140" placeholder="otomatis-dari-judul" class="sela-input font-mono text-mono-md">
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="sela-label">Isi / Deskripsi Promo <span class="text-light-error">*</span></span>
                <textarea name="content" rows="4" required maxlength="4000" placeholder="Jelaskan penawaran, syarat, dan detail promo..." class="sela-textarea">{{ old('content', $promotion->content) }}</textarea>
            </label>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Teks Badge</span>
                    <input type="text" name="badge_text" value="{{ old('badge_text', $promotion->badge_text) }}" maxlength="80" placeholder="Misal: BERLAKU S/D 31 DES 2026" class="sela-input">
                    <span class="font-label text-label-sm text-light-on-surface-variant">Kosongkan untuk otomatis: "BERLAKU S/D {tanggal selesai}".</span>
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Catatan Jadwal</span>
                    <input type="text" name="schedule_note" value="{{ old('schedule_note', $promotion->schedule_note) }}" maxlength="120" placeholder="Misal: Setiap Hari • 07.00–11.00 WIB" class="sela-input">
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Label Harga / Benefit</span>
                    <input type="text" name="price_label" value="{{ old('price_label', $promotion->price_label) }}" maxlength="80" placeholder="Misal: Rp 45.000" class="sela-input">
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Label Tombol CTA</span>
                    <input type="text" name="cta_label" value="{{ old('cta_label', $promotion->cta_label) }}" maxlength="60" placeholder="Reservasi Sekarang" class="sela-input">
                </label>
            </div>
        </div>

        <div class="lg:col-span-4 flex flex-col gap-gutter-lg">
            <div class="sela-card p-gutter-lg flex flex-col gap-gutter-md">
                <h2 class="font-headline text-title-lg text-light-primary">Publikasi &amp; Jadwal</h2>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Status <span class="text-light-error">*</span></span>
                    <select name="status" required class="sela-input">
                        @foreach (\App\Enums\PromotionStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected($currentStatus === $status->value)>{{ $status->label() }} ({{ $status->value }})</option>
                        @endforeach
                    </select>
                    <span class="font-label text-label-sm text-light-on-surface-variant">Alur: Draft → Published → Archived. Hanya Published dalam rentang waktu yang tayang.</span>
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Mulai Tayang (WIB) <span class="text-light-error">*</span></span>
                    <input type="datetime-local" name="starts_at" value="{{ $startsValue }}" required class="sela-input">
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Selesai Tayang (WIB) <span class="text-light-error">*</span></span>
                    <input type="datetime-local" name="ends_at" value="{{ $endsValue }}" required class="sela-input">
                    <span class="font-label text-label-sm text-light-on-surface-variant">Wajib lebih besar daripada waktu mulai.</span>
                </label>

                <label class="inline-flex items-center gap-gutter-sm cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $promotion->is_featured)) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                    <span class="font-body text-body-md text-light-on-surface">Jadikan kartu promo utama (tema gelap)</span>
                </label>
            </div>

            <div class="sela-card p-gutter-lg flex flex-col gap-gutter-md">
                <h2 class="font-headline text-title-lg text-light-primary">Foto Promo (Opsional)</h2>
                <input type="hidden" id="promo-media-id" name="media_id" value="{{ old('media_id', $promotion->media_id) }}" data-media-input>
                <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container h-36 flex items-center justify-center">
                    <img id="promo-media-preview" src="{{ $mediaUrl ?? asset('images/placeholder.svg') }}" alt="{{ $mediaAlt }}" class="w-full h-full object-cover {{ $mediaUrl ? '' : 'opacity-40 p-6' }}">
                </div>
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <button type="button" class="sela-btn-secondary py-gutter-xs" data-media-open data-media-target="promo-media-id" data-media-preview="promo-media-preview">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">perm_media</span>
                        Pilih dari Media Library
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
        <div class="flex flex-wrap items-center gap-gutter-sm">
            @if ($isEdit)
                <a href="{{ \Illuminate\Support\Facades\URL::temporarySignedRoute('promos.preview', now()->addMinutes(30), ['promotion' => $promotion->id]) }}" target="_blank" rel="noopener noreferrer" class="sela-btn-secondary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                    Buka Signed Preview
                </a>
            @endif
        </div>
        <div class="flex flex-wrap items-center gap-gutter-sm">
            <a href="{{ route('admin.promotions.index') }}" class="sela-btn-secondary">Batal</a>
            <button type="submit" class="sela-btn-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                {{ $isEdit ? 'Simpan Perubahan' : 'Buat Promo' }}
            </button>
        </div>
    </div>
</form>
