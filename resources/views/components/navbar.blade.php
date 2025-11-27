<!-- Navigation -->
<nav class="sticky top-0 z-50 bg-gray-800/80 backdrop-blur-md border-b border-gray-700">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 hover:opacity-80 transition-opacity">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600">
                    <svg class="h-6 w-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                    </svg>
                </div>
                <span class="text-xl font-bold bg-gradient-to-r from-blue-400 to-indigo-500 bg-clip-text text-transparent hidden sm:inline">Monitoring Keuangan</span>
            </a>

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center space-x-1">
                <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard') ? 'text-blue-400 bg-blue-950/30' : 'text-gray-400 hover:text-white hover:bg-gray-700/30' }} transition-colors">Dashboard</a>
                <a href="{{ route('transactions.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('transactions.*') ? 'text-blue-400 bg-blue-950/30' : 'text-gray-400 hover:text-white hover:bg-gray-700/30' }} transition-colors">Transaksi</a>
                <a href="{{ route('reports.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('reports.*') ? 'text-blue-400 bg-blue-950/30' : 'text-gray-400 hover:text-white hover:bg-gray-700/30' }} transition-colors">Laporan</a>
            </div>

            <!-- User Profile & Logout -->
            <div class="flex items-center space-x-4">
                <button class="hidden md:flex p-2 text-gray-400 hover:text-white hover:bg-gray-700/30 rounded-lg transition-colors" title="Notifikasi">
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
                <a href="{{ route('login') }}" class="hidden md:block px-4 py-2 text-sm font-medium text-gray-400 hover:text-white hover:bg-gray-700/30 rounded-lg transition-colors" title="Logout">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden flex items-center space-x-2">
                <a href="{{ route('login') }}" class="p-2 text-gray-400 hover:text-white hover:bg-gray-700/30 rounded-lg transition-colors">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="md:hidden pb-3 pt-2 space-y-1 border-t border-gray-700">
            <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard') ? 'text-blue-400 bg-blue-950/30' : 'text-gray-400 hover:text-white hover:bg-gray-700/30' }} transition-colors">Dashboard</a>
            <a href="{{ route('transactions.index') }}" class="block px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('transactions.*') ? 'text-blue-400 bg-blue-950/30' : 'text-gray-400 hover:text-white hover:bg-gray-700/30' }} transition-colors">Transaksi</a>
            <a href="{{ route('reports.index') }}" class="block px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('reports.*') ? 'text-blue-400 bg-blue-950/30' : 'text-gray-400 hover:text-white hover:bg-gray-700/30' }} transition-colors">Laporan</a>
        </div>
    </div>
</nav>
