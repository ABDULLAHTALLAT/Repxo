<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkoutLog extends Model
{
    protected $fillable = ['member_id', 'workout_day_id', 'completed_on', 'duration_seconds'];

    protected $casts = ['completed_on' => 'date'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function day()
    {
        return $this->belongsTo(WorkoutDay::class, 'workout_day_id');
    }
}
