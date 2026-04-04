<aside x-cloak
    class="fixed top-0 left-0 z-40 h-screen w-72 bg-white border-r border-gray-200 shadow-xl transition-transform duration-300 ease-in-out flex flex-col"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

    @php
        $role = Auth::user()?->role?->nama_role ?? null;
    @endphp

    <!-- Logo Section -->
    <div
        class="h-24 flex items-center justify-center px-6 border-b border-gray-100 bg-gradient-to-r from-blue-500 to-indigo-600">
        <div class="flex items-center space-x-3">
            <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-lg">
                <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-bold text-white">POS Sekolah</h1>
                <p class="text-xs text-blue-100">
                    {{ auth()->user()->role->nama_role === 'super_admin' ? auth()->user()->name : auth()->user()->sekolah->nama_sekolah }}
                </p>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-4 py-8 space-y-2 overflow-y-auto">

        @if ($role === 'super_admin')
            <div class="mb-6">
                <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Administrator</h3>
                <div class="space-y-1">
                    <a href="{{ route('dashboard.super') }}"
                        class="group flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('dashboard.super') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}"
                        @click.stop="sidebarOpen = false">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard.super') ? 'text-blue-600' : 'text-gray-400' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z" />
                        </svg>
                        Dashboard
                    </a>
                    <a href="{{ route('users.index') }}"
                        class="group flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('users.*') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}"
                        @click.stop="sidebarOpen = false">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('users.*') ? 'text-blue-600' : 'text-gray-400' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                        </svg>
                        Manajemen User
                    </a>
                    <a href="{{ route('sekolah.index') }}"
                        class="group flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('sekolah.*') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('sekolah.*') ? 'text-blue-600' : 'text-gray-400' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        Manajemen Sekolah
                    </a>
                    <a href="{{ route('masterKategori.index') }}"
                        class="group flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('masterKategori.*') || request()->routeIs('kategori.*') || request()->routeIs('kelompokKategori.*') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('masterKategori.*') || request()->routeIs('kategori.*') || request()->routeIs('kelompokKategori.*') ? 'text-blue-600' : 'text-gray-400' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        Master Kategori
                    </a>
                    <a href="{{ route('barang.index') }}"
                        class="group flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('barang.*') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('barang.*') ? 'text-blue-600' : 'text-gray-400' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        Management Barang
                    </a>
                    <a href="{{ route('masterPelanggan.index') }}"
                        class="group flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('masterPelanggan.*') || request()->routeIs('pelanggan.*') || request()->routeIs('kelompok-pelanggan.*') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('masterPelanggan.*') || request()->routeIs('pelanggan.*') || request()->routeIs('kelompok-pelanggan.*') ? 'text-blue-600' : 'text-gray-400' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Master Pelanggan
                    </a>
                    <a href="{{ route('supplier.index') }}"
                        class="group flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('supplier.*') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('supplier.*') ? 'text-blue-600' : 'text-gray-400' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        Manajemen Supplier
                    </a>

                    <!-- Trash Dropdown -->
                    <div x-data="{ open: {{ request()->routeIs('trash.*') ? 'true' : 'false' }} }" class="space-y-1">
                        <button @click="open = !open"
                            class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('trash.*') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('trash.*') ? 'text-blue-600' : 'text-gray-400' }}"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Trash
                            </div>
                            <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-90' : ''" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                        <div x-show="open" x-collapse class="ml-8 space-y-1">
                            <a href="{{ route('trash.user') }}"
                                class="flex items-center px-4 py-2 rounded-lg text-sm transition hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('trash.user') ? 'text-blue-700' : 'text-gray-600' }}">User</a>
                            <a href="{{ route('trash.barang') }}"
                                class="flex items-center px-4 py-2 rounded-lg text-sm transition hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('trash.barang') ? 'text-blue-700' : 'text-gray-600' }}">Barang</a>
                            <a href="{{ route('trash.kategori') }}"
                                class="flex items-center px-4 py-2 rounded-lg text-sm transition hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('trash.kategori') ? 'text-blue-700' : 'text-gray-600' }}">Kategori</a>
                            <a href="{{ route('trash.pelanggan') }}"
                                class="flex items-center px-4 py-2 rounded-lg text-sm transition hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('trash.pelanggan') ? 'text-blue-700' : 'text-gray-600' }}">Pelanggan</a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($role === 'admin_sekolah')
            <div class="mb-6">
                <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Operasional</h3>
                <div class="space-y-1">
                    <a href="{{ route('dashboard.admin') }}"
                        class="group flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('dashboard.admin') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard.admin') ? 'text-blue-600' : 'text-gray-400' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z" />
                        </svg>
                        Dashboard
                    </a>
                    <a href="{{ route('transaksi.index') }}"
                        class="group flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('transaksi.index') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('transaksi.index') ? 'text-blue-600' : 'text-gray-400' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        Transaksi
                    </a>
                    <a href="{{ route('pembelian.index') }}"
                        class="group flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('pembelian.*') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('pembelian.*') ? 'text-blue-600' : 'text-gray-400' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        Pembelian
                    </a>
                    <a href="{{ route('users.index') }}"
                        class="group flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('users.*') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('users.*') ? 'text-blue-600' : 'text-gray-400' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                        </svg>
                        Management User
                    </a>
                    <a href="{{ route('laporan.pendapatan') }}"
                        class="group flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('laporan.*') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('laporan.*') ? 'text-blue-600' : 'text-gray-400' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Laporan Pendapatan
                    </a>
                    <a href="{{ route('supplier.index') }}"
                        class="group flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('supplier.*') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('supplier.*') ? 'text-blue-600' : 'text-gray-400' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        Management Supplier
                    </a>
                    <a href="{{ route('masterKategori.index') }}"
                        class="group flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('masterKategori.*') || request()->routeIs('kategori.*') || request()->routeIs('kelompokKategori.*') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('masterKategori.*') || request()->routeIs('kategori.*') || request()->routeIs('kelompokKategori.*') ? 'text-blue-600' : 'text-gray-400' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        Master Kategori
                    </a>
                    <a href="{{ route('barang.index') }}"
                        class="group flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('barang.*') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('barang.*') ? 'text-blue-600' : 'text-gray-400' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        Management Barang
                    </a>
                    <a href="{{ route('kelompok-pelanggan.index') }}"
                        class="group flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('kelompok-pelanggan.*') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('kelompok-pelanggan.*') ? 'text-blue-600' : 'text-gray-400' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Kelompok Pelanggan
                    </a>
                    <a href="{{ route('pelanggan.index') }}"
                        class="group flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('pelanggan.*') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('pelanggan.*') ? 'text-blue-600' : 'text-gray-400' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Management Pelanggan
                    </a>
                </div>
            </div>
        @endif

        @if ($role === 'kasir')
            <div class="mb-6">
                <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Penjualan</h3>
                <div class="space-y-1">
                    <a href="{{ route('kasir.index') }}"
                        class="group flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('kasir.index') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('kasir.*') ? 'text-blue-600' : 'text-gray-400' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        Kasir
                    </a>
                    <a href="{{ route('kasir.report') }}"
                        class="group flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('kasir.report') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('kasir.report') ? 'text-blue-600' : 'text-gray-400' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Transaksi
                    </a>
                    <a href="{{ route('pelanggan.index') }}"
                        class="group flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-blue-50 hover:text-blue-600 {{ request()->routeIs('pelanggan.*') ? 'bg-blue-100 text-blue-700 shadow-sm' : 'text-gray-700' }}">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('pelanggan.*') ? 'text-blue-600' : 'text-gray-400' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Pelanggan
                    </a>
                </div>
            </div>
        @endif

    </nav>

    <!-- User Section -->
    <div class="border-t border-gray-100 p-6 bg-gray-50">
        <div class="flex items-center mb-4">
            <div
                class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold shadow-lg">
                {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
            </div>
            <div class="ml-4">
                <div class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</div>
                <div class="text-xs text-gray-500">{{ ucfirst(str_replace('_', ' ', $role ?? 'User')) }}</div>
            </div>
        </div>
        <div class="space-y-2">
            <a href="{{ route('profile.edit') }}"
                class="block text-sm px-3 py-2 rounded-lg text-gray-600 hover:bg-blue-50 hover:text-blue-600 transition">Pengaturan</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full text-left text-sm px-3 py-2 rounded-lg text-red-600 hover:bg-red-50 hover:text-red-700 transition">Logout</button>
            </form>
        </div>
    </div>

</aside>
