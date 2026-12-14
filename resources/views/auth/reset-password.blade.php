@extends('layouts.guest')

@section('title', 'Buat Kata Sandi Baru - MonitoringKeuangan')

@section('content')
<div class="rounded-xl border border-hairline bg-surface p-6 sm:p-8">
    <div class="flex items-center gap-3">
        <span class="flex h-10 w-10 items-center justify-center rounded-md bg-cash text-sm font-extrabold text-cash-ink" aria-hidden="true">MK</span>
        <div>
            <p class="font-bold leading-tight text-ink">MonitoringKeuangan</p>
            <p class="text-xs leading-tight text-muted">Buku kas pribadi Anda</p>
        </div>
    </div>

    <h1 class="mt-6 text-2xl font-bold tracking-tight text-ink">Buat kata sandi baru</h1>
    <p class="mt-1 text-sm text-muted">Masukkan kata sandi baru untuk akun Anda.</p>

    <form action="{{ route('password.update') }}" method="POST" class="mt-6 space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-ink">Alamat email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email" class="w-full rounded-lg border {{ $errors->has('email') ? 'border-expense' : 'border-hairline' }} bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/60 focus:border-cash focus:outline-none focus:ring-2 focus:ring-cash/25">
            @error('email')<p class="mt-1.5 text-sm text-expense" role="alert">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-ink">Kata sandi baru</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required autofocus autocomplete="new-password" class="w-full rounded-lg border {{ $errors->has('password') ? 'border-expense' : 'border-hairline' }} bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/60 focus:border-cash focus:outline-none focus:ring-2 focus:ring-cash/25">
            @error('password')<p class="mt-1.5 text-sm text-expense" role="alert">{{ $message }}</p>@enderror
            <p class="mt-1.5 text-xs text-muted">Minimal 8 karakter dengan kombinasi huruf besar, huruf kecil, angka, dan simbol.</p>
        </div>

        <div>
            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-ink">Konfirmasi kata sandi baru</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required autocomplete="new-password" class="w-full rounded-lg border border-hairline bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/60 focus:border-cash focus:outline-none focus:ring-2 focus:ring-cash/25">
        </div>

        <button type="submit" class="w-full rounded-lg bg-cash px-4 py-2.5 text-sm font-semibold text-cash-ink hover:bg-cash-hover">Simpan kata sandi baru</button>
    </form>
</div>
@endsection
