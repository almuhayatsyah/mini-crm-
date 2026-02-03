@extends('layouts.app')

@section('title', 'Detail Project/Layanan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $subscription->service->name }}</h1>
        <p class="page-subtitle">{{ $subscription->client->name }}{{ $subscription->domain ? ' - ' . $subscription->domain : '' }}</p>
    </div>
    <div class="action-buttons">
        <a href="{{ route('subscriptions.edit', $subscription) }}" class="btn btn-primary">
            <i class="fas fa-edit"></i> Edit
        </a>
        <form action="{{ route('subscriptions.destroy', $subscription) }}" method="POST" onsubmit="return confirm('Yakin hapus?')" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> Hapus
            </button>
        </form>
    </div>
</div>

@if($subscription->isDomainExpiringSoon())
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle"></i>
        <strong>Project akan berakhir!</strong> Tersisa {{ $subscription->days_until_expiry }} hari lagi ({{ $subscription->expired_at->format('d M Y') }}).
    </div>
@endif

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-info-circle" style="margin-right: 0.5rem;"></i>Informasi Project</h3>
            <span class="badge badge-{{ $subscription->status == 'active' ? 'success' : ($subscription->status == 'expired' ? 'danger' : 'warning') }}">
                {{ ucfirst($subscription->status) }}
            </span>
        </div>
        <div class="detail-list">
            <div class="detail-item">
                <span class="detail-label">Klien</span>
                <span class="detail-value">
                    <a href="{{ route('clients.show', $subscription->client) }}" style="color: var(--primary);">
                        {{ $subscription->client->name }}
                    </a>
                </span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Layanan</span>
                <span class="detail-value">{{ $subscription->service->name ?? '-' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Harga</span>
                <span class="detail-value">{{ $subscription->service->formatted_price ?? '-' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Tanggal Mulai</span>
                <span class="detail-value">{{ $subscription->start_date ? $subscription->start_date->format('d M Y') : '-' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Expired At</span>
                <span class="detail-value">
                    @if($subscription->expired_at)
                        <span class="badge badge-{{ $subscription->expiry_status['color'] }}">
                            {{ $subscription->expired_at->format('d M Y') }} ({{ $subscription->expiry_status['text'] }})
                        </span>
                    @else
                        -
                    @endif
                </span>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-info-circle" style="margin-right: 0.5rem;"></i>Detail Project (Opsional)</h3>
        </div>
        <div class="detail-list">
            <div class="detail-item">
                <span class="detail-label">Domain / URL</span>
                <span class="detail-value">
                    @if($subscription->domain)
                        <a href="https://{{ $subscription->domain }}" target="_blank" style="color: var(--accent);">
                            {{ $subscription->domain }} <i class="fas fa-external-link-alt" style="font-size: 0.7rem;"></i>
                        </a>
                    @else
                        -
                    @endif
                </span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Platform</span>
                <span class="detail-value">{{ $subscription->hosting_provider ?? '-' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Project Files</span>
                <span class="detail-value">
                    @if($subscription->repo_link)
                        <a href="{{ $subscription->repo_link }}" target="_blank" style="color: var(--primary);">
                            <i class="fas fa-link"></i> View Files
                        </a>
                    @else
                        -
                    @endif
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Related Invoices -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-file-invoice" style="margin-right: 0.5rem;"></i>Invoice Terkait</h3>
        <a href="{{ route('invoices.create') }}?subscription_id={{ $subscription->id }}&client_id={{ $subscription->client_id }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus"></i> Buat Invoice
        </a>
    </div>
    @if($subscription->invoices->count() > 0)
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No. Invoice</th>
                        <th>Amount</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subscription->invoices as $inv)
                        <tr>
                            <td>{{ $inv->invoice_number }}</td>
                            <td>{{ $inv->formatted_amount }}</td>
                            <td>{{ $inv->due_date->format('d M Y') }}</td>
                            <td>
                                <span class="badge badge-{{ $inv->status_color }}">{{ ucfirst($inv->status) }}</span>
                            </td>
                            <td>
                                <a href="{{ route('invoices.show', $inv) }}" class="btn btn-sm btn-secondary">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-file-invoice"></i>
            <p>Belum ada invoice untuk subscription ini.</p>
        </div>
    @endif
</div>
@endsection
