<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_id',
        'cashier_id', 'source', 'cash_received', 'change_due', 'checkout_token',
        'refunded_at', 'refunded_by_user_id', 'refund_reason',
        'subtotal',
        'discount',
        'delivery_fee',
        'tax',
        'total',
        'fulfillment_type',
        'shipping_name',
        'shipping_phone',
        'shipping_address',
        'order_status',
        'payment_method',
        'payment_status',
        'payment_reference',
        'payment_proof_path',
        'verified_by_user_id',
        'verified_at',
        'notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
        'verified_at' => 'datetime',
        'refunded_at' => 'datetime',
        'cash_received' => 'decimal:2',
        'change_due' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by_user_id');
    }

    public function cashier(): BelongsTo { return $this->belongsTo(User::class, 'cashier_id'); }
    public function refundedBy(): BelongsTo { return $this->belongsTo(User::class, 'refunded_by_user_id'); }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->order_status, ['pending', 'confirmed']) && $this->payment_status !== 'paid';
    }

    public function getOrderStatusBadgeClassAttribute(): string
    {
        return match ($this->order_status) {
            'confirmed' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'processing' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            'ready_for_pickup' => 'bg-blue-100 text-blue-800 border-blue-200',
            'shipped' => 'bg-cyan-100 text-cyan-800 border-cyan-200',
            'completed' => 'bg-green-100 text-green-800 border-green-200',
            'cancelled' => 'bg-rose-100 text-rose-800 border-rose-200',
            default => 'bg-amber-100 text-amber-800 border-amber-200',
        };
    }

    public function getPaymentStatusBadgeClassAttribute(): string
    {
        return match ($this->payment_status) {
            'paid' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'pending_verification' => 'bg-purple-100 text-purple-800 border-purple-200',
            'failed' => 'bg-red-100 text-red-800 border-red-200',
            'refunded' => 'bg-gray-100 text-gray-800 border-gray-200',
            default => 'bg-amber-100 text-amber-800 border-amber-200',
        };
    }
}
