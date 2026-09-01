<!DOCTYPE html>
<html lang="en" class="h-full" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true', sidebarOpen: false }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'VICOBA — Digital Management System')</title>
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    @vite('resources/css/app.css')
    @stack('styles')
</head>
<body class="h-full font-sans bg-primary-50 dark:bg-primary-950 text-primary-900 dark:text-primary-100 transition-colors duration-200">
    <div id="toast-container" class="fixed top-4 right-4 z-50 flex flex-col space-y-2 pointer-events-none"></div>

    @auth
        @if(session('success'))
            <div class="toast-item toast-enter bg-success-50 dark:bg-success-900/90 border-l-4 border-success-500 text-success-700 dark:text-success-200 p-4 rounded-lg shadow-xl flex justify-between items-center fixed top-4 right-4 z-50 min-w-[320px] max-w-md" role="alert">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
                <button onclick="dismissToast(this.parentElement)" class="text-success-500 hover:text-success-700 ml-4 font-bold text-lg leading-none shrink-0">&times;</button>
            </div>
        @endif
        @if(session('error'))
            <div class="toast-item toast-enter bg-danger-50 dark:bg-danger-900/90 border-l-4 border-danger-500 text-danger-700 dark:text-danger-200 p-4 rounded-lg shadow-xl flex justify-between items-center fixed top-4 right-4 z-50 min-w-[320px] max-w-md" role="alert">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-sm font-medium">{{ session('error') }}</p>
                </div>
                <button onclick="dismissToast(this.parentElement)" class="text-danger-500 hover:text-danger-700 ml-4 font-bold text-lg leading-none shrink-0">&times;</button>
            </div>
        @endif

        <div class="flex h-full">
            <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-30 bg-black/50 lg:hidden"></div>
            @include('layouts.sidebar')
            <div class="flex-1 flex flex-col min-h-screen lg:pl-64">
                @include('layouts.navbar')
                <main class="content-area flex-1 p-4 sm:p-6 lg:p-8">
                    <div class="page-container">
                        @yield('content')
                    </div>
                </main>
            </div>
        </div>
    @else
        <main class="auth-main">
            @yield('content')
        </main>
    @endauth

    <script defer src="{{ asset('js/alpine.min.js') }}"></script>
    <script src="{{ asset('js/chart.umd.min.js') }}"></script>
    @stack('scripts')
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

        function toggleDarkMode() {
            const html = document.documentElement;
            const isDark = !html.classList.contains('dark');
            html.classList.toggle('dark', isDark);
            localStorage.setItem('darkMode', isDark);
            const alpineRoot = document.querySelector('[x-data]');
            if (alpineRoot && alpineRoot.__x) {
                alpineRoot.__x.$data.darkMode = isDark;
            } else if (typeof Alpine !== 'undefined') {
                const data = Alpine.$data(html);
                if (data && typeof data.darkMode !== 'undefined') {
                    data.darkMode = isDark;
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('form').forEach(function(form) {
                var clickedSubmit = null;
                form.querySelectorAll('button[type="submit"]').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        clickedSubmit = this;
                    });
                });
                form.addEventListener('submit', function() {
                    var btn = clickedSubmit || this.querySelector('button[type="submit"]');
                    if (btn && !btn.hasAttribute('data-no-loader')) {
                        btn.disabled = true;
                        btn.dataset.origHtml = btn.innerHTML;
                        btn.innerHTML = '<span class="btn-spinner"></span> {{ __('messages.processing') }}';
                    }
                    clickedSubmit = null;
                });
            });
        });
    </script>
</body>
</html>
