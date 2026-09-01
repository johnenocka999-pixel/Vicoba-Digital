<div style="text-align:center; border-bottom: 2px solid #2563eb; padding-bottom: 10px; margin-bottom: 15px;">
    <div style="font-size: 22px; font-weight: bold; color: #1e40af;">{{ setting('org_name', 'VICOBA Group') }}</div>
    @if(setting('org_address'))
    <div style="font-size: 9px; color: #666; margin-top: 3px;">{{ setting('org_address') }}</div>
    @endif
    <div style="font-size: 9px; color: #666;">
        @if(setting('org_phone')) Tel: {{ setting('org_phone') }} | @endif
        @if(setting('org_email')) {{ setting('org_email') }} @endif
    </div>
    <hr style="border: none; border-top: 1px dashed #ccc; margin: 8px 0;">
    <div style="font-size: 14px; font-weight: bold; color: #2563eb; margin-top: 5px;">{{ $title ?? 'Report' }}</div>
    <div style="font-size: 9px; color: #666;">{{ $subtitle ?? '' }}</div>
</div>
