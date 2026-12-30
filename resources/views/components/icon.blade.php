@php
    /** @var Illuminate\View\ComponentAttributeBag $attributes */
    $name = $attributes->get('name', 'check');
    $path = resource_path("svg/$name.svg");
    if (! is_file($path)) {
        $name = 'check';
        $path = resource_path("svg/$name.svg");
    }
    $raw = file_get_contents($path);
    $head = substr($raw, 0, strpos($raw, '>') + 1);
    $inner = substr($raw, strpos($raw, '>') + 1);
    $inner = preg_replace('/<\/?svg[^>]*>/', '', $inner);
    $isSolid = str_contains($head, 'fill="currentColor"');
@endphp
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
     @if ($isSolid) fill="currentColor" @else fill="none" stroke-width="1.5" stroke="currentColor" @endif
     aria-hidden="true" {!! $attributes->except('name')->merge(['class' => 'h-5 w-5 shrink-0']) !!}>{!! $inner !!}</svg>
