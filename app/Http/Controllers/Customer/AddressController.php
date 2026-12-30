<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddressRequest;
use App\Models\Address;
use App\Models\City;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = auth()->user()->addresses()->with('city')->latest('is_default')->latest('id')->get();
        $editing = request('edit') ? $addresses->where('id', request('edit'))->first() : null;

        return view('addresses.index', [
            'addresses' => $addresses,
            'editing' => $editing,
            'cities' => City::query()->active()->get(),
        ]);
    }

    public function store(AddressRequest $request)
    {
        $data = $request->validated();
        $data['is_default'] = $request->boolean('is_default') || auth()->user()->addresses()->count() === 0;
        $address = auth()->user()->addresses()->create($data);
        $this->ensureSingleDefault($address);

        return redirect()->route('addresses.index')->with('success', 'آدرس ذخیره شد.');
    }

    public function update(AddressRequest $request, Address $address)
    {
        $this->owns($address);
        $data = $request->validated();
        $data['is_default'] = $request->boolean('is_default');
        $address->update($data);
        $this->ensureSingleDefault($address);

        return redirect()->route('addresses.index')->with('success', 'آدرس به‌روزرسانی شد.');
    }

    public function destroy(Address $address)
    {
        $this->owns($address);
        $address->delete();

        return back()->with('info', 'آدرس حذف شد.');
    }

    public function default(Address $address)
    {
        $this->owns($address);
        $this->ensureSingleDefault($address);

        return back()->with('success', 'آدرس پیش‌فرض تغییر کرد.');
    }

    private function owns(Address $address): void
    {
        abort_unless((int) $address->user_id === (int) auth()->id(), 403);
    }

    private function ensureSingleDefault(Address $address): void
    {
        if ($address->is_default) {
            auth()->user()->addresses()->whereKeyNot($address->id)->update(['is_default' => false]);
        }
    }
}
