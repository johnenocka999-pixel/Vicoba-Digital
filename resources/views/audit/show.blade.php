@extends('layouts.app')
@section('title', __('messages.audit_log_details'))
@section('content')
<div class="max-w-3xl mx-auto">
    <div class="page-header flex items-center gap-4">
        <a href="{{ route('audit.index') }}" class="btn-ghost px-3 py-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <h1 class="page-title">{{ __('messages.audit_log_details') }}</h1>
            <p class="page-subtitle">#{{ $auditLog->id }} &middot; {{ $auditLog->created_at->format('d M Y H:i:s') }}</p>
        </div>
    </div>

    <div class="card mb-6">
        <div class="card-header">
            <h3 class="card-title">{{ __('messages.overview_label') }}</h3>
        </div>
        <div class="card-body">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="form-label">{{ __('messages.action_type_label') }}</label>
                    <p><x-status-badge type="info" :label="$auditLog->action_type" class="px-3 py-1" /></p>
                </div>
                <div>
                    <label class="form-label">{{ __('messages.user_label') }}</label>
                    <p class="text-primary-900 dark:text-gray-200 font-medium">{{ $auditLog->user->name ?? __('messages.system_label') }}</p>
                </div>
                <div>
                    <label class="form-label">{{ __('messages.target_model_label') }}</label>
                    <p class="text-primary-900 dark:text-gray-200 font-mono text-sm">{{ $auditLog->model_type }} <span class="text-primary-500 dark:text-gray-400">#{{ $auditLog->model_id }}</span></p>
                </div>
                <div>
                    <label class="form-label">{{ __('messages.timestamp_label') }}</label>
                    <p class="text-primary-900 dark:text-gray-200">{{ $auditLog->created_at->format('d M Y H:i:s') }}</p>
                </div>
                <div class="md:col-span-2">
                    <label class="form-label">{{ __('messages.description_label') }}</label>
                    <p class="text-primary-900 dark:text-gray-200 bg-primary-50 dark:bg-primary-700 rounded-xl px-4 py-3">{{ $auditLog->description }}</p>
                </div>
            </div>
        </div>
    </div>

    @if($auditLog->old_values || $auditLog->new_values)
    <div class="card mb-6">
        <div class="card-header">
            <h3 class="card-title">{{ __('messages.data_changes_label') }}</h3>
        </div>
        <div class="card-body space-y-6">
            @if($auditLog->old_values)
            <div>
                <label class="form-label text-warning-600 dark:text-warning-400">{{ __('messages.old_values_label') }}</label>
                    <pre class="mt-1 bg-primary-50 dark:bg-primary-700 p-4 rounded-xl text-xs font-mono overflow-x-auto border border-primary-200 dark:border-primary-600">{{ json_encode($auditLog->old_values, JSON_PRETTY_PRINT) }}</pre>
            </div>
            @endif
            @if($auditLog->new_values)
            <div>
                <label class="form-label text-success-600 dark:text-success-400">{{ __('messages.new_values_label') }}</label>
                    <pre class="mt-1 bg-primary-50 dark:bg-primary-700 p-4 rounded-xl text-xs font-mono overflow-x-auto border border-primary-200 dark:border-primary-600">{{ json_encode($auditLog->new_values, JSON_PRETTY_PRINT) }}</pre>
            </div>
            @endif
        </div>
    </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ __('messages.request_metadata_label') }}</h3>
        </div>
        <div class="card-body">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="form-label">{{ __('messages.ip_address_label') }}</label>
                    <p class="text-primary-900 dark:text-gray-200 font-mono text-sm">{{ $auditLog->ip_address ?? __('messages.na_label') }}</p>
                </div>
                <div>
                    <label class="form-label">{{ __('messages.user_agent_label') }}</label>
                    <p class="text-primary-900 dark:text-gray-200 text-xs truncate" title="{{ $auditLog->user_agent }}">{{ $auditLog->user_agent ?? __('messages.na_label') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
