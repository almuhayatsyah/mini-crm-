<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Project & Layanan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 10px; color: #1f2937; padding: 20px; }
        .header { display: table; width: 100%; margin-bottom: 15px; padding-bottom: 12px; border-bottom: 3px solid #3b82f6; }
        .logo-section { display: table-cell; width: 100px; vertical-align: middle; }
        .logo-section img { max-width: 110px; max-height: 60px; }
        .company-info { display: table-cell; vertical-align: middle; padding-left: 8px; }
        .company-info h1 { font-size: 20px; color: #111827; margin-bottom: 4px; font-weight: 700; }
        .company-info p { font-size: 9px; color: #6b7280; line-height: 1.5; }
        .report-title { display: table-cell; text-align: right; vertical-align: middle; }
        .report-title h2 { font-size: 20px; color: #3b82f6; font-weight: 700; margin-bottom: 3px; }
        .report-title p { font-size: 8px; color: #6b7280; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #e5e7eb; padding: 6px 8px; text-align: left; font-size: 9px; }
        th { background: #3b82f6; color: white; font-weight: bold; text-transform: uppercase; }
        tr:nth-child(even) { background-color: #f9fafb; }
        .badge { padding: 2px 6px; border-radius: 3px; font-size: 8px; font-weight: bold; }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .footer { margin-top: 15px; padding-top: 10px; border-top: 1px solid #e5e7eb; text-align: center; color: #9ca3af; font-size: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo-section">
            <img src="{{ public_path('logo.png') }}" alt="Twopad Logo">
        </div>
        <div class="company-info">
            <h1>Twopad Creative</h1>
            <p>Creative Agency - Photography & Web Development</p>
        </div>
        <div class="report-title">
            <h2>💼 PROJECT & LAYANAN</h2>
            <p>Export: {{ date('d F Y H:i') }}</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Klien</th>
                <th>Layanan</th>
                <th>Domain</th>
                <th>Hosting</th>
                <th>Expired</th>
                <th>Status</th>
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
                <td>{{ $sub->expired_at ? $sub->expired_at->format('d/m/Y') : '-' }}</td>
                <td>
                    @if($sub->status == 'active')
                        <span class="badge badge-success">Active</span>
                    @elseif($sub->status == 'expired')
                        <span class="badge badge-danger">Expired</span>
                    @else
                        <span class="badge badge-warning">{{ ucfirst($sub->status) }}</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Twopad CRM - Exported on {{ date('d F Y H:i:s') }}</p>
        <p>Pertanyaan? Hubungi WA: 081324312332 | 085256044931</p>
    </div>
</body>
</html>
