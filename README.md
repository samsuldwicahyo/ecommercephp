# IU PARFUME - E-Commerce Parfum

Aplikasi web e-commerce parfum berbasis **Laravel 12** untuk penjualan parfum pria, wanita, dan unisex.
Project ini menyediakan fitur katalog produk, keranjang, checkout, kupon, pembayaran Midtrans, akun pengguna, serta panel admin.

## Kredit

Dikembangkan oleh **Samsul Dwi Cahyo**.

## Tampilan Aplikasi

> Gunakan 2 screenshot yang kamu kirim dan simpan sebagai file berikut agar tampil di README:
> - `docs/images/home-katalog.png`
> - `docs/images/blog-section.png`

![Tampilan Home/Katalog](docs/images/home-katalog.png)
![Tampilan Blog](docs/images/blog-section.png)

## Fitur Utama

- Autentikasi user (register, login, logout)
- Katalog produk + detail produk
- Pencarian produk
- Keranjang belanja (tambah, hapus, update qty, clear)
- Checkout pesanan
- Integrasi pembayaran Midtrans (Snap)
- Kupon diskon
- Riwayat pesanan user + invoice PDF
- Form kontak
- Dashboard admin:
  - Kelola produk
  - Kelola order
  - Kelola user
  - Kelola review
  - Kelola flash sale
  - Kelola kupon
  - Kelola pesan kontak

## Tech Stack

- PHP `^8.2`
- Laravel `^12`
- SQLite (default)
- Tailwind CSS `^4`
- Vite `^7`
- Midtrans PHP SDK `^2.6`

## Instalasi dan Menjalankan Project

### 1. Clone repository

```bash
git clone https://github.com/samsuldwicahyo/ecommercephp.git
cd ecommercephp
```

### 2. Install dependency backend dan frontend

```bash
composer install
npm install
```

### 3. Setup environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Setup database SQLite (default)

Jika belum ada, buat file database:

```bash
# Linux/macOS
touch database/database.sqlite
```

Untuk Windows (PowerShell):

```powershell
New-Item database\\database.sqlite -ItemType File
```

Lalu jalankan migrasi:

```bash
php artisan migrate
```

### 5. Konfigurasi Midtrans

Isi variabel berikut di `.env`:

```env
MIDTRANS_SERVER_KEY=your_server_key
MIDTRANS_CLIENT_KEY=your_client_key
MIDTRANS_IS_PRODUCTION=false
```

Catatan:
- `false` untuk Sandbox
- `true` untuk Production

### 6. Jalankan aplikasi

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
npm run dev
```

Buka aplikasi di browser:

```text
http://127.0.0.1:8000
```

## Struktur Route Singkat

- Public: home, shop, detail produk, cart, blog, about, contact
- Auth User: checkout, payment, my-account, order history
- Admin: dashboard, produk, order, user, review, flash sale, kontak, kupon

File route: `routes/web.php`

## Perintah Berguna

```bash
php artisan migrate
php artisan db:seed
php artisan optimize:clear
php artisan test
```

## Catatan Keamanan

- Jangan commit file `.env` ke Git
- Jangan hardcode API key/token di source code
- Simpan secret hanya di environment variable

## License

Project ini untuk kebutuhan pengembangan/portofolio. Silakan sesuaikan lisensi sesuai kebutuhan tim.
