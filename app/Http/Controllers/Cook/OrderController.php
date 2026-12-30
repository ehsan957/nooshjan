<?php

namespace App\Http\Controllers\Cook;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Services\OrderStateMachine;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class OrderController extends CookBaseController
{
    public function __construct(private OrderStateMachine $stateMachine) {}

    public function index()
    {
        $tab = request('tab', 'pending');
        $query = $this->cook()->orders()->with(['user', 'courier', 'items'])->latest('id');

        $tabs = [
            'pending' => fn ($q) => $q->where('status', 'pending'),
            'active' => fn ($q) => $q->active(),
            'today' => fn ($q) => $q->today(),
            'all' => fn ($q) => $q,
        ];
        $apply = $tabs[$tab] ?? $tabs['pending'];
        $orders = $apply($query)->paginate(15)->withQueryString();

        return view('cook.orders-index', ['orders' => $orders, 'tab' => $tab]);
    }

    public function status()
    {
        $orders = $this->cook()->orders()->whereIn('status', ['pending', 'accepted', 'preparing', 'ready'])->latest('updated_at')->get(['id', 'status', 'payment_status']);

        return response()->json(['signature' => md5($orders->map(fn (Order $o) => $o->id.$o->status.$o->payment_status.$o->updated_at)->implode('|'))]);
    }

    public function show(Order $order)
    {
        abort_unless((int) $order->cook_id === (int) $this->cook()->id || auth()->user()->isAdmin(), 403);
        $order->load(['items.dish', 'user', 'courier']);

        return view('cook.orders-show', ['order' => $order]);
    }

    public function transition(Request $request, Order $order)
    {
        abort_unless((int) $order->cook_id === (int) $this->cook()->id || auth()->user()->isAdmin(), 403);
        $data = $request->validate([
            'to' => ['required', 'in:accepted,rejected,preparing,ready,completed,cancelled'],
            'note' => ['nullable', 'string', 'max:300'],
        ]);
        $to = OrderStatus::from($data['to']);

        if (in_array($to, [OrderStatus::Rejected, OrderStatus::Cancelled]) && empty($data['note'])) {
            return back()->withInput()->with('error', 'برای رد یا لغو سفارش، دلیل را بنویسید.');
        }

        try {
            $this->stateMachine->transition($order, $to, $request->user(), $data['note'] ?? null, 'user');
        } catch (ValidationException|AuthorizationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        }

        return back()->with('success', 'وضعیت سفارش به «'.$to->label().'» تغییر کرد.');
    }
}
