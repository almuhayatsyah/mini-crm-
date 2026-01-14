@extends('layouts.app')

@section('title', 'Data Klien')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Data Klien</h1>
        <p class="page-subtitle">Kelola semua data klien dan profil bisnis mereka.</p>
    </div>
    <div class="action-buttons">
        <div class="dropdown">
            <button class="btn btn-secondary dropdown-toggle" onclick="toggleDropdown(this)">
                <i class="fas fa-download"></i> Export
            </button>
            <div class="dropdown-menu">
                <a href="{{ route('export.clients.excel') }}" class="dropdown-item">
                    <i class="fas fa-file-excel" style="color: #10b981;"></i> Export Excel
                </a>
                <a href="{{ route('export.clients.pdf') }}" class="dropdown-item">
                    <i class="fas fa-file-pdf" style="color: #ef4444;"></i> Export PDF
                </a>
            </div>
        </div>
        <a href="{{ route('clients.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Klien
        </a>
    </div>
</div>

<!-- Filter Bar -->
<div class="filter-bar">
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" class="form-control" placeholder="Cari nama, bisnis, atau telepon..." 
               id="searchInput" value="{{ request('search') }}">
    </div>
    <select class="form-control" id="statusFilter">
        <option value="">Semua Status</option>
        <option value="lead" {{ request('status') == 'lead' ? 'selected' : '' }}>Lead</option>
        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
        <option value="churn" {{ request('status') == 'churn' ? 'selected' : '' }}>Churn</option>
    </select>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Bisnis</th>
                    <th>Telepon</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clients as $client)
                    <tr>
                        <td>
                            <a href="{{ route('clients.show', $client) }}" style="color: var(--primary); text-decoration: none; font-weight: 500;">
                                {{ $client->name }}
                            </a>
                        </td>
                        <td>{{ $client->business_name ?? '-' }}</td>
                        <td>
                            <a href="{{ $client->whatsapp_link }}" target="_blank" style="color: #25D366; text-decoration: none;">
                                <i class="fab fa-whatsapp"></i> {{ $client->phone }}
                            </a>
                        </td>
                        <td>
                            @if($client->status == 'active')
                                <span class="badge badge-success">Active</span>
                            @elseif($client->status == 'lead')
                                <span class="badge badge-info">Lead</span>
                            @else
                                <span class="badge badge-secondary">Churn</span>
                            @endif
                        </td>
                        <td>{{ $client->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('clients.show', $client) }}" class="btn btn-sm btn-secondary btn-icon" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-primary btn-icon" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ $client->whatsapp_link }}" target="_blank" class="btn btn-sm btn-whatsapp btn-icon" title="WhatsApp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fas fa-users"></i>
                                <h3>Belum ada klien</h3>
                                <p>Mulai tambahkan klien pertama Anda!</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($clients->hasPages())
        <div class="pagination">
            {{ $clients->links() }}
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('searchInput').addEventListener('input', debounce(function(e) {
        filterData();
    }, 500));

    document.getElementById('statusFilter').addEventListener('change', function() {
        filterData();
    });

    function filterData() {
        const search = document.getElementById('searchInput').value;
        const status = document.getElementById('statusFilter').value;
        let url = '{{ route('clients.index') }}?';
        if (search) url += 'search=' + encodeURIComponent(search) + '&';
        if (status) url += 'status=' + status;
        window.location.href = url;
    }

    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
</script>
@endsection
