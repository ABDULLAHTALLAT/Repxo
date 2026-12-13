<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Payment;
use App\Models\PrivateSession;
use App\Models\Trainer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrivateSessionController extends Controller
{
    public function index(Request $request)
    {
        $query = PrivateSession::with('member', 'trainer', 'payments')->orderByDesc('starts_at');

        foreach (['status', 'trainer_id'] as $f) {
            if ($request->filled($f)) {
                $query->where($f, $request->input($f));
            }
        }
        if ($request->date) {
            $query->whereDate('starts_at', $request->date);
        }

        return view('admin.private-sessions.index', [
            'sessions' => $query->paginate(15)->withQueryString(),
            'trainers' => Trainer::orderBy('name')->get(),
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.private-sessions.form', [
            'session' => new PrivateSession(['starts_at' => now()->addDay()->setTime(17, 0), 'duration_minutes' => 60, 'member_id' => $request->member_id]),
            'members' => Member::orderBy('name')->get(['id', 'name', 'code']),
            'trainers' => Trainer::where('active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $request->validate(['paid' => ['nullable', 'numeric', 'min:0'], 'method' => ['nullable', Rule::in(array_keys(config('gym.payment_methods')))]]);

        $trainer = Trainer::findOrFail($data['trainer_id']);
        $session = PrivateSession::create($data + ['trainer_fee' => $trainer->session_rate]);

        Payment::record($session, (float) $request->input('paid', 0), $request->input('method', 'cash'));

        return redirect()->route('admin.private-sessions.index')->with('success', 'تم حجز الحصة الخاصة');
    }

    public function edit(PrivateSession $privateSession)
    {
        return view('admin.private-sessions.form', [
            'session' => $privateSession,
            'members' => Member::orderBy('name')->get(['id', 'name', 'code']),
            'trainers' => Trainer::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, PrivateSession $privateSession)
    {
        $data = $this->validated($request);
        if ((int) $data['trainer_id'] !== $privateSession->trainer_id) {
            $data['trainer_fee'] = Trainer::findOrFail($data['trainer_id'])->session_rate;
        }
        $privateSession->update($data);

        return redirect()->route('admin.private-sessions.index')->with('success', 'تم تحديث الحصة');
    }

    public function status(Request $request, PrivateSession $privateSession)
    {
        $request->validate(['status' => ['required', Rule::in(array_keys(config('gym.session_status')))]]);
        $privateSession->update(['status' => $request->status]);

        return back()->with('success', 'تم تحديث حالة الحصة');
    }

    public function destroy(PrivateSession $privateSession)
    {
        $privateSession->payments()->delete();
        $privateSession->delete();

        return back()->with('success', 'تم حذف الحصة');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'trainer_id' => ['required', 'exists:trainers,id'],
            'starts_at' => ['required', 'date'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:240'],
            'price' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);
    }
}
