<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <title>Dashboard - Monitoring Keuangan</title>
</head>
<body class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-gray-100">

<!-- Navigation -->
<nav class="sticky top-0 z-50 bg-gray-800/80 backdrop-blur-md border-b border-gray-700">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <!-- Logo -->
            <div class="flex items-center space-x-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600">
                    <svg class="h-6 w-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                    </svg>
                </div>
                <span class="text-xl font-bold bg-gradient-to-r from-blue-400 to-indigo-500 bg-clip-text text-transparent">Monitoring Keuangan</span>
            </div>

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center space-x-1">
                <a href="#" class="px-4 py-2 rounded-lg text-sm font-medium text-blue-400 bg-blue-950/30 hover:bg-blue-950/50 transition-colors">Dashboard</a>
                <a href="#" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-gray-700/30 transition-colors">Laporan</a>
                <a href="#" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-gray-700/30 transition-colors">Analisis</a>
                <a href="#" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-gray-700/30 transition-colors">Pengaturan</a>
            </div>

            <!-- User Profile & Search -->
            <div class="flex items-center space-x-4">
                <button class="hidden md:flex p-2 text-gray-400 hover:text-white hover:bg-gray-700/30 rounded-lg transition-colors">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                </button>
                <div class="flex items-center space-x-3">
                    <div class="hidden md:flex flex-col items-end">
                        <p class="text-sm font-medium">Admin User</p>
                        <p class="text-xs text-gray-400">administrator</p>
                    </div>
                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=128&h=128&fit=crop&crop=faces" alt="User" class="h-9 w-9 rounded-full border-2 border-blue-500/30">
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<div class="relative overflow-hidden pt-8">
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 h-80 w-80 rounded-full bg-blue-500 opacity-5 blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 h-80 w-80 rounded-full bg-indigo-500 opacity-5 blur-3xl"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
        <div class="max-w-3xl">
            <h1 class="text-4xl sm:text-5xl font-bold tracking-tight mb-4">
                <span class="bg-gradient-to-r from-blue-400 to-indigo-500 bg-clip-text text-transparent">Dashboard Monitoring</span>
                <br>
                <span class="text-white">Keuangan Bisnis Anda</span>
            </h1>
            <p class="text-lg text-gray-400 mb-8">Pantau dan kelola seluruh aspek keuangan perusahaan Anda dengan dashboard yang intuitif dan real-time.</p>
            <div class="flex flex-col sm:flex-row gap-4">
                <button class="px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-semibold rounded-lg hover:shadow-lg hover:shadow-blue-500/50 transition-all">
                    Lihat Laporan Lengkap
                </button>
                <button class="px-6 py-3 border border-gray-600 text-gray-300 font-semibold rounded-lg hover:border-gray-400 hover:text-white transition-all">
                    Download Excel
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Stats Section -->
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Card 1 -->
        <div class="group relative overflow-hidden rounded-xl bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-700 hover:border-blue-500/50 p-6 transition-all hover:shadow-lg hover:shadow-blue-500/10">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-500/5 to-indigo-500/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-gray-400">Total Pendapatan</h3>
                    <div class="h-10 w-10 rounded-lg bg-blue-500/20 flex items-center justify-center">
                        <svg class="h-6 w-6 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M8.16 2.75a.75.75 0 00-1.32 0l-.478 1.435a.75.75 0 01-.562.562l-1.435.478a.75.75 0 000 1.32l1.435.478c.261.087.461.287.562.562l.478 1.435a.75.75 0 001.32 0l.478-1.435c.087-.261.287-.461.562-.562l1.435-.478a.75.75 0 000-1.32l-1.435-.478a.75.75 0 01-.562-.562l-.478-1.435z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-3xl font-bold mb-1">Rp 5.2M</p>
                <p class="text-sm text-green-400">+12% dari bulan lalu</p>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="group relative overflow-hidden rounded-xl bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-700 hover:border-indigo-500/50 p-6 transition-all hover:shadow-lg hover:shadow-indigo-500/10">
            <div class="absolute inset-0 bg-gradient-to-r from-indigo-500/5 to-purple-500/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-gray-400">Total Pengeluaran</h3>
                    <div class="h-10 w-10 rounded-lg bg-indigo-500/20 flex items-center justify-center">
                        <svg class="h-6 w-6 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
                <p class="text-3xl font-bold mb-1">Rp 3.1M</p>
                <p class="text-sm text-red-400">+5% dari bulan lalu</p>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="group relative overflow-hidden rounded-xl bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-700 hover:border-green-500/50 p-6 transition-all hover:shadow-lg hover:shadow-green-500/10">
            <div class="absolute inset-0 bg-gradient-to-r from-green-500/5 to-emerald-500/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-gray-400">Laba Bersih</h3>
                    <div class="h-10 w-10 rounded-lg bg-green-500/20 flex items-center justify-center">
                        <svg class="h-6 w-6 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
                <p class="text-3xl font-bold mb-1">Rp 2.1M</p>
                <p class="text-sm text-green-400">+8% dari bulan lalu</p>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="group relative overflow-hidden rounded-xl bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-700 hover:border-purple-500/50 p-6 transition-all hover:shadow-lg hover:shadow-purple-500/10">
            <div class="absolute inset-0 bg-gradient-to-r from-purple-500/5 to-pink-500/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-medium text-gray-400">Margin Laba</h3>
                    <div class="h-10 w-10 rounded-lg bg-purple-500/20 flex items-center justify-center">
                        <svg class="h-6 w-6 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z" />
                        </svg>
                    </div>
                </div>
                <p class="text-3xl font-bold mb-1">40.4%</p>
                <p class="text-sm text-blue-400">+2% dari bulan lalu</p>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Revenue Chart -->
        <div class="lg:col-span-2 rounded-xl bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-700 p-6">
            <div class="mb-6">
                <h2 class="text-lg font-bold text-white mb-2">Grafik Pendapatan Bulanan</h2>
                <p class="text-sm text-gray-400">Trend pendapatan selama 6 bulan terakhir</p>
            </div>
            <div class="h-64 bg-gray-900/50 rounded-lg flex items-center justify-center border border-gray-700/50">
                <div class="text-center">
                    <svg class="h-16 w-16 text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <p class="text-gray-400">Chart akan ditampilkan di sini</p>
                </div>
            </div>
        </div>

        <!-- Top Categories -->
        <div class="rounded-xl bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-700 p-6">
            <div class="mb-6">
                <h2 class="text-lg font-bold text-white mb-2">Kategori Terpopuler</h2>
                <p class="text-sm text-gray-400">Top 5 kategori pengeluaran</p>
            </div>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-2 h-8 bg-gradient-to-t from-blue-500 to-blue-400 rounded-full"></div>
                        <span class="text-sm text-gray-300">Operasional</span>
                    </div>
                    <span class="text-sm font-semibold text-white">35%</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-2 h-8 bg-gradient-to-t from-indigo-500 to-indigo-400 rounded-full"></div>
                        <span class="text-sm text-gray-300">Marketing</span>
                    </div>
                    <span class="text-sm font-semibold text-white">25%</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-2 h-8 bg-gradient-to-t from-purple-500 to-purple-400 rounded-full"></div>
                        <span class="text-sm text-gray-300">IT & Software</span>
                    </div>
                    <span class="text-sm font-semibold text-white">20%</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-2 h-8 bg-gradient-to-t from-green-500 to-green-400 rounded-full"></div>
                        <span class="text-sm text-gray-300">HR & Payroll</span>
                    </div>
                    <span class="text-sm font-semibold text-white">15%</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-2 h-8 bg-gradient-to-t from-pink-500 to-pink-400 rounded-full"></div>
                        <span class="text-sm text-gray-300">Lainnya</span>
                    </div>
                    <span class="text-sm font-semibold text-white">5%</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Transactions -->
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
    <div class="rounded-xl bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-700 p-6">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-white mb-2">Transaksi Terbaru</h2>
                <p class="text-sm text-gray-400">Riwayat 10 transaksi terbaru</p>
            </div>
            <button class="text-sm text-blue-400 hover:text-blue-300 font-medium">Lihat Semua →</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-700">
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-400">Tanggal</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-400">Deskripsi</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-400">Kategori</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-400">Jumlah</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-400">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    <tr class="hover:bg-gray-700/30 transition-colors">
                        <td class="px-4 py-3 text-sm text-gray-300">20 Nov 2024</td>
                        <td class="px-4 py-3 text-sm text-gray-300">Pembayaran Supplier</td>
                        <td class="px-4 py-3 text-sm"><span class="px-3 py-1 rounded-full text-xs bg-blue-500/20 text-blue-400">Operasional</span></td>
                        <td class="px-4 py-3 text-sm font-semibold text-red-400">- Rp 500K</td>
                        <td class="px-4 py-3 text-sm"><span class="px-3 py-1 rounded-full text-xs bg-green-500/20 text-green-400">Terselesaikan</span></td>
                    </tr>
                    <tr class="hover:bg-gray-700/30 transition-colors">
                        <td class="px-4 py-3 text-sm text-gray-300">19 Nov 2024</td>
                        <td class="px-4 py-3 text-sm text-gray-300">Penerimaan Penjualan</td>
                        <td class="px-4 py-3 text-sm"><span class="px-3 py-1 rounded-full text-xs bg-green-500/20 text-green-400">Pendapatan</span></td>
                        <td class="px-4 py-3 text-sm font-semibold text-green-400">+ Rp 2.5M</td>
                        <td class="px-4 py-3 text-sm"><span class="px-3 py-1 rounded-full text-xs bg-green-500/20 text-green-400">Terselesaikan</span></td>
                    </tr>
                    <tr class="hover:bg-gray-700/30 transition-colors">
                        <td class="px-4 py-3 text-sm text-gray-300">18 Nov 2024</td>
                        <td class="px-4 py-3 text-sm text-gray-300">Gaji Karyawan</td>
                        <td class="px-4 py-3 text-sm"><span class="px-3 py-1 rounded-full text-xs bg-purple-500/20 text-purple-400">HR</span></td>
                        <td class="px-4 py-3 text-sm font-semibold text-red-400">- Rp 1.2M</td>
                        <td class="px-4 py-3 text-sm"><span class="px-3 py-1 rounded-full text-xs bg-green-500/20 text-green-400">Terselesaikan</span></td>
                    </tr>
                    <tr class="hover:bg-gray-700/30 transition-colors">
                        <td class="px-4 py-3 text-sm text-gray-300">17 Nov 2024</td>
                        <td class="px-4 py-3 text-sm text-gray-300">Kampanye Marketing</td>
                        <td class="px-4 py-3 text-sm"><span class="px-3 py-1 rounded-full text-xs bg-pink-500/20 text-pink-400">Marketing</span></td>
                        <td class="px-4 py-3 text-sm font-semibold text-red-400">- Rp 300K</td>
                        <td class="px-4 py-3 text-sm"><span class="px-3 py-1 rounded-full text-xs bg-yellow-500/20 text-yellow-400">Pending</span></td>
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

</body>
</html>