# 🕌 Sistem Informasi Masjid

Sistem manajemen masjid digital yang lengkap dan modern, dibangun dengan Laravel 11.

## ✨ Fitur Utama

- 💰 **Manajemen Keuangan** - Kelola kas, infak, sedekah dengan laporan real-time
- 🕐 **Jadwal Sholat & Imam** - Atur jadwal sholat dan imam otomatis
- 📦 **Inventaris Masjid** - Catat dan pantau aset masjid
- 📚 **Kajian & Kegiatan** - Kelola jadwal kajian dan dokumentasi
- 📢 **Pengumuman** - Sistem pengumuman dengan penjadwalan
- 👥 **Multi-Role Access** - Admin, Bendahara, Sekretaris, Viewer
- 📊 **Dashboard Analytics** - Grafik dan statistik lengkap
- 🎨 **Islamic Theme** - Desain modern dengan tema islami

## 🚀 Demo

Coba demo sistem dengan akun berikut:

| Role | Email | Password | Akses |
|------|-------|----------|-------|
| Admin | admin@masjid.com | password | Full access |
| Bendahara | bendahara@masjid.com | password | Keuangan only |
| Sekretaris | sekretaris@masjid.com | password | Kajian only |

## 🛠️ Tech Stack

- **Framework**: Laravel 11
- **Database**: SQLite (development) / MySQL (production)
- **Frontend**: Blade Templates + Tailwind CSS + Alpine.js
- **Authentication**: Laravel Breeze
- **Charts**: Chart.js
- **Icons**: Heroicons & Emoji

## 📋 Requirements

- PHP >= 8.2
- Composer
- SQLite/MySQL
- Node.js & NPM (optional, menggunakan CDN)

## ⚡ Quick Start

1. **Clone Repository**
   ```bash
   git clone <repository-url>
   cd sistem-masjid
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Setup**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

5. **Run Application**
   ```bash
   php artisan serve
   ```

6. **Access Application**
   - Website: http://localhost:8000
   - Login: http://localhost:8000/login
   - Register: http://localhost:8000/register

## 📁 Project Structure

```
sistem-masjid/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/           # Admin controllers
│   │   ├── Auth/            # Authentication
│   │   └── Student/         # Student controllers
│   ├── Models/              # Eloquent models
│   └── Services/            # Business logic services
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/            # Sample data seeders
├── resources/
│   └── views/
│       ├── admin/          # Admin panel views
│       ├── auth/           # Login/Register views
│       └── layouts/        # Layout templates
└── routes/
    └── web.php             # Web routes
```

## 🎯 Modules

### ✅ Completed (70%)
- ✅ Authentication & Authorization
- ✅ Dashboard with Analytics
- ✅ Imam Management (CRUD)
- ✅ Kajian Management (CRUD)
- ✅ Keuangan Management (CRUD)
- ✅ Inventaris Management (CRUD)
- ✅ Beautiful Landing Page
- ✅ Custom Login/Register Pages

### 🚧 In Development (30%)
- 🔄 Jadwal Sholat Module
- 🔄 Pengumuman System
- 🔄 Program Kerja Management
- 🔄 Galeri Photos
- 🔄 Public Pages
- 🔄 Advanced Reports & Export

## 🔐 User Roles & Permissions

| Role | Dashboard | Imam | Kajian | Keuangan | Inventaris | Users |
|------|-----------|------|--------|----------|------------|-------|
| **Admin** | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| **Bendahara** | ✅ | ❌ | ❌ | ✅ | ❌ | ❌ |
| **Sekretaris** | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ |
| **Viewer** | ✅ | 👁️ | 👁️ | 👁️ | 👁️ | ❌ |

## 📊 Database Schema

### Core Tables
- `masjids` - Data masjid
- `users` - User accounts dengan roles
- `imams` - Data imam dan ustaz
- `kajians` - Jadwal kajian dan kegiatan
- `kas_masjids` - Transaksi keuangan
- `inventaris` - Aset dan inventaris masjid
- `pengumumans` - Sistem pengumuman

## 🎨 UI/UX Features

- 🎨 **Islamic Green Theme** - Warna hijau yang menenangkan
- 📱 **Responsive Design** - Mobile-friendly di semua device
- ⚡ **Fast Loading** - Optimized dengan CDN
- 🌙 **Clean Interface** - UI yang bersih dan intuitif
- 📊 **Interactive Charts** - Grafik real-time dengan Chart.js
- 🔔 **Alert System** - Notifikasi yang informatif

## 🚀 Deployment

### Development
```bash
php artisan serve
```

### Production
1. Setup web server (Apache/Nginx)
2. Configure database (MySQL/PostgreSQL)
3. Set environment variables
4. Run migrations and seeders
5. Configure file permissions

## 🤝 Contributing

1. Fork the repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

## 📝 License

This project is open-sourced software licensed under the [MIT license](LICENSE).

## 👨‍💻 Developer

**Hendra Setyawan**
- 📧 Email: hendrasetyawan1945@gmail.com
- 📱 Phone: 08995210144
- 📍 Location: Jakarta, Indonesia

## 🙏 Acknowledgments

- Laravel Framework
- Tailwind CSS
- Chart.js
- Heroicons
- Islamic community for inspiration

---

**Dibuat dengan ❤️ untuk kemajuan masjid di Indonesia** 🇮🇩

*"Dan orang-orang yang beriman, lelaki dan perempuan, sebahagian mereka (adalah) menjadi penolong bagi sebahagian yang lain. Mereka menyuruh (mengerjakan) yang ma'ruf, mencegah dari yang munkar..."* - QS. At-Taubah: 71