@extends('layouts.app')
@section('title', __('messages.notices'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="__('messages.notices')" :subtitle="__('messages.notices_subtitle')" />
    @if(auth()->user()->hasRole('secretary') || auth()->user()->hasRole('chairperson'))
    <a href="{{ route('notices.create') }}" class="btn-primary">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        {{ __('messages.create_notice') }}
    </a>
    @endif
</div>

<div class="stat-grid mb-6">
    <x-kpi-card :title="__('messages.published_notices')" :value="$publishedCount" accent="success">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    @if(auth()->user()->hasRole('secretary') || auth()->user()->hasRole('chairperson'))
    <x-kpi-card :title="__('messages.draft_notices')" :value="$draftCount" accent="warning">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    @endif
</div>

<div class="space-y-4">
    @forelse($notices as $notice)
    <div class="card hover:shadow-md transition-shadow">
        <div class="card-body">
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1">
                        @switch($notice->priority)
                            @case('urgent')
                                <x-status-badge type="danger" :label="__('messages.urgent')" />
                                @break
                            @case('important')
                                <x-status-badge type="warning" :label="__('messages.important')" />
                                @break
                            @default
                                <x-status-badge type="info" :label="__('messages.normal')" />
                        @endswitch
                        @if(!$notice->published_at)
                        <x-status-badge type="neutral" :label="__('messages.draft')" />
                        @endif
                    </div>
                    <h3 class="text-lg font-semibold text-primary-900 dark:text-white">{{ $notice->title }}</h3>
                    <p class="text-sm text-primary-500 mt-1 line-clamp-2">{{ Str::limit($notice->content, 200) }}</p>
                    <div class="flex items-center gap-3 mt-3 text-xs text-primary-400">
                        <span>{{ $notice->user->name }}</span>
                        <span>&middot;</span>
                        <span>{{ $notice->created_at->format('d M Y H:i') }}</span>
                        @if($notice->published_at)
                        <span>&middot;</span>
                        <span>{{ __('messages.published') }} {{ $notice->published_at->format('d M Y') }}</span>
                        @endif
                    </div>
                </div>
                <div class="flex gap-2 shrink-0">
                    <a href="{{ route('notices.show', $notice) }}" class="btn-secondary btn-sm">{{ __('messages.view') }}</a>
                    @if(auth()->user()->hasRole('secretary') || auth()->user()->hasRole('chairperson'))
                    <a href="{{ route('notices.edit', $notice) }}" class="btn-secondary btn-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>
                    <form method="POST" action="{{ route('notices.destroy', $notice) }}" class="inline" onsubmit="return confirm({{ json_encode(__('messages.delete_notice_confirm')) }})">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-danger btn-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <x-empty-state :title="__('messages.no_notices')" :description="__('messages.no_notices_desc')">
        @if(auth()->user()->hasRole('secretary') || auth()->user()->hasRole('chairperson'))
        <a href="{{ route('notices.create') }}" class="btn-primary mt-4">{{ __('messages.create_notice') }}</a>
        @endif
    </x-empty-state>
    @endforelse
</div>

@if($notices->hasPages())
<div class="mt-6">
    {{ $notices->appends(request()->query())->links() }}
</div>
@endif
@endsection
