@extends('layouts.app')
@section('title', __('messages.edit_savings_goal'))
@section('content')
<x-page-header :title="__('messages.edit_savings_goal')" :subtitle="__('messages.edit_savings_goal_subtitle')" />

@if($errors->any())
<x-alert-banner type="error" :messages="$errors->all()" class="mb-6" />
@endif

<div class="max-w-2xl">
    <form method="POST" action="{{ route('savings-goals.update', $savingsGoal) }}">
        @csrf
        @method('PUT')
        <x-form-card :title="__('messages.goal_details')">
            <x-input-field name="name" :label="__('messages.goal_name')" :value="$savingsGoal->name" :required="true" :placeholder="__('messages.placeholder_savings_goal_name')" />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input-field name="target_amount" type="number" :label="__('messages.target_amount_tsh')" :value="$savingsGoal->target_amount" :required="true" min="1000" step="1000" :placeholder="__('messages.placeholder_target_amount')" />
                <x-input-field name="current_amount" type="number" :label="__('messages.current_amount_optional')" :value="$savingsGoal->current_amount" min="0" step="1000" :placeholder="__('messages.placeholder_current_amount')" />
            </div>
            <x-input-field name="deadline" type="date" :label="__('messages.deadline_optional')" :value="$savingsGoal->deadline?->format('Y-m-d')" />
            <x-input-field name="status" type="select" :label="__('messages.status')">
                <option value="active" {{ old('status', $savingsGoal->status) === 'active' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                <option value="completed" {{ old('status', $savingsGoal->status) === 'completed' ? 'selected' : '' }}>{{ __('messages.completed') }}</option>
                <option value="cancelled" {{ old('status', $savingsGoal->status) === 'cancelled' ? 'selected' : '' }}>{{ __('messages.cancelled') }}</option>
            </x-input-field>
            @if($savingsGoal->current_amount > 0)
            <div class="p-4 bg-brand-50 dark:bg-brand-900/20 rounded-xl border border-brand-200 dark:border-brand-800">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-navy-700 dark:text-gray-200">{{ __('messages.progress') }}</span>
                    <span class="text-sm font-semibold text-brand-600 dark:text-brand-400">{{ $savingsGoal->progress() }}%</span>
                </div>
                <div class="w-full bg-gray-200 dark:bg-navy-600 rounded-full h-2.5">
                    <div class="bg-brand-500 h-2.5 rounded-full transition-all" style="width: {{ $savingsGoal->progress() }}%"></div>
                </div>
                <p class="text-xs text-navy-400 dark:text-gray-400 mt-2">
                    <span class="money">{{ format_currency($savingsGoal->current_amount) }}</span> {{ __('messages.saved_of') }}
                    <span class="money">{{ format_currency($savingsGoal->target_amount) }}</span>
                </p>
            </div>
            @endif
        </x-form-card>

        <div class="flex items-center justify-end gap-3 mt-6">
            <a href="{{ route('savings-goals.index') }}" class="btn-secondary">{{ __('messages.cancel') }}</a>
            <button type="submit" class="btn-primary">{{ __('messages.update_goal') }}</button>
        </div>
    </form>
</div>
@endsection
