@extends('layouts.app')

@section('title', 'Buat Tiket')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Buat Tiket Support</h1>
        <p class="page-subtitle">Catat keluhan atau permintaan dari klien.</p>
    </div>
    <a href="{{ route('tickets.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 600px;">
    <form action="{{ route('tickets.store') }}" method="POST">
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
            <label class="form-label">Subject <span style="color: var(--danger);">*</span></label>
            <input type="text" name="subject" class="form-control" value="{{ old('subject') }}" required placeholder="Contoh: Website Loading Lambat">
        </div>

        <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="4" placeholder="Detail keluhan atau permintaan...">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="open" {{ old('status', 'open') == 'open' ? 'selected' : '' }}>Open</option>
                <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="closed" {{ old('status') == 'closed' ? 'selected' : '' }}>Closed</option>
            </select>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Buat Tiket
            </button>
            <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
