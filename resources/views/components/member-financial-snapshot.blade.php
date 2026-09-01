@props([
    'totalSavings' => 0,
    'socialFund' => 0,
    'activeLoanBalance' => 0,
    'unpaidFines' => 0,
    'lastContributionDate' => null,
    'user' => null,
    'group' => null,
])

<div class="card">
    <div class="card-body">
        @if($user)
        <div class="flex items-center gap-3 mb-4 pb-3 border-b border-primary-100 dark:border-primary-600">
            <div class="w-10 h-10 rounded-full bg-accent-100 dark:bg-accent-900/30 flex items-center justify-center text-sm font-bold text-accent-600 dark:text-accent-400 shrink-0">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-primary-900 dark:text-white truncate">{{ $user->name }}</p>
                @if($group)
                <p class="text-xs text-primary-500 truncate">{{ $group->name }}</p>
                @endif
            </div>
        </div>
        @endif
        <dl class="space-y-3">
            <div class="flex items-center justify-between">
                <dt class="text-sm text-primary-500">{{ __('messages.total_savings') }}</dt>
                <dd class="text-sm font-semibold text-success-600 dark:text-success-400">{{ format_currency($totalSavings) }}</dd>
            </div>
            <div class="flex items-center justify-between">
                <dt class="text-sm text-primary-500">{{ __('messages.social_fund') }}</dt>
                <dd class="text-sm font-semibold text-accent-600 dark:text-accent-400">{{ format_currency($socialFund) }}</dd>
            </div>
            <div class="flex items-center justify-between">
                <dt class="text-sm text-primary-500">{{ __('messages.active_loan') }}</dt>
                <dd class="text-sm font-semibold {{ $activeLoanBalance > 0 ? 'text-warning-600 dark:text-warning-400' : 'text-primary-500' }}">{{ format_currency($activeLoanBalance) }}</dd>
            </div>
            <div class="flex items-center justify-between">
                <dt class="text-sm text-primary-500">{{ __('messages.unpaid_fines') }}</dt>
                <dd class="text-sm font-semibold {{ $unpaidFines > 0 ? 'text-danger-600 dark:text-danger-400' : 'text-primary-500' }}">{{ format_currency($unpaidFines) }}</dd>
            </div>
            @if($lastContributionDate)
            <div class="flex items-center justify-between pt-2 border-t border-primary-100 dark:border-primary-600">
                <dt class="text-sm text-primary-500">{{ __('messages.last_contribution') }}</dt>
                <dd class="text-sm font-medium text-primary-700 dark:text-primary-300">{{ $lastContributionDate instanceof \Carbon\Carbon ? $lastContributionDate->format('d M Y') : $lastContributionDate }}</dd>
            </div>
            @endif
        </dl>
    </div>
</div>
