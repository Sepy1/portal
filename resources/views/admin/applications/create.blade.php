@extends('admin.layout')
@section('title','Tambah Aplikasi')
@section('heading','Tambah aplikasi')
@section('content')<div class="admin-page-head"><div><h1>Tambah aplikasi</h1><p>Masukkan informasi aplikasi yang akan ditampilkan.</p></div></div><form method="POST" action="{{ route('admin.applications.store') }}" enctype="multipart/form-data">@csrf @include('admin.applications._form',['submitLabel'=>'Simpan aplikasi'])</form>@endsection
