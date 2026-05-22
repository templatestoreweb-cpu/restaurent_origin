<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class BlogCategory extends Model {
    use HasFactory, HasSlug;
    protected $fillable = ['name','slug','description','image','is_active','sort_order'];
    protected $casts = ['is_active'=>'boolean'];
    public function posts(): HasMany { return $this->hasMany(BlogPost::class)->where('status','published'); }
    public function getSlugOptions(): SlugOptions { return SlugOptions::create()->generateSlugsFrom('name')->saveSlugsTo('slug'); }
    public function scopeActive($q) { return $q->where('is_active',true); }
    public function getRouteKeyName(): string { return 'slug'; }
}
