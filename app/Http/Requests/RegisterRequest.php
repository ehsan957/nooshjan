<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mobile' => ['required', 'regex:/^09\d{9}$/'],
            'code' => ['required', 'digits:5'],
            'name' => ['required', 'string', 'max:60'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'mobile' => normalize_mobile($this->input('mobile')),
            'code' => en_digits($this->input('code')),
        ]);
    }

    public function messages(): array
    {
        return [
            'mobile.regex' => 'شمارهٔ موبایل باید با ۰۹ شروع شود و ۱۱ رقم باشد.',
            'mobile.unique' => 'این شمارهٔ موبایل قبلاً ثبت شده است. وارد شوید.',
            'password.min' => 'رمز عبور باید حداقل ۶ کاراکتر باشد.',
        ];
    }
}
