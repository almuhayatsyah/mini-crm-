<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'description',
        'amount',
        'category',
        'expense_date',
        'receipt_image',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expense_date' => 'date',
    ];

    /**
     * Scope for filtering by category
     */
    public function scopeCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Get formatted amount
     */
    public function getFormattedAmountAttribute()
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    /**
     * Get category badge color
     */
    public function getCategoryColorAttribute()
    {
        return match($this->category) {
            'server' => 'blue',
            'domain' => 'purple',
            'tools' => 'green',
            'ads' => 'yellow',
            'operational' => 'gray',
            default => 'gray',
        };
    }

    /**
     * Get category label
     */
    public function getCategoryLabelAttribute()
    {
        return match($this->category) {
            'server' => 'Server/Hosting',
            'domain' => 'Domain',
            'tools' => 'Tools/Software',
            'ads' => 'Advertising',
            'operational' => 'Operational',
            default => ucfirst($this->category),
        };
    }
}
