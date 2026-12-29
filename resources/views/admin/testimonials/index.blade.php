@extends('layouts.admin')

@section('title', 'Testimoni')
@section('eyebrow', 'Konten')
@section('heading', 'Testimoni Tamu')

@section('content')
    <section class="flex flex-col gap-gutter-md">
        <div>
            <h2 class="font-headline text-title-lg text-light-primary">Tambah Testimoni Terkurasi</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Hanya testimoni berstatus tampil yang muncul di landing page.</p>
        </div>
        @include('admin.testimonials._form', [
            'testimonial' => new \App\Models\Testimonial(['rating' => 5, 'is_visible' => true, 'sort_order' => 0]),
            'formAction' => route('admin.testimonials.store'),
            'formMethod' => 'POST',
            'submitLabel' => 'Tambahkan Testimoni',
        ])
    </section>

    <section class="sela-card overflow-hidden">
        <header class="px-gutter-lg py-gutter-md border-b border-light-outline-variant">
            <h2 class="font-headline text-title-lg text-light-primary">Daftar Testimoni ({{ $testimonials->count() }})</h2>
        </header>

        @if ($testimonials->isEmpty())
            <div class="p-gutter-xl text-center flex flex-col items-center gap-gutter-sm text-light-on-surface-variant">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">reviews</span>
                <p class="font-body text-body-md">Belum ada testimoni. Tambahkan ulasan tamu pertama melalui formulir di atas.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left align-middle">
                    <thead class="bg-light-surface-container-low font-mono text-mono-sm text-light-on-surface-variant uppercase">
                        <tr>
                            <th class="px-gutter-lg py-gutter-sm">Penulis</th>
                            <th class="px-gutter-lg py-gutter-sm">Kutipan</th>
                            <th class="px-gutter-lg py-gutter-sm">Rating</th>
                            <th class="px-gutter-lg py-gutter-sm">Urutan</th>
                            <th class="px-gutter-lg py-gutter-sm">Status</th>
                            <th class="px-gutter-lg py-gutter-sm text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach ($testimonials as $testimonial)
                            <tr class="hover:bg-light-surface-container-low">
                                <td class="px-gutter-lg py-gutter-sm">
                                    <p class="font-title text-title-md text-light-on-surface">{{ $testimonial->author_name }}</p>
                                    <p class="font-label text-label-sm text-light-on-surface-variant">{{ $testimonial->author_role ?: '—' }}</p>
                                </td>
                                <td class="px-gutter-lg py-gutter-sm font-body text-body-md text-light-on-surface max-w-md">
                                    &ldquo;{{ \Illuminate\Support\Str::limit($testimonial->quote, 140) }}&rdquo;
                                </td>
                                <td class="px-gutter-lg py-gutter-sm">
                                    <span class="inline-flex items-center gap-0.5 text-light-secondary" aria-label="Rating {{ $testimonial->rating }} dari 5">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <span class="material-symbols-outlined text-[18px] {{ $i <= $testimonial->rating ? 'is-filled' : 'text-light-outline-variant' }}" aria-hidden="true">star</span>
                                        @endfor
                                    </span>
                                </td>
                                <td class="px-gutter-lg py-gutter-sm font-mono text-mono-sm text-light-on-surface tabular-nums">{{ $testimonial->sort_order }}</td>
                                <td class="px-gutter-lg py-gutter-sm">
                                    @if ($testimonial->is_visible)
                                        <span class="sela-chip bg-success-container text-on-success-container">Tampil</span>
                                    @else
                                        <span class="sela-chip bg-light-surface-container-high text-light-on-surface-variant">Tersembunyi</span>
                                    @endif
                                </td>
                                <td class="px-gutter-lg py-gutter-sm">
                                    <div class="flex flex-wrap items-center justify-end gap-gutter-xs">
                                        <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="sela-btn-ghost border border-light-outline-variant">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" data-confirm="Hapus testimoni dari {{ $testimonial->author_name }}?">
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
    </section>
@endsection
