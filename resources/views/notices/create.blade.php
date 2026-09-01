@extends('layouts.app')
@section('title', __('messages.create_notice'))
@section('content')
<div class="max-w-2xl mx-auto">
    <a href="{{ route('notices.index') }}" class="btn-secondary btn-sm mb-4">&larr; {{ __('messages.back_to_notices') }}</a>
    <x-page-header :title="__('messages.create_notice')" :subtitle="__('messages.create_notice_subtitle')" />

    <form method="POST" action="{{ route('notices.store') }}">
        @csrf
        <x-form-card>
            <x-input-field name="title" :label="__('messages.title_label')" :required="true" maxlength="255" :placeholder="__('messages.placeholder_notice_title')" />
            <x-input-field name="content" type="textarea" :label="__('messages.content_label')" :required="true" rows="8" :placeholder="__('messages.placeholder_notice_content')" />
            <x-input-field name="priority" type="select" :label="__('messages.priority')">
                <option value="normal" {{ old('priority') === 'normal' ? 'selected' : '' }}>{{ __('messages.normal') }}</option>
                <option value="important" {{ old('priority') === 'important' ? 'selected' : '' }}>{{ __('messages.important') }}</option>
                <option value="urgent" {{ old('priority') === 'urgent' ? 'selected' : '' }}>{{ __('messages.urgent') }}</option>
            </x-input-field>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="publish" id="publish" value="1" {{ old('publish') ? 'checked' : '' }} class="form-checkbox">
                <label for="publish" class="text-sm text-primary-700 dark:text-primary-300">{{ __('messages.publish_immediately') }}</label>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('notices.index') }}" class="btn-secondary">{{ __('messages.cancel') }}</a>
                <button type="submit" class="btn-primary">{{ __('messages.create') }}</button>
            </div>
        </x-form-card>
    </form>
</div>
@endsection
