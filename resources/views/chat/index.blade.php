@extends('layouts.app')
@section('title', __('messages.group_chat'))
@section('content')
<div class="h-[calc(100vh-8rem)] flex flex-col lg:flex-row gap-4">
    <div class="flex-1 flex flex-col card overflow-hidden" x-data="chat()">
        <div class="card-header border-b border-primary-100 dark:border-primary-700 px-4 sm:px-6 py-3 flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-accent-400 to-accent-600 flex items-center justify-center text-white font-bold text-sm shadow-lg shadow-accent-500/20">
                    {{ defaultGroup()?->initial ?? 'G' }}
                </div>
                <div>
                    <h3 class="font-semibold text-primary-900 dark:text-white text-sm">{{ defaultGroup()?->name ?? __('messages.no_group') }}</h3>
                    <p class="text-xs text-primary-400 dark:text-gray-500">{{ $totalMembers }} {{ __('messages.members') }} · <span x-text="onlineCount"></span> {{ __('messages.online') }}</p>
                </div>
            </div>
            <button onclick="document.getElementById('members-sidebar').classList.toggle('hidden')" class="lg:hidden btn-secondary btn-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-4 sm:p-6 space-y-2 relative bg-primary-50/40 dark:bg-primary-900/20" x-init="init()" id="chat-messages" @scroll="handleScroll" x-ref="chatContainer">
            <div x-show="isDragging" class="sticky top-0 left-0 right-0 bg-accent-500/10 dark:bg-accent-400/10 border-2 border-dashed border-accent-400 rounded-xl z-10 flex items-center justify-center py-12 backdrop-blur-sm pointer-events-none"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100">
                <div class="text-center">
                    <svg class="w-12 h-12 mx-auto text-accent-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    <p class="text-sm font-medium text-accent-700 dark:text-accent-300">{{ __('messages.drop_file_here') }}</p>
                </div>
            </div>
            <template x-for="(msg, index) in messages" :key="msg.id">
                <div>
                    <div x-show="msg.showDate" class="flex justify-center my-4">
                        <span class="px-3 py-1 text-xs font-medium text-primary-500 dark:text-gray-400 bg-white/70 dark:bg-primary-800/70 border border-primary-200 dark:border-primary-600 shadow-sm rounded-full" x-text="msg.dateLabel"></span>
                    </div>
                    <div class="flex relative" :class="msg.is_mine ? 'justify-end' : 'justify-start'"
                         @mouseenter="hoveredId = msg.id" @mouseleave="hoveredId = null"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0">
                        <div class="max-w-[85%] sm:max-w-[70%]">
                            <div class="flex items-end gap-2" :class="msg.is_mine ? 'flex-row-reverse' : ''">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shrink-0 shadow-sm"
                                    :class="msg.is_mine ? 'bg-accent-400 text-white dark:bg-accent-600' : 'bg-primary-300 text-white dark:bg-primary-600'"
                                    x-text="msg.initial">
                                </div>
                                <div>
                                    <div class="text-xs mb-0.5 flex items-center gap-1.5" :class="msg.is_mine ? 'flex-row-reverse' : ''">
                                        <span x-text="msg.user_name" class="font-semibold text-primary-700 dark:text-gray-300"></span>
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-medium leading-none"
                                              :class="roleBadgeClass(msg.role)"
                                              x-text="msg.role"></span>
                                        <span x-text="msg.time" class="text-[10px] text-primary-400 dark:text-gray-500"></span>
                                    </div>

                                    <div class="rounded-2xl px-4 py-2.5 text-sm leading-relaxed space-y-1.5 max-w-[280px] sm:max-w-xs"
                                        :class="msg.is_mine
                                            ? 'bg-gradient-to-br from-accent-500 to-accent-600 text-white rounded-br-md shadow-sm shadow-accent-500/20'
                                            : 'bg-info-100 dark:bg-primary-800 text-primary-900 dark:text-white rounded-bl-md border border-info-200 dark:border-primary-600 shadow-sm'">
                                        <template x-if="msg.reply_to">
                                            <div class="text-xs border-l-2 pl-2.5 py-1 opacity-75"
                                                 :class="msg.is_mine ? 'border-white/50' : 'border-primary-300 dark:border-primary-500'">
                                                <p class="font-medium truncate" x-text="'{{ __('messages.replying_to') }} ' + msg.reply_to.user_name"></p>
                                                <p class="truncate" x-text="msg.reply_to.message"></p>
                                            </div>
                                        </template>
                                        <template x-if="msg.attachment_path && msg.attachment_type === 'image'">
                                            <div class="rounded-lg overflow-hidden cursor-pointer -mx-1 -mt-0.5" @click="openLightbox(msg.attachment_path)">
                                                <img :src="msg.attachment_path" :alt="msg.attachment_name" class="w-full h-auto max-h-60 object-cover" loading="lazy">
                                            </div>
                                        </template>
                                        <template x-if="msg.attachment_path && msg.attachment_type === 'document'">
                                            <a :href="msg.attachment_path" target="_blank" rel="noopener"
                                               class="flex items-center gap-2.5 p-2 rounded-lg transition-colors -mx-1 -mt-0.5"
                                               :class="msg.is_mine ? 'bg-white/15 hover:bg-white/25' : 'bg-primary-100 dark:bg-primary-700 hover:bg-primary-200 dark:hover:bg-primary-600'">
                                                <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0"
                                                     :class="msg.is_mine ? 'bg-white/20' : 'bg-accent-100 dark:bg-accent-900/30'">
                                                    <svg class="w-5 h-5" :class="msg.is_mine ? 'text-white' : 'text-accent-600 dark:text-accent-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <p class="text-xs font-medium truncate" x-text="msg.attachment_name"></p>
                                                    <p class="text-[10px] opacity-70">{{ __('messages.download_file') }}</p>
                                                </div>
                                                <svg class="w-4 h-4 shrink-0 opacity-60" :class="msg.is_mine ? 'text-white' : 'text-primary-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                            </a>
                                        </template>
                                        <template x-if="msg.message && !(msg.attachment_path && !msg.message)">
                                            <p class="whitespace-pre-wrap break-words" x-text="msg.message"></p>
                                        </template>
                                    </div>

                                    <div x-show="msg.reactions && msg.reactions.length > 0" class="flex flex-wrap gap-1 mt-1">
                                        <template x-for="r in msg.reactions" :key="r.reaction">
                                            <button @click="toggleReaction(msg.id, r.reaction)"
                                                class="text-xs px-1.5 py-0.5 rounded-full border transition-all select-none"
                                                :class="r.reacted
                                                    ? 'bg-accent-50 dark:bg-accent-900/40 border-accent-300 dark:border-accent-700 shadow-sm'
                                                    : 'bg-white/70 dark:bg-primary-800/70 border-primary-200 dark:border-primary-600 hover:border-accent-300 hover:bg-white'">
                                                <span x-text="r.reaction"></span>
                                                <span class="ml-0.5 text-primary-500 dark:text-gray-400 text-[10px] font-medium" x-text="r.count"></span>
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <div x-show="hoveredId === msg.id" class="flex mt-0.5" :class="msg.is_mine ? 'justify-end' : 'justify-start'">
                                <div class="flex items-center gap-0.5 bg-white dark:bg-primary-800 border border-primary-200 dark:border-primary-600 rounded-full px-1.5 py-0.5 shadow-md">
                                    <template x-for="emoji in ['\u{1F44D}','\u2764\uFE0F','\u{1F602}','\u{1F62E}','\u{1F622}','\u{1F64F}']" :key="emoji">
                                        <button @click="toggleReaction(msg.id, emoji)"
                                            class="w-6 h-6 flex items-center justify-center rounded-full hover:bg-primary-100 dark:hover:bg-primary-700 text-sm transition-transform hover:scale-125"
                                            x-text="emoji"
                                            :title="emoji">
                                        </button>
                                    </template>
                                    <span class="w-px h-4 bg-primary-200 dark:bg-primary-600 mx-0.5"></span>
                                    <button @click="setReplyTo(msg)"
                                        class="w-6 h-6 flex items-center justify-center rounded-full hover:bg-accent-100 dark:hover:bg-accent-800 transition-colors"
                                        title="{{ __('messages.reply') }}">
                                        <svg class="w-3.5 h-3.5 text-primary-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
            <div x-show="!messages.length" class="flex-1 flex items-center justify-center min-h-[300px]">
                <div class="text-center py-12 px-6">
                    <div class="w-20 h-20 mx-auto mb-5 rounded-full bg-gradient-to-br from-accent-100 to-accent-200 dark:from-accent-900/30 dark:to-accent-800/20 flex items-center justify-center">
                        <svg class="w-10 h-10 text-accent-400 dark:text-accent-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-primary-900 dark:text-white mb-1">{{ __('messages.no_messages_yet') }}</h3>
                    <p class="text-sm text-primary-400 dark:text-gray-500 max-w-sm mx-auto">{{ __('messages.start_conversation') }}</p>
                </div>
            </div>

            <div x-show="typingUsers.length > 0" class="flex items-center gap-2 text-xs text-primary-500 dark:text-gray-400 py-1 px-2"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100">
                <div class="flex -space-x-1">
                    <template x-for="u in typingUsers" :key="u.id">
                        <div class="w-5 h-5 rounded-full bg-gradient-to-br from-accent-400 to-accent-600 flex items-center justify-center text-white text-[8px] font-bold border-2 border-white dark:border-primary-800"
                             x-text="u.initial"></div>
                    </template>
                </div>
                <span x-text="typingLabel" class="italic"></span>
                <span class="flex gap-0.5">
                    <span class="w-1 h-1 bg-accent-400 dark:bg-accent-500 rounded-full animate-bounce" style="animation-delay: 0s"></span>
                    <span class="w-1 h-1 bg-accent-400 dark:bg-accent-500 rounded-full animate-bounce" style="animation-delay: 0.15s"></span>
                    <span class="w-1 h-1 bg-accent-400 dark:bg-accent-500 rounded-full animate-bounce" style="animation-delay: 0.3s"></span>
                </span>
            </div>

            <div x-ref="bottom" id="chat-bottom"></div>

            <button x-show="!isAtBottom" @click="scrollDown"
                class="fixed bottom-24 right-8 lg:right-72 xl:right-80 w-10 h-10 rounded-full bg-accent-500 text-white shadow-lg shadow-accent-500/30 flex items-center justify-center transition-all hover:bg-accent-600 hover:scale-110 active:scale-95 z-10"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-50"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
            </button>
        </div>

        <div class="border-t border-primary-200 dark:border-primary-700 shrink-0 bg-white dark:bg-primary-800/50">
            <div x-show="replyingTo" class="flex items-center justify-between px-4 py-2 bg-accent-50/80 dark:bg-primary-800 border-b border-primary-200 dark:border-primary-700"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0">
                <div class="flex items-center gap-2 text-xs text-accent-700 dark:text-accent-300 min-w-0">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                    <span class="font-medium shrink-0">{{ __('messages.replying_to') }}</span>
                    <span x-text="replyingTo.user_name" class="font-semibold text-accent-800 dark:text-accent-200 shrink-0"></span>
                    <span class="truncate text-accent-600 dark:text-accent-400" x-text="'&ldquo;' + replyingTo.message + '&rdquo;'"></span>
                </div>
                <button @click="replyingTo = null" class="shrink-0 ml-2 text-primary-300 hover:text-danger-500 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div x-show="filePreview" class="px-4 py-2 border-b border-primary-200 dark:border-primary-700 bg-primary-50/50 dark:bg-primary-800/30"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0">
                <div class="flex items-center gap-3">
                    <template x-if="filePreviewType === 'image'">
                        <div class="relative w-16 h-16 rounded-lg overflow-hidden border border-primary-200 dark:border-primary-600 shrink-0">
                            <img :src="filePreview" class="w-full h-full object-cover" alt="Preview">
                            <button @click="clearFile" class="absolute -top-1 -right-1 w-5 h-5 bg-danger-500 text-white rounded-full flex items-center justify-center shadow-md hover:bg-danger-600 transition-colors">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </template>
                    <template x-if="filePreviewType === 'document'">
                        <div class="flex items-center gap-3 flex-1 min-w-0">
                            <div class="w-10 h-10 rounded-lg bg-accent-100 dark:bg-accent-900/30 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-medium text-primary-800 dark:text-white truncate" x-text="fileName"></p>
                                <p class="text-[10px] text-primary-400 dark:text-gray-500" x-text="fileSize"></p>
                            </div>
                            <button @click="clearFile" class="text-primary-300 hover:text-danger-500 transition-colors shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </template>
                </div>
            </div>

            <form @submit.prevent="sendMessage" class="flex gap-2 sm:gap-3 p-3 sm:p-4 bg-white dark:bg-primary-800/50">
                <input type="file" x-ref="fileInput" @change="handleFileSelect" class="hidden"
                       accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.txt,.csv">
                <div class="flex-1 relative">
                    <input type="text" x-model="newMessage" x-ref="messageInput" placeholder="{{ __('messages.type_message') }}"
                        class="w-full rounded-xl border border-primary-200 dark:border-primary-600 bg-white dark:bg-primary-800 pl-4 pr-10 py-2.5 text-sm focus:ring-2 focus:ring-accent-500 focus:border-accent-500 dark:text-white placeholder-primary-400 transition-shadow"
                        maxlength="2000" @keydown="handleKeydown" @input.debounce.2000="sendTyping">
                    <span x-show="newMessage.length > 0" class="absolute right-3 top-1/2 -translate-y-1/2 text-[10px] text-primary-300 dark:text-gray-600" x-text="newMessage.length + '/2000'"></span>
                </div>
                <button type="button" @click="$refs.fileInput.click()" class="btn-secondary px-3 py-2.5 rounded-xl h-full flex items-center transition-all hover:scale-110" title="{{ __('messages.attach_file') }}">
                    <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                </button>
                <div class="relative">
                    <button type="button" @click.stop="emojiPickerOpen = !emojiPickerOpen" class="btn-secondary px-3 py-2.5 rounded-xl h-full flex items-center transition-all hover:scale-110 text-lg" title="{{ __('messages.emoji') }}">
                        <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </button>
                    <div x-show="emojiPickerOpen" @click.away="emojiPickerOpen = false" @keydown.escape.window="emojiPickerOpen = false"
                        class="absolute bottom-full right-0 mb-2 w-72 sm:w-80 p-2 bg-white dark:bg-primary-800 border border-primary-200 dark:border-primary-600 rounded-2xl shadow-xl grid grid-cols-8 gap-1 max-h-48 overflow-y-auto z-20"
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100">
                        <template x-for="emoji in emojiList" :key="emoji">
                            <button type="button" @click="insertEmoji(emoji); emojiPickerOpen = false"
                                class="w-7 h-7 flex items-center justify-center rounded-lg hover:bg-primary-100 dark:hover:bg-primary-700 text-lg transition-transform hover:scale-125"
                                x-text="emoji"></button>
                        </template>
                    </div>
                </div>
                <button type="submit" :disabled="!canSend"
                    class="btn-accent px-4 sm:px-5 py-2.5 rounded-xl disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2 transition-all hover:shadow-lg hover:shadow-accent-500/20 active:scale-95">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    <span class="hidden sm:inline">{{ __('messages.send') }}</span>
                </button>
            </form>
        </div>
    </div>

    <div id="members-sidebar" class="hidden lg:flex lg:flex-col lg:w-72 card overflow-hidden shrink-0">
        <div class="card-header border-b border-primary-100 dark:border-primary-700 px-4 py-3">
            <h4 class="font-semibold text-sm text-primary-900 dark:text-white flex items-center gap-2">
                <svg class="w-4 h-4 text-accent-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                {{ __('messages.members') }} ({{ $totalMembers }})
            </h4>
        </div>
        <div class="flex-1 overflow-y-auto p-3 space-y-1">
            @forelse($members as $member)
            <div class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-primary-50 dark:hover:bg-primary-800/50 transition-colors group">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-accent-400 to-accent-600 flex items-center justify-center text-white text-xs font-bold shrink-0">
                        {{ $member->user?->initial ?? '?' }}
                    </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-medium text-primary-900 dark:text-white truncate">{{ $member->user?->name ?? __('messages.unknown') }}</p>
                    <p class="text-[10px] text-primary-400 dark:text-gray-500">{{ $member->role?->name ?? __('messages.member') }}</p>
                </div>
                @if($member->user_id !== auth()->id())
                <a href="{{ route('personal-chat.start', $member->user_id) }}"
                   class="opacity-0 group-hover:opacity-100 transition-opacity p-1.5 rounded-lg hover:bg-accent-100 dark:hover:bg-accent-900/30"
                   title="{{ __('messages.message_user', ['name' => $member->user?->name ?? __('messages.unknown')]) }}">
                    <svg class="w-4 h-4 text-accent-500 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </a>
                @endif
            </div>
            @empty
            <div class="text-center py-8">
                <p class="text-sm text-primary-400 dark:text-gray-500">{{ __('messages.no_members') }}</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<div x-show="lightboxImage" @click="lightboxImage = null" class="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4 cursor-pointer"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">
    <img :src="lightboxImage" class="max-w-full max-h-full object-contain rounded-lg shadow-2xl" @click.stop>
    <button @click="lightboxImage = null" class="absolute top-4 right-4 w-10 h-10 bg-black/50 hover:bg-black/70 text-white rounded-full flex items-center justify-center transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
