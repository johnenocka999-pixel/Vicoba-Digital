@extends('layouts.guest')
@section('title', __('messages.app_name') . ' — VICOBA Digital')
@push('styles')
<style>
    .hero-gradient { background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #1e293b 100%); }
    .hero-glow { position: absolute; width: 600px; height: 600px; border-radius: 50%; filter: blur(120px); opacity: 0.12; pointer-events: none; }
    .hero-glow-sm { position: absolute; width: 300px; height: 300px; border-radius: 50%; filter: blur(80px); opacity: 0.08; pointer-events: none; }
    .feature-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    .feature-card:hover { transform: translateY(-6px); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); }
    .animate-fade-up { opacity: 0; transform: translateY(20px); animation: fade-up 0.6s ease-out forwards; }
    .animate-fade-up-delay-1 { animation-delay: 0.1s; }
    .animate-fade-up-delay-2 { animation-delay: 0.2s; }
    .animate-fade-up-delay-3 { animation-delay: 0.3s; }
    .animate-fade-up-delay-4 { animation-delay: 0.4s; }
    @keyframes fade-up { to { opacity: 1; transform: translateY(0); } }
    .hero-title { background: linear-gradient(135deg, #f8fafc 0%, #cbd5e1 50%, #f8fafc 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; letter-spacing: -0.04em; }
    .hero-title-accent { background: linear-gradient(135deg, #5eead4 0%, #14b8a6 50%, #0d9488 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; letter-spacing: -0.04em; }
    .hero-title-glow { text-shadow: 0 0 80px rgba(20, 184, 166, 0.15); }
    .hero-subtitle-glow { text-shadow: 0 0 40px rgba(45, 212, 191, 0.15); }
    .role-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    .role-card:hover { transform: translateY(-4px); box-shadow: 0 20px 40px -12px rgba(13, 148, 136, 0.2); }
    .step-number { transition: all 0.3s ease; }
    .step-card:hover .step-number { transform: scale(1.1); background: #0d9488; }
    .pain-card { transition: all 0.3s ease; }
    .pain-card:hover { border-color: #0d9488; }
</style>
@endpush

@section('content')

{{-- ============================================================
     HERO SECTION
     ============================================================ --}}
<section class="relative hero-gradient min-h-[90vh] flex items-center overflow-hidden pt-20">
    <div class="hero-glow bg-accent-500" style="top: -100px; left: -200px;"></div>
    <div class="hero-glow bg-primary-400" style="bottom: -100px; right: -200px;"></div>
    <div class="hero-glow-sm bg-accent-400" style="top: 40%; left: 50%; transform: translate(-50%, -50%);"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div class="text-center lg:text-left">
                <div class="inline-flex items-center px-4 py-1.5 rounded-full bg-white/10 border border-white/10 text-accent-300 text-xs font-semibold tracking-wider uppercase mb-6 backdrop-blur-sm">
                    <span class="w-1.5 h-1.5 bg-accent-400 rounded-full mr-2 animate-pulse"></span>
                    {{ __('messages.hero_badge') }}
                </div>
                <h1 class="text-7xl sm:text-8xl lg:text-9xl font-black leading-[1.0] tracking-tight hero-title-glow">
                    <span class="hero-title">{{ __('messages.hero_title_1') }}</span>
                    <span class="hero-title-accent"> {{ __('messages.hero_title_2') }}</span>
                </h1>
                <p class="mt-6 text-lg sm:text-xl text-gray-300 leading-relaxed max-w-xl lg:mx-0 mx-auto hero-subtitle-glow">
                    {{ __('messages.hero_desc') }}
                </p>
                <div class="mt-8 flex flex-wrap gap-4 justify-center lg:justify-start">
                    @guest
                        <a href="{{ route('register') }}" class="btn-accent btn-lg inline-flex items-center shadow-xl shadow-accent-500/25 hover:shadow-accent-500/40">
                            {{ __('messages.hero_get_started') }}
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                        <a href="{{ route('login') }}" class="btn-secondary btn-lg inline-flex items-center bg-white/10 text-white border-white/20 hover:bg-white/20 hover:text-white">
                            {{ __('messages.hero_sign_in') }}
                        </a>
                    @else
                        <a href="{{ url('/dashboard') }}" class="btn-accent btn-lg inline-flex items-center shadow-xl shadow-accent-500/25">
                            {{ __('messages.hero_dashboard') }}
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    @endguest
                </div>
                <div class="mt-8 flex items-center gap-8 justify-center lg:justify-start text-sm text-gray-400">
                    <span class="flex items-center"><svg class="w-4 h-4 text-accent-400 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>{{ __('messages.hero_secure') }}</span>
                    <span class="flex items-center"><svg class="w-4 h-4 text-accent-400 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>{{ __('messages.hero_transparent') }}</span>
                    <span class="flex items-center"><svg class="w-4 h-4 text-accent-400 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>{{ __('messages.hero_realtime') }}</span>
                </div>
            </div>

            <div class="hidden lg:flex justify-center">
                <div class="relative w-full max-w-lg">
                    <div class="relative bg-white/5 backdrop-blur-xl rounded-2xl p-8 border border-white/10 shadow-2xl">
                        <div class="text-center mb-6">
                            <p class="text-accent-300 text-sm font-semibold tracking-wider uppercase">{{ __('messages.hero_why_vicoba') }}</p>
                        </div>
                        <div class="space-y-5">
                            <div class="flex items-center space-x-4">
                                <div class="w-11 h-11 bg-accent-500/20 rounded-xl flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                </div>
                                <div><p class="text-white font-semibold">{{ __('messages.hero_secure_title') }}</p><p class="text-gray-400 text-sm">{{ __('messages.hero_secure_desc') }}</p></div>
                            </div>
                            <div class="h-px bg-white/10"></div>
                            <div class="flex items-center space-x-4">
                                <div class="w-11 h-11 bg-accent-500/20 rounded-xl flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div><p class="text-white font-semibold">{{ __('messages.hero_transparent_title') }}</p><p class="text-gray-400 text-sm">{{ __('messages.hero_transparent_desc') }}</p></div>
                            </div>
                            <div class="h-px bg-white/10"></div>
                            <div class="flex items-center space-x-4">
                                <div class="w-11 h-11 bg-accent-500/20 rounded-xl flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                </div>
                                <div><p class="text-white font-semibold">{{ __('messages.hero_automated_title') }}</p><p class="text-gray-400 text-sm">{{ __('messages.hero_automated_desc') }}</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -top-4 -right-4 w-20 h-20 bg-accent-500/10 rounded-full blur-xl"></div>
                    <div class="absolute -bottom-4 -left-4 w-16 h-16 bg-blue-500/10 rounded-full blur-xl"></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- TRUST METRICS SECTION --}}
<section class="bg-white dark:bg-primary-950 border-b border-primary-100 dark:border-primary-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="card p-5 text-center">
                <div class="w-12 h-12 bg-accent-100 dark:bg-accent-900/30 rounded-xl flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <p class="text-2xl font-bold text-accent-600 dark:text-accent-400">1</p>
                <p class="text-sm font-medium text-primary-500 dark:text-gray-400">{{ __('messages.active_groups') }}</p>
            </div>
            <div class="card p-5 text-center">
                <div class="w-12 h-12 bg-accent-100 dark:bg-accent-900/30 rounded-xl flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                </div>
                <p class="text-2xl font-bold text-accent-600 dark:text-accent-400">500+</p>
                <p class="text-sm font-medium text-primary-500 dark:text-gray-400">{{ __('messages.members_label') }}</p>
            </div>
            <div class="card p-5 text-center">
                <div class="w-12 h-12 bg-accent-100 dark:bg-accent-900/30 rounded-xl flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <p class="text-2xl font-bold text-accent-600 dark:text-accent-400">TSh 50M+</p>
                <p class="text-sm font-medium text-primary-500 dark:text-gray-400">{{ __('messages.contributions') }}</p>
            </div>
            <div class="card p-5 text-center">
                <div class="w-12 h-12 bg-accent-100 dark:bg-accent-900/30 rounded-xl flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <p class="text-2xl font-bold text-accent-600 dark:text-accent-400">TSh 20M+</p>
                <p class="text-sm font-medium text-primary-500 dark:text-gray-400">{{ __('messages.loans_disbursed') }}</p>
            </div>
        </div>
    </div>
</section>

{{-- CORE FEATURES SECTION --}}
<section id="features" class="py-16 lg:py-24 bg-primary-50 dark:bg-primary-950/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12 lg:mb-16">
            <span class="text-accent-600 dark:text-accent-400 text-sm font-semibold tracking-widest uppercase">{{ __('messages.features_label') }}</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-primary-900 dark:text-white mt-3">{{ __('messages.features_title_1') }}<br><span class="text-accent-600 dark:text-accent-400">{{ __('messages.features_title_2') }}</span></h2>
            <p class="mt-4 text-primary-500 dark:text-gray-400 text-lg">{{ __('messages.features_desc') }}</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
            <div class="feature-card card p-6 lg:p-8">
                <div class="w-12 h-12 bg-accent-100 dark:bg-accent-900/30 rounded-xl flex items-center justify-center mb-5">
                    <svg class="w-6 h-6 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-primary-900 dark:text-white">{{ __('messages.feature_member_management') }}</h3>
                <p class="mt-2 text-primary-500 dark:text-gray-400 text-sm leading-relaxed">{{ __('messages.feature_member_management_desc') }}</p>
            </div>
            <div class="feature-card card p-6 lg:p-8">
                <div class="w-12 h-12 bg-accent-100 dark:bg-accent-900/30 rounded-xl flex items-center justify-center mb-5">
                    <svg class="w-6 h-6 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-primary-900 dark:text-white">{{ __('messages.feature_weekly_contributions') }}</h3>
                <p class="mt-2 text-primary-500 dark:text-gray-400 text-sm leading-relaxed">{{ __('messages.feature_weekly_contributions_desc') }}</p>
            </div>
            <div class="feature-card card p-6 lg:p-8">
                <div class="w-12 h-12 bg-accent-100 dark:bg-accent-900/30 rounded-xl flex items-center justify-center mb-5">
                    <svg class="w-6 h-6 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-primary-900 dark:text-white">{{ __('messages.feature_social_fund') }}</h3>
                <p class="mt-2 text-primary-500 dark:text-gray-400 text-sm leading-relaxed">{{ __('messages.feature_social_fund_desc') }}</p>
            </div>
            <div class="feature-card card p-6 lg:p-8">
                <div class="w-12 h-12 bg-accent-100 dark:bg-accent-900/30 rounded-xl flex items-center justify-center mb-5">
                    <svg class="w-6 h-6 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-primary-900 dark:text-white">{{ __('messages.feature_loan_approval') }}</h3>
                <p class="mt-2 text-primary-500 dark:text-gray-400 text-sm leading-relaxed">{{ __('messages.feature_loan_approval_desc') }}</p>
            </div>
            <div class="feature-card card p-6 lg:p-8">
                <div class="w-12 h-12 bg-accent-100 dark:bg-accent-900/30 rounded-xl flex items-center justify-center mb-5">
                    <svg class="w-6 h-6 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 8h6m-5 0a3 3 0 110 6H9l3 3m-3-6h6m6 1a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-primary-900 dark:text-white">{{ __('messages.feature_repayment_monitoring') }}</h3>
                <p class="mt-2 text-primary-500 dark:text-gray-400 text-sm leading-relaxed">{{ __('messages.feature_repayment_monitoring_desc') }}</p>
            </div>
            <div class="feature-card card p-6 lg:p-8">
                <div class="w-12 h-12 bg-accent-100 dark:bg-accent-900/30 rounded-xl flex items-center justify-center mb-5">
                    <svg class="w-6 h-6 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-primary-900 dark:text-white">{{ __('messages.feature_meeting_scheduling') }}</h3>
                <p class="mt-2 text-primary-500 dark:text-gray-400 text-sm leading-relaxed">{{ __('messages.feature_meeting_scheduling_desc') }}</p>
            </div>
            <div class="feature-card card p-6 lg:p-8">
                <div class="w-12 h-12 bg-accent-100 dark:bg-accent-900/30 rounded-xl flex items-center justify-center mb-5">
                    <svg class="w-6 h-6 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-primary-900 dark:text-white">{{ __('messages.feature_fine_management') }}</h3>
                <p class="mt-2 text-primary-500 dark:text-gray-400 text-sm leading-relaxed">{{ __('messages.feature_fine_management_desc') }}</p>
            </div>
            <div class="feature-card card p-6 lg:p-8">
                <div class="w-12 h-12 bg-accent-100 dark:bg-accent-900/30 rounded-xl flex items-center justify-center mb-5">
                    <svg class="w-6 h-6 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-primary-900 dark:text-white">{{ __('messages.feature_reports') }}</h3>
                <p class="mt-2 text-primary-500 dark:text-gray-400 text-sm leading-relaxed">{{ __('messages.feature_reports_desc') }}</p>
            </div>
        </div>
    </div>
</section>

{{-- HOW IT WORKS SECTION --}}
<section id="how-it-works" class="py-16 lg:py-24 bg-white dark:bg-primary-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12 lg:mb-16">
            <span class="text-accent-600 dark:text-accent-400 text-sm font-semibold tracking-widest uppercase">{{ __('messages.how_label') }}</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-primary-900 dark:text-white mt-3">{{ __('messages.how_title_1') }}<br><span class="text-accent-600 dark:text-accent-400">{{ __('messages.how_title_2') }}</span></h2>
        </div>
        <div class="grid md:grid-cols-4 gap-8 lg:gap-6">
            <div class="step-card card p-6 lg:p-8 text-center hover:shadow-md transition-shadow">
                <div class="step-number w-16 h-16 bg-accent-100 dark:bg-accent-900/30 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg shadow-accent-500/10">
                    <span class="text-2xl font-bold text-accent-600 dark:text-accent-400">1</span>
                </div>
                <h3 class="text-xl font-semibold text-primary-900 dark:text-white">{{ __('messages.how_step1_title') }}</h3>
                <p class="mt-3 text-primary-500 dark:text-gray-400 text-sm leading-relaxed max-w-xs mx-auto">{{ __('messages.how_step1_desc') }}</p>
            </div>
            <div class="step-card card p-6 lg:p-8 text-center hover:shadow-md transition-shadow">
                <div class="step-number w-16 h-16 bg-accent-100 dark:bg-accent-900/30 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg shadow-accent-500/10">
                    <span class="text-2xl font-bold text-accent-600 dark:text-accent-400">2</span>
                </div>
                <h3 class="text-xl font-semibold text-primary-900 dark:text-white">{{ __('messages.how_step2_title') }}</h3>
                <p class="mt-3 text-primary-500 dark:text-gray-400 text-sm leading-relaxed max-w-xs mx-auto">{{ __('messages.how_step2_desc') }}</p>
            </div>
            <div class="step-card card p-6 lg:p-8 text-center hover:shadow-md transition-shadow">
                <div class="step-number w-16 h-16 bg-accent-100 dark:bg-accent-900/30 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg shadow-accent-500/10">
                    <span class="text-2xl font-bold text-accent-600 dark:text-accent-400">3</span>
                </div>
                <h3 class="text-xl font-semibold text-primary-900 dark:text-white">{{ __('messages.how_step3_title') }}</h3>
                <p class="mt-3 text-primary-500 dark:text-gray-400 text-sm leading-relaxed max-w-xs mx-auto">{{ __('messages.how_step3_desc') }}</p>
            </div>
            <div class="step-card card p-6 lg:p-8 text-center hover:shadow-md transition-shadow">
                <div class="step-number w-16 h-16 bg-accent-100 dark:bg-accent-900/30 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg shadow-accent-500/10">
                    <span class="text-2xl font-bold text-accent-600 dark:text-accent-400">4</span>
                </div>
                <h3 class="text-xl font-semibold text-primary-900 dark:text-white">{{ __('messages.how_step4_title') }}</h3>
                <p class="mt-3 text-primary-500 dark:text-gray-400 text-sm leading-relaxed max-w-xs mx-auto">{{ __('messages.how_step4_desc') }}</p>
            </div>
        </div>
    </div>
</section>

{{-- ROLE-BASED ACCESS SECTION --}}
<section class="py-16 lg:py-24 bg-primary-50 dark:bg-primary-950/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12 lg:mb-16">
            <span class="text-accent-600 dark:text-accent-400 text-sm font-semibold tracking-widest uppercase">{{ __('messages.roles_label') }}</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-primary-900 dark:text-white mt-3">{{ __('messages.roles_title_1') }}<br><span class="text-accent-600 dark:text-accent-400">{{ __('messages.roles_title_2') }}</span></h2>
            <p class="mt-4 text-primary-500 dark:text-gray-400 text-lg">{{ __('messages.roles_desc') }}</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="role-card card p-6 text-center">
                <div class="w-14 h-14 bg-accent-100 dark:bg-accent-900/30 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-primary-900 dark:text-white">{{ __('messages.chairperson') }}</h3>
                <p class="mt-2 text-primary-500 dark:text-gray-400 text-xs leading-relaxed">{{ __('messages.role_chairperson_desc') }}</p>
            </div>
            <div class="role-card card p-6 text-center">
                <div class="w-14 h-14 bg-accent-100 dark:bg-accent-900/30 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-primary-900 dark:text-white">{{ __('messages.treasurer') }}</h3>
                <p class="mt-2 text-primary-500 dark:text-gray-400 text-xs leading-relaxed">{{ __('messages.role_treasurer_desc') }}</p>
            </div>
            <div class="role-card card p-6 text-center">
                <div class="w-14 h-14 bg-accent-100 dark:bg-accent-900/30 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-primary-900 dark:text-white">{{ __('messages.secretary') }}</h3>
                <p class="mt-2 text-primary-500 dark:text-gray-400 text-xs leading-relaxed">{{ __('messages.role_secretary_desc') }}</p>
            </div>
            <div class="role-card card p-6 text-center">
                <div class="w-14 h-14 bg-accent-100 dark:bg-accent-900/30 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-primary-900 dark:text-white">{{ __('messages.member') }}</h3>
                <p class="mt-2 text-primary-500 dark:text-gray-400 text-xs leading-relaxed">{{ __('messages.role_member_desc') }}</p>
            </div>
        </div>
    </div>
</section>

{{-- PROBLEMS SOLVED SECTION --}}
<section class="py-16 lg:py-24 bg-white dark:bg-primary-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12 lg:mb-16">
            <span class="text-accent-600 dark:text-accent-400 text-sm font-semibold tracking-widest uppercase">{{ __('messages.problems_label') }}</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-primary-900 dark:text-white mt-3">{{ __('messages.problems_title_1') }}<br><span class="text-accent-600 dark:text-accent-400">{{ __('messages.problems_title_2') }}</span></h2>
            <p class="mt-4 text-primary-500 dark:text-gray-400 text-lg">{{ __('messages.problems_desc') }}</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            <div class="pain-card card p-6 border-l-4 border-l-accent-500 flex items-start space-x-4">
                <div class="w-10 h-10 bg-danger-100 dark:bg-danger-900/30 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-danger-600 dark:text-danger-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-primary-900 dark:text-white">{{ __('messages.problem_lost_records') }}</h3>
                    <p class="mt-1 text-sm text-primary-500 dark:text-gray-400 leading-relaxed">{{ __('messages.problem_lost_records_desc') }}</p>
                </div>
            </div>
            <div class="pain-card card p-6 border-l-4 border-l-accent-500 flex items-start space-x-4">
                <div class="w-10 h-10 bg-danger-100 dark:bg-danger-900/30 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-danger-600 dark:text-danger-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-primary-900 dark:text-white">{{ __('messages.problem_slow_calculations') }}</h3>
                    <p class="mt-1 text-sm text-primary-500 dark:text-gray-400 leading-relaxed">{{ __('messages.problem_slow_calculations_desc') }}</p>
                </div>
            </div>
            <div class="pain-card card p-6 border-l-4 border-l-accent-500 flex items-start space-x-4">
                <div class="w-10 h-10 bg-danger-100 dark:bg-danger-900/30 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-danger-600 dark:text-danger-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-primary-900 dark:text-white">{{ __('messages.problem_lack_transparency') }}</h3>
                    <p class="mt-1 text-sm text-primary-500 dark:text-gray-400 leading-relaxed">{{ __('messages.problem_lack_transparency_desc') }}</p>
                </div>
            </div>
            <div class="pain-card card p-6 border-l-4 border-l-accent-500 flex items-start space-x-4">
                <div class="w-10 h-10 bg-danger-100 dark:bg-danger-900/30 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-danger-600 dark:text-danger-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-primary-900 dark:text-white">{{ __('messages.problem_loan_tracking') }}</h3>
                    <p class="mt-1 text-sm text-primary-500 dark:text-gray-400 leading-relaxed">{{ __('messages.problem_loan_tracking_desc') }}</p>
                </div>
            </div>
            <div class="pain-card card p-6 border-l-4 border-l-accent-500 flex items-start space-x-4">
                <div class="w-10 h-10 bg-danger-100 dark:bg-danger-900/30 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-danger-600 dark:text-danger-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-primary-900 dark:text-white">{{ __('messages.problem_poor_accountability') }}</h3>
                    <p class="mt-1 text-sm text-primary-500 dark:text-gray-400 leading-relaxed">{{ __('messages.problem_poor_accountability_desc') }}</p>
                </div>
            </div>
            <div class="pain-card card p-6 border-l-4 border-l-accent-500 flex items-start space-x-4">
                <div class="w-10 h-10 bg-danger-100 dark:bg-danger-900/30 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-danger-600 dark:text-danger-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold text-primary-900 dark:text-white">{{ __('messages.problem_inconvenient_meetings') }}</h3>
                    <p class="mt-1 text-sm text-primary-500 dark:text-gray-400 leading-relaxed">{{ __('messages.problem_inconvenient_meetings_desc') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA SECTION --}}
<section class="py-16 lg:py-24 hero-gradient relative overflow-hidden">
    <div class="hero-glow bg-accent-400" style="top: -200px; right: -200px;"></div>
    <div class="hero-glow bg-accent-500" style="bottom: -200px; left: -200px;"></div>
    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl font-bold text-white">{{ __('messages.cta_title_1') }}<br><span class="text-accent-300">{{ __('messages.cta_title_2') }}</span></h2>
        <p class="mt-4 text-lg text-gray-300 max-w-2xl mx-auto">{{ __('messages.cta_desc') }}</p>
        @guest
            <div class="mt-8 flex flex-wrap gap-4 justify-center">
                <a href="{{ route('register') }}" class="btn-accent btn-lg inline-flex items-center shadow-xl hover:shadow-2xl">
                    {{ __('messages.cta_start_free') }}
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                <a href="{{ route('login') }}" class="btn-secondary btn-lg inline-flex items-center bg-white/10 text-white border-white/20 hover:bg-white/20 hover:text-white">
                    {{ __('messages.cta_sign_in') }}
                </a>
            </div>
        @else
            <div class="mt-8">
                <a href="{{ url('/dashboard') }}" class="btn-accent btn-lg inline-flex items-center shadow-xl hover:shadow-2xl">
                    {{ __('messages.cta_dashboard') }}
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>
        @endguest
    </div>
</section>

@endsection
