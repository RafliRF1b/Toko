<?php

namespace App\Exports;

use App\Models\Transaction;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class TransactionsSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    public function __construct(
        protected CarbonInterface $start,
        protected CarbonInterface $end,
        protected int|string|null $userId = null,
    ) {}

    /**
     * @return Collection<int, Transaction>
     */
    public function collection(): Collection
    {
        return Transaction::query()
            ->with('user')
            ->whereBetween('created_at', [$this->start, $this->end])
            ->when(
                $this->userId !== null,
                fn ($query) => $query->where('user_id', $this->userId),
            )
            ->latest()
            ->get();
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return ['No. Invoice', 'Tanggal', 'Kasir', 'Total', 'Bayar', 'Kembalian'];
    }

    /**
     * @param  Transaction  $transaction
     * @return array<int, mixed>
     */
    public function map(mixed $transaction): array
    {
        return [
            $transaction->invoice_number,
            $transaction->created_at->format('d-m-Y H:i'),
            $transaction->user?->name ?? '-',
            $transaction->total,
            $transaction->pay,
            $transaction->change,
        ];
    }

    public function title(): string
    {
        return 'Transaksi';
    }
}
