<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['member_id', 'payable_type', 'payable_id', 'amount', 'method', 'paid_at', 'note', 'received_by'];

    protected $casts = ['paid_at' => 'datetime'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function payable()
    {
        return $this->morphTo();
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function getMethodLabelAttribute(): string
    {
        return config('gym.payment_methods')[$this->method] ?? $this->method;
    }

    public function getPayableLabelAttribute(): string
    {
        return match ($this->payable_type) {
            Subscription::class => 'اشتراك',
            PrivateSession::class => 'حصة خاصة',
            Order::class => 'طلب منتجات',
            default => 'أخرى',
        };
    }

    /** تسجيل دفعة على (اشتراك / حصة خاصة / طلب) */
    public static function record(Model $payable, float $amount, string $method = 'cash', ?string $note = null): ?self
    {
        if ($amount <= 0) {
            return null;
        }

        return static::create([
            'member_id' => $payable->member_id,
            'payable_type' => $payable::class,
            'payable_id' => $payable->getKey(),
            'amount' => $amount,
            'method' => $method,
            'paid_at' => now(),
            'note' => $note,
            'received_by' => auth()->id(),
        ]);
    }
}
