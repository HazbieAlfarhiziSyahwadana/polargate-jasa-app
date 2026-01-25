<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pemesanan</title>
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
    <h1>Laporan Pemesanan</h1>
    
    <div class="header">
        <p><strong>Status:</strong> {{ $filterInfo['status'] }}</p>
        <p><strong>Layanan:</strong> {{ $filterInfo['layanan'] }}</p>
        <p><strong>Tanggal Cetak:</strong> {{ date('d F Y H:i:s') }}</p>
    </div>
    
    <div class="stats">
        <h3>Ringkasan Statistik</h3>
        <p><strong>Total Pesanan:</strong> {{ $statistik['total_pesanan'] }}</p>
        <p><strong>Total Nilai Pesanan:</strong> Rp {{ number_format($statistik['total_nilai'], 0, ',', '.') }}</p>
        <p><strong>Jumlah Pending:</strong> {{ $statistik['count_pending'] }}</p>
        <p><strong>Jumlah Proses:</strong> {{ $statistik['count_proses'] }}</p>
        <p><strong>Jumlah Selesai:</strong> {{ $statistik['count_selesai'] }}</p>
        <p><strong>Jumlah Batal:</strong> {{ $statistik['count_batal'] }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Pesanan</th>
                <th>Nama Client</th>
                <th>Email Client</th>
                <th>Layanan</th>
                <th>Paket</th>
                <th>Status</th>
                <th>Total Harga (Rp)</th>
                <th>Tanggal Pesan</th>
                <th>Deadline</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pesanan as $index => $order)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $order->kode_pesanan }}</td>
                <td>{{ $order->client->name ?? '-' }}</td>
                <td>{{ $order->client->email ?? '-' }}</td>
                <td>{{ $order->layanan->nama_layanan ?? $order->layanan->nama ?? '-' }}</td>
                <td>{{ $order->paket->nama_paket ?? '-' }}</td>
                <td>{{ $order->status }}</td>
                <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                <td>{{ $order->created_at->format('d/m/Y') }}</td>
                <td>{{ $order->deadline ? $order->deadline->format('d/m/Y') : '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="10" style="text-align: center; padding: 20px;">Tidak ada data pesanan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <p>Dicetak oleh Sistem Laporan - {{ date('d F Y H:i:s') }}</p>
    </div>
</body>
</html>