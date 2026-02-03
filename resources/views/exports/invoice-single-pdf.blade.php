<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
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
            background: #ffffff;
        }
        
        .invoice-container {
            max-width: 750px;
            margin: 0 auto;
        }
        
        /* Header */
        .invoice-header {
            display: table;
            width: 100%;
            margin-bottom: 20px;
            padding-bottom: 15px;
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
        
        .invoice-title {
            display: table-cell;
            text-align: right;
            vertical-align: middle;
            width: 180px;
        }
        
        .invoice-title h2 {
            font-size: 24px;
            color: #3b82f6;
            margin-bottom: 5px;
            font-weight: 700;
        }
        
        .invoice-number {
            font-size: 11px;
            color: #374151;
            font-weight: 600;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 9px;
            text-transform: uppercase;
            margin-top: 5px;
        }
        
        .status-paid { 
            background: #dcfce7; 
            color: #166534;
        }
        
        .status-unpaid { 
            background: #fef3c7; 
            color: #92400e;
        }
        
        .status-overdue { 
            background: #fee2e2; 
            color: #991b1b;
        }
        
        /* Info Section */
        .info-section {
            display: table;
            width: 100%;
            margin: 15px 0;
        }
        
        .bill-to, .invoice-details {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        
        .bill-to {
            padding-right: 15px;
        }
        
        .info-title {
            font-size: 10px;
            color: #3b82f6;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        
        .info-content p {
            font-size: 9px;
            color: #374151;
            line-height: 1.6;
            margin: 3px 0;
        }
        
        .info-content strong {
            color: #111827;
            font-weight: 600;
        }
        
        .detail-row {
            display: table;
            width: 100%;
            padding: 5px 0;
        }
        
        .detail-label {
            display: table-cell;
            font-size: 9px;
            color: #6b7280;
        }
        
        .detail-value {
            display: table-cell;
            text-align: right;
            font-size: 9px;
            color: #111827;
            font-weight: 600;
        }
        
        /* Items Table */
        .items-table {
            width: 100%;
            margin: 15px 0;
            border-collapse: collapse;
        }
        
        .items-table thead {
            background: #3b82f6;
        }
        
        .items-table th {
            padding: 10px;
            text-align: left;
            color: white;
            font-weight: 600;
            font-size: 10px;
            text-transform: uppercase;
        }
        
        .items-table th:last-child {
            text-align: right;
        }
        
        .items-table td {
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 10px;
            color: #374151;
        }
        
        .service-name {
            font-weight: 600;
            color: #111827;
            margin-bottom: 3px;
        }
        
        .service-domain {
            font-size: 8px;
            color: #6b7280;
            font-style: italic;
        }
        
        .amount-cell {
            text-align: right;
            font-weight: 600;
            color: #111827;
        }
        
        /* DP Section - Compact */
        .dp-row-compact {
            background: #fffbeb;
            border-left: 3px solid #f59e0b;
            padding: 8px 10px;
        }
        
        .dp-item {
            display: table;
            width: 100%;
            padding: 4px 0;
        }
        
        .dp-label {
            display: table-cell;
            font-size: 9px;
            color: #78350f;
        }
        
        .dp-amount {
            display: table-cell;
            text-align: right;
            font-weight: 600;
            font-size: 9px;
            color: #78350f;
        }
        
        .dp-status {
            font-size: 8px;
            margin-left: 5px;
        }
        
        /* Total Row */
        .total-row {
            background: #f9fafb;
        }
        
        .total-row td {
            padding: 12px 10px !important;
            font-size: 12px;
            color: #111827;
            font-weight: 700;
            border-top: 2px solid #3b82f6;
            border-bottom: 2px solid #3b82f6;
        }
        
        /* Amount Highlight - Compact */
        .amount-box {
            text-align: center;
            margin: 15px 0;
            padding: 20px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border-radius: 8px;
        }
        
        .amount-label {
            font-size: 9px;
            color: rgba(255, 255, 255, 0.9);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }
        
        .amount-value {
            font-size: 28px;
            font-weight: 700;
            color: white;
            margin: 8px 0;
        }
        
        .due-date {
            font-size: 9px;
            color: rgba(255, 255, 255, 0.85);
            margin-top: 5px;
        }
        
        /* Payment Info - Compact */
        .payment-box {
            margin: 15px 0;
            padding: 12px;
            border: 2px solid #bfdbfe;
            border-radius: 6px;
            background: #f0f9ff;
        }
        
        .payment-box.paid {
            background: #f0fdf4;
            border-color: #86efac;
        }
        
        .payment-title {
            font-size: 11px;
            color: #1e40af;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .payment-box.paid .payment-title {
            color: #166534;
        }
        
        .payment-box p {
            font-size: 9px;
            color: #475569;
            line-height: 1.5;
            margin: 4px 0;
        }
        
        .bank-item {
            background: white;
            padding: 8px;
            border-radius: 4px;
            margin: 5px 0;
            border-left: 2px solid #3b82f6;
            font-size: 8px;
        }
        
        .bank-item strong {
            color: #1e3a8a;
            font-size: 9px;
        }
        
        /* Footer - Compact */
        .invoice-footer {
            margin-top: 20px;
            padding-top: 12px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
        }
        
        .footer-text {
            font-size: 8px;
            color: #9ca3af;
            line-height: 1.5;
            margin: 3px 0;
        }
        
        .footer-contact {
            margin-top: 8px;
            font-size: 8px;
            color: #6b7280;
        }
        
        /* Progress Bar - Super Compact */
        .progress-mini {
            margin: 10px 0;
            padding: 10px;
            background: #eff6ff;
            border-radius: 6px;
        }
        
        .progress-bar-wrap {
            background: #e0e7ff;
            border-radius: 10px;
            height: 20px;
            overflow: hidden;
            position: relative;
        }
        
        .progress-bar {
            background: linear-gradient(90deg, #3b82f6, #2563eb);
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .progress-text {
            color: white;
            font-weight: 700;
            font-size: 9px;
        }
        
        .progress-info {
            margin-top: 5px;
            font-size: 8px;
            color: #475569;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <!-- Header -->
        <div class="invoice-header">
            <div class="logo-section">
                <img src="{{ public_path('logo.png') }}" alt="Twopad Logo">
            </div>
            
            <div class="company-info">
                <h1>Twopad Creative</h1>
                <p>Creative Agency - Photography & Web Development</p>
                <p>WhatsApp: 081324312332 | 085256044931</p>
            </div>
            
            <div class="invoice-title">
                <h2>INVOICE</h2>
                <p class="invoice-number">{{ $invoice->invoice_number }}</p>
                @if($invoice->status == 'paid')
                    <span class="status-badge status-paid">✓ LUNAS</span>
                @elseif($invoice->isOverdue())
                    <span class="status-badge status-overdue">⚠ OVERDUE</span>
                @else
                    <span class="status-badge status-unpaid">⏳ UNPAID</span>
                @endif
            </div>
        </div>

        <!-- Info Section -->
        <div class="info-section">
            <div class="bill-to">
                <div class="info-title">Tagihan Kepada</div>
                <div class="info-content">
                    <p><strong>{{ $invoice->client->name }}</strong></p>
                    @if($invoice->client->business_name)
                        <p>{{ $invoice->client->business_name }}</p>
                    @endif
                    <p>HP: {{ $invoice->client->phone }}</p>
                    @if($invoice->client->address)
                        <p>{{ $invoice->client->address }}</p>
                    @endif
                </div>
            </div>
            
            <div class="invoice-details">
                <div class="detail-row">
                    <span class="detail-label">Tanggal Invoice:</span>
                    <span class="detail-value">{{ $invoice->created_at->format('d F Y') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Jatuh Tempo:</span>
                    <span class="detail-value">{{ $invoice->due_date->format('d F Y') }}</span>
                </div>
                @if($invoice->payment_type === 'dp')
                <div class="detail-row">
                    <span class="detail-label">Tipe Pembayaran:</span>
                    <span class="detail-value">Bertahap (DP)</span>
                </div>
                @endif
            </div>
        </div>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>Deskripsi Layanan</th>
                    <th style="text-align: right;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="service-name">
                            @if($invoice->subscription)
                                {{ $invoice->subscription->service->name ?? 'Layanan Digital' }}
                            @else
                                Layanan Digital
                            @endif
                        </div>
                        @if($invoice->subscription && $invoice->subscription->domain)
                            <div class="service-domain">Domain: {{ $invoice->subscription->domain }}</div>
                        @endif
                    </td>
                    <td class="amount-cell">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                </tr>
                
                @if($invoice->payment_type === 'dp')
                    <tr>
                        <td colspan="2" style="padding: 0;">
                            <div class="dp-row-compact">
                                <div class="dp-item">
                                    <div class="dp-label">
                                        DP (Down Payment)
                                        @if($invoice->isDpPaid())
                                            <span class="dp-status" style="color: #166534;">✓ Lunas</span>
                                        @else
                                            <span class="dp-status" style="color: #92400e;">⏳ Belum</span>
                                        @endif
                                    </div>
                                    <div class="dp-amount">Rp {{ number_format($invoice->dp_amount, 0, ',', '.') }}</div>
                                </div>
                                
                                <div class="dp-item">
                                    <div class="dp-label">
                                        Sisa Pembayaran
                                        @if($invoice->status === 'paid')
                                            <span class="dp-status" style="color: #166534;">✓ Lunas</span>
                                        @else
                                            <span class="dp-status" style="color: #991b1b;">⏳ Belum</span>
                                        @endif
                                    </div>
                                    <div class="dp-amount">Rp {{ number_format($invoice->remaining_amount, 0, ',', '.') }}</div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endif
                
                <tr class="total-row">
                    <td><strong>TOTAL KESELURUHAN</strong></td>
                    <td style="text-align: right;"><strong>Rp {{ number_format($invoice->amount, 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>

        @if($invoice->payment_type === 'dp' && $invoice->status != 'paid')
            <!-- Mini Progress -->
            <div class="progress-mini">
                <div class="progress-bar-wrap">
                    <div class="progress-bar" style="width: {{ $invoice->payment_progress }}%;">
                        <span class="progress-text">{{ $invoice->payment_progress }}%</span>
                    </div>
                </div>
                <div class="progress-info">
                    Status: <strong>{{ $invoice->payment_status_text }}</strong>
                    @if($invoice->dp_paid_at)
                        | DP dibayar: {{ $invoice->dp_paid_at->format('d M Y') }}
                    @endif
                </div>
            </div>
        @endif

        <!-- Amount Highlight -->
        <div class="amount-box">
            <div class="amount-label">
                @if($invoice->payment_type === 'dp')
                    @if(!$invoice->isDpPaid())
                        Yang Harus Dibayar Sekarang (DP)
                    @elseif($invoice->status === 'partial')
                        Sisa Pembayaran
                    @else
                        Total Sudah Dibayar
                    @endif
                @else
                    Total Yang Harus Dibayar
                @endif
            </div>
            <div class="amount-value">
                @if($invoice->payment_type === 'dp')
                    @if(!$invoice->isDpPaid())
                        Rp {{ number_format($invoice->dp_amount, 0, ',', '.') }}
                    @elseif($invoice->status === 'partial')
                        Rp {{ number_format($invoice->remaining_amount, 0, ',', '.') }}
                    @else
                        Rp {{ number_format($invoice->amount, 0, ',', '.') }}
                    @endif
                @else
                    Rp {{ number_format($invoice->amount, 0, ',', '.') }}
                @endif
            </div>
            <div class="due-date">Jatuh Tempo: {{ $invoice->due_date->format('d F Y') }}</div>
        </div>

        <!-- Payment Info -->
        @if($invoice->status != 'paid')
            <div class="payment-box">
                <div class="payment-title">💳 Informasi Pembayaran</div>
                <p>Transfer ke salah satu rekening berikut:</p>
                
                <div class="bank-item">
                    <strong>Bank Aceh</strong> | 09602200007260 | A/N: Almuhayatsyah  
                </div>
                <div class="bank-item">
                    <strong>Dana</strong> | 081324312332 | A/N: Almuhayatsyah
                </div>
                <div class="bank-item">
                    <strong>SeaBank</strong> | 901301944730 | A/N: Almuhayatsyah
                </div>
                <div class="bank-item">
                    <strong>BSI</strong> | 7173783797 | A/N: LilwaUlhamdhi
                </div>
                
                <p style="margin-top: 8px; font-style: italic;">* Konfirmasi via WhatsApp setelah transfer</p>
            </div>
        @else
            <div class="payment-box paid">
                <div class="payment-title">✓ Pembayaran Diterima</div>
                <p>Invoice lunas pada <strong>{{ $invoice->paid_at->format('d F Y') }}</strong></p>
                <p>Terima kasih atas kepercayaan Anda!</p>
            </div>
        @endif

        <!-- Footer -->
        <div class="invoice-footer">
            <p class="footer-text">Invoice generated by Twopad CRM</p>
            <p class="footer-text">Dokumen sah dan tidak memerlukan tanda tangan</p>
            <div class="footer-contact">
                Pertanyaan? Hubungi: <strong>WA 081324312332</strong> atau <strong>085256044931</strong>
            </div>
        </div>
    </div>
</body>
</html>