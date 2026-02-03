@extends('layouts.app')

@section('title', 'Edit Klien - ' . $client->name)

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Klien</h1>
        <p class="page-subtitle">{{ $client->name }} - {{ $client->business_name ?? 'Tanpa nama bisnis' }}</p>
    </div>
    <a href="{{ route('clients.show', $client) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 600px;">
    <form action="{{ route('clients.update', $client) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label class="form-label">Nama Pemilik <span style="color: var(--danger);">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $client->name) }}" required>
            @error('name')
                <p class="form-helper" style="color: var(--danger);">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Nama Personal/Toko</label>
            <input type="text" name="business_name" class="form-control" value="{{ old('business_name', $client->business_name) }}">
        </div>

        <div class="form-group">
            <label class="form-label">Nomor WhatsApp <span style="color: var(--danger);">*</span></label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', $client->phone) }}" required>
            <p class="form-helper">Format: 628xxxxx</p>
            @error('phone')
                <p class="form-helper" style="color: var(--danger);">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Alamat</label>
            <textarea name="address" class="form-control" rows="2">{{ old('address', $client->address) }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Status <span style="color: var(--danger);">*</span></label>
            <select name="status" class="form-control" required>
                <option value="lead" {{ old('status', $client->status) == 'lead' ? 'selected' : '' }}>Lead</option>
                <option value="active" {{ old('status', $client->status) == 'active' ? 'selected' : '' }}>Active</option>
                <option value="churn" {{ old('status', $client->status) == 'churn' ? 'selected' : '' }}>Churn</option>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Catatan untuk AI 🤖</label>
            <textarea name="notes" class="form-control" rows="4">{{ old('notes', $client->notes) }}</textarea>
            <p class="form-helper">Jika notes diubah, AI akan generate pesan welcome baru secara otomatis.</p>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update
            </button>
            <a href="{{ route('clients.show', $client) }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
