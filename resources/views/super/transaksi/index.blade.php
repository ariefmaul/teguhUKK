@extends('layouts.super')

@section('content')
    <div class="p-8">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-4xl font-bold text-gray-900 mb-2">Laporan Penjualan</h2>
            <p class="text-gray-600">Pantau dan kelola semua transaksi penjualan Anda</p>
        </div>

        <!-- Filter Card -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-8">
            <form method="get" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Dari Tanggal</label>
                        <input type="date" name="from" value="{{ request('from') }}"
                            class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sampai Tanggal</label>
                        <input type="date" name="to" value="{{ request('to') }}"
                            class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Cari</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="No / Pelanggan"
                            class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div class="flex items-end">
                        <button type="submit"
                            class="w-full px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl hover:shadow-lg transition font-medium">
                            🔍 Filter
                        </button>
                    </div>
                    <div class="flex items-end">
                        <a href="{{ route('laporan.download', request()->all()) }}"
                            class="w-full px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-xl hover:shadow-lg transition font-medium text-center">
                            📥 PDF
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Total Pendapatan Card -->
        <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl shadow-lg p-6 mb-8 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 font-medium mb-1">Total Pendapatan</p>
                    <h3 class="text-4xl font-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                </div>
                <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Nomor</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Tanggal</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Pelanggan</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Jenis Transaksi</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Cara Bayar</th>
                        <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">Total</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @if ($penjualans->count() == 0)
                        <tr>
                            <td colspan="7" class="px-6 py-16">
                                <div class="flex flex-col items-center justify-center space-y-4">
                                    <!-- Icon -->
                                    <div
                                        class="w-20 h-20 flex items-center justify-center rounded-full bg-gradient-to-br from-blue-100 to-indigo-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-blue-600"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
                                        </svg>
                                    </div>

                                    <!-- Title -->
                                    <h3 class="text-lg font-semibold text-gray-900">Tidak Ada Data</h3>

                                    <!-- Description -->
                                    <p class="text-gray-500 text-center max-w-sm">
                                        Belum ada data transaksi yang tersedia. Coba ubah filter atau tanggal untuk melihat
                                        data lebih banyak.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @else
                        @php
                            $no = 1;
                        @endphp
                        @forelse ($penjualans as $p)
                            <tr class="hover:bg-blue-50 transition">
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                                        {{ $no++ }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-700">{{ $p->created_at->format('d M Y H:i') }}</td>
                                <td class="px-6 py-4 text-gray-700 font-medium">
                                    {{ $p->pelanggan->nama_pelanggan ?? 'Pelanggan Umum' }}
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-block px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-medium">
                                        {{ strtoupper($p->jenis_transaksi) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-block px-3 py-1
                                    @if ($p->cara_bayar === 'tunai') bg-green-100 text-green-700
                                    @elseif($p->cara_bayar === 'kartu')
                                        bg-purple-100 text-purple-700
                                    @else
                                        bg-orange-100 text-orange-700 @endif
                                    rounded-full text-xs font-medium">
                                        {{ strtoupper($p->cara_bayar) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-gray-900">
                                    Rp {{ number_format($p->total_faktur, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('kasir.invoice', $p->id_penjualan) }}" target="_blank"
                                        class="inline-block px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg hover:shadow-lg transition font-medium text-sm">
                                        🖨️ Print
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-gray-500">
                                    Tidak ada data
                                </td>
                            </tr>
                        @endforelse
                    @endif
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="mt-6 flex justify-center">
                {{ $penjualans->withQueryString()->links() }}
            </div>
        </div>
    @endsection
