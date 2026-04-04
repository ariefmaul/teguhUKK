@extends('layouts.super')

@section('content')
    <div class="p-6">
        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-3xl p-8 mb-6 text-white shadow-lg">
            <div class="flex justify-between items-start flex-wrap gap-6">
                <div>
                    <h1 class="text-3xl font-bold mb-2">📋 Detail Pendapatan</h1>
                    <p class="text-blue-100">{{ \Carbon\Carbon::parse($date)->format('d F Y') }}</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4">
                    <div class="text-2xl font-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                    <div class="text-sm text-blue-100">Total Pendapatan</div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-3 mb-6">
            <a href="{{ route('laporan.pendapatan.detail.pdf', ['date' => $date]) }}"
                class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-xl hover:from-green-600 hover:to-emerald-700 transition-all duration-200 shadow-sm font-medium">
                📄 Download PDF
            </a>
            <a href="{{ route('laporan.pendapatan') }}"
                class="inline-flex items-center gap-2 px-6 py-3 bg-slate-500 text-white rounded-xl hover:bg-slate-600 transition-all duration-200 shadow-sm font-medium">
                ← Kembali
            </a>
        </div>

        <!-- Data Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="text-lg font-semibold text-slate-800">🛒 Detail Transaksi Penjualan</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 font-semibold text-slate-700">No</th>
                            <th class="px-6 py-4 font-semibold text-slate-700">No. Faktur</th>
                            <th class="px-6 py-4 font-semibold text-slate-700">Pelanggan</th>
                            <th class="px-6 py-4 font-semibold text-slate-700">Barang</th>
                            <th class="px-6 py-4 font-semibold text-slate-700 text-right">Harga Kotor</th>
                            <th class="px-6 py-4 font-semibold text-slate-700 text-right">Pendapatan Bersih</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @if ($penjualans->count() == 0)
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-4">
                                        <!-- Icon -->
                                        <div class="w-20 h-20 flex items-center justify-center rounded-full bg-slate-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-slate-400"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                            </svg>
                                        </div>
                                        <!-- Title -->
                                        <h3 class="text-lg font-semibold text-slate-700">Tidak Ada Data</h3>
                                        <!-- Description -->
                                        <p class="text-sm text-slate-500 max-w-sm">Belum ada transaksi penjualan pada
                                            tanggal yang dipilih.</p>
                                    </div>
                                </td>
                            </tr>
                        @else
                            @forelse ($penjualans as $penjualan)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4 text-slate-700">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 text-slate-700 font-medium">{{ $penjualan->id_penjualan }}</td>
                                    <td class="px-6 py-4 text-slate-700">
                                        <span class="inline-flex items-center gap-2">
                                            👤 {{ $penjualan->pelanggan->nama_pelanggan ?? 'Umum' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-700">
                                        <div class="space-y-1">
                                            @foreach ($penjualan->detailPenjualans as $d)
                                                <div class="flex items-center gap-2 text-sm">
                                                    <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                                                    {{ $d->barang->nama_barang ?? '-' }} (x{{ $d->jumlah_barang }})
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-700 text-right font-medium">
                                        Rp {{ number_format($penjualan->gross, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-700 text-right font-semibold text-green-600">
                                        Rp {{ number_format($penjualan->net, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                        Tidak ada transaksi pada tanggal ini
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
