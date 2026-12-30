<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\City;
use App\Models\CookProfile;
use App\Models\MenuItem;

class ExploreController extends Controller
{
    public function index()
    {
        $q = trim((string) request('q'));
        $sort = request('sort', 'recommended');
        $when = request('when', 'today');

        $items = MenuItem::query()
            ->live()
            ->with(['dish.category', 'cook.user', 'cook.city'])
            ->whereHas('cook', fn ($q2) => $q2->visible())
            ->when($when === 'today', fn ($q2) => $q2->today())
            ->when($when === 'tomorrow', fn ($q2) => $q2->forDate(now()->addDay()))
            ->when($q !== '', function ($q2) use ($q) {
                $like = '%'.$q.'%';
                $q2->where(function ($q3) use ($like) {
                    $q3->whereHas('dish', fn ($q4) => $q4->where('name', 'like', $like)->orWhere('description', 'like', $like))
                        ->orWhereHas('cook', fn ($q4) => $q4->where('kitchen_name', 'like', $like))
                        ->orWhereHas('dish.category', fn ($q4) => $q4->where('name', 'like', $like));
                });
            })
            ->when(request('category'), fn ($q2) => $q2->whereHas('dish', fn ($q3) => $q3->where('category_id', request('category'))))
            ->when(request('city'), fn ($q2) => $q2->whereHas('cook', fn ($q3) => $q3->where('city_id', request('city'))))
            ->when(request('cook'), fn ($q2) => $q2->where('cook_id', request('cook')))
            ->when(request('mode'), fn ($q2) => $q2->whereHas('cook', fn ($q3) => $q3->whereJsonContains('delivery_modes', request('mode'))))
            ->when(request('diet'), fn ($q2) => $q2->whereHas('dish', fn ($q3) => $q3->whereJsonContains('dietary', request('diet'))))
            ->when(request('min'), fn ($q2) => $q2->where('price', '>=', (int) en_digits(request('min'))))
            ->when(request('max'), fn ($q2) => $q2->where('price', '<=', (int) en_digits(request('max'))))
            ->when(request('window') === 'lunch', fn ($q2) => $q2->whereTime('ready_from', '<=', '14:00'))
            ->when(request('window') === 'dinner', fn ($q2) => $q2->whereTime('ready_from', '>=', '17:00'))
            ->orderBy(match ($sort) {
                'newest' => 'id',
                'price_asc' => 'price',
                'price_desc' => 'price',
                default => 'ready_from',
            }, $sort === 'price_desc' || $sort === 'newest' ? 'desc' : 'asc')
            ->paginate(12)->withQueryString();

        return view('home.explore', [
            'items' => $items,
            'categories' => Category::query()->active()->get(),
            'cities' => City::query()->active()->get(),
            'cooks' => CookProfile::query()->visible()->orderBy('kitchen_name')->get(),
            'sort' => $sort,
            'when' => $when,
            'q' => $q,
        ]);
    }
}
