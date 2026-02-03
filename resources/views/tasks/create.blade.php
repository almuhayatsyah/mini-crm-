@extends('layouts.app')

@section('title', 'Tambah Task')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Tambah Task Baru</h1>
        <p class="page-subtitle">Buat jadwal kerja, meeting, atau reminder</p>
    </div>
    <a href="{{ route('calendar.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 800px;">
    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf
        
        @if($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> Ada masalah dengan input Anda:
            <ul style="margin: 0.5rem 0 0 1rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        
        <!-- Project Link (Optional) -->
        <div class="form-group">
            <label class="form-label">Link ke Project (Opsional)</label>
            <select name="subscription_id" class="form-control" id="subscriptionSelect">
                <option value="">- Tidak terkait project -</option>
                @foreach($subscriptions as $sub)
                    <option value="{{ $sub->id }}" 
                            data-client="{{ $sub->client_id }}"
                            {{ old('subscription_id', $preselected['subscription_id'] ?? '') == $sub->id ? 'selected' : '' }}>
                        {{ $sub->client->name }} - {{ $sub->service->name }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <!-- Task Details -->
        <div class="form-group">
            <label class="form-label">Judul Task <span style="color: var(--danger);">*</span></label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" 
                   placeholder="Contoh: Photoshoot Pre-Wedding di Pantai" required>
        </div>
        
        <div class="form-group">
            <label class="form-label">Tipe Task <span style="color: var(--danger);">*</span></label>
            <select name="task_type" class="form-control" required>
                <option value="meeting" {{ old('task_type') == 'meeting' ? 'selected' : '' }}>🤝 Meeting</option>
                <option value="photoshoot" {{ old('task_type') == 'photoshoot' ? 'selected' : '' }}>📸 Photoshoot</option>
                <option value="delivery" {{ old('task_type') == 'delivery' ? 'selected' : '' }}>📦 Delivery</option>
                <option value="payment" {{ old('task_type') == 'payment' ? 'selected' : '' }}>💰 Payment Due</option>
                <option value="development" {{ old('task_type') == 'development' ? 'selected' : '' }}>💻 Development Milestone</option>
                <option value="posting" {{ old('task_type') == 'posting' ? 'selected' : '' }}>📱 Social Media Posting</option>
                <option value="revision" {{ old('task_type') == 'revision' ? 'selected' : '' }}>🔄 Revision</option>
                <option value="other" {{ old('task_type') == 'other' ? 'selected' : '' }}>📋 Lainnya</option>
            </select>
        </div>
        
        <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Detail task...">{{ old('description') }}</textarea>
        </div>
        
        <!-- Schedule -->
        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Tanggal & Waktu Mulai <span style="color: var(--danger);">*</span></label>
                <input type="datetime-local" name="start_datetime" class="form-control" 
                       value="{{ old('start_datetime', $preselected['date'] ?? '') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal & Waktu Selesai</label>
                <input type="datetime-local" name="end_datetime" class="form-control" 
                       value="{{ old('end_datetime') }}">
                <p class="form-helper">Kosongkan jika hanya 1 waktu</p>
            </div>
        </div>
        
        <!-- Team & Location -->
        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">👥 Dikerjakan Oleh</label>
                <input type="text" name="assigned_to" class="form-control" 
                       value="{{ old('assigned_to') }}"
                       placeholder="Nama anggota tim, misal: Almuhayatsyah, Tim Foto">
                <p class="form-helper">Pisahkan dengan koma jika lebih dari 1 orang</p>
            </div>
            <div class="form-group">
                <label class="form-label">📍 Lokasi</label>
                <input type="text" name="location" class="form-control" 
                       value="{{ old('location') }}"
                       placeholder="Lokasi meeting/shoot">
            </div>
        </div>
        
        <!-- Priority -->
        <div class="form-group">
            <label class="form-label">Prioritas</label>
            <select name="priority" class="form-control">
                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>🟢 Low</option>
                <option value="medium" {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>🟡 Medium</option>
                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>🟠 High</option>
                <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>🔴 Urgent</option>
            </select>
        </div>
        
        <!-- Notes -->
        <div class="form-group">
            <label class="form-label">📝 Catatan</label>
            <textarea name="notes" class="form-control" rows="3" placeholder="Catatan tambahan...">{{ old('notes') }}</textarea>
        </div>
        
        <!-- Hidden fields -->
        <input type="hidden" name="client_id" id="clientIdInput" value="{{ old('client_id', $preselected['client_id'] ?? '') }}">
        <input type="hidden" name="all_day" value="0">
        
        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Task
            </button>
            <a href="{{ route('calendar.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // Auto-fill client when subscription is selected
    document.getElementById('subscriptionSelect').addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        const clientId = selected.getAttribute('data-client');
        document.getElementById('clientIdInput').value = clientId || '';
    });
</script>
@endpush
@endsection
