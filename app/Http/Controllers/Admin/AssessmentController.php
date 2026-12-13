<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BodyAssessment;
use App\Models\DietPlan;
use App\Models\Member;
use App\Models\Nutritionist;
use App\Models\WorkoutPlan;
use App\Services\BodyAnalyzer;
use App\Services\BodyAvatar;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AssessmentController extends Controller
{
    public function index(Request $request)
    {
        $q = BodyAssessment::with('member', 'nutritionist')->orderByDesc('measured_at')->orderByDesc('id');
        if ($request->member_id) {
            $q->where('member_id', $request->member_id);
        }

        return view('admin.assessments.index', ['assessments' => $q->paginate(15)->withQueryString()]);
    }

    public function create(Request $request)
    {
        $last = $request->member_id ? BodyAssessment::where('member_id', $request->member_id)->latest('measured_at')->first() : null;
        $a = new BodyAssessment(array_merge(
            ['measured_at' => today(), 'activity_level' => 'moderate', 'goal' => 'fitness', 'experience' => 'beginner', 'days_per_week' => 4, 'member_id' => $request->member_id],
            $last ? $last->only(['height_cm', 'activity_level', 'goal', 'experience', 'days_per_week', 'nutritionist_id']) : []
        ));

        return view('admin.assessments.form', $this->formData($a));
    }

    public function store(Request $request)
    {
        $a = BodyAssessment::create($this->validated($request));

        return redirect()->route('admin.assessments.show', $a)->with('success', 'تم حفظ القياسات وتحليل الجسم');
    }

    public function show(BodyAssessment $assessment)
    {
        $assessment->load('member', 'nutritionist');
        $an = (new BodyAnalyzer($assessment->member, $assessment))->analyze();
        $rec = (new BodyAnalyzer($assessment->member, $assessment))->recommend($an);

        return view('admin.assessments.show', [
            'a' => $assessment, 'an' => $an, 'rec' => $rec,
            'avatar' => BodyAvatar::svg($assessment, $an, $assessment->member->gender !== 'female'),
            'history' => BodyAssessment::where('member_id', $assessment->member_id)->orderBy('measured_at')->get(['measured_at', 'weight_kg', 'body_fat_pct', 'waist']),
        ]);
    }

    public function edit(BodyAssessment $assessment)
    {
        return view('admin.assessments.form', $this->formData($assessment));
    }

    public function update(Request $request, BodyAssessment $assessment)
    {
        $assessment->update($this->validated($request));

        return redirect()->route('admin.assessments.show', $assessment)->with('success', 'تم تحديث القياسات');
    }

    public function destroy(BodyAssessment $assessment)
    {
        $assessment->delete();

        return redirect()->route('admin.assessments.index')->with('success', 'تم حذف التقييم');
    }

    /** إنشاء جدول تمرين للمشترك من التوصيات */
    public function createWorkout(BodyAssessment $assessment)
    {
        $m = $assessment->member;
        $an = ($ba = new BodyAnalyzer($m, $assessment))->analyze();
        $rec = $ba->recommend($an);

        $m->workoutPlans()->update(['active' => false]);
        $plan = WorkoutPlan::create([
            'member_id' => $m->id, 'trainer_id' => null, 'title' => 'برنامج مقترح — '.$rec['split'],
            'goal' => BodyAnalyzer::GOALS[$assessment->goal] ?? null, 'starts_at' => today(), 'active' => true,
            'notes' => 'تم إنشاؤه من تحليل الجسم. '.$rec['scheme']['note'].' | الإيقاع: '.$rec['scheme']['tempo'],
        ]);
        foreach ($rec['days'] as $i => $d) {
            $day = $plan->days()->create(['title' => $d['title'], 'muscle_group' => $d['main'], 'weekday' => $d['weekday'], 'sort_order' => $i]);
            foreach ($d['items'] as $k => $it) {
                $day->items()->create([
                    'exercise_id' => $it['exercise']->id, 'sets' => $it['sets'], 'reps' => $it['reps'], 'rest_seconds' => $it['rest'], 'sort_order' => $k,
                    'notes' => $it['priority'] ? 'عضلة ذات أولوية عندك' : null,
                ]);
            }
        }

        return redirect()->route('admin.workout-plans.show', $plan)->with('success', 'تم إنشاء جدول التمرين من التوصيات — راجعه وعدّل عليه');
    }

    /** إنشاء برنامج تغذية مقترح */
    public function createDiet(BodyAssessment $assessment)
    {
        $m = $assessment->member;
        $an = ($ba = new BodyAnalyzer($m, $assessment))->analyze();
        $m->dietPlans()->update(['active' => false]);
        $plan = DietPlan::create([
            'member_id' => $m->id, 'nutritionist_id' => $assessment->nutritionist_id ?? $m->nutritionist_id, 'assessment_id' => $assessment->id,
            'title' => 'برنامج تغذية — '.(BodyAnalyzer::GOALS[$assessment->goal] ?? ''), 'goal' => BodyAnalyzer::GOALS[$assessment->goal] ?? null,
            'calories' => $an['goal_calories'], 'protein_g' => $an['protein'], 'carbs_g' => $an['carbs'], 'fat_g' => $an['fat'], 'water_l' => $an['water'],
            'starts_at' => today(), 'active' => true, 'notes' => 'برنامج مبدئي مبني على القياسات. يراجعه أخصائي التغذية ويعدّل حسب الحالة.',
        ]);
        $plan->meals()->createMany($ba->mealTemplate($an));

        return redirect()->route('admin.diet-plans.show', $plan)->with('success', 'تم إنشاء برنامج التغذية — راجعه وعدّل الوجبات');
    }

    private function formData(BodyAssessment $a): array
    {
        return [
            'a' => $a,
            'members' => Member::orderBy('name')->get(['id', 'name', 'code']),
            'nutritionists' => Nutritionist::where('active', true)->orderBy('name')->get(),
        ];
    }

    private function validated(Request $request): array
    {
        $num = ['nullable', 'numeric', 'min:1', 'max:300'];
        $data = $request->validate([
            'member_id' => ['required', 'exists:members,id'], 'nutritionist_id' => ['nullable', 'exists:nutritionists,id'],
            'measured_at' => ['required', 'date'], 'height_cm' => ['required', 'numeric', 'min:100', 'max:230'], 'weight_kg' => ['required', 'numeric', 'min:30', 'max:300'],
            'body_fat_pct' => ['nullable', 'numeric', 'min:3', 'max:60'], 'muscle_mass_kg' => $num, 'water_pct' => ['nullable', 'numeric', 'min:20', 'max:80'],
            'neck' => $num, 'shoulders' => $num, 'chest' => $num, 'waist' => $num, 'hip' => $num, 'arm' => $num, 'forearm' => $num, 'thigh' => $num, 'calf' => $num, 'wrist' => $num,
            'activity_level' => ['required', Rule::in(array_keys(BodyAnalyzer::ACTIVITY))], 'goal' => ['required', Rule::in(array_keys(BodyAnalyzer::GOALS))],
            'experience' => ['required', Rule::in(array_keys(BodyAnalyzer::LEVELS))], 'days_per_week' => ['required', 'integer', 'between:2,6'], 'notes' => ['nullable', 'string'],
        ]);

        return $data;
    }
}
