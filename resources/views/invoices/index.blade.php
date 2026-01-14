@extends('layouts.app')

@section('title', 'Invoice')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Invoice</h1>
        <p class="page-subtitle">Kelola tagihan dan pembayaran klien.</p>
    </div>
    <div class="action-buttons">
        <div class="dropdown">
            <button class="btn btn-secondary dropdown-toggle" onclick="toggleDropdown(this)">
                <i class="fas fa-download"></i> Export
            </button>
            <div class="dropdown-menu">
                <a href="{{ route('export.invoices.excel') }}{{ request('status') ? '?status=' . request('status') : '' }}" class="dropdown-item">
                    <i class="fas fa-file-excel" style="color: #10b981;"></i> Export Excel
                </a>
                <a href="{{ route('export.invoices.pdf') }}{{ request('status') ? '?status=' . request('status') : '' }}" class="dropdown-item">
                    <i class="fas fa-file-pdf" style="color: #ef4444;"></i> Export PDF
                </a>
            </div>
        </div>
        <a href="{{ route('invoices.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Buat Invoice
        </a>
    </div>
</div>

<!-- Stats -->
<div class="stats-grid" style="grid-template-columns: repeat(3, 1fr);">
    <div class="stat-card warning">
        <div class="stat-icon warning">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-value">Rp {{ number_format($totalUnpaid, 0, ',', '.') }}</div>
        <div class="stat-label">Total Belum Lunas ({{ $unpaidCount }})</div>
    </div>
    <div class="stat-card danger">
        <div class="stat-icon danger">
            <i class="fas fa-exclamation-circle"></i>
        </div>
        <div class="stat-value">{{ $overdueCount }}</div>
        <div class="stat-label">Invoice Overdue</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-file-invoice-dollar"></i>
        </div>
        <div class="stat-value">{{ $invoices->total() }}</div>
        <div class="stat-label">Total Invoice</div>
    </div>
</div>

<!-- Filter Bar -->
<div class="filter-bar">
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" class="form-control" placeholder="Cari no. invoice atau klien..." 
               id="searchInput" value="{{ request('search') }}">
    </div>
    <select class="form-control" id="statusFilter">
        <option value="">Semua Status</option>
        <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
        <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
    </select>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No. Invoice</th>
                    <th>Klien</th>
                    <th>Amount</th>
                    <th>Payment</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                    <tr>
                        <td>
                            <a href="{{ route('invoices.show', $invoice) }}" style="color: var(--primary); text-decoration: none; font-weight: 500;">
                                {{ $invoice->invoice_number }}
                            </a>
                        </td>
                        <td>
                            <a href="{{ route('clients.show', $invoice->client) }}" style="color: var(--dark-text); text-decoration: none;">
                                {{ $invoice->client->name }}
                            </a>
                        </td>
                        <td style="font-weight: 600;">{{ $invoice->formatted_amount }}</td>
                        <td>
                            @if($invoice->payment_type === 'dp')
                                <div style="min-width: 120px;">
                                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                                        <span class="badge badge-info" style="font-size: 0.7rem;">DP</span>
                                        <span style="font-size: 0.75rem; color: var(--dark-muted);">{{ $invoice->payment_progress }}%</span>
                                    </div>
                                    <div style="background: var(--dark-bg); border-radius: 0.5rem; height: 6px; overflow: hidden;">
                                        <div style="background: linear-gradient(90deg, var(--primary), var(--secondary)); height: 100%; width: {{ $invoice->payment_progress }}%; transition: width 0.3s ease;"></div>
                                    </div>
                                </div>
                            @else
                                <span class="badge badge-secondary" style="font-size: 0.7rem;">Full</span>
                            @endif
                        </td>
                        <td>{{ $invoice->due_date->format('d M Y') }}</td>
                        <td>
                            <span class="badge badge-{{ $invoice->status_color }}">
                                {{ ucfirst($invoice->status) }}
                                @if($invoice->isOverdue() && $invoice->status != 'overdue')
                                    (Late)
                                @endif
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-secondary btn-icon" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($invoice->status != 'paid')
                                    <form action="{{ route('invoices.mark-paid', $invoice) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success btn-icon" title="Tandai Lunas">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    <a href="{{ route('invoices.wa-reminder', $invoice) }}" target="_blank" class="btn btn-sm btn-whatsapp btn-icon" title="Magic WA - Tagih">
                                        <i class="fab fa-whatsapp"></i>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fas fa-file-invoice"></i>
                                <h3>Belum ada invoice</h3>
                                <p>Buat invoice pertama untuk klien Anda.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($invoices->hasPages())
        <div class="pagination">
            {{ $invoices->links() }}
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('searchInput').addEventListener('input', debounce(filterData, 500));
    document.getElementById('statusFilter').addEventListener('change', filterData);

    function filterData() {
        const search = document.getElementById('searchInput').value;
        const status = document.getElementById('statusFilter').value;
        let url = '{{ route('invoices.index') }}?';
        if (search) url += 'search=' + encodeURIComponent(search) + '&';
        if (status) url += 'status=' + status;
        window.location.href = url;
    }

    function debounce(func, wait) {
        let timeout;
        return function(...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    }
</script>
@endsection
