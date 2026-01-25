<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - {{ $filterInfo['tahun'] }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 20px;
        }
        h1 {
            text-align: center;
            font-size: 18px;
            margin-bottom: 20px;
            color: #2c3e50;
        }
        .header {
            margin-bottom: 20px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }
        .header p {
            margin: 5px 0;
        }
        .stats {
            margin-bottom: 20px;
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
        }
        .stats h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
        }
        .stats p {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>
<body>
    <h1>Laporan Keuangan - DP & Pelunasan</h1>
    
    <div class="header">
        <p><strong>Periode:</strong> {{ $filterInfo['bulan'] }} {{ $filterInfo['tahun'] }}</p>
        <p><strong>Tipe Invoice:</strong> {{ $filterInfo['tipe'] }}</p>
        <p><strong>Status Invoice:</strong> {{ $filterInfo['status'] }}</p>
        <p><strong>Tanggal Cetak:</strong> {{ date('d F Y H:i:s') }}</p>
    </div>
    
    <div class="stats">
        <h3>Ringkasan Statistik</h3>
        <p><strong>Total Invoice:</strong> {{ $statistik['total_invoice'] }}</p>
        <p><strong>Total Nilai DP:</strong> Rp {{ number_format($statistik['total_dp'], 0, ',', '.') }}</p>
        <p><strong>Total Nilai Pelunasan:</strong> Rp {{ number_format($statistik['total_pelunasan'], 0, ',', '.') }}</p>
        <p><strong>Total Lunas:</strong> Rp {{ number_format($statistik['total_lunas'], 0, ',', '.') }}</p>
        <p><strong>Jumlah Invoice DP:</strong> {{ $statistik['count_dp'] }}</p>
        <p><strong>Jumlah Invoice Pelunasan:</strong> {{ $statistik['count_pelunasan'] }}</p>
        <p><strong>Jumlah Invoice Lunas:</strong> {{ $statistik['count_lunas'] }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tipe Invoice</th>
                <th>No Invoice</th>
                <th>Kode Pesanan</th>
                <th>Nama Client</th>
                <th>Email Client</th>
                <th>Layanan</th>
                <th>Jumlah (Rp)</th>
                <th>Status Invoice</th>
                <th>Status Pesanan</th>
                <th>Tanggal Invoice</th>
                <th>Tanggal Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($invoices as $index => $invoice)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $invoice->tipe }}</td>
                <td>{{ $invoice->nomor_invoice }}</td>
                <td>{{ $invoice->pesanan->kode_pesanan ?? '-' }}</td>
                <td>{{ $invoice->pesanan->client->name ?? '-' }}</td>
                <td>{{ $invoice->pesanan->client->email ?? '-' }}</td>
                <td>{{ $invoice->pesanan->layanan->nama_layanan ?? $invoice->pesanan->layanan->nama ?? '-' }}</td>
                <td>Rp {{ number_format($invoice->jumlah, 0, ',', '.') }}</td>
                <td>{{ $invoice->status }}</td>
                <td>{{ $invoice->pesanan->status ?? '-' }}</td>
                <td>{{ $invoice->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $invoice->tanggal_pembayaran ? $invoice->tanggal_pembayaran->format('d/m/Y H:i') : '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="12" style="text-align: center; padding: 20px;">Tidak ada data invoice untuk periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <p>Dicetak oleh Sistem Laporan - {{ date('d F Y H:i:s') }}</p>
    </div>
</body>
</html>