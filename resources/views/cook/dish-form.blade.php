@extends('layouts.dashboard')
@section('dashboard-content')
    <x-ui.page-header :title="$dish->exists ? 'ویرایش غذا' : 'غذای جدید'" :subtitle="'بعد از ذخیره، مدیر آن را بررسی و تأیید می‌کند.'">
        <a href="{{ route('cook.dishes.index') }}" class="btn btn-secondary btn-sm">بازگشت</a>
    </x-ui.page-header>

    <form method="post" action="{{ $dish->exists ? route('cook.dishes.update', $dish) : route('cook.dishes.store') }}" enctype="multipart/form-data" class="grid gap-6 xl:grid-cols-3">
        @csrf
        @if ($dish->exists)@method('put') @endif
        <div class="space-y-6 xl:col-span-2">
            <div class="card space-y-4 p-5">
                <h2 class="font-bold">اطلاعات اصلی</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="name">نام غذا</label>
                        <input id="name" type="text" name="name" class="input" value="{{ old('name', $dish->name) }}" required />
                        <x-ui.error for="name" />
                    </div>
                    <div>
                        <label class="label" for="category_id">دسته‌بندی</label>
                        <select id="category_id" name="category_id" class="input" required>
                            <option value="">—</option>
                            @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $dish->category_id) == $c->id)>{{ $c->name }}</option>@endforeach
                        </select>
                        <x-ui.error for="category_id" />
                    </div>
                    <div>
                        <label class="label" for="price">قیمت هر پرس (تومان)</label>
                        <input id="price" type="number" name="price" min="0" step="1000" class="input" value="{{ old('price', $dish->price) }}" required />
                        <x-ui.error for="price" />
                    </div>
                    <div>
                        <label class="label" for="serving_desc">توضیح پرس</label>
                        <input id="serving_desc" type="text" name="serving_desc" class="input" value="{{ old('serving_desc', $dish->serving_desc) }}" placeholder="مثلاً با ۲۰۰ گرم برنج و ماست" />
                    </div>
                </div>
                <div>
                    <label class="label" for="description">توضیحات</label>
                    <textarea id="description" name="description" rows="4" class="input" required placeholder="غذا را طوری توصیف کنید که مشتری هوس کند…">{{ old('description', $dish->description) }}</textarea>
                    <x-ui.error for="description" />
                </div>
                <div>
                    <label class="label" for="ingredients">مواد اولیه</label>
                    <textarea id="ingredients" name="ingredients" rows="2" class="input">{{ old('ingredients', $dish->ingredients) }}</textarea>
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div><label class="label" for="calories">کالری (اختیاری)</label><input id="calories" type="number" name="calories" min="0" class="input" value="{{ old('calories', $dish->calories) }}" /></div>
                    <div><label class="label" for="prep_minutes">زمان آماده‌سازی (دقیقه)</label><input id="prep_minutes" type="number" name="prep_minutes" min="1" class="input" value="{{ old('prep_minutes', $dish->prep_minutes) }}" /></div>
                    <div><label class="label" for="spice_level">میزان تندی</label><select id="spice_level" name="spice_level" class="input">@foreach ([0 => 'بدون تندی', 1 => 'کمی تند', 2 => 'تند', 3 => 'خیلی تند'] as $v => $l)<option value="{{ $v }}" @selected((int) old('spice_level', $dish->spice_level) === $v)>{{ $l }}</option>@endforeach</select></div>
                </div>
            </div>

            <div class="card space-y-4 p-5">
                <h2 class="font-bold">ویژگی‌ها</h2>
                <div>
                    <span class="label">ویژگی‌های غذایی</span>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($dietary as $key => $label)
                            <label class="chip"><input type="checkbox" name="dietary[]" value="{{ $key }}" class="sr-only" @checked(in_array($key, old('dietary', $dish->dietary ?? []))) /> {{ $label }}</label>
                        @endforeach
                    </div>
                </div>
                <div>
                    <span class="label">آلرژن‌ها</span>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($allergens as $key => $label)
                            <label class="chip"><input type="checkbox" name="allergens[]" value="{{ $key }}" class="sr-only" @checked(in_array($key, old('allergens', $dish->allergens ?? []))) /> {{ $label }}</label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card space-y-4 p-5">
                <h2 class="font-bold">تصاویر</h2>
                @if ($dish->images)
                    <div class="grid grid-cols-2 gap-2">
                        @foreach ($dish->images as $i => $img)
                            <label class="relative overflow-hidden rounded-xl">
                                <img src="{{ media_url($img) }}" alt="" class="h-24 w-full object-cover" />
                                <input type="hidden" name="keep_images[]" value="{{ $img }}" />
                                <button type="button" class="absolute top-1 end-1 flex h-6 w-6 items-center justify-center rounded-full bg-rose-600 text-white" onclick="this.parentElement.remove()" aria-label="حذف تصویر"><x-icon name="x-mark" class="h-3.5 w-3.5" /></button>
                            </label>
                        @endforeach
                    </div>
                @endif
                <div>
                    <label class="label" for="images">افزودن عکس (حداکثر ۴ عکس، هر کدام کمتر از ۴ مگابایت)</label>
                    <input id="images" type="file" name="images[]" accept="image/*" multiple class="block w-full text-sm file:me-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:font-semibold file:text-brand-700" />
                    <x-ui.error for="images" />
                    <x-ui.error for="images.0" />
                </div>
                <p class="hint">عکس اول به‌عنوان تصویر اصلی نمایش داده می‌شود. تصاویر به‌صورت خودکار بهینه می‌شوند.</p>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" class="rounded border-sand-300 text-brand-600" @checked(old('is_active', $dish->is_active ?? true)) /> پس از تأیید، فعال باشد</label>
            </div>
            <button type="submit" class="btn btn-primary btn-lg btn-block">ذخیرهٔ غذا</button>
        </div>
    </form>
@endsection
