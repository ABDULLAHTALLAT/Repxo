<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BodyAssessment extends Model
{
    protected $fillable = [
        'member_id', 'nutritionist_id', 'measured_at', 'height_cm', 'weight_kg', 'body_fat_pct', 'muscle_mass_kg', 'water_pct',
        'neck', 'shoulders', 'chest', 'waist', 'hip', 'arm', 'forearm', 'thigh', 'calf', 'wrist',
        'activity_level', 'goal', 'experience', 'days_per_week', 'notes',
    ];

    protected $casts = ['measured_at' => 'date'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function nutritionist()
    {
        return $this->belongsTo(Nutritionist::class);
    }
}
