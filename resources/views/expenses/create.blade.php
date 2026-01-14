@extends('layouts.app')

@section('title', 'Tambah Pengeluaran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Tambah Pengeluaran</h1>
        <p class="page-subtitle">Catat pengeluaran baru.</p>
    </div>
    <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 600px;">
    <form action="{{ route('expenses.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label class="form-label">Deskripsi <span style="color: var(--danger);">*</span></label>
            <input type="text" name="description" class="form-control" value="{{ old('description') }}" required placeholder="Contoh: Bayar VPS DigitalOcean">
        </div>

        <div class="form-group">
            <label class="form-label">Jumlah <span style="color: var(--danger);">*</span></label>
            <input type="number" name="amount" class="form-control" value="{{ old('amount') }}" required min="0" step="1000" placeholder="150000">
        </div>

        <div class="form-group">
            <label class="form-label">Kategori <span style="color: var(--danger);">*</span></label>
            <select name="category" class="form-control" required>
                <option value="server" {{ old('category') == 'server' ? 'selected' : '' }}>Server/Hosting</option>
                <option value="domain" {{ old('category') == 'domain' ? 'selected' : '' }}>Domain</option>
                <option value="tools" {{ old('category') == 'tools' ? 'selected' : '' }}>Tools/Software</option>
                <option value="ads" {{ old('category') == 'ads' ? 'selected' : '' }}>Advertising</option>
                <option value="operational" {{ old('category', 'operational') == 'operational' ? 'selected' : '' }}>Operational</option>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Tanggal <span style="color: var(--danger);">*</span></label>
            <input type="date" name="expense_date" class="form-control" value="{{ old('expense_date', date('Y-m-d')) }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">Foto Struk/Bukti (Opsional)</label>
            <input type="file" name="receipt_image" class="form-control" accept="image/*">
            <p class="form-helper">Format: JPG, PNG. Max 2MB.</p>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('expenses.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
