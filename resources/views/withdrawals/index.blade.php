@extends('layouts.app')
@section('title', __('messages.withdrawals'))
@section('content')
<x-page-header :title="__('messages.withdrawals')" :subtitle="__('messages.withdrawals_subtitle')">
    <x-slot:actions>
        <a href="{{ route('withdrawals.requests.index') }}" class="btn-secondary btn-sm shrink-0">{{ __('messages.withdrawal_requests') }}</a>
        <button onclick="document.getElementById('withdrawModal').classList.remove('hidden')" class="btn-primary shrink-0">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            {{ __('messages.request_withdrawal') }}
        </button>
    </x-slot:actions>
</x-page-header>

<x-section-block :title="__('messages.your_financial_snapshot')" :subtitle="__('messages.financial_snapshot_subtitle')">
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <x-kpi-card title="{{ __('messages.available_balance') }}" value="{{ format_currency($netAvailable) }}" accent="accent" icon='<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' />
    <x-kpi-card title="{{ __('messages.pending_withdrawals') }}" value="{{ $pendingCount }}" accent="warning" icon='<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' />
    <x-kpi-card title="{{ __('messages.approved_withdrawals') }}" value="{{ $approvedCount }}" accent="success" icon='<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' />
    <x-kpi-card title="{{ __('messages.total_withdrawn') }}" value="{{ format_currency($totalWithdrawn) }}" accent="danger" icon='<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg>' />
</div>
</x-section-block>

<x-section-block :title="__('messages.withdrawal_history')" :subtitle="__('messages.withdrawal_history_subtitle')">
<div class="card">
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ __('messages.ref') }}</th>
                    <th>{{ __('messages.amount') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th>{{ __('messages.requested_date') }}</th>
                    <th>{{ __('messages.processed_date') }}</th>
                    <th>{{ __('messages.notes_label') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($withdrawals as $w)
                <tr>
                    <td class="font-medium">#{{ $w->id }}</td>
                    <td class="font-medium">{{ format_currency($w->amount) }}</td>
                    <td><x-status-badge type="success" :label="__('messages.completed')" /></td>
                    <td class="text-primary-500">{{ $w->created_at->format('d M Y') }}</td>
                    <td class="text-primary-500">{{ $w->created_at->format('d M Y') }}</td>
                    <td class="max-w-[200px] truncate text-primary-500">{{ $w->description ?? '—' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <x-empty-state :title="__('messages.no_withdrawal_requests')" :message="__('messages.no_withdrawal_requests_desc')">
                            <button onclick="document.getElementById('withdrawModal').classList.remove('hidden')" class="btn-primary mt-4">{{ __('messages.request_withdrawal') }}</button>
                        </x-empty-state>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</x-section-block>

<div id="withdrawModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden" onclick="if(event.target===this)this.classList.add('hidden')">
    <div class="card w-full max-w-md mx-4" onclick="event.stopPropagation()">
        <div class="card-header flex justify-between items-center">
            <h3 class="card-title">{{ __('messages.request_withdrawal') }}</h3>
            <button type="button" onclick="document.getElementById('withdrawModal').classList.add('hidden')" class="text-navy-400 hover:text-navy-600 dark:text-gray-400 dark:hover:text-gray-200 text-2xl leading-none">&times;</button>
        </div>
        <form method="POST" action="{{ route('withdrawals.process') }}" id="withdraw-form">
            @csrf
            <div class="card-body space-y-4">
                <input type="hidden" name="group_id" value="{{ defaultGroupId() }}">
                <div>
                    <label class="form-label">{{ __('messages.group') }}</label>
                    <p class="text-primary-700 dark:text-gray-300 font-medium">{{ defaultGroup()?->name ?? __('messages.no_group') }}</p>
                </div>
                <div class="p-4 bg-warning-50 dark:bg-warning-900/20 rounded-xl border border-warning-200 dark:border-warning-800">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-warning-600 dark:text-warning-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                        <div>
                            <p class="text-sm font-medium text-warning-700 dark:text-warning-300">{{ __('messages.important') }}</p>
                            <p class="text-xs text-warning-600 dark:text-warning-400 mt-1">{{ __('messages.withdraw_warning') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-header border-t border-navy-100 dark:border-navy-600 flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('withdrawModal').classList.add('hidden')" class="btn-secondary">{{ __('messages.cancel') }}</button>
                <x-confirm-dialog target="withdraw-form" :title="__('messages.confirm_withdrawal')" :message="__('messages.confirm_withdrawal_msg')" type="danger" :confirmLabel="__('messages.process_withdrawal')">
                    <button type="button" class="btn-danger" onclick="document.getElementById('withdrawModal').classList.add('hidden')">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        {{ __('messages.process_withdrawal') }}
                    </button>
                </x-confirm-dialog>
            </div>
        </form>
    </div>
</div>
@endsection
