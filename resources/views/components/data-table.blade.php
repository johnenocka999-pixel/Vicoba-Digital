@props([
    'headers' => [],
    'rows' => [],
    'actions' => null,
    'searchable' => false,
    'searchPlaceholder' => null,
    'emptyTitle' => null,
    'emptyDescription' => '',
    'emptyAction' => null,
])

<div class="card">
    @if($actions || $searchable)
        <div class="px-5 py-4 border-b border-primary-100 dark:border-primary-700">
            <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
                @if($searchable)
                    <div class="relative flex-1 max-w-xs">
                        <input type="text" placeholder="{{ $searchPlaceholder ?? __('messages.search') }}"
                               class="form-input pl-9">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                @else
                    <div></div>
                @endif
                @if($actions)
                    <div class="flex items-center space-x-3">
                        {{ $actions }}
                    </div>
                @endif
            </div>
        </div>
    @endif

    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    @foreach($headers as $header)
                        <th scope="col" class="{{ $header['class'] ?? '' }}">{{ $header['label'] }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-primary-100 dark:divide-primary-700">
                @forelse($rows as $row)
                    <tr>
                        @foreach($headers as $key => $header)
                            <td class="{{ $header['cellClass'] ?? '' }}">
                                {{ $row[$key] ?? '' }}
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($headers) }}" class="px-4 py-12">
                            <x-empty-state
                                :title="$emptyTitle ?? __('messages.no_records_found')"
                                :description="$emptyDescription"
                                :action="$emptyAction"
                            />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(isset($links))
        <div class="px-5 py-3 border-t border-primary-100 dark:border-primary-700">
            {{ $links }}
        </div>
    @endif
</div>
