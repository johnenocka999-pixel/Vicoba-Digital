@extends('layouts.app')
@section('title', 'Contribution #' . $contribution->id)
@section('content')
<div class="flex items-center justify-between mb-6">
    <x-page-header :title="__('messages.contribution_ref', ['id' => $contribution->id])" :subtitle="__('messages.contribution_details')" />
    <a href="{{ route('contributions.index') }}" class="btn-secondary btn-sm">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        {{ __('messages.back_to_list') }}
    </a>
</div>

<div class="max-w-3xl mx-auto">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ __('messages.contribution_information') }}</h3>
        </div>
        <div class="card-body">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="form-label">{{ __('messages.reference_label') }}</label>
                    <p class="font-mono text-sm text-primary-900 dark:text-primary-100">#{{ $contribution->id }}</p>
                </div>
                <div>
                    <label class="form-label">{{ __('messages.status_label') }}</label>
                    <div class="mt-1">
                        @switch($contribution->status)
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
                                <x-status-badge type="neutral" :label="ucfirst($contribution->status)" />
                        @endswitch
                    </div>
                </div>
                <div>
                    <label class="form-label">{{ __('messages.member_label') }}</label>
                    <div class="flex items-center gap-2 mt-1">
                        <div class="w-9 h-9 rounded-full bg-accent-100 dark:bg-accent-900/40 flex items-center justify-center text-sm font-bold text-accent-600 dark:text-accent-400 shrink-0">
                            {{ strtoupper(substr($contribution->user->name, 0, 2)) }}
                        </div>
                        <div>
                            <p class="text-sm font-medium text-primary-900 dark:text-primary-100">{{ $contribution->user->name }}</p>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="form-label">{{ __('messages.amount') }}</label>
                    <p class="text-lg font-bold text-primary-900 dark:text-white mt-1">{{ format_currency($contribution->amount) }}</p>
                </div>
                <div>
                    <label class="form-label">{{ __('messages.contribution_type') }}</label>
                    <div class="mt-1">
                        @switch($contribution->type)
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
                                <x-status-badge type="neutral" :label="ucfirst($contribution->type)" />
                        @endswitch
                    </div>
                </div>
                <div>
                    <label class="form-label">{{ __('messages.payment_date') }}</label>
                    <p class="text-sm text-primary-900 dark:text-primary-100 mt-1">{{ $contribution->transaction_date->format('l, d F Y') }}</p>
                </div>
                <div>
                    <label class="form-label">{{ __('messages.recorded_by') }}</label>
                    <p class="text-sm text-primary-900 dark:text-primary-100 mt-1">{{ $contribution->user->name }}</p>
                </div>
                <div>
                    <label class="form-label">{{ __('messages.group_label') }}</label>
                    <p class="text-sm text-primary-900 dark:text-primary-100 mt-1">{{ $contribution->group->name }}</p>
                </div>
            </div>
            @if($contribution->notes)
            <div class="mt-6 pt-6 border-t border-primary-100 dark:border-primary-600">
                <label class="form-label">{{ __('messages.notes_label') }}</label>
                <p class="text-sm text-primary-700 dark:text-primary-300 mt-1 bg-primary-50 dark:bg-primary-700 rounded-lg p-4">{{ $contribution->notes }}</p>
            </div>
            @endif
        </div>
        <div class="card-header border-t border-primary-100 dark:border-primary-600 flex items-center justify-between">
            <p class="text-xs text-primary-500">{{ __('messages.created') }} {{ $contribution->created_at->format('d M Y H:i') }}</p>
            <a href="{{ route('contributions.index') }}" class="btn-secondary btn-sm">{{ __('messages.back_to_list') }}</a>
        </div>
    </div>
</div>
@endsection
