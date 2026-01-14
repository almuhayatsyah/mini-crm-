<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Subscription extends Model
{
    protected $fillable = [
        'client_id',
        'service_id',
        'domain',
        'hosting_provider',
        'repo_link',
        'start_date',
        'expired_at',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'expired_at' => 'date',
    ];

    /**
     * Get the client that owns this subscription
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the service for this subscription
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Get all invoices for this subscription
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Scope for active subscriptions
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for expired subscriptions
     */
    public function scopeExpired($query)
    {
        return $query->where('status', 'expired');
    }

    /**
     * Scope for domains expiring soon (within 30 days)
     */
    public function scopeExpiringSoon($query)
    {
        return $query->where('expired_at', '<=', Carbon::now()->addDays(30))
                     ->where('expired_at', '>=', Carbon::now())
                     ->where('status', 'active');
    }

    /**
     * Check if domain is expiring soon (within 30 days)
     */
    public function isDomainExpiringSoon(): bool
    {
        if (!$this->expired_at) {
            return false;
        }

        $daysUntilExpiry = Carbon::now()->diffInDays($this->expired_at, false);
        return $daysUntilExpiry >= 0 && $daysUntilExpiry <= 30;
    }

    /**
     * Get days until expiry
     */
    public function getDaysUntilExpiryAttribute()
    {
        if (!$this->expired_at) {
            return null;
        }

        // Use floor to get whole days and cast to integer
        return (int) floor(Carbon::now()->floatDiffInDays($this->expired_at, false));
    }

    /**
     * Get expiry status with badge color
     */
    public function getExpiryStatusAttribute()
    {
        $days = $this->days_until_expiry;
        
        if ($days === null) {
            return ['text' => 'No expiry', 'color' => 'secondary'];
        }
        
        if ($days < 0) {
            return ['text' => 'Expired', 'color' => 'danger'];
        }
        
        if ($days == 0) {
            return ['text' => 'Hari ini!', 'color' => 'danger'];
        }
        
        if ($days <= 7) {
            return ['text' => $days . ' hari lagi', 'color' => 'danger'];
        }
        
        if ($days <= 30) {
            return ['text' => $days . ' hari lagi', 'color' => 'warning'];
        }
        
        return ['text' => $days . ' hari lagi', 'color' => 'success'];
    }
}
