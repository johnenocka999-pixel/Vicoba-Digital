@extends('layouts.app')
@section('title', __('messages.secretary_dashboard'))
@section('content')
<div x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 200)">
    <template x-if="!loaded">
        <div class="space-y-6">
            <x-skeleton-card lines="1" />
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @for($i=0;$i<4;$i++)
                <x-skeleton-card lines="2" />
                @endfor
            </div>
            <div class="grid grid-cols-2 gap-4">
                <x-skeleton-card lines="3" />
                <x-skeleton-table columns="3" rows="3" />
            </div>
        </div>
    </template>
    <template x-if="loaded">
        <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <x-page-header
                :title="__('messages.secretary_dashboard')"
                :subtitle="($group->name ?? __('messages.vicoba_group')) . ' &middot; ' . __('messages.manage_member_records_meetings_attendance')"
            />

            @php
            $lnNumber = \App\Models\Setting::get('lipa_namba', '123456');
            $lnProvider = \App\Models\Setting::get('lipa_namba_provider', 'Tigo Pesa');
            @endphp
            <div class="card mb-6 bg-accent-50 dark:bg-accent-900 border-accent-200 dark:border-accent-700">
                <div class="card-body flex items-center gap-4">
                    <div class="p-3 rounded-full bg-accent-100 dark:bg-accent-800">
                        <svg class="w-6 h-6 text-accent-600 dark:text-accent-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm text-primary-500 dark:text-primary-400">{{ __('messages.pay_via') }}</p>
                        <p class="text-xl font-bold text-primary-900 dark:text-white">{{ $lnProvider }}: <span class="text-accent-600 dark:text-accent-400">{{ $lnNumber }}</span></p>
                        <p class="text-xs text-primary-400 mt-1">{{ __('messages.lipa_namba_info') }}</p>
                    </div>
                </div>
            </div>

            <div class="stat-grid">
                <x-kpi-card :title="__('messages.active_members_label')" :value="number_format($stats['totalMembers'] ?? 0)" accent="accent">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ __('messages.currently_active_in_group') }}</x-slot:helper>
                </x-kpi-card>
                <x-kpi-card :title="__('messages.upcoming_meetings_label')" :value="number_format($stats['upcomingMeetings'] ?? 0)" accent="success">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ __('messages.next_scheduled_sessions') }}</x-slot:helper>
                </x-kpi-card>
                <x-kpi-card :title="__('messages.last_meeting_attendance')" :value="($stats['lastMeetingAttendance'] ?? 0) . ' / ' . ($stats['totalMembers'] ?? 0)" accent="warning">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ $stats['lastMeetingDate'] ?? __('messages.no_meetings_yet') }} &middot; {{ $stats['attendanceRate'] ?? 0 }}% {{ __('messages.attendance') }}</x-slot:helper>
                </x-kpi-card>
                <x-kpi-card :title="__('messages.meetings_held')" :value="number_format($stats['meetingsHeld'] ?? 0)" accent="info">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ __('messages.total_completed_meetings') }}</x-slot:helper>
                </x-kpi-card>
                @if(($stats['pendingMemberActions'] ?? 0) > 0)
                <x-kpi-card :title="__('messages.pending_member_actions')" :value="number_format($stats['pendingMemberActions'] ?? 0)" accent="danger">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </x-slot:icon>
                    <x-slot:helper>{{ __('messages.registrations_or_updates') }}</x-slot:helper>
                </x-kpi-card>
                @endif
            </div>

            {{-- Personal Member Stats --}}
            <div class="card mb-6">
                <div class="card-header">
                    <h3 class="card-title">{{ __('messages.my_financial_summary') }}</h3>
                    <p class="card-subtitle">{{ __('messages.your_personal_vicoba_records') }}</p>
                </div>
                <div class="card-body">
                    <div class="stat-grid">
                        <x-kpi-card :title="__('messages.my_contributions')" :value="format_currency($personalStats['myContributions'] ?? 0)" accent="success">
                            <x-slot:icon>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/></svg>
                            </x-slot:icon>
                            <x-slot:helper>{{ __('messages.your_total_savings') }}</x-slot:helper>
                        </x-kpi-card>
                        <x-kpi-card :title="__('messages.my_social_fund')" :value="format_currency($personalStats['mySocialFund'] ?? 0)" accent="accent">
                            <x-slot:icon>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </x-slot:icon>
                            <x-slot:helper>{{ __('messages.your_social_fund_total') }}</x-slot:helper>
                        </x-kpi-card>
                        <x-kpi-card :title="__('messages.group_total_contributions')" :value="format_currency($personalStats['groupTotalContributions'] ?? 0)" accent="info">
                            <x-slot:icon>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </x-slot:icon>
                            <x-slot:helper>{{ __('messages.group_savings_total') }}</x-slot:helper>
                        </x-kpi-card>
                        <x-kpi-card :title="__('messages.group_total_social_fund')" :value="format_currency($personalStats['groupTotalSocialFund'] ?? 0)" accent="warning">
                            <x-slot:icon>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </x-slot:icon>
                            <x-slot:helper>{{ __('messages.total_group_social_fund') }}</x-slot:helper>
                        </x-kpi-card>
                    </div>
                </div>
            </div>

            <div class="section-grid">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('messages.member_records') }}</h3>
                        <p class="card-subtitle">{{ __('messages.recent_member_activity') }}</p>
                    </div>
                    <div class="card-body p-0">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>{{ __('messages.name_label') }}</th>
                                    <th>{{ __('messages.status_label') }}</th>
                                    <th>{{ __('messages.joined_label') }}</th>
                                    <th>{{ __('messages.action_label') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentMembers ?? [] as $gm)
                                <tr>
                                    <td class="font-medium">{{ $gm->user->name }}</td>
                                    <td><x-status-badge type="success" :label="ucfirst($gm->status)" /></td>
                                    <td class="text-primary-500">{{ $gm->joined_at?->format('d M Y') ?? 'N/A' }}</td>
                                    <td><a href="{{ route('members.show', $gm->user) }}" class="btn-primary btn-sm">{{ __('messages.view') }}</a></td>
                                </tr>
                                @empty
                                <tr><td colspan="4"><x-empty-state :title="__('messages.no_members_found')" /></td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="card-body border-t border-primary-100 dark:border-primary-700">
                        <a href="{{ route('members.index') }}" class="btn-primary btn-sm">{{ __('messages.view_all_members') }}</a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('messages.upcoming_meetings_list') }}</h3>
                        <p class="card-subtitle">{{ __('messages.upcoming_meetings_desc') }}</p>
                    </div>
                    <div class="card-body p-0">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>{{ __('messages.title_label') }}</th>
                                    <th>{{ __('messages.date_label') }}</th>
                                    <th>{{ __('messages.status_label') }}</th>
                                    <th>{{ __('messages.action_label') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($upcomingMeetings ?? [] as $meeting)
                                <tr>
                                    <td class="font-medium">{{ $meeting->title }}</td>
                                    <td class="text-primary-500">{{ $meeting->meeting_date->format('d M Y') }}</td>
                                    <td><x-status-badge type="info" :label="ucfirst($meeting->status)" /></td>
                                    <td><a href="{{ route('meetings.show', $meeting) }}" class="btn-primary btn-sm">{{ __('messages.manage_label') }}</a></td>
                                </tr>
                                @empty
                                <tr><td colspan="4"><x-empty-state :title="__('messages.no_upcoming_meetings')" :description="__('messages.schedule_next_meeting')" /></td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="card-body border-t border-primary-100 dark:border-primary-700">
                        <a href="{{ route('meetings.create') }}" class="btn-primary btn-sm">{{ __('messages.schedule_meeting_btn') }}</a>
                    </div>
                </div>
            </div>

            <div class="section-grid">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('messages.recent_administrative_activity') }}</h3>
                        <p class="card-subtitle">{{ __('messages.latest_admin_operations') }}</p>
                    </div>
                    <div class="card-body">
                        <div class="space-y-3">
                            @forelse($recentAdminActivity ?? [] as $log)
                            <div class="flex items-start gap-3 p-3 rounded-lg bg-primary-50 dark:bg-primary-800/50">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-primary-900 dark:text-gray-200">
                                        {{ $log->description ?? __('messages.activity_recorded') }}
                                    </p>
                                    <p class="text-xs text-primary-500 dark:text-gray-500 mt-0.5">
                                        {{ $log->created_at->diffForHumans() }}
                                        @if($log->user)
                                        &middot; {{ $log->user->name }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                            @empty
                            <p class="text-sm text-primary-500 text-center py-4">{{ __('messages.no_recent_activity') }}</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('messages.quick_actions') }}</h3>
                        <p class="card-subtitle">{{ __('messages.common_secretarial_tasks') }}</p>
                    </div>
                    <div class="card-body">
                        <div class="space-y-3">
                            <a href="{{ route('secretary.users.create') }}" class="flex items-center gap-3 p-4 rounded-xl bg-accent-50 dark:bg-accent-900/20 hover:bg-accent-100 dark:hover:bg-accent-900/40 transition-colors group">
                                <div class="kpi-icon bg-accent-100 text-accent-600 dark:bg-accent-900/30 dark:text-accent-400 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-accent-700 dark:text-accent-300">{{ __('messages.add_member') }}</p>
                                    <p class="text-xs text-accent-600 dark:text-accent-400">{{ __('messages.register_new_member') }}</p>
                                </div>
                            </a>
                            <a href="{{ route('notices.create') }}" class="flex items-center gap-3 p-4 rounded-xl bg-info-50 dark:bg-info-900/20 hover:bg-info-100 dark:hover:bg-info-900/40 transition-colors group">
                                <div class="kpi-icon bg-info-100 text-info-600 dark:bg-info-900/30 dark:text-info-400 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-info-700 dark:text-info-300">{{ __('messages.create_notice') }}</p>
                                    <p class="text-xs text-info-600 dark:text-info-400">{{ __('messages.create_notice_subtitle') }}</p>
                                </div>
                            </a>
                            <a href="{{ route('meetings.create') }}" class="flex items-center gap-3 p-4 rounded-xl bg-accent-50 dark:bg-accent-900/20 hover:bg-accent-100 dark:hover:bg-accent-900/40 transition-colors group">
                                <div class="kpi-icon bg-accent-100 text-accent-600 dark:bg-accent-900/30 dark:text-accent-400 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-accent-700 dark:text-accent-300">{{ __('messages.schedule_meeting_btn') }}</p>
                                    <p class="text-xs text-accent-600 dark:text-accent-400">{{ __('messages.create_new_meeting') }}</p>
                                </div>
                            </a>
                            <a href="{{ route('meetings.index') }}" class="flex items-center gap-3 p-4 rounded-xl bg-success-50 dark:bg-success-900/20 hover:bg-success-100 dark:hover:bg-success-900/40 transition-colors group">
                                <div class="kpi-icon bg-success-100 text-success-600 dark:bg-success-900/30 dark:text-success-400 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-success-700 dark:text-success-300">{{ __('messages.view_meetings') }}</p>
                                    <p class="text-xs text-success-600 dark:text-success-400">{{ __('messages.view_all_meetings') }}</p>
                                </div>
                            </a>
                            <a href="{{ route('members.index') }}" class="flex items-center gap-3 p-4 rounded-xl bg-warning-50 dark:bg-warning-900/20 hover:bg-warning-100 dark:hover:bg-warning-900/40 transition-colors group">
                                <div class="kpi-icon bg-warning-100 text-warning-600 dark:bg-warning-900/30 dark:text-warning-400 group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-warning-700 dark:text-warning-300">{{ __('messages.members_label') }}</p>
                                    <p class="text-xs text-warning-600 dark:text-warning-400">{{ __('messages.view_manage_members') }}</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <x-activity-feed
                    :activities="$groupActivity"
                    :title="__('messages.recent_group_activity')"
                    :subtitle="__('messages.group_activity_feed_desc')"
                />
            </div>
        </div>
    </template>
</div>
@endsection
