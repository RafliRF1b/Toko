<?php

namespace App\Http\Controllers;

use App\Exports\SalesExport;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function sales(Request $request): View
    {
        $validated = $request->validate([
            'start' => ['nullable', 'date'],
            'end' => ['nullable', 'date', 'after_or_equal:start'],
            'kasir' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $start = isset($validated['start'])
            ? Carbon::parse($validated['start'])->startOfDay()
            : now()->subDays(6)->startOfDay();
        $end = isset($validated['end'])
            ? Carbon::parse($validated['end'])->endOfDay()
            : now()->endOfDay();
        $kasirId = $validated['kasir'] ?? null;

        $transactions = Transaction::query()
            ->with('user')
            ->whereBetween('created_at', [$start, $end])
            ->when($kasirId !== null, fn ($query) => $query->where('user_id', $kasirId))
            ->latest()
            ->get();

        $totalPenjualan = $transactions->sum('total');
        $jumlahTransaksi = $transactions->count();
        $kasirs = User::query()->where('role', 'kasir')->orderBy('name')->get(['id', 'name']);

        return view('reports.sales', compact(
            'transactions',
            'totalPenjualan',
            'jumlahTransaksi',
            'start',
            'end',
            'kasirs',
            'kasirId',
        ));
    }

    public function export(Request $request): BinaryFileResponse
    {
        $validated = $request->validate([
            'start' => ['nullable', 'date'],
            'end' => ['nullable', 'date', 'after_or_equal:start'],
            'kasir' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $start = isset($validated['start'])
            ? Carbon::parse($validated['start'])->startOfDay()
            : now()->subDays(6)->startOfDay();
        $end = isset($validated['end'])
            ? Carbon::parse($validated['end'])->endOfDay()
            : now()->endOfDay();
        $kasirId = $validated['kasir'] ?? null;

        $filename = 'laporan-penjualan-'.$start->format('Ymd').'-'.$end->format('Ymd').'.xlsx';

        return Excel::download(new SalesExport($start, $end, $kasirId), $filename);
    }
}
