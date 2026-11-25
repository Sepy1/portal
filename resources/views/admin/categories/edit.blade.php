@extends('admin.layout')
@section('title','Edit Kategori')
@section('heading','Edit kategori')
@section('content')
<div class="admin-page-head"><div><h1>Edit kategori</h1><p>Perubahan nama akan diterapkan pada semua aplikasi dalam kategori ini.</p></div></div>
<form method="POST" action="{{ route('admin.categories.update',$category) }}">@csrf @method('PUT') @include('admin.categories._form',['submitLabel'=>'Simpan perubahan'])</form>
@endsection
