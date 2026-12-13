<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ClassSession;
use App\Models\Member;
use App\Models\WorkoutDay;
use App\Models\WorkoutLog;
use App\Models\WorkoutPlan;
use App\Services\BodyAnalyzer;
use App\Services\BodyAvatar;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    private function member(): Member
    {
        return Member::where('user_id', auth()->id())->firstOrFail();
    }

    private function activePlan(Member $member): ?WorkoutPlan
    {
        return $member->workoutPlans()->where('active', true)->with('days.items.exercise')->latest()->first();
    }

    public function home()
    {
        $member = $this->member();
        $plan = $this->activePlan($member);
        $todayDay = $plan?->days->firstWhere('weekday', now()->dayOfWeek);

        return view('portal.home', [
            'member' => $member,
            'subscription' => $member->currentSubscription(),
            'plan' => $plan,
            'todayDay' => $todayDay,
            'doneToday' => $todayDay ? $member->workoutLogs()->where('workout_day_id', $todayDay->id)->whereDate('completed_on', today())->exists() : false,
            'monthWorkouts' => $member->workoutLogs()->where('completed_on', '>=', now()->startOfMonth())->count(),
            'bookings' => $member->bookings()->with('classSession.trainer')
                ->whereHas('classSession', fn ($q) => $q->where('starts_at', '>=', now())->where('status', 'scheduled'))
                ->get()->sortBy('classSession.starts_at'),
            'privateSessions' => $member->privateSessions()->with('trainer')->where('status', 'scheduled')->where('starts_at', '>=', now())->orderBy('starts_at')->get(),
        ]);
    }

    public function schedule()
    {
        $member = $this->member();

        $sessions = ClassSession::with('trainer')->withCount('activeBookings')
            ->where('status', 'scheduled')->where('starts_at', '>=', now())
            ->where('starts_at', '<=', now()->addDays(14))->orderBy('starts_at')->get();

        return view('portal.schedule', [
            'member' => $member,
            'sessions' => $sessions->groupBy(fn ($s) => $s->starts_at->format('Y-m-d')),
            'myBookings' => $member->bookings()->whereIn('class_session_id', $sessions->pluck('id'))->get()->keyBy('class_session_id'),
            'isActive' => $member->is_active,
        ]);
    }

    public function book(ClassSession $classSession)
    {
        $member = $this->member();

        if (! $member->is_active) {
            return back()->with('error', 'اشتراكك غير ساري — برجاء التجديد من الاستقبال');
        }
        if ($classSession->status !== 'scheduled' || $classSession->starts_at->isPast()) {
            return back()->with('error', 'هذه الحصة غير متاحة للحجز');
        }
        if ($classSession->bookings()->where('member_id', $member->id)->exists()) {
            return back()->with('error', 'أنت محجوز بالفعل في هذه الحصة');
        }
        if ($classSession->activeBookings()->count() >= $classSession->capacity) {
            return back()->with('error', 'الحصة مكتملة العدد');
        }

        Booking::create(['member_id' => $member->id, 'class_session_id' => $classSession->id]);

        return back()->with('success', 'تم حجز مكانك في الحصة');
    }

    public function cancel(Booking $booking)
    {
        abort_unless($booking->member_id === $this->member()->id, 403);
        abort_if($booking->status !== 'booked', 403);

        $booking->delete();

        return back()->with('success', 'تم إلغاء الحجز');
    }

    public function body()
    {
        $member = $this->member();
        $a = $member->assessments()->first();
        $an = $a ? (new BodyAnalyzer($member, $a))->analyze() : null;

        return view('portal.body', [
            'member' => $member, 'a' => $a, 'an' => $an,
            'avatar' => $a ? BodyAvatar::svg($a, $an, $member->gender !== 'female') : null,
            'history' => $member->assessments()->get()->sortBy('measured_at')->values(),
        ]);
    }

    public function diet()
    {
        $member = $this->member();

        return view('portal.diet', [
            'member' => $member, 'plan' => $member->dietPlans()->where('active', true)->with('meals', 'nutritionist')->first(),
            'nutritionist' => $member->nutritionist,
        ]);
    }

    public function workouts()
    {
        $member = $this->member();
        $plan = $this->activePlan($member);

        return view('portal.workouts', [
            'member' => $member,
            'plan' => $plan,
            'doneIds' => $member->workoutLogs()->whereDate('completed_on', today())->pluck('workout_day_id')->all(),
        ]);
    }

    public function card()
    {
        return view('portal.card', ['member' => $this->member()]);
    }

    public function player(WorkoutDay $workoutDay)
    {
        $member = $this->member();
        $workoutDay->load('plan', 'items.exercise');
        abort_unless($workoutDay->plan->member_id === $member->id, 403);

        $payload = $workoutDay->items->map(fn ($i) => [
            'id' => $i->id,
            'name' => $i->exercise->name,
            'muscle' => $i->exercise->muscle_label,
            'equipment' => $i->exercise->equipment,
            'description' => $i->exercise->description,
            'steps' => $i->exercise->steps_list,
            'tips' => $i->exercise->tips,
            'video_kind' => $i->exercise->video_kind,
            'video_src' => $i->exercise->video_src,
            'sets' => $i->sets,
            'reps' => $i->reps,
            'rest' => $i->rest_seconds,
            'notes' => $i->notes,
        ])->values();

        return view('portal.player', ['day' => $workoutDay, 'payload' => $payload]);
    }

    public function complete(Request $request, WorkoutDay $workoutDay)
    {
        $member = $this->member();
        abort_unless($workoutDay->plan->member_id === $member->id, 403);

        WorkoutLog::updateOrCreate(
            ['member_id' => $member->id, 'workout_day_id' => $workoutDay->id, 'completed_on' => today()],
            ['duration_seconds' => min((int) $request->input('duration', 0), 86400)]
        );

        return redirect()->route('portal.home')->with('success', 'عاش يا بطل! تم تسجيل تمرين اليوم 💪');
    }
}
