@extends('layouts.app')
@section('title', $group->name)
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="$group->name" :subtitle="$group->description ?? __('messages.no_description_provided')" />
    <a href="{{ route('admin.groups.edit', $group) }}" class="btn-secondary">{{ __('messages.edit_group') }}</a>
</div>

<div class="stat-grid">
    <x-kpi-card :title="__('messages.min_contribution_label')" :value="format_currency($group->contribution_minimum)" accent="accent" />
    <x-kpi-card :title="__('messages.social_fund')" :value="format_currency($group->social_fund_amount)" accent="success" />
    <x-kpi-card :title="__('messages.interest_rate_label')" :value="$group->interest_rate . '%'" accent="info" />
    <x-kpi-card title="Status">
        <x-slot:value>
            <x-status-badge :type="$group->status === 'active' ? 'success' : 'neutral'" :label="ucfirst($group->status)" />
        </x-slot:value>
    </x-kpi-card>
</div>

<div class="card">
    <div class="card-header">
        <div class="flex items-center justify-between">
            <h3 class="card-title">{{ __('messages.members_label') }} ({{ $group->groupMembers->count() }})</h3>
            <button onclick="document.getElementById('addMemberModal').classList.remove('hidden')" class="btn-primary btn-sm">{{ __('messages.add_member') }}</button>
        </div>
    </div>
    <div class="card-body">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.name_label') }}</th>
                        <th>{{ __('messages.email') }}</th>
                        <th>{{ __('messages.role') }}</th>
                        <th>{{ __('messages.status_label') }}</th>
                        <th>{{ __('messages.joined_label') }}</th>
                        <th>{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($group->groupMembers as $member)
                    <tr>
                        <td>{{ $member->user->name }}</td>
                        <td>{{ $member->user->email }}</td>
                        <td><x-status-badge type="info" :label="$member->role?->name ?? __('messages.na_label')" /></td>
                        <td>
                            <x-status-badge :type="$member->status === 'active' ? 'success' : 'neutral'" :label="ucfirst($member->status)" />
                        </td>
                        <td>{{ $member->joined_at->format('d M Y') }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <x-confirm-dialog formAction="{{ route('admin.groups.members.remove', [$group, $member->user]) }}" method="DELETE" :title="__('messages.remove_member')" :message="__('messages.remove_member_confirm', ['name' => $member->user->name])" type="danger" :confirmLabel="__('messages.remove_label')">
                                    <button type="button" class="btn-danger btn-sm">{{ __('messages.remove_label') }}</button>
                                </x-confirm-dialog>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <x-empty-state :title="__('messages.no_members_yet')" :description="__('messages.no_members_yet_desc')" />
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="addMemberModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40">
    <div class="card w-full max-w-md mx-4">
        <div class="card-header flex items-center justify-between">
            <h3 class="card-title">{{ __('messages.add_member') }}</h3>
            <button onclick="document.getElementById('addMemberModal').classList.add('hidden')" class="text-primary-500 hover:text-primary-600 dark:text-gray-400 dark:hover:text-gray-200 text-xl leading-none">&times;</button>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.groups.members.add', $group) }}" class="space-y-4">
                @csrf
                <div>
                    <label for="user_id" class="form-label">{{ __('messages.select_user') }}</label>
                    <select name="user_id" id="user_id" required class="form-select">
                        <option value="">{{ __('messages.choose_user') }}</option>
                        @foreach(\App\Models\User::whereDoesntHave('groups', fn($q) => $q->where('group_id', $group->id))->get() as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="role_id" class="form-label">{{ __('messages.group_role') }}</label>
                    <select name="role_id" id="role_id" required class="form-select">
                        <option value="">{{ __('messages.choose_role') }}</option>
                        @foreach(\App\Models\Role::all() as $role)
                        <option value="{{ $role->id }}">{{ ucfirst($role->name) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="btn-primary">{{ __('messages.add_member') }}</button>
                    <button type="button" onclick="document.getElementById('addMemberModal').classList.add('hidden')" class="btn-secondary">{{ __('messages.cancel') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>


@endsection
