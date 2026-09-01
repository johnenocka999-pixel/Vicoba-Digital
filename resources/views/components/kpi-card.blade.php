@props([
    'title' => '',
    'value' => '',
    'icon' => null,
    'accent' => 'accent',
    'trend' => null,
    'subtext' => null,
])

<div class="kpi-card kpi-card-{{ $accent }}">
    <div class="kpi-body">
        <div class="flex items-start justify-between">
            <div class="flex-1 min-w-0">
                <p class="kpi-label">{{ $title }}</p>
                <p class="kpi-value truncate">{{ $value }}</p>
                @if($trend)
                    <p class="mt-1 text-xs {{ $trend['positive'] ?? true ? 'text-success-600' : 'text-danger-600' }}">
                        {{ $trend['label'] ?? '' }}
                    </p>
                @endif
                @if($subtext)
                    <p class="mt-1 text-xs text-primary-500">{{ $subtext }}</p>
                @endif
            </div>
            @if($icon)
                <div class="kpi-icon ml-3 @php
                    $iconClasses = match($accent) {
                        'success' => 'bg-success-100 text-success-600 dark:bg-success-900/30 dark:text-success-400',
                        'warning' => 'bg-warning-100 text-warning-600 dark:bg-warning-900/30 dark:text-warning-400',
                        'danger' => 'bg-danger-100 text-danger-600 dark:bg-danger-900/30 dark:text-danger-400',
                        'info' => 'bg-accent-100 text-accent-600 dark:bg-accent-900/30 dark:text-accent-400',
                        default => 'bg-accent-100 text-accent-600 dark:bg-accent-900/30 dark:text-accent-400',
                    };
                @endphp {{ $iconClasses }}">
                    {!! $icon !!}
                </div>
            @endif
        </div>
    </div>
</div>
