@extends('layouts.app')

@section('title', 'Tambah Subscription')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Tambah Subscription</h1>
        <p class="page-subtitle">Daftarkan layanan baru untuk klien.</p>
    </div>
    <a href="{{ route('subscriptions.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 600px;">
    <form action="{{ route('subscriptions.store') }}" method="POST">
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
            <label class="form-label">Paket Layanan <span style="color: var(--danger);">*</span></label>
            <select name="service_id" class="form-control" required>
                <option value="">Pilih Layanan</option>
                @foreach($services as $service)
                    <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                        {{ $service->name }} - {{ $service->formatted_price }}/{{ $service->type == 'recurring' ? 'bulan' : 'sekali' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="border-top: 1px solid var(--dark-border); margin: 1.5rem 0; padding-top: 1.5rem;">
            <h4 style="margin-bottom: 1rem; color: var(--dark-muted); font-size: 0.9rem;">
                <i class="fas fa-server" style="margin-right: 0.5rem;"></i>Informasi Aset Teknis
            </h4>

            <div class="form-group">
                <label class="form-label">Domain</label>
                <input type="text" name="domain" class="form-control" value="{{ old('domain') }}" placeholder="Contoh: tokojaya.com">
            </div>

            <div class="form-group">
                <label class="form-label">Hosting Provider</label>
                <input type="text" name="hosting_provider" class="form-control" value="{{ old('hosting_provider') }}" placeholder="Contoh: Vercel, Niagahoster, VPS">
            </div>

            <div class="form-group">
                <label class="form-label">Link Repository</label>
                <input type="url" name="repo_link" class="form-control" value="{{ old('repo_link') }}" placeholder="https://github.com/...">
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control" value="{{ old('start_date', date('Y-m-d')) }}">
            </div>

            <div class="form-group">
                <label class="form-label">Tanggal Expired</label>
                <input type="date" name="expired_at" class="form-control" value="{{ old('expired_at') }}">
                <p class="form-helper">Akan ada warning H-30 untuk perpanjangan</p>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Status <span style="color: var(--danger);">*</span></label>
            <select name="status" class="form-control" required>
                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="expired" {{ old('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('subscriptions.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
