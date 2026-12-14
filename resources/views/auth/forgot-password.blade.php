@extends('layouts.guest')

@section('title', 'Lupa Kata Sandi - MonitoringKeuangan')

@section('content')
<div class="rounded-xl border border-hairline bg-surface p-6 sm:p-8">
    <div class="flex items-center gap-3">
        <span class="flex h-10 w-10 items-center justify-center rounded-md bg-cash text-sm font-extrabold text-cash-ink" aria-hidden="true">MK</span>
        <div>
            <p class="font-bold leading-tight text-ink">MonitoringKeuangan</p>
            <p class="text-xs leading-tight text-muted">Buku kas pribadi Anda</p>
        </div>
    </div>

    <h1 class="mt-6 text-2xl font-bold tracking-tight text-ink">Lupa kata sandi</h1>
    <p class="mt-1 text-sm text-muted">Kami akan mengirim tautan ke email Anda untuk membuat kata sandi baru.</p>

    @if (session('status'))
        <div class="mt-5 rounded-lg border border-hairline bg-cash-soft px-4 py-3 text-sm text-ink" role="status">{{ session('status') }}</div>
    @endif

    <form action="{{ route('password.email') }}" method="POST" class="mt-6 space-y-5">
        @csrf
        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-ink">Alamat email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@example.com" required autofocus autocomplete="email" class="w-full rounded-lg border {{ $errors->has('email') ? 'border-expense' : 'border-hairline' }} bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/60 focus:border-cash focus:outline-none focus:ring-2 focus:ring-cash/25">
            @error('email')<p class="mt-1.5 text-sm text-expense" role="alert">{{ $message }}</p>@enderror
        </div>

        <button type="submit" class="w-full rounded-lg bg-cash px-4 py-2.5 text-sm font-semibold text-cash-ink hover:bg-cash-hover">Kirim tautan reset</button>
    </form>

    <p class="mt-6 text-center text-sm">
        <a href="{{ route('login') }}" class="font-semibold text-cash hover:underline">Kembali masuk</a>
    </p>
</div>
@endsection
