# MonitoringKeuangan

Buku kas pribadi berbasis web untuk mencatat pemasukan dan pengeluaran, memantau saldo, dan melihat laporan keuangan — dibangun dengan **Laravel 13 + PostgreSQL**, dengan desain "buku kas" dual-theme (Light/Dark) berbasis token semantik.

![Dashboard](docs/screenshots/dashboard-desktop-light.png)

## Galeri Tampilan

### Desktop — Light & Dark

| Light | Dark |
|---|---|
| ![Dashboard Light](docs/screenshots/dashboard-desktop-light.png) | ![Dashboard Dark](docs/screenshots/dashboard-desktop-dark.png) |
| ![Login Light](docs/screenshots/login-desktop-light.png) | ![Login Dark](docs/screenshots/login-desktop-dark.png) |
| ![Transaksi Light](docs/screenshots/transactions-desktop-light.png) | ![Transaksi Dark](docs/screenshots/transactions-desktop-dark.png) |
| ![Modal Transaksi Light](docs/screenshots/transactions-modal-desktop-light.png) | ![Modal Transaksi Dark](docs/screenshots/transactions-modal-desktop-dark.png) |
| ![Laporan Light](docs/screenshots/reports-desktop-light.png) | ![Laporan Dark](docs/screenshots/reports-desktop-dark.png) |

### Mobile

| Login | Dashboard | Modal Transaksi | Laporan |
|---|---|---|---|
| ![Login Mobile](docs/screenshots/login-mobile-light.png) | ![Dashboard Mobile](docs/screenshots/dashboard-mobile-light.png) | ![Modal Mobile](docs/screenshots/transactions-modal-mobile-light.png) | ![Laporan Mobile](docs/screenshots/reports-mobile-light.png) |

Semua screenshot (20 gambar: 5 tampilan × desktop 1440×900 & mobile 390×844 × Light/Dark) tersedia di [`docs/screenshots/`](docs/screenshots/) dan dihasilkan otomatis dengan Playwright.

## Fitur Utama

- **Autentikasi lengkap** — registrasi, login dengan *remember me*, logout, serta lupa & reset password via email; semua endpoint sensitif ter-throttle
- **Dashboard buku kas** — saldo bersih bulan ini sebagai angka utama, ringkasan pemasukan/pengeluaran/margin laba, grafik arus kas 6 bulan, dan kategori pengeluaran teratas
- **CRUD transaksi** — tambah, edit, hapus, cari, dan filter (tipe, kategori) melalui modal yang sepenuhnya aksesibel (focus trap, Esc, klik backdrop)
- **Input nominal Rupiah berformat ribuan** — ketik `150000`, tampil `150.000`; yang dikirim ke server tetap angka bersih sehingga validasi numerik server aman
- **Laporan & metrik** — filter periode (Semua / Bulan Ini / 30 Hari Terakhir), breakdown pengeluaran per kategori, perbandingan bulanan, serta metrik profit margin, operating cost ratio, dan pertumbuhan bulanan
- **Export** — laporan sebagai **PDF** (DomPDF) dan **Excel/CSV** (UTF-8 BOM, aman dibuka di spreadsheet)
- **Dual-theme** — Light (kertas `#F8F7F4`) dan Dark (ungu-hitam `#121118`) melalui token CSS semantik, toggle di navbar, tersimpan di `localStorage`, mengikuti preferensi sistem secara default

## Konsep Desain "Buku Kas"

Desainnya meniru buku catatan kas: angka saldo menjadi pembuka halaman, data disajikan sebagai ledger dengan nominal rata kanan (`tabular-nums`), garis pemisah hairline sebagai pembentuk kelompok, dan satu aksen warna yang dipakai hemat. Tema didefinisikan lewat CSS custom properties di `resources/css/app.css` (Tailwind v4 `@theme inline` + `@custom-variant dark`), sehingga seluruh komponen — termasuk grafik — berganti warna seketika saat toggle diklik, tanpa reload.

| Token | Light | Dark |
|---|---|---|
| `--bg-canvas` | `#F8F7F4` | `#121118` |
| `--bg-surface` | `#FFFFFF` | `#191822` |
| `--border-hairline` | `#E3E0EE` | `#2A2838` |
| `--text-primary` | `#191724` | `#ECEAF4` |
| `--accent-cash` (primer) | `#5829B8` | `#9F7AEA` |
| `--accent-cash-soft` | `#EFEAFD` | `#241B38` |
| `--accent-expense` | `#B3402A` | `#E07B5C` |

Tipografi: **Plus Jakarta Sans** untuk seluruh antarmuka.

## Keamanan & QA

