# 🔧 Development Guide - Sistem Informasi Masjid

## 🏗️ Architecture Overview

### Tech Stack
- **Backend**: Laravel 11
- **Frontend**: Blade Templates + Tailwind CSS + Alpine.js
- **Database**: SQLite (development) / MySQL (production)
- **Authentication**: Laravel Breeze (session-based)
- **File Storage**: Local Storage (public disk)
- **Charts**: Chart.js
- **Icons**: Heroicons (SVG)

### Project Structure
```
sistem-masjid/
├── app/
│   ├── Http/
│   │   ├── Controllers/Admin/     # Admin panel controllers
│   │   └── Middleware/            # Custom middleware
│   └── Models/                    # Eloquent models
├── database/
│   ├── migrations/                # Database schema
│   └── seeders/                   # Sample data
├── resources/
│   └── views/
│       ├── layouts/admin.blade.php # Admin layout
│       └── admin/                 # Admin views
├── routes/web.php                 # Route definitions
└── storage/app/public/            # Uploaded files
```

## 🔐 Authentication & Authorization

### User Roles
```php
// User roles with permissions
'admin'      => 'Full access to all modules'
'bendahara'  => 'Dashboard + Keuangan only'
'sekretaris' => 'Dashboard + Kajian only'  
'viewer'     => 'Dashboard only (read-only)'
```

### Role Middleware Usage
```php
// In routes/web.php
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('imam', ImamController::class);
});

Route::middleware(['auth', 'role:admin,bendahara'])->group(function () {
    Route::resource('keuangan', KeuanganController::class);
});
```

### Helper Methods
```php
// In User model
$user->isAdmin()      // true if admin
$user->isBendahara()  // true if bendahara
$user->isSekretaris() // true if sekretaris
$user->isViewer()     // true if viewer
```

## 📊 Database Design

### Core Tables
```sql
-- Main entities
masjids (id, nama_masjid, alamat, ...)
pengurus (id, id_masjid, nama, jabatan, ...)
users (id, id_pengurus, name, email, role, ...)
imams (id, id_masjid, nama, gelar, ...)

-- Activities
kajians (id, id_masjid, id_imam, nama_kajian, ...)
jadwal_sholats (id, id_masjid, tanggal, subuh, ...)
jadwal_imams (id, id_masjid, id_imam, waktu_sholat, hari)
khatib_jumats (id, id_masjid, id_imam, tanggal, tema_khutbah)

-- Finance
kas_masjids (id, id_masjid, id_user, jenis, jumlah, ...)
infak_sedekah (id, id_masjid, nama_donatur, jenis, jumlah, ...)

-- Management
inventaris (id, id_masjid, nama_barang, kondisi, ...)
program_kerjas (id, id_masjid, nama_program, anggaran, ...)
pengumumans (id, id_masjid, id_user, judul, isi, ...)
galeris (id, id_masjid, id_kajian, judul, foto, ...)
```

### Relationships
```php
// One-to-Many
Masjid -> hasMany(Pengurus, Imam, Kajian, KasMasjid, ...)
Imam -> hasMany(JadwalImam, KhatibJumat, Kajian)
User -> hasMany(KasMasjid, Pengumuman)

// Belongs-to
Pengurus -> belongsTo(Masjid)
User -> belongsTo(Pengurus)
Kajian -> belongsTo(Masjid, Imam)
```

## 🎨 UI/UX Guidelines

### Color Scheme (Islamic Theme)
```css
/* Primary Colors */
--green-50:  #f0fdf4   /* Light background */
--green-100: #dcfce7   /* Subtle background */
--green-600: #16a34a   /* Primary buttons */
--green-700: #15803d   /* Hover states */
--green-800: #166534   /* Sidebar */
--green-900: #14532d   /* Dark elements */

/* Status Colors */
--blue-600:  #2563eb   /* Info */
--red-600:   #dc2626   /* Danger */
--yellow-600: #ca8a04  /* Warning */
--purple-600: #9333ea  /* Special */
```

### Component Patterns
```html
<!-- Card Pattern -->
<div class="bg-white rounded-lg shadow-md p-6">
    <h3 class="text-lg font-bold mb-4">Title</h3>
    <!-- Content -->
</div>

<!-- Button Pattern -->
<button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
    Action
</button>

<!-- Status Badge Pattern -->
<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
    Active
</span>
```

### Sidebar Navigation
```php
// Role-based menu visibility
@if(auth()->user()->isAdmin())
    <a href="{{ route('admin.imam.index') }}">Imam & Ustadz</a>
@endif

@if(auth()->user()->isAdmin() || auth()->user()->isBendahara())
    <a href="{{ route('admin.keuangan.index') }}">Keuangan</a>
@endif
```

## 🔄 CRUD Pattern

### Controller Structure
```php
class ExampleController extends Controller
{
    public function index()     // List with pagination
    public function create()    // Show create form
    public function store()     // Save new record
    public function show()      // Show single record
    public function edit()      // Show edit form  
    public function update()    // Update record
    public function destroy()   // Delete record
}
```

