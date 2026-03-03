<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Print Pembelian</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .mb-10 {
            margin-bottom: 10px;
        }

        .mb-20 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
        }

        th {
            background: #f0f0f0;
        }

        .no-border td {
            border: none;
            padding: 2px;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.print()">

    {{-- HEADER KOPERASI --}}
    <div class="text-center mb-20">
        <h3 style="margin:0">KOPERASI SEKOLAH</h3>
        <div>{{ auth()->user()->sekolah->nama_sekolah ?? 'Nama Sekolah' }}</div>
        <small>{{ auth()->user()->sekolah->alamat_sekolah ?? '' }}</small>
        <hr>
        <h4 style="margin:5px 0">BUKTI PEMBELIAN BARANG</h4>
    </div>

    {{-- INFO PEMBELIAN --}}
    <table class="no-border mb-20">
        <tr>
            <td width="50%">
                <strong>No Faktur</strong> : {{ $pembelian->nomor_faktur }}<br>
                <strong>Tanggal</strong> : {{ \Carbon\Carbon::parse($pembelian->tanggal_faktur)->format('d-m-Y') }}<br>
                <strong>Supplier</strong> : {{ $pembelian->supplier->nama ?? '-' }}
            </td>
            <td width="50%">
                <strong>Jenis Transaksi</strong> : {{ strtoupper($pembelian->jenis_transaksi) }}<br>
                <strong>Cara Bayar</strong> : {{ $pembelian->cara_bayar ?? '-' }}<br>
                <strong>Status</strong> : {{ strtoupper($pembelian->status_pembelian) }}
            </td>
        </tr>
    </table>

    {{-- TABEL DETAIL BARANG --}}
    <table class="mb-20">
        <thead>
            <tr class="text-center">
                <th width="40">No</th>
                <th>Nama Barang</th>
                <th width="80">Satuan</th>
                <th width="80">Jumlah</th>
                <th width="120">Harga Beli</th>
                <th width="120">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach ($pembelian->details as $detail)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $detail->barang->nama_barang ?? '-' }}</td>
                    <td class="text-center">{{ $detail->satuan }}</td>
                    <td class="text-center">{{ $detail->jumlah }}</td>
                    <td class="text-right">
                        Rp {{ number_format($detail->harga_beli, 0, ',', '.') }}
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
                @php $total += $detail->subtotal; @endphp
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" class="text-right">TOTAL PEMBELIAN</th>
                <th class="text-right">
                    Rp {{ number_format($total, 0, ',', '.') }}
                </th>
            </tr>
        </tfoot>
    </table>

    {{-- CATATAN --}}
    @if ($pembelian->note)
        <div class="mb-20">
            <strong>Catatan:</strong><br>
            {{ $pembelian->note }}
        </div>
    @endif

    {{-- FOOTER --}}
    <table class="no-border">
        <tr>
            <td width="60%"></td>
            <td class="text-center">
                {{ now()->format('d-m-Y') }}<br>
                Petugas Koperasi<br><br><br>
                <strong>{{ auth()->user()->nama_lengkap }}</strong>
            </td>
        </tr>
    </table>

    <div class="no-print text-center" style="margin-top:20px">
        <button onclick="window.print()">Cetak</button>
        <button onclick="window.close()">Tutup</button>
    </div>

</body>

</html>
