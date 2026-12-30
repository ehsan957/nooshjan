<?php

namespace App\Http\Controllers\Cook;

use App\Http\Requests\MenuItemRequest;
use App\Models\CookProfile;
use App\Models\Favorite;
use App\Models\MenuItem;
use App\Services\ImageUploader;
use App\Services\MenuService;
use App\Services\Notifier;
use App\Support\Jalali;
use Carbon\Carbon;

class MenuItemController extends CookBaseController
{
    public function __construct(private ImageUploader $uploader) {}

    public function index()
    {
        $cook = $this->cook();
        $date = request('date') ? Carbon::parse(request('date')) : today();
        $items = $cook->menuItems()->forDate($date)->with('dish')->orderBy('ready_from')->get();
        $recurring = $cook->menuItems()->where('is_recurring', true)->with('dish')->get();

        return view('cook.menu-index', [
            'cook' => $cook,
            'items' => $items,
            'recurring' => $recurring,
            'date' => $date,
            'dayLabel' => jalali_day_label($date),
        ]);
    }

    public function create()
    {
        return view('cook.menu-form', [
            'item' => new MenuItem(['serve_date' => today()->toDateString(), 'ready_from' => '13:00', 'ready_until' => '16:00', 'portions_total' => 3]),
            'dishes' => $this->cook()->dishes()->approved()->where('is_active', true)->orderBy('name')->get(),
            'days' => Jalali::DAYS,
        ]);
    }

    public function store(MenuItemRequest $request)
    {
        $data = $request->validated();
        $data['status'] = 'available';
        $data['is_recurring'] = $request->boolean('is_recurring');
        if ($request->hasFile('photo')) {
            $data['photo'] = $this->uploader->store($request->file('photo'), 'menus', [1200, 900]);
        }

        $item = $this->cook()->menuItems()->create($data);

        if ($item->is_recurring) {
            app(MenuService::class)->publishRecurring($this->cook(), today());
        }
        $this->notifyFollowers($item);

        return redirect()->route('cook.menu.index', ['date' => $item->serve_date->toDateString()])->with('success', 'غذا برای '.$item->serve_date.' ثبت شد و مشتریان می‌توانند سفارش دهند.');
    }

    public function edit(MenuItem $item)
    {
        $this->ownsMenuItem($item);

        return view('cook.menu-form', [
            'item' => $item,
            'dishes' => $this->cook()->dishes()->approved()->where('is_active', true)->orderBy('name')->get(),
            'days' => Jalali::DAYS,
        ]);
    }

    public function update(MenuItemRequest $request, MenuItem $item)
    {
        $this->ownsMenuItem($item);
        $data = $request->validated();
        $data['is_recurring'] = $request->boolean('is_recurring');
        if ($request->hasFile('photo')) {
            $this->uploader->delete($item->photo);
            $data['photo'] = $this->uploader->store($request->file('photo'), 'menus', [1200, 900]);
        }

        $item->update($data);

        return redirect()->route('cook.menu.index', ['date' => $item->serve_date->toDateString()])->with('success', 'منو به‌روزرسانی شد.');
    }

    public function destroy(MenuItem $item)
    {
        $this->ownsMenuItem($item);
        $this->uploader->delete($item->photo);
        $item->delete();

        return back()->with('info', 'آیتم منو حذف شد.');
    }

    public function toggle(MenuItem $item)
    {
        $this->ownsMenuItem($item);
        $item->update(['status' => $item->status === 'available' ? 'hidden' : 'available']);

        return back()->with('success', $item->status === 'available' ? 'غذا دوباره قابل سفارش شد.' : 'غذا موقتاً از سفارش‌گیری خارج شد.');
    }

    public function soldOut(MenuItem $item)
    {
        $this->ownsMenuItem($item);
        $item->update(['portions_sold' => $item->portions_total]);

        return back()->with('success', 'ظرفیت این غذا تکمیل شد.');
    }

    /** Tell followers once per day when a cook publishes food for today/tomorrow. */
    private function notifyFollowers(MenuItem $item): void
    {
        if (! $item->serve_date->betweenIncluded(today(), today()->addDay())) {
            return;
        }

        $alreadyAnnounced = $item->cook->menuItems()->forDate($item->serve_date)->whereKeyNot($item->id)->exists();
        if ($alreadyAnnounced) {
            return;
        }

        $cook = $item->cook;
        $followers = Favorite::query()->where('favorable_type', CookProfile::class)->where('favorable_id', $cook->id)
            ->with('user')->get()->pluck('user')->filter();

        foreach ($followers as $user) {
            Notifier::send($user, 'غذای تازه در '.$cook->kitchen_name, 'آشپزخانه‌ای که دنبال می‌کنید امروز غذا گذاشته است: '.$item->dish?->name.' ('.$item->windowLabel().')', route('cooks.show', $cook), 'sparkles', null, 'promotions');
        }
    }
}
