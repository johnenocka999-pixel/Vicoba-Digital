@extends('layouts.app')
@section('title', __('messages.member_statement_report'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="__('messages.member_statement_report')" :subtitle="$user->name . ' &middot; ' . $from . ' ' . __('messages.to_label') . ' ' . $to" />
    <div class="flex gap-2 shrink-0">
        <a href="{{ route('reports.member-statement', ['user_id' => $user->id, 'date_from' => request('date_from'), 'date_to' => request('date_to')]) }}" class="btn-primary btn-sm">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
            {{ __('messages.download_pdf') }}
        </a>
        <a href="{{ route('reports.member-statement.csv', request()->query()) }}" class="btn-secondary btn-sm">{{ __('messages.csv') }}</a>
        <a href="{{ route('reports.index') }}" class="btn-secondary btn-sm">{{ __('messages.back') }}</a>
    </div>
</div>

<div class="card mb-6">
    <div class="card-body">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="form-label">{{ __('messages.member_label') }}</label>
                            <p class="text-primary-900 dark:text-gray-200 font-medium">{{ $user->name }}</p>
            </div>
            <div>
                <label class="form-label">{{ __('messages.email') }}</label>
                            <p class="text-primary-900 dark:text-gray-200">{{ $user->email }}</p>
            </div>
            <div>
                <label class="form-label">{{ __('messages.phone_label') }}</label>
                            <p class="text-primary-900 dark:text-gray-200">{{ $user->phone ?? __('messages.na_label') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
    <div class="card">
        <div class="card-body">
            <p class="kpi-label">{{ __('messages.total_saved') }}</p>
                            <p class="kpi-value text-success-600 dark:text-success-400">{{ format_currency($totalSaved) }}</p>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <p class="kpi-label">{{ __('messages.active_loans') }}</p>
                            <p class="kpi-value text-warning-600 dark:text-warning-400">{{ format_currency($activeLoans) }}</p>
        </div>
    </div>
</div>

<div class="card mb-6">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.member-statement') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="form-label">{{ __('messages.member_label') }}</label>
                <select name="user_id" class="form-select">
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @if(auth()->user()->hasRole('chairperson'))
                    @foreach(\App\Models\User::where('id', '!=', $user->id)->get() as $u)
                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                    @endforeach
                    @endif
                </select>
            </div>
            <div>
                <label class="form-label">{{ __('messages.from_label') }}</label>
                <input type="date" name="date_from" value="{{ request('date_from', $from) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">{{ __('messages.to_label') }}</label>
                <input type="date" name="date_to" value="{{ request('date_to', $to) }}" class="form-input">
            </div>
            <div class="flex items-end space-x-2 sm:col-span-3">
                <button type="submit" class="btn-primary">{{ __('messages.view_statement') }}</button>
                <a href="{{ route('reports.member-statement', ['user_id' => $user->id]) }}" class="btn-secondary">{{ __('messages.reset') }}</a>
            </div>
        </form>
    </div>
</div>

<div class="card mb-6">
    <div class="card-header">
        <h3 class="card-title">{{ __('messages.contributions') }}</h3>
    </div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.date') }}</th>
                        <th>{{ __('messages.group') }}</th>
                        <th>{{ __('messages.type') }}</th>
                        <th>{{ __('messages.amount') }}</th>
                        <th>{{ __('messages.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contributions as $c)
                    <tr>
                        <td>{{ $c->transaction_date->format('d M Y') }}</td>
                        <td>{{ $c->group->name }}</td>
                        <td><x-status-badge type="info" :label="ucfirst($c->type)" /></td>
                        <td><span class="money">{{ format_currency($c->amount) }}</span></td>
                        <td><x-status-badge :type="$c->status === 'confirmed' ? 'success' : 'warning'" :label="ucfirst($c->status)" /></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <x-empty-state :title="__('messages.no_contributions')" :description="__('messages.no_contributions_period')" />
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('messages.loans') }}</h3>
    </div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.date') }}</th>
                        <th>{{ __('messages.amount') }}</th>
                        <th>{{ __('messages.total_payable') }}</th>
                        <th>{{ __('messages.paid') }}</th>
                        <th>{{ __('messages.balance') }}</th>
                        <th>{{ __('messages.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans as $l)
                    @php $paid = $l->repayments->sum('amount'); @endphp
                    <tr>
                        <td>{{ $l->created_at->format('d M Y') }}</td>
                        <td><span class="money">{{ format_currency($l->amount) }}</span></td>
                        <td><span class="money">{{ format_currency($l->total_payable) }}</span></td>
                        <td><span class="money text-success-600 dark:text-success-400">{{ number_format($paid) }}</span></td>
                        <td><span class="money {{ ($l->total_payable - $paid) > 0 ? 'text-danger-600 dark:text-danger-400' : '' }}">{{ number_format($l->total_payable - $paid) }}</span></td>
                        <td>
                            <x-status-badge :type="$l->status === 'active' ? 'success' : ($l->status === 'pending' ? 'warning' : ($l->status === 'completed' ? 'info' : 'danger'))" :label="ucfirst($l->status)" />
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <x-empty-state :title="__('messages.no_loans')" :description="__('messages.no_loans_desc')" />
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
