@php
    $branding = $branding ?? app(\App\Services\Finance\FinancialCalculationService::class)->getPdfBrandingData();
    $customerName = $receipt->customer?->company_name ?: ($receipt->customer?->contact_name ?? 'Valued Customer');
    $paymentRef = $receipt->payment?->transaction_reference ?: ($receipt->payment?->payment_reference ?? '—');
    $currencyCode = strtoupper((string) ($receipt->currency ?? 'INR'));
    $currencySymbol = $currencyCode === 'INR' ? '₹' : ($currencyCode . ' ');

    $svgUri = fn (string $svg) => 'data:image/svg+xml;base64,' . base64_encode($svg);

    $topAccentUri = $svgUri('<svg width="220" height="75" viewBox="0 0 220 75" xmlns="http://www.w3.org/2000/svg"><polygon points="35,0 220,0 220,75 110,42" fill="#F4511E"/><polygon points="95,0 220,0 220,64 148,28" fill="#0B1F3A"/></svg>');
    $bottomAccentUri = $svgUri('<svg width="595" height="28" viewBox="0 0 595 28" xmlns="http://www.w3.org/2000/svg"><polygon points="0,0 320,28 0,28" fill="#F4511E"/><polygon points="0,12 240,28 0,28" fill="#0B1F3A"/><polygon points="595,0 360,28 595,28" fill="#0B1F3A"/><polygon points="595,12 430,28 595,28" fill="#F4511E"/></svg>');
    $walletUri = $svgUri('<svg width="46" height="42" viewBox="0 0 48 44" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="8" width="38" height="28" rx="6" fill="#F4511E"/><rect x="6" y="4" width="30" height="6" rx="3" fill="#FF8A65"/><circle cx="38" cy="32" r="9" fill="#FFFFFF" stroke="#F4511E" stroke-width="2.5"/><polyline points="34,32 37,35 42,29" fill="none" stroke="#F4511E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>');
    $confirmUri = $svgUri('<svg width="26" height="26" viewBox="0 0 28 28" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13" fill="#F4511E"/><polyline points="8,14 12,18 20,10" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>');

    $iconUser = $svgUri('<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0B1F3A" stroke-width="2" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg>');
    $iconInvoice = $svgUri('<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0B1F3A" stroke-width="2" xmlns="http://www.w3.org/2000/svg"><rect x="5" y="3" width="14" height="18" rx="2"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="8" y1="16" x2="13" y2="16"/></svg>');
    $iconRef = $svgUri('<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0B1F3A" stroke-width="2" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>');
    $iconMethod = $svgUri('<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0B1F3A" stroke-width="2" xmlns="http://www.w3.org/2000/svg"><polygon points="12,3 3,8 21,8"/><line x1="5" y1="10" x2="5" y2="18"/><line x1="12" y1="10" x2="12" y2="18"/><line x1="19" y1="10" x2="19" y2="18"/><line x1="3" y1="20" x2="21" y2="20"/></svg>');
    $iconDate = $svgUri('<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0B1F3A" stroke-width="2" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="5" width="18" height="16" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/><line x1="8" y1="3" x2="8" y2="7"/><line x1="16" y1="3" x2="16" y2="7"/></svg>');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $receipt->receipt_number }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: "DejaVu Sans", Arial, sans-serif;
            color: #172B45;
            background: #FFFFFF;
            margin: 0;
            padding: 0;
            font-size: 11px;
            line-height: 1.4;
        }
        .page-wrap {
            padding: 28px 36px 56px 36px;
            position: relative;
        }
        .top-accent {
            position: fixed;
            top: 0;
            right: 0;
            width: 220px;
            height: 75px;
        }
        .bottom-accent {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 28px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .brand-bar {
            border-left: 3px solid #F4511E;
            padding-left: 10px;
        }
        .brand-name {
            font-size: 19px;
            font-weight: bold;
            letter-spacing: 0.4px;
            color: #0B1F3A;
            line-height: 1.1;
        }
        .brand-name span {
            color: #F4511E;
        }
        .brand-tagline {
            font-size: 10px;
            font-style: italic;
            color: #475569;
            margin-top: 2px;
        }
        .contact-row {
            margin-top: 7px;
            font-size: 9.5px;
            color: #334155;
        }
        .divider {
            border: 0;
            border-top: 1px solid #E8ECF3;
            margin: 14px 0 18px 0;
        }
        .title-block {
            text-align: center;
            margin-bottom: 14px;
        }
        .doc-title {
            font-size: 24px;
            font-weight: bold;
            color: #0B1F3A;
            letter-spacing: 0.8px;
            margin: 0;
        }
        .receipt-pill {
            display: inline-block;
            margin-top: 8px;
            padding: 4px 18px;
            border: 1.5px solid #F4511E;
            border-radius: 14px;
            font-size: 11px;
            font-weight: bold;
            color: #0B1F3A;
            background: #FFFFFF;
        }
        .status-table {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0 18px 0;
        }
        .status-line {
            border-top: 1px solid #E8ECF3;
            height: 1px;
        }
        .status-pill {
            display: inline-block;
            background: #0B1F3A;
            color: #FFFFFF;
            padding: 6px 20px;
            border-radius: 18px;
            font-size: 10.5px;
            font-weight: bold;
            letter-spacing: 0.6px;
        }
        .amount-card {
            width: 86%;
            margin: 0 auto 20px auto;
            border: 1.5px solid #F4511E;
            border-radius: 12px;
            background: #FFF6F2;
            border-collapse: separate;
            border-spacing: 0;
        }
        .amount-icon-cell {
            width: 88px;
            text-align: center;
            vertical-align: middle;
            padding: 16px 10px;
            border-right: 1px solid #FCD8C9;
        }
        .amount-text-cell {
            padding: 14px 20px;
            vertical-align: middle;
        }
        .amount-label {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 0.8px;
            color: #0B1F3A;
            text-transform: uppercase;
        }
        .amount-value {
            font-size: 26px;
            font-weight: bold;
            color: #F4511E;
            margin-top: 2px;
            line-height: 1.15;
        }
        .details-wrap {
            width: 100%;
        }
        .detail-row-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 8px;
            background: #F5F6FC;
            border: 1px solid #E8ECF3;
            border-radius: 8px;
        }
        .detail-icon-cell {
            width: 40px;
            text-align: center;
            vertical-align: middle;
            padding: 9px 6px;
            background: #EEF1F8;
            border-right: 1px solid #E8ECF3;
        }
        .detail-label-cell {
            width: 150px;
            padding: 9px 10px 9px 14px;
            font-size: 10.5px;
            font-weight: bold;
            color: #475569;
            vertical-align: middle;
        }
        .detail-colon-cell {
            width: 14px;
            padding: 9px 2px;
            font-weight: bold;
            color: #64748B;
            vertical-align: middle;
        }
        .detail-val-cell {
            padding: 9px 14px 9px 6px;
            font-size: 11px;
            font-weight: bold;
            color: #0B1F3A;
            vertical-align: middle;
            word-wrap: break-word;
            word-break: break-word;
        }
        .confirm-section {
            margin-top: 22px;
            text-align: center;
        }
        .confirm-title {
            font-size: 13px;
            font-weight: bold;
            color: #0B1F3A;
            margin: 8px 0 3px 0;
        }
        .confirm-sub {
            font-size: 11px;
            color: #334155;
            margin: 0 0 14px 0;
        }
        .disclaimer-box {
            width: 88%;
            margin: 0 auto;
            background: #F5F6FC;
            border: 1px solid #E8ECF3;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 9.5px;
            font-style: italic;
            color: #475569;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="top-accent">
        <img src="{{ $topAccentUri }}" width="220" height="75" alt="">
    </div>

    <div class="bottom-accent">
        <img src="{{ $bottomAccentUri }}" style="width: 100%; height: 28px;" alt="">
    </div>

    <div class="page-wrap">
        <!-- Header -->
        <table class="header-table">
            <tr>
                <td style="vertical-align: middle;">
                    <table style="border-collapse: collapse;">
                        <tr>
                            @if(!empty($branding['logo_data_uri']))
                                <td style="padding-right: 12px; vertical-align: middle;">
                                    <img src="{{ $branding['logo_data_uri'] }}" alt="Tech Googly" style="height: 40px; width: auto;">
                                </td>
                            @endif
                            <td class="brand-bar" style="vertical-align: middle;">
                                <div class="brand-name">TECH <span>GOOGLY</span></div>
                                <div class="brand-tagline">{{ $branding['tagline'] ?? 'Innovation For You' }}</div>
                            </td>
                        </tr>
                    </table>
                    <div class="contact-row">
                        <span>&#9993; {{ $branding['email'] ?? 'info@techgoogly.com' }}</span>
                        <span style="color:#94A3B8; padding: 0 6px;">&bull;</span>
                        <span>&#9742; {{ $branding['phone'] ?? '+91 6295710238' }}</span>
                    </div>
                </td>
            </tr>
        </table>

        <hr class="divider">

        <!-- Title & Receipt Number -->
        <div class="title-block">
            <h1 class="doc-title">PAYMENT RECEIPT</h1>
            <div class="receipt-pill">{{ $receipt->receipt_number }}</div>
        </div>

        <!-- Payment Status -->
        <table class="status-table">
            <tr>
                <td style="width: 30%; vertical-align: middle;"><div class="status-line"></div></td>
                <td style="width: 40%; text-align: center; vertical-align: middle;">
                    <span class="status-pill">&#10004;&nbsp;&nbsp;PAYMENT RECEIVED</span>
                </td>
                <td style="width: 30%; vertical-align: middle;"><div class="status-line"></div></td>
            </tr>
        </table>

        <!-- Amount Received Highlight -->
        <table class="amount-card">
            <tr>
                <td class="amount-icon-cell">
                    <img src="{{ $walletUri }}" width="46" height="42" alt="">
                </td>
                <td class="amount-text-cell">
                    <div class="amount-label">AMOUNT RECEIVED</div>
                    <div class="amount-value">{{ $currencySymbol }}{{ number_format((float) $receipt->amount_received, 2) }}</div>
                </td>
            </tr>
        </table>

        <!-- Transaction Details -->
        <div class="details-wrap">
            <table class="detail-row-table">
                <tr>
                    <td class="detail-icon-cell"><img src="{{ $iconUser }}" width="16" height="16" alt=""></td>
                    <td class="detail-label-cell">Customer</td>
                    <td class="detail-colon-cell">:</td>
                    <td class="detail-val-cell">{{ $customerName }}</td>
                </tr>
            </table>

            <table class="detail-row-table">
                <tr>
                    <td class="detail-icon-cell"><img src="{{ $iconInvoice }}" width="16" height="16" alt=""></td>
                    <td class="detail-label-cell">Invoice Number</td>
                    <td class="detail-colon-cell">:</td>
                    <td class="detail-val-cell">{{ $receipt->invoice?->invoice_number ?? '—' }}</td>
                </tr>
            </table>

            <table class="detail-row-table">
                <tr>
                    <td class="detail-icon-cell"><img src="{{ $iconRef }}" width="16" height="16" alt=""></td>
                    <td class="detail-label-cell">Payment Reference</td>
                    <td class="detail-colon-cell">:</td>
                    <td class="detail-val-cell">{{ $paymentRef }}</td>
                </tr>
            </table>

            <table class="detail-row-table">
                <tr>
                    <td class="detail-icon-cell"><img src="{{ $iconMethod }}" width="16" height="16" alt=""></td>
                    <td class="detail-label-cell">Payment Method</td>
                    <td class="detail-colon-cell">:</td>
                    <td class="detail-val-cell">{{ strtoupper(str_replace('_', ' ', (string) $receipt->payment_method)) }}</td>
                </tr>
            </table>

            <table class="detail-row-table">
                <tr>
                    <td class="detail-icon-cell"><img src="{{ $iconDate }}" width="16" height="16" alt=""></td>
                    <td class="detail-label-cell">Payment Date</td>
                    <td class="detail-colon-cell">:</td>
                    <td class="detail-val-cell">{{ $receipt->payment_date?->format('d M Y') ?? ($receipt->issued_at?->format('d M Y') ?? '—') }}</td>
                </tr>
            </table>
        </div>

        <!-- Confirmation & Footer -->
        <div class="confirm-section">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="width: 44%; vertical-align: middle;"><div class="status-line"></div></td>
                    <td style="width: 12%; text-align: center; vertical-align: middle;">
                        <img src="{{ $confirmUri }}" width="26" height="26" alt="">
                    </td>
                    <td style="width: 44%; vertical-align: middle;"><div class="status-line"></div></td>
                </tr>
            </table>
            <div class="confirm-title">Payment received successfully.</div>
            <div class="confirm-sub">Thank you for choosing Tech Googly.</div>
            <div class="disclaimer-box">
                This is a system-generated official payment receipt from Tech Googly.
            </div>
        </div>
    </div>
</body>
</html>
