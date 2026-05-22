<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MenuItemAddon extends Model {
    protected $fillable = ['menu_item_id','name','price','is_available'];
    protected $casts = ['price'=>'decimal:2','is_available'=>'boolean'];
    public function menuItem() { return $this->belongsTo(MenuItem::class); }
}
