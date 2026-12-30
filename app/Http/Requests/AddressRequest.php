<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'label' => ['nullable', 'string', 'max:60'],
            'recipient_name' => ['required', 'string', 'max:60'],
            'recipient_mobile' => ['required', 'regex:/^09\d{9}$/'],
            'city_id' => ['required', 'integer', 'exists:cities,id'],
            'postal_code' => ['nullable', 'digits:10'],
            'address' => ['required', 'string', 'max:500'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'recipient_mobile' => normalize_mobile($this->input('recipient_mobile')),
            'postal_code' => en_digits($this->input('postal_code')),
        ]);
    }
}
