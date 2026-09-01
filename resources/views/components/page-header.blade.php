@props([
    'title' => '',
    'subtitle' => '',
    'actions' => null,
])

<div class="page-header sm:flex sm:items-center sm:justify-between">
    <div class="min-w-0 flex-1">
        <h1 class="page-title">{{ $title }}</h1>
        @if($subtitle)
            <p class="page-subtitle">{{ $subtitle }}</p>
        @endif
    </div>
    @if($actions)
        <div class="mt-4 sm:mt-0 sm:ml-4 flex items-center space-x-3">
            {{ $actions }}
        </div>
    @endif
</div>
