@extends('layouts.app')

@section('title', 'Buat Invoice')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Buat Invoice Baru</h1>
        <p class="page-subtitle">Nomor invoice akan di-generate otomatis.</p>
    </div>
    <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 600px;">
    <form action="{{ route('invoices.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label class="form-label">Klien <span style="color: var(--danger);">*</span></label>
            <select name="client_id" class="form-control" required>
                <option value="">Pilih Klien</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ old('client_id', request('client_id')) == $client->id ? 'selected' : '' }}>
                        {{ $client->name }} {{ $client->business_name ? '(' . $client->business_name . ')' : '' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Subscription (Opsional)</label>
            <select name="subscription_id" class="form-control">
                <option value="">Tidak terkait subscription</option>
                @foreach($subscriptions as $sub)
                    <option value="{{ $sub->id }}" {{ old('subscription_id', request('subscription_id')) == $sub->id ? 'selected' : '' }}>
                        {{ $sub->client->name }} - {{ $sub->domain ?? $sub->service->name ?? 'No Domain' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Jumlah Tagihan <span style="color: var(--danger);">*</span></label>
            <input type="number" name="amount" id="amount" class="form-control" value="{{ old('amount') }}" required min="0" step="1000" placeholder="500000">
            <p class="form-helper">Masukkan dalam Rupiah tanpa titik (contoh: 500000)</p>
        </div>

        <div class="form-group">
            <label class="form-label">Tipe Pembayaran <span style="color: var(--danger);">*</span></label>
            <select name="payment_type" id="payment_type" class="form-control" required>
                <option value="full" {{ old('payment_type') == 'full' ? 'selected' : '' }}>Pembayaran Penuh</option>
                <option value="dp" {{ old('payment_type') == 'dp' ? 'selected' : '' }}>Dengan DP (Down Payment)</option>
            </select>
            <p class="form-helper">Pilih "Dengan DP" jika pembayaran dilakukan bertahap</p>
        </div>

        <div id="dp-fields" style="display: none;">
            <div class="form-group">
                <label class="form-label">Jumlah DP <span style="color: var(--danger);">*</span></label>
                <input type="number" name="dp_amount" id="dp_amount" class="form-control" value="{{ old('dp_amount') }}" min="0" step="1000" placeholder="200000">
                <p class="form-helper">Jumlah uang muka yang harus dibayar terlebih dahulu</p>
            </div>

            <div class="form-group">
                <label class="form-label">Sisa Pembayaran</label>
                <input type="number" name="remaining_amount" id="remaining_amount" class="form-control" value="{{ old('remaining_amount') }}" readonly style="background: var(--dark-bg); cursor: not-allowed;">
                <p class="form-helper">Otomatis dihitung: Total - DP</p>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Jatuh Tempo <span style="color: var(--danger);">*</span></label>
            <input type="date" name="due_date" class="form-control" value="{{ old('due_date', date('Y-m-d', strtotime('+7 days'))) }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="unpaid" {{ old('status') == 'unpaid' ? 'selected' : '' }}>Unpaid (Belum Bayar)</option>
                <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Paid (Sudah Bayar)</option>
            </select>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Buat Invoice
            </button>
            <a href="{{ route('invoices.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

@section('scripts')
<script>
    const paymentTypeSelect = document.getElementById('payment_type');
    const dpFields = document.getElementById('dp-fields');
    const amountInput = document.getElementById('amount');
    const dpAmountInput = document.getElementById('dp_amount');
    const remainingInput = document.getElementById('remaining_amount');

    // Show/hide DP fields based on payment type
    paymentTypeSelect.addEventListener('change', function() {
        if (this.value === 'dp') {
            dpFields.style.display = 'block';
            dpAmountInput.required = true;
        } else {
            dpFields.style.display = 'none';
            dpAmountInput.required = false;
            dpAmountInput.value = '';
            remainingInput.value = '';
        }
    });

    // Calculate remaining amount
    function calculateRemaining() {
        const total = parseFloat(amountInput.value) || 0;
        const dp = parseFloat(dpAmountInput.value) || 0;
        const remaining = total - dp;
        remainingInput.value = remaining > 0 ? remaining : 0;
    }

    amountInput.addEventListener('input', calculateRemaining);
    dpAmountInput.addEventListener('input', calculateRemaining);

    // Initialize on page load
    if (paymentTypeSelect.value === 'dp') {
        dpFields.style.display = 'block';
        dpAmountInput.required = true;
    }
</script>
@endsection
@endsection
