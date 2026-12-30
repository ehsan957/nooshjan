<?php

namespace App\Http\Requests;

use App\Services\Settings;
use Illuminate\Foundation\Http\FormRequest;

class MenuItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $max = (int) Settings::get('menu_max_days_ahead', 7);

        return [
            'dish_id' => ['required', 'integer', 'exists:dishes,id'],
            'serve_date' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.now()->addDays($max)->toDateString()],
            'ready_from' => ['required', 'date_format:H:i'],
            'ready_until' => ['required', 'date_format:H:i', 'after:ready_from'],
            'portions_total' => ['required', 'integer', 'between:1,500'],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'note' => ['nullable', 'string', 'max:200'],
            'is_recurring' => ['nullable', 'boolean'],
            'repeat_days' => ['nullable', 'array'],
            'repeat_days.*' => ['integer', 'between:0,6'],
        ];
    }

    public function messages(): array
    {
        return [
            'ready_until.after' => 'زمان پایان بازه باید بعد از شروع باشد.',
            'serve_date.before_or_equal' => 'بیشتر از '.fa_num(Settings::get('menu_max_days_ahead', 7)).' روز جلوتر قابل ثبت نیست.',
        ];
    }
}
