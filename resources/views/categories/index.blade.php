<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Kategori</title></head><body>
<h1>Kategori</h1>@if (session('status'))<p>{{ session('status') }}</p>@endif
<a href="{{ route('categories.create') }}">Tambah kategori</a>
<ul>@foreach ($categories as $category)<li><a href="{{ route('categories.show', $category) }}">{{ $category->name }}</a> <a href="{{ route('categories.edit', $category) }}">Ubah</a>
<form method="POST" action="{{ route('categories.destroy', $category) }}" style="display:inline">@csrf @method('DELETE')<button>Hapus</button></form></li>@endforeach</ul>
{{ $categories->links() }}<a href="{{ route('dashboard') }}">Dashboard</a></body></html>
