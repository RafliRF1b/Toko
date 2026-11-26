<?php

namespace App\Exports;

use App\Models\TransactionDetail;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class TopProductsSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    public function __construct(
        protected CarbonInterface $start,
        protected CarbonInterface $end,
        protected int|string|null $userId = null,
    ) {}

    /**
     * @return Collection<int, TransactionDetail>
     */
    public function collection(): Collection
    {
        return TransactionDetail::query()
            ->join('transactions', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->join('products', 'products.id', '=', 'transaction_details.product_id')
            ->whereBetween('transactions.created_at', [$this->start, $this->end])
            ->when(
                $this->userId !== null,
                fn ($query) => $query->where('transactions.user_id', $this->userId),
            )
            ->groupBy('products.id', 'products.name')
            ->selectRaw(
                'products.name as product_name,
                 SUM(transaction_details.qty) as total_qty,
                 SUM(transaction_details.subtotal) as total_omzet',
            )
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return ['Nama Produk', 'Total Terjual (Qty)', 'Total Omzet'];
    }

    /**
     * @param  TransactionDetail  $row
     * @return array<int, mixed>
     */
    public function map(mixed $row): array
    {
        return [
            $row->getAttribute('product_name'),
            $row->getAttribute('total_qty'),
            $row->getAttribute('total_omzet'),
        ];
    }

    public function title(): string
    {
        return 'Produk Terlaris';
    }
}
