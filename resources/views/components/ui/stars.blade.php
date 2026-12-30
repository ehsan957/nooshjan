{{-- Interactive star input: name="rating" --}}
@props(['name' => 'rating', 'value' => 0, 'count' => 5])
@php($star = file_get_contents(resource_path('svg/star-solid.svg')))
<div class="inline-flex items-center gap-0.5 text-gold-500" x-data="{ value: {{ (int) $value }} }">
    <input type="hidden" name="{{ $name }}" x-bind:value="value" value="{{ $value }}" />
    @for ($i = 1; $i <= $count; $i++)
        <button type="button" class="cursor-pointer p-0.5 transition hover:scale-110" @click="value = {{ $i }}" aria-label="{{ $i }} ستاره">
            <span class="block h-7 w-7 {{ $i <= $value ? 'text-gold-500' : 'text-sand-300' }}" :class="value >= {{ $i }} ? 'text-gold-500' : 'text-sand-300'">{!! $star !!}</span>
        </button>
    @endfor
</div>
