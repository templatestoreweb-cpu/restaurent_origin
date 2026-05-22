<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MenuItemVariant extends Model {
    protected $fillable = ['menu_item_id','name','price','is_default','is_available','sort_order'];
    protected $casts = ['price'=>'decimal:2','is_default'=>'boolean','is_available'=>'boolean'];
    public function menuItem() { return $this->belongsTo(MenuItem::class); }
}
