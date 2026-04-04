<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body>

    <div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">

        {{-- Navbar --}}
        <nav class="flex items-center justify-between px-6 py-4 max-w-7xl mx-auto">
            <div class="flex items-center space-x-3">
                <div
                    class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-800">POS Sekolah</h1>
            </div>
            @if (Route::has('login'))
                <nav class="flex items-center justify-end gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="inline-block px-6 py-2.5 bg-white border border-gray-200 hover:border-blue-300 text-gray-700 hover:text-blue-600 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="inline-block px-6 py-2.5 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl text-sm font-medium transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            Masuk
                        </a>
                    @endauth
                </nav>
            @endif
        </nav>

        {{-- Hero Section --}}
        <section class="max-w-7xl mx-auto px-6 py-20">
            <div class="grid lg:grid-cols-2 gap-16 items-center">

                <div>
                    <div class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-6">
                        🚀 Sistem Terintegrasi Modern
                    </div>
                    <h2 class="text-5xl lg:text-6xl font-bold text-gray-800 leading-tight mb-6">
                        Kelola <span
                            class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Penjualan</span>
                        & <span
                            class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Inventaris</span>
                        Sekolah
                    </h2>
                    <p class="text-xl text-gray-600 leading-relaxed mb-8">
                        Platform lengkap untuk mengelola user, barang, supplier, pelanggan, dan laporan dalam satu
                        sistem terintegrasi. Aman, cepat, dan multi-level akses.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 mb-12">
                        <a href="{{ route('login') }}"
                            class="px-8 py-4 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-semibold rounded-xl hover:from-blue-600 hover:to-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1 text-center">
                            Mulai Sekarang
                        </a>
                        <a href="#fitur"
                            class="px-8 py-4 border-2 border-gray-300 text-gray-700 font-semibold rounded-xl hover:border-blue-300 hover:text-blue-600 transition-all duration-200 text-center">
                            Lihat Fitur
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-600">500+</div>
                            <div class="text-sm text-gray-500">Barang Tersedia</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-indigo-600">50+</div>
                            <div class="text-sm text-gray-500">Sekolah Terdaftar</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-purple-600">1000+</div>
                            <div class="text-sm text-gray-500">Transaksi Bulanan</div>
                        </div>
                    </div>
                </div>

                {{-- Dashboard Preview --}}
                <div class="relative">
                    <div
                        class="bg-white rounded-3xl shadow-2xl p-8 border border-gray-100 transform rotate-1 hover:rotate-0 transition-transform duration-300">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-gray-800">Dashboard Overview</h3>
                            <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div class="p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl">
                                <div class="flex items-center justify-between mb-3">
                                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                                    </svg>
                                </div>
                                <p class="text-sm text-gray-600 mb-1">Total User</p>
                                <p class="text-3xl font-bold text-blue-700">128</p>
                            </div>

                            <div class="p-6 bg-gradient-to-br from-green-50 to-green-100 rounded-2xl">
                                <div class="flex items-center justify-between mb-3">
                                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                </div>
                                <p class="text-sm text-gray-600 mb-1">Total Barang</p>
                                <p class="text-3xl font-bold text-green-700">542</p>
                            </div>

                            <div class="p-6 bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl">
                                <div class="flex items-center justify-between mb-3">
                                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <p class="text-sm text-gray-600 mb-1">Supplier</p>
                                <p class="text-3xl font-bold text-purple-700">24</p>
                            </div>

                            <div class="p-6 bg-gradient-to-br from-orange-50 to-orange-100 rounded-2xl">
                                <div class="flex items-center justify-between mb-3">
                                    <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <p class="text-sm text-gray-600 mb-1">Pelanggan</p>
                                <p class="text-3xl font-bold text-orange-700">310</p>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Elements -->
                    <div
                        class="absolute -top-4 -right-4 w-20 h-20 bg-gradient-to-r from-pink-400 to-purple-500 rounded-2xl opacity-20 animate-pulse">
                    </div>
                    <div
                        class="absolute -bottom-6 -left-6 w-16 h-16 bg-gradient-to-r from-blue-400 to-indigo-500 rounded-2xl opacity-30 animate-bounce">
                    </div>
                </div>

            </div>
        </section>

        {{-- Features --}}
        <section id="fitur" class="bg-white py-24">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-16">
                    <h3 class="text-4xl font-bold text-gray-800 mb-4">Fitur Unggulan Sistem</h3>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                        Semua yang Anda butuhkan untuk mengelola operasional sekolah dengan efisien
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">

                    <div
                        class="group p-8 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-3xl hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-blue-100">
                        <div
                            class="w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h4 class="text-2xl font-bold text-gray-800 mb-3">Multi Role Access</h4>
                        <p class="text-gray-600 leading-relaxed">
                            Sistem keamanan berlapis dengan akses terbatas untuk Super Admin, Admin Sekolah, dan Kasir.
                            Setiap role memiliki izin yang sesuai dengan tugasnya.
                        </p>
                    </div>

                    <div
                        class="group p-8 bg-gradient-to-br from-green-50 to-emerald-50 rounded-3xl hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-green-100">
                        <div
                            class="w-16 h-16 bg-gradient-to-r from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                        <h4 class="text-2xl font-bold text-gray-800 mb-3">Manajemen Inventaris</h4>
                        <p class="text-gray-600 leading-relaxed">
                            Kelola data barang secara real-time dengan monitoring stok otomatis, kategori produk, dan
                            sistem diskon yang fleksibel.
                        </p>
                    </div>

                    <div
                        class="group p-8 bg-gradient-to-br from-purple-50 to-pink-50 rounded-3xl hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-purple-100">
                        <div
                            class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </div>
                        <h4 class="text-2xl font-bold text-gray-800 mb-3">Soft Delete & Restore</h4>
                        <p class="text-gray-600 leading-relaxed">
                            Fitur keamanan data dengan soft delete yang memungkinkan pemulihan data yang terhapus secara
                            tidak sengaja.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        {{-- CTA Section --}}
        <section class="py-20 bg-gradient-to-r from-blue-500 to-indigo-600">
            <div class="max-w-4xl mx-auto text-center px-6">
                <h3 class="text-4xl font-bold text-white mb-6">
                    Siap Mengoptimalkan Operasional Sekolah Anda?
                </h3>
                <p class="text-xl text-blue-100 mb-8">
                    Bergabunglah dengan ratusan sekolah yang telah menggunakan sistem kami
                </p>
                <a href="{{ route('login') }}"
                    class="inline-block px-10 py-4 bg-white text-blue-600 font-semibold rounded-xl hover:bg-gray-50 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    Mulai Gratis Sekarang
                </a>
            </div>
        </section>

        {{-- Footer --}}
        <footer class="bg-gray-900 text-white py-12">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid md:grid-cols-4 gap-8">
                    <div>
                        <div class="flex items-center space-x-3 mb-4">
                            <div
                                class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                                </svg>
                            </div>
                            <h4 class="text-xl font-bold">POS Sekolah</h4>
                        </div>
                        <p class="text-gray-400">
                            Sistem terintegrasi untuk manajemen penjualan dan inventaris sekolah modern.
                        </p>
                    </div>
                    <div>
                        <h5 class="font-semibold mb-4">Produk</h5>
                        <ul class="space-y-2 text-gray-400">
                            <li><a href="#" class="hover:text-white transition">Dashboard</a></li>
                            <li><a href="#" class="hover:text-white transition">Manajemen Barang</a></li>
                            <li><a href="#" class="hover:text-white transition">Laporan</a></li>
                        </ul>
                    </div>
                    <div>
                        <h5 class="font-semibold mb-4">Dukungan</h5>
                        <ul class="space-y-2 text-gray-400">
                            <li><a href="#" class="hover:text-white transition">Dokumentasi</a></li>
                            <li><a href="#" class="hover:text-white transition">FAQ</a></li>
                            <li><a href="#" class="hover:text-white transition">Kontak</a></li>
                        </ul>
                    </div>
                    <div>
                        <h5 class="font-semibold mb-4">Kontak</h5>
                        <p class="text-gray-400">
                            Email: support@possekolah.com<br>
                            Telp: (021) 123-4567
                        </p>
                    </div>
                </div>
                <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                    <p>© {{ date('Y') }} POS Sekolah - Sistem Terintegrasi. All rights reserved.</p>
                </div>
            </div>
        </footer>

    </div>

</body>

</html>
