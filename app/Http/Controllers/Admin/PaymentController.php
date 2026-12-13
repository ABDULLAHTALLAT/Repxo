<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PrivateSession;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('member', 'receiver')->latest('paid_at');

        if ($request->from) {
            $query->whereDate('paid_at', '>=', $request->from);
        }
        if ($request->to) {
            $query->whereDate('paid_at', '<=', $request->to);
        }
        if ($request->input('method')) {
            $query->where('method', $request->input('method'));
        }

        $total = (clone $query)->sum('amount');

        return view('admin.payments.index', [
            'payments' => $query->paginate(20)->withQueryString(),
            'total' => $total,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['subscription', 'private_session', 'order'])],
            'id' => ['required', 'integer'],
            'amount' => ['required', 'numeric', 'min:1'],
            'method' => ['required', Rule::in(array_keys(config('gym.payment_methods')))],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $class = ['subscription' => Subscription::class, 'private_session' => PrivateSession::class, 'order' => Order::class][$data['type']];
        $payable = $class::findOrFail($data['id']);

        Payment::record($payable, (float) $data['amount'], $data['method'], $data['note'] ?? null);

        return back()->with('success', 'تم تسجيل الدفعة');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return back()->with('success', 'تم حذف الدفعة');
    }
}
