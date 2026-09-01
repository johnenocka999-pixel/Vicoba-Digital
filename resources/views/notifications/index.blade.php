@extends('layouts.app')
@section('title', __('messages.notifications'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="__('messages.notifications')" :subtitle="__('messages.notifications_subtitle')" />
    @if($notifications->where('status', 'unread')->count() > 0)
    <form method="POST" action="{{ route('notifications.read-all') }}">
        @csrf
        <button type="submit" class="btn-secondary">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ __('messages.mark_all_read') }}
        </button>
    </form>
    @endif
</div>

<div class="card">
    <div class="card-body p-0 divide-y divide-primary-100 dark:divide-primary-600">
        @forelse($notifications as $notif)
        @php $isUnread = $notif->status === 'unread'; @endphp
        <div class="flex items-start gap-4 px-5 py-4 {{ $isUnread ? 'border-l-4 border-accent-500 bg-accent-50/30 dark:bg-accent-900/10' : 'hover:bg-primary-50/50 dark:hover:bg-primary-700/30' }} transition-colors">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $isUnread ? 'bg-accent-100 dark:bg-accent-900/50' : 'bg-gray-100 dark:bg-primary-700' }}">
                @if($notif->type === 'success')
                <svg class="w-5 h-5 text-success-600 dark:text-success-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                @elseif($notif->type === 'warning')
                <svg class="w-5 h-5 text-warning-600 dark:text-warning-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                @elseif($notif->type === 'error')
                <svg class="w-5 h-5 text-danger-600 dark:text-danger-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                @else
                <svg class="w-5 h-5 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-0.5">
                    <span class="text-sm font-semibold {{ $isUnread ? 'text-primary-900 dark:text-white' : 'text-primary-700 dark:text-gray-300' }}">{{ $notif->title }}</span>
                    <x-status-badge :type="$notif->type === 'success' ? 'success' : ($notif->type === 'warning' ? 'warning' : ($notif->type === 'error' ? 'danger' : 'info'))" :label="ucfirst($notif->type)" class="text-[10px]" />
                </div>
                <p class="text-sm text-primary-500 dark:text-gray-400 {{ $isUnread ? 'font-medium' : '' }}">{{ $notif->message }}</p>
                <p class="text-xs text-primary-500 dark:text-gray-500 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                @if($notif->reference_type === 'Loan' && $notif->reference_id && str_contains(strtolower($notif->title), 'guarantor'))
                @php
                    $notifLoan = \App\Models\Loan::with('guarantors.user')->find($notif->reference_id);
                    $myGuarantor = $notifLoan ? $notifLoan->guarantors->firstWhere('user_id', Auth::id()) : null;
                @endphp
                @if($myGuarantor && $myGuarantor->status === 'pending')
                <div class="flex items-center gap-2 mt-2">
                    <a href="{{ route('loans.show', $notif->reference_id) }}" class="btn-sm btn-primary">
                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        {{ __('messages.view_and_respond') }}
                    </a>
                </div>
                @endif
                @endif
            </div>
            <div class="flex items-center gap-2 shrink-0">
                @if($isUnread)
                <form method="POST" action="{{ route('notifications.read', $notif) }}">
                    @csrf
                    <button type="submit" class="text-xs font-medium text-accent-600 hover:text-accent-700 dark:text-accent-400 dark:hover:text-accent-300">{{ __('messages.mark_read') }}</button>
                </form>
                @endif
                <x-confirm-dialog formAction="{{ route('notifications.destroy', $notif) }}" method="DELETE" :title="__('messages.delete_notification')" :message="__('messages.delete_notification_message')" type="danger" :confirmLabel="__('messages.delete')">
                    <button type="button" class="text-xs font-medium text-danger-600 hover:text-danger-700 dark:text-danger-400 dark:hover:text-danger-300">{{ __('messages.delete') }}</button>
                </x-confirm-dialog>
            </div>
        </div>
        @empty
        <x-empty-state :title="__('messages.all_caught_up')" :description="__('messages.no_notifications_desc')" />
        @endforelse
    </div>
</div>
@endsection
