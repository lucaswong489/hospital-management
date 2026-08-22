<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Receipt {{ $billing->bill_number }}</title>
<style>
    body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #1f2937; margin: 0; padding: 20px; }
    .header { text-align: center; border-bottom: 2px solid #2563eb; padding-bottom: 12px; margin-bottom: 16px; }
    .header h1 { font-size: 18px; color: #2563eb; margin: 0 0 4px; }
    .header p { margin: 0; color: #6b7280; font-size: 11px; }

    table.meta { width: 100%; margin-bottom: 14px; }
    table.meta td { vertical-align: top; font-size: 11px; }
    table.meta .label { color: #9ca3af; font-size: 10px; text-transform: uppercase; }
    table.meta .value { font-weight: bold; }

    .patient-box { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 10px; margin-bottom: 14px; }
    .patient-box .label { color: #9ca3af; font-size: 10px; text-transform: uppercase; }
    .patient-box .name { font-weight: bold; font-size: 13px; }
    .patient-box .sub { color: #6b7280; }

    table.items { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
    table.items thead td { border-bottom: 1px solid #9ca3af; color: #6b7280; font-size: 10px; text-transform: uppercase; padding: 4px 0; }
    table.items tbody td { border-bottom: 1px dashed #e5e7eb; padding: 6px 0; }
    table.items .desc-main { font-weight: bold; }
    table.items .desc-sub { color: #9ca3af; font-size: 10px; }
    table.items .num { text-align: right; }
    table.items .center { text-align: center; }

    table.totals { width: 100%; margin-bottom: 14px; }
    table.totals td { padding: 3px 0; font-size: 12px; }
    table.totals .num { text-align: right; }
    table.totals .muted { color: #6b7280; }
    table.totals .discount { color: #dc2626; }
    table.totals .grand td { border-top: 2px solid #1f2937; padding-top: 8px; font-weight: bold; font-size: 14px; }
    table.totals .grand .num { color: #2563eb; }

    .payments { border-top: 1px solid #e5e7eb; padding-top: 10px; margin-bottom: 14px; }
    .payments .label { color: #9ca3af; font-size: 10px; text-transform: uppercase; margin-bottom: 6px; }
    table.payments-table { width: 100%; }
    table.payments-table td { padding: 3px 0; font-size: 11px; }
    table.payments-table .amt { text-align: right; color: #16a34a; font-weight: bold; }
    table.payments-table .method { color: #4b5563; }
    table.payments-table .date { color: #9ca3af; font-size: 10px; }

    .status { text-align: center; padding: 10px; border-radius: 6px; font-weight: bold; margin-bottom: 14px; }
    .status.paid { background: #dcfce7; color: #15803d; }
    .status.pending { background: #fef9c3; color: #a16207; }

    .footer { text-align: center; border-top: 1px solid #e5e7eb; padding-top: 10px; color: #9ca3af; font-size: 10px; }
</style>
</head>
<body>

    <div class="header">
        <h1>Hospital Management System</h1>
        <p>Official Receipt</p>
    </div>

    <table class="meta">
        <tr>
            <td style="width:50%;">
                <div class="label">Receipt No.</div>
                <div class="value" style="color:#2563eb;">{{ $billing->bill_number }}</div>
            </td>
            <td style="width:50%; text-align:right;">
                <div class="label">Date</div>
                <div class="value">{{ $billing->created_at->format('d M Y') }}</div>
            </td>
        </tr>
        @if($billing->payment_method)
        <tr>
            <td colspan="2">
                <div class="label" style="margin-top:6px;">Payment Method</div>
                <div class="value">{{ $billing->payment_method }}</div>
            </td>
        </tr>
        @endif
    </table>

    <div class="patient-box">
        <div class="label">Patient</div>
        <div class="name">{{ $billing->patient->full_name }}</div>
        <div class="sub">{{ $billing->patient->patient_id }} &middot; {{ $billing->patient->ic_number }}</div>
    </div>

    <table class="items">
        <thead>
            <tr>
                <td style="width:55%;">Description</td>
                <td class="center" style="width:15%;">Qty</td>
                <td class="num" style="width:30%;">Amount</td>
            </tr>
        </thead>
        <tbody>
            @foreach($billing->items as $item)
            <tr>
                <td>
                    <div class="desc-main">{{ $item->description }}</div>
                    <div class="desc-sub">{{ $item->type }} &middot; RM {{ number_format($item->unit_price, 2) }} each</div>
                </td>
                <td class="center">{{ $item->quantity }}</td>
                <td class="num">RM {{ number_format($item->subtotal, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td class="muted">Subtotal</td>
            <td class="num muted">RM {{ number_format($billing->total_amount, 2) }}</td>
        </tr>
        @if($billing->discount > 0)
        <tr class="discount">
            <td>Discount</td>
            <td class="num">- RM {{ number_format($billing->discount, 2) }}</td>
        </tr>
        @endif
        @if($billing->tax > 0)
        <tr>
            <td class="muted">Tax</td>
            <td class="num muted">RM {{ number_format($billing->tax, 2) }}</td>
        </tr>
        @endif
        <tr class="grand">
            <td>TOTAL</td>
            <td class="num">RM {{ number_format($billing->grand_total, 2) }}</td>
        </tr>
    </table>

    @if($billing->payments->count() > 0)
    <div class="payments">
        <div class="label">Payment Details</div>
        <table class="payments-table">
            @foreach($billing->payments as $payment)
            <tr>
                <td class="method">
                    {{ $payment->payment_method }}
                    @if($payment->reference_number) &middot; {{ $payment->reference_number }} @endif
                    <div class="date">{{ \Carbon\Carbon::parse($payment->paid_at)->format('d M Y, H:i') }}</div>
                </td>
                <td class="amt">RM {{ number_format($payment->amount_paid, 2) }}</td>
            </tr>
            @endforeach
        </table>
    </div>
    @endif

    <div class="status {{ $billing->status === 'Paid' ? 'paid' : 'pending' }}">
        {{ $billing->status === 'Paid' ? 'PAID IN FULL' : 'PAYMENT PENDING' }}
    </div>

    <div class="footer">
        <p>Thank you for your visit!</p>
        <p>Generated by HMS &middot; {{ $billing->createdBy->name }} &middot; {{ now()->format('d M Y, H:i') }}</p>
    </div>

</body>
</html>
