@extends('layouts.app')
@section('title', __('messages.my_statement'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="__('messages.my_statement')" :subtitle="__('messages.statement_subtitle')" />
    <div class="flex gap-2 shrink-0">
        <a href="{{ route('members.passbook-pdf', auth()->user()) }}" class="btn-secondary btn-sm">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            {{ __('messages.download_pdf') }}
        </a>
        <a href="{{ route('members.passbook-pdf', auth()->user()) }}" class="btn-primary btn-sm">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v4a2 2 0 002 2h12a2 2 0 002-2v-4M7 10l5 5m0 0l5-5m-5 5V4"/></svg>
            {{ __('messages.e_passbook') }}
        </a>
    </div>
</div>

<div class="stat-grid mb-6">
    <x-kpi-card :title="__('messages.total_savings')" :value="format_currency($totalSavings)" accent="success">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.social_fund')" :value="format_currency($socialFund)" accent="accent">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.active_loan_balance')" :value="format_currency($activeLoanBalance)" accent="warning">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.unpaid_fines')" :value="format_currency($unpaidFines)" accent="danger">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
</div>

<div class="card mb-6">
    <div class="card-body">
        <h3 class="card-title mb-4">{{ __('messages.contribution_history') }}</h3>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.date') }}</th>
                        <th>{{ __('messages.type') }}</th>
                        <th>{{ __('messages.amount') }}</th>
                        <th>{{ __('messages.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contributions as $c)
                    <tr>
                        <td class="text-primary-500">{{ $c->transaction_date->format('d M Y') }}</td>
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
                        <td>
                            <x-status-badge :type="$c->status === 'confirmed' ? 'success' : 'warning'" :label="ucfirst($c->status)" />
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <x-empty-state :title="__('messages.no_contributions')" :description="__('messages.no_contributions_desc')" />
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($contributions->hasPages())
        <div class="mt-4 border-t border-primary-100 dark:border-primary-600 pt-4">
            {{ $contributions->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
