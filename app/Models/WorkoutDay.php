<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkoutDay extends Model
{
    protected $fillable = ['workout_plan_id', 'title', 'muscle_group', 'weekday', 'sort_order'];

    public function plan()
    {
        return $this->belongsTo(WorkoutPlan::class, 'workout_plan_id');
    }

    public function items()
    {
        return $this->hasMany(WorkoutDayExercise::class)->orderBy('sort_order')->orderBy('id');
    }

    public function getWeekdayLabelAttribute(): ?string
    {
        return $this->weekday === null ? null : (config('gym.weekdays')[$this->weekday] ?? null);
    }
}
