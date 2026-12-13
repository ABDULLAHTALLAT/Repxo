<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = ['member_id', 'plan_id', 'starts_at', 'ends_at', 'price', 'discount', 'status', 'notes'];

    protected $casts = ['starts_at' => 'date', 'ends_at' => 'date'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function payments()
    {
        return $this->morphMany(Payment::class, 'payable');
    }

    public function getNetAttribute()
    {
        return $this->price - $this->discount;
    }

    public function getPaidAttribute()
    {
        return $this->payments->sum('amount');
    }

    public function getRemainingAttribute()
    {
        return max(0, $this->net - $this->paid);
    }

    public function getDaysLeftAttribute(): int
    {
        return (int) today()->diffInDays($this->ends_at, false);
    }

    /** active | upcoming | expired | cancelled */
    public function getStateAttribute(): string
    {
        if ($this->status === 'cancelled') {
            return 'cancelled';
        }
        if ($this->ends_at->lt(today())) {
            return 'expired';
        }
        if ($this->starts_at->gt(today())) {
            return 'upcoming';
        }

        return 'active';
    }

    public function getStateLabelAttribute(): string
    {
        return ['active' => 'ساري', 'upcoming' => 'قادم', 'expired' => 'منتهي', 'cancelled' => 'ملغي'][$this->state];
    }

    public function getStateColorAttribute(): string
    {
        return ['active' => 'success', 'upcoming' => 'info', 'expired' => 'secondary', 'cancelled' => 'danger'][$this->state];
    }
}
