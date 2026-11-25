@extends('admin.layout')
@section('title','Tambah Kategori')
@section('heading','Tambah kategori')
@section('content')
<div class="admin-page-head"><div><h1>Tambah kategori</h1><p>Buat kategori untuk mengelompokkan aplikasi di portal.</p></div></div>
<form method="POST" action="{{ route('admin.categories.store') }}">@csrf @include('admin.categories._form',['submitLabel'=>'Simpan kategori'])</form>
@endsection
