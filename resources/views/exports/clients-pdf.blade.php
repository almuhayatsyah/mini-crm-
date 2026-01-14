<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Klien</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #6366f1;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #6366f1;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0 0;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #6366f1;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-success { background: #10b981; color: white; }
        .badge-info { background: #3b82f6; color: white; }
        .badge-secondary { background: #6b7280; color: white; }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #666;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📋 Daftar Klien</h1>
        <p>Tanggal Export: {{ date('d F Y H:i') }}</p>
        <p>Total: {{ $clients->count() }} klien</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Bisnis</th>
                <th>Telepon</th>
                <th>Status</th>
                <th>Bergabung</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clients as $index => $client)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $client->name }}</td>
                <td>{{ $client->business_name ?? '-' }}</td>
                <td>{{ $client->phone }}</td>
                <td>
                    @if($client->status == 'active')
                        <span class="badge badge-success">Active</span>
                    @elseif($client->status == 'lead')
                        <span class="badge badge-info">Lead</span>
                    @else
                        <span class="badge badge-secondary">Churn</span>
                    @endif
                </td>
                <td>{{ $client->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Mini CRM - Exported on {{ date('d F Y H:i:s') }}</p>
    </div>
</body>
</html>