</div>

@php
    $chatFetchRoute = route('chat.fetch');
    $chatStoreRoute = route('chat.store');
    $chatTypingRoute = route('chat.typing');
    $chatReactUrl = route('chat.react', ['message' => '__MSG__']);
    $csrfToken = csrf_token();
    $chatUserId = auth()->id();
@endphp
@push('scripts')
<script>
    function chat() {
        return {
            messages: @json($chatMessages),
            newMessage: '',
            lastId: {{ $lastId }},
            polling: null,
            isAtBottom: true,
            typingUsers: [],
            replyingTo: null,
            emojiPickerOpen: false,
            hoveredId: null,
            selectedFile: null,
            filePreview: null,
            filePreviewType: null,
            fileName: '',
            fileSize: '',
            lightboxImage: null,
            isDragging: false,
            emojiList: ['😀','😃','😄','😁','😅','😂','🤣','😊','😇','🙂','😉','😌','😍','🥰','😘','😋','😛','😜','🤪','😝','🤑','🤗','🤔','🤐','🤨','😐','😏','😒','🙄','😬','😮','😲','😳','🥺','😢','😭','😤','😡','🤬','💀','👍','👎','👊','✊','👏','🙌','🤲','🙏','💪','❤️','🧡','💛','💚','💙','💜','🖤','💔','💕','💞','💖','✨','🌟','⭐','🔥','💯','🎉','🎊','🎈','🌸','🌺','🌹','🍀','👋','✋'],

            get canSend() {
                return this.newMessage.trim() || this.selectedFile;
            },

            init() {
                this.scrollDown();
                this.polling = setInterval(() => this.fetchNew(), 4000);
                const container = this.$refs.chatContainer;
                if (container) {
                    container.addEventListener('dragover', (e) => { e.preventDefault(); this.isDragging = true; });
                    container.addEventListener('dragleave', (e) => { if (!container.contains(e.relatedTarget)) this.isDragging = false; });
                    container.addEventListener('drop', (e) => { e.preventDefault(); this.isDragging = false; if (e.dataTransfer.files.length) this.handleFile(e.dataTransfer.files[0]); });
                }
            },

            get onlineCount() {
                return this.typingUsers.length + 1;
            },

            get typingLabel() {
                const names = this.typingUsers.map(u => u.name);
                if (names.length === 0) return '';
                if (names.length === 1) return names[0] + ' {{ __('messages.is_typing') }}';
                if (names.length === 2) return names[0] + ' {{ __('messages.and') }} ' + names[1] + ' {{ __('messages.are_typing') }}';
                return names[0] + ' {{ __('messages.and_n_others') }}';
            },

            roleBadgeClass(role) {
                const map = {
                    'chairperson': 'bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-amber-300',
                    'treasurer': 'bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300',
                    'secretary': 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300',
                };
                return map[role?.toLowerCase()] || 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300';
            },

            scrollDown() {
                this.$nextTick(() => {
                    const bottom = this.$refs.bottom;
                    if (bottom) bottom.scrollIntoView({ behavior: 'smooth' });
                });
            },

            handleScroll(e) {
                const el = e.target;
                this.isAtBottom = el.scrollHeight - el.scrollTop - el.clientHeight < 100;
            },

            setReplyTo(msg) {
                this.replyingTo = { id: msg.id, user_name: msg.user_name, message: msg.message };
                this.$nextTick(() => this.$refs.messageInput?.focus());
            },

            handleFileSelect(e) {
                if (e.target.files.length) this.handleFile(e.target.files[0]);
            },

            handleFile(file) {
                const allowed = ['image/jpeg','image/png','image/gif','image/webp','application/pdf','application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document','application/vnd.ms-excel','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet','text/plain','text/csv'];
                if (!allowed.includes(file.type)) {
                    alert('{{ __('messages.invalid_file_type') }}');
                    return;
                }
                if (file.size > 5 * 1024 * 1024) {
                    alert('{{ __('messages.file_too_large') }}');
                    return;
                }
                this.selectedFile = file;
                this.fileName = file.name;
                this.fileSize = this.formatFileSize(file.size);
                if (file.type.startsWith('image/')) {
                    this.filePreviewType = 'image';
                    const reader = new FileReader();
                    reader.onload = (e) => { this.filePreview = e.target.result; };
                    reader.readAsDataURL(file);
                } else {
                    this.filePreviewType = 'document';
                    this.filePreview = 'document';
                }
            },

            clearFile() {
                this.selectedFile = null;
                this.filePreview = null;
                this.filePreviewType = null;
                this.fileName = '';
                this.fileSize = '';
                if (this.$refs.fileInput) this.$refs.fileInput.value = '';
            },

            formatFileSize(bytes) {
                if (bytes < 1024) return bytes + ' B';
                if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
                return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
            },

            openLightbox(src) {
                this.lightboxImage = src;
            },

            async fetchNew() {
                try {
                    const res = await fetch('{{ $chatFetchRoute }}?after=' + this.lastId);
                    const data = await res.json();
                    if (data.messages && data.messages.length) {
                        const lastMsg = this.messages[this.messages.length - 1];
                        for (const msg of data.messages) {
                            const msgDate = new Date(msg.created_at);
                            const msgDateStr = msgDate.toDateString();
                            const lastDateStr = lastMsg ? new Date(lastMsg._rawDate).toDateString() : null;
                            this.messages.push({
                                id: msg.id,
                                user_name: msg.user.name,
                                initial: msg.user.initial,
                                role: msg.user.roles?.[0]?.name || '{{ __('messages.member') }}',
                                message: msg.message,
                                time: this.timeAgo(msgDate),
                                dateLabel: this.formatDate(msgDate),
                                showDate: msgDateStr !== lastDateStr,
                                is_mine: msg.user_id === {{ $chatUserId }},
                                reply_to: msg.reply_to ? { id: msg.reply_to.id, user_name: msg.reply_to.user.name, message: msg.reply_to.message } : null,
                                reactions: this.parseReactions(msg.reactions, {{ $chatUserId }}),
                                attachment_path: msg.attachment_path || null,
                                attachment_type: msg.attachment_type || null,
                                attachment_name: msg.attachment_name || null,
                                _rawDate: msg.created_at,
                            });
                        }
                        this.lastId = data.last_id;
                        if (this.isAtBottom) this.scrollDown();
                    }
                    if (data.typing_users) {
                        this.typingUsers = data.typing_users;
                    }
                } catch (e) {}
            },

            parseReactions(reactions, userId) {
                if (!reactions || !reactions.length) return [];
                const grouped = {};
                for (const r of reactions) {
                    if (!grouped[r.reaction]) grouped[r.reaction] = { reaction: r.reaction, count: 0, reacted: false };
                    grouped[r.reaction].count++;
                    if (r.user_id === userId) grouped[r.reaction].reacted = true;
                }
                return Object.values(grouped);
            },

            async sendMessage() {
                const msg = this.newMessage.trim();
                const file = this.selectedFile;
                if (!msg && !file) return;
                const replyId = this.replyingTo?.id || null;
                this.newMessage = '';
                this.replyingTo = null;
                const savedFile = file;
                const savedPreview = this.filePreview;
                const savedName = this.fileName;
                const savedSize = this.fileSize;
                const savedType = this.filePreviewType;
                this.clearFile();
                try {
                    const formData = new FormData();
                    if (msg) formData.append('message', msg);
                    if (savedFile) formData.append('attachment', savedFile);
                    if (replyId) formData.append('reply_to_id', replyId);
                    const res = await fetch('{{ route('chat.store') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: formData,
                    });
                    const data = await res.json();
                    if (data.success && data.message) {
                        const m = data.message;
                        const msgDate = new Date(m.created_at);
                        const lastMsg = this.messages[this.messages.length - 1];
                        const lastDateStr = lastMsg ? new Date(lastMsg._rawDate).toDateString() : null;
                        this.messages.push({
                            id: m.id,
                            user_name: m.user.name,
                            initial: m.user.initial,
                            role: m.user.roles?.[0]?.name || '{{ __('messages.member') }}',
                            message: m.message,
                            time: '{{ __('messages.just_now') }}',
                            dateLabel: this.formatDate(msgDate),
                            showDate: msgDate.toDateString() !== lastDateStr,
                            is_mine: true,
                            reply_to: m.reply_to ? { id: m.reply_to.id, user_name: m.reply_to.user.name, message: m.reply_to.message } : null,
                            reactions: [],
                            attachment_path: m.attachment_path || null,
                            attachment_type: m.attachment_type || null,
                            attachment_name: m.attachment_name || null,
                            _rawDate: m.created_at,
                        });
                        this.lastId = m.id;
                        this.scrollDown();
                    }
                } catch (e) {
                    this.newMessage = msg;
                    this.selectedFile = savedFile;
                    this.filePreview = savedPreview;
                    this.fileName = savedName;
                    this.fileSize = savedSize;
                    this.filePreviewType = savedType;
                    this.replyingTo = replyId ? { id: replyId, user_name: '', message: '' } : null;
                }
            },

            async toggleReaction(msgId, emoji) {
                try {
                    const res = await fetch('{{ $chatReactUrl }}'.replace('__MSG__', msgId), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ reaction: emoji }),
                    });
                    const data = await res.json();
                    if (data.success) {
                        const msg = this.messages.find(m => m.id === msgId);
                        if (msg) msg.reactions = data.reactions;
                    }
                } catch (e) {}
            },

            insertEmoji(emoji) {
                const input = this.$refs.messageInput;
                if (!input) return;
                const start = input.selectionStart;
                const end = input.selectionEnd;
                this.newMessage = this.newMessage.substring(0, start) + emoji + this.newMessage.substring(end);
                this.$nextTick(() => {
                    input.focus();
                    const pos = start + emoji.length;
                    input.setSelectionRange(pos, pos);
                });
            },

            async sendTyping() {
                try {
                    await fetch('{{ $chatTypingRoute }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                    });
                } catch (e) {}
            },

            timeAgo(date) {
                const now = new Date();
                const diff = Math.floor((now - date) / 1000);
                if (diff < 10) return '{{ __('messages.just_now') }}';
                if (diff < 60) return diff + 's';
                const mins = Math.floor(diff / 60);
                if (mins < 60) return mins + 'm';
                const hours = Math.floor(mins / 60);
                if (hours < 24) return hours + 'h';
                const days = Math.floor(hours / 24);
                if (days < 7) return days + 'd';
                return date.toLocaleDateString('{{ app()->getLocale() }}', { day: 'numeric', month: 'short' });
            },

            formatDate(date) {
                const today = new Date();
                const yesterday = new Date(today);
                yesterday.setDate(yesterday.getDate() - 1);
                if (date.toDateString() === today.toDateString()) return '{{ __('messages.today') }}';
                if (date.toDateString() === yesterday.toDateString()) return '{{ __('messages.yesterday') }}';
                return date.toLocaleDateString('{{ app()->getLocale() }}', { day: 'numeric', month: 'long', year: 'numeric' });
            },

            handleKeydown(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    this.sendMessage();
                }
            },
        };
    }
</script>
@endpush
@endsection
