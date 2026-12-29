@php
    $isEdit = $gallery->exists;
    $fieldId = 'gallery-media-id-'.($gallery->id ?? 'new');
    $previewId = 'gallery-media-preview-'.($gallery->id ?? 'new');
    $currentMedia = $gallery->media;
    $mediaUrl = $currentMedia ? $currentMedia->url() : null;
    $mediaAlt = $currentMedia?->alt_text ?: $gallery->caption ?: 'Foto galeri';
@endphp

<form method="POST" action="{{ $formAction }}" class="flex flex-col gap-gutter-md {{ $isEdit ? 'sela-card p-gutter-lg max-w-2xl' : 'sela-card p-gutter-lg' }}">
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    @if ($isEdit)
        <h2 class="font-headline text-title-lg text-light-primary">Edit Foto Galeri</h2>
    @endif

    <div class="grid grid-cols-1 {{ $isEdit ? '' : 'md:grid-cols-12' }} gap-gutter-md items-start">
        <div class="{{ $isEdit ? '' : 'md:col-span-4' }} flex flex-col gap-gutter-sm">
            <input type="hidden" id="{{ $fieldId }}" name="media_id" value="{{ old('media_id', $gallery->media_id) }}" data-media-input>
            <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container h-40 flex items-center justify-center">
                <img id="{{ $previewId }}" src="{{ $mediaUrl ?? asset('images/placeholder.svg') }}" alt="{{ $mediaAlt }}" class="w-full h-full object-cover {{ $mediaUrl ? '' : 'opacity-40 p-6' }}">
            </div>
            <button type="button" class="sela-btn-secondary py-gutter-xs w-fit" data-media-open data-media-target="{{ $fieldId }}" data-media-preview="{{ $previewId }}">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">perm_media</span>
                Pilih Foto dari Media Library
            </button>
        </div>

        <div class="{{ $isEdit ? '' : 'md:col-span-8' }} flex flex-col gap-gutter-md">
            <label class="flex flex-col gap-gutter-xs">
                <span class="sela-label">Caption Foto <span class="text-light-error">*</span></span>
                <input type="text" name="caption" value="{{ old('caption', $gallery->caption) }}" required maxlength="200" placeholder="Misal: Work Corner dengan cahaya pagi & stopkontak di tiap kursi." class="sela-input">
            </label>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Urutan Tampil</span>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $gallery->sort_order ?? 0) }}" min="0" max="9999" class="sela-input tabular-nums">
                </label>
                <label class="flex items-center gap-gutter-sm cursor-pointer sm:pt-7">
                    <input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $gallery->is_visible ?? true)) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                    <span class="font-body text-body-md text-light-on-surface">Tampilkan di halaman publik</span>
                </label>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-gutter-sm">
                @if ($isEdit)
                    <a href="{{ route('admin.galleries.index') }}" class="sela-btn-secondary">Batal</a>
                @endif
                <button type="submit" class="sela-btn-primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    {{ $submitLabel }}
                </button>
            </div>
        </div>
    </div>
</form>
