@extends('layouts.app')
@section('title', __('messages.overdue_repayments_report'))
@section('content')
<x-page-header :title="__('messages.overdue_repayments_report')" :subtitle="__('messages.overdue_repayments_desc')" />

<div class="stat-grid mb-6">
    <x-kpi-card :title="__('messages.overdue_loans')" :value="$totalOverdue" accent="danger">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.total_outstanding')" :value="format_currency($totalOutstanding)" accent="warning">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.total_loaned')" :value="format_currency($totalLoaned)" accent="info">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
</div>

<form method="GET" action="{{ route('reports.overdue-repayments') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
    <div>
        <label class="form-label">{{ __('messages.from_label') }}</label>
        <input type="date" name="date_from" value="{{ request('date_from', $dateFrom) }}" class="form-input">
    </div>
    <div>
        <label class="form-label">{{ __('messages.to_label') }}</label>
        <input type="date" name="date_to" value="{{ request('date_to', $dateTo) }}" class="form-input">
    </div>
    <div class="flex items-end space-x-2">
        <button type="submit" class="btn-primary">{{ __('messages.filter') }}</button>
        <a href="{{ route('reports.overdue-repayments') }}" class="btn-secondary">{{ __('messages.reset') }}</a>
    </div>
</form>

<div class="card">
    <div class="card-body p-0">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.member_label') }}</th>
                        <th>{{ __('messages.group') }}</th>
                        <th>{{ __('messages.amount') }}</th>
                        <th>{{ __('messages.total_payable') }}</th>
                        <th>{{ __('messages.paid') }}</th>
                        <th>{{ __('messages.outstanding') }}</th>
                        <th>{{ __('messages.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans as $l)
                    @php $paid = $l->repayments->sum('amount'); $outstanding = $l->total_payable - $paid; @endphp
                    <tr>
                        <td>
                            <div class="flex items-center space-x-2">
                                <div class="w-7 h-7 rounded-full bg-accent-100 dark:bg-accent-900/50 flex items-center justify-center text-xs font-semibold text-accent-700 dark:text-accent-300 shrink-0">
                                    {{ strtoupper(substr($l->user->name, 0, 1)) }}
                                </div>
                                <span>{{ $l->user->name }}</span>
                            </div>
                        </td>
                        <td>{{ $l->group?->name ?? '—' }}</td>
                        <td><span class="money">{{ format_currency($l->amount) }}</span></td>
                        <td><span class="money">{{ number_format($l->total_payable) }}</span></td>
                        <td><span class="money text-success-600 dark:text-success-400">{{ number_format($paid) }}</span></td>
                        <td><span class="money text-danger-600 dark:text-danger-400">{{ number_format($outstanding) }}</span></td>
                        <td>
                            <x-status-badge :type="$l->status === 'active' ? 'warning' : 'danger'" :label="ucfirst($l->status)" />
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <x-empty-state :title="__('messages.no_overdue_loans')" :description="__('messages.no_overdue_loans_desc')" />
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4 text-xs text-primary-500 dark:text-gray-500 text-right">
    {{ __('messages.generated') }} {{ now()->format('d M Y H:i:s') }}
</div>
@endsection
