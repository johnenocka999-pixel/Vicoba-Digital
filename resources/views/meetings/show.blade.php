@extends('layouts.app')
@section('title', $meeting->title)
@section('content')
@php
    $badgeType = match($meeting->status) {
        'completed' => 'success',
        'cancelled' => 'danger',
        'ongoing' => 'warning',
        default => 'info',
    };
@endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div class="flex items-center gap-3 flex-wrap">
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white">{{ $meeting->title }}</h1>
            <p class="text-sm text-primary-500">{{ $meeting->meeting_date->format('l, d F Y H:i') }} &middot; {{ $meeting->location ?? __('messages.no_location_set') }}</p>
        </div>
        <x-status-badge :type="$badgeType" :label="ucfirst($meeting->status)" />
    </div>
    <div class="flex items-center gap-2">
        @if(auth()->id() !== $meeting->created_by)
        <form method="POST" action="{{ route('meetings.check-in', $meeting) }}">
            @csrf
            @if($myAttendance && $myAttendance->status === 'present' && $myAttendance->checked_in_at)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-success-100 text-success-700 dark:bg-success-900/50 dark:text-success-300">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ __('messages.checked_in') }}
                </span>
            @elseif($meeting->status !== 'cancelled')
                <button type="submit" class="btn-success btn-sm">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ __('messages.check_in') }}
                </button>
            @endif
        </form>
        @endif
        @if($meeting->minutes)
        <a href="{{ route('meetings.export-pdf', $meeting) }}" class="btn-secondary btn-sm">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            {{ __('messages.export_pdf') }}
        </a>
        @endif
        <a href="{{ route('meetings.edit', $meeting) }}" class="btn-secondary btn-sm">{{ __('messages.edit') }}</a>
        <a href="{{ route('meetings.index') }}" class="btn-secondary btn-sm">{{ __('messages.back_to_list') }}</a>
    </div>
</div>

@php
    $totalAtt = $meeting->attendances->count();
    $presentCount = $meeting->attendances->where('status', 'present')->count();
    $absentCount = $meeting->attendances->where('status', 'absent')->count();
    $excusedCount = $meeting->attendances->where('status', 'excused')->count();
@endphp

