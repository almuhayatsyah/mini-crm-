<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Aset Teknis</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #6366f1;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            color: #6366f1;
            font-size: 22px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #6366f1;
            color: white;
            font-weight: bold;
            font-size: 10px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .badge {
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
            color: white;
        }
        .badge-success { background: #10b981; }
        .badge-warning { background: #f59e0b; }
        .badge-danger { background: #ef4444; }
        .footer {
            margin-top: 20px;
            text-align: center;
            color: #666;
            font-size: 9px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🖥️ Daftar Aset Teknis</h1>
        <p>Tanggal Export: {{ date('d F Y H:i') }}</p>
        <p>Total: {{ $subscriptions->count() }} subscription</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Klien</th>
                <th>Layanan</th>
                <th>Domain</th>
                <th>Hosting</th>
                <th>Status</th>
                <th>Expired</th>
                <th>Sisa Hari</th>
            </tr>
        </thead>
        <tbody>
            @foreach($subscriptions as $index => $sub)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $sub->client->name }}</td>
                <td>{{ $sub->service->name ?? '-' }}</td>
                <td>{{ $sub->domain ?? '-' }}</td>
                <td>{{ $sub->hosting_provider ?? '-' }}</td>
                <td>
                    <span class="badge badge-{{ $sub->status == 'active' ? 'success' : ($sub->status == 'expired' ? 'danger' : 'warning') }}">
                        {{ ucfirst($sub->status) }}
                    </span>
                </td>
                <td>{{ $sub->expired_at ? $sub->expired_at->format('d/m/Y') : '-' }}</td>
                <td>
                    @if($sub->days_until_expiry !== null)
                        @if($sub->days_until_expiry <= 0)
                            <span style="color: #ef4444; font-weight: bold;">Expired</span>
                        @elseif($sub->days_until_expiry <= 30)
                            <span style="color: #f59e0b; font-weight: bold;">{{ $sub->days_until_expiry }} hari</span>
                        @else
                            {{ $sub->days_until_expiry }} hari
                        @endif
                    @else
                        -
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Mini CRM - Exported on {{ date('d F Y H:i:s') }}</p>
    </div>
</body>
</html>
