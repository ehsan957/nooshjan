@extends('layouts.dashboard', ['role' => 'admin'])
@section('dashboard-content')
    <x-ui.page-header title="کاربران" :subtitle="fa_num($users->total()) . ' کاربر'">
        <form method="get" class="flex gap-2">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="نام، موبایل یا ایمیل…" class="input w-56" />
            <select name="role" class="input w-36" onchange="this.form.submit()">
                <option value="">همهٔ نقش‌ها</option>
                @foreach (['customer' => 'مشتری', 'cook' => 'آشپز', 'courier' => 'پیک', 'admin' => 'مدیر'] as $value => $label)<option value="{{ $value }}" @selected(request('role') === $value)>{{ $label }}</option>@endforeach
            </select>
            <select name="status" class="input w-32" onchange="this.form.submit()">
                <option value="">همه</option><option value="active" @selected(request('status') === 'active')>فعال</option><option value="suspended" @selected(request('status') === 'suspended')>تعلیق‌شده</option>
            </select>
            <button class="btn btn-primary">جستجو</button>
        </form>
    </x-ui.page-header>

    <div class="card overflow-x-auto">
        <table class="table-base">
            <thead><tr><th>کاربر</th><th>نقش‌ها</th><th>کیف پول</th><th>وضعیت</th><th>ثبت‌نام</th><th>اقدام</th></tr></thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3"><span class="avatar h-9 w-9 text-xs">{{ $user->initials() }}</span><div><p class="font-semibold">{{ $user->name }}</p><p class="text-xs text-ink-500" dir="ltr">{{ fa_digits($user->mobile) }}{{ $user->email ? ' · '.$user->email : '' }}</p></div></div>
                        </td>
                        <td><div class="flex flex-wrap gap-1">@foreach ($user->roles as $role)<span class="badge bg-sand-100 text-ink-700 ring-sand-200">{{ $role->name }}</span>@endforeach</div></td>
                        <td class="text-sm">{{ fa_price($user->wallet_balance) }}</td>
                        <td><x-ui.status :status="$user->status" :label="$user->status === 'active' ? 'فعال' : 'تعلیق‌شده'" /></td>
                        <td class="text-xs text-ink-500">{{ fa_date($user->created_at) }}</td>
                        <td>
                            <div class="flex flex-wrap gap-1">
                                <form method="post" action="{{ route('admin.users.wallet', $user) }}" class="contents" x-data>
                                    <button type="button" class="btn btn-ghost btn-sm" @click="$refs.w.open = true">تغییر موجودی</button>
                                    <dialog x-ref="w" class="m-auto w-[min(92vw,420px)] rounded-3xl p-0 backdrop:bg-ink-950/50">
                                        <form method="post" action="{{ route('admin.users.wallet', $user) }}" class="p-5 space-y-3">
                                            @csrf
                                            <div class="flex items-center justify-between"><p class="font-bold">تغییر کیف پول {{ $user->name }}</p><button type="button" class="icon-btn" @click="$refs.w.close()"><x-icon name="x-mark" /></button></div>
                                            <div class="grid grid-cols-2 gap-2">
                                                <label class="chip justify-center"><input type="radio" name="direction" value="credit" class="sr-only" checked /> افزایش</label>
                                                <label class="chip justify-center"><input type="radio" name="direction" value="debit" class="sr-only" /> کاهش</label>
                                            </div>
                                            <input type="number" name="amount" class="input" placeholder="مبلغ (تومان)" required min="1000" />
                                            <input type="text" name="reason" class="input" placeholder="دلیل (الزامی)" required />
                                            <button class="btn btn-primary btn-block">ثبت</button>
                                        </form>
                                    </dialog>
                                </form>
                                <form method="post" action="{{ route('admin.users.status', $user) }}">@csrf<input type="hidden" name="status" value="{{ $user->status === 'active' ? 'suspended' : 'active' }}" /><button class="btn btn-ghost btn-sm {{ $user->status === 'active' ? 'text-rose-600' : 'text-herb-600' }}">{{ $user->status === 'active' ? 'تعلیق' : 'رفع تعلیق' }}</button></form>
                                @if (! $user->isAdmin() && (int) $user->id !== (int) auth()->id())
                                    @if (! $user->hasRole('admin'))
                                        <form method="post" action="{{ route('admin.users.role', $user) }}">@csrf<input type="hidden" name="role" value="admin" /><input type="hidden" name="action" value="assign" /><button class="btn btn-ghost btn-sm">تبدیل به مدیر</button></form>
                                    @else
                                        <form method="post" action="{{ route('admin.users.role', $user) }}">@csrf<input type="hidden" name="role" value="admin" /><input type="hidden" name="action" value="remove" /><button class="btn btn-ghost btn-sm">حذف نقش مدیر</button></form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-5 py-3">{{ $users->links() }}</div>
    </div>
@endsection
