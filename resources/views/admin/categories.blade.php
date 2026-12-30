@extends('layouts.dashboard', ['role' => 'admin'])
@section('dashboard-content')
    <x-ui.page-header title="دسته‌بندی‌ها" subtitle="دسته‌بندی‌های منوی غذا را مدیریت کنید." />
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="card p-5">
            <h3 class="font-bold">دسته‌بندی جدید</h3>
            <form method="post" action="{{ route('admin.categories.store') }}" class="mt-4 grid gap-3 sm:grid-cols-2">
                @csrf
                <input type="text" name="name" class="input" placeholder="نام" required />
                <input type="number" name="sort" class="input" placeholder="ترتیب" />
                <div class="sm:col-span-2">
                    <span class="label">آیکون</span>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($icons as $icon)<label class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl border-2 border-sand-200 text-ink-600 has-checked:border-brand-600 has-checked:bg-brand-50"><input type="radio" name="icon" value="{{ $icon }}" class="sr-only" @checked($icon === 'sparkles') /><x-icon name="{{ $icon }}" class="h-5 w-5" /></label>@endforeach
                    </div>
                </div>
                <div class="sm:col-span-2"><button class="btn btn-primary">افزودن دسته‌بندی</button></div>
            </form>
        </div>
        <div class="card overflow-hidden">
            <h3 class="border-b border-sand-100 px-5 py-3 font-bold">دسته‌بندی‌های موجود</h3>
            <ul class="divide-y divide-sand-100">
                @foreach ($categories as $category)
                    <li>
                        <form method="post" action="{{ route('admin.categories.update', $category) }}" class="flex flex-wrap items-center gap-2 px-5 py-3">
                            @csrf @method('put')
                            <x-icon name="{{ $category->icon ?: 'sparkles' }}" class="h-5 w-5 text-brand-600" />
                            <input type="text" name="name" value="{{ $category->name }}" class="input w-36 py-1.5" required />
                            <input type="number" name="sort" value="{{ $category->sort }}" class="input w-16 py-1.5" />
                            <span class="text-xs text-ink-500">{{ fa_num($category->dishes_count) }} غذا</span>
                            <label class="flex items-center gap-1 text-xs"><input type="checkbox" name="is_active" value="1" class="rounded border-sand-300 text-brand-600" @checked($category->is_active) /> فعال</label>
                            <button class="btn btn-secondary btn-sm">ذخیره</button>
                            @if ($category->dishes_count === 0)
                                <button type="button" class="btn btn-ghost btn-sm text-rose-600" onclick="if (confirm('حذف شود؟')) { this.nextElementSibling.submit(); } return false;"><x-icon name="trash" class="h-4 w-4" /></button>
                                <form method="post" action="{{ route('admin.categories.destroy', $category) }}" class="hidden">@csrf @method('delete')</form>
                            @endif
                        </form>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endsection
