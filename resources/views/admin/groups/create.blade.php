@extends('layouts.app')
@section('title', __('messages.create_group'))
@section('content')
<x-page-header :title="__('messages.create_group')" :subtitle="__('messages.create_group_subtitle')" />

<div class="max-w-2xl mx-auto">
    <x-form-card :title="__('messages.group_details')">
        <x-slot:body>
            @if($errors->any())
            <x-alert-banner type="danger" :title="__('messages.correct_errors')" :messages="$errors->all()" />
            @endif

            <form method="POST" action="{{ route('admin.groups.store') }}" class="space-y-5">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="md:col-span-2">
                        <x-input-field label="{{ __('messages.group_name_label') }}" name="name" :value="old('name')" required placeholder="{{ __('messages.placeholder_group_name') }}" />
                    </div>
                    <div class="md:col-span-2">
                        <label for="description" class="form-label">{{ __('messages.description_label') }}</label>
                        <textarea name="description" id="description" rows="3" class="form-textarea @error('description') form-input-error @enderror" placeholder="{{ __('messages.placeholder_group_description') }}">{{ old('description') }}</textarea>
                        @error('description')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <x-input-field :label="__('messages.min_contribution_tsh')" name="contribution_minimum" type="number" :value="old('contribution_minimum', 2500)" required />
                    <x-input-field :label="__('messages.social_fund_amount_tsh')" name="social_fund_amount" type="number" :value="old('social_fund_amount', 2000)" required />
                    <x-input-field :label="__('messages.interest_rate_percent')" name="interest_rate" type="number" :value="old('interest_rate', 10)" required step="0.01" />
                    <div>
                        <label for="status" class="form-label">{{ __('messages.status_label') }}</label>
                        <select name="status" id="status" class="form-select @error('status') form-input-error @enderror">
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
                        </select>
                        @error('status')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="btn-primary">{{ __('messages.save_group') }}</button>
                    <a href="{{ route('admin.groups.index') }}" class="btn-secondary">{{ __('messages.cancel') }}</a>
                </div>
            </form>
        </x-slot:body>
    </x-form-card>
</div>
@endsection
