<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Invoice extends Model
{
    protected $fillable = [
        'client_id',
        'subscription_id',
        'invoice_number',
        'amount',
        'dp_amount',
        'remaining_amount',
        'status',
        'payment_type',
        'due_date',
        'paid_at',
        'dp_paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'dp_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'due_date' => 'date',
        'paid_at' => 'date',
        'dp_paid_at' => 'date',
    ];

    /**
     * Boot method for model events
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-generate invoice number before creating
        static::creating(function ($invoice) {
            if (!$invoice->invoice_number) {
                $invoice->invoice_number = static::generateInvoiceNumber();
            }
        });
    }

    /**
     * Get the client that owns this invoice
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the subscription (if linked)
     */
    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    /**
     * Generate unique invoice number
     */
    public static function generateInvoiceNumber(): string
    {
        $year = date('Y');
        $lastInvoice = static::whereYear('created_at', $year)
                            ->orderBy('id', 'desc')
                            ->first();

        $increment = $lastInvoice ? (int)substr($lastInvoice->invoice_number, -3) + 1 : 1;
        
        return 'INV-' . $year . str_pad($increment, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Scope for unpaid invoices
     */
    public function scopeUnpaid($query)
    {
        return $query->where('status', 'unpaid');
    }

    /**
     * Scope for paid invoices
     */
    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    /**
     * Scope for overdue invoices
     */
    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue')
                     ->orWhere(function ($q) {
                         $q->where('status', 'unpaid')
                           ->where('due_date', '<', Carbon::now());
                     });
    }

    /**
     * Mark invoice as paid
     */
    public function markAsPaid()
    {
        $this->update([
            'status' => 'paid',
            'paid_at' => Carbon::now(),
        ]);
    }

    /**
     * Get formatted amount
     */
    public function getFormattedAmountAttribute()
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    /**
     * Check if invoice is overdue
     */
    public function isOverdue(): bool
    {
        return $this->status === 'unpaid' && $this->due_date < Carbon::now();
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'paid' => 'success',
            'overdue' => 'danger',
            'unpaid' => 'warning',
            'partial' => 'info',
            default => 'secondary',
        };
    }

    /**
     * Mark DP as paid
     */
    public function markDpAsPaid()
    {
        $this->update([
            'status' => 'partial',
            'dp_paid_at' => Carbon::now(),
        ]);
    }

    /**
     * Mark remaining payment as paid
     */
    public function markRemainingAsPaid()
    {
        $this->update([
            'status' => 'paid',
            'paid_at' => Carbon::now(),
        ]);
    }

    /**
     * Get formatted DP amount
     */
    public function getFormattedDpAmountAttribute()
    {
        return $this->dp_amount ? 'Rp ' . number_format($this->dp_amount, 0, ',', '.') : null;
    }

    /**
     * Get formatted remaining amount
     */
    public function getFormattedRemainingAmountAttribute()
    {
        return $this->remaining_amount ? 'Rp ' . number_format($this->remaining_amount, 0, ',', '.') : null;
    }

    /**
     * Get payment progress percentage
     */
    public function getPaymentProgressAttribute()
    {
        if ($this->payment_type === 'full' || !$this->dp_amount) {
            return $this->status === 'paid' ? 100 : 0;
        }

        if ($this->status === 'paid') {
            return 100;
        }

        if ($this->dp_paid_at) {
            return round(($this->dp_amount / $this->amount) * 100);
        }

        return 0;
    }

    /**
     * Check if DP is paid
     */
    public function isDpPaid(): bool
    {
        return $this->dp_paid_at !== null;
    }

    /**
     * Get payment status text
     */
    public function getPaymentStatusTextAttribute()
    {
        if ($this->payment_type === 'full') {
            return $this->status === 'paid' ? 'Lunas' : 'Belum Dibayar';
        }

        if ($this->status === 'paid') {
            return 'Lunas (DP + Sisa)';
        }

        if ($this->isDpPaid()) {
            return 'DP Lunas, Menunggu Sisa';
        }

        return 'Menunggu DP';
    }
}
