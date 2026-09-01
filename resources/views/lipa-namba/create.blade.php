@extends('layouts.app')
@section('title', __('messages.record_lipa_namba_payment'))
@section('content')
<x-page-header :title="__('messages.record_lipa_namba_payment')" :subtitle="__('messages.record_lipa_namba_payment_subtitle')" />

<div class="max-w-2xl mx-auto">
    <x-form-card :title="__('messages.payment_details')">
        <x-slot:body>
            <form method="POST" action="{{ route('lipa-namba.store') }}">
                @csrf
                @if($errors->any())
                <x-alert-banner type="danger" :title="__('messages.correct_errors')" :messages="$errors->all()" />
                @endif
                <div class="space-y-5">
                    <div>
                        <x-searchable-select name="user_id" label="{{ __('messages.member') }}" :options="$members" placeholder="{{ __('messages.placeholder_search_members_ellipsis') }}" />
                        @error('user_id')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="amount" class="form-label">{{ __('messages.amount') }}</label>
                        <input type="number" name="amount" id="amount" step="0.01" min="0.01" value="{{ old('amount') }}" required class="form-input @error('amount') form-input-error @enderror" placeholder="0.00">
                        @error('amount')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="reference" class="form-label">{{ __('messages.reference') }}</label>
                        <input type="text" name="reference" id="reference" value="{{ old('reference') }}" class="form-input @error('reference') form-input-error @enderror" placeholder="{{ __('messages.reference_placeholder') }}">
                        @error('reference')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="phone" class="form-label">{{ __('messages.phone') }}</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="form-input @error('phone') form-input-error @enderror" placeholder="+255XXXXXXXXX">
                        @error('phone')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="paid_at" class="form-label">{{ __('messages.payment_date') }}</label>
                        <input type="datetime-local" name="paid_at" id="paid_at" value="{{ old('paid_at', now()->format('Y-m-d\TH:i')) }}" required class="form-input @error('paid_at') form-input-error @enderror">
                        @error('paid_at')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="notes" class="form-label">{{ __('messages.notes') }}</label>
                        <textarea name="notes" id="notes" rows="3" class="form-input @error('notes') form-input-error @enderror" placeholder="{{ __('messages.placeholder_additional_info') }}">{{ old('notes') }}</textarea>
                        @error('notes')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" class="btn-primary">{{ __('messages.save') }}</button>
                        <a href="{{ route('lipa-namba.index') }}" class="btn-secondary">{{ __('messages.cancel') }}</a>
                    </div>
                </div>
            </form>
        </x-slot:body>
    </x-form-card>
</div>
@endsection
