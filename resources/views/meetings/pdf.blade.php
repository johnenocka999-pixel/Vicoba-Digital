<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ __('messages.meeting_minutes') }} - {{ $meeting->title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; line-height: 1.6; color: #1e293b; margin: 40px; }
        .header { text-align: center; border-bottom: 3px solid #0d6b6e; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { font-size: 22px; margin: 0 0 4px 0; color: #0d6b6e; }
        .header .meta { font-size: 11px; color: #64748b; }
        .section-title { font-size: 14px; font-weight: 700; color: #0d6b6e; border-bottom: 1px solid #e2e8f0; padding-bottom: 5px; margin: 25px 0 10px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #e2e8f0; padding: 7px 10px; text-align: left; font-size: 11px; }
        th { background: #f1f5f9; font-weight: 700; color: #334155; }
        .minutes-content { margin-top: 10px; white-space: pre-wrap; color: #334155; font-size: 12px; line-height: 1.7; }
        .present { color: #059669; font-weight: 600; }
        .absent { color: #dc2626; font-weight: 600; }
        .excused { color: #d97706; font-weight: 600; }
        .not-recorded { color: #94a3b8; }
        .footer { margin-top: 35px; text-align: center; font-size: 9px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 12px; }
        .status-badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 10px; font-weight: 600; background: #e0f2fe; color: #0369a1; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $meeting->title }}</h1>
        <div class="meta">
            {{ $meeting->meeting_date->format('l, d F Y H:i') }} &middot;
            {{ $meeting->location ?? __('messages.no_location') }} &middot;
            {{ __('messages.organized_by') }} {{ $meeting->createdBy->name ?? __('messages.na_label') }}
        </div>
    </div>

    <h2 class="section-title">{{ __('messages.attendance') }}</h2>
    <table>
        <thead>
            <tr>
                <th style="width:40px">#</th>
                <th>{{ __('messages.member_label') }}</th>
                <th style="width:120px">{{ __('messages.status') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($members as $i => $member)
            @php $att = $meeting->attendances->where('user_id', $member->user_id)->first(); @endphp
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $member->user->name }}</td>
                <td class="{{ $att ? $att->status : 'not-recorded' }}">{{ $att ? ucfirst($att->status) : __('messages.not_recorded') }}</td>
            </tr>
            @empty
            <tr><td colspan="3" style="color:#94a3b8; text-align:center;">{{ __('messages.no_members_recorded') }}</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2 class="section-title">{{ __('messages.minutes') }}</h2>
    <div class="minutes-content">{{ $meeting->minutes ?? __('messages.no_minutes_recorded') }}</div>

    @if($meeting->notes)
    <h2 class="section-title">{{ __('messages.notes_label') }}</h2>
    <div class="minutes-content">{{ $meeting->notes }}</div>
    @endif

    <div class="footer">
        {{ __('messages.generated_on') }} {{ now()->format('d F Y H:i') }} &middot; {{ __('messages.page_of', ['page_num' => '{PAGE_NUM}', 'page_count' => '{PAGE_COUNT}']) }}
    </div>
</body>
</html>
