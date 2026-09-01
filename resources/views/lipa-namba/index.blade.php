@extends('layouts.app')
@section('title', __('messages.lipa_namba'))
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <x-page-header :title="__('messages.lipa_namba')" :subtitle="__('messages.lipa_namba_subtitle')" />
    @if(auth()->user()->hasRole('treasurer'))
    <a href="{{ route('lipa-namba.create') }}" class="btn-primary">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
        {{ __('messages.record_lipa_namba_payment') }}
    </a>
    @endif
</div>

@php
$lipaNamba = \App\Models\Setting::get('lipa_namba', '123456');
$lipaNambaProvider = \App\Models\Setting::get('lipa_namba_provider', 'Tigo Pesa');
@endphp

<div class="card mb-6 bg-accent-50 dark:bg-accent-900 border-accent-200 dark:border-accent-700">
    <div class="card-body flex items-center gap-4">
        <div class="p-3 rounded-full bg-accent-100 dark:bg-accent-800">
            <svg class="w-6 h-6 text-accent-600 dark:text-accent-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
        </div>
        <div>
            <p class="text-sm text-primary-500 dark:text-primary-400">{{ __('messages.pay_via') }}</p>
            <p class="text-xl font-bold text-primary-900 dark:text-white">{{ $lipaNambaProvider }}: <span class="text-accent-600 dark:text-accent-400">{{ $lipaNamba }}</span></p>
            <p class="text-xs text-primary-400 mt-1">{{ __('messages.lipa_namba_info') }}</p>
        </div>
    </div>
</div>

<div class="stat-grid mb-6">
    <x-kpi-card :title="__('messages.total_received')" :value="format_currency($total)" accent="success">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        </x-slot:icon>
    </x-kpi-card>
    <x-kpi-card :title="__('messages.total_transactions')" :value="$payments->total()" accent="info">
        <x-slot:icon>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        </x-slot:icon>
    </x-kpi-card>
</div>

<div class="card">
    <div class="card-body">
        <div class="overflow-x-auto">
            <table class="table w-full">
                <thead>
                    <tr>
                        <th>{{ __('messages.date') }}</th>
                        <th>{{ __('messages.member') }}</th>
                        <th>{{ __('messages.amount') }}</th>
                        <th>{{ __('messages.reference') }}</th>
                        <th>{{ __('messages.phone') }}</th>
                        <th>{{ __('messages.notes') }}</th>
                        @if(auth()->user()->hasRole('treasurer'))
                        <th>{{ __('messages.actions') }}</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                    <tr>
                        <td>{{ $payment->paid_at->format('d M Y H:i') }}</td>
                        <td>{{ $payment->user->name }}</td>
                        <td>{{ format_currency($payment->amount) }}</td>
                        <td>{{ $payment->reference ?? '-' }}</td>
                        <td>{{ $payment->phone ?? '-' }}</td>
                        <td>{{ Str::limit($payment->notes, 50) ?? '-' }}</td>
                        @if(auth()->user()->hasRole('treasurer'))
                        <td>
                            <form method="POST" action="{{ route('lipa-namba.destroy', $payment) }}" class="inline" onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger btn-sm">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <x-empty-state :title="__('messages.no_lipa_namba_payments')" :description="__('messages.no_lipa_namba_payments_desc')" />
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($payments->hasPages())
<div class="mt-6">
    {{ $payments->appends(request()->query())->links() }}
</div>
@endif
@endsection
