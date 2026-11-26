<?php

namespace App\Exports;

use Carbon\CarbonInterface;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class SalesExport implements Export, WithMultipleSheets
{
    public function __construct(
        protected CarbonInterface $start,
        protected CarbonInterface $end,
        protected int|string|null $userId = null,
    ) {}

    /**
     * @return array<int, TransactionsSheet|TopProductsSheet>
     */
    public function sheets(): array
    {
        return [
            new TransactionsSheet($this->start, $this->end, $this->userId),
            new TopProductsSheet($this->start, $this->end, $this->userId),
        ];
    }
}
