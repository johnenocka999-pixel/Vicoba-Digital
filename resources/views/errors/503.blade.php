@extends(auth()->check() ? 'layouts.app' : 'layouts.guest')
@section('title', __('messages.service_unavailable'))
@section('content')
<x-error-state
    status="503"
    :title="__('messages.service_unavailable')"
    :message="__('messages.service_unavailable_desc')"
    :actionLabel="__('messages.back_to_dashboard')"
    actionUrl="{{ url('/dashboard') }}"
/>
@endsection
