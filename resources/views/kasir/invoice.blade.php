<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Invoice #{{ $penjualan->id_penjualan }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <style>
        body {
            font-family: Figtree, sans-serif;
            background: #f9fafb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 6px;
            font-size: 14px;
        }

        th {
            border-bottom: 1px solid #ddd;
        }

        .text-right {
            text-align: right;
        }

        .box {
            max-width: 420px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 12px;
        }
    </style>
</head>

<body>

    <div class="box">
        <h2 style="text-align:center;margin-bottom:10px;">FAKTUR PENJUALAN</h2>

        <div style="font-size:13px;margin-bottom:10px;">
            <div><strong>No:</strong> {{ $penjualan->id_penjualan }}</div>
            <div><strong>Tanggal:</strong> {{ $penjualan->tanggal_penjualan->format('d-m-Y H:i') }}</div>
            <div><strong>Kasir:</strong> {{ $penjualan->user->name ?? '-' }}</div>
            <div><strong>Pelanggan:</strong> {{ $penjualan->pelanggan->nama_pelanggan ?? 'Umum' }}</div>
            <div><strong>Jenis Transaksi:</strong> {{ strtoupper($penjualan->jenis_transaksi) }}</div>
            <div><strong>Cara Bayar:</strong> {{ strtoupper($penjualan->cara_bayar) }}</div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Harga</th>
                    <th class="text-right">Diskon</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penjualan->detailPenjualans as $detail)
                    @php
                        $discText = '';
                        if ($detail->diskon_tipe === 'persen' && $detail->diskon_nilai > 0) {
                            $discText = $detail->diskon_nilai . '%';
                        } elseif ($detail->diskon_nominal > 0) {
                            $discText = 'Rp ' . number_format($detail->diskon_nominal, 0, ',', '.');
                        }
                    @endphp
                    <tr>
                        <td>{{ $detail->barang->nama_barang ?? '-' }}</td>
                        <td class="text-right">{{ $detail->jumlah_barang }}</td>
                        <td class="text-right">
                            Rp {{ number_format($detail->harga_jual, 0, ',', '.') }}
                        </td>
                        <td class="text-right">{{ $discText }}</td>
                        <td class="text-right">
                            Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <hr style="margin:10px 0">

        <div style="font-size:14px;text-align:right;">
            <div><strong>Total:</strong> Rp {{ number_format($penjualan->total_faktur, 0, ',', '.') }}</div>

            @if ($penjualan->jenis_transaksi === 'tunai' && $penjualan->cara_bayar === 'cash')
                <div><strong>Bayar:</strong> Rp {{ number_format($penjualan->total_bayar, 0, ',', '.') }}</div>
                <div><strong>Kembalian:</strong> Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</div>
            @elseif ($penjualan->jenis_transaksi === 'tunai')
                <div><strong>Bayar:</strong> Rp {{ number_format($penjualan->total_faktur, 0, ',', '.') }}</div>
                <div><strong>Kembalian:</strong> Rp 0</div>
            @else
                <div><strong>Status:</strong> KREDIT</div>
            @endif
        </div>

        <p style="text-align:center;font-size:12px;margin-top:15px;">
            Terima kasih 🙏
        </p>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
        window.onafterprint = function() {
            window.close();
        };
    </script>

</body>

</html>
