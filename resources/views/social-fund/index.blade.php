@extends('layouts.app')
@section('title', $isPersonal ? __('messages.my_social_fund') : __('messages.social_fund'))
@section('content')
@php $user = auth()->user(); @endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="$isPersonal ? __('messages.my_social_fund') : __('messages.social_fund')" :subtitle="$isPersonal ? __('messages.your_social_fund_total') : __('messages.social_fund_subtitle')" />
    @if(auth()->user()->hasRole('treasurer'))
    <div class="flex gap-2">
        <a href="{{ route('social-fund.export', request()->query()) }}" class="btn-secondary btn-sm">{{ __('messages.csv') }}</a>
        <a href="{{ route('contributions.create', ['type' => 'social_fund']) }}" class="btn-primary btn-sm">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            {{ __('messages.add_social_fund') }}
        </a>
    </div>
    @endif
</div>

<div class="stat-grid mb-6">
    <x-kpi-card :title="$isPersonal ? __('messages.your_social_fund_total') : __('messages.total_collected')" :value="format_currency($totalFunds)" accent="success">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="$isPersonal ? __('messages.my_contributions_this_month') : __('messages.social_fund_this_month')" :value="format_currency($thisMonth)" accent="accent">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    @if(!$isPersonal)
    <x-kpi-card :title="__('messages.contributors_this_month')" :value="$contributorsThisMonth" accent="accent">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    @endif
</div>

<div class="card mb-6">
    <div class="card-body">
        <form method="GET" class="toolbar">
            <div class="flex flex-col sm:flex-row gap-3 flex-1">

                <div class="w-full sm:w-44">
                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-input">
                </div>
                <div class="w-full sm:w-44">
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="form-input">
                </div>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-primary">{{ __('messages.filter') }}</button>
                <a href="{{ route('social-fund.index') }}" class="btn-secondary">{{ __('messages.reset') }}</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ __('messages.date') }}</th>
                    <th>{{ __('messages.member_label') }}</th>
                    <th>{{ __('messages.group') }}</th>
                    <th>{{ __('messages.amount') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th>{{ __('messages.notes_label') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($socialFunds as $c)
                <tr>
                    <td class="text-primary-500">{{ $c->transaction_date->format('d M Y') }}</td>
                    <td>
                        <div class="flex items-center gap-2">
                            <span class="avatar-sm bg-accent-100 dark:bg-accent-900/30 text-accent-600 dark:text-accent-400">
                                {{ strtoupper(substr($c->user->name, 0, 2)) }}
                            </span>
                            <span class="text-sm font-medium text-primary-900 dark:text-gray-100">{{ $c->user->name }}</span>
                        </div>
                    </td>
                    <td>{{ $c->group->name ?? '—' }}</td>
                    <td class="font-medium">{{ format_currency($c->amount) }}</td>
                    <td>
                        <x-status-badge :type="$c->status === 'confirmed' ? 'success' : 'warning'" :label="ucfirst($c->status)" />
                    </td>
                    <td class="max-w-[200px] truncate text-primary-500">{{ $c->notes ?? '—' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <x-empty-state :title="__('messages.no_social_fund_contributions')" :description="__('messages.no_social_fund_desc')" />
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($socialFunds->hasPages())
    <div class="card-body border-t border-primary-100 dark:border-primary-600">
        {{ $socialFunds->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection
