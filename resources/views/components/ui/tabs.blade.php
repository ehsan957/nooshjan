{{-- $tabs = [['label', 'url', 'active', 'count']] --}}
@props(['tabs' => []])
<div class="hide-scrollbar flex gap-1 overflow-x-auto border-b border-sand-200">
    @foreach ($tabs as $tab)
        <a href="{{ $tab['url'] }}" class="tab {{ ($tab['active'] ?? false) ? 'tab-active' : '' }}">
            {{ $tab['label'] }}
            @if (isset($tab['count']))
                <span class="ms-1 rounded-full bg-sand-100 px-1.5 text-[11px] text-ink-600">{{ fa_num($tab['count']) }}</span>
            @endif
        </a>
    @endforeach
</div>
