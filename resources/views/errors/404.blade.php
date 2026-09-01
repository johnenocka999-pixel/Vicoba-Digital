@extends(auth()->check() ? 'layouts.app' : 'layouts.guest')
@section('title', __('messages.page_not_found'))
@section('content')
<x-error-state
    status="404"
    :title="__('messages.page_not_found')"
    :message="__('messages.page_not_found_desc')"
    :actionLabel="__('messages.back_to_dashboard')"
    actionUrl="{{ url('/dashboard') }}"
/>
@endsection
