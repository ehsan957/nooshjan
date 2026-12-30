<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Services\ImageUploader;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function __construct(private ImageUploader $uploader) {}

    public function index()
    {
        return view('admin.banners', ['banners' => Banner::query()->orderBy('sort')->get(), 'editing' => request('edit') ? Banner::query()->find(request('edit')) : null]);
    }

    public function store(Request $request)
    {
        $data = $this->validate($request);
        if ($request->hasFile('image')) {
            $data['image'] = $this->uploader->store($request->file('image'), 'banners', [1800, 800]);
        }
        Banner::query()->create($data + ['is_active' => $request->boolean('is_active', true)]);

        return back()->with('success', 'بنر اضافه شد.');
    }

    public function update(Request $request, Banner $banner)
    {
        $data = $this->validate($request);
        $data['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('image')) {
            $this->uploader->delete($banner->image);
            $data['image'] = $this->uploader->store($request->file('image'), 'banners', [1800, 800]);
        }
        $banner->update($data);

        return back()->with('success', 'بنر به‌روزرسانی شد.');
    }

    public function destroy(Banner $banner)
    {
        $this->uploader->delete($banner->image);
        $banner->delete();

        return back()->with('info', 'بنر حذف شد.');
    }

    private function validate(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:200'],
            'link' => ['nullable', 'string', 'max:300'],
            'position' => ['required', 'in:hero,promo'],
            'sort' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);
    }
}
