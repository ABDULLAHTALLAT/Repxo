<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['member_id', 'total', 'discount', 'notes', 'created_by'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->morphMany(Payment::class, 'payable');
    }

    public function getNetAttribute()
    {
        return $this->total - $this->discount;
    }

    public function getPaidAttribute()
    {
        return $this->payments->sum('amount');
    }

    public function getRemainingAttribute()
    {
        return max(0, $this->net - $this->paid);
    }
}
