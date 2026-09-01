@extends('layouts.app')
@section('title', __('messages.disbursement') . ' #' . $disbursement->id)
@section('content')
    <a href="{{ route('social-fund.disbursements.index') }}" class="text-sm font-medium text-accent-600 hover:text-accent-700 dark:text-accent-400 dark:hover:text-accent-300 flex items-center space-x-1 mb-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        <span>{{ __('messages.back_to_list') }}</span>
    </a>
    <x-page-header :title="__('messages.disbursement') . ' #' . $disbursement->id">
        <x-slot:actions>
            <x-status-badge :type="$disbursement->status === 'pending' ? 'warning' : ($disbursement->status === 'approved' ? 'info' : ($disbursement->status === 'disbursed' ? 'success' : 'danger'))" :label="ucfirst($disbursement->status)" />
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-form-card :title="__('messages.disbursement_details')">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-xs font-medium text-primary-500 dark:text-gray-400 uppercase tracking-wider">{{ __('messages.requested_by') }}</dt>
                        <dd class="mt-1 text-sm font-medium text-primary-900 dark:text-white">{{ $disbursement->user?->name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-primary-500 dark:text-gray-400 uppercase tracking-wider">{{ __('messages.amount') }}</dt>
                        <dd class="mt-1 text-sm font-bold text-accent-600">{{ number_format($disbursement->amount) }} TSh</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-primary-500 dark:text-gray-400 uppercase tracking-wider">{{ __('messages.purpose') }}</dt>
                        <dd class="mt-1 text-sm font-medium text-primary-900 dark:text-white">{{ ucfirst(str_replace('_', ' ', $disbursement->purpose)) }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-primary-500 dark:text-gray-400 uppercase tracking-wider">{{ __('messages.beneficiary') }}</dt>
                        <dd class="mt-1 text-sm font-medium text-primary-900 dark:text-white">{{ $disbursement->beneficiary ?? '—' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-medium text-primary-500 dark:text-gray-400 uppercase tracking-wider">{{ __('messages.description') }}</dt>
                        <dd class="mt-1 text-sm text-primary-700 dark:text-gray-300">{{ $disbursement->description }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-primary-500 dark:text-gray-400 uppercase tracking-wider">{{ __('messages.request_date') }}</dt>
                        <dd class="mt-1 text-sm font-medium text-primary-900 dark:text-white">{{ $disbursement->created_at->format('d M Y, H:i') }}</dd>
                    </div>
                </dl>
            </x-form-card>

            @if($disbursement->status === 'approved' || $disbursement->status === 'disbursed')
            <x-form-card :title="__('messages.approval_details')">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-xs font-medium text-primary-500 dark:text-gray-400 uppercase tracking-wider">{{ __('messages.approved_by') }}</dt>
                        <dd class="mt-1 text-sm font-medium text-primary-900 dark:text-white">{{ $disbursement->approvedBy?->name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-primary-500 dark:text-gray-400 uppercase tracking-wider">{{ __('messages.approved_at') }}</dt>
                        <dd class="mt-1 text-sm font-medium text-primary-900 dark:text-white">{{ $disbursement->approved_at?->format('d M Y, H:i') ?? '—' }}</dd>
                    </div>
                    @if($disbursement->status === 'disbursed')
                    <div>
                        <dt class="text-xs font-medium text-primary-500 dark:text-gray-400 uppercase tracking-wider">{{ __('messages.disbursed_by') }}</dt>
                        <dd class="mt-1 text-sm font-medium text-primary-900 dark:text-white">{{ $disbursement->disbursedBy?->name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-primary-500 dark:text-gray-400 uppercase tracking-wider">{{ __('messages.disbursed_at') }}</dt>
                        <dd class="mt-1 text-sm font-medium text-primary-900 dark:text-white">{{ $disbursement->disbursed_at?->format('d M Y, H:i') ?? '—' }}</dd>
                    </div>
                    @endif
                </dl>
            </x-form-card>
            @endif

            @if($disbursement->status === 'rejected')
            <x-form-card :title="__('messages.rejection_details')">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-xs font-medium text-danger-500 dark:text-danger-400 uppercase tracking-wider">{{ __('messages.rejected_by') }}</dt>
                        <dd class="mt-1 text-sm font-medium text-danger-700 dark:text-danger-300">{{ $disbursement->rejectedBy?->name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-danger-500 dark:text-danger-400 uppercase tracking-wider">{{ __('messages.rejected_at') }}</dt>
                        <dd class="mt-1 text-sm font-medium text-danger-700 dark:text-danger-300">{{ $disbursement->rejected_at?->format('d M Y, H:i') ?? '—' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-medium text-danger-500 dark:text-danger-400 uppercase tracking-wider">{{ __('messages.rejection_reason') }}</dt>
                        <dd class="mt-1 text-sm text-danger-700 dark:text-danger-300">{{ $disbursement->rejection_reason }}</dd>
                    </div>
                </dl>
            </x-form-card>
            @endif
        </div>

        <div class="space-y-4">
            @if($disbursement->status === 'pending')
                @if(auth()->user()->hasRole('chairperson'))
                <x-form-card :title="__('messages.actions')">
                    <div class="space-y-3">
                        <form method="POST" action="{{ route('social-fund.disbursements.approve', $disbursement) }}">
                            @csrf
                            <button type="submit" class="btn-primary w-full">{{ __('messages.approve') }}</button>
                        </form>
                        <form method="POST" action="{{ route('social-fund.disbursements.reject', $disbursement) }}">
                            @csrf
                            <x-input-field name="rejection_reason" type="textarea" :label="__('messages.rejection_reason')" rows="2" :required="true" :placeholder="__('messages.rejection_reason_placeholder')" />
                            <button type="submit" class="btn-danger w-full">{{ __('messages.reject') }}</button>
                        </form>
                    </div>
                </x-form-card>
                @endif
            @elseif($disbursement->status === 'approved')
                @if(auth()->user()->hasRole('treasurer'))
                <x-form-card :title="__('messages.actions')">
                    <form method="POST" action="{{ route('social-fund.disbursements.disburse', $disbursement) }}">
                        @csrf
                        <button type="submit" class="btn-primary w-full">{{ __('messages.mark_as_disbursed') }}</button>
                    </form>
                </x-form-card>
                @endif
            @endif
        </div>
    </div>
@endsection
