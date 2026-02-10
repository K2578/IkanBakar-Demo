# 🐟 Ikan Bakar Nusantara

Sistem e-commerce restoran berbasis Laravel untuk pemesanan menu ikan bakar secara online. Aplikasi ini menyediakan fitur lengkap untuk pelanggan melakukan pemesanan, serta panel admin untuk mengelola menu dan pesanan.

## 📋 Daftar Isi

- [Fitur](#-fitur)
- [Teknologi](#-teknologi)
- [Persyaratan Sistem](#-persyaratan-sistem)
- [Instalasi](#-instalasi)
- [Konfigurasi](#️-konfigurasi)
- [Menjalankan Aplikasi](#-menjalankan-aplikasi)
- [Struktur Proyek](#-struktur-proyek)
- [Dokumentasi API](#-dokumentasi-api)
- [Lisensi](#-lisensi)

## ✨ Fitur

### Fitur Pelanggan (User)

- 🔐 Autentikasi pengguna (Register, Login, Logout)
- 🔑 Login dengan Google (OAuth)
- 📖 Melihat daftar menu dan menu favorit
- 🛒 Keranjang belanja (Cart)
- 📦 Melakukan pemesanan (Checkout)
- 📍 Manajemen alamat pengiriman
- 📋 Riwayat pesanan dan detail pesanan
- 👤 Manajemen profil pengguna

### Fitur Admin

- 📊 Dashboard admin dengan statistik
- 🍽️ Manajemen menu (CRUD)
- 📝 Manajemen pesanan
- 🔄 Filter dan pencarian real-time pada halaman pesanan

### Fitur Lainnya

- 💳 Integrasi pembayaran dengan Xendit
- 📱 Tampilan responsif (Mobile-friendly)
- 🎨 UI modern dengan TailwindCSS

## 🛠 Teknologi

| Teknologi   | Versi       |
| ----------- | ----------- |
| PHP         | ^8.2        |
| Laravel     | ^12.0       |
| MySQL       | 5.7+ / 8.0+ |
| Node.js     | 18+         |
| TailwindCSS | 3.x         |
| Vite        | 5.x         |

### Dependensi Utama

- **Laravel Breeze** - Starter kit autentikasi
- **Laravel Socialite** - OAuth (Login dengan Google)
- **Xendit PHP** - Payment gateway integration

## 💻 Persyaratan Sistem

- PHP >= 8.2
- Composer
- Node.js >= 18
- NPM atau Yarn
- MySQL 5.7+ atau 8.0+
- Git

## 🚀 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/username/ikan-bakar.git
cd ikan-bakar
```

### 2. Install Dependensi

```bash
# Install dependensi PHP
composer install

# Install dependensi Node.js
npm install
```

### 3. Konfigurasi Environment

```bash
# Salin file environment
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Setup Database

```bash
# Buat database baru di MySQL
mysql -u root -p -e "CREATE DATABASE ikkar;"

# Jalankan migrasi
php artisan migrate

# (Opsional) Jalankan seeder untuk data awal
php artisan db:seed
```

### 5. Build Assets

```bash
npm run build
```

## ⚙️ Konfigurasi

### Database

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ikkar
DB_USERNAME=root
DB_PASSWORD=password_anda
```

### Google OAuth (Opsional)

Untuk mengaktifkan login dengan Google:

```env
GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

### Xendit Payment Gateway

Untuk mengaktifkan pembayaran online:

```env
XENDIT_SECRET_KEY=your_xendit_secret_key
```

## 🎮 Menjalankan Aplikasi

### Mode Development

```bash
# Menjalankan semua service sekaligus (server, queue, dan vite)
composer dev
```

Atau jalankan secara terpisah:

```bash
# Terminal 1: Laravel Server
php artisan serve

# Terminal 2: Queue Worker
php artisan queue:listen --tries=1

# Terminal 3: Vite Dev Server
npm run dev
```

Aplikasi akan berjalan di: `http://localhost:8000`

### Mode Production

```bash
# Build assets untuk production
npm run build

# Jalankan server
php artisan serve
```

## 📁 Struktur Proyek

```
ikan-bakar/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Controller untuk panel admin
│   │   │   ├── Auth/           # Controller autentikasi
│   │   │   ├── User/           # Controller untuk panel user
│   │   │   └── ProfileController.php
│   │   ├── Middleware/
│   │   └── Requests/
│   └── Models/
│       ├── Address.php         # Model alamat pengiriman
│       ├── Cart.php            # Model keranjang belanja
│       ├── Menu.php            # Model menu
│       ├── Order.php           # Model pesanan
│       ├── OrderItem.php       # Model item pesanan
│       └── User.php            # Model pengguna
├── database/
│   ├── migrations/             # File migrasi database
│   └── seeders/                # File seeder
├── resources/
│   ├── views/
│   │   ├── admin/              # View untuk panel admin
│   │   ├── auth/               # View autentikasi
│   │   ├── components/         # Blade components
│   │   ├── layouts/            # Layout templates
│   │   ├── profile/            # View profil pengguna
│   │   ├── user/               # View untuk panel user
│   │   ├── cart.blade.php      # Halaman keranjang
│   │   ├── menu.blade.php      # Halaman daftar menu
│   │   ├── welcome.blade.php   # Halaman utama
│   │   ├── kontak.blade.php    # Halaman kontak
│   │   └── tentang.blade.php   # Halaman tentang kami
│   ├── css/
│   └── js/
├── routes/
│   ├── web.php                 # Route web
│   └── auth.php                # Route autentikasi
├── public/                     # File publik
├── config/                     # Konfigurasi aplikasi
├── storage/                    # File storage
└── tests/                      # Unit & Feature tests
```

## 📡 Dokumentasi API

### Routes Utama

| Method | URL          | Deskripsi            |
| ------ | ------------ | -------------------- |
| GET    | `/`          | Halaman utama        |
| GET    | `/menu`      | Halaman daftar menu  |
| GET    | `/tentang`   | Halaman tentang kami |
| GET    | `/kontak`    | Halaman kontak       |
| GET    | `/dashboard` | Dashboard pengguna   |

### Routes User (Memerlukan Autentikasi)

| Method | URL                   | Deskripsi                |
| ------ | --------------------- | ------------------------ |
| GET    | `/user/cart`          | Halaman keranjang        |
| POST   | `/user/cart`          | Tambah item ke keranjang |
| POST   | `/user/cart/checkout` | Checkout pesanan         |
| GET    | `/user/orders`        | Daftar pesanan           |
| GET    | `/user/orders/{id}`   | Detail pesanan           |
| GET    | `/user/address`       | Daftar alamat            |
| POST   | `/user/address`       | Tambah alamat baru       |

### Routes Admin

| Method | URL                  | Deskripsi             |
| ------ | -------------------- | --------------------- |
| GET    | `/admin/dashboard`   | Dashboard admin       |
| GET    | `/admin/menus`       | Daftar menu           |
| POST   | `/admin/menus`       | Tambah menu baru      |
| PUT    | `/admin/menus/{id}`  | Update menu           |
| DELETE | `/admin/menus/{id}`  | Hapus menu            |
| GET    | `/admin/orders`      | Daftar pesanan        |
| PUT    | `/admin/orders/{id}` | Update status pesanan |

## 🧪 Testing

```bash
# Jalankan semua test
composer test

# Atau menggunakan artisan
php artisan test
```

## 📄 Lisensi

Proyek ini dilisensikan di bawah [MIT License](https://opensource.org/licenses/MIT).

---

## 👨‍💻 Kontributor

Dikembangkan dengan ❤️ untuk pecinta ikan bakar Indonesia.

## 📞 Kontak

Untuk pertanyaan atau dukungan, silakan hubungi melalui halaman [Kontak](http://localhost:8000/kontak) di aplikasi.
