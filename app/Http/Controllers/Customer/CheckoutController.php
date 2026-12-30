<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\DeliveryFeeCalculator;
use App\Services\OrderService;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cart, private OrderService $orders, private DeliveryFeeCalculator $fees) {}

    public function index()
    {
        $user = auth()->user();
        $this->cart->prune($user);
        $items = $this->cart->items($user);
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('info', 'سبد خرید شما خالی است.');
        }

        $byCook = $items->groupBy('menuItem.cook_id');
        $addresses = $user->addresses()->with('city')->latest('is_default')->latest('id')->get();
        $defaultAddress = $addresses->firstWhere('is_default') ?? $addresses->first();

        $previews = $byCook->map(function ($lines, $cookId) use ($defaultAddress) {
            $cook = $lines->first()->menuItem->cook;
            $subtotal = $lines->sum(fn ($i) => $i->lineTotal());
            $calc = $this->fees->calculate($cook, $subtotal, $defaultAddress?->toSnapshot());

            return ['cook' => $cook, 'lines' => $lines, 'subtotal' => $subtotal, 'fee' => $calc];
        });

        return view('checkout.index', [
            'items' => $items,
            'byCook' => $byCook,
            'previews' => $previews,
            'addresses' => $addresses,
            'defaultAddress' => $defaultAddress,
            'subtotal' => $items->sum(fn ($i) => $i->lineTotal()),
            'couponInput' => old('coupon', session('coupon')),
        ]);
    }

    public function store(CheckoutRequest $request)
    {
        try {
            $result = $this->orders->checkout($request->user(), $request->validated());
        } catch (ValidationException $e) {
            return redirect()->route('checkout.index')->withInput()->withErrors($e->errors());
        } catch (\RuntimeException $e) {
            return redirect()->route('checkout.index')->withInput()->with('error', $e->getMessage());
        }

        /** @var Order $first */
        $first = $result['orders']->first();

        if ($result['payment']) {
            return redirect()->route('payments.show', $result['payment']);
        }

        return redirect()->route('orders.show', $first)->with('success', 'سفارش شما ثبت شد.');
    }
}
