<header class="sticky top-0 z-20 bg-white/90 dark:bg-primary-900/90 backdrop-blur-lg border-b border-primary-200 dark:border-primary-800">
    <div class="flex items-center justify-between h-16 px-4 lg:px-6">
        {{-- Left: Mobile toggle + page title --}}
        <div class="flex items-center space-x-3">
            <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg text-primary-500 hover:text-primary-600 hover:bg-primary-100 dark:hover:bg-primary-800 lg:hidden">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <div>
                <h1 class="text-lg font-semibold text-primary-900 dark:text-white truncate">@yield('title', 'Dashboard')</h1>
            </div>
        </div>

        {{-- Right: Actions --}}
        <div class="flex items-center space-x-2 sm:space-x-3">
            {{-- Language toggle --}}
            <a href="{{ route('language.switch', app()->getLocale() === 'sw' ? 'en' : 'sw') }}" class="text-xs font-medium text-primary-500 hover:text-primary-600 dark:hover:text-gray-300 border border-primary-300 dark:border-primary-600 px-2 py-1 rounded-lg">
                {{ app()->getLocale() === 'sw' ? __('messages.switch_to_english') : __('messages.switch_to_swahili') }}
            </a>

            {{-- Dark mode toggle --}}
            <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)" class="p-2 rounded-lg text-primary-500 hover:text-primary-600 hover:bg-primary-100 dark:hover:bg-primary-800" title="{{ __('messages.toggle_dark_mode') }}">
                <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                <svg x-show="darkMode" class="w-5 h-5" style="display: none;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </button>

            {{-- Inbox link --}}
            <a href="{{ route('personal-chat.inbox') }}" class="relative p-2 rounded-lg text-primary-500 hover:text-primary-600 hover:bg-primary-100 dark:hover:bg-primary-800 transition-colors" title="{{ __('messages.inbox') }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </a>

            {{-- Notifications dropdown --}}
            <div class="relative" x-data="notificationDropdown()" @click.outside="open = false">
                <button @click="toggle()" class="relative p-2 rounded-lg text-primary-500 hover:text-primary-600 hover:bg-primary-100 dark:hover:bg-primary-800 transition-colors" title="{{ __('messages.notifications') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                    <span x-show="count > 0" x-text="count" x-cloak class="absolute -top-0.5 -right-0.5 inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 text-[10px] font-bold text-white bg-danger-500 rounded-full ring-2 ring-white dark:ring-primary-900"></span>
                </button>

                {{-- Dropdown panel --}}
                <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95 translate-y-1" x-transition:enter-end="opacity-100 scale-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100 translate-y-0" x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                     class="absolute right-0 mt-2 w-[380px] max-h-[480px] bg-white dark:bg-primary-800 rounded-xl shadow-2xl border border-primary-200 dark:border-primary-700 z-50 flex flex-col">
                    {{-- Header --}}
                    <div class="flex items-center justify-between px-4 py-3 border-b border-primary-100 dark:border-primary-700">
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-semibold text-primary-900 dark:text-white">{{ __('messages.notifications') }}</h3>
                            <span x-show="count > 0" x-text="count + ' {{ __('messages.new') }}'" x-cloak class="text-[10px] font-medium text-accent-600 dark:text-accent-400 bg-accent-100 dark:bg-accent-900/30 px-1.5 py-0.5 rounded-full"></span>
                        </div>
                        <button x-show="count > 0" @click.stop="markAllRead()" x-cloak class="text-xs font-medium text-accent-600 hover:text-accent-700 dark:text-accent-400 dark:hover:text-accent-300 transition-colors">
                            {{ __('messages.mark_all_read') }}
                        </button>
                    </div>

                    {{-- Notification list --}}
                    <div class="overflow-y-auto flex-1 divide-y divide-primary-50 dark:divide-primary-700/50">
                        <template x-if="loading">
                            <div class="flex items-center justify-center py-8">
                                <svg class="animate-spin h-5 w-5 text-accent-500" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            </div>
                        </template>
                        <template x-if="!loading && items.length === 0">
                            <div class="flex flex-col items-center justify-center py-8 px-4">
                                <div class="w-12 h-12 rounded-full bg-primary-100 dark:bg-primary-700 flex items-center justify-center mb-3">
                                    <svg class="w-6 h-6 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                </div>
                                <p class="text-sm font-medium text-primary-600 dark:text-gray-300">{{ __('messages.all_caught_up') }}</p>
                                <p class="text-xs text-primary-400 dark:text-gray-500 mt-0.5">{{ __('messages.no_notifications_desc') }}</p>
                            </div>
                        </template>
                        <template x-for="n in items" :key="n.id">
                            <div class="flex items-start gap-3 px-4 py-3 transition-colors"
                                 :class="n.status === 'unread' ? 'bg-accent-50/40 dark:bg-accent-900/10' : 'hover:bg-primary-50/50 dark:hover:bg-primary-700/30'">
                                {{-- Type icon --}}
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 mt-0.5"
                                     :class="{
                                         'bg-success-100 dark:bg-success-900/30': n.type === 'success',
                                         'bg-warning-100 dark:bg-warning-900/30': n.type === 'warning',
                                         'bg-danger-100 dark:bg-danger-900/30': n.type === 'error',
                                         'bg-accent-100 dark:bg-accent-900/30': n.type === 'info'
                                     }">
                                    <svg x-show="n.type === 'success'" class="w-4 h-4 text-success-600 dark:text-success-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <svg x-show="n.type === 'warning'" class="w-4 h-4 text-warning-600 dark:text-warning-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                                    <svg x-show="n.type === 'error'" class="w-4 h-4 text-danger-600 dark:text-danger-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <svg x-show="n.type === 'info'" class="w-4 h-4 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                {{-- Content --}}
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium truncate" :class="n.status === 'unread' ? 'text-primary-900 dark:text-white' : 'text-primary-700 dark:text-gray-300'" x-text="n.title"></p>
                                    <p class="text-xs text-primary-500 dark:text-gray-400 truncate mt-0.5" x-text="n.message"></p>
                                    <p class="text-[11px] text-primary-400 dark:text-gray-500 mt-1" x-text="n.created_at"></p>
                                </div>
                                {{-- Actions --}}
                                <div class="flex flex-col items-end gap-1 shrink-0">
                                    <button x-show="n.status === 'unread'" @click.stop="markRead(n)" x-cloak class="text-[11px] font-medium text-accent-600 hover:text-accent-700 dark:text-accent-400 dark:hover:text-accent-300">
                                        {{ __('messages.mark_read') }}
                                    </button>
                                    <span x-show="n.status === 'read'" x-cloak class="text-[11px] text-primary-400 dark:text-gray-500">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Footer --}}
                    <div class="border-t border-primary-100 dark:border-primary-700 px-4 py-2.5">
                        <a href="{{ route('notifications.index') }}" class="block text-center text-xs font-medium text-accent-600 hover:text-accent-700 dark:text-accent-400 dark:hover:text-accent-300 transition-colors">
                            {{ __('messages.view_all_notifications') }}
                        </a>
                    </div>
                </div>
            </div>

            {{-- Profile dropdown --}}
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center space-x-2 p-1.5 rounded-lg hover:bg-primary-100 dark:hover:bg-primary-800 transition-colors">
                    @if(auth()->user()->profile_photo)
                        <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}" class="w-8 h-8 rounded-lg object-cover">
                    @else
                        <div class="w-8 h-8 bg-accent-600 rounded-lg flex items-center justify-center text-white text-sm font-semibold">
                            {{ auth()->user()->initial }}
                        </div>
                    @endif
                    <span class="hidden sm:block text-sm font-medium text-primary-700 dark:text-gray-200">{{ auth()->user()->name }}</span>
                    <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open" x-cloak @click.outside="open = false" class="absolute right-0 mt-2 w-48 bg-white dark:bg-primary-800 rounded-lg shadow-xl border border-primary-200 dark:border-primary-700 py-1 z-50">
                    <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm text-primary-700 dark:text-gray-200 hover:bg-primary-50 dark:hover:bg-primary-700">{{ __('messages.profile') }}</a>
                    <a href="{{ route('savings-goals.index') }}" class="block px-4 py-2 text-sm text-primary-700 dark:text-gray-200 hover:bg-primary-50 dark:hover:bg-primary-700">{{ __('messages.savings_goals') }}</a>
                    <hr class="border-primary-200 dark:border-primary-700 my-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-danger-600 hover:bg-primary-50 dark:hover:bg-primary-700">{{ __('messages.sign_out') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
function notificationDropdown() {
    return {
        open: false,
        loading: false,
        count: 0,
        items: [],
        lastCount: 0,
        pollInterval: null,

        toggle() {
            this.open = !this.open;
            if (this.open) this.fetchNotifications();
        },

        fetchNotifications() {
            this.loading = true;
            fetch('{{ route("notifications.dropdown") }}')
                .then(r => r.json())
                .then(data => {
                    this.count = data.count;
                    this.items = data.notifications;
                    this.loading = false;
                })
                .catch(() => { this.loading = false; });
        },

        markRead(n) {
            fetch(`/notifications/${n.id}/read`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            }).then(r => r.json()).then(data => {
                n.status = 'read';
                this.count = data.count;
            });
        },

        markAllRead() {
            fetch('{{ route("notifications.read-all") }}', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            }).then(r => r.json()).then(data => {
                this.items.forEach(n => n.status = 'read');
                this.count = 0;
            });
        },

        pollUnread() {
            fetch('{{ route("notifications.unread-count") }}')
                .then(r => r.json())
                .then(data => {
                    if (data.count > this.lastCount && this.lastCount > 0 && data.latest) {
                        this.showDesktopNotification(data.count, data.latest);
                        if (this.open) this.fetchNotifications();
                    }
                    this.count = data.count;
                    this.lastCount = data.count;
                })
                .catch(() => {});
        },

        showDesktopNotification(count, latest) {
            if (!('Notification' in window)) return;
            if (Notification.permission === 'granted') {
                var title = latest ? latest.title : (count + ' new notification' + (count > 1 ? 's' : ''));
                new Notification(title, {
                    body: count + ' unread notification' + (count > 1 ? 's' : '') + ' — VICOBA',
                    icon: '/favicon.ico',
                    tag: 'vicoba-notif'
                });
            } else if (Notification.permission !== 'denied') {
                Notification.requestPermission();
            }
        },

        init() {
            this.pollUnread();
            this.pollInterval = setInterval(() => this.pollUnread(), 30000);
            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    if (this.pollInterval) { clearInterval(this.pollInterval); this.pollInterval = null; }
                } else {
                    this.pollUnread();
                    this.pollInterval = setInterval(() => this.pollUnread(), 30000);
                }
            });
            if (typeof window.Echo !== 'undefined') {
                window.Echo.private('App.Models.User.{{ auth()->id() }}')
                    .listen('.NotificationCreated', (e) => {
                        this.pollUnread();
                        if (this.open) this.fetchNotifications();
                    });
            }
        }
    };
}
</script>
