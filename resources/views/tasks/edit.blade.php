@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Task</h1>
        <p class="page-subtitle">{{ $task->title }}</p>
    </div>
    <a href="{{ route('calendar.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width: 800px;">
    <form action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf
        @method('PUT')
        
        <!-- Project Link (Optional) -->
        <div class="form-group">
            <label class="form-label">Link ke Project (Opsional)</label>
            <select name="subscription_id" class="form-control">
                <option value="">- Tidak terkait project -</option>
                @foreach($subscriptions as $sub)
                    <option value="{{ $sub->id }}" 
                            {{ old('subscription_id', $task->subscription_id) == $sub->id ? 'selected' : '' }}>
                        {{ $sub->client->name }} - {{ $sub->service->name }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <!-- Task Details -->
        <div class="form-group">
            <label class="form-label">Judul Task <span style="color: var(--danger);">*</span></label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $task->title) }}" required>
        </div>
        
        <div class="form-group">
            <label class="form-label">Tipe Task <span style="color: var(--danger);">*</span></label>
            <select name="task_type" class="form-control" required>
                <option value="meeting" {{ old('task_type', $task->task_type) == 'meeting' ? 'selected' : '' }}>🤝 Meeting</option>
                <option value="photoshoot" {{ old('task_type', $task->task_type) == 'photoshoot' ? 'selected' : '' }}>📸 Photoshoot</option>
                <option value="delivery" {{ old('task_type', $task->task_type) == 'delivery' ? 'selected' : '' }}>📦 Delivery</option>
                <option value="payment" {{ old('task_type', $task->task_type) == 'payment' ? 'selected' : '' }}>💰 Payment Due</option>
                <option value="development" {{ old('task_type', $task->task_type) == 'development' ? 'selected' : '' }}>💻 Development Milestone</option>
                <option value="posting" {{ old('task_type', $task->task_type) == 'posting' ? 'selected' : '' }}>📱 Social Media Posting</option>
                <option value="revision" {{ old('task_type', $task->task_type) == 'revision' ? 'selected' : '' }}>🔄 Revision</option>
                <option value="other" {{ old('task_type', $task->task_type) == 'other' ? 'selected' : '' }}>📋 Lainnya</option>
            </select>
        </div>
        
        <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $task->description) }}</textarea>
        </div>
        
        <!-- Schedule -->
        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Tanggal & Waktu Mulai <span style="color: var(--danger);">*</span></label>
                <input type="datetime-local" name="start_datetime" class="form-control" 
                       value="{{ old('start_datetime', $task->start_datetime->format('Y-m-d\TH:i')) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal & Waktu Selesai</label>
                <input type="datetime-local" name="end_datetime" class="form-control" 
                       value="{{ old('end_datetime', $task->end_datetime?->format('Y-m-d\TH:i')) }}">
            </div>
        </div>
        
        <!-- Team & Location -->
        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">👥 Dikerjakan Oleh</label>
                <input type="text" name="assigned_to" class="form-control" 
                       value="{{ old('assigned_to', $task->assigned_to) }}"
                       placeholder="Nama anggota tim">
            </div>
            <div class="form-group">
                <label class="form-label">📍 Lokasi</label>
                <input type="text" name="location" class="form-control" 
                       value="{{ old('location', $task->location) }}"
                       placeholder="Lokasi meeting/shoot">
            </div>
        </div>
        
        <!-- Status & Priority -->
        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    <option value="pending" {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                    <option value="in_progress" {{ old('status', $task->status) == 'in_progress' ? 'selected' : '' }}>🚧 In Progress</option>
                    <option value="completed" {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>✅ Completed</option>
                    <option value="cancelled" {{ old('status', $task->status) == 'cancelled' ? 'selected' : '' }}>❌ Cancelled</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Prioritas</label>
                <select name="priority" class="form-control">
                    <option value="low" {{ old('priority', $task->priority) == 'low' ? 'selected' : '' }}>🟢 Low</option>
                    <option value="medium" {{ old('priority', $task->priority) == 'medium' ? 'selected' : '' }}>🟡 Medium</option>
                    <option value="high" {{ old('priority', $task->priority) == 'high' ? 'selected' : '' }}>🟠 High</option>
                    <option value="urgent" {{ old('priority', $task->priority) == 'urgent' ? 'selected' : '' }}>🔴 Urgent</option>
                </select>
            </div>
        </div>
        
        <!-- Notes -->
        <div class="form-group">
            <label class="form-label">📝 Catatan</label>
            <textarea name="notes" class="form-control" rows="3">{{ old('notes', $task->notes) }}</textarea>
        </div>
        
        <input type="hidden" name="client_id" value="{{ $task->client_id }}">
        <input type="hidden" name="all_day" value="{{ $task->all_day ? '1' : '0' }}">
        
        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update Task
            </button>
            <a href="{{ route('calendar.index') }}" class="btn btn-secondary">Batal</a>
            <form action="{{ route('tasks.destroy', $task) }}" method="POST" 
                  onsubmit="return confirm('Yakin hapus task ini?')" style="margin-left: auto;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </form>
        </div>
    </form>
</div>
@endsection
