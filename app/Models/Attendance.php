<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = ['member_id', 'checked_in_at', 'checked_out_at'];

    protected $casts = ['checked_in_at' => 'datetime', 'checked_out_at' => 'datetime'];

    public function getMinutesAttribute(): ?int
    {
        return $this->checked_out_at ? (int) $this->checked_in_at->diffInMinutes($this->checked_out_at) : null;
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
