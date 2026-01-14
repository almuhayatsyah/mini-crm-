@extends('layouts.app')

@section('title', 'Invoice ' . $invoice->invoice_number)

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $invoice->invoice_number }}</h1>
        <p class="page-subtitle">{{ $invoice->client->name }} - {{ $invoice->client->business_name ?? '' }}</p>
    </div>
    <div class="action-buttons">
        <a href="{{ route('export.invoice.pdf', $invoice) }}" class="btn btn-secondary">
            <i class="fas fa-file-pdf"></i> Download PDF
        </a>
        @if($invoice->status != 'paid')
            <a href="{{ route('invoices.wa-reminder', $invoice) }}" target="_blank" class="btn btn-whatsapp">
                <i class="fab fa-whatsapp"></i> Magic WA - Tagih Bayar
            </a>
            <form action="{{ route('invoices.mark-paid', $invoice) }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check"></i> Tandai Lunas
                </button>
            </form>
        @endif
        <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-primary">
            <i class="fas fa-edit"></i> Edit
        </a>
        <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" onsubmit="return confirm('Yakin hapus?')" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> Hapus
            </button>
        </form>
    </div>
</div>

@if($invoice->isOverdue())
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i>
        <strong>Invoice Overdue!</strong> Jatuh tempo sudah lewat {{ $invoice->due_date->diffForHumans() }}.
    </div>
