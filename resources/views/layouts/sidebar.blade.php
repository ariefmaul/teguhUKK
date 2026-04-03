<aside x-cloak
    class="fixed top-0 left-0 z-40 h-screen w-64 dark:bg-slate-900
           border-r dark:border-slate-800
           transition-transform duration-300 ease-in-out
           lg:translate-x-0 lg:static lg:w-64
           flex flex-col"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

    @php
        $role = Auth::user()?->role?->nama_role ?? null;
    @endphp

    <!-- Logo -->

    <div class="h-20 flex items-center px-6 border-b dark:border-slate-800">
        <img src="{{ asset('logo_pos.png') }}" alt="Logo" class="w-10 h-10 mr-3">
        <div>
            <h1 class="text-lg font-bold dark:text-white tracking-wide">
                POS Koperasi
            </h1>
            @if (auth()->user()->role->nama_role === 'super_admin')
                <p class="text-xs dark:text-slate-400 mt-1">
                    {{ auth()->user()->name }}
                </p>
            @else
                <p class="text-xs dark:text-slate-400 mt-1">
                    {{ auth()->user()->sekolah->nama_sekolah }}
                </p>
            @endif
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-3 py-6 space-y-1 overflow-y-auto">

        @if ($role === 'super_admin')
            <p class="px-3 text-xs dark:text-slate-500 text-gray-800 uppercase tracking-wider mb-2">
                Administrator
            </p>

            <a href="{{ route('dashboard.super') }}"
                class="group flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition relative
               {{ request()->routeIs('dashboard.super')
                   ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
                   : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">

                <!-- Active Indicator -->
                @if (request()->routeIs('dashboard.super'))
                    <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                @endif

                <span>Dashboard</span>
            </a>
            <a href="{{ route('users.index') }}"
                class="group flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition relative
               {{ request()->routeIs('users.*')
                   ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
                   : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">

                @if (request()->routeIs('users.*'))
                    <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                @endif

                <span>Manajemen User</span>
            </a>
            <a href="{{ route('sekolah.index') }}"
                class="group flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition relative
               {{ request()->routeIs('sekolah.*')
                   ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
                   : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">

                @if (request()->routeIs('sekolah.*'))
                    <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                @endif

                <span>Manajemen Sekolah</span>
            </a>
            <a href="{{ route('masterKategori.index') }}"
                class="group flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition relative
               {{ request()->routeIs('masterKategori.*') ||
               request()->routeIs('kategori.*') ||
               request()->routeIs('kelompokKategori.*')
                   ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
                   : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">

                @if (request()->routeIs('masterKategori.*') ||
                        request()->routeIs('kategori.*') ||
                        request()->routeIs('kelompokKategori.*'))
                    <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                @endif

                <span>Master Kategori</span>
            </a>
            <a href="{{ route('barang.index') }}"
                class="group flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition relative
               {{ request()->routeIs('barang.*')
                   ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
                   : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">

                @if (request()->routeIs('barang.*'))
                    <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                @endif

                <span>Management Barang</span>
            </a>
            <a href="{{ route('masterPelanggan.index') }}"
                class="group flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition relative
               {{ request()->routeIs('masterPelanggan.*') ||
               request()->routeIs('pelanggan.*') ||
               request()->routeIs('kelompok-pelanggan.*')
                   ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
                   : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">

                @if (request()->routeIs('masterPelanggan.*') ||
                        request()->routeIs('pelanggan.*') ||
                        request()->routeIs('kelompok-pelanggan.*'))
                    <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                @endif

                <span>Master Pelanggan</span>
            </a>
            <a href="{{ route('supplier.index') }}"
                class="group flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition relative
               {{ request()->routeIs('supplier.*')
                   ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
                   : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">

                @if (request()->routeIs('supplier.*'))
                    <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                @endif

                <span>Manajemen Supplier</span>
            </a>


            {{-- Dropdown Trash --}}
            <div x-data="{ open: {{ request()->routeIs('trash.*') ? 'true' : 'false' }} }" class="space-y-1">

                {{-- Trigger --}}
                <button @click="open = !open"
                    class="w-full flex items-center justify-between px-4 py-2.5 rounded-lg text-sm font-medium transition
        {{ request()->routeIs('trash.*')
            ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
            : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">

                    <span>Trash</span>
                    <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-90' : ''" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>

                {{-- Dropdown Item --}}
                <div x-show="open" x-collapse class="ml-4 space-y-1">

                    {{-- User --}}
                    <a href="{{ route('trash.user') }}"
                        class="flex items-center px-4 py-2 rounded-lg text-sm transition relative
            {{ request()->routeIs('trash.user')
                ? 'dark:bg-slate-800 dark:text-white bg-blue-500 text-sky-50'
                : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">
                        User
                    </a>

                    {{-- Barang --}}
                    <a href="{{ route('trash.barang') }}"
                        class="flex items-center px-4 py-2 rounded-lg text-sm transition relative
            {{ request()->routeIs('trash.barang')
                ? 'dark:bg-slate-800 dark:text-white bg-blue-500 text-sky-50'
                : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">
                        Barang
                    </a>

                    {{-- Kategori --}}
                    <a href="{{ route('trash.kategori') }}"
                        class="flex items-center px-4 py-2 rounded-lg text-sm transition relative
            {{ request()->routeIs('trash.kategori')
                ? 'dark:bg-slate-800 dark:text-white bg-blue-500 text-sky-50'
                : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">
                        Kategori
                    </a>

                    {{-- Pelanggan --}}
                    <a href="{{ route('trash.pelanggan') }}"
                        class="flex items-center px-4 py-2 rounded-lg text-sm transition relative
            {{ request()->routeIs('trash.pelanggan')
                ? 'dark:bg-slate-800 dark:text-white bg-blue-500 text-sky-50'
                : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">
                        Pelanggan
                    </a>

                </div>
            </div>
        @endif

        @if ($role === 'admin_sekolah')
            <p class="px-3 text-xs text-slate-500 uppercase tracking-wider mb-2 mt-6">
                Operasional
            </p>

            <a href="{{ route('dashboard.admin') }}"
                class="group flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition relative
               {{ request()->routeIs('dashboard.admin')
                   ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
                   : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">

                @if (request()->routeIs('dashboard.admin'))
                    <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                @endif

                <span>Dashboard</span>
            </a>
            <a href="{{ route('transaksi.index') }}"
                class="group flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition relative
                {{ request()->routeIs('transaksi.index')
                    ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
                    : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">

                @if (request()->routeIs('transaksi.index'))
                    <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                @endif

                <span>Transaksi</span>
            </a>
            <a href="{{ route('pembelian.index') }}"
                class="group flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition relative
                {{ request()->routeIs('pembelian.*')
                    ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
                    : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">

                @if (request()->routeIs('pembelian.*'))
                    <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                @endif

                <span>Pembelian</span>
            </a>
            <a href="{{ route('users.index') }}"
                class="group flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition relative
               {{ request()->routeIs('users.*')
                   ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
                   : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover=text-white hover:bg-blue-400 hover:text-sky-50' }}">

                @if (request()->routeIs('users.*'))
                    <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                @endif

                <span>Management User</span>
            </a>
            <a href="{{ route('laporan.pendapatan') }}"
                class="group flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition relative
               {{ request()->routeIs('laporan.*')
                   ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
                   : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover=text-white hover:bg-blue-400 hover:text-sky-50' }}">

                @if (request()->routeIs('laporan.*'))
                    <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                @endif

                <span>Laporan Pendapatan</span>
            </a>
            <a href="{{ route('supplier.index') }}"
                class="group flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition relative
                {{ request()->routeIs('supplier.*')
                    ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
                    : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">

                @if (request()->routeIs('supplier.*'))
                    <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                @endif

                <span>Management Supplier</span>
            </a>
            <a href="{{ route('masterKategori.index') }}"
                class="group flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition relative
               {{ request()->routeIs('masterKategori.*') ||
               request()->routeIs('kategori.*') ||
               request()->routeIs('kelompokKategori.*')
                   ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
                   : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">

                @if (request()->routeIs('masterKategori.*') ||
                        request()->routeIs('kategori.*') ||
                        request()->routeIs('kelompokKategori.*'))
                    <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                @endif

                <span>Master Kategori</span>
            </a>
            <a href="{{ route('barang.index') }}"
                class="group flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition relative
               {{ request()->routeIs('barang.*')
                   ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
                   : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">

                @if (request()->routeIs('barang.*'))
                    <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                @endif

                <span>Management Barang</span>
            </a>

            {{-- <a href="{{ route('masterPelanggan.index') }}"
                class="group flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition relative
               {{ request()->routeIs('masterPelanggan.*') ||
               request()->routeIs('pelanggan.*') ||
               request()->routeIs('kelompok-pelanggan.*')
                   ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
                   : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">

                @if (request()->routeIs('masterPelanggan.*') || request()->routeIs('pelanggan.*') || request()->routeIs('kelompok-pelanggan.*'))
                    <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                @endif

                <span>Master Pelanggan</span>
            </a> --}}
            <a href="{{ route('kelompok-pelanggan.index') }}"
                class="group flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition relative
               {{ request()->routeIs('kelompok-pelanggan.*')
                   ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
                   : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">

                @if (request()->routeIs('kelompok-pelanggan.*'))
                    <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                @endif

                <span>Kelompok Pelanggan</span>
            </a>
            <a href="{{ route('pelanggan.index') }}"
                class="group flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition relative
               {{ request()->routeIs('pelanggan.*')
                   ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
                   : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">

                @if (request()->routeIs('pelanggan.*'))
                    <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                @endif

                <span>Management Pelanggan</span>
            </a>





        @endif

        @if ($role === 'kasir')
            <p class="px-3 text-xs text-slate-500 uppercase tracking-wider mb-2 mt-6">
                Penjualan
            </p>

            <a href="{{ route('kasir.index') }}"
                class="group flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition relative
               {{ request()->routeIs('kasir.index')
                   ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
                   : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">

                @if (request()->routeIs('kasir.*'))
                    <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                @endif

                <span>Kasir</span>
            </a>

            <a href="{{ route('kasir.report') }}"
                class="group flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition relative
               {{ request()->routeIs('kasir.report')
                   ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
                   : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">

                @if (request()->routeIs('kasir.report'))
                    <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                @endif

                <span>Transaksi</span>
            </a>
            <a href="{{ route('pelanggan.index') }}"
                class="group flex items-center px-4 py-2.5 rounded-lg text-sm font-medium transition relative
               {{ request()->routeIs('pelanggan.*')
                   ? 'dark:bg-slate-800 dark:text-white bg-blue-600 text-sky-50'
                   : 'dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white hover:bg-blue-400 hover:text-sky-50' }}">

                @if (request()->routeIs('pelanggan.*'))
                    <span class="absolute left-0 top-0 h-full w-1 bg-blue-500 rounded-r"></span>
                @endif

                <span>Pelanggan</span>
            </a>
        @endif

    </nav>

    <!-- User Section -->
    <div class="border-t dark:border-slate-800 p-4 dark:bg-slate-950">

        <div class="flex items-center">
            <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-semibold">
                {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
            </div>

            <div class="ml-3">
                <div class="text-sm font-medium dark:text-white">
                    {{ Auth::user()->name }}
                </div>
                <div class="text-xs dark:text-slate-400 text-gray-600">
                    {{ ucfirst(str_replace('_', ' ', $role ?? 'User')) }}
                </div>
            </div>
        </div>

        <div class="mt-4 space-y-2">
            <a href="{{ route('profile.edit') }}"
                class="block text-sm px-3 py-2 rounded-md dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white transition">
                Pengaturan
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full text-left text-sm px-3 py-2 rounded-md dark:text-red-400 text-red-700 hover:bg-red-600 hover:text-white transition">
                    Logout
                </button>
            </form>
        </div>

    </div>

</aside>
