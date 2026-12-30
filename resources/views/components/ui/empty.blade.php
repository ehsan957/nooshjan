@props(['icon' => 'information-circle', 'title', 'text' => null])
<div class="card flex flex-col items-center px-6 py-14 text-center">
    <span class="flex h-16 w-16 items-center justify-center rounded-3xl bg-sand-100 text-ink-400"><x-icon name="{{ $icon }}" class="h-8 w-8" /></span>
    <h3 class="mt-4 text-lg font-bold">{{ $title }}</h3>
    @if ($text)
        <p class="mt-1.5 max-w-sm text-sm leading-6 text-ink-500">{{ $text }}</p>
    @endif
    @if (trim($slot))
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
