@props([
    'title' => null,
    'subtitle' => null,
    'actions' => null,
])

<div class="mb-8">
    @if($title || $actions)
    <div class="flex items-center justify-between mb-4">
        <div>
            @if($title)
            <h3 class="section-title mb-0">{{ $title }}</h3>
            @endif
            @if($subtitle)
            <p class="text-sm text-primary-500 dark:text-gray-400">{{ $subtitle }}</p>
            @endif
        </div>
        @if($actions)
        <div class="flex items-center gap-2">
            {{ $actions }}
        </div>
        @endif
    </div>
    @endif
    {{ $slot }}
</div>
