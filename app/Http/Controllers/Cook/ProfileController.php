<?php

namespace App\Http\Controllers\Cook;

use App\Http\Requests\CookProfileRequest;
use App\Models\City;
use App\Services\ImageUploader;
use App\Services\Settings;

class ProfileController extends CookBaseController
{
    public function __construct(private ImageUploader $uploader) {}

    public function edit()
    {
        return view('cook.profile', [
            'cook' => $this->cook(),
            'cities' => City::query()->active()->get(),
            'enabledPayments' => Settings::enabledPaymentMethods(),
            'enabledModes' => Settings::enabledDeliveryModes(),
        ]);
    }

    public function toggleOpen()
    {
        $this->cook()->toggle('is_open')->save();

        return back()->with('success', $this->cook()->is_open ? 'سفارش‌گیری آشپزخانه فعال شد.' : 'آشپزخانه موقتاً بسته شد؛ سفارش جدیدی ثبت نمی‌شود.');
    }

    public function update(CookProfileRequest $request)
    {
        $cook = $this->cook();
        $data = $request->validated();
        $data['auto_accept'] = $request->boolean('auto_accept');
        $data['is_open'] = $request->boolean('is_open');
        $data['sheba'] = $data['sheba'] ?? null;
        if ($data['sheba'] && preg_match('/^\d{24}$/', $data['sheba'])) {
            $data['sheba'] = 'IR'.$data['sheba'];
        }

        if ($request->boolean('remove_logo')) {
            $this->uploader->delete($cook->logo);
            $data['logo'] = null;
        }
        if ($request->boolean('remove_cover')) {
            $this->uploader->delete($cook->cover_image);
            $data['cover_image'] = null;
        }
        if ($request->hasFile('logo')) {
            $this->uploader->delete($cook->logo);
            $data['logo'] = $this->uploader->storeCover($request->file('logo'), 'cooks', 500);
        }
        if ($request->hasFile('cover_image')) {
            $this->uploader->delete($cook->cover_image);
            $data['cover_image'] = $this->uploader->store($request->file('cover_image'), 'covers', [1600, 600]);
        }

        $cook->update($data);

        return back()->with('success', 'اطلاعات آشپزخانه ذخیره شد.');
    }
}
