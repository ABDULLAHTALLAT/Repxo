<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ClassSession;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function store(Request $request, ClassSession $classSession)
    {
        $request->validate(['member_id' => ['required', 'exists:members,id']]);
        $member = Member::findOrFail($request->member_id);

        if ($classSession->status !== 'scheduled') {
            return back()->with('error', 'لا يمكن الحجز في حصة منتهية أو ملغاة');
        }
        if (! $member->is_active) {
            return back()->with('error', 'اشتراك المشترك غير ساري');
        }
        if ($classSession->bookings()->where('member_id', $member->id)->exists()) {
            return back()->with('error', 'المشترك محجوز بالفعل في هذه الحصة');
        }
        if ($classSession->activeBookings()->count() >= $classSession->capacity) {
            return back()->with('error', 'الحصة مكتملة العدد');
        }

        Booking::create(['member_id' => $member->id, 'class_session_id' => $classSession->id]);

        return back()->with('success', 'تم الحجز');
    }

    public function update(Request $request, Booking $booking)
    {
        $request->validate(['status' => ['required', Rule::in(['booked', 'attended', 'no_show'])]]);
        $booking->update(['status' => $request->status]);

        return back()->with('success', 'تم تحديث الحجز');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return back()->with('success', 'تم إلغاء الحجز');
    }
}
