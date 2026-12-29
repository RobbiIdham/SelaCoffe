@extends('layouts.admin')

@section('title', 'Edit Akun Staf')
@section('eyebrow', 'Administrasi')
@section('heading', 'Edit Akun: '.$staff->name)
@section('actions')
    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-label text-label-sm hover:bg-light-surface-container transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        Kembali
    </a>
@endsection

@section('content')
    @include('admin.users._form', [
        'staff' => $staff,
        'roles' => $roles,
        'formAction' => route('admin.users.update', $staff),
        'formMethod' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
@endsection
