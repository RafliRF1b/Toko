<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Riwayat Transaksi Saya</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-card>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left border-b">
                            <th class="py-2">Invoice</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Bayar</th>
                            <th>Kembali</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $trx)
                            <tr class="border-b">
                                <td class="py-2">{{ $trx->invoice_number }}</td>
                                <td>{{ $trx->created_at->format('d M Y H:i') }}</td>
                                <td>Rp{{ number_format($trx->total, 0, ',', '.') }}</td>
                                <td>Rp{{ number_format($trx->pay, 0, ',', '.') }}</td>
                                <td>Rp{{ number_format($trx->change, 0, ',', '.') }}</td>
                                <td><a href="{{ route('pos.struk', $trx) }}" class="text-indigo-600">Lihat struk</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-4 text-center text-gray-500">Belum ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">{{ $transactions->links() }}</div>
            </x-card>
        </div>
    </div>
</x-app-layout>