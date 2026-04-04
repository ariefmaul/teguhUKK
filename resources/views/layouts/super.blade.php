<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'POS Sekolah') }}</title>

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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
</head>

<body class="font-sans antialiased bg-gradient-to-br from-blue-50 via-white to-purple-50">
    <div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden">

        {{-- Sidebar --}}
        @include('layouts.sidebar')

        {{-- Mobile Backdrop --}}
        <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" @click="sidebarOpen = false"
            class="fixed inset-0 z-20 bg-black/50 backdrop-blur-sm lg:hidden" style="display: none;">
        </div>

        {{-- Content Area --}}
        <div class="flex-1 flex flex-col overflow-hidden lg:ml-72">

            {{-- Mobile Header --}}
            <div class="bg-white/90 backdrop-blur-lg border-b border-white/20 lg:hidden shadow-lg">
                ...
            </div>

            {{-- Header Optional --}}
            @isset($header)
                <header class="bg-white/90 backdrop-blur-lg border-b border-white/20 shadow-lg">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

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
            return {
                background: '#ffffff',
                color: '#111827',
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#4b5563',
            };
        };
        @if (session('error'))
            const theme = getSwalTheme();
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
