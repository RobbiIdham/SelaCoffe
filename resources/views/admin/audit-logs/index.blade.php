@extends('layouts.admin')

@section('title', 'Audit Log')
@section('eyebrow', 'Administrasi')
@section('heading', 'Audit Log / Activity Trail')

@section('content')
    @php
        $targetOptions = $targets;
        $actionLabels = [
            'create' => 'Tambah Data',
            'update' => 'Perbarui Data',
            'status_change' => 'Ubah Status',
            'soft_delete' => 'Arsipkan (Soft Delete)',
            'restore' => 'Pulihkan dari Arsip',
            'hard_delete' => 'Hapus Permanen',
        ];
        $hasFilters = $filters['action'] !== '' || $filters['target'] !== '' || $filters['actor'] !== '' || $filters['search'] !== '';
    @endphp

    <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="sela-card p-gutter-md flex flex-col md:flex-row md:items-end gap-gutter-md">
        <label class="flex-1 flex flex-col gap-gutter-xs min-w-0">
            <span class="font-label text-label-sm text-light-on-surface-variant">Cari di tipe target, aksi, atau isi JSON</span>
            <input type="search" name="search" value="{{ $filters['search'] }}" placeholder="Misal: price, sold_out, MenuItem" class="sela-input-sm">
        </label>
        <label class="flex flex-col gap-gutter-xs md:w-44">
            <span class="font-label text-label-sm text-light-on-surface-variant">Aksi</span>
            <select name="action" class="sela-input-sm">
                <option value="">Semua aksi</option>
                @foreach ($actions as $action)
                    <option value="{{ $action }}" @selected($filters['action'] === $action)>{{ $actionLabels[$action] ?? $action }}</option>
                @endforeach
            </select>
        </label>
        <label class="flex flex-col gap-gutter-xs md:w-44">
            <span class="font-label text-label-sm text-light-on-surface-variant">Tipe Target</span>
            <select name="target" class="sela-input-sm">
                <option value="">Semua target</option>
                @foreach ($targetOptions as $target)
                    <option value="{{ $target }}" @selected($filters['target'] === $target)>{{ $target }}</option>
                @endforeach
            </select>
        </label>
        <label class="flex flex-col gap-gutter-xs md:w-44">
            <span class="font-label text-label-sm text-light-on-surface-variant">Pelaku</span>
            <select name="actor" class="sela-input-sm">
                <option value="">Semua pelaku</option>
                <option value="system" @selected($filters['actor'] === 'system')>Sistem</option>
                @foreach ($actors as $actor)
                    <option value="{{ $actor->id }}" @selected((string) $filters['actor'] === (string) $actor->id)>{{ $actor->name }}</option>
                @endforeach
            </select>
        </label>
        <div class="flex items-center gap-gutter-sm">
            <button type="submit" class="sela-btn-primary py-gutter-xs">Terapkan</button>
            @if ($hasFilters)
                <a href="{{ route('admin.audit-logs.index') }}" class="sela-btn-ghost border border-light-outline-variant">Reset</a>
            @endif
        </div>
    </form>

    <div class="sela-card overflow-hidden">
        @if ($logs->isEmpty())
            <div class="p-gutter-xl text-center flex flex-col items-center gap-gutter-sm text-light-on-surface-variant">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">history</span>
                <p class="font-body text-body-md">Belum ada aktivitas audit yang cocok dengan filter.</p>
            </div>
        @else
            <div class="divide-y divide-light-outline-variant">
                @foreach ($logs as $log)
                    @php
                        $before = is_array($log->before_data) ? $log->before_data : [];
                        $after = is_array($log->after_data) ? $log->after_data : [];
                        $changedKeys = array_values(array_unique(array_merge(array_keys($after), array_keys($before))));
                    @endphp
                    <article class="p-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-sm">
                        <div class="flex flex-wrap items-start justify-between gap-gutter-md">
                            <div class="flex flex-wrap items-center gap-gutter-sm min-w-0">
                                <span class="sela-chip shrink-0 {{ $log->actionBadgeClass() }}">{{ $log->actionLabel() }}</span>
                                <span class="font-title text-title-md text-light-on-surface">{{ $log->targetLabel() }}</span>
                                <span class="font-label text-label-sm text-light-on-surface-variant">
                                    oleh <strong class="text-light-on-surface">{{ $log->actor?->name ?? 'Sistem' }}</strong>
                                </span>
                            </div>
                            <time class="font-mono text-mono-sm text-light-on-surface-variant whitespace-nowrap" datetime="{{ $log->created_at?->toIso8601String() }}">
                                {{ $log->created_at?->copy()->timezone(config('sela.timezone'))->translatedFormat('d M Y, H.i:s') }} WIB
                            </time>
                        </div>

                        @if ($changedKeys !== [] || $before !== [] || $after !== [])
                            <details class="group">
                                <summary class="inline-flex items-center gap-gutter-xs cursor-pointer font-label text-label-lg text-light-primary hover:underline select-none">
                                    <span class="material-symbols-outlined text-title-md transition-transform group-open:rotate-90" aria-hidden="true">chevron_right</span>
                                    Lihat detail perubahan ({{ count($changedKeys) }} field: {{ \Illuminate\Support\Str::limit(implode(', ', $changedKeys), 80) }})
                                </summary>
                                <div class="mt-gutter-sm grid grid-cols-1 lg:grid-cols-2 gap-gutter-sm">
                                    <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-low overflow-hidden">
                                        <div class="px-gutter-sm py-gutter-xs border-b border-light-outline-variant font-mono text-mono-sm text-light-on-surface-variant uppercase">Before (sebelum)</div>
                                        <pre class="p-gutter-sm font-mono text-mono-sm text-light-on-surface overflow-x-auto max-h-80">{{ $before === [] ? '—' : json_encode($before, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                                    </div>
                                    <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-low overflow-hidden">
                                        <div class="px-gutter-sm py-gutter-xs border-b border-light-outline-variant font-mono text-mono-sm text-light-on-surface-variant uppercase">After (sesudah)</div>
                                        <pre class="p-gutter-sm font-mono text-mono-sm text-light-on-surface overflow-x-auto max-h-80">{{ $after === [] ? '—' : json_encode($after, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                                    </div>
                                </div>
                            </details>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    <div>{{ $logs->links() }}</div>
@endsection
