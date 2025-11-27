<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <title>Daftar - Monitoring Keuangan</title>
</head>
<body class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 min-h-screen flex items-center justify-center py-12">

<!-- Background Elements -->
<div class="absolute inset-0 overflow-hidden">
    <div class="absolute -top-40 -right-40 h-80 w-80 rounded-full bg-blue-500 opacity-5 blur-3xl"></div>
    <div class="absolute -bottom-40 -left-40 h-80 w-80 rounded-full bg-indigo-500 opacity-5 blur-3xl"></div>
</div>

<!-- Register Container -->
<div class="relative w-full max-w-md px-4">
    <div class="space-y-8">
        <!-- Header -->
        <div class="text-center">
            <div class="flex justify-center mb-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 shadow-lg shadow-blue-500/30">
                    <svg class="h-8 w-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">Keuangan Monitor</h1>
            <p class="text-gray-400">Buat akun baru Anda</p>
        </div>

        <!-- Register Form -->
        <form action="#" method="POST" class="space-y-5">
            @csrf
            
            <!-- Full Name Input -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Nama Lengkap</label>
                <div class="relative">
                    <input 
                        type="text" 
                        id="name" 
                        name="name"
                        placeholder="John Doe" 
                        required
                        class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                    >
                    <svg class="absolute right-4 top-3.5 h-5 w-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>

            <!-- Email Input -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email Address</label>
                <div class="relative">
                    <input 
                        type="email" 
                        id="email" 
                        name="email"
                        placeholder="nama@example.com" 
                        required
                        class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                    >
                    <svg class="absolute right-4 top-3.5 h-5 w-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                    </svg>
                </div>
            </div>

            <!-- Password Input -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password</label>
                <div class="relative" x-data="{ show: false }">
                    <input 
                        :type="show ? 'text' : 'password'" 
                        id="password" 
                        name="password"
                        placeholder="••••••••" 
                        required
                        class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                    >
                    <button 
                        type="button"
                        @click="show = !show"
                        class="absolute right-4 top-3.5 text-gray-500 hover:text-gray-300 transition-colors"
                    >
                        <svg x-show="!show" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                        </svg>
                        <svg x-show="show" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3.707 2.293a1 1 0 00-1.414 1.414l14 14a1 1 0 001.414-1.414l-1.473-1.473A10.014 10.014 0 0019.542 10C18.268 5.943 14.478 3 10 3a9.958 9.958 0 00-4.512 1.074l-1.78-1.781zm4.261 4.26l1.514 1.515a2.003 2.003 0 012.45 2.45l1.514 1.514a4 4 0 00-5.478-5.478z" clip-rule="evenodd" />
                            <path d="M15.171 13.576l1.414 1.414A10.016 10.016 0 0020.514 10c-1.274-4.057-5.064-7-9.514-7a9.958 9.958 0 00-2.621.335l2.109 2.109a4 4 0 014.616 4.504l3.588 3.588c.27-.26.52-.541.75-.84H17a1 1 0 10-1.829-.585z" />
                        </svg>
                    </button>
                </div>
                <p class="mt-2 text-xs text-gray-500">Minimal 8 karakter dengan kombinasi huruf, angka, dan simbol</p>
            </div>

            <!-- Confirm Password Input -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">Konfirmasi Password</label>
                <div class="relative" x-data="{ show: false }">
                    <input 
                        :type="show ? 'text' : 'password'" 
                        id="password_confirmation" 
                        name="password_confirmation"
                        placeholder="••••••••" 
                        required
                        class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                    >
                    <button 
                        type="button"
                        @click="show = !show"
                        class="absolute right-4 top-3.5 text-gray-500 hover:text-gray-300 transition-colors"
                    >
                        <svg x-show="!show" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                        </svg>
                        <svg x-show="show" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3.707 2.293a1 1 0 00-1.414 1.414l14 14a1 1 0 001.414-1.414l-1.473-1.473A10.014 10.014 0 0019.542 10C18.268 5.943 14.478 3 10 3a9.958 9.958 0 00-4.512 1.074l-1.78-1.781zm4.261 4.26l1.514 1.515a2.003 2.003 0 012.45 2.45l1.514 1.514a4 4 0 00-5.478-5.478z" clip-rule="evenodd" />
                            <path d="M15.171 13.576l1.414 1.414A10.016 10.016 0 0020.514 10c-1.274-4.057-5.064-7-9.514-7a9.958 9.958 0 00-2.621.335l2.109 2.109a4 4 0 014.616 4.504l3.588 3.588c.27-.26.52-.541.75-.84H17a1 1 0 10-1.829-.585z" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Terms & Conditions -->
            <label class="flex items-start cursor-pointer gap-3">
                <input type="checkbox" name="terms" required class="w-5 h-5 mt-0.5 bg-gray-800 border border-gray-700 rounded focus:ring-2 focus:ring-blue-500 accent-blue-600">
                <span class="text-sm text-gray-400">Saya menyetujui <a href="#" class="text-blue-400 hover:text-blue-300">Syarat & Ketentuan</a> dan <a href="#" class="text-blue-400 hover:text-blue-300">Kebijakan Privasi</a></span>
            </label>

            <!-- Register Button -->
            <button 
                type="submit"
                class="w-full px-4 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-semibold rounded-lg hover:shadow-lg hover:shadow-blue-500/50 transition-all active:scale-95"
            >
                Buat Akun
            </button>
        </form>

        <!-- Divider -->
        <div class="relative">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-700"></div>
            </div>
            <div class="relative flex justify-center text-sm">
                <span class="px-2 bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-gray-400">atau</span>
            </div>
        </div>

        <!-- Social Register -->
        <div class="grid grid-cols-2 gap-4">
            <button type="button" class="px-4 py-3 border border-gray-700 rounded-lg text-gray-300 font-medium hover:border-gray-600 hover:bg-gray-700/30 transition-all flex items-center justify-center space-x-2">
                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 0C4.477 0 0 4.477 0 10c0 4.991 3.657 9.128 8.438 9.878V12.89h-2.54V10h2.54V7.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V10h2.773l-.443 2.89h-2.33v6.989C16.343 19.129 20 14.99 20 10c0-5.523-4.477-10-10-10z" />
                </svg>
                <span>Google</span>
            </button>
            <button type="button" class="px-4 py-3 border border-gray-700 rounded-lg text-gray-300 font-medium hover:border-gray-600 hover:bg-gray-700/30 transition-all flex items-center justify-center space-x-2">
                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 0C4.477 0 0 4.478 0 10.007c0 4.42 2.865 8.17 6.839 9.49.5.092.682-.217.682-.482 0-.237-.008-.868-.013-1.703-2.782.603-3.369-1.34-3.369-1.34-.454-1.156-1.11-1.463-1.11-1.463-.908-.62.069-.608.069-.608 1.003.07 1.531 1.03 1.531 1.03.892 1.529 2.341 1.544 2.914 1.19.092-.926.35-1.545.636-1.9-2.22-.253-4.555-1.11-4.555-4.943 0-1.091.39-1.984 1.029-2.683-.103-.253-.446-1.27.098-2.647 0 0 .84-.269 2.75 1.025A9.578 9.578 0 0110 4.817a9.568 9.568 0 012.503.337c1.909-1.294 2.747-1.025 2.747-1.025.546 1.377.203 2.394.1 2.647.64.699 1.028 1.592 1.028 2.683 0 3.842-2.339 4.687-4.566 4.935.359.309.678.919.678 1.852 0 1.336-.012 2.415-.012 2.743 0 .267.18.578.688.48C17.137 18.173 20 14.423 20 10.007 20 4.478 15.523 0 10 0z" clip-rule="evenodd" />
                </svg>
                <span>GitHub</span>
            </button>
        </div>

        <!-- Login Link -->
        <div class="text-center">
            <p class="text-gray-400">Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-blue-400 hover:text-blue-300 font-semibold transition-colors">Masuk sekarang</a>
            </p>
        </div>
    </div>

    <!-- Security Badge -->
    <div class="mt-8 text-center text-xs text-gray-500 flex items-center justify-center space-x-1">
        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
        </svg>
        <span>Koneksi Anda aman dan terenkripsi</span>
    </div>
</div>

</body>
</html>
