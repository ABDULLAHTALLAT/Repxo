<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        return view('admin.plans.index', ['plans' => Plan::withCount('subscriptions')->orderBy('duration_days')->get()]);
    }

    public function create()
    {
        return view('admin.plans.form', ['plan' => new Plan(['active' => true, 'duration_days' => 30])]);
    }

    public function store(Request $request)
    {
        Plan::create($this->validated($request));

        return redirect()->route('admin.plans.index')->with('success', 'تم إضافة الباقة');
    }

    public function edit(Plan $plan)
    {
        return view('admin.plans.form', compact('plan'));
    }

    public function update(Request $request, Plan $plan)
    {
        $plan->update($this->validated($request));

        return redirect()->route('admin.plans.index')->with('success', 'تم تحديث الباقة');
    }

    public function destroy(Plan $plan)
    {
        if ($plan->subscriptions()->exists()) {
            return back()->with('error', 'لا يمكن حذف باقة عليها اشتراكات — يمكنك إيقافها بدلًا من ذلك');
        }
        $plan->delete();

        return back()->with('success', 'تم حذف الباقة');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:3650'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);
        $data['active'] = $request->boolean('active');

        return $data;
    }
}
