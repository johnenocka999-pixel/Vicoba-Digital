@extends('layouts.app')
@section('title', __('messages.members_label'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="__('messages.members_label')" :subtitle="__('messages.members_subtitle')" />
    @if(auth()->user()->hasRole('chairperson'))
    <a href="{{ route('admin.users.create') }}" class="btn-primary">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
        {{ __('messages.add_member') }}
    </a>
    @elseif(auth()->user()->hasRole('secretary'))
    <a href="{{ route('secretary.users.create') }}" class="btn-primary">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
        {{ __('messages.add_member') }}
    </a>
    @endif
</div>

@php
    $groupId = defaultGroupId();
    $totalMembers = \App\Models\GroupMember::where('group_id', $groupId)->where('status', 'active')->count();
    $activeMembers = \App\Models\GroupMember::where('group_id', $groupId)->where('status', 'active')->count();
    $membersWithLoans = \App\Models\GroupMember::where('group_id', $groupId)->where('status', 'active')->whereHas('user.loans', fn($q) => $q->whereIn('status', ['active', 'approved']))->count();
@endphp

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
    <x-kpi-card :title="__('messages.total_members_label')" :value="$totalMembers" accent="accent">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.active_members')" :value="$activeMembers" accent="success">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.members_with_loans')" :value="$membersWithLoans" accent="warning">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
</div>

<div class="card mb-6">
    <div class="card-body">
        <form method="GET" class="toolbar">
            <div class="flex flex-col sm:flex-row gap-3 flex-1">
                <div class="flex-1 min-w-[200px]">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-input" placeholder="{{ __('messages.search_member_placeholder') }}">
                </div>
                <div class="w-full sm:w-40">
                    <select name="status" class="form-select">
                        <option value="">{{ __('messages.all_status') }}</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
                    </select>
                </div>

            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-primary">{{ __('messages.filter') }}</button>
                <a href="{{ route('members.index') }}" class="btn-secondary">{{ __('messages.reset') }}</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ __('messages.member_label') }}</th>
                    <th>{{ __('messages.email') }}</th>
                    <th>{{ __('messages.phone') }}</th>
                    <th>{{ __('messages.role') }}</th>
                    <th>{{ __('messages.group') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th>{{ __('messages.member_since') }}</th>
                    <th>{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                <tr>
                    <td>
                        <div class="flex items-center gap-2">
                            <span class="avatar bg-accent-100 dark:bg-accent-900/30 text-accent-600 dark:text-accent-400 font-semibold">
                                {{ $member->initial }}
                            </span>
                            <span class="font-medium text-primary-900 dark:text-gray-100">{{ $member->name }}</span>
                        </div>
                    </td>
                    <td class="text-primary-500">{{ $member->email ?? '—' }}</td>
                    <td>{{ $member->phone ?? '—' }}</td>
                    <td>
                        @php $role = $member->roles->first(); @endphp
                        @if($role)
                        <x-status-badge type="info" :label="ucfirst($role->name)" />
                        @else
                        <span class="text-primary-500">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="text-primary-500 dark:text-gray-400">{{ defaultGroup()?->name ?? __('messages.no_group') }}</span>
                    </td>
                    <td>
                        @php
                            $isActive = $member->groupMembers->contains(fn($gm) => $gm->status === 'active');
                        @endphp
                        <x-status-badge :type="$isActive ? 'success' : 'danger'" :label="$isActive ? __('messages.active') : __('messages.inactive')" />
                    </td>
                    <td class="text-primary-500">{{ $member->created_at->format('d M Y') }}</td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('members.show', $member) }}" class="btn-secondary btn-sm">{{ __('messages.view') }}</a>
                            @if(auth()->user()->hasRole('chairperson'))
                            <a href="{{ route('admin.users.edit', $member) }}" class="btn-secondary btn-sm" title="{{ __('messages.edit') }}">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <x-empty-state :title="__('messages.no_members_found')" :description="__('messages.no_members_desc')" />
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($members->hasPages())
    <div class="card-body border-t border-primary-100 dark:border-primary-600">
        {{ $members->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection
