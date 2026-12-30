@extends('layouts.dashboard', ['role' => 'admin'])
@push('head')
    @vite(['resources/js/editor.js'])
@endpush
@section('dashboard-content')
    <x-ui.page-header :title="$post->exists ? 'ویرایش محتوا' : ($post->type === 'recipe' ? 'دستور پخت جدید' : 'محتوای جدید')">
        <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary btn-sm">بازگشت</a>
    </x-ui.page-header>

    <form method="post" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" enctype="multipart/form-data" class="grid gap-6 xl:grid-cols-3">
        @csrf @if ($post->exists)@method('put') @endif
        <div class="space-y-6 xl:col-span-2">
            <div class="card space-y-4 p-5">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="label" for="title">عنوان</label><input id="title" type="text" name="title" class="input" value="{{ old('title', $post->title) }}" required /><x-ui.error for="title" /></div>
                    <div><label class="label" for="type">نوع</label><select id="type" name="type" class="input">@foreach (['post' => 'مقاله', 'recipe' => 'دستور پخت', 'announcement' => 'اطلاعیه'] as $v => $l)<option value="{{ $v }}" @selected(old('type', $post->type) === $v)>{{ $l }}</option>@endforeach</select></div>
                </div>
                <div><label class="label" for="excerpt">خلاصه (برای کارت‌ها)</label><textarea id="excerpt" name="excerpt" rows="2" class="input">{{ old('excerpt', $post->excerpt) }}</textarea></div>
                <div>
                    <span class="label">متن اصلی</span>
                    <div class="overflow-hidden rounded-xl ring-1 ring-sand-300 focus-within:ring-2 focus-within:ring-brand-500">
                        <div class="flex flex-wrap gap-1 border-b border-sand-200 bg-sand-50 p-1.5">
                            <button type="button" data-cmd="bold" class="btn btn-ghost btn-sm !px-2 font-black">B</button>
                            <button type="button" data-cmd="italic" class="btn btn-ghost btn-sm !px-2 italic">I</button>
                            <button type="button" data-cmd="underline" class="btn btn-ghost btn-sm !px-2 underline">U</button>
                            <button type="button" data-cmd="strike" class="btn btn-ghost btn-sm !px-2 line-through">S</button>
                            <span class="mx-1 w-px bg-sand-300"></span>
                            <button type="button" data-cmd="toggleHeading" data-arg="2" class="btn btn-ghost btn-sm">عنوان</button>
                            <button type="button" data-cmd="toggleBulletList" class="btn btn-ghost btn-sm"><x-icon name="list-bullet" class="h-4 w-4" /></button>
                            <button type="button" data-cmd="toggleOrderedList" class="btn btn-ghost btn-sm"><x-icon name="queue-list" class="h-4 w-4" /></button>
                            <button type="button" data-cmd="toggleBlockquote" class="btn btn-ghost btn-sm">نقل‌قول</button>
                            <span class="mx-1 w-px bg-sand-300"></span>
                            <button type="button" data-cmd="align" data-arg="right" class="btn btn-ghost btn-sm">راست</button>
                            <button type="button" data-cmd="align" data-arg="center" class="btn btn-ghost btn-sm">وسط</button>
                            <button type="button" data-cmd="setLink" class="btn btn-ghost btn-sm">لینک</button>
                            <button type="button" data-cmd="link" data-arg="unset" class="btn btn-ghost btn-sm">حذف لینک</button>
                            <button type="button" data-image-picker class="btn btn-ghost btn-sm"><x-icon name="photo" class="h-4 w-4" /> تصویر</button>
                        </div>
                        <div data-editor data-target="#body" data-upload="{{ route('admin.uploads') }}" data-placeholder="متن را اینجا بنویسید…"></div>
                    </div>
                    <textarea id="body" name="body" class="sr-only">{{ old('body', $post->body) }}</textarea>
                </div>
                <div>
                    <label class="label" for="tags">برچسب‌ها (با ویرگول)</label>
                    <input id="tags" type="text" name="tags" class="input" value="{{ old('tags', implode('، ', $post->tags ?? [])) }}" placeholder="خورشت، سنتی، مادربزرگ" />
                </div>
            </div>

            <div class="card space-y-4 p-5" x-data="{ recipe: {{ old('type', $post->type) === 'recipe' ? 'true' : 'false' }} }">
                <h2 class="font-bold">جزئیات دستور پخت (اختیاری)</h2>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div><label class="label" for="prep_minutes">آماده‌سازی (دقیقه)</label><input id="prep_minutes" type="number" name="prep_minutes" min="0" class="input" value="{{ old('prep_minutes', $post->prep_minutes) }}" /></div>
                    <div><label class="label" for="cook_minutes">پخت (دقیقه)</label><input id="cook_minutes" type="number" name="cook_minutes" min="0" class="input" value="{{ old('cook_minutes', $post->cook_minutes) }}" /></div>
                    <div><label class="label" for="servings">تعداد نفرات</label><input id="servings" type="number" name="servings" min="1" class="input" value="{{ old('servings', $post->servings) }}" /></div>
                </div>
                <div>
                    <span class="label">مواد لازم (هر خط یک مورد)</span>
                    <textarea name="ingredients_text" rows="5" class="input font-mono" placeholder="گوشت خورشتی ۵۰۰ گرم&#10;سبزیجات قورمه ۵۰۰ گرم">{{ old('ingredients_text', implode("\n", $post->ingredients ?? [])) }}</textarea>
                </div>
                <div>
                    <span class="label">مراحل تهیه (هر خط یک مرحله)</span>
                    <textarea name="steps_text" rows="6" class="input leading-7" placeholder="پیاز را سرخ کنید…">{{ old('steps_text', implode("\n", $post->steps ?? [])) }}</textarea>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card space-y-3 p-5">
                <h2 class="font-bold">انتشار</h2>
                <div><label class="label" for="status">وضعیت</label><select id="status" name="status" class="input"><option value="draft" @selected(old('status', $post->status) === 'draft')>پیش‌نویس</option><option value="published" @selected(old('status', $post->status) === 'published')>انتشار</option></select></div>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="featured" value="1" class="rounded border-sand-300 text-brand-600" @checked(old('featured', $post->featured)) /> ویژه (در صفحهٔ دستور پخت‌ها برجسته شود)</label>
                <button type="submit" class="btn btn-primary btn-lg btn-block">ذخیره</button>
            </div>
            <div class="card space-y-3 p-5">
                <h2 class="font-bold">تصویر جلد</h2>
                @if ($post->cover)<img src="{{ $post->coverUrl() }}" alt="" class="h-40 w-full rounded-xl object-cover" />@endif
                <input type="file" name="cover" accept="image/*" class="block w-full text-sm file:me-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:font-semibold file:text-brand-700" />
            </div>
        </div>
    </form>
@endsection
