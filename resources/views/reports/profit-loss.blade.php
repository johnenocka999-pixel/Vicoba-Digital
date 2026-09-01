@extends('layouts.app')
@section('title', __('messages.profit_loss_report'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="__('messages.profit_loss_report')" :subtitle="$group->name . ' &middot; ' . $from . ' ' . __('messages.to_label') . ' ' . $to" />
    <div class="flex gap-2 shrink-0">
        <a href="{{ route('reports.index') }}" class="btn-secondary btn-sm">{{ __('messages.back') }}</a>
    </div>
</div>

<form method="GET" action="{{ route('reports.profit-loss') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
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
        <a href="{{ route('reports.profit-loss') }}" class="btn-secondary">{{ __('messages.reset') }}</a>
    </div>
</form>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title text-success-600 dark:text-success-400">{{ __('messages.income') }}</h3>
        </div>
        <div class="card-body">
            <p class="text-3xl font-bold text-success-600 dark:text-success-400">{{ format_currency($income) }}</p>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title text-danger-600 dark:text-danger-400">{{ __('messages.expenses') }}</h3>
        </div>
        <div class="card-body">
            <p class="text-3xl font-bold text-danger-600 dark:text-danger-400">{{ format_currency($expenses) }}</p>
        </div>
    </div>
</div>

<div class="card mb-6">
    <div class="card-header">
        <h3 class="card-title">{{ __('messages.net_income') }}</h3>
    </div>
    <div class="card-body">
        <p class="text-3xl font-bold {{ $netIncome >= 0 ? 'text-success-600 dark:text-success-400' : 'text-danger-600 dark:text-danger-400' }}">
            {{ format_currency($netIncome) }}
        </p>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.item') }}</th>
                        <th class="text-right">{{ __('messages.amount') }}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="bg-success-50 dark:bg-success-900/10">
                        <td class="font-semibold">{{ __('messages.income') }}</td>
                        <td class="text-right font-semibold text-success-600 dark:text-success-400">{{ format_currency($income) }}</td>
                    </tr>
                    <tr>
                        <td class="pl-8">{{ __('messages.loans_given') }}</td>
                        <td class="text-right">{{ format_currency($loansGiven) }}</td>
                    </tr>
                    <tr>
                        <td class="pl-8">{{ __('messages.dividends_distributed') }}</td>
                        <td class="text-right">{{ format_currency($dividendsDistributed) }}</td>
                    </tr>
                    <tr>
                        <td class="pl-8">{{ __('messages.other_expenses') }}</td>
                        <td class="text-right">{{ format_currency(max(0, $expenses - $loansGiven - $dividendsDistributed)) }}</td>
                    </tr>
                    <tr class="bg-danger-50 dark:bg-danger-900/10">
                        <td class="font-semibold">{{ __('messages.total_expenses') }}</td>
                        <td class="text-right font-semibold text-danger-600 dark:text-danger-400">{{ format_currency($expenses) }}</td>
                    </tr>
                    <tr class="border-t-2 border-primary-300 dark:border-gray-600">
                        <td class="font-bold">{{ __('messages.net_income') }}</td>
                        <td class="text-right font-bold {{ $netIncome >= 0 ? 'text-success-600 dark:text-success-400' : 'text-danger-600 dark:text-danger-400' }}">
                            {{ format_currency($netIncome) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4 text-xs text-primary-500 dark:text-gray-500 text-right">
    {{ __('messages.generated') }} {{ now()->format('d M Y H:i:s') }}
</div>
@endsection
