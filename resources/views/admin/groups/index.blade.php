@extends('layouts.app')
@section('title', __('messages.group'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="__('messages.group')" :subtitle="__('messages.group_settings_subtitle')" />
    <a href="{{ route('admin.groups.edit', defaultGroupId()) }}" class="btn-primary">{{ __('messages.edit_group') }}</a>
</div>

<div class="stat-grid">
    <x-kpi-card :title="__('messages.total_members_label')" :value="\App\Models\GroupMember::count()" accent="accent" />
    <x-kpi-card :title="__('messages.total_contributions_label')" :value="format_currency(\App\Models\Contribution::sum('amount'))" accent="warning" />
    <x-kpi-card :title="__('messages.active_loans')" :value="\App\Models\Loan::whereIn('status', ['active', 'approved'])->count()" accent="danger" />
    <x-kpi-card :title="__('messages.total_fines_label')" :value="format_currency(\App\Models\Fine::sum('amount'))" accent="accent" />
</div>

<div class="card">
    <div class="card-body">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-primary-900 dark:text-white">{{ defaultGroup()?->name ?? __('messages.no_group') }}</h3>
                <p class="text-sm text-primary-500 dark:text-gray-400 mt-1">{{ defaultGroup()?->description ?? __('messages.vicoba_group') }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-medium bg-success-100 text-success-700 dark:bg-success-900/30 dark:text-success-400">
                {{ ucfirst(defaultGroup()?->status ?? 'active') }}
            </span>
        </div>
    </div>
</div>
@endsection
