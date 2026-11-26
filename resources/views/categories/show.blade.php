<!doctype html><html lang="id"><head><meta charset="utf-8"><title>{{ $category->name }}</title></head><body>
<h1>{{ $category->name }}</h1><p>{{ $category->description }}</p><h2>Produk</h2><ul>@forelse ($category->products as $product)<li>{{ $product->name }}</li>@empty<li>Belum ada produk.</li>@endforelse</ul><a href="{{ route('categories.index') }}">Kembali</a></body></html>
