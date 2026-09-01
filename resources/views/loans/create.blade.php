@extends('layouts.app')
@section('title', __('messages.new_loan_request'))
@section('content')
<x-page-header :title="__('messages.new_loan_request')" :subtitle="__('messages.loan_request_subtitle')" />

@if($errors->any())
<x-alert-banner type="danger" :title="__('messages.error')" :messages="$errors->all()" />
@endif

@if($hasActiveLoan)
<div class="max-w-2xl mx-auto">
    <div class="card border-warning-200 dark:border-warning-700 bg-warning-50/50 dark:bg-warning-900/20">
        <div class="card-body text-center py-12">
            <div class="w-16 h-16 bg-warning-100 dark:bg-warning-800 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-warning-600 dark:text-warning-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            </div>
            <h3 class="text-lg font-semibold text-primary-900 dark:text-white mb-2">{{ __('messages.active_loan_exists') }}</h3>
            <p class="text-sm text-primary-500 dark:text-gray-400 mb-6">{{ __('messages.active_loan_exists_desc') }}</p>
            <a href="{{ route('loans.show', $activeLoan ?? 0) }}" class="btn-primary">
                {{ __('messages.view_my_loan') }}
            </a>
        </div>
    </div>
</div>

@elseif(!$isEligible)
<div class="max-w-2xl mx-auto">
    <div class="card">
        <div class="card-body text-center py-12">
            <div class="w-16 h-16 bg-accent-100 dark:bg-accent-800 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
            <h3 class="text-lg font-semibold text-primary-900 dark:text-white mb-2">{{ __('messages.loan_eligibility_required') }}</h3>
            <p class="text-sm text-primary-500 dark:text-gray-400 mb-6">{{ __('messages.loan_eligibility_desc') }}</p>

            <div class="max-w-xs mx-auto mb-6">
                <div class="flex items-center justify-between text-xs text-primary-500 dark:text-gray-400 mb-2">
                    <span>{{ __('messages.weeks_elapsed', ['count' => $weeksElapsed]) }}</span>
                    <span>{{ __('messages.weeks_required') }}</span>
                </div>
                <div class="w-full bg-primary-200 dark:bg-primary-700 rounded-full h-3">
                    <div class="bg-accent-500 h-3 rounded-full transition-all duration-500" style="width: {{ min(100, ($weeksElapsed / 4) * 100) }}%"></div>
                </div>
            </div>

            <div class="bg-primary-50 dark:bg-primary-700/50 rounded-xl p-5 text-left max-w-sm mx-auto space-y-3">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-success-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-sm text-primary-700 dark:text-primary-300">{{ __('messages.loan_eligible_after', ['date' => $eligibleAt?->format('d M Y') ?? __('messages.unknown')]) }}</span>
                </div>
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-accent-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-sm text-primary-700 dark:text-primary-300">{{ __('messages.loan_weeks_remaining', ['weeks' => $weeksRemaining]) }}</span>
                </div>
            </div>

            <div class="mt-8">
                <a href="{{ route('loans.index') }}" class="btn-secondary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    {{ __('messages.back_to_loans') }}
                </a>
            </div>
        </div>
    </div>
</div>

