@php $presetType = $presetType ?? old('type', 'weekly'); @endphp
@extends('layouts.app')
@section('title', $presetType === 'social_fund' ? __('messages.social_fund') : __('messages.record_contribution'))
@section('content')
<x-page-header :title="$presetType === 'social_fund' ? __('messages.social_fund') : __('messages.record_contribution')" :subtitle="$presetType === 'social_fund' ? __('messages.record_social_fund_subtitle') : __('messages.record_contribution_subtitle')" />

<div class="max-w-2xl mx-auto">
    <x-form-card :title="$presetType === 'social_fund' ? __('messages.social_fund_details') : __('messages.contribution_details')">
        <x-slot:body>
            <form method="POST" action="{{ route('contributions.store') }}">
                @csrf
                @if($errors->any())
                <x-alert-banner type="danger" :title="__('messages.correct_errors')" :messages="$errors->all()" />
                @endif
                <div class="space-y-5">
                    <input type="hidden" name="group_id" value="{{ $group->id }}">
                    @if(auth()->user()->hasRole('treasurer'))
                    <div>
                        <x-searchable-select name="user_id" label="{{ __('messages.member_label') }}" :options="$groupMembers" placeholder="{{ __('messages.placeholder_search_members_ellipsis') }}" />
                        @error('user_id')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    @else
                    <div class="form-label mb-1 text-primary-600 dark:text-primary-300 font-medium">
                        {{ __('messages.recording_for') }} {{ auth()->user()->name }}
                    </div>
                    @endif
                    <div>
                        <label for="type" class="form-label">{{ __('messages.contribution_type') }}</label>
                        <select name="type" id="type" required class="form-input @error('type') form-input-error @enderror">
                            <option value="weekly" {{ old('type', $presetType) === 'weekly' ? 'selected' : '' }}>{{ __('messages.weekly') }}</option>
                            <option value="social_fund" {{ old('type', $presetType) === 'social_fund' ? 'selected' : '' }}>{{ __('messages.social_fund') }}</option>
                            <option value="penalty" {{ old('type', $presetType) === 'penalty' ? 'selected' : '' }}>{{ __('messages.penalty') }}</option>
                        </select>
                        @error('type')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <x-input-field label="{{ __('messages.amount_tsh') }}" name="amount" type="number" :value="old('amount')" required min="1" step="100" placeholder="{{ __('messages.placeholder_contribution_amount') }}" />
                    <div>
                        <label for="transaction_date" class="form-label">{{ __('messages.payment_date') }}</label>
                        <input type="date" name="transaction_date" id="transaction_date" required class="form-input @error('transaction_date') form-input-error @enderror" value="{{ old('transaction_date', date('Y-m-d')) }}">
                        @error('transaction_date')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="notes" class="form-label">{{ __('messages.notes') }} <span class="text-primary-500 font-normal">({{ __('messages.optional') }})</span></label>
                        <textarea name="notes" id="notes" rows="3" class="form-input @error('notes') form-input-error @enderror" placeholder="{{ __('messages.placeholder_additional_info') }}">{{ old('notes') }}</textarea>
                        @error('notes')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="btn-primary">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            {{ __('messages.save_contribution') }}
                        </button>
                        <a href="{{ route('contributions.index') }}" class="btn-secondary">{{ __('messages.cancel') }}</a>
                    </div>
                </div>
            </form>
        </x-slot:body>
    </x-form-card>
</div>
@endsection
