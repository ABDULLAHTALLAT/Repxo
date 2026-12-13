<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DietMeal extends Model
{
    protected $fillable = ['diet_plan_id', 'name', 'meal_time', 'foods', 'calories', 'protein_g', 'carbs_g', 'fat_g', 'sort_order'];

    public function plan()
    {
        return $this->belongsTo(DietPlan::class, 'diet_plan_id');
    }
}
