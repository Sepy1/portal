@extends('admin.layout')
@section('title','Manajemen Kategori')
@section('heading','Manajemen kategori')
@section('content')
<div class="admin-page-head"><div><h1>Manajemen kategori</h1><p>Kelola kategori yang tersedia untuk aplikasi portal.</p></div><a class="primary-button" href="{{ route('admin.categories.create') }}">Tambah kategori</a></div>
@if($errors->has('category'))<div class="validation-box">{{ $errors->first('category') }}</div>@endif
<div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Kategori</th><th>Aplikasi</th><th></th></tr></thead><tbody>@forelse($categories as $category)<tr><td><strong>{{ $category->name }}</strong></td><td>{{ $category->applications_count }}</td><td><div class="row-actions"><a href="{{ route('admin.categories.edit',$category) }}">Edit</a>@if((int) $category->applications_count === 0)<form method="POST" action="{{ route('admin.categories.destroy',$category) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button type="submit">Hapus</button></form>@else<span title="Kategori sedang digunakan">Digunakan</span>@endif</div></td></tr>@empty<tr><td colspan="3" class="empty-table">Belum ada kategori.</td></tr>@endforelse</tbody></table></div>{{ $categories->links() }}
@endsection
