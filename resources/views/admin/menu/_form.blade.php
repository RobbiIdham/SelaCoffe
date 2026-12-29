@php
    $isEdit = $menuItem->exists;
    $selectedTags = old('tags', $menuItem->tags ?? []);
    $selectedTags = is_array($selectedTags) ? $selectedTags : [$selectedTags];
    $currentStatus = old('stock_status', $menuItem->stock_status?->value ?? \App\Enums\StockStatus::Available->value);
    $currentMedia = $menuItem->media_id ? \App\Models\MediaAsset::query()->find($menuItem->media_id) : null;
    $mediaUrl = $currentMedia ? $currentMedia->url() : null;
    $mediaAlt = $currentMedia?->alt_text ?: $menuItem->name ?: 'Foto menu';
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.menu.update', $menuItem) : route('admin.menu.store') }}" class="flex flex-col gap-gutter-lg">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
        <div class="lg:col-span-8 sela-card p-gutter-lg flex flex-col gap-gutter-md">
            <h2 class="font-headline text-title-lg text-light-primary">Informasi Menu</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <label class="flex flex-col gap-gutter-xs sm:col-span-2">
                    <span class="sela-label">Nama Menu <span class="text-light-error">*</span></span>
                    <input type="text" name="name" value="{{ old('name', $menuItem->name) }}" required maxlength="120" placeholder="Misal: Es Kopi Sela Gula Aren" class="sela-input">
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Kategori <span class="text-light-error">*</span></span>
                    <select name="category_id" required class="sela-input">
                        <option value="" disabled @selected(! old('category_id', $menuItem->category_id))>Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $menuItem->category_id) === (string) $category->id)>
                                {{ $category->name }}{{ $category->is_active ? '' : ' (nonaktif)' }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Harga (Rupiah) <span class="text-light-error">*</span></span>
                    <input type="number" name="price" value="{{ old('price', $menuItem->price !== null ? (int) $menuItem->price : '') }}" required min="0" step="100" placeholder="28000" class="sela-input tabular-nums">
                    <span class="font-label text-label-sm text-light-on-surface-variant">Harga tidak boleh negatif. Contoh: 28000.</span>
                </label>

                <label class="flex flex-col gap-gutter-xs sm:col-span-2">
                    <span class="sela-label">Deskripsi</span>
                    <textarea name="description" rows="4" maxlength="1000" placeholder="Deskripsi singkat menu untuk pelanggan..." class="sela-textarea">{{ old('description', $menuItem->description) }}</textarea>
                </label>
            </div>
        </div>

        <div class="lg:col-span-4 flex flex-col gap-gutter-lg">
            <div class="sela-card p-gutter-lg flex flex-col gap-gutter-md">
                <h2 class="font-headline text-title-lg text-light-primary">Foto Menu</h2>

                <input type="hidden" id="menu-media-id" name="media_id" value="{{ old('media_id', $menuItem->media_id) }}" data-media-input>
                <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container h-44 flex items-center justify-center">
                    <img id="menu-media-preview" src="{{ $mediaUrl ?? asset('images/placeholder.svg') }}" alt="{{ $mediaAlt }}" class="w-full h-full object-cover {{ $mediaUrl ? '' : 'opacity-40 p-6' }}">
                </div>
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <button type="button" class="sela-btn-secondary py-gutter-xs" data-media-open data-media-target="menu-media-id" data-media-preview="menu-media-preview">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">perm_media</span>
                        Pilih dari Media Library
                    </button>
                    <a href="{{ route('admin.media.index') }}" target="_blank" rel="noopener" class="font-label text-label-sm text-light-primary hover:underline">Unggah aset baru ↗</a>
                </div>
                <p class="font-label text-label-sm text-light-on-surface-variant">Kosongkan jika menu belum memiliki foto (placeholder bawaan akan tampil).</p>
            </div>

            <div class="sela-card p-gutter-lg flex flex-col gap-gutter-md">
                <h2 class="font-headline text-title-lg text-light-primary">Ketersediaan &amp; Tampilan</h2>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Status Stok <span class="text-light-error">*</span></span>
                    <select name="stock_status" required class="sela-input">
                        @foreach (\App\Enums\StockStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected($currentStatus === $status->value)>{{ $status->label() }} ({{ $status->value }})</option>
                        @endforeach
                    </select>
                </label>

                <fieldset class="flex flex-col gap-gutter-xs">
                    <legend class="sela-label">Label Preferensi</legend>
                    <div class="flex flex-wrap gap-gutter-sm">
                        @foreach ($tags as $tag)
                            <label class="inline-flex items-center gap-gutter-xs px-3 py-1.5 rounded-full border border-light-outline-variant bg-light-surface-container-lowest cursor-pointer hover:bg-light-surface-container">
                                <input type="checkbox" name="tags[]" value="{{ $tag }}" @checked(in_array($tag, $selectedTags, true)) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                                <span class="font-label text-label-sm text-light-on-surface">{{ $tag }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Urutan Tampil</span>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $menuItem->sort_order ?? 0) }}" min="0" max="99999" class="sela-input tabular-nums">
                </label>

                <label class="inline-flex items-center gap-gutter-sm cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $menuItem->is_featured)) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                    <span class="font-body text-body-md text-light-on-surface">Tandai sebagai menu unggulan</span>
                </label>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-end gap-gutter-sm">
        <a href="{{ route('admin.menu.index') }}" class="sela-btn-secondary">Batal</a>
        <button type="submit" class="sela-btn-primary">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            {{ $isEdit ? 'Simpan Perubahan' : 'Tambahkan Menu' }}
        </button>
    </div>
</form>
