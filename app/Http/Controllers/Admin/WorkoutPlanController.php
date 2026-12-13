<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use App\Models\Member;
use App\Models\Trainer;
use App\Models\WorkoutDay;
use App\Models\WorkoutDayExercise;
use App\Models\WorkoutPlan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WorkoutPlanController extends Controller
{
    public function index(Request $request)
    {
        $query = WorkoutPlan::with('member', 'trainer')->withCount('days')->latest();
        if ($request->member_id) {
            $query->where('member_id', $request->member_id);
        }

        return view('admin.workout-plans.index', ['plans' => $query->paginate(15)->withQueryString()]);
    }

    public function create(Request $request)
    {
        return view('admin.workout-plans.form', [
            'plan' => new WorkoutPlan(['member_id' => $request->member_id, 'active' => true, 'starts_at' => today()]),
            'members' => Member::orderBy('name')->get(['id', 'name', 'code']),
            'trainers' => Trainer::where('active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $plan = WorkoutPlan::create($this->validated($request));

        return redirect()->route('admin.workout-plans.show', $plan)->with('success', 'تم إنشاء الجدول — أضف الأيام والتمارين');
    }

    public function show(WorkoutPlan $workoutPlan)
    {
        $workoutPlan->load('member', 'trainer', 'days.items.exercise');

        return view('admin.workout-plans.show', [
            'plan' => $workoutPlan,
            'exercises' => Exercise::orderBy('muscle_group')->orderBy('name')->get(),
        ]);
    }

    public function edit(WorkoutPlan $workoutPlan)
    {
        return view('admin.workout-plans.form', [
            'plan' => $workoutPlan,
            'members' => Member::orderBy('name')->get(['id', 'name', 'code']),
            'trainers' => Trainer::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, WorkoutPlan $workoutPlan)
    {
        $workoutPlan->update($this->validated($request));

        return redirect()->route('admin.workout-plans.show', $workoutPlan)->with('success', 'تم تحديث الجدول');
    }

    public function destroy(WorkoutPlan $workoutPlan)
    {
        $workoutPlan->delete();

        return redirect()->route('admin.workout-plans.index')->with('success', 'تم حذف الجدول');
    }

    /* ---------- الأيام ---------- */
    public function storeDay(Request $request, WorkoutPlan $workoutPlan)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'muscle_group' => ['nullable', Rule::in(array_keys(config('gym.muscle_groups')))],
            'weekday' => ['nullable', 'integer', 'between:0,6'],
        ]);
        $data['sort_order'] = (int) $workoutPlan->days()->max('sort_order') + 1;
        $workoutPlan->days()->create($data);

        return back()->with('success', 'تمت إضافة اليوم');
    }

    public function destroyDay(WorkoutDay $workoutDay)
    {
        $workoutDay->delete();

        return back()->with('success', 'تم حذف اليوم');
    }

    /* ---------- تمارين اليوم ---------- */
    public function storeItem(Request $request, WorkoutDay $workoutDay)
    {
        $data = $request->validate([
            'exercise_id' => ['required', 'exists:exercises,id'],
            'sets' => ['required', 'integer', 'min:1', 'max:20'],
            'reps' => ['required', 'string', 'max:30'],
            'rest_seconds' => ['required', 'integer', 'min:0', 'max:600'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);
        $data['sort_order'] = (int) $workoutDay->items()->max('sort_order') + 1;
        $workoutDay->items()->create($data);

        return back()->with('success', 'تمت إضافة التمرين لليوم');
    }

    public function destroyItem(WorkoutDayExercise $item)
    {
        $item->delete();

        return back()->with('success', 'تم حذف التمرين من اليوم');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'trainer_id' => ['nullable', 'exists:trainers,id'],
            'title' => ['required', 'string', 'max:150'],
            'goal' => ['nullable', 'string', 'max:150'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'notes' => ['nullable', 'string'],
        ]);
        $data['active'] = $request->boolean('active');

        return $data;
    }
}
