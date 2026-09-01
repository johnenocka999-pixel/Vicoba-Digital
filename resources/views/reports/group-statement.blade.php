@extends('layouts.app')
@section('title', __('messages.group_statement'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="__('messages.group_statement')" :subtitle="$group->name . ' &middot; ' . $from . ' ' . __('messages.to_label') . ' ' . $to" />
    <div class="flex gap-2 shrink-0">
        <a href="{{ route('reports.group-statement', request()->query()) }}" class="btn-primary btn-sm">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
            {{ __('messages.download_pdf') }}
        </a>
        <a href="{{ route('reports.group-statement.csv', request()->query()) }}" class="btn-secondary btn-sm">{{ __('messages.csv') }}</a>
        <a href="{{ route('reports.index') }}" class="btn-secondary btn-sm">{{ __('messages.back') }}</a>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="card">
        <div class="card-body">
            <p class="kpi-label">{{ __('messages.current_balance') }}</p>
            <p class="kpi-value">{{ format_currency($balance) }}</p>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <p class="kpi-label">{{ __('messages.total_inflows') }}</p>
            <p class="kpi-value text-success-600 dark:text-success-400">{{ format_currency($totalIn) }}</p>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <p class="kpi-label">{{ __('messages.total_outflows') }}</p>
            <p class="kpi-value text-danger-600 dark:text-danger-400">{{ format_currency($totalOut) }}</p>
        </div>
    </div>
</div>

<div class="card mb-6">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.group-statement') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <input type="hidden" name="group_id" value="{{ $group->id }}">
            <div>
                <label class="form-label">{{ __('messages.from_label') }}</label>
                <input type="date" name="date_from" value="{{ request('date_from', $from) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">{{ __('messages.to_label') }}</label>
                <input type="date" name="date_to" value="{{ request('date_to', $to) }}" class="form-input">
            </div>
            <div class="flex items-end space-x-2">
                <button type="submit" class="btn-primary">{{ __('messages.filter') }}</button>
                <a href="{{ route('reports.group-statement', ['group_id' => $group->id]) }}" class="btn-secondary">{{ __('messages.reset') }}</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.date') }}</th>
                        <th>{{ __('messages.type') }}</th>
                        <th>{{ __('messages.description_label') }}</th>
                        <th>{{ __('messages.amount') }}</th>
                        <th>{{ __('messages.direction') }}</th>
                        <th>{{ __('messages.balance') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $t)
                    <tr>
                        <td>{{ $t->created_at->format('d M Y H:i') }}</td>
                        <td><x-status-badge type="info" :label="str_replace('_', ' ', ucfirst($t->type))" /></td>
                        <td>{{ $t->description }}</td>
                        <td><span class="money">{{ format_currency($t->amount) }}</span></td>
                        <td>
                            <x-status-badge :type="$t->direction === 'IN' ? 'success' : 'danger'" :label="$t->direction" />
                        </td>
                        <td><span class="money">{{ number_format($t->balance_after) }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <x-empty-state :title="__('messages.no_transactions_found')" :description="__('messages.no_transactions_period')" />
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
