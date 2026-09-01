@extends('layouts.app')
@section('title', __('messages.social_fund_disbursements'))
@section('content')

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="__('messages.social_fund_disbursements')" :subtitle="__('messages.social_fund_disbursements_subtitle')" />
    <a href="{{ route('social-fund.disbursements.create') }}" class="btn-primary">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
        {{ __('messages.request_disbursement') }}
    </a>
</div>

<div class="stat-grid mb-6">
    <x-kpi-card :title="__('messages.social_fund_pool')" :value="format_currency($totalCollected)" accent="success">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.total_disbursed')" :value="format_currency($totalDisbursed)" accent="danger">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.available_balance')" :value="format_currency($balance)" accent="accent">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.pending_requests')" :value="$pendingRequests" accent="warning">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
</div>

<div class="card">
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ __('messages.date') }}</th>
                    <th>{{ __('messages.member_label') }}</th>
                    <th>{{ __('messages.amount') }}</th>
                    <th>{{ __('messages.purpose') }}</th>
                    <th>{{ __('messages.beneficiary') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th>{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($disbursements as $d)
                <tr>
                    <td class="text-primary-500">{{ $d->created_at->format('d M Y') }}</td>
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-full bg-accent-100 dark:bg-accent-900/30 flex items-center justify-center text-[10px] font-bold text-accent-600">
                                {{ $d->user?->initial ?? '?' }}
                            </div>
                            <span>{{ $d->user?->name ?? '—' }}</span>
                        </div>
                    </td>
                    <td class="font-medium">{{ format_currency($d->amount) }}</td>
                    <td class="max-w-[150px] truncate">{{ $d->purpose }}</td>
                    <td>{{ $d->beneficiary ?? '—' }}</td>
                    <td>
                        @php
                            $statusColors = ['pending' => 'warning', 'approved' => 'info', 'disbursed' => 'success', 'rejected' => 'danger'];
                        @endphp
                        <x-status-badge :type="$statusColors[$d->status] ?? 'warning'" :label="ucfirst($d->status)" />
                    </td>
                    <td>
                        <a href="{{ route('social-fund.disbursements.show', $d) }}" class="text-accent-600 hover:text-accent-700 text-sm font-medium">
                            {{ __('messages.view') }}
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <x-empty-state :title="__('messages.no_disbursements')" :description="__('messages.no_disbursements_desc')" />
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($disbursements->hasPages())
    <div class="px-4 py-3 border-t border-primary-100 dark:border-primary-600">
        {{ $disbursements->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection
