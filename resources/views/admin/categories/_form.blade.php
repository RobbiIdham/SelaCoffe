@php
    $isEdit = $category->exists;
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="sela-card p-gutter-lg flex flex-col gap-gutter-md max-w-2xl">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <h2 class="font-headline text-title-lg text-light-primary">{{ $isEdit ? 'Ubah Kategori' : 'Kategori Baru' }}</h2>

    <label class="flex flex-col gap-gutter-xs">
        <span class="sela-label">Nama Kategori <span class="text-light-error">*</span></span>
        <input type="text" name="name" value="{{ old('name', $category->name) }}" required maxlength="80" placeholder="Misal: Kopi Signature" class="sela-input">
    </label>

    <label class="flex flex-col gap-gutter-xs">
        <span class="sela-label">Slug (opsional)</span>
        <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" maxlength="80" placeholder="otomatis-dari-nama" class="sela-input font-mono text-mono-md">
        <span class="font-label text-label-sm text-light-on-surface-variant">Kosongkan untuk membuat slug otomatis. Gunakan huruf, angka, dan tanda hubung.</span>
    </label>

    <label class="flex flex-col gap-gutter-xs">
        <span class="sela-label">Urutan Tampil</span>
        <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" min="0" max="9999" class="sela-input tabular-nums">
        <span class="font-label text-label-sm text-light-on-surface-variant">Urutan tab kategori pada katalog menu publik (kecil ke besar).</span>
    </label>

    <label class="inline-flex items-center gap-gutter-sm cursor-pointer">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true)) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
        <span class="font-body text-body-md text-light-on-surface">Tampilkan kategori di halaman publik</span>
    </label>

    <div class="flex flex-wrap items-center justify-end gap-gutter-sm pt-gutter-sm">
        <a href="{{ route('admin.categories.index') }}" class="sela-btn-secondary">Batal</a>
        <button type="submit" class="sela-btn-primary">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            {{ $isEdit ? 'Simpan Perubahan' : 'Tambahkan Kategori' }}
        </button>
    </div>
</form>
