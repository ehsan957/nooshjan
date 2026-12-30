<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index()
    {
        $this->cart->prune(auth()->user());
        $items = $this->cart->items(auth()->user());
        $removed = session('cart_removed');

        return view('cart.index', [
            'items' => $items,
            'byCook' => $items->groupBy('menuItem.cook_id'),
            'subtotal' => $items->sum(fn ($i) => $i->lineTotal()),
            'removed' => $removed,
        ]);
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'menu_item_id' => ['required', 'integer', 'exists:menu_items,id'],
            'qty' => ['nullable', 'integer', 'between:1,20'],
            'note' => ['nullable', 'string', 'max:200'],
        ]);

        $item = MenuItem::query()->with('dish')->find($data['menu_item_id']);
        abort_unless($item && $item->cook?->status === 'approved', 404);

        if (! $item->menuItemIsLive()) {
            return back()->with('error', 'این غذا دیگر قابل سفارش نیست؛ ظرفیت آن تمام شده یا زمان سفارش گذشته است.');
        }

        $this->cart->add($item->id, (int) ($data['qty'] ?? 1), $data['note'] ?? null, auth()->user());

        return back()->with('success', '«'.$item->dish?->name.'» به سبد خرید اضافه شد.');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'cart_item_id' => ['required', 'integer'],
            'qty' => ['required', 'integer', 'between:1,20'],
        ]);
        $this->cart->update($data['cart_item_id'], $data['qty'], auth()->user());

        return back();
    }

    public function remove(Request $request)
    {
        $data = $request->validate(['cart_item_id' => ['required', 'integer']]);
        $this->cart->remove($data['cart_item_id'], auth()->user());

        return back()->with('info', 'آیتم از سبد خرید حذف شد.');
    }
}
