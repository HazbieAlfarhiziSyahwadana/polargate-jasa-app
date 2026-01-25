<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Client</title>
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
    <h1>Laporan Client</h1>
    
    <div class="header">
        <p><strong>Tanggal Cetak:</strong> {{ date('d F Y H:i:s') }}</p>
    </div>
    
    <div class="stats">
        <h3>Ringkasan Statistik</h3>
        <p><strong>Total Client:</strong> {{ $statistik['total_client'] }}</p>
        <p><strong>Client Aktif:</strong> {{ $statistik['client_aktif'] }}</p>
        <p><strong>Client Non-Aktif:</strong> {{ $statistik['client_non_aktif'] }}</p>
        <p><strong>Client Baru (Bulan Ini):</strong> {{ $statistik['client_baru'] }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Client</th>
                <th>Email</th>
                <th>Tanggal Bergabung</th>
                <th>Total Pesanan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($clients as $index => $client)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $client->name }}</td>
                <td>{{ $client->email }}</td>
                <td>{{ $client->created_at->format('d/m/Y') }}</td>
                <td>{{ $client->pesanan->count() }} pesanan</td>
                <td>{{ $client->pesanan->count() > 0 ? 'Aktif' : 'Non-Aktif' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 20px;">Tidak ada data client.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <p>Dicetak oleh Sistem Laporan - {{ date('d F Y H:i:s') }}</p>
    </div>
</body>
</html>