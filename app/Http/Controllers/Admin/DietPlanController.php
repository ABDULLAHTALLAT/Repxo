<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DietMeal;
use App\Models\DietPlan;
use App\Models\Member;
use App\Models\Nutritionist;
use Illuminate\Http\Request;

class DietPlanController extends Controller
{
    public function index(Request $request)
    {
        $q = DietPlan::with('member', 'nutritionist')->withCount('meals')->latest();
        if ($request->member_id) {
            $q->where('member_id', $request->member_id);
        }

        return view('admin.diet-plans.index', ['plans' => $q->paginate(15)->withQueryString()]);
    }

    public function create(Request $request)
    {
        return view('admin.diet-plans.form', $this->formData(new DietPlan(['member_id' => $request->member_id, 'active' => true, 'starts_at' => today(), 'water_l' => 2.5, 'calories' => 2200])));
    }

    public function store(Request $request)
    {
        $plan = DietPlan::create($this->validated($request));

        return redirect()->route('admin.diet-plans.show', $plan)->with('success', 'تم إنشاء البرنامج — أضف الوجبات');
    }

    public function show(DietPlan $dietPlan)
    {
        $dietPlan->load('member', 'nutritionist', 'meals');

        return view('admin.diet-plans.show', ['plan' => $dietPlan]);
    }

    public function edit(DietPlan $dietPlan)
    {
        return view('admin.diet-plans.form', $this->formData($dietPlan));
    }

    public function update(Request $request, DietPlan $dietPlan)
    {
        $dietPlan->update($this->validated($request));

        return redirect()->route('admin.diet-plans.show', $dietPlan)->with('success', 'تم التحديث');
    }

    public function destroy(DietPlan $dietPlan)
    {
        $dietPlan->delete();

        return redirect()->route('admin.diet-plans.index')->with('success', 'تم حذف البرنامج');
    }

    public function storeMeal(Request $request, DietPlan $dietPlan)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'], 'meal_time' => ['nullable', 'string', 'max:8'], 'foods' => ['nullable', 'string'],
            'calories' => ['nullable', 'integer', 'min:0'], 'protein_g' => ['nullable', 'integer', 'min:0'], 'carbs_g' => ['nullable', 'integer', 'min:0'], 'fat_g' => ['nullable', 'integer', 'min:0'],
        ]);
        foreach (['calories', 'protein_g', 'carbs_g', 'fat_g'] as $k) {
            $data[$k] = (int) ($data[$k] ?? 0);
        }
        $data['sort_order'] = (int) $dietPlan->meals()->max('sort_order') + 1;
        $dietPlan->meals()->create($data);

        return back()->with('success', 'تمت إضافة الوجبة');
    }

    public function destroyMeal(DietMeal $meal)
    {
        $meal->delete();

        return back()->with('success', 'تم حذف الوجبة');
    }

    private function formData(DietPlan $p): array
    {
        return ['plan' => $p, 'members' => Member::orderBy('name')->get(['id', 'name', 'code']), 'nutritionists' => Nutritionist::where('active', true)->orderBy('name')->get()];
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'member_id' => ['required', 'exists:members,id'], 'nutritionist_id' => ['nullable', 'exists:nutritionists,id'], 'title' => ['required', 'string', 'max:150'],
            'goal' => ['nullable', 'string', 'max:100'], 'calories' => ['required', 'integer', 'min:800', 'max:8000'], 'protein_g' => ['required', 'integer', 'min:0'],
            'carbs_g' => ['required', 'integer', 'min:0'], 'fat_g' => ['required', 'integer', 'min:0'], 'water_l' => ['required', 'numeric', 'min:0.5', 'max:10'],
            'starts_at' => ['nullable', 'date'], 'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'], 'notes' => ['nullable', 'string'],
        ]);
        $data['active'] = $request->boolean('active');

        return $data;
    }
}
