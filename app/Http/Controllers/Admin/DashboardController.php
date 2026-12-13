<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\ClassSession;
use App\Models\Member;
use App\Models\Payment;
use App\Models\PrivateSession;
use App\Models\Product;
use App\Models\Subscription;
use App\Models\Trainer;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $today = today();
        $monthStart = now()->startOfMonth();

        $stats = [
            'members' => Member::count(),
            'active_members' => Member::whereHas('activeSubscriptions')->count(),
            'new_members' => Member::where('joined_at', '>=', $monthStart)->count(),
            'revenue_month' => (float) Payment::where('paid_at', '>=', $monthStart)->sum('amount'),
            'checkins_today' => Attendance::whereDate('checked_in_at', $today)->count(),
            'trainers' => Trainer::where('active', true)->count(),
        ];

        // إيرادات آخر 6 شهور
        $chart = ['labels' => [], 'values' => []];
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $chart['labels'][] = $m->translatedFormat('F');
            $chart['values'][] = (float) Payment::whereBetween('paid_at', [$m->copy()->startOfMonth(), $m->copy()->endOfMonth()])->sum('amount');
        }

        $expiring = Subscription::with('member', 'plan')
            ->where('status', 'active')
            ->whereBetween('ends_at', [$today->copy()->startOfDay(), $today->copy()->addDays(7)->startOfDay()])
            ->orderBy('ends_at')->get();

        $todayClasses = ClassSession::with('trainer')->withCount('activeBookings')
            ->whereDate('starts_at', $today)->orderBy('starts_at')->get();

        $todayPrivate = PrivateSession::with('member', 'trainer')
            ->whereDate('starts_at', $today)->orderBy('starts_at')->get();

        $lowStock = Product::where('active', true)->where('stock', '<=', 5)->orderBy('stock')->limit(5)->get();

        $topTrainers = Trainer::where('active', true)->get()
            ->map(function ($t) {
                $t->stats = $t->monthlyStats();

                return $t;
            })
            ->sortByDesc(fn ($t) => $t->stats['total_sessions'])->take(5);

        $recentPayments = Payment::with('member')->latest('paid_at')->limit(6)->get();

        return view('admin.dashboard', compact(
            'stats', 'chart', 'expiring', 'todayClasses', 'todayPrivate', 'lowStock', 'topTrainers', 'recentPayments'
        ));
    }
}
