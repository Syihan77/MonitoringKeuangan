<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        [$query, $period] = $this->filteredQuery($request);

        $totalIncome = (float) (clone $query)->ofType(Transaction::TYPE_INCOME)->sum('amount');
        $totalExpense = (float) (clone $query)->ofType(Transaction::TYPE_EXPENSE)->sum('amount');
        $incomeCount = (clone $query)->ofType(Transaction::TYPE_INCOME)->count();
        $expenseCount = (clone $query)->ofType(Transaction::TYPE_EXPENSE)->count();
        $balance = $totalIncome - $totalExpense;

        [$from, $until] = $this->periodRange($period);

        $breakdown = Transaction::query()
            ->select('category_id', DB::raw('SUM(amount) as total'))
            ->where('user_id', $request->user()->id)
            ->ofType(Transaction::TYPE_EXPENSE)
            ->betweenDates($from, $until)
            ->with('category')
            ->groupBy('category_id')
            ->orderByDesc('total')
            ->get()
            ->map(function (Transaction $transaction) use ($totalExpense) {
                $total = (float) $transaction->total;

                return [
                    'name' => $transaction->category?->name ?? 'Lainnya',
                    'total' => $total,
                    'percent' => $totalExpense > 0 ? round(($total / $totalExpense) * 100, 1) : 0.0,
                ];
            });

        $monthly = $this->monthlyChart((int) $request->user()->id);
        $maxMonthly = max($monthly->pluck('income')->max() ?? 0, $monthly->pluck('expense')->max() ?? 0, 1);
        $monthly = $monthly->map(function (array $row) use ($maxMonthly) {
            $row['income_height'] = (int) round(($row['income'] / $maxMonthly) * 100);
            $row['expense_height'] = (int) round(($row['expense'] / $maxMonthly) * 100);

            return $row;
        });

        return view('reports.index', [
            'period' => $period,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'balance' => $balance,
            'incomeCount' => $incomeCount,
            'expenseCount' => $expenseCount,
            'breakdown' => $breakdown,
            'monthly' => $monthly,
            'metrics' => $this->metrics($request, $totalIncome, $totalExpense, $balance),
        ]);
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        [$query, $period] = $this->filteredQuery($request);

        $transactions = (clone $query)
            ->with('category')
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        return response()->streamDownload(function () use ($transactions) {
            $out = fopen('php://output', 'w');

            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM agar terbaca Excel
            fputcsv($out, ['Tanggal', 'Deskripsi', 'Kategori', 'Tipe', 'Jumlah (Rp)', 'Catatan', 'Status']);

            foreach ($transactions as $transaction) {
                fputcsv($out, [
                    $transaction->date instanceof \DateTimeInterface ? $transaction->date->format('Y-m-d') : $transaction->date,
                    $this->escapeCsvCell($transaction->description),
                    $this->escapeCsvCell($transaction->category?->name ?? 'Lainnya'),
                    $transaction->type === Transaction::TYPE_INCOME ? 'Pemasukan' : 'Pengeluaran',
                    (float) $transaction->amount,
                    $this->escapeCsvCell($transaction->notes ?? ''),
                    $transaction->status === Transaction::STATUS_PENDING ? 'Pending' : 'Terselesaikan',
                ]);
            }

            fclose($out);
        }, 'laporan-transaksi-'.$period.'-'.now()->format('Ymd').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportPdf(Request $request)
    {
        [$query, $period] = $this->filteredQuery($request);

        $transactions = (clone $query)
            ->with('category')
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        $pdf = Pdf::loadView('reports.pdf', [
            'transactions' => $transactions,
            'periodLabel' => $this->periodLabel($period),
            'totalIncome' => (float) (clone $query)->ofType(Transaction::TYPE_INCOME)->sum('amount'),
            'totalExpense' => (float) (clone $query)->ofType(Transaction::TYPE_EXPENSE)->sum('amount'),
            'generatedAt' => now()->translatedFormat('d F Y H:i'),
            'user' => $request->user(),
        ]);

        return $pdf->download('laporan-transaksi-'.$period.'-'.now()->format('Ymd').'.pdf');
    }

    /**
     * Netralkan formula injection: sel teks yang diawali karakter pemicu
     * formula spreadsheet (=, +, -, @, tab, CR) diberi awalan apostrof.
     */
    private function escapeCsvCell(string $value): string
    {
        if ($value !== '' && str_contains("=+-@\t\r", $value[0])) {
            return "'".$value;
        }

        return $value;
    }

    /**
     * @return array{0: Builder, 1: string}
     */
    private function filteredQuery(Request $request): array
    {
        $period = $request->query('period', 'all');

        if (! in_array($period, ['all', 'this_month', 'last_30'], true)) {
            $period = 'all';
        }

        $query = Transaction::query()
            ->where('user_id', $request->user()->id);

        return match ($period) {
            'this_month' => [$query->betweenDates(now()->startOfMonth(), now()->endOfMonth()), $period],
            'last_30' => [$query->betweenDates(now()->subDays(29)->startOfDay(), now()->endOfDay()), $period],
            default => [$query, $period],
        };
    }

    /**
     * @return array{0: Carbon|null, 1: Carbon|null}
     */
    private function periodRange(string $period): array
    {
        return match ($period) {
            'this_month' => [now()->startOfMonth(), now()->endOfMonth()],
            'last_30' => [now()->subDays(29)->startOfDay(), now()->endOfDay()],
            default => [null, null],
        };
    }

    private function periodLabel(string $period): string
    {
        return match ($period) {
            'this_month' => 'Bulan Ini ('.now()->translatedFormat('F Y').')',
            'last_30' => '30 Hari Terakhir',
            default => 'Semua Periode',
        };
    }

    private function monthlyChart(int $userId): Collection
    {
        return collect(range(5, 0))->map(function (int $monthsAgo) use ($userId) {
            $start = Carbon::now()->subMonths($monthsAgo)->startOfMonth();
            $end = Carbon::now()->subMonths($monthsAgo)->endOfMonth();

            $base = Transaction::query()->where('user_id', $userId)->betweenDates($start, $end);

            return [
                'label' => $start->translatedFormat('F'),
                'income' => (float) (clone $base)->ofType(Transaction::TYPE_INCOME)->sum('amount'),
                'expense' => (float) (clone $base)->ofType(Transaction::TYPE_EXPENSE)->sum('amount'),
            ];
        });
    }

    private function metrics(Request $request, float $totalIncome, float $totalExpense, float $balance): array
    {
        $userId = $request->user()->id;

        $incomeThisMonth = (float) Transaction::query()
            ->where('user_id', $userId)
            ->ofType(Transaction::TYPE_INCOME)
            ->betweenDates(now()->startOfMonth(), now()->endOfMonth())
            ->sum('amount');

        $incomeLastMonth = (float) Transaction::query()
            ->where('user_id', $userId)
            ->ofType(Transaction::TYPE_INCOME)
            ->betweenDates(
                now()->subMonthNoOverflow()->startOfMonth(),
                now()->subMonthNoOverflow()->endOfMonth(),
            )
            ->sum('amount');

        $profitMargin = $totalIncome > 0 ? ($balance / $totalIncome) * 100 : 0.0;
        $costRatio = $totalIncome > 0 ? ($totalExpense / $totalIncome) * 100 : 0.0;
        $growth = $incomeLastMonth > 0
            ? (($incomeThisMonth - $incomeLastMonth) / $incomeLastMonth) * 100
            : null;

        return [
            [
                'label' => 'Profit Margin',
                'value' => number_format($profitMargin, 1, ',', '.').'%',
                'change' => null,
                'status' => $profitMargin >= 20 ? 'Excellent' : ($profitMargin >= 0 ? 'Cukup' : 'Merugi'),
                'status_class' => $profitMargin >= 20
                    ? 'bg-cash-soft text-cash'
                    : ($profitMargin >= 0 ? 'bg-warn-soft text-warn' : 'bg-expense-soft text-expense'),
            ],
            [
                'label' => 'Operating Cost Ratio',
                'value' => number_format($costRatio, 1, ',', '.').'%',
                'change' => null,
                'status' => $costRatio <= 60 ? 'Efficient' : ($costRatio <= 80 ? 'Caution' : 'Tinggi'),
                'status_class' => $costRatio <= 60
                    ? 'bg-cash-soft text-cash'
                    : ($costRatio <= 80 ? 'bg-warn-soft text-warn' : 'bg-expense-soft text-expense'),
            ],
            [
                'label' => 'Monthly Growth (Pemasukan)',
                'value' => $growth === null ? '—' : number_format($growth, 1, ',', '.').'%',
                'change' => $growth === null
                    ? 'belum ada data bulan lalu'
                    : ($growth >= 0 ? 'membanding bulan sebelumnya' : 'menurun dari bulan sebelumnya'),
                'status' => $growth === null ? 'N/A' : ($growth >= 0 ? 'Stable' : 'Menurun'),
                'status_class' => $growth === null
                    ? 'bg-raised text-muted'
                    : ($growth >= 0 ? 'bg-cash-soft text-cash' : 'bg-expense-soft text-expense'),
            ],
        ];
    }
}
