<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class OpeningHour extends Model {
    protected $fillable = ['branch_id','day','is_closed','open_time','close_time','break_start','break_end'];
    protected $casts = ['is_closed'=>'boolean'];
    public function branch() { return $this->belongsTo(Branch::class); }
    public function getFormattedHoursAttribute(): string {
        if ($this->is_closed) return 'Closed';
        return date('g:i A', strtotime($this->open_time)) . ' - ' . date('g:i A', strtotime($this->close_time));
    }
}
