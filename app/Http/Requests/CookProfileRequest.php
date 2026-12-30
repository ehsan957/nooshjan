<?php

namespace App\Http\Requests;

use App\Services\Settings;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CookProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $profile = $this->route('cook') ?? $this->user()->cookProfile;

        return [
            'kitchen_name' => ['required', 'string', 'max:80'],
            'bio' => ['nullable', 'string', 'max:1200'],
            'specialties' => ['nullable', 'string', 'max:200'],
            'city_id' => ['required', 'integer', 'exists:cities,id'],
            'address' => ['required', 'string', 'max:500'],
            'postal_code' => ['nullable', 'digits:10'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
            'national_id' => ['required', 'digits:10'],
            'sheba' => ['nullable', 'string', 'max:30', 'regex:/^IR\d{24}$/'],
            'card_number' => ['nullable', 'digits:16'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_logo' => ['nullable', 'boolean'],
            'remove_cover' => ['nullable', 'boolean'],
            'delivery_modes' => ['required', 'array', 'min:1'],
            'delivery_modes.*' => ['string', Rule::in(Settings::enabledDeliveryModes())],
            'payment_methods' => ['required', 'array', 'min:1'],
            'payment_methods.*' => ['string', Rule::in(Settings::enabledPaymentMethods())],
            'delivery_fee' => ['nullable', 'integer', 'min:0', 'max:500000'],
            'free_delivery_min' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'delivery_radius_km' => ['nullable', 'numeric', 'min:0.5', 'max:50'],
            'min_order' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'preparation_minutes' => ['nullable', 'integer', 'min:5', 'max:480'],
            'auto_accept' => ['nullable', 'boolean'],
            'is_open' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'sheba.regex' => 'شمارهٔ شبا باید با IR شروع شود و ۲۴ رقم داشته باشد.',
            'national_id.digits' => 'کد ملی باید ۱۰ رقم باشد.',
            'delivery_modes.min' => 'حداقل یک روش تحویل را انتخاب کنید.',
            'payment_methods.min' => 'حداقل یک روش پرداخت را انتخاب کنید.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'national_id' => en_digits($this->input('national_id')),
            'card_number' => en_digits($this->input('card_number')),
            'sheba' => strtoupper(trim(en_digits($this->input('sheba')) ?? '')),
        ]);
    }
}
