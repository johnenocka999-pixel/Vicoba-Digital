@extends('layouts.app')
@section('title', __('messages.create_savings_goal'))
@section('content')
<x-page-header :title="__('messages.create_savings_goal')" :subtitle="__('messages.create_savings_goal_subtitle')" />

@if($errors->any())
<x-alert-banner type="error" :messages="$errors->all()" class="mb-6" />
@endif

<div class="max-w-2xl">
    <form method="POST" action="{{ route('savings-goals.store') }}">
        @csrf
        <x-form-card :title="__('messages.goal_details')">
            <input type="hidden" name="group_id" value="{{ defaultGroupId() }}">
            <div>
                <label class="form-label">{{ __('messages.group') }}</label>
                <p class="text-primary-700 dark:text-gray-300 font-medium">{{ defaultGroup()?->name ?? __('messages.no_group') }}</p>
            </div>
            <x-input-field name="name" :label="__('messages.goal_name')" :required="true" :placeholder="__('messages.placeholder_savings_goal_name')" />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input-field name="target_amount" type="number" :label="__('messages.target_amount_tsh')" :required="true" min="1000" step="1000" :placeholder="__('messages.placeholder_target_amount')" />
                <x-input-field name="current_amount" type="number" :label="__('messages.current_amount_optional')" value="0" min="0" step="1000" :placeholder="__('messages.placeholder_current_amount')" />
            </div>
            <x-input-field name="deadline" type="date" :label="__('messages.deadline_optional')" />
        </x-form-card>

        <div class="flex items-center justify-end gap-3 mt-6">
            <a href="{{ route('savings-goals.index') }}" class="btn-secondary">{{ __('messages.cancel') }}</a>
            <button type="submit" class="btn-primary">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                {{ __('messages.save_goal') }}
            </button>
        </div>
    </form>
</div>
@endsection
