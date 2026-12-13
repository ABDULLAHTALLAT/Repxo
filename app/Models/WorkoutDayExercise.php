<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkoutDayExercise extends Model
{
    protected $fillable = ['workout_day_id', 'exercise_id', 'sets', 'reps', 'rest_seconds', 'notes', 'sort_order'];

    public function day()
    {
        return $this->belongsTo(WorkoutDay::class, 'workout_day_id');
    }

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }
}
