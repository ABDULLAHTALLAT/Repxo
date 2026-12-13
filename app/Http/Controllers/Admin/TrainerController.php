<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PrivateSession;
use App\Models\Trainer;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TrainerController extends Controller
{
    private function month(Request $request): Carbon
    {
        return $request->month ? Carbon::createFromFormat('Y-m', $request->month)->startOfMonth() : now()->startOfMonth();
    }

    public function index(Request $request)
    {
        $month = $this->month($request);
        $trainers = Trainer::orderByDesc('active')->orderBy('name')->get()->each(fn ($t) => $t->stats = $t->monthlyStats($month));

        return view('admin.trainers.index', [
            'trainers' => $trainers,
            'month' => $month,
            'totals' => [
                'sessions' => $trainers->sum(fn ($t) => $t->stats['total_sessions']),
                'earn' => $trainers->sum(fn ($t) => $t->stats['total_earn']),
                'private' => $trainers->sum(fn ($t) => $t->stats['private_done']),
            ],
        ]);
    }

    public function create()
    {
        return view('admin.trainers.form', ['trainer' => new Trainer(['active' => true])]);
    }

    public function store(Request $request)
    {
        $trainer = Trainer::create($this->validated($request));

        return redirect()->route('admin.trainers.show', $trainer)->with('success', 'تم إضافة الكابتن');
    }

    public function show(Request $request, Trainer $trainer)
    {
        $month = $this->month($request);
        $from = $month->copy()->startOfMonth();
        $to = $month->copy()->endOfMonth();

        // المشتركين البرايفت مع عدد حصصهم
        $privateMembers = PrivateSession::with('member')
            ->where('trainer_id', $trainer->id)->where('status', 'completed')
            ->whereBetween('starts_at', [$from, $to])->get()
            ->groupBy('member_id')
            ->map(fn ($rows) => ['member' => $rows->first()->member, 'count' => $rows->count(), 'earn' => $rows->sum('trainer_fee')])
            ->sortByDesc('count');

        return view('admin.trainers.show', [
            'trainer' => $trainer,
            'month' => $month,
            'stats' => $trainer->monthlyStats($month),
            'privateMembers' => $privateMembers,
            'classes' => $trainer->classSessions()->withCount('activeBookings')->whereBetween('starts_at', [$from, $to])->orderBy('starts_at')->get(),
            'upcoming' => $trainer->privateSessions()->with('member')->where('status', 'scheduled')->where('starts_at', '>=', now())->orderBy('starts_at')->limit(8)->get(),
        ]);
    }

    public function edit(Trainer $trainer)
    {
        return view('admin.trainers.form', compact('trainer'));
    }

    public function update(Request $request, Trainer $trainer)
    {
        $trainer->update($this->validated($request));

        return redirect()->route('admin.trainers.show', $trainer)->with('success', 'تم تحديث بيانات الكابتن');
    }

    public function destroy(Trainer $trainer)
    {
        if ($trainer->classSessions()->exists() || $trainer->privateSessions()->exists()) {
            return back()->with('error', 'لا يمكن حذف كابتن له حصص مسجلة — يمكنك إيقافه بدلًا من ذلك');
        }
        $trainer->delete();

        return redirect()->route('admin.trainers.index')->with('success', 'تم حذف الكابتن');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email'],
            'specialty' => ['nullable', 'string', 'max:120'],
            'session_rate' => ['required', 'numeric', 'min:0'],
            'class_rate' => ['required', 'numeric', 'min:0'],
            'bio' => ['nullable', 'string'],
        ]);
        $data['active'] = $request->boolean('active');

        return $data;
    }
}
