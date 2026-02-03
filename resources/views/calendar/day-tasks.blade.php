@extends('layouts.app')

@section('title', 'Tasks - ' . $date->format('d M Y'))

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">📅 {{ $date->format('d F Y') }}</h1>
        <p class="page-subtitle">Task dan agenda hari ini</p>
    </div>
    <div style="display: flex; gap: 0.5rem;">
        <a href="{{ route('tasks.create', ['date' => $date->format('Y-m-d')]) }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Task
        </a>
        <a href="{{ route('calendar.index') }}" class="btn btn-secondary">
            <i class="fas fa-calendar"></i> Kalender
        </a>
    </div>
</div>

@if($tasks->count() > 0)
    @foreach($tasks->groupBy(function($task) { return $task->status; }) as $status => $groupedTasks)
    <div class="card" style="margin-bottom: 1rem;">
        <div class="card-header">
            <h3 class="card-title">
                @if($status == 'pending')
                    ⏳ Pending ({{ $groupedTasks->count() }})
                @elseif($status == 'in_progress')
                    🚧 In Progress ({{ $groupedTasks->count() }})
                @elseif($status == 'completed')
                    ✅ Completed ({{ $groupedTasks->count() }})
                @else
                    ❌ Cancelled ({{ $groupedTasks->count() }})
                @endif
            </h3>
        </div>
        <div style="padding: 1rem; display: flex; flex-direction: column; gap: 1rem;">
            @foreach($groupedTasks as $task)
            <div class="task-card" style="border-left: 4px solid {{ $task->type_color }}; background: var(--card-bg); padding: 1rem; border-radius: 8px;">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                    <div style="flex: 1;">
                        <h4 style="margin: 0 0 0.5rem 0; display: flex; align-items: center; gap: 0.5rem;">
                            <span>{{ $task->type_icon }}</span>
                            <span>{{ $task->title }}</span>
                            <span class="badge badge-{{ $task->priority }}" style="font-size: 0.75rem;">
                                {{ ucfirst($task->priority) }}
                            </span>
                        </h4>
                        
                        <div style="font-size: 0.9rem; color: var(--text-secondary); line-height: 1.6;">
                            <p style="margin: 0.25rem 0;">
                                <i class="fas fa-clock" style="width: 20px; text-align: center;"></i>
                                {{ $task->start_datetime->format('H:i') }}
                                @if($task->end_datetime)
                                    - {{ $task->end_datetime->format('H:i') }}
                                @endif
                            </p>
                            
                            @if($task->client)
                            <p style="margin: 0.25rem 0;">
                                <i class="fas fa-user" style="width: 20px; text-align: center;"></i>
                                {{ $task->client->name }}
                                @if($task->subscription)
                                    - {{ $task->subscription->service->name }}
                                @endif
                            </p>
                            @endif
                            
                            @if($task->assigned_to)
                            <p style="margin: 0.25rem 0;">
                                <i class="fas fa-users" style="width: 20px; text-align: center;"></i>
                                {{ $task->assigned_to }}
                            </p>
                            @endif
                            
                            @if($task->location)
                            <p style="margin: 0.25rem 0;">
                                <i class="fas fa-map-marker-alt" style="width: 20px; text-align: center;"></i>
                                {{ $task->location }}
                            </p>
                            @endif
                            
                            @if($task->description)
                            <p style="margin: 0.5rem 0 0 0; padding-top: 0.5rem; border-top: 1px solid var(--dark-border);">
                                {{ $task->description }}
                            </p>
                            @endif
                            
                            @if($task->notes)
                            <p style="margin: 0.5rem 0 0 0; font-style: italic; color: var(--text-muted);">
                                📝 {{ $task->notes }}
                            </p>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div style="display: flex; gap: 0.5rem; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--dark-border);">
                    @if($task->status !== 'completed')
                    <form action="{{ route('tasks.complete', $task) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success">
                            <i class="fas fa-check"></i> Selesai
                        </button>
                    </form>
                    @endif
                    
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    
                    @if($task->subscription)
                    <a href="{{ route('subscriptions.show', $task->subscription) }}" class="btn btn-sm btn-info">
                        <i class="fas fa-briefcase"></i> Lihat Project
                    </a>
                    @endif
                    
                    @if($task->invoice)
                    <a href="{{ route('invoices.show', $task->invoice) }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-file-invoice"></i> Lihat Invoice
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
@else
    <div class="card">
        <div class="empty-state">
            <i class="fas fa-calendar-check" style="font-size: 3rem; color: var(--success);"></i>
            <h3>Tidak ada task untuk tanggal ini</h3>
            <p>Hari yang santai! 🎉</p>
            <a href="{{ route('tasks.create', ['date' => $date->format('Y-m-d')]) }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Task
            </a>
        </div>
    </div>
@endif
@endsection
