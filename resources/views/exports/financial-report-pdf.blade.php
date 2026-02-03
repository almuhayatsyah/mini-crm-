<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 10px; color: #1f2937; padding: 20px; }
        
        /* Header with Logo */
        .header { display: table; width: 100%; margin-bottom: 15px; padding-bottom: 12px; border-bottom: 3px solid #3b82f6; }
        .logo-section { display: table-cell; width: 100px; vertical-align: middle; }
        .logo-section img { max-width: 110px; max-height: 60px; }
        .company-info { display: table-cell; vertical-align: middle; padding-left: 8px; }
        .company-info h1 { font-size: 20px; color: #111827; margin-bottom: 4px; font-weight: 700; }
        .company-info p { font-size: 9px; color: #6b7280; line-height: 1.5; }
        .report-title { display: table-cell; text-align: right; vertical-align: middle; }
        .report-title h2 { font-size: 20px; color: #3b82f6; font-weight: 700; margin-bottom: 3px; }
        .report-title p { font-size: 8px; color: #6b7280; }
        
        /* Period */
        .period { background: #f9fafb; padding: 8px; border-radius: 6px; text-align: center; margin: 12px 0; font-size: 9px; font-weight: 600; }
        
        /* Summary */
        .summary { display: table; width: 100%; margin: 12px 0; }
        .summary-box { display: table-cell; width: 33%; text-align: center; padding: 12px; border: 1px solid #e5e7eb; }
        .summary-box.income { background: #dcfce7; border-color: #86efac; }
        .summary-box.expense { background: #fee2e2; border-color: #fca5a5; }
        .summary-box.profit { background: #dbeafe; border-color: #93c5fd; }
        .summary-box .value { font-size: 16px; font-weight: bold; margin-bottom: 3px; }
        .summary-box.income .value { color: #166534; }
        .summary-box.expense .value { color: #991b1b; }
        .summary-box.profit .value { color: #1e40af; }
        .summary-box .label { font-size: 8px; color: #6b7280; }
        
        /* Section */
        h2 { color: #3b82f6; border-bottom: 2px solid #e5e7eb; padding-bottom: 8px; margin-top: 20px; font-size: 14px; }
        
        /* Table */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #e5e7eb; padding: 6px 8px; text-align: left; font-size: 9px; }
        th { background: #3b82f6; color: white; font-weight: bold; text-transform: uppercase; }
        th.expense-header { background: #f59e0b; }
        tr:nth-child(even) { background-color: #f9fafb; }
        .text-right { text-align: right; }
        .total-row { font-weight: bold; background: #f3f4f6 !important; }
        
        /* Footer */
        .footer { margin-top: 15px; padding-top: 10px; border-top: 1px solid #e5e7eb; text-align: center; color: #9ca3af; font-size: 8px; }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="logo-section">
            <img src="{{ public_path('logo.png') }}" alt="Twopad Logo">
        </div>
        <div class="company-info">
            <h1>Twopad Creative</h1>
            <p>Creative Agency - Photography & Web Development</p>
        </div>
        <div class="report-title">
            <h2>📊 LAPORAN KEUANGAN</h2>
            <p>Export: {{ date('d F Y H:i') }}</p>
        </div>
    </div>

    <!-- Period -->
    <div class="period">
        <strong>Periode:</strong> {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}
    </div>

    <!-- Summary -->
    <div class="summary">
        <div class="summary-box income">
            <div class="value">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
            <div class="label">Total Pemasukan</div>
        </div>
        <div class="summary-box expense">
            <div class="value">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</div>
            <div class="label">Total Pengeluaran</div>
        </div>
        <div class="summary-box profit">
            <div class="value">Rp {{ number_format($netProfit, 0, ',', '.') }}</div>
            <div class="label">Net Profit</div>
        </div>
    </div>

    <!-- Income Section -->
    <h2>💵 Pemasukan (Invoice Terbayar)</h2>
    @if($invoices->count() > 0)
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Bayar</th>
                <th>Invoice</th>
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
    <p style="color: #9ca3af; text-align: center; padding: 15px; font-style: italic;">Tidak ada pemasukan pada periode ini</p>
    @endif

    <!-- Expense Section -->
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
                <td>{{ Str::limit($expense->description, 35) }}</td>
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
    <p style="color: #9ca3af; text-align: center; padding: 15px; font-style: italic;">Tidak ada pengeluaran pada periode ini</p>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p>Laporan ini digenerate secara otomatis oleh Twopad CRM</p>
        <p>Exported on {{ date('d F Y H:i:s') }}</p>
        <p>Pertanyaan? Hubungi WA: 081324312332 | 085256044931</p>
    </div>
</body>
</html>
