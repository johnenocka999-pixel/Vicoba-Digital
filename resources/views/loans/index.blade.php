@extends('layouts.app')
@php $isMine = request('mine'); @endphp
@section('title', $isMine ? __('messages.my_loans') : __('messages.loans'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="$isMine ? __('messages.my_loans') : __('messages.loans')" :subtitle="$isMine ? __('messages.my_loans_subtitle') : __('messages.loans_subtitle')" />
    <div class="flex gap-2">
        @if(auth()->user()->hasRole('member'))
        <a href="{{ route('loans.create') }}" class="btn-primary">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            {{ __('messages.new_loan_request') }}
        </a>
        @endif
        @if(auth()->user()->hasRole('chairperson'))
        <a href="{{ route('loans.pending') }}" class="btn-secondary">{{ __('messages.pending_approvals') }}</a>
        @endif
        <a href="{{ route('loans.export') }}" class="btn-secondary">{{ __('messages.export_csv') }}</a>
    </div>
</div>

<div class="stat-grid">
    <x-kpi-card :title="__('messages.active_loans')" :value="$activeLoans" accent="accent">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.pending_approvals')" :value="$pendingCount" accent="warning">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.total_outstanding_balance')" :value="format_currency($outstanding)" accent="success">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.overdue_loans')" :value="$overdue" accent="danger">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
</div>

<div class="card mb-6">
    <div class="card-body">
        <form method="GET" class="toolbar">
            <div class="flex flex-col sm:flex-row gap-3 flex-1">
                <div class="flex-1 min-w-[200px]">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-input" placeholder="{{ __('messages.placeholder_search_member') }}">
                </div>
                <div class="w-full sm:w-40">
                    <select name="status" class="form-select">
                        <option value="">{{ __('messages.all_statuses') }}</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>{{ __('messages.pending_label') }}</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>{{ __('messages.approved') }}</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>{{ __('messages.completed') }}</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>{{ __('messages.rejected') }}</option>
                    </select>
                </div>
                <div class="w-full sm:w-44">
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input" placeholder="{{ __('messages.placeholder_from_date') }}">
                </div>
                <div class="w-full sm:w-44">
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-input" placeholder="{{ __('messages.placeholder_to_date') }}">
                </div>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-primary">{{ __('messages.filter') }}</button>
                <a href="{{ route('loans.index') }}" class="btn-secondary">{{ __('messages.reset') }}</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ __('messages.loan_ref') }}</th>
                    <th>{{ __('messages.member_label') }}</th>
                    <th>{{ __('messages.requested_amount') }}</th>
                    <th>{{ __('messages.approved_amount') }}</th>
                    <th>{{ __('messages.interest') }}</th>
                    <th>{{ __('messages.status_label') }}</th>
                    <th>{{ __('messages.date_requested') }}</th>
                    <th>{{ __('messages.remaining_balance') }}</th>
                    <th>{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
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
                    <td class="font-medium">{{ format_currency($loan->approved_amount ?? $loan->amount) }}</td>
                    <td>{{ $loan->interest_rate }}%</td>
                    <td>
                        @php
                            $badgeTypes = [
                                'pending' => 'warning',
                                'approved' => 'success',
                                'active' => 'info',
                                'rejected' => 'danger',
                                'completed' => 'success',
                            ];
                            $type = $badgeTypes[$loan->status] ?? 'neutral';
                        @endphp
                        <x-status-badge :type="$type" :label="ucfirst($loan->status)" />
                    </td>
                    <td class="text-primary-500 dark:text-primary-500">{{ $loan->created_at->format('d M Y') }}</td>
                    <td>
                        @php $remaining = max(0, $loan->total_payable - $loan->repayments->sum('amount')); @endphp
                        <span class="font-medium {{ $remaining > 0 ? '' : 'text-success-600 dark:text-success-400' }}">{{ format_currency($remaining) }}</span>
                    </td>
                    <td>
                        <div class="flex gap-1">
                            <a href="{{ route('loans.show', $loan) }}" class="btn-secondary btn-sm">{{ __('messages.view') }}</a>
                            @if(in_array($loan->status, ['pending', 'active']))
                            <a href="{{ route('loans.edit', $loan) }}" class="btn-secondary btn-sm">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9">
                        <x-empty-state :title="__('messages.no_loans_yet')" :description="__('messages.no_loans_desc')">
                            @if(auth()->user()->hasRole('member'))
                            <a href="{{ route('loans.create') }}" class="btn-primary mt-4">{{ __('messages.apply_for_loan') }}</a>
                            @endif
                        </x-empty-state>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($loans->hasPages())
    <div class="px-4 py-3 border-t border-primary-100 dark:border-primary-600">
        {{ $loans->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection
