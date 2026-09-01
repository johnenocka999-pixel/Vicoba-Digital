@extends('layouts.app')
@section('title', __('messages.add_user'))
@section('content')
<x-page-header :title="__('messages.add_user')" :subtitle="request()->route()->getName() === 'secretary.users.create' ? __('messages.register_new_member') : __('messages.create_user_account')" />

<div class="max-w-2xl mx-auto">
    <x-form-card :title="__('messages.user_information')">
        <x-slot:body>
            @if($errors->any())
            <x-alert-banner type="danger" :title="__('messages.correct_errors')" :messages="$errors->all()" />
            @endif

            <form method="POST" action="{{ request()->route()->getName() === 'secretary.users.create' ? route('secretary.users.store') : route('admin.users.store') }}" class="space-y-5">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <x-input-field label="{{ __('messages.full_name') }}" name="name" :value="old('name')" required placeholder="{{ __('messages.placeholder_full_name') }}" />
                    <x-input-field label="{{ __('messages.email_address') }}" name="email" type="email" :value="old('email')" required placeholder="{{ __('messages.placeholder_email') }}" />
                    <x-input-field label="{{ __('messages.phone_number') }}" name="phone" :value="old('phone')" placeholder="{{ __('messages.placeholder_phone') }}" />
                    <x-input-field :label="__('messages.password')" name="password" type="password" required placeholder="{{ __('messages.placeholder_min_8_chars') }}" />
                    <x-input-field :label="__('messages.confirm_password')" name="password_confirmation" type="password" required placeholder="{{ __('messages.placeholder_repeat_password') }}" />
                    <div>
                        <label for="role_id" class="form-label">{{ __('messages.role') }}</label>
                        <select name="role_id" id="role_id" required class="form-select @error('role_id') form-input-error @enderror">
                            <option value="">{{ __('messages.select_role') }}</option>
                            @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                            @endforeach
                        </select>
                        @error('role_id')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                </div>
                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="btn-primary">{{ __('messages.create_user') }}</button>
                    <a href="{{ request()->route()->getName() === 'secretary.users.create' ? route('members.index') : route('admin.users.index') }}" class="btn-secondary">{{ __('messages.cancel') }}</a>
                </div>
            </form>
        </x-slot:body>
    </x-form-card>
</div>
@endsection
