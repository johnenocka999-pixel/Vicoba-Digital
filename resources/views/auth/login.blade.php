@extends('layouts.guest')
@section('title', __('messages.sign_in') . ' - VICOBA')
@section('content')
<div class="min-h-screen flex bg-primary-50 dark:bg-primary-950 pt-20 lg:pt-0">
    {{-- Brand Panel --}}
    <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-primary-900 items-center justify-center p-12">
        <div class="relative z-10 max-w-md text-center lg:text-left">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-accent-600 rounded-2xl mb-8 shadow-lg shadow-accent-500/25">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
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
                <p class="text-primary-500 text-sm">{{ __('messages.trusted_by') }}</p>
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
                    <h1 class="text-2xl font-bold text-primary-900 dark:text-white">{{ __('messages.sign_in_title') }}</h1>
                    <p class="mt-1 text-sm text-primary-500 dark:text-gray-400">{{ __('messages.sign_in_subtitle') }}</p>
                </div>

                @if(session('success'))
                <div class="mb-4 p-3 rounded-xl bg-success-50 dark:bg-success-900/30 border border-success-200 dark:border-success-800 text-success-700 dark:text-success-300 text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="form-label">{{ __('messages.email') }}</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="form-input @error('email') form-input-error @enderror"
                            placeholder="{{ __('messages.placeholder_you_email') }}">
                        @error('email') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password" class="form-label">{{ __('messages.password') }}</label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required
                                class="form-input @error('password') form-input-error @enderror pr-10"
                                placeholder="{{ __('messages.password') }}">
                            <button type="button" onclick="togglePasswordVisibility('password')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-primary-400 hover:text-primary-600">
                                <svg id="password-eye" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                        @error('password') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex items-center justify-between">
                        <label class="flex items-center">
                            <input type="checkbox" name="remember" class="form-checkbox">
                            <span class="ml-2 text-sm text-primary-500 dark:text-gray-400">{{ __('messages.remember_me') }}</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm text-accent-600 hover:text-accent-500 dark:text-accent-400 font-medium">{{ __('messages.forgot_password') }}</a>
                        @endif
                    </div>
                    <button type="submit" class="btn-primary w-full py-3">
                        {{ __('messages.sign_in') }}
                    </button>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-sm text-primary-500 dark:text-gray-400">
                        {{ __('messages.dont_have_account') }}
                        <a href="{{ route('register') }}" class="text-accent-600 hover:text-accent-500 dark:text-accent-400 font-medium">{{ __('messages.create_one') }}</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