- **Isolasi data antar-user (anti-IDOR)** — setiap query transaksi, dashboard, dan laporan ter-scope `user_id`; update/hapus milik orang lain ditolak 404 (anti-enumerasi)
- **Invalidasi sesi pasca-reset password** — reset yang berhasil mencabut seluruh sesi aktif lain milik user dan me-rotasi remember token
- **Proteksi CSV formula injection** — sel teks export yang diawali `=`, `+`, `-`, `@`, tab, atau CR di-escape dengan awalan apostrof
- **Validasi nominal berlapis** — `numeric|gt:0|max:9999999999999.99` di server (menolak overflow desimal), whitelist enum tipe/status, kategori harus ada, dan `user_id` tidak dapat di-mass-assign
- **Rate limiting** — login & lupa password `throttle:5,1`, registrasi `throttle:6,1`
- **Anti-enumerasi** — respons lupa password generik dan identik untuk email terdaftar maupun tidak
- **Tanpa XSS** — tidak ada output tak-terescape di Blade; frontend memakai `x-text` Alpine secara konsisten
- **Pengujian** — **23 PHPUnit feature tests lulus** (80 assertions: auth, CRUD + isolasi, laporan & export, regressi keamanan F1–F6), ditambah verifikasi **Playwright E2E** atas seluruh alur pengguna (13/13 langkah PASS, 0 console error) dan `composer audit` bersih dari advisory

## Tech Stack

| Layer | Teknologi |
|---|---|
| Backend | Laravel 13.46 (PHP ^8.3; lingkungan pengembangan PHP 8.5.9) |
| Database | PostgreSQL (SQLSTATE via PDO pgsql) |
| Frontend | Blade + Alpine.js (CDN) + Tailwind CSS v4 |
| Build | Vite 7 + `laravel-vite-plugin` |
| Export PDF | Barryvdh DomPDF · Export Excel via CSV streaming |
| Font | Plus Jakarta Sans |

## Struktur Folder Penting

```
app/
├── Http/Controllers/   Auth, Dashboard, Transaction, Report
├── Models/             User, Transaction, Category
bootstrap/              Konfigurasi aplikasi & middleware
config/                 Konfigurasi framework (auth, database, session, …)
database/
├── migrations/         users, categories, transactions, cache, jobs
├── factories/          User, Category, Transaction
└── seeders/            Kategori bawaan + user demo + transaksi contoh
docs/
└── screenshots/        20 screenshot aplikasi (desktop/mobile × light/dark)
resources/
├── css/app.css         Sistem token tema dual-theme
├── js/                 Bootstrap aplikasi frontend
└── views/              Blade: layouts, auth, dashboard, transaksi, laporan
routes/web.php          Seluruh route web (guest + auth)
tests/Feature/          Auth, Transaction, Report, SecurityFix
```

## Instalasi Lokal

Prasyarat: PHP ^8.3 (dengan ekstensi `pdo_pgsql`), Composer 2, Node.js 20+, dan PostgreSQL yang berjalan.

```bash
# 1. Clone & masuk ke folder proyek
git clone <url-repo>
cd MonitoringKeuangan

# 2. Buat database PostgreSQL (sesuaikan nama bila perlu)
psql -U postgres -c "CREATE DATABASE monitoringkeuangan;"

# 3. Dependensi PHP & JavaScript
composer install
npm install

# 4. Konfigurasi lingkungan
cp .env.example .env        # Windows PowerShell: Copy-Item .env.example .env
php artisan key:generate
```

Lalu sesuaikan nilai database di `.env` (default dari `.env.example` sudah menunjuk PostgreSQL lokal):

```dotenv
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=monitoringkeuangan
DB_USERNAME=postgres
DB_PASSWORD=<password-postgresql-anda>
```

```bash
# 5. Migrasi + seeder (membuat tabel dan data contoh)
php artisan migrate --seed

# 6. Build aset frontend
npm run build
#    — atau jalankan mode development dengan HMR:
npm run dev

# 7. Jalankan server
php artisan serve
#    Buka http://127.0.0.1:8000
```

**Akun demo** (hasil seeder — segera ganti/hapus di luar lingkungan pengembangan):

| Email | Password |
|---|---|
| `test@example.com` | `password` |

Alternatif satu perintah untuk pengembangan (server + queue + log + Vite sekaligus): `composer dev`.

## Pengujian

```bash
php artisan test
```

Menjalankan 23 feature tests: autentikasi, CRUD transaksi & isolasi antar-user, filter periode dan export laporan, serta regressi keamanan (invalidasi sesi, batas nominal, escape CSV, anti-enumerasi, throttle registrasi).

## Dokumentasi Lain

- [`README_FRONTEND.md`](README_FRONTEND.md) — ringkasan fitur frontend
- [`NAVIGATION_GUIDE.md`](NAVIGATION_GUIDE.md) — struktur file & navigasi halaman
- [`PAGES_DOCUMENTATION.md`](PAGES_DOCUMENTATION.md) — dokumentasi tiap halaman dan fiturnya
- [`SUMMARY.txt`](SUMMARY.txt) — ringkasan status implementasi

## Lisensi

Proyek ini bersifat open-source di bawah lisensi MIT.
