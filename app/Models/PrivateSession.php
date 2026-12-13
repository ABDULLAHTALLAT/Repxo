<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivateSession extends Model
{
    protected $fillable = ['member_id', 'trainer_id', 'starts_at', 'duration_minutes', 'price', 'trainer_fee', 'status', 'notes'];

    protected $casts = ['starts_at' => 'datetime'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function trainer()
    {
        return $this->belongsTo(Trainer::class);
    }

    public function payments()
    {
        return $this->morphMany(Payment::class, 'payable');
    }

    public function getStatusLabelAttribute(): string
    {
        return config('gym.session_status')[$this->status] ?? $this->status;
    }
}
