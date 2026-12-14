@extends('layouts.app')

@section('title', 'Transaksi - MonitoringKeuangan')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-10" x-data="transactionManager()">
    <!-- Kepala halaman -->
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">Transaksi</h1>
            <p class="mt-1 text-sm text-muted">Semua pemasukan dan pengeluaran Anda, tercatat di satu buku kas.</p>
        </div>
        <button
            type="button"
            @click="openAddModal()"
            class="rounded-lg bg-cash px-5 py-3 text-sm font-semibold text-cash-ink hover:bg-cash-hover"
        >
            Tambah transaksi
        </button>
    </div>

    <!-- Ringkasan -->
    <section aria-label="Ringkasan transaksi" class="mt-6 rounded-xl border border-hairline bg-surface">
        <dl class="grid grid-cols-1 divide-y divide-hairline sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            <div class="p-5">
                <dt class="text-sm font-medium text-muted">Total pemasukan</dt>
                <dd class="mt-1 text-2xl font-bold tabular-nums text-cash" x-text="'Rp ' + formatCurrency(totalIncome)"></dd>
            </div>
            <div class="p-5">
                <dt class="text-sm font-medium text-muted">Total pengeluaran</dt>
                <dd class="mt-1 text-2xl font-bold tabular-nums text-expense" x-text="'Rp ' + formatCurrency(totalExpense)"></dd>
            </div>
            <div class="p-5">
                <dt class="text-sm font-medium text-muted">Saldo bersih</dt>
                <dd class="mt-1 text-2xl font-bold tabular-nums text-ink" x-text="'Rp ' + formatCurrency(netBalance)"></dd>
            </div>
        </dl>
    </section>

    <!-- Pencarian & filter -->
    <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-4">
        <div class="md:col-span-2">
            <label for="search" class="mb-1.5 block text-sm font-medium text-ink">Cari transaksi</label>
            <input
                id="search"
                type="text"
                x-model="searchQuery"
                placeholder="Cari berdasarkan deskripsi…"
                class="w-full rounded-lg border border-hairline bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/60 focus:border-cash focus:outline-none focus:ring-2 focus:ring-cash/25"
            >
        </div>

        <div>
            <label for="filter-type" class="mb-1.5 block text-sm font-medium text-ink">Tipe</label>
            <select
                id="filter-type"
                x-model="filterType"
                class="w-full rounded-lg border border-hairline bg-surface px-3.5 py-2.5 text-sm text-ink focus:border-cash focus:outline-none focus:ring-2 focus:ring-cash/25"
            >
                <option value="">Semua tipe</option>
                <option value="income">Pemasukan</option>
                <option value="expense">Pengeluaran</option>
            </select>
        </div>

        <div>
            <label for="filter-category" class="mb-1.5 block text-sm font-medium text-ink">Kategori</label>
            <select
                id="filter-category"
                x-model="filterCategory"
                class="w-full rounded-lg border border-hairline bg-surface px-3.5 py-2.5 text-sm text-ink focus:border-cash focus:outline-none focus:ring-2 focus:ring-cash/25"
            >
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ \Illuminate\Support\Str::lower($category->name) }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Daftar transaksi -->
    <section class="mt-6 rounded-xl border border-hairline bg-surface p-5 sm:p-6" aria-label="Daftar transaksi">
        <div class="flex items-baseline justify-between gap-3">
            <h2 class="text-base font-bold text-ink">Daftar transaksi</h2>
            <p class="text-sm text-muted">Menampilkan <span class="font-semibold text-ink" x-text="filteredTransactions.length"></span> transaksi</p>
        </div>

        <!-- Tabel desktop -->
        <div class="mt-4 hidden overflow-x-auto md:block">
            <table class="w-full min-w-[640px]">
                <thead>
                    <tr class="border-b border-hairline">
                        <th class="pb-3 pr-4 text-left text-sm font-medium text-muted">Tanggal</th>
                        <th class="pb-3 pr-4 text-left text-sm font-medium text-muted">Deskripsi</th>
                        <th class="pb-3 pr-4 text-left text-sm font-medium text-muted">Kategori</th>
                        <th class="pb-3 pr-4 text-left text-sm font-medium text-muted">Tipe</th>
                        <th class="pb-3 pr-4 text-left text-sm font-medium text-muted">Status</th>
                        <th class="pb-3 pr-4 text-right text-sm font-medium text-muted">Jumlah</th>
                        <th class="pb-3 text-center text-sm font-medium text-muted">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline">
                    <template x-for="transaction in filteredTransactions" :key="transaction.id">
                        <tr>
                            <td class="whitespace-nowrap py-3.5 pr-4 text-sm tabular-nums text-muted" x-text="formatDate(transaction.date)"></td>
                            <td class="py-3.5 pr-4 text-sm font-medium text-ink" x-text="transaction.description"></td>
                            <td class="py-3.5 pr-4 text-sm text-muted" x-text="transaction.category"></td>
                            <td class="py-3.5 pr-4 text-sm">
                                <span class="inline-flex items-center gap-1.5 font-medium" :class="transaction.type === 'income' ? 'text-cash' : 'text-expense'">
                                    <span class="h-1.5 w-1.5 rounded-full" :class="transaction.type === 'income' ? 'bg-cash' : 'bg-expense'" aria-hidden="true"></span>
                                    <span x-text="transaction.type === 'income' ? 'Pemasukan' : 'Pengeluaran'"></span>
                                </span>
                            </td>
                            <td class="py-3.5 pr-4 text-sm">
                                <span class="inline-flex items-center gap-1.5 font-medium" :class="transaction.status === 'pending' ? 'text-warn' : 'text-cash'">
                                    <span class="h-1.5 w-1.5 rounded-full" :class="transaction.status === 'pending' ? 'bg-warn' : 'bg-cash'" aria-hidden="true"></span>
                                    <span x-text="transaction.status === 'pending' ? 'Pending' : 'Terselesaikan'"></span>
                                </span>
                            </td>
                            <td class="whitespace-nowrap py-3.5 pr-4 text-right text-sm font-semibold tabular-nums" :class="transaction.type === 'income' ? 'text-cash' : 'text-expense'" x-text="(transaction.type === 'income' ? '+ ' : '- ') + 'Rp ' + formatCurrency(transaction.amount)"></td>
                            <td class="py-3.5 text-center">
                                <div class="flex items-center justify-center gap-1">
                                    <button type="button" @click="editTransaction(transaction)" class="rounded-md p-2 text-muted hover:bg-raised hover:text-cash" title="Edit transaksi" aria-label="Edit transaksi">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" /></svg>
                                    </button>
                                    <button type="button" @click="deleteTransaction(transaction.id)" class="rounded-md p-2 text-muted hover:bg-raised hover:text-expense" title="Hapus transaksi" aria-label="Hapus transaksi">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Kartu mobile -->
        <div class="mt-4 space-y-3 md:hidden">
            <template x-for="transaction in filteredTransactions" :key="transaction.id">
                <div class="rounded-lg border border-hairline bg-surface p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-ink" x-text="transaction.description"></p>
                            <p class="mt-0.5 text-xs tabular-nums text-muted" x-text="formatDate(transaction.date) + ' · ' + transaction.category"></p>
                        </div>
                        <span class="whitespace-nowrap text-sm font-bold tabular-nums" :class="transaction.type === 'income' ? 'text-cash' : 'text-expense'" x-text="(transaction.type === 'income' ? '+ ' : '- ') + 'Rp ' + formatCurrency(transaction.amount)"></span>
                    </div>
                    <div class="mt-3 flex items-center justify-between border-t border-hairline pt-3">
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium" :class="transaction.type === 'income' ? 'text-cash' : 'text-expense'">
                            <span class="h-1.5 w-1.5 rounded-full" :class="transaction.type === 'income' ? 'bg-cash' : 'bg-expense'" aria-hidden="true"></span>
                            <span x-text="transaction.type === 'income' ? 'Pemasukan' : 'Pengeluaran'"></span>
                        </span>
                        <div class="flex gap-1">
                            <button type="button" @click="editTransaction(transaction)" class="rounded-md px-3 py-1.5 text-sm font-semibold text-cash hover:bg-cash-soft" aria-label="Edit transaksi">Edit</button>
                            <button type="button" @click="deleteTransaction(transaction.id)" class="rounded-md px-3 py-1.5 text-sm font-semibold text-expense hover:bg-expense-soft" aria-label="Hapus transaksi">Hapus</button>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Keadaan kosong -->
        <div x-show="filteredTransactions.length === 0" class="py-12 text-center">
            <p class="font-medium text-ink">Tidak ada transaksi ditemukan</p>
            <p class="mx-auto mt-1 max-w-sm text-sm text-muted">Ubah kata pencarian atau filter Anda, atau catat transaksi baru.</p>
            <button type="button" @click="openAddModal()" class="mt-4 rounded-lg bg-cash px-5 py-2.5 text-sm font-semibold text-cash-ink hover:bg-cash-hover">Tambah transaksi</button>
        </div>
    </section>

    <!-- Modal tambah/edit transaksi -->
    <div
        x-show="showModal"
        x-transition
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-labelledby="transaction-modal-title"
        class="fixed inset-0 z-[60] flex items-center justify-center bg-black/50 p-4"
        @click.self="closeModal()"
        @keydown.escape.window="closeModal()"
    >
        <div x-ref="modalPanel" @keydown.tab="handleModalTab($event)" @click.stop class="max-h-[90vh] w-full max-w-md overflow-y-auto rounded-xl border border-hairline bg-surface shadow-xl">
            <div class="flex items-center justify-between border-b border-hairline px-6 py-4">
                <h2 id="transaction-modal-title" class="text-lg font-bold text-ink" x-text="isEditing ? 'Edit transaksi' : 'Tambah transaksi'"></h2>
                <button type="button" @click="closeModal()" class="rounded-md p-1.5 text-muted hover:bg-raised hover:text-ink" aria-label="Tutup">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <form @submit.prevent="saveTransaction()" class="space-y-5 px-6 py-5">
                <div x-show="formError" class="rounded-lg border border-hairline bg-expense-soft px-4 py-3 text-sm text-expense" role="alert" x-text="formError"></div>

                <div>
                    <span class="mb-1.5 block text-sm font-medium text-ink" id="type-label">Tipe transaksi</span>
                    <div class="grid grid-cols-2 gap-3" role="group" aria-labelledby="type-label">
                        <button type="button" @click="formData.type = 'income'" :aria-pressed="formData.type === 'income'" :class="formData.type === 'income' ? 'border-cash bg-cash-soft text-cash' : 'border-hairline bg-surface text-muted hover:text-ink'" class="rounded-lg border px-4 py-3 text-sm font-semibold">Pemasukan</button>
                        <button type="button" @click="formData.type = 'expense'" :aria-pressed="formData.type === 'expense'" :class="formData.type === 'expense' ? 'border-expense bg-expense-soft text-expense' : 'border-hairline bg-surface text-muted hover:text-ink'" class="rounded-lg border px-4 py-3 text-sm font-semibold">Pengeluaran</button>
                    </div>
                </div>

                <div>
                    <label for="description" class="mb-1.5 block text-sm font-medium text-ink">Deskripsi</label>
                    <input id="description" type="text" x-model="formData.description" required placeholder="Contoh: Pembayaran supplier" class="w-full rounded-lg border border-hairline bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/60 focus:border-cash focus:outline-none focus:ring-2 focus:ring-cash/25">
                </div>

                <div>
                    <label for="category_id" class="mb-1.5 block text-sm font-medium text-ink">Kategori</label>
                    <select id="category_id" x-model="formData.category_id" class="w-full rounded-lg border border-hairline bg-surface px-3.5 py-2.5 text-sm text-ink focus:border-cash focus:outline-none focus:ring-2 focus:ring-cash/25">
                        <option value="">Tanpa kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="amount" class="mb-1.5 block text-sm font-medium text-ink">Jumlah</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-medium text-muted" aria-hidden="true">Rp</span>
                        <input
                            id="amount"
                            type="text"
                            inputmode="numeric"
                            autocomplete="off"
                            :value="formData.amountDisplay"
                            @input="onAmountInput($event)"
                            required
                            placeholder="150.000"
                            class="w-full rounded-lg border border-hairline bg-surface py-2.5 pl-10 pr-3.5 text-sm tabular-nums text-ink placeholder:text-muted/60 focus:border-cash focus:outline-none focus:ring-2 focus:ring-cash/25"
                        >
                    </div>
                    <p class="mt-1.5 text-xs text-muted">Ketik angkanya saja — pemisah ribuan ditambahkan otomatis.</p>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="date" class="mb-1.5 block text-sm font-medium text-ink">Tanggal</label>
                        <input id="date" type="date" x-model="formData.date" required class="w-full rounded-lg border border-hairline bg-surface px-3.5 py-2.5 text-sm text-ink focus:border-cash focus:outline-none focus:ring-2 focus:ring-cash/25">
                    </div>
                    <div>
                        <label for="status" class="mb-1.5 block text-sm font-medium text-ink">Status</label>
                        <select id="status" x-model="formData.status" class="w-full rounded-lg border border-hairline bg-surface px-3.5 py-2.5 text-sm text-ink focus:border-cash focus:outline-none focus:ring-2 focus:ring-cash/25">
                            <option value="completed">Terselesaikan</option>
                            <option value="pending">Pending</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="notes" class="mb-1.5 block text-sm font-medium text-ink">Catatan <span class="font-normal text-muted">(opsional)</span></label>
                    <textarea id="notes" x-model="formData.notes" placeholder="Tambahkan catatan atau detail…" rows="3" class="w-full rounded-lg border border-hairline bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/60 focus:border-cash focus:outline-none focus:ring-2 focus:ring-cash/25"></textarea>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" @click="closeModal()" class="flex-1 rounded-lg border border-hairline bg-surface px-4 py-2.5 text-sm font-semibold text-ink hover:bg-raised">Batal</button>
                    <button type="submit" :disabled="saving" class="flex-1 rounded-lg bg-cash px-4 py-2.5 text-sm font-semibold text-cash-ink hover:bg-cash-hover disabled:opacity-50">
                        <span x-text="saving ? 'Menyimpan…' : (isEditing ? 'Perbarui transaksi' : 'Simpan transaksi')"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Toast -->
    <div x-show="toastMessage" x-transition x-cloak class="fixed bottom-6 right-6 z-[60] flex items-center gap-2 rounded-lg border border-hairline bg-surface px-5 py-3 text-sm font-medium text-ink shadow-xl" role="status">
        <span class="h-2 w-2 rounded-full bg-cash" aria-hidden="true"></span>
        <span x-text="toastMessage"></span>
    </div>
