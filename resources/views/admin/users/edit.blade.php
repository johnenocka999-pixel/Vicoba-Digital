@extends('layouts.app')
@section('title', __('messages.edit_user'))
@section('content')
<x-page-header :title="__('messages.edit_user')" :subtitle="$user->name" />

<div class="max-w-2xl mx-auto">
    <x-form-card :title="__('messages.user_information')">
        <x-slot:body>
            @if($errors->any())
            <x-alert-banner type="danger" :title="__('messages.correct_errors')" :messages="$errors->all()" />
            @endif

            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-5">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <x-input-field label="{{ __('messages.full_name') }}" name="name" :value="old('name', $user->name)" required />
                    <x-input-field label="{{ __('messages.email_address') }}" name="email" type="email" :value="old('email', $user->email)" required />
                    <x-input-field label="{{ __('messages.phone_number') }}" name="phone" :value="old('phone', $user->phone)" />
                    <div>
                        <label for="password" class="form-label">{{ __('messages.new_password') }} <span class="text-primary-500 dark:text-gray-500 text-xs">({{ __('messages.leave_blank') }})</span></label>
                        <input type="password" name="password" id="password" class="form-input @error('password') form-input-error @enderror" placeholder="{{ __('messages.placeholder_leave_empty') }}">
                        @error('password')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="role_id" class="form-label">{{ __('messages.role') }}</label>
                        <select name="role_id" id="role_id" required class="form-select @error('role_id') form-input-error @enderror">
                            <option value="">{{ __('messages.select_role') }}</option>
                            @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role_id', $user->roles->first()?->id) == $role->id ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                            @endforeach
                        </select>
                        @error('role_id')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                </div>
                <div class="flex items-center gap-3 pt-2">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }} class="form-checkbox">
                        <span class="text-sm text-primary-700 dark:text-gray-300">{{ __('messages.active_account') }}</span>
                    </label>
                </div>
                <div class="flex items-center gap-3">
                    <button type="submit" class="btn-primary">{{ __('messages.update_user') }}</button>
                    <a href="{{ route('admin.users.index') }}" class="btn-secondary">{{ __('messages.cancel') }}</a>
                </div>
            </form>
        </x-slot:body>
    </x-form-card>
</div>
@endsection
