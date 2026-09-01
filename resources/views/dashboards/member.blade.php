@extends('layouts.app')
@section('title', __('messages.my_dashboard'))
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
                <x-skeleton-card lines="5" />
            </div>
        </div>
    </template>
    <template x-if="loaded">
        <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <x-page-header
                :title="__('messages.my_dashboard')"
                :subtitle="__('messages.track_your_vicoba_records')"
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
                <x-kpi-card :title="__('messages.my_contributions')" :value="format_currency($totalSaved)" accent="success">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ __('messages.recorded_savings_contributions') }}</x-slot:helper>
                </x-kpi-card>

                <x-kpi-card :title="__('messages.this_week_contributions')" :value="format_currency($contributionsThisWeek)" accent="accent">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ __('messages.this_week_contributions_helper') }}</x-slot:helper>
                </x-kpi-card>

                <x-kpi-card :title="__('messages.my_social_fund')" :value="format_currency($socialFundTotal)" accent="accent">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ __('messages.social_fund_paid_this_cycle') }}</x-slot:helper>
                </x-kpi-card>

                <x-kpi-card :title="__('messages.my_loan_balance')" :value="$stats['hasActiveLoan'] ? format_currency($activeLoanBalance) : __('messages.no_active_loan')" :accent="$isOverdue ? 'danger' : 'warning'">
                    <x-slot:icon>
                        @if($isOverdue)
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                        @else
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        @endif
                    </x-slot:icon>
                    <x-slot:helper>{{ $stats['hasActiveLoan'] ? ($activeLoan->purpose ?? __('messages.active_loan')) : __('messages.you_have_no_active_loan') }}</x-slot:helper>
                </x-kpi-card>

                <x-kpi-card :title="__('messages.repayments_made')" :value="format_currency($repaymentsMade)" accent="info">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ __('messages.total_repayments_recorded') }}</x-slot:helper>
                </x-kpi-card>

                <x-kpi-card :title="__('messages.amount_due')" :value="$amountDue > 0 ? format_currency($amountDue) : __('messages.none')" :accent="$amountDue > 0 ? 'danger' : 'success'">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ $amountDue > 0 ? __('messages.outstanding_obligations_plural') : __('messages.all_obligations_cleared') }}</x-slot:helper>
                </x-kpi-card>

                @if($nextMeeting)
                <x-kpi-card :title="__('messages.next_meeting')" :value="$nextMeeting->meeting_date->format('d M Y')" accent="accent">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ $nextMeeting->title }}</x-slot:helper>
                </x-kpi-card>
                @endif

                <x-kpi-card :title="__('messages.group_total_contributions')" :value="format_currency($groupTotalContributions)" accent="success">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ __('messages.total_group_savings') }}</x-slot:helper>
                </x-kpi-card>

                <x-kpi-card :title="__('messages.group_total_social_fund')" :value="format_currency($groupTotalSocialFund)" accent="accent">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ __('messages.total_group_social_fund') }}</x-slot:helper>
                </x-kpi-card>
            </div>

            @if($stats['hasActiveLoan'] && $activeLoan)
            <div class="mb-6 card {{ $isOverdue ? 'loan-overdue-card border-danger-300 dark:border-danger-600 bg-danger-50/50 dark:bg-danger-900/20' : 'border-accent-200 dark:border-accent-700' }}" {{ $isOverdue ? 'x-data="{ show: true }" x-show="show" x-transition' : '' }}>
                <div class="card-body">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="p-3 rounded-full {{ $isOverdue ? 'bg-danger-100 dark:bg-danger-800' : 'bg-accent-100 dark:bg-accent-800' }}">
                                @if($isOverdue)
                                <svg class="w-6 h-6 text-danger-600 dark:text-danger-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                                @else
                                <svg class="w-6 h-6 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                @endif
                            </div>
                            <div>
                                <h3 class="font-semibold text-primary-900 dark:text-white">{{ $isOverdue ? __('messages.overdue_loan') : __('messages.loan_balance_detail') }}</h3>
                                <p class="text-sm text-primary-500 dark:text-gray-400">{{ $activeLoan->purpose }}</p>
                            </div>
                        </div>
                        @if($isOverdue)
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 text-xs font-bold rounded-full bg-danger-100 dark:bg-danger-800 text-danger-700 dark:text-danger-300 animate-pulse">
                                {{ __('messages.overdue_badge') }}
                            </span>
                            <button @click="show = false" class="text-primary-400 hover:text-primary-600 dark:hover:text-primary-300">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                        <div class="p-3 rounded-lg {{ $isOverdue ? 'bg-danger-100/50 dark:bg-danger-800/30' : 'bg-primary-50 dark:bg-primary-700/50' }}">
                            <p class="text-xs text-primary-500 dark:text-gray-400">{{ __('messages.loan_amount') }}</p>
                            <p class="text-lg font-bold text-primary-900 dark:text-white">{{ format_currency($activeLoan->total_payable) }}</p>
                        </div>
                        <div class="p-3 rounded-lg {{ $isOverdue ? 'bg-danger-100/50 dark:bg-danger-800/30' : 'bg-primary-50 dark:bg-primary-700/50' }}">
                            <p class="text-xs text-primary-500 dark:text-gray-400">{{ $isOverdue ? __('messages.overdue_amount') : __('messages.remaining_balance') }}</p>
                            <p class="text-lg font-bold {{ $isOverdue ? 'text-danger-600 dark:text-danger-400' : 'text-accent-600 dark:text-accent-400' }}">{{ format_currency($activeLoanBalance) }}</p>
                        </div>
                        <div class="p-3 rounded-lg {{ $isOverdue ? 'bg-danger-100/50 dark:bg-danger-800/30' : 'bg-primary-50 dark:bg-primary-700/50' }}">
                            <p class="text-xs text-primary-500 dark:text-gray-400">{{ __('messages.repayments_made') }}</p>
                            <p class="text-lg font-bold text-success-600 dark:text-success-400">{{ format_currency($repaymentsMade) }}</p>
                        </div>
                        <div class="p-3 rounded-lg {{ $isOverdue ? 'bg-danger-100/50 dark:bg-danger-800/30' : 'bg-primary-50 dark:bg-primary-700/50' }}">
                            <p class="text-xs text-primary-500 dark:text-gray-400">{{ $isOverdue ? __('messages.days_overdue') : __('messages.next_due_date') }}</p>
                            @if($isOverdue)
                            <p class="text-lg font-bold text-danger-600 dark:text-danger-400">{{ $daysOverdue }} {{ __('messages.days') }}</p>
                            @elseif($nextDueDate)
                            <p class="text-lg font-bold text-primary-900 dark:text-white">{{ $nextDueDate->format('d M') }}</p>
                            @else
                            <p class="text-lg font-bold text-primary-500">-</p>
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="flex items-center justify-between text-xs text-primary-500 dark:text-gray-400 mb-1">
                            <span>{{ __('messages.repayment_progress') }}</span>
                            <span class="font-medium">{{ $loanProgress }}%</span>
                        </div>
                        <div class="w-full {{ $isOverdue ? 'bg-danger-200 dark:bg-danger-700' : 'bg-primary-200 dark:bg-primary-700' }} rounded-full h-2.5">
                            <div class="{{ $isOverdue ? 'bg-danger-500' : 'bg-accent-500' }} h-2.5 rounded-full transition-all duration-500" style="width: {{ $loanProgress }}%"></div>
                        </div>
                    </div>

                    @if($isOverdue)
                    <div class="p-4 bg-danger-100/50 dark:bg-danger-800/20 rounded-xl border border-danger-200 dark:border-danger-700">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-danger-600 dark:text-danger-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                            <div>
                                <p class="text-sm font-medium text-danger-800 dark:text-danger-300">{{ __('messages.loan_overdue_alert_title') }}</p>
                                <p class="text-xs text-danger-600 dark:text-danger-400 mt-1">{{ __('messages.loan_overdue_alert_desc', ['amount' => format_currency($overdueAmount), 'days' => $daysOverdue]) }}</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="mt-4 flex items-center gap-3">
                        <a href="{{ route('loans.show', $activeLoan) }}" class="btn-sm {{ $isOverdue ? 'btn-danger' : 'btn-accent' }}">
                            {{ __('messages.view_loan_details') }}
                        </a>
                        @if($isOverdue)
                        <a href="{{ route('loans.repay.create', $activeLoan) }}" class="btn-sm btn-danger">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/></svg>
                            {{ __('messages.make_repayment') }}
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            @if($pendingGuarantorRequests->count() > 0)
            <div class="card mb-6 border-warning-200 dark:border-warning-700 bg-warning-50/50 dark:bg-warning-900/20">
                <div class="card-header">
                    <div class="flex items-center gap-2">
                        <div class="p-2 rounded-lg bg-warning-100 dark:bg-warning-800">
                            <svg class="w-5 h-5 text-warning-600 dark:text-warning-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                        </div>
                        <div>
                            <h3 class="card-title">{{ __('messages.pending_guarantor_requests') }}</h3>
                            <p class="card-subtitle">{{ __('messages.pending_guarantor_requests_desc') }}</p>
                        </div>
                    </div>
                    <a href="{{ route('guarantor-requests.index') }}" class="text-sm font-medium text-accent-600 hover:text-accent-700 dark:text-accent-400">{{ __('messages.view_all') }} &rarr;</a>
                </div>
                <div class="card-body p-0">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>{{ __('messages.borrower') }}</th>
                                <th>{{ __('messages.loan_amount') }}</th>
                                <th>{{ __('messages.purpose') }}</th>
                                <th>{{ __('messages.guarantor_status') }}</th>
                                <th>{{ __('messages.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingGuarantorRequests as $guarantor)
                            <tr>
                                <td class="font-medium">{{ $guarantor->loan->user->name }}</td>
                                <td>{{ format_currency($guarantor->loan->amount) }}</td>
                                <td class="text-primary-500 max-w-[200px] truncate">{{ $guarantor->loan->purpose }}</td>
                                <td><x-status-badge type="warning" :label="__('messages.pending')" /></td>
                                <td>
                                    <form method="POST" action="{{ route('loans.guarantors.respond', [$guarantor->loan, $guarantor]) }}" class="flex gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" name="status" value="approved" data-no-loader class="btn-sm btn-success">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            {{ __('messages.approve') }}
                                        </button>
                                        <button type="submit" name="status" value="rejected" data-no-loader class="btn-sm btn-danger">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            {{ __('messages.reject') }}
                                        </button>
                                    </form>
                                </td>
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
                        <h3 class="card-title">{{ __('messages.my_financial_status') }}</h3>
                        <p class="card-subtitle">{{ __('messages.account_overview') }}</p>
                    </div>
                    <div class="card-body">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between py-2 border-b border-primary-100 dark:border-primary-700">
                                <span class="text-sm text-primary-600 dark:text-primary-400">{{ __('messages.weekly_contribution') }}</span>
                                <x-status-badge :type="$financialStatus['contribution_status'] === __('messages.paid') ? 'success' : 'warning'" :label="$financialStatus['contribution_status']" />
                            </div>
                            <div class="flex items-center justify-between py-2 border-b border-primary-100 dark:border-primary-700">
                                <span class="text-sm text-primary-600 dark:text-primary-400">{{ __('messages.social_fund') }}</span>
                                <x-status-badge :type="$financialStatus['social_fund_status'] === __('messages.paid') ? 'success' : 'warning'" :label="$financialStatus['social_fund_status']" />
                            </div>
                            <div class="flex items-center justify-between py-2 border-b border-primary-100 dark:border-primary-700">
                                <span class="text-sm text-primary-600 dark:text-primary-400">{{ __('messages.active_loan') }}</span>
                                <x-status-badge :type="$financialStatus['has_active_loan'] === __('messages.yes') ? 'warning' : 'info'" :label="$financialStatus['has_active_loan']" />
                            </div>
                            @if($financialStatus['has_active_loan'] === __('messages.yes'))
                            <div class="flex items-center justify-between py-2 border-b border-primary-100 dark:border-primary-700">
                                <span class="text-sm text-primary-600 dark:text-primary-400">{{ __('messages.loan_outstanding') }}</span>
                                <span class="font-semibold text-primary-900 dark:text-white">{{ format_currency($financialStatus['loan_outstanding']) }}</span>
                            </div>
                            @endif
                            <div class="flex items-center justify-between py-2 border-b border-primary-100 dark:border-primary-700">
                                <span class="text-sm text-primary-600 dark:text-primary-400">{{ __('messages.unpaid_fines') }}</span>
                                <span class="font-semibold {{ $financialStatus['unpaid_fines'] > 0 ? 'text-red-600' : 'text-green-600' }}">{{ format_currency($financialStatus['unpaid_fines']) }}</span>
                            </div>
                            <div class="flex items-center justify-between py-2">
                                <span class="text-sm text-primary-600 dark:text-primary-400">{{ __('messages.last_payment') }}</span>
                                <span class="font-semibold text-primary-900 dark:text-white">{{ $financialStatus['last_payment_date'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('messages.savings_trend') }}</h3>
                        <p class="card-subtitle">{{ __('messages.your_savings_growth') }}</p>
                    </div>
                    <div class="card-body">
                        <canvas id="savingsChart" height="200"></canvas>
                    </div>
                </div>
            </div>

            <div class="section-grid">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('messages.recent_personal_activity') }}</h3>
                        <p class="card-subtitle">{{ __('messages.your_recent_account_activity') }}</p>
                    </div>
                    <div class="card-body">
                        <div class="space-y-3">
                            @forelse($personalActivity as $activity)
                            <div class="flex items-start gap-3 p-3 rounded-lg bg-primary-50 dark:bg-primary-800/50">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-primary-900 dark:text-gray-200">{{ $activity['description'] }}</p>
                                    <p class="text-xs text-primary-500 dark:text-gray-500 mt-0.5">
                                        {{ $activity['amount'] ? format_currency($activity['amount']) . ' &middot; ' : '' }}{{ $activity['time'] }}
                                    </p>
                                </div>
                            </div>
                            @empty
                            <x-empty-state
                                :title="__('messages.no_recent_activity')"
                                :description="__('messages.activity_will_appear_here')"
                            />
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('messages.upcoming_meetings') }}</h3>
                            <p class="card-subtitle">{{ __('messages.next_group_sessions') }}</p>
                        </div>
                        <div class="card-body p-0">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>{{ __('messages.title_label') }}</th>
                                        <th>{{ __('messages.date_label') }}</th>
                                        <th>{{ __('messages.status_label') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($upcomingMeetings as $meeting)
                                    <tr>
                                        <td class="font-medium">{{ $meeting->title }}</td>
                                        <td class="text-primary-500">{{ $meeting->meeting_date->format('d M Y') }}</td>
                                        <td><x-status-badge type="info" :label="ucfirst($meeting->status)" /></td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="3"><x-empty-state :title="__('messages.no_upcoming_meetings')" /></td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('messages.recent_notifications') }}</h3>
                            <p class="card-subtitle">{{ __('messages.notifications') }}</p>
                        </div>
                        <div class="card-body">
                            <div class="space-y-3">
                                @forelse($notifications->take(5) as $notif)
                                <div class="flex items-start gap-3 p-3 rounded-lg bg-primary-50 dark:bg-primary-800/50">
                                    <div class="shrink-0 mt-0.5">
                                        @if($notif->type === 'success')
                                        <x-status-badge type="success" :label="ucfirst($notif->type)" />
                                        @elseif($notif->type === 'warning')
                                        <x-status-badge type="warning" :label="ucfirst($notif->type)" />
                                        @elseif($notif->type === 'error')
                                        <x-status-badge type="danger" :label="ucfirst($notif->type)" />
                                        @else
                                        <x-status-badge type="info" :label="ucfirst($notif->type)" />
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2">
                                            <p class="text-sm font-medium text-primary-900 dark:text-gray-200">{{ $notif->title }}</p>
                                            @if($notif->status === 'unread')
                                            <span class="w-2 h-2 rounded-full bg-accent-500 shrink-0"></span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-primary-500 dark:text-gray-500 mt-0.5">{{ $notif->message }}</p>
                                    </div>
                                </div>
                                @empty
                                <x-empty-state
                                    :title="__('messages.no_notifications')"
                                    :description="__('messages.no_notifications')"
                                />
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <x-activity-feed
                    :activities="$groupActivity"
                    :title="__('messages.group_activity_feed')"
                    :subtitle="__('messages.group_activity_feed_desc')"
                />
            </div>
        </div>
    </template>
</div>
@endsection

@push('scripts')
<script>
new Chart(document.getElementById('savingsChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode($savingsLabels ?? [__('messages.week_1'), __('messages.week_2'), __('messages.week_3'), __('messages.week_4'), __('messages.week_5')]) !!},
        datasets: [{
            label: '{{ __("messages.my_savings_chart") }}',
            data: {!! json_encode($savingsData ?? [2500, 5000, 7500, 10000, 12500]) !!},
            borderColor: '#0d9488',
            backgroundColor: 'rgba(13,148,136,0.1)',
            fill: true,
            tension: 0.3
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
});
</script>
@endpush
