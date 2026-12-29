@extends('layouts.admin')

@section('title', 'Kategori Menu')
@section('eyebrow', 'Manajemen Menu')
@section('heading', 'Kategori Menu')
@section('actions')
    <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-light-primary text-light-on-primary font-label text-label-sm hover:bg-light-primary-container transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
        Tambah Kategori
    </a>
@endsection

@section('content')
    <div class="sela-card overflow-hidden">
        @if ($categories->isEmpty())
            <div class="p-gutter-xl text-center flex flex-col items-center gap-gutter-sm text-light-on-surface-variant">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">category</span>
                <p class="font-body text-body-md">Belum ada kategori menu. Tambahkan kategori pertama untuk mulai mengisi katalog.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left align-middle">
                    <thead class="bg-light-surface-container-low font-mono text-mono-sm text-light-on-surface-variant uppercase">
                        <tr>
                            <th class="px-gutter-lg py-gutter-sm">Kategori</th>
                            <th class="px-gutter-lg py-gutter-sm">Slug</th>
                            <th class="px-gutter-lg py-gutter-sm">Urutan</th>
                            <th class="px-gutter-lg py-gutter-sm">Status</th>
                            <th class="px-gutter-lg py-gutter-sm">Jumlah Menu</th>
                            <th class="px-gutter-lg py-gutter-sm text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($categories as $category)
                            <tr class="hover:bg-light-surface-container-low">
                                <td class="px-gutter-lg py-gutter-sm">
                                    <p class="font-title text-title-md text-light-on-surface">{{ $category->name }}</p>
                                </td>
                                <td class="px-gutter-lg py-gutter-sm font-mono text-mono-sm text-light-on-surface-variant">{{ $category->slug }}</td>
                                <td class="px-gutter-lg py-gutter-sm font-mono text-mono-sm text-light-on-surface tabular-nums">{{ $category->sort_order }}</td>
                                <td class="px-gutter-lg py-gutter-sm">
                                    @if ($category->is_active)
                                        <span class="sela-chip bg-success-container text-on-success-container">Aktif</span>
                                    @else
                                        <span class="sela-chip bg-light-surface-container-high text-light-on-surface-variant">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-gutter-lg py-gutter-sm font-body text-body-md text-light-on-surface">
                                    {{ $category->menu_items_count }} aktif
                                    @if ($category->archived_items_count > 0)
                                        <span class="text-light-on-surface-variant">• {{ $category->archived_items_count }} arsip</span>
                                    @endif
                                </td>
                                <td class="px-gutter-lg py-gutter-sm">
                                    <div class="flex flex-wrap items-center justify-end gap-gutter-xs">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="sela-btn-ghost border border-light-outline-variant">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Hapus kategori &quot;{{ $category->name }}&quot;? Kategori yang masih memiliki menu tidak dapat dihapus.">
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
        Catatan: Kategori yang masih memiliki menu aktif (atau arsip) tidak dapat dihapus. Nonaktifkan kategori untuk menyembunyikannya dari halaman publik, atau pindahkan menu ke kategori lain terlebih dahulu.
    </p>
@endsection
