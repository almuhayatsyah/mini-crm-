<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px solid #6366f1;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #6366f1;
            font-size: 24px;
        }
        .period {
            background: #f3f4f6;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
            margin: 20px 0;
        }
        .summary {
            display: table;
            width: 100%;
            margin: 20px 0;
        }
        .summary-box {
            display: table-cell;
            width: 33%;
            text-align: center;
            padding: 15px;
            border: 1px solid #ddd;
        }
        .summary-box.income {
            background: #d1fae5;
            border-color: #10b981;
        }
        .summary-box.expense {
            background: #fee2e2;
            border-color: #ef4444;
        }
        .summary-box.profit {
            background: #e0e7ff;
            border-color: #6366f1;
        }
        .summary-box .value {
            font-size: 18px;
            font-weight: bold;
        }
        .summary-box.income .value { color: #10b981; }
        .summary-box.expense .value { color: #ef4444; }
        .summary-box.profit .value { color: #6366f1; }
        
        h2 {
            color: #6366f1;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 10px;
            margin-top: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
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
        th.expense-header {
            background-color: #f59e0b;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-right { text-align: right; }
        .total-row {
            font-weight: bold;
            background: #f3f4f6 !important;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #666;
            font-size: 9px;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📊 Laporan Keuangan</h1>
        <p>Mini CRM Financial Report</p>
    </div>

    <div class="period">
        <strong>Periode:</strong> {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}
    </div>

    <div class="summary">
        <div class="summary-box income">
            <div>Total Pemasukan</div>
            <div class="value">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
        </div>
        <div class="summary-box expense">
            <div>Total Pengeluaran</div>
            <div class="value">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</div>
        </div>
        <div class="summary-box profit">
            <div>Net Profit</div>
            <div class="value">Rp {{ number_format($netProfit, 0, ',', '.') }}</div>
        </div>
    </div>

    <h2>💵 Pemasukan (Invoice Terbayar)</h2>
    @if($invoices->count() > 0)
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Bayar</th>
                <th>No. Invoice</th>
                <th>Klien</th>
                <th class="text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoices as $index => $invoice)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $invoice->paid_at->format('d/m/Y') }}</td>
                <td>{{ $invoice->invoice_number }}</td>
                <td>{{ $invoice->client->name }}</td>
                <td class="text-right">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="4" class="text-right">TOTAL PEMASUKAN</td>
                <td class="text-right">Rp {{ number_format($totalIncome, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
    @else
    <p style="color: #666; text-align: center;">Tidak ada pemasukan pada periode ini</p>
    @endif

    <h2>💸 Pengeluaran</h2>
    @if($expenses->count() > 0)
    <table>
        <thead>
            <tr>
                <th class="expense-header">No</th>
                <th class="expense-header">Tanggal</th>
                <th class="expense-header">Deskripsi</th>
                <th class="expense-header">Kategori</th>
                <th class="expense-header text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $index => $expense)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $expense->expense_date->format('d/m/Y') }}</td>
                <td>{{ $expense->description }}</td>
                <td>{{ ucfirst($expense->category) }}</td>
                <td class="text-right">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="4" class="text-right">TOTAL PENGELUARAN</td>
                <td class="text-right">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
    @else
    <p style="color: #666; text-align: center;">Tidak ada pengeluaran pada periode ini</p>
    @endif

    <div class="footer">
        <p>Laporan ini digenerate secara otomatis oleh Mini CRM</p>
        <p>Exported on {{ date('d F Y H:i:s') }}</p>
    </div>
</body>
</html>
