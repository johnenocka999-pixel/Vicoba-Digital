@extends('layouts.app')
@section('title', __('messages.chairperson_dashboard'))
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
            <div class="grid grid-cols-2 gap-4">
                <x-skeleton-table columns="4" rows="3" />
                <x-skeleton-card lines="4" />
            </div>
        </div>
    </template>
    <template x-if="loaded">
        <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <x-page-header
                :title="__('messages.chairperson_dashboard')"
                :subtitle="($group->name ?? __('messages.vicoba_group')) . ' &middot; ' . ($stats['activeMembers'] ?? 0) . ' ' . __('messages.active_members_lower') . ' &middot; ' . ($nextMeeting ? __('messages.next_meeting_in') . ' ' . $nextMeeting->meeting_date->diffForHumans() : __('messages.no_upcoming'))"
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
                <x-kpi-card :title="__('messages.group_savings')" :value="format_currency($stats['groupSavings'] ?? 0)" accent="accent">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ __('messages.this_month') }}: {{ format_currency($thisMonthContributions ?? 0) }}</x-slot:helper>
                </x-kpi-card>
                <x-kpi-card :title="__('messages.social_fund')" :value="format_currency($stats['socialFund'] ?? 0)" accent="success">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ __('messages.social_fund_pool') }}</x-slot:helper>
                </x-kpi-card>
                <x-kpi-card :title="__('messages.active_loans_count')" :value="$stats['activeLoans'] ?? 0" accent="warning">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ format_currency($stats['outstandingLoanBalance'] ?? 0) }} {{ __('messages.outstanding') }}</x-slot:helper>
                </x-kpi-card>
                <x-kpi-card :title="__('messages.pending_approvals')" :value="number_format($stats['pendingApprovals'] ?? 0)" accent="danger">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ __('messages.loan_requests_awaiting_review') }}</x-slot:helper>
                </x-kpi-card>
                @if(($stats['overdueItems'] ?? 0) > 0)
                <x-kpi-card :title="__('messages.overdue_items')" :value="number_format($stats['overdueItems'] ?? 0)" accent="danger">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ __('messages.members_require_followup') }}</x-slot:helper>
                </x-kpi-card>
                @endif
                @if($nextMeeting)
                <x-kpi-card :title="__('messages.next_meeting')" :value="$nextMeeting->meeting_date->format('d M Y')" accent="info">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ $nextMeeting->title }}</x-slot:helper>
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

            <div class="section-grid">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('messages.pending_loan_approvals') }}</h3>
                        <p class="card-subtitle">{{ __('messages.pending_approvals_desc') }}</p>
                    </div>
                    <div class="card-body p-0">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>{{ __('messages.member_label') }}</th>
                                    <th>{{ __('messages.amount_label') }}</th>
                                    <th>{{ __('messages.date_label') }}</th>
                                    <th>{{ __('messages.action_label') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingLoans ?? [] as $loan)
                                <tr>
                                    <td class="font-medium">{{ $loan->user->name }}</td>
                                    <td><x-money-display :amount="$loan->amount" /></td>
                                    <td class="text-primary-500">{{ $loan->created_at->format('d M Y') }}</td>
                                    <td>
                                        <div class="flex gap-2">
                                            <button type="button" onclick="openApproveModal({{ $loan->id }}, '{{ $loan->user->name }}', '{{ number_format($loan->amount) }}')" class="btn-primary btn-sm">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                {{ __('messages.approve') }}
                                            </button>
                                            <button type="button" onclick="openRejectModal({{ $loan->id }}, '{{ $loan->user->name }}', '{{ number_format($loan->amount) }}')" class="btn-danger btn-sm">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                {{ __('messages.reject') }}
                                            </button>
                                            <a href="{{ route('loans.show', $loan) }}" class="btn-secondary btn-sm">{{ __('messages.view') }}</a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4"><x-empty-state :title="__('messages.no_pending_approvals')" :description="__('messages.all_loans_reviewed')" /></td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('messages.group_snapshot') }}</h3>
                        <p class="card-subtitle">{{ __('messages.group_health_overview') }}</p>
                    </div>
                    <div class="card-body">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between py-2 border-b border-primary-100 dark:border-primary-700">
                                <span class="text-sm text-primary-600 dark:text-primary-400">{{ __('messages.active_members_label') }}</span>
                                <span class="font-semibold text-primary-900 dark:text-white">{{ $stats['activeMembers'] ?? 0 }}</span>
                            </div>
                            <div class="flex items-center justify-between py-2 border-b border-primary-100 dark:border-primary-700">
                                <span class="text-sm text-primary-600 dark:text-primary-400">{{ __('messages.members_with_overdue') }}</span>
                                <span class="font-semibold {{ ($stats['membersWithOverdue'] ?? 0) > 0 ? 'text-red-600' : 'text-green-600' }}">{{ $stats['membersWithOverdue'] ?? 0 }}</span>
                            </div>
                            <div class="flex items-center justify-between py-2 border-b border-primary-100 dark:border-primary-700">
                                <span class="text-sm text-primary-600 dark:text-primary-400">{{ __('messages.members_with_active_loans') }}</span>
                                <span class="font-semibold text-primary-900 dark:text-white">{{ $stats['membersWithActiveLoans'] ?? 0 }}</span>
                            </div>
                            <div class="flex items-center justify-between py-2 border-b border-primary-100 dark:border-primary-700">
                                <span class="text-sm text-primary-600 dark:text-primary-400">{{ __('messages.this_weeks_contributions') }}</span>
                                <span class="font-semibold text-accent-600">{{ format_currency($stats['thisWeekContributions'] ?? 0) }}</span>
                            </div>
                            <div class="flex items-center justify-between py-2 border-b border-primary-100 dark:border-primary-700">
                                <span class="text-sm text-primary-600 dark:text-primary-400">{{ __('messages.this_months_repayments') }}</span>
                                <span class="font-semibold text-accent-600">{{ format_currency($stats['thisMonthRepayments'] ?? 0) }}</span>
                            </div>
                            <div class="flex items-center justify-between py-2">
                                <span class="text-sm text-primary-600 dark:text-primary-400">{{ __('messages.upcoming_meetings_label') }}</span>
                                <span class="font-semibold text-primary-900 dark:text-white">{{ $stats['upcomingMeetings'] ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($overdueObligations->isNotEmpty())
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('messages.overdue_followup') }}</h3>
                    <p class="card-subtitle">{{ __('messages.members_requiring_attention') }}</p>
                </div>
                <div class="card-body p-0">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>{{ __('messages.member_label') }}</th>
                                <th>{{ __('messages.type_label') }}</th>
                                <th>{{ __('messages.amount_label') }}</th>
                                <th>{{ __('messages.days_overdue') }}</th>
                                <th>{{ __('messages.status_label') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($overdueObligations as $obligation)
                            <tr>
                                <td class="font-medium">{{ $obligation['member'] }}</td>
                                <td><x-status-badge type="warning" :label="$obligation['type']" /></td>
                                <td><x-money-display :amount="$obligation['amount']" /></td>
                                <td class="text-red-600 font-medium">{{ $obligation['days_overdue'] }} {{ __('messages.days') }}</td>
                                <td><x-status-badge type="danger" :label="ucfirst($obligation['status'])" /></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('messages.recent_business_activity') }}</h3>
                    <p class="card-subtitle">{{ __('messages.latest_group_operations') }}</p>
                </div>
                <div class="card-body">
                    <div class="space-y-3">
                        @forelse($recentBusinessActivity ?? [] as $log)
                        <div class="flex items-start gap-3 p-3 rounded-lg bg-primary-50 dark:bg-primary-800/50">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-primary-900 dark:text-gray-200">
                                    {{ $log->description ?? __('messages.activity_recorded') }}
                                </p>
                                <p class="text-xs text-primary-500 dark:text-gray-500 mt-0.5">
                                    {{ $log->created_at->diffForHumans() }}
                                    @if($log->user)
                                    &middot; {{ $log->user->name }}
                                    @endif
                                </p>
                            </div>
                        </div>
                        @empty
                        <p class="text-sm text-primary-500 text-center py-4">{{ __('messages.no_recent_activity') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>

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

<div id="approveModal" class="fixed inset-0 z-50 flex items-center justify-center hidden" x-cloak>
    <div class="fixed inset-0 bg-black/40" onclick="closeApproveModal()"></div>
    <div class="relative bg-white dark:bg-primary-800 rounded-xl shadow-2xl max-w-md w-full mx-4 p-6">
        <h3 class="text-lg font-semibold text-primary-900 dark:text-white mb-2">{{ __('messages.approve_loan') }}</h3>
        <p class="text-sm text-primary-500 mb-1">{{ __('messages.approve_loan_for') }} <span id="approveMemberName" class="font-medium text-primary-700 dark:text-primary-200"></span></p>
        <p class="text-sm text-primary-500 mb-5">{{ __('messages.amount_label') }}: <span id="approveAmount" class="font-medium text-primary-700 dark:text-primary-200"></span></p>
        <form method="POST" action="" id="approveForm">
            @csrf
            <div class="mb-4">
                <label for="approveReason" class="form-label">{{ __('messages.reason_optional') }}</label>
                <textarea name="reason" id="approveReason" rows="3" class="form-input" placeholder="{{ __('messages.placeholder_approve_reason') }}"></textarea>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeApproveModal()" class="btn-secondary">{{ __('messages.cancel') }}</button>
                <button type="submit" class="btn-primary">{{ __('messages.confirm_approval') }}</button>
            </div>
        </form>
    </div>
</div>

<div id="rejectModal" class="fixed inset-0 z-50 flex items-center justify-center hidden" x-cloak>
    <div class="fixed inset-0 bg-black/40" onclick="closeRejectModal()"></div>
    <div class="relative bg-white dark:bg-primary-800 rounded-xl shadow-2xl max-w-md w-full mx-4 p-6">
        <h3 class="text-lg font-semibold text-primary-900 dark:text-white mb-2">{{ __('messages.reject_loan_application') }}</h3>
        <p class="text-sm text-primary-500 mb-1">{{ __('messages.rejecting_loan_for') }} <span id="rejectMemberName" class="font-medium text-primary-700 dark:text-primary-200"></span></p>
        <p class="text-sm text-primary-500 mb-5">{{ __('messages.amount_label') }}: <span id="rejectAmount" class="font-medium text-primary-700 dark:text-primary-200"></span></p>
        <form method="POST" action="" id="rejectForm">
            @csrf
            <div class="mb-4">
                <label for="rejectReason" class="form-label">{{ __('messages.reason_optional') }}</label>
                <textarea name="reason" id="rejectReason" rows="3" class="form-input" placeholder="{{ __('messages.placeholder_reject_reason_long') }}"></textarea>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeRejectModal()" class="btn-secondary">{{ __('messages.cancel') }}</button>
                <button type="submit" class="btn-danger">{{ __('messages.confirm_rejection') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openApproveModal(loanId, memberName, amount) {
    document.getElementById('approveForm').action = '{{ url("loans") }}/' + loanId + '/approve';
    document.getElementById('approveMemberName').textContent = memberName;
    document.getElementById('approveAmount').textContent = 'TSh ' + amount;
    document.getElementById('approveModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closeApproveModal() {
    document.getElementById('approveModal').classList.add('hidden');
    document.getElementById('approveReason').value = '';
    document.body.style.overflow = '';
}
function openRejectModal(loanId, memberName, amount) {
    document.getElementById('rejectForm').action = '{{ url("loans") }}/' + loanId + '/reject';
    document.getElementById('rejectMemberName').textContent = memberName;
    document.getElementById('rejectAmount').textContent = 'TSh ' + amount;
    document.getElementById('rejectModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
    document.getElementById('rejectReason').value = '';
    document.body.style.overflow = '';
}
document.addEventListener('DOMContentLoaded', function() {
    var modals = document.querySelectorAll('[id$="Modal"]');
    modals.forEach(function(modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal && modal.id === 'approveModal') closeApproveModal();
            else if (e.target === modal && modal.id === 'rejectModal') closeRejectModal();
        });
    });
});
</script>
@endpush