### Validation Pattern
```php
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:users',
    'photo' => 'nullable|image|max:2048',
]);
```

### File Upload Pattern
```php
if ($request->hasFile('photo')) {
    $validated['photo'] = $request->file('photo')->store('folder', 'public');
}

// Update with file replacement
if ($request->hasFile('photo')) {
    if ($model->photo) {
        Storage::disk('public')->delete($model->photo);
    }
    $validated['photo'] = $request->file('photo')->store('folder', 'public');
}
```

## 📝 View Patterns

### Layout Structure
```blade
@extends('layouts.admin')
@section('title', 'Page Title')
@section('content')
    <!-- Page content -->
@endsection
@push('scripts')
    <!-- Page-specific scripts -->
@endpush
```

### Form Pattern
```blade
<form action="{{ route('admin.module.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div class="mb-4">
        <label class="block text-gray-700 text-sm font-bold mb-2">Field Name *</label>
        <input type="text" name="field" value="{{ old('field') }}" 
               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('field') border-red-500 @enderror" required>
        @error('field')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
    
    <div class="flex justify-end space-x-3">
        <a href="{{ route('admin.module.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
            Batal
        </a>
        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
            Simpan
        </button>
    </div>
</form>
```

### Table Pattern
```blade
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Column
                </th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($items as $item)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ $item->name }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                    Belum ada data
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $items->links() }}
</div>
```

## 🔧 Development Workflow

### Adding New Module

1. **Create Controller**
```bash
php artisan make:controller Admin/ModuleController --resource
```

2. **Add Routes**
```php
// In routes/web.php
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('module', ModuleController::class);
});
```

3. **Create Views**
```bash
mkdir resources/views/admin/module
# Create: index.blade.php, create.blade.php, edit.blade.php
```

4. **Update Sidebar**
```blade
<!-- In layouts/admin.blade.php -->
<a href="{{ route('admin.module.index') }}" class="...">
    <svg>...</svg>
    Module Name
</a>
```

### Database Changes

1. **Create Migration**
```bash
php artisan make:migration create_modules_table
```

2. **Update Model**
```php
class Module extends Model
{
    protected $fillable = ['field1', 'field2'];
    
    public function relation()
    {
        return $this->belongsTo(RelatedModel::class);
    }
}
```

3. **Create Seeder**
```bash
php artisan make:seeder ModuleSeeder
```

4. **Run Migration**
```bash
php artisan migrate
php artisan db:seed --class=ModuleSeeder
```

## 📊 Dashboard Development

### Adding Statistics Card
```blade
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-600">Metric Name</p>
            <p class="text-2xl font-bold text-green-600">{{ $value }}</p>
        </div>
        <div class="bg-green-100 p-3 rounded-full">
            <svg class="w-8 h-8 text-green-600">...</svg>
        </div>
    </div>
</div>
```

### Adding Chart
```javascript
// In dashboard view
const ctx = document.getElementById('chartId');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($labels),
        datasets: [{
            label: 'Dataset',
            data: @json($data),
            borderColor: 'rgb(34, 197, 94)',
            backgroundColor: 'rgba(34, 197, 94, 0.1)',
        }]
    },
    options: {
        responsive: true,
        // ... chart options
    }
});
```

## 🔍 Testing & Debugging

### Common Commands
```bash
# Check routes
php artisan route:list

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Check logs
tail -f storage/logs/laravel.log

# Database operations
php artisan migrate:status
php artisan migrate:rollback
php artisan db:seed
```

### Debug Tips
```php
// In controllers
dd($variable);           // Dump and die
dump($variable);         // Dump without stopping
logger('Debug message'); // Log to laravel.log

// In views
{{ dump($variable) }}
@dump($variable)
```

## 🚀 Deployment Checklist

### Environment Setup
```bash
# Production .env
APP_ENV=production
APP_DEBUG=false
DB_CONNECTION=mysql
# ... other production settings
```

### Optimization
```bash
# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

### Security
```bash
# Generate new key
php artisan key:generate

# Set proper permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

## 📚 Resources

### Laravel Documentation
- [Laravel 11 Docs](https://laravel.com/docs/11.x)
- [Eloquent ORM](https://laravel.com/docs/11.x/eloquent)
- [Blade Templates](https://laravel.com/docs/11.x/blade)

### UI Framework
- [Tailwind CSS](https://tailwindcss.com/docs)
- [Heroicons](https://heroicons.com/)
- [Chart.js](https://www.chartjs.org/docs/)

### Tools
- [Laravel Debugbar](https://github.com/barryvdh/laravel-debugbar)
- [Laravel IDE Helper](https://github.com/barryvdh/laravel-ide-helper)
- [Telescope](https://laravel.com/docs/11.x/telescope)

---

**Happy Development! 🚀**