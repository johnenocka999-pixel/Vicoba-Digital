@extends('layouts.app')
@section('title', __('messages.withdrawal_requests'))
@section('content')
<x-page-header :title="__('messages.withdrawal_requests')" :subtitle="__('messages.withdrawal_requests_subtitle')" />

@if(auth()->user()->hasRole('chairperson') && $pendingRequests->isNotEmpty())
<div class="card mb-6 border-danger-300 dark:border-danger-700">
    <div class="card-header bg-danger-50 dark:bg-danger-900/20">
        <h3 class="card-title text-danger-700 dark:text-danger-300">{{ __('messages.pending_approval') }} ({{ $pendingRequests->count() }})</h3>
    </div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.member_label') }}</th>
                        <th>{{ __('messages.amount') }}</th>
                        <th>{{ __('messages.requested_date') }}</th>
                        <th>{{ __('messages.notes_label') }}</th>
                        <th>{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingRequests as $req)
                    <tr>
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-accent-100 dark:bg-accent-900/30 flex items-center justify-center text-[10px] font-bold text-accent-600 dark:text-accent-400">
                                    {{ strtoupper(substr($req->user->name, 0, 2)) }}
                                </div>
                                <span>{{ $req->user->name }}</span>
                            </div>
                        </td>
                        <td class="font-medium">{{ format_currency($req->amount) }}</td>
                        <td class="text-primary-500">{{ $req->created_at->format('d M Y H:i') }}</td>
                        <td class="max-w-[200px] truncate text-primary-500">{{ $req->notes ?? '—' }}</td>
                        <td>
                            <div class="flex gap-2">
                                <form method="POST" action="{{ route('withdrawals.requests.approve', $req) }}">
                                    @csrf
                                    <button type="submit" class="btn-success btn-sm" onclick="return confirm('{{ __('messages.confirm_approve_withdrawal') }}')">
                                        {{ __('messages.approve') }}
                                    </button>
                                </form>
                                <button onclick="document.getElementById('reject-modal-{{ $req->id }}').classList.remove('hidden')" class="btn-danger btn-sm">
                                    {{ __('messages.reject') }}
                                </button>
                            </div>
                            <div id="reject-modal-{{ $req->id }}" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden" onclick="if(event.target===this)this.classList.add('hidden')">
                                <div class="card w-full max-w-md mx-4" onclick="event.stopPropagation()">
                                    <div class="card-header">
                                        <h3 class="card-title">{{ __('messages.reject_withdrawal') }}</h3>
                                    </div>
                                    <form method="POST" action="{{ route('withdrawals.requests.reject', $req) }}">
                                        @csrf
                                        <div class="card-body space-y-4">
                                            <p class="text-sm text-primary-500">{{ __('messages.reject_withdrawal_confirm', ['name' => $req->user->name, 'amount' => format_currency($req->amount)]) }}</p>
                                            <div>
                                                <label class="form-label">{{ __('messages.rejection_reason') }}</label>
                                                <textarea name="rejection_reason" rows="3" class="form-input" required></textarea>
                                            </div>
                                        </div>
                                        <div class="card-header border-t border-primary-100 dark:border-primary-600 flex justify-end gap-3">
                                            <button type="button" onclick="document.getElementById('reject-modal-{{ $req->id }}').classList.add('hidden')" class="btn-secondary">{{ __('messages.cancel') }}</button>
                                            <button type="submit" class="btn-danger">{{ __('messages.reject') }}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<div class="card mb-6">
    <div class="card-header flex justify-between items-center">
        <h3 class="card-title">{{ __('messages.withdrawal_history') }}</h3>
        @if(!auth()->user()->hasRole('chairperson'))
        <button onclick="document.getElementById('withdraw-modal').classList.remove('hidden')" class="btn-primary btn-sm">{{ __('messages.request_withdrawal') }}</button>
        @endif
    </div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.ref') }}</th>
                        <th>{{ __('messages.member_label') }}</th>
                        <th>{{ __('messages.amount') }}</th>
                        <th>{{ __('messages.status') }}</th>
                        <th>{{ __('messages.requested_date') }}</th>
                        <th>{{ __('messages.notes_label') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($allRequests as $req)
                    <tr>
                        <td class="font-medium">#{{ $req->id }}</td>
                        <td>{{ $req->user->name }}</td>
                        <td class="font-medium">{{ format_currency($req->amount) }}</td>
                        <td>
                            <x-status-badge :type="$req->status === 'approved' ? 'success' : ($req->status === 'rejected' ? 'danger' : 'warning')" :label="ucfirst($req->status)" />
                        </td>
                        <td class="text-primary-500">{{ $req->created_at->format('d M Y') }}</td>
                        <td class="max-w-[200px] truncate text-primary-500">{{ $req->rejection_reason ?? $req->notes ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <x-empty-state :title="__('messages.no_withdrawal_requests')" :description="__('messages.no_withdrawal_requests_desc')" />
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($allRequests instanceof \Illuminate\Pagination\LengthAwarePaginator && $allRequests->hasPages())
    <div class="px-4 py-3 border-t border-primary-100 dark:border-primary-600">
        {{ $allRequests->links() }}
    </div>
    @endif
</div>

@if(!auth()->user()->hasRole('chairperson'))
<div id="withdraw-modal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden" onclick="if(event.target===this)this.classList.add('hidden')">
    <div class="card w-full max-w-md mx-4" onclick="event.stopPropagation()">
        <div class="card-header flex justify-between items-center">
            <h3 class="card-title">{{ __('messages.request_withdrawal') }}</h3>
            <button type="button" onclick="document.getElementById('withdraw-modal').classList.add('hidden')" class="text-primary-400 hover:text-primary-600 text-2xl leading-none">&times;</button>
        </div>
        <form method="POST" action="{{ route('withdrawals.requests.store') }}">
            @csrf
            <div class="card-body space-y-4">
                <div>
                    <label class="form-label">{{ __('messages.group') }}</label>
                    <p class="text-primary-700 dark:text-gray-300 font-medium">{{ defaultGroup()?->name ?? __('messages.no_group') }}</p>
                </div>
                <div class="p-4 bg-warning-50 dark:bg-warning-900/20 rounded-xl border border-warning-200 dark:border-warning-800">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-warning-600 dark:text-warning-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                        <div>
                            <p class="text-sm font-medium text-warning-700 dark:text-warning-300">{{ __('messages.important') }}</p>
                            <p class="text-xs text-warning-600 dark:text-warning-400 mt-1">{{ __('messages.withdraw_warning') }}</p>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="form-label">{{ __('messages.notes_label') }}</label>
                    <textarea name="notes" rows="2" class="form-input" placeholder="{{ __('messages.withdrawal_notes_placeholder') }}"></textarea>
                </div>
            </div>
            <div class="card-header border-t border-primary-100 dark:border-primary-600 flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('withdraw-modal').classList.add('hidden')" class="btn-secondary">{{ __('messages.cancel') }}</button>
                <button type="submit" class="btn-danger">{{ __('messages.request_withdrawal') }}</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
