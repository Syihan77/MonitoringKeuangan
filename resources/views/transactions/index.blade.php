<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <title>Manajemen Transaksi - Monitoring Keuangan</title>
</head>
<body class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-gray-100">

@include('components.navbar')

<div class="min-h-screen" x-data="transactionManager()">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-gray-800 to-gray-900 border-b border-gray-700">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">Manajemen Transaksi</h1>
                    <p class="text-gray-400">Kelola pemasukan dan pengeluaran bisnis Anda</p>
                </div>
                <button 
                    @click="openAddModal()"
                    class="px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-semibold rounded-lg hover:shadow-lg hover:shadow-blue-500/50 transition-all flex items-center space-x-2 w-fit"
                >
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                    </svg>
                    <span>Tambah Transaksi</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
        <!-- Filters & Search Section -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <!-- Search -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-300 mb-2">Cari Transaksi</label>
                <div class="relative">
                    <input 
                        type="text" 
                        x-model="searchQuery"
                        placeholder="Cari berdasarkan deskripsi..." 
                        class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                    >
                    <svg class="absolute right-4 top-3.5 h-5 w-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>

            <!-- Filter by Type -->
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Tipe</label>
                <select 
                    x-model="filterType"
                    class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                >
                    <option value="">Semua Tipe</option>
                    <option value="income">Pemasukan</option>
                    <option value="expense">Pengeluaran</option>
                </select>
            </div>

            <!-- Filter by Category -->
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Kategori</label>
                <select 
                    x-model="filterCategory"
                    class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                >
                    <option value="">Semua Kategori</option>
                    <option value="penjualan">Penjualan</option>
                    <option value="gaji">Gaji</option>
                    <option value="operasional">Operasional</option>
                    <option value="marketing">Marketing</option>
                    <option value="hr">HR & Payroll</option>
                    <option value="it">IT & Software</option>
                </select>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="rounded-xl bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-700 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-gray-400">Total Pemasukan</h3>
                    <div class="h-10 w-10 rounded-lg bg-green-500/20 flex items-center justify-center">
                        <svg class="h-6 w-6 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-white">Rp 15.5M</p>
                <p class="text-xs text-green-400 mt-2">+5% dari bulan lalu</p>
            </div>

            <div class="rounded-xl bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-700 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-gray-400">Total Pengeluaran</h3>
                    <div class="h-10 w-10 rounded-lg bg-red-500/20 flex items-center justify-center">
                        <svg class="h-6 w-6 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3.293 5.293a1 1 0 011.414 0L10 10.586l5.293-5.293a1 1 0 111.414 1.414L11.414 12l5.293 5.293a1 1 0 01-1.414 1.414L10 13.414l-5.293 5.293a1 1 0 01-1.414-1.414L8.586 12 3.293 6.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-white">Rp 9.8M</p>
                <p class="text-xs text-red-400 mt-2">+3% dari bulan lalu</p>
            </div>

            <div class="rounded-xl bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-700 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-gray-400">Saldo Bersih</h3>
                    <div class="h-10 w-10 rounded-lg bg-blue-500/20 flex items-center justify-center">
                        <svg class="h-6 w-6 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-white">Rp 5.7M</p>
                <p class="text-xs text-blue-400 mt-2">+8% dari bulan lalu</p>
            </div>
        </div>

        <!-- Transactions Table -->
        <div class="rounded-xl bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-700 p-6 overflow-hidden">
            <div class="mb-6">
                <h2 class="text-lg font-bold text-white mb-2">Daftar Transaksi</h2>
                <p class="text-sm text-gray-400">Menampilkan <span x-text="filteredTransactions.length"></span> transaksi</p>
            </div>

            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-700">
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-400">Tanggal</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-400">Deskripsi</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-400">Kategori</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-400">Tipe</th>
                            <th class="px-4 py-3 text-right text-sm font-semibold text-gray-400">Jumlah</th>
                            <th class="px-4 py-3 text-center text-sm font-semibold text-gray-400">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        <template x-for="transaction in filteredTransactions" :key="transaction.id">
                            <tr class="hover:bg-gray-700/30 transition-colors">
                                <td class="px-4 py-3 text-sm text-gray-300" x-text="transaction.date"></td>
                                <td class="px-4 py-3 text-sm text-gray-300" x-text="transaction.description"></td>
                                <td class="px-4 py-3 text-sm">
                                    <span class="px-3 py-1 rounded-full text-xs" :class="getCategoryBadgeClass(transaction.category)" x-text="transaction.category"></span>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold" :class="transaction.type === 'income' ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400'" x-text="transaction.type === 'income' ? 'Pemasukan' : 'Pengeluaran'"></span>
                                </td>
                                <td class="px-4 py-3 text-sm font-semibold text-right" :class="transaction.type === 'income' ? 'text-green-400' : 'text-red-400'" x-text="(transaction.type === 'income' ? '+ ' : '- ') + 'Rp ' + formatCurrency(transaction.amount)"></td>
                                <td class="px-4 py-3 text-sm text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <button 
                                            @click="editTransaction(transaction)"
                                            class="p-2 text-blue-400 hover:bg-blue-500/20 rounded-lg transition-colors"
                                            title="Edit"
                                        >
                                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                            </svg>
                                        </button>
                                        <button 
                                            @click="deleteTransaction(transaction.id)"
                                            class="p-2 text-red-400 hover:bg-red-500/20 rounded-lg transition-colors"
                                            title="Hapus"
                                        >
                                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <!-- Mobile Cards -->
            <div class="md:hidden space-y-4">
                <template x-for="transaction in filteredTransactions" :key="transaction.id">
                    <div class="bg-gray-900/50 border border-gray-700 rounded-lg p-4">
                        <div class="flex items-start justify-between mb-3">
                            <div>
                                <p class="text-sm font-semibold text-white" x-text="transaction.description"></p>
                                <p class="text-xs text-gray-400 mt-1" x-text="transaction.date"></p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold" :class="transaction.type === 'income' ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400'" x-text="transaction.type === 'income' ? 'Pemasukan' : 'Pengeluaran'"></span>
                        </div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs px-2 py-1 rounded bg-gray-800" x-text="transaction.category"></span>
                            <span class="font-bold" :class="transaction.type === 'income' ? 'text-green-400' : 'text-red-400'" x-text="(transaction.type === 'income' ? '+ ' : '- ') + 'Rp ' + formatCurrency(transaction.amount)"></span>
                        </div>
                        <div class="flex items-center space-x-2 pt-3 border-t border-gray-700">
                            <button 
                                @click="editTransaction(transaction)"
                                class="flex-1 px-3 py-2 text-sm text-blue-400 hover:bg-blue-500/20 rounded transition-colors"
                            >
                                Edit
                            </button>
                            <button 
                                @click="deleteTransaction(transaction.id)"
                                class="flex-1 px-3 py-2 text-sm text-red-400 hover:bg-red-500/20 rounded transition-colors"
                            >
                                Hapus
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Empty State -->
            <div x-show="filteredTransactions.length === 0" class="text-center py-12">
                <svg class="h-12 w-12 text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <p class="text-gray-400 text-lg font-medium">Tidak ada transaksi ditemukan</p>
                <p class="text-gray-500 text-sm mt-2">Coba ubah filter atau buat transaksi baru</p>
            </div>
        </div>
    </div>

    <!-- Add/Edit Transaction Modal -->
    <div 
        x-show="showModal" 
        x-transition
        class="fixed inset-0 bg-black bg-opacity-50 z-40 flex items-center justify-center p-4"
        @click.self="closeModal()"
    >
        <div class="bg-gray-900 border border-gray-700 rounded-xl max-w-md w-full shadow-2xl" @click.stop>
            <div class="flex items-center justify-between p-6 border-b border-gray-700">
                <h2 class="text-xl font-bold text-white" x-text="isEditing ? 'Edit Transaksi' : 'Tambah Transaksi Baru'"></h2>
                <button @click="closeModal()" class="text-gray-400 hover:text-white">
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>

            <form @submit.prevent="saveTransaction()" class="p-6 space-y-5">
                <!-- Transaction Type -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Tipe Transaksi</label>
                    <div class="grid grid-cols-2 gap-3">
                        <button 
                            type="button"
                            @click="formData.type = 'income'"
                            :class="formData.type === 'income' ? 'bg-green-500/20 border-green-500 text-green-400' : 'bg-gray-800/50 border-gray-700 text-gray-400 hover:border-gray-600'"
                            class="px-4 py-3 border rounded-lg font-medium transition-all"
                        >
                            + Pemasukan
                        </button>
                        <button 
                            type="button"
                            @click="formData.type = 'expense'"
                            :class="formData.type === 'expense' ? 'bg-red-500/20 border-red-500 text-red-400' : 'bg-gray-800/50 border-gray-700 text-gray-400 hover:border-gray-600'"
                            class="px-4 py-3 border rounded-lg font-medium transition-all"
                        >
                            - Pengeluaran
                        </button>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-300 mb-2">Deskripsi</label>
                    <input 
                        type="text" 
                        id="description"
                        x-model="formData.description"
                        placeholder="Contoh: Pembayaran Supplier" 
                        class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                    >
                </div>

                <!-- Category -->
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-300 mb-2">Kategori</label>
                    <select 
                        id="category"
                        x-model="formData.category"
                        class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                    >
                        <option value="">Pilih Kategori</option>
                        <option value="Penjualan">Penjualan</option>
                        <option value="Gaji">Gaji</option>
                        <option value="Operasional">Operasional</option>
                        <option value="Marketing">Marketing</option>
                        <option value="HR">HR & Payroll</option>
                        <option value="IT">IT & Software</option>
                    </select>
                </div>

                <!-- Amount -->
                <div>
                    <label for="amount" class="block text-sm font-medium text-gray-300 mb-2">Jumlah (Rp)</label>
                    <input 
                        type="number" 
                        id="amount"
                        x-model.number="formData.amount"
                        placeholder="1000000" 
                        min="0"
                        step="1000"
                        class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                    >
                </div>

                <!-- Date -->
                <div>
                    <label for="date" class="block text-sm font-medium text-gray-300 mb-2">Tanggal</label>
                    <input 
                        type="date" 
                        id="date"
                        x-model="formData.date"
                        class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                    >
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-300 mb-2">Catatan (Opsional)</label>
                    <textarea 
                        id="notes"
                        x-model="formData.notes"
                        placeholder="Tambahkan catatan atau deskripsi detail..." 
                        rows="3"
                        class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                    ></textarea>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3 pt-4">
                    <button 
                        type="button"
                        @click="closeModal()"
                        class="flex-1 px-4 py-3 border border-gray-700 text-gray-300 font-medium rounded-lg hover:border-gray-600 hover:bg-gray-700/30 transition-all"
                    >
                        Batal
                    </button>
                    <button 
                        type="submit"
                        class="flex-1 px-4 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-semibold rounded-lg hover:shadow-lg hover:shadow-blue-500/50 transition-all"
                    >
                        <span x-text="isEditing ? 'Update' : 'Simpan'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function transactionManager() {
    return {
        showModal: false,
        isEditing: false,
        searchQuery: '',
        filterType: '',
        filterCategory: '',
        editingId: null,
        
        transactions: [
            { id: 1, date: '2024-11-25', description: 'Penjualan Produk A', category: 'Penjualan', type: 'income', amount: 2500000, notes: 'Penjualan ke klien besar' },
            { id: 2, date: '2024-11-24', description: 'Pembayaran Supplier', category: 'Operasional', type: 'expense', amount: 500000, notes: 'Pembayaran bahan baku' },
            { id: 3, date: '2024-11-23', description: 'Gaji Karyawan', category: 'HR', type: 'expense', amount: 1200000, notes: 'Gaji bulan November' },
            { id: 4, date: '2024-11-22', description: 'Kampanye Marketing', category: 'Marketing', type: 'expense', amount: 300000, notes: 'Iklan di media sosial' },
            { id: 5, date: '2024-11-21', description: 'Penerimaan Penjualan Online', category: 'Penjualan', type: 'income', amount: 1800000, notes: 'Penjualan online' },
        ],

        formData: {
            description: '',
            category: '',
            type: 'expense',
            amount: 0,
            date: new Date().toISOString().split('T')[0],
            notes: ''
        },

        get filteredTransactions() {
            return this.transactions.filter(trans => {
                const matchesSearch = trans.description.toLowerCase().includes(this.searchQuery.toLowerCase());
                const matchesType = !this.filterType || trans.type === this.filterType;
                const matchesCategory = !this.filterCategory || trans.category.toLowerCase() === this.filterCategory.toLowerCase();
                return matchesSearch && matchesType && matchesCategory;
            });
        },

        openAddModal() {
            this.isEditing = false;
            this.editingId = null;
            this.formData = {
                description: '',
                category: '',
                type: 'expense',
                amount: 0,
                date: new Date().toISOString().split('T')[0],
                notes: ''
            };
            this.showModal = true;
        },

        editTransaction(transaction) {
            this.isEditing = true;
            this.editingId = transaction.id;
            this.formData = { ...transaction };
            this.showModal = true;
        },

        deleteTransaction(id) {
            if (confirm('Apakah Anda yakin ingin menghapus transaksi ini?')) {
                this.transactions = this.transactions.filter(t => t.id !== id);
            }
        },

        saveTransaction() {
            if (this.isEditing) {
                const index = this.transactions.findIndex(t => t.id === this.editingId);
                if (index !== -1) {
                    this.transactions[index] = { ...this.formData, id: this.editingId };
                }
            } else {
                const newId = Math.max(...this.transactions.map(t => t.id), 0) + 1;
                this.transactions.push({ ...this.formData, id: newId });
            }
            this.closeModal();
        },

        closeModal() {
            this.showModal = false;
            this.isEditing = false;
            this.editingId = null;
            this.formData = {
                description: '',
                category: '',
                type: 'expense',
                amount: 0,
                date: new Date().toISOString().split('T')[0],
                notes: ''
            };
        },

        formatCurrency(value) {
            return new Intl.NumberFormat('id-ID', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0,
            }).format(value);
        },

        getCategoryBadgeClass(category) {
            const classes = {
                'Penjualan': 'bg-blue-500/20 text-blue-400',
                'Gaji': 'bg-purple-500/20 text-purple-400',
                'Operasional': 'bg-green-500/20 text-green-400',
                'Marketing': 'bg-pink-500/20 text-pink-400',
                'HR': 'bg-orange-500/20 text-orange-400',
                'IT': 'bg-indigo-500/20 text-indigo-400',
            };
            return classes[category] || 'bg-gray-500/20 text-gray-400';
        }
    }
}
</script>

</body>
</html>
