@extends('layouts.app')

@section('title', 'Laporan - MonitoringKeuangan')

@section('content')
<div class="mx-auto max-w-6xl space-y-6 px-4 py-8 sm:px-6 sm:py-10">
    <!-- Kepala halaman -->
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">Laporan</h1>
            <p class="mt-1 text-sm text-muted">Ringkasan keuangan Anda untuk periode terpilih.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <form method="GET" action="{{ route('reports.index') }}" class="flex items-center gap-2">
                <label for="period" class="text-sm font-medium text-muted">Periode</label>
                <select id="period" name="period" onchange="this.form.submit()" class="rounded-lg border border-hairline bg-surface px-3.5 py-2.5 text-sm text-ink focus:border-cash focus:outline-none focus:ring-2 focus:ring-cash/25">
                    <option value="all" @selected($period === 'all')>Semua periode</option>
                    <option value="this_month" @selected($period === 'this_month')>Bulan ini</option>
                    <option value="last_30" @selected($period === 'last_30')>30 hari terakhir</option>
                </select>
            </form>
            <a href="{{ route('reports.export.pdf', ['period' => $period]) }}" class="rounded-lg border border-hairline bg-surface px-4 py-2.5 text-sm font-semibold text-ink hover:bg-raised">Unduh PDF</a>
            <a href="{{ route('reports.export.excel', ['period' => $period]) }}" class="rounded-lg bg-cash px-4 py-2.5 text-sm font-semibold text-cash-ink hover:bg-cash-hover">Unduh Excel</a>
        </div>
    </div>

    <!-- Ringkasan periode -->
    <section aria-label="Ringkasan periode" class="rounded-xl border border-hairline bg-surface">
        <dl class="grid grid-cols-1 divide-y divide-hairline sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            <div class="p-5">
                <dt class="text-sm font-medium text-muted">Total pemasukan</dt>
                <dd class="mt-1 text-2xl font-bold tabular-nums text-cash">Rp {{ number_format($totalIncome, 0, ',', '.') }}</dd>
                <p class="mt-1 text-xs text-muted">{{ $incomeCount }} transaksi pemasukan</p>
            </div>
            <div class="p-5">
                <dt class="text-sm font-medium text-muted">Total pengeluaran</dt>
                <dd class="mt-1 text-2xl font-bold tabular-nums text-expense">Rp {{ number_format($totalExpense, 0, ',', '.') }}</dd>
                <p class="mt-1 text-xs text-muted">{{ $expenseCount }} transaksi pengeluaran</p>
            </div>
            <div class="p-5">
                <dt class="text-sm font-medium text-muted">Saldo bersih</dt>
                <dd class="mt-1 text-2xl font-bold tabular-nums text-ink">Rp {{ number_format($balance, 0, ',', '.') }}</dd>
                <p class="mt-1 text-xs text-muted">Saldo akhir periode</p>
            </div>
        </dl>
    </section>

    <!-- Kategori & bulanan -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <section class="rounded-xl border border-hairline bg-surface p-5 sm:p-6" aria-label="Pengeluaran per kategori">
            <h2 class="text-base font-bold text-ink">Pengeluaran per kategori</h2>
            <p class="mt-0.5 text-sm text-muted">Pada periode terpilih</p>

            @forelse ($breakdown as $item)
                <div class="mt-5">
                    <div class="flex items-baseline justify-between gap-3">
                        <span class="text-sm font-medium text-ink">{{ $item['name'] }}</span>
                        <span class="text-sm tabular-nums text-muted"><span class="font-semibold text-ink">Rp {{ number_format($item['total'], 0, ',', '.') }}</span> · {{ number_format($item['percent'], 1, ',', '.') }}%</span>
                    </div>
                    <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-raised">
                        <div class="h-full rounded-full bg-expense" style="width: {{ $item['percent'] }}%"></div>
                    </div>
                </div>
            @empty
                <p class="mt-5 text-sm text-muted">Belum ada pengeluaran pada periode ini.</p>
            @endforelse
        </section>

        <section class="rounded-xl border border-hairline bg-surface p-5 sm:p-6" aria-label="Perbandingan bulanan">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-ink">Perbandingan bulanan</h2>
                    <p class="mt-0.5 text-sm text-muted">6 bulan terakhir</p>
                </div>
                <div class="flex items-center gap-4 text-xs font-medium text-muted">
                    <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-[3px] bg-cash" aria-hidden="true"></span>Pemasukan</span>
                    <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-[3px] bg-expense" aria-hidden="true"></span>Pengeluaran</span>
                </div>
            </div>

            <div class="mt-6 grid h-44 grid-cols-6 items-end gap-2 border-b border-hairline sm:gap-3" role="img" aria-label="Grafik batang pemasukan dan pengeluaran enam bulan terakhir">
                @foreach ($monthly as $row)
                    <div class="flex h-full items-end justify-center gap-1">
                        <div class="min-h-[2px] flex-1 rounded-t-[3px] bg-cash" style="height: {{ $row['income_height'] }}%" title="Pemasukan {{ $row['label'] }}: Rp {{ number_format($row['income'], 0, ',', '.') }}"></div>
                        <div class="min-h-[2px] flex-1 rounded-t-[3px] bg-expense" style="height: {{ $row['expense_height'] }}%" title="Pengeluaran {{ $row['label'] }}: Rp {{ number_format($row['expense'], 0, ',', '.') }}"></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 grid grid-cols-6 gap-2 text-center text-xs text-muted sm:gap-3">
                @foreach ($monthly as $row)
                    <span>{{ $row['label'] }}</span>
                @endforeach
            </div>
        </section>
    </div>

    <!-- Metrik -->
    <section class="rounded-xl border border-hairline bg-surface p-5 sm:p-6" aria-label="Metrik keuangan">
        <h2 class="text-base font-bold text-ink">Metrik keuangan</h2>
        <p class="mt-0.5 text-sm text-muted">Rasio dari total pada periode terpilih</p>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-[560px]">
                <thead>
                    <tr class="border-b border-hairline">
                        <th class="pb-3 pr-4 text-left text-sm font-medium text-muted">Metrik</th>
                        <th class="pb-3 pr-4 text-left text-sm font-medium text-muted">Nilai</th>
                        <th class="pb-3 pr-4 text-left text-sm font-medium text-muted">Keterangan</th>
                        <th class="pb-3 text-left text-sm font-medium text-muted">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline">
                    @foreach ($metrics as $metric)
                        <tr>
                            <td class="py-3.5 pr-4 text-sm font-medium text-ink">{{ $metric['label'] }}</td>
                            <td class="whitespace-nowrap py-3.5 pr-4 text-sm tabular-nums text-ink">{{ $metric['value'] }}</td>
                            <td class="py-3.5 pr-4 text-sm text-muted">{{ $metric['change'] ?? '—' }}</td>
                            <td class="py-3.5 text-sm"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $metric['status_class'] }}">{{ $metric['status'] }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
