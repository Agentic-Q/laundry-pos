<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUSES = ['received', 'washing', 'drying', 'ready', 'completed', 'cancelled'];

    public const STATUS_LABELS = [
        'received' => 'Diterima',
        'washing' => 'Dicuci',
        'drying' => 'Dikeringkan',
        'ready' => 'Siap Diambil',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    protected $fillable = ['code', 'customer_id', 'status', 'discount', 'notes'];

    protected $casts = [
        'discount' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function getSubtotalAttribute(): float
    {
        return (float) $this->items->sum('subtotal');
    }

    public function getTotalAttribute(): float
    {
        return max(0, $this->subtotal - (float) $this->discount);
    }

    public function getPaidAttribute(): float
    {
        return (float) $this->payments->sum('amount');
    }

    public function getBalanceAttribute(): float
    {
        return max(0, $this->total - $this->paid);
    }

    public function getIsPaidAttribute(): bool
    {
        return $this->balance <= 0 && $this->total > 0;
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function nextStatus(): ?string
    {
        return match ($this->status) {
            'received' => 'washing',
            'washing' => 'drying',
            'drying' => 'ready',
            'ready' => 'completed',
            default => null,
        };
    }
}
