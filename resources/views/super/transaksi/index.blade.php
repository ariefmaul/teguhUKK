@extends('layouts.super')

@section('content')
    <div class="p-6">
        <h2 class="text-xl font-semibold mb-4  dark:text-gray-200">Laporan Penjualan</h2>

        <form method="get" class="mb-4 flex flex-wrap gap-3 items-end">
            <div>
                <label class="text-sm dark:text-gray-200">Dari</label>
                <input type="date" name="from" value="{{ request('from') }}" class="border px-2 py-1 rounded">
            </div>
            <div>
                <label class="text-sm dark:text-gray-200">Sampai</label>
                <input type="date" name="to" value="{{ request('to') }}" class="border px-2 py-1 rounded">
            </div>
            <div>
                <label class="text-sm dark:text-gray-200">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="No / Pelanggan"
                    class="border px-2 py-1 rounded">
            </div>

            <button class="px-4 py-2 bg-slate-900 text-white rounded">Filter</button>

            <a href="{{ route('laporan.download', request()->all()) }}" class="px-4 py-2 bg-green-600 text-white rounded">
                Download PDF
            </a>
        </form>

        <div class="mb-3 font-semibold dark:text-gray-200">
            Total Pendapatan:
            <span class="text-green-600">
                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
            </span>
        </div>

        <table class="w-full text-sm border dark:bg-slate-800">
            <thead class="bg-gray-100 dark:text-gray-200 dark:bg-slate-800">
                <tr>
                    <th class="p-2 border">Nomor</th>
                    <th class="p-2 border">Tanggal</th>
                    <th class="p-2 border">Pelanggan</th>
                    <th class="p-2 border">Jenis Transaksi</th>
                    <th class="p-2 border">Cara Bayar</th>

                    <th class="p-2 border text-right">Total</th>
                    <th class="p-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if ($penjualans->count() == 0)
                    <tr>
                        <td colspan="17" class="px-6 py-10 text-center dark:text-gray-200">
                            <div class="flex flex-col items-center justify-center space-y-3">

                                <!-- Icon -->
                                <div
                                    class="w-16 h-16 flex items-center justify-center rounded-full bg-slate-100 dark:bg-slate-700">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-8 h-8 text-slate-400 dark:text-slate-300" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
                                    </svg>
                                </div>

                                <!-- Title -->
                                <h3 class="text-base font-semibold text-slate-700 dark:text-slate-200">
                                    Tidak Ada Data
                                </h3>

                                <!-- Description -->
                                <p class="text-sm text-slate-500 dark:text-slate-400">
                                    Belum ada data yang tersedia pada halaman ini.
                                </p>

                            </div>
                        </td>
                    </tr>
                @else
                    @forelse ($penjualans as $p)
                        <tr class="dark:text-gray-200">
                            <td class="p-2 border">{{ $p->id_penjualan }}</td>
                            <td class="p-2 border">{{ $p->created_at }}</td>
                            <td class="p-2 border">{{ $p->pelanggan->nama_pelanggan ?? 'Umum' }}</td>
                            <td class="p-2 border">{{ strtoupper($p->jenis_transaksi) }}</td>
                            <td class="p-2 border">{{ strtoupper($p->cara_bayar) }}</td>
                            <td class="p-2 border text-right">
                                Rp {{ number_format($p->total_faktur, 0, ',', '.') }}
                            </td>
                            <td class="p-2 border text-center">
                                <a href="{{ route('kasir.invoice', $p->id_penjualan) }}" target="_blank"
                                    class="text-blue-600 dark:text-white underline">
                                    🖨️ Print
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center p-4 text-gray-500">
                                Tidak ada data
                            </td>
                        </tr>
                    @endforelse
                @endif
            </tbody>
        </table>

        <div class="mt-4">
            {{ $penjualans->withQueryString()->links() }}
        </div>
    </div>
@endsection
