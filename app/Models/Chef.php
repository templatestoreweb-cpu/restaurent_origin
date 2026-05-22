<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Chef extends Model {
    use HasFactory, SoftDeletes, HasSlug;
    protected $fillable = ['name','slug','title','bio','image','specialty','experience_years','social_links','is_featured','is_active','sort_order'];
    protected $casts = ['social_links'=>'array','is_featured'=>'boolean','is_active'=>'boolean'];
    public function getImageUrlAttribute(): string {
        return $this->image ? (str_starts_with($this->image,'http') ? $this->image : asset('storage/'.$this->image)) : asset('images/placeholder-chef.jpg');
    }
    public function getSlugOptions(): SlugOptions { return SlugOptions::create()->generateSlugsFrom('name')->saveSlugsTo('slug'); }
    public function scopeActive($q) { return $q->where('is_active',true); }
    public function scopeFeatured($q) { return $q->where('is_featured',true); }
}
