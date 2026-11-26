<!doctype html><html lang="id"><head><meta charset="utf-8"><title>{{ $product->exists ? 'Ubah' : 'Tambah' }} produk</title></head><body>
<h1>{{ $product->exists ? 'Ubah' : 'Tambah' }} produk</h1><form method="POST" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">@csrf @if ($product->exists) @method('PUT') @endif
<label>Kategori <select name="category_id" required>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select></label>
<label>Kode <input name="code" value="{{ old('code', $product->code) }}" required></label><label>Nama <input name="name" value="{{ old('name', $product->name) }}" required></label>
<label>Satuan <input name="unit" value="{{ old('unit', $product->unit ?? 'pcs') }}" required></label><label>Harga <input type="number" min="0" name="price" value="{{ old('price', $product->price) }}" required></label>
<label>Stok <input type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required></label>@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
<button>Simpan</button></form><a href="{{ route('products.index') }}">Kembali</a></body></html>
