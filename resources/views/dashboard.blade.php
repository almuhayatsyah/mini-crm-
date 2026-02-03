@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Selamat datang! Berikut ringkasan bisnis Anda.</p>
    </div>
    <div class="action-buttons">
        <a href="{{ route('export.financial-report.pdf') }}" class="btn btn-primary">
            <i class="fas fa-file-pdf"></i> Export Laporan Keuangan
        </a>
    </div>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card success">
        <div class="stat-icon success">
            <i class="fas fa-arrow-trend-up"></i>
        </div>
        <div class="stat-value">Rp {{ number_format($netProfit, 0, ',', '.') }}</div>
        <div class="stat-label">Net Profit</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-money-bill-wave"></i>
        </div>
        <div class="stat-value">Rp {{ number_format($totalPaidInvoices, 0, ',', '.') }}</div>
        <div class="stat-label">Total Pemasukan</div>
    </div>

    <div class="stat-card warning">
        <div class="stat-icon warning">
            <i class="fas fa-receipt"></i>
        </div>
        <div class="stat-value">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</div>
        <div class="stat-label">Total Pengeluaran</div>
    </div>

    <div class="stat-card danger">
        <div class="stat-icon danger">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-value">Rp {{ number_format($totalUnpaid, 0, ',', '.') }}</div>
        <div class="stat-label">Invoice Belum Lunas ({{ $unpaidCount }})</div>
    </div>
</div>

<!-- Chart and Widgets -->
<div class="grid-3">
    <!-- Revenue Chart -->
    <div class="card" style="grid-column: span 2;">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-chart-line" style="margin-right: 0.5rem;"></i>Grafik Keuangan</h3>
        </div>
        <canvas id="revenueChart" height="120"></canvas>
    </div>

    <!-- Quick Stats -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-users" style="margin-right: 0.5rem;"></i>Statistik Klien</h3>
        </div>
        <div class="detail-list">
            <div class="detail-item">
                <span class="detail-label">Total Klien</span>
                <span class="detail-value">{{ $totalClients }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Klien Aktif</span>
                <span class="badge badge-success">{{ $activeClients }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Lead Baru</span>
                <span class="badge badge-info">{{ $leadClients }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Tiket Open</span>
                <span class="badge badge-danger">{{ $openTicketCount }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Tiket In Progress</span>
                <span class="badge badge-warning">{{ $inProgressTicketCount }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Widgets Row -->
<div class="grid-3">
    <!-- Expiring Projects -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-calendar-times" style="margin-right: 0.5rem; color: var(--warning);"></i>Project Segera Berakhir</h3>
            <a href="{{ route('subscriptions.index', ['expiring_soon' => 1]) }}" class="btn btn-sm btn-secondary">Lihat Semua</a>
        </div>
        @if($expiringDomains->count() > 0)
            <div class="widget-list">
                @foreach($expiringDomains as $sub)
                    <a href="{{ route('subscriptions.show', $sub) }}" class="widget-item">
                        <div class="stat-icon warning" style="width: 2.5rem; height: 2.5rem; font-size: 1rem;">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                        <div class="widget-item-content">
                            <div class="widget-item-title">{{ $sub->service->name }}</div>
                            <div class="widget-item-subtitle">{{ $sub->client->name }} - {{ $sub->days_until_expiry }} hari lagi</div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-check-circle"></i>
                <p>Tidak ada project yang segera berakhir 👍</p>
            </div>
        @endif
    </div>

    <!-- Upcoming Tasks -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-tasks" style="margin-right: 0.5rem; color: var(--accent);"></i>Upcoming Tasks</h3>
            <a href="{{ route('calendar.index') }}" class="btn btn-sm btn-secondary">Lihat Kalender</a>
        </div>
        @if($upcomingTasks->count() > 0)
            <div class="widget-list">
                @foreach($upcomingTasks as $task)
                    <a href="{{ route('calendar.date', $task->start_datetime->format('Y-m-d')) }}" class="widget-item">
                        <div class="stat-icon" style="width: 2.5rem; height: 2.5rem; font-size: 1rem; background: {{ $task->type_color }};">
                            {{ $task->type_icon }}
                        </div>
                        <div class="widget-item-content">
                            <div class="widget-item-title">{{ $task->title }}</div>
                            <div class="widget-item-subtitle">
                                {{ $task->start_datetime->format('d M, H:i') }}
                                @if($task->assigned_to)
                                    - 👥 {{ $task->assigned_to }}
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-check-circle"></i>
                <p>Tidak ada task upcoming 👍</p>
            </div>
        @endif
    </div>

    <!-- Overdue Invoices -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-file-invoice" style="margin-right: 0.5rem; color: var(--danger);"></i>Invoice Overdue</h3>
            <a href="{{ route('invoices.index', ['status' => 'overdue']) }}" class="btn btn-sm btn-secondary">Lihat Semua</a>
        </div>
        @if($overdueInvoices->count() > 0)
            <div class="widget-list">
                @foreach($overdueInvoices as $inv)
                    <a href="{{ route('invoices.show', $inv) }}" class="widget-item">
                        <div class="stat-icon danger" style="width: 2.5rem; height: 2.5rem; font-size: 1rem;">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <div class="widget-item-content">
                            <div class="widget-item-title">{{ $inv->invoice_number }}</div>
                            <div class="widget-item-subtitle">{{ $inv->client->name }} - {{ $inv->formatted_amount }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-check-circle"></i>
                <p>Tidak ada invoice overdue 🎉</p>
            </div>
        @endif
    </div>

    <!-- Open Tickets -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-headset" style="margin-right: 0.5rem; color: var(--accent);"></i>Tiket Open</h3>
            <a href="{{ route('tickets.index', ['status' => 'open']) }}" class="btn btn-sm btn-secondary">Lihat Semua</a>
        </div>
        @if($openTickets->count() > 0)
            <div class="widget-list">
                @foreach($openTickets as $ticket)
                    <a href="{{ route('tickets.show', $ticket) }}" class="widget-item">
                        <div class="stat-icon danger" style="width: 2.5rem; height: 2.5rem; font-size: 1rem;">
                            <i class="fas fa-ticket"></i>
                        </div>
                        <div class="widget-item-content">
                            <div class="widget-item-title">{{ Str::limit($ticket->subject, 25) }}</div>
                            <div class="widget-item-subtitle">{{ $ticket->client->name }} - {{ $ticket->created_at->diffForHumans() }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-check-circle"></i>
                <p>Tidak ada tiket yang open ✨</p>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($monthLabels) !!},
            datasets: [
                {
                    label: 'Pemasukan',
                    data: {!! json_encode($monthlyRevenue) !!},
                    backgroundColor: 'rgba(99, 102, 241, 0.8)',
                    borderRadius: 6,
                },
                {
                    label: 'Pengeluaran',
                    data: {!! json_encode($monthlyExpenses) !!},
                    backgroundColor: 'rgba(245, 158, 11, 0.8)',
                    borderRadius: 6,
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: {
                        color: '#94a3b8'
                    }
                }
            },
            scales: {
                x: {
                    ticks: { color: '#94a3b8' },
                    grid: { color: 'rgba(51, 65, 85, 0.5)' }
                },
                y: {
                    ticks: { 
                        color: '#94a3b8',
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    },
                    grid: { color: 'rgba(51, 65, 85, 0.5)' }
                }
            }
        }
    });
</script>
@endsection
