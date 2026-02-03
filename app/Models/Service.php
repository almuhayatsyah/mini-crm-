<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'name',
        'price',
        'type',
        'category',
        'description',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    /**
     * Get all subscriptions using this service
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Scope for recurring services
     */
    public function scopeRecurring($query)
    {
        return $query->where('type', 'recurring');
    }

    /**
     * Scope for one-time services
     */
    public function scopeOneTime($query)
    {
        return $query->where('type', 'one_time');
    }

    /**
     * Scope for photography services
     */
    public function scopePhotography($query)
    {
        return $query->where('category', 'photography');
    }

    /**
     * Scope for web development services
     */
    public function scopeWebDevelopment($query)
    {
        return $query->where('category', 'web_development');
    }

    /**
     * Scope for social media advertising services
     */
    public function scopeSocialMediaAdvertising($query)
    {
        return $query->where('category', 'social_media_advertising');
    }

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    /**
     * Get formatted category
     */
    public function getFormattedCategoryAttribute()
    {
        return match($this->category) {
            'photography' => '📸 Foto/Videografi',
            'web_development' => '💻 Web Development',
            'social_media_advertising' => '📱 Social Media Advertising',
            default => $this->category,
        };
    }
}
