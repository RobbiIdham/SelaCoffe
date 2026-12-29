@extends('layouts.admin')

@section('title', 'Galeri')
@section('eyebrow', 'Konten')
@section('heading', 'Galeri Suasana')

@section('content')
    <section class="flex flex-col gap-gutter-md">
        <div>
            <h2 class="font-headline text-title-lg text-light-primary">Tambah Foto Galeri</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Gunakan aset dari Media Library. Foto yang ditampilkan di publik diurutkan berdasarkan urutan tampil.</p>
        </div>
        @include('admin.galleries._form', [
            'gallery' => new \App\Models\Gallery(['is_visible' => true, 'sort_order' => 0]),
            'formAction' => route('admin.galleries.store'),
            'formMethod' => 'POST',
            'submitLabel' => 'Tambahkan ke Galeri',
        ])
    </section>

    <section class="flex flex-col gap-gutter-md">
        <h2 class="font-headline text-title-lg text-light-primary">Daftar Foto Galeri ({{ $galleries->count() }})</h2>

        @if ($galleries->isEmpty())
            <div class="sela-card p-gutter-xl text-center flex flex-col items-center gap-gutter-sm text-light-on-surface-variant">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">photo_library</span>
                <p class="font-body text-body-md">Belum ada foto galeri. Tambahkan foto pertama melalui formulir di atas.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-gutter-lg">
                @foreach ($galleries as $gallery)
                    <article class="sela-card overflow-hidden flex flex-col">
                        <div class="aspect-[16/10] bg-light-surface-container overflow-hidden">
                            <img src="{{ $gallery->media?->url() ?? asset('images/placeholder.svg') }}" alt="{{ $gallery->media?->alt_text ?: $gallery->caption }}" class="w-full h-full object-cover" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}';">
                        </div>
                        <div class="p-gutter-md flex flex-col gap-gutter-sm flex-1">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="font-mono text-mono-sm text-light-on-surface-variant">Urutan {{ $gallery->sort_order }}</span>
                                @if ($gallery->is_visible)
                                    <span class="sela-chip bg-success-container text-on-success-container">Tampil</span>
                                @else
                                    <span class="sela-chip bg-light-surface-container-high text-light-on-surface-variant">Tersembunyi</span>
                                @endif
                            </div>
                            <p class="font-body text-body-md text-light-on-surface flex-1">{{ $gallery->caption }}</p>
                            <div class="flex flex-wrap items-center gap-gutter-xs pt-gutter-sm border-t border-light-outline-variant">
                                <a href="{{ route('admin.galleries.edit', $gallery) }}" class="sela-btn-ghost border border-light-outline-variant">
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.galleries.destroy', $gallery) }}" data-confirm="Hapus foto galeri ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="sela-btn-ghost border border-light-outline-variant text-light-error">
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
