<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class BlogPost extends Model {
    use HasFactory, SoftDeletes, HasSlug;
    protected $fillable = ['blog_category_id','author_id','title','slug','excerpt','content','featured_image','tags','status','published_at','views_count','allow_comments','is_featured','seo_meta'];
    protected $casts = ['tags'=>'array','published_at'=>'datetime','allow_comments'=>'boolean','is_featured'=>'boolean','seo_meta'=>'array'];
    public function category(): BelongsTo { return $this->belongsTo(BlogCategory::class, 'blog_category_id'); }
    public function author(): BelongsTo { return $this->belongsTo(User::class, 'author_id'); }
    public function getImageUrlAttribute(): string { return $this->featured_image ? (str_starts_with($this->featured_image,'http') ? $this->featured_image : asset('storage/'.$this->featured_image)) : asset('images/placeholder-blog.jpg'); }
    public function getReadingTimeAttribute(): int { return max(1, (int)ceil(str_word_count(strip_tags($this->content)) / 200)); }
    public function getSlugOptions(): SlugOptions { return SlugOptions::create()->generateSlugsFrom('title')->saveSlugsTo('slug'); }
    public function scopePublished($q) { return $q->where('status','published')->where('published_at','<=',now()); }
    public function scopeFeatured($q) { return $q->where('is_featured',true); }
    public function getRouteKeyName(): string { return 'slug'; }
    public function incrementViews(): void { $this->increment('views_count'); }
}