</div>
@endsection

@push('scripts')
<script>
function transactionManager() {
    return {
        showModal: false,
        isEditing: false,
        saving: false,
        searchQuery: '',
        filterType: '',
        filterCategory: '',
        editingId: null,
        formError: '',
        toastMessage: '',
        lastFocusedElement: null,

        transactions: @json($initialTransactions),

        formData: {
            description: '',
            category_id: '',
            type: 'expense',
            amount: '',
            amountDisplay: '',
            date: new Date().toISOString().split('T')[0],
            notes: '',
            status: 'completed',
        },

        blankForm() {
            return {
                description: '',
                category_id: '',
                type: 'expense',
                amount: '',
                amountDisplay: '',
                date: new Date().toISOString().split('T')[0],
                notes: '',
                status: 'completed',
            };
        },

        get totalIncome() {
            return this.transactions.filter(t => t.type === 'income').reduce((sum, t) => sum + Number(t.amount), 0);
        },

        get totalExpense() {
            return this.transactions.filter(t => t.type === 'expense').reduce((sum, t) => sum + Number(t.amount), 0);
        },

        get netBalance() {
            return this.totalIncome - this.totalExpense;
        },

        get filteredTransactions() {
            return this.transactions.filter(trans => {
                const matchesSearch = trans.description.toLowerCase().includes(this.searchQuery.toLowerCase());
                const matchesType = !this.filterType || trans.type === this.filterType;
                const matchesCategory = !this.filterCategory || trans.category.toLowerCase() === this.filterCategory.toLowerCase();
                return matchesSearch && matchesType && matchesCategory;
            });
        },

        csrfToken() {
            return document.querySelector('meta[name="csrf-token"]').content;
        },

        showToast(message) {
            this.toastMessage = message;
            setTimeout(() => { this.toastMessage = ''; }, 3000);
        },

        formatThousands(value) {
            return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Number(value) || 0);
        },

        onAmountInput(event) {
            const digits = event.target.value.replace(/\D/g, '');

            if (digits === '') {
                this.formData.amount = '';
                this.formData.amountDisplay = '';
                return;
            }

            const numeric = parseInt(digits, 10);
            this.formData.amount = numeric;
            this.formData.amountDisplay = this.formatThousands(numeric);
        },

        rememberFocus() {
            this.lastFocusedElement = document.activeElement;
        },

        focusFirstField() {
            setTimeout(() => {
                const panel = this.$refs.modalPanel;
                if (!panel) return;
                const field = panel.querySelector('#description');
                if (field) field.focus();
            }, 30);
        },

        handleModalTab(event) {
            if (!this.showModal) return;

            const panel = this.$refs.modalPanel;
            if (!panel) return;

            const focusable = Array.from(panel.querySelectorAll(
                'button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), a[href]'
            )).filter(el => el.offsetParent !== null);

            if (focusable.length === 0) return;

            const first = focusable[0];
            const last = focusable[focusable.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        },

        openAddModal() {
            this.rememberFocus();
            this.isEditing = false;
            this.editingId = null;
            this.formError = '';
            this.formData = this.blankForm();
            this.showModal = true;
            this.focusFirstField();
        },

        editTransaction(transaction) {
            this.rememberFocus();
            this.isEditing = true;
            this.editingId = transaction.id;
            this.formError = '';
            this.formData = {
                description: transaction.description,
                category_id: transaction.category_id ?? '',
                type: transaction.type,
                amount: transaction.amount,
                amountDisplay: transaction.amount ? this.formatThousands(transaction.amount) : '',
                date: transaction.date,
                notes: transaction.notes || '',
                status: transaction.status || 'completed',
            };
            this.showModal = true;
            this.focusFirstField();
        },

        async deleteTransaction(id) {
            if (!confirm('Hapus transaksi ini? Tindakan ini tidak dapat dibatalkan.')) return;

            try {
                const res = await fetch('/transactions/' + id, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrfToken() },
                });

                if (!res.ok) throw new Error('delete failed');

                this.transactions = this.transactions.filter(t => t.id !== id);
                this.showToast('Transaksi dihapus.');
            } catch (e) {
                this.showToast('Gagal menghapus transaksi. Coba lagi.');
            }
        },

        async saveTransaction() {
            this.saving = true;
            this.formError = '';

            const { amountDisplay, ...rest } = this.formData;
            const payload = {
                ...rest,
                category_id: this.formData.category_id ? Number(this.formData.category_id) : null,
                amount: Number(this.formData.amount),
                notes: this.formData.notes || null,
            };

            try {
                const res = await fetch(this.isEditing ? '/transactions/' + this.editingId : '/transactions', {
                    method: this.isEditing ? 'PUT' : 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken(),
                    },
                    body: JSON.stringify(payload),
                });

                const data = await res.json().catch(() => ({}));

                if (!res.ok) {
                    this.formError = data.errors
                        ? Object.values(data.errors).flat().join(' ')
                        : 'Transaksi belum tersimpan. Periksa kembali isian Anda.';
                    return;
                }

                if (this.isEditing) {
                    const index = this.transactions.findIndex(t => t.id === this.editingId);
                    if (index !== -1) this.transactions[index] = data.transaction;
                    this.showToast('Transaksi diperbarui.');
                } else {
                    this.transactions.unshift(data.transaction);
                    this.showToast('Transaksi tersimpan.');
                }

                this.closeModal();
            } catch (e) {
                this.formError = 'Koneksi gagal. Periksa koneksi Anda lalu coba lagi.';
            } finally {
                this.saving = false;
            }
        },

        closeModal() {
            if (!this.showModal) return;

            this.showModal = false;
            this.isEditing = false;
            this.editingId = null;
            this.formError = '';
            this.formData = this.blankForm();

            if (this.lastFocusedElement && typeof this.lastFocusedElement.focus === 'function') {
                this.lastFocusedElement.focus();
            }
        },

        formatCurrency(value) {
            return new Intl.NumberFormat('id-ID', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0,
            }).format(Number(value) || 0);
        },

        formatDate(value) {
            if (!value) return '';
            const d = new Date(value + 'T00:00:00');
            return isNaN(d) ? value : d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
        },
    }
}
</script>
@endpush
