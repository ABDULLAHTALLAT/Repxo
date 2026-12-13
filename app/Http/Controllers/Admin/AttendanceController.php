<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Member;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->date ? \Carbon\Carbon::parse($request->date) : today();

        return view('admin.attendance.index', [
            'date' => $date,
            'attendances' => Attendance::with('member.activeSubscriptions')->whereDate('checked_in_at', $date)->latest('checked_in_at')->get(),
        ]);
    }

    /**
     * يستقبل كود QR أو كود العضوية أو الهاتف.
     * المسح الأول = حضور، المسح التالي (وهو داخل الصالة) = انصراف.
     */
    public function store(Request $request)
    {
        $request->validate(['code' => ['required', 'string', 'max:100']]);

        $result = $this->process($request->code);

        if ($request->expectsJson()) {
            return response()->json($result, $result['ok'] ? 200 : 422, [], JSON_UNESCAPED_UNICODE);
        }

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return back()->with('success', 'تم حذف سجل الحضور');
    }

    private function process(string $code): array
    {
        $member = Member::findByScan($code);
        if (! $member) {
            return ['ok' => false, 'action' => 'unknown', 'message' => 'لم يتم العثور على مشترك بهذا الكود أو الرقم'];
        }

        $info = [
            'name' => $member->name, 'code' => $member->code,
            'active' => $member->is_active,
            'ends_at' => $member->currentSubscription()?->ends_at?->format('Y/m/d'),
            'days_left' => $member->currentSubscription()?->days_left,
            'sell_url' => route('admin.orders.create', ['member_id' => $member->id]),
            'profile_url' => route('admin.members.show', $member),
        ];

        $open = $member->attendances()->whereNull('checked_out_at')->whereDate('checked_in_at', today())->latest('checked_in_at')->first();

        if ($open) {
            // مسحة مكررة خلال دقيقة من الدخول = تجاهلها بدل تسجيل انصراف بالخطأ
            if ($open->checked_in_at->gt(now()->subMinute())) {
                return ['ok' => false, 'action' => 'duplicate', 'message' => "تم تسجيل حضور {$member->name} للتو", 'member' => $info, 'time' => $open->checked_in_at->format('h:i A')];
            }
            $open->update(['checked_out_at' => now()]);

            return [
                'ok' => true, 'action' => 'out', 'message' => "تم تسجيل انصراف {$member->name}", 'member' => $info,
                'time' => now()->format('h:i A'), 'minutes' => $open->fresh()->minutes,
            ];
        }

        if (! $member->is_active) {
            return ['ok' => false, 'action' => 'expired', 'message' => "اشتراك {$member->name} غير ساري — برجاء التجديد أولًا", 'member' => $info];
        }

        Attendance::create(['member_id' => $member->id, 'checked_in_at' => now()]);

        return ['ok' => true, 'action' => 'in', 'message' => "تم تسجيل حضور {$member->name}", 'member' => $info, 'time' => now()->format('h:i A')];
    }
}
