<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Models\Member;
use App\Models\Trainer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClassSessionController extends Controller
{
    public function index(Request $request)
    {
        $query = ClassSession::with('trainer')->withCount('activeBookings');

        if ($request->input('when') === 'past') {
            $query->where('starts_at', '<', now()->startOfDay())->orderByDesc('starts_at');
        } else {
            $query->where('starts_at', '>=', now()->startOfDay())->orderBy('starts_at');
        }
        if ($request->trainer_id) {
            $query->where('trainer_id', $request->trainer_id);
        }

        return view('admin.classes.index', [
            'sessions' => $query->paginate(15)->withQueryString(),
            'trainers' => Trainer::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.classes.form', [
            'session' => new ClassSession(['capacity' => 20, 'starts_at' => now()->addDay()->setTime(18, 0), 'ends_at' => now()->addDay()->setTime(19, 0)]),
            'trainers' => Trainer::where('active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $request->validate(['repeat_weeks' => ['nullable', 'integer', 'min:1', 'max:12']]);
        $weeks = (int) $request->input('repeat_weeks', 1);
        $start = Carbon::parse($data['starts_at']);
        $minutes = (int) $data['duration_minutes'];

        for ($i = 0; $i < $weeks; $i++) {
            $s = $start->copy()->addWeeks($i);
            ClassSession::create([
                'title' => $data['title'], 'trainer_id' => $data['trainer_id'],
                'starts_at' => $s, 'ends_at' => $s->copy()->addMinutes($minutes),
                'capacity' => $data['capacity'], 'room' => $data['room'] ?? null, 'description' => $data['description'] ?? null,
            ]);
        }

        return redirect()->route('admin.class-sessions.index')->with('success', $weeks > 1 ? "تم إنشاء $weeks حصص أسبوعية" : 'تم إنشاء الحصة');
    }

    public function show(ClassSession $classSession)
    {
        $classSession->load('trainer', 'bookings.member');
        $bookedIds = $classSession->bookings->pluck('member_id');

        return view('admin.classes.show', [
            'session' => $classSession,
            'members' => Member::whereHas('activeSubscriptions')->whereNotIn('id', $bookedIds)->orderBy('name')->get(['id', 'name', 'code']),
        ]);
    }

    public function edit(ClassSession $classSession)
    {
        return view('admin.classes.form', [
            'session' => $classSession,
            'trainers' => Trainer::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, ClassSession $classSession)
    {
        $data = $this->validated($request);
        $start = Carbon::parse($data['starts_at']);

        $classSession->update([
            'title' => $data['title'], 'trainer_id' => $data['trainer_id'],
            'starts_at' => $start, 'ends_at' => $start->copy()->addMinutes((int) $data['duration_minutes']),
            'capacity' => $data['capacity'], 'room' => $data['room'] ?? null, 'description' => $data['description'] ?? null,
        ]);

        return redirect()->route('admin.class-sessions.show', $classSession)->with('success', 'تم تحديث الحصة');
    }

    public function status(Request $request, ClassSession $classSession)
    {
        $request->validate(['status' => ['required', Rule::in(['scheduled', 'completed', 'cancelled'])]]);
        $classSession->update(['status' => $request->status]);

        if ($request->status === 'completed') {
            // اعتبر كل من لم تُسجَّل حالته "حضر"
            $classSession->bookings()->where('status', 'booked')->update(['status' => 'attended']);
        }

        return back()->with('success', 'تم تحديث حالة الحصة');
    }

    public function destroy(ClassSession $classSession)
    {
        $classSession->delete();

        return redirect()->route('admin.class-sessions.index')->with('success', 'تم حذف الحصة');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'trainer_id' => ['required', 'exists:trainers,id'],
            'starts_at' => ['required', 'date'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:300'],
            'capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'room' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string'],
        ]);
    }
}
