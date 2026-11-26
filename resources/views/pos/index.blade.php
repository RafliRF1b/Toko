<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Transaksi Penjualan</h2>
    </x-slot>

    <div class="py-8" x-data="posCart({{ Illuminate\Support\Js::from($products) }})">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-6 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
            <div class="lg:col-span-2">
                <x-card>
                    <input
                        type="text"
                        x-model="keyword"
                        placeholder="Cari nama atau kode produk..."
                        class="mb-4 w-full rounded-md border-gray-300"
                    >

                    <div class="grid max-h-[420px] grid-cols-2 gap-3 overflow-y-auto sm:grid-cols-3">
                        <template x-for="product in filteredProducts()" :key="product.id">
                            <button
                                type="button"
                                @click="addItem(product)"
                                class="rounded-md border p-3 text-left hover:bg-indigo-50"
                            >
                                <p class="text-sm font-medium" x-text="product.name"></p>
                                <p class="text-xs text-gray-500" x-text="'Stok: ' + product.stock"></p>
                                <p class="text-sm font-semibold text-indigo-600" x-text="formatRupiah(product.price)"></p>
                            </button>
                        </template>
                    </div>
                </x-card>
            </div>

            <div>
                <x-card>
                    <h3 class="mb-3 font-semibold">Keranjang</h3>

                    <form action="{{ route('pos.store') }}" method="POST">
                        @csrf

                        @if ($errors->any())
                            <ul class="mb-3 space-y-1 text-sm text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        @endif

                        <template x-for="(item, index) in cart" :key="item.id">
                            <div class="mb-2 flex items-center justify-between gap-2 text-sm">
                                <div>
                                    <p x-text="item.name"></p>
                                    <p class="text-xs text-gray-500" x-text="formatRupiah(item.price) + ' x'"></p>
                                </div>
                                <input
                                    type="number"
                                    min="1"
                                    :max="item.stock"
                                    x-model.number="item.qty"
                                    @input="clampQty(item)"
                                    class="w-16 rounded-md border-gray-300 text-center"
                                >
                                <button type="button" @click="removeItem(index)" class="ml-2 text-red-500">&times;</button>
                                <input type="hidden" :name="'items[' + index + '][product_id]'" :value="item.id">
                                <input type="hidden" :name="'items[' + index + '][qty]'" :value="item.qty">
                            </div>
                        </template>

                        <div class="mt-3 space-y-1 border-t pt-3">
                            <div class="flex justify-between font-semibold">
                                <span>Total</span>
                                <span x-text="formatRupiah(total())"></span>
                            </div>
                            <label for="pay" class="mt-2 block text-sm">Bayar</label>
                            <input
                                id="pay"
                                type="number"
                                name="pay"
                                x-model.number="pay"
                                min="0"
                                class="w-full rounded-md border-gray-300"
                            >
                            <div class="mt-1 flex justify-between text-sm">
                                <span>Kembalian</span>
                                <span x-text="formatRupiah(change())"></span>
                            </div>
                        </div>

                        <button
                            type="submit"
                            :disabled="cart.length === 0 || pay < total()"
                            class="mt-4 w-full rounded-md bg-indigo-600 py-2 text-white disabled:opacity-50"
                        >
                            Simpan Transaksi
                        </button>
                    </form>
                </x-card>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function posCart(products) {
                return {
                    products: products,
                    cart: [],
                    keyword: '',
                    pay: 0,
                    filteredProducts() {
                        if (!this.keyword) {
                            return this.products;
                        }

                        const keyword = this.keyword.toLowerCase();

                        return this.products.filter((product) =>
                            product.name.toLowerCase().includes(keyword)
                            || product.code.toLowerCase().includes(keyword)
                        );
                    },
                    addItem(product) {
                        const existingItem = this.cart.find((item) => item.id === product.id);

                        if (existingItem) {
                            if (existingItem.qty < product.stock) {
                                existingItem.qty++;
                            }

                            return;
                        }

                        this.cart.push({ ...product, qty: 1 });
                    },
                    clampQty(item) {
                        if (item.qty < 1) {
                            item.qty = 1;
                        }

                        if (item.qty > item.stock) {
                            item.qty = item.stock;
                        }
                    },
                    removeItem(index) {
                        this.cart.splice(index, 1);
                    },
                    total() {
                        return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
                    },
                    change() {
                        return Math.max(this.pay - this.total(), 0);
                    },
                    formatRupiah(value) {
                        return 'Rp' + Number(value || 0).toLocaleString('id-ID');
                    },
                };
            }
        </script>
    @endpush
</x-app-layout>
