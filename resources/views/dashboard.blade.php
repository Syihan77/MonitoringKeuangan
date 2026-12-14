@extends('layouts.app')

@section('title', 'Dashboard - MonitoringKeuangan')

@section('content')
@php
    $changeText = function (?float $change) {
        return $change === null
            ? 'Belum ada data bulan lalu'
            : ($change >= 0 ? '+' : '') . number_format($change, 1, ',', '.') . '% dari bulan lalu';
    };
    // $goodWhenPositive = true untuk pemasukan/saldo, false untuk pengeluaran.
    $changeClass = function (?float $change, bool $goodWhenPositive = true) {
        if ($change === null) {
            return 'text-muted';
        }
        $good = $goodWhenPositive ? $change >= 0 : $change < 0;
        return $good ? 'text-cash' : 'text-expense';
    };
@endphp

<div class="mx-auto max-w-6xl space-y-6 px-4 py-8 sm:px-6 sm:py-10">

    <!-- Pembuka: saldo bulan ini -->
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1>
                <span class="block text-sm font-medium text-muted">Saldo bersih bulan ini</span>
                <span class="mt-1 block text-4xl font-extrabold tracking-tight text-ink tabular-nums sm:text-5xl">Rp {{ number_format($balance, 0, ',', '.') }}</span>
            </h1>
            <p class="mt-2 text-sm font-medium {{ $changeClass($balanceChange) }}">{{ $changeText($balanceChange) }}</p>
        </div>
        <a href="{{ route('transactions.index') }}" class="rounded-lg bg-cash px-5 py-3 text-sm font-semibold text-cash-ink hover:bg-cash-hover">Catat transaksi</a>
    </div>

    <!-- Ringkasan bulan ini -->
    <section aria-label="Ringkasan bulan ini" class="rounded-xl border border-hairline bg-surface">
        <dl class="grid grid-cols-1 divide-y divide-hairline sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            <div class="p-5">
                <dt class="text-sm font-medium text-muted">Pemasukan</dt>
                <dd class="mt-1 text-2xl font-bold tabular-nums text-cash">+ Rp {{ number_format($totalIncome, 0, ',', '.') }}</dd>
                <p class="mt-1 text-xs font-medium {{ $changeClass($incomeChange) }}">{{ $changeText($incomeChange) }}</p>
            </div>
            <div class="p-5">
                <dt class="text-sm font-medium text-muted">Pengeluaran</dt>
                <dd class="mt-1 text-2xl font-bold tabular-nums text-expense">- Rp {{ number_format($totalExpense, 0, ',', '.') }}</dd>
                <p class="mt-1 text-xs font-medium {{ $changeClass($expenseChange, false) }}">{{ $changeText($expenseChange) }}</p>
            </div>
            <div class="p-5">
                <dt class="text-sm font-medium text-muted">Margin laba</dt>
                <dd class="mt-1 text-2xl font-bold tabular-nums text-ink">{{ number_format($margin, 1, ',', '.') }}%</dd>
                <p class="mt-1 text-xs text-muted">dari pemasukan bulan ini</p>
            </div>
        </dl>
    </section>
    <p class="-mt-3 text-xs text-muted">Angka dihitung dari transaksi bulan berjalan. Kategori terpopuler di bawah mencakup semua periode.</p>

    <!-- Grafik & kategori -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <section class="rounded-xl border border-hairline bg-surface p-5 sm:p-6 lg:col-span-2" aria-label="Grafik arus kas">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-ink">Arus kas 6 bulan terakhir</h2>
                    <p class="mt-0.5 text-sm text-muted">Pemasukan dan pengeluaran per bulan</p>
                </div>
                <div class="flex items-center gap-4 text-xs font-medium text-muted">
                    <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-[3px] bg-cash" aria-hidden="true"></span>Pemasukan</span>
                    <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-[3px] bg-expense" aria-hidden="true"></span>Pengeluaran</span>
                </div>
            </div>

            <div class="mt-6 grid h-44 grid-cols-6 items-end gap-2 border-b border-hairline sm:gap-3" role="img" aria-label="Grafik batang pemasukan dan pengeluaran enam bulan terakhir">
                @foreach ($monthly as $row)
                    <div class="flex h-full items-end justify-center gap-1">
                        <div class="w-3 rounded-t-[3px] bg-cash sm:w-4" style="height: {{ $row['income_height'] }}%" title="Pemasukan {{ $row['label'] }}: Rp {{ number_format($row['income'], 0, ',', '.') }}"></div>
                        <div class="w-3 rounded-t-[3px] bg-expense sm:w-4" style="height: {{ $row['expense_height'] }}%" title="Pengeluaran {{ $row['label'] }}: Rp {{ number_format($row['expense'], 0, ',', '.') }}"></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 grid grid-cols-6 gap-2 text-center text-xs text-muted sm:gap-3">
                @foreach ($monthly as $row)
                    <span>{{ $row['label'] }}</span>
                @endforeach
            </div>
        </section>

        <section class="rounded-xl border border-hairline bg-surface p-5 sm:p-6" aria-label="Kategori pengeluaran teratas">
            <h2 class="text-base font-bold text-ink">Kategori pengeluaran teratas</h2>
            <p class="mt-0.5 text-sm text-muted">Lima kategori terbesar, semua periode</p>

            @forelse ($topCategories as $category)
                <div class="mt-5">
                    <div class="flex items-baseline justify-between gap-3">
                        <span class="text-sm font-medium text-ink">{{ $category['name'] }}</span>
                        <span class="text-sm tabular-nums text-muted"><span class="font-semibold text-ink">{{ number_format($category['percent'], 1, ',', '.') }}%</span> · Rp {{ number_format($category['total'], 0, ',', '.') }}</span>
                    </div>
                    <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-raised">
                        <div class="h-full rounded-full bg-cash" style="width: {{ $category['percent'] }}%"></div>
                    </div>
                </div>
            @empty
                <p class="mt-5 text-sm text-muted">Belum ada pengeluaran tercatat. Catat transaksi pertama Anda untuk melihat kategori terbesar di sini.</p>
            @endforelse
        </section>
    </div>

    <!-- Transaksi terbaru -->
    <section class="rounded-xl border border-hairline bg-surface p-5 sm:p-6" aria-label="Transaksi terbaru">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-ink">Transaksi terbaru</h2>
                <p class="mt-0.5 text-sm text-muted">10 transaksi terakhir</p>
            </div>
            <a href="{{ route('transactions.index') }}" class="text-sm font-semibold text-cash hover:underline">Lihat semua</a>
        </div>

        @forelse ($recentTransactions as $transaction)
            @if ($loop->first)
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[560px]">
                        <thead>
                            <tr class="border-b border-hairline">
                                <th class="pb-3 pr-4 text-left text-sm font-medium text-muted">Tanggal</th>
                                <th class="pb-3 pr-4 text-left text-sm font-medium text-muted">Deskripsi</th>
                                <th class="pb-3 pr-4 text-left text-sm font-medium text-muted">Kategori</th>
                                <th class="pb-3 pr-4 text-right text-sm font-medium text-muted">Jumlah</th>
                                <th class="pb-3 text-left text-sm font-medium text-muted">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
            @endif
            <tr>
                <td class="whitespace-nowrap py-3.5 pr-4 text-sm tabular-nums text-muted">{{ $transaction->date->translatedFormat('d M Y') }}</td>
                <td class="py-3.5 pr-4 text-sm font-medium text-ink">{{ $transaction->description }}</td>
                <td class="py-3.5 pr-4 text-sm text-muted">{{ $transaction->category?->name ?? 'Lainnya' }}</td>
                <td class="whitespace-nowrap py-3.5 pr-4 text-right text-sm font-semibold tabular-nums {{ $transaction->isIncome() ? 'text-cash' : 'text-expense' }}">{{ $transaction->isIncome() ? '+' : '-' }} Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</td>
                <td class="whitespace-nowrap py-3.5 text-sm">
                    @if ($transaction->status === 'pending')
                        <span class="inline-flex items-center gap-1.5 font-medium text-warn"><span class="h-1.5 w-1.5 rounded-full bg-warn" aria-hidden="true"></span>Pending</span>
                    @else
                        <span class="inline-flex items-center gap-1.5 font-medium text-cash"><span class="h-1.5 w-1.5 rounded-full bg-cash" aria-hidden="true"></span>Terselesaikan</span>
                    @endif
                </td>
            </tr>
            @if ($loop->last)
                        </tbody>
                    </table>
                </div>
            @endif
        @empty
            <div class="py-10 text-center">
                <p class="font-medium text-ink">Belum ada transaksi</p>
                <p class="mx-auto mt-1 max-w-sm text-sm text-muted">Catat pemasukan atau pengeluaran pertama Anda agar saldo dan grafik mulai terbentuk di sini.</p>
                <a href="{{ route('transactions.index') }}" class="mt-4 inline-block rounded-lg bg-cash px-5 py-2.5 text-sm font-semibold text-cash-ink hover:bg-cash-hover">Catat transaksi</a>
            </div>
        @endforelse
    </section>
</div>
@endsection
