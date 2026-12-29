@php
    $isEdit = $testimonial->exists;
    $currentRating = (int) old('rating', $testimonial->rating ?? 5);
@endphp

<form method="POST" action="{{ $formAction }}" class="sela-card p-gutter-lg flex flex-col gap-gutter-md {{ $isEdit ? 'max-w-2xl' : '' }}">
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    @if ($isEdit)
        <h2 class="font-headline text-title-lg text-light-primary">Edit Testimoni</h2>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
        <label class="flex flex-col gap-gutter-xs">
            <span class="sela-label">Nama Penulis <span class="text-light-error">*</span></span>
            <input type="text" name="author_name" value="{{ old('author_name', $testimonial->author_name) }}" required maxlength="100" placeholder="Misal: Raka Pratama" class="sela-input">
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="sela-label">Peran / Keterangan</span>
            <input type="text" name="author_role" value="{{ old('author_role', $testimonial->author_role) }}" maxlength="100" placeholder="Misal: Product Designer" class="sela-input">
        </label>
    </div>

    <label class="flex flex-col gap-gutter-xs">
        <span class="sela-label">Kutipan Testimoni <span class="text-light-error">*</span></span>
        <textarea name="quote" rows="3" required maxlength="600" placeholder="Tulis ulasan tamu..." class="sela-textarea">{{ old('quote', $testimonial->quote) }}</textarea>
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md items-end">
        <label class="flex flex-col gap-gutter-xs">
            <span class="sela-label">Rating (1–5) <span class="text-light-error">*</span></span>
            <select name="rating" required class="sela-input">
                @for ($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" @selected($currentRating === $i)>{{ $i }} Bintang</option>
                @endfor
            </select>
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="sela-label">Urutan Tampil</span>
            <input type="number" name="sort_order" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}" min="0" max="9999" class="sela-input tabular-nums">
        </label>

        <label class="flex items-center gap-gutter-sm cursor-pointer pb-2">
            <input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $testimonial->is_visible ?? true)) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
            <span class="font-body text-body-md text-light-on-surface">Tampilkan di halaman publik</span>
        </label>
    </div>

    <div class="flex flex-wrap items-center justify-end gap-gutter-sm">
        @if ($isEdit)
            <a href="{{ route('admin.testimonials.index') }}" class="sela-btn-secondary">Batal</a>
        @endif
        <button type="submit" class="sela-btn-primary">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            {{ $submitLabel }}
        </button>
    </div>
</form>
