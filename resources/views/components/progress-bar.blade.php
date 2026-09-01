@props(['percent' => 0, 'color' => 'primary', 'label' => '', 'showLabel' => true])

@php
$colors = [
    'primary' => 'bg-primary-500',
    'success' => 'bg-success-500',
    'danger' => 'bg-danger-500',
    'warning' => 'bg-warning-500',
    'info' => 'bg-blue-500',
];
$barColor = $colors[$color] ?? $colors['primary'];
$p = min(100, max(0, (int) $percent));
@endphp

<div class="w-full">
    @if($showLabel && $label)
    <div class="flex justify-between items-center mb-1">
        <span class="text-xs font-medium text-gray-600 dark:text-gray-400">{{ $label }}</span>
        <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">{{ $p }}%</span>
    </div>
    @endif
    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5 overflow-hidden">
        <div class="{{ $barColor }} h-2.5 rounded-full transition-all duration-500 ease-out" style="width: {{ $p }}%"></div>
    </div>
</div>
