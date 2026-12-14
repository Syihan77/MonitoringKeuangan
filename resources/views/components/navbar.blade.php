<!-- Navigation -->
<div class="sticky top-3 z-50 px-3 pt-3 sm:px-4 sm:pt-4">
    <nav aria-label="Navigasi utama" class="mx-auto max-w-6xl overflow-hidden rounded-xl border border-hairline bg-surface/90 shadow-lg shadow-black/5 backdrop-blur">
    <div class="px-4 sm:px-6">
        <div class="flex h-16 items-center justify-between gap-3">
            <!-- Brand -->
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 rounded-md">
                <span class="flex h-9 w-9 items-center justify-center rounded-md bg-cash text-sm font-extrabold text-cash-ink" aria-hidden="true">MK</span>
                <span class="hidden text-base font-bold tracking-tight text-ink sm:inline">MonitoringKeuangan</span>
            </a>

            <!-- Menu Desktop -->
            <div class="hidden items-center gap-1 md:flex">
                <a href="{{ route('dashboard') }}" class="rounded-md px-3 py-2 text-sm {{ request()->routeIs('dashboard') ? 'bg-cash-soft font-semibold text-cash' : 'text-muted hover:bg-raised hover:text-ink' }}">Dashboard</a>
                <a href="{{ route('transactions.index') }}" class="rounded-md px-3 py-2 text-sm {{ request()->routeIs('transactions.*') ? 'bg-cash-soft font-semibold text-cash' : 'text-muted hover:bg-raised hover:text-ink' }}">Transaksi</a>
                <a href="{{ route('reports.index') }}" class="rounded-md px-3 py-2 text-sm {{ request()->routeIs('reports.*') ? 'bg-cash-soft font-semibold text-cash' : 'text-muted hover:bg-raised hover:text-ink' }}">Laporan</a>
            </div>

            @auth
                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Toggle tema -->
                    <button id="theme-toggle" type="button" aria-label="Ganti tema terang atau gelap" aria-pressed="false" class="rounded-md p-2 text-muted hover:bg-raised hover:text-ink">
                        <svg class="h-5 w-5 dark:hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
                        <svg class="hidden h-5 w-5 dark:block" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg>
                    </button>

                    <div class="hidden flex-col items-end md:flex">
                        <p class="text-sm font-semibold leading-tight text-ink">{{ auth()->user()->name }}</p>
                        <p class="text-xs leading-tight text-muted">{{ auth()->user()->email }}</p>
                    </div>
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-cash-soft text-xs font-bold text-cash ring-1 ring-hairline" title="{{ auth()->user()->name }}" aria-hidden="true">
                        {{ collect(explode(' ', auth()->user()->name))->take(2)->map(fn ($word) => strtoupper(substr($word, 0, 1)))->implode('') }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
                        @csrf
                        <button type="submit" class="rounded-md p-2 text-muted hover:bg-raised hover:text-expense" title="Keluar" aria-label="Keluar">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg>
                        </button>
                    </form>

                    <!-- Logout mobile -->
                    <form method="POST" action="{{ route('logout') }}" class="md:hidden">
                        @csrf
                        <button type="submit" class="rounded-md p-2 text-muted hover:bg-raised hover:text-expense" title="Keluar" aria-label="Keluar">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg>
                        </button>
                    </form>
                </div>
            @endauth
        </div>

        <!-- Menu Mobile -->
        <div class="flex gap-1 border-t border-hairline py-2 md:hidden">
            <a href="{{ route('dashboard') }}" class="rounded-md px-3 py-2 text-sm {{ request()->routeIs('dashboard') ? 'bg-cash-soft font-semibold text-cash' : 'text-muted hover:text-ink' }}">Dashboard</a>
            <a href="{{ route('transactions.index') }}" class="rounded-md px-3 py-2 text-sm {{ request()->routeIs('transactions.*') ? 'bg-cash-soft font-semibold text-cash' : 'text-muted hover:text-ink' }}">Transaksi</a>
            <a href="{{ route('reports.index') }}" class="rounded-md px-3 py-2 text-sm {{ request()->routeIs('reports.*') ? 'bg-cash-soft font-semibold text-cash' : 'text-muted hover:text-ink' }}">Laporan</a>
        </div>
    </div>
    </nav>
</div>
