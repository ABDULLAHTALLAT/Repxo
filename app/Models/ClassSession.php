<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassSession extends Model
{
    protected $fillable = ['title', 'trainer_id', 'starts_at', 'ends_at', 'capacity', 'room', 'status', 'description'];

    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime'];

    public function trainer()
    {
        return $this->belongsTo(Trainer::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function activeBookings()
    {
        return $this->hasMany(Booking::class)->whereIn('status', ['booked', 'attended']);
    }

    public function getDurationAttribute(): int
    {
        return (int) $this->starts_at->diffInMinutes($this->ends_at);
    }

    public function getStatusLabelAttribute(): string
    {
        return config('gym.session_status')[$this->status] ?? $this->status;
    }
}
