<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $query = Subscription::with('member', 'plan', 'payments')->latest('id');

        match ($request->state) {
            'active' => $query->where('status', 'active')->whereDate('starts_at', '<=', today())->whereDate('ends_at', '>=', today()),
            'expired' => $query->where('status', 'active')->whereDate('ends_at', '<', today()),
            'expiring' => $query->where('status', 'active')->whereBetween('ends_at', [today(), today()->addDays(7)]),
            'cancelled' => $query->where('status', 'cancelled'),
            default => null,
        };

        if ($request->q) {
            $query->whereHas('member', fn ($m) => $m->where('name', 'like', "%{$request->q}%")->orWhere('phone', 'like', "%{$request->q}%"));
        }

        return view('admin.subscriptions.index', ['subscriptions' => $query->paginate(15)->withQueryString()]);
    }

    public function create(Request $request)
    {
        $member = $request->member_id ? Member::find($request->member_id) : null;
        $start = today();
        if ($member && ($current = $member->currentSubscription())) {
            $start = $current->ends_at->copy()->addDay();
        }

        return view('admin.subscriptions.form', [
            'members' => Member::orderBy('name')->get(['id', 'name', 'phone', 'code']),
            'plans' => Plan::where('active', true)->orderBy('duration_days')->get(),
            'selectedMember' => $member?->id,
            'start' => $start,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'plan_id' => ['required', 'exists:plans,id'],
            'starts_at' => ['required', 'date'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'paid' => ['nullable', 'numeric', 'min:0'],
            'method' => ['required', Rule::in(array_keys(config('gym.payment_methods')))],
            'notes' => ['nullable', 'string'],
        ]);

        $plan = Plan::findOrFail($data['plan_id']);
        $start = \Carbon\Carbon::parse($data['starts_at'])->startOfDay();
        $discount = (float) ($data['discount'] ?? 0);

        $sub = Subscription::create([
            'member_id' => $data['member_id'],
            'plan_id' => $plan->id,
            'starts_at' => $start,
            'ends_at' => $start->copy()->addDays($plan->duration_days - 1),
            'price' => $plan->price,
            'discount' => min($discount, $plan->price),
            'notes' => $data['notes'] ?? null,
        ]);

        Payment::record($sub, (float) ($data['paid'] ?? 0), $data['method']);

        return redirect()->route('admin.subscriptions.show', $sub)->with('success', 'تم إنشاء الاشتراك');
    }

    public function show(Subscription $subscription)
    {
        $subscription->load('member', 'plan', 'payments.receiver');

        return view('admin.subscriptions.show', compact('subscription'));
    }

    public function cancel(Subscription $subscription)
    {
        $subscription->update(['status' => 'cancelled']);

        return back()->with('success', 'تم إلغاء الاشتراك');
    }

    public function destroy(Subscription $subscription)
    {
        $subscription->payments()->delete();
        $subscription->delete();

        return redirect()->route('admin.subscriptions.index')->with('success', 'تم حذف الاشتراك');
    }
}
