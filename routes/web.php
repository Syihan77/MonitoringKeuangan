<?php

use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Protected Routes (akan ditambahkan middleware auth nanti)
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/transactions', function () {
    return view('transactions.index');
})->name('transactions.index');

Route::get('/reports', function () {
    return view('reports.index');
})->name('reports.index');
