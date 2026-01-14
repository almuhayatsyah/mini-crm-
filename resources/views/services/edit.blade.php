@extends('layouts.app')

@section('title', 'Edit Layanan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Layanan</h1>
        <p class="page-subtitle">{{ $service->name }}</p>
    </div>
    <a href="{{ route('services.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 500px;">
    <form action="{{ route('services.update', $service) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label class="form-label">Nama Layanan <span style="color: var(--danger);">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $service->name) }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">Harga <span style="color: var(--danger);">*</span></label>
            <input type="number" name="price" class="form-control" value="{{ old('price', $service->price) }}" required min="0">
        </div>

        <div class="form-group">
            <label class="form-label">Tipe <span style="color: var(--danger);">*</span></label>
            <select name="type" class="form-control" required>
                <option value="recurring" {{ old('type', $service->type) == 'recurring' ? 'selected' : '' }}>Berlangganan</option>
                <option value="one_time" {{ old('type', $service->type) == 'one_time' ? 'selected' : '' }}>Sekali Bayar</option>
            </select>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update
            </button>
            <a href="{{ route('services.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
