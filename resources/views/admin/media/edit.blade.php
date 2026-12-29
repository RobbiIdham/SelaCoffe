@extends('layouts.admin')

@section('title', 'Edit Media')
@section('eyebrow', 'Media Library')
@section('heading', 'Edit Metadata Media')
@section('actions')
    <a href="{{ route('admin.media.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-label text-label-sm hover:bg-light-surface-container transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        Kembali
    </a>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
        <div class="lg:col-span-5 sela-card overflow-hidden">
            <div class="aspect-[4/3] bg-light-surface-container">
                <img src="{{ $asset->url() }}" alt="{{ $asset->alt_text ?: $asset->original_name ?: 'Media' }}" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}';">
            </div>
            <dl class="p-gutter-lg grid grid-cols-2 gap-gutter-md">
                <div>
                    <dt class="font-label text-label-sm text-light-on-surface-variant">Nama Asli</dt>
                    <dd class="font-body text-body-md text-light-on-surface break-words">{{ $asset->original_name ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="font-label text-label-sm text-light-on-surface-variant">Ukuran</dt>
                    <dd class="font-mono text-mono-sm text-light-on-surface">{{ $asset->humanSize() }}</dd>
                </div>
                <div>
                    <dt class="font-label text-label-sm text-light-on-surface-variant">MIME Type</dt>
                    <dd class="font-mono text-mono-sm text-light-on-surface">{{ $asset->mime_type ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="font-label text-label-sm text-light-on-surface-variant">Dipakai</dt>
                    <dd class="font-body text-body-md text-light-on-surface">{{ $usageCount }}× di konten</dd>
                </div>
                <div class="col-span-2">
                    <dt class="font-label text-label-sm text-light-on-surface-variant">Path Penyimpanan</dt>
                    <dd class="font-mono text-mono-sm text-light-on-surface break-all">{{ $asset->disk }}:{{ $asset->path }}</dd>
                </div>
                <div class="col-span-2">
                    <dt class="font-label text-label-sm text-light-on-surface-variant">Diunggah Oleh</dt>
                    <dd class="font-body text-body-md text-light-on-surface">
                        {{ $asset->uploader?->name ?? 'Sistem' }}
                        @if ($asset->created_at) • {{ $asset->created_at->copy()->timezone(config('sela.timezone'))->translatedFormat('d M Y, H.i') }} WIB @endif
                    </dd>
                </div>
            </dl>
        </div>

        <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
            <form method="POST" action="{{ route('admin.media.update', $asset) }}" class="sela-card p-gutter-lg flex flex-col gap-gutter-md">
                @csrf
                @method('PUT')
                <h2 class="font-headline text-title-lg text-light-primary">Alt Text</h2>
                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Deskripsi Gambar untuk Aksesibilitas &amp; SEO</span>
                    <textarea name="alt_text" rows="3" maxlength="160" placeholder="Misal: Es Kopi Sela dan croissant hangat di atas piring keramik" class="sela-textarea">{{ old('alt_text', $asset->alt_text) }}</textarea>
                    <span class="font-label text-label-sm text-light-on-surface-variant">Maksimal 160 karakter. Gunakan bahasa yang deskriptif.</span>
                </label>
                <div class="flex items-center justify-end gap-gutter-sm">
                    <button type="submit" class="sela-btn-primary">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                        Simpan Alt Text
                    </button>
                </div>
            </form>

            <section class="sela-card p-gutter-lg flex flex-col gap-gutter-sm">
                <h2 class="font-headline text-title-lg text-light-primary">Hapus Media</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    @if ($usageCount > 0)
                        Gambar ini masih digunakan oleh menu, promo, atau galeri. Lepaskan penggunaan terlebih dahulu sebelum menghapus.
                    @else
                        Gambar tidak sedang dipakai konten mana pun. Menghapus akan menghapus data dan file fisik secara permanen.
                    @endif
                </p>
                <form method="POST" action="{{ route('admin.media.destroy', $asset) }}" data-confirm="Hapus gambar ini secara permanen? File fisik juga akan dihapus." class="w-fit">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="sela-btn-danger" @disabled($usageCount > 0)>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                        Hapus dari Media Library
                    </button>
                </form>
            </section>
        </div>
    </div>
@endsection
