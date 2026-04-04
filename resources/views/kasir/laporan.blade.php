<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 11px;
            line-height: 1.6;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px solid #1f2937;
            padding-bottom: 15px;
        }

        .header h2 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
            color: #1f2937;
        }

        .info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
            padding: 12px;
            background: #f3f4f6;
            border-radius: 6px;
        }

        .info-item {
            font-size: 10px;
        }

        .info-label {
            font-weight: bold;
            color: #6b7280;
            margin-bottom: 2px;
        }

        .info-value {
            color: #1f2937;
            font-weight: 500;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        thead {
            background: #e5e7eb;
            border-bottom: 2px solid #1f2937;
        }

        th {
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            color: #1f2937;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 8px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 10px;
            color: #374151;
        }

        tbody tr:nth-child(even) {
            background: #f9fafb;
        }

        tbody tr:hover {
            background: #f3f4f6;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid #1f2937;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .total-section {
            text-align: right;
        }

        .total-section h4 {
            font-size: 11px;
            margin-bottom: 5px;
            color: #1f2937;
        }

        .total-amount {
            font-size: 14px;
            font-weight: bold;
            color: #059669;
        }

        .signature-section {
            margin-top: 30px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }

        .signature {
            text-align: center;
            font-size: 10px;
        }

        .signature-line {
            border-top: 1px solid #000;
            margin: 50px 0 5px 0;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 600;
        }

        .badge-cash {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-credit {
            background: #fcb5ba;
            color: #7f1d1d;
        }

        @media print {
            body {
                margin: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>📊 LAPORAN TRANSAKSI PENJUALAN</h2>
        <p style="font-size: 10px; color: #6b7280; margin-top: 5px;">
            {{ auth()->user()->sekolah->nama_sekolah ?? 'POS Sekolah' }}</p>
    </div>

    <div class="info">
        <div class="info-item">
            <div class="info-label">📅 Periode Laporan</div>
            <div class="info-value">{{ $request->from ?? '-' }} s/d {{ $request->to ?? '-' }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">🔍 Pencarian</div>
            <div class="info-value">{{ $request->search ?? 'Semua Data' }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">📆 Tanggal Cetak</div>
            <div class="info-value">{{ date('d F Y H:i') }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">👤 Dicetak Oleh</div>
            <div class="info-value">{{ auth()->user()->name ?? 'Sistem' }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="20%">Pelanggan</th>
                <th width="12%">Cara Bayar</th>
                <th width="12%">Jenis</th>
                <th width="20%" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($penjualans as $p)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $p->pelanggan->nama_pelanggan ?? 'Umum' }}</td>
                    <td>
                        <span class="badge {{ strtoupper($p->cara_bayar) === 'CASH' ? 'badge-cash' : 'badge-credit' }}">
                            {{ strtoupper($p->cara_bayar) }}
                        </span>
                    </td>
                    <td class="text-center">{{ strtoupper($p->jenis_transaksi) }}</td>
                    <td class="text-right">
                        <strong>Rp {{ number_format($p->total_faktur, 0, ',', '.') }}</strong>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <div></div>
        <div class="total-section">
            <h4>💰 TOTAL PENDAPATAN:</h4>
            <div class="total-amount">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="signature-section">
        <div class="signature">
            <p style="margin-bottom: 50px; font-weight: 600;">Mengetahui,</p>
            <div class="signature-line"></div>
            <p>Kepala Sekolah</p>
        </div>
        <div class="signature">
            <p style="margin-bottom: 50px; font-weight: 600;">{{ date('d F Y') }}</p>
            <div class="signature-line"></div>
            <p>{{ auth()->user()->name ?? 'Kasir' }}</p>
        </div>
    </div>

</body>

</html>
