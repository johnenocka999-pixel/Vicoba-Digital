@extends('layouts.app')
@php $isMine = request('mine') || ! auth()->user()->hasRole('chairperson'); @endphp
@section('title', $isMine ? __('messages.my_savings_goals') : __('messages.savings_goals'))
@section('content')
<div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 class="page-title">{{ $isMine ? __('messages.my_savings_goals') : __('messages.savings_goals') }}</h1>
        <p class="page-subtitle">{{ $isMine ? __('messages.my_savings_goals_subtitle') : __('messages.savings_goals_subtitle') }}</p>
    </div>
    <a href="{{ route('savings-goals.create') }}" class="btn-primary shrink-0">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        {{ __('messages.new_goal') }}
    </a>
</div>

<div class="card mb-6">
    <div class="card-body">
        <form method="GET" class="flex flex-wrap gap-4">
            @if(auth()->user()->hasRole('chairperson'))
            <div class="flex rounded-lg overflow-hidden border border-primary-200 dark:border-primary-600">
                <a href="{{ route('savings-goals.index', ['mine' => 1] + request()->except('mine')) }}" class="px-4 py-2 text-sm font-medium transition {{ $isMine ? 'bg-accent-500 text-white' : 'bg-white dark:bg-primary-800 text-primary-600 dark:text-primary-300 hover:bg-primary-50 dark:hover:bg-primary-700' }}">
                    {{ __('messages.my_savings_goals') }}
                </a>
                <a href="{{ route('savings-goals.index', request()->except('mine')) }}" class="px-4 py-2 text-sm font-medium transition {{ ! $isMine ? 'bg-accent-500 text-white' : 'bg-white dark:bg-primary-800 text-primary-600 dark:text-primary-300 hover:bg-primary-50 dark:hover:bg-primary-700' }}">
                    {{ __('messages.view_all') }}
                </a>
            </div>
            @endif
            <div>
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>{{ __('messages.all_statuses') }}</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>{{ __('messages.completed') }}</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>{{ __('messages.cancelled') }}</option>
                </select>
            </div>

            <noscript><button type="submit" class="btn-primary btn-sm">{{ __('messages.filter') }}</button></noscript>
        </form>
    </div>
</div>

@forelse($goals as $goal)
<div class="card mb-4">
    <div class="card-body">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-1">
                    <h3 class="text-lg font-semibold text-primary-900 dark:text-white truncate">{{ $goal->name }}</h3>
                    <x-status-badge :type="$goal->status === 'completed' ? 'success' : ($goal->status === 'cancelled' ? 'danger' : 'info')" :label="ucfirst($goal->status)" />
                </div>
                <p class="text-sm text-primary-500">{{ $goal->group->name }} &middot; {{ $goal->user->name }}</p>
            </div>
            <div class="flex items-center gap-4 shrink-0">
                <div class="text-right">
                    <p class="text-xs text-primary-500">{{ __('messages.target') }}</p>
                    <p class="font-semibold text-primary-900 dark:text-white">{{ format_currency($goal->target_amount) }}</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-primary-500">{{ __('messages.current') }}</p>
                    <p class="font-semibold text-accent-600 dark:text-accent-400">{{ format_currency($goal->current_amount) }}</p>
                </div>
            </div>
        </div>
        <div class="mt-4">
            <div class="flex items-center justify-between mb-1.5">
                <span class="text-xs text-primary-500">{{ __('messages.progress') }}</span>
                <span class="text-xs font-medium text-primary-700 dark:text-gray-300">{{ $goal->progress() }}%</span>
            </div>
            <div class="w-full bg-primary-100 dark:bg-primary-700 rounded-full h-2.5">
                <div class="bg-accent-500 h-2.5 rounded-full transition-all duration-500" style="width: {{ $goal->progress() }}%"></div>
            </div>
        </div>
        <div class="flex items-center justify-between mt-3">
            <p class="text-xs text-primary-500">
                @if($goal->deadline)
                    {{ __('messages.deadline') }}: {{ $goal->deadline->format('d M Y') }}
                @else
                    {{ __('messages.no_deadline') }}
                @endif
            </p>
            <div class="flex gap-2">
                <a href="{{ route('savings-goals.edit', $goal) }}" class="btn-secondary btn-sm">{{ __('messages.edit') }}</a>
                <x-confirm-dialog formAction="{{ route('savings-goals.destroy', $goal) }}" method="DELETE" :title="__('messages.delete_goal')" :message="__('messages.delete_goal_confirm')" type="danger" :confirmLabel="__('messages.delete')">
                    <button type="button" class="btn-danger btn-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </x-confirm-dialog>
            </div>
        </div>
    </div>
</div>
@empty
<div class="card">
    <div class="card-body">
        <x-empty-state :title="__('messages.no_savings_goals')" :description="__('messages.no_savings_goals_desc')">
            <a href="{{ route('savings-goals.create') }}" class="btn-primary mt-4">{{ __('messages.create_savings_goal') }}</a>
        </x-empty-state>
    </div>
</div>
@endforelse

@if($goals->hasPages())
<div class="mt-6">
    {{ $goals->appends(request()->query())->links() }}
</div>
@endif
@endsection
