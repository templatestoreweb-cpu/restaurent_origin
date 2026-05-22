<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Category extends Model
{
    use HasFactory, SoftDeletes, HasSlug;

    protected $fillable = [
        'name', 'slug', 'description', 'image', 'icon',
        'parent_id', 'is_active', 'show_on_nav', 'sort_order',
    ];

    protected $casts = ['is_active' => 'boolean', 'show_on_nav' => 'boolean'];

    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class)->where('is_available', true)->orderBy('sort_order');
    }

    public function allMenuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class)->orderBy('sort_order');
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? (str_starts_with($this->image, 'http') ? $this->image : asset('storage/' . $this->image))
            : asset('images/placeholder-category.jpg');
    }

    public function scopeActive($query) { return $query->where('is_active', true); }
    public function scopeNavigation($query) { return $query->where('show_on_nav', true)->active(); }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()->generateSlugsFrom('name')->saveSlugsTo('slug');
    }

    public function getRouteKeyName(): string { return 'slug'; }
}
