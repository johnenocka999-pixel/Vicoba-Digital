@php
    $route = request()->route()->getName();
@endphp

@extends('layouts.app')

@section('title', __('messages.join_requests'))

@section('content')
    <x-page-header :title="__('messages.join_requests')" :subtitle="__('messages.manage_join_requests')" />

    @if ($pendingRequests->count() > 0)
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-primary-900 dark:text-white">
                    {{ __('messages.pending_requests') }}
                    <span class="ml-2 px-2.5 py-0.5 text-xs font-bold rounded-full bg-accent-100 dark:bg-accent-900/40 text-accent-700 dark:text-accent-300">
                        {{ $totalPending }}
                    </span>
                </h2>
            </div>

            <div class="space-y-4">
                @foreach ($pendingRequests as $request)
                    <div class="bg-white dark:bg-primary-800 rounded-xl shadow-sm border border-primary-100 dark:border-primary-700 p-5">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 rounded-full bg-accent-100 dark:bg-accent-900/40 flex items-center justify-center">
                                    <span class="text-lg font-bold text-accent-600">{{ $request->user->initial }}</span>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-primary-900 dark:text-white">{{ $request->user->name }}</h3>
                                    <p class="text-sm text-primary-500 dark:text-gray-400">{{ $request->user->email }}</p>
                                    <p class="text-xs text-primary-400 dark:text-gray-500 mt-0.5">
                                        {{ __('messages.registered') }}: {{ $request->created_at->format('d M Y, H:i') }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <a href="{{ route('admin.join-requests.show', $request) }}"
                                   class="btn-primary text-sm px-4 py-2">
                                    {{ __('messages.view') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <x-empty-state icon="check" :title="__('messages.no_pending_requests')" :message="__('messages.no_pending_requests_message')" class="mb-8" />
    @endif

    <x-section-block :title="__('messages.all_requests')">
        <div class="card">
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>{{ __('messages.member') }}</th>
                            <th>{{ __('messages.date') }}</th>
                            <th>{{ __('messages.amount') }}</th>
                            <th>{{ __('messages.status') }}</th>
                            <th>{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($allRequests as $r)
                            <tr>
                                <td>
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 rounded-full bg-primary-100 dark:bg-primary-700 flex items-center justify-center">
                                            <span class="text-xs font-bold text-primary-600 dark:text-gray-300">{{ $r->user->initial }}</span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-primary-900 dark:text-white">{{ $r->user->name }}</p>
                                            <p class="text-xs text-primary-500 dark:text-gray-400">{{ $r->user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-primary-600 dark:text-gray-400">{{ $r->created_at->format('d M Y') }}</td>
                                <td class="font-medium">{{ number_format($r->total_amount) }} TSh</td>
                                <td>
                                    <x-status-badge :type="$r->status === 'pending' ? 'warning' : ($r->status === 'approved' ? 'info' : ($r->status === 'completed' ? 'success' : 'danger'))" :label="ucfirst($r->status)" />
                                </td>
                                <td>
                                    <a href="{{ route('admin.join-requests.show', $r) }}" class="text-sm font-medium text-accent-600 hover:text-accent-700 dark:text-accent-400 dark:hover:text-accent-300">
                                        {{ __('messages.view') }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <x-empty-state :title="__('messages.no_requests')" />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($allRequests instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="px-5 py-4 border-t border-primary-100 dark:border-primary-700">
                    {{ $allRequests->links() }}
                </div>
            @endif
        </div>
    </x-section-block>
@endsection
