@extends('layouts.app')
@section('title', __('messages.reports'))
@section('content')
<x-page-header :title="__('messages.reports')" :subtitle="__('messages.reports_subtitle')" />

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div class="card hover:shadow-md transition-shadow">
        <div class="card-body">
            <div class="kpi-icon bg-accent-100 dark:bg-accent-900/50 text-accent-600 dark:text-accent-400 mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
            </div>
            <h3 class="text-base font-semibold text-primary-900 dark:text-gray-100 mb-1">{{ __('messages.contribution_summary') }}</h3>
            <p class="text-sm text-primary-500 dark:text-gray-400 mb-4">{{ __('messages.contribution_summary_desc') }}</p>
            <form method="GET" action="{{ route('reports.group-statement') }}" class="space-y-3">
                <input type="hidden" name="group_id" value="{{ defaultGroupId() }}">
                <p class="text-sm text-primary-700 dark:text-gray-300 font-medium">{{ defaultGroup()?->name ?? __('messages.no_group') }}</p>
                <div class="grid grid-cols-2 gap-2">
                    <input type="date" name="date_from" class="form-input text-sm" placeholder="{{ __('messages.from_label') }}">
                    <input type="date" name="date_to" class="form-input text-sm" placeholder="{{ __('messages.to_label') }}">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <button type="submit" class="btn-primary btn-sm">{{ __('messages.open_report') }}</button>
                    <a href="{{ route('reports.group-statement.csv') }}" class="btn-secondary btn-sm text-center">{{ __('messages.download_csv') }}</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card hover:shadow-md transition-shadow">
        <div class="card-body">
            <div class="kpi-icon bg-accent-100 dark:bg-accent-900/50 text-accent-600 dark:text-accent-400 mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <h3 class="text-base font-semibold text-primary-900 dark:text-gray-100 mb-1">{{ __('messages.member_statement') }}</h3>
            <p class="text-sm text-primary-500 dark:text-gray-400 mb-4">{{ __('messages.member_statement_desc') }}</p>
            <form method="GET" action="{{ route('reports.member-statement') }}" class="space-y-3">
                <div>
                    <select name="user_id" class="form-select text-sm">
                        <option value="">{{ __('messages.my_statement') }}</option>
                        @if(auth()->user()->hasRole('chairperson'))
                        @foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                        @endif
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <input type="date" name="date_from" class="form-input text-sm" placeholder="{{ __('messages.from_label') }}">
                    <input type="date" name="date_to" class="form-input text-sm" placeholder="{{ __('messages.to_label') }}">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <button type="submit" class="btn-primary btn-sm">{{ __('messages.open_report') }}</button>
                    <a href="{{ route('reports.member-statement.csv') }}" class="btn-secondary btn-sm text-center">{{ __('messages.download_csv') }}</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card hover:shadow-md transition-shadow">
        <div class="card-body">
            <div class="kpi-icon bg-accent-100 dark:bg-accent-900/50 text-accent-600 dark:text-accent-400 mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <h3 class="text-base font-semibold text-primary-900 dark:text-gray-100 mb-1">{{ __('messages.loan_status_report') }}</h3>
            <p class="text-sm text-primary-500 dark:text-gray-400 mb-4">{{ __('messages.loan_status_report_desc') }}</p>
            <form method="GET" action="{{ route('reports.loan-report') }}" class="space-y-3">
                <input type="hidden" name="group_id" value="{{ defaultGroupId() }}">
                <p class="text-sm text-primary-700 dark:text-gray-300 font-medium">{{ defaultGroup()?->name ?? __('messages.no_group') }}</p>
                <div class="grid grid-cols-2 gap-2 pt-1">
                    <button type="submit" class="btn-primary btn-sm">{{ __('messages.open_report') }}</button>
                    <a href="{{ route('reports.loan-report.csv') }}" class="btn-secondary btn-sm text-center">{{ __('messages.download_csv') }}</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card hover:shadow-md transition-shadow">
        <div class="card-body">
            <div class="kpi-icon bg-warning-100 dark:bg-warning-900/50 text-warning-600 dark:text-warning-400 mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="text-base font-semibold text-primary-900 dark:text-gray-100 mb-1">{{ __('messages.overdue_repayments_report') }}</h3>
            <p class="text-sm text-primary-500 dark:text-gray-400 mb-4">{{ __('messages.overdue_repayments_desc') }}</p>
            <div class="space-y-3">
                <form method="GET" action="{{ route('reports.overdue-repayments') }}">
                    <input type="hidden" name="group_id" value="{{ defaultGroupId() }}">
                    <p class="text-sm text-primary-700 dark:text-gray-300 font-medium mb-2">{{ defaultGroup()?->name ?? __('messages.no_group') }}</p>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="submit" class="btn-primary btn-sm">{{ __('messages.open_report') }}</button>
                        <a href="{{ route('reports.overdue-repayments.csv') }}" class="btn-secondary btn-sm text-center">{{ __('messages.download_csv') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card hover:shadow-md transition-shadow">
        <div class="card-body">
            <div class="kpi-icon bg-danger-100 dark:bg-danger-900/50 text-danger-600 dark:text-danger-400 mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21l-7-5-7 5V5a2 2 0 012-2h10a2 2 0 012 2v16l-7-5z"/></svg>
            </div>
            <h3 class="text-base font-semibold text-primary-900 dark:text-gray-100 mb-1">{{ __('messages.fines_report') }}</h3>
            <p class="text-sm text-primary-500 dark:text-gray-400 mb-4">{{ __('messages.fines_report_desc') }}</p>
            <form method="GET" action="{{ route('reports.fines-report') }}" class="space-y-3">
                <input type="hidden" name="group_id" value="{{ defaultGroupId() }}">
                <p class="text-sm text-primary-700 dark:text-gray-300 font-medium">{{ defaultGroup()?->name ?? __('messages.no_group') }}</p>
                <div class="grid grid-cols-2 gap-2">
                    <button type="submit" class="btn-primary btn-sm">{{ __('messages.open_report') }}</button>
                    <a href="{{ route('reports.fines-report.csv') }}" class="btn-secondary btn-sm text-center">{{ __('messages.download_csv') }}</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card hover:shadow-md transition-shadow">
        <div class="card-body">
            <div class="kpi-icon bg-accent-100 dark:bg-accent-900/50 text-accent-600 dark:text-accent-400 mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            </div>
            <h3 class="text-base font-semibold text-primary-900 dark:text-gray-100 mb-1">{{ __('messages.attendance_report') }}</h3>
            <p class="text-sm text-primary-500 dark:text-gray-400 mb-4">{{ __('messages.attendance_report_desc') }}</p>
            <form method="GET" action="{{ route('reports.attendance-report') }}" class="space-y-3">
                <input type="hidden" name="group_id" value="{{ defaultGroupId() }}">
                <p class="text-sm text-primary-700 dark:text-gray-300 font-medium">{{ defaultGroup()?->name ?? __('messages.no_group') }}</p>
                <div class="grid grid-cols-2 gap-2">
                    <button type="submit" class="btn-primary btn-sm">{{ __('messages.open_report') }}</button>
                    <a href="{{ route('reports.attendance-report.csv') }}" class="btn-secondary btn-sm text-center">{{ __('messages.download_csv') }}</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card hover:shadow-md transition-shadow">
        <div class="card-body">
            <div class="kpi-icon bg-danger-100 dark:bg-danger-900/50 text-danger-600 dark:text-danger-400 mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="text-base font-semibold text-primary-900 dark:text-gray-100 mb-1">{{ __('messages.loan_aging_report') }}</h3>
            <p class="text-sm text-primary-500 dark:text-gray-400 mb-4">{{ __('messages.loan_aging_report_desc') }}</p>
            <div class="space-y-3">
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('reports.loan-aging') }}" class="btn-primary btn-sm text-center">{{ __('messages.open_report') }}</a>
                    <a href="{{ route('reports.loan-aging.csv') }}" class="btn-secondary btn-sm text-center">{{ __('messages.download_csv') }}</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card hover:shadow-md transition-shadow">
        <div class="card-body">
            <div class="kpi-icon bg-success-100 dark:bg-success-900/50 text-success-600 dark:text-success-400 mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            </div>
            <h3 class="text-base font-semibold text-primary-900 dark:text-gray-100 mb-1">{{ __('messages.profit_loss_report') }}</h3>
            <p class="text-sm text-primary-500 dark:text-gray-400 mb-4">{{ __('messages.profit_loss_report_desc') }}</p>
            <form method="GET" action="{{ route('reports.profit-loss') }}" class="space-y-3">
                <div class="grid grid-cols-2 gap-2">
                    <input type="date" name="date_from" class="form-input text-sm" placeholder="{{ __('messages.from_label') }}">
                    <input type="date" name="date_to" class="form-input text-sm" placeholder="{{ __('messages.to_label') }}">
                </div>
                <button type="submit" class="btn-primary btn-sm w-full">{{ __('messages.open_report') }}</button>
            </form>
        </div>
    </div>

    <div class="card hover:shadow-md transition-shadow">
        <div class="card-body">
            <div class="kpi-icon bg-accent-100 dark:bg-accent-900/50 text-accent-600 dark:text-accent-400 mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
            <h3 class="text-base font-semibold text-primary-900 dark:text-gray-100 mb-1">{{ __('messages.financial_statement') }}</h3>
            <p class="text-sm text-primary-500 dark:text-gray-400 mb-4">{{ __('messages.financial_statement_desc') }}</p>
            <div class="grid grid-cols-1 gap-2">
                <a href="{{ route('reports.financial-statement') }}" class="btn-primary btn-sm text-center">{{ __('messages.open_report') }}</a>
            </div>
        </div>
    </div>

    <div class="card hover:shadow-md transition-shadow">
        <div class="card-body">
            <div class="kpi-icon bg-accent-100 dark:bg-accent-900/50 text-accent-600 dark:text-accent-400 mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <h3 class="text-base font-semibold text-primary-900 dark:text-gray-100 mb-1">{{ __('messages.member_passbook') }}</h3>
            <p class="text-sm text-primary-500 dark:text-gray-400 mb-4">{{ __('messages.member_passbook_desc') }}</p>
            <form method="GET" action="{{ route('reports.member-passbook') }}" class="space-y-3">
                <select name="user_id" class="form-select text-sm">
                    <option value="">{{ __('messages.select_member') }}</option>
                    @if(auth()->user()->hasRole('chairperson'))
                    @foreach($users as $u)
                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                    @endforeach
                    @endif
                </select>
                <button type="submit" class="btn-primary btn-sm w-full">{{ __('messages.view_statement') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
