@extends('layouts.guest')
@section('title', __('messages.check_in_unavailable'))
@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-primary-50 via-white to-accent-50 dark:from-primary-900 dark:via-primary-800 dark:to-primary-900 px-4">
    <div class="max-w-sm w-full text-center">
        <div class="bg-white dark:bg-primary-800 rounded-2xl shadow-xl border border-primary-100 dark:border-primary-700 p-8">
            <div class="w-16 h-16 bg-danger-100 dark:bg-danger-900/30 rounded-full flex items-center justify-center mx-auto mb-5">
                <svg class="w-8 h-8 text-danger-600 dark:text-danger-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h1 class="text-xl font-bold text-primary-900 dark:text-white mb-2">{{ __('messages.check_in_unavailable') }}</h1>
            @if(($reason ?? '') === 'not_member')
                <p class="text-sm text-primary-500 dark:text-gray-400">{{ __('messages.checkin_not_member') }}</p>
            @else
                <p class="text-sm text-primary-500 dark:text-gray-400">{{ __('messages.checkin_token_invalid') }}</p>
            @endif
            <div class="mt-6 pt-5 border-t border-primary-100 dark:border-primary-700">
                <a href="{{ route('login') }}" class="text-sm font-medium text-accent-600 hover:text-accent-500 dark:text-accent-400">{{ __('messages.sign_in_link') }} →</a>
            </div>
        </div>
    </div>
</div>
@endsection
