@extends('layouts.app')
@section('title', $otherUser->name)
@section('content')
<div class="h-[calc(100vh-8rem)] flex flex-col card overflow-hidden" x-data="personalChat()">
    <div class="card-header border-b border-primary-100 dark:border-primary-700 px-4 sm:px-6 py-3 flex items-center justify-between shrink-0">
        <div class="flex items-center gap-3">
            <a href="{{ route('personal-chat.inbox') }}" class="text-primary-400 hover:text-accent-500 transition-colors lg:hidden">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <a href="{{ route('personal-chat.inbox') }}" class="hidden lg:flex text-primary-400 hover:text-accent-500 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div class="relative">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-accent-400 to-accent-600 flex items-center justify-center text-white font-bold text-sm shadow-md">
                    {{ $otherUser->initial ?? mb_strtoupper(mb_substr($otherUser->name, 0, 1)) }}
                </div>
                <div class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-success-400 border-2 border-white dark:border-primary-800 rounded-full"></div>
            </div>
            <div>
                <h3 class="font-semibold text-primary-900 dark:text-white text-sm">{{ $otherUser->name }}</h3>
                <p class="text-xs text-success-500">{{ __('messages.online') }}</p>
            </div>
        </div>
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
                <div class="flex gap-2" :class="msg.is_mine ? 'justify-end' : 'justify-start'">
                    <div class="max-w-[75%] sm:max-w-xs group" @mouseenter="hoveredId = msg.id" @mouseleave="hoveredId = null">
                        <div class="rounded-2xl px-4 py-2.5 text-sm leading-relaxed space-y-1.5 max-w-[280px] sm:max-w-xs"
                            :class="msg.is_mine
                                ? 'bg-gradient-to-br from-accent-500 to-accent-600 text-white rounded-br-md shadow-sm shadow-accent-500/20'
                                : 'bg-info-100 dark:bg-primary-800 text-primary-900 dark:text-white rounded-bl-md border border-info-200 dark:border-primary-600 shadow-sm'">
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
                        <div class="flex items-center gap-1 mt-0.5 px-1" :class="msg.is_mine ? 'justify-end' : 'justify-start'">
                            <span x-text="msg.time" class="text-[10px] text-primary-400 dark:text-gray-500"></span>
                            <template x-if="msg.is_mine && msg.is_read">
                                <svg class="w-3.5 h-3.5 text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </template>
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
                <h3 class="text-lg font-semibold text-primary-900 dark:text-white mb-1">{{ __('messages.start_conversation') }}</h3>
                <p class="text-sm text-primary-400 dark:text-gray-500 max-w-sm mx-auto">{{ __('messages.send_first_message') }}</p>
            </div>
        </div>
        <div x-ref="bottom" id="chat-bottom"></div>

        <button x-show="!isAtBottom" @click="scrollDown"
            class="fixed bottom-24 right-8 w-10 h-10 rounded-full bg-accent-500 text-white shadow-lg shadow-accent-500/30 flex items-center justify-center transition-all hover:bg-accent-600 hover:scale-110 active:scale-95 z-10"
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
                    maxlength="2000" @keydown="handleKeydown">
                <span x-show="newMessage.length > 0" class="absolute right-3 top-1/2 -translate-y-1/2 text-[10px] text-primary-300 dark:text-gray-600" x-text="newMessage.length + '/2000'"></span>
            </div>
            <button type="button" @click="$refs.fileInput.click()" class="btn-secondary px-3 py-2.5 rounded-xl h-full flex items-center transition-all hover:scale-110" title="{{ __('messages.attach_file') }}">
                <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
            </button>
            <button type="submit" :disabled="!canSend"
                class="btn-accent px-4 sm:px-5 py-2.5 rounded-xl disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2 transition-all hover:shadow-lg hover:shadow-accent-500/20 active:scale-95">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                <span class="hidden sm:inline">{{ __('messages.send') }}</span>
            </button>
        </form>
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
    $personalFetchRoute = route('personal-chat.fetch', $conversation->id);
    $personalStoreRoute = route('personal-chat.store', $conversation->id);
    $personalUserId = $userId;
