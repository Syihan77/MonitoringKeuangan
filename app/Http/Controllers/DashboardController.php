<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id;

        $currentStart = now()->startOfMonth();
        $currentEnd = now()->endOfMonth();
        $previousStart = now()->subMonthNoOverflow()->startOfMonth();
        $previousEnd = now()->subMonthNoOverflow()->endOfMonth();

        $sum = fn (string $type, Carbon $from, Carbon $until) => (float) Transaction::query()
            ->where('user_id', $userId)
            ->ofType($type)
            ->betweenDates($from, $until)
            ->sum('amount');

        $income = $sum(Transaction::TYPE_INCOME, $currentStart, $currentEnd);
        $expense = $sum(Transaction::TYPE_EXPENSE, $currentStart, $currentEnd);
        $incomePrevious = $sum(Transaction::TYPE_INCOME, $previousStart, $previousEnd);
        $expensePrevious = $sum(Transaction::TYPE_EXPENSE, $previousStart, $previousEnd);

        $balance = $income - $expense;
        $margin = $income > 0 ? ($balance / $income) * 100 : 0.0;

        $recentTransactions = Transaction::query()
            ->with('category')
            ->where('user_id', $userId)
            ->latest('date')
            ->latest('id')
            ->limit(10)
            ->get();

        $totalExpenseAll = (float) Transaction::query()
            ->where('user_id', $userId)
            ->ofType(Transaction::TYPE_EXPENSE)
            ->sum('amount');

        $topCategories = Transaction::query()
            ->select('category_id', DB::raw('SUM(amount) as total'))
            ->with('category')
            ->where('user_id', $userId)
            ->ofType(Transaction::TYPE_EXPENSE)
            ->groupBy('category_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->map(function (Transaction $transaction) use ($totalExpenseAll) {
                $total = (float) $transaction->total;

                return [
                    'name' => $transaction->category?->name ?? 'Lainnya',
                    'total' => $total,
                    'percent' => $totalExpenseAll > 0 ? round(($total / $totalExpenseAll) * 100, 1) : 0.0,
                ];
            });

        $monthly = $this->monthlyChart($userId);
        $maxMonthly = max($monthly->pluck('income')->max() ?? 0, $monthly->pluck('expense')->max() ?? 0, 1);

        return view('dashboard', [
            'totalIncome' => $income,
            'totalExpense' => $expense,
            'balance' => $balance,
            'margin' => $margin,
            'incomeChange' => $this->percentChange($income, $incomePrevious),
            'expenseChange' => $this->percentChange($expense, $expensePrevious),
            'balanceChange' => $this->percentChange($balance, $incomePrevious - $expensePrevious),
            'recentTransactions' => $recentTransactions,
            'topCategories' => $topCategories,
            'monthly' => $monthly->map(function (array $row) use ($maxMonthly) {
                $row['income_height'] = (int) round(($row['income'] / $maxMonthly) * 100);
                $row['expense_height'] = (int) round(($row['expense'] / $maxMonthly) * 100);

                return $row;
            }),
        ]);
    }

    private function monthlyChart(int $userId)
    {
        return collect(range(5, 0))->map(function (int $monthsAgo) use ($userId) {
            $start = now()->subMonths($monthsAgo)->startOfMonth();
            $end = now()->subMonths($monthsAgo)->endOfMonth();

            $base = Transaction::query()->where('user_id', $userId)->betweenDates($start, $end);

            return [
                'label' => $start->translatedFormat('M Y'),
                'income' => (float) (clone $base)->ofType(Transaction::TYPE_INCOME)->sum('amount'),
                'expense' => (float) (clone $base)->ofType(Transaction::TYPE_EXPENSE)->sum('amount'),
            ];
        });
    }

    private function percentChange(float $current, float $previous): ?float
    {
        if ($previous == 0.0) {
            return null;
        }

        return (($current - $previous) / abs($previous)) * 100;
    }
}
