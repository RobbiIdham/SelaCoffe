@extends('layouts.admin')

@section('title', 'Edit Galeri')
@section('eyebrow', 'Konten')
@section('heading', 'Edit Foto Galeri')
@section('actions')
    <a href="{{ route('admin.galleries.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-label text-label-sm hover:bg-light-surface-container transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        Kembali
    </a>
@endsection

@section('content')
    @include('admin.galleries._form', [
        'gallery' => $gallery,
        'formAction' => route('admin.galleries.update', $gallery),
        'formMethod' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
@endsection
