@extends('admin.layout')
@section('title','Edit '.$application->name)
@section('heading','Edit aplikasi')
@section('content')<div class="admin-page-head"><div><h1>Edit {{ $application->name }}</h1><p>Perbarui informasi aplikasi internal.</p></div></div><form method="POST" action="{{ route('admin.applications.update',$application) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('admin.applications._form',['submitLabel'=>'Simpan perubahan'])</form>@if($application->distribution_channel === 'store') @include('admin.applications._versions') @endif @endsection
