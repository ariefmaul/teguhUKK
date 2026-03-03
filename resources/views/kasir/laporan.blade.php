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

    <h3 style="text-align:center;">LAPORAN TRANSAKSI</h3>

    <p>
        Periode:
        {{ $request->from ?? '-' }} s/d {{ $request->to ?? '-' }} <br>
        Pencarian:
        {{ $request->search ?? '-' }}
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Cara Bayar</th>
                <th>Jenis Transaksi</th>

                <th>Pelanggan</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($penjualans as $p)
                <tr>
                    <td>{{ $p->id_penjualan }}</td>
                    <td>{{ $p->created_at }}</td>
                    <td>{{ $p->cara_bayar }}</td>
                    <td>{{ $p->jenis_transaksi }}</td>
                    <td>{{ $p->pelanggan->nama_pelanggan ?? 'Umum' }}</td>
                    <td align="right">
                        Rp {{ number_format($p->total_faktur, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h4 style="text-align:right;">
        Total Pendapatan:
        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
    </h4>

</body>

</html>
