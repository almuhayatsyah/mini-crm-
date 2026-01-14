<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
            padding: 20px;
        }
        .invoice-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            border-bottom: 3px solid #6366f1;
            padding-bottom: 20px;
        }
        .company-info h1 {
            margin: 0;
            color: #6366f1;
            font-size: 28px;
        }
        .company-info p {
            margin: 5px 0;
            color: #666;
        }
        .invoice-info {
            text-align: right;
        }
        .invoice-info h2 {
            margin: 0;
            font-size: 32px;
            color: #6366f1;
        }
        .invoice-number {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
            margin-top: 10px;
        }
        .status-paid { background: #10b981; color: white; }
        .status-unpaid { background: #f59e0b; color: white; }
        .status-overdue { background: #ef4444; color: white; }
        
        .client-section {
            margin: 30px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        .client-section h3 {
            margin: 0 0 10px;
            color: #6366f1;
        }
        
        .invoice-details {
            margin: 30px 0;
        }
        .detail-table {
            width: 100%;
            border-collapse: collapse;
        }
        .detail-table th, .detail-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .detail-table th {
            background: #6366f1;
            color: white;
        }
        .detail-table .total-row {
            font-size: 18px;
            font-weight: bold;
            background: #f8f9fa;
        }
        .detail-table .total-row td {
            border-top: 2px solid #6366f1;
        }
        
        .amount-box {
            text-align: center;
            margin: 30px 0;
            padding: 30px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            border-radius: 15px;
        }
        .amount-box .label {
            font-size: 14px;
            opacity: 0.9;
        }
        .amount-box .amount {
            font-size: 36px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .payment-info {
            margin-top: 30px;
            padding: 20px;
            border: 2px dashed #6366f1;
            border-radius: 10px;
        }
        .payment-info h4 {
            margin: 0 0 10px;
            color: #6366f1;
        }
        
        .footer {
            margin-top: 50px;
            text-align: center;
            color: #666;
            font-size: 10px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="invoice-header">
        <div class="company-info">
            <h1>Twopads Agency</h1>
            <p>Digital Services & Web Development</p>
            <p>Aceh Barat Daya</p>
        </div>
        <div class="invoice-info">
            <h2>INVOICE</h2>
            <p class="invoice-number">{{ $invoice->invoice_number }}</p>
            <p>Tanggal: {{ $invoice->created_at->format('d F Y') }}</p>
            @if($invoice->status == 'paid')
                <span class="status-badge status-paid">✓ LUNAS</span>
            @elseif($invoice->isOverdue())
                <span class="status-badge status-overdue">⚠ OVERDUE</span>
            @else
                <span class="status-badge status-unpaid">⏳ BELUM BAYAR</span>
            @endif
        </div>
    </div>

    <div class="client-section">
        <h3>Tagihan Untuk:</h3>
        <p><strong>{{ $invoice->client->name }}</strong></p>
        @if($invoice->client->business_name)
            <p>{{ $invoice->client->business_name }}</p>
        @endif
        <p>No HP {{ $invoice->client->phone }}</p>
        @if($invoice->client->address)
            <p>Alamat {{ $invoice->client->address }}</p>
        @endif
    </div>

    <div class="invoice-details">
        <table class="detail-table">
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th style="text-align: right;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        @if($invoice->subscription)
                            Layanan: {{ $invoice->subscription->service->name ?? 'Digital Service' }}<br>
                            <small style="color: #666;">Domain: {{ $invoice->subscription->domain ?? '-' }}</small>
                        @else
                            Layanan Digital
                        @endif
                    </td>
                    <td style="text-align: right;">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                </tr>
                
                @if($invoice->payment_type === 'dp')
                    <tr style="background: #fff3cd;">
                        <td colspan="2" style="padding: 15px;">
                            <strong style="color: #856404;">📋 Pembayaran Bertahap (DP)</strong>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding-left: 30px;">
                            DP (Down Payment)
                            @if($invoice->isDpPaid())
                                <span style="color: #10b981; font-weight: bold;"> ✓ Lunas</span>
                            @else
                                <span style="color: #f59e0b; font-weight: bold;"> ⏳ Belum Bayar</span>
                            @endif
                        </td>
                        <td style="text-align: right;">Rp {{ number_format($invoice->dp_amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td style="padding-left: 30px;">
                            Sisa Pembayaran
                            @if($invoice->status === 'paid')
                                <span style="color: #10b981; font-weight: bold;"> ✓ Lunas</span>
                            @else
                                <span style="color: #ef4444; font-weight: bold;"> ⏳ Belum Bayar</span>
                            @endif
                        </td>
                        <td style="text-align: right;">Rp {{ number_format($invoice->remaining_amount, 0, ',', '.') }}</td>
                    </tr>
                @endif
                
                <tr class="total-row">
                    <td><strong>TOTAL</strong></td>
                    <td style="text-align: right;"><strong>Rp {{ number_format($invoice->amount, 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>

    @if($invoice->payment_type === 'dp')
        <!-- Payment Progress for DP -->
        <div style="margin: 30px 0; padding: 20px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #6366f1;">
            <h4 style="margin: 0 0 15px; color: #6366f1;">📊 Progress Pembayaran</h4>
            <div style="background: #e5e7eb; border-radius: 10px; height: 30px; overflow: hidden; position: relative;">
                <div style="background: linear-gradient(90deg, #6366f1, #8b5cf6); height: 100%; width: {{ $invoice->payment_progress }}%; display: flex; align-items: center; justify-content: center;">
                    <span style="color: white; font-weight: bold; font-size: 14px;">{{ $invoice->payment_progress }}%</span>
                </div>
            </div>
            <p style="margin: 10px 0 0; color: #666; font-size: 11px;">
                Status: <strong>{{ $invoice->payment_status_text }}</strong>
                @if($invoice->dp_paid_at)
                    <br>DP dibayar pada: {{ $invoice->dp_paid_at->format('d F Y') }}
                @endif
            </p>
        </div>

        <!-- Amount Box for DP -->
        <div class="amount-box">
            <div class="label">
                @if(!$invoice->isDpPaid())
                    Yang harus dibayar sekarang (DP)
                @elseif($invoice->status === 'partial')
                    Sisa pembayaran yang harus dibayar
                @else
                    Total yang sudah dibayar
                @endif
            </div>
            <div class="amount">
                @if(!$invoice->isDpPaid())
                    Rp {{ number_format($invoice->dp_amount, 0, ',', '.') }}
                @elseif($invoice->status === 'partial')
                    Rp {{ number_format($invoice->remaining_amount, 0, ',', '.') }}
                @else
                    Rp {{ number_format($invoice->amount, 0, ',', '.') }}
                @endif
            </div>
            <div class="label">Jatuh Tempo: {{ $invoice->due_date->format('d F Y') }}</div>
        </div>
    @else
        <!-- Regular Amount Box -->
        <div class="amount-box">
            <div class="label">Total yang harus dibayar</div>
            <div class="amount">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</div>
            <div class="label">Jatuh Tempo: {{ $invoice->due_date->format('d F Y') }}</div>
        </div>
    @endif


    @if($invoice->status != 'paid')
    <div class="payment-info">
        <h4>💳 Informasi Pembayaran</h4>
        <p>Silakan transfer ke rekening berikut:</p>
        <p><strong>Bank Aceh</strong> - 09602200007260 - a.n. Almuhayatsyah</p>
        <p><strong>Dana</strong> - 081324312332 - a.n. Almuhayatsyah</p>
        <p><strong>seabank</strong> - 901301944730 - a.n. Almuhayatsyah</p>
        <p><em>* Mohon konfirmasi setelah melakukan pembayaran via WhatsApp</em></p>
    </div>
    @else
    <div class="payment-info" style="background: #d1fae5; border-color: #10b981;">
        <h4 style="color: #10b981;">✓ Pembayaran Diterima</h4>
        <p>Invoice ini telah dibayar pada <strong>{{ $invoice->paid_at->format('d F Y') }}</strong></p>
        <p>Terima kasih atas kepercayaan Anda!</p>
    </div>
    @endif

    <div class="footer">
        <p>Invoice ini digenerate secara otomatis oleh Mini CRM</p>
        <p>Jika ada pertanyaan, silakan hubungi kami via WhatsApp</p>
    </div>
</body>
</html>
