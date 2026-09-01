@extends(auth()->check() ? 'layouts.app' : 'layouts.guest')
@section('title', __('messages.unauthorized'))
@section('content')
<x-error-state
    status="401"
    :title="__('messages.unauthorized')"
    :message="__('messages.unauthorized_desc')"
    :actionLabel="__('messages.back_to_dashboard')"
    actionUrl="{{ url('/dashboard') }}"
/>
@endsection
