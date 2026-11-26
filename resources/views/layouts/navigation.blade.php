<nav class="print:hidden bg-white border-b border-gray-200">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center gap-6">
                <a
                    href="{{ route('dashboard') }}"
                    class="font-semibold {{ request()->routeIs('dashboard') ? 'text-indigo-600' : 'text-gray-700' }}"
                >
                    Dashboard
                </a>

                @if (auth()->user()?->role === 'admin')
                    <a
                        href="{{ route('categories.index') }}"
                        class="{{ request()->routeIs('categories.*') ? 'text-indigo-600' : 'text-gray-500' }}"
                    >
                        Kategori
                    </a>
                    <a
                        href="{{ route('products.index') }}"
                        class="{{ request()->routeIs('products.*') ? 'text-indigo-600' : 'text-gray-500' }}"
                    >
                        Produk
                    </a>
                    <a
                        href="{{ route('report.sales') }}"
                        class="{{ request()->routeIs('report.sales') ? 'text-indigo-600' : 'text-gray-500' }}"
                    >
                        Laporan
                    </a>
                    <a
                        href="{{ route('users.index') }}"
                        class="{{ request()->routeIs('users.*') ? 'text-indigo-600' : 'text-gray-500' }}"
                    >
                        Pengguna
                    </a>
                @endif

                <a
                    href="{{ route('pos.index') }}"
                    class="{{ request()->routeIs('pos.*') ? 'text-indigo-600' : 'text-gray-500' }}"
                >
                    Transaksi
                </a>
                @if (auth()->user()->role === 'kasir')
    <a href="{{ route('pos.history') }}"
       class="{{ request()->routeIs('pos.history') ? 'text-indigo-600' : 'text-gray-500' }}">
        Riwayat Transaksi Saya
    </a>
@endif
            </div>

            <div class="flex items-center gap-4 text-sm">
                <span class="text-gray-600">{{ auth()->user()?->name ?? 'Pengguna' }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-gray-500 hover:text-red-600">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
