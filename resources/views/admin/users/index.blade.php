@extends('layouts.app')
@section('title', __('messages.users'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="__('messages.users')" :subtitle="__('messages.users_subtitle')" />
    <a href="{{ route('admin.users.create') }}" class="btn-primary">{{ __('messages.add_user') }}</a>
</div>

<div class="stat-grid">
    <x-kpi-card :title="__('messages.total_users_label')" :value="\App\Models\User::count()" accent="accent" />
    <x-kpi-card :title="__('messages.active_users_label')" :value="\App\Models\User::where('is_active', true)->count()" accent="success" />
    <x-kpi-card :title="__('messages.admins_label')" :value="\App\Models\User::whereHas('roles', fn($q) => $q->where('name', 'admin'))->count()" accent="accent" />
    <x-kpi-card :title="__('messages.groups_label')" :value="\App\Models\Group::count()" accent="warning" />
</div>

<div class="card">
    <div class="card-body">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.name_label') }}</th>
                        <th>{{ __('messages.email') }}</th>
                        <th>{{ __('messages.phone') }}</th>
                        <th>{{ __('messages.roles_label') }}</th>
                        <th>{{ __('messages.status_label') }}</th>
                        <th>{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? __('messages.na_label') }}</td>
                        <td>
                            @foreach($user->roles as $role)
                            <x-status-badge type="info" :label="ucfirst($role->name)" />
                            @endforeach
                        </td>
                        <td>
                            <x-status-badge :type="$user->is_active ? 'success' : 'neutral'" :label="$user->is_active ? __('messages.active') : __('messages.inactive')" />
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn-secondary btn-sm">{{ __('messages.edit') }}</a>
                                @if($user->is_active)
                                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="inline" id="deactivate-user-{{ $user->id }}">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="name" value="{{ $user->name }}">
                                    <input type="hidden" name="email" value="{{ $user->email }}">
                                    <input type="hidden" name="phone" value="{{ $user->phone }}">
                                    <input type="hidden" name="role_id" value="{{ $user->roles->first()?->id }}">
                                    <input type="hidden" name="is_active" value="0">
                                    <x-confirm-dialog target="deactivate-user-{{ $user->id }}" :title="__('messages.deactivate_user')" :message="__('messages.deactivate_user_confirm', ['name' => $user->name])" type="danger" :confirmLabel="__('messages.deactivate')">
                                        <button type="button" class="btn-danger btn-sm">{{ __('messages.deactivate') }}</button>
                                    </x-confirm-dialog>
                                </form>
                                @else
                                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="inline" id="activate-user-{{ $user->id }}">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="name" value="{{ $user->name }}">
                                    <input type="hidden" name="email" value="{{ $user->email }}">
                                    <input type="hidden" name="phone" value="{{ $user->phone }}">
                                    <input type="hidden" name="role_id" value="{{ $user->roles->first()?->id }}">
                                    <input type="hidden" name="is_active" value="1">
                                    <x-confirm-dialog target="activate-user-{{ $user->id }}" :title="__('messages.activate_user')" :message="__('messages.activate_user_confirm', ['name' => $user->name])" type="info" :confirmLabel="__('messages.activate')">
                                        <button type="button" class="btn-success btn-sm">{{ __('messages.activate') }}</button>
                                    </x-confirm-dialog>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <x-empty-state :title="__('messages.no_users_found')" :description="__('messages.no_users_desc')" />
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="mt-4">{{ $users->appends(request()->query())->links() }}</div>
        @endif
    </div>
</div>
@endsection
