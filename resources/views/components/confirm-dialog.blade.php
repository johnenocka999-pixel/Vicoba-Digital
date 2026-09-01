@props([
    'id' => 'confirm-dialog',
    'title' => null,
    'message' => null,
    'confirmLabel' => null,
    'cancelLabel' => null,
    'type' => 'danger',
    'formAction' => null,
    'method' => 'POST',
    'target' => null,
])

<div x-data="{ open: false }" x-cloak>
    <div @click="open = true" class="inline">
        {{ $slot }}
    </div>

    <div x-show="open" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="fixed inset-0 bg-black/50" @click="open = false"></div>
        <div class="card relative w-full max-w-md mx-auto shadow-2xl"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             @click.outside="open = false">
            <div class="card-body text-center">
                <div class="w-14 h-14 mx-auto mb-4 rounded-full flex items-center justify-center
                    {{ $type === 'danger' ? 'bg-danger-100 text-danger-600 dark:bg-danger-900/30 dark:text-danger-400' : '' }}
                    {{ $type === 'warning' ? 'bg-warning-100 text-warning-600 dark:bg-warning-900/30 dark:text-warning-400' : '' }}
                    {{ $type === 'info' ? 'bg-accent-100 text-accent-600 dark:bg-accent-900/30 dark:text-accent-400' : '' }}">
                    @if($type === 'danger')
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                    @elseif($type === 'warning')
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @else
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @endif
                </div>
                <h3 class="text-lg font-semibold text-primary-900 dark:text-white mb-2">{{ $title ?? __('messages.confirm_action') }}</h3>
                <p class="text-sm text-primary-500 dark:text-gray-400 mb-6">{{ $message ?? __('messages.confirm_message') }}</p>
                <div class="flex items-center justify-center gap-3">
                    <button @click="open = false" class="btn-secondary">
                        {{ $cancelLabel ?? __('messages.cancel') }}
                    </button>
                    @if($target)
                    <button @click="open = false; document.getElementById('{{ $target }}').submit()" class="{{ $type === 'danger' ? 'btn-danger' : ($type === 'warning' ? 'btn-warning' : 'btn-primary') }}">
                        {{ $confirmLabel ?? __('messages.confirm') }}
                    </button>
                    @elseif($formAction)
                    <form method="POST" action="{{ $formAction }}" class="inline" @submit="$el.submit()">
                        @csrf
                        @if($method !== 'POST') @method($method) @endif
                        <button type="submit" class="{{ $type === 'danger' ? 'btn-danger' : ($type === 'warning' ? 'btn-warning' : 'btn-primary') }}">
                            {{ $confirmLabel ?? __('messages.confirm') }}
                        </button>
                    </form>
                    @else
                    <button @click="open = false; $dispatch('confirm')" class="{{ $type === 'danger' ? 'btn-danger' : ($type === 'warning' ? 'btn-warning' : 'btn-primary') }}">
                        {{ $confirmLabel ?? __('messages.confirm') }}
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
