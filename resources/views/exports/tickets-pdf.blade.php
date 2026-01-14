<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Tiket Support</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #8b5cf6;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            color: #8b5cf6;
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
            background-color: #8b5cf6;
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
        <h1>🎫 Daftar Tiket Support</h1>
        <p>Tanggal Export: {{ date('d F Y H:i') }}</p>
        <p>Total: {{ $tickets->count() }} tiket</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Klien</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Dibuat</th>
                <th>Diselesaikan</th>
                <th>Waktu Penyelesaian</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets as $index => $ticket)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $ticket->client->name }}</td>
                <td>{{ $ticket->subject }}</td>
                <td>
                    <span class="badge badge-{{ $ticket->status == 'closed' ? 'success' : ($ticket->status == 'in_progress' ? 'warning' : 'danger') }}">
                        {{ $ticket->status_label }}
                    </span>
                </td>
                <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $ticket->resolved_at ? $ticket->resolved_at->format('d/m/Y H:i') : '-' }}</td>
                <td>{{ $ticket->resolution_time ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Mini CRM - Exported on {{ date('d F Y H:i:s') }}</p>
    </div>
</body>
</html>
