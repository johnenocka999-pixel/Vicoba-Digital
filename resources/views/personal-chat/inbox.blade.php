@extends('layouts.app')
@section('title', __('messages.inbox'))
@section('content')
<div class="h-[calc(100vh-8rem)] flex flex-col card overflow-hidden" x-data="inboxApp()">
    <div class="card-header border-b border-primary-100 dark:border-primary-700 px-4 sm:px-6 py-3 flex items-center justify-between shrink-0">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-accent-400 to-accent-600 flex items-center justify-center text-white font-bold text-sm shadow-lg shadow-accent-500/20">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
            </div>
            <div>
                <h3 class="font-semibold text-primary-900 dark:text-white text-sm">{{ __('messages.inbox') }}</h3>
                <p class="text-xs text-primary-400 dark:text-gray-500">{{ $conversations->count() }} {{ __('messages.conversations') }}</p>
            </div>
        </div>
        <button @click="showNewChat = true; fetchMembers()"
            class="btn-accent px-3 py-2 rounded-xl text-sm font-medium flex items-center gap-2 transition-all hover:shadow-lg hover:shadow-accent-500/20 active:scale-95">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span class="hidden sm:inline">{{ __('messages.new_chat') }}</span>
        </button>
    </div>

    <div class="flex-1 overflow-y-auto">
        @forelse($conversations as $conv)
        <a href="{{ route('personal-chat.show', $conv['id']) }}"
           class="flex items-center gap-3 px-4 sm:px-6 py-3 hover:bg-primary-50 dark:hover:bg-primary-800/50 transition-colors border-b border-primary-100 dark:border-primary-700/50 group">
            <div class="relative shrink-0">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-accent-400 to-accent-600 flex items-center justify-center text-white font-bold text-sm shadow-md">
                    {{ $conv['other_user']['initial'] }}
                </div>
                <div class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-success-400 border-2 border-white dark:border-primary-800 rounded-full"></div>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-sm font-semibold text-primary-900 dark:text-white truncate">{{ $conv['other_user']['name'] }}</p>
                    @if($conv['last_message'])
                    <span class="text-[10px] text-primary-400 dark:text-gray-500 shrink-0">{{ $conv['last_message']['time'] }}</span>
                    @endif
                </div>
                <div class="flex items-center justify-between gap-2 mt-0.5">
                    <p class="text-xs text-primary-400 dark:text-gray-500 truncate">
                        @if($conv['last_message'])
                            @if($conv['last_message']['attachment_type'] === 'image')
                                📷 {{ __('messages.photo') }}
                            @elseif($conv['last_message']['attachment_type'] === 'document')
                                📄 {{ $conv['last_message']['attachment_name'] }}
                            @else
                                {{ $conv['last_message']['message'] }}
                            @endif
                        @else
                            {{ __('messages.no_messages_yet') }}
                        @endif
                    </p>
                    @if($conv['unread_count'] > 0)
                    <span class="w-5 h-5 bg-accent-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center shrink-0 shadow-sm"
                          x-text="{{ $conv['unread_count'] > 99 ? '99+' : $conv['unread_count'] }}"></span>
                    @endif
                </div>
            </div>
        </a>
        @empty
        <div class="flex-1 flex items-center justify-center min-h-[300px]">
            <div class="text-center py-12 px-6">
                <div class="w-20 h-20 mx-auto mb-5 rounded-full bg-gradient-to-br from-accent-100 to-accent-200 dark:from-accent-900/30 dark:to-accent-800/20 flex items-center justify-center">
                    <svg class="w-10 h-10 text-accent-400 dark:text-accent-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-primary-900 dark:text-white mb-1">{{ __('messages.no_conversations') }}</h3>
                <p class="text-sm text-primary-400 dark:text-gray-500 max-w-sm mx-auto mb-4">{{ __('messages.start_private_chat_hint') }}</p>
                <button @click="showNewChat = true; fetchMembers()"
                    class="btn-accent px-4 py-2 rounded-xl text-sm font-medium inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    {{ __('messages.new_chat') }}
                </button>
            </div>
        </div>
        @endforelse
    </div>

    {{-- New Chat Modal --}}
    <div x-show="showNewChat" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="absolute inset-0 bg-black/50 dark:bg-black/70" @click="showNewChat = false"></div>
        <div class="relative bg-white dark:bg-primary-800 rounded-2xl shadow-2xl w-full max-w-md overflow-hidden"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95">
            <div class="px-5 pt-5 pb-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-primary-900 dark:text-white">{{ __('messages.new_chat') }}</h3>
                    <button @click="showNewChat = false" class="text-primary-400 hover:text-primary-600 dark:hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" x-model="searchQuery" @input.debounce.300ms="fetchMembers()"
                        placeholder="{{ __('messages.search_members') }}"
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-primary-200 dark:border-primary-600 bg-primary-50 dark:bg-primary-700 text-sm text-primary-900 dark:text-white placeholder-primary-400 focus:ring-2 focus:ring-accent-500 focus:border-accent-500 transition-shadow">
                </div>
            </div>
            <div class="max-h-80 overflow-y-auto border-t border-primary-100 dark:border-primary-700">
                <template x-if="loadingMembers">
                    <div class="flex items-center justify-center py-8">
                        <svg class="w-6 h-6 text-accent-500 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                    </div>
                </template>
                <template x-if="!loadingMembers && members.length === 0">
                    <div class="text-center py-8 px-4">
                        <svg class="w-10 h-10 mx-auto text-primary-300 dark:text-primary-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <p class="text-sm text-primary-400 dark:text-gray-500">{{ __('messages.no_members_found') }}</p>
                    </div>
                </template>
                <template x-if="!loadingMembers && members.length > 0">
                    <div>
                        <template x-for="member in members" :key="member.id">
                            <a :href="'{{ url('/chat/start/') }}/' + member.id"
                               class="flex items-center gap-3 px-5 py-3 hover:bg-primary-50 dark:hover:bg-primary-700/50 transition-colors border-b border-primary-50 dark:border-primary-700/50 last:border-b-0">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-accent-400 to-accent-600 flex items-center justify-center text-white font-bold text-sm shadow-sm shrink-0">
                                    <span x-text="member.initial"></span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-medium text-primary-900 dark:text-white truncate" x-text="member.name"></p>
                                    <p class="text-[10px] text-primary-400 dark:text-gray-500" x-text="member.role"></p>
                                </div>
                                <svg class="w-4 h-4 text-primary-300 dark:text-primary-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            </a>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>

@php
    $membersSearchRoute = route('personal-chat.members');
@endphp
@push('scripts')
<script>
    function inboxApp() {
        return {
            showNewChat: false,
            searchQuery: '',
            members: [],
            loadingMembers: false,

            async fetchMembers() {
                this.loadingMembers = true;
                try {
                    const res = await fetch('{{ $membersSearchRoute }}?search=' + encodeURIComponent(this.searchQuery));
                    const data = await res.json();
                    this.members = data.members || [];
                } catch (e) {
                    this.members = [];
                }
                this.loadingMembers = false;
            },
        };
    }
</script>
@endpush
@endsection
