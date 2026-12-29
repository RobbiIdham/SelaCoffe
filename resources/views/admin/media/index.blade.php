@extends('layouts.admin')

@section('title', 'Media Library')
@section('eyebrow', 'Konten')
@section('heading', 'Media Library')

@section('content')
    <section class="sela-card p-gutter-lg flex flex-col gap-gutter-md">
        <div>
            <h2 class="font-headline text-title-lg text-light-primary">Unggah Gambar Baru</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Format JPG, PNG, atau WEBP, ukuran maksimal 2 MB. Nama file otomatis diacak menggunakan UUID untuk keamanan penyimpanan.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md md:items-end">
            @csrf
            <label class="flex flex-col gap-gutter-xs md:col-span-5">
                <span class="sela-label">File Gambar <span class="text-light-error">*</span></span>
                <input type="file" name="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required class="block w-full text-body-md text-light-on-surface file:mr-gutter-md file:px-gutter-md file:py-gutter-xs file:rounded-full file:border-0 file:bg-light-primary file:font-label file:text-label-sm file:text-light-on-primary hover:file:bg-light-primary-container">
                <span class="font-label text-label-sm text-light-on-surface-variant">MIME yang diterima: image/jpeg, image/png, image/webp.</span>
            </label>

            <label class="flex flex-col gap-gutter-xs md:col-span-5">
                <span class="sela-label">Alt Text</span>
                <input type="text" name="alt_text" value="{{ old('alt_text') }}" maxlength="160" placeholder="Deskripsi singkat isi gambar untuk aksesibilitas & SEO" class="sela-input">
            </label>

            <div class="md:col-span-2 flex md:justify-end">
                <button type="submit" class="sela-btn-primary w-full md:w-auto">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">upload</span>
                    Unggah
                </button>
            </div>
        </form>
    </section>

    @if ($assets->isEmpty())
        <div class="sela-card p-gutter-xl text-center flex flex-col items-center gap-gutter-sm text-light-on-surface-variant">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">perm_media</span>
            <p class="font-body text-body-md">Media Library masih kosong. Unggah gambar pertama melalui formulir di atas.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-gutter-lg">
            @foreach ($assets as $asset)
                @php $usage = (int) $asset->menu_items_count + (int) $asset->promotions_count + (int) $asset->galleries_count; @endphp
                <article class="sela-card overflow-hidden flex flex-col">
                    <div class="aspect-[4/3] bg-light-surface-container overflow-hidden">
                        <img src="{{ $asset->url() }}" alt="{{ $asset->alt_text ?: $asset->original_name ?: 'Media' }}" class="w-full h-full object-cover" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}';">
                    </div>
                    <div class="p-gutter-md flex flex-col gap-gutter-xs flex-1">
                        <p class="font-title text-title-md text-light-on-surface line-clamp-2">{{ $asset->alt_text ?: 'Tanpa alt text' }}</p>
                        <p class="font-mono text-mono-sm text-light-on-surface-variant truncate" title="{{ $asset->path }}">{{ basename((string) $asset->path) }}</p>
                        <p class="font-label text-label-sm text-light-on-surface-variant">
                            {{ $asset->humanSize() }} • {{ strtoupper((string) ($asset->mime_type ?? '')) }}
                        </p>
                        <p class="font-label text-label-sm {{ $usage > 0 ? 'text-success' : 'text-light-on-surface-variant' }}">
                            {{ $usage > 0 ? "Dipakai {$usage}× di konten" : 'Belum dipakai' }}
                        </p>
                        <div class="flex flex-wrap items-center gap-gutter-xs pt-gutter-sm mt-auto">
                            <a href="{{ route('admin.media.edit', $asset) }}" class="sela-btn-ghost border border-light-outline-variant">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                Alt Text
                            </a>
                            <form method="POST" action="{{ route('admin.media.destroy', $asset) }}" data-confirm="Hapus gambar ini dari Media Library?{{ $usage > 0 ? ' Gambar masih dipakai konten sehingga penghapusan akan ditolak.' : ' File fisik juga akan dihapus.' }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="sela-btn-ghost border border-light-outline-variant text-light-error {{ $usage > 0 ? 'opacity-50' : '' }}" @if ($usage > 0) title="Masih dipakai konten" @endif>
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div>{{ $assets->links() }}</div>
    @endif
@endsection
