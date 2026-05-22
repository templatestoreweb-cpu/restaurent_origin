<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Event extends Model {
    use HasFactory, SoftDeletes, HasSlug;
    protected $fillable = ['title','slug','short_description','description','image','start_date','end_date','price','capacity','available_seats','location','branch_id','status','is_featured','seo_meta'];
    protected $casts = ['start_date'=>'datetime','end_date'=>'datetime','price'=>'decimal:2','is_featured'=>'boolean','seo_meta'=>'array'];
    public function branch() { return $this->belongsTo(Branch::class); }
    public function getImageUrlAttribute(): string { return $this->image ? (str_starts_with($this->image,'http') ? $this->image : asset('storage/'.$this->image)) : asset('images/placeholder-event.jpg'); }
    public function getSlugOptions(): SlugOptions { return SlugOptions::create()->generateSlugsFrom('title')->saveSlugsTo('slug'); }
    public function scopeUpcoming($q) { return $q->where('status','upcoming')->where('start_date','>=',now()); }
    public function scopeFeatured($q) { return $q->where('is_featured',true); }
    public function getRouteKeyName(): string { return 'slug'; }
}
