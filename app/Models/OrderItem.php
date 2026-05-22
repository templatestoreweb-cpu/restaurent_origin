<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'menu_item_id', 'variant_id', 'name', 'variant_name',
        'quantity', 'unit_price', 'total_price', 'selected_addons', 'special_instructions',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2', 'total_price' => 'decimal:2',
        'selected_addons' => 'array',
    ];

    public function order(): BelongsTo { return $this->belongsTo(Order::class); }
    public function menuItem(): BelongsTo { return $this->belongsTo(MenuItem::class); }
    public function variant(): BelongsTo { return $this->belongsTo(MenuItemVariant::class); }
}
