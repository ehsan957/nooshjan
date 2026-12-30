@extends('layouts.app')
@section('title', 'درخواست پشتیبانی – نوش‌جان')
@section('content')
    <div class="mx-auto max-w-2xl px-4 py-8 sm:px-6">
        @include('partials.flash')
        <x-ui.page-header title="درخواست پشتیبانی جدید" />
        <form method="post" action="{{ route('tickets.store') }}" class="card space-y-4 p-6">
            @csrf
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="category">موضوع</label>
                    <select id="category" name="category" class="input" required>
                        @foreach (config('nooshjan.ticket_categories') as $value => $label)<option value="{{ $value }}" @selected(old('category') == $value)>{{ $label }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="label" for="order_id">سفارش مرتبط (اختیاری)</label>
                    <select id="order_id" name="order_id" class="input">
                        <option value="">—</option>
                        @foreach ($orders as $order)<option value="{{ $order->id }}" @selected(old('order_id', request('order_id')) == $order->id)>{{ $order->number }} · {{ $order->items->first()?->name }}</option>@endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="label" for="subject">عنوان</label>
                <input id="subject" type="text" name="subject" class="input" value="{{ old('subject') }}" required />
                <x-ui.error for="subject" />
            </div>
            <div>
                <label class="label" for="body">توضیحات</label>
                <textarea id="body" name="body" rows="5" class="input" required placeholder="مشکل را با جزئیات بنویسید…">{{ old('body') }}</textarea>
                <x-ui.error for="body" />
            </div>
            <button type="submit" class="btn btn-primary">ارسال درخواست</button>
        </form>
    </div>
@endsection
