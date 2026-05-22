<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GalleryItem extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['title','description','image','image_thumbnail','category','is_featured','is_active','sort_order'];
    protected $casts = ['is_featured'=>'boolean','is_active'=>'boolean'];
    public function getImageUrlAttribute(): string { return str_starts_with($this->image,'http') ? $this->image : asset('storage/'.$this->image); }
    public function scopeActive($q) { return $q->where('is_active',true); }
}
