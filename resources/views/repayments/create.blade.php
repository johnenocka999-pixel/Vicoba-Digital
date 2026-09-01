@extends('layouts.app')
@section('title', __('messages.record_repayment'))
@section('content')
<div class="max-w-2xl mx-auto">
    <a href="{{ route('loans.show', $loan) }}" class="btn-secondary btn-sm mb-4">&larr; {{ __('messages.back_to_loans') }}</a>
    <x-page-header :title="__('messages.record_repayment')" :subtitle="__('messages.record_repayment_for_loan', ['id' => $loan->id])" />

    <div class="card mb-6">
        <div class="card-body">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                <div>
                    <p class="text-xs text-primary-500 uppercase">{{ __('messages.member_label') }}</p>
                    <p class="font-semibold text-primary-900 dark:text-white">{{ $loan->user->name }}</p>
                </div>
                <div>
                    <p class="text-xs text-primary-500 uppercase">{{ __('messages.loan_amount') }}</p>
                    <p class="font-semibold text-primary-900 dark:text-white">{{ format_currency($loan->amount) }}</p>
                </div>
                <div>
                    <p class="text-xs text-primary-500 uppercase">{{ __('messages.total_payable') }}</p>
                    <p class="font-semibold text-primary-900 dark:text-white">{{ format_currency($loan->total_payable) }}</p>
                </div>
                <div>
                    <p class="text-xs text-primary-500 uppercase">{{ __('messages.remaining_balance') }}</p>
                    <p class="font-semibold {{ $remaining > 0 ? 'text-danger-600' : 'text-success-600' }}">{{ format_currency($remaining) }}</p>
                </div>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('loans.repay', $loan) }}">
        @csrf
        <x-form-card>
            <x-input-field name="amount" type="number" :label="__('messages.amount_tsh')" :required="true" min="1" :max="$remaining" step="100" :placeholder="__('messages.placeholder_enter_amount')" :helper="__('messages.max_repayment', ['amount' => format_currency($remaining)])" />
            <x-input-field name="notes" type="textarea" :label="__('messages.notes')" rows="3" :placeholder="__('messages.placeholder_repayment_notes')" />
            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('loans.show', $loan) }}" class="btn-secondary">{{ __('messages.cancel') }}</a>
                <button type="submit" class="btn-primary">{{ __('messages.record_payment') }}</button>
            </div>
        </x-form-card>
    </form>
</div>
@endsection
