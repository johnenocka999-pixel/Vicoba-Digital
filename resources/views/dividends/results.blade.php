@extends('layouts.app')
@section('title', __('messages.dividend_results'))
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ __('messages.dividend_results') }}</h1>
        <p class="page-subtitle">{{ $group->name }} &mdash; {{ __('messages.dividend_results_subtitle') }}</p>
    </div>
    <a href="{{ route('dividends.index') }}" class="btn-secondary">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        {{ __('messages.back_to_dividends') }}
    </a>
</div>

<x-section-block :title="__('messages.distribution_summary')" :subtitle="__('messages.distribution_summary_subtitle')">
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="kpi-card border-l-4 border-l-brand-500">
        <div class="kpi-body">
            <span class="kpi-label">{{ __('messages.total_distributed') }}</span>
            <p class="kpi-value"><span class="money">{{ format_currency($profitShare) }}</span></p>
        </div>
    </div>
    <div class="kpi-card border-l-4 border-l-success-500">
        <div class="kpi-body">
            <span class="kpi-label">{{ __('messages.number_of_recipients') }}</span>
            <p class="kpi-value">{{ count($memberShares) }}</p>
        </div>
    </div>
    <div class="kpi-card border-l-4 border-l-info-500">
        <div class="kpi-body">
            <span class="kpi-label">{{ __('messages.distribution_date') }}</span>
            <p class="kpi-value text-base">{{ now()->format('d M Y') }}</p>
        </div>
    </div>
</div>
</x-section-block>

<x-section-block :title="__('messages.member_dividend_shares')" :subtitle="__('messages.member_dividend_shares_subtitle')">
<div class="card">
    <div class="card-header">
        <h2 class="card-title">{{ __('messages.member_dividend_shares') }}</h2>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ __('messages.member_label') }}</th>
                    <th>{{ __('messages.total_saved') }}</th>
                    <th>{{ __('messages.share_percent') }}</th>
                    <th>{{ __('messages.dividend_amount') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($memberShares as $ms)
                <tr>
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-brand-100 dark:bg-brand-900/40 flex items-center justify-center text-xs font-bold text-brand-600 dark:text-brand-400 shrink-0">
                                {{ strtoupper(substr($ms['user']->name, 0, 2)) }}
                            </div>
                            <span class="font-medium text-navy-900 dark:text-white">{{ $ms['user']->name }}</span>
                        </div>
                    </td>
                    <td><span class="money">{{ format_currency($ms['saved']) }}</span></td>
                    <td>{{ $ms['share_percent'] }}%</td>
                    <td class="font-semibold text-success-600 dark:text-success-400"><span class="money">{{ format_currency($ms['dividend']) }}</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <svg class="empty-state-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <h3 class="empty-state-title">{{ __('messages.no_members_to_distribute') }}</h3>
                            <p class="empty-state-text">{{ __('messages.no_members_to_distribute_desc') }}</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-body border-t border-navy-100 dark:border-navy-600">
        <form method="POST" action="{{ route('dividends.distribute') }}" id="dividend-form">
            @csrf
            <input type="hidden" name="group_id" value="{{ $group->id }}">
            <div class="flex items-center justify-between">
                <p class="text-sm text-navy-500 dark:text-gray-400">
                    <span class="font-semibold text-navy-700 dark:text-gray-200">{{ __('messages.total_label') }}:</span>
                    <span class="money font-bold text-brand-600 dark:text-brand-400">{{ format_currency($profitShare) }}</span>
                    {{ __('messages.to_be_distributed_to', ['count' => count($memberShares)]) }}
                </p>
                <x-confirm-dialog target="dividend-form" :title="__('messages.distribute_dividends')" :message="__('messages.distribute_dividends_confirm', ['amount' => format_currency($profitShare)])" type="warning" :confirmLabel="__('messages.distribute')">
                    <button type="button" class="btn-success">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ __('messages.distribute') }} {{ format_currency($profitShare) }}
                    </button>
                </x-confirm-dialog>
            </div>
        </form>
    </div>
</div>
</x-section-block>
@endsection
