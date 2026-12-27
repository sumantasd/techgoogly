@php
    $calc = app(\App\Services\Finance\FinancialCalculationService::class);
    $icons = app(\App\Services\Finance\PdfIconRenderer::class)->getIconSet();
    $branding = $branding ?? $calc->getPdfBrandingData();
    $amountInWords = $amountInWords ?? $calc->amountInWords((float) $quotation->grand_total, $quotation->currency);

    $currencySymbol = strtoupper($quotation->currency) === 'USD' ? '$' : '&#8377;';
    $currencyDisplay = strtoupper($quotation->currency) === 'USD' ? 'USD ($)' : 'INR (&#8377;)';
    $formatMoney = fn ($val) => $currencySymbol . ' ' . number_format((float) $val, 2);

    $customer = $quotation->customer;
    $companyName = trim((string) ($customer?->company_name ?? ''));
    $contactName = trim((string) ($customer?->contact_name ?? ''));
    $primaryHeading = $companyName !== '' ? $companyName : $contactName;
    $showAttn = $companyName !== '' && $contactName !== '' && strcasecmp($companyName, $contactName) !== 0;

    $addressParts = collect([
        $customer?->billing_address,
        $customer?->city,
        $customer?->state,
        $customer?->country,
    ])->map(fn ($v) => trim((string) $v))->filter()->unique()->values();
    $fullAddress = $addressParts->implode(', ');

    $taxableAmount = max(0.0, round((float) $quotation->subtotal - (float) $quotation->discount_amount, 2));
    $issueDate = $quotation->created_at?->format('d M Y') ?? now()->format('d M Y');
    $validUntil = $quotation->valid_until?->format('d M Y') ?? 'N/A';

    $featureHighlights = [];
    if ($quotation->project && !empty($quotation->project->requirements)) {
        $featureHighlights = collect(preg_split('/[\r\n,;]+/', (string) $quotation->project->requirements))
            ->map(fn ($s) => trim($s, " \t\n\r\0\x0B•-*"))
            ->filter(fn ($s) => $s !== '' && mb_strlen($s) <= 45)
            ->take(5)
            ->values()
            ->all();
    }

    $termsLines = [];
    if (!empty($quotation->terms_conditions)) {
        $termsLines = collect(preg_split('/\r\n|\r|\n/', (string) $quotation->terms_conditions))
            ->map(fn ($l) => preg_replace('/^\d+[\.\)]\s*/', '', trim($l)))
            ->filter()
            ->values()
            ->all();
    }

    $statusColors = match (strtolower((string) $quotation->status)) {
        'accepted', 'sent', 'viewed' => ['bg' => '#DCFCE7', 'text' => '#166534'],
        'rejected' => ['bg' => '#FEE2E2', 'text' => '#991B1B'],
        'converted' => ['bg' => '#DBEAFE', 'text' => '#1E40AF'],
        default => ['bg' => '#F1F5F9', 'text' => '#334155'],
    };

    $makeGradientPng = function (array $rgbStart, array $rgbEnd, int $w = 320, int $h = 40): ?string {
        if (!function_exists('imagecreatetruecolor')) {
            return null;
        }
        $im = imagecreatetruecolor($w, $h);
        for ($x = 0; $x < $w; $x++) {
            $t = $x / max(1, $w - 1);
            $r = (int) round($rgbStart[0] + ($rgbEnd[0] - $rgbStart[0]) * $t);
            $g = (int) round($rgbStart[1] + ($rgbEnd[1] - $rgbStart[1]) * $t);
            $b = (int) round($rgbStart[2] + ($rgbEnd[2] - $rgbStart[2]) * $t);
            $col = imagecolorallocate($im, $r, $g, $b);
            imageline($im, $x, 0, $x, $h - 1, $col);
        }
        ob_start();
        imagepng($im);
        $raw = ob_get_clean();
        imagedestroy($im);
        return $raw ? 'data:image/png;base64,' . base64_encode($raw) : null;
    };

    $navyToOrangeGrad = $makeGradientPng([11, 31, 58], [244, 81, 30], 320, 40);
    $navyBannerGrad = $makeGradientPng([11, 31, 58], [20, 54, 102], 600, 88);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $quotation->quotation_number }} — {{ $quotation->title }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm 13mm 18mm 13mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: "DejaVu Sans", Arial, sans-serif;
            color: #0B1F3A;
            font-size: 9pt;
            line-height: 1.45;
            margin: 0;
            padding: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Header */
        .brand-header {
            margin-bottom: 8pt;
        }
        .logo-img {
            max-height: 44px;
            width: auto;
            display: block;
        }
        .partner-box {
            border-left: 1.5px solid #E2E8F0;
            padding-left: 12pt;
            vertical-align: middle;
        }
        .partner-text {
            font-size: 9pt;
            font-weight: bold;
            color: #0B1F3A;
            line-height: 1.35;
        }
        .partner-line {
            width: 26pt;
            height: 2.5pt;
            background-color: #F4511E;
            margin-top: 4pt;
        }

        /* Quotation Banner */
        .qtn-banner {
            background-color: #0B1F3A;
            @if($navyBannerGrad)
                background-image: url("{{ $navyBannerGrad }}");
                background-size: 100% 100%;
            @endif
            color: #FFFFFF;
            border-radius: 8pt;
            border-bottom: 3pt solid #F4511E;
            padding: 11pt 15pt;
            margin-bottom: 10pt;
        }
        .qtn-title {
            font-size: 22pt;
            font-weight: bold;
            color: #FFFFFF;
            letter-spacing: 0.8pt;
            line-height: 1.08;
        }
        .qtn-subtitle {
            font-size: 8.8pt;
            color: #CBD5E1;
            margin-top: 2pt;
        }
        .qtn-num-card {
            background-color: #FFFFFF;
            border-radius: 7pt;
            padding: 6.5pt 10pt;
            display: inline-block;
            text-align: left;
        }
        .hash-box {
            background-color: #FFF4EE;
            border: 1px solid #FBD5C4;
            color: #F4511E;
            font-weight: bold;
            font-size: 11pt;
            padding: 3pt 6.5pt;
            border-radius: 4pt;
        }
        .status-pill {
            display: inline-block;
            padding: 2.5pt 8pt;
            border-radius: 10pt;
            font-size: 7.5pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4pt;
        }

        /* Information Cards */
        .info-row {
            margin-bottom: 10pt;
        }
        .info-card {
            border: 1px solid #E8ECF3;
            border-radius: 8pt;
            background-color: #FFFFFF;
            vertical-align: top;
        }
        .info-card-head {
            background-color: #0B1F3A;
            color: #FFFFFF;
            padding: 7pt 10pt;
            border-bottom: 2pt solid #F4511E;
            font-size: 9.5pt;
            font-weight: bold;
            border-top-left-radius: 7pt;
            border-top-right-radius: 7pt;
        }
        .info-card-body {
            padding: 9pt 10pt;
        }
        .customer-title {
            font-size: 11.5pt;
            font-weight: bold;
            color: #0B1F3A;
            margin-bottom: 6pt;
        }
        .meta-row td {
            padding: 3.2pt 0;
            font-size: 8.5pt;
            border-bottom: 1px solid #F1F5F9;
            vertical-align: middle;
        }
        .meta-row:last-child td {
            border-bottom: none;
        }
        .meta-icon-cell {
            width: 18pt;
            text-align: left;
            vertical-align: middle;
        }
        .meta-label {
            color: #64748B;
            width: 40%;
        }
        .meta-value {
            color: #0B1F3A;
            font-weight: bold;
            text-align: right;
        }

        /* Scope Banner */
        .scope-card {
            background-color: #FFF5F0;
            border: 1px solid #FBD5C4;
            border-left: 3.5pt solid #F4511E;
            border-radius: 8pt;
            padding: 8.5pt 12pt;
            margin-bottom: 10pt;
        }
        .scope-label {
            font-size: 7.8pt;
            font-weight: bold;
            color: #64748B;
            text-transform: uppercase;
            letter-spacing: 0.5pt;
        }
        .scope-title {
            font-size: 12.5pt;
            font-weight: bold;
            color: #0B1F3A;
            margin-top: 2pt;
        }

        /* Feature Chips */
        .features-row {
            margin-bottom: 12pt;
        }
        .feature-chip {
            background-color: #F5F6FC;
            border: 1px solid #E8ECF3;
            border-radius: 5pt;
            padding: 4.5pt 6pt;
            font-size: 8pt;
            font-weight: bold;
            color: #0B1F3A;
            text-align: center;
        }

        /* Line Items Table */
        .items-table {
            width: 100%;
            margin-bottom: 10pt;
            border: 1px solid #E8ECF3;
        }
        .items-table thead {
            display: table-header-group;
        }
        .items-table th {
            background-color: #0B1F3A;
            color: #FFFFFF;
            font-size: 8.5pt;
            font-weight: bold;
            padding: 7.5pt 7pt;
            border-bottom: 2pt solid #F4511E;
            text-align: left;
        }
        .items-table th.num,
        .items-table td.num {
            text-align: right;
        }
        .items-table th.center,
        .items-table td.center {
            text-align: center;
        }
        .items-table tbody tr {
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .items-table tbody tr:nth-child(even) {
            background-color: #F8FAFC;
        }
        .items-table td {
            padding: 8.5pt 7pt;
            border-bottom: 1px solid #E8ECF3;
            vertical-align: middle;
            font-size: 8.8pt;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .amount-cell {
            background-color: #FFF7F3;
            font-weight: bold;
            color: #0B1F3A;
        }

        /* Financial Summary & Terms */
        .financial-wrap {
            page-break-inside: avoid;
            break-inside: avoid;
            margin-bottom: 10pt;
        }
        .sub-card {
            border: 1px solid #E8ECF3;
            border-radius: 8pt;
            background-color: #FFFFFF;
            padding: 9pt 11pt;
            margin-bottom: 9pt;
        }
        .sub-card-head {
            font-size: 9pt;
            font-weight: bold;
            color: #0B1F3A;
            margin-bottom: 5pt;
        }
        .words-val {
            font-size: 9.5pt;
            font-weight: bold;
            font-style: italic;
            color: #0B1F3A;
        }
        .term-num {
            display: inline-block;
            width: 12pt;
            height: 12pt;
            line-height: 12pt;
            text-align: center;
            border-radius: 6pt;
            background-color: #F4511E;
            color: #FFFFFF;
            font-size: 7pt;
            font-weight: bold;
        }
        .totals-card {
            border: 1px solid #E8ECF3;
            border-radius: 8pt;
            background-color: #FFFFFF;
            padding: 9pt 11pt;
        }
        .totals-row td {
            padding: 4.5pt 2pt;
            font-size: 8.8pt;
            border-bottom: 1px solid #F1F5F9;
        }
        .grand-box {
            margin-top: 8pt;
            border-radius: 6pt;
            background-color: #0B1F3A;
            @if($navyToOrangeGrad)
                background-image: url("{{ $navyToOrangeGrad }}");
                background-size: 100% 100%;
            @endif
            color: #FFFFFF;
            padding: 8pt 10pt;
        }

        /* Acceptance Card */
        .acceptance-card {
            page-break-inside: avoid;
            break-inside: avoid;
            border: 1px solid #E8ECF3;
            border-radius: 8pt;
            background-color: #F5F6FC;
            padding: 9.5pt 13pt;
        }
        .sig-line {
            margin-top: 20pt;
            border-top: 1px solid #64748B;
            padding-top: 4pt;
            font-size: 8.8pt;
            font-weight: bold;
            color: #0B1F3A;
        }
        .sig-meta {
            font-size: 7.8pt;
            color: #64748B;
            margin-top: 1.5pt;
        }

        /* Footer */
        .pdf-footer {
            position: fixed;
            bottom: -18mm;
            left: -13mm;
            right: -13mm;
            background-color: #0B1F3A;
            color: #FFFFFF;
            border-top: 2.5pt solid #F4511E;
            padding: 7.5pt 13mm 8pt 13mm;
            font-size: 7pt;
        }
    </style>
</head>
<body>
    <!-- Fixed Corporate Footer -->
    <div class="pdf-footer">
        <table>
            <tr>
                <td style="width:18%; vertical-align:middle;">
                    <div style="font-size:9pt; font-weight:bold; letter-spacing:0.5pt; color:#FFFFFF;">{{ $branding['company_name'] }}</div>
                    <div style="font-size:6.8pt; color:#CBD5E1;">{{ $branding['tagline'] }}</div>
                </td>
                <td style="width:71%; vertical-align:middle; color:#E2E8F0; font-size:6.9pt; text-align:center;">
                    @if(!empty($branding['address'])) {{ $branding['address'] }} | @endif
                    {{ $branding['phone'] }} | {{ $branding['email'] }} | {{ $branding['website'] ?? 'www.techgoogly.com' }}
                </td>
                <td style="width:11%; vertical-align:middle; text-align:right; color:#CBD5E1;">&nbsp;</td>
            </tr>
        </table>
    </div>

    <!-- 1. Corporate Header -->
    <table class="brand-header">
        <tr>
            <td style="width:25%; vertical-align:middle;">
                @if(!empty($branding['logo_data_uri']))
                    <img src="{{ $branding['logo_data_uri'] }}" alt="{{ $branding['company_name'] }}" class="logo-img">
                @else
                    <div style="font-size:13pt; font-weight:bold; color:#0B1F3A;">{{ $branding['company_name'] }}</div>
                @endif
            </td>
            <td class="partner-box" style="width:37%;">
                <div class="partner-text">A Trusted Technology Partner<br>for Digital Growth</div>
                <div class="partner-line"></div>
            </td>
            <td style="width:38%; text-align:right; vertical-align:middle;">
                <img src="{{ $icons['arch_graphic'] }}" alt="" style="height:48pt; width:auto;">
            </td>
        </tr>
    </table>

    <!-- 2. Quotation Banner -->
    <div class="qtn-banner">
        <table>
            <tr>
                <td style="width:54%; vertical-align:middle;">
                    <table>
                        <tr>
                            <td style="width:34pt; vertical-align:middle;">
                                <img src="{{ $icons['doc_orange'] }}" alt="" style="width:26pt; height:26pt;">
                            </td>
                            <td style="vertical-align:middle;">
                                <div class="qtn-title">QUOTATION</div>
                                <div class="qtn-subtitle">Project Proposal &amp; Cost Estimate</div>
                            </td>
                        </tr>
                    </table>
                </td>
                <td style="width:46%; vertical-align:middle; text-align:right;">
                    <div class="qtn-num-card">
                        <table>
                            <tr>
                                <td style="vertical-align:middle; padding-right:7pt;">
                                    <span class="hash-box">#</span>
                                </td>
                                <td style="vertical-align:middle; padding-right:10pt;">
                                    <div style="font-size:7.2pt; color:#64748B;">Quotation No.</div>
                                    <div style="font-size:10pt; font-weight:bold; color:#0B1F3A;">{{ $quotation->quotation_number }}</div>
                                </td>
                                <td style="vertical-align:middle;">
                                    <span class="status-pill" style="background-color:{{ $statusColors['bg'] }}; color:{{ $statusColors['text'] }};">
                                        {{ strtoupper($quotation->status) }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- 3. Customer & Quotation Details Cards -->
    <table class="info-row">
        <tr>
            <td class="info-card" style="width:48.5%;">
                <div class="info-card-head">
                    <table>
                        <tr>
                            <td style="width:16pt; vertical-align:middle;"><img src="{{ $icons['user_white'] }}" alt="" style="width:11pt; height:11pt;"></td>
                            <td style="vertical-align:middle;">Prepared For / Bill To</td>
                        </tr>
                    </table>
                </div>
                <div class="info-card-body">
                    <div class="customer-title">{{ $primaryHeading }}</div>
                    <table>
                        @if($showAttn)
                            <tr class="meta-row">
                                <td class="meta-icon-cell"><img src="{{ $icons['tag_navy'] }}" alt="" style="width:10pt; height:10pt;"></td>
                                <td style="color:#334155;"><strong>Attn:</strong> {{ $contactName }}</td>
                            </tr>
                        @endif
                        @if(!empty($customer?->email))
                            <tr class="meta-row">
                                <td class="meta-icon-cell"><img src="{{ $icons['mail_navy'] }}" alt="" style="width:10pt; height:10pt;"></td>
                                <td style="color:#334155;">{{ $customer->email }}</td>
                            </tr>
                        @endif
                        @if(!empty($customer?->phone))
                            <tr class="meta-row">
                                <td class="meta-icon-cell"><img src="{{ $icons['phone_navy'] }}" alt="" style="width:10pt; height:10pt;"></td>
                                <td style="color:#334155;">{{ $customer->phone }}</td>
                            </tr>
                        @endif
                        @if($fullAddress !== '')
                            <tr class="meta-row">
                                <td class="meta-icon-cell"><img src="{{ $icons['pin_navy'] }}" alt="" style="width:10pt; height:10pt;"></td>
                                <td style="color:#334155;">{{ $fullAddress }}</td>
                            </tr>
                        @endif
                        @if(!empty($customer?->gstin))
                            <tr class="meta-row">
                                <td class="meta-icon-cell"><img src="{{ $icons['tag_navy'] }}" alt="" style="width:10pt; height:10pt;"></td>
                                <td style="color:#334155;"><strong>GSTIN:</strong> {{ $customer->gstin }}</td>
                            </tr>
                        @endif
                    </table>
                </div>
            </td>
            <td style="width:3%;"></td>
            <td class="info-card" style="width:48.5%;">
                <div class="info-card-head">
                    <table>
                        <tr>
                            <td style="width:16pt; vertical-align:middle;"><img src="{{ $icons['layers_white'] }}" alt="" style="width:11pt; height:11pt;"></td>
                            <td style="vertical-align:middle;">Quotation Details</td>
                        </tr>
                    </table>
                </div>
                <div class="info-card-body">
                    <table>
                        <tr class="meta-row">
                            <td class="meta-icon-cell"><img src="{{ $icons['tag_navy'] }}" alt="" style="width:10pt; height:10pt;"></td>
                            <td class="meta-label">Quotation Number</td>
                            <td class="meta-value">{{ $quotation->quotation_number }}</td>
                        </tr>
                        <tr class="meta-row">
                            <td class="meta-icon-cell"><img src="{{ $icons['cal_navy'] }}" alt="" style="width:10pt; height:10pt;"></td>
                            <td class="meta-label">Issue Date</td>
                            <td class="meta-value">{{ $issueDate }}</td>
                        </tr>
                        <tr class="meta-row">
                            <td class="meta-icon-cell"><img src="{{ $icons['cal_navy'] }}" alt="" style="width:10pt; height:10pt;"></td>
                            <td class="meta-label">Valid Until</td>
                            <td class="meta-value">{{ $validUntil }}</td>
                        </tr>
                        <tr class="meta-row">
                            <td class="meta-icon-cell"><img src="{{ $icons['tag_navy'] }}" alt="" style="width:10pt; height:10pt;"></td>
                            <td class="meta-label">Status</td>
                            <td class="meta-value">
                                <span class="status-pill" style="background-color:{{ $statusColors['bg'] }}; color:{{ $statusColors['text'] }};">
                                    {{ strtoupper($quotation->status) }}
                                </span>
                            </td>
                        </tr>
                        <tr class="meta-row">
                            <td class="meta-icon-cell"><img src="{{ $icons['coin_navy'] }}" alt="" style="width:10pt; height:10pt;"></td>
                            <td class="meta-label">Currency</td>
                            <td class="meta-value">{!! $currencyDisplay !!}</td>
                        </tr>
                        @if($quotation->project)
                            <tr class="meta-row">
                                <td class="meta-icon-cell"><img src="{{ $icons['tag_navy'] }}" alt="" style="width:10pt; height:10pt;"></td>
                                <td class="meta-label">Linked Project</td>
                                <td class="meta-value">{{ $quotation->project->project_code }} &mdash; {{ $quotation->project->title }}</td>
                            </tr>
                        @endif
                    </table>
                </div>
            </td>
        </tr>
    </table>

    <!-- 4. Project Scope -->
    <div class="scope-card">
        <table>
            <tr>
                <td style="width:30pt; vertical-align:middle;">
                    <img src="{{ $icons['target_orange'] }}" alt="" style="width:22pt; height:22pt;">
                </td>
                <td style="vertical-align:middle;">
                    <div class="scope-label">Proposal / Scope Title</div>
                    <div class="scope-title">{{ $quotation->title }}</div>
                </td>
            </tr>
        </table>
    </div>

    <!-- 5. Conditional Project Feature Highlights -->
    @if(count($featureHighlights) > 0)
        <table class="features-row">
            <tr>
                @foreach($featureHighlights as $feat)
                    <td style="padding-right:{{ !$loop->last ? '5pt' : '0' }}; width:{{ round(100 / count($featureHighlights), 2) }}%;">
                        <div class="feature-chip">{{ $feat }}</div>
                    </td>
                @endforeach
            </tr>
        </table>
    @endif

    <!-- 6. Line Items Table -->
    <table class="items-table">
        <thead>
            <tr>
                <th class="center" style="width:6%;">SL.</th>
                <th style="width:24%;">Item / Service</th>
                <th style="width:32%;">Description</th>
                <th class="num" style="width:8%;">Qty</th>
                <th class="num" style="width:15%;">Unit Price</th>
                <th class="num" style="width:15%;">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quotation->items as $index => $item)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td><strong style="color:#0B1F3A;">{{ $item->item_name }}</strong></td>
                    <td style="color:#475569;">{{ !empty($item->description) ? $item->description : '—' }}</td>
                    <td class="num">{{ number_format((float) $item->quantity, 2) }}</td>
                    <td class="num">{!! $formatMoney($item->unit_price) !!}</td>
                    <td class="num amount-cell">{!! $formatMoney($item->line_total) !!}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- 7. Financial Summary & Terms -->
    <div class="financial-wrap">
        <table>
            <tr>
                <td style="width:51%; vertical-align:top; padding-right:10pt;">
                    <div class="sub-card">
                        <div class="sub-card-head">
                            <table>
                                <tr>
                                    <td style="width:16pt; vertical-align:middle;"><img src="{{ $icons['coin_navy'] }}" alt="" style="width:11pt; height:11pt;"></td>
                                    <td style="vertical-align:middle;">Amount in Words</td>
                                </tr>
                            </table>
                        </div>
                        <div class="words-val">{{ $amountInWords }}.</div>
                    </div>

                    @if(!empty($quotation->customer_notes))
                        <div class="sub-card">
                            <div class="sub-card-head">Customer Notes</div>
                            <div style="font-size:8.2pt; color:#334155; white-space:pre-line;">{{ $quotation->customer_notes }}</div>
                        </div>
                    @endif

                    @if(count($termsLines) > 0 || $quotation->valid_until)
                        <div class="sub-card" style="margin-bottom:0;">
                            <div class="sub-card-head">
                                <table>
                                    <tr>
                                        <td style="width:16pt; vertical-align:middle;"><img src="{{ $icons['checklist_orange'] }}" alt="" style="width:11pt; height:11pt;"></td>
                                        <td style="vertical-align:middle;">Terms &amp; Conditions</td>
                                    </tr>
                                </table>
                            </div>
                            <table>
                                @foreach($termsLines as $tIdx => $tLine)
                                    <tr>
                                        <td style="width:16pt; padding:2pt 0; vertical-align:top;"><span class="term-num">{{ $tIdx + 1 }}</span></td>
                                        <td style="padding:2pt 0; font-size:8.2pt; color:#334155;">{{ $tLine }}</td>
                                    </tr>
                                @endforeach
                                @if($quotation->valid_until)
                                    <tr>
                                        <td style="width:16pt; padding:2pt 0; vertical-align:top;"><span class="term-num">{{ count($termsLines) + 1 }}</span></td>
                                        <td style="padding:2pt 0; font-size:8.2pt; color:#334155;"><strong>Validity:</strong> This quotation is valid until {{ $validUntil }}.</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    @endif
                </td>

                <td style="width:49%; vertical-align:top;">
                    <div class="totals-card">
                        <table>
                            <tr class="totals-row">
                                <td style="color:#64748B;">Subtotal</td>
                                <td align="right" style="font-weight:bold; color:#0B1F3A;">{!! $formatMoney($quotation->subtotal) !!}</td>
                            </tr>
                            @if((float) $quotation->discount_amount > 0)
                                <tr class="totals-row">
                                    <td style="color:#64748B;">
                                        Discount
                                        @if($quotation->discount_type === 'percentage')
                                            ({{ number_format((float) $quotation->discount_value, 2) }}%)
                                        @endif
                                    </td>
                                    <td align="right" style="font-weight:bold; color:#047857;">(-) {!! $formatMoney($quotation->discount_amount) !!}</td>
                                </tr>
                            @endif
                            <tr class="totals-row">
                                <td style="font-weight:bold; color:#0B1F3A;">Taxable Amount</td>
                                <td align="right" style="font-weight:bold; color:#0B1F3A;">{!! $formatMoney($taxableAmount) !!}</td>
                            </tr>
                            @if($quotation->tax_type === 'cgst_sgst')
                                @if((float) $quotation->cgst_amount > 0 || (float) $quotation->cgst_rate > 0)
                                    <tr class="totals-row">
                                        <td style="color:#64748B;">CGST ({{ number_format((float) $quotation->cgst_rate, 2) }}%)</td>
                                        <td align="right" style="font-weight:bold; color:#0B1F3A;">{!! $formatMoney($quotation->cgst_amount) !!}</td>
                                    </tr>
                                @endif
                                @if((float) $quotation->sgst_amount > 0 || (float) $quotation->sgst_rate > 0)
                                    <tr class="totals-row">
                                        <td style="color:#64748B;">SGST ({{ number_format((float) $quotation->sgst_rate, 2) }}%)</td>
                                        <td align="right" style="font-weight:bold; color:#0B1F3A;">{!! $formatMoney($quotation->sgst_amount) !!}</td>
                                    </tr>
                                @endif
                            @elseif($quotation->tax_type === 'igst' && ((float) $quotation->igst_amount > 0 || (float) $quotation->igst_rate > 0))
                                <tr class="totals-row">
                                    <td style="color:#64748B;">IGST ({{ number_format((float) $quotation->igst_rate, 2) }}%)</td>
                                    <td align="right" style="font-weight:bold; color:#0B1F3A;">{!! $formatMoney($quotation->igst_amount) !!}</td>
                                </tr>
                            @endif
                        </table>

                        <div class="grand-box">
                            <table>
                                <tr>
                                    <td style="font-size:11pt; font-weight:bold; color:#FFFFFF;">Grand Total</td>
                                    <td align="right" style="font-size:13.5pt; font-weight:bold; color:#FFFFFF;">{!! $formatMoney($quotation->grand_total) !!}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- 8. Acceptance & Authorization -->
    <div class="acceptance-card">
        <table>
            <tr>
                <td style="width:48%; vertical-align:top; padding-right:12pt;">
                    <table>
                        <tr>
                            <td style="width:16pt; vertical-align:middle;"><img src="{{ $icons['accept_orange'] }}" alt="" style="width:12pt; height:12pt;"></td>
                            <td style="font-size:9.5pt; font-weight:bold; color:#0B1F3A; vertical-align:middle;">Customer Acceptance</td>
                        </tr>
                    </table>
                    <div style="font-size:8.2pt; color:#64748B; margin-top:3pt;">We accept the scope, pricing, and terms stated above.</div>
                    <div class="sig-line">Authorized Signature</div>
                    <div class="sig-meta">Name &amp; Date: ___________________________</div>
                </td>
                <td style="width:4%;"></td>
                <td style="width:48%; vertical-align:top;">
                    <table>
                        <tr>
                            <td style="width:16pt; vertical-align:middle;"><img src="{{ $icons['award_orange'] }}" alt="" style="width:12pt; height:12pt;"></td>
                            <td style="font-size:9.5pt; font-weight:bold; color:#0B1F3A; vertical-align:middle;">For {{ $branding['company_name'] }}</td>
                        </tr>
                    </table>
                    <div style="font-size:8.2pt; color:#64748B; margin-top:3pt;">Issued electronically on {{ $issueDate }}.</div>
                    <div class="sig-line">Authorized Signatory</div>
                    <div class="sig-meta">{{ $branding['company_name'] }} &bull; Date: {{ $issueDate }}</div>
                </td>
            </tr>
        </table>
    </div>

    <script type="text/php">
        if (isset($pdf)) {
            $font = $fontMetrics->getFont("DejaVu Sans", "bold");
            $size = 7.5;
            $pageText = "Page {PAGE_NUM} of {PAGE_COUNT}";
            $y = $pdf->get_height() - 25;
            $x = $pdf->get_width() - 80;
            $pdf->page_text($x, $y, $pageText, $font, $size, [0.85, 0.90, 0.95]);
        }
    </script>
</body>
</html>
