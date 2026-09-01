@extends('layouts.app')
@section('title', isset($meeting) ? __('messages.edit_meeting') : __('messages.schedule_meeting'))
@section('content')
<x-page-header :title="isset($meeting) ? __('messages.edit_meeting') : __('messages.schedule_meeting')" :subtitle="isset($meeting) ? $meeting->title : __('messages.schedule_meeting_subtitle')" />

@if($errors->any())
<x-alert-banner type="danger" :title="__('messages.correct_errors')" :messages="$errors->all()" />
@endif

<div class="max-w-2xl">
    <x-form-card :title="__('messages.meeting_details')">
        <x-slot:body>
            <form method="POST" action="{{ isset($meeting) ? route('meetings.update', $meeting) : route('meetings.store') }}" x-data="{ agendaCount: {{ isset($meeting) ? $meeting->agendaItems->count() : 0 }} }">
                @csrf
                @isset($meeting) @method('PUT') @endisset
                <div class="space-y-5">
                    <input type="hidden" name="group_id" value="{{ defaultGroupId() }}">
                    <div>
                        <label class="form-label">{{ __('messages.group_label') }}</label>
                        <p class="text-primary-700 dark:text-gray-300 font-medium">{{ defaultGroup()?->name ?? __('messages.no_group') }}</p>
                    </div>
                    <x-input-field label="{{ __('messages.meeting_title_label') }}" name="title" :value="old('title', $meeting->title ?? '')" required placeholder="{{ __('messages.placeholder_meeting_title') }}" />
                    <div>
                        <label for="meeting_date" class="form-label">{{ __('messages.date_time') }}</label>
                        <input type="datetime-local" name="meeting_date" id="meeting_date" required class="form-input @error('meeting_date') form-input-error @enderror" value="{{ old('meeting_date', isset($meeting) ? \Carbon\Carbon::parse($meeting->meeting_date)->format('Y-m-d\TH:i') : '') }}">
                        @error('meeting_date')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <x-input-field label="{{ __('messages.location_venue_label') }}" name="location" :value="old('location', $meeting->location ?? '')" placeholder="{{ __('messages.placeholder_location') }}" />
                    <div>
                        <label for="notes" class="form-label">{{ __('messages.meeting_purpose') }}</label>
                        <textarea name="notes" id="notes" rows="4" class="form-textarea @error('notes') form-input-error @enderror" placeholder="{{ __('messages.placeholder_meeting_notes') }}">{{ old('notes', $meeting->notes ?? '') }}</textarea>
                        @error('notes')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="form-label mb-0">{{ __('messages.agenda_items') }}</label>
                            <button type="button" @click="agendaCount++; $nextTick(() => { const t = document.querySelector('[name=\'agenda[' + (agendaCount-1) + '][title]\']'); if(t) t.focus(); })" class="text-sm font-medium text-accent-600 hover:text-accent-500 dark:text-accent-400">{{ __('messages.add_item') }}</button>
                        </div>
                        <template x-for="i in agendaCount" :key="i">
                            <div class="flex items-center gap-2 mt-2">
                                <input type="text" :name="'agenda[' + (i-1) + '][title]'" class="form-input flex-1" placeholder="{{ __('messages.placeholder_agenda_title') }}">
                                <input type="number" :name="'agenda[' + (i-1) + '][duration_minutes]'" class="form-input w-24" placeholder="{{ __('messages.placeholder_minutes') }}" min="1" max="180">
                                <button type="button" @click="agendaCount--" class="text-danger-500 hover:text-danger-400 text-xl leading-none p-1">&times;</button>
                            </div>
                        </template>
                    </div>
                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="btn-primary">{{ isset($meeting) ? __('messages.update_meeting') : __('messages.schedule_meeting') }}</button>
                        <a href="{{ route('meetings.index') }}" class="btn-secondary">{{ __('messages.cancel') }}</a>
                    </div>
                </div>
            </form>
        </x-slot:body>
    </x-form-card>
</div>
@endsection
