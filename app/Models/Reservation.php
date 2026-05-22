<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reservation_number', 'user_id', 'branch_id',
        'guest_name', 'guest_email', 'guest_phone',
        'reservation_date', 'reservation_time', 'party_size',
        'occasion', 'special_requests', 'high_chair_needed',
        'wheelchair_accessible', 'seating_preference',
        'status', 'cancellation_reason', 'confirmed_at', 'cancelled_at',
        'deposit_required', 'deposit_amount', 'deposit_status',
        'stripe_payment_intent_id', 'admin_notes', 'table_number',
    ];

    protected $casts = [
        'reservation_date'   => 'date',
        // reservation_time is a TIME string — no cast needed
        'deposit_amount'     => 'decimal:2',
        'high_chair_needed'  => 'boolean',
        'wheelchair_accessible' => 'boolean',
        'deposit_required'   => 'boolean',
        'confirmed_at'       => 'datetime',
        'cancelled_at'       => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($res) {
            $res->reservation_number = $res->reservation_number ?? 'RES-' . strtoupper(substr(md5(microtime()), 0, 8));
        });
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }

    public function getStatusBadgeColorAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'yellow',
            'confirmed' => 'green',
            'seated'    => 'blue',
            'completed' => 'gray',
            'cancelled' => 'red',
            'no_show'   => 'orange',
            default     => 'gray',
        };
    }

    public function scopeUpcoming($q)
    {
        return $q->where('reservation_date', '>=', now()->toDateString())
                 ->whereNotIn('status', ['cancelled', 'no_show']);
    }
}
