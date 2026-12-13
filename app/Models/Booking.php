<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['member_id', 'class_session_id', 'status'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function classSession()
    {
        return $this->belongsTo(ClassSession::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return ['booked' => 'محجوز', 'attended' => 'حضر', 'no_show' => 'لم يحضر'][$this->status] ?? $this->status;
    }
}
