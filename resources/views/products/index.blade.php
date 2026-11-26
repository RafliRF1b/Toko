<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Produk</title></head><body>
<h1>Produk</h1>@if (session('status'))<p>{{ session('status') }}</p>@endif
<a href="{{ route('products.create') }}">Tambah produk</a><table><thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead><tbody>
@foreach ($products as $product)<tr><td>{{ $product->code }}</td><td><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></td><td>{{ $product->category->name }}</td><td>Rp {{ number_format($product->price, 0, ',', '.') }}</td><td>{{ $product->stock }}</td><td><a href="{{ route('products.edit', $product) }}">Ubah</a><form method="POST" action="{{ route('products.destroy', $product) }}" style="display:inline">@csrf @method('DELETE')<button>Hapus</button></form></td></tr>@endforeach
</tbody></table>{{ $products->links() }}<a href="{{ route('dashboard') }}">Dashboard</a></body></html>
