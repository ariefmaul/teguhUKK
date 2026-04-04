@extends('layouts.super')

@section('content')
    <div class="p-6">
        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-3xl p-8 mb-6 text-white shadow-lg">
            <div class="flex justify-between items-start flex-wrap gap-6">
                <div>
                    <h1 class="text-3xl font-bold mb-2">📊 Laporan Pendapatan</h1>
                    <p class="text-blue-100">Pantau performa pendapatan bisnis Anda</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                    <div class="text-2xl font-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                    <div class="text-sm text-blue-100">Total Pendapatan</div>
                </div>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">
            <h3 class="text-lg font-semibold mb-4 text-slate-800">🔍 Filter & Export</h3>

            <form method="get" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Dari Tanggal</label>
                    <input type="date" name="from" value="{{ request('from') }}"
                        class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Sampai Tanggal</label>
                    <input type="date" name="to" value="{{ request('to') }}"
                        class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Cari Barang</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama barang"
                        class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                </div>
                <div class="flex gap-2">
                    <button type="submit"
                        class="px-6 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl hover:from-blue-600 hover:to-indigo-700 transition-all duration-200 shadow-sm font-medium">
                        🔍 Filter
                    </button>
                    <a href="{{ route('laporan.pendapatan.pdf', request()->all()) }}"
                        class="px-6 py-2 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-xl hover:from-green-600 hover:to-emerald-700 transition-all duration-200 shadow-sm font-medium inline-flex items-center gap-2">
                        📄 PDF
                    </a>
                </div>
            </form>
        </div>

        <!-- Data Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="text-lg font-semibold text-slate-800">📈 Data Pendapatan Harian</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 font-semibold text-slate-700">No</th>
                            <th class="px-6 py-4 font-semibold text-slate-700">Tanggal</th>
                            <th class="px-6 py-4 font-semibold text-slate-700 text-right">Pendapatan Bersih</th>
                            <th class="px-6 py-4 font-semibold text-slate-700 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @if ($grouped->count() == 0)
                            <tr>
                                <td colspan="4" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-4">
                                        <!-- Icon -->
                                        <div class="w-20 h-20 flex items-center justify-center rounded-full bg-slate-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-slate-400"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                            </svg>
                                        </div>
                                        <!-- Title -->
                                        <h3 class="text-lg font-semibold text-slate-700">Tidak Ada Data</h3>
                                        <!-- Description -->
                                        <p class="text-sm text-slate-500 max-w-sm">Belum ada data pendapatan yang tersedia
                                            untuk periode yang dipilih.</p>
                                    </div>
                                </td>
                            </tr>
                        @else
                            @forelse ($grouped as $item)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4 text-slate-700">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 text-slate-700 font-medium">
                                        {{ \Carbon\Carbon::parse($item->date)->format('d-m-Y') }}</td>
                                    <td class="px-6 py-4 text-slate-700 text-right font-semibold text-green-600">
                                        Rp {{ number_format($item->revenue, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ route('laporan.pendapatan.detail', ['date' => $item->date] + request()->only(['from', 'to', 'search'])) }}"
                                            class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl hover:from-blue-600 hover:to-indigo-700 transition-all duration-200 text-sm font-medium shadow-sm">
                                            👁️ Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-slate-500">
                                        Tidak ada data untuk ditampilkan
                                    </td>
                                </tr>
                            @endforelse
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
