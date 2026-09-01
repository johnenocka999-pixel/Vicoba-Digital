@extends('layouts.app')
@section('title', __('messages.fines_report'))
@section('content')
<x-page-header :title="__('messages.fines_report')" :subtitle="__('messages.fines_report_desc')" />

@php $status = request('status', ''); @endphp

<div class="stat-grid mb-6">
    <x-kpi-card :title="__('messages.total_fines_issued')" :value="$totalIssued" accent="danger">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.total_amount')" :value="format_currency($totalAmount)" accent="danger">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.collected')" :value="format_currency($paidAmount) . ' (' . $paidCount . ')'" accent="success">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.outstanding')" :value="format_currency($pendingAmount) . ' (' . $pendingCount . ')'" accent="warning">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
</div>

<div class="card mb-6">
    <div class="card-body">
        <form method="GET" class="toolbar">
            <div class="flex flex-col sm:flex-row gap-3 flex-1">
                <input type="hidden" name="group_id" value="{{ defaultGroupId() }}">
                <div class="w-full sm:w-40">
                    <select name="status" class="form-select">
                        <option value="">{{ __('messages.all_statuses') }}</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>{{ __('messages.pending_label') }}</option>
                        <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>{{ __('messages.paid') }}</option>
                        <option value="waived" {{ request('status') === 'waived' ? 'selected' : '' }}>{{ __('messages.waived') }}</option>
                    </select>
                </div>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-primary">{{ __('messages.filter') }}</button>
                <a href="{{ route('reports.fines-report') }}" class="btn-secondary">{{ __('messages.reset') }}</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header flex items-center justify-between">
        <h2 class="card-title">{{ __('messages.fine_records') }}</h2>
        <a href="{{ route('reports.fines-report.csv', request()->query()) }}" class="btn-secondary btn-sm">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            {{ __('messages.export_csv') }}
        </a>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ __('messages.member_label') }}</th>
                    <th>{{ __('messages.type') }}</th>
                    <th>{{ __('messages.reason') }}</th>
                    <th>{{ __('messages.amount') }}</th>
                    <th>{{ __('messages.issued_date') }}</th>
                    <th>{{ __('messages.paid_date') }}</th>
                    <th>{{ __('messages.status') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($fines as $f)
                <tr>
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-full bg-accent-100 dark:bg-accent-900/30 flex items-center justify-center text-[10px] font-bold text-accent-600 dark:text-accent-400">
                                {{ strtoupper(substr($f->user->name, 0, 2)) }}
                            </div>
                            <span>{{ $f->user->name }}</span>
                        </div>
                    </td>
                    <td>{{ ucfirst($f->type) }}</td>
                    <td class="max-w-[250px] truncate" title="{{ $f->reason }}">{{ $f->reason }}</td>
                    <td class="font-medium">{{ format_currency($f->amount) }}</td>
                    <td class="text-primary-500">{{ $f->created_at->format('d M Y') }}</td>
                    <td class="text-primary-500">{{ $f->paid_at ? $f->paid_at->format('d M Y') : '—' }}</td>
                    <td>
                        <x-status-badge :type="$f->status === 'paid' ? 'success' : ($f->status === 'waived' ? 'warning' : 'danger')" :label="ucfirst($f->status)" />
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <x-empty-state :title="__('messages.no_fines_found')" :description="__('messages.no_fines_found_desc')" />
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer flex justify-between items-center">
        <span class="text-sm text-primary-500">{{ trans_choice('messages.fine_count', $totalIssued, ['count' => $totalIssued]) }}</span>
        <span class="text-sm font-medium">{{ __('messages.total_label') }}: {{ format_currency($totalAmount) }}</span>
    </div>
</div>
@endsection
