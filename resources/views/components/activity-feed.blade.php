@props([
    'activities' => [],
    'title' => '',
    'subtitle' => '',
])

<div class="card">
    @if($title || $subtitle)
    <div class="card-header">
        @if($title)
            <h3 class="card-title">{{ $title }}</h3>
        @endif
        @if($subtitle)
            <p class="card-subtitle text-sm text-primary-500 mt-1">{{ $subtitle }}</p>
        @endif
    </div>
    @endif
    <div class="card-body p-0">
        <div class="divide-y divide-primary-100 dark:divide-primary-700">
            @forelse($activities as $activity)
            <div class="flex items-start gap-3 px-5 py-3.5 hover:bg-primary-50/50 dark:hover:bg-primary-800/30 transition-colors">
                <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 mt-0.5
                    @if($activity['type'] === 'contribution') bg-success-100 dark:bg-success-900/30 text-success-600 dark:text-success-400
                    @elseif($activity['type'] === 'loan') bg-accent-100 dark:bg-accent-900/30 text-accent-600 dark:text-accent-400
                    @elseif($activity['type'] === 'repayment') bg-info-100 dark:bg-info-900/30 text-info-600 dark:text-info-400
                    @elseif($activity['type'] === 'fine') bg-danger-100 dark:bg-danger-900/30 text-danger-600 dark:text-danger-400
                    @elseif($activity['type'] === 'meeting') bg-warning-100 dark:bg-warning-900/30 text-warning-600 dark:text-warning-400
                    @else bg-primary-100 dark:bg-primary-700 text-primary-600 dark:text-primary-300
                    @endif">
                    @if($activity['type'] === 'contribution')
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    @elseif($activity['type'] === 'loan')
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @elseif($activity['type'] === 'repayment')
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    @elseif($activity['type'] === 'fine')
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                    @elseif($activity['type'] === 'meeting')
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    @else
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-primary-900 dark:text-white">{{ $activity['description'] }}</p>
                    @if(isset($activity['amount']))
                        <p class="text-sm font-semibold text-accent-600 dark:text-accent-400">{{ format_currency($activity['amount']) }}</p>
                    @endif
                    <p class="text-xs text-primary-400 dark:text-gray-500 mt-0.5">{{ $activity['time'] }}</p>
                </div>
            </div>
            @empty
            <div class="px-5 py-8 text-center">
                <div class="w-12 h-12 rounded-full bg-primary-50 dark:bg-primary-800 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <p class="text-sm text-primary-400 dark:text-gray-500">{{ __('messages.no_recent_activity') }}</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
