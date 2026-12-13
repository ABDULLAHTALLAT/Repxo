<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'user_id', 'code', 'qr_token', 'name', 'phone', 'email', 'gender', 'birth_date', 'height', 'weight',
        'goal', 'emergency_phone', 'notes', 'joined_at', 'status', 'nutritionist_id',
    ];

    protected $casts = ['birth_date' => 'date', 'joined_at' => 'date'];

    protected static function booted(): void
    {
        // كل مشترك يحصل تلقائيًا على كود QR عشوائي فريد (لا يمكن تخمينه ولا يتكرر)
        static::creating(function (Member $m) {
            $m->qr_token ??= static::newQrToken();
        });
    }

    /** مثال: GP-7K3F9QX2M4TD8WNA — 16 حرفًا عشوائيًا (80 بت) مع فحص عدم التكرار */
    public static function newQrToken(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $token = 'GP-';
            foreach (str_split(random_bytes(16)) as $i => $byte) {
                $token .= $alphabet[ord($byte) % 32];
            }
        } while (static::where('qr_token', $token)->exists());

        return $token;
    }

    /** البحث بالـ QR أو كود العضوية أو الهاتف */
    public static function findByScan(string $value): ?self
    {
        $value = trim($value);

        return static::with('activeSubscriptions')
            ->where('qr_token', $value)->orWhere('code', $value)->orWhere('phone', $value)->first();
    }

    public function purchases()
    {
        return $this->hasMany(Order::class)->latest();
    }

    public static function nextCode(): string
    {
        $n = (int) static::max('id') + 1;
        do {
            $code = 'GYM'.str_pad((string) $n++, 5, '0', STR_PAD_LEFT);
        } while (static::where('code', $code)->exists());

        return $code;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class)->latest('ends_at');
    }

    public function activeSubscriptions()
    {
        return $this->hasMany(Subscription::class)
            ->where('status', 'active')
            ->whereDate('starts_at', '<=', today())
            ->whereDate('ends_at', '>=', today());
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function privateSessions()
    {
        return $this->hasMany(PrivateSession::class);
    }

    public function workoutPlans()
    {
        return $this->hasMany(WorkoutPlan::class);
    }

    public function workoutLogs()
    {
        return $this->hasMany(WorkoutLog::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function nutritionist()
    {
        return $this->belongsTo(Nutritionist::class);
    }

    public function assessments()
    {
        return $this->hasMany(BodyAssessment::class)->orderByDesc('measured_at')->orderByDesc('id');
    }

    public function dietPlans()
    {
        return $this->hasMany(DietPlan::class)->latest();
    }

    public function currentSubscription(): ?Subscription
    {
        return $this->activeSubscriptions()->orderByDesc('ends_at')->first();
    }

    public function getIsActiveAttribute(): bool
    {
        return $this->relationLoaded('activeSubscriptions')
            ? $this->activeSubscriptions->isNotEmpty()
            : $this->activeSubscriptions()->exists();
    }

    public function getAgeAttribute(): ?int
    {
        return $this->birth_date?->age;
    }
}
