@extends('layouts.dashboard', ['role' => 'admin'])
@section('dashboard-content')
    <x-ui.page-header title="مقالات، دستور پخت و اطلاعیه‌ها" subtitle="محتوای آموزشی و اطلاعیه‌های سامانه را منتشر کنید.">
        <a href="{{ route('admin.posts.create', ['type' => 'recipe']) }}" class="btn btn-primary"><x-icon name="plus" class="h-5 w-5" /> دستور پخت جدید</a>
        <a href="{{ route('admin.posts.create', ['type' => 'post']) }}" class="btn btn-secondary"><x-icon name="document-plus" class="h-5 w-5" /> مقاله جدید</a>
    </x-ui.page-header>
    <div class="card overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>عنوان</th><th>نوع</th><th>وضعیت</th><th>بازدید</th><th>تاریخ</th><th>اقدام</th></tr></thead>
            <tbody>
                @foreach ($posts as $post)
                    <tr>
                        <td><div class="flex items-center gap-3"><img src="{{ $post->coverUrl() }}" alt="" class="h-12 w-16 rounded-lg object-cover" /><div><a href="{{ $post->url() }}" target="_blank" class="font-semibold hover:text-brand-700">{{ $post->title }}</a><p class="text-xs text-ink-500">{{ $post->author?->name }}</p></div></div></td>
                        <td class="text-sm">{{ $post->typeLabel() }}</td>
                        <td><x-ui.status :status="$post->status === 'published' ? 'active' : 'pending'" :label="$post->status === 'published' ? 'منتشرشده' : 'پیش‌نویس'" />@if ($post->featured)<span class="badge bg-gold-300/50 text-gold-600">ویژه</span>@endif</td>
                        <td class="text-sm">{{ fa_num($post->views_count) }}</td>
                        <td class="text-xs text-ink-500">{{ fa_datetime($post->published_at ?? $post->created_at) }}</td>
                        <td><div class="flex gap-1"><a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-secondary btn-sm">ویرایش</a><form method="post" action="{{ route('admin.posts.destroy', $post) }}" data-confirm="محتوا حذف شود؟">@csrf @method('delete')<button class="btn btn-ghost btn-sm text-rose-600"><x-icon name="trash" class="h-4 w-4" /></button></form></div></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-5 py-3">{{ $posts->links() }}</div>
    </div>
@endsection
