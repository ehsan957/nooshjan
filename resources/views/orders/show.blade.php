@extends('layouts.app')
@section('title', 'پیگیری سفارش '.$order->number)
@section('content')
    @include('partials.flash')
    @php
        $status = $order->statusEnum();
        $steps = $order->isPickup()
            ? ['pending' => 'ثبت سفارش', 'accepted' => 'تأیید آشپز', 'preparing' => 'در حال آماده‌سازی', 'ready' => 'آمادهٔ تحویل', 'completed' => 'تحویل گرفته شد']
            : ['pending' => 'ثبت سفارش', 'accepted' => 'تأیید آشپز', 'preparing' => 'در حال آماده‌سازی', 'ready' => 'آمادهٔ ارسال', 'on_the_way' => 'در مسیر پیک', 'delivered' => 'تحویل شد'];
        $stepIndex = $status->step();
        $timeline = collect(['pending', 'accepted', 'preparing', 'ready', 'on_the_way', 'delivered', 'completed', 'cancelled', 'rejected'])->mapWithKeys(fn ($s) => [$s => collect($order->history ?? [])->firstWhere('status', $s)])->filter();
    @endphp
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6" x-data>
    <div x-data="poll('{{ route('orders.status', $order) }}', 20)" class="contents">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <a href="{{ route('orders.index') }}" class="text-xs text-ink-500 hover:text-brand-700">→ همهٔ سفارش‌ها</a>
                <h1 class="mt-1 text-2xl font-extrabold">پیگیری سفارش <span dir="ltr">{{ fa_digits($order->number) }}</span></h1>
                <p class="mt-1 text-sm text-ink-500">{{ fa_datetime($order->created_at) }} · {{ delivery_mode_label($order->delivery_mode) }} · {{ payment_method_label($order->payment_method) }}</p>
            </div>
            <div class="flex items-center gap-2">
                <x-ui.status :status="$order->status" :label="$order->statusLabel()" />
                <span class="badge {{ $order->payment_status === 'paid' ? 'bg-herb-50 text-herb-700 ring-herb-200' : ($order->payment_status === 'refunded' ? 'bg-sky-50 text-sky-700 ring-sky-200' : 'bg-amber-50 text-amber-700 ring-amber-200') }}">
                    {{ ['paid' => 'پرداخت‌شده', 'unpaid' => $order->payment_method === 'cash' ? 'پرداخت نقدی هنگام تحویل' : 'در انتظار پرداخت', 'refunded' => 'بازگشت وجه'][ $order->payment_status ] ?? $order->payment_status }}
                </span>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
            <div class="space-y-6">
                @if (! $order->isCancelled())
                    {{-- Progress --}}
                    <div class="card p-5">
                        @php($labels = array_values($steps))
                        <div class="flex items-start">
                            @foreach ($labels as $i => $label)
                                <div class="flex-1 text-center {{ $loop->last ? 'flex-none w-20' : '' }}">
                                    <div class="relative">
                                        <div class="absolute inset-x-0 top-4 mx-auto h-0.5 {{ $i < count($labels) - 1 ? 'bg-sand-200' : '' }}"></div>
                                        <div class="absolute inset-x-0 top-4 mx-auto h-0.5 bg-herb-500 transition-all" style="clip-path: inset(0 0 0 {{ $i < $stepIndex || ($i === $stepIndex) ? '0' : '100%' }} 0);"></div>
                                        <span class="relative mx-auto flex h-8 w-8 items-center justify-center rounded-full text-xs font-bold {{ $i <= $stepIndex ? 'bg-herb-600 text-white' : 'bg-sand-100 text-ink-400' }}">
                                            @if ($i < $stepIndex)<x-icon name="check" class="h-4 w-4" />@else{{ fa_num($i + 1) }}@endif
                                        </span>
                                    </div>
                                    <p class="mt-2 text-[11px] leading-4 {{ $i <= $stepIndex ? 'font-bold text-ink-800' : 'text-ink-400' }}">{{ $label }}</p>
                                </div>
                            @endforeach
                        </div>
                        @if ($order->ready_at && in_array($order->status, ['pending', 'accepted', 'preparing']))
                            <p class="mt-4 rounded-xl bg-sand-50 px-3 py-2 text-sm text-ink-700"><x-icon name="clock" class="inline h-4 w-4 text-brand-600" /> زمان تخمینی آماده‌شدن: <strong>{{ fa_time($order->ready_at) }}</strong> ({{ jalali_day_label($order->serve_date) }})</p>
                        @endif
                        @if ($order->status === 'pending' && $order->payment_method === 'online' && $order->payment_status === 'unpaid' && ($payment = $order->payments->firstWhere('status', 'pending')))
                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3">
                                <span class="text-sm text-amber-900">پرداخت این سفارش هنوز کامل نشده است.</span>
                                <a href="{{ route('payments.show', $payment) }}" class="btn btn-primary btn-sm">پرداخت آنلاین</a>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="card border-s-4 border-s-rose-500 p-5">
                        <p class="font-bold text-rose-700">{{ $order->statusLabel() }}</p>
                        <p class="mt-1 text-sm text-ink-600">دلیل: {{ $order->cancel_reason }}</p>
                        @if ($order->payment_status === 'refunded')<p class="mt-1 text-sm text-ink-600">مبلغ پرداخت‌شده به کیف پول شما بازگردانده شد.</p>@endif
                    </div>
                @endif

                {{-- Items --}}
                <div class="card overflow-hidden">
                    <div class="flex items-center justify-between border-b border-sand-100 px-5 py-3">
                        <a href="{{ route('cooks.show', $order->cook) }}" class="flex items-center gap-2 font-bold hover:text-brand-700"><img src="{{ $order->cook->logoUrl() }}" alt="" class="h-8 w-8 rounded-full object-cover" /> {{ $order->cook->kitchen_name }}</a>
                        <span class="text-xs text-ink-500">{{ fa_num($order->quantity()) }} پرس</span>
                    </div>
                    @foreach ($order->items as $item)
                        <div class="flex items-center gap-4 px-5 py-3.5">
                            <img src="{{ $item->imageUrl() }}" alt="" class="h-14 w-14 rounded-xl object-cover" />
                            <div class="flex-1">
                                <p class="font-semibold"><a href="{{ route('dishes.show', $item->dish) }}" class="hover:text-brand-700">{{ $item->name }}</a></p>
                                <p class="text-xs text-ink-500">{{ fa_num($item->qty) }} پرس × {{ fa_price($item->price) }}@if ($item->note) · {{ $item->note }}@endif</p>
                            </div>
                            <span class="font-bold">{{ fa_price($item->total) }}</span>
                        </div>
                    @endforeach
                    <dl class="grid gap-1 border-t border-sand-100 bg-sand-50/50 px-5 py-3 text-sm">
                        <div class="flex justify-between"><dt class="text-ink-600">جمع اقلام</dt><dd>{{ fa_price($order->subtotal) }}</dd></div>
                        @if ($order->discount)<div class="flex justify-between text-herb-700"><dt>تخفیف ({{ $order->coupon_code }})</dt><dd>−{{ fa_price($order->discount) }}</dd></div>@endif
                        @if ($order->delivery_fee)<div class="flex justify-between"><dt class="text-ink-600">هزینهٔ ارسال</dt><dd>{{ fa_price($order->delivery_fee) }}</dd></div>@endif
                        <div class="flex justify-between border-t border-sand-200 pt-2 font-extrabold"><dt>مجموع</dt><dd>{{ fa_price($order->total) }}</dd></div>
                    </dl>
                </div>

                {{-- Timeline --}}
                <div class="card p-5">
                    <h3 class="font-bold">تاریخچهٔ سفارش</h3>
                    <ol class="mt-4 space-y-4">
                        @foreach (array_reverse($order->history ?? []) as $event)
                            <li class="flex gap-3">
                                <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full {{ in_array($event['status'], ['cancelled', 'rejected']) ? 'bg-rose-500' : (in_array($event['status'], ['completed', 'delivered', 'paid', 'refunded']) ? 'bg-herb-500' : 'bg-brand-500') }}"></span>
                                <div class="text-sm">
                                    <p class="font-semibold">{{ \App\Enums\OrderStatus::tryFrom($event['status'])?->label() ?? ['paid' => 'پرداخت شد', 'refunded' => 'بازگشت وجه', 'courier_assigned' => 'پیک تعیین شد', 'cash_collected' => 'وجه نقدی تسویه شد'][$event['status']] ?? $event['status'] }}</p>
                                    <p class="text-xs text-ink-500">{{ fa_datetime($event['at']) }}@if (! empty($event['note'])) · {{ $event['note'] }}@endif</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>

            <aside class="space-y-5">
                <div class="card p-5">
                    <h3 class="font-bold">{{ $order->isPickup() ? 'تحویل حضوری' : 'آدرس تحویل' }}</h3>
                    <p class="mt-2 text-sm leading-6 text-ink-700">{{ $order->address['address'] ?? '—' }}</p>
                    <p class="text-xs text-ink-500">{{ ($order->address['city'] ?? '') }}@if (! empty($order->address['postal_code'])) · کد پستی {{ fa_digits($order->address['postal_code']) }}@endif</p>
                    <p class="mt-2 text-sm text-ink-700"><x-icon name="user" class="inline h-4 w-4 text-ink-400" /> {{ $order->recipient_name }} · <span dir="ltr">{{ fa_digits($order->recipient_mobile) }}</span></p>
                    @if ($order->note)<p class="mt-2 rounded-xl bg-sand-50 p-3 text-xs text-ink-600">یادداشت: {{ $order->note }}</p>@endif
                    @if ($order->courier)
                        <div class="mt-3 flex items-center gap-2 rounded-xl bg-sky-50 p-3 text-sm text-sky-900"><x-icon name="truck" class="h-5 w-5" /> پیک: {{ $order->courier->name }}</div>
                    @endif
                </div>

                <div class="card space-y-2 p-4">
                    @if (in_array($order->status, ['pending', 'accepted']))
                        <form method="post" action="{{ route('orders.cancel', $order) }}" data-confirm="سفارش لغو شود؟">
                            @csrf
                            <input type="text" name="reason" class="input mb-2" placeholder="دلیل لغو (اختیاری)" />
                            <button type="submit" class="btn btn-danger btn-block"><x-icon name="x-mark" class="h-5 w-5" /> لغو سفارش</button>
                        </form>
                    @endif
                    @if ($order->status === 'delivered')
                        <form method="post" action="{{ route('orders.confirm', $order) }}">
                            @csrf
                            <button type="submit" class="btn btn-success btn-block"><x-icon name="check-circle" class="h-5 w-5" /> تأیید دریافت سفارش</button>
                        </form>
                    @endif
                    @if ($order->canBeReviewed())
                        <button type="button" class="btn btn-primary btn-block" x-data @click="$refs.review.showModal()"><x-icon name="star" class="h-5 w-5" /> ثبت نظر</button>
                    @endif
                    <form method="post" action="{{ route('orders.reorder', $order) }}">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-block"><x-icon name="arrow-path" class="h-5 w-5" /> سفارش دوبارهٔ همین غذاها</button>
                    </form>
                    <a href="{{ route('tickets.create', ['order_id' => $order->id]) }}" class="btn btn-ghost btn-block"><x-icon name="lifebuoy" class="h-5 w-5" /> گزارش مشکل</a>
                </div>

                @if ($similar->isNotEmpty())
                    <div class="card p-4">
                        <h3 class="mb-3 text-sm font-bold">همین غذاها را دوباره سفارش دهید</h3>
                        <div class="space-y-3">
                            @foreach ($similar as $item)
                                <form method="post" action="{{ route('cart.add') }}" class="flex items-center gap-3">
                                    @csrf
                                    <input type="hidden" name="menu_item_id" value="{{ $item->id }}" />
                                    <img src="{{ $item->imageUrl() }}" alt="" class="h-12 w-12 rounded-lg object-cover" />
                                    <div class="flex-1 text-xs"><p class="font-bold">{{ $item->dish?->name }}</p><p class="text-ink-500">{{ fa_price($item->effectivePrice()) }} · {{ $item->remaining() ? fa_num($item->remaining()).' پرس' : 'تمام' }}</p></div>
                                    <button type="submit" class="btn btn-primary btn-sm" @disabled($item->isSoldOut())><x-icon name="plus" class="h-4 w-4" /></button>
                                </form>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </div>

        {{-- Review dialog --}}
        <dialog class="modal m-auto w-[min(92vw,480px)] rounded-3xl p-0 backdrop:bg-ink-950/50" x-ref="review">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold">نظر شما دربارهٔ این سفارش</h3>
                    <button type="button" class="icon-btn" @click="$refs.review.close()"><x-icon name="x-mark" /></button>
                </div>
                <form method="post" action="{{ route('reviews.store', $order) }}" class="mt-4 space-y-4">
                    @csrf
                    <div><span class="label">امتیاز کلی</span><x-ui.stars name="rating" :value="5" /></div>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div><span class="label">غذا</span><x-ui.stars name="food_rating" :value="5" /></div>
                        <div><span class="label">بسته‌بندی</span><x-ui.stars name="packaging_rating" :value="5" /></div>
                        @unless ($order->isPickup())<div><span class="label">ارسال</span><x-ui.stars name="delivery_rating" :value="5" /></div>@endunless
                    </div>
                    <div>
                        <label class="label" for="comment">تجربهٔ خود را بنویسید</label>
                        <textarea id="comment" name="comment" rows="3" class="input" placeholder="طعم، گرمی، بسته‌بندی…"></textarea>
                    </div>
                    <label class="flex items-center gap-2 text-sm text-ink-600"><input type="checkbox" name="is_anonymous" value="1" class="rounded border-sand-300 text-brand-600" /> با نام «کاربر نوش‌جان» منتشر شود</label>
                    <x-ui.error for="rating" />
                    <button type="submit" class="btn btn-primary btn-block">ثبت نظر</button>
                </form>
            </div>
        </dialog>
    </div>
@endsection
