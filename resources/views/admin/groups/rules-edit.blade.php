@extends('layouts.app')
@section('title', __('messages.edit_rules'))
@section('content')
<div class="mb-6">
    <a href="{{ route('admin.groups.rules') }}" class="text-sm font-medium text-accent-600 hover:text-accent-700 dark:text-accent-400 dark:hover:text-accent-300 flex items-center space-x-1 mb-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        <span>{{ __('messages.back_to_rules') }}</span>
    </a>
    <x-page-header :title="__('messages.edit_rules')" :subtitle="__('messages.edit_rules_subtitle')" />
</div>

@if($errors->any())
<x-alert-banner type="danger" :title="__('messages.error')" :messages="$errors->all()" />
@endif

<div class="max-w-3xl">
    <x-form-card :title="__('messages.group_rules')">
        <x-slot:body>
            <form method="POST" action="{{ route('admin.groups.rules.update') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="form-label">{{ __('messages.rules_instructions') }}</label>
                        <textarea name="rules" rows="15" class="form-input font-mono text-sm">{{ old('rules', $group->rules) }}</textarea>
                        <p class="mt-2 text-xs text-primary-500">{{ __('messages.rules_instructions_desc') }}</p>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 mt-8 pt-5 border-t border-primary-100 dark:border-primary-600">
                    <a href="{{ route('admin.groups.rules') }}" class="btn-secondary">{{ __('messages.cancel') }}</a>
                    <button type="submit" class="btn-primary">{{ __('messages.save_rules') }}</button>
                </div>
            </form>
        </x-slot:body>
    </x-form-card>
</div>
@endsection
