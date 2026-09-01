@extends(auth()->check() ? 'layouts.app' : 'layouts.guest')
@section('title', __('messages.session_expired'))
@section('content')
<x-error-state
    status="419"
    :title="__('messages.session_expired')"
    :message="__('messages.session_expired_desc')"
    :actionLabel="__('messages.back_to_dashboard')"
    actionUrl="{{ url('/dashboard') }}"
/>
@endsection
