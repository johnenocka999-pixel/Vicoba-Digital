@props([
    'title' => null,
    'description' => null,
])

<div class="card">
    @if($title || $description)
        <div class="card-header">
            @if($title)
                <h3 class="card-title">{{ $title }}</h3>
            @endif
            @if($description)
                <p class="card-subtitle mt-1">{{ $description }}</p>
            @endif
        </div>
    @endif
    <div class="card-body">
        {{ $body ?? $slot }}
    </div>
</div>
