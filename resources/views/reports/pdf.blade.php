<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi - MonitoringKeuangan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; }
        h1 { font-size: 20px; margin: 0 0 4px; }
        .muted { color: #6b7280; font-size: 11px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th, td { border: 1px solid #d1d5db; padding: 6px 8px; text-align: left; }
        th { background: #f3f4f6; }
        .num { text-align: right; }
        .income { color: #059669; }
        .expense { color: #dc2626; }
        .summary td { font-weight: bold; }
    </style>
</head>
<body>
    <h1>Laporan Transaksi — MonitoringKeuangan</h1>
    <div class="muted">
        Periode: {{ $periodLabel }}<br>
        Dicetak oleh: {{ $user->name }} ({{ $user->email }}) pada {{ $generatedAt }}
    </div>

    <table class="summary">
        <tr><td>Total Pemasukan</td><td class="num income">Rp {{ number_format($totalIncome, 0, ',', '.') }}</td></tr>
        <tr><td>Total Pengeluaran</td><td class="num expense">Rp {{ number_format($totalExpense, 0, ',', '.') }}</td></tr>
        <tr><td>Saldo Bersih</td><td class="num">Rp {{ number_format($totalIncome - $totalExpense, 0, ',', '.') }}</td></tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Deskripsi</th>
                <th>Kategori</th>
                <th>Tipe</th>
                <th class="num">Jumlah (Rp)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->date->format('Y-m-d') }}</td>
                    <td>{{ $transaction->description }}</td>
                    <td>{{ $transaction->category?->name ?? 'Lainnya' }}</td>
                    <td class="{{ $transaction->isIncome() ? 'income' : 'expense' }}">{{ $transaction->isIncome() ? 'Pemasukan' : 'Pengeluaran' }}</td>
                    <td class="num {{ $transaction->isIncome() ? 'income' : 'expense' }}">{{ $transaction->isIncome() ? '+' : '-' }} {{ number_format((float) $transaction->amount, 0, ',', '.') }}</td>
                    <td>{{ $transaction->status === 'pending' ? 'Pending' : 'Terselesaikan' }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Tidak ada transaksi pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
