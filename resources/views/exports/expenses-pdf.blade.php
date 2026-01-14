<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pengeluaran</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #f59e0b;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            color: #f59e0b;
            font-size: 22px;
        }
        .stats {
            text-align: center;
            margin: 20px 0;
        }
        .stat-box {
            display: inline-block;
            text-align: center;
            padding: 10px 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin: 0 5px;
        }
        .stat-box .value {
            font-size: 14px;
            font-weight: bold;
            color: #f59e0b;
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
            background-color: #f59e0b;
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
        .badge-server { background: #ef4444; }
        .badge-domain { background: #3b82f6; }
        .badge-tools { background: #8b5cf6; }
        .badge-ads { background: #10b981; }
        .badge-operational { background: #6b7280; }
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
        <h1>💰 Laporan Pengeluaran</h1>
        <p>Tanggal Export: {{ date('d F Y H:i') }}</p>
    </div>

    <div class="stats">
        <div class="stat-box">
            <div class="value">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</div>
            <div>Total Pengeluaran</div>
        </div>
        @foreach($categoryBreakdown as $category => $amount)
        <div class="stat-box">
            <div class="value">Rp {{ number_format($amount, 0, ',', '.') }}</div>
            <div>{{ ucfirst($category) }}</div>
        </div>
        @endforeach
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Deskripsi</th>
                <th>Kategori</th>
                <th style="text-align: right;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $index => $expense)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $expense->expense_date->format('d/m/Y') }}</td>
                <td>{{ $expense->description }}</td>
                <td>
                    <span class="badge badge-{{ $expense->category }}">{{ ucfirst($expense->category) }}</span>
                </td>
                <td class="text-right">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr style="font-weight: bold; background: #fef3c7;">
                <td colspan="4" class="text-right">TOTAL</td>
                <td class="text-right">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Mini CRM - Total {{ $expenses->count() }} pengeluaran - Exported on {{ date('d F Y H:i:s') }}</p>
    </div>
</body>
</html>
