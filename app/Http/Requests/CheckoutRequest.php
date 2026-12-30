<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'address_id' => ['nullable', 'integer', 'exists:addresses,id'],
            'coupon' => ['nullable', 'string', 'max:40'],
            'note' => ['nullable', 'string', 'max:300'],
            'modes' => ['required', 'array'],
            'methods' => ['required', 'array'],
        ];
    }

    public function messages(): array
    {
        return [
            'modes.required' => 'روش تحویل را برای همهٔ آشپزخانه‌ها انتخاب کنید.',
            'methods.required' => 'روش پرداخت را برای همهٔ آشپزخانه‌ها انتخاب کنید.',
        ];
    }
}
