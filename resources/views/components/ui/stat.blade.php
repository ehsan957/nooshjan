@props(['label', 'value', 'icon' => 'chart-bar', 'hint' => null, 'color' => 'brand'])
<div class="stat-card">
    <div class="flex items-start justify-between gap-3">
        <div>
            <p class="text-xs font-medium text-ink-500">{{ $label }}</p>
            <p class="mt-1.5 text-2xl font-extrabold tracking-tight">{{ $value }}</p>
            @if ($hint)
                <p class="mt-1 text-xs text-ink-500">{{ $hint }}</p>
            @endif
        </div>
        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-{{ $color }}-50 text-{{ $color }}-700">
            <x-icon name="{{ $icon }}" class="h-6 w-6" />
        </span>
    </div>
</div>
