@extends('layouts.dashboard', ['role' => 'admin'])
@section('dashboard-content')
    <x-ui.page-header title="نظرات" subtitle="نظرات مشتریان را مدیریت کنید.">
        <div class="flex gap-1">@foreach (['' => 'همه', 'pending' => 'در انتظار', 'approved' => 'تأییدشده', 'rejected' => 'ردشده'] as $v => $l)<a href="{{ route('admin.reviews.index', array_filter(['status' => $v])) }}" class="btn {{ request('status') === $v || ($v === '' && ! request('status')) ? 'btn-primary' : 'btn-secondary' }} btn-sm">{{ $l }}</a>@endforeach</div>
    </x-ui.page-header>
    <div class="card overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>مشتری</th><th>آشپزخانه</th><th>نظر</th><th>امتیاز</th><th>وضعیت</th><th>اقدام</th></tr></thead>
            <tbody>
                @foreach ($reviews as $review)
                    <tr>
                        <td class="text-sm">{{ $review->user?->name }}</td>
                        <td class="text-sm">{{ $review->cook?->kitchen_name }}</td>
                        <td class="max-w-xs text-sm"><p class="line-clamp-2">{{ $review->comment }}</p>@if ($review->reply)<p class="text-xs text-ink-500">پاسخ: {{ $review->reply }}</p>@endif</td>
                        <td class="text-sm"><span class="flex items-center gap-1 text-gold-600"><x-icon name="star-solid" class="h-4 w-4" />{{ fa_digits($review->rating) }}</span></td>
                        <td><x-ui.status :status="$review->status" :label="$review->statusLabel()" /></td>
                        <td><div class="flex gap-1">
                            @if ($review->status !== 'approved')<form method="post" action="{{ route('admin.reviews.status', $review) }}">@csrf<input type="hidden" name="status" value="approved" /><button class="btn btn-success btn-sm">تأیید</button></form>@endif
                            @if ($review->status !== 'rejected')<form method="post" action="{{ route('admin.reviews.status', $review) }}">@csrf<input type="hidden" name="status" value="rejected" /><button class="btn btn-ghost btn-sm text-rose-600">رد</button></form>@endif
                            <form method="post" action="{{ route('admin.reviews.destroy', $review) }}" data-confirm="نظر حذف شود؟">@csrf @method('delete')<button class="btn btn-ghost btn-sm text-rose-600"><x-icon name="trash" class="h-4 w-4" /></button></form>
                        </div></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-5 py-3">{{ $reviews->links() }}</div>
    </div>
@endsection
