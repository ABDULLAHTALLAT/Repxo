<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nutritionist extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'specialty', 'bio', 'active'];

    protected $casts = ['active' => 'boolean'];

    public function members()
    {
        return $this->hasMany(Member::class);
    }

    public function dietPlans()
    {
        return $this->hasMany(DietPlan::class);
    }
}
