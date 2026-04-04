@extends('layouts.kasir')

@section('content')
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-3xl p-8 mb-6 text-white shadow-lg m-6">
        <div class="flex items-center gap-4">
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>
            <div>
                <h1 class="text-3xl font-bold mb-2">📊 Laporan Transaksi</h1>
                <p class="text-blue-100">Analisis penjualan dan riwayat transaksi lengkap</p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 pb-6">
        <!-- Filter Section -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-6">
            <h2 class="text-lg font-semibold mb-4 text-gray-800 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                Filter Laporan
            </h2>
            <form method="get" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">📅 Dari</label>
                    <input type="date" name="from" value="{{ request('from') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white">
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">📅 Sampai</label>
                    <input type="date" name="to" value="{{ request('to') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white">
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">🔍 Cari</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="No / Pelanggan"
                        class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white">
                </div>
                <div class="space-y-2">
                    <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl hover:shadow-lg transition-all duration-200 font-medium shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 3c2.755 0 5.455.75 7.743 2.05-2.288-1.3-4.988-2.05-7.743-2.05S6.545 1.75 4.257 3.05C6.545 1.75 9.245 1 12 1z" />
                        </svg>
                        🔍 Filter
                    </button>
                </div>
                <div class="space-y-2">
                    <a href="{{ route('kasir.laporan.download', request()->all()) }}"
                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-xl hover:shadow-lg transition-all duration-200 font-medium shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3v-6" />
                        </svg>
                        📥 PDF
                    </a>
                </div>
            </form>
        </div>

        <!-- Total Section -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">💰 Total Pendapatan</p>
                    <h3 class="text-3xl font-bold text-gray-900">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </h3>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-green-600" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">📋 Riwayat Transaksi</h3>
                <p class="text-sm text-gray-600 mt-1">Data transaksi penjualan berdasarkan filter yang dipilih</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold text-gray-700">🔢 Nomor</th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-700">📅 Tanggal</th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-700">👤 Pelanggan</th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-700">📝 Jenis</th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-700">💳 Cara Bayar</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-700">💰 Total</th>
                            <th class="px-6 py-4 text-center font-semibold text-gray-700">⚙️ Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($penjualans as $p)
                            <tr class="hover:bg-blue-50 transition-colors">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $p->id_penjualan }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ $p->created_at->format('d M Y H:i') }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ $p->pelanggan->nama_pelanggan ?? '👤 Umum' }}</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700">
                                        {{ strtoupper($p->jenis_transaksi) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-700"><strong>{{ strtoupper($p->cara_bayar) }}</strong></td>
                                <td class="px-6 py-4 text-right font-bold text-gray-900">
                                    Rp {{ number_format($p->total_faktur, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('kasir.invoice', $p->id_penjualan) }}" target="_blank"
                                        class="inline-flex items-center gap-1 px-4 py-2 bg-blue-100 hover:bg-blue-200 text-blue-600 rounded-lg transition-colors text-sm font-medium">
                                        🖨️ Cetak
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-4">
                                        <div class="w-20 h-20 flex items-center justify-center rounded-full bg-gray-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-gray-400"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                        <h3 class="text-lg font-semibold text-gray-700">Tidak Ada Data</h3>
                                        <p class="text-sm text-gray-500 max-w-sm">Belum ada transaksi yang sesuai dengan
                                            filter yang dipilih. Coba ubah tanggal atau kriteria pencarian Anda.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($penjualans->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    {{ $penjualans->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
