@extends('layouts.admin')

@section('title', 'Edit Testimoni')
@section('eyebrow', 'Konten')
@section('heading', 'Edit Testimoni: '.$testimonial->author_name)
@section('actions')
    <a href="{{ route('admin.testimonials.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-label text-label-sm hover:bg-light-surface-container transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        Kembali
    </a>
@endsection

@section('content')
    @include('admin.testimonials._form', [
        'testimonial' => $testimonial,
        'formAction' => route('admin.testimonials.update', $testimonial),
        'formMethod' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
@endsection
