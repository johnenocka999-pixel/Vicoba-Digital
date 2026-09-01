@extends('layouts.app')
@section('title', __('messages.request_disbursement'))
@section('content')
<x-page-header :title="__('messages.request_disbursement')" :subtitle="__('messages.social_fund_disbursement_subtitle')" />

@if($errors->any())
<x-alert-banner type="danger" :title="__('messages.error')" :messages="$errors->all()" />
@endif

<div class="max-w-2xl">
    <x-form-card :title="__('messages.disbursement_details')">
        <x-slot:body>
            <form method="POST" action="{{ route('social-fund.disbursements.store') }}">
                @csrf
                <div class="space-y-5">
                    <x-input-field :label="__('messages.amount')" name="amount" type="number" :value="old('amount')" required min="1" step="100" :placeholder="__('messages.placeholder_amount')" />
                    <div>
                        <label class="form-label">{{ __('messages.purpose') }}</label>
                        <select name="purpose" required class="form-input">
                            <option value="">{{ __('messages.select_purpose') }}</option>
                            <option value="emergency" @selected(old('purpose') === 'emergency')>{{ __('messages.social_fund_emergency') }}</option>
                            <option value="welfare" @selected(old('purpose') === 'welfare')>{{ __('messages.social_fund_welfare') }}</option>
                            <option value="social_activity" @selected(old('purpose') === 'social_activity')>{{ __('messages.social_fund_social_activity') }}</option>
                            <option value="other" @selected(old('purpose') === 'other')>{{ __('messages.other') }}</option>
                        </select>
                    </div>
                    <x-input-field :label="__('messages.beneficiary')" name="beneficiary" type="text" :value="old('beneficiary')" :placeholder="__('messages.placeholder_beneficiary')" />
                    <x-input-field :label="__('messages.description')" name="description" type="textarea" :value="old('description')" required :placeholder="__('messages.placeholder_disbursement_desc')" />
                </div>
                <div class="flex items-center justify-end gap-3 mt-8 pt-5 border-t border-primary-100 dark:border-primary-600">
                    <a href="{{ route('social-fund.disbursements.index') }}" class="btn-secondary">{{ __('messages.cancel') }}</a>
                    <button type="submit" class="btn-primary">{{ __('messages.submit_request') }}</button>
                </div>
            </form>
        </x-slot:body>
    </x-form-card>
</div>
@endsection
