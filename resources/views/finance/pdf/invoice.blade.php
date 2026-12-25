<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; color: #0B1F3A; font-size: 12px; margin: 24px; }
        .header { background: #0B1F3A; color: #fff; padding: 18px 24px; border-bottom: 4px solid #F4511E; }
        .header table { width: 100%; border-collapse: collapse; }
        .brand { font-size: 18px; font-weight: bold; letter-spacing: 1px; }
        .sub { font-size: 10px; color: #CBD5E1; }
        .meta { margin: 20px 0; width: 100%; border-collapse: collapse; }
        .meta td { vertical-align: top; width: 50%; }
        .items { width: 100%; border-collapse: collapse; margin-top: 14px; }
        .items th { background: #F5F6FC; color: #0B1F3A; text-align: left; padding: 8px; border-bottom: 2px solid #E8ECF3; font-size: 11px; }
        .items td { padding: 8px; border-bottom: 1px solid #E8ECF3; font-size: 11px; }
        .totals { width: 48%; margin-left: auto; margin-top: 16px; border-collapse: collapse; }
        .totals td { padding: 5px 8px; font-size: 11px; }
        .grand { background: #0B1F3A; color: #fff; font-weight: bold; font-size: 13px; }
        .footer { margin-top: 28px; border-top: 1px solid #E8ECF3; padding-top: 10px; font-size: 10px; color: #64748B; }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td>
                    <div class="brand">TECH GOOGLY</div>
                    <div class="sub">Innovation For You &bull; info@techgoogly.com &bull; +91 6295710238</div>
                </td>
                <td align="right">
                    <div style="font-size:16px;font-weight:bold;color:#F4511E;">TAX INVOICE</div>
                    <div style="font-size:12px;">{{ $invoice->invoice_number }}</div>
                </td>
            </tr>
        </table>
    </div>

    <table class="meta">
        <tr>
            <td>
                <strong>Bill To:</strong><br>
                {{ $invoice->billing_name ?: ($invoice->customer->company_name ?: $invoice->customer->contact_name) }}<br>
                @if($invoice->billing_address){{ $invoice->billing_address }}<br>@endif
                @if($invoice->billing_gstin)GSTIN: {{ $invoice->billing_gstin }}<br>@endif
                {{ $invoice->customer->email }}
            </td>
            <td align="right">
                <strong>Invoice Date:</strong> {{ $invoice->invoice_date?->format('d M Y') }}<br>
                <strong>Due Date:</strong> {{ $invoice->due_date?->format('d M Y') ?? 'On Receipt' }}<br>
                <strong>Payment Terms:</strong> {{ $invoice->payment_terms ?? 'Net 15 Days' }}<br>
                <strong>Status:</strong> {{ strtoupper(str_replace('_', ' ', $invoice->status)) }}
            </td>
        </tr>
    </table>

    <div style="font-size:14px;font-weight:bold;margin-bottom:6px;">{{ $invoice->title }}</div>

    <table class="items">
        <thead>
            <tr>
                <th>Item</th>
                <th align="right">Qty</th>
                <th align="right">Unit Price</th>
                <th align="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
                <tr>
                    <td>
                        <strong>{{ $item->item_name }}</strong>
                        @if($item->description)<br><span style="color:#64748B;">{{ $item->description }}</span>@endif
                    </td>
                    <td align="right">{{ number_format((float) $item->quantity, 2) }}</td>
                    <td align="right">{{ $invoice->currency }} {{ number_format((float) $item->unit_price, 2) }}</td>
                    <td align="right">{{ $invoice->currency }} {{ number_format((float) $item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr><td>Subtotal</td><td align="right">{{ $invoice->currency }} {{ number_format((float) $invoice->subtotal, 2) }}</td></tr>
        @if((float) $invoice->discount_amount > 0)
            <tr><td>Discount</td><td align="right">- {{ $invoice->currency }} {{ number_format((float) $invoice->discount_amount, 2) }}</td></tr>
        @endif
        @if((float) $invoice->cgst_amount > 0)
            <tr><td>CGST ({{ $invoice->cgst_rate }}%)</td><td align="right">{{ $invoice->currency }} {{ number_format((float) $invoice->cgst_amount, 2) }}</td></tr>
            <tr><td>SGST ({{ $invoice->sgst_rate }}%)</td><td align="right">{{ $invoice->currency }} {{ number_format((float) $invoice->sgst_amount, 2) }}</td></tr>
        @endif
        @if((float) $invoice->igst_amount > 0)
            <tr><td>IGST ({{ $invoice->igst_rate }}%)</td><td align="right">{{ $invoice->currency }} {{ number_format((float) $invoice->igst_amount, 2) }}</td></tr>
        @endif
        <tr class="grand"><td>Grand Total</td><td align="right">{{ $invoice->currency }} {{ number_format((float) $invoice->grand_total, 2) }}</td></tr>
        <tr><td>Amount Paid</td><td align="right">{{ $invoice->currency }} {{ number_format((float) $invoice->paid_amount, 2) }}</td></tr>
        <tr><td><strong>Balance Due</strong></td><td align="right"><strong>{{ $invoice->currency }} {{ number_format((float) $invoice->balance_due, 2) }}</strong></td></tr>
    </table>

    <div class="footer">
        Tech Googly &mdash; Innovation For You &bull; Ranaghat, West Bengal, India &bull; info@techgoogly.com
    </div>
</body>
</html>
