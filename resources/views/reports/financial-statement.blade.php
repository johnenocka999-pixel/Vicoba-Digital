@extends('layouts.app')
@section('title', __('messages.financial_statement'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="__('messages.financial_statement')" :subtitle="$group->name" />
    <div class="flex gap-2 shrink-0">
        <a href="{{ route('reports.index') }}" class="btn-secondary btn-sm">{{ __('messages.back') }}</a>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <x-kpi-card :title="__('messages.total_savings')" :value="format_currency($totalSavings)" accent="success" />
    <x-kpi-card :title="__('messages.social_fund')" :value="format_currency($totalSocialFund)" accent="info" />
    <x-kpi-card :title="__('messages.total_fines')" :value="format_currency($totalFines)" accent="warning" />
    <x-kpi-card :title="__('messages.total_penalties')" :value="format_currency($totalPenalties)" accent="danger" />
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ __('messages.assets') }}</h3>
        </div>
        <div class="card-body p-0">
            <div class="table-container">
                <table class="data-table">
                    <tbody>
                        <tr>
                            <td>{{ __('messages.outstanding_loans') }}</td>
                            <td class="text-right font-medium">{{ format_currency($outstandingLoans) }}</td>
                        </tr>
                        <tr>
                            <td>{{ __('messages.cash_in_hand') }}</td>
                            <td class="text-right font-medium">{{ format_currency($cashInHand) }}</td>
                        </tr>
                        <tr class="border-t-2 border-primary-300 dark:border-gray-600">
                            <td class="font-bold">{{ __('messages.total_assets') }}</td>
                            <td class="text-right font-bold text-success-600 dark:text-success-400">{{ format_currency($totalAssets) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ __('messages.liabilities') }}</h3>
        </div>
        <div class="card-body p-0">
            <div class="table-container">
                <table class="data-table">
                    <tbody>
                        <tr>
                            <td>{{ __('messages.member_savings') }}</td>
                            <td class="text-right font-medium">{{ format_currency($totalSavings) }}</td>
                        </tr>
                        <tr>
                            <td>{{ __('messages.social_fund') }}</td>
                            <td class="text-right font-medium">{{ format_currency($totalSocialFund) }}</td>
                        </tr>
                        <tr class="border-t-2 border-primary-300 dark:border-gray-600">
                            <td class="font-bold">{{ __('messages.total_liabilities') }}</td>
                            <td class="text-right font-bold text-danger-600 dark:text-danger-400">{{ format_currency($totalSavings + $totalSocialFund) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('messages.group_summary') }}</h3>
    </div>
    <div class="card-body">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-center">
            <div>
                <p class="text-sm text-primary-500 dark:text-gray-400">{{ __('messages.members') }}</p>
                <p class="text-2xl font-bold text-primary-900 dark:text-gray-100">{{ $memberCount }}</p>
            </div>
            <div>
                <p class="text-sm text-primary-500 dark:text-gray-400">{{ __('messages.equity') }}</p>
                <p class="text-2xl font-bold text-success-600 dark:text-success-400">{{ format_currency($totalAssets - $totalSavings - $totalSocialFund) }}</p>
            </div>
            <div>
                <p class="text-sm text-primary-500 dark:text-gray-400">{{ __('messages.savings_per_member') }}</p>
                <p class="text-2xl font-bold text-accent-600 dark:text-accent-400">{{ $memberCount > 0 ? format_currency($totalSavings / $memberCount) : '—' }}</p>
            </div>
        </div>
    </div>
</div>

<div class="mt-4 text-xs text-primary-500 dark:text-gray-500 text-right">
    {{ __('messages.generated') }} {{ now()->format('d M Y H:i:s') }}
</div>
@endsection
