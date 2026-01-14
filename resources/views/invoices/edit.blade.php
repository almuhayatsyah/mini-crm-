@extends('layouts.app')

@section('title', 'Edit Invoice')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Invoice</h1>
        <p class="page-subtitle">{{ $invoice->invoice_number }}</p>
    </div>
    <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 600px;">
    <form action="{{ route('invoices.update', $invoice) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label class="form-label">No. Invoice</label>
            <input type="text" class="form-control" value="{{ $invoice->invoice_number }}" disabled style="opacity: 0.6;">
        </div>

        <div class="form-group">
            <label class="form-label">Klien <span style="color: var(--danger);">*</span></label>
            <select name="client_id" class="form-control" required>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ old('client_id', $invoice->client_id) == $client->id ? 'selected' : '' }}>
                        {{ $client->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Subscription (Opsional)</label>
            <select name="subscription_id" class="form-control">
                <option value="">Tidak terkait subscription</option>
                @foreach($subscriptions as $sub)
                    <option value="{{ $sub->id }}" {{ old('subscription_id', $invoice->subscription_id) == $sub->id ? 'selected' : '' }}>
                        {{ $sub->client->name }} - {{ $sub->domain ?? 'No Domain' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Jumlah <span style="color: var(--danger);">*</span></label>
            <input type="number" name="amount" class="form-control" value="{{ old('amount', $invoice->amount) }}" required min="0">
        </div>

        <div class="form-group">
            <label class="form-label">Jatuh Tempo <span style="color: var(--danger);">*</span></label>
            <input type="date" name="due_date" class="form-control" value="{{ old('due_date', $invoice->due_date->format('Y-m-d')) }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="unpaid" {{ old('status', $invoice->status) == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                <option value="paid" {{ old('status', $invoice->status) == 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="overdue" {{ old('status', $invoice->status) == 'overdue' ? 'selected' : '' }}>Overdue</option>
            </select>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update
            </button>
            <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
