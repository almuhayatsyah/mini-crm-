<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    protected $table = 'project_tasks';
    
    protected $fillable = [
        'subscription_id',
        'client_id',
        'invoice_id',
        'title',
        'description',
        'task_type',
        'start_datetime',
        'end_datetime',
        'all_day',
        'status',
        'priority',
        'assigned_to',
        'location',
        'notes',
        'reminder_before_hours',
    ];
    
    protected $casts = [
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
        'all_day' => 'boolean',
    ];
    
    // Relationships
    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }
    
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
    
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
    
    // Accessors
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'in_progress' => 'info',
            'completed' => 'success',
            'cancelled' => 'secondary',
            default => 'secondary',
        };
    }
    
    public function getTypeColorAttribute(): string
    {
        return match($this->task_type) {
            'meeting' => '#3b82f6',      // Blue
            'photoshoot' => '#8b5cf6',   // Purple
            'delivery' => '#10b981',     // Green
            'payment' => '#ef4444',      // Red
            'development' => '#06b6d4',  // Cyan
            'posting' => '#f59e0b',      // Orange
            'revision' => '#ec4899',     // Pink
            default => '#6b7280',        // Gray
        };
    }
    
    public function getTypeIconAttribute(): string
    {
        return match($this->task_type) {
            'meeting' => '🤝',
            'photoshoot' => '📸',
            'delivery' => '📦',
            'payment' => '💰',
            'development' => '💻',
            'posting' => '📱',
            'revision' => '🔄',
            default => '📋',
        };
    }
    
    public function getFormattedDateAttribute(): string
    {
        if ($this->all_day) {
            return $this->start_datetime->format('d M Y');
        }
        
        $formatted = $this->start_datetime->format('d M Y, H:i');
        
        if ($this->end_datetime) {
            $formatted .= ' - ' . $this->end_datetime->format('H:i');
        }
        
        return $formatted;
    }
    
    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
    
    public function scopeUpcoming($query, $days = 7)
    {
        return $query->where('start_datetime', '>=', now())
                     ->where('start_datetime', '<=', now()->addDays($days))
                     ->orderBy('start_datetime');
    }
    
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('start_datetime', $date);
    }
}
