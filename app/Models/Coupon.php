<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'code','name','description','type','value','minimum_order','maximum_discount',
        'usage_limit','usage_count','usage_per_user','is_active','first_order_only',
        'starts_at','expires_at','applicable_categories','applicable_items',
    ];
    protected $casts = [
        'value'=>'decimal:2','minimum_order'=>'decimal:2','maximum_discount'=>'decimal:2',
        'is_active'=>'boolean','first_order_only'=>'boolean',
        'starts_at'=>'datetime','expires_at'=>'datetime',
        'applicable_categories'=>'array','applicable_items'=>'array',
    ];
    public function getIsValidAttribute(): bool {
        if (!$this->is_active) return false;
        if ($this->starts_at && now()->lt($this->starts_at)) return false;
        if ($this->expires_at && now()->gt($this->expires_at)) return false;
        if ($this->usage_limit && $this->usage_count >= $this->usage_limit) return false;
        return true;
    }
    public function calculateDiscount(float $subtotal): float {
        if ($subtotal < $this->minimum_order) return 0;
        $discount = $this->type === 'percentage' ? ($subtotal * $this->value / 100) : $this->value;
        if ($this->maximum_discount) $discount = min($discount, $this->maximum_discount);
        return round($discount, 2);
    }
    public function scopeActive($q) { return $q->where('is_active',true)->where(function($q){ $q->whereNull('expires_at')->orWhere('expires_at','>=',now()); }); }
}
