<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index()
    {
        return view('admin.orders.index', [
            'orders' => Order::with('member', 'payments', 'items')->withCount('items')->latest()->paginate(15),
        ]);
    }

    /** ماذا اشترى كل مشترك، ومن اشترى كل منتج */
    public function report(Request $request)
    {
        $from = $request->from ? \Carbon\Carbon::parse($request->from)->startOfDay() : now()->startOfMonth();
        $to = $request->to ? \Carbon\Carbon::parse($request->to)->endOfDay() : now()->endOfDay();

        $orders = Order::with('member', 'items')->whereBetween('created_at', [$from, $to])->get();
        $guest = 'عميل خارجي';
        $byProduct = [];
        $byMember = [];
        foreach ($orders as $o) {
            $who = $o->member?->name ?? $guest;
            foreach ($o->items as $i) {
                $line = $i->price * $i->quantity;
                $p = &$byProduct[$i->name];
                $p ??= ['name' => $i->name, 'qty' => 0, 'revenue' => 0, 'buyers' => []];
                $p['qty'] += $i->quantity;
                $p['revenue'] += $line;
                $p['buyers'][$who] = ($p['buyers'][$who] ?? 0) + $i->quantity;
                unset($p);

                $key = $o->member_id ?? 0;
                $m = &$byMember[$key];
                $m ??= ['member' => $o->member, 'name' => $who, 'items' => [], 'total' => 0];
                $m['items'][$i->name] = ($m['items'][$i->name] ?? 0) + $i->quantity;
                $m['total'] += $line;
                unset($m);
            }
        }

        return view('admin.orders.report', [
            'from' => $from, 'to' => $to,
            'byProduct' => collect($byProduct)->sortByDesc('qty')->values(),
            'byMember' => collect($byMember)->sortByDesc('total')->values(),
            'totalRevenue' => collect($byProduct)->sum('revenue'),
            'totalQty' => collect($byProduct)->sum('qty'),
        ]);
    }

    public function create()
    {
        return view('admin.orders.create', [
            'products' => Product::where('active', true)->where('stock', '>', 0)->orderBy('name')->get(),
            'members' => Member::orderBy('name')->get(['id', 'name', 'code']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'member_id' => ['nullable', 'exists:members,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'paid' => ['nullable', 'numeric', 'min:0'],
            'method' => ['required', Rule::in(array_keys(config('gym.payment_methods')))],
            'notes' => ['nullable', 'string'],
        ]);

        $order = DB::transaction(function () use ($data) {
            $total = 0;
            $lines = [];

            foreach ($data['items'] as $i => $line) {
                $product = Product::lockForUpdate()->findOrFail($line['product_id']);
                if ($product->stock < $line['quantity']) {
                    throw ValidationException::withMessages(["items.$i.quantity" => "المخزون غير كافٍ للمنتج: {$product->name} (المتاح {$product->stock})"]);
                }
                $product->decrement('stock', $line['quantity']);
                $total += $product->price * $line['quantity'];
                $lines[] = ['product_id' => $product->id, 'name' => $product->name, 'price' => $product->price, 'quantity' => $line['quantity']];
            }

            $order = Order::create([
                'member_id' => $data['member_id'] ?? null,
                'total' => $total,
                'discount' => min((float) ($data['discount'] ?? 0), $total),
                'notes' => $data['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);
            $order->items()->createMany($lines);

            Payment::record($order, (float) ($data['paid'] ?? $order->net), $data['method']);

            return $order;
        });

        return redirect()->route('admin.orders.show', $order)->with('success', 'تم تسجيل الطلب');
    }

    public function show(Order $order)
    {
        $order->load('member', 'items', 'payments');

        return view('admin.orders.show', compact('order'));
    }

    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $item->product?->increment('stock', $item->quantity);
            }
            $order->payments()->delete();
            $order->delete();
        });

        return redirect()->route('admin.orders.index')->with('success', 'تم حذف الطلب وإرجاع المخزون');
    }
}
