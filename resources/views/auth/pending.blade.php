@extends('layouts.guest')

@section('title', __('messages.membership_pending'))

@section('content')
    <div class="min-h-screen flex items-center justify-center px-4 py-20">
        <div class="w-full max-w-lg">
            <div class="bg-white dark:bg-primary-800 rounded-2xl shadow-xl border border-primary-100 dark:border-primary-700 p-8 text-center">
                @if ($joinRequest && $joinRequest->payment)
                    {{-- Payment submitted — waiting for review --}}
                    <div class="w-20 h-20 bg-success-50 dark:bg-success-900/30 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-success-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-primary-900 dark:text-white mb-2">
                        {{ __('messages.payment_submitted') }}
                    </h1>
                    <p class="text-primary-500 dark:text-gray-400 mb-6">
                        {{ __('messages.payment_review_message', ['name' => $user?->name ?? '']) }}
                    </p>
                    <div class="bg-primary-50 dark:bg-primary-700/50 rounded-xl p-5 mb-6 text-left">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-sm font-medium text-primary-600 dark:text-gray-300">{{ __('messages.payment_details') }}</span>
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-accent-100 dark:bg-accent-900/40 text-accent-700 dark:text-accent-300">
                                {{ __('messages.pending') }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-sm mb-2">
                            <span class="text-primary-500 dark:text-gray-400">{{ __('messages.amount') }}</span>
                            <span class="font-medium text-primary-900 dark:text-white">{{ number_format($joinRequest->payment->amount) }} TSh</span>
                        </div>
                        @if ($joinRequest->payment->reference)
                        <div class="flex items-center justify-between text-sm mb-2">
                            <span class="text-primary-500 dark:text-gray-400">{{ __('messages.reference') }}</span>
                            <span class="font-medium text-primary-900 dark:text-white">{{ $joinRequest->payment->reference }}</span>
                        </div>
                        @endif
                        @if ($joinRequest->payment->phone)
                        <div class="flex items-center justify-between text-sm mb-2">
                            <span class="text-primary-500 dark:text-gray-400">{{ __('messages.phone') }}</span>
                            <span class="font-medium text-primary-900 dark:text-white">{{ $joinRequest->payment->phone }}</span>
                        </div>
                        @endif
                        <div class="flex items-center justify-between text-sm pt-2 border-t border-primary-200 dark:border-primary-600">
                            <span class="text-primary-500 dark:text-gray-400">{{ __('messages.payment_date') }}</span>
                            <span class="font-medium text-primary-900 dark:text-white">{{ $joinRequest->payment->paid_at->format('d M Y') }}</span>
                        </div>
                    </div>
                @elseif ($joinRequest)
                    {{-- No payment yet — show breakdown and form --}}
                    <div class="w-20 h-20 bg-accent-50 dark:bg-accent-900/30 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-primary-900 dark:text-white mb-2">
                        {{ __('messages.join_fee_title') }}
                    </h1>
                    <p class="text-primary-500 dark:text-gray-400 mb-6">
                        {{ __('messages.join_fee_message', ['name' => $user?->name ?? '']) }}
                    </p>

                    {{-- Fee breakdown --}}
                    <div class="bg-primary-50 dark:bg-primary-700/50 rounded-xl p-5 mb-6 text-left">
                        <div class="flex items-center gap-2 mb-4">
                            <svg class="w-4 h-4 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            <span class="text-sm font-semibold text-primary-900 dark:text-white">{{ __('messages.fee_breakdown') }}</span>
                        </div>

                        {{-- Registration Fee --}}
                        <div class="flex items-center justify-between text-sm mb-2">
                            <div class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-accent-500"></span>
                                <span class="text-primary-600 dark:text-gray-300">{{ __('messages.registration_fee') }}</span>
                            </div>
                            <span class="font-medium text-primary-900 dark:text-white">{{ number_format($joinRequest->registration_fee) }} TSh</span>
                        </div>

                        {{-- Total --}}
                        <div class="flex items-center justify-between text-sm pt-3 mt-3 border-t border-primary-200 dark:border-primary-600">
                            <span class="font-semibold text-primary-900 dark:text-white">{{ __('messages.total_due') }}</span>
                            <span class="text-lg font-bold text-accent-600 dark:text-accent-400">{{ number_format($joinRequest->total_amount) }} TSh</span>
                        </div>
                    </div>

                    {{-- Payment form --}}
                    <div class="bg-white dark:bg-primary-800 rounded-xl border border-primary-200 dark:border-primary-700 p-5 mb-6 text-left">
                        <h3 class="text-sm font-semibold text-primary-900 dark:text-white mb-4">{{ __('messages.submit_payment') }}</h3>
                        <form method="POST" action="{{ route('join-requests.payment', $joinRequest) }}">
                            @csrf
                            <div class="space-y-3">
                                <div>
                                    <label class="form-label">{{ __('messages.amount') }}</label>
                                    <input type="number" name="amount" step="0.01" min="0.01" value="{{ old('amount', $joinRequest->total_amount) }}" required class="form-input @error('amount') form-input-error @enderror">
                                    @error('amount') <p class="text-xs text-danger-600 mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="form-label">{{ __('messages.reference') }}</label>
                                    <input type="text" name="reference" value="{{ old('reference') }}" class="form-input" placeholder="{{ __('messages.reference_placeholder') }}">
                                </div>
                                <div>
                                    <label class="form-label">{{ __('messages.phone') }}</label>
                                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-input" placeholder="{{ __('messages.phone_placeholder') }}">
                                </div>
                                <div>
                                    <label class="form-label">{{ __('messages.payment_date') }}</label>
                                    <input type="date" name="paid_at" value="{{ old('paid_at', date('Y-m-d')) }}" required class="form-input @error('paid_at') form-input-error @enderror">
                                    @error('paid_at') <p class="text-xs text-danger-600 mt-1">{{ $message }}</p> @enderror
                                </div>
                                <button type="submit" class="btn-primary w-full justify-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    {{ __('messages.submit_payment_btn') }}
                                </button>
                            </div>
                        </form>
                    </div>
                @else
                    {{-- No join request at all --}}
                    <div class="w-20 h-20 bg-accent-50 dark:bg-accent-900/30 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-primary-900 dark:text-white mb-2">
                        {{ __('messages.membership_under_review') }}
                    </h1>
                    <p class="text-primary-500 dark:text-gray-400 mb-6">
                        {{ __('messages.membership_pending_message', ['name' => $user?->name ?? '']) }}
                    </p>
                @endif

                <div class="space-y-4">
                    <div class="flex items-start space-x-3 bg-accent-50 dark:bg-accent-900/20 rounded-lg p-4 text-left">
                        <svg class="w-5 h-5 text-accent-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-accent-800 dark:text-accent-300">{{ __('messages.what_happens_next') }}</p>
                            <ul class="mt-2 text-sm text-accent-600 dark:text-accent-400 space-y-1">
                                <li>• {{ __('messages.pending_step_1') }}</li>
                                <li>• {{ __('messages.pending_step_2') }}</li>
                                <li>• {{ __('messages.pending_step_3') }}</li>
                            </ul>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="pt-2">
                        @csrf
                        <button type="submit" class="btn-secondary w-full">
                            {{ __('messages.sign_out') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
