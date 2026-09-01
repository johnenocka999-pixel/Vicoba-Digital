@php
    $route = request()->route()->getName();
    $user = auth()->user();
    $isChairperson = $user->hasRole('chairperson');
    $isTreasurer = $user->hasRole('treasurer');
    $isSecretary = $user->hasRole('secretary');
    $isMember = $user->hasRole('member');
    $isOfficer = $isChairperson || $isTreasurer || $isSecretary;

    $dashboardIcon = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>';

    $iconMoney = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
    $iconSocial = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>';
    $iconUsers = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>';
    $iconCog = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>';
    $iconDoc = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>';
    $iconCalendar = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>';
    $iconLock = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>';

    if (! function_exists('navItem')) {
    function navItem($route, $name, $label, $icon, $activeCond = null) {
        $isActive = $activeCond ? str_contains($route ?? '', $activeCond) : $route === $name;
        $activeClass = $isActive ? 'sidebar-link-active' : 'sidebar-link-inactive';
        return "<a href=\"" . route($name) . "\" class=\"sidebar-link {$activeClass}\">{$icon}<span>{$label}</span></a>";
    }
    }
@endphp
<aside class="fixed inset-y-0 left-0 z-40 w-64 bg-primary-900 dark:bg-primary-950 flex flex-col transition-transform duration-300 lg:translate-x-0 shadow-xl lg:shadow-none lg:border-r lg:border-primary-800"
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
    {{-- Brand --}}
    <div class="flex items-center justify-between h-16 px-4 border-b border-primary-800">
        <a href="{{ url('/dashboard') }}" class="flex items-center space-x-2.5">
            <div class="w-8 h-8 bg-gradient-to-br from-accent-500 to-accent-600 rounded-lg flex items-center justify-center shadow-lg shadow-accent-500/20">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <span class="text-lg font-bold text-white tracking-tight">VICOBA</span>
        </a>
        <button @click="sidebarOpen = false" class="text-primary-400 hover:text-white lg:hidden p-1 rounded-lg hover:bg-primary-800">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- Role badge --}}
    <div class="px-4 py-2.5 border-b border-primary-800/60">
        <div class="flex items-center gap-2">
            <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-md bg-accent-500/10 text-accent-400 border border-accent-500/20">{{ $user->roles->first()?->name ?? 'member' }}</span>
            <span class="text-xs text-primary-500 truncate">{{ $user->name }}</span>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto px-2 py-3 space-y-0.5">
        {{-- Dashboard --}}
        <a href="{{ url('/dashboard') }}" class="sidebar-link {{ $route === 'dashboard' || str_contains($route ?? '', 'dashboard') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
            {!! $dashboardIcon !!}
            <span>{{ __('messages.dashboard') }}</span>
        </a>

        {{-- ==================== MEMBER ==================== --}}
        @php $isPureMember = $isMember && !$isOfficer; @endphp

        <x-sidebar-section name="my-finances" :show="$isPureMember" :icon="$iconMoney">
            {{ __('messages.my_finances') }}
            <x-slot:links>
                <a href="{{ route('contributions.index', ['mine' => 1]) }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'contributions') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    {{ __('messages.my_contributions') }}
                </a>
                <a href="{{ route('loans.index', ['mine' => 1]) }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'loans') && !str_contains($route ?? '', 'guarantor') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    {{ __('messages.my_loans') }}
                </a>
                <a href="{{ route('guarantor-requests.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'guarantor-requests') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    {{ __('messages.guarantor_requests') }}
                </a>
                <a href="{{ route('repayments.index', ['mine' => 1]) }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'repayments') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ __('messages.my_repayments') }}
                </a>
                <a href="{{ route('fines.index', ['mine' => 1]) }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'fines') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                    {{ __('messages.my_fines') }}
                </a>
                <a href="{{ route('withdrawals.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'withdrawals') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    {{ __('messages.withdrawals') }}
                </a>
            </x-slot:links>
        </x-sidebar-section>

        <x-sidebar-section name="member-social" :show="$isPureMember" :icon="$iconSocial">
            {{ __('messages.social') }}
            <x-slot:links>
                <a href="{{ route('social-fund.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'social-fund') && !str_contains($route ?? '', 'social-fund.disbursements') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    {{ __('messages.social_fund') }}
                </a>
                <a href="{{ route('social-fund.disbursements.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'social-fund.disbursements') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    {{ __('messages.request_disbursement') }}
                </a>
            </x-slot:links>
        </x-sidebar-section>

        <x-sidebar-section name="member-group" :show="$isPureMember" :icon="$iconUsers">
            {{ __('messages.group') }}
            <x-slot:links>
                <a href="{{ route('members.index') }}" class="sidebar-sub-link {{ $route === 'members.index' ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    {{ __('messages.all_members') }}
                </a>
                <a href="{{ route('meetings.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'meetings') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ __('messages.meetings') }}
                </a>
                <a href="{{ route('notices.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'notices') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ __('messages.notices') }}
                </a>
                <a href="{{ route('chat.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'chat/index') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    {{ __('messages.group_chat') }}
                </a>
                <a href="{{ route('personal-chat.inbox') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'personal-chat') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    {{ __('messages.inbox') }}
                </a>
                <a href="{{ route('admin.groups.rules') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'admin.groups.rules') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    {{ __('messages.group_rules') }}
                </a>
                <a href="{{ route('member.statement') }}" class="sidebar-sub-link {{ $route === 'member.statement' ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    {{ __('messages.my_statement') }}
                </a>
            </x-slot:links>
        </x-sidebar-section>

        {{-- ==================== TREASURER ==================== --}}
        <x-sidebar-section name="treasurer-my" :show="$isTreasurer" :icon="$iconMoney">
            {{ __('messages.my_finances') }}
            <x-slot:links>
                <a href="{{ route('contributions.index', ['mine' => 1, 'type' => 'weekly']) }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'contributions') && request('type') !== 'social_fund' ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    {{ __('messages.my_contributions') }}
                </a>
                <a href="{{ route('loans.index', ['mine' => 1]) }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'loans') && !str_contains($route ?? '', 'guarantor') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    {{ __('messages.my_loans') }}
                </a>
                <a href="{{ route('guarantor-requests.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'guarantor-requests') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    {{ __('messages.guarantor_requests') }}
                </a>
                <a href="{{ route('repayments.index', ['mine' => 1]) }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'repayments') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ __('messages.my_repayments') }}
                </a>
                <a href="{{ route('member.statement') }}" class="sidebar-sub-link {{ $route === 'member.statement' ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    {{ __('messages.my_statement') }}
                </a>
            </x-slot:links>
        </x-sidebar-section>

        <x-sidebar-section name="treasurer-ops" :show="$isTreasurer" :icon="$iconCog">
            {{ __('messages.operations') }}
            <x-slot:links>
                <a href="{{ route('contributions.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'contributions') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ __('messages.contributions') }}
                </a>
                <a href="{{ route('contributions.bulk.create') }}" class="sidebar-sub-link {{ $route === 'contributions.bulk.create' ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                    {{ __('messages.bulk_contributions') }}
                </a>
                <a href="{{ route('loans.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'loans') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    {{ __('messages.loans') }}
                </a>
                <a href="{{ route('repayments.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'repayments') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ __('messages.repayments') }}
                </a>
                <a href="{{ route('fines.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'fines') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                    {{ __('messages.fines') }}
                </a>
                <a href="{{ route('social-fund.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'social-fund') && !str_contains($route ?? '', 'social-fund.disbursements') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    {{ __('messages.social_fund') }}
                </a>
                <a href="{{ route('social-fund.disbursements.index') }}" class="sidebar-sub-link ml-6 {{ str_contains($route ?? '', 'social-fund.disbursements') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    {{ __('messages.request_disbursement') }}
                </a>
                <a href="{{ route('ledger.index') }}" class="sidebar-sub-link {{ $route === 'ledger.index' ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    {{ __('messages.ledger') }}
                </a>
                <a href="{{ route('dividends.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'dividends') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    {{ __('messages.dividends') }}
                </a>
                <a href="{{ route('lipa-namba.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'lipa-namba') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    {{ __('messages.lipa_namba') }}
                </a>
            </x-slot:links>
        </x-sidebar-section>

        <x-sidebar-section name="treasurer-records" :show="$isTreasurer" :icon="$iconDoc">
            {{ __('messages.records') }}
            <x-slot:links>
                <a href="{{ route('members.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'members') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                    {{ __('messages.members_label') }}
                </a>
                <a href="{{ route('meetings.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'meetings') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ __('messages.meetings') }}
                </a>
                <a href="{{ route('reports.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'reports') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    {{ __('messages.financial_reports') }}
                </a>
                <a href="{{ route('notices.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'notices') && !str_contains($route ?? '', 'notifications') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ __('messages.notices') }}
                </a>
                <a href="{{ route('admin.groups.rules') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'admin.groups.rules') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    {{ __('messages.group_rules') }}
                </a>
                <a href="{{ route('chat.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'chat/index') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    {{ __('messages.group_chat') }}
                </a>
                <a href="{{ route('personal-chat.inbox') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'personal-chat') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    {{ __('messages.inbox') }}
                </a>
            </x-slot:links>
        </x-sidebar-section>

        {{-- ==================== SECRETARY ==================== --}}
        <x-sidebar-section name="secretary-my" :show="$isSecretary" :icon="$iconMoney">
            {{ __('messages.my_finances') }}
            <x-slot:links>
                <a href="{{ route('contributions.index', ['mine' => 1, 'type' => 'weekly']) }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'contributions') && request('type') !== 'social_fund' ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    {{ __('messages.my_contributions') }}
                </a>
                <a href="{{ route('loans.index', ['mine' => 1]) }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'loans') && !str_contains($route ?? '', 'guarantor') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    {{ __('messages.my_loans') }}
                </a>
                <a href="{{ route('guarantor-requests.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'guarantor-requests') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    {{ __('messages.guarantor_requests') }}
                </a>
                <a href="{{ route('repayments.index', ['mine' => 1]) }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'repayments') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ __('messages.my_repayments') }}
                </a>
                <a href="{{ route('member.statement') }}" class="sidebar-sub-link {{ $route === 'member.statement' ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    {{ __('messages.my_statement') }}
                </a>
            </x-slot:links>
        </x-sidebar-section>

        <x-sidebar-section name="secretary-records" :show="$isSecretary" :icon="$iconDoc">
            {{ __('messages.records') }}
            <x-slot:links>
                <a href="{{ route('members.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'members') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                    {{ __('messages.members_label') }}
                </a>
                <a href="{{ route('notices.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'notices') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ __('messages.notices') }}
                </a>
                <a href="{{ route('admin.groups.rules') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'admin.groups.rules') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    {{ __('messages.group_rules') }}
                </a>
                <a href="{{ route('social-fund.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'social-fund') && !str_contains($route ?? '', 'social-fund.disbursements') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    {{ __('messages.social_fund') }}
                </a>
                <a href="{{ route('social-fund.disbursements.index') }}" class="sidebar-sub-link ml-6 {{ str_contains($route ?? '', 'social-fund.disbursements') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    {{ __('messages.request_disbursement') }}
                </a>
            </x-slot:links>
        </x-sidebar-section>

        <x-sidebar-section name="secretary-meetings" :show="$isSecretary" :icon="$iconCalendar">
            {{ __('messages.meetings') }}
            <x-slot:links>
                <a href="{{ route('meetings.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'meetings') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ __('messages.meetings') }}
                </a>
                <a href="{{ route('reports.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'reports') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    {{ __('messages.reports') }}
                </a>
                <a href="{{ route('chat.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'chat/index') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    {{ __('messages.group_chat') }}
                </a>
                <a href="{{ route('personal-chat.inbox') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'personal-chat') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    {{ __('messages.inbox') }}
                </a>
            </x-slot:links>
        </x-sidebar-section>

        {{-- ==================== CHAIRPERSON ==================== --}}
        <x-sidebar-section name="chairperson-my" :show="$isChairperson" :icon="$iconMoney">
            {{ __('messages.my_finances') }}
            <x-slot:links>
                <a href="{{ route('contributions.index', ['mine' => 1, 'type' => 'weekly']) }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'contributions') && request('type') !== 'social_fund' ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    {{ __('messages.my_contributions') }}
                </a>
                <a href="{{ route('loans.index', ['mine' => 1]) }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'loans') && !str_contains($route ?? '', 'guarantor') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    {{ __('messages.my_loans') }}
                </a>
                <a href="{{ route('guarantor-requests.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'guarantor-requests') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    {{ __('messages.guarantor_requests') }}
                </a>
                <a href="{{ route('repayments.index', ['mine' => 1]) }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'repayments') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ __('messages.my_repayments') }}
                </a>
                <a href="{{ route('member.statement') }}" class="sidebar-sub-link {{ $route === 'member.statement' ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    {{ __('messages.my_statement') }}
                </a>
            </x-slot:links>
        </x-sidebar-section>

        <x-sidebar-section name="chairperson-ops" :show="$isChairperson" :icon="$iconCog">
            {{ __('messages.operations') }}
            <x-slot:links>
                <a href="{{ route('members.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'members') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                    {{ __('messages.members_label') }}
                </a>
                <a href="{{ route('meetings.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'meetings') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ __('messages.meetings') }}
                </a>
                <a href="{{ route('notices.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'notices') && !str_contains($route ?? '', 'notifications') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ __('messages.notices') }}
                </a>
                <a href="{{ route('admin.groups.rules') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'admin.groups.rules') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    {{ __('messages.group_rules') }}
                </a>
                <a href="{{ route('social-fund.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'social-fund') && !str_contains($route ?? '', 'social-fund.disbursements') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    {{ __('messages.social_fund') }}
                </a>
                <a href="{{ route('social-fund.disbursements.index') }}" class="sidebar-sub-link ml-6 {{ str_contains($route ?? '', 'social-fund.disbursements') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    {{ __('messages.request_disbursement') }}
                </a>
                <a href="{{ route('chat.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'chat/index') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    {{ __('messages.group_chat') }}
                </a>
                <a href="{{ route('personal-chat.inbox') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'personal-chat') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    {{ __('messages.inbox') }}
                </a>
            </x-slot:links>
        </x-sidebar-section>

        <x-sidebar-section name="chairperson-admin" :show="$isChairperson" :icon="$iconLock">
            {{ __('messages.administration') }}
            <x-slot:links>
                <a href="{{ route('admin.join-requests.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'admin.join-requests') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    {{ __('messages.join_requests') }}
                </a>
                <a href="{{ route('social-fund.disbursements.pending') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'social-fund/disbursements/pending') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    {{ __('messages.disbursement_requests') }}
                </a>
                <a href="{{ route('loans.pending') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'loans/pending') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    {{ __('messages.loan_approvals') }}
                </a>
            </x-slot:links>
        </x-sidebar-section>

        <x-sidebar-section name="chairperson-admin2" :show="$isChairperson" :icon="$iconDoc">
            {{ __('messages.settings') }}
            <x-slot:links>
                <a href="{{ route('reports.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'reports') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    {{ __('messages.reports') }}
                </a>
                <a href="{{ route('admin.groups.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'admin.groups') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    {{ __('messages.group_profile') }}
                </a>
                <a href="{{ route('admin.settings.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'admin.settings') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                    {{ __('messages.settings') }}
                </a>
                <a href="{{ route('audit.index') }}" class="sidebar-sub-link {{ str_contains($route ?? '', 'audit') ? 'sidebar-sub-link-active' : '' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    {{ __('messages.activity_log') }}
                </a>
            </x-slot:links>
        </x-sidebar-section>

        {{-- Common bottom items --}}
        @if($isOfficer || $isMember)
            <div class="pt-3 mt-3 border-t border-primary-800/40 space-y-0.5">
                <a href="{{ route('profile') }}" class="sidebar-link sidebar-link-inactive">
                    <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    {{ __('messages.profile') }}
                </a>
                <a href="{{ route('savings-goals.index') }}" class="sidebar-link sidebar-link-inactive">
                    <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/></svg>
                    {{ __('messages.savings_goals') }}
                </a>
                <a href="{{ route('notifications.index') }}" class="sidebar-link sidebar-link-inactive">
                    <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    {{ __('messages.notifications') }}
                </a>
            </div>
        @endif
    </nav>

    {{-- Logout --}}
    <div class="px-2 py-3 border-t border-primary-800">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-link sidebar-link-inactive w-full">
                <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                {{ __('messages.sign_out') }}
            </button>
        </form>
    </div>
</aside>