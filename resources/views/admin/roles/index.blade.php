@extends('layouts.app')
@section('title', __('messages.roles'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="__('messages.roles')" :subtitle="__('messages.roles_subtitle')" />
    <a href="{{ route('admin.roles.create') }}" class="btn-primary">{{ __('messages.create_role') }}</a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
    @forelse($roles as $role)
    <div class="card">
        <div class="card-body">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <x-status-badge type="info" :label="ucfirst($role->name)" />
                    <p class="text-sm text-primary-500 dark:text-gray-400 mt-1">{{ $role->description ?? __('messages.no_description') }}</p>
                </div>
                <span class="text-xs text-primary-500 dark:text-gray-500">{{ $role->users_count }} {{ trans_choice('messages.user_count', $role->users_count) }}</span>
            </div>
            <div class="flex items-center gap-2 pt-2 border-t border-primary-100 dark:border-primary-600">
                <a href="{{ route('admin.roles.edit', $role) }}" class="btn-secondary btn-sm">{{ __('messages.edit') }}</a>
                @if($role->users_count === 0)
                <x-confirm-dialog formAction="{{ route('admin.roles.destroy', $role) }}" method="DELETE" :title="__('messages.delete_role')" :message="__('messages.delete_role_confirm', ['name' => $role->name])" type="danger" :confirmLabel="__('messages.delete')">
                    <button type="button" class="btn-danger btn-sm">{{ __('messages.delete') }}</button>
                </x-confirm-dialog>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="lg:col-span-3">
        <div class="card">
            <div class="card-body">
                <x-empty-state :title="__('messages.no_roles_defined')" :description="__('messages.no_roles_desc')" />
            </div>
        </div>
    </div>
    @endforelse
</div>
@endsection
