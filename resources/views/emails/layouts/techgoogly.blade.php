@php
    $settingLogo = \App\Models\SiteSetting::where('group', 'general')->where('key', 'header_logo')->value('value');
    $settingAlt = \App\Models\SiteSetting::where('group', 'general')->where('key', 'header_logo_alt')->value('value') ?: 'Tech Googly';

    // Ensure an absolute, publicly accessible HTTPS URL for email clients (Gmail/Outlook).
    if ($settingLogo && str_starts_with($settingLogo, 'https://')) {
        $emailLogoUrl = $settingLogo;
    } else {
        $appUrl = rtrim((string) config('app.url'), '/');
        $isPublicHttpsApp = str_starts_with($appUrl, 'https://')
            && !str_contains($appUrl, 'localhost')
            && !str_contains($appUrl, '127.0.0.1');

        if ($settingLogo && $isPublicHttpsApp) {
            $emailLogoUrl = $appUrl . '/storage/' . ltrim($settingLogo, '/');
        } else {
            // Official Tech Googly header logo hosted publicly over HTTPS on techgoogly.com
            $emailLogoUrl = 'https://techgoogly.com/wp-content/uploads/2025/01/20220630_181216-350x119.png';
        }
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? 'Tech Googly Notification' }}</title>
    <style>
        @media only screen and (max-width: 620px) {
            .tg-outer-cell { padding: 16px 10px !important; }
            .tg-header-cell { padding: 18px 20px !important; }
            .tg-body-cell { padding: 24px 20px !important; }
            .tg-footer-cell { padding: 18px 20px !important; }
            .tg-brand-label { font-size: 10px !important; letter-spacing: 1px !important; }
            .tg-logo-img { height: 28px !important; }
        }
    </style>
</head>
<body style="margin:0;padding:0;background-color:#F5F6FC;font-family:'Plus Jakarta Sans',Arial,Helvetica,sans-serif;color:#0B1F3A;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#F5F6FC;">
        <tr>
            <td align="center" class="tg-outer-cell" style="padding:32px 16px;">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;width:100%;background-color:#FFFFFF;border:1px solid #E8ECF3;border-radius:16px;overflow:hidden;">
                    <!-- Header -->
                    <tr>
                        <td class="tg-header-cell" style="background-color:#0B1F3A;padding:22px 32px;border-bottom:4px solid #F4511E;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td align="left" valign="middle">
                                        <span style="display:inline-block;background-color:#FFFFFF;border-radius:8px;padding:6px 12px;">
                                            <img src="{{ $emailLogoUrl }}" alt="{{ $settingAlt }}" height="32" class="tg-logo-img" style="height:32px;width:auto;display:block;border:0;outline:none;text-decoration:none;">
                                        </span>
                                    </td>
                                    <td align="right" valign="middle" class="tg-brand-label" style="color:#FFFFFF;font-size:12px;font-weight:700;letter-spacing:1.4px;text-transform:uppercase;">
                                        TECH GOOGLY
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td class="tg-body-cell" style="padding:32px;">
                            <h1 style="margin:0 0 14px 0;font-size:20px;line-height:1.35;color:#0B1F3A;font-weight:800;">
                                {{ $subject ?? 'Notification from Tech Googly' }}
                            </h1>

                            <p style="margin:0 0 16px 0;font-size:14px;line-height:1.65;color:#334155;">
                                {{ $greeting ?? 'Hello,' }}
                            </p>

                            <div style="font-size:14px;line-height:1.7;color:#334155;">
                                {!! $bodyHtml ?? '' !!}
                            </div>

                            @if(!empty($details))
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:20px 0;background-color:#F5F6FC;border:1px solid #E8ECF3;border-radius:12px;">
                                    <tr>
                                        <td style="padding:16px 20px;">
                                            @foreach($details as $label => $value)
                                                <div style="font-size:13px;line-height:1.6;margin-bottom:6px;">
                                                    <strong style="color:#0B1F3A;">{{ $label }}:</strong>
                                                    <span style="color:#475569;">{{ $value }}</span>
                                                </div>
                                            @endforeach
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            @if(!empty($ctaText) && !empty($ctaUrl))
                                <table role="presentation" cellspacing="0" cellpadding="0" style="margin:26px 0 8px 0;">
                                    <tr>
                                        <td style="border-radius:999px;background-color:#F4511E;">
                                            <a href="{{ $ctaUrl }}" style="display:inline-block;padding:13px 28px;font-size:14px;font-weight:700;color:#FFFFFF;text-decoration:none;">
                                                {{ $ctaText }} &rarr;
                                            </a>
                                        </td>
                                    </tr>
                                </table>
                            @endif
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td class="tg-footer-cell" style="background-color:#F5F6FC;padding:22px 32px;border-top:1px solid #E8ECF3;font-size:12px;line-height:1.65;color:#64748B;">
                            <p style="margin:0 0 8px 0;color:#0B1F3A;font-weight:700;font-size:13px;">
                                Tech Googly &mdash; Innovation For You
                            </p>
                            <p style="margin:0 0 6px 0;">
                                Email:
                                <a href="mailto:{{ $supportEmail ?? 'info@techgoogly.com' }}" style="color:#F4511E;font-weight:700;text-decoration:none;">{{ $supportEmail ?? 'info@techgoogly.com' }}</a>
                                &nbsp;&bull;&nbsp;
                                Phone:
                                <a href="tel:+916295710238" style="color:#0B1F3A;font-weight:700;text-decoration:none;">+91 6295710238</a>
                            </p>
                            <p style="margin:0;color:#94A3B8;font-size:11px;">
                                &copy; {{ date('Y') }} Tech Googly. All rights reserved. This is an automated transactional notification.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
