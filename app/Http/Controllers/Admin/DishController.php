<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\City;
use App\Models\Dish;
use App\Services\AuditService;
use App\Services\Notifier;
use Illuminate\Http\Request;

class DishController extends Controller
{
    public function index()
    {
        $dishes = Dish::query()->with(['cook', 'category'])->when(request('status'), fn ($q) => $q->where('status', request('status')))->latest('id')->paginate(15)->withQueryString();

        return view('admin.dishes', ['dishes' => $dishes]);
    }

    public function approve(Dish $dish)
    {
        $dish->update(['status' => 'approved', 'approved_at' => now(), 'reject_reason' => null]);
        AuditService::log('dish.approved', $dish);
        Notifier::send($dish->cook?->user, 'غذا تأیید شد', 'غذای «'.$dish->name.'» تأیید شد و می‌توانید آن را در منو قرار دهید.', route('cook.dishes.index'), 'check-circle');

        return back()->with('success', 'غذا تأیید شد.');
    }

    public function reject(Request $request, Dish $dish)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);
        $dish->update(['status' => 'rejected', 'reject_reason' => $data['reason']]);
        AuditService::log('dish.rejected', $dish, null, ['reason' => $data['reason']]);
        Notifier::send($dish->cook?->user, 'غذا تأیید نشد', 'غذای «'.$dish->name.'» تأیید نشد. دلیل: '.$data['reason'], route('cook.dishes.index'), 'x-mark');

        return back()->with('info', 'غذا رد شد.');
    }

    public function toggle(Dish $dish)
    {
        $dish->toggle('is_active')->save();
        AuditService::log('dish.toggle', $dish, null, ['is_active' => $dish->is_active]);

        return back()->with('success', 'وضعیت غذا تغییر کرد.');
    }

    // ---------- categories ----------
    public function categories()
    {
        return view('admin.categories', ['categories' => Category::query()->withCount('dishes')->orderBy('sort')->get(), 'icons' => ['fire', 'square-3-stack-3d', 'beaker', 'rectangle-stack', 'cake', 'sparkles', 'sun', 'leaf', 'map', 'star', 'heart', 'bolt']]);
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:60'], 'icon' => ['nullable', 'string', 'max:40'], 'sort' => ['nullable', 'integer']]);
        Category::query()->create(['name' => $data['name'], 'slug' => slug_fa($data['name']).'-'.random_int(100, 999), 'icon' => $data['icon'] ?? 'sparkles', 'sort' => $data['sort'] ?? 0]);
        AuditService::log('category.created', null, null, $data);

        return back()->with('success', 'دسته‌بندی اضافه شد.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:60'], 'icon' => ['nullable', 'string', 'max:40'], 'sort' => ['nullable', 'integer'], 'is_active' => ['nullable', 'boolean']]);
        $data['is_active'] = $request->boolean('is_active');
        $category->update($data);
        AuditService::log('category.updated', $category, null, $data);

        return back()->with('success', 'دسته‌بندی به‌روزرسانی شد.');
    }

    public function destroyCategory(Category $category)
    {
        abort_if($category->dishes()->exists(), 403, 'این دسته‌بندی غذا دارد و قابل حذف نیست.');
        $category->delete();

        return back()->with('info', 'دسته‌بندی حذف شد.');
    }

    // ---------- cities ----------
    public function cities()
    {
        return view('admin.cities', ['cities' => City::query()->withCount('cooks')->orderBy('sort')->get()]);
    }

    public function storeCity(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:60'], 'province' => ['nullable', 'string', 'max:60'], 'sort' => ['nullable', 'integer']]);
        City::query()->create($data + ['is_active' => true]);
        AuditService::log('city.created', null, null, $data);

        return back()->with('success', 'شهر اضافه شد.');
    }

    public function updateCity(Request $request, City $city)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:60'], 'province' => ['nullable', 'string', 'max:60'], 'sort' => ['nullable', 'integer']]);
        $data['is_active'] = $request->boolean('is_active');
        $city->update($data);

        return back()->with('success', 'شهر به‌روزرسانی شد.');
    }

    public function destroyCity(City $city)
    {
        abort_if($city->cooks()->exists(), 403, 'این شهر آشپزخانه دارد و قابل حذف نیست.');
        $city->delete();

        return back()->with('info', 'شهر حذف شد.');
    }
}
