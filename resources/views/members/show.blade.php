@extends('layouts.app')
@section('title', $user->name)
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-accent-100 dark:bg-accent-900/30 flex items-center justify-center text-sm font-bold text-accent-600 dark:text-accent-400 shrink-0">
                {{ $user->initial }}
            </div>
            <div>
                <h1 class="text-2xl font-bold text-primary-900 dark:text-white">{{ $user->name }}</h1>
                <p class="text-sm text-primary-500">{{ $user->email ?? __('messages.na_label') }} @if($user->phone) &middot; {{ $user->phone }} @endif</p>
            </div>
        </div>
    </div>
    <div class="flex gap-2">
        @if(auth()->user()->hasRole('chairperson'))
        <a href="{{ route('admin.users.edit', $user) }}" class="btn-secondary">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            {{ __('messages.edit_member') }}
        </a>
        @endif
        <a href="{{ route('members.index') }}" class="btn-secondary">{{ __('messages.back_to_members') }}</a>
    </div>
</div>

<x-member-financial-snapshot
    :user="$user"
    :total-savings="$totalSavings"
    :social-fund="$socialFundTotal"
    :active-loan-balance="$activeLoanBalance"
    :unpaid-fines="$unpaidFines"
    :last-contribution-date="$lastContributionDate"
/>

<div class="section-grid mb-6">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">{{ __('messages.recent_contributions') }}</h2>
        </div>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.date') }}</th>
                        <th>{{ __('messages.type') }}</th>
                        <th>{{ __('messages.amount') }}</th>
                        <th>{{ __('messages.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contributions as $c)
                    <tr>
                        <td>{{ $c->transaction_date->format('d M Y') }}</td>
                        <td>{{ ucfirst($c->type) }}</td>
                        <td class="font-medium">{{ format_currency($c->amount) }}</td>
                        <td>
                            <x-status-badge :type="$c->status === 'confirmed' ? 'success' : 'warning'" :label="ucfirst($c->status)" />
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <x-empty-state :title="__('messages.no_contributions_yet')" :description="__('messages.no_contributions_desc')" />
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($contributions->count() > 0)
        <div class="card-footer">
            <a href="{{ route('contributions.index', ['user_id' => $user->id]) }}" class="text-sm font-medium text-accent-600 hover:text-accent-700 dark:text-accent-400">{{ __('messages.view_all_contributions') }} &rarr;</a>
        </div>
        @endif
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">{{ __('messages.active_loans') }}</h2>
        </div>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('messages.amount') }}</th>
                        <th>{{ __('messages.total_payable') }}</th>
                        <th>{{ __('messages.paid_label') }}</th>
                        <th>{{ __('messages.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans->whereIn('status', ['active', 'approved']) as $l)
                    <tr>
                        <td class="font-medium">#{{ $l->id }}</td>
                        <td>{{ format_currency($l->amount) }}</td>
                        <td>{{ format_currency($l->total_payable) }}</td>
                        <td>{{ format_currency($l->repayments->sum('amount')) }}</td>
                        <td>
                            @php
                                $badgeTypes = ['pending' => 'warning', 'approved' => 'success', 'active' => 'info', 'rejected' => 'danger', 'completed' => 'success'];
                            @endphp
                            <x-status-badge :type="$badgeTypes[$l->status] ?? 'neutral'" :label="ucfirst($l->status)" />
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <x-empty-state :title="__('messages.active_loans')" :description="__('messages.no_active_loans_desc')" />
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($loans->whereIn('status', ['active', 'approved'])->count() > 0)
        <div class="card-footer">
            <a href="{{ route('loans.index', ['user_id' => $user->id]) }}" class="text-sm font-medium text-accent-600 hover:text-accent-700 dark:text-accent-400">{{ __('messages.view_all_loans') }} &rarr;</a>
        </div>
        @endif
    </div>
</div>

<div class="section-grid mb-6">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">{{ __('messages.fines') }}</h2>
        </div>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.type') }}</th>
                        <th>{{ __('messages.reason_label') }}</th>
                        <th>{{ __('messages.amount') }}</th>
                        <th>{{ __('messages.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fines as $f)
                    <tr>
                        <td>{{ ucfirst($f->type) }}</td>
                        <td class="max-w-[200px] truncate">{{ $f->reason }}</td>
                        <td class="font-medium">{{ format_currency($f->amount) }}</td>
                        <td>
                            <x-status-badge :type="$f->status === 'paid' ? 'success' : 'danger'" :label="ucfirst($f->status)" />
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <x-empty-state :title="__('messages.no_member_fines')" :description="__('messages.no_member_fines_desc')" />
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">{{ __('messages.attendance_label') }}</h2>
        </div>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.meeting_label') }}</th>
                        <th>{{ __('messages.date') }}</th>
                        <th>{{ __('messages.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $a)
                    <tr>
                        <td>{{ $a->meeting->title ?? __('messages.meeting_label') . ' #' . $a->meeting_id }}</td>
                        <td class="text-primary-500">{{ $a->meeting?->meeting_date?->format('d M Y') ?? '—' }}</td>
                        <td>
                            <x-status-badge :type="$a->status === 'present' ? 'success' : ($a->status === 'late' ? 'warning' : 'danger')" :label="ucfirst($a->status)" />
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3">
                            <x-empty-state :title="__('messages.no_attendance_records')" />
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card mb-6">
    <div class="card-header">
        <h2 class="card-title">{{ __('messages.member_loan_history') }}</h2>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('messages.amount') }}</th>
                    <th>{{ __('messages.total_payable') }}</th>
                    <th>{{ __('messages.paid_label') }}</th>
                    <th>{{ __('messages.balance') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th>{{ __('messages.date') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $l)
                @php $paid = $l->repayments->sum('amount'); $balance = max(0, $l->total_payable - $paid); @endphp
                <tr>
                    <td class="font-medium">#{{ $l->id }}</td>
                    <td>{{ format_currency($l->amount) }}</td>
                    <td>{{ format_currency($l->total_payable) }}</td>
                    <td>{{ format_currency($paid) }}</td>
                    <td class="font-medium {{ $balance > 0 ? '' : 'text-success-600' }}">{{ format_currency($balance) }}</td>
                    <td>
                        @php $badgeTypes = ['pending' => 'warning', 'approved' => 'success', 'active' => 'info', 'rejected' => 'danger', 'completed' => 'success']; @endphp
                        <x-status-badge :type="$badgeTypes[$l->status] ?? 'neutral'" :label="ucfirst($l->status)" />
                    </td>
                    <td class="text-primary-500">{{ $l->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('loans.show', $l) }}" class="btn-secondary btn-sm">{{ __('messages.view_loan') }}</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <x-empty-state :title="__('messages.no_loan_history')" :description="__('messages.no_loan_history_desc')" />
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
