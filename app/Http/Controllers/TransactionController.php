<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Carbon\CarbonInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $transactions = Transaction::query()
            ->with('category')
            ->where('user_id', $request->user()->id)
            ->latest('date')
            ->latest('id')
            ->get()
            ->map(fn (Transaction $transaction) => $this->payload($transaction))
            ->values();

        return view('transactions.index', [
            'categories' => Category::query()->orderBy('name')->get(),
            'initialTransactions' => $transactions,
        ]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $this->validateTransaction($request);

        $transaction = $request->user()->transactions()->create($validated);
        $transaction->load('category');

        if ($request->expectsJson()) {
            return response()->json(['transaction' => $this->payload($transaction)], 201);
        }

        return redirect()->route('transactions.index')
            ->with('status', 'Transaksi berhasil ditambahkan.');
    }

    public function update(Request $request, Transaction $transaction): JsonResponse|RedirectResponse
    {
        $transaction = $this->ownedTransaction($request, $transaction);

        $validated = $this->validateTransaction($request);

        $transaction->update($validated);
        $transaction->load('category');

        if ($request->expectsJson()) {
            return response()->json(['transaction' => $this->payload($transaction)]);
        }

        return redirect()->route('transactions.index')
            ->with('status', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Request $request, Transaction $transaction): JsonResponse|RedirectResponse
    {
        $transaction = $this->ownedTransaction($request, $transaction);

        $transaction->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Transaksi berhasil dihapus.']);
        }

        return redirect()->route('transactions.index')
            ->with('status', 'Transaksi berhasil dihapus.');
    }

    private function ownedTransaction(Request $request, Transaction $transaction): Transaction
    {
        abort_unless($transaction->user_id === $request->user()->id, 404);

        return $transaction;
    }

    private function validateTransaction(Request $request): array
    {
        return $request->validate([
            'description' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'type' => ['required', 'in:income,expense'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999999.99'],
            'date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'status' => ['nullable', 'in:pending,completed'],
        ]);
    }

    private function payload(Transaction $transaction): array
    {
        return [
            'id' => $transaction->id,
            'date' => $transaction->date instanceof CarbonInterface
                ? $transaction->date->format('Y-m-d')
                : (string) $transaction->date,
            'description' => $transaction->description,
            'category_id' => $transaction->category_id,
            'category' => $transaction->category?->name ?? 'Lainnya',
            'type' => $transaction->type,
            'amount' => (float) $transaction->amount,
            'notes' => $transaction->notes ?? '',
            'status' => $transaction->status,
        ];
    }
}
