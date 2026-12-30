<?php

namespace App\Http\Controllers\Customer;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderStateMachine;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function __construct(private OrderStateMachine $stateMachine, private CartService $cart) {}

    public function index()
    {
        $orders = auth()->user()->orders()->with(['cook.user', 'items', 'review'])
            ->when(request('status') === 'active', fn ($q) => $q->active())
            ->when(request('status') === 'done', fn ($q) => $q->whereIn('status', ['delivered', 'completed']))
            ->when(request('status') === 'cancelled', fn ($q) => $q->whereIn('status', ['cancelled', 'rejected']))
            ->latest('id')->paginate(10)->withQueryString();

        return view('orders.index', ['orders' => $orders, 'tab' => request('status', 'all')]);
    }

    public function show(Order $order)
    {
        Gate::authorize('view', $order);
        $order->load(['items.dish', 'cook.user', 'courier', 'review']);
        $similar = MenuItem::query()->live()->today()->whereHas('dish', fn ($q) => $q->whereIn('dishes.id', $order->items->pluck('dish_id')))->get();

        return view('orders.show', ['order' => $order, 'similar' => $similar]);
    }

    public function status(Order $order)
    {
        Gate::authorize('view', $order);

        return response()->json([
            'status' => $order->status,
            'label' => $order->statusLabel(),
            'payment_status' => $order->payment_status,
            'courier' => $order->courier?->name,
            'signature' => $order->status.'|'.$order->payment_status.'|'.$order->courier_id.'|'.count($order->history ?? []),
        ]);
    }

    public function cancel(Request $request, Order $order)
    {
        $request->validate(['reason' => ['nullable', 'string', 'max:300']]);
        try {
            $this->stateMachine->transition($order, OrderStatus::Cancelled, $request->user(), $request->input('reason') ?: 'لغو توسط مشتری', 'user');
        } catch (ValidationException|AuthorizationException $e) {
            return back()->with('error', $e instanceof ValidationException ? collect($e->errors())->flatten()->first('امکان لغو این سفارش وجود ندارد.') : 'امکان لغو این سفارش وجود ندارد.');
        }

        return back()->with('success', 'سفارش لغو شد.');
    }

    public function confirm(Order $order)
    {
        try {
            $this->stateMachine->transition($order, OrderStatus::Completed, $order->user, 'تأیید دریافت توسط مشتری', 'user');
        } catch (ValidationException|AuthorizationException $e) {
            return back()->with('error', $e instanceof ValidationException ? collect($e->errors())->flatten()->first('امکان تأیید این سفارش وجود ندارد.') : 'امکان تأیید این سفارش وجود ندارد.');
        }

        return back()->with('success', 'از خرید شما متشکریم! حالا می‌توانید نظر خود را ثبت کنید.');
    }

    /** Put the same dishes (today's portions) back into the cart. */
    public function reorder(Request $request, Order $order)
    {
        Gate::authorize('reorder', $order);
        $added = 0;
        foreach ($order->items as $item) {
            $live = MenuItem::query()->live()->today()->where('dish_id', $item->dish_id)->first();
            if ($live) {
                $this->cart->add($live->id, $item->qty, null, $request->user());
                $added++;
            }
        }

        return $added
            ? redirect()->route('cart.index')->with('success', 'مواد این سفارش دوباره به سبد خرید اضافه شد.')
            : back()->with('info', 'غذاهای این سفارش امروز در منو نیستند.');
    }
}
