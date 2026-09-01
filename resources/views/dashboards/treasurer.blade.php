@extends('layouts.app')
@section('title', __('messages.treasurer_dashboard'))
@section('content')
<div x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 200)">
    <template x-if="!loaded">
        <div class="space-y-6">
            <x-skeleton-card lines="1" />
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @for($i=0;$i<4;$i++)
                <x-skeleton-card lines="2" />
                @endfor
            </div>
            <div class="grid grid-cols-2 gap-4 mb-6">
                <x-skeleton-card lines="4" />
                <x-skeleton-card lines="4" />
            </div>
            <div class="grid grid-cols-2 gap-4">
                <x-skeleton-table columns="4" rows="4" />
                <x-skeleton-card lines="3" />
            </div>
        </div>
    </template>
    <template x-if="loaded">
        <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <x-page-header
                :title="__('messages.treasurer_dashboard')"
                :subtitle="($group->name ?? __('messages.vicoba_group')) . ' &middot; ' . __('messages.manage_contributions_social_fund_loans')"
            />

            @php
            $lnNumber = \App\Models\Setting::get('lipa_namba', '123456');
            $lnProvider = \App\Models\Setting::get('lipa_namba_provider', 'Tigo Pesa');
            @endphp
            <div class="card mb-6 bg-accent-50 dark:bg-accent-900 border-accent-200 dark:border-accent-700">
                <div class="card-body flex items-center gap-4">
                    <div class="p-3 rounded-full bg-accent-100 dark:bg-accent-800">
                        <svg class="w-6 h-6 text-accent-600 dark:text-accent-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm text-primary-500 dark:text-primary-400">{{ __('messages.pay_via') }}</p>
                        <p class="text-xl font-bold text-primary-900 dark:text-white">{{ $lnProvider }}: <span class="text-accent-600 dark:text-accent-400">{{ $lnNumber }}</span></p>
                        <p class="text-xs text-primary-400 mt-1">{{ __('messages.lipa_namba_info') }}</p>
                    </div>
                </div>
            </div>

            <div class="stat-grid">
                <x-kpi-card :title="__('messages.group_contributions')" :value="format_currency($stats['totalContributions'] ?? 0)" accent="accent">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ __('messages.current_cycle_total') }}</x-slot:helper>
                </x-kpi-card>
                <x-kpi-card :title="__('messages.social_fund')" :value="format_currency($stats['socialFund'] ?? 0)" accent="success">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ __('messages.social_fund_pool') }}</x-slot:helper>
                </x-kpi-card>
                <x-kpi-card :title="__('messages.outstanding_loans')" :value="format_currency($stats['outstandingLoans'] ?? 0)" accent="warning">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ __('messages.across_n_loans', ['count' => $stats['activeLoanCount'] ?? 0]) }}</x-slot:helper>
                </x-kpi-card>
                <x-kpi-card :title="__('messages.weekly_collections')" :value="format_currency($stats['weeklyCollections'] ?? 0)" accent="info">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ __('messages.this_week') }}</x-slot:helper>
                </x-kpi-card>
                <x-kpi-card :title="__('messages.repayments_due')" :value="format_currency($stats['repaymentsDue'] ?? 0)" accent="danger">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ __('messages.overdue_repayments_due') }}</x-slot:helper>
                </x-kpi-card>
                @if(($stats['membersInArrears'] ?? 0) > 0)
                <x-kpi-card :title="__('messages.members_in_arrears')" :value="number_format($stats['membersInArrears'] ?? 0)" accent="danger">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ __('messages.overdue_obligations') }}</x-slot:helper>
                </x-kpi-card>
                @endif
            </div>

            {{-- Personal Member Stats --}}
            <div class="card mb-6">
                <div class="card-header">
                    <h3 class="card-title">{{ __('messages.my_financial_summary') }}</h3>
                    <p class="card-subtitle">{{ __('messages.your_personal_vicoba_records') }}</p>
                </div>
                <div class="card-body">
                    <div class="stat-grid">
                        <x-kpi-card :title="__('messages.my_contributions')" :value="format_currency($personalStats['myContributions'] ?? 0)" accent="success">
                            <x-slot:icon>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/></svg>
                            </x-slot:icon>
                            <x-slot:helper>{{ __('messages.your_total_savings') }}</x-slot:helper>
                        </x-kpi-card>
                        <x-kpi-card :title="__('messages.my_social_fund')" :value="format_currency($personalStats['mySocialFund'] ?? 0)" accent="accent">
                            <x-slot:icon>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </x-slot:icon>
                            <x-slot:helper>{{ __('messages.your_social_fund_total') }}</x-slot:helper>
                        </x-kpi-card>
                        <x-kpi-card :title="__('messages.group_total_contributions')" :value="format_currency($personalStats['groupTotalContributions'] ?? 0)" accent="info">
                            <x-slot:icon>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </x-slot:icon>
                            <x-slot:helper>{{ __('messages.group_savings_total') }}</x-slot:helper>
                        </x-kpi-card>
                        <x-kpi-card :title="__('messages.group_total_social_fund')" :value="format_currency($personalStats['groupTotalSocialFund'] ?? 0)" accent="warning">
                            <x-slot:icon>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </x-slot:icon>
                            <x-slot:helper>{{ __('messages.total_group_social_fund') }}</x-slot:helper>
                        </x-kpi-card>
                    </div>
                </div>
            </div>

            @if($todayTasks->isNotEmpty())
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('messages.todays_financial_tasks') }}</h3>
                    <p class="card-subtitle">{{ __('messages.pending_financial_actions') }}</p>
                </div>
                <div class="card-body">
                    <div class="space-y-3">
                        @foreach($todayTasks as $task)
                        <div class="flex items-center gap-3 p-3 rounded-lg bg-warning-50 dark:bg-warning-900/20">
                            <div class="w-2 h-2 rounded-full bg-warning-500 shrink-0"></div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-warning-800 dark:text-warning-200">{{ $task['task'] }}</p>
                            </div>
                            <span class="text-sm font-bold text-warning-700 dark:text-warning-300">{{ $task['count'] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            @if($outstandingObligations->isNotEmpty())
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('messages.outstanding_obligations') }}</h3>
                    <p class="card-subtitle">{{ __('messages.members_requiring_followup') }}</p>
                </div>
                <div class="card-body p-0">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>{{ __('messages.member_label') }}</th>
                                <th>{{ __('messages.type_label') }}</th>
                                <th>{{ __('messages.amount_label') }}</th>
                                <th>{{ __('messages.status_label') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($outstandingObligations as $obligation)
                            <tr>
                                <td class="font-medium">{{ $obligation['member'] }}</td>
                                <td><x-status-badge type="warning" :label="$obligation['type']" /></td>
                                <td><x-money-display :amount="$obligation['amount']" /></td>
                                <td><x-status-badge type="danger" :label="ucfirst($obligation['status'])" /></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <div class="section-grid mb-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('messages.balance_trend') }}</h3>
                        <p class="card-subtitle">{{ __('messages.balance_trend_desc') }}</p>
                    </div>
                    <div class="card-body">
                        <canvas id="balanceChart" height="200"></canvas>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('messages.income_vs_expenses') }}</h3>
                        <p class="card-subtitle">{{ __('messages.income_expenses_desc') }}</p>
                    </div>
                    <div class="card-body">
                        <canvas id="incomeExpenseChart" height="200"></canvas>
                    </div>
                </div>
            </div>

            <div class="section-grid">
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="card-title">{{ __('messages.recent_transactions') }}</h3>
                                <p class="card-subtitle">{{ __('messages.latest_financial_activity') }}</p>
                            </div>
                            <a href="{{ route('contributions.create') }}" class="btn-primary btn-sm">{{ __('messages.record_contribution_btn') }}</a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>{{ __('messages.date_label') }}</th>
                                    <th>{{ __('messages.type_label') }}</th>
                                    <th>{{ __('messages.amount_label') }}</th>
                                    <th>{{ __('messages.direction_label') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentTransactions->take(10) as $txn)
                                <tr>
                                    <td class="text-primary-500">{{ $txn->created_at->format('d M H:i') }}</td>
                                    <td><x-status-badge type="info" :label="str_replace('_', ' ', ucfirst($txn->type))" /></td>
                                    <td class="font-medium">{{ format_currency($txn->amount) }}</td>
                                    <td>
                                        @if($txn->direction === 'IN')
                                        <x-status-badge type="success" :label="__('messages.in_label')" />
                                        @else
                                        <x-status-badge type="danger" :label="__('messages.out_label')" />
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4"><x-empty-state :title="__('messages.no_transactions_yet')" /></td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('messages.quick_actions') }}</h3>
                        <p class="card-subtitle">{{ __('messages.common_treasury_tasks') }}</p>
                    </div>
                    <div class="card-body">
                        <div class="space-y-3">
                            <a href="{{ route('contributions.create') }}" class="flex items-center gap-3 p-4 rounded-xl bg-accent-50 dark:bg-accent-900/20 hover:bg-accent-100 dark:hover:bg-accent-900/40 transition-colors group">
                                <div class="kpi-icon bg-accent-100 text-accent-600 dark:bg-accent-900/30 dark:text-accent-400 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-accent-700 dark:text-accent-300">{{ __('messages.record_contribution_action') }}</p>
                                    <p class="text-xs text-accent-600 dark:text-accent-400">{{ __('messages.add_new_contribution') }}</p>
                                </div>
                            </a>
                            <a href="{{ route('social-fund.index') }}" class="flex items-center gap-3 p-4 rounded-xl bg-success-50 dark:bg-success-900/20 hover:bg-success-100 dark:hover:bg-success-900/40 transition-colors group">
                                <div class="kpi-icon bg-success-100 text-success-600 dark:bg-success-900/30 dark:text-success-400 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-success-700 dark:text-success-300">{{ __('messages.social_fund') }}</p>
                                    <p class="text-xs text-success-600 dark:text-success-400">{{ __('messages.manage_social_fund') }}</p>
                                </div>
                            </a>
                            <a href="{{ route('loans.index') }}" class="flex items-center gap-3 p-4 rounded-xl bg-warning-50 dark:bg-warning-900/20 hover:bg-warning-100 dark:hover:bg-warning-900/40 transition-colors group">
                                <div class="kpi-icon bg-warning-100 text-warning-600 dark:bg-warning-900/30 dark:text-warning-400 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-warning-700 dark:text-warning-300">{{ __('messages.view_loans') }}</p>
                                    <p class="text-xs text-warning-600 dark:text-warning-400">{{ __('messages.manage_loan_applications') }}</p>
                                </div>
                            </a>
                            <a href="{{ route('ledger.index') }}" class="flex items-center gap-3 p-4 rounded-xl bg-info-50 dark:bg-info-900/20 hover:bg-info-100 dark:hover:bg-info-900/40 transition-colors group">
                                <div class="kpi-icon bg-info-100 text-info-600 dark:bg-info-900/30 dark:text-info-400 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.293.707l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-info-700 dark:text-info-300">{{ __('messages.view_ledger') }}</p>
                                    <p class="text-xs text-info-600 dark:text-info-400">{{ __('messages.check_financial_history') }}</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Group Activity Feed --}}
            <div class="mt-6">
                <x-activity-feed
                    :activities="$groupActivity"
                    :title="__('messages.recent_group_activity')"
                    :subtitle="__('messages.group_activity_feed_desc')"
                />
            </div>
        </div>
    </template>
</div>
@endsection

@push('scripts')
<script>
new Chart(document.getElementById('balanceChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode($chartLabels ?? ['Week 1','Week 2','Week 3','Week 4','Week 5']) !!},
        datasets: [{
            label: '{{ __("messages.balance_chart") }}',
            data: {!! json_encode($chartData ?? [0, 25000, 45000, 68000, 72000]) !!},
            borderColor: '#0d9488',
            backgroundColor: 'rgba(13,148,136,0.1)',
            fill: true,
            tension: 0.3
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
});
new Chart(document.getElementById('incomeExpenseChart'), {
    type: 'doughnut',
    data: {
        labels: ['{{ __("messages.contributions_in") }}', '{{ __("messages.loans_out") }}', '{{ __("messages.repayments_in") }}', '{{ __("messages.fines_in") }}'],
        datasets: [{
            data: [{{ $stats['totalContributions'] ?? 0 }}, {{ $recentTransactions->where('direction','OUT')->sum('amount') ?? 0 }}, {{ $recentTransactions->where('direction','IN')->sum('amount') ?? 0 }}, 0],
            backgroundColor: ['#16a34a', '#dc2626', '#0d9488', '#f59e0b']
        }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});
</script>
@endpush
