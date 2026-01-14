@extends('layouts.app')

@section('title', 'Tambah Layanan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Tambah Layanan</h1>
        <p class="page-subtitle">Buat paket layanan baru.</p>
    </div>
    <a href="{{ route('services.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 500px;">
    <form action="{{ route('services.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label class="form-label">Nama Layanan <span style="color: var(--danger);">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Contoh: Website UMKM Premium">
        </div>

        <div class="form-group">
            <label class="form-label">Harga <span style="color: var(--danger);">*</span></label>
            <input type="number" name="price" class="form-control" value="{{ old('price') }}" required min="0" step="1000" placeholder="500000">
            <p class="form-helper">Masukkan dalam Rupiah</p>
        </div>

        <div class="form-group">
            <label class="form-label">Tipe <span style="color: var(--danger);">*</span></label>
            <select name="type" class="form-control" required>
                <option value="recurring" {{ old('type', 'recurring') == 'recurring' ? 'selected' : '' }}>Berlangganan (Bulanan/Tahunan)</option>
                <option value="one_time" {{ old('type') == 'one_time' ? 'selected' : '' }}>Sekali Bayar</option>
            </select>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('services.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
