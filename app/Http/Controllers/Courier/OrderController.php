<?php

namespace App\Http\Controllers\Courier;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\OrderStateMachine;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function __construct(private OrderService $orders, private OrderStateMachine $stateMachine) {}

    public function index()
    {
        $profile = auth()->user()->courierProfile;
        $mine = $profile->orders()->with(['cook.user', 'items'])->whereIn('status', ['ready', 'on_the_way'])->orderBy('id')->get();
        $history = $profile->orders()->with(['cook.user', 'items'])->whereIn('status', ['delivered', 'completed', 'cancelled'])->latest('delivered_at')->paginate(10);

        return view('courier.orders', compact('mine', 'history'));
    }

    public function accept(Order $order)
    {
        $profile = auth()->user()->courierProfile;
        abort_unless($profile->is_on_duty, 403, 'برای پذیرش مأموریت ابتدا وضعیت خود را «حاضر به کار» کنید.');
        abort_unless($order->delivery_mode === 'courier' && ! $order->courier_id && in_array($order->status, ['accepted', 'preparing', 'ready']), 404, 'این مأموریت دیگر در دسترس نیست.');
        abort_if($profile->activeDeliveries()->count() >= 3, 403, 'حداکثر ۳ مأموریت هم‌زمان می‌توانید داشته باشید.');

        $this->orders->assignCourier($order, auth()->user(), auth()->user());

        return redirect()->route('courier.orders.show', $order)->with('success', 'مأموریت به شما اختصاص یافت.');
    }

    public function show(Order $order)
    {
        abort_unless((int) $order->courier_id === (int) auth()->id() || auth()->user()->isAdmin(), 403);
        $order->load(['items.dish', 'user', 'cook.user', 'cook.city']);

        return view('courier.orders-show', ['order' => $order]);
    }

    public function transition(Request $request, Order $order)
    {
        abort_unless((int) $order->courier_id === (int) auth()->id(), 403);
        $data = $request->validate([
            'to' => ['required', 'in:on_the_way,delivered'],
            'note' => ['nullable', 'string', 'max:300'],
        ]);

        try {
            $this->stateMachine->transition($order, OrderStatus::from($data['to']), $request->user(), $data['note'] ?? null, 'user');
        } catch (ValidationException|AuthorizationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        }

        return back()->with('success', 'وضعیت مأموریت به‌روزرسانی شد.');
    }
}
