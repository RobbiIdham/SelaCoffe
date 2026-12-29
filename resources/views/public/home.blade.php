@extends('layouts.public')

@section('content')
    @if (! empty($settings['temporary_closure']['enabled']))
        <div class="bg-light-error-container text-light-on-error-container" role="alert">
            <div class="max-w-7xl mx-auto px-gutter-lg lg:px-page-margin py-gutter-sm flex items-start sm:items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">event_busy</span>
                <p class="font-body text-body-md">
                    <strong>Tutup Sementara:</strong> {{ $settings['temporary_closure']['message'] ?? '' }}
                </p>
            </div>
        </div>
    @endif

    @include('public.partials.hero')
    @include('public.partials.about')
    @include('public.partials.promos')
    @include('public.partials.menu')
    @include('public.partials.gallery')
    @include('public.partials.reservation')
    @include('public.partials.location')
@endsection
