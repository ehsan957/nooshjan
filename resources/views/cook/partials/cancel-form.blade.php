<details class="card p-4">
    <summary class="cursor-pointer text-sm font-semibold text-rose-700">لغو سفارش (در صورت کمبود مواد یا مشکل)</summary>
    <form method="post" action="{{ route('cook.orders.transition', $order) }}" class="mt-3 space-y-2">
        @csrf
        <input type="hidden" name="to" value="cancelled" />
        <input type="text" name="note" class="input" placeholder="دلیل لغو (الزامی)" required />
        <button class="btn btn-danger btn-block btn-sm">ثبت لغو و بازگشت وجه</button>
    </form>
</details>
