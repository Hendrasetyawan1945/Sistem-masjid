<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Sistem Informasi Masjid') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        green: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d'
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gradient-to-br from-green-50 via-white to-green-100 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white/80 backdrop-blur-md shadow-lg border-b border-green-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center shadow-lg">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L2 7v10c0 5.55 3.84 9.74 9 11 5.16-1.26 9-5.45 9-11V7l-10-5z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">Sistem Masjid</h1>
                        <p class="text-xs text-gray-600">Manajemen Masjid Digital</p>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#beranda" class="text-gray-700 hover:text-green-600 font-medium transition duration-200">Beranda</a>
                    <a href="#fitur" class="text-gray-700 hover:text-green-600 font-medium transition duration-200">Fitur</a>
                    <a href="#tentang" class="text-gray-700 hover:text-green-600 font-medium transition duration-200">Tentang</a>
                    <a href="#kontak" class="text-gray-700 hover:text-green-600 font-medium transition duration-200">Kontak</a>
                </div>

                <!-- Auth Buttons -->
                <div class="flex items-center space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition duration-200 font-medium">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-green-600 hover:text-green-800 font-medium transition duration-200">
                                Masuk
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition duration-200 font-medium">
                                    Daftar
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="beranda" class="relative py-20 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="space-y-8">
                    <div class="space-y-4">
                        <h1 class="text-5xl lg:text-6xl font-bold text-gray-900 leading-tight">
                            🕌 Sistem Informasi
                            <span class="text-green-600">Masjid</span>
                        </h1>
                        <p class="text-xl text-gray-600 leading-relaxed">
                            Solusi digital terpadu untuk manajemen masjid modern. Kelola keuangan, jadwal, inventaris, dan kegiatan masjid dengan mudah dan efisien.
                        </p>
                    </div>

                    <!-- Features List -->
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-medium">Manajemen Keuangan</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-medium">Jadwal Sholat & Imam</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-medium">Inventaris Masjid</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-medium">Kajian & Kegiatan</span>
                        </div>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="bg-green-600 text-white px-8 py-4 rounded-xl hover:bg-green-700 transition duration-200 font-semibold text-center shadow-lg">
                                🚀 Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="bg-green-600 text-white px-8 py-4 rounded-xl hover:bg-green-700 transition duration-200 font-semibold text-center shadow-lg">
                                🚀 Mulai Sekarang
                            </a>
                            <a href="{{ route('login') }}" class="border-2 border-green-600 text-green-600 px-8 py-4 rounded-xl hover:bg-green-50 transition duration-200 font-semibold text-center">
                                📱 Demo Login
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Right Content - Illustration -->
                <div class="relative">
                    <div class="bg-gradient-to-br from-green-400 to-green-600 rounded-3xl p-8 shadow-2xl transform rotate-3 hover:rotate-0 transition duration-500">
                        <div class="bg-white rounded-2xl p-6 space-y-4">
                            <!-- Mock Dashboard -->
                            <div class="flex items-center justify-between">
                                <h3 class="font-bold text-gray-800">Dashboard Masjid</h3>
                                <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                            </div>
                            
                            <!-- Stats Cards -->
                            <div class="grid grid-cols-2 gap-3">
                                <div class="bg-green-50 p-3 rounded-lg">
                                    <div class="text-2xl font-bold text-green-600">Rp 15M</div>
                                    <div class="text-xs text-gray-600">Saldo Kas</div>
                                </div>
                                <div class="bg-blue-50 p-3 rounded-lg">
                                    <div class="text-2xl font-bold text-blue-600">12</div>
                                    <div class="text-xs text-gray-600">Kajian Aktif</div>
                                </div>
                            </div>

                            <!-- Chart Placeholder -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-end space-x-1 h-16">
                                    <div class="bg-green-400 w-4 h-8 rounded-t"></div>
                                    <div class="bg-green-500 w-4 h-12 rounded-t"></div>
                                    <div class="bg-green-600 w-4 h-16 rounded-t"></div>
                                    <div class="bg-green-400 w-4 h-10 rounded-t"></div>
                                    <div class="bg-green-500 w-4 h-14 rounded-t"></div>
                                </div>
                                <div class="text-xs text-gray-500 mt-2">Grafik Keuangan</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="fitur" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">✨ Fitur Lengkap</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Semua yang Anda butuhkan untuk mengelola masjid dengan efisien dan modern
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 p-8 rounded-2xl hover:shadow-xl transition duration-300">
                    <div class="w-16 h-16 bg-green-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">💰 Manajemen Keuangan</h3>
                    <p class="text-gray-600 mb-4">Kelola pemasukan, pengeluaran, dan saldo kas masjid dengan laporan real-time dan grafik yang mudah dipahami.</p>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• Tracking infak & sedekah</li>
                        <li>• Laporan keuangan otomatis</li>
                        <li>• Export Excel & PDF</li>
                    </ul>
                </div>

                <!-- Feature 2 -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-2xl hover:shadow-xl transition duration-300">
                    <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">🕐 Jadwal Sholat & Imam</h3>
                    <p class="text-gray-600 mb-4">Atur jadwal sholat harian dan jadwal imam dengan sistem yang terintegrasi dan notifikasi otomatis.</p>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• Jadwal sholat otomatis</li>
                        <li>• Manajemen jadwal imam</li>
                        <li>• Khatib Jumat scheduling</li>
                    </ul>
                </div>

                <!-- Feature 3 -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-8 rounded-2xl hover:shadow-xl transition duration-300">
                    <div class="w-16 h-16 bg-purple-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">📦 Inventaris Masjid</h3>
                    <p class="text-gray-600 mb-4">Catat dan pantau semua aset masjid dengan sistem inventaris yang lengkap dan mudah digunakan.</p>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• Tracking kondisi barang</li>
                        <li>• Foto dan dokumentasi</li>
                        <li>• Laporan inventaris</li>
                    </ul>
                </div>

                <!-- Feature 4 -->
                <div class="bg-gradient-to-br from-orange-50 to-orange-100 p-8 rounded-2xl hover:shadow-xl transition duration-300">
                    <div class="w-16 h-16 bg-orange-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M16 6l2.29 2.29-4.88 4.88-4-4L2 16.59 3.41 18l6-6 4 4 6.3-6.29L22 12V6z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">📚 Kajian & Kegiatan</h3>
                    <p class="text-gray-600 mb-4">Kelola jadwal kajian, kegiatan masjid, dan dokumentasi dengan sistem yang terintegrasi.</p>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• Penjadwalan kajian rutin</li>
                        <li>• Upload poster kegiatan</li>
                        <li>• Galeri foto kajian</li>
                    </ul>
                </div>

                <!-- Feature 5 -->
                <div class="bg-gradient-to-br from-red-50 to-red-100 p-8 rounded-2xl hover:shadow-xl transition duration-300">
                    <div class="w-16 h-16 bg-red-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">📢 Pengumuman</h3>
                    <p class="text-gray-600 mb-4">Buat dan kelola pengumuman masjid dengan penjadwalan otomatis dan tampilan yang menarik.</p>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• Penjadwalan pengumuman</li>
                        <li>• Tampilan publik</li>
                        <li>• Notifikasi otomatis</li>
                    </ul>
                </div>

                <!-- Feature 6 -->
                <div class="bg-gradient-to-br from-teal-50 to-teal-100 p-8 rounded-2xl hover:shadow-xl transition duration-300">
                    <div class="w-16 h-16 bg-teal-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 11H7v6h2v-6zm4 0h-2v6h2v-6zm4 0h-2v6h2v-6zm2.5-9H19V1h-2v1H7V1H5v1H4.5C3.11 2 2 3.11 2 4.5v15C2 20.89 3.11 22 4.5 22h15c1.39 0 2.5-1.11 2.5-2.5v-15C22 3.11 20.89 2 19.5 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">📊 Laporan & Analisis</h3>
                    <p class="text-gray-600 mb-4">Dapatkan insight mendalam dengan laporan dan analisis data masjid yang komprehensif.</p>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• Dashboard analytics</li>
                        <li>• Grafik dan chart</li>
                        <li>• Export berbagai format</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Demo Section -->
    <section class="py-20 bg-gradient-to-br from-green-600 to-green-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="max-w-3xl mx-auto">
                <h2 class="text-4xl font-bold text-white mb-6">🎯 Siap Mencoba?</h2>
                <p class="text-xl text-green-100 mb-8">
                    Bergabunglah dengan ratusan masjid yang telah menggunakan sistem kami untuk meningkatkan efisiensi pengelolaan masjid.
                </p>
                
                @guest
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 mb-8">
                        <h3 class="text-2xl font-bold text-white mb-4">🔑 Demo Accounts</h3>
                        <div class="grid md:grid-cols-3 gap-4 text-left">
                            <div class="bg-white/20 rounded-xl p-4">
                                <div class="font-semibold text-white">👑 Admin</div>
                                <div class="text-green-100 text-sm">admin@masjid.com</div>
                                <div class="text-green-100 text-sm">password</div>
                            </div>
                            <div class="bg-white/20 rounded-xl p-4">
                                <div class="font-semibold text-white">💰 Bendahara</div>
                                <div class="text-green-100 text-sm">bendahara@masjid.com</div>
                                <div class="text-green-100 text-sm">password</div>
                            </div>
                            <div class="bg-white/20 rounded-xl p-4">
                                <div class="font-semibold text-white">📚 Sekretaris</div>
                                <div class="text-green-100 text-sm">sekretaris@masjid.com</div>
                                <div class="text-green-100 text-sm">password</div>
                            </div>
                        </div>
                    </div>
                @endguest

                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="bg-white text-green-600 px-8 py-4 rounded-xl hover:bg-gray-100 transition duration-200 font-semibold shadow-lg">
                            🚀 Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="bg-white text-green-600 px-8 py-4 rounded-xl hover:bg-gray-100 transition duration-200 font-semibold shadow-lg">
                            🚀 Coba Demo
                        </a>
                        <a href="{{ route('register') }}" class="border-2 border-white text-white px-8 py-4 rounded-xl hover:bg-white/10 transition duration-200 font-semibold">
                            📝 Daftar Gratis
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <!-- Logo & Description -->
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2L2 7v10c0 5.55 3.84 9.74 9 11 5.16-1.26 9-5.45 9-11V7l-10-5z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold">Sistem Informasi Masjid</h3>
                            <p class="text-gray-400 text-sm">Manajemen Masjid Digital</p>
                        </div>
                    </div>
                    <p class="text-gray-400 mb-4">
                        Solusi terpadu untuk mengelola masjid dengan teknologi modern. Membantu masjid di seluruh Indonesia untuk lebih efisien dan terorganisir.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="font-semibold mb-4">Menu Utama</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#beranda" class="hover:text-white transition duration-200">Beranda</a></li>
                        <li><a href="#fitur" class="hover:text-white transition duration-200">Fitur</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition duration-200">Login</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition duration-200">Daftar</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="font-semibold mb-4">Kontak</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li>📧 hendrasetyawan1945@gmail.com</li>
                        <li>📱 08995210144</li>
                        <li>📍 Padang, Indonesia</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2026 Sistem Informasi Masjid. Dibuat dengan ❤️ untuk kemajuan masjid di Indonesia.</p>
            </div>
        </div>
    </footer>

    <!-- Smooth Scrolling -->
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>