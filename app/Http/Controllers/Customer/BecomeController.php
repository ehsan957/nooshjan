<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\CookProfile;
use App\Models\CourierProfile;
use App\Services\AuditService;
use App\Services\ImageUploader;
use App\Services\Settings;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BecomeController extends Controller
{
    public function showCook()
    {
        $profile = auth()->user()->cookProfile;
        if ($profile) {
            return redirect()->route('cook.pending');
        }

        return view('profile.become-cook', ['cities' => City::query()->active()->get()]);
    }

    public function storeCook(Request $request)
    {
        $user = $request->user();
        if ($user->cookProfile) {
            return redirect()->route('cook.pending');
        }

        $data = $request->validate([
            'kitchen_name' => ['required', 'string', 'max:80'],
            'bio' => ['required', 'string', 'min:30', 'max:1200'],
            'specialties' => ['nullable', 'string', 'max:200'],
            'city_id' => ['required', 'integer', 'exists:cities,id'],
            'address' => ['required', 'string', 'max:500'],
            'national_id' => ['required', 'digits:10'],
            'sheba' => ['required', 'string', 'max:30', 'regex:/^IR\d{24}$/'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [], [
            'bio' => 'معرفی آشپزخانه', 'sheba' => 'شمارهٔ شبا', 'national_id' => 'کد ملی',
        ]);

        $sheba = strtoupper(trim($data['sheba']));
        if (preg_match('/^\d{24}$/', $sheba)) {
            $sheba = 'IR'.$sheba;
        }

        $profile = new CookProfile($data);
        $profile->sheba = $sheba;
        $profile->slug = $this->slug($data['kitchen_name']);
        $profile->status = 'pending';
        $profile->delivery_modes = array_values(array_intersect(['pickup', 'courier'], Settings::enabledDeliveryModes()));
        $profile->payment_methods = array_values(array_intersect(['cash', 'wallet', 'online'], Settings::enabledPaymentMethods()));
        $profile->delivery_fee = Settings::int('delivery_base_fee', 35000);

        if ($request->hasFile('logo')) {
            $profile->logo = app(ImageUploader::class)->storeCover($request->file('logo'), 'cooks', 500);
        }

        $profile->user()->associate($user);
        $profile->save();
        $user->unsetRelation('cookProfile');

        AuditService::log('cook.applied', $profile, null, ['kitchen_name' => $profile->kitchen_name]);

        return redirect()->route('cook.pending')->with('success', 'درخواست شما ثبت شد و پس از بررسی مدیر تأیید می‌شود.');
    }

    public function showCourier()
    {
        if (auth()->user()->courierProfile) {
            return redirect()->route('courier.pending');
        }

        return view('profile.become-courier', ['cities' => City::query()->active()->get()]);
    }

    public function storeCourier(Request $request)
    {
        $user = $request->user();
        if ($user->courierProfile) {
            return redirect()->route('courier.pending');
        }

        $data = $request->validate([
            'vehicle_type' => ['required', Rule::in(array_keys(config('nooshjan.vehicle_types')))],
            'plate_number' => ['nullable', 'string', 'max:15'],
            'national_id' => ['required', 'digits:10'],
            'sheba' => ['nullable', 'string', 'max:30'],
            'city_id' => ['required', 'integer', 'exists:cities,id'],
        ], [], ['national_id' => 'کد ملی']);

        $profile = new CourierProfile($data);
        $profile->status = 'pending';
        $profile->user()->associate($user);
        $profile->save();

        return redirect()->route('courier.pending')->with('success', 'درخواست شما ثبت شد و پس از بررسی مدیر تأیید می‌شود.');
    }

    public function pending(string $role)
    {
        $profile = $role === 'cook' ? auth()->user()->cookProfile : auth()->user()->courierProfile;

        return view('profile.pending', ['role' => $role, 'profile' => $profile]);
    }

    private function slug(string $name): string
    {
        $slug = slug_fa($name);
        $count = 1;
        while (CookProfile::query()->where('slug', $slug)->exists()) {
            $slug = slug_fa($name).'-'.(++$count);
        }

        return $slug;
    }
}
