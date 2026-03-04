<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px;
        }

        th {
            background: #eee;
        }
    </style>
</head>

<body>
    <h3 style="text-align:center;">LAPORAN DETAIL PENDAPATAN</h3>
    <p>Tanggal: {{ \Carbon\Carbon::parse($date)->format('d-m-Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Faktur</th>
                <th>Pelanggan</th>
                <th>Barang</th>
                <th>Harga Kotor</th>
                <th>Pendapatan Bersih</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($penjualans as $penjualan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $penjualan->no_faktur }}</td>
                    <td>{{ $penjualan->pelanggan->nama_pelanggan ?? '-' }}</td>
                    <td>
                        @foreach ($penjualan->detailPenjualans as $d)
                            {{ $d->barang->nama_barang ?? '-' }} (x{{ $d->jumlah_barang }})<br>
                        @endforeach
                    </td>
                    <td align="right">Rp {{ number_format($penjualan->gross, 0, ',', '.') }}</td>
                    <td align="right">Rp {{ number_format($penjualan->net, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
