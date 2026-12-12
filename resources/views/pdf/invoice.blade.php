{{-- PDF invoice (Dompdf). DejaVu Sans supports Vietnamese diacritics. --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('pdf.invoice_title') }} {{ $order->code }}</title>
    <style>
        * { font-family: 'DejaVu Sans', sans-serif; }
        body { font-size: 11px; color: #0F172A; margin: 0; }
        .brand { font-size: 22px; font-weight: bold; color: #4F46E5; }
        .muted { color: #64748B; }
        .header td { vertical-align: top; }
        .title { font-size: 20px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; }
        .box { background: #F1F5F9; padding: 12px; }
        .label { font-size: 9px; text-transform: uppercase; color: #64748B; letter-spacing: .5px; }
        table { width: 100%; border-collapse: collapse; }
        .items th { text-align: left; font-size: 9px; text-transform: uppercase; color: #64748B; border-bottom: 1px solid #CBD5E1; padding: 8px 6px; }
        .items td { padding: 9px 6px; border-bottom: 1px solid #E2E8F0; }
        .right { text-align: right; }
        .totals td { padding: 5px 6px; }
        .grand td { font-size: 14px; font-weight: bold; border-top: 2px solid #0F172A; padding-top: 8px; }
        .paid { display: inline-block; border: 2px solid #10B981; color: #10B981; padding: 3px 10px; font-weight: bold; font-size: 12px; }
        .footer { margin-top: 40px; text-align: center; font-size: 10px; color: #64748B; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td>
                <div class="brand">EduVerse</div>
                <div class="muted">{{ __('pdf.platform_tagline') }}<br>support@eduverse.test · {{ config('app.url') }}</div>
            </td>
            <td class="right">
                <div class="title">{{ __('pdf.invoice_title') }}</div>
                <div>{{ __('pdf.number') }}: <strong>{{ $order->code }}</strong></div>
                <div style="margin-top: 6px;"><span class="paid">{{ __('pdf.paid') }}</span></div>
            </td>
        </tr>
    </table>

    <table style="margin-top: 24px;">
        <tr>
            <td class="box" style="width: 50%;">
                <div class="label">{{ __('pdf.customer') }}</div>
                <div style="margin-top: 4px; font-weight: bold;">{{ $order->user->name }}</div>
                <div class="muted">{{ $order->user->email }}</div>
            </td>
            <td class="box" style="width: 50%;">
                <div class="label">{{ __('pdf.payment') }}</div>
                <div style="margin-top: 4px;">{{ __('pdf.date') }}: {{ $order->paid_at?->format('H:i d/m/Y') }}</div>
                <div>{{ __('pdf.payment_method') }}: {{ $order->payment_method === 'free' ? __('pdf.free_coupon') : __('pdf.vnpay') }}</div>
                @if ($order->transaction_no)
                    <div>{{ __('pdf.transaction_number') }}: {{ $order->transaction_no }}@if ($order->bank_code) ({{ $order->bank_code }})@endif</div>
                @endif
            </td>
        </tr>
    </table>

    <table class="items" style="margin-top: 24px;">
        <thead>
            <tr>
                <th style="width: 24px;">#</th>
                <th>{{ __('pdf.course') }}</th>
                <th>{{ __('pdf.instructor') }}</th>
                <th class="right">{{ __('pdf.amount') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->course_title }}</td>
                    <td class="muted">{{ $item->instructor?->name }}</td>
                    <td class="right">{{ vnd($item->price) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals" style="margin-top: 12px; width: 45%; margin-left: 55%;">
        <tr><td class="muted">{{ __('pdf.subtotal') }}</td><td class="right">{{ vnd($order->subtotal) }}</td></tr>
        @if ($order->discount > 0)
            <tr><td class="muted">{{ __('pdf.discount') }} ({{ $order->coupon_code }})</td><td class="right">-{{ vnd($order->discount) }}</td></tr>
        @endif
        <tr class="grand"><td>{{ __('pdf.total') }}</td><td class="right">{{ vnd($order->total) }}</td></tr>
    </table>

    <div class="footer">{{ __('pdf.thank_you') }} {{ __('pdf.invoice_generated_at') }} {{ now()->format('H:i d/m/Y') }}.</div>
</body>
</html>
