<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = ['name', 'duration_days', 'price', 'description', 'active'];

    protected $casts = ['active' => 'boolean'];

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}
