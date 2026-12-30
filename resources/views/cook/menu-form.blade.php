@extends('layouts.dashboard')
@section('dashboard-content')
    <x-ui.page-header :title="$item->exists ? 'ویرایش آیتم منو' : 'گذاشتن غذا برای فروش'" :subtitle="$item->exists ? '' : 'مثلاً: ۳ پرس قورمه‌سبزی برای امروز، آماده بین ۱۳ تا ۱۶'">
        <a href="{{ route('cook.menu.index') }}" class="btn btn-secondary btn-sm">بازگشت</a>
    </x-ui.page-header>

    @if ($dishes->isEmpty())
        <x-ui.empty icon="square-3-stack-3d" title="اول باید غذا ثبت کنید" text="برای گذاشتن در منو، حداقل یک غذای تأییدشده لازم است."><a href="{{ route('cook.dishes.create') }}" class="btn btn-primary">ثبت غذا</a></x-ui.empty>
    @else
        @php($days = collect(range(0, (int) setting('menu_max_days_ahead', 7) - 1))->map(fn ($d) => today()->addDays($d)))
        <form method="post" action="{{ $item->exists ? route('cook.menu.update', $item) : route('cook.menu.store') }}" enctype="multipart/form-data" class="grid gap-6 xl:grid-cols-3">
            @csrf
            @if ($item->exists)@method('put') @endif
            <div class="space-y-6 xl:col-span-2">
                <div class="card space-y-4 p-5">
                    <div>
                        <label class="label" for="dish_id">غذا</label>
                        <select id="dish_id" name="dish_id" class="input" required>
                            <option value="">— انتخاب کنید —</option>
                            @foreach ($dishes as $dish)<option value="{{ $dish->id }}" @selected(old('dish_id', $item->dish_id) == $dish->id)>{{ $dish->name }} ({{ fa_price($dish->price) }})</option>@endforeach
                        </select>
                        <x-ui.error for="dish_id" />
                    </div>
                    <div>
                        <span class="label">روز سرو</span>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($days as $d)
                                <label class="chip">
                                    <input type="radio" name="serve_date" value="{{ $d->toDateString() }}" class="sr-only" @checked(old('serve_date', $item->serve_date?->toDateString() ?? request('date', today()->toDateString())) == $d->toDateString()) />
                                    {{ $d->isToday() ? 'امروز' : ($d->isTomorrow() ? 'فردا' : \App\Support\Jalali::format($d, 'l j F')) }}
                                </label>
                            @endforeach
                        </div>
                        <x-ui.error for="serve_date" />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div><label class="label" for="ready_from">آماده از ساعت</label><input id="ready_from" type="time" name="ready_from" class="input" value="{{ old('ready_from', $item->ready_from) }}" required /><x-ui.error for="ready_from" /></div>
                        <div><label class="label" for="ready_until">تا ساعت</label><input id="ready_until" type="time" name="ready_until" class="input" value="{{ old('ready_until', $item->ready_until) }}" required /><x-ui.error for="ready_until" /></div>
                        <div><label class="label" for="portions_total">تعداد پرس</label><input id="portions_total" type="number" name="portions_total" min="1" max="500" class="input" value="{{ old('portions_total', $item->portions_total) }}" required /><x-ui.error for="portions_total" /></div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div><label class="label" for="price">قیمت هر پرس (تومان)</label><input id="price" type="number" name="price" min="0" step="1000" class="input" value="{{ old('price', $item->price ?: $item->dish?->price) }}" required /><x-ui.error for="price" /><p class="hint">می‌توانید برای امروز قیمت متفاوتی بگذارید (مثلاً تخفیف).</p></div>
                        <div><label class="label" for="note">توضیح امروز (اختیاری)</label><input id="note" type="text" name="note" class="input" value="{{ old('note', $item->note) }}" placeholder="امروز با گوشت تاده و لیموی عمانی…" /></div>
                    </div>
                    <p class="rounded-xl bg-sky-50 px-3 py-2 text-xs leading-5 text-sky-900"><x-icon name="information-circle" class="inline h-4 w-4" /> سفارش‌گیری تا ساعت پایان بازه ادامه دارد و مشتریان «آماده از ساعت …» را می‌بینند. تا پایان بازه پرس‌های باقی‌مانده قابل سفارش است.</p>
                </div>

                <div class="card space-y-4 p-5">
                    <h2 class="font-bold">تکرار هفتگی (اختیاری)</h2>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_recurring" value="1" class="rounded border-sand-300 text-brand-600" @checked(old('is_recurring', $item->is_recurring)) /> این غذا هر هفته به‌طور خودکار در منو قرار گیرد</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach (range(0, 6) as $i)
                            <label class="chip"><input type="checkbox" name="repeat_days[]" value="{{ $i }}" class="sr-only" @checked(in_array($i, old('repeat_days', $item->repeat_days ?? []))) /> {{ \App\Support\Jalali::DAYS[$i] }}</label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="card space-y-3 p-5">
                    <h2 class="font-bold">عکس امروز (اختیاری)</h2>
                    @if ($item->photo)<img src="{{ media_url($item->photo) }}" alt="" class="h-40 w-full rounded-xl object-cover" />@endif
                    <input type="file" name="photo" accept="image/*" class="block w-full text-sm file:me-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:font-semibold file:text-brand-700" />
                    <p class="hint">اگر عکس امروز را بگذارید، به‌جای عکس اصلی غذا نمایش داده می‌شود.</p>
                </div>
                <button type="submit" class="btn btn-primary btn-lg btn-block">{{ $item->exists ? 'ذخیرهٔ تغییرات' : 'انتشار در منو' }}</button>
            </div>
        </form>
    @endif
@endsection
