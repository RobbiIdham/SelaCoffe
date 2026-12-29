@extends('layouts.admin')

@section('title', 'Edit Menu')
@section('eyebrow', 'Manajemen Menu')
@section('heading', 'Edit Menu: '.$menuItem->name)

@section('content')
    @include('admin.menu._form')
@endsection
