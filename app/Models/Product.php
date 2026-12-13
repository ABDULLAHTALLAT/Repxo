<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'sku', 'category', 'price', 'cost', 'stock', 'description', 'active'];

    protected $casts = ['active' => 'boolean'];
}
