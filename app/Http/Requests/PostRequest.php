<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'in:post,recipe,announcement'],
            'title' => ['required', 'string', 'max:150'],
            'excerpt' => ['nullable', 'string', 'max:400'],
            'body' => ['nullable', 'string', 'max:200000'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'tags' => ['nullable', 'string', 'max:300'],
            'ingredients' => ['nullable', 'array'],
            'ingredients.*' => ['nullable', 'string', 'max:200'],
            'steps' => ['nullable', 'array'],
            'steps.*' => ['nullable', 'string', 'max:2000'],
            'prep_minutes' => ['nullable', 'integer', 'min:0', 'max:2000'],
            'cook_minutes' => ['nullable', 'integer', 'min:0', 'max:2000'],
            'servings' => ['nullable', 'integer', 'min:1', 'max:100'],
            'status' => ['required', 'in:draft,published'],
            'featured' => ['nullable', 'boolean'],
        ];
    }
}
