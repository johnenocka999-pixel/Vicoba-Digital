@extends('layouts.app')
@section('title', $notice->title)
@section('content')
<div class="max-w-3xl mx-auto">
    <a href="{{ route('notices.index') }}" class="btn-secondary btn-sm mb-4">&larr; {{ __('messages.back_to_notices') }}</a>

    <div class="card">
        <div class="card-body">
            <div class="flex items-center gap-2 mb-3">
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

            <h1 class="text-2xl font-bold text-primary-900 dark:text-white mb-4">{{ $notice->title }}</h1>

            <div class="prose dark:prose-invert max-w-none mb-6">
                {!! $notice->content !!}
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-primary-100 dark:border-primary-700">
                <div class="text-sm text-primary-500">
                    <span>{{ __('messages.posted_by') }} <strong>{{ $notice->user->name }}</strong></span>
                    <span class="mx-2">&middot;</span>
                    <span>{{ $notice->created_at->format('d M Y H:i') }}</span>
                    @if($notice->published_at)
                    <span class="mx-2">&middot;</span>
                    <span>{{ __('messages.published') }} {{ $notice->published_at->format('d M Y') }}</span>
                    @endif
                </div>
                @if(auth()->user()->hasRole('secretary') || auth()->user()->hasRole('chairperson'))
                <div class="flex gap-2">
                    <a href="{{ route('notices.edit', $notice) }}" class="btn-secondary btn-sm">{{ __('messages.edit') }}</a>
                    <form method="POST" action="{{ route('notices.destroy', $notice) }}" class="inline" onsubmit="return confirm('{{ __('messages.delete_notice_confirm') }}')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-danger btn-sm">{{ __('messages.delete') }}</button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