<div class="section-grid mb-6">
    <div class="card lg:col-span-2">
        <div class="card-header">
            <h2 class="card-title">{{ __('messages.meeting_information') }}</h2>
        </div>
        <div class="card-body">
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <dt class="form-label">{{ __('messages.date_time') }}</dt>
                    <dd class="text-sm text-primary-700 dark:text-gray-300">{{ $meeting->meeting_date->format('l, d F Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="form-label">{{ __('messages.location_label') }}</dt>
                    <dd class="text-sm text-primary-700 dark:text-gray-300">{{ $meeting->location ?? __('messages.not_specified') }}</dd>
                </div>
                <div>
                    <dt class="form-label">{{ __('messages.organizer') }}</dt>
                    <dd class="text-sm text-primary-700 dark:text-gray-300">{{ $meeting->createdBy->name ?? __('messages.na_label') }}</dd>
                </div>
                <div>
                    <dt class="form-label">{{ __('messages.status_label') }}</dt>
                    <dd><x-status-badge :type="$badgeType" :label="ucfirst($meeting->status)" /></dd>
                </div>
            </dl>
            @if($meeting->notes)
            <div class="mt-4 pt-4 border-t border-primary-100 dark:border-primary-600">
                <dt class="form-label">{{ __('messages.meeting_purpose') }}</dt>
                <dd class="text-sm text-primary-700 dark:text-gray-300 whitespace-pre-wrap mt-1">{{ $meeting->notes }}</dd>
            </div>
            @endif
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">{{ __('messages.attendance_summary') }}</h2>
        </div>
        <div class="card-body space-y-4">
            <div class="flex items-center justify-between">
                    <span class="text-sm text-primary-500">{{ __('messages.present') }}</span>
                    <span class="text-sm font-semibold text-success-600 dark:text-success-400">{{ $presentCount }}</span>
            </div>
            <div class="flex items-center justify-between">
                    <span class="text-sm text-primary-500">{{ __('messages.absent') }}</span>
                    <span class="text-sm font-semibold text-danger-600 dark:text-danger-400">{{ $absentCount }}</span>
            </div>
            <div class="flex items-center justify-between">
                    <span class="text-sm text-primary-500">{{ __('messages.excused') }}</span>
                    <span class="text-sm font-semibold text-warning-600 dark:text-warning-400">{{ $excusedCount }}</span>
            </div>
            <div class="pt-3 border-t border-primary-100 dark:border-primary-600">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-primary-700 dark:text-gray-300">{{ __('messages.total_label') }}</span>
                    <span class="text-sm font-bold text-primary-900 dark:text-white">{{ $totalAtt }}</span>
                </div>
            </div>
            @if($myAttendance && $myAttendance->checked_in_at)
            <div class="pt-3 border-t border-primary-100 dark:border-primary-600">
                <div class="flex items-center gap-2 bg-success-50 dark:bg-success-900/20 p-3 rounded-lg">
                    <svg class="w-5 h-5 text-success-600 dark:text-success-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>
                        <p class="text-sm font-medium text-success-700 dark:text-success-300">{{ __('messages.checked_in') }}</p>
                        <p class="text-xs text-success-600 dark:text-success-400">{{ $myAttendance->checked_in_at->format('H:i') }}</p>
                    </div>
                </div>
            </div>
            @endif

            @if($qrCodeSvg)
            <div class="pt-3 border-t border-primary-100 dark:border-primary-600">
                <p class="text-xs font-medium text-primary-500 uppercase tracking-wider mb-2">{{ __('messages.scan_to_check_in') }}</p>
                <div class="flex justify-center">
                    <div class="bg-white dark:bg-primary-800 rounded-xl p-3 inline-flex shadow-sm border border-primary-100 dark:border-primary-700">
                        {!! $qrCodeSvg !!}
                    </div>
                </div>
                <p class="text-xs text-center text-primary-400 mt-2">{{ __('messages.qr_check_in_info') }}</p>
                @if($checkinToken)
                <p class="text-[10px] text-center text-primary-300 dark:text-primary-500 mt-1">{{ __('messages.qr_expires') }} {{ $checkinToken->expires_at->diffForHumans() }}</p>
                @endif
            </div>
            @endif
        </div>
    </div>
</div>

<div class="card mb-6">
    <div class="card-header flex items-center justify-between">
        <h2 class="card-title">{{ __('messages.agenda_items') }}</h2>
        <button onclick="document.getElementById('addAgendaForm').classList.toggle('hidden')" class="text-sm font-medium text-accent-600 hover:text-accent-500 dark:text-accent-400">{{ __('messages.add_item') }}</button>
    </div>
    <div class="card-body">
        <div id="addAgendaForm" class="hidden mb-4 p-4 bg-primary-50 dark:bg-primary-700 rounded-xl">
            <form method="POST" action="{{ route('meetings.agenda.add', $meeting) }}" class="flex flex-col sm:flex-row items-end gap-2">
                @csrf
                <div class="flex-1 w-full">
                    <input type="text" name="title" required class="form-input" placeholder="{{ __('messages.placeholder_agenda_title') }}">
                </div>
                <div class="w-full sm:w-24">
                    <input type="number" name="duration_minutes" class="form-input" placeholder="{{ __('messages.placeholder_minutes') }}" min="1" max="180">
                </div>
                <button type="submit" class="btn-primary btn-sm w-full sm:w-auto">{{ __('messages.add_label') }}</button>
            </form>
        </div>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="w-12">#</th>
                        <th>{{ __('messages.item') }}</th>
                        <th>{{ __('messages.duration') }}</th>
                        <th>{{ __('messages.status_label') }}</th>
                        <th class="text-right"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($meeting->agendaItems as $item)
                    <tr>
                        <td class="text-primary-500">{{ $item->order }}</td>
                        <td class="font-medium text-primary-900 dark:text-white">{{ $item->title }}</td>
                        <td>{{ $item->duration_minutes ? $item->duration_minutes . ' min' : '—' }}</td>
                        <td>
                            <form method="POST" action="{{ route('meetings.agenda.update', $item) }}" class="inline">
                                @csrf @method('PUT')
                                <select name="status" onchange="this.form.submit()" class="text-xs border border-gray-300 dark:border-primary-500 rounded-lg bg-white dark:bg-primary-700 text-primary-700 dark:text-gray-300 px-2 py-1">
                                    <option value="pending" {{ $item->status === 'pending' ? 'selected' : '' }}>{{ __('messages.pending_label') }}</option>
                                    <option value="discussed" {{ $item->status === 'discussed' ? 'selected' : '' }}>{{ __('messages.discussed') }}</option>
                                    <option value="skipped" {{ $item->status === 'skipped' ? 'selected' : '' }}>{{ __('messages.skipped') }}</option>
                                </select>
                            </form>
                        </td>
                        <td class="text-right">
                            <x-confirm-dialog formAction="{{ route('meetings.agenda.remove', $item) }}" method="DELETE" :title="__('messages.remove_agenda_item')" :message="__('messages.remove_agenda_item_confirm')" type="danger" :confirmLabel="__('messages.remove_label')">
                                <button type="button" class="text-danger-500 hover:text-danger-400 text-lg leading-none">&times;</button>
                            </x-confirm-dialog>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <x-empty-state :title="__('messages.no_agenda_items')" :description="__('messages.no_agenda_items_desc')" />
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($meeting->status !== 'cancelled')
<div class="card mb-6">
    <div class="card-header flex items-center justify-between">
        <h2 class="card-title">{{ __('messages.action_tasks') }}</h2>
        <button onclick="document.getElementById('addTaskForm').classList.toggle('hidden')" class="text-sm font-medium text-accent-600 hover:text-accent-500 dark:text-accent-400">{{ __('messages.add_task') }}</button>
    </div>
    <div class="card-body">
        <div id="addTaskForm" class="hidden mb-4 p-4 bg-primary-50 dark:bg-primary-700 rounded-xl">
            <form method="POST" action="{{ route('meetings.tasks.add', $meeting) }}">
                @csrf
                <div class="space-y-3">
                    <div>
                        <label class="form-label">{{ __('messages.task_title') }}</label>
                        <input type="text" name="title" required class="form-input" placeholder="{{ __('messages.placeholder_what_needs_done') }}">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="form-label">{{ __('messages.assign_to') }}</label>
                            <select name="assigned_to" required class="form-select">
                                <option value="">{{ __('messages.select_member_placeholder') }}</option>
                                @foreach($members as $m)
                                    <option value="{{ $m->user_id }}">{{ $m->user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">{{ __('messages.due_date') }}</label>
                            <input type="date" name="due_date" class="form-input">
                        </div>
                    </div>
                    <button type="submit" class="btn-primary btn-sm">{{ __('messages.create_task') }}</button>
                </div>
            </form>
        </div>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>{{ __('messages.task') }}</th>
                        <th>{{ __('messages.assigned_to') }}</th>
                        <th>{{ __('messages.due') }}</th>
                        <th>{{ __('messages.status_label') }}</th>
                        <th class="text-right"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($meeting->actionTasks as $task)
                    <tr>
                        <td class="font-medium text-primary-900 dark:text-white">{{ $task->title }}</td>
                        <td>{{ $task->assignedTo->name ?? __('messages.na_label') }}</td>
                        <td>{{ $task->due_date ? $task->due_date->format('d M Y') : '—' }}</td>
                        <td>
                            <form method="POST" action="{{ route('meetings.tasks.update', $task) }}" class="inline">
                                @csrf @method('PUT')
                                <select name="status" onchange="this.form.submit()" class="text-xs border border-gray-300 dark:border-primary-500 rounded-lg bg-white dark:bg-primary-700 text-primary-700 dark:text-gray-300 px-2 py-1">
                                    <option value="pending" {{ $task->status === 'pending' ? 'selected' : '' }}>{{ __('messages.pending_label') }}</option>
                                    <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>{{ __('messages.in_progress') }}</option>
                                    <option value="completed" {{ $task->status === 'completed' ? 'selected' : '' }}>{{ __('messages.completed') }}</option>
                                    <option value="cancelled" {{ $task->status === 'cancelled' ? 'selected' : '' }}>{{ __('messages.cancelled_label') }}</option>
                                </select>
                            </form>
                        </td>
                        <td class="text-right">
                            <x-confirm-dialog formAction="{{ route('meetings.tasks.remove', $task) }}" method="DELETE" :title="__('messages.remove_task')" :message="__('messages.remove_task_confirm')" type="danger" :confirmLabel="__('messages.remove_label')">
                                <button type="button" class="text-danger-500 hover:text-danger-400 text-lg leading-none">&times;</button>
                            </x-confirm-dialog>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <x-empty-state :title="__('messages.no_action_tasks')" :description="__('messages.no_action_tasks_desc')" />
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
        <h2 class="card-title">{{ __('messages.minutes_of_meeting') }}</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('meetings.minutes', $meeting) }}" id="meeting-form-{{ $meeting->id }}">
            @csrf
            <textarea name="minutes" rows="6" class="form-textarea" placeholder="{{ __('messages.placeholder_meeting_minutes') }}">{{ $meeting->minutes ?? '' }}</textarea>
            <div class="flex items-center gap-3 mt-4">
                <button type="submit" class="btn-primary">{{ __('messages.save_minutes') }}</button>
                <x-confirm-dialog target="meeting-form-{{ $meeting->id }}" :title="__('messages.complete_meeting')" :message="__('messages.complete_meeting_confirm')" type="warning" :confirmLabel="__('messages.save_and_complete')">
                    <button type="button" class="btn-success" onclick="document.getElementById('meeting-form-{{ $meeting->id }}').insertAdjacentHTML('beforeend', '<input type=hidden name=status value=completed>')">{{ __('messages.save_and_complete_meeting') }}</button>
                </x-confirm-dialog>
                @if($meeting->minutes)
                <a href="{{ route('meetings.export-pdf', $meeting) }}" class="btn-secondary">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    {{ __('messages.download_pdf') }}
                </a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">{{ __('messages.record_attendance') }}</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('meetings.attendance', $meeting) }}">
            @csrf
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>{{ __('messages.member_label') }}</th>
                            <th>{{ __('messages.status_label') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $i => $member)
                        <tr>
                            <td class="font-medium text-primary-900 dark:text-white">{{ $member->user->name }}</td>
                            <td>
                                <input type="hidden" name="attendances[{{ $i }}][user_id]" value="{{ $member->user_id }}">
                                <select name="attendances[{{ $i }}][status]" class="form-select text-sm max-w-[140px]">
                                    @php $att = $meeting->attendances->where('user_id', $member->user_id)->first(); @endphp
                                    <option value="present" {{ $att && $att->status === 'present' ? 'selected' : '' }}>{{ __('messages.present') }}</option>
                                    <option value="absent" {{ $att && $att->status === 'absent' ? 'selected' : '' }}>{{ __('messages.absent') }}</option>
                                    <option value="excused" {{ $att && $att->status === 'excused' ? 'selected' : '' }}>{{ __('messages.excused') }}</option>
                                </select>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2">
                                <x-empty-state :title="__('messages.no_active_members')" :description="__('messages.no_active_members_desc')" />
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($members->count())
            <button type="submit" class="btn-primary mt-4">{{ __('messages.save_attendance') }}</button>
            @endif
        </form>
    </div>
</div>
@endif
@endsection
