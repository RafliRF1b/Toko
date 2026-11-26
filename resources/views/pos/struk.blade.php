<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Struk Transaksi</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-md px-4 sm:px-6">
            <x-card>
                <p class="text-center font-semibold">POS Barokah Mart</p>
                <p class="mb-3 text-center text-xs text-gray-500">{{ $transaction->invoice_number }}</p>
                <p class="mb-3 text-xs text-gray-500">
                    {{ $transaction->created_at->format('d M Y H:i') }} &middot; Kasir: {{ $transaction->user->name }}
                </p>

                <hr class="mb-3">

                @foreach ($transaction->details as $detail)
                    <div class="mb-1 flex justify-between text-sm">
                        <span>{{ $detail->product->name }} x{{ $detail->qty }}</span>
                        <span>Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach

                <hr class="my-3">

                <div class="flex justify-between font-semibold">
                    <span>Total</span>
                    <span>Rp{{ number_format($transaction->total, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span>Bayar</span>
                    <span>Rp{{ number_format($transaction->pay, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span>Kembali</span>
                    <span>Rp{{ number_format($transaction->change, 0, ',', '.') }}</span>
                </div>

                <button
                    type="button"
                    onclick="window.print()"
                    class="mt-4 block w-full rounded-md bg-gray-700 py-2 text-white print:hidden"
                >
                    Cetak Struk
                </button>
                <a
                    href="{{ route('pos.index') }}"
                    class="mt-2 block rounded-md bg-indigo-600 py-2 text-center text-white print:hidden"
                >
                    Transaksi Baru
                </a>
            </x-card>
        </div>
    </div>
</x-app-layout>
