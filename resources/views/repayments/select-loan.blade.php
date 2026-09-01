@extends('layouts.app')
@section('title', __('messages.select_loan_for_repayment'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="__('messages.select_loan_for_repayment')" :subtitle="__('messages.select_loan_repayment_subtitle')" />
    <a href="{{ route('repayments.index') }}" class="btn-secondary">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        {{ __('messages.back_to_repayments') }}
    </a>
</div>

<div class="card">
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ __('messages.loan_ref') }}</th>
                    <th>{{ __('messages.member_label') }}</th>
                    <th>{{ __('messages.loan_amount') }}</th>
                    <th>{{ __('messages.total_payable') }}</th>
                    <th>{{ __('messages.balance_label') }}</th>
                    <th>{{ __('messages.date_granted') }}</th>
                    <th>{{ __('messages.action_label') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activeLoans as $loan)
                @php
                    $totalPaid = $loan->repayments->sum('amount');
                    $remaining = max(0, $loan->total_payable - $totalPaid);
                @endphp
                <tr>
                    <td class="font-medium text-primary-900 dark:text-white">#{{ $loan->id }}</td>
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-accent-100 dark:bg-accent-900/30 flex items-center justify-center text-xs font-bold text-accent-600 dark:text-accent-400 shrink-0">
                                {{ strtoupper(substr($loan->user->name, 0, 2)) }}
                            </div>
                            <span>{{ $loan->user->name }}</span>
                        </div>
                    </td>
                    <td class="font-medium">{{ format_currency($loan->amount) }}</td>
                    <td class="font-medium">{{ format_currency($loan->total_payable) }}</td>
                    <td class="font-medium {{ $remaining > 0 ? 'text-danger-600' : 'text-success-600' }}">{{ format_currency($remaining) }}</td>
                    <td class="text-primary-500">{{ $loan->created_at->format('d M Y') }}</td>
                    <td>
                        @if($remaining > 0)
                        <a href="{{ route('loans.repay.create', $loan) }}" class="btn-primary btn-sm">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            {{ __('messages.record_repayment') }}
                        </a>
                        @else
                        <x-status-badge type="success" :label="__('messages.fully_paid')" />
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <x-empty-state :title="__('messages.no_active_loans')" :description="__('messages.no_active_loans_repayment_desc')">
                            <a href="{{ route('loans.index') }}" class="btn-secondary mt-4">{{ __('messages.view_all_loans') }}</a>
                        </x-empty-state>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection