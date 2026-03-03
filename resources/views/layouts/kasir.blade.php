<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Kasir') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="shortcut icon" href="{{ asset('logo_pos.png') }}" type="image/x-icon">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
</head>

<body class="font-sans antialiased bg-gray-50 dark:bg-gray-900">
    <div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden">

        {{-- Sidebar --}}
        @include('layouts.sidebar')

        {{-- Content Area --}}
        <div class="flex-1 flex flex-col overflow-hidden">

            {{-- Mobile Header --}}
            <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 lg:hidden">
                <div class="px-4 sm:px-6">
                    <div class="flex items-center justify-between h-16">
                        <button @click="sidebarOpen = true"
                            class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white p-2 -ml-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                        <span class="text-lg font-bold text-gray-800 dark:text-white">POS Sekolah</span>
                        <a href="{{ route('profile.edit') }}"
                            class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white p-2 -mr-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Header Optional --}}
            @isset($header)
                <header class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset
            <!-- Loading Overlay -->
            <div id="globalLoader"
                class="fixed inset-0 z-50 flex items-center justify-center
           bg-slate-900/80 backdrop-blur-sm transition-opacity duration-300">

                <div class="flex flex-col items-center gap-4">
                    <div
                        class="w-12 h-12 border-4 border-blue-500
                    border-t-transparent rounded-full animate-spin">
                    </div>
                    <p class="text-slate-300 text-sm">Memuat...</p>
                </div>
            </div>
            {{-- Main Content --}}
            <main class="flex-1 overflow-y-auto">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 md:px-8">
                    @yield('content')
                </div>
            </main>

        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @yield('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const loader = document.getElementById('globalLoader');

            // Saat halaman selesai load → sembunyikan loader
            window.addEventListener('load', function() {
                loader.classList.add('opacity-0');

                setTimeout(() => {
                    loader.style.display = 'none';
                }, 300);
            });

            // Saat form di-submit → tampilkan loader
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', function() {
                    loader.style.display = 'flex';
                    loader.classList.remove('opacity-0');
                });
            });

        });

        const getSwalTheme = () => {
            const isDark = document.documentElement.classList.contains('dark');
            return {
                background: isDark ? '#1f2937' : '#ffffff', // gray-800 vs white
                color: isDark ? '#f9fafb' : '#111827', // gray-50 vs gray-900
                confirmButtonColor: '#dc2626', // red-600
                cancelButtonColor: '#4b5563', // gray-600
            };
        };
        @if (session('error'))
            const theme = getSwalTheme(); // Fungsi yang kita buat tadi
            Swal.fire({
                icon: 'error',
                title: 'Waduh!',
                text: "{{ session('error') }}",
                background: theme.background,
                color: theme.color,
                confirmButtonColor: '#ef4444'
            });
        @endif
    </script>
</body>

</html>
