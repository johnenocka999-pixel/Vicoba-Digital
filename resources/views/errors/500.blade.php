@extends(auth()->check() ? 'layouts.app' : 'layouts.guest')
@section('title', __('messages.server_error'))
@section('content')
<x-error-state
    status="500"
    :title="__('messages.server_error')"
    :message="__('messages.server_error_desc')"
    :actionLabel="__('messages.back_to_dashboard')"
    actionUrl="{{ url('/dashboard') }}"
/>
<div class="mt-4 text-center">
    <a href="{{ url()->current() }}" class="btn-secondary">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
        {{ __('messages.try_again') }}
    </a>
</div>
@endsection
