@props([
    'name' => '',
    'icon' => null,
    'show' => true,
])

@if($show)

<div x-data="{ open: localStorage.getItem('sidebar_{{ $name }}') !== '0' }" class="space-y-0.5">
    <button @click="open = !open; localStorage.setItem('sidebar_{{ $name }}', open ? '1' : '0')"
            class="sidebar-section-trigger group w-full flex items-center justify-between px-3 py-2 mt-3 text-xs font-semibold text-primary-400 uppercase tracking-wider hover:text-accent-400 transition-colors rounded-lg cursor-pointer select-none">
        <span class="flex items-center gap-2">
            @if($icon)
                <span class="w-4 h-4 shrink-0 opacity-60 group-hover:opacity-100 transition-opacity">{!! $icon !!}</span>
            @endif
            <span>{{ $slot }}</span>
        </span>
        <svg class="w-3 h-3 transition-transform duration-200 text-primary-500 group-hover:text-accent-400" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>
    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-1"
         class="space-y-0.5 pl-2">
        {{ $links ?? '' }}
    </div>
</div>
@endif
