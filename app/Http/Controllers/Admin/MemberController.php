<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Nutritionist;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::query()->with('activeSubscriptions');

        if ($s = $request->q) {
            $query->where(fn ($x) => $x->where('name', 'like', "%$s%")
                ->orWhere('phone', 'like', "%$s%")
                ->orWhere('code', 'like', "%$s%"));
        }
        if ($request->status === 'active') {
            $query->whereHas('activeSubscriptions');
        } elseif ($request->status === 'inactive') {
            $query->whereDoesntHave('activeSubscriptions');
        }

        return view('admin.members.index', [
            'members' => $query->latest()->paginate(15)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('admin.members.form', ['member' => new Member(['joined_at' => today(), 'gender' => 'male']), 'nutritionists' => Nutritionist::where('active', true)->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $member = DB::transaction(function () use ($data, $request) {
            $user = User::create([
                'name' => $data['name'],
                'username' => $data['phone'],
                'phone' => $data['phone'],
                'role' => 'member',
                'password' => $request->input('password') ?: $data['phone'],
            ]);

            return Member::create(array_merge(
                collect($data)->except('password')->all(),
                ['user_id' => $user->id, 'code' => Member::nextCode()]
            ));
        });

        return redirect()->route('admin.members.show', $member)->with('success', 'تم إضافة المشترك بنجاح');
    }

    public function show(Member $member)
    {
        $member->load([
            'subscriptions.plan', 'subscriptions.payments', 'activeSubscriptions',
            'workoutPlans.trainer', 'workoutPlans.days', 'nutritionist',
        ]);

        return view('admin.members.show', [
            'member' => $member,
            'bookings' => $member->bookings()->with('classSession.trainer')->latest()->limit(8)->get(),
            'privateSessions' => $member->privateSessions()->with('trainer')->latest('starts_at')->limit(8)->get(),
            'attendances' => $member->attendances()->latest('checked_in_at')->limit(10)->get(),
            'purchases' => $member->purchases()->with('items')->limit(8)->get(),
            'attendanceCount' => $member->attendances()->where('checked_in_at', '>=', now()->startOfMonth())->count(),
            'lastAssessment' => $member->assessments()->first(),
            'dietPlan' => $member->dietPlans()->where('active', true)->first(),
            'workoutsDone' => $member->workoutLogs()->where('completed_on', '>=', now()->startOfMonth())->count(),
        ]);
    }

    public function card(Member $member)
    {
        return view('admin.members.card', compact('member'));
    }

    public function cards()
    {
        return view('admin.members.cards', ['members' => Member::orderBy('name')->get()]);
    }

    public function regenerateQr(Member $member)
    {
        $member->forceFill(['qr_token' => Member::newQrToken()])->save();

        return redirect()->route('admin.members.card', $member)->with('success', 'تم إنشاء كود QR جديد');
    }

    public function edit(Member $member)
    {
        return view('admin.members.form', ['member' => $member, 'nutritionists' => Nutritionist::where('active', true)->orderBy('name')->get()]);
    }

    public function update(Request $request, Member $member)
    {
        $data = $this->validated($request, $member);

        DB::transaction(function () use ($data, $request, $member) {
            $member->update(collect($data)->except('password')->all());

            if ($member->user) {
                $member->user->fill([
                    'name' => $data['name'], 'username' => $data['phone'], 'phone' => $data['phone'],
                    'active' => $data['status'] === 'active',
                ]);
                if ($request->filled('password')) {
                    $member->user->password = $request->input('password');
                }
                $member->user->save();
            }
        });

        return redirect()->route('admin.members.show', $member)->with('success', 'تم تحديث بيانات المشترك');
    }

    public function destroy(Member $member)
    {
        $user = $member->user;
        $member->delete();
        $user?->delete();

        return redirect()->route('admin.members.index')->with('success', 'تم حذف المشترك');
    }

    private function validated(Request $request, ?Member $member = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => [
                'required', 'string', 'max:30',
                Rule::unique('members', 'phone')->ignore($member?->id),
                Rule::unique('users', 'username')->ignore($member?->user_id),
            ],
            'email' => ['nullable', 'email'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'birth_date' => ['nullable', 'date'],
            'height' => ['nullable', 'integer', 'min:50', 'max:260'],
            'weight' => ['nullable', 'numeric', 'min:20', 'max:400'],
            'goal' => ['nullable', 'string', 'max:150'],
            'emergency_phone' => ['nullable', 'string', 'max:30'],
            'notes' => ['nullable', 'string'],
            'joined_at' => ['required', 'date'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'nutritionist_id' => ['nullable', 'exists:nutritionists,id'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);
    }
}
