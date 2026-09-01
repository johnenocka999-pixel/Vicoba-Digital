@props([
    'type' => 'neutral',
    'label' => '',
])

@php
    $class = match($type) {
        'success' => 'badge-success',
        'warning' => 'badge-warning',
        'danger' => 'badge-danger',
        'info' => 'badge-info',
        default => 'badge-neutral',
    };
@endphp

<span class="{{ $class }}">{{ $label }}</span>
