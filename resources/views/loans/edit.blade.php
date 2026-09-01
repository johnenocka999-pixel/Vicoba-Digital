@extends('layouts.app')
@section('title', __('messages.edit_loan_ref', ['id' => $loan->id]))
@section('content')
<x-page-header :title="__('messages.edit_loan_ref', ['id' => $loan->id])" :subtitle="__('messages.edit_loan_subtitle')" />

@if ($errors->any())
<x-alert-banner type="error" :messages="$errors->all()" class="mb-6" />
@endif

<div class="max-w-2xl">
    <form method="POST" action="{{ route('loans.update', $loan) }}">
        @csrf
        @method('PUT')

        <x-form-card :title="__('messages.loan_details')">
            <x-input-field name="amount" type="number" :label="__('messages.loan_amount_tsh')" :value="$loan->amount" :required="true" placeholder="{{ __('messages.placeholder_loan_amount') }}" />
            <x-input-field name="purpose" type="textarea" :label="__('messages.purpose')" :value="$loan->purpose" :required="true" :placeholder="__('messages.placeholder_loan_purpose')" />

            @if(auth()->user()->hasRole('chairperson'))
            <x-input-field name="status" type="select" :label="__('messages.status_label')">
                <option value="pending" {{ $loan->status === 'pending' ? 'selected' : '' }}>{{ __('messages.pending_label') }}</option>
                <option value="approved" {{ $loan->status === 'approved' ? 'selected' : '' }}>{{ __('messages.approved') }}</option>
                <option value="active" {{ $loan->status === 'active' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                <option value="completed" {{ $loan->status === 'completed' ? 'selected' : '' }}>{{ __('messages.completed') }}</option>
                <option value="rejected" {{ $loan->status === 'rejected' ? 'selected' : '' }}>{{ __('messages.rejected') }}</option>
            </x-input-field>
            @endif

            <div class="p-4 bg-primary-50 dark:bg-primary-700/30 rounded-xl">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-primary-500">{{ __('messages.member_label') }}</span>
                        <p class="font-medium text-primary-900 dark:text-white">{{ $loan->user->name }}</p>
                    </div>
                    <div>
                        <span class="text-primary-500">{{ __('messages.interest_rate_label') }}</span>
                        <p class="font-medium text-primary-900 dark:text-white">{{ $loan->interest_rate }}%</p>
                    </div>
                    <div>
                        <span class="text-primary-500">{{ __('messages.total_payable') }}</span>
                        <p class="font-medium text-primary-900 dark:text-white">{{ format_currency($loan->total_payable) }}</p>
                    </div>
                    <div>
                        <span class="text-primary-500">{{ __('messages.duration') }}</span>
                        <p class="font-medium text-primary-900 dark:text-white">{{ $loan->duration_weeks ?? '—' }} {{ __('messages.weeks') }}</p>
                    </div>
                </div>
            </div>
        </x-form-card>

        <div class="flex items-center justify-between mt-6">
            <a href="{{ route('loans.show', $loan) }}" class="btn-secondary">{{ __('messages.cancel') }}</a>
            <button type="submit" class="btn-primary">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                {{ __('messages.update_loan') }}
            </button>
        </div>
    </form>
</div>
@endsection
