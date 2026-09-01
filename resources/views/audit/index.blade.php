@extends('layouts.app')
@section('title', __('messages.audit_logs'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <x-page-header
        :title="__('messages.audit_logs')"
        :subtitle="__('messages.audit_subtitle')"
    />
    @if(auth()->user()->hasRole('chairperson'))
    <a href="{{ route('audit.export') }}?{{ http_build_query(request()->query()) }}" class="btn-secondary shrink-0">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        {{ __('messages.export_csv') }}
    </a>
    @endif
</div>

<div class="card mb-6">
    <div class="card-body">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="form-label">{{ __('messages.user_label') }}</label>
                <input type="text" name="user_search" value="{{ request('user_search') }}" class="form-input" placeholder="{{ __('messages.search_user_placeholder') }}">
            </div>
            <div>
                <label class="form-label">{{ __('messages.action_type_label') }}</label>
                <select name="action_type" class="form-select">
                    <option value="">{{ __('messages.all_actions') }}</option>
                    @foreach($actionTypes as $type)
                    <option value="{{ $type }}" {{ request('action_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">{{ __('messages.from_label') }}</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">{{ __('messages.to_label') }}</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-input">
            </div>
            <div class="flex items-end space-x-2 lg:col-span-4">
                <button type="submit" class="btn-primary">{{ __('messages.filter') }}</button>
                <a href="{{ route('audit.index') }}" class="btn-secondary">{{ __('messages.reset') }}</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.timestamp_label') }}</th>
                        <th>{{ __('messages.user_label') }}</th>
                        <th>{{ __('messages.action_label') }}</th>
                        <th>{{ __('messages.target_label') }}</th>
                        <th>{{ __('messages.description_label') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($auditLogs as $log)
                    <tr class="cursor-pointer" onclick="window.location='{{ route('audit.show', $log) }}'">
                        <td class="text-primary-500 dark:text-gray-400 text-xs">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                        <td>
                            <div class="flex items-center space-x-2">
                                <div class="w-7 h-7 rounded-full bg-accent-100 dark:bg-accent-900/50 flex items-center justify-center text-xs font-semibold text-accent-700 dark:text-accent-300 shrink-0">
                                    {{ strtoupper(substr($log->user->name ?? 'S', 0, 1)) }}
                                </div>
                                <span>{{ $log->user->name ?? __('messages.system_label') }}</span>
                            </div>
                        </td>
                        <td><x-status-badge type="info" :label="$log->action_type" /></td>
                        <td>
                            <span class="text-xs font-mono bg-primary-100 dark:bg-primary-700 px-2 py-0.5 rounded">{{ $log->model_type }}#{{ $log->model_id }}</span>
                        </td>
                        <td class="max-w-[300px] truncate text-primary-500 dark:text-gray-400" title="{{ $log->description }}">{{ $log->description }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <x-empty-state :title="__('messages.no_audit_logs')" :description="__('messages.no_audit_logs_desc')" />
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($auditLogs->hasPages())
    <div class="px-5 py-4 border-t border-primary-100 dark:border-primary-600">
        {{ $auditLogs->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection
