@extends('layouts.app')
@section('title', __('messages.dividends'))
@section('content')
<div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 class="page-title">{{ __('messages.dividends') }}</h1>
        <p class="page-subtitle">{{ __('messages.dividends_subtitle') }}</p>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <x-kpi-card :title="__('messages.available_for_distribution')" :value="format_currency($availableForDistribution)" accent="accent">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.total_distributed')" :value="format_currency($totalDistributed)" accent="success">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.pending_distribution')" :value="format_currency($pendingDistribution)" accent="warning">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.last_distribution_date')" :value="$lastDistributionDate" accent="accent">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
</div>

<div class="card mb-6">
    <div class="card-header">
        <h2 class="card-title">{{ __('messages.calculate_dividends') }}</h2>
    </div>
    <div class="card-body">
        <p class="text-sm text-primary-500 dark:text-gray-400 mb-4">{{ __('messages.dividends_calc_desc') }}</p>
        <form method="POST" action="{{ route('dividends.calculate') }}">
            @csrf
            <input type="hidden" name="group_id" value="{{ defaultGroupId() }}">
            <p class="text-sm text-primary-700 dark:text-gray-300 font-medium mb-4">{{ defaultGroup()?->name ?? __('messages.no_group') }}</p>
            <button type="submit" class="btn-primary">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                {{ __('messages.calculate_dividends') }}
            </button>
        </form>
    </div>
</div>

@if($perMember->isNotEmpty())
<div class="card mb-6">
    <div class="card-header">
        <h2 class="card-title">{{ __('messages.member_dividend_shares') }}</h2>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ __('messages.member_label') }}</th>
                    <th>{{ __('messages.distributions') }}</th>
                    <th>{{ __('messages.total_received') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($perMember as $m)
                <tr>
                    <td>{{ $m->user?->name ?? __('messages.system') }}</td>
                    <td>{{ $m->count }}</td>
                    <td class="font-medium">{{ format_currency($m->total) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h2 class="card-title">{{ __('messages.distribution_history') }}</h2>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ __('messages.shareholder') }}</th>
                    <th>{{ __('messages.shares') }}</th>
                    <th>{{ __('messages.amount') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th>{{ __('messages.paid_date') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($distributionHistory as $entry)
                <tr>
                    <td class="text-sm font-medium text-primary-900 dark:text-white">{{ $entry->user?->name ?? __('messages.system') }}</td>
                    <td class="text-sm">{{ format_currency($entry->amount) }}</td>
                    <td class="text-sm">{{ format_currency($entry->amount) }}</td>
                    <td><span class="badge badge-success">{{ __('messages.distributed') }}</span></td>
                    <td class="text-sm text-primary-500">{{ $entry->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <svg class="empty-state-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <h3 class="empty-state-title">{{ __('messages.no_dividends_yet') }}</h3>
                            <p class="empty-state-text">{{ __('messages.no_dividends_yet_desc') }}</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
