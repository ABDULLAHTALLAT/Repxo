<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkoutPlan extends Model
{
    protected $fillable = ['member_id', 'trainer_id', 'title', 'goal', 'starts_at', 'ends_at', 'active', 'notes'];

    protected $casts = ['starts_at' => 'date', 'ends_at' => 'date', 'active' => 'boolean'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function trainer()
    {
        return $this->belongsTo(Trainer::class);
    }

    public function days()
    {
        return $this->hasMany(WorkoutDay::class)->orderBy('sort_order')->orderBy('id');
    }
}
