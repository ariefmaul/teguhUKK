@extends('layouts.kasir')

@section('content')
    <div class="p-6">
        <h2 class="text-xl font-semibold mb-4">Laporan Transaksi</h2>

        <form method="get" class="mb-4 flex flex-wrap gap-3 items-end">
            <div>
                <label class="text-sm">Dari</label>
                <input type="date" name="from" value="{{ request('from') }}" class="border px-2 py-1 rounded">
            </div>
            <div>
                <label class="text-sm">Sampai</label>
                <input type="date" name="to" value="{{ request('to') }}" class="border px-2 py-1 rounded">
            </div>
            <div>
                <label class="text-sm">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="No / Pelanggan"
                    class="border px-2 py-1 rounded">
            </div>

            <button class="px-4 py-2 bg-slate-900 text-white rounded">Filter</button>

            <a href="{{ route('kasir.laporan.download', request()->all()) }}"
                class="px-4 py-2 bg-green-600 text-white rounded">
                Download PDF
            </a>
        </form>

        <div class="mb-3 font-semibold">
            Total Pendapatan:
            <span class="text-green-600">
                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
            </span>
        </div>

        <table class="w-full text-sm border">
            <thead class="bg-gray-100">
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
                @forelse ($penjualans as $p)
                    <tr>
                        <td class="p-2 border">{{ $p->id_penjualan }}</td>
                        <td class="p-2 border">{{ $p->tanggal_penjualan }}</td>
                        <td class="p-2 border">{{ $p->pelanggan->nama_pelanggan ?? 'Umum' }}</td>
                        <td class="p-2 border text-right">
                            Rp {{ number_format($p->total_faktur, 0, ',', '.') }}
                        </td>
                        <td class="p-2 border">{{ strtoupper($p->jenis_transaksi) }}</td>
                        <td class="p-2 border">{{ strtoupper($p->cara_bayar) }}</td>
                        <td class="p-2 border">
                            <a href="{{ route('kasir.invoice', $p->id_penjualan) }}" target="_blank"
                                class="text-blue-600 underline">
                                Cetak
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
            </tbody>
        </table>

        <div class="mt-4">
            {{ $penjualans->withQueryString()->links() }}
        </div>
    </div>
@endsection
