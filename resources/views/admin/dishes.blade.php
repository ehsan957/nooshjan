@extends('layouts.dashboard', ['role' => 'admin'])
@section('dashboard-content')
    <x-ui.page-header title="غذاها" subtitle="تأیید یا رد غذاهای ثبت‌شده توسط آشپزخانه‌ها.">
        <div class="flex gap-1">
            @foreach (['' => 'همه', 'pending' => 'در انتظار', 'approved' => 'تأییدشده', 'rejected' => 'ردشده'] as $value => $label)
                <a href="{{ route('admin.dishes.index', array_filter(['status' => $value])) }}" class="btn {{ request('status') === $value || ($value === '' && ! request('status')) ? 'btn-primary' : 'btn-secondary' }} btn-sm">{{ $label }}</a>
            @endforeach
        </div>
    </x-ui.page-header>
    <div class="card overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>غذا</th><th>آشپزخانه</th><th>دسته</th><th>قیمت</th><th>وضعیت</th><th>اقدام</th></tr></thead>
            <tbody>
                @foreach ($dishes as $dish)
                    <tr>
                        <td><div class="flex items-center gap-3"><img src="{{ $dish->coverUrl() }}" alt="" class="h-12 w-12 rounded-xl object-cover" /><div><p class="font-semibold"><a href="{{ route('dishes.show', $dish) }}" class="hover:text-brand-700" target="_blank">{{ $dish->name }}</a></p><p class="text-xs text-ink-500 line-clamp-1">{{ $dish->description }}</p></div></div></td>
                        <td class="text-sm">{{ $dish->cook?->kitchen_name }}</td>
                        <td class="text-sm">{{ $dish->category?->name }}</td>
                        <td class="text-sm">{{ fa_price($dish->price) }}</td>
                        <td><x-ui.status :status="$dish->status" :label="['pending' => 'در انتظار تأیید', 'approved' => 'تأییدشده', 'rejected' => 'ردشده'][$dish->status] ?? $dish->status" />@if (! $dish->is_active) <span class="badge bg-sand-100 text-ink-500">پنهان</span>@endif</td>
                        <td>
                            <div class="flex flex-wrap items-center gap-1">
                                @if ($dish->status !== 'approved')<form method="post" action="{{ route('admin.dishes.approve', $dish) }}">@csrf<button class="btn btn-success btn-sm">تأیید</button></form>@endif
                                @if ($dish->status !== 'rejected')<form method="post" action="{{ route('admin.dishes.reject', $dish) }}" class="flex items-center gap-1">@csrf<input type="text" name="reason" class="input w-28 py-1.5 text-xs" placeholder="دلیل رد" required /><button class="btn btn-danger btn-sm">رد</button></form>@endif
                                @if ($dish->status === 'approved')<form method="post" action="{{ route('admin.dishes.toggle', $dish) }}">@csrf<button class="btn btn-ghost btn-sm">{{ $dish->is_active ? 'پنهان کردن' : 'نمایش' }}</button></form>@endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-5 py-3">{{ $dishes->links() }}</div>
    </div>
@endsection
