# 📁 Struktur File & Navigasi Aplikasi Monitoring Keuangan

## 🔗 Routes yang Tersedia

```php
GET  /login              → Halaman Login
GET  /register           → Halaman Register
GET  /                   → Dashboard (Home)
GET  /transactions       → Manajemen Transaksi
GET  /reports            → Laporan Transaksi
```

## 📂 Struktur File Views

```
resources/views/
├── components/
│   └── navbar.blade.php          ← Navbar Reusable (Shared di semua halaman)
├── auth/
│   ├── login.blade.php           ← Halaman Login
│   └── register.blade.php        ← Halaman Register
├── dashboard.blade.php           ← Dashboard (Home)
├── transactions/
│   └── index.blade.php           ← Manajemen Transaksi
└── reports/
    └── index.blade.php           ← Laporan Transaksi
```

## 🎯 Halaman & Fitur

### 1. **Login** (`/login`)
- ✅ Form login dengan email & password
- ✅ Toggle show/hide password
- ✅ Remember me checkbox
- ✅ Forgot password link
- ✅ Social login buttons (Google, GitHub)
- ✅ Link ke halaman register
- ✅ **Route Name**: `route('login')`

### 2. **Register** (`/register`)
- ✅ Form registrasi dengan nama, email, password
- ✅ Password confirmation
- ✅ Terms & conditions checkbox
- ✅ Social register buttons
- ✅ Link ke halaman login
- ✅ **Route Name**: `route('register')`

### 3. **Dashboard** (`/`)
- ✅ Overview stats (Pendapatan, Pengeluaran, Laba, Margin)
- ✅ Revenue chart
- ✅ Category breakdown
- ✅ Recent transactions
- ✅ Links ke Transaksi & Laporan
- ✅ **Route Name**: `route('dashboard')`

### 4. **Manajemen Transaksi** (`/transactions`)
- ✅ Tabel daftar transaksi
- ✅ Search & filter (tipe, kategori)
- ✅ Create transaksi (modal form)
- ✅ Edit transaksi
- ✅ Delete transaksi
- ✅ Stats overview (Income, Expense, Balance)
- ✅ **Route Name**: `route('transactions.index')`

### 5. **Laporan Transaksi** (`/reports`)
- ✅ Summary cards (Total Income, Expense, Balance)
- ✅ Category breakdown chart
- ✅ Monthly comparison chart
- ✅ Financial metrics table
- ✅ Export PDF & Download Excel buttons
- ✅ **Route Name**: `route('reports.index')`

## 🧭 Navigasi Between Pages

### Navbar Component (`@include('components.navbar')`)
Digunakan di semua halaman utama (Dashboard, Transactions, Reports)

**Menu Items:**
- Dashboard → `{{ route('dashboard') }}`
- Transaksi → `{{ route('transactions.index') }}`
- Laporan → `{{ route('reports.index') }}`
- Logout → `{{ route('login') }}`

**Active State**: Menggunakan `request()->routeIs()` untuk highlight menu aktif

### Direct Links:
- Dashboard → Tombol "Kelola Transaksi" ke `/transactions`
- Dashboard → Tombol "Lihat Laporan" ke `/reports`
- Dashboard → Link "Lihat Semua" di Recent Transactions ke `/transactions`
- Login → Link "Daftar sekarang" ke `/register`
- Register → Link "Masuk sekarang" ke `/login`

## 🎨 UI Components

### Available Icons & Colors:
- **Income**: Green (#10B981)
- **Expense**: Red (#EF4444)
- **Balance**: Blue (#3B82F6)
- **Category Colors**: Blue, Indigo, Purple, Green, Pink

### Responsive Design:
- Mobile: 1 column layout
- Tablet: 2 column layout
- Desktop: 3-4 column layout

## 🚀 Next Steps (Backend Implementation)

1. **Create Controllers**:
   ```bash
   php artisan make:controller AuthController
   php artisan make:controller TransactionController
   php artisan make:controller ReportController
   ```

2. **Create Models & Migrations**:
   ```bash
   php artisan make:model User -m
   php artisan make:model Transaction -m
   ```

3. **Update Routes** with controllers:
   ```php
   Route::post('/login', [AuthController::class, 'login'])->name('login.post');
   Route::post('/register', [AuthController::class, 'register'])->name('register.post');
   Route::post('/transactions', [TransactionController::class, 'store']);
   // ... dll
   ```

4. **Add Middleware**:
   ```php
   Route::middleware('auth')->group(function () {
       Route::get('/', ...)->name('dashboard');
       Route::resource('transactions', TransactionController::class);
       Route::get('/reports', ...)->name('reports.index');
   });
   ```

## 📝 Notes

- Semua halaman menggunakan **Tailwind CSS** untuk styling
- Menggunakan **Alpine.js** untuk interaktif tanpa reload
- Navbar otomatis highlight menu berdasarkan route aktif
- Data transaksi dan laporan saat ini menggunakan mock data (belum terhubung database)
- Siap untuk integrasi dengan backend Laravel
