<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DietPlan extends Model
{
    protected $fillable = ['member_id', 'nutritionist_id', 'assessment_id', 'title', 'goal', 'calories', 'protein_g', 'carbs_g', 'fat_g', 'water_l', 'starts_at', 'ends_at', 'active', 'notes'];

    protected $casts = ['starts_at' => 'date', 'ends_at' => 'date', 'active' => 'boolean'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function nutritionist()
    {
        return $this->belongsTo(Nutritionist::class);
    }

    public function meals()
    {
        return $this->hasMany(DietMeal::class)->orderBy('sort_order')->orderBy('id');
    }
}
