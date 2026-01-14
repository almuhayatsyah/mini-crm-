@extends('layouts.app')

@section('title', 'Detail Klien - ' . $client->name)

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $client->name }}</h1>
        <p class="page-subtitle">{{ $client->business_name ?? 'Tanpa nama bisnis' }}</p>
    </div>
    <div class="action-buttons">
        <a href="{{ $client->whatsapp_link }}" target="_blank" class="btn btn-whatsapp">
            <i class="fab fa-whatsapp"></i> Chat WhatsApp
        </a>
        <a href="{{ route('clients.edit', $client) }}" class="btn btn-primary">
            <i class="fas fa-edit"></i> Edit
        </a>
        <form action="{{ route('clients.destroy', $client) }}" method="POST" onsubmit="return confirm('Yakin hapus klien ini?')" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> Hapus
            </button>
        </form>
    </div>
</div>

<div class="grid-3">
    <!-- Client Info -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-user" style="margin-right: 0.5rem;"></i>Informasi Klien</h3>
            @if($client->status == 'active')
                <span class="badge badge-success">Active</span>
            @elseif($client->status == 'lead')
                <span class="badge badge-info">Lead</span>
            @else
                <span class="badge badge-secondary">Churn</span>
            @endif
        </div>
        <div class="detail-list">
            <div class="detail-item">
                <span class="detail-label">Nama</span>
                <span class="detail-value">{{ $client->name }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Bisnis</span>
                <span class="detail-value">{{ $client->business_name ?? '-' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Telepon</span>
                <span class="detail-value">
                    <a href="{{ $client->whatsapp_link }}" target="_blank" style="color: #25D366;">
                        <i class="fab fa-whatsapp"></i> {{ $client->phone }}
                    </a>
                </span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Alamat</span>
                <span class="detail-value">{{ $client->address ?? '-' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Bergabung</span>
                <span class="detail-value">{{ $client->created_at->format('d M Y') }}</span>
            </div>
        </div>

        @if($client->notes)
            <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--dark-border);">
                <p style="color: var(--dark-muted); font-size: 0.8rem; margin-bottom: 0.5rem;">Catatan AI:</p>
                <p style="font-size: 0.9rem; line-height: 1.6;">{{ $client->notes }}</p>
            </div>
        @endif
    </div>

    <!-- AI Welcome Message -->
    <div class="card" style="grid-column: span 2;">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-robot" style="margin-right: 0.5rem; color: var(--primary);"></i>AI Welcome Message</h3>
            <button class="btn btn-sm btn-primary" onclick="generateNewMessage()">
                <i class="fas fa-sync-alt"></i> Generate Baru
            </button>
        </div>

        @if($latestAiLog)
            <div class="ai-message-box" style="margin-bottom: 0;">
                <div class="ai-message-content" id="aiMessage">{{ $latestAiLog->generated_message }}</div>
                <div class="ai-message-actions">
                    <button class="btn btn-whatsapp" onclick="openWhatsApp()">
                        <i class="fab fa-whatsapp"></i> Kirim via WhatsApp
                    </button>
                    <button class="btn btn-secondary" onclick="copyMessage()">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>
                <p style="color: var(--dark-muted); font-size: 0.75rem; margin-top: 1rem;">
                    Generated: {{ $latestAiLog->created_at->format('d M Y H:i') }} • Tokens: {{ $latestAiLog->tokens_used }}
                </p>
            </div>
        @else
            <div class="empty-state" id="emptyMessage">
                <i class="fas fa-robot"></i>
                <h3>Belum ada pesan AI</h3>
                <p>Klik "Generate Baru" untuk membuat pesan welcome yang dipersonalisasi.</p>
            </div>
            <div class="ai-message-box" id="generatedMessageBox" style="display: none; margin-bottom: 0;">
                <div class="ai-message-content" id="aiMessage"></div>
                <div class="ai-message-actions">
                    <button class="btn btn-whatsapp" onclick="openWhatsApp()">
                        <i class="fab fa-whatsapp"></i> Kirim via WhatsApp
                    </button>
                    <button class="btn btn-secondary" onclick="copyMessage()">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Tabs for related data -->
<div class="card">
    <div class="tabs">
        <a href="#subscriptions" class="tab active" onclick="showTab('subscriptions', this)">
            <i class="fas fa-server"></i> Aset Teknis ({{ $client->subscriptions->count() }})
        </a>
        <a href="#invoices" class="tab" onclick="showTab('invoices', this)">
            <i class="fas fa-file-invoice"></i> Invoice ({{ $client->invoices->count() }})
        </a>
        <a href="#tickets" class="tab" onclick="showTab('tickets', this)">
            <i class="fas fa-headset"></i> Tiket ({{ $client->tickets->count() }})
        </a>
    </div>

    <!-- Subscriptions Tab -->
    <div id="subscriptions" class="tab-content">
        @if($client->subscriptions->count() > 0)
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Domain</th>
                            <th>Hosting</th>
                            <th>Expired</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($client->subscriptions as $sub)
                            <tr>
                                <td>{{ $sub->service->name ?? '-' }}</td>
                                <td>{{ $sub->domain ?? '-' }}</td>
                                <td>{{ $sub->hosting_provider ?? '-' }}</td>
                                <td>
                                    @if($sub->expired_at)
                                        <span class="badge badge-{{ $sub->expiry_status['color'] }}">
                                            {{ $sub->expired_at->format('d M Y') }}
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
                                    <a href="{{ route('subscriptions.show', $sub) }}" class="btn btn-sm btn-secondary">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-server"></i>
                <p>Belum ada subscription untuk klien ini.</p>
                <a href="{{ route('subscriptions.create') }}?client_id={{ $client->id }}" class="btn btn-primary" style="margin-top: 1rem;">
                    <i class="fas fa-plus"></i> Tambah Subscription
                </a>
            </div>
        @endif
    </div>

    <!-- Invoices Tab -->
    <div id="invoices" class="tab-content" style="display: none;">
        @if($client->invoices->count() > 0)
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
                        @foreach($client->invoices as $inv)
                            <tr>
                                <td>{{ $inv->invoice_number }}</td>
                                <td>{{ $inv->formatted_amount }}</td>
                                <td>{{ $inv->due_date->format('d M Y') }}</td>
                                <td>
                                    <span class="badge badge-{{ $inv->status_color }}">{{ ucfirst($inv->status) }}</span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('invoices.show', $inv) }}" class="btn btn-sm btn-secondary">Detail</a>
                                        @if($inv->status != 'paid')
                                            <a href="{{ route('invoices.wa-reminder', $inv) }}" target="_blank" class="btn btn-sm btn-whatsapp">
                                                <i class="fab fa-whatsapp"></i> Tagih
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-file-invoice"></i>
                <p>Belum ada invoice untuk klien ini.</p>
                <a href="{{ route('invoices.create') }}?client_id={{ $client->id }}" class="btn btn-primary" style="margin-top: 1rem;">
                    <i class="fas fa-plus"></i> Buat Invoice
                </a>
            </div>
        @endif
    </div>

    <!-- Tickets Tab -->
    <div id="tickets" class="tab-content" style="display: none;">
        @if($client->tickets->count() > 0)
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($client->tickets as $ticket)
                            <tr>
                                <td>{{ $ticket->subject }}</td>
                                <td>
                                    <span class="badge badge-{{ $ticket->status_color }}">{{ $ticket->status_label }}</span>
                                </td>
                                <td>{{ $ticket->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-sm btn-secondary">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-headset"></i>
                <p>Belum ada tiket untuk klien ini.</p>
                <a href="{{ route('tickets.create') }}?client_id={{ $client->id }}" class="btn btn-primary" style="margin-top: 1rem;">
                    <i class="fas fa-plus"></i> Buat Tiket
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    let currentMessage = '{{ $latestAiLog ? addslashes($latestAiLog->generated_message) : '' }}';

    function showTab(tabId, element) {
        document.querySelectorAll('.tab-content').forEach(t => t.style.display = 'none');
        document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
        document.getElementById(tabId).style.display = 'block';
        element.classList.add('active');
    }

    function generateNewMessage() {
        const btn = event.target;
        btn.innerHTML = '<span class="spinner"></span> Generating...';
        btn.disabled = true;

        fetch('{{ route('clients.generate-welcome', $client) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                currentMessage = data.message;
                document.getElementById('aiMessage').textContent = data.message;
                
                const emptyEl = document.getElementById('emptyMessage');
                if (emptyEl) emptyEl.style.display = 'none';
                
                const msgBox = document.getElementById('generatedMessageBox');
                if (msgBox) msgBox.style.display = 'block';
            } else {
                alert('Gagal generate: ' + data.message);
            }
        })
        .catch(err => {
            alert('Error: ' + err.message);
        })
        .finally(() => {
            btn.innerHTML = '<i class="fas fa-sync-alt"></i> Generate Baru';
            btn.disabled = false;
        });
    }

    function copyMessage() {
        navigator.clipboard.writeText(currentMessage).then(() => {
            alert('Pesan berhasil dicopy!');
        });
    }

    function openWhatsApp() {
        const phone = '{{ $client->phone }}';
        const url = 'https://wa.me/' + phone + '?text=' + encodeURIComponent(currentMessage);
        window.open(url, '_blank');
    }
</script>
@endsection
