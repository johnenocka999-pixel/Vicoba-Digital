@extends('layouts.app')
@section('title', __('messages.loan_portfolio_report'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="__('messages.loan_portfolio_report')" :subtitle="$group->name" />
    <div class="flex gap-2 shrink-0">
        <a href="{{ route('reports.loan-report', request()->query()) }}" class="btn-primary btn-sm">{{ __('messages.download_pdf') }}</a>
        <a href="{{ route('reports.loan-report.csv', request()->query()) }}" class="btn-secondary btn-sm">{{ __('messages.csv') }}</a>
        <a href="{{ route('reports.index') }}" class="btn-secondary btn-sm">{{ __('messages.back') }}</a>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <x-kpi-card :title="__('messages.total_loaned')" :value="format_currency($totalLoaned)" />
    <x-kpi-card :title="__('messages.total_repaid')" :value="format_currency($totalRepaid)" accent="success" />
    <x-kpi-card :title="__('messages.outstanding')" :value="format_currency($outstanding)" accent="danger" />
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.member_label') }}</th>
                        <th>{{ __('messages.amount') }}</th>
                        <th>{{ __('messages.total_payable') }}</th>
                        <th>{{ __('messages.paid') }}</th>
                        <th>{{ __('messages.balance') }}</th>
                        <th>{{ __('messages.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans as $l)
                    @php $paid = $l->repayments->sum('amount'); $balance = $l->total_payable - $paid; @endphp
                    <tr>
                        <td>
                            <div class="flex items-center space-x-2">
                                <div class="w-7 h-7 rounded-full bg-accent-100 dark:bg-accent-900/50 flex items-center justify-center text-xs font-semibold text-accent-700 dark:text-accent-300 shrink-0">
                                    {{ strtoupper(substr($l->user->name, 0, 1)) }}
                                </div>
                                <span>{{ $l->user->name }}</span>
                            </div>
                        </td>
                        <td><span class="money">{{ format_currency($l->amount) }}</span></td>
                        <td><span class="money">{{ number_format($l->total_payable) }}</span></td>
                        <td><span class="money text-success-600 dark:text-success-400">{{ number_format($paid) }}</span></td>
                        <td>
                            <span class="money {{ $balance > 0 ? 'text-danger-600 dark:text-danger-400' : 'text-success-600 dark:text-success-400' }}">
                                {{ number_format($balance) }}
                            </span>
                        </td>
                        <td>
                            <x-status-badge :type="$l->status === 'active' ? 'success' : ($l->status === 'pending' ? 'warning' : ($l->status === 'completed' ? 'info' : 'danger'))" :label="ucfirst($l->status)" />
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <x-empty-state :title="__('messages.no_loans_found')" :description="__('messages.no_loans_found_desc')" />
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
