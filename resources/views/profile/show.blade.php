@extends('layouts.app')
@section('title', __('messages.profile'))
@section('content')
<div class="max-w-2xl mx-auto">

    {{-- Profile Hero --}}
    <div class="bg-white dark:bg-primary-800 rounded-2xl shadow-xl border border-primary-100 dark:border-primary-700 overflow-hidden mb-6">
        {{-- Cover background --}}
        <div class="h-32 bg-gradient-to-br from-accent-500 via-accent-600 to-accent-700 relative">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmZmZmYiIGZpbGwtb3BhY2l0eT0iMC4wNSI+PHBhdGggZD0iTTM2IDM0djZoNnYtNmgtNnptMC0zMHY2aDZ2LTZoLTZ6Ii8+PC9nPjwvZz48L3N2Zz4=')] opacity-50"></div>
        </div>

        <div class="px-6 pb-6">
            <div class="flex flex-col sm:flex-row sm:items-end gap-4 -mt-12 relative z-10">
                {{-- Avatar --}}
                <div class="relative group shrink-0">
                    @if(auth()->user()->profile_photo)
                        <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}" class="w-24 h-24 rounded-2xl object-cover border-4 border-white dark:border-primary-800 shadow-lg">
                    @else
                        <div class="w-24 h-24 bg-gradient-to-br from-accent-400 to-accent-600 rounded-2xl flex items-center justify-center text-white text-3xl font-bold shadow-lg shadow-accent-500/30 border-4 border-white dark:border-primary-800">
                            {{ auth()->user()->initial }}
                        </div>
                    @endif
                    <label for="profile_photo" class="absolute inset-0 rounded-2xl bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center cursor-pointer transition-opacity">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </label>
                </div>

                {{-- Name & info --}}
                <div class="flex-1 min-w-0 sm:mb-1">
                    <h2 class="text-xl font-bold text-primary-900 dark:text-white truncate">{{ auth()->user()->name }}</h2>
                    <p class="text-sm text-primary-500 dark:text-gray-400 truncate">{{ auth()->user()->email }}</p>
                    <div class="flex flex-wrap items-center gap-2 mt-2">
                        @foreach(auth()->user()->roles as $role)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-accent-100 dark:bg-accent-900/30 text-accent-700 dark:text-accent-300">
                                @if($role->name === 'chairperson')
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                @elseif($role->name === 'treasurer')
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                @elseif($role->name === 'secretary')
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                @else
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                @endif
                                {{ ucfirst($role->name) }}
                            </span>
                        @endforeach
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold {{ auth()->user()->is_active ? 'bg-success-100 dark:bg-success-900/30 text-success-700 dark:text-success-300' : 'bg-danger-100 dark:bg-danger-900/30 text-danger-700 dark:text-danger-300' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ auth()->user()->is_active ? 'bg-success-500' : 'bg-danger-500' }}"></span>
                            {{ auth()->user()->is_active ? __('messages.active') : __('messages.inactive') }}
                        </span>
                    </div>
                </div>

                {{-- Photo actions --}}
                <form method="POST" action="{{ route('profile.photo') }}" enctype="multipart/form-data" id="hero-photo-form" class="sm:mb-1 shrink-0">
                    @csrf
                    <input type="file" name="profile_photo" id="profile_photo" accept="image/*" class="hidden" onchange="previewAndUpload(this)">
                    <div id="hero-preview-actions" class="hidden flex items-center gap-2">
                        <button type="submit" class="btn-primary text-sm">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            {{ __('messages.upload_photo') }}
                        </button>
                        <button type="button" onclick="cancelUpload()" class="btn-secondary text-sm">
                            {{ __('messages.cancel') }}
                        </button>
                    </div>
                </form>
            </div>

            {{-- Quick stats --}}
            <div class="flex items-center gap-6 mt-5 pt-5 border-t border-primary-100 dark:border-primary-700">
                <div class="flex items-center gap-2 text-sm text-primary-500 dark:text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ __('messages.member_since') }} {{ auth()->user()->created_at->format('d M Y') }}
                </div>
                @if(auth()->user()->phone)
                <div class="flex items-center gap-2 text-sm text-primary-500 dark:text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    {{ auth()->user()->phone }}
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Photo upload preview (hidden by default) --}}
    <div id="upload-preview-card" class="hidden bg-white dark:bg-primary-800 rounded-xl shadow-lg border border-primary-100 dark:border-primary-700 p-4 mb-6">
        <div class="flex items-center gap-4">
            <img id="upload-preview-img" class="w-16 h-16 rounded-xl object-cover border border-primary-200 dark:border-primary-600">
            <div class="flex-1">
                <p class="text-sm font-medium text-primary-900 dark:text-white">{{ __('messages.photo_preview') }}</p>
                <p class="text-xs text-primary-400 dark:text-gray-500">{{ __('messages.photo_preview_hint') }}</p>
            </div>
        </div>
    </div>

    <x-form-card :title="__('messages.personal_details')">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="form-label">{{ __('messages.full_name_label') }}</label>
                <p class="text-primary-900 dark:text-gray-200 font-medium">{{ auth()->user()->name }}</p>
            </div>
            <div>
                <label class="form-label">{{ __('messages.email_address') }}</label>
                <p class="text-primary-900 dark:text-gray-200">{{ auth()->user()->email }}</p>
            </div>
            <div>
                <label class="form-label">{{ __('messages.phone_number') }}</label>
                <p class="text-primary-900 dark:text-gray-200">{{ auth()->user()->phone ?? __('messages.na_label') }}</p>
            </div>
            <div>
                <label class="form-label">{{ __('messages.roles_label') }}</label>
                <div class="flex flex-wrap gap-1.5 mt-1">
                    @forelse(auth()->user()->roles as $role)
                    <span class="badge-info">{{ ucfirst($role->name) }}</span>
                    @empty
                    <span class="text-primary-500 dark:text-gray-400 text-sm">{{ __('messages.no_roles') }}</span>
                    @endforelse
                </div>
            </div>
            <div>
                <label class="form-label">{{ __('messages.member_since') }}</label>
                <p class="text-primary-900 dark:text-gray-200">{{ auth()->user()->created_at->format('d M Y') }}</p>
            </div>
            <div>
                <label class="form-label">{{ __('messages.account_status') }}</label>
                <p><x-status-badge type="{{ auth()->user()->is_active ? 'success' : 'danger' }}" :label="auth()->user()->is_active ? __('messages.active') : __('messages.inactive')" /></p>
            </div>
        </div>
    </x-form-card>

    <x-form-card :title="__('messages.update_password')">
        <form method="POST" action="{{ route('profile.password') }}">
            @csrf
            <div class="space-y-4">
                <x-input-field name="current_password" type="password" :label="__('messages.current_password')" :required="true" :placeholder="__('messages.current_password')" />
                <x-input-field name="new_password" type="password" :label="__('messages.new_password')" :required="true" minlength="8" :placeholder="__('messages.placeholder_min_8_chars')" />
                <x-input-field name="new_password_confirmation" type="password" :label="__('messages.confirm_new_password')" :required="true" :placeholder="__('messages.confirm_new_password')" />
                <div class="flex justify-end">
                    <button type="submit" class="btn-primary">{{ __('messages.update_password') }}</button>
                </div>
            </div>
        </form>
    </x-form-card>

    @php $prefs = auth()->user()->notificationPreferences; @endphp
    @if($prefs->isNotEmpty())
    <x-form-card :title="__('messages.notification_preferences')">
        <form method="POST" action="{{ route('notifications.preferences') }}">
            @csrf
            <div class="space-y-3">
                @foreach($prefs as $pref)
                <div class="flex items-center justify-between py-2 border-b border-primary-100 dark:border-primary-600 last:border-0">
                    <span class="text-sm font-medium text-primary-700 dark:text-gray-300">{{ ucfirst(str_replace('_', ' ', $pref->notification_type)) }}</span>
                    <div class="flex items-center gap-4">
                        <label class="flex items-center gap-2 text-sm text-primary-500 dark:text-gray-400">
                            <input type="checkbox" name="preferences[{{ $pref->id }}][email]" value="1" {{ $pref->email ? 'checked' : '' }} class="form-checkbox"> {{ __('messages.email_label') }}
                        </label>
                        <label class="flex items-center gap-2 text-sm text-navy-500 dark:text-gray-400">
                            <input type="checkbox" name="preferences[{{ $pref->id }}][in_app]" value="1" {{ $pref->in_app ? 'checked' : '' }} class="form-checkbox"> {{ __('messages.in_app') }}
                        </label>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-4 flex items-center justify-between">
                <p class="text-xs text-primary-500 dark:text-gray-500">{{ __('messages.pref_managed') }}</p>
                <button type="submit" class="btn-primary btn-sm">{{ __('messages.save') }}</button>
            </div>
        </form>
    </x-form-card>
    @endif
</div>

@push('scripts')
<script>
function previewAndUpload(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('upload-preview-img').src = e.target.result;
            document.getElementById('upload-preview-card').classList.remove('hidden');
            document.getElementById('hero-preview-actions').classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function cancelUpload() {
    document.getElementById('upload-preview-card').classList.add('hidden');
    document.getElementById('hero-preview-actions').classList.add('hidden');
    document.getElementById('profile_photo').value = '';
}
</script>
@endpush
@endsection
