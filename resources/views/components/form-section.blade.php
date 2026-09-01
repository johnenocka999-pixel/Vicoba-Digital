@props([
    'title' => null,
    'description' => null,
])

<div class="mb-6 last:mb-0">
    @if($title)
        <h4 class="text-sm font-semibold text-primary-900 dark:text-gray-100 mb-1">{{ $title }}</h4>
    @endif
    @if($description)
        <p class="text-xs text-primary-500 dark:text-gray-500 mb-3">{{ $description }}</p>
    @endif
    <div class="space-y-4">
        {{ $slot }}
    </div>
</div>
