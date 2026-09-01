@extends('layouts.guest')
@section('title', __('messages.create_account') . ' - VICOBA')
@section('content')
<div class="min-h-screen flex bg-primary-50 dark:bg-primary-950 pt-20 lg:pt-0">
    {{-- Brand Panel --}}
    <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-primary-900 items-center justify-center p-12">
        <div class="relative z-10 max-w-md text-center lg:text-left">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-accent-600 rounded-2xl mb-8 shadow-lg shadow-accent-500/25">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-white mb-3">{{ __('messages.welcome_back') }}</h2>
            <p class="text-primary-300 text-base leading-relaxed mb-8">{{ __('messages.welcome_back_desc') }}</p>
            <ul class="space-y-4">
                <li class="flex items-center space-x-3 text-white">
                    <svg class="w-5 h-5 shrink-0 text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-sm font-medium">{{ __('messages.feature_1') }}</span>
                </li>
                <li class="flex items-center space-x-3 text-white">
                    <svg class="w-5 h-5 shrink-0 text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-sm font-medium">{{ __('messages.feature_2') }}</span>
                </li>
                <li class="flex items-center space-x-3 text-white">
                    <svg class="w-5 h-5 shrink-0 text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-sm font-medium">{{ __('messages.feature_3') }}</span>
                </li>
            </ul>
            <div class="mt-10 pt-8 border-t border-primary-800">
                <p class="text-primary-500 text-sm">{{ __('messages.already_have_account') }} <a href="{{ route('login') }}" class="text-white font-semibold underline underline-offset-2 hover:no-underline">{{ __('messages.sign_in_link') }}</a></p>
            </div>
        </div>
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4wNSI+PHBhdGggZD0iTTM2IDM0djItSDI0di0yaDEyek0zNiAyNHYySDI0di0yaDEyeiIvPjwvZz48L2c+PC9zdmc+')] opacity-40"></div>
    </div>

    {{-- Auth Card --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-10">
        <div class="w-full max-w-md">
            <div class="card p-8 sm:p-10">
                <div class="text-center mb-8">
                    <a href="{{ url('/') }}" class="inline-flex items-center space-x-2 mb-6">
                        <div class="w-10 h-10 bg-accent-600 rounded-xl flex items-center justify-center shadow-lg shadow-accent-500/20">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-primary-900 dark:text-white">VICOBA</span>
                    </a>
                    <h1 class="text-2xl font-bold text-primary-900 dark:text-white">{{ __('messages.create_account_title') }}</h1>
                    <p class="mt-1 text-sm text-primary-500 dark:text-gray-400">{{ __('messages.create_account_subtitle') }}</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf
                    @if($errors->any())
                    <x-alert-banner type="danger" :title="__('messages.correct_errors')" :messages="$errors->all()" />
                    @endif
                    <x-input-field :label="__('messages.full_name')" name="name" type="text" :value="old('name')" required :placeholder="__('messages.name_placeholder')" />
                    <x-input-field :label="__('messages.email')" name="email" type="email" :value="old('email')" required :placeholder="__('messages.email_placeholder')" />
                    <x-input-field :label="__('messages.phone_optional')" name="phone" type="text" :value="old('phone')" :placeholder="__('messages.phone_placeholder')" />
                    <x-input-field name="sex" type="select" :label="__('messages.sex')">
                        <option value="">{{ __('messages.select_sex') }}</option>
                        <option value="male" {{ old('sex') === 'male' ? 'selected' : '' }}>{{ __('messages.male') }}</option>
                        <option value="female" {{ old('sex') === 'female' ? 'selected' : '' }}>{{ __('messages.female') }}</option>
                    </x-input-field>
                    <x-input-field :label="__('messages.location')" name="location" type="text" :value="old('location')" :placeholder="__('messages.location_placeholder')" />
                    <x-input-field :label="__('messages.password')" name="password" type="password" required :placeholder="__('messages.password_placeholder')" />
                    <x-input-field :label="__('messages.confirm_password')" name="password_confirmation" type="password" required :placeholder="__('messages.confirm_password')" />
                    <button type="submit" class="btn-primary w-full py-3">
                        {{ __('messages.create_account') }}
                    </button>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-sm text-primary-500 dark:text-gray-400">
                        {{ __('messages.already_have_account') }}
                        <a href="{{ route('login') }}" class="text-accent-600 hover:text-accent-500 dark:text-accent-400 font-medium">{{ __('messages.sign_in_link') }}</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
