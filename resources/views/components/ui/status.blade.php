@props(['status', 'label' => null])
@php($label ??= (method_exists($status, 'label') ? $status->label() : $status))
<span {{ $attributes->merge(['class' => 'badge '.status_color(is_object($status) ? $status->value : $status)]) }}>{{ $label }}</span>
