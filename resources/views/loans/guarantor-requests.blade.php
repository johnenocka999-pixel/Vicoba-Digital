@extends('layouts.app')
@section('title', __('messages.my_guarantor_requests'))
@section('content')
<x-page-header :title="__('messages.my_guarantor_requests')" :subtitle="__('messages.my_guarantor_requests_desc')" />

@if($pendingRequests->count() > 0)
<div class="card mb-6 border-warning-200 dark:border-warning-700">
    <div class="card-header bg-warning-50/50 dark:bg-warning-900/20">
        <div class="flex items-center gap-2">
            <div class="p-2 rounded-lg bg-warning-100 dark:bg-warning-800">
                <svg class="w-5 h-5 text-warning-600 dark:text-warning-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            </div>
            <div>
                <h3 class="card-title">{{ __('messages.pending_requests') }}</h3>
                <p class="card-subtitle">{{ __('messages.pending_guarantor_requests_desc') }}</p>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ __('messages.borrower') }}</th>
                    <th>{{ __('messages.loan_amount') }}</th>
                    <th>{{ __('messages.total_payable') }}</th>
                    <th>{{ __('messages.purpose') }}</th>
                    <th>{{ __('messages.other_guarantors') }}</th>
                    <th>{{ __('messages.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingRequests as $guarantor)
                <tr>
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="avatar avatar-sm">{{ strtoupper(substr($guarantor->loan->user->name, 0, 2)) }}</div>
                            <span class="font-medium">{{ $guarantor->loan->user->name }}</span>
                        </div>
                    </td>
                    <td class="font-semibold">{{ format_currency($guarantor->loan->amount) }}</td>
                    <td>{{ format_currency($guarantor->loan->total_payable) }}</td>
                    <td class="text-primary-500 max-w-[200px] truncate">{{ $guarantor->loan->purpose }}</td>
                    <td>
                        @php
                            $otherGuarantors = $guarantor->loan->guarantors->where('id', '!=', $guarantor->id);
                        @endphp
                        @if($otherGuarantors->count() > 0)
                            <div class="flex flex-wrap gap-1">
                                @foreach($otherGuarantors as $other)
                                    <span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full {{ $other->status === 'approved' ? 'bg-success-100 text-success-700 dark:bg-success-900/30 dark:text-success-400' : ($other->status === 'rejected' ? 'bg-danger-100 text-danger-700 dark:bg-danger-900/30 dark:text-danger-400' : 'bg-warning-100 text-warning-700 dark:bg-warning-900/30 dark:text-warning-400') }}">
                                        {{ Str::limit($other->user->name, 12) }}
                                        @if($other->status === 'approved')
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        @elseif($other->status === 'rejected')
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        @endif
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <span class="text-xs text-primary-400">-</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex items-center gap-2">
                            <form method="POST" action="{{ route('loans.guarantors.respond', [$guarantor->loan, $guarantor]) }}" class="flex gap-1">
                                @csrf
                                @method('PATCH')
                                <button type="submit" name="status" value="approved" data-no-loader class="btn-sm btn-success">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    {{ __('messages.approve') }}
                                </button>
                                <button type="submit" name="status" value="rejected" data-no-loader class="btn-sm btn-danger">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    {{ __('messages.reject') }}
                                </button>
                            </form>
                            <a href="{{ route('loans.show', $guarantor->loan) }}" class="btn-sm btn-secondary" title="{{ __('messages.view_loan_details') }}">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
<div class="card mb-6">
    <div class="card-body">
        <x-empty-state
            :title="__('messages.no_pending_guarantor_requests')"
            :description="__('messages.no_pending_guarantor_requests_desc')"
        />
    </div>
</div>
@endif

@if($pastRequests->count() > 0)
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('messages.past_guarantor_requests') }}</h3>
        <p class="card-subtitle">{{ __('messages.past_guarantor_requests_desc') }}</p>
    </div>
    <div class="card-body p-0">
        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ __('messages.borrower') }}</th>
                    <th>{{ __('messages.loan_amount') }}</th>
                    <th>{{ __('messages.guarantor_status') }}</th>
                    <th>{{ __('messages.responded_at') }}</th>
                    <th>{{ __('messages.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pastRequests as $guarantor)
                <tr>
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="avatar avatar-sm">{{ strtoupper(substr($guarantor->loan->user->name, 0, 2)) }}</div>
                            <span class="font-medium">{{ $guarantor->loan->user->name }}</span>
                        </div>
                    </td>
                    <td>{{ format_currency($guarantor->loan->amount) }}</td>
                    <td>
                        <x-status-badge
                            :type="$guarantor->status === 'approved' ? 'success' : 'danger'"
                            :label="ucfirst($guarantor->status)"
                        />
                    </td>
                    <td class="text-primary-500">{{ $guarantor->responded_at?->diffForHumans() ?? '-' }}</td>
                    <td>
                        <a href="{{ route('loans.show', $guarantor->loan) }}" class="btn-sm btn-secondary">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            {{ __('messages.view') }}
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
