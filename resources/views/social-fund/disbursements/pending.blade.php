@extends('layouts.app')
@section('title', __('messages.pending_disbursement_requests'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="__('messages.pending_disbursement_requests')" :subtitle="__('messages.pending_disbursement_desc')" />
    <a href="{{ route('social-fund.disbursements.index') }}" class="btn-secondary">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        {{ __('messages.back_to_disbursements') }}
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
                    <th>{{ __('messages.beneficiary') }}</th>
                    <th>{{ __('messages.date') }}</th>
                    <th>{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendingDisbursements as $d)
                <tr>
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-accent-100 dark:bg-accent-900/30 flex items-center justify-center text-xs font-bold text-accent-600 dark:text-accent-400 shrink-0">
                                {{ strtoupper(substr($d->user->name, 0, 2)) }}
                            </div>
                            <div>
                                <span class="font-medium text-primary-900 dark:text-white">{{ $d->user->name }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="font-medium">{{ format_currency($d->amount) }}</td>
                    <td class="max-w-[180px] truncate" title="{{ $d->purpose }}">{{ $d->purpose }}</td>
                    <td>{{ $d->beneficiary ?? '—' }}</td>
                    <td class="text-primary-500">{{ $d->created_at->format('d M Y') }}</td>
                    <td>
                        <div class="flex gap-2">
                            <button type="button" onclick="openApproveModal({{ $d->id }}, '{{ $d->user->name }}', '{{ number_format($d->amount) }}', '{{ addslashes($d->purpose) }}')" class="btn-primary btn-sm">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                {{ __('messages.approve') }}
                            </button>
                            <button type="button" onclick="openRejectModal({{ $d->id }}, '{{ $d->user->name }}', '{{ number_format($d->amount) }}', '{{ addslashes($d->purpose) }}')" class="btn-danger btn-sm">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                {{ __('messages.reject') }}
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <x-empty-state :title="__('messages.all_clear')" :description="__('messages.no_pending_disbursements_desc')">
                            <a href="{{ route('social-fund.disbursements.index') }}" class="btn-secondary mt-4">{{ __('messages.view_all_disbursements') }}</a>
                        </x-empty-state>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Approve Modal --}}
<div id="approveModal" class="fixed inset-0 z-50 flex items-center justify-center hidden" x-cloak>
    <div class="fixed inset-0 bg-black/40" onclick="closeApproveModal()"></div>
    <div class="relative bg-white dark:bg-primary-800 rounded-xl shadow-2xl max-w-md w-full mx-4 p-6">
        <h3 class="text-lg font-semibold text-primary-900 dark:text-white mb-2">{{ __('messages.approve_disbursement') }}</h3>
        <p class="text-sm text-primary-500 mb-1">{{ __('messages.approve_disbursement_for') }} <span id="approveMemberName" class="font-medium text-primary-700 dark:text-primary-200"></span></p>
        <p class="text-sm text-primary-500 mb-1">{{ __('messages.purpose_label') }}: <span id="approvePurpose" class="font-medium text-primary-700 dark:text-primary-200"></span></p>
        <p class="text-sm text-primary-500 mb-5">{{ __('messages.amount_label') }}: <span id="approveAmount" class="font-bold text-accent-600"></span></p>
        <form method="POST" action="" id="approveForm">
            @csrf
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeApproveModal()" class="btn-secondary">{{ __('messages.cancel') }}</button>
                <button type="submit" class="btn-primary">{{ __('messages.confirm_approval') }}</button>
            </div>
        </form>
    </div>
</div>

{{-- Reject Modal --}}
<div id="rejectModal" class="fixed inset-0 z-50 flex items-center justify-center hidden" x-cloak>
    <div class="fixed inset-0 bg-black/40" onclick="closeRejectModal()"></div>
    <div class="relative bg-white dark:bg-primary-800 rounded-xl shadow-2xl max-w-md w-full mx-4 p-6">
        <h3 class="text-lg font-semibold text-primary-900 dark:text-white mb-2">{{ __('messages.reject_disbursement') }}</h3>
        <p class="text-sm text-primary-500 mb-1">{{ __('messages.rejecting_disbursement_for') }} <span id="rejectMemberName" class="font-medium text-primary-700 dark:text-primary-200"></span></p>
        <p class="text-sm text-primary-500 mb-1">{{ __('messages.purpose_label') }}: <span id="rejectPurpose" class="font-medium text-primary-700 dark:text-primary-200"></span></p>
        <p class="text-sm text-primary-500 mb-5">{{ __('messages.amount_label') }}: <span id="rejectAmount" class="font-medium text-primary-700 dark:text-primary-200"></span></p>
        <form method="POST" action="" id="rejectForm">
            @csrf
            <div class="mb-4">
                <label for="rejectReason" class="form-label">{{ __('messages.rejection_reason_required') }}</label>
                <textarea name="rejection_reason" id="rejectReason" rows="3" class="form-input" placeholder="{{ __('messages.placeholder_rejection_reason') }}" required></textarea>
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
function openApproveModal(id, name, amount, purpose) {
    document.getElementById('approveForm').action = '{{ url("social-fund/disbursements") }}/' + id + '/approve';
    document.getElementById('approveMemberName').textContent = name;
    document.getElementById('approveAmount').textContent = 'TSh ' + amount;
    document.getElementById('approvePurpose').textContent = purpose;
    document.getElementById('approveModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closeApproveModal() {
    document.getElementById('approveModal').classList.add('hidden');
    document.body.style.overflow = '';
}
function openRejectModal(id, name, amount, purpose) {
    document.getElementById('rejectForm').action = '{{ url("social-fund/disbursements") }}/' + id + '/reject';
    document.getElementById('rejectMemberName').textContent = name;
    document.getElementById('rejectAmount').textContent = 'TSh ' + amount;
    document.getElementById('rejectPurpose').textContent = purpose;
    document.getElementById('rejectModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
    document.getElementById('rejectReason').value = '';
    document.body.style.overflow = '';
}
</script>
@endpush
