@extends('layouts.app')
@section('title', __('messages.bulk_record_contributions'))
@section('content')
<x-page-header :title="__('messages.bulk_record_contributions')" :subtitle="__('messages.bulk_record_subtitle')" />

<div class="max-w-3xl mx-auto">
    <form method="POST" action="{{ route('contributions.bulk.store') }}">
        @csrf
        @if($errors->any())
        <x-alert-banner type="danger" :title="__('messages.correct_errors')" :messages="$errors->all()" />
        @endif

        <div class="card mb-6">
            <div class="card-header">
                <h3 class="card-title">{{ __('messages.contribution_details') }}</h3>
            </div>
            <div class="card-body space-y-5">
                <div>
                    <label class="form-label">{{ __('messages.group_label') }}</label>
                    <input type="text" value="{{ $group?->name ?? __('messages.na') }}" class="form-input" readonly>
                    <input type="hidden" name="group_id" value="{{ $group?->id }}">
                </div>
                <div>
                    <label for="type" class="form-label">{{ __('messages.contribution_type') }}</label>
                    <select name="type" id="type" required class="form-input @error('type') form-input-error @enderror">
                        <option value="weekly" {{ old('type') === 'weekly' ? 'selected' : '' }}>{{ __('messages.weekly') }}</option>
                        <option value="social_fund" {{ old('type') === 'social_fund' ? 'selected' : '' }}>{{ __('messages.social_fund') }}</option>
                        <option value="penalty" {{ old('type') === 'penalty' ? 'selected' : '' }}>{{ __('messages.penalty') }}</option>
                    </select>
                    @error('type')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="transaction_date" class="form-label">{{ __('messages.payment_date') }}</label>
                    <input type="date" name="transaction_date" id="transaction_date" required class="form-input @error('transaction_date') form-input-error @enderror" value="{{ old('transaction_date', date('Y-m-d')) }}">
                    @error('transaction_date')<p class="form-error">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="card mb-6">
            <div class="card-header">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="card-title">{{ __('messages.select_members') }}</h3>
                        <p class="card-subtitle">{{ __('messages.select_members_desc') }}</p>
                    </div>
                    <label class="flex items-center gap-2 text-sm text-primary-600 dark:text-primary-500 cursor-pointer">
                        <input type="checkbox" id="select-all" class="form-checkbox rounded">
                        {{ __('messages.select_all') }}
                    </label>
                </div>
            </div>
            <div class="card-body p-0">
                @if($members->count())
                <table class="data-table">
                    <thead>
                        <tr>
                            <th class="w-12"></th>
                            <th>{{ __('messages.member_label') }}</th>
                            <th class="w-48">{{ __('messages.amount_tsh') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($members as $member)
                        <tr>
                            <td>
                                <input type="checkbox" name="member_ids[]" value="{{ $member->user_id }}" class="form-checkbox member-checkbox" id="member-{{ $member->user_id }}">
                            </td>
                            <td>
                                <label for="member-{{ $member->user_id }}" class="flex items-center gap-3 cursor-pointer">
                                    <div class="w-8 h-8 rounded-full bg-accent-100 dark:bg-accent-900/40 flex items-center justify-center text-xs font-bold text-accent-600 dark:text-accent-400 shrink-0">
                                        {{ strtoupper(substr($member->user->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-primary-900 dark:text-primary-100">{{ $member->user->name }}</p>
                                    </div>
                                </label>
                            </td>
                            <td>
                                <input type="number" name="amounts[{{ $member->user_id }}]" min="0" step="100" value="0" class="form-input text-sm w-full" placeholder="{{ __('messages.placeholder_amount') }}">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <x-empty-state :title="__('messages.no_members_found')" :description="__('messages.no_active_members_contributions_desc')" />
                @endif
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                {{ __('messages.record_all_contributions') }}
            </button>
            <a href="{{ route('contributions.index') }}" class="btn-secondary">{{ __('messages.cancel') }}</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('select-all')?.addEventListener('change', function() {
    document.querySelectorAll('.member-checkbox').forEach(cb => cb.checked = this.checked);
});
</script>
@endpush
