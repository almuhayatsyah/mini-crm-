<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable = [
        'name',
        'business_name',
        'phone',
        'address',
        'status',
        'notes',
    ];

    /**
     * Get all subscriptions for this client
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Get all invoices for this client
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Get all tickets for this client
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Get all AI logs for this client
     */
    public function aiLogs(): HasMany
    {
        return $this->hasMany(AiLog::class);
    }

    /**
     * Scope to filter by status
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope for lead clients
     */
    public function scopeLeads($query)
    {
        return $query->where('status', 'lead');
    }

    /**
     * Scope for active clients
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for churned clients
     */
    public function scopeChurned($query)
    {
        return $query->where('status', 'churn');
    }

    /**
     * Format phone number to ensure 62 format
     */
    public function setPhoneAttribute($value)
    {
        // Remove all non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $value);
        
        // Convert to 62 format
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        } elseif (str_starts_with($phone, '+62')) {
            $phone = substr($phone, 1);
        } elseif (!str_starts_with($phone, '62')) {
            $phone = '62' . $phone;
        }
        
        $this->attributes['phone'] = $phone;
    }

    /**
     * Get formatted phone for display
     */
    public function getFormattedPhoneAttribute()
    {
        $phone = $this->phone;
        return '+' . substr($phone, 0, 2) . ' ' . substr($phone, 2, 3) . '-' . substr($phone, 5);
    }

    /**
     * Get WhatsApp link
     */
    public function getWhatsappLinkAttribute()
    {
        return 'https://wa.me/' . $this->phone;
    }
}
