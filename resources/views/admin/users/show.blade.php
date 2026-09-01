@extends('layouts.app')
@section('title', $user->name)
@section('content')
<x-page-header :title="$user->name" :subtitle="__('messages.user_information')" />

<div class="max-w-3xl mx-auto">
    <x-form-card>
        <x-slot:body>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-xs font-semibold text-primary-500 dark:text-gray-500 uppercase tracking-wider">{{ __('messages.full_name') }}</label>
                    <p class="mt-1 text-primary-900 dark:text-white font-medium">{{ $user->name }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-primary-500 dark:text-gray-500 uppercase tracking-wider">{{ __('messages.email') }}</label>
                    <p class="mt-1 text-primary-900 dark:text-white">{{ $user->email }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-primary-500 dark:text-gray-500 uppercase tracking-wider">{{ __('messages.phone_label') }}</label>
                    <p class="mt-1 text-primary-900 dark:text-white">{{ $user->phone ?? __('messages.na') }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-primary-500 dark:text-gray-500 uppercase tracking-wider">{{ __('messages.role_label') }}</label>
                    <p class="mt-1">{{ $user->roles->pluck('name')->implode(', ') ?: __('messages.na') }}</p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-primary-500 dark:text-gray-500 uppercase tracking-wider">{{ __('messages.status') }}</label>
                    <p class="mt-1">
                        @if($user->is_active)
                            <span class="badge badge-success">{{ __('messages.active') }}</span>
                        @else
                            <span class="badge badge-danger">{{ __('messages.inactive') }}</span>
                        @endif
                    </p>
                </div>
                <div>
                    <label class="text-xs font-semibold text-primary-500 dark:text-gray-500 uppercase tracking-wider">{{ __('messages.groups_label') }}</label>
                    <p class="mt-1 text-primary-900 dark:text-white">{{ $user->groups->pluck('name')->implode(', ') ?: __('messages.na') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3 mt-8 pt-6 border-t border-primary-200 dark:border-primary-800">
                <a href="{{ route('admin.users.edit', $user) }}" class="btn-primary">{{ __('messages.edit_user') }}</a>
                <a href="{{ route('admin.users.index') }}" class="btn-secondary">{{ __('messages.back') }}</a>
            </div>
        </x-slot:body>
    </x-form-card>
</div>
@endsection