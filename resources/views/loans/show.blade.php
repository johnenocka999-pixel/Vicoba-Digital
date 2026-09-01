@extends('layouts.app')
@section('title', 'Loan #' . $loan->id)
@section('content')
@php
    $badgeTypes = [
        'pending' => 'warning',
        'approved' => 'info',
        'active' => 'success',
        'rejected' => 'danger',
        'completed' => 'success',
    ];
    $statusType = $badgeTypes[$loan->status] ?? 'neutral';
@endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-3">
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white">Loan #{{ $loan->id }}</h1>
            <x-status-badge :type="$statusType" :label="ucfirst($loan->status)" />
        </div>
            <p class="text-sm text-primary-500 mt-1">
                {{ __('messages.borrowed_by') }} <span class="font-medium text-primary-700 dark:text-primary-200">{{ $loan->user->name }}</span>
                &middot; {{ format_currency($loan->amount) }}
            </p>
    </div>
    <div class="flex gap-2">
        @if(auth()->user()->hasRole('chairperson'))
            @if($loan->status === 'pending')
            <button type="button" onclick="document.getElementById('approveModal').classList.remove('hidden')" class="btn-primary">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ __('messages.approve') }}
            </button>
            <button type="button" onclick="document.getElementById('rejectModal').classList.remove('hidden')" class="btn-danger">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                {{ __('messages.reject') }}
            </button>
            @endif
        @endif
        @if(auth()->user()->hasRole('treasurer'))
            @if($loan->status === 'approved')
            <form method="POST" action="{{ route('loans.disburse', $loan) }}" class="inline" onsubmit="return confirm('{{ __('messages.confirm_disburse_loan', ['amount' => format_currency($loan->amount)]) }}')">
                @csrf
                <button type="submit" class="btn-primary">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    {{ __('messages.disburse_loan') }}
                </button>
            </form>
            @endif
            @if($loan->status === 'active')
            <a href="{{ route('loans.repay.create', $loan) }}" class="btn-primary">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                {{ __('messages.record_repayment') }}
            </a>
            @endif
        @endif
        <a href="{{ route('loans.index') }}" class="btn-secondary">{{ __('messages.back_to_loans') }}</a>
    </div>
</div>

@php
    $totalPaid = $loan->repayments->sum('amount');
    $remaining = max(0, $loan->total_payable - $totalPaid);
    $interestAmount = $loan->total_payable - $loan->amount;
    $repaymentCount = $loan->repayments->count();
@endphp

<div class="stat-grid">
    <x-kpi-card :title="__('messages.approved_amount')" :value="format_currency($loan->approved_amount ?? $loan->amount)" accent="accent">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.interest_amount')" :value="format_currency($interestAmount)" accent="warning">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.remaining_balance')" :value="format_currency($remaining)" :accent="$remaining > 0 ? 'danger' : 'success'">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.repayments_made')" :value="$repaymentCount" accent="success">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
</div>

