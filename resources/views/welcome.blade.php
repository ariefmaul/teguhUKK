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

    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-200 dark:from-slate-900 dark:to-slate-950">

        {{-- Navbar --}}
        <nav class="flex items-center justify-between px-6 py-4 max-w-7xl mx-auto">
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">
                POS SEKOLAH
            </h1>
            @if (Route::has('login'))
                <nav class="flex items-center justify-end gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal">
                            Log in
                        </a>

                        {{-- @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                                Register
                            </a>
                        @endif --}}
                    @endauth
                </nav>
            @endif
            {{-- <div>
                <a href="{{ route('login') }}"
                    class="px-5 py-2 bg-slate-900 text-white rounded-lg hover:bg-slate-700 transition">
                    Login
                </a>
            </div> --}}
        </nav>

        {{-- Hero Section --}}
        <section class="max-w-7xl mx-auto px-6 py-20 grid lg:grid-cols-2 gap-12 items-center">

            <div>
                <h2 class="text-4xl lg:text-5xl font-bold text-slate-800 dark:text-white leading-tight">
                    Sistem Manajemen Penjualan & Inventaris Sekolah Modern
                </h2>

                <p class="mt-6 text-lg text-slate-600 dark:text-slate-300">
                    Kelola user, barang, supplier, pelanggan, dan laporan dalam satu sistem terintegrasi.
                    Aman, cepat, dan multi-level akses.
                </p>

                <div class="mt-8 flex gap-4">
                    <a href="{{ route('login') }}"
                        class="px-6 py-3 bg-slate-900 text-white rounded-lg shadow-lg hover:bg-slate-700 transition">
                        Masuk Sistem
                    </a>

                    <a href="#fitur"
                        class="px-6 py-3 border border-slate-400 dark:text-white rounded-lg hover:bg-slate-200 dark:hover:bg-slate-800 transition">
                        Lihat Fitur
                    </a>
                </div>
            </div>

            {{-- Preview Card --}}
            <div
                class="bg-white dark:bg-slate-800 shadow-2xl rounded-2xl p-8 border border-slate-200 dark:border-slate-700">
                <h3 class="text-xl font-semibold text-slate-800 dark:text-white mb-4">
                    Dashboard Overview
                </h3>

                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 bg-slate-100 dark:bg-slate-700 rounded-xl">
                        <p class="text-sm text-slate-500 dark:text-white">Total User</p>
                        <p class="text-2xl font-bold dark:text-white">128</p>
                    </div>

                    <div class="p-4 bg-slate-100 dark:bg-slate-700 rounded-xl">
                        <p class="text-sm text-slate-500 dark:text-white">Total Barang</p>
                        <p class="text-2xl font-bold dark:text-white">542</p>
                    </div>

                    <div class="p-4 bg-slate-100 dark:bg-slate-700 rounded-xl">
                        <p class="text-sm text-slate-500 dark:text-white">Supplier</p>
                        <p class="text-2xl font-bold dark:text-white">24</p>
                    </div>

                    <div class="p-4 bg-slate-100 dark:bg-slate-700 rounded-xl">
                        <p class="text-sm text-slate-500 dark:text-white">Pelanggan</p>
                        <p class="text-2xl font-bold dark:text-white">310</p>
                    </div>
                </div>
            </div>

        </section>

        {{-- Features --}}
        <section id="fitur" class="bg-white dark:bg-slate-900 py-20">
            <div class="max-w-7xl mx-auto px-6 text-center">
                <h3 class="text-3xl font-bold text-slate-800 dark:text-white">
                    Fitur Utama Sistem
                </h3>

                <div class="grid md:grid-cols-3 gap-10 mt-12">

                    <div class="p-6 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700">
                        <h4 class="font-semibold text-lg mb-3 dark:text-white">Multi Role Access</h4>
                        <p class="text-slate-600 dark:text-slate-400">
                            Super Admin dan Admin Sekolah dengan pembatasan akses yang aman.
                        </p>
                    </div>

                    <div class="p-6 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700">
                        <h4 class="font-semibold text-lg mb-3 dark:text-white">Manajemen Inventaris</h4>
                        <p class="text-slate-600 dark:text-slate-400">
                            Kelola data barang, status aktif, dan monitoring stok secara real-time.
                        </p>
                    </div>

                    <div class="p-6 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700">
                        <h4 class="font-semibold text-lg mb-3 dark:text-white">Soft Delete & Restore</h4>
                        <p class="text-slate-600 dark:text-slate-400">
                            Data terhapus tidak langsung hilang. Bisa direstore atau dihapus permanen.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        {{-- Footer --}}
        <footer class="text-center py-6 text-slate-500 dark:text-slate-400 text-sm">
            © {{ date('Y') }} POS Sekolah - Sistem Terintegrasi
        </footer>

    </div>


    @if (Route::has('login'))
        <div class="h-14.5 hidden lg:block"></div>
    @endif
</body>

</html>
