<?php

namespace App\Http\Controllers;

use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $income = $this->total('income');
        $expense = $this->total('expense');
        $balance = $income - $expense;

        // Data grafik: 6 bulan terakhir
        $start = now()->startOfMonth()->subMonths(5);

        $rows = Transaction::with('category')
            ->whereDate('transaction_date', '>=', $start)
            ->get();

        $labels = [];
        $incomeData = [];
        $expenseData = [];

        for ($i = 0; $i < 6; $i++) {
            $month = $start->copy()->addMonths($i);

            $monthRows = $rows->filter(
                fn ($t) => $t->transaction_date->format('Y-m') === $month->format('Y-m')
            );

            $labels[] = $month->locale('id')->translatedFormat('M Y');
            $incomeData[] = $monthRows->where('category.type', 'income')->sum('amount');
            $expenseData[] = $monthRows->where('category.type', 'expense')->sum('amount');
        }

        $latest = Transaction::with('category')
            ->latest('transaction_date')
            ->latest('id')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'income', 'expense', 'balance', 'labels', 'incomeData', 'expenseData', 'latest'
        ));
    }

    private function total(string $type): float
    {
        return (float) Transaction::whereHas('category', fn ($q) => $q->where('type', $type))
            ->sum('amount');
    }
}