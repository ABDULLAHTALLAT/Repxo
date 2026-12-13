<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nutritionist;
use Illuminate\Http\Request;

class NutritionistController extends Controller
{
    public function index()
    {
        return view('admin.nutritionists.index', ['nutritionists' => Nutritionist::withCount(['members', 'dietPlans'])->orderByDesc('active')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.nutritionists.form', ['nutritionist' => new Nutritionist(['active' => true])]);
    }

    public function store(Request $request)
    {
        Nutritionist::create($this->validated($request));

        return redirect()->route('admin.nutritionists.index')->with('success', 'تم إضافة أخصائي التغذية');
    }

    public function edit(Nutritionist $nutritionist)
    {
        return view('admin.nutritionists.form', compact('nutritionist'));
    }

    public function update(Request $request, Nutritionist $nutritionist)
    {
        $nutritionist->update($this->validated($request));

        return redirect()->route('admin.nutritionists.index')->with('success', 'تم التحديث');
    }

    public function destroy(Nutritionist $nutritionist)
    {
        $nutritionist->delete();

        return back()->with('success', 'تم الحذف');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'], 'phone' => ['nullable', 'string', 'max:30'], 'email' => ['nullable', 'email'],
            'specialty' => ['nullable', 'string', 'max:120'], 'bio' => ['nullable', 'string'],
        ]);
        $data['active'] = $request->boolean('active');

        return $data;
    }
}
