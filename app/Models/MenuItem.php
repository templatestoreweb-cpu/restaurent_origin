<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class MenuItem extends Model
{
    use HasFactory, SoftDeletes, HasSlug;

    protected $fillable = [
        'category_id', 'name', 'slug', 'short_description', 'description',
        'price', 'sale_price', 'image', 'gallery_images',
        'is_featured', 'is_available', 'is_vegetarian', 'is_vegan',
        'is_gluten_free', 'is_spicy', 'is_new', 'is_popular',
        'allergens', 'nutritional_info', 'preparation_time', 'serving_size',
        'availability', 'sort_order', 'total_orders', 'average_rating',
        'reviews_count', 'seo_meta',
    ];

    protected $casts = [
        'price'             => 'decimal:2',
        'sale_price'        => 'decimal:2',
        'average_rating'    => 'decimal:2',
        'is_featured'       => 'boolean',
        'is_available'      => 'boolean',
        'is_vegetarian'     => 'boolean',
        'is_vegan'          => 'boolean',
        'is_gluten_free'    => 'boolean',
        'is_spicy'          => 'boolean',
        'is_new'            => 'boolean',
        'is_popular'        => 'boolean',
        'gallery_images'    => 'array',
        'allergens'         => 'array',
        'nutritional_info'  => 'array',
        'seo_meta'          => 'array',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(MenuItemVariant::class)->orderBy('sort_order');
    }

    public function addons(): HasMany
    {
        return $this->hasMany(MenuItemAddon::class)->where('is_available', true);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('status', 'approved');
    }

    public function pendingReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('status', 'pending');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function wishlistedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'wishlists')->withTimestamps();
    }

    // ─── Accessors ────────────────────────────────────────────────────────────

    public function getEffectivePriceAttribute(): float
    {
        return $this->sale_price ?? $this->price;
    }

    public function getIsOnSaleAttribute(): bool
    {
        return ! is_null($this->sale_price) && $this->sale_price < $this->price;
    }

    public function getDiscountPercentageAttribute(): int
    {
        if (! $this->is_on_sale) return 0;
        return (int) round((($this->price - $this->sale_price) / $this->price) * 100);
    }

    public function getFormattedPriceAttribute(): string
    {
        return '$' . number_format($this->effective_price, 2);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? (str_starts_with($this->image, 'http') ? $this->image : asset('storage/' . $this->image))
            : asset('images/placeholder-dish.jpg');
    }

    public function getStarRatingAttribute(): array
    {
        $rating = $this->average_rating;
        $stars = [];
        for ($i = 1; $i <= 5; $i++) {
            if ($rating >= $i) {
                $stars[] = 'full';
            } elseif ($rating >= $i - 0.5) {
                $stars[] = 'half';
            } else {
                $stars[] = 'empty';
            }
        }
        return $stars;
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopePopular($query)
    {
        return $query->where('is_popular', true)->orderByDesc('total_orders');
    }

    public function scopeByCategory($query, int $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeVegetarian($query)
    {
        return $query->where('is_vegetarian', true);
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'LIKE', "%{$term}%")
              ->orWhere('short_description', 'LIKE', "%{$term}%");
        });
    }

    // ─── Slug ─────────────────────────────────────────────────────────────────

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // ─── Methods ─────────────────────────────────────────────────────────────

    public function updateRating(): void
    {
        $this->update([
            'average_rating' => $this->reviews()->avg('rating') ?? 0,
            'reviews_count'  => $this->reviews()->count(),
        ]);
    }

    public function incrementOrders(): void
    {
        $this->increment('total_orders');
    }
}
