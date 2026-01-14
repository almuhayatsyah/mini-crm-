@extends('layouts.app')

@section('title', 'Edit Pengeluaran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Pengeluaran</h1>
        <p class="page-subtitle">{{ $expense->description }}</p>
    </div>
    <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 600px;">
    <form action="{{ route('expenses.update', $expense) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label class="form-label">Deskripsi <span style="color: var(--danger);">*</span></label>
            <input type="text" name="description" class="form-control" value="{{ old('description', $expense->description) }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">Jumlah <span style="color: var(--danger);">*</span></label>
            <input type="number" name="amount" class="form-control" value="{{ old('amount', $expense->amount) }}" required min="0">
        </div>

        <div class="form-group">
            <label class="form-label">Kategori <span style="color: var(--danger);">*</span></label>
            <select name="category" class="form-control" required>
                <option value="server" {{ old('category', $expense->category) == 'server' ? 'selected' : '' }}>Server/Hosting</option>
                <option value="domain" {{ old('category', $expense->category) == 'domain' ? 'selected' : '' }}>Domain</option>
                <option value="tools" {{ old('category', $expense->category) == 'tools' ? 'selected' : '' }}>Tools/Software</option>
                <option value="ads" {{ old('category', $expense->category) == 'ads' ? 'selected' : '' }}>Advertising</option>
                <option value="operational" {{ old('category', $expense->category) == 'operational' ? 'selected' : '' }}>Operational</option>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Tanggal <span style="color: var(--danger);">*</span></label>
            <input type="date" name="expense_date" class="form-control" value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">Foto Struk/Bukti</label>
            @if($expense->receipt_image)
                <div style="margin-bottom: 0.5rem;">
                    <img src="{{ asset('storage/' . $expense->receipt_image) }}" alt="Receipt" style="max-width: 200px; border-radius: 0.5rem;">
                </div>
            @endif
            <input type="file" name="receipt_image" class="form-control" accept="image/*">
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update
            </button>
            <a href="{{ route('expenses.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
