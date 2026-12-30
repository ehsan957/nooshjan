<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request, ImageUploader $uploader)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'email' => ['nullable', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'notification_prefs' => ['nullable', 'array'],
            'notification_prefs.*' => ['boolean'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [], ['password' => 'رمز عبور جدید']);

        if ($request->hasFile('avatar')) {
            $uploader->delete($user->avatar);
            $data['avatar'] = $uploader->storeCover($request->file('avatar'), 'avatars', 400);
        }

        if (! empty($data['password'])) {
            if (! Hash::check($request->input('current_password'), $user->password)) {
                throw ValidationException::withMessages(['current_password' => 'رمز عبور فعلی درست نیست.']);
            }
            $data['password'] = $request->input('password');
        } else {
            unset($data['password']);
        }

        $prefs = $user->notification_prefs ?? [];
        foreach (['order_updates', 'promotions', 'reviews'] as $key) {
            $prefs[$key] = in_array($key, $request->input('notification_prefs', []), true);
        }
        $data['notification_prefs'] = $prefs;

        $user->update($data);

        return back()->with('success', 'اطلاعات حساب به‌روزرسانی شد.');
    }
}
