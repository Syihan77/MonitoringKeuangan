<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <title>Laporan Transaksi - Monitoring Keuangan</title>
</head>
<body class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-gray-100">

@include('components.navbar')

<div class="min-h-screen">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-gray-800 to-gray-900 border-b border-gray-700">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">Laporan Transaksi</h1>
                    <p class="text-gray-400">Ringkasan saldo dan analisis keuangan bisnis Anda</p>
                </div>
                <div class="flex gap-3">
                    <button class="px-6 py-3 border border-gray-600 text-gray-300 font-semibold rounded-lg hover:border-gray-400 hover:text-white transition-all flex items-center space-x-2 w-fit">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm0 6a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zm10-3a1 1 0 00-1 1v6a1 1 0 001 1h4a1 1 0 001-1v-6a1 1 0 00-1-1h-4z" />
                        </svg>
                        <span>Export PDF</span>
                    </button>
                    <button class="px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-semibold rounded-lg hover:shadow-lg hover:shadow-blue-500/50 transition-all flex items-center space-x-2 w-fit">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 011 1v-4a1 1 0 011 1v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4a1 1 0 011-1z" clip-rule="evenodd" />
                            <path fill-rule="evenodd" d="M5 7a2 2 0 104 0V5a2 2 0 00-2-2H5a2 2 0 00-2 2v2z" clip-rule="evenodd" />
                        </svg>
                        <span>Download Excel</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Total Income -->
            <div class="rounded-xl bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-700 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-gray-400">Total Pemasukan</h3>
                    <div class="h-10 w-10 rounded-lg bg-green-500/20 flex items-center justify-center">
                        <svg class="h-6 w-6 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
                <p class="text-3xl font-bold text-white mb-2">Rp 15.5M</p>
                <p class="text-xs text-green-400">32 transaksi pemasukan</p>
            </div>

            <!-- Total Expense -->
            <div class="rounded-xl bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-700 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-gray-400">Total Pengeluaran</h3>
                    <div class="h-10 w-10 rounded-lg bg-red-500/20 flex items-center justify-center">
                        <svg class="h-6 w-6 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3.293 5.293a1 1 0 011.414 0L10 10.586l5.293-5.293a1 1 0 111.414 1.414L11.414 12l5.293 5.293a1 1 0 01-1.414 1.414L10 13.414l-5.293 5.293a1 1 0 01-1.414-1.414L8.586 12 3.293 6.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
                <p class="text-3xl font-bold text-white mb-2">Rp 9.8M</p>
                <p class="text-xs text-red-400">45 transaksi pengeluaran</p>
            </div>

            <!-- Net Balance -->
            <div class="rounded-xl bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-700 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-gray-400">Saldo Bersih</h3>
                    <div class="h-10 w-10 rounded-lg bg-blue-500/20 flex items-center justify-center">
                        <svg class="h-6 w-6 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
                <p class="text-3xl font-bold text-white mb-2">Rp 5.7M</p>
                <p class="text-xs text-blue-400">Saldo akhir periode</p>
            </div>
        </div>

        <!-- Report Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Breakdown by Category -->
            <div class="rounded-xl bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-700 p-6">
                <h2 class="text-lg font-bold text-white mb-6">Breakdown Pengeluaran per Kategori</h2>
                <div class="space-y-4">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-gray-300">Operasional</span>
                            <span class="text-sm font-semibold text-white">Rp 3.4M (35%)</span>
                        </div>
                        <div class="w-full h-2 bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full w-35 bg-gradient-to-r from-blue-500 to-blue-400"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-gray-300">Marketing</span>
                            <span class="text-sm font-semibold text-white">Rp 2.4M (25%)</span>
                        </div>
                        <div class="w-full h-2 bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full w-25 bg-gradient-to-r from-indigo-500 to-indigo-400"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-gray-300">IT & Software</span>
                            <span class="text-sm font-semibold text-white">Rp 2.0M (20%)</span>
                        </div>
                        <div class="w-full h-2 bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full w-20 bg-gradient-to-r from-purple-500 to-purple-400"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-gray-300">HR & Payroll</span>
                            <span class="text-sm font-semibold text-white">Rp 1.5M (15%)</span>
                        </div>
                        <div class="w-full h-2 bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full w-15 bg-gradient-to-r from-green-500 to-green-400"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-gray-300">Lainnya</span>
                            <span class="text-sm font-semibold text-white">Rp 0.5M (5%)</span>
                        </div>
                        <div class="w-full h-2 bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full w-5 bg-gradient-to-r from-pink-500 to-pink-400"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Monthly Comparison -->
            <div class="rounded-xl bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-700 p-6">
                <h2 class="text-lg font-bold text-white mb-6">Perbandingan Bulanan</h2>
                <div class="space-y-4">
                    <div class="flex items-end gap-3">
                        <div class="flex-1">
                            <p class="text-xs text-gray-400 mb-2">Agustus</p>
                            <div class="flex items-end gap-2 h-24">
                                <div class="flex-1 bg-gradient-to-t from-blue-500 to-blue-400 rounded" style="height: 60%"></div>
                                <div class="flex-1 bg-gradient-to-t from-red-500 to-red-400 rounded" style="height: 45%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-end gap-3">
                        <div class="flex-1">
                            <p class="text-xs text-gray-400 mb-2">September</p>
                            <div class="flex items-end gap-2 h-24">
                                <div class="flex-1 bg-gradient-to-t from-blue-500 to-blue-400 rounded" style="height: 70%"></div>
                                <div class="flex-1 bg-gradient-to-t from-red-500 to-red-400 rounded" style="height: 50%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-end gap-3">
                        <div class="flex-1">
                            <p class="text-xs text-gray-400 mb-2">Oktober</p>
                            <div class="flex items-end gap-2 h-24">
                                <div class="flex-1 bg-gradient-to-t from-blue-500 to-blue-400 rounded" style="height: 65%"></div>
                                <div class="flex-1 bg-gradient-to-t from-red-500 to-red-400 rounded" style="height: 48%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-end gap-3">
                        <div class="flex-1">
                            <p class="text-xs text-gray-400 mb-2">November</p>
                            <div class="flex items-end gap-2 h-24">
                                <div class="flex-1 bg-gradient-to-t from-blue-500 to-blue-400 rounded" style="height: 78%"></div>
                                <div class="flex-1 bg-gradient-to-t from-red-500 to-red-400 rounded" style="height: 49%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-4 flex gap-4 text-xs">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded bg-gradient-to-t from-blue-500 to-blue-400"></div>
                        <span class="text-gray-400">Pemasukan</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded bg-gradient-to-t from-red-500 to-red-400"></div>
                        <span class="text-gray-400">Pengeluaran</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Metrics Table -->
        <div class="rounded-xl bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-700 p-6">
            <h2 class="text-lg font-bold text-white mb-6">Metrik Keuangan</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-700">
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-400">Metrik</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-400">Nilai</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-400">Perubahan</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-400">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        <tr class="hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-3 text-sm font-medium text-white">Profit Margin</td>
                            <td class="px-4 py-3 text-sm text-gray-300">36.8%</td>
                            <td class="px-4 py-3 text-sm text-green-400 font-semibold">+2.3%</td>
                            <td class="px-4 py-3 text-sm"><span class="px-3 py-1 rounded-full text-xs bg-green-500/20 text-green-400">Excellent</span></td>
                        </tr>
                        <tr class="hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-3 text-sm font-medium text-white">ROI</td>
                            <td class="px-4 py-3 text-sm text-gray-300">125%</td>
                            <td class="px-4 py-3 text-sm text-green-400 font-semibold">+15%</td>
                            <td class="px-4 py-3 text-sm"><span class="px-3 py-1 rounded-full text-xs bg-green-500/20 text-green-400">Good</span></td>
                        </tr>
                        <tr class="hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-3 text-sm font-medium text-white">Monthly Growth</td>
                            <td class="px-4 py-3 text-sm text-gray-300">8.4%</td>
                            <td class="px-4 py-3 text-sm text-green-400 font-semibold">+0.5%</td>
                            <td class="px-4 py-3 text-sm"><span class="px-3 py-1 rounded-full text-xs bg-green-500/20 text-green-400">Stable</span></td>
                        </tr>
                        <tr class="hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-3 text-sm font-medium text-white">Operating Cost Ratio</td>
                            <td class="px-4 py-3 text-sm text-gray-300">63.2%</td>
                            <td class="px-4 py-3 text-sm text-red-400 font-semibold">-1.2%</td>
                            <td class="px-4 py-3 text-sm"><span class="px-3 py-1 rounded-full text-xs bg-yellow-500/20 text-yellow-400">Caution</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="border-t border-gray-700 mt-16 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-sm text-gray-400">© 2024 Keuangan Monitor. All rights reserved.</p>
                <div class="flex items-center space-x-6">
                    <a href="#" class="text-sm text-gray-400 hover:text-white transition-colors">Privacy Policy</a>
                    <a href="#" class="text-sm text-gray-400 hover:text-white transition-colors">Terms of Service</a>
                    <a href="#" class="text-sm text-gray-400 hover:text-white transition-colors">Contact</a>
                </div>
            </div>
        </div>
    </footer>
</div>

</body>
</html>
