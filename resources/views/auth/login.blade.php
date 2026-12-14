@extends('layouts.guest')

@section('title', 'Masuk - MonitoringKeuangan')

@section('content')
<div class="rounded-xl border border-hairline bg-surface p-6 sm:p-8">
    <div class="flex items-center gap-3">
        <span class="flex h-10 w-10 items-center justify-center rounded-md bg-cash text-sm font-extrabold text-cash-ink" aria-hidden="true">MK</span>
        <div>
            <p class="font-bold leading-tight text-ink">MonitoringKeuangan</p>
            <p class="text-xs leading-tight text-muted">Buku kas pribadi Anda</p>
        </div>
    </div>

    <h1 class="mt-6 text-2xl font-bold tracking-tight text-ink">Masuk</h1>
    <p class="mt-1 text-sm text-muted">Lanjutkan ke buku kas Anda.</p>

    @if (session('status'))
        <div class="mt-5 rounded-lg border border-hairline bg-cash-soft px-4 py-3 text-sm text-ink" role="status">{{ session('status') }}</div>
    @endif

    <form action="{{ route('login.store') }}" method="POST" class="mt-6 space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-ink">Alamat email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="nama@example.com"
                required
                autofocus
                autocomplete="email"
                class="w-full rounded-lg border {{ $errors->has('email') ? 'border-expense' : 'border-hairline' }} bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/60 focus:border-cash focus:outline-none focus:ring-2 focus:ring-cash/25"
            >
            @error('email')
                <p class="mt-1.5 text-sm text-expense" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-ink">Kata sandi</label>
            <div class="relative" x-data="{ show: false }">
                <input
                    :type="show ? 'text' : 'password'"
                    id="password"
                    name="password"
                    placeholder="••••••••"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-lg border {{ $errors->has('password') ? 'border-expense' : 'border-hairline' }} bg-surface px-3.5 py-2.5 pr-11 text-sm text-ink placeholder:text-muted/60 focus:border-cash focus:outline-none focus:ring-2 focus:ring-cash/25"
                >
                <button type="button" @click="show = !show" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md p-1.5 text-muted hover:text-ink" aria-label="Tampilkan kata sandi">
                    <svg x-show="!show" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    <svg x-show="show" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243" /></svg>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-sm text-expense" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <label class="flex cursor-pointer items-center">
                <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} class="h-4 w-4 rounded accent-cash">
                <span class="ml-2 text-sm text-muted">Ingat saya</span>
            </label>
            <a href="{{ route('password.request') }}" class="text-sm font-medium text-cash hover:underline">Lupa kata sandi?</a>
        </div>

        <button type="submit" class="w-full rounded-lg bg-cash px-4 py-2.5 text-sm font-semibold text-cash-ink hover:bg-cash-hover">Masuk</button>
    </form>

    <p class="mt-6 text-center text-sm text-muted">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-cash hover:underline">Daftar</a>
    </p>
</div>
@endsection
