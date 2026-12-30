@props(['value' => 0, 'count' => null, 'size' => 'h-4 w-4'])
<div class="inline-flex items-center gap-1">
    <span class="inline-flex items-center gap-0.5 text-gold-500">
        <x-icon name="star-solid" class="{{ $size }}" />
        <span class="text-sm font-bold text-ink-800">{{ $value > 0 ? fa_digits(number_format($value, 1)) : 'جدید' }}</span>
    </span>
    @if ($count !== null && $count > 0)
        <span class="text-xs text-ink-500">({{ fa_num($count) }})</span>
    @endif
</div>
