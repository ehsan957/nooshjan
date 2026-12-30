@if (session('success'))
    <div class="flex items-start gap-3 rounded-2xl bg-herb-50 px-4 py-3 text-sm text-herb-800 ring-1 ring-herb-200">
        <x-icon name="check-circle" class="mt-0.5 h-5 w-5" />
        <div>{{ session('success') }}</div>
    </div>
@endif
@if (session('error'))
    <div class="flex items-start gap-3 rounded-2xl bg-rose-50 px-4 py-3 text-sm text-rose-800 ring-1 ring-rose-200">
        <x-icon name="exclamation-triangle" class="mt-0.5 h-5 w-5" />
        <div>{{ session('error') }}</div>
    </div>
@endif
@if (session('info'))
    <div class="flex items-start gap-3 rounded-2xl bg-sky-50 px-4 py-3 text-sm text-sky-800 ring-1 ring-sky-200">
        <x-icon name="information-circle" class="mt-0.5 h-5 w-5" />
        <div>{{ session('info') }}</div>
    </div>
@endif
@if ($errors->any())
    <div class="rounded-2xl bg-rose-50 px-4 py-3 text-sm text-rose-800 ring-1 ring-rose-200">
        <ul class="list-disc space-y-1 ps-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
@if (session('dev_code'))
    <div class="rounded-2xl border-2 border-dashed border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
        <span class="font-bold">حالت آزمایشی:</span> کد یکبارمصرف پیامک نشد؛ این کد را وارد کنید:
        <span dir="ltr" class="rounded-lg bg-white px-2 py-0.5 font-mono text-base font-bold tracking-[0.3em]">{{ fa_digits(session('dev_code')) }}</span>
    </div>
@endif
