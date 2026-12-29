@extends('layouts.admin')

@section('title', 'Edit Promo')
@section('eyebrow', 'Konten')
@section('heading', 'Edit Promo: '.$promotion->title)

@section('content')
    @include('admin.promotions._form')
@endsection
