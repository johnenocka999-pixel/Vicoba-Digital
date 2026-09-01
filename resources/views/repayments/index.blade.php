@extends('layouts.app')
@php $user = auth()->user(); $isMine = request('mine'); @endphp
@section('title', $isMine ? __('messages.my_repayments') : __('messages.repayments'))
@section('content')

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="$isMine ? __('messages.my_repayments') : __('messages.repayments')" :subtitle="$isMine ? __('messages.my_repayments_subtitle') : __('messages.repayment_subtitle')" />
    <div class="flex items-center gap-2">
        <a href="{{ route('repayments.export') }}" class="btn-secondary">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            {{ __('messages.download_csv') }}
        </a>
        @if(auth()->user()->hasRole('treasurer') && ! request('mine'))
        <a href="{{ route('repayments.select-loan') }}" class="btn-primary">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            {{ __('messages.record_repayment') }}
        </a>
        @endif
    </div>
</div>

<div class="stat-grid mb-6">
    <x-kpi-card :title="__('messages.total_repaid')" :value="format_currency($totalRepaid)" accent="success">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.repayments_this_month')" :value="format_currency($monthRepayments)" accent="accent">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.repayments_today')" :value="format_currency($todayRepayments)" accent="warning">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.total_transactions')" :value="$repaymentCount" accent="accent">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
        </x-slot:icon>
    </x-kpi-card>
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
                @if($user->hasRole('treasurer'))
                <div class="flex-1 min-w-[200px]">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-input" placeholder="{{ __('messages.search_member_placeholder') }}">
                </div>
                @endif
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-primary">{{ __('messages.filter') }}</button>
                <a href="{{ route('repayments.index') }}" class="btn-secondary">{{ __('messages.reset') }}</a>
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
                    <th>{{ __('messages.loan_number') }}</th>
                    <th>{{ __('messages.amount_paid') }}</th>
                    <th>{{ __('messages.notes_label') }}</th>
                    <th>{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($repayments as $r)
                <tr>
                    <td class="text-primary-500">{{ $r->payment_date->format('d M Y') }}</td>
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-full bg-accent-100 dark:bg-accent-900/30 flex items-center justify-center text-[10px] font-bold text-accent-600 dark:text-accent-400">
                                {{ strtoupper(substr($r->loan->user->name, 0, 2)) }}
                            </div>
                            <span>{{ $r->loan->user->name }}</span>
                        </div>
                    </td>
                    <td class="font-medium">#{{ $r->loan_id }}</td>
                    <td class="font-medium text-success-600 dark:text-success-400">{{ format_currency($r->amount) }}</td>
                    <td class="max-w-[200px] truncate text-primary-500">{{ $r->notes ?? '—' }}</td>
                    <td>
                        <a href="{{ route('loans.show', $r->loan_id) }}" class="btn-secondary btn-sm">{{ __('messages.view_loan') }}</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <x-empty-state :title="__('messages.no_repayments_found')" :description="__('messages.no_repayments_desc')" />
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($repayments instanceof \Illuminate\Pagination\LengthAwarePaginator && $repayments->hasPages())
    <div class="px-4 py-3 border-t border-primary-100 dark:border-primary-600">
        {{ $repayments->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection
