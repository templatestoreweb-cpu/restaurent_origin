<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model {
    use HasFactory;
    protected $fillable = ['name','email','phone','subject','message','status','admin_reply','replied_at','ip_address'];
    protected $casts = ['replied_at'=>'datetime'];
    public function scopeUnread($q) { return $q->where('status','unread'); }
}
