@extends('layouts.app')

@section('title', 'Tiket Support')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Tiket Support</h1>
        <p class="page-subtitle">Kelola dan tracking keluhan klien.</p>
    </div>
    <div class="action-buttons">
        <div class="dropdown">
            <button class="btn btn-secondary dropdown-toggle" onclick="toggleDropdown(this)">
                <i class="fas fa-download"></i> Export
            </button>
            <div class="dropdown-menu">
                <a href="{{ route('export.tickets.excel') }}{{ request('status') ? '?status=' . request('status') : '' }}" class="dropdown-item">
                    <i class="fas fa-file-excel" style="color: #10b981;"></i> Export Excel
                </a>
                <a href="{{ route('export.tickets.pdf') }}{{ request('status') ? '?status=' . request('status') : '' }}" class="dropdown-item">
                    <i class="fas fa-file-pdf" style="color: #ef4444;"></i> Export PDF
                </a>
            </div>
        </div>
        <a href="{{ route('tickets.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Buat Tiket
        </a>
    </div>
</div>

<!-- Stats -->
<div class="stats-grid" style="grid-template-columns: repeat(3, 1fr);">
    <div class="stat-card danger">
        <div class="stat-icon danger">
            <i class="fas fa-exclamation-circle"></i>
        </div>
        <div class="stat-value">{{ $openCount }}</div>
        <div class="stat-label">Open</div>
    </div>
    <div class="stat-card warning">
        <div class="stat-icon warning">
            <i class="fas fa-spinner"></i>
        </div>
        <div class="stat-value">{{ $inProgressCount }}</div>
        <div class="stat-label">In Progress</div>
    </div>
    <div class="stat-card success">
        <div class="stat-icon success">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-value">{{ $closedCount }}</div>
        <div class="stat-label">Closed</div>
    </div>
</div>

<!-- Filter Bar -->
<div class="filter-bar">
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" class="form-control" placeholder="Cari subject atau klien..." 
               id="searchInput" value="{{ request('search') }}">
    </div>
    <select class="form-control" id="statusFilter">
        <option value="">Semua Status</option>
        <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
        <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
    </select>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Klien</th>
                    <th>Subject</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $ticket)
                    <tr>
                        <td>
                            <a href="{{ route('clients.show', $ticket->client) }}" style="color: var(--primary); text-decoration: none;">
                                {{ $ticket->client->name }}
                            </a>
                        </td>
                        <td>
                            <a href="{{ route('tickets.show', $ticket) }}" style="color: var(--dark-text); text-decoration: none; font-weight: 500;">
                                {{ $ticket->subject }}
                            </a>
                        </td>
                        <td>
                            <span class="badge badge-{{ $ticket->status_color }}">{{ $ticket->status_label }}</span>
                        </td>
                        <td>{{ $ticket->created_at->diffForHumans() }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-sm btn-secondary btn-icon" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($ticket->status != 'closed')
                                    <form action="{{ route('tickets.resolve', $ticket) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success btn-icon" title="Selesaikan">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ $ticket->client->whatsapp_link }}" target="_blank" class="btn btn-sm btn-whatsapp btn-icon" title="WhatsApp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fas fa-headset"></i>
                                <h3>Belum ada tiket</h3>
                                <p>Keren! Tidak ada keluhan dari klien 🎉</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($tickets->hasPages())
        <div class="pagination">
            {{ $tickets->links() }}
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
        let url = '{{ route('tickets.index') }}?';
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
