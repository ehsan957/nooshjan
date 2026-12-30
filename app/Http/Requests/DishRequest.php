<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DishRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:1500'],
            'ingredients' => ['nullable', 'string', 'max:1000'],
            'allergens' => ['nullable', 'array'],
            'allergens.*' => ['string', Rule::in(array_keys(config('nooshjan.allergens')))],
            'dietary' => ['nullable', 'array'],
            'dietary.*' => ['string', Rule::in(array_keys(config('nooshjan.dietary')))],
            'spice_level' => ['nullable', 'integer', 'between:0,3'],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'calories' => ['nullable', 'integer', 'min:0'],
            'prep_minutes' => ['nullable', 'integer', 'min:1', 'max:600'],
            'serving_desc' => ['nullable', 'string', 'max:120'],
            'images' => ['nullable', 'array', 'max:4'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'images.max' => 'حداکثر ۴ تصویر برای هر غذا مجاز است.',
            'images.*.max' => 'حجم هر تصویر باید کمتر از ۴ مگابایت باشد.',
        ];
    }
}
