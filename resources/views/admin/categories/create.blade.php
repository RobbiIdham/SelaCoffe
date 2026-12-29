@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('eyebrow', 'Manajemen Menu')
@section('heading', 'Tambah Kategori Menu')

@section('content')
    @include('admin.categories._form')
@endsection
