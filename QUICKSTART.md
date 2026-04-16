# 🚀 Quick Start Guide - Sistem Informasi Masjid

## 📋 Prerequisites

- PHP 8.2+
- Composer
- SQLite atau MySQL
- ~~Node.js & NPM~~ (Tidak diperlukan - menggunakan CDN)

## ⚡ Installation (3 menit)

### 1. Clone & Setup
```bash
# Masuk ke direktori project
cd sistem-masjid

# Install dependencies
composer install

# Copy environment file (sudah ada)
# cp .env.example .env

# Generate application key (sudah dilakukan)
# php artisan key:generate
```

### 2. Database Setup
```bash
# Run migrations & seeders
php artisan migrate:fresh --seed

# Create storage link
php artisan storage:link
```

### 3. Start Development Server
```bash
# Start Laravel server
php artisan serve

# Akses: http://localhost:8000
```

## ✅ MASALAH SUDAH DIPERBAIKI

### 🔧 Vite Manifest Error - FIXED
- ❌ **Sebelumnya**: Error "Vite manifest not found"
- ✅ **Sekarang**: Menggunakan Tailwind CSS + Alpine.js dari CDN
- ✅ **Benefit**: Tidak perlu Node.js/npm, lebih cepat setup

### 🔧 Database Error - FIXED  
- ❌ **Sebelumnya**: Error "no such table: pengumumen"
- ✅ **Sekarang**: Model Pengumuman menggunakan tabel `pengumumans`
- ✅ **Benefit**: Dashboard bisa load pengumuman dengan benar

## � Default Login Credentials

| Email | Password | Role | Akses |
|-------|----------|------|-------|
| admin@masjid.com | password | Admin | Full access |
| bendahara@masjid.com | password | Bendahara | Keuangan only |
| sekretaris@masjid.com | password | Sekretaris | Kajian only |

## 🎯 First Steps After Login

### 1. Login sebagai Admin
- Buka http://localhost:8000
- Login dengan `admin@masjid.com` / `password`
- Anda akan diarahkan ke Dashboard Admin

### 2. Explore Dashboard
- ✅ Lihat statistik keuangan
- ✅ Grafik pemasukan/pengeluaran
- ✅ Daftar kajian upcoming
- ✅ Pengumuman terbaru

### 3. Test CRUD Operations

#### Manajemen Imam
- Klik "Imam & Ustadz" di sidebar
- ✅ Lihat daftar imam (sudah ada 5 data dummy)
- ✅ Tambah imam baru dengan foto
- ✅ Edit data imam
- ✅ Hapus imam

#### Manajemen Kajian
- Klik "Kajian & Kegiatan" di sidebar
- ✅ Lihat daftar kajian (sudah ada 3 data dummy)
- ✅ Tambah kajian baru dengan poster
- ✅ Edit kajian
- ✅ Ubah status kajian

#### Manajemen Keuangan
- Klik "Keuangan" di sidebar
- ✅ Lihat summary keuangan
- ✅ Tambah transaksi pemasukan/pengeluaran
- ✅ Upload bukti transaksi
- ✅ Edit/hapus transaksi

#### Manajemen Inventaris
- Klik "Inventaris" di sidebar
- ✅ Lihat summary kondisi barang
- ✅ Tambah barang inventaris
- ✅ Upload foto barang
- ✅ Update kondisi barang

## 🔄 Test Role-Based Access

### 1. Login sebagai Bendahara
```
Email: bendahara@masjid.com
Password: password
```
- ✅ Hanya bisa akses Dashboard & Keuangan
- ❌ Tidak bisa akses Imam, Kajian, Inventaris

### 2. Login sebagai Sekretaris
```
Email: sekretaris@masjid.com
Password: password
```
- ✅ Hanya bisa akses Dashboard & Kajian
- ❌ Tidak bisa akses Imam, Keuangan, Inventaris

## � Sample Data yang Tersedia

### Masjid
- **Masjid Al-Ikhlas** (Jakarta Selatan)
- Kapasitas: 500 jamaah
- Tahun berdiri: 1995

### Imam (5 orang)
- Ustadz Muhammad Ridwan (Tafsir & Hadits)
- Ustadz Abdul Rahman (Fiqih)
- Ustadz Hasan Basri (Akhlak & Tasawuf)
- Ustadz Yusuf Ibrahim (Sirah Nabawiyah)
- Ustadz Ahmad Fauzi (Aqidah)

### Kajian (3 kegiatan)
- Kajian Tafsir Al-Quran (Minggu depan)
- Kajian Fiqih Muamalah (2 minggu lagi)
- Kajian Akhlak (3 minggu lagi)

## 🛠️ Development Tips

### File Structure
```
sistem-masjid/
├── app/Http/Controllers/Admin/  # Admin controllers
├── app/Models/                  # Eloquent models
├── resources/views/admin/       # Admin views
├── resources/views/layouts/     # Layout templates
├── database/migrations/         # Database schema
├── database/seeders/           # Sample data
└── routes/web.php              # Route definitions
```

### Adding New Module
1. Create Controller: `php artisan make:controller Admin/ModuleController --resource`
2. Add routes in `routes/web.php`
3. Create views in `resources/views/admin/module/`
4. Update sidebar in `layouts/admin.blade.php`

### Database Operations
```bash
# Reset database
php artisan migrate:fresh --seed

# Create new migration
php artisan make:migration create_table_name

# Create new seeder
php artisan make:seeder TableSeeder
```

## � Troubleshooting

### Error: Storage link not found
```bash
php artisan storage:link
```

### Error: Class not found
```bash
composer dump-autoload
```

### Error: Permission denied
```bash
chmod -R 775 storage bootstrap/cache
```

### Error: Database locked (SQLite)
```bash
# Stop server and restart
php artisan serve
```

## 📱 Mobile Testing

- ✅ Responsive design dengan Tailwind CSS
- ✅ Mobile-friendly sidebar
- ✅ Touch-friendly buttons
- ✅ Optimized forms untuk mobile

## � What's Working

### ✅ Fully Functional
- Authentication & Authorization
- Dashboard dengan grafik
- CRUD Imam (complete)
- CRUD Kajian (complete)
- CRUD Keuangan (complete)
- CRUD Inventaris (complete)
- File upload (foto/dokumen)
- Role-based access control

### 🚧 Partially Working
- Views masih perlu dilengkapi untuk beberapa modul

### ❌ Not Yet Implemented
- Jadwal Sholat
- Pengumuman
- Program Kerja
- Galeri
- Halaman Publik
- Export Excel/PDF

## 🎯 Next Steps

1. **Complete remaining views** (1-2 jam)
2. **Add Jadwal Sholat module** (2-3 jam)
3. **Add Pengumuman module** (1-2 jam)
4. **Create public pages** (3-4 jam)
5. **Add export functionality** (2-3 jam)

## 📞 Support

Jika ada pertanyaan atau error:
1. Check `storage/logs/laravel.log`
2. Pastikan semua dependencies terinstall
3. Pastikan database migrations sudah dijalankan
4. Pastikan storage link sudah dibuat

**Happy Coding! 🚀**