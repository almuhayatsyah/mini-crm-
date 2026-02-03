<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Invoice</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10px;
            color: #1f2937;
            padding: 20px;
        }
        
        /* Header with Logo */
        .header {
            display: table;
            width: 100%;
            margin-bottom: 15px;
            padding-bottom: 12px;
            border-bottom: 3px solid #3b82f6;
        }
        
        .logo-section {
            display: table-cell;
            width: 100px;
            vertical-align: middle;
        }
        
        .logo-section img {
            max-width: 110px;
            max-height: 60px;
        }
        
        .company-info {
            display: table-cell;
            vertical-align: middle;
            padding-left: 8px;
        }
        
        .company-info h1 {
            font-size: 20px;
            color: #111827;
            margin-bottom: 4px;
            font-weight: 700;
        }
        
        .company-info p {
            font-size: 9px;
            color: #6b7280;
            line-height: 1.5;
        }
        
        .report-title {
            display: table-cell;
            text-align: right;
            vertical-align: middle;
        }
        
        .report-title h2 {
            font-size: 20px;
            color: #3b82f6;
            font-weight: 700;
            margin-bottom: 3px;
        }
        
        .report-title p {
            font-size: 8px;
            color: #6b7280;
        }
        
        /* Stats */
        .stats {
            display: table;
            width: 100%;
            margin: 12px 0;
        }
        
        .stat-box {
            display: table-cell;
            text-align: center;
            padding: 8px 12px;
            border: 1px solid #e5e7eb;
            background: #f9fafb;
            border-radius: 6px;
        }
        
        .stat-box .value {
            font-size: 14px;
            font-weight: bold;
            color: #3b82f6;
            margin-bottom: 3px;
        }
        
        .stat-box.success .value { color: #10b981; }
        .stat-box.danger .value { color: #ef4444; }
        
        .stat-box .label {
            font-size: 8px;
            color: #6b7280;
        }
        
        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        
        th, td {
            border: 1px solid #e5e7eb;
            padding: 6px 8px;
            text-align: left;
            font-size: 9px;
        }
        
        th {
            background: #3b82f6;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
        }
        
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        
        .text-right { text-align: right; }
        
        /* Footer */
        .footer {
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #9ca3af;
            font-size: 8px;
        }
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
            <h2>📄 LAPORAN INVOICE</h2>
            <p>Export: {{ date('d F Y H:i') }}</p>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats">
        <div class="stat-box">
            <div class="value">Rp {{ number_format($totalAmount, 0, ',', '.') }}</div>
            <div class="label">Total Invoice</div>
        </div>
        <div class="stat-box success">
            <div class="value">Rp {{ number_format($totalPaid, 0, ',', '.') }}</div>
            <div class="label">Sudah Dibayar</div>
        </div>
        <div class="stat-box danger">
            <div class="value">Rp {{ number_format($totalUnpaid, 0, ',', '.') }}</div>
            <div class="label">Belum Dibayar</div>
        </div>
    </div>

    <!-- Table -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Invoice</th>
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
                        <span class="badge badge-success">✓ Paid</span>
                    @elseif($invoice->status == 'overdue' || $invoice->isOverdue())
                        <span class="badge badge-danger">⚠ Overdue</span>
                    @else
                        <span class="badge badge-warning">⏳ Unpaid</span>
                    @endif
                </td>
                <td>{{ $invoice->due_date->format('d/m/Y') }}</td>
                <td>{{ $invoice->paid_at ? $invoice->paid_at->format('d/m/Y') : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Footer -->
    <div class="footer">
        <p>Twopad CRM - Total {{ $invoices->count() }} invoice - Exported on {{ date('d F Y H:i:s') }}</p>
        <p>Pertanyaan? Hubungi WA: 081324312332 | 085256044931</p>
    </div>
</body>
</html>
