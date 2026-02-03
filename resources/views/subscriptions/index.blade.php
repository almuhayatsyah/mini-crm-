@extends('layouts.app')

@section('title', 'Project & Layanan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Project & Layanan</h1>
        <p class="page-subtitle">Kelola project aktif dan layanan berlangganan klien.</p>
    </div>
    <div class="action-buttons">
        <div class="dropdown">
            <button class="btn btn-secondary dropdown-toggle" onclick="toggleDropdown(this)">
                <i class="fas fa-download"></i> Export
            </button>
            <div class="dropdown-menu">
                <a href="{{ route('export.subscriptions.excel') }}" class="dropdown-item">
                    <i class="fas fa-file-excel" style="color: #10b981;"></i> Export Excel
                </a>
                <a href="{{ route('export.subscriptions.pdf') }}" class="dropdown-item">
                    <i class="fas fa-file-pdf" style="color: #ef4444;"></i> Export PDF
                </a>
            </div>
        </div>
        <a href="{{ route('subscriptions.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Project/Layanan
        </a>
    </div>
</div>

@if($expiringSoonCount > 0)
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle"></i>
        <strong>Perhatian!</strong> Ada {{ $expiringSoonCount }} project/layanan yang akan berakhir dalam 30 hari.
        <a href="{{ route('subscriptions.index', ['expiring_soon' => 1]) }}" style="color: inherit; text-decoration: underline; margin-left: 0.5rem;">Lihat</a>
    </div>
@endif

<!-- Filter Bar -->
<div class="filter-bar">
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" class="form-control" placeholder="Cari layanan atau klien..." 
               id="searchInput" value="{{ request('search') }}">
    </div>
    <select class="form-control" id="statusFilter">
        <option value="">Semua Status</option>
        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
        <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
    </select>
    <label style="display: flex; align-items: center; gap: 0.5rem; color: var(--dark-muted);">
        <input type="checkbox" id="expiringOnly" {{ request('expiring_soon') ? 'checked' : '' }}>
        Expiring Soon Only
    </label>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Klien</th>
                    <th>Layanan</th>
                    <th>Detail Project</th>
                    <th>Platform</th>
                    <th>Expired</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subscriptions as $sub)
                    <tr>
                        <td>
                            <a href="{{ route('clients.show', $sub->client) }}" style="color: var(--primary); text-decoration: none;">
                                {{ $sub->client->name }}
                            </a>
                        </td>
                        <td>{{ $sub->service->name ?? '-' }}</td>
                        <td>
                            @if($sub->domain)
                                <a href="https://{{ $sub->domain }}" target="_blank" style="color: var(--accent); text-decoration: none;">
                                    {{ $sub->domain }} <i class="fas fa-external-link-alt" style="font-size: 0.7rem;"></i>
                                </a>
                            @else
                                <span style="color: var(--text-muted); font-style: italic; font-size: 0.9rem;">
                                    {{ $sub->service->formatted_category }}
                                </span>
                            @endif
                        </td>
                        <td>{{ $sub->hosting_provider ?? '-' }}</td>
                        <td>
                            @if($sub->expired_at)
                                <span class="badge badge-{{ $sub->expiry_status['color'] }}">
                                    {{ $sub->expiry_status['text'] }}
                                </span>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-{{ $sub->status == 'active' ? 'success' : ($sub->status == 'expired' ? 'danger' : 'warning') }}">
                                {{ ucfirst($sub->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('subscriptions.show', $sub) }}" class="btn btn-sm btn-secondary btn-icon" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('subscriptions.edit', $sub) }}" class="btn btn-sm btn-primary btn-icon" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($sub->repo_link)
                                    <a href="{{ $sub->repo_link }}" target="_blank" class="btn btn-sm btn-secondary btn-icon" title="Repository">
                                        <i class="fab fa-github"></i>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fas fa-server"></i>
                                <h3>Belum ada subscription</h3>
                                <p>Mulai tambahkan subscription untuk klien.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($subscriptions->hasPages())
        <div class="pagination">
            {{ $subscriptions->links() }}
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('searchInput').addEventListener('input', debounce(filterData, 500));
    document.getElementById('statusFilter').addEventListener('change', filterData);
    document.getElementById('expiringOnly').addEventListener('change', filterData);

    function filterData() {
        const search = document.getElementById('searchInput').value;
        const status = document.getElementById('statusFilter').value;
        const expiring = document.getElementById('expiringOnly').checked;
        let url = '{{ route('subscriptions.index') }}?';
        if (search) url += 'search=' + encodeURIComponent(search) + '&';
        if (status) url += 'status=' + status + '&';
        if (expiring) url += 'expiring_soon=1';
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
