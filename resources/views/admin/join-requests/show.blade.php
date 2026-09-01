@extends('layouts.app')

@section('title', __('messages.join_request') . ' #' . $joinRequest->id)

@section('content')
    <a href="{{ route('admin.join-requests.index') }}" class="text-sm font-medium text-accent-600 hover:text-accent-700 dark:text-accent-400 dark:hover:text-accent-300 flex items-center space-x-1 mb-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        <span>{{ __('messages.back_to_list') }}</span>
    </a>
    <x-page-header :title="__('messages.join_request') . ' #' . $joinRequest->id">
        <x-slot:actions>
            <x-status-badge :type="$joinRequest->status === 'pending' ? 'warning' : ($joinRequest->status === 'approved' ? 'info' : ($joinRequest->status === 'completed' ? 'success' : 'danger'))" :label="ucfirst($joinRequest->status)" />
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-form-card :title="__('messages.member_information')">
                <div class="flex items-center space-x-4 mb-6">
                    <div class="w-16 h-16 rounded-full bg-accent-100 dark:bg-accent-900/40 flex items-center justify-center">
                        <span class="text-2xl font-bold text-accent-600">{{ $joinRequest->user->initial }}</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-primary-900 dark:text-white">{{ $joinRequest->user->name }}</h3>
                        <p class="text-sm text-primary-500 dark:text-gray-400">{{ $joinRequest->user->email }}</p>
                        <p class="text-sm text-primary-500 dark:text-gray-400">{{ $joinRequest->user->phone ?? 'N/A' }}</p>
                    </div>
                </div>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-xs font-medium text-primary-500 dark:text-gray-400 uppercase tracking-wider">{{ __('messages.registered') }}</dt>
                        <dd class="mt-1 text-sm font-medium text-primary-900 dark:text-white">{{ $joinRequest->created_at->format('d M Y, H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-primary-500 dark:text-gray-400 uppercase tracking-wider">{{ __('messages.last_updated') }}</dt>
                        <dd class="mt-1 text-sm font-medium text-primary-900 dark:text-white">{{ $joinRequest->updated_at->format('d M Y, H:i') }}</dd>
                    </div>
                </dl>
            </x-form-card>

            <x-form-card :title="__('messages.payment_details')">
                <dl class="space-y-3">
                    <div class="flex items-center justify-between py-2">
                        <dt class="text-sm text-primary-500 dark:text-gray-400">{{ __('messages.registration_fee') }}</dt>
                        <dd class="text-sm font-medium text-primary-900 dark:text-white">{{ number_format($joinRequest->registration_fee) }} TSh</dd>
                    </div>
                    <div class="flex items-center justify-between py-2 border-t border-primary-100 dark:border-primary-700">
                        <dt class="text-sm font-semibold text-primary-700 dark:text-gray-300">{{ __('messages.total_due') }}</dt>
                        <dd class="text-sm font-bold text-accent-600">{{ number_format($joinRequest->total_amount) }} TSh</dd>
                    </div>
                    @if ($joinRequest->payment)
                        <div class="flex items-center justify-between py-2 border-t border-primary-100 dark:border-primary-700">
                            <dt class="text-sm text-primary-500 dark:text-gray-400">{{ __('messages.payment_received') }}</dt>
                            <dd class="text-sm font-medium text-success-600">
                                {{ number_format($joinRequest->payment->amount) }} TSh
                                <span class="text-xs text-primary-400">({{ $joinRequest->payment->paid_at->format('d M Y') }})</span>
                            </dd>
                        </div>
                        @if ($joinRequest->payment->reference)
                            <div class="flex items-center justify-between py-2">
                                <dt class="text-sm text-primary-500 dark:text-gray-400">{{ __('messages.reference') }}</dt>
                                <dd class="text-sm font-medium text-primary-900 dark:text-white">{{ $joinRequest->payment->reference }}</dd>
                            </div>
                        @endif
                    @endif
                </dl>
            </x-form-card>
        </div>

        <div class="space-y-6">
            @if ($joinRequest->status === 'pending')
                <x-form-card :title="__('messages.actions')">
                    <div class="space-y-3">
                        @if ($joinRequest->payment)
                            <div class="bg-success-50 dark:bg-success-900/20 rounded-lg p-3 mb-3 text-sm text-success-700 dark:text-success-300">
                                {{ __('messages.payment_received') }}: {{ number_format($joinRequest->payment->amount) }} TSh
                                @if ($joinRequest->payment->reference)
                                    <br>{{ __('messages.reference') }}: {{ $joinRequest->payment->reference }}
                                @endif
                            </div>
                        @endif
                        <form method="POST" action="{{ route('admin.join-requests.approve', $joinRequest) }}">
                            @csrf
                            <button type="submit" class="btn-primary w-full justify-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                {{ __('messages.approve_and_activate') }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.join-requests.reject', $joinRequest) }}" onsubmit="return confirm('{{ __('messages.confirm_reject') }}')">
                            @csrf
                            <x-input-field name="rejection_reason" :label="__('messages.rejection_reason')" :required="true" :placeholder="__('messages.rejection_reason_placeholder')" />
                            <button type="submit" class="btn-danger w-full justify-center mt-2">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                {{ __('messages.reject_request') }}
                            </button>
                        </form>
                    </div>
                </x-form-card>
            @endif

            @if ($joinRequest->status === 'completed')
                <x-form-card>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-success-50 dark:bg-success-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-success-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="text-lg font-semibold text-primary-900 dark:text-white">{{ __('messages.membership_active') }}</h3>
                        <p class="text-sm text-primary-500 dark:text-gray-400 mt-1">{{ __('messages.member_fully_activated') }}</p>
                    </div>
                </x-form-card>
            @endif

            @if ($joinRequest->status === 'rejected')
                <x-form-card :title="__('messages.rejection_details')">
                    @if ($joinRequest->rejection_reason)
                        <p class="text-sm text-danger-600 dark:text-danger-300">{{ $joinRequest->rejection_reason }}</p>
                    @endif
                    @if ($joinRequest->rejectedBy)
                        <p class="text-xs text-primary-400 mt-2">
                            {{ __('messages.rejected_by') }}: {{ $joinRequest->rejectedBy->name }}
                            ({{ $joinRequest->rejected_at?->format('d M Y H:i') }})
                        </p>
                    @endif
                </x-form-card>
            @endif
        </div>
    </div>
@endsection
