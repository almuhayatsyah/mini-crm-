<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Invoice</title>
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
        .stats {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
        }
        .stat-box {
            text-align: center;
            padding: 10px 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            display: inline-block;
            margin: 0 10px;
        }
        .stat-box .value {
            font-size: 16px;
            font-weight: bold;
            color: #6366f1;
        }
        .stat-box.success .value { color: #10b981; }
        .stat-box.danger .value { color: #ef4444; }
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
        }
        .badge-success { background: #10b981; color: white; }
        .badge-warning { background: #f59e0b; color: white; }
        .badge-danger { background: #ef4444; color: white; }
        .text-right { text-align: right; }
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
        <h1>📄 Laporan Invoice</h1>
        <p>Tanggal Export: {{ date('d F Y H:i') }}</p>
    </div>

    <div style="text-align: center; margin-bottom: 20px;">
        <div class="stat-box">
            <div class="value">Rp {{ number_format($totalAmount, 0, ',', '.') }}</div>
            <div>Total Invoice</div>
        </div>
        <div class="stat-box success">
            <div class="value">Rp {{ number_format($totalPaid, 0, ',', '.') }}</div>
            <div>Sudah Dibayar</div>
        </div>
        <div class="stat-box danger">
            <div class="value">Rp {{ number_format($totalUnpaid, 0, ',', '.') }}</div>
            <div>Belum Dibayar</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Invoice</th>
                <th>Klien</th>
                <th>Bisnis</th>
                <th style="text-align: right;">Jumlah</th>
                <th>Status</th>
                <th>Jatuh Tempo</th>
                <th>Dibayar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoices as $index => $invoice)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $invoice->invoice_number }}</td>
                <td>{{ $invoice->client->name }}</td>
                <td>{{ $invoice->client->business_name ?? '-' }}</td>
                <td class="text-right">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                <td>
                    @if($invoice->status == 'paid')
                        <span class="badge badge-success">Paid</span>
                    @elseif($invoice->status == 'overdue' || $invoice->isOverdue())
                        <span class="badge badge-danger">Overdue</span>
                    @else
                        <span class="badge badge-warning">Unpaid</span>
                    @endif
                </td>
                <td>{{ $invoice->due_date->format('d/m/Y') }}</td>
                <td>{{ $invoice->paid_at ? $invoice->paid_at->format('d/m/Y') : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Mini CRM - Total {{ $invoices->count() }} invoice - Exported on {{ date('d F Y H:i:s') }}</p>
    </div>
</body>
</html>
