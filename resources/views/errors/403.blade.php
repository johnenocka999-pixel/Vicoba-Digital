@extends(auth()->check() ? 'layouts.app' : 'layouts.guest')
@section('title', __('messages.access_denied'))
@section('content')
<x-error-state
    status="403"
    :title="__('messages.access_denied')"
    :message="__('messages.access_denied_desc')"
    :actionLabel="__('messages.back_to_dashboard')"
    actionUrl="{{ url('/dashboard') }}"
/>
@endsection
