<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Booking;
use App\Models\ClassSession;
use App\Models\Exercise;
use App\Models\Member;
use App\Models\Order;
use App\Models\Product;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\PrivateSession;
use App\Models\Subscription;
use App\Models\Trainer;
use App\Models\User;
use App\Models\WorkoutPlan;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (Member::exists()) {
            return;
        }

        $monthly = Plan::where('name', 'اشتراك شهري')->first();
        $quarter = Plan::where('name', 'اشتراك 3 شهور')->first();
        [$t1, $t2, $t3] = Trainer::orderBy('id')->take(3)->get()->all();

        $people = [
            ['محمد علي', '01000000001', 'male', 'تضخيم', $monthly, -10],
            ['سارة أحمد', '01000000002', 'female', 'لياقة', $quarter, -20],
            ['كريم حسن', '01000000003', 'male', 'تنشيف', $monthly, -45], // منتهي
        ];

        $members = [];
        foreach ($people as [$name, $phone, $gender, $goal, $plan, $offset]) {
            $user = User::create(['name' => $name, 'username' => $phone, 'phone' => $phone, 'role' => 'member', 'password' => '123456']);
            $m = Member::create([
                'user_id' => $user->id, 'code' => Member::nextCode(), 'name' => $name, 'phone' => $phone,
                'gender' => $gender, 'goal' => $goal, 'joined_at' => today()->addDays($offset), 'status' => 'active',
            ]);
            $start = today()->addDays($offset);
            $sub = Subscription::create([
                'member_id' => $m->id, 'plan_id' => $plan->id, 'starts_at' => $start,
                'ends_at' => $start->copy()->addDays($plan->duration_days - 1), 'price' => $plan->price,
            ]);
            Payment::create([
                'member_id' => $m->id, 'payable_type' => Subscription::class, 'payable_id' => $sub->id,
                'amount' => $plan->price, 'method' => 'cash', 'paid_at' => $start->copy()->setTime(12, 0),
            ]);
            $members[] = $m;
        }

        // حصص جماعية هذا الأسبوع
        foreach ([[0, 'كروس فيت', $t3, 18], [1, 'زومبا', $t2, 19], [2, 'لياقة بدنية', $t1, 17]] as [$d, $title, $t, $h]) {
            $c = ClassSession::create([
                'title' => $title, 'trainer_id' => $t->id, 'capacity' => 15, 'room' => 'القاعة الرئيسية',
                'starts_at' => today()->addDays($d)->setTime($h, 0), 'ends_at' => today()->addDays($d)->setTime($h + 1, 0),
            ]);
            Booking::create(['member_id' => $members[0]->id, 'class_session_id' => $c->id]);
        }

        // حصص خاصة (منها منتهية لتظهر في تقرير الكابتن)
        foreach ([-6, -4, -2] as $i => $d) {
            PrivateSession::create([
                'member_id' => $members[$i % 2]->id, 'trainer_id' => $t1->id, 'starts_at' => today()->addDays($d)->setTime(17, 0),
                'duration_minutes' => 60, 'price' => 250, 'trainer_fee' => $t1->session_rate, 'status' => 'completed',
            ]);
        }
        PrivateSession::create([
            'member_id' => $members[0]->id, 'trainer_id' => $t1->id, 'starts_at' => today()->addDay()->setTime(16, 0),
            'duration_minutes' => 60, 'price' => 250, 'trainer_fee' => $t1->session_rate,
        ]);

        // جدول تمرين تجريبي للمشترك الأول
        $plan = WorkoutPlan::create([
            'member_id' => $members[0]->id, 'trainer_id' => $t1->id, 'title' => 'برنامج تضخيم — 4 أيام',
            'goal' => 'زيادة الكتلة العضلية', 'starts_at' => today(), 'active' => true,
            'notes' => 'اشرب مياه كافية، وخذ راحة 60 ثانية بين المجموعات.',
        ]);

        $days = [
            ['يوم الكتف', 'shoulders', 6, ['ضغط الأكتاف بالدامبل', 'رفرفة جانبية بالدامبل', 'رفرفة أمامية', 'رفرفة خلفية', 'الضغط العسكري بالبار']],
            ['يوم الصدر والتراي', 'chest', 0, ['بنش بريس بالبار', 'انكلاين دامبل بريس', 'فلاي بالدامبل', 'ضغط تراي بالكابل', 'ديبس']],
            ['يوم الظهر والباي', 'back', 1, ['سحب أمامي واسع', 'تجديف بالبار', 'ديدليفت', 'تبادل دامبل (باي)']],
            ['يوم الأرجل والبطن', 'legs', 2, ['سكوات', 'ليج بريس', 'لانجز', 'رفع الركب (كرسي الكابتن)', 'بلانك']],
        ];
        foreach ($days as $order => [$title, $group, $weekday, $names]) {
            $day = $plan->days()->create(['title' => $title, 'muscle_group' => $group, 'weekday' => $weekday, 'sort_order' => $order]);
            foreach ($names as $k => $n) {
                $day->items()->create([
                    'exercise_id' => Exercise::where('name', $n)->value('id'),
                    'sets' => 4, 'reps' => $n === 'بلانك' ? '45 ثانية' : '10-12', 'rest_seconds' => 60, 'sort_order' => $k,
                ]);
            }
        }

        // حضور وانصراف تجريبي
        foreach ([[0, -2, 17, 90], [0, -1, 18, 75], [1, -1, 10, 60]] as [$i, $d, $h, $mins]) {
            $in = today()->addDays($d)->setTime($h, 5);
            Attendance::create(['member_id' => $members[$i]->id, 'checked_in_at' => $in, 'checked_out_at' => $in->copy()->addMinutes($mins)]);
        }

        // مشتريات تجريبية: كل مشترك أخذ إيه
        foreach ([[0, ['WHEY-2K' => 1, 'SHAKER' => 1]], [0, ['WATER' => 3]], [1, ['EN-DRINK' => 2, 'GLOVES' => 1]]] as [$i, $lines]) {
            $order = Order::create(['member_id' => $members[$i]->id, 'total' => 0, 'discount' => 0]);
            $total = 0;
            foreach ($lines as $sku => $qty) {
                $p = Product::where('sku', $sku)->first();
                if (! $p) {
                    continue;
                }
                $order->items()->create(['product_id' => $p->id, 'name' => $p->name, 'price' => $p->price, 'quantity' => $qty]);
                $p->decrement('stock', $qty);
                $total += $p->price * $qty;
            }
            $order->update(['total' => $total]);
            Payment::record($order, (float) $total, 'cash');
        }
    }
}
