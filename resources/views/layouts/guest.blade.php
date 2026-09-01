<!DOCTYPE html>
<html lang="en" class="scroll-smooth" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'VICOBA — Village Community Banking')</title>
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    @vite('resources/css/app.css')
    @stack('styles')
</head>
<body class="font-sans bg-white dark:bg-primary-950 text-primary-900 dark:text-primary-100 transition-colors duration-200">
    <div id="toast-container" class="fixed top-20 right-4 z-50 flex flex-col space-y-2 pointer-events-none"></div>

    {{-- Navigation --}}
    <nav class="fixed top-0 left-0 right-0 z-40 bg-white/80 dark:bg-primary-950/80 backdrop-blur-lg border-b border-primary-100/60 dark:border-primary-800/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20">
                <a href="{{ url('/') }}" class="flex items-center space-x-2.5 group">
                    <div class="w-9 h-9 bg-accent-600 rounded-xl flex items-center justify-center shadow-lg shadow-accent-500/20 group-hover:shadow-accent-500/30 transition-shadow">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <span class="text-xl font-bold text-primary-900 dark:text-white">VICOBA</span>
                </a>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ url('/') }}" class="text-sm font-medium text-primary-500 hover:text-accent-600 dark:text-gray-300 dark:hover:text-accent-400 transition-colors">{{ __('messages.home') }}</a>
                    <a href="{{ url('/#features') }}" class="text-sm font-medium text-primary-500 hover:text-accent-600 dark:text-gray-300 dark:hover:text-accent-400 transition-colors">{{ __('messages.features') }}</a>
                    <a href="{{ url('/#how-it-works') }}" class="text-sm font-medium text-primary-500 hover:text-accent-600 dark:text-gray-300 dark:hover:text-accent-400 transition-colors">{{ __('messages.how_it_works') }}</a>
                </div>

                <div class="flex items-center space-x-3">
                    <a href="{{ route('language.switch', app()->getLocale() === 'sw' ? 'en' : 'sw') }}"
                       class="text-xs font-medium text-primary-500 hover:text-primary-600 dark:text-gray-400 dark:hover:text-gray-200 border border-primary-300 dark:border-primary-600 px-2 py-1 rounded-lg">
                        {{ app()->getLocale() === 'sw' ? 'EN' : 'SW' }}
                    </a>
                    <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)" class="p-2 rounded-lg text-primary-500 hover:text-primary-600 dark:text-gray-400 dark:hover:text-gray-200 hover:bg-primary-50 dark:hover:bg-primary-800 transition-colors" aria-label="{{ __('messages.toggle_dark_mode') }}">
                        <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                        <svg x-show="darkMode" class="w-5 h-5" style="display: none;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </button>
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn-primary">{{ __('messages.dashboard') }}</a>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center px-4 py-2 text-sm font-medium text-primary-600 dark:text-gray-300 hover:text-accent-600 dark:hover:text-accent-400 transition-colors">{{ __('messages.login') }}</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-primary">{{ __('messages.get_started') }}</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Session toasts --}}
    @if(session('success'))
        <div class="toast-item toast-enter bg-success-50 dark:bg-success-900/90 border-l-4 border-success-500 text-success-700 dark:text-success-200 p-4 rounded-lg shadow-xl flex justify-between items-center fixed top-20 right-4 z-50 min-w-[320px] max-w-md" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
            <button onclick="dismissToast(this.parentElement)" class="text-success-500 hover:text-success-700 ml-4 font-bold text-lg leading-none shrink-0">&times;</button>
        </div>
    @endif
    @if(session('error'))
        <div class="toast-item toast-enter bg-danger-50 dark:bg-danger-900/90 border-l-4 border-danger-500 text-danger-700 dark:text-danger-200 p-4 rounded-lg shadow-xl flex justify-between items-center fixed top-20 right-4 z-50 min-w-[320px] max-w-md" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-sm font-medium">{{ session('error') }}</p>
            </div>
            <button onclick="dismissToast(this.parentElement)" class="text-danger-500 hover:text-danger-700 ml-4 font-bold text-lg leading-none shrink-0">&times;</button>
        </div>
    @endif

    {{-- Main content --}}
    <main class="auth-main">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-primary-900 dark:bg-primary-950 border-t border-primary-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
                <div class="lg:col-span-1">
                    <div class="flex items-center space-x-2.5 mb-4">
                        <div class="w-8 h-8 bg-accent-600 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <span class="text-lg font-bold text-white">VICOBA</span>
                    </div>
                    <p class="text-sm text-primary-500 leading-relaxed">{{ __('messages.footer_desc') }}</p>
                </div>

                <div>
                    <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">{{ __('messages.platform') }}</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ url('/') }}" class="text-sm text-primary-500 hover:text-accent-400 transition-colors">{{ __('messages.home') }}</a></li>
                        <li><a href="{{ url('/#features') }}" class="text-sm text-primary-500 hover:text-accent-400 transition-colors">{{ __('messages.features') }}</a></li>
                        <li><a href="{{ url('/#how-it-works') }}" class="text-sm text-primary-500 hover:text-accent-400 transition-colors">{{ __('messages.how_it_works') }}</a></li>
                        <li><a href="mailto:support@vikoba.org" class="text-sm text-primary-500 hover:text-accent-400 transition-colors">{{ __('messages.contact') }}</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">{{ __('messages.features') }}</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ url('/') }}" class="text-sm text-primary-500 hover:text-accent-400 transition-colors">{{ __('messages.contributions_link') }}</a></li>
                        <li><a href="{{ url('/') }}" class="text-sm text-primary-500 hover:text-accent-400 transition-colors">{{ __('messages.loan_management') }}</a></li>
                        <li><a href="{{ url('/') }}" class="text-sm text-primary-500 hover:text-accent-400 transition-colors">{{ __('messages.reports_analytics') }}</a></li>
                        <li><a href="{{ url('/') }}" class="text-sm text-primary-500 hover:text-accent-400 transition-colors">{{ __('messages.dividend_distribution') }}</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">{{ __('messages.connect') }}</h4>
                    <ul class="space-y-3">
                        <li class="flex items-center space-x-2 text-sm text-primary-500">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>support@vikoba.org</span>
                        </li>
                        <li class="flex items-center space-x-2 text-sm text-primary-500">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Tanzania</span>
                        </li>
                    </ul>
                    <div class="flex items-center space-x-3 mt-4">
                        <a href="#" class="w-9 h-9 bg-primary-800 hover:bg-accent-600 rounded-lg flex items-center justify-center text-primary-500 hover:text-white transition-all"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg></a>
                        <a href="#" class="w-9 h-9 bg-primary-800 hover:bg-accent-600 rounded-lg flex items-center justify-center text-primary-500 hover:text-white transition-all"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"/></svg></a>
                    </div>
                </div>
            </div>

            <div class="mt-10 pt-8 border-t border-primary-800 flex flex-col sm:flex-row items-center justify-between">
                <p class="text-sm text-primary-500">{!! __('messages.copyright', ['year' => date('Y')]) !!}</p>
                <div class="flex items-center space-x-4 mt-4 sm:mt-0">
                    <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)" class="text-sm text-primary-500 hover:text-accent-400 transition-colors">
                        <span x-show="!darkMode">{{ __('messages.dark_mode') }}</span>
                        <span x-show="darkMode" style="display: none;">{{ __('messages.light_mode') }}</span>
                    </button>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.toast-item').forEach(function(el) {
                var t = setTimeout(function() { dismissToast(el); }, 5000);
                el._toastTimer = t;
                el.addEventListener('mouseenter', function() { clearTimeout(t); });
                el.addEventListener('mouseleave', function() {
                    el._toastTimer = setTimeout(function() { dismissToast(el); }, 2000);
                });
            });
        });
        function dismissToast(el) {
            el.classList.remove('toast-enter');
            el.classList.add('toast-exit');
            setTimeout(function() { el.remove(); }, 300);
        }
        function showToast(message, type) {
            type = type || 'success';
            var container = document.getElementById('toast-container');
            var bg = type === 'success' ? 'bg-success-50 dark:bg-success-900/90 border-success-500 text-success-700 dark:text-success-200' :
                     type === 'error' ? 'bg-danger-50 dark:bg-danger-900/90 border-danger-500 text-danger-700 dark:text-danger-200' :
                     'bg-accent-50 dark:bg-accent-900/90 border-accent-500 text-accent-700 dark:text-accent-200';
            var icon = type === 'success' ? '<path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z\'/>' :
                       type === 'error' ? '<path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z\'/>' :
                       '<path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z\'/>';
            var el = document.createElement('div');
            el.className = 'toast-item toast-enter pointer-events-auto ' + bg + ' border-l-4 p-4 rounded-lg shadow-xl flex justify-between items-center min-w-[320px] max-w-md';
            el.innerHTML = '<div class=\'flex items-center\'><svg class=\'w-5 h-5 mr-2 shrink-0\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'>' + icon + '</svg><p class=\'text-sm font-medium\'>' + message + '</p></div><button onclick="dismissToast(this.parentElement)" class="ml-4 font-bold text-lg leading-none shrink-0 hover:opacity-75">&times;</button>';
            container.appendChild(el);
            var t = setTimeout(function() { dismissToast(el); }, 5000);
            el._toastTimer = t;
            el.addEventListener('mouseenter', function() { clearTimeout(t); });
            el.addEventListener('mouseleave', function() {
                el._toastTimer = setTimeout(function() { dismissToast(el); }, 2000);
            });
        }
    </script>
    <script>
        function togglePasswordVisibility(id) {
            const input = document.getElementById(id);
            const eye = document.getElementById(id + '-eye');
            if (!input || !eye) return;
            if (input.type === 'password') {
                input.type = 'text';
                eye.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>';
            } else {
                input.type = 'password';
                eye.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
            }
        }
    </script>
    <script defer src="{{ asset('js/alpine.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
