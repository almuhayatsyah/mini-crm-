@extends('layouts.app')

@section('title', 'Edit Project/Layanan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Project/Layanan</h1>
        <p class="page-subtitle">{{ $subscription->service->name }} - {{ $subscription->client->name }}</p>
    </div>
    <a href="{{ route('subscriptions.show', $subscription) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 600px;">
    <form action="{{ route('subscriptions.update', $subscription) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label class="form-label">Klien <span style="color: var(--danger);">*</span></label>
            <select name="client_id" class="form-control" required>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ old('client_id', $subscription->client_id) == $client->id ? 'selected' : '' }}>
                        {{ $client->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Paket Layanan <span style="color: var(--danger);">*</span></label>
            <select name="service_id" class="form-control" required>
                @foreach($services as $service)
                    <option value="{{ $service->id }}" {{ old('service_id', $subscription->service_id) == $service->id ? 'selected' : '' }}>
                        {{ $service->name }} - {{ $service->formatted_price }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="border-top: 1px solid var(--dark-border); margin: 1.5rem 0; padding-top: 1.5rem;">
            <h4 style="margin-bottom: 0.5rem; color: var(--dark-muted); font-size: 0.9rem;">
                <i class="fas fa-info-circle" style="margin-right: 0.5rem;"></i>Detail Project (Opsional)
            </h4>
            <p class="form-helper" style="margin-bottom: 1rem; color: var(--text-tertiary); font-size: 0.85rem;">
                Isi field berikut jika relevan dengan jenis layanan. Contoh: domain untuk website, link sosmed untuk social media marketing.
            </p>

            <div class="form-group">
                <label class="form-label">Domain / URL Project</label>
                <input type="text" name="domain" class="form-control" value="{{ old('domain', $subscription->domain) }}" placeholder="Contoh: tokojaya.com, @instagram, atau link project">
            </div>

            <div class="form-group">
                <label class="form-label">Platform / Provider</label>
                <input type="text" name="hosting_provider" class="form-control" value="{{ old('hosting_provider', $subscription->hosting_provider) }}" placeholder="Contoh: Vercel, Instagram, YouTube, Google Drive">
            </div>

            <div class="form-group">
                <label class="form-label">Link Project Files</label>
                <input type="url" name="repo_link" class="form-control" value="{{ old('repo_link', $subscription->repo_link) }}" placeholder="https://github.com/... atau Google Drive link">
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $subscription->start_date?->format('Y-m-d')) }}">
            </div>

            <div class="form-group">
                <label class="form-label">Tanggal Expired</label>
                <input type="date" name="expired_at" class="form-control" value="{{ old('expired_at', $subscription->expired_at?->format('Y-m-d')) }}">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="active" {{ old('status', $subscription->status) == 'active' ? 'selected' : '' }}>Active</option>
                <option value="expired" {{ old('status', $subscription->status) == 'expired' ? 'selected' : '' }}>Expired</option>
                <option value="suspended" {{ old('status', $subscription->status) == 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update
            </button>
            <a href="{{ route('subscriptions.show', $subscription) }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