@else
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <x-form-card :title="__('messages.loan_details')">
            <x-slot:body>
                <form method="POST" action="{{ route('loans.store') }}">
                    @csrf
                    <div class="space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <x-input-field :label="__('messages.loan_amount_tsh')" name="amount" type="number" :value="old('amount')" required min="1000" step="1000" :placeholder="__('messages.placeholder_loan_amount_eg')" />
                            <x-input-field :label="__('messages.duration_weeks')" name="duration_weeks" type="number" :value="old('duration_weeks', 4)" required min="1" max="52" :placeholder="__('messages.placeholder_duration_weeks_eg')" />
                        </div>
                        <div class="p-4 bg-primary-50 dark:bg-primary-700/50 rounded-xl">
                            <p class="text-xs font-medium text-primary-500 uppercase tracking-wider">{{ __('messages.available_loan_limit') }}</p>
                            <p class="text-xl font-bold text-accent-600 mt-1">{{ number_format($maxLoanAmount ?? 0) }} TSh</p>
                            <p class="text-xs text-primary-500 mt-1">{{ __('messages.available_loan_limit_desc') }}</p>
                        </div>
                        <x-input-field :label="__('messages.purpose_reason')" name="purpose" type="textarea" :value="old('purpose')" required :placeholder="__('messages.purpose_placeholder')" />
                        <div>
                            <label class="form-label">{{ __('messages.select_guarantors') }} <span class="text-red-500">*</span></label>
                            <p class="text-xs text-primary-500 mb-2">{{ __('messages.select_guarantors_desc') }}</p>
                            <select name="guarantor_ids[]" id="guarantor_ids" multiple required class="form-select w-full">
                                @forelse($members ?? [] as $member)
                                    <option value="{{ $member->id }}" {{ in_array($member->id, old('guarantor_ids', [])) ? 'selected' : '' }}>
                                        {{ $member->name }}
                                    </option>
                                @empty
                                    <option value="" disabled>{{ __('messages.no_active_members') }}</option>
                                @endforelse
                            </select>
                            @error('guarantor_ids')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <hr class="my-6 border-primary-100 dark:border-primary-600">
                    <div class="space-y-5">
                        <h3 class="section-title">{{ __('messages.borrower_information') }}</h3>
                        <input type="hidden" name="group_id" value="{{ defaultGroupId() }}">
                        <div>
                            <label class="form-label">{{ __('messages.group') }}</label>
                            <p class="text-primary-700 dark:text-gray-300 font-medium">{{ defaultGroup()?->name ?? __('messages.no_group') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-3 mt-8 pt-5 border-t border-primary-100 dark:border-primary-600">
                        <a href="{{ route('loans.index') }}" class="btn-secondary">{{ __('messages.cancel') }}</a>
                        <button type="submit" class="btn-primary">{{ __('messages.submit_loan_request') }}</button>
                    </div>
                </form>
            </x-slot:body>
        </x-form-card>
    </div>
    <div class="lg:col-span-1">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">{{ __('messages.loan_policy_info') }}</h2>
            </div>
            <div class="card-body space-y-4">
                <div class="flex items-start gap-3">
                    <span class="kpi-icon bg-accent-100 text-accent-600 dark:bg-accent-900/30 dark:text-accent-400 w-8 h-8">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </span>
                    <div>
                        <p class="text-sm font-medium text-primary-900 dark:text-white">{{ __('messages.interest_rate_label') }}</p>
                        <p class="text-xs text-primary-500 mt-0.5">{{ __('messages.interest_rate_desc') }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="kpi-icon bg-accent-100 text-accent-600 dark:bg-accent-900/30 dark:text-accent-400 w-8 h-8">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                    <div>
                        <p class="text-sm font-medium text-primary-900 dark:text-white">{{ __('messages.repayment_period_label') }}</p>
                        <p class="text-xs text-primary-500 mt-0.5">{{ __('messages.repayment_period_desc') }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="kpi-icon bg-accent-100 text-accent-600 dark:bg-accent-900/30 dark:text-accent-400 w-8 h-8">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </span>
                    <div>
                        <p class="text-sm font-medium text-primary-900 dark:text-white">{{ __('messages.approval_process_label') }}</p>
                        <p class="text-xs text-primary-500 mt-0.5">{{ __('messages.approval_process_desc') }}</p>
                    </div>
                </div>
                <div class="mt-4 p-4 bg-primary-50 dark:bg-primary-700/50 rounded-xl">
                    <p class="text-xs font-medium text-primary-500 uppercase tracking-wider">{{ __('messages.loan_note') }}</p>
                    <p class="text-sm text-primary-700 dark:text-primary-300 mt-1">{{ __('messages.loan_note_desc') }}</p>
                </div>
            </div>

            {{-- Loan Repayment Calculator --}}
            <div class="card mt-6" x-data="calculator()">
                <div class="card-header">
                    <h2 class="card-title">{{ __('messages.loan_calculator') }}</h2>
                    <p class="card-subtitle">{{ __('messages.loan_calculator_desc') }}</p>
                </div>
                <div class="card-body space-y-4">
                    <div>
                        <label class="form-label">{{ __('messages.loan_amount_tsh') }}</label>
                        <input type="number" x-model="amount" class="form-input" placeholder="e.g. 500000" min="1000">
                    </div>
                    <div>
                        <label class="form-label">{{ __('messages.interest_rate_label') }} (%)</label>
                        <input type="number" x-model="rate" class="form-input" placeholder="e.g. 10" min="0" step="0.5">
                    </div>
                    <div>
                        <label class="form-label">{{ __('messages.duration_weeks') }}</label>
                        <input type="number" x-model="weeks" class="form-input" placeholder="e.g. 4" min="1">
                    </div>
                    <template x-if="amount > 0 && weeks > 0">
                        <div class="p-4 bg-primary-50 dark:bg-primary-700/50 rounded-xl space-y-2">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-primary-500">{{ __('messages.loan_amount_label') }}</span>
                                <span class="font-semibold text-primary-900 dark:text-white" x-text="formatMoney(amount)"></span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-primary-500">{{ __('messages.interest_label') }}</span>
                                <span class="font-semibold text-accent-600" x-text="formatMoney(interest)"></span>
                            </div>
                            <div class="flex items-center justify-between text-sm font-medium border-t border-primary-200 dark:border-primary-600 pt-2">
                                <span class="text-primary-700 dark:text-primary-300">{{ __('messages.total_payable') }}</span>
                                <span class="font-bold text-primary-900 dark:text-white text-base" x-text="formatMoney(totalPayable)"></span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-primary-500">{{ __('messages.weekly_installment') }}</span>
                                <span class="font-semibold text-success-600 dark:text-success-400" x-text="formatMoney(weeklyInstallment)"></span>
                            </div>
                        </div>
                    </template>
                    <template x-if="amount > 0 && weeks > 0 && rate > 0">
                        <div class="table-container">
                            <table class="data-table text-xs">
                                <thead>
                                    <tr>
                                        <th>{{ __('messages.week_no') }}</th>
                                        <th>{{ __('messages.principal') }}</th>
                                        <th>{{ __('messages.interest') }}</th>
                                        <th>{{ __('messages.total_due') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(row, i) in schedule" :key="i">
                                        <tr>
                                            <td class="text-primary-500" x-text="'Week ' + (i + 1)"></td>
                                            <td x-text="formatMoney(row.principal)"></td>
                                            <td x-text="formatMoney(row.interest)"></td>
                                            <td class="font-semibold" x-text="formatMoney(row.total)"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
function calculator() {
    return {
        amount: 500000,
        rate: 10,
        weeks: 4,
        get interest() {
            return this.amount * (this.rate / 100);
        },
        get totalPayable() {
            return Number(this.amount) + this.interest;
        },
        get weeklyInstallment() {
            return this.totalPayable / this.weeks;
        },
        get schedule() {
            const rows = [];
            const principalPerWeek = this.amount / this.weeks;
            const interestPerWeek = this.interest / this.weeks;
            for (let i = 0; i < this.weeks; i++) {
                rows.push({
                    principal: principalPerWeek,
                    interest: interestPerWeek,
                    total: principalPerWeek + interestPerWeek,
                });
            }
            return rows;
        },
        formatMoney(value) {
            return Number(value).toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 0 }) + ' TSh';
        }
    };
}
</script>
@endpush
@endsection
