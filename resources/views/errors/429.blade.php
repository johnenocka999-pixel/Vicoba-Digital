@extends(auth()->check() ? 'layouts.app' : 'layouts.guest')
@section('title', __('messages.too_many_requests'))
@section('content')
<x-error-state
    status="429"
    :title="__('messages.too_many_requests')"
    :message="__('messages.too_many_requests_desc')"
    :actionLabel="__('messages.back_to_dashboard')"
    actionUrl="{{ url('/dashboard') }}"
/>
@endsection
