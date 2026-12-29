@extends('layouts.admin')

@section('title', 'Akun Staf')
@section('eyebrow', 'Administrasi')
@section('heading', 'Manajemen Akun Staf')

@section('content')
    <section class="flex flex-col gap-gutter-md">
        <div>
            <h2 class="font-headline text-title-lg text-light-primary">Buat Akun Baru</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Hanya Owner yang dapat membuat, mengubah, menonaktifkan, atau menghapus akun staf.</p>
        </div>
        @include('admin.users._form', [
            'staff' => new \App\Models\User(['role' => \App\Enums\UserRole::Staff, 'is_active' => true]),
            'roles' => \App\Enums\UserRole::cases(),
            'formAction' => route('admin.users.store'),
            'formMethod' => 'POST',
            'submitLabel' => 'Buat Akun',
        ])
    </section>

    <section class="sela-card overflow-hidden">
        <header class="px-gutter-lg py-gutter-md border-b border-light-outline-variant">
            <h2 class="font-headline text-title-lg text-light-primary">Daftar Akun ({{ $users->count() }})</h2>
        </header>

        <div class="overflow-x-auto">
            <table class="w-full text-left align-middle">
                <thead class="bg-light-surface-container-low font-mono text-mono-sm text-light-on-surface-variant uppercase">
                    <tr>
                        <th class="px-gutter-lg py-gutter-sm">Nama &amp; Email</th>
                        <th class="px-gutter-lg py-gutter-sm">Peran</th>
                        <th class="px-gutter-lg py-gutter-sm">Status</th>
                        <th class="px-gutter-lg py-gutter-sm">Dibuat</th>
                        <th class="px-gutter-lg py-gutter-sm text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach ($users as $user)
                        <tr class="hover:bg-light-surface-container-low">
                            <td class="px-gutter-lg py-gutter-sm">
                                <div class="flex items-center gap-gutter-sm">
                                    <span class="w-9 h-9 rounded-full bg-light-surface-variant text-light-primary flex items-center justify-center font-label text-label-sm shrink-0">{{ $user->initials() }}</span>
                                    <div class="min-w-0">
                                        <p class="font-title text-title-md text-light-on-surface">
                                            {{ $user->name }}
                                            @if ($user->id === auth()->id())
                                                <span class="sela-chip bg-light-surface-container text-light-on-surface-variant ml-1">Anda</span>
                                            @endif
                                        </p>
                                        <p class="font-body text-body-md text-light-on-surface-variant truncate">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-gutter-lg py-gutter-sm">
                                <span class="sela-chip {{ $user->isOwner() ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-surface-container-high text-light-on-surface' }}">
                                    {{ $user->role->shortLabel() }}
                                </span>
                            </td>
                            <td class="px-gutter-lg py-gutter-sm">
                                @if ($user->is_active)
                                    <span class="sela-chip bg-success-container text-on-success-container">Aktif</span>
                                @else
                                    <span class="sela-chip bg-light-error-container text-light-on-error-container">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-gutter-lg py-gutter-sm font-body text-body-md text-light-on-surface whitespace-nowrap">
                                {{ $user->created_at?->copy()->timezone(config('sela.timezone'))->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-gutter-lg py-gutter-sm">
                                <div class="flex flex-wrap items-center justify-end gap-gutter-xs">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="sela-btn-ghost border border-light-outline-variant">
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                        Edit
                                    </a>
                                    @if ($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" data-confirm="Hapus akun {{ $user->name }} ({{ $user->email }})? Tindakan ini tidak dapat dibatalkan.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="sela-btn-ghost border border-light-outline-variant text-light-error">
                                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
