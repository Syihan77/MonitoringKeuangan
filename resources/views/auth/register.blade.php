@extends('layouts.guest')

@section('title', 'Daftar - MonitoringKeuangan')

@section('content')
<div class="rounded-xl border border-hairline bg-surface p-6 sm:p-8">
    <div class="flex items-center gap-3">
        <span class="flex h-10 w-10 items-center justify-center rounded-md bg-cash text-sm font-extrabold text-cash-ink" aria-hidden="true">MK</span>
        <div>
            <p class="font-bold leading-tight text-ink">MonitoringKeuangan</p>
            <p class="text-xs leading-tight text-muted">Buku kas pribadi Anda</p>
        </div>
    </div>

    <h1 class="mt-6 text-2xl font-bold tracking-tight text-ink">Buat akun</h1>
    <p class="mt-1 text-sm text-muted">Mulai mencatat pemasukan dan pengeluaran Anda.</p>

    <form action="{{ route('register.store') }}" method="POST" class="mt-6 space-y-5">
        @csrf

        <div>
            <label for="name" class="mb-1.5 block text-sm font-medium text-ink">Nama lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Nama Anda" required autofocus autocomplete="name" class="w-full rounded-lg border {{ $errors->has('name') ? 'border-expense' : 'border-hairline' }} bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/60 focus:border-cash focus:outline-none focus:ring-2 focus:ring-cash/25">
            @error('name')<p class="mt-1.5 text-sm text-expense" role="alert">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-ink">Alamat email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@example.com" required autocomplete="email" class="w-full rounded-lg border {{ $errors->has('email') ? 'border-expense' : 'border-hairline' }} bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/60 focus:border-cash focus:outline-none focus:ring-2 focus:ring-cash/25">
            @error('email')<p class="mt-1.5 text-sm text-expense" role="alert">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-ink">Kata sandi</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required autocomplete="new-password" class="w-full rounded-lg border {{ $errors->has('password') ? 'border-expense' : 'border-hairline' }} bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/60 focus:border-cash focus:outline-none focus:ring-2 focus:ring-cash/25">
            @error('password')<p class="mt-1.5 text-sm text-expense" role="alert">{{ $message }}</p>@enderror
            <p class="mt-1.5 text-xs text-muted">Minimal 8 karakter dengan kombinasi huruf besar, huruf kecil, angka, dan simbol.</p>
        </div>

        <div>
            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-ink">Konfirmasi kata sandi</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required autocomplete="new-password" class="w-full rounded-lg border border-hairline bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/60 focus:border-cash focus:outline-none focus:ring-2 focus:ring-cash/25">
        </div>

        <div>
            <label class="flex cursor-pointer items-start gap-2.5">
                <input type="checkbox" name="terms" {{ old('terms') ? 'checked' : '' }} class="mt-0.5 h-4 w-4 rounded accent-cash">
                <span class="text-sm text-muted">Saya menyetujui Syarat &amp; Ketentuan dan Kebijakan Privasi</span>
            </label>
            @error('terms')<p class="mt-1.5 text-sm text-expense" role="alert">{{ $message }}</p>@enderror
        </div>

        <button type="submit" class="w-full rounded-lg bg-cash px-4 py-2.5 text-sm font-semibold text-cash-ink hover:bg-cash-hover">Buat akun</button>
    </form>

    <p class="mt-6 text-center text-sm text-muted">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-cash hover:underline">Masuk</a>
    </p>
</div>
@endsection
