<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'user_id','menu_item_id','order_id','rating','title','content',
        'images','status','admin_reply','replied_at','is_verified_purchase','helpful_count',
    ];
    protected $casts = ['rating'=>'integer','images'=>'array','is_verified_purchase'=>'boolean','replied_at'=>'datetime'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function menuItem(): BelongsTo { return $this->belongsTo(MenuItem::class); }
    public function order(): BelongsTo { return $this->belongsTo(Order::class); }
    public function scopeApproved($q) { return $q->where('status','approved'); }
    protected static function boot() {
        parent::boot();
        static::saved(function($review) { $review->menuItem?->updateRating(); });
        static::deleted(function($review) { $review->menuItem?->updateRating(); });
    }
}
