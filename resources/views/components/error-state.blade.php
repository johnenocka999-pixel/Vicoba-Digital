@props([
    'status' => '404',
    'title' => null,
    'message' => null,
    'actionLabel' => null,
    'actionUrl' => '/dashboard',
])

<div class="min-h-screen flex items-center justify-center px-4">
    <div class="text-center max-w-md">
        <p class="text-7xl font-bold text-primary-200 dark:text-primary-700">{{ $status }}</p>
        <h1 class="mt-4 text-2xl font-bold text-primary-900 dark:text-white">{{ $title ?? __('messages.page_not_found') }}</h1>
        <p class="mt-2 text-sm text-primary-500 dark:text-gray-400">{{ $message ?? __('messages.page_not_found_desc') }}</p>
        <div class="mt-8">
            <a href="{{ $actionUrl }}" class="btn-primary inline-flex">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                {{ $actionLabel ?? __('messages.back_to_dashboard') }}
            </a>
        </div>
    </div>
</div>
