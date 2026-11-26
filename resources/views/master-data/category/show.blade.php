<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Detail Kategori</h2>
            <a href="{{ route('categories.index') }}" class="text-sm text-gray-600">&larr; Kembali</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <x-card>
                <h3 class="text-lg font-semibold">{{ $category->name }}</h3>
                <p class="text-sm text-gray-500 mb-4">{{ $category->description ?? 'Tidak ada deskripsi.' }}</p>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-gray-50 rounded-md p-4 text-center">
                        <p class="text-xs text-gray-500">Jumlah Produk</p>
                        <p class="text-lg font-semibold">{{ $products->count() }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-md p-4 text-center">
                        <p class="text-xs text-gray-500">Total Stok</p>
                        <p class="text-lg font-semibold">{{ $totalStok }}</p>
                    </div>
                </div>

                <h4 class="font-medium mb-2">Daftar Produk</h4>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr>
                            <th class="px-3 py-2 text-left">Kode</th>
                            <th class="px-3 py-2 text-left">Nama Produk</th>
                            <th class="px-3 py-2 text-right">Harga</th>
                            <th class="px-3 py-2 text-center">Stok</th>
                            <th class="px-3 py-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($products as $product)
                            <tr>
                                <td class="px-3 py-2">{{ $product->code }}</td>
                                <td class="px-3 py-2">{{ $product->name }}</td>
                                <td class="px-3 py-2 text-right">Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="px-3 py-2 text-center">{{ $product->stock }} {{ $product->unit }}</td>
                                <td class="px-3 py-2 text-center">
                                    <a href="{{ route('products.show', $product) }}" class="text-gray-600">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-3 py-4 text-center text-gray-500">
                                    Belum ada produk di kategori ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <h4 class="font-medium mt-8 mb-2">5 Hari dengan Penjualan Tertinggi</h4>
<table class="min-w-full divide-y divide-gray-200 text-sm">
    <thead>
        <tr>
            <th class="px-3 py-2 text-left">Peringkat</th>
            <th class="px-3 py-2 text-left">Tanggal</th>
            <th class="px-3 py-2 text-right">Qty Terjual</th>
            <th class="px-3 py-2 text-right">Omzet</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-gray-100">
        @forelse ($penjualanPerHari as $hari)
            <tr>
                <td class="px-3 py-2">{{ $loop->iteration }}</td>
                <td class="px-3 py-2">{{ \Carbon\Carbon::parse($hari->tanggal)->format('d M Y') }}</td>
                <td class="px-3 py-2 text-right">{{ $hari->total_qty }} {{ $product->unit }}</td>
                <td class="px-3 py-2 text-right">Rp{{ number_format($hari->total_omzet, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="px-3 py-4 text-center text-gray-500">Belum pernah terjual.</td>
            </tr>
        @endforelse
    </tbody>
</table>
            </x-card>
        </div>
    </div>
</x-app-layout>