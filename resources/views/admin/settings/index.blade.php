@extends('layouts.app')
@section('title', __('messages.settings'))
@section('content')
<x-page-header :title="__('messages.settings')" :subtitle="__('messages.settings_subtitle')" />

<form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
    @csrf
    @foreach($settings as $group => $items)
    <div class="card">
        <div class="card-header">
            <h3 class="card-title capitalize">{{ $group }}</h3>
        </div>
        <div class="card-body space-y-5">
            @foreach($items as $setting)
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1">
                    <label for="setting_{{ $setting->key }}" class="form-label">{{ $setting->label ?? $setting->key }}</label>
                    @if($setting->type === 'boolean')
                    <div class="mt-1">
                        <select name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" class="form-select">
                            <option value="1" {{ $setting->value == '1' ? 'selected' : '' }}>{{ __('messages.enabled') }}</option>
                            <option value="0" {{ $setting->value == '0' ? 'selected' : '' }}>{{ __('messages.disabled') }}</option>
                        </select>
                    </div>
                    @elseif($setting->type === 'select')
                    <div class="mt-1">
                        <select name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" class="form-select">
                            <option value="weekly" {{ $setting->value == 'weekly' ? 'selected' : '' }}>{{ __('messages.weekly') }}</option>
                            <option value="biweekly" {{ $setting->value == 'biweekly' ? 'selected' : '' }}>{{ __('messages.biweekly') }}</option>
                            <option value="monthly" {{ $setting->value == 'monthly' ? 'selected' : '' }}>{{ __('messages.monthly') }}</option>
                        </select>
                    </div>
                    @else
                    <div class="mt-1">
                        <input type="{{ $setting->type === 'number' ? 'number' : 'text' }}"
                               name="settings[{{ $setting->key }}]"
                               id="setting_{{ $setting->key }}"
                               value="{{ old('settings.' . $setting->key, $setting->value) }}"
                               class="form-input"
                               {{ $setting->type === 'number' ? 'step="any"' : '' }}>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        <div class="card-header border-t border-primary-100 dark:border-primary-600">
            <div class="flex justify-end">
                <button type="submit" class="btn-primary btn-sm">{{ __('messages.save') }} {{ ucfirst($group) }}</button>
            </div>
        </div>
    </div>
    @endforeach

    <div class="flex justify-end">
        <button type="submit" class="btn-primary">{{ __('messages.save_all_settings') }}</button>
    </div>
</form>
@endsection
