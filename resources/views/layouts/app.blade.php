<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('theme');
                var isDark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
                document.documentElement.classList.toggle('dark', isDark);
            } catch (e) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <title>@yield('title', 'MonitoringKeuangan')</title>
</head>
<body class="bg-canvas font-sans text-ink antialiased min-h-screen">

@include('components.navbar')

@if (session('status'))
    <div class="mx-auto max-w-6xl px-4 sm:px-6 pt-4" x-data="{ open: true }" x-show="open">
        <div class="flex items-center justify-between rounded-lg border border-hairline bg-cash-soft px-4 py-3 text-sm text-ink">
            <span>{{ session('status') }}</span>
            <button type="button" class="text-muted hover:text-ink" @click="open = false" aria-label="Tutup pesan">&times;</button>
        </div>
    </div>
@endif

@yield('content')

<footer class="border-t border-hairline mt-14 py-6">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <p class="text-sm text-muted">&copy; {{ date('Y') }} MonitoringKeuangan — buku kas pribadi Anda.</p>
    </div>
</footer>

<script>
    (function () {
        var toggle = document.getElementById('theme-toggle');
        if (!toggle) return;

        var sync = function () {
            toggle.setAttribute('aria-pressed', document.documentElement.classList.contains('dark') ? 'true' : 'false');
        };

        sync();

        toggle.addEventListener('click', function () {
            var isDark = document.documentElement.classList.toggle('dark');
            try { localStorage.setItem('theme', isDark ? 'dark' : 'light'); } catch (e) {}
            sync();
        });
    })();
</script>

@stack('scripts')
</body>
</html>
