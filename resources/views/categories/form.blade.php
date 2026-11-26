<!doctype html><html lang="id"><head><meta charset="utf-8"><title>{{ $category->exists ? 'Ubah' : 'Tambah' }} kategori</title></head><body>
<h1>{{ $category->exists ? 'Ubah' : 'Tambah' }} kategori</h1>
<form method="POST" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}">@csrf @if ($category->exists) @method('PUT') @endif
<label>Nama <input name="name" value="{{ old('name', $category->name) }}" required></label>@error('name')<p>{{ $message }}</p>@enderror
<label>Deskripsi <textarea name="description">{{ old('description', $category->description) }}</textarea></label>@error('description')<p>{{ $message }}</p>@enderror
<button>Simpan</button></form><a href="{{ route('categories.index') }}">Kembali</a></body></html>
