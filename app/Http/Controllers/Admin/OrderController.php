<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Services\AuditService;
use App\Services\Notifier;
use App\Services\OrderService;
use App\Services\OrderStateMachine;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function __construct(private OrderStateMachine $stateMachine, private OrderService $orders) {}

    public function index()
    {
        $orders = Order::query()->with(['cook', 'user', 'courier'])
            ->when(request('status'), fn ($q) => $q->where('status', request('status')))
            ->when(request('payment'), fn ($q) => $q->where('payment_method', request('payment')))
            ->when(request('q'), fn ($q) => $q->where('number', 'like', '%'.request('q').'%')->orWhereHas('user', fn ($q2) => $q2->where('name', 'like', '%'.request('q').'%')))
            ->latest('id')->paginate(20)->withQueryString();

        return view('admin.orders', ['orders' => $orders]);
    }

    public function show(Order $order)
    {
        $order->load(['items.dish', 'user', 'cook.user', 'courier']);
        $couriers = User::query()->whereHas('roles', fn ($q) => $q->where('code', 'courier'))->whereHas('courierProfile', fn ($q) => $q->where('status', 'approved'))->with('courierProfile')->orderBy('name')->get();

        return view('admin.orders-show', ['order' => $order, 'couriers' => $couriers]);
    }

    public function transition(Request $request, Order $order)
    {
        $data = $request->validate([
            'to' => ['required', 'string', 'in:pending,accepted,preparing,ready,on_the_way,delivered,completed,cancelled,rejected'],
            'note' => ['nullable', 'string', 'max:300'],
        ]);

        try {
            $this->stateMachine->transition($order, OrderStatus::from($data['to']), $request->user(), $data['note'] ?? null, 'admin');
        } catch (ValidationException|AuthorizationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        }
        AuditService::log('order.status', $order, null, ['to' => $data['to'], 'note' => $data['note'] ?? null]);

        return back()->with('success', 'وضعیت سفارش تغییر کرد.');
    }

    public function assign(Request $request, Order $order)
    {
        $data = $request->validate(['courier_id' => ['required', 'integer', 'exists:users,id']]);
        $courier = User::query()->whereKey($data['courier_id'])->whereHas('courierProfile', fn ($q) => $q->where('status', 'approved'))->firstOrFail();
        $this->orders->assignCourier($order, $courier, $request->user());
        Notifier::send($courier, 'مأموریت جدید', "سفارش {$order->number} توسط مدیر به شما اختصاص یافت.", route('courier.orders.show', $order), 'truck');
        AuditService::log('order.assigned', $order, null, ['courier_id' => $courier->id]);

        return back()->with('success', 'پیک به سفارش اختصاص یافت.');
    }

    public function collectCash(Order $order)
    {
        $order->update(['cash_collected' => true]);
        $order->appendHistory('cash_collected', 'admin', 'وجه نقدی توسط مدیریت تسویه شد');
        AuditService::log('order.cash_collected', $order);

        return back()->with('success', 'دریافت وجه نقدی ثبت شد.');
    }
}
