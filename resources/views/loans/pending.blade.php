@extends('layouts.app')
@section('title', __('messages.pending_loan_approvals'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="__('messages.pending_loan_approvals')" :subtitle="__('messages.pending_approvals_desc')" />
    <a href="{{ route('loans.index') }}" class="btn-secondary">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        {{ __('messages.back_to_loans') }}
    </a>
</div>

<div class="card">
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ __('messages.member_label') }}</th>
                    <th>{{ __('messages.amount') }}</th>
                    <th>{{ __('messages.purpose') }}</th>
                    <th>{{ __('messages.applied_date') }}</th>
                    <th>{{ __('messages.days_waiting') }}</th>
                    <th>{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                <tr>
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-accent-100 dark:bg-accent-900/30 flex items-center justify-center text-xs font-bold text-accent-600 dark:text-accent-400 shrink-0">
                                {{ strtoupper(substr($loan->user->name, 0, 2)) }}
                            </div>
                            <div>
                                <span class="font-medium text-primary-900 dark:text-white">{{ $loan->user->name }}</span>
                                @if($loan->user->email)
                                <span class="text-xs text-primary-500 block">{{ $loan->user->email }}</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="font-medium">{{ format_currency($loan->amount) }}</td>
                    <td class="max-w-[200px] truncate" title="{{ $loan->purpose }}">{{ $loan->purpose }}</td>
                    <td class="text-primary-500">{{ $loan->created_at->format('d M Y') }}</td>
                    <td>
                        @php $daysWaiting = $loan->created_at->diffInDays(now()); @endphp
                        <span class="{{ $daysWaiting > 7 ? 'text-danger-600 dark:text-danger-400 font-semibold' : 'text-primary-500' }}">
                            {{ $daysWaiting }} {{ __('messages.days') }}
                        </span>
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <button type="button" onclick="openApproveModal({{ $loan->id }}, '{{ $loan->user->name }}', '{{ number_format($loan->amount) }}')" class="btn-primary btn-sm">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                {{ __('messages.approve') }}
                            </button>
                            <button type="button" onclick="openRejectModal({{ $loan->id }}, '{{ $loan->user->name }}', '{{ number_format($loan->amount) }}')" class="btn-danger btn-sm">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                {{ __('messages.reject') }}
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <x-empty-state :title="__('messages.all_clear')" :description="__('messages.no_pending_loans_desc')">
                            <a href="{{ route('loans.index') }}" class="btn-secondary mt-4">{{ __('messages.view_all_loans') }}</a>
                        </x-empty-state>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="approveModal" class="fixed inset-0 z-50 flex items-center justify-center hidden" x-cloak>
    <div class="fixed inset-0 bg-black/40" onclick="closeApproveModal()"></div>
    <div class="relative bg-white dark:bg-primary-800 rounded-xl shadow-2xl max-w-md w-full mx-4 p-6">
        <h3 class="text-lg font-semibold text-primary-900 dark:text-white mb-2">{{ __('messages.approve_loan') }}</h3>
        <p class="text-sm text-primary-500 mb-1">{{ __('messages.approve_loan_for') }} <span id="approveMemberName" class="font-medium text-primary-700 dark:text-primary-200"></span></p>
        <p class="text-sm text-primary-500 mb-5">{{ __('messages.amount_label') }}: <span id="approveAmount" class="font-medium text-primary-700 dark:text-primary-200"></span></p>
        <form method="POST" action="" id="approveForm">
            @csrf
            <div class="mb-4">
                <label for="approveReason" class="form-label">{{ __('messages.reason_optional') }}</label>
                <textarea name="reason" id="approveReason" rows="3" class="form-input" placeholder="{{ __('messages.placeholder_approve_reason') }}"></textarea>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeApproveModal()" class="btn-secondary">{{ __('messages.cancel') }}</button>
                <button type="submit" class="btn-primary">{{ __('messages.confirm_approval') }}</button>
            </div>
        </form>
    </div>
</div>

<div id="rejectModal" class="fixed inset-0 z-50 flex items-center justify-center hidden" x-cloak>
    <div class="fixed inset-0 bg-black/40" onclick="closeRejectModal()"></div>
    <div class="relative bg-white dark:bg-primary-800 rounded-xl shadow-2xl max-w-md w-full mx-4 p-6">
        <h3 class="text-lg font-semibold text-primary-900 dark:text-white mb-2">{{ __('messages.reject_loan_application') }}</h3>
        <p class="text-sm text-primary-500 mb-1">{{ __('messages.rejecting_loan_for') }} <span id="rejectMemberName" class="font-medium text-primary-700 dark:text-primary-200"></span></p>
        <p class="text-sm text-primary-500 mb-5">{{ __('messages.amount_label') }}: <span id="rejectAmount" class="font-medium text-primary-700 dark:text-primary-200"></span></p>
        <form method="POST" action="" id="rejectForm">
            @csrf
            <div class="mb-4">
                <label for="rejectReason" class="form-label">{{ __('messages.reason_optional') }}</label>
                <textarea name="reason" id="rejectReason" rows="3" class="form-input" placeholder="{{ __('messages.placeholder_reject_reason_long') }}"></textarea>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeRejectModal()" class="btn-secondary">{{ __('messages.cancel') }}</button>
                <button type="submit" class="btn-danger">{{ __('messages.confirm_rejection') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openApproveModal(loanId, memberName, amount) {
    document.getElementById('approveForm').action = '{{ url("loans") }}/' + loanId + '/approve';
    document.getElementById('approveMemberName').textContent = memberName;
    document.getElementById('approveAmount').textContent = 'TSh ' + amount;
    document.getElementById('approveModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closeApproveModal() {
    document.getElementById('approveModal').classList.add('hidden');
    document.getElementById('approveReason').value = '';
    document.body.style.overflow = '';
}
function openRejectModal(loanId, memberName, amount) {
    document.getElementById('rejectForm').action = '{{ url("loans") }}/' + loanId + '/reject';
    document.getElementById('rejectMemberName').textContent = memberName;
    document.getElementById('rejectAmount').textContent = 'TSh ' + amount;
    document.getElementById('rejectModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
    document.getElementById('rejectReason').value = '';
    document.body.style.overflow = '';
}
document.addEventListener('DOMContentLoaded', function() {
    var modals = document.querySelectorAll('[id$="Modal"]');
    modals.forEach(function(modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal && modal.id === 'approveModal') closeApproveModal();
            else if (e.target === modal && modal.id === 'rejectModal') closeRejectModal();
        });
    });
});
</script>
@endpush