<div class="section-grid mb-6">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">{{ __('messages.loan_summary') }}</h2>
        </div>
        <div class="card-body">
            <dl class="grid grid-cols-2 gap-y-4 gap-x-6">
                <div>
                    <dt class="text-xs font-medium text-primary-500 uppercase tracking-wider">{{ __('messages.loan_reference') }}</dt>
                    <dd class="mt-1 text-sm font-semibold text-primary-900 dark:text-white">#{{ $loan->id }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-primary-500 uppercase tracking-wider">{{ __('messages.status_label') }}</dt>
                    <dd class="mt-1"><x-status-badge :type="$statusType" :label="ucfirst($loan->status)" /></dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-primary-500 uppercase tracking-wider">{{ __('messages.requested_amount') }}</dt>
                    <dd class="mt-1 text-sm font-semibold text-primary-900 dark:text-white">{{ format_currency($loan->amount) }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-primary-500 uppercase tracking-wider">{{ __('messages.approved_amount') }}</dt>
                    <dd class="mt-1 text-sm font-semibold text-primary-900 dark:text-white">{{ format_currency($loan->approved_amount ?? $loan->amount) }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-primary-500 uppercase tracking-wider">{{ __('messages.interest_rate_label') }}</dt>
                    <dd class="mt-1 text-sm font-semibold text-primary-900 dark:text-white">{{ $loan->interest_rate }}%</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-primary-500 uppercase tracking-wider">{{ __('messages.total_payable') }}</dt>
                    <dd class="mt-1 text-sm font-semibold text-primary-900 dark:text-white">{{ format_currency($loan->total_payable) }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-primary-500 uppercase tracking-wider">{{ __('messages.duration') }}</dt>
                    <dd class="mt-1 text-sm text-primary-900 dark:text-white">{{ $loan->duration_weeks ?? '—' }} weeks</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-primary-500 uppercase tracking-wider">{{ __('messages.date_requested') }}</dt>
                    <dd class="mt-1 text-sm text-primary-900 dark:text-white">{{ $loan->created_at->format('d M Y') }}</dd>
                </div>
                <div class="col-span-2">
                    <dt class="text-xs font-medium text-primary-500 uppercase tracking-wider">{{ __('messages.purpose') }}</dt>
                    <dd class="mt-1 text-sm text-primary-700 dark:text-primary-300">{{ $loan->purpose }}</dd>
                </div>
            </dl>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">{{ __('messages.member_information') }}</h2>
        </div>
        <div class="card-body">
            <div class="flex items-center gap-4 mb-5">
                <div class="w-12 h-12 rounded-full bg-accent-100 dark:bg-accent-900/30 flex items-center justify-center text-base font-bold text-accent-600 dark:text-accent-400 shrink-0">
                    {{ strtoupper(substr($loan->user->name, 0, 2)) }}
                </div>
                <div>
                    <p class="text-sm font-semibold text-primary-900 dark:text-white">{{ $loan->user->name }}</p>
                    <p class="text-xs text-primary-500">{{ $loan->user->email ?? __('messages.no_email') }}</p>
                </div>
            </div>
            <dl class="grid grid-cols-2 gap-y-4 gap-x-6">
                <div>
                    <dt class="text-xs font-medium text-primary-500 uppercase tracking-wider">{{ __('messages.group_label') }}</dt>
                    <dd class="mt-1 text-sm text-primary-900 dark:text-white">{{ $loan->group->name ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-primary-500 uppercase tracking-wider">{{ __('messages.member_since') }}</dt>
                    <dd class="mt-1 text-sm text-primary-900 dark:text-white">{{ $loan->user->created_at ? $loan->user->created_at->format('d M Y') : '—' }}</dd>
                </div>
                @if($loan->group)
                <div class="col-span-2">
                    <dt class="text-xs font-medium text-primary-500 uppercase tracking-wider">{{ __('messages.group_contribution_rate') }}</dt>
                    <dd class="mt-1 text-sm text-primary-900 dark:text-white">{{ format_currency($loan->group->contribution_amount ?? 0) }} / {{ __('messages.week') }}</dd>
                </div>
                @endif
            </dl>
        </div>
    </div>
</div>

@if($loan->guarantors->count() > 0)
<div class="card mb-6">
    <div class="card-header">
        <h2 class="card-title">{{ __('messages.guarantors') }}</h2>
    </div>
    <div class="card-body">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($loan->guarantors as $guarantor)
            <div class="flex items-center gap-3 p-3 bg-primary-50 dark:bg-primary-700/50 rounded-xl">
                <div class="avatar avatar-sm">
                    {{ strtoupper(substr($guarantor->user->name, 0, 2)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-primary-900 dark:text-white truncate">{{ $guarantor->user->name }}</p>
                    <p class="text-xs text-primary-500">{{ __('messages.guarantor_status') }}:
                        <span class="font-medium {{ $guarantor->status === 'approved' ? 'text-success-600' : ($guarantor->status === 'rejected' ? 'text-danger-600' : 'text-warning-600') }}">
                            {{ ucfirst($guarantor->status) }}
                        </span>
                    </p>
                </div>
                @if($guarantor->status === 'pending' && auth()->id() === $guarantor->user_id)
                    <form method="POST" action="{{ route('loans.guarantors.respond', [$loan, $guarantor]) }}" class="flex gap-1">
                        @csrf
                        @method('PATCH')
                        <button type="submit" name="status" value="approved" data-no-loader class="btn-sm btn-success">{{ __('messages.approve') }}</button>
                        <button type="submit" name="status" value="rejected" data-no-loader class="btn-sm btn-danger">{{ __('messages.reject') }}</button>
                    </form>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

@if(in_array($loan->status, ['approved', 'active', 'rejected']))
<div class="card mb-6">
    <div class="card-header">
        <h2 class="card-title">{{ __('messages.approval_decision') }}</h2>
    </div>
    <div class="card-body">
        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-y-4 gap-x-6">
            <div>
                <dt class="text-xs font-medium text-primary-500 uppercase tracking-wider">{{ __('messages.decision') }}</dt>
                <dd class="mt-1">
                    @if($loan->status === 'rejected')
                        <x-status-badge type="danger" :label="__('messages.rejected')" />
                    @else
                        <x-status-badge type="success" :label="__('messages.approved')" />
                    @endif
                </dd>
            </div>
            <div>
                    <dt class="text-xs font-medium text-primary-500 uppercase tracking-wider">{{ __('messages.approved_rejected_by') }}</dt>
                <dd class="mt-1 text-sm font-medium text-primary-900 dark:text-white">{{ $loan->approvedBy->name ?? '—' }}</dd>
            </div>
            <div>
                    <dt class="text-xs font-medium text-primary-500 uppercase tracking-wider">{{ __('messages.date_label') }}</dt>
                <dd class="mt-1 text-sm text-primary-900 dark:text-white">{{ $loan->approved_at ? $loan->approved_at->format('d M Y H:i') : '—' }}</dd>
            </div>
            @if($loan->notes)
            <div class="sm:col-span-3">
                <dt class="text-xs font-medium text-primary-500 uppercase tracking-wider">{{ __('messages.rejection_reason') }}</dt>
                <dd class="mt-1 text-sm text-primary-700 dark:text-primary-300">{{ $loan->notes }}</dd>
            </div>
            @endif
        </dl>
    </div>
</div>
@endif

@if($loan->status === 'active' || $loan->status === 'completed')
<div class="card mb-6">
    <div class="card-header flex items-center justify-between">
        <h2 class="card-title">{{ __('messages.repayment_history') }}</h2>
        @if($loan->status === 'active')
        <div class="text-sm text-primary-500">
            {{ __('messages.progress') }}:
            @php $progressPercent = $loan->total_payable > 0 ? min(100, ($totalPaid / $loan->total_payable) * 100) : 0; @endphp
            <span class="font-semibold text-primary-700 dark:text-primary-200">{{ number_format($progressPercent, 1) }}%</span>
        </div>
        @endif
    </div>
    <div class="card-body">
        @if($loan->status === 'active')
        <div class="w-full bg-primary-100 dark:bg-primary-700 rounded-full h-2.5 mb-5">
            <div class="bg-success-500 h-2.5 rounded-full transition-all duration-500" style="width: {{ $progressPercent }}%"></div>
        </div>
        @endif
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('messages.date') }}</th>
                        <th>{{ __('messages.amount_paid') }}</th>
                        <th>{{ __('messages.remaining_after') }}</th>
                        <th>{{ __('messages.recorded_by') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loan->repayments as $repayment)
                    <tr>
                        <td class="text-primary-500">{{ $loop->iteration }}</td>
                        <td>{{ $repayment->payment_date->format('d M Y') }}</td>
                        <td class="font-medium text-success-600 dark:text-success-400">{{ format_currency($repayment->amount) }}</td>
                        <td class="font-medium">{{ format_currency($repayment->remaining_balance ?? 0) }}</td>
                        <td>{{ $repayment->recordedBy->name ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <x-empty-state :title="__('messages.no_repayments_yet')" :description="__('messages.no_repayments_desc')" />
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($loan->repayments->count() > 0)
        <div class="mt-4 flex justify-between items-center p-4 bg-primary-50 dark:bg-primary-700/50 rounded-xl">
            <span class="text-sm font-medium text-primary-700 dark:text-primary-300">{{ __('messages.total_repaid') }}</span>
            <span class="text-sm font-bold text-success-600 dark:text-success-400">{{ format_currency($totalPaid) }}</span>
        </div>
        @endif
    </div>
</div>
@endif

@if(($loan->status === 'active' || $loan->status === 'completed') && $loan->schedules->count() > 0)
<div class="card mb-6">
    <div class="card-header">
        <h2 class="card-title">{{ __('messages.amortization_schedule') }}</h2>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('messages.due_date') }}</th>
                    <th>{{ __('messages.principal') }}</th>
                    <th>{{ __('messages.interest') }}</th>
                    <th>{{ __('messages.total_due') }}</th>
                    <th>{{ __('messages.paid') }}</th>
                    <th>{{ __('messages.status_label') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loan->schedules as $schedule)
                <tr class="{{ $schedule->status === 'paid' ? 'bg-success-50/50 dark:bg-success-900/10' : ($schedule->status === 'late' ? 'bg-danger-50/50 dark:bg-danger-900/10' : '') }}">
                    <td class="text-primary-500">{{ $schedule->installment_number }}</td>
                    <td>{{ $schedule->due_date ? $schedule->due_date->format('d M Y') : '—' }}</td>
                    <td class="font-medium">{{ format_currency($schedule->principal) }}</td>
                    <td class="font-medium">{{ format_currency($schedule->interest) }}</td>
                    <td class="font-medium">{{ format_currency($schedule->amount) }}</td>
                    <td class="font-medium">{{ format_currency($schedule->paid_amount) }}</td>
                    <td>
                        @php
                            $schedTypes = ['paid' => 'success', 'partial' => 'warning', 'late' => 'danger', 'pending' => 'neutral'];
                            $schedType = $schedTypes[$schedule->status] ?? 'neutral';
                        @endphp
                        <x-status-badge :type="$schedType" :label="ucfirst($schedule->status)" />
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <x-empty-state :title="__('messages.schedule_not_generated')" />
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

<div id="approveModal" class="fixed inset-0 z-50 flex items-center justify-center hidden" x-cloak>
    <div class="fixed inset-0 bg-black/40" onclick="document.getElementById('approveModal').classList.add('hidden')"></div>
    <div class="relative bg-white dark:bg-primary-800 rounded-xl shadow-2xl max-w-md w-full mx-4 p-6">
        <h3 class="text-lg font-semibold text-primary-900 dark:text-white mb-2">{{ __('messages.approve_loan') }}</h3>
        <p class="text-sm text-primary-500 mb-5">{{ __('messages.approve_loan_desc', ['amount' => format_currency($loan->amount)]) }}</p>
        <form method="POST" action="{{ route('loans.approve', $loan) }}">
            @csrf
            <div class="mb-4">
                <label for="approveReason" class="form-label">{{ __('messages.reason_optional') }}</label>
                <textarea name="reason" id="approveReason" rows="3" class="form-input" placeholder="{{ __('messages.placeholder_approve_reason') }}"></textarea>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('approveModal').classList.add('hidden')" class="btn-secondary">{{ __('messages.cancel') }}</button>
                <button type="submit" class="btn-primary">{{ __('messages.confirm_approval') }}</button>
            </div>
        </form>
    </div>
</div>

<div id="rejectModal" class="fixed inset-0 z-50 flex items-center justify-center hidden" x-cloak>
    <div class="fixed inset-0 bg-black/40" onclick="document.getElementById('rejectModal').classList.add('hidden')"></div>
    <div class="relative bg-white dark:bg-primary-800 rounded-xl shadow-2xl max-w-md w-full mx-4 p-6">
        <h3 class="text-lg font-semibold text-primary-900 dark:text-white mb-2">{{ __('messages.reject_loan_ref', ['id' => $loan->id]) }}</h3>
        <p class="text-sm text-primary-500 mb-5">{{ __('messages.reject_loan_desc') }}</p>
        <form method="POST" action="{{ route('loans.reject', $loan) }}">
            @csrf
            <div class="mb-4">
                <label for="reason" class="form-label">{{ __('messages.reason_optional') }}</label>
                <textarea name="reason" id="reason" rows="3" class="form-input" placeholder="{{ __('messages.placeholder_reject_reason') }}"></textarea>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('rejectModal').classList.add('hidden')" class="btn-secondary">{{ __('messages.cancel') }}</button>
                <button type="submit" class="btn-danger">{{ __('messages.confirm_rejection') }}</button>
            </div>
        </form>
    </div>
</div>

<div id="repaymentModal" class="fixed inset-0 z-50 flex items-center justify-center hidden" x-cloak>
    <div class="fixed inset-0 bg-black/40" onclick="document.getElementById('repaymentModal').classList.add('hidden')"></div>
    <div class="relative bg-white dark:bg-primary-800 rounded-xl shadow-2xl max-w-md w-full mx-4 p-6">
        <h3 class="text-lg font-semibold text-primary-900 dark:text-white mb-2">{{ __('messages.record_repayment') }}</h3>
        <p class="text-sm text-primary-500 mb-5">{{ __('messages.enter_repayment_amount', ['id' => $loan->id]) }}</p>
        <form method="POST" action="{{ route('loans.repay', $loan) }}">
            @csrf
            <div class="mb-4">
                <label for="repayment_amount" class="form-label">{{ __('messages.amount_tsh') }}</label>
                <input type="number" name="amount" id="repayment_amount" min="1" max="{{ $remaining }}" required class="form-input" placeholder="{{ __('messages.placeholder_enter_amount') }}">
                <p class="text-xs text-primary-500 mt-1.5">{{ __('messages.remaining_balance') }}: {{ format_currency($remaining) }}</p>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('repaymentModal').classList.add('hidden')" class="btn-secondary">{{ __('messages.cancel') }}</button>
                <button type="submit" class="btn-primary">{{ __('messages.record_payment') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[id$="Modal"]').forEach(function(modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) modal.classList.add('hidden');
        });
    });
});
</script>
@endpush
