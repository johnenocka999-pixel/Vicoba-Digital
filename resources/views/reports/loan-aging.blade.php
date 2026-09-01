@extends('layouts.app')
@section('title', __('messages.loan_aging_report'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="__('messages.loan_aging_report')" :subtitle="$group->name" />
    <div class="flex gap-2 shrink-0">
        <a href="{{ route('reports.loan-aging.csv') }}" class="btn-secondary btn-sm">{{ __('messages.csv') }}</a>
        <a href="{{ route('reports.index') }}" class="btn-secondary btn-sm">{{ __('messages.back') }}</a>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
    <x-kpi-card :title="__('messages.current')" :value="count($agingBuckets['current'])" accent="success" />
    <x-kpi-card :title="__('messages.days_overdue', ['days' => 30])" :value="count($agingBuckets['30'])" accent="warning" />
    <x-kpi-card :title="__('messages.days_overdue', ['days' => 60])" :value="count($agingBuckets['60'])" accent="danger" />
    <x-kpi-card :title="__('messages.days_overdue', ['days' => 90]) . '+'" :value="count($agingBuckets['90'])" accent="danger" />
</div>

@foreach(['current' => __('messages.current'), '30' => __('messages.days_overdue', ['days' => 30]), '60' => __('messages.days_overdue', ['days' => 60]), '90' => __('messages.days_overdue', ['days' => 90]) . '+'] as $bucket => $label)
<div class="card mb-6">
    <div class="card-header">
        <h3 class="card-title">{{ $label }} ({{ count($agingBuckets[$bucket]) }})</h3>
    </div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.member_label') }}</th>
                        <th>{{ __('messages.amount') }}</th>
                        <th>{{ __('messages.outstanding') }}</th>
                        <th>{{ __('messages.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($agingBuckets[$bucket] as $loan)
                    @php $paid = $loan->repayments->sum('amount'); @endphp
                    <tr>
                        <td>{{ $loan->user->name }}</td>
                        <td><span class="money">{{ format_currency($loan->amount) }}</span></td>
                        <td><span class="money text-danger-600 dark:text-danger-400">{{ number_format($loan->total_payable - $paid) }}</span></td>
                        <td><x-status-badge :type="$loan->status === 'active' ? 'success' : 'danger'" :label="ucfirst($loan->status)" /></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <x-empty-state :title="__('messages.no_loans')" :description="__('messages.no_loans_in_bucket')" />
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endforeach

<div class="mt-4 text-xs text-primary-500 dark:text-gray-500 text-right">
    {{ __('messages.generated') }} {{ now()->format('d M Y H:i:s') }}
</div>
@endsection
