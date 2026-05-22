<?php
// Branch.php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'name','slug','description','phone','email','address','city','state',
        'country','zip_code','latitude','longitude','google_maps_url','is_main','is_active','sort_order',
    ];
    protected $casts = ['is_main'=>'boolean','is_active'=>'boolean','latitude'=>'decimal:8','longitude'=>'decimal:8'];
    public function openingHours(): HasMany { return $this->hasMany(OpeningHour::class)->orderByRaw("FIELD(day,'monday','tuesday','wednesday','thursday','friday','saturday','sunday')"); }
    public function orders(): HasMany { return $this->hasMany(Order::class); }
    public function reservations(): HasMany { return $this->hasMany(Reservation::class); }
    public function scopeActive($q) { return $q->where('is_active', true); }
    public function getTodayHoursAttribute(): ?OpeningHour {
        $day = strtolower(now()->format('l'));
        return $this->openingHours->firstWhere('day', $day);
    }
    public function getIsOpenNowAttribute(): bool {
        $hours = $this->today_hours;
        if (!$hours || $hours->is_closed) return false;
        $now = now()->format('H:i');
        return $now >= $hours->open_time && $now <= $hours->close_time;
    }
}
