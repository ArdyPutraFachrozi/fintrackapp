# 💰 FinTrack App

Aplikasi manajemen keuangan berbasis web yang dibangun dengan Laravel untuk membantu Anda mengelola dan mencatat keuangan dengan lebih rapi, aman, dan efisien. Cocok untuk kebutuhan personal maupun UMKM.

![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=flat-square&logo=php&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

## 📋 Daftar Isi

- [Fitur Utama](#-fitur-utama)
- [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
- [Screenshot](#-screenshot)
- [Persyaratan Sistem](#-persyaratan-sistem)
- [Instalasi](#-instalasi)
- [Konfigurasi](#-konfigurasi)
- [Cara Menjalankan](#-cara-menjalankan)
- [Struktur Database](#-struktur-database)
- [Fitur Detail](#-fitur-detail)
- [Kontribusi](#-kontribusi)
- [Lisensi](#-lisensi)

## ✨ Fitur Utama

- 📊 **Dashboard Interaktif** - Visualisasi keuangan dengan chart dan statistik real-time
- 💵 **Manajemen Tabungan** - Buat dan kelola multiple tabungan dengan mudah
- 💸 **Pencatatan Transaksi** - Catat pemasukan (income) dan pengeluaran (expense) dengan detail
- 👥 **Sharing Tabungan** - Bagikan tabungan dengan teman atau anggota tim
- 👤 **Manajemen Profil** - Kelola profil pengguna dengan foto dan bio
- 🤝 **Sistem Teman** - Tambahkan teman untuk kolaborasi keuangan
- 📈 **Laporan Bulanan** - Analisis keuangan per bulan dengan grafik
- 🔐 **Autentikasi Lengkap** - Sistem login dan register yang aman
- 🎨 **Admin Panel** - Panel admin menggunakan Filament untuk manajemen data

## 🛠 Teknologi yang Digunakan

- **Backend Framework**: Laravel 10.x
- **PHP Version**: 8.1+
- **Admin Panel**: Filament 3.3
- **Database**: MySQL/MariaDB
- **Frontend**: Blade Templates, CSS, JavaScript
- **Charts**: Chart.js (untuk visualisasi data)

## 📸 Screenshot

> **Catatan**: Tambahkan screenshot aplikasi Anda di sini untuk memberikan preview yang lebih baik.

### Dashboard
![Dashboard](screenshots/dashboard.png)

### Halaman Tabungan
![Tabungan](screenshots/tabungan.png)

### Profil Pengguna
![Profil](screenshots/profil.png)

## 💻 Persyaratan Sistem

- PHP >= 8.1
- Composer
- MySQL/MariaDB atau database SQL lainnya
- Web Server (Apache/Nginx) atau PHP Built-in Server
- Extension PHP yang diperlukan:
  - BCMath
  - Ctype
  - Fileinfo
  - JSON
  - Mbstring
  - OpenSSL
  - PDO
  - Tokenizer
  - XML

## 📦 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/ArdyPutraFachrozi/fintrackapp.git
cd fintrackapp
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fintrackapp
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Jalankan Migration

```bash
php artisan migrate
```

### 6. Buat Storage Link (untuk upload file)

```bash
php artisan storage:link
```

## ⚙️ Konfigurasi

### Konfigurasi Aplikasi

File konfigurasi utama berada di folder `config/`. Pastikan untuk mengatur:

- **App Name**: `APP_NAME` di `.env`
- **App URL**: `APP_URL` di `.env`
- **Database**: Sesuaikan dengan database Anda
- **Storage**: Pastikan folder `storage` dan `public/storage` dapat ditulis

### Konfigurasi Admin Panel

Admin panel dapat diakses di:
- Admin: `/admin`
- FinTrack Panel: `/fintrack`

## 🚀 Cara Menjalankan

### Development Server

```bash
php artisan serve
```

Aplikasi akan berjalan di `http://127.0.0.1:8000`

### Production

Untuk production, pastikan:

1. Set `APP_ENV=production` di `.env`
2. Set `APP_DEBUG=false` di `.env`
3. Optimize aplikasi:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

## 🗄 Struktur Database

### Tabel Utama

- **users** - Data pengguna
- **tabungans** - Data tabungan
- **transaksis** - Data transaksi (income/expense)
- **tabungan_user** - Relasi many-to-many antara tabungan dan user (untuk sharing)
- **friends** - Relasi pertemanan antar user

### Relasi

- User memiliki banyak Tabungan
- Tabungan memiliki banyak Transaksi
- Tabungan dapat di-share ke banyak User
- User dapat memiliki banyak Friends

## 📝 Fitur Detail

### Dashboard
- Total saldo semua tabungan
- Pemasukan bulan ini
- Pengeluaran bulan ini
- Grafik saldo per tabungan
- Grafik pemasukan dan pengeluaran per bulan

### Manajemen Tabungan
- Buat tabungan baru
- Edit dan hapus tabungan
- Lihat detail transaksi per tabungan
- Share tabungan dengan user lain

### Transaksi
- Tambah transaksi (income/expense)
- Edit dan hapus transaksi
- Filter transaksi berdasarkan tabungan
- Lihat riwayat transaksi

### Profil
- Edit profil pengguna
- Upload foto profil
- Edit bio
- Lihat informasi akun

## 🤝 Kontribusi

Kontribusi sangat diterima! Jika Anda ingin berkontribusi:

1. Fork repository ini
2. Buat branch fitur (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan Anda (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buka Pull Request

## 📄 Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).

## 👤 Author

**Ardy Putra Fachrozi**

- GitHub: [@ArdyPutraFachrozi](https://github.com/ArdyPutraFachrozi)
- Email: ardyputraf21@gmail.com

## 🙏 Acknowledgments

- [Laravel](https://laravel.com) - Framework PHP yang luar biasa
- [Filament](https://filamentphp.com) - Admin panel yang powerful
- Semua kontributor open source yang membuat proyek ini mungkin

---

⭐ Jika proyek ini membantu Anda, jangan lupa berikan star!
