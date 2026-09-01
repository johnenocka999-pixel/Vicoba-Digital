@extends('layouts.app')
@php $isMine = request('mine'); @endphp
@section('title', $isMine ? __('messages.my_contributions') : __('messages.contributions'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <x-page-header :title="$isMine ? __('messages.my_contributions') : __('messages.contributions')" :subtitle="$isMine ? __('messages.my_contributions_subtitle') : __('messages.contributions_subtitle')" />
    @if(auth()->user()->hasRole('treasurer') && ! request('mine'))
    <div class="flex gap-2">
        <a href="{{ route('contributions.bulk.create') }}" class="btn-secondary btn-sm">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
            {{ __('messages.bulk_entry') }}
        </a>
        <a href="{{ route('contributions.create') }}" class="btn-primary btn-sm">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            {{ __('messages.record_contribution') }}
        </a>
    </div>
    @endif
</div>

@isset($summary)
<div class="stat-grid">
    <x-kpi-card :title="__('messages.contributions_this_week')" :value="format_currency($summary['contributionsThisWeek'] ?? 0)" accent="accent">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.contributions_this_month')" :value="format_currency($summary['contributionsThisMonth'] ?? 0)" accent="success">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    @if(auth()->user()->hasRole('treasurer') && !$isMine)
    <x-kpi-card :title="__('messages.members_paid_this_week')" :value="number_format($summary['membersPaidThisWeek'] ?? 0)" accent="info">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.members_not_yet_paid')" :value="number_format($summary['membersNotYetPaid'] ?? 0)" accent="warning">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    @endif
</div>
@endisset

<div class="card mb-6">
    <div class="card-body">
        <form method="GET" class="toolbar">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 w-full">
                <div>
                    <label class="form-label" for="date_from">{{ __('messages.date_from') }}</label>
                    <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" class="form-input">
                </div>
                <div>
                    <label class="form-label" for="date_to">{{ __('messages.date_to') }}</label>
                    <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}" class="form-input">
                </div>
                <div>
                    <label class="form-label" for="search">{{ __('messages.search_member') }}</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" class="form-input" placeholder="{{ __('messages.placeholder_name_or_email') }}">
                </div>
                <div>
                    <label class="form-label" for="status">{{ __('messages.status_label') }}</label>
                    <select name="status" id="status" class="form-input">
                        <option value="">{{ __('messages.all_statuses') }}</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>{{ __('messages.pending_label') }}</option>
                        <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>{{ __('messages.confirmed') }}</option>
                        <option value="partial" {{ request('status') === 'partial' ? 'selected' : '' }}>{{ __('messages.partial') }}</option>
                    </select>
                </div>
            </div>
            <div class="flex items-end gap-2 sm:shrink-0">
                <button type="submit" class="btn-primary btn-sm">{{ __('messages.filter') }}</button>
                <a href="{{ route('contributions.index') }}" class="btn-secondary btn-sm">{{ __('messages.reset') }}</a>
                <a href="{{ route('contributions.export') }}" class="btn-secondary btn-sm">{{ __('messages.csv_label') }}</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ __('messages.ref') }}</th>
                    <th>{{ __('messages.member_label') }}</th>
                    <th>{{ __('messages.type') }}</th>
                    <th>{{ __('messages.amount') }}</th>
                    <th>{{ __('messages.payment_date') }}</th>
                    <th>{{ __('messages.status_label') }}</th>
                    <th>{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contributions as $c)
                <tr>
                    <td class="font-mono text-xs text-primary-500">#{{ $c->id }}</td>
                    <td>
                        <div class="flex items-center gap-2">
                            <span class="avatar bg-accent-100 dark:bg-accent-900/40 text-accent-600 dark:text-accent-400 font-semibold">
                                {{ strtoupper(substr($c->user->name, 0, 2)) }}
                            </span>
                            <div>
                                <p class="text-sm font-medium text-primary-900 dark:text-gray-100">{{ $c->user->name }}</p>
                            </div>
                        </div>
                    </td>
                    <td>
                        @switch($c->type)
                            @case('weekly')
                                <x-status-badge type="info" :label="__('messages.weekly')" />
                                @break
                            @case('social_fund')
                                <x-status-badge type="success" :label="__('messages.social_fund')" />
                                @break
                            @case('penalty')
                                <x-status-badge type="danger" :label="__('messages.penalty')" />
                                @break
                            @default
                                <x-status-badge type="neutral" :label="ucfirst($c->type)" />
                        @endswitch
                    </td>
                    <td class="font-medium">{{ format_currency($c->amount) }}</td>
                    <td class="text-primary-500">{{ $c->transaction_date->format('d M Y') }}</td>
                    <td>
                        @switch($c->status)
                            @case('confirmed')
                                <x-status-badge type="success" :label="__('messages.confirmed')" />
                                @break
                            @case('pending')
                                <x-status-badge type="warning" :label="__('messages.pending_label')" />
                                @break
                            @case('partial')
                                <x-status-badge type="info" :label="__('messages.partial')" />
                                @break
                            @default
                                <x-status-badge type="neutral" :label="ucfirst($c->status)" />
                        @endswitch
                    </td>
                    <td>
                        <a href="{{ route('contributions.show', $c) }}" class="btn-secondary btn-sm">{{ __('messages.view') }}</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <x-empty-state :title="__('messages.no_contributions_yet')" :description="__('messages.no_contributions_desc')">
    @if(auth()->user()->hasRole('treasurer') && ! request('mine'))
                            <a href="{{ route('contributions.create') }}" class="btn-primary mt-4">{{ __('messages.record_contribution') }}</a>
                            @endif
                        </x-empty-state>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($contributions->hasPages())
    <div class="card-body border-t border-primary-100 dark:border-primary-600">
        {{ $contributions->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection
