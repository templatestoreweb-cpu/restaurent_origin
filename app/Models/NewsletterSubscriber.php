<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class NewsletterSubscriber extends Model {
    protected $fillable = ['email','name','is_active','token','subscribed_at','unsubscribed_at'];
    protected $casts = ['is_active'=>'boolean','subscribed_at'=>'datetime','unsubscribed_at'=>'datetime'];
    protected static function boot() {
        parent::boot();
        static::creating(function($sub) { $sub->token = $sub->token ?? bin2hex(random_bytes(32)); $sub->subscribed_at = $sub->subscribed_at ?? now(); });
    }
    public function scopeActive($q) { return $q->where('is_active',true); }
}
