@extends('layouts.app')

@section('title', 'Detail Tiket')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $ticket->subject }}</h1>
        <p class="page-subtitle">{{ $ticket->client->name }} • {{ $ticket->created_at->format('d M Y H:i') }}</p>
    </div>
    <div class="action-buttons">
        @if($ticket->status != 'closed')
            @if($ticket->status == 'open')
                <form action="{{ route('tickets.update-status', $ticket) }}" method="POST" style="display: inline;">
                    @csrf
                    <input type="hidden" name="status" value="in_progress">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-play"></i> Start Progress
                    </button>
                </form>
            @endif
            <form action="{{ route('tickets.resolve', $ticket) }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check"></i> Mark Resolved
                </button>
            </form>
        @endif
        <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-primary">
            <i class="fas fa-edit"></i> Edit
        </a>
        <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" onsubmit="return confirm('Yakin hapus?')" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> Hapus
            </button>
        </form>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-ticket" style="margin-right: 0.5rem;"></i>Detail Tiket</h3>
            <span class="badge badge-{{ $ticket->status_color }}" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                {{ $ticket->status_label }}
            </span>
        </div>
        <div class="detail-list">
            <div class="detail-item">
                <span class="detail-label">Subject</span>
                <span class="detail-value">{{ $ticket->subject }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Klien</span>
                <span class="detail-value">
                    <a href="{{ route('clients.show', $ticket->client) }}" style="color: var(--primary);">
                        {{ $ticket->client->name }}
                    </a>
                </span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Dibuat</span>
                <span class="detail-value">{{ $ticket->created_at->format('d M Y H:i') }}</span>
            </div>
            @if($ticket->resolved_at)
            <div class="detail-item">
                <span class="detail-label">Diselesaikan</span>
                <span class="detail-value" style="color: var(--success);">
                    {{ $ticket->resolved_at->format('d M Y H:i') }}
                </span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Waktu Penyelesaian</span>
                <span class="detail-value">{{ $ticket->resolution_time }}</span>
            </div>
            @endif
        </div>

        @if($ticket->description)
            <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--dark-border);">
                <p style="color: var(--dark-muted); font-size: 0.8rem; margin-bottom: 0.5rem;">Deskripsi:</p>
                <p style="font-size: 0.9rem; line-height: 1.6; white-space: pre-wrap;">{{ $ticket->description }}</p>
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
                <span class="detail-value">{{ $ticket->client->name }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Bisnis</span>
                <span class="detail-value">{{ $ticket->client->business_name ?? '-' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">WhatsApp</span>
                <span class="detail-value">
                    <a href="{{ $ticket->client->whatsapp_link }}" target="_blank" style="color: #25D366;">
                        <i class="fab fa-whatsapp"></i> {{ $ticket->client->phone }}
                    </a>
                </span>
            </div>
        </div>

        <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--dark-border);">
            <a href="{{ $ticket->client->whatsapp_link }}" target="_blank" class="btn btn-whatsapp" style="width: 100%;">
                <i class="fab fa-whatsapp"></i> Hubungi Klien via WhatsApp
            </a>
        </div>
    </div>
</div>

<!-- Timeline -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-history" style="margin-right: 0.5rem;"></i>Timeline</h3>
    </div>
    <div style="padding: 1rem 0;">
        <div style="display: flex; gap: 1rem; margin-bottom: 1rem;">
            <div class="stat-icon success" style="width: 2rem; height: 2rem; font-size: 0.8rem; flex-shrink: 0;">
                <i class="fas fa-plus"></i>
            </div>
            <div>
                <p style="font-weight: 500;">Tiket dibuat</p>
                <p style="color: var(--dark-muted); font-size: 0.8rem;">{{ $ticket->created_at->format('d M Y H:i') }}</p>
            </div>
        </div>

        @if($ticket->status == 'in_progress' || $ticket->status == 'closed')
        <div style="display: flex; gap: 1rem; margin-bottom: 1rem;">
            <div class="stat-icon warning" style="width: 2rem; height: 2rem; font-size: 0.8rem; flex-shrink: 0;">
                <i class="fas fa-play"></i>
            </div>
            <div>
                <p style="font-weight: 500;">Mulai dikerjakan</p>
                <p style="color: var(--dark-muted); font-size: 0.8rem;">Status diubah ke In Progress</p>
            </div>
        </div>
        @endif

        @if($ticket->resolved_at)
        <div style="display: flex; gap: 1rem;">
            <div class="stat-icon success" style="width: 2rem; height: 2rem; font-size: 0.8rem; flex-shrink: 0;">
                <i class="fas fa-check"></i>
            </div>
            <div>
                <p style="font-weight: 500;">Tiket diselesaikan</p>
                <p style="color: var(--dark-muted); font-size: 0.8rem;">{{ $ticket->resolved_at->format('d M Y H:i') }}</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
