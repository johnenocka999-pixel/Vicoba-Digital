@extends('layouts.app')
@section('title', __('messages.create_role'))
@section('content')
<x-page-header :title="__('messages.create_role')" :subtitle="__('messages.create_role_subtitle')" />

<div class="max-w-lg mx-auto">
    <x-form-card :title="__('messages.role_details')">
        <x-slot:body>
            <form method="POST" action="{{ route('admin.roles.store') }}" class="space-y-5">
                @csrf
                <x-input-field :label="__('messages.role_name_label')" name="name" :value="old('name')" required placeholder="{{ __('messages.placeholder_role_name') }}" />
                <div>
                    <label for="description" class="form-label">{{ __('messages.description_label') }}</label>
                    <textarea name="description" id="description" rows="2" class="form-textarea @error('description') form-input-error @enderror" placeholder="{{ __('messages.placeholder_role_description') }}">{{ old('description') }}</textarea>
                    @error('description')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div class="flex items-center gap-3">
                    <button type="submit" class="btn-primary">{{ __('messages.create_role') }}</button>
                    <a href="{{ route('admin.roles.index') }}" class="btn-secondary">{{ __('messages.cancel') }}</a>
                </div>
            </form>
        </x-slot:body>
    </x-form-card>
</div>
@endsection
