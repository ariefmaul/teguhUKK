@extends('layouts.super')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="p-6 space-y-6">

        {{-- HEADER --}}
        <div>
            <h1 class="text-2xl font-bold">Dashboard Admin</h1>
            <p class="text-gray-500">
                {{ auth()->user()->sekolah->nama_sekolah ?? '' }}
            </p>
        </div>

        {{-- INFO CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-xl shadow">
                <p class="text-sm text-gray-500">Total Barang</p>
                <h2 class="text-2xl font-bold">{{ $totalBarang }}</h2>
            </div>

            <div class="bg-white p-4 rounded-xl shadow border-l-4 border-yellow-500">
                <p class="text-sm text-gray-500">Stok Hampir Habis</p>
                <h2 class="text-2xl font-bold">{{ $stokHabis }}</h2>
            </div>

            <div class="bg-white p-4 rounded-xl shadow border-l-4 border-green-500">
                <p class="text-sm text-gray-500">Pembelian Hari Ini</p>
                <h2 class="text-xl font-bold">
                    Rp {{ number_format($pembelianHariIni, 0, ',', '.') }}
                </h2>
            </div>

            <div class="bg-white p-4 rounded-xl shadow border-l-4 border-blue-500">
                <p class="text-sm text-gray-500">Penjualan Hari Ini</p>
                <h2 class="text-xl font-bold">
                    Rp {{ number_format($penjualanHariIni, 0, ',', '.') }}
                </h2>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 p-6 rounded-xl shadow">
            <h3 class="font-semibold mb-4 text-gray-700 dark:text-gray-200">
                Grafik Pembelian vs Penjualan (7 Hari)
            </h3>
            <canvas id="transaksiChart"></canvas>
        </div>

        {{-- TRANSAKSI TERBARU --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-white p-4 rounded-xl shadow">
                <h4 class="font-semibold mb-2">Pembelian Terbaru</h4>
                <ul class="text-sm space-y-1">
                    @foreach ($pembelianTerbaru as $p)
                        <li class="flex justify-between">
                            <span>{{ $p->nomor_faktur }}</span>
                            <span>Rp {{ number_format($p->total_pembelian, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white p-4 rounded-xl shadow">
                <h4 class="font-semibold mb-2">Penjualan Terbaru</h4>
                <ul class="text-sm space-y-1">
                    @foreach ($penjualanTerbaru as $p)
                        <li class="flex justify-between">
                            <span>#{{ $p->id_penjualan }}</span>
                            <span>Rp {{ number_format($p->total_faktur, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

    </div>
@endsection
@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const labels = {!! json_encode($grafikTransaksi->pluck('tanggal')) !!};

        const dataPenjualan = {!! json_encode($grafikTransaksi->pluck('penjualan')) !!};
        const dataPembelian = {!! json_encode($grafikPembelian->pluck('pembelian')) !!};

        new Chart(document.getElementById('transaksiChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                        label: 'Penjualan',
                        data: dataPenjualan,
                        borderWidth: 2,
                        tension: 0.3
                    },
                    {
                        label: 'Pembelian',
                        data: dataPembelian,
                        borderWidth: 2,
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: {
                            color: '#9ca3af'
                        }
                    }
                },
                scales: {
                    y: {
                        ticks: {
                            color: '#9ca3af'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#9ca3af'
                        }
                    }
                }
            }
        });
    </script>

@endsection
