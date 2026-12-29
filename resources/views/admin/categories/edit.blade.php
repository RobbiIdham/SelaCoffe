@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('eyebrow', 'Manajemen Menu')
@section('heading', 'Edit Kategori: '.$category->name)

@section('content')
    @include('admin.categories._form')
@endsection
