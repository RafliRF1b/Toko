<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-xl font-semibold text-gray-800">Data Produk</h2>
            <a href="{{ route('products.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700">
                + Tambah Produk
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <x-card>
            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-100 p-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @php
                $batasMenipis = config('inventory.low_stock_threshold');
            @endphp
            <form method="GET" action="{{ route('products.index') }}" class="flex flex-wrap gap-3 mb-4">

        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari nama atau kode produk..."
               class="flex-1 min-w-[200px] rounded-md border-gray-300 shadow-sm">

        <select name="category_id" class="rounded-md border-gray-300">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        {{-- LATIHAN 1: filter status stok --}}
        <select name="stock_status" class="rounded-md border-gray-300">
            <option value="">Semua Stok</option>
            <option value="menipis" @selected(request('stock_status') === 'menipis')>Menipis</option>
            <option value="habis" @selected(request('stock_status') === 'habis')>Habis</option>
        </select>

        {{-- LATIHAN 2: jumlah data per halaman --}}
        <select name="per_page" class="rounded-md border-gray-300" onchange="this.form.submit()">
            @foreach ([10, 25, 50] as $size)
                <option value="{{ $size }}" @selected((int) request('per_page', 10) === $size)>
                    {{ $size }} / halaman
                </option>
            @endforeach
        </select>

        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md">Cari</button>
        <a href="{{ route('products.index') }}" class="px-4 py-2 text-gray-500">Reset</a>
    </form>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Kode</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Nama Produk</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Kategori</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500">Harga</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Stok</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500">Nilai Stok</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse ($products as $product)
                            <tr class="@if ($product->stock == 0) bg-red-50 @elseif ($product->stock < $batasMenipis) bg-yellow-50 @endif">
                                <td class="px-4 py-3 text-sm">{{ $product->code }}</td>
                                <td class="px-4 py-3 text-sm">{{ $product->name }}</td>
                                <td class="px-4 py-3 text-sm">{{ $product->category->name }}</td>
                                <td class="px-4 py-3 text-right text-sm">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-center text-sm">
                                    <div class="flex flex-col items-center gap-1">
                                        <span>{{ $product->stock }} {{ $product->unit }}</span>
                                        <x-badge :stock="$product->stock" />
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-right text-sm">
                                    Rp {{ number_format($product->stock * $product->price, 0, ',', '.') }}
                                </td>
                                <td class="space-x-2 px-4 py-3 text-center text-sm">
                                    <a href="{{ route('products.show', $product) }}" class="text-gray-600">Detail</a> 
                                    <a href="{{ route('products.edit', $product) }}" class="text-indigo-600 hover:text-indigo-800">Ubah</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk {{ $product->name }}?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada data produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $products->links() }}
            </div>
        </x-card>
    </div>
</x-app-layout>
