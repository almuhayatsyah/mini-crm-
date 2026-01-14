@extends('layouts.app')

@section('title', 'Pengeluaran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Pengeluaran</h1>
        <p class="page-subtitle">Catat semua pengeluaran operasional bisnis.</p>
    </div>
    <div class="action-buttons">
        <div class="dropdown">
            <button class="btn btn-secondary dropdown-toggle" onclick="toggleDropdown(this)">
                <i class="fas fa-download"></i> Export
            </button>
            <div class="dropdown-menu">
                <a href="{{ route('export.expenses.excel') }}{{ request('category') ? '?category=' . request('category') : '' }}" class="dropdown-item">
                    <i class="fas fa-file-excel" style="color: #10b981;"></i> Export Excel
                </a>
                <a href="{{ route('export.expenses.pdf') }}{{ request('category') ? '?category=' . request('category') : '' }}" class="dropdown-item">
                    <i class="fas fa-file-pdf" style="color: #ef4444;"></i> Export PDF
                </a>
            </div>
        </div>
        <a href="{{ route('expenses.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Pengeluaran
        </a>
    </div>
</div>

<!-- Stats -->
<div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-wallet"></i>
        </div>
        <div class="stat-value">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</div>
        <div class="stat-label">Total Pengeluaran</div>
    </div>
    @foreach($categoryBreakdown as $cat => $total)
        <div class="stat-card">
            <div class="stat-value" style="font-size: 1.25rem;">Rp {{ number_format($total, 0, ',', '.') }}</div>
            <div class="stat-label">{{ ucfirst($cat) }}</div>
        </div>
    @endforeach
</div>

<!-- Filter Bar -->
<div class="filter-bar">
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" class="form-control" placeholder="Cari deskripsi..." 
               id="searchInput" value="{{ request('search') }}">
    </div>
    <select class="form-control" id="categoryFilter">
        <option value="">Semua Kategori</option>
        <option value="server" {{ request('category') == 'server' ? 'selected' : '' }}>Server/Hosting</option>
        <option value="domain" {{ request('category') == 'domain' ? 'selected' : '' }}>Domain</option>
        <option value="tools" {{ request('category') == 'tools' ? 'selected' : '' }}>Tools/Software</option>
        <option value="ads" {{ request('category') == 'ads' ? 'selected' : '' }}>Advertising</option>
        <option value="operational" {{ request('category') == 'operational' ? 'selected' : '' }}>Operational</option>
    </select>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Deskripsi</th>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $expense)
                    <tr>
                        <td>{{ $expense->expense_date->format('d M Y') }}</td>
                        <td>{{ $expense->description }}</td>
                        <td>
                            <span class="badge badge-{{ $expense->category_color }}">{{ $expense->category_label }}</span>
                        </td>
                        <td style="font-weight: 600; color: var(--danger);">{{ $expense->formatted_amount }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-sm btn-primary btn-icon" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('expenses.destroy', $expense) }}" method="POST" onsubmit="return confirm('Yakin hapus?')" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger btn-icon" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fas fa-wallet"></i>
                                <h3>Belum ada pengeluaran</h3>
                                <p>Catat pengeluaran bisnis Anda.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($expenses->hasPages())
        <div class="pagination">
            {{ $expenses->links() }}
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('searchInput').addEventListener('input', debounce(filterData, 500));
    document.getElementById('categoryFilter').addEventListener('change', filterData);

    function filterData() {
        const search = document.getElementById('searchInput').value;
        const category = document.getElementById('categoryFilter').value;
        let url = '{{ route('expenses.index') }}?';
        if (search) url += 'search=' + encodeURIComponent(search) + '&';
        if (category) url += 'category=' + category;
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
