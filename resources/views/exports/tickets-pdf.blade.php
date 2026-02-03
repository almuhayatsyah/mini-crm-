<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Tiket</title>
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
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-success { background: #dcfce7; color: #166534; }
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
            <h2>🎫 LAPORAN TIKET</h2>
            <p>Export: {{ date('d F Y H:i') }}</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Klien</th>
                <th>Subject</th>
                <th>Prioritas</th>
                <th>Status</th>
                <th>Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets as $index => $ticket)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $ticket->client->name }}</td>
                <td>{{ Str::limit($ticket->subject, 40) }}</td>
                <td>
                    @if($ticket->priority == 'high')
                        <span class="badge badge-danger">High</span>
                    @elseif($ticket->priority == 'medium')
                        <span class="badge badge-warning">Medium</span>
                    @else
                        <span class="badge badge-success">Low</span>
                    @endif
                </td>
                <td>
                    @if($ticket->status == 'open')
                        <span class="badge badge-danger">Open</span>
                    @elseif($ticket->status == 'in_progress')
                        <span class="badge badge-warning">In Progress</span>
                    @else
                        <span class="badge badge-success">Closed</span>
                    @endif
                </td>
                <td>{{ $ticket->created_at->format('d/m/Y') }}</td>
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
