@extends('layouts.app')

@section('title', 'Tambah Klien')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Tambah Klien Baru</h1>
        <p class="page-subtitle">Isi data klien baru</p>
    </div>
    <a href="{{ route('clients.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="grid-2">
    <div class="card">
        <form action="{{ route('clients.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Nama Pemilik <span style="color: var(--danger);">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Contoh: Budi Santoso">
                @error('name')
                    <p class="form-helper" style="color: var(--danger);">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Nama Bisnis/Personal</label>
                <input type="text" name="business_name" class="form-control" value="{{ old('business_name') }}" placeholder="Contoh: Toko Elektronik Jaya">
            </div>

            <div class="form-group">
                <label class="form-label">Nomor WhatsApp <span style="color: var(--danger);">*</span></label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required placeholder="Contoh: 628123456789">
                <p class="form-helper">Format: 628xxxxx (tanpa + atau spasi)</p>
                @error('phone')
                    <p class="form-helper" style="color: var(--danger);">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control" rows="2" placeholder="Alamat lengkap...">{{ old('address') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Status <span style="color: var(--danger);">*</span></label>
                <select name="status" class="form-control" required>
                    <option value="lead" {{ old('status') == 'lead' ? 'selected' : '' }}>Lead (Prospek Baru)</option>
                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active (Klien Aktif)</option>
                    <option value="churn" {{ old('status') == 'churn' ? 'selected' : '' }}>Churn (Tidak Aktif)</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Catatan</label>
                <textarea name="notes" class="form-control" rows="4" placeholder="Catatan internal tentang klien...">{{ old('notes') }}</textarea>
                <p class="form-helper">Informasi tambahan yang perlu diingat tentang klien ini</p>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan & Generate AI Message
                </button>
                <a href="{{ route('clients.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-lightbulb" style="margin-right: 0.5rem; color: var(--warning);"></i>Tips Pengisian</h3>
        </div>
        <div style="color: var(--dark-muted); line-height: 1.8;">
            <p><strong>📱 Format Telepon:</strong></p>
            <p style="margin-bottom: 1rem;">Gunakan format 62xxx tanpa + atau spasi. Contoh: 628123456789</p>
            
            <p><strong>📊 Status Lifecycle:</strong></p>
            <ul style="padding-left: 1.5rem;">
                <li><span class="badge badge-info">Lead</span> = Prospek baru, belum jadi klien</li>
                <li><span class="badge badge-success">Active</span> = Klien aktif yang sudah langganan</li>
                <li><span class="badge badge-secondary">Churn</span> = Mantan klien tidak aktif</li>
            </ul>
        </div>
    </div>
</div>
@endsection
