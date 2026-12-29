@extends('layouts.admin')

@section('title', 'Menu & Stok')
@section('eyebrow', 'Manajemen Menu')
@section('heading', 'Menu & Stok')
@section('actions')
    @if (auth()->user()->isOwner())
        <a href="{{ route('admin.menu.create') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-light-primary text-light-on-primary font-label text-label-sm hover:bg-light-primary-container transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            Tambah Menu
        </a>
    @endif
@endsection

@section('content')
    @php
        $isArchive = $tab === 'archive';
        $statuses = \App\Enums\StockStatus::cases();
    @endphp

    <div class="flex flex-col gap-gutter-md">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <div class="inline-flex items-center gap-1 p-1 rounded-full bg-light-surface-container border border-light-outline-variant" role="tablist" aria-label="Tab menu">
                <a href="{{ route('admin.menu.index') }}" role="tab" aria-selected="{{ ! $isArchive ? 'true' : 'false' }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full font-label text-label-lg transition-colors {{ ! $isArchive ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface hover:bg-light-surface-container-high' }}">
                    Menu Aktif
                    <span class="font-mono text-mono-sm">{{ $activeCount }}</span>
                </a>
                <a href="{{ route('admin.menu.index', ['tab' => 'archive']) }}" role="tab" aria-selected="{{ $isArchive ? 'true' : 'false' }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full font-label text-label-lg transition-colors {{ $isArchive ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface hover:bg-light-surface-container-high' }}">
                    Arsip (Soft Delete)
                    <span class="font-mono text-mono-sm">{{ $archivedCount }}</span>
                </a>
            </div>

            <p class="font-label text-label-sm text-light-on-surface-variant">
                @if (auth()->user()->isOwner())
                    Owner dapat mengelola menu, arsip, dan hapus permanen.
                @else
                    Staf dapat memperbarui status stok langsung dari tabel ini.
                @endif
            </p>
        </div>

        <form method="GET" action="{{ route('admin.menu.index') }}" class="sela-card p-gutter-md flex flex-col md:flex-row md:items-end gap-gutter-md">
            @if ($isArchive)
                <input type="hidden" name="tab" value="archive">
            @endif
            <label class="flex-1 flex flex-col gap-gutter-xs min-w-0">
                <span class="font-label text-label-sm text-light-on-surface-variant">Cari nama menu</span>
                <input type="search" name="search" value="{{ $filters['search'] }}" placeholder="Misal: matcha, v60..." class="sela-input-sm">
            </label>
            <label class="flex flex-col gap-gutter-xs md:w-48">
                <span class="font-label text-label-sm text-light-on-surface-variant">Kategori</span>
                <select name="category" class="sela-input-sm">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) $filters['category'] === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="flex flex-col gap-gutter-xs md:w-48">
                <span class="font-label text-label-sm text-light-on-surface-variant">Status stok</span>
                <select name="status" class="sela-input-sm">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected($filters['status'] === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </label>
            <div class="flex items-center gap-gutter-sm">
                <button type="submit" class="sela-btn-primary py-gutter-xs">Terapkan</button>
                @if ($filters['search'] !== '' || $filters['category'] !== '' || $filters['status'] !== '')
                    <a href="{{ route('admin.menu.index', $isArchive ? ['tab' => 'archive'] : []) }}" class="sela-btn-ghost border border-light-outline-variant">Reset</a>
                @endif
            </div>
        </form>

        <div class="sela-card overflow-hidden">
            @if ($items->isEmpty())
                <div class="p-gutter-xl text-center flex flex-col items-center gap-gutter-sm text-light-on-surface-variant">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $isArchive ? 'inventory_2' : 'restaurant_menu' }}</span>
                    <p class="font-body text-body-md">
                        @if ($isArchive)
                            Belum ada menu yang diarsipkan.
                        @else
                            Tidak ada menu yang sesuai filter. Coba ubah pencarian atau tambahkan menu baru.
                        @endif
                    </p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left align-middle">
                        <thead class="bg-light-surface-container-low font-mono text-mono-sm text-light-on-surface-variant uppercase">
                            <tr>
                                <th class="px-gutter-md py-gutter-sm">Menu</th>
                                <th class="px-gutter-md py-gutter-sm">Kategori</th>
                                <th class="px-gutter-md py-gutter-sm">Harga</th>
                                <th class="px-gutter-md py-gutter-sm">Status Stok (Quick Toggle)</th>
                                @if (auth()->user()->isOwner())
                                    <th class="px-gutter-md py-gutter-sm text-right">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant">
                            @foreach ($items as $item)
                                <tr class="hover:bg-light-surface-container-low {{ $item->trashed() ? 'opacity-80' : '' }}">
                                    <td class="px-gutter-md py-gutter-sm">
                                        <div class="flex items-center gap-gutter-sm min-w-0">
                                            <div class="w-14 h-14 rounded-DEFAULT overflow-hidden bg-light-surface-container shrink-0 border border-light-outline-variant">
                                                <img src="{{ media_url($item->media?->path) }}" alt="{{ $item->media?->alt_text ?: $item->name }}" class="w-full h-full object-cover {{ $item->isSoldOut() ? 'grayscale' : '' }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}';">
                                            </div>
                                            <div class="min-w-0">
                                                <p class="font-title text-title-md text-light-on-surface">{{ $item->name }}</p>
                                                <div class="flex flex-wrap items-center gap-1 mt-1">
                                                    @if ($item->is_featured)
                                                        <span class="sela-chip bg-light-secondary-container text-light-on-secondary-container">Unggulan</span>
                                                    @endif
                                                    @foreach ($item->tags ?? [] as $tag)
                                                        <span class="sela-chip bg-light-surface-container text-light-on-surface-variant">{{ $tag }}</span>
                                                    @endforeach
                                                </div>
                                                @if ($item->trashed())
                                                    <p class="font-label text-label-sm text-warning mt-1">Diarsipkan {{ $item->deleted_at?->copy()->timezone(config('sela.timezone'))->translatedFormat('d M Y, H.i') }} WIB</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface whitespace-nowrap">{{ $item->category?->name ?? '—' }}</td>
                                    <td class="px-gutter-md py-gutter-sm font-mono text-mono-md text-light-primary whitespace-nowrap tabular-nums">{{ format_rupiah($item->price) }}</td>
                                    <td class="px-gutter-md py-gutter-sm">
                                        <form method="POST" action="{{ route('admin.menu.stock', $item) }}" class="inline-flex items-center gap-1 p-1 rounded-full bg-light-surface-container border border-light-outline-variant" aria-label="Ubah status stok {{ $item->name }}">
                                            @csrf
                                            @method('PATCH')
                                            @foreach ($statuses as $status)
                                                @php $isCurrent = $item->stock_status === $status; @endphp
                                                <button
                                                    type="submit"
                                                    name="stock_status"
                                                    value="{{ $status->value }}"
                                                    title="Tandai: {{ $status->label() }}"
                                                    aria-pressed="{{ $isCurrent ? 'true' : 'false' }}"
                                                    class="inline-flex items-center gap-gutter-xs px-2.5 py-1.5 rounded-full font-label text-label-sm transition-colors duration-state-change {{ $isCurrent ? $status->badgeClass() . ' shadow-sm' : 'text-light-on-surface-variant hover:bg-light-surface-container-high' }}"
                                                >
                                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">{{ $status->icon() }}</span>
                                                    <span class="hidden lg:inline">{{ $status->label() }}</span>
                                                    <span class="sr-only lg:hidden">{{ $status->label() }}</span>
                                                </button>
                                            @endforeach
                                        </form>
                                    </td>
                                    @if (auth()->user()->isOwner())
                                        <td class="px-gutter-md py-gutter-sm">
                                            <div class="flex flex-wrap items-center justify-end gap-gutter-xs">
                                                @if ($item->trashed())
                                                    <form method="POST" action="{{ route('admin.menu.restore', $item) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="sela-btn-ghost border border-success/40 text-success">
                                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">restore</span>
                                                            Pulihkan
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.menu.force-delete', $item) }}" data-confirm="Hapus permanen menu &quot;{{ $item->name }}&quot;? Tindakan ini tidak dapat dibatalkan.">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="sela-btn-ghost border border-light-error/40 text-light-error">
                                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete_forever</span>
                                                            Hapus Permanen
                                                        </button>
                                                    </form>
                                                @else
                                                    <a href="{{ route('admin.menu.edit', $item) }}" class="sela-btn-ghost border border-light-outline-variant">
                                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                                        Edit
                                                    </a>
                                                    <form method="POST" action="{{ route('admin.menu.destroy', $item) }}" data-confirm="Arsipkan menu &quot;{{ $item->name }}&quot;? Menu dapat dipulihkan dari tab Arsip.">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="sela-btn-ghost border border-light-outline-variant text-warning">
                                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">archive</span>
                                                            Arsipkan
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div>{{ $items->links() }}</div>
    </div>
@endsection
