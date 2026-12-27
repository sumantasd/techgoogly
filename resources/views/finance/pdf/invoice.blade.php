<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->invoice_number }} — {{ $documentTitle }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 8mm 10mm 14mm 10mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: "DejaVu Sans", Arial, sans-serif;
            color: #172033;
            font-size: 8.3pt;
            line-height: 1.34;
            margin: 0;
            padding: 0;
            background: #FFFFFF;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .page-border {
            border: 1px solid #CBD5E1;
            border-radius: 6px;
            padding: 8px 10px 9px 10px;
        }
        /* 3-part Header */
        .header-table td {
            vertical-align: top;
        }
        .logo-img {
            max-height: 44px;
            max-width: 130px;
            width: auto;
        }
        .company-block {
            padding-left: 10px;
            border-left: 1px solid #E2E8F0;
        }
        .company-name {
            font-size: 12pt;
            font-weight: bold;
            color: #0B1F3A;
            margin-bottom: 1.5px;
        }
        .company-line {
            font-size: 7.6pt;
            color: #334155;
            margin-bottom: 1px;
        }
        .doc-banner {
            background: #0B1F3A;
            color: #FFFFFF;
            border-left: 5px solid #F4511E;
            padding: 5px 11px;
            text-align: right;
            border-radius: 4px 4px 0 0;
        }
        .doc-heading {
            font-size: 14.5pt;
            font-weight: bold;
            letter-spacing: 0.7px;
        }
        .inv-strip {
            background: #D6336C;
            color: #FFFFFF;
            font-size: 8.6pt;
            font-weight: bold;
            padding: 2.5px 11px;
            text-align: right;
            border-radius: 0 0 4px 4px;
        }
        .status-badge {
            display: inline-block;
            margin-top: 4px;
            padding: 1.5px 9px;
            border-radius: 10px;
            font-size: 7.2pt;
            font-weight: bold;
            text-transform: uppercase;
            border: 1.2px solid #D6336C;
            color: #D6336C;
            background: #FCEAF0;
        }
        .status-paid {
            border-color: #059669;
            color: #047857;
            background: #ECFDF5;
        }
        .status-partial {
            border-color: #D97706;
            color: #B45309;
            background: #FFFBEB;
        }
        .header-divider {
            height: 2px;
            background: #F4511E;
            border-bottom: 1px solid #D6336C;
            margin: 6px 0 7px 0;
        }
        /* 4 Info Cards */
        .cards-table {
            border-collapse: separate;
            border-spacing: 6px 0;
            margin: 0 -6px;
            width: 102%;
        }
        .info-card {
            width: 25%;
            background: #F3F4F6;
            border: 1px solid #E5E7EB;
            border-radius: 5px;
            padding: 5px 7px;
            vertical-align: middle;
        }
        .card-inner {
            width: 100%;
            border-collapse: collapse;
        }
        .card-icon-cell {
            width: 22px;
            min-width: 22px;
            vertical-align: middle;
            text-align: left;
            padding-right: 6px;
        }
        .card-text-cell {
            vertical-align: middle;
            padding-left: 2px;
        }
        .card-label {
            font-size: 6.9pt;
            color: #64748B;
            text-transform: uppercase;
            line-height: 1.15;
        }
        .card-value {
            font-size: 8.2pt;
            font-weight: bold;
            color: #0B1F3A;
            margin-top: 1.5px;
            line-height: 1.2;
        }
        .ref-strip {
            margin-top: 5px;
            font-size: 7.5pt;
            color: #475569;
            padding: 2.5px 7px;
            background: #F8FAFC;
            border: 1px solid #E5E7EB;
            border-radius: 4px;
        }
        /* Bill To / Ship To */
        .party-grid {
            margin-top: 6px;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin-left: -8px;
            margin-right: -8px;
            width: 102.5%;
        }
        .party-panel {
            width: 50%;
            border: 1px solid #CBD5E1;
            border-radius: 5px;
            vertical-align: top;
            padding: 0;
        }
        .party-head {
            background: #0B1F3A;
            color: #FFFFFF;
            font-size: 7.9pt;
            font-weight: bold;
            text-transform: uppercase;
            padding: 4px 8px;
            letter-spacing: 0.4px;
            border-radius: 4px 4px 0 0;
        }
        .party-body {
            padding: 5px 8px;
            font-size: 7.8pt;
            color: #172033;
            line-height: 1.32;
        }
        .party-name {
            font-weight: bold;
            color: #0B1F3A;
            font-size: 8.5pt;
            margin-bottom: 1.5px;
        }
        /* Subject Strip */
        .subject-strip {
            margin-top: 6px;
            background: #FCEAF0;
            border-left: 4px solid #F4511E;
            border-radius: 3px;
            padding: 4px 8px;
            font-size: 8pt;
            color: #172033;
        }
        /* Rounded Items Table Container */
        .items-wrapper {
            margin-top: 6px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            overflow: hidden;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
        }
        .items-table thead {
            display: table-header-group;
        }
        .items-table th {
            background: #D6336C;
            color: #FFFFFF;
            font-size: 7.8pt;
            font-weight: bold;
            padding: 5px 6px;
            border-right: 1px solid #E56B94;
        }
        .items-table th:first-child {
            border-top-left-radius: 7px;
        }
        .items-table th:last-child {
            border-right: none;
            border-top-right-radius: 7px;
        }
        .items-table td {
            padding: 5px 6px;
            font-size: 7.9pt;
            color: #172033;
            border-bottom: 1px solid #E2E8F0;
            border-right: 1px solid #F1F5F9;
            vertical-align: top;
            word-wrap: break-word;
        }
        .items-table td:last-child {
            border-right: none;
        }
        .items-table tr {
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .subtotal-row td {
            background: #F8FAFC;
            font-weight: bold;
            color: #0B1F3A;
            border-top: 1px solid #CBD5E1;
            border-bottom: none;
        }
        /* Lower Two Columns */
        .lower-table {
            margin-top: 7px;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .lower-table > tbody > tr > td {
            vertical-align: top;
        }
        .info-box {
            border: 1px solid #E2E8F0;
            border-radius: 5px;
            padding: 5px 8px;
            margin-bottom: 5px;
            background: #FFFFFF;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .box-heading {
            font-size: 7.6pt;
            font-weight: bold;
            color: #D6336C;
            text-transform: uppercase;
            margin-bottom: 2.5px;
        }
        .bank-head-table {
            width: auto;
            border-collapse: collapse;
            margin-bottom: 3px;
        }
        .bank-head-icon {
            width: 14px;
            padding: 0 9px 0 0;
            vertical-align: middle;
        }
        .bank-head-text {
            font-size: 7.6pt;
            font-weight: bold;
            color: #D6336C;
            text-transform: uppercase;
            vertical-align: middle;
            white-space: nowrap;
            padding: 0;
        }
        .summary-box {
            border: 1px solid #CBD5E1;
            border-radius: 5px;
            overflow: hidden;
            margin-bottom: 6px;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .summary-box td {
            padding: 3.5px 8px;
            font-size: 8pt;
            border-bottom: 1px solid #F1F5F9;
        }
        .sum-total td {
            background: #0B1F3A;
            color: #FFFFFF;
            font-weight: bold;
            font-size: 9pt;
            padding: 5px 8px;
            border-bottom: none;
        }
        .sum-balance td {
            background: #FCEAF0;
            color: #D6336C;
            font-weight: bold;
            font-size: 8.8pt;
            border-bottom: none;
        }
        .sig-card {
            border: 1px solid #CBD5E1;
            border-radius: 5px;
            padding: 6px 8px;
            text-align: center;
            background: #FFFFFF;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .sig-space {
            height: 40px;
            border-bottom: 1px solid #94A3B8;
            margin: 3px 12px 3px 12px;
        }
        .sig-img {
            max-height: 38px;
            max-width: 155px;
            width: auto;
        }
        .qr-img {
            width: 68px;
            height: 68px;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        /* Premium Corporate Footer */
        .footer-bar {
            position: fixed;
            bottom: -10.5mm;
            left: 0;
            right: 0;
            background: #0B1F3A;
            color: #FFFFFF;
            border-top: 3px solid #F4511E;
            padding: 5.5px 14px;
            font-size: 7.3pt;
            border-radius: 4px 4px 0 0;
        }
    </style>
</head>
<body>
@php
    $curr = strtoupper((string) ($invoice->currency ?: 'INR'));
    $currSym = $curr === 'INR' ? '₹' : '$';
    $customer = $invoice->customer;
    $taxableAmount = max(0.0, round((float) $invoice->subtotal - (float) $invoice->discount_amount, 2));

    if ($invoice->status === 'paid') {
        $payStatusLabel = 'PAID';
        $payStatusClass = 'status-paid';
    } elseif ($invoice->status === 'partially_paid' || ((float) $invoice->paid_amount > 0 && (float) $invoice->balance_due > 0)) {
        $payStatusLabel = 'PARTIALLY PAID';
        $payStatusClass = 'status-partial';
    } else {
        $payStatusLabel = 'UNPAID';
        $payStatusClass = '';
    }

    $iconDoc = 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D6336C" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>');
    $iconCal = 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D6336C" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>');
    $iconBank = 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#D6336C" stroke-width="2"><path d="M3 21h18M3 10h18M5 6l7-3 7 3M4 10v11M20 10v11M8 14v3M12 14v3M16 14v3"/></svg>');
@endphp

<div class="page-border">
    <!-- 3. Header Section -->
    <table class="header-table">
        <tr>
            <td style="width: 22%;">
                @if(!empty($branding['logo_data_uri']))
                    <img src="{{ $branding['logo_data_uri'] }}" alt="{{ $branding['company_name'] ?? 'Tech Googly' }}" class="logo-img">
                @endif
            </td>
            <td style="width: 48%;" class="company-block">
                <div class="company-name">Tech Googly</div>
                @if(!empty($branding['address']))
                    <div class="company-line">{{ $branding['address'] }}</div>
                @endif
                <div class="company-line">
                    @if(!empty($branding['phone'])) {{ $branding['phone'] }} @endif
                    @if(!empty($branding['phone']) && !empty($branding['email'])) &bull; @endif
                    @if(!empty($branding['email'])) {{ $branding['email'] }} @endif
                </div>
                @if(!empty($branding['website']))
                    <div class="company-line">{{ $branding['website'] }}</div>
                @endif
                @if(!empty($financeSettings['company_gstin']))
                    <div class="company-line"><strong>GSTIN:</strong> {{ $financeSettings['company_gstin'] }}</div>
                @endif
            </td>
            <td style="width: 30%; text-align: right;">
                <div class="doc-banner">
                    <div class="doc-heading">{{ $documentTitle }}</div>
                </div>
                <div class="inv-strip">{{ $invoice->invoice_number }}</div>
                <div><span class="status-badge {{ $payStatusClass }}">{{ $payStatusLabel }}</span></div>
            </td>
        </tr>
    </table>

    <div class="header-divider"></div>

    <!-- 4. Four Invoice Information Cards -->
    <table class="cards-table">
        <tr>
            <td class="info-card">
                <table class="card-inner"><tr>
                    <td class="card-icon-cell"><img src="{{ $iconDoc }}" width="15" height="15"></td>
                    <td class="card-text-cell"><div class="card-label">Invoice No.</div><div class="card-value">{{ $invoice->invoice_number }}</div></td>
                </tr></table>
            </td>
            <td class="info-card">
                <table class="card-inner"><tr>
                    <td class="card-icon-cell"><img src="{{ $iconCal }}" width="15" height="15"></td>
                    <td class="card-text-cell"><div class="card-label">Invoice Date</div><div class="card-value">{{ $invoice->invoice_date?->format('d M Y') ?? '—' }}</div></td>
                </tr></table>
            </td>
            <td class="info-card">
                <table class="card-inner"><tr>
                    <td class="card-icon-cell"><img src="{{ $iconDoc }}" width="15" height="15"></td>
                    <td class="card-text-cell"><div class="card-label">Payment Terms</div><div class="card-value">{{ $invoice->payment_terms ?: 'Net 15' }}</div></td>
                </tr></table>
            </td>
            <td class="info-card">
                <table class="card-inner"><tr>
                    <td class="card-icon-cell"><img src="{{ $iconCal }}" width="15" height="15"></td>
                    <td class="card-text-cell"><div class="card-label">Due Date</div><div class="card-value">{{ $invoice->due_date?->format('d M Y') ?? 'On Receipt' }}</div></td>
                </tr></table>
            </td>
        </tr>
    </table>

    @if($invoice->project || $invoice->projectMilestone || $invoice->quotation || $invoice->serviceRenewal)
        <div class="ref-strip">
            @if($invoice->project)<strong>Project:</strong> {{ $invoice->project->project_code }} &nbsp;&bull;&nbsp; @endif
            @if($invoice->projectMilestone)<strong>Milestone:</strong> {{ $invoice->projectMilestone->title }} &nbsp;&bull;&nbsp; @endif
            @if($invoice->quotation)<strong>Quotation:</strong> {{ $invoice->quotation->quotation_number }} &nbsp;&bull;&nbsp; @endif
            @if($invoice->serviceRenewal)<strong>Renewal:</strong> {{ $invoice->serviceRenewal->renewal_number }}@endif
        </div>
    @endif

    <!-- 5. Bill To / Ship To -->
    <table class="party-grid">
        <tr>
            <td class="party-panel">
                <div class="party-head">Bill To</div>
                <div class="party-body">
                    <div class="party-name">{{ $invoice->billing_name ?: ($customer?->company_name ?: $customer?->contact_name) }}</div>
                    @if($customer?->contact_name && $invoice->billing_name && $invoice->billing_name !== $customer->contact_name)
                        Attn: {{ $customer->contact_name }}<br>
                    @endif
                    @if($invoice->billing_address ?: $customer?->billing_address)
                        {{ $invoice->billing_address ?: $customer?->billing_address }}<br>
                    @endif
                    @if($customer?->city || $customer?->state || $customer?->country)
                        {{ collect([$customer?->city, $customer?->state, $customer?->country])->filter()->implode(', ') }}<br>
                    @endif
                    @if($customer?->phone) Phone: {{ $customer->phone }}<br> @endif
                    @if($customer?->email) Email: {{ $customer->email }}<br> @endif
                    @if($invoice->billing_gstin ?: $customer?->gstin)
                        <strong>GSTIN:</strong> {{ $invoice->billing_gstin ?: $customer?->gstin }}
                    @endif
                </div>
            </td>
            <td class="party-panel">
                <div class="party-head">Ship To</div>
                <div class="party-body">
                    @php $shipAddr = $customer?->shipping_address ?? null; @endphp
                    @if($shipAddr)
                        <div class="party-name">{{ $customer->company_name ?: $customer->contact_name }}</div>
                        {{ $shipAddr }}<br>
                    @elseif($invoice->billing_address ?: $customer?->billing_address)
                        {{ $invoice->billing_address ?: $customer?->billing_address }}<br>
                    @endif
                    @if($customer?->city || $customer?->state || $customer?->country)
                        {{ collect([$customer?->city, $customer?->state, $customer?->country])->filter()->implode(', ') }}<br>
                    @endif
                    @if($customer?->phone) Phone: {{ $customer->phone }}<br> @endif
                    @if($invoice->billing_gstin ?: $customer?->gstin)
                        <strong>GSTIN:</strong> {{ $invoice->billing_gstin ?: $customer?->gstin }}
                    @endif
                </div>
            </td>
        </tr>
    </table>

    <!-- 6. Subject / Project Reference -->
    <div class="subject-strip">
        <strong>Subject:</strong> {{ $invoice->title }}
        @if($invoice->project) &nbsp;|&nbsp; <strong>Project:</strong> {{ $invoice->project->title }} @endif
        @if($invoice->projectMilestone) &nbsp;|&nbsp; <strong>Milestone:</strong> {{ $invoice->projectMilestone->title }} @endif
        @if($invoice->serviceRenewal) &nbsp;|&nbsp; <strong>Service:</strong> {{ $invoice->serviceRenewal->service_name }} @endif
    </div>

    <!-- 7. Rounded Invoice Items Table -->
    <div class="items-wrapper">
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 6%;" class="text-center">#</th>
                    <th style="width: 50%; text-align: left;">Item &amp; Description</th>
                    <th style="width: 10%;" class="text-right">Qty</th>
                    <th style="width: 17%;" class="text-right">Rate ({{ $currSym }})</th>
                    <th style="width: 17%;" class="text-right">Amount ({{ $currSym }})</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $idx => $item)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>
                            <strong>{{ $item->item_name }}</strong>
                            @if($item->description)
                                <div style="color:#475569; font-size:7.6pt; margin-top:1px;">{{ $item->description }}</div>
                            @endif
                        </td>
                        <td class="text-right">{{ number_format((float) $item->quantity, 2) }}</td>
                        <td class="text-right">{{ $currSym }} {{ number_format((float) $item->unit_price, 2) }}</td>
                        <td class="text-right"><strong>{{ $currSym }} {{ number_format((float) $item->line_total, 2) }}</strong></td>
                    </tr>
                @endforeach
                <tr class="subtotal-row">
                    <td colspan="4" class="text-right">Sub Total</td>
                    <td class="text-right">{{ $currSym }} {{ number_format((float) $invoice->subtotal, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- 8. Lower Financial Section -->
    <table class="lower-table">
        <tr>
            <td style="width: 54%; padding-right: 10px;">
                <div class="info-box">
                    <div class="box-heading">Total In Words</div>
                    <div style="font-weight:bold; font-style:italic; color:#0B1F3A; font-size:8.1pt;">{{ $amountInWords }}</div>
                </div>

                @if(!empty($financeSettings['invoice_special_notes']) || $invoice->customer_notes)
                    <div class="info-box">
                        <div class="box-heading">Special Notes</div>
                        <div style="font-size:7.7pt; color:#334155;">
                            @if(!empty($financeSettings['invoice_special_notes']))
                                {!! nl2br(e($financeSettings['invoice_special_notes'])) !!}<br>
                            @endif
                            @if($invoice->customer_notes)
                                {{ $invoice->customer_notes }}
                            @endif
                        </div>
                    </div>
                @endif

                @if(!empty($financeSettings['bank_account_number']) || !empty($financeSettings['upi_id']))
                    <div class="info-box" style="margin-bottom:0;">
                        <table class="bank-head-table">
                            <tr>
                                <td class="bank-head-icon"><img src="{{ $iconBank }}" width="13" height="13"></td>
                                <td class="bank-head-text">Bank Details</td>
                            </tr>
                        </table>
                        <table style="font-size:7.6pt; color:#172033;">
                            @if(!empty($financeSettings['bank_account_name']))
                                <tr><td style="width:36%; color:#64748B;">Account Name</td><td>: <strong>{{ $financeSettings['bank_account_name'] }}</strong></td></tr>
                            @endif
                            @if(!empty($financeSettings['bank_account_number']))
                                <tr><td style="color:#64748B;">Account Number</td><td>: <strong>{{ $financeSettings['bank_account_number'] }}</strong></td></tr>
                            @endif
                            @if(!empty($financeSettings['bank_ifsc']))
                                <tr><td style="color:#64748B;">IFSC Code</td><td>: <strong>{{ $financeSettings['bank_ifsc'] }}</strong></td></tr>
                            @endif
                            @if(!empty($financeSettings['bank_name']))
                                <tr><td style="color:#64748B;">Bank Name</td><td>: <strong>{{ $financeSettings['bank_name'] }}</strong></td></tr>
                            @endif
                            @if(!empty($financeSettings['bank_branch']))
                                <tr><td style="color:#64748B;">Branch</td><td>: <strong>{{ $financeSettings['bank_branch'] }}</strong></td></tr>
                            @endif
                            @if(!empty($financeSettings['upi_id']))
                                <tr><td style="color:#64748B;">UPI ID</td><td>: <strong>{{ $financeSettings['upi_id'] }}</strong></td></tr>
                            @endif
                        </table>

                        @if($upiQrDataUri)
                            <table style="margin-top:5px; border-top:1px dashed #E2E8F0; padding-top:4px;">
                                <tr>
                                    <td style="width: 74px; vertical-align: middle;">
                                        <img src="{{ $upiQrDataUri }}" alt="UPI QR" class="qr-img">
                                    </td>
                                    <td style="vertical-align: middle; font-size:7.5pt; color:#334155; padding-left:6px;">
                                        <strong style="color:#0B1F3A;">Scan &amp; Pay via UPI</strong><br>
                                        Initiate payment via any UPI app (GPay, PhonePe, Paytm) or NEFT/IMPS.
                                    </td>
                                </tr>
                            </table>
                        @endif
                    </div>
                @endif
            </td>

            <td style="width: 46%;">
                <div class="summary-box">
                    <table>
                        <tr>
                            <td>Subtotal</td>
                            <td class="text-right">{{ $currSym }} {{ number_format((float) $invoice->subtotal, 2) }}</td>
                        </tr>
                        @if((float) $invoice->discount_amount > 0)
                            <tr>
                                <td style="color:#047857;">Discount</td>
                                <td class="text-right" style="color:#047857;">- {{ $currSym }} {{ number_format((float) $invoice->discount_amount, 2) }}</td>
                            </tr>
                        @endif
                        <tr>
                            <td>Taxable Amount</td>
                            <td class="text-right">{{ $currSym }} {{ number_format($taxableAmount, 2) }}</td>
                        </tr>
                        @if((float) $invoice->cgst_amount > 0 || (float) $invoice->sgst_amount > 0)
                            <tr>
                                <td>CGST ({{ number_format((float) $invoice->cgst_rate, 2) }}%)</td>
                                <td class="text-right">{{ $currSym }} {{ number_format((float) $invoice->cgst_amount, 2) }}</td>
                            </tr>
                            <tr>
                                <td>SGST ({{ number_format((float) $invoice->sgst_rate, 2) }}%)</td>
                                <td class="text-right">{{ $currSym }} {{ number_format((float) $invoice->sgst_amount, 2) }}</td>
                            </tr>
                        @endif
                        @if((float) $invoice->igst_amount > 0)
                            <tr>
                                <td>IGST ({{ number_format((float) $invoice->igst_rate, 2) }}%)</td>
                                <td class="text-right">{{ $currSym }} {{ number_format((float) $invoice->igst_amount, 2) }}</td>
                            </tr>
                        @endif
                        <tr class="sum-total">
                            <td>Total ({{ $curr }})</td>
                            <td class="text-right">{{ $currSym }} {{ number_format((float) $invoice->grand_total, 2) }}</td>
                        </tr>
                        @if((float) $invoice->paid_amount > 0)
                            <tr>
                                <td style="color:#047857; font-weight:bold;">Amount Paid</td>
                                <td class="text-right" style="color:#047857; font-weight:bold;">{{ $currSym }} {{ number_format((float) $invoice->paid_amount, 2) }}</td>
                            </tr>
                        @endif
                        <tr class="sum-balance">
                            <td>Balance Due</td>
                            <td class="text-right">{{ $currSym }} {{ number_format((float) $invoice->balance_due, 2) }}</td>
                        </tr>
                    </table>
                </div>

                @if($latestPayment)
                    <div class="info-box">
                        <div class="box-heading">Payment Details</div>
                        <div style="font-size:7.6pt; color:#334155;">
                            <strong>Method:</strong> {{ strtoupper(str_replace('_', ' ', (string) $latestPayment->payment_method)) }}
                            @if($latestPayment->gateway_code) ({{ strtoupper($latestPayment->gateway_code) }}) @endif<br>
                            @if($latestPayment->gateway_payment_id ?: $latestPayment->transaction_reference)
                                <strong>Ref ID:</strong> {{ $latestPayment->gateway_payment_id ?: $latestPayment->transaction_reference }}<br>
                            @endif
                            <strong>Date:</strong> {{ $latestPayment->payment_date?->format('d M Y') ?? '—' }}
                            @if($latestPayment->receipt) &bull; <strong>Receipt:</strong> {{ $latestPayment->receipt->receipt_number }} @endif
                        </div>
                    </div>
                @endif

                <div class="sig-card">
                    <div style="font-size:8pt; font-weight:bold; color:#0B1F3A;">For {{ $branding['company_name'] ?? 'TECH GOOGLY' }}</div>
                    <div class="sig-space">
                        @if($signatureDataUri)
                            <img src="{{ $signatureDataUri }}" alt="Authorized Signature" class="sig-img">
                        @endif
                    </div>
                    <div style="font-size:7.8pt; font-weight:bold; color:#334155;">Authorized Signatory</div>
                </div>
            </td>
        </tr>
    </table>
</div>

<!-- 9. Premium Dark Navy & Orange Footer -->
<div class="footer-bar">
    <table>
        <tr>
            <td style="width: 80%; color:#E2E8F0;">
                @if(!empty($financeSettings['invoice_footer_disclaimer']))
                    {{ $financeSettings['invoice_footer_disclaimer'] }}
                @elseif($invoice->status === 'draft')
                    Computer-generated Proforma Invoice. Not valid for GST tax credit.
                @elseif($isTaxInvoice)
                    Computer-generated Tax Invoice issued by {{ $branding['company_name'] ?? 'Tech Googly' }}.
                @else
                    Computer-generated commercial invoice issued by {{ $branding['company_name'] ?? 'Tech Googly' }}.
                @endif
                &nbsp;<span style="color:#F4511E;">&bull;</span>&nbsp; <strong style="color:#FFFFFF;">{{ $branding['website'] ?? 'www.techgoogly.com' }}</strong>
            </td>
            <td style="width: 20%; text-align: right;">&nbsp;</td>
        </tr>
    </table>
</div>

<script type="text/php">
    if (isset($pdf)) {
        $font = $fontMetrics->get_font("DejaVu Sans", "bold");
        $pdf->page_text(500, 816, "Page {PAGE_NUM} of {PAGE_COUNT}", $font, 7.3, [1, 1, 1]);
    }
</script>
</body>
</html>
