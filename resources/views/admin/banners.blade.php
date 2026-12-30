@extends('layouts.dashboard', ['role' => 'admin'])
@section('dashboard-content')
    <x-ui.page-header title="بنرها" :subtitle="$editing ? 'ویرایش بنر' : 'بنر جدید'" >
        @if ($editing)<a href="{{ route('admin.banners.index') }}" class="btn btn-secondary btn-sm">انصراف</a>@endif
    </x-ui.page-header>
    <div class="grid gap-6 lg:grid-cols-[380px_1fr]">
        <form method="post" action="{{ $editing ? route('admin.banners.update', $editing) : route('admin.banners.store') }}" enctype="multipart/form-data" class="card space-y-3 p-5">
            @csrf @if ($editing)@method('put') @endif
            <div><label class="label" for="title">عنوان</label><input id="title" type="text" name="title" class="input" value="{{ old('title', $editing?->title) }}" required /></div>
            <div><label class="label" for="subtitle">زیرعنوان</label><input id="subtitle" type="text" name="subtitle" class="input" value="{{ old('subtitle', $editing?->subtitle) }}" /></div>
            <div><label class="label" for="link">لینک (اختیاری)</label><input id="link" type="text" name="link" dir="ltr" class="input text-end" value="{{ old('link', $editing?->link) }}" placeholder="/explore" /></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="label" for="position">موقعیت</label><select id="position" name="position" class="input"><option value="hero" @selected(old('position', $editing?->position) === 'hero')>اسلایدر اصلی</option><option value="promo" @selected(old('position', $editing?->position) === 'promo')>بنر تبلیغاتی</option></select></div>
                <div><label class="label" for="sort">ترتیب</label><input id="sort" type="number" name="sort" class="input" value="{{ old('sort', $editing?->sort ?? 0) }}" /></div>
            </div>
            <div><label class="label" for="image">تصویر {{ $editing && $editing->image ? '(جایگزینی)' : '' }}</label><input id="image" type="file" name="image" accept="image/*" class="block w-full text-sm file:me-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:font-semibold file:text-brand-700" /></div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" class="rounded border-sand-300 text-brand-600" @checked(old('is_active', $editing?->is_active ?? true)) /> فعال</label>
            <button class="btn btn-primary btn-block">{{ $editing ? 'ذخیره' : 'افزودن بنر' }}</button>
        </form>
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($banners as $banner)
                <div class="card overflow-hidden">
                    <img src="{{ $banner->imageUrl() }}" alt="" class="h-36 w-full object-cover" />
                    <div class="flex items-center justify-between p-3">
                        <div><p class="text-sm font-bold">{{ $banner->title }}</p><p class="text-xs text-ink-500">{{ $banner->position === 'hero' ? 'اسلایدر اصلی' : 'تبلیغاتی' }} · {{ $banner->is_active ? 'فعال' : 'غیرفعال' }}</p></div>
                        <div class="flex gap-1"><a href="{{ route('admin.banners.index', ['edit' => $banner->id]) }}" class="btn btn-secondary btn-sm">ویرایش</a><form method="post" action="{{ route('admin.banners.destroy', $banner) }}" data-confirm="بنر حذف شود؟">@csrf @method('delete')<button class="btn btn-ghost btn-sm text-rose-600"><x-icon name="trash" class="h-4 w-4" /></button></form></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