@endphp
@push('scripts')
<script>
    function personalChat() {
        return {
            messages: [],
            newMessage: '',
            lastId: 0,
            polling: null,
            isAtBottom: true,
            selectedFile: null,
            filePreview: null,
            filePreviewType: null,
            fileName: '',
            fileSize: '',
            lightboxImage: null,
            isDragging: false,
            hoveredId: null,

            get canSend() {
                return this.newMessage.trim() || this.selectedFile;
            },

            init() {
                this.fetchInitial();
                this.scrollDown();
                this.polling = setInterval(() => this.fetchNew(), 4000);
                const container = this.$refs.chatContainer;
                if (container) {
                    container.addEventListener('dragover', (e) => { e.preventDefault(); this.isDragging = true; });
                    container.addEventListener('dragleave', (e) => { if (!container.contains(e.relatedTarget)) this.isDragging = false; });
                    container.addEventListener('drop', (e) => { e.preventDefault(); this.isDragging = false; if (e.dataTransfer.files.length) this.handleFile(e.dataTransfer.files[0]); });
                }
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

            async fetchInitial() {
                try {
                    const res = await fetch('{{ $personalFetchRoute }}');
                    const data = await res.json();
                    if (data.messages) {
                        const lastMsg = null;
                        let lastDateStr = null;
                        for (const msg of data.messages) {
                            const msgDate = new Date(msg.created_at);
                            const msgDateStr = msgDate.toDateString();
                            this.messages.push({
                                id: msg.id,
                                message: msg.message,
                                user_id: msg.user_id,
                                user_name: msg.user.name,
                                initial: msg.user.initial,
                                time: this.timeAgo(msgDate),
                                dateLabel: this.formatDate(msgDate),
                                showDate: msgDateStr !== lastDateStr,
                                is_mine: msg.user_id === {{ $personalUserId }},
                                attachment_path: msg.attachment_path || null,
                                attachment_type: msg.attachment_type || null,
                                attachment_name: msg.attachment_name || null,
                                is_read: msg.is_read,
                                _rawDate: msg.created_at,
                            });
                            lastDateStr = msgDateStr;
                        }
                        if (data.last_id) this.lastId = data.last_id;
                        this.scrollDown();
                    }
                } catch (e) {}
            },

            async fetchNew() {
                try {
                    const res = await fetch('{{ $personalFetchRoute }}?after=' + this.lastId);
                    const data = await res.json();
                    if (data.messages && data.messages.length) {
                        const lastMsg = this.messages[this.messages.length - 1];
                        for (const msg of data.messages) {
                            const msgDate = new Date(msg.created_at);
                            const msgDateStr = msgDate.toDateString();
                            const lastDateStr = lastMsg ? new Date(lastMsg._rawDate).toDateString() : null;
                            this.messages.push({
                                id: msg.id,
                                message: msg.message,
                                user_id: msg.user_id,
                                user_name: msg.user.name,
                                initial: msg.user.initial,
                                time: this.timeAgo(msgDate),
                                dateLabel: this.formatDate(msgDate),
                                showDate: msgDateStr !== lastDateStr,
                                is_mine: msg.user_id === {{ $personalUserId }},
                                attachment_path: msg.attachment_path || null,
                                attachment_type: msg.attachment_type || null,
                                attachment_name: msg.attachment_name || null,
                                is_read: msg.is_read,
                                _rawDate: msg.created_at,
                            });
                        }
                        this.lastId = data.last_id;
                        if (this.isAtBottom) this.scrollDown();
                    }
                } catch (e) {}
            },

            async sendMessage() {
                const msg = this.newMessage.trim();
                const file = this.selectedFile;
                if (!msg && !file) return;
                this.newMessage = '';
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
                    const res = await fetch('{{ $personalStoreRoute }}', {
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
                        const msgDate = new Date();
                        const lastMsg = this.messages[this.messages.length - 1];
                        const lastDateStr = lastMsg ? new Date(lastMsg._rawDate).toDateString() : null;
                        this.messages.push({
                            id: m.id,
                            message: m.message,
                            user_id: {{ $personalUserId }},
                            user_name: '{{ Auth::user()->name }}',
                            initial: '{{ Auth::user()->initial ?? mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}',
                            time: '{{ __('messages.just_now') }}',
                            dateLabel: this.formatDate(msgDate),
                            showDate: msgDate.toDateString() !== lastDateStr,
                            is_mine: true,
                            attachment_path: m.attachment_path || null,
                            attachment_type: m.attachment_type || null,
                            attachment_name: m.attachment_name || null,
                            is_read: false,
                            _rawDate: new Date().toISOString(),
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
                }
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
