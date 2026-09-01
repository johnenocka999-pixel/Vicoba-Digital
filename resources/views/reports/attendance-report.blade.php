@extends('layouts.app')
@section('title', __('messages.attendance_report'))
@section('content')
<x-page-header :title="__('messages.attendance_report')" :subtitle="__('messages.attendance_report_desc')" />

@php
    $present = collect($attendanceStats)->sum('present');
    $late = collect($attendanceStats)->sum('late');
    $absent = collect($attendanceStats)->sum('absent');
    $totalAttendances = $present + $late + $absent;
    $avgAttendance = $totalMeetings > 0 ? round($totalAttendances / $totalMeetings, 1) : 0;
    $memberAttendance = collect($attendanceStats)->sortByDesc(fn($m) => $m['rate']);
@endphp

<div class="stat-grid mb-6">
    <x-kpi-card :title="__('messages.total_meetings')" :value="$totalMeetings" accent="accent">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.present')" :value="$present" accent="success">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.late_label')" :value="$late" accent="warning">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.absent')" :value="$absent" accent="danger">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
</div>

<div class="stat-grid mb-6">
    <x-kpi-card :title="__('messages.avg_attendance_per_meeting')" :value="$avgAttendance" accent="accent">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.attendance_rate')" :value="$totalAttendances > 0 ? round(($present + $late) / $totalAttendances * 100, 1) . '%' : '0%'" accent="accent">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.absentee_rate')" :value="$totalAttendances > 0 ? round($absent / $totalAttendances * 100, 1) . '%' : '0%'" accent="danger">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
        </x-slot:icon>
    </x-kpi-card>
</div>

<div class="card mb-6">
    <div class="card-body">
        <form method="GET" class="toolbar">
            <div class="flex flex-col sm:flex-row gap-3 flex-1">

                <div class="w-full sm:w-44">
                    <input type="date" name="date_from" value="{{ request('date_from', $from) }}" class="form-input">
                </div>
                <div class="w-full sm:w-44">
                    <input type="date" name="date_to" value="{{ request('date_to', $to) }}" class="form-input">
                </div>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-primary">{{ __('messages.generate') }}</button>
                <a href="{{ route('reports.attendance-report') }}" class="btn-secondary">{{ __('messages.reset') }}</a>
            </div>
        </form>
    </div>
</div>

<div class="section-grid mb-6">
    <div class="card md:col-span-2">
        <div class="card-header flex items-center justify-between">
            <h2 class="card-title">{{ __('messages.member_attendance_summary') }}</h2>
            <a href="{{ route('reports.attendance-report.csv', request()->query()) }}" class="btn-secondary btn-sm">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                {{ __('messages.export_csv') }}
            </a>
        </div>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.member_label') }}</th>
                        <th>{{ __('messages.present') }}</th>
                        <th>{{ __('messages.late_label') }}</th>
                        <th>{{ __('messages.absent') }}</th>
                        <th>{{ __('messages.total_label') }}</th>
                        <th>{{ __('messages.rate') }}</th>
                        <th>{{ __('messages.bar') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($memberAttendance as $m)
                    <tr>
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-accent-100 dark:bg-accent-900/30 flex items-center justify-center text-[10px] font-bold text-accent-600 dark:text-accent-400 shrink-0">
                                    {{ $m['user']->initial }}
                                </div>
                                <span>{{ $m['name'] }}</span>
                            </div>
                        </td>
                        <td class="font-medium text-success-600 dark:text-success-400">{{ $m['present'] }}</td>
                        <td class="font-medium text-warning-600 dark:text-warning-400">{{ $m['late'] }}</td>
                        <td class="font-medium text-danger-600 dark:text-danger-400">{{ $m['absent'] }}</td>
                        <td class="font-medium">{{ $m['total'] }}</td>
                        <td>
                            @php
                                $rateColor = $m['rate'] >= 80 ? 'success' : ($m['rate'] >= 50 ? 'warning' : 'danger');
                            @endphp
                            <x-status-badge :type="$rateColor" :label="$m['rate'] . '%'" />
                        </td>
                        <td class="min-w-[120px]">
                            <div class="w-full bg-primary-100 dark:bg-primary-700 rounded-full h-2">
                                <div class="bg-accent-500 h-2 rounded-full" style="width: {{ $m['rate'] }}%"></div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <x-empty-state :title="__('messages.no_attendance_data')" :description="__('messages.no_attendance_data_desc')" />
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">{{ __('messages.meeting_details') }}</h2>
        </div>
        <div class="table-container max-h-[400px] overflow-y-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.date') }}</th>
                        <th>{{ __('messages.meeting') }}</th>
                        <th>{{ __('messages.present') }}</th>
                        <th>{{ __('messages.late_label') }}</th>
                        <th>{{ __('messages.absent') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($meetings as $m)
                    @php
                        $p = $m->attendances->where('status', 'present')->count();
                        $l = $m->attendances->where('status', 'late')->count();
                        $a = $m->attendances->where('status', 'absent')->count();
                    @endphp
                    <tr>
                        <td class="text-primary-500">{{ $m->meeting_date->format('d M Y') }}</td>
                        <td class="font-medium max-w-[150px] truncate">{{ $m->title }}</td>
                        <td class="text-success-600 dark:text-success-400">{{ $p }}</td>
                        <td class="text-warning-600 dark:text-warning-400">{{ $l }}</td>
                        <td class="text-danger-600 dark:text-danger-400">{{ $a }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <x-empty-state :title="__('messages.no_meetings')" />
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($meetings->count() > 0)
        <div class="p-4 bg-primary-50 dark:bg-primary-700/30 border-t border-primary-100 dark:border-primary-600">
            <div class="flex justify-between text-sm">
                <span class="text-primary-500">{{ __('messages.total_meetings') }}: {{ $totalMeetings }}</span>
                <span class="font-medium">{{ __('messages.avg_label') }}: {{ number_format($avgAttendance, 1) }} {{ __('messages.per_meeting') }}</span>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
