<?php

namespace App\Http\Controllers\Cook;

use App\Http\Requests\DishRequest;
use App\Models\Category;
use App\Models\Dish;
use App\Services\ImageUploader;

class DishController extends CookBaseController
{
    public function __construct(private ImageUploader $uploader) {}

    public function index()
    {
        $dishes = $this->cook()->dishes()->with('category')->withCount('menuItems')->latest('id')->get();

        return view('cook.dishes-index', compact('dishes'));
    }

    public function create()
    {
        return view('cook.dish-form', [
            'dish' => new Dish,
            'categories' => Category::query()->active()->get(),
            'allergens' => config('nooshjan.allergens'),
            'dietary' => config('nooshjan.dietary'),
        ]);
    }

    public function store(DishRequest $request)
    {
        $dish = $this->cook()->dishes()->create(array_merge($request->validated(), [
            'slug' => $this->slug($request->input('name')),
            'images' => $this->uploadImages($request),
            'status' => 'pending',
            'is_active' => $request->boolean('is_active', true),
        ]));

        return redirect()->route('cook.dishes.index')->with('success', 'غذا ثبت شد و پس از تأیید مدیریت در منو قرار می‌گیرد.');
    }

    public function edit(Dish $dish)
    {
        $this->ownsDish($dish);

        return view('cook.dish-form', [
            'dish' => $dish,
            'categories' => Category::query()->active()->get(),
            'allergens' => config('nooshjan.allergens'),
            'dietary' => config('nooshjan.dietary'),
        ]);
    }

    public function update(DishRequest $request, Dish $dish)
    {
        $this->ownsDish($dish);
        $images = $dish->images ?? [];
        $keep = $request->input('keep_images', []);
        $images = array_values(array_intersect($images, $keep));
        $images = array_merge($images, $this->uploadImages($request));
        $images = array_slice($images, 0, 4);

        $dish->update(array_merge($request->validated(), [
            'images' => $images,
            'is_active' => $request->boolean('is_active'),
            'status' => 'pending',
            'reject_reason' => null,
        ]));

        return redirect()->route('cook.dishes.index')->with('success', 'غذا به‌روزرسانی شد و دوباره بررسی می‌شود.');
    }

    public function destroy(Dish $dish)
    {
        $this->ownsDish($dish);
        foreach ($dish->images ?? [] as $img) {
            $this->uploader->delete($img);
        }
        $dish->delete();

        return back()->with('info', 'غذا حذف شد.');
    }

    public function toggle(Dish $dish)
    {
        $this->ownsDish($dish);
        $dish->toggle('is_active')->save();

        return back()->with('success', $dish->is_active ? 'غذا فعال شد.' : 'غذا از منو پنهان شد.');
    }

    private function uploadImages(DishRequest $request): array
    {
        $paths = [];
        foreach ($request->file('images', []) as $file) {
            $paths[] = $this->uploader->store($file, 'dishes', [1200, 1200]);
        }

        return $paths;
    }

    private function slug(string $name): string
    {
        $slug = slug_fa($name);
        $count = 1;
        while (Dish::query()->where('cook_id', $this->cook()->id)->where('slug', $slug)->exists()) {
            $slug = slug_fa($name).'-'.(++$count);
        }

        return $slug;
    }
}
