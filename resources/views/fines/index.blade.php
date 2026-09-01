@extends('layouts.app')
@php $isMine = request('mine'); @endphp
@section('title', $isMine ? __('messages.my_fines') : __('messages.fines'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="$isMine ? __('messages.my_fines') : __('messages.fines')" :subtitle="$isMine ? __('messages.my_fines_subtitle') : __('messages.fines_subtitle')" />
    @if(auth()->user()->hasRole('treasurer'))
    <button onclick="document.getElementById('createFineModal').classList.remove('hidden')" class="btn-primary shrink-0">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        {{ __('messages.issue_fine') }}
    </button>
    @endif
</div>

<div class="stat-grid">
    <x-kpi-card :title="__('messages.total_outstanding_fines')" :value="format_currency($totalOutstanding)" accent="accent" />
    <x-kpi-card :title="__('messages.fines_this_month')" :value="format_currency($finesThisMonth)" accent="success" />
    <x-kpi-card :title="__('messages.unpaid_fine_count')" :value="$unpaidCount" accent="warning" />
    @if(! $isMine)
    <x-kpi-card :title="__('messages.members_with_fines')" :value="$membersWithFines" accent="danger" />
    @else
    <x-kpi-card :title="__('messages.your_fines_count')" :value="$unpaidCount" accent="danger" />
    @endif
</div>

<x-section-block :title="__('messages.filter_fines')" :subtitle="__('messages.filter_fines_subtitle')">
<div class="card">
    <div class="card-body">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
            <div>
                <label class="form-label">{{ __('messages.fine_type_label') }}</label>
                <select name="type" class="form-select">
                    <option value="">{{ __('messages.all_types') }}</option>
                    <option value="late_contribution" {{ request('type') === 'late_contribution' ? 'selected' : '' }}>{{ __('messages.late_contribution') }}</option>
                    <option value="missed_meeting" {{ request('type') === 'missed_meeting' ? 'selected' : '' }}>{{ __('messages.missed_meeting') }}</option>
                    <option value="late_loan" {{ request('type') === 'late_loan' ? 'selected' : '' }}>{{ __('messages.late_loan') }}</option>
                </select>
            </div>
            <div>
                <label class="form-label">{{ __('messages.status') }}</label>
                <select name="status" class="form-select">
                    <option value="">{{ __('messages.all_statuses_fines') }}</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>{{ __('messages.pending_label') }}</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>{{ __('messages.paid_label') }}</option>
                    <option value="waived" {{ request('status') === 'waived' ? 'selected' : '' }}>{{ __('messages.waived_label') }}</option>
                </select>
            </div>
            <div>
                <label class="form-label">{{ __('messages.member_label') }}</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-input" placeholder="{{ __('messages.search_name_placeholder') }}">
            </div>
            <div>
                <label class="form-label">{{ __('messages.from_label') }}</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">{{ __('messages.to_label') }}</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-input">
            </div>
            <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-5">
                <button type="submit" class="btn-primary">{{ __('messages.filter') }}</button>
                <a href="{{ route('fines.index') }}" class="btn-secondary">{{ __('messages.reset') }}</a>
            </div>
        </form>
    </div>
</div>
</x-section-block>

<x-section-block :title="__('messages.fine_records')" :subtitle="__('messages.fine_records_subtitle')">
<div class="card">
    <div class="card-body p-0">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.fine_ref') }}</th>
                        <th>{{ __('messages.member_label') }}</th>
                        <th>{{ __('messages.fine_type') }}</th>
                        <th>{{ __('messages.related_record') }}</th>
                        <th>{{ __('messages.amount') }}</th>
                        <th>{{ __('messages.date_issued') }}</th>
                        <th>{{ __('messages.status') }}</th>
                        <th>{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fines as $fine)
                    <tr>
                        <td class="font-mono text-xs">#FIN-{{ str_pad($fine->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <div class="flex items-center space-x-2">
                                <div class="w-7 h-7 rounded-full bg-accent-100 dark:bg-accent-900/50 flex items-center justify-center text-xs font-semibold text-accent-700 dark:text-accent-300 shrink-0">
                                    {{ strtoupper(substr($fine->user->name, 0, 1)) }}
                                </div>
                                <span>{{ $fine->user->name }}</span>
                            </div>
                        </td>
                        <td><x-status-badge type="info" :label="str_replace('_', ' ', ucfirst($fine->type))" /></td>
                        <td class="text-primary-500 dark:text-gray-400">{{ str_replace('_', ' ', ucfirst($fine->type)) }}</td>
                        <td class="font-medium">{{ format_currency($fine->amount) }}</td>
                        <td>{{ $fine->created_at->format('d M Y') }}</td>
                        <td>
                            @php
                                $badgeType = match($fine->status) {
                                    'paid' => 'success',
                                    'waived' => 'neutral',
                                    default => 'warning',
                                };
                            @endphp
                            <x-status-badge :type="$badgeType" :label="ucfirst($fine->status)" />
                        </td>
                        <td>
                            @if($fine->status === 'pending' && auth()->user()->hasRole('treasurer'))
                            <x-confirm-dialog formAction="{{ route('fines.pay', $fine) }}" :title="__('messages.mark_paid_label')" :message="__('messages.mark_paid_confirm')" type="info" :confirmLabel="__('messages.mark_paid_label')">
                                <button type="button" class="btn-success btn-sm">{{ __('messages.mark_paid_label') }}</button>
                            </x-confirm-dialog>
                            @else
                            <span class="text-xs text-primary-500 dark:text-gray-400">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <x-empty-state :title="__('messages.no_fines')" :description="__('messages.no_fines_desc')" />
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($fines->hasPages())
    <div class="px-5 py-4 border-t border-primary-100 dark:border-primary-600">
        {{ $fines->appends(request()->query())->links() }}
    </div>
    @endif
</div>
</x-section-block>

@if(auth()->user()->hasRole('treasurer'))
<div id="createFineModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden" onclick="if(event.target===this)this.classList.add('hidden')">
    <div class="card w-full max-w-md mx-4" onclick="event.stopPropagation()">
        <div class="card-header flex justify-between items-center">
            <h3 class="card-title">{{ __('messages.issue_fine_title') }}</h3>
            <button type="button" onclick="document.getElementById('createFineModal').classList.add('hidden')" class="text-primary-500 hover:text-primary-600 dark:text-gray-400 dark:hover:text-gray-200">&times;</button>
        </div>
        <form method="POST" action="{{ route('fines.store') }}">
            @csrf
            <div class="card-body space-y-4">
                <input type="hidden" name="group_id" value="{{ defaultGroupId() }}">
                <div>
                    <label class="form-label">{{ __('messages.member_label') }}</label>
                    <select name="user_id" id="fine-user-id" required class="form-select">
                        <option value="">{{ __('messages.select_member') }}</option>
                        @foreach($members as $m)
                        <option value="{{ $m->user_id }}">{{ $m->user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">{{ __('messages.fine_type_label') }}</label>
                    <select name="type" required class="form-select">
                        <option value="late_contribution">{{ __('messages.late_contribution') }}</option>
                        <option value="missed_meeting">{{ __('messages.missed_meeting') }}</option>
                        <option value="late_loan">{{ __('messages.late_loan') }}</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">{{ __('messages.amount_tsh') }}</label>
                    <input type="number" name="amount" min="1" required class="form-input" placeholder="{{ __('messages.placeholder_fine_amount') }}">
                </div>
                <div>
                    <label class="form-label">{{ __('messages.reason_label') }}</label>
                    <textarea name="reason" rows="2" class="form-textarea" placeholder="{{ __('messages.reason_placeholder') }}"></textarea>
                </div>
            </div>
            <div class="card-header border-t border-primary-100 dark:border-primary-600 flex justify-end space-x-3">
                <button type="button" onclick="document.getElementById('createFineModal').classList.add('hidden')" class="btn-secondary">{{ __('messages.cancel') }}</button>
                <button type="submit" class="btn-primary">{{ __('messages.apply_fine_btn') }}</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection


