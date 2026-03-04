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

    <h3 style="text-align:center;">LAPORAN PENDAPATAN</h3>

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
                <th>Pendapatan Bersih</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($grouped as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->date)->format('d-m-Y') }}</td>
                    <td align="right">
                        Rp {{ number_format($item->revenue, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h4 style="text-align:right;">
        Total Pendapatan:
        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
    </h4>

</body>

</html>
