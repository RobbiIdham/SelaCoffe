@php
    $isEdit = $staff->exists;
    $roleOptions = $roles ?? \App\Enums\UserRole::cases();
    $currentRole = old('role', $staff->role?->value ?? \App\Enums\UserRole::Staff->value);
@endphp

<form method="POST" action="{{ $formAction }}" class="sela-card p-gutter-lg flex flex-col gap-gutter-md {{ $isEdit ? 'max-w-2xl' : '' }}">
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    @if ($isEdit)
        <h2 class="font-headline text-title-lg text-light-primary">Edit Akun: {{ $staff->name }}</h2>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
        <label class="flex flex-col gap-gutter-xs">
            <span class="sela-label">Nama Lengkap <span class="text-light-error">*</span></span>
            <input type="text" name="name" value="{{ old('name', $staff->name) }}" required maxlength="100" placeholder="Misal: Nadia Kusuma" class="sela-input">
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="sela-label">Email <span class="text-light-error">*</span></span>
            <input type="email" name="email" value="{{ old('email', $staff->email) }}" required maxlength="150" placeholder="nama@sela.coffee" class="sela-input">
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="sela-label">Peran <span class="text-light-error">*</span></span>
            <select name="role" required class="sela-input">
                @foreach ($roleOptions as $role)
                    <option value="{{ $role->value }}" @selected($currentRole === $role->value)>{{ $role->label() }}</option>
                @endforeach
            </select>
            <span class="font-label text-label-sm text-light-on-surface-variant">Owner: akses penuh. Staff: hanya dashboard, quick toggle stok, dan inbox reservasi.</span>
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="sela-label">{{ $isEdit ? 'Kata Sandi Baru (opsional)' : 'Kata Sandi' }} @if (! $isEdit)<span class="text-light-error">*</span>@endif</span>
            <input type="password" name="password" autocomplete="new-password" minlength="8" placeholder="{{ $isEdit ? 'Kosongkan jika tidak ingin mengganti' : 'Minimal 8 karakter' }}" class="sela-input" @required(! $isEdit)>
        </label>
    </div>

    <label class="inline-flex items-center gap-gutter-sm cursor-pointer">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $staff->is_active ?? true)) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
        <span class="font-body text-body-md text-light-on-surface">Akun aktif (dapat masuk ke CMS)</span>
    </label>

    <div class="flex flex-wrap items-center justify-end gap-gutter-sm">
        @if ($isEdit)
            <a href="{{ route('admin.users.index') }}" class="sela-btn-secondary">Batal</a>
        @endif
        <button type="submit" class="sela-btn-primary">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            {{ $submitLabel }}
        </button>
    </div>
</form>
