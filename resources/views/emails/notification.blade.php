<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        /* Reset */
        body, table, td, p, a, li, blockquote { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
        body { margin: 0; padding: 0; width: 100% !important; height: 100% !important; }
        /* Dark mode */
        @media (prefers-color-scheme: dark) {
            .email-bg { background-color: #111827 !important; }
            .content-bg { background-color: #1f2937 !important; }
            .body-text, p, td { color: #e5e7eb !important; }
            .footer-text { color: #9ca3af !important; }
            .heading-text { color: #f9fafb !important; }
            .divider { border-color: #374151 !important; }
        }
        /* Responsive */
        @media only screen and (max-width: 600px) {
            .email-wrapper { width: 100% !important; }
            .content-padding { padding: 24px 20px !important; }
            .header-padding { padding: 28px 20px !important; }
            .footer-padding { padding: 24px 20px !important; }
            .btn { width: 100% !important; display: block !important; }
            .logo-text { font-size: 20px !important; }
            .main-heading { font-size: 20px !important; }
            .body-text { font-size: 15px !important; }
        }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #f3f4f6; font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, Roboto, 'Helvetica Neue', Arial, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="email-bg" style="background-color: #f3f4f6;">
        <tr>
            <td align="center" style="padding: 32px 16px;">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" class="email-wrapper" style="max-width: 600px; width: 100%;">

                    {{-- Header / Logo --}}
                    <tr>
                        <td class="header-padding" style="background: linear-gradient(135deg, #059669 0%, #0d9488 100%); border-radius: 16px 16px 0 0; padding: 32px 32px 28px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="center">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin: 0 auto;">
                                            <tr>
                                                <td align="center" valign="middle" style="background: rgba(255,255,255,0.2); border-radius: 12px; width: 48px; height: 48px; padding: 8px;">
                                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: block;">
                                                        <path d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                                    </svg>
                                                </td>
                                                <td style="padding-left: 14px;">
                                                    <span class="logo-text" style="font-size: 24px; font-weight: 800; color: #ffffff; letter-spacing: -0.5px;">VICOBA</span>
                                                    <span style="display: block; font-size: 12px; color: rgba(255,255,255,0.7); font-weight: 400;">Village Community Banking</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Type Accent Bar --}}
                    @php
                        $typeColors = [
                            'success' => ['bg' => '#059669', 'text' => 'Success'],
                            'warning' => ['bg' => '#d97706', 'text' => 'Warning'],
                            'error'   => ['bg' => '#dc2626', 'text' => 'Alert'],
                            'info'    => ['bg' => '#2563eb', 'text' => 'Information'],
                        ];
                        $color = $typeColors[$type] ?? $typeColors['info'];
                    @endphp
                    <tr>
                        <td style="background-color: {{ $color['bg'] }}; padding: 10px 32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="font-size: 13px; font-weight: 600; color: #ffffff; text-transform: uppercase; letter-spacing: 1px;">{{ $color['text'] }} Notification</td>
                                    <td align="right" style="font-size: 12px; color: rgba(255,255,255,0.8);">{{ date('M d, Y') }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Main Content --}}
                    <tr>
                        <td class="content-padding content-bg" style="background-color: #ffffff; padding: 32px; border-left: 1px solid #e5e7eb; border-right: 1px solid #e5e7eb;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td>
                                        <h1 class="main-heading heading-text" style="margin: 0 0 8px; font-size: 22px; font-weight: 700; color: #111827; line-height: 1.3;">{{ $title }}</h1>
                                        <div class="divider" style="height: 3px; width: 48px; background: {{ $color['bg'] }}; border-radius: 2px; margin-bottom: 20px;"></div>
                                        <p class="body-text" style="margin: 0 0 16px; font-size: 16px; line-height: 1.7; color: #374151;">
                                            {{ $messageBody }}
                                        </p>
                                        @if($actionUrl)
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin: 24px 0 8px;">
                                            <tr>
                                                <td align="center" style="border-radius: 8px;">
                                                    <a href="{{ $actionUrl }}" class="btn" style="display: inline-block; padding: 14px 32px; background: linear-gradient(135deg, #059669 0%, #0d9488 100%); color: #ffffff; text-decoration: none; font-size: 15px; font-weight: 600; border-radius: 8px; box-shadow: 0 2px 4px rgba(5,150,105,0.2);">
                                                        {{ $actionText }}
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                        @endif
                                        <p class="body-text" style="margin: 24px 0 0; font-size: 14px; color: #6b7280; line-height: 1.6; padding: 16px 0 0; border-top: 1px solid #e5e7eb;">
                                            This is an automated notification from the <strong>{{ $orgName }}</strong> system.
                                            No action is required if you have already addressed this.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td class="footer-padding" style="background-color: #1f2937; border-radius: 0 0 16px 16px; padding: 24px 32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="center">
                                        <p class="footer-text" style="margin: 0 0 6px; font-size: 14px; font-weight: 600; color: #f9fafb;">{{ $orgName }}</p>
                                        @if($orgAddress)
                                        <p class="footer-text" style="margin: 0 0 4px; font-size: 13px; color: #9ca3af;">{{ $orgAddress }}</p>
                                        @endif
                                        @if($orgPhone || $orgEmail)
                                        <p class="footer-text" style="margin: 0 0 12px; font-size: 13px; color: #9ca3af;">
                                            @if($orgPhone)Phone: {{ $orgPhone }}@endif
                                            @if($orgPhone && $orgEmail) &nbsp;|&nbsp; @endif
                                            @if($orgEmail)Email: {{ $orgEmail }}@endif
                                        </p>
                                        @endif
                                        <div style="height: 1px; background: rgba(255,255,255,0.1); margin: 12px 0;"></div>
                                        <p class="footer-text" style="margin: 0; font-size: 12px; color: #6b7280;">
                                            Powered by VICOBA Digital Management System &mdash; &copy; {{ date('Y') }}. All rights reserved.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                </table>
                {{-- Postscript --}}
                <p style="margin: 16px 0 0; font-size: 12px; color: #9ca3af; text-align: center;">
                    If you did not expect this email, please contact your group administrator.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
