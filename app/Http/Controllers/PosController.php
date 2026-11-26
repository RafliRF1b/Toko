<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePosRequest;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PosController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get(['id', 'code', 'name', 'price', 'stock', 'unit']);

        return view('pos.index', compact('products'));
    }

    public function store(StorePosRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $userId = $request->user()?->getAuthIdentifier();

        $transaction = DB::transaction(function () use ($validated, $userId): Transaction {
            $total = 0;
            $details = [];

            foreach ($validated['items'] as $item) {
                $product = Product::query()->lockForUpdate()->findOrFail($item['product_id']);

                if ($product->stock < $item['qty']) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->name} tidak mencukupi.",
                    ]);
                }

                $subtotal = $product->price * $item['qty'];
                $total += $subtotal;

                $details[] = [
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ];

                $product->decrement('stock', $item['qty']);
            }

            if ($validated['pay'] < $total) {
                throw ValidationException::withMessages([
                    'pay' => 'Nominal bayar kurang dari total belanja.',
                ]);
            }

            $invoiceNumber = 'INV-'.now()->format('Ymd').'-'.str_pad(
                (string) (Transaction::whereDate('created_at', now())->count() + 1),
                4,
                '0',
                STR_PAD_LEFT,
            );

            $transaction = Transaction::create([
                'invoice_number' => $invoiceNumber,
                'user_id' => $userId,
                'total' => $total,
                'pay' => $validated['pay'],
                'change' => $validated['pay'] - $total,
            ]);

            $transaction->details()->createMany($details);

            return $transaction;
        });

        return redirect()
            ->route('pos.struk', $transaction)
            ->with('success', 'Transaksi berhasil disimpan.');
    }

    public function struk(Transaction $transaction): View
    {
        $transaction->load('details.product', 'user');

        return view('pos.struk', compact('transaction'));
    }

    public function riwayat(Request $request): View
    {
        $userId = $request->user()?->getAuthIdentifier();
        $transactions = Transaction::where('user_id', $userId)
            ->latest()
            ->paginate(10);

        return view('pos.riwayat', compact('transactions'));
    }
}
