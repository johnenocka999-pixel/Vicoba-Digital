@props([
    'lines' => 2,
    'width' => 'full',
])

<div class="card animate-pulse">
    <div class="card-body space-y-4">
        <div class="flex items-start justify-between">
            <div class="flex-1 space-y-3">
                <div class="h-3 skeleton w-1/3"></div>
                <div class="h-6 skeleton w-1/2"></div>
                @for($i = 0; $i < $lines - 1; $i++)
                <div class="h-3 skeleton {{ $i === 0 ? 'w-2/3' : 'w-1/4' }}"></div>
                @endfor
            </div>
            <div class="w-10 h-10 skeleton rounded-lg ml-3"></div>
        </div>
    </div>
</div>
