@extends('layouts.dashboard', ['role' => 'admin'])
@section('dashboard-content')
    <x-ui.page-header title="شهرها" subtitle="شهرهای تحت پوشش نوش‌جان." />
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="card p-5">
            <h3 class="font-bold">شهر جدید</h3>
            <form method="post" action="{{ route('admin.cities.store') }}" class="mt-4 grid gap-3 sm:grid-cols-2">
                @csrf
                <input type="text" name="name" class="input" placeholder="نام شهر" required />
                <input type="text" name="province" class="input" placeholder="استان" />
                <input type="number" name="sort" class="input" placeholder="ترتیب" />
                <div><button class="btn btn-primary">افزودن</button></div>
            </form>
        </div>
        <div class="card overflow-hidden">
            <h3 class="border-b border-sand-100 px-5 py-3 font-bold">شهرهای موجود</h3>
            <ul class="divide-y divide-sand-100">
                @foreach ($cities as $city)
                    <li>
                        <form method="post" action="{{ route('admin.cities.update', $city) }}" class="flex flex-wrap items-center gap-2 px-5 py-3">
                            @csrf @method('put')
                            <input type="text" name="name" value="{{ $city->name }}" class="input w-28 py-1.5" required />
                            <input type="text" name="province" value="{{ $city->province }}" class="input w-28 py-1.5" />
                            <input type="number" name="sort" value="{{ $city->sort }}" class="input w-16 py-1.5" />
                            <span class="text-xs text-ink-500">{{ fa_num($city->cooks_count) }} آشپزخانه</span>
                            <label class="flex items-center gap-1 text-xs"><input type="checkbox" name="is_active" value="1" class="rounded border-sand-300 text-brand-600" @checked($city->is_active) /> فعال</label>
                            <button class="btn btn-secondary btn-sm">ذخیره</button>
                            @if ($city->cooks_count === 0)
                                <button type="button" class="btn btn-ghost btn-sm text-rose-600" onclick="if (confirm('حذف شود؟')) { this.nextElementSibling.submit(); } return false;"><x-icon name="trash" class="h-4 w-4" /></button>
                                <form method="post" action="{{ route('admin.cities.destroy', $city) }}" class="hidden">@csrf @method('delete')</form>
                            @endif
                        </form>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endsection
