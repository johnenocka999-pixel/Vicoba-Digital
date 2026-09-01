@extends('layouts.app')
@section('title', __('messages.ledger'))
@section('content')
<x-page-header :title="__('messages.ledger')" :subtitle="__('messages.ledger_subtitle')" />

<div class="stat-grid">
    <x-kpi-card :title="__('messages.total_inflows')" :value="format_currency($totalIn)" accent="accent" />
    <x-kpi-card :title="__('messages.total_outflows')" :value="format_currency($totalOut)" accent="danger" />
    <x-kpi-card :title="__('messages.current_balance')" :value="format_currency($balance)" :accent="$balance >= 0 ? 'success' : 'danger'" />
    <x-kpi-card :title="__('messages.transaction_count')" :value="number_format($txnCount)" accent="info" />
</div>

<div class="card mb-6">
    <div class="card-body">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="form-label">{{ __('messages.date_from') }}</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">{{ __('messages.date_to') }}</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">{{ __('messages.type') }}</label>
                <select name="type" class="form-select">
                    <option value="">{{ __('messages.all_types') }}</option>
                    <option value="contribution" {{ request('type') === 'contribution' ? 'selected' : '' }}>{{ __('messages.contribution_label') }}</option>
                    <option value="loan_disbursement" {{ request('type') === 'loan_disbursement' ? 'selected' : '' }}>{{ __('messages.loan_disbursement') }}</option>
                    <option value="loan_repayment" {{ request('type') === 'loan_repayment' ? 'selected' : '' }}>{{ __('messages.repayment') }}</option>
                    <option value="fine" {{ request('type') === 'fine' ? 'selected' : '' }}>{{ __('messages.fine') }}</option>
                </select>
            </div>
            <div>
                <label class="form-label">{{ __('messages.direction_label') }}</label>
                <select name="direction" class="form-select">
                    <option value="">{{ __('messages.all') }}</option>
                    <option value="IN" {{ request('direction') === 'IN' ? 'selected' : '' }}>{{ __('messages.in_label') }}</option>
                    <option value="OUT" {{ request('direction') === 'OUT' ? 'selected' : '' }}>{{ __('messages.out_label') }}</option>
                </select>
            </div>
            <div class="flex items-end space-x-2">
                <button type="submit" class="btn-primary">{{ __('messages.filter') }}</button>
                <a href="{{ route('ledger.index') }}" class="btn-secondary">{{ __('messages.reset') }}</a>
                <a href="{{ route('ledger.export') }}?{{ http_build_query(request()->query()) }}" class="btn-secondary">{{ __('messages.csv_label') }}</a>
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
                        <th>{{ __('messages.transaction_ref') }}</th>
                        <th>{{ __('messages.type') }}</th>
                        <th>{{ __('messages.member_entity') }}</th>
                        <th>{{ __('messages.amount') }}</th>
                        <th>{{ __('messages.direction_label') }}</th>
                        <th>{{ __('messages.date') }}</th>
                        <th>{{ __('messages.recorded_by') }}</th>
                        <th>{{ __('messages.notes_label') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $txn)
                    <tr>
                        <td class="font-mono text-xs">#TXN-{{ str_pad($txn->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td><x-status-badge type="info" :label="str_replace('_', ' ', ucfirst($txn->type))" /></td>
                        <td>{{ $txn->user->name ?? 'System' }}</td>
                        <td class="font-medium">{{ format_currency($txn->amount) }}</td>
                        <td>
                            <x-status-badge :type="$txn->direction === 'IN' ? 'success' : 'danger'" :label="$txn->direction === 'IN' ? 'IN' : 'OUT'" />
                        </td>
                        <td>{{ $txn->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $txn->user->name ?? 'System' }}</td>
                        <td class="max-w-[200px] truncate text-primary-500 dark:text-gray-400" title="{{ $txn->description }}">{{ $txn->description ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <x-empty-state :title="__('messages.no_transactions_found')" :description="__('messages.no_transactions_desc')" />
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($transactions->hasPages())
    <div class="px-5 py-4 border-t border-primary-100 dark:border-primary-600">
        {{ $transactions->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection
