@extends('layouts.app')
@section('title', __('messages.group_rules'))
@section('content')
<div class="mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <x-page-header :title="__('messages.group_rules')" :subtitle="__('messages.group_rules_subtitle')" />
        @if(auth()->user()->hasRole('chairperson'))
        <a href="{{ route('admin.groups.rules.edit') }}" class="btn-primary">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            {{ __('messages.edit_rules') }}
        </a>
        @endif
    </div>
</div>

<div class="max-w-3xl">
    <div class="bg-white dark:bg-primary-800 rounded-xl shadow-sm border border-primary-100 dark:border-primary-700 p-6">
        @if($group && $group->rules)
            <ol class="space-y-4">
                @foreach(explode("\n", trim($group->rules)) as $rule)
                    @if(trim($rule))
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-accent-100 dark:bg-accent-900/40 flex items-center justify-center shrink-0 mt-0.5">
                            <span class="text-xs font-bold text-accent-600">{{ $loop->iteration }}</span>
                        </span>
                        <p class="text-primary-700 dark:text-gray-300">{{ trim($rule) }}</p>
                    </li>
                    @endif
                @endforeach
            </ol>
        @else
            <x-empty-state :title="__('messages.no_rules')" :description="__('messages.no_rules_desc')" />
        @endif
    </div>
</div>
@endsection
