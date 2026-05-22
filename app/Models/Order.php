<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_number', 'user_id', 'branch_id', 'coupon_id',
        'customer_name', 'customer_email', 'customer_phone',
        'type', 'delivery_address', 'delivery_city', 'delivery_state',
        'delivery_zip', 'delivery_instructions', 'scheduled_for',
        'subtotal', 'tax_amount', 'delivery_fee', 'discount_amount', 'tip_amount', 'total', 'currency',
        'payment_method', 'payment_status', 'stripe_payment_intent_id', 'stripe_charge_id',
        'status', 'special_instructions', 'cancellation_reason',
        'cancelled_at', 'delivered_at', 'admin_notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2', 'tax_amount' => 'decimal:2',
        'delivery_fee' => 'decimal:2', 'discount_amount' => 'decimal:2',
        'tip_amount' => 'decimal:2', 'total' => 'decimal:2',
        'scheduled_for' => 'datetime',
        'cancelled_at' => 'datetime', 'delivered_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($order) {
            $order->order_number = $order->order_number ?? static::generateOrderNumber();
        });
    }

    public static function generateOrderNumber(): string
    {
        return 'ORD-' . strtoupper(substr(md5(microtime()), 0, 8));
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }
    public function coupon(): BelongsTo { return $this->belongsTo(Coupon::class); }
    public function items(): HasMany { return $this->hasMany(OrderItem::class); }
    public function reviews(): HasMany { return $this->hasMany(Review::class); }

    public function getStatusBadgeColorAttribute(): string
    {
        return match($this->status) {
            'pending'          => 'yellow',
            'confirmed'        => 'blue',
            'preparing'        => 'orange',
            'ready'            => 'purple',
            'out_for_delivery' => 'indigo',
            'delivered'        => 'green',
            'cancelled'        => 'red',
            'refunded'         => 'gray',
            default            => 'gray',
        };
    }

    public function scopePending($q) { return $q->where('status', 'pending'); }
    public function scopeActive($q) { return $q->whereNotIn('status', ['delivered', 'cancelled', 'refunded']); }
}
