<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Trainer extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'specialty', 'session_rate', 'class_rate', 'bio', 'active'];

    protected $casts = ['active' => 'boolean'];

    public function classSessions()
    {
        return $this->hasMany(ClassSession::class);
    }

    public function privateSessions()
    {
        return $this->hasMany(PrivateSession::class);
    }

    /** إحصائيات الكابتن عن شهر معيّن */
    public function monthlyStats(?Carbon $month = null): array
    {
        $month = $month ?: now();
        $from = $month->copy()->startOfMonth();
        $to = $month->copy()->endOfMonth();

        $classes = $this->classSessions()->whereBetween('starts_at', [$from, $to])->where('status', '!=', 'cancelled');
        $classesTotal = (clone $classes)->count();
        $classesDone = (clone $classes)->where('status', 'completed')->count();
        $classIds = (clone $classes)->pluck('id');
        $attendees = Booking::whereIn('class_session_id', $classIds)->where('status', 'attended')->count();

        $private = $this->privateSessions()->whereBetween('starts_at', [$from, $to])->where('status', 'completed');
        $privateDone = (clone $private)->count();
        $privateMembers = (clone $private)->distinct()->count('member_id');
        $privateEarn = (float) (clone $private)->sum('trainer_fee');
        $privateRevenue = (float) (clone $private)->sum('price');

        $classEarn = $classesDone * (float) $this->class_rate;

        return [
            'classes_total' => $classesTotal,
            'classes_done' => $classesDone,
            'attendees' => $attendees,
            'private_done' => $privateDone,
            'private_members' => $privateMembers,
            'private_revenue' => $privateRevenue,
            'private_earn' => $privateEarn,
            'class_earn' => $classEarn,
            'total_earn' => $privateEarn + $classEarn,
            'total_sessions' => $classesDone + $privateDone,
        ];
    }
}
