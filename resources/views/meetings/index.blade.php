@extends('layouts.app')
@section('title', __('messages.meetings'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <x-page-header
        :title="__('messages.meetings')"
        :subtitle="__('messages.meetings_subtitle')"
    />
    @if(auth()->user()->hasRole('secretary') || auth()->user()->hasRole('chairperson'))
    <a href="{{ route('meetings.create') }}" class="btn-primary shrink-0">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        {{ __('messages.schedule_meeting') }}
    </a>
    @endif
</div>

@php
    $upcoming = $stats->upcoming_meetings ?? $meetings->where('status', 'scheduled')->count() ?? 0;
    $heldThisMonth = $stats->held_this_month ?? 0;
    $avgRate = $stats->avg_attendance_rate ?? '—';
    $missed = $stats->missed_attendance ?? 0;
@endphp

<div class="stat-grid">
    <x-kpi-card :title="__('messages.upcoming_meetings_label')" :value="$upcoming" accent="accent">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.meetings_held_this_month')" :value="$heldThisMonth" accent="success">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.average_attendance_rate')" :value="$avgRate" accent="info">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.missed_attendance')" :value="$missed" accent="danger">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
</div>

<div class="card">
    <div class="card-body">
        <div class="toolbar">
            <form method="GET" class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                <div class="relative">
                    <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-primary-500 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-input pl-10 w-full sm:w-56" placeholder="{{ __('messages.search_meetings_placeholder') }}">
                </div>
                <select name="status" class="form-select w-full sm:w-40">
                    <option value="">{{ __('messages.all_statuses') }}</option>
                    <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>{{ __('messages.scheduled_label') }}</option>
                    <option value="ongoing" {{ request('status') === 'ongoing' ? 'selected' : '' }}>{{ __('messages.ongoing_label') }}</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>{{ __('messages.completed') }}</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>{{ __('messages.cancelled_label') }}</option>
                </select>
                <button type="submit" class="btn-primary btn-sm">{{ __('messages.filter') }}</button>
                <a href="{{ route('meetings.index') }}" class="btn-secondary btn-sm">{{ __('messages.reset') }}</a>
            </form>
        </div>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.title_label') }}</th>
                        <th>{{ __('messages.date_label') }}</th>
                        <th>{{ __('messages.time_label') }}</th>
                        <th>{{ __('messages.location_label') }}</th>
                        <th>{{ __('messages.attendance_label') }}</th>
                        <th>{{ __('messages.status_label') }}</th>
                        <th class="text-right">{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($meetings as $meeting)
                    <tr>
                        <td class="font-medium text-primary-900 dark:text-white">{{ $meeting->title }}</td>
                        <td>{{ $meeting->meeting_date->format('d M Y') }}</td>
                        <td>{{ $meeting->meeting_date->format('H:i') }}</td>
                        <td>{{ $meeting->location ?? '—' }}</td>
                        <td>
                            @php $total = $meeting->attendances_count ?? $meeting->attendances->count(); @endphp
                            @php $present = $meeting->attendances->where('status', 'present')->count(); @endphp
                            <span class="text-sm">{{ $present }}/{{ $total }}</span>
                        </td>
                        <td>
                            @php
                                $badgeType = match($meeting->status) {
                                    'completed' => 'success',
                                    'cancelled' => 'danger',
                                    'ongoing' => 'warning',
                                    default => 'info',
                                };
                            @endphp
                            <x-status-badge :type="$badgeType" :label="ucfirst($meeting->status)" />
                        </td>
                        <td class="text-right">
                            <a href="{{ route('meetings.show', $meeting) }}" class="btn-primary btn-sm">{{ __('messages.manage_label') }}</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <x-empty-state :title="__('messages.no_meetings_found')" :description="__('messages.no_meetings_found_desc')">
                                <a href="{{ route('meetings.create') }}" class="btn-primary mt-4">{{ __('messages.schedule_meeting') }}</a>
                            </x-empty-state>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($meetings, 'links'))
        <div class="mt-4">
            {{ $meetings->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
