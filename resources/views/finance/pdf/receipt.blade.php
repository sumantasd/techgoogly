<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $receipt->receipt_number }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; color: #0B1F3A; font-size: 12px; margin: 24px; }
        .header { background: #0B1F3A; color: #fff; padding: 18px 24px; border-bottom: 4px solid #F4511E; }
        .header table { width: 100%; border-collapse: collapse; }
        .box { border: 1px solid #E8ECF3; background: #F5F6FC; padding: 18px; margin-top: 20px; }
        .box table { width: 100%; border-collapse: collapse; }
        .box td { padding: 6px 4px; font-size: 12px; border-bottom: 1px solid #E8ECF3; }
        .footer { margin-top: 28px; font-size: 10px; color: #64748B; }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td>
                    <div style="font-size:18px;font-weight:bold;">TECH GOOGLY</div>
                    <div style="font-size:10px;color:#CBD5E1;">Innovation For You &bull; info@techgoogly.com &bull; +91 6295710238</div>
                </td>
                <td align="right">
                    <div style="font-size:16px;font-weight:bold;color:#F4511E;">PAYMENT RECEIPT</div>
                    <div>{{ $receipt->receipt_number }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="box">
        <table>
            <tr><td><strong>Customer</strong></td><td align="right">{{ $receipt->customer->company_name ?: $receipt->customer->contact_name }}</td></tr>
            <tr><td><strong>Invoice Number</strong></td><td align="right">{{ $receipt->invoice->invoice_number }}</td></tr>
            <tr><td><strong>Payment Reference</strong></td><td align="right">{{ $receipt->payment->payment_reference }}</td></tr>
            <tr><td><strong>Payment Method</strong></td><td align="right">{{ strtoupper(str_replace('_', ' ', $receipt->payment_method)) }}</td></tr>
            <tr><td><strong>Payment Date</strong></td><td align="right">{{ $receipt->payment_date?->format('d M Y') }}</td></tr>
            <tr>
                <td><strong style="font-size:14px;">Amount Received</strong></td>
                <td align="right"><strong style="font-size:15px;color:#F4511E;">{{ $receipt->currency }} {{ number_format((float) $receipt->amount_received, 2) }}</strong></td>
            </tr>
        </table>
    </div>

    <div class="footer">
        This is a system-generated official payment receipt from Tech Googly.
    </div>
</body>
</html>
