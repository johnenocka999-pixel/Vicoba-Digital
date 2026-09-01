@props([
    'type' => 'info',
    'dismissible' => false,
    'title' => null,
    'messages' => [],
])

@php
    $class = match($type) {
        'success' => 'alert-success',
        'warning' => 'alert-warning',
        'danger' => 'alert-danger',
        default => 'alert-info',
    };
@endphp

<div class="{{ $class }}" role="alert" x-data="{ show: true }" x-show="show">
    @if($title)
    <div class="flex items-start gap-3">
        <div class="shrink-0 mt-0.5">
            @if($type === 'danger')
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            @elseif($type === 'success')
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            @else
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            @endif
        </div>
        <div class="flex-1">
            <p class="text-sm font-medium">{{ $title }}</p>
            @if(count($messages) > 0)
            <ul class="mt-2 text-sm list-disc list-inside space-y-1">
                @foreach($messages as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
    </div>
    @else
    {{ $slot }}
    @endif
    @if($dismissible)
        <button @click="show = false" class="ml-auto shrink-0 text-current opacity-50 hover:opacity-100">&times;</button>
    @endif
</div>
