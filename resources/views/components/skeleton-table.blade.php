@props([
    'columns' => 4,
    'rows' => 5,
])

<div class="card animate-pulse">
    <div class="card-body p-0">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        @for($c = 0; $c < $columns; $c++)
                        <th>
                            <div class="h-3 skeleton w-3/4"></div>
                        </th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @for($r = 0; $r < $rows; $r++)
                    <tr>
                        @for($c = 0; $c < $columns; $c++)
                        <td>
                            <div class="flex items-center gap-2">
                                @if($c === 1)
                                <div class="w-8 h-8 skeleton rounded-full"></div>
                                @endif
                                <div class="h-3 skeleton {{ $c === 0 ? 'w-16' : ($c === $columns - 1 ? 'w-20' : 'w-24') }}"></div>
                            </div>
                        </td>
                        @endfor
                    </tr>
                    @endfor
                </tbody>
            </table>
        </div>
    </div>
</div>
