@extends('layouts.guest')

@section('title', 'Halaman Tidak Ditemukan - MonitoringKeuangan')

@section('content')
<div class="text-center">
    <p class="text-6xl font-extrabold tabular-nums text-ink">404</p>
    <h1 class="mt-4 text-xl font-bold text-ink">Halaman tidak ditemukan</h1>
    <p class="mt-2 text-sm text-muted">Alamat yang Anda cari tidak tersedia atau sudah dipindahkan.</p>
    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="mt-6 inline-block rounded-lg bg-cash px-5 py-2.5 text-sm font-semibold text-cash-ink hover:bg-cash-hover">
        Kembali ke {{ auth()->check() ? 'Dashboard' : 'Masuk' }}
    </a>
</div>
@endsection