@endif

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-file-invoice" style="margin-right: 0.5rem;"></i>Detail Invoice</h3>
            <span class="badge badge-{{ $invoice->status_color }}" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                {{ ucfirst($invoice->status) }}
            </span>
        </div>
        <div class="detail-list">
            <div class="detail-item">
                <span class="detail-label">No. Invoice</span>
                <span class="detail-value">{{ $invoice->invoice_number }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Klien</span>
                <span class="detail-value">
                    <a href="{{ route('clients.show', $invoice->client) }}" style="color: var(--primary);">
                        {{ $invoice->client->name }}
                    </a>
                </span>
            </div>
            
            <!-- Payment Type & Amount -->
            <div class="detail-item">
                <span class="detail-label">Tipe Pembayaran</span>
                <span class="detail-value">
                    @if($invoice->payment_type === 'dp')
                        <span class="badge badge-info">Dengan DP</span>
                    @else
                        <span class="badge badge-secondary">Pembayaran Penuh</span>
                    @endif
                </span>
            </div>
            
            <div class="detail-item">
                <span class="detail-label">Total Tagihan</span>
                <span class="detail-value" style="font-size: 1.25rem; color: var(--primary);">{{ $invoice->formatted_amount }}</span>
            </div>

            @if($invoice->payment_type === 'dp')
                <!-- DP Details -->
                <div class="detail-item">
                    <span class="detail-label">Jumlah DP</span>
                    <span class="detail-value" style="color: var(--warning);">
                        {{ $invoice->formatted_dp_amount }}
                        @if($invoice->isDpPaid())
                            <i class="fas fa-check-circle" style="color: var(--success); margin-left: 0.5rem;"></i>
                        @endif
                    </span>
                </div>
                
                <div class="detail-item">
                    <span class="detail-label">Sisa Pembayaran</span>
                    <span class="detail-value" style="color: var(--danger);">
                        {{ $invoice->formatted_remaining_amount }}
                        @if($invoice->status === 'paid')
                            <i class="fas fa-check-circle" style="color: var(--success); margin-left: 0.5rem;"></i>
                        @endif
                    </span>
                </div>

                <!-- Payment Progress -->
                <div class="detail-item" style="flex-direction: column; align-items: flex-start; gap: 0.5rem;">
                    <span class="detail-label">Progress Pembayaran</span>
                    <div style="width: 100%;">
                        <div style="background: var(--dark-bg); border-radius: 1rem; height: 24px; overflow: hidden; position: relative;">
                            <div style="background: linear-gradient(90deg, var(--primary), var(--secondary)); height: 100%; width: {{ $invoice->payment_progress }}%; transition: width 0.3s ease; display: flex; align-items: center; justify-content: center;">
                                <span style="color: white; font-size: 0.75rem; font-weight: 600;">{{ $invoice->payment_progress }}%</span>
                            </div>
                        </div>
                        <p style="font-size: 0.75rem; color: var(--dark-muted); margin-top: 0.25rem;">{{ $invoice->payment_status_text }}</p>
                    </div>
                </div>

                @if($invoice->dp_paid_at)
                <div class="detail-item">
                    <span class="detail-label">DP Dibayar Pada</span>
                    <span class="detail-value" style="color: var(--success);">{{ $invoice->dp_paid_at->format('d M Y') }}</span>
                </div>
                @endif
            @endif

            <div class="detail-item">
                <span class="detail-label">Jatuh Tempo</span>
                <span class="detail-value">{{ $invoice->due_date->format('d M Y') }}</span>
            </div>
            
            @if($invoice->paid_at)
            <div class="detail-item">
                <span class="detail-label">Lunas Pada</span>
                <span class="detail-value" style="color: var(--success);">{{ $invoice->paid_at->format('d M Y') }}</span>
            </div>
            @endif
            
            @if($invoice->subscription)
            <div class="detail-item">
                <span class="detail-label">Subscription</span>
                <span class="detail-value">
                    <a href="{{ route('subscriptions.show', $invoice->subscription) }}" style="color: var(--primary);">
                        {{ $invoice->subscription->domain ?? $invoice->subscription->service->name ?? 'View' }}
                    </a>
                </span>
            </div>
            @endif
            
            <div class="detail-item">
                <span class="detail-label">Dibuat</span>
                <span class="detail-value">{{ $invoice->created_at->format('d M Y H:i') }}</span>
            </div>
        </div>

        <!-- Payment Actions for DP -->
        @if($invoice->payment_type === 'dp' && $invoice->status !== 'paid')
            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--dark-border);">
                <p style="color: var(--dark-muted); font-size: 0.875rem; margin-bottom: 1rem;">
                    <i class="fas fa-hand-holding-usd" style="margin-right: 0.5rem;"></i>Aksi Pembayaran
                </p>
                
                @if(!$invoice->isDpPaid())
                    <form action="{{ route('invoices.mark-dp-paid', $invoice) }}" method="POST" style="margin-bottom: 0.5rem;">
                        @csrf
                        <button type="submit" class="btn btn-warning" style="width: 100%;">
                            <i class="fas fa-check"></i> Tandai DP Lunas
                        </button>
                    </form>
                @elseif($invoice->status === 'partial')
                    <form action="{{ route('invoices.mark-remaining-paid', $invoice) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success" style="width: 100%;">
                            <i class="fas fa-check-double"></i> Tandai Sisa Lunas
                        </button>
                    </form>
                @endif
            </div>
        @endif
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-user" style="margin-right: 0.5rem;"></i>Info Klien</h3>
        </div>
        <div class="detail-list">
            <div class="detail-item">
                <span class="detail-label">Nama</span>
                <span class="detail-value">{{ $invoice->client->name }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Bisnis</span>
                <span class="detail-value">{{ $invoice->client->business_name ?? '-' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">WhatsApp</span>
                <span class="detail-value">
                    <a href="{{ $invoice->client->whatsapp_link }}" target="_blank" style="color: #25D366;">
                        <i class="fab fa-whatsapp"></i> {{ $invoice->client->phone }}
                    </a>
                </span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Alamat</span>
                <span class="detail-value">{{ $invoice->client->address ?? '-' }}</span>
            </div>
        </div>

        @if($invoice->status != 'paid')
        <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--dark-border);">
            <p style="color: var(--dark-muted); font-size: 0.875rem; margin-bottom: 1rem;">
                <i class="fas fa-magic" style="margin-right: 0.5rem;"></i>Quick Actions
            </p>
            <a href="{{ route('invoices.wa-reminder', $invoice) }}" target="_blank" class="btn btn-whatsapp" style="width: 100%;">
                <i class="fab fa-whatsapp"></i> Kirim Reminder via WhatsApp
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
