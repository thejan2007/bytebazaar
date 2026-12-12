<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $order->order_number }}</title>
</head>
<body style="margin:0;padding:24px;background-color:#09060a;font-family:Arial,Helvetica,sans-serif;color:#f8fafc;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width:640px;margin:0 auto;background-color:#130b12;border:1px solid rgba(244,63,94,0.25);border-radius:16px;overflow:hidden;">
        <tr>
            <td style="padding:24px 28px;background-color:#190e18;border-bottom:1px solid rgba(255,255,255,0.08);">
                <table width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td>
                            <div style="font-size:22px;font-weight:800;color:#ffffff;">Byte<span style="color:#f43f5e;">Bazaar</span></div>
                            <div style="font-size:12px;color:#94a3b8;margin-top:4px;">Official Order Invoice</div>
                        </td>
                        <td align="right">
                            <div style="font-size:16px;font-weight:700;color:#ffffff;">{{ $order->order_number }}</div>
                            <div style="font-size:12px;color:#fda4af;margin-top:4px;">{{ strtoupper(str_replace('_', ' ', $order->payment_status)) }}</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td style="padding:24px 28px;">
                <p style="margin:0 0 16px;font-size:14px;color:#e2e8f0;">
                    Hi <strong>{{ $order->customer_name }}</strong>, thank you for your order with ByteBazaar. Here is your invoice summary:
                </p>

                <table width="100%" cellpadding="10" cellspacing="0" style="background-color:#09060a;border-radius:12px;border:1px solid rgba(255,255,255,0.08);font-size:13px;margin-bottom:20px;">
                    <tr>
                        <td style="color:#94a3b8;">Order Status:</td>
                        <td align="right" style="color:#ffffff;font-weight:700;">{{ $order->status }}</td>
                    </tr>
                    <tr>
                        <td style="color:#94a3b8;">Payment Method:</td>
                        <td align="right" style="color:#e2e8f0;">{{ $order->payment_method }}</td>
                    </tr>
                    @if ($order->payment_reference)
                    <tr>
                        <td style="color:#94a3b8;">Payment Reference:</td>
                        <td align="right" style="color:#fda4af;font-weight:700;">{{ $order->payment_reference }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td style="color:#94a3b8;">Delivery Address:</td>
                        <td align="right" style="color:#e2e8f0;">{{ $order->delivery_address }}</td>
                    </tr>
                    <tr>
                        <td style="color:#94a3b8;">Phone:</td>
                        <td align="right" style="color:#e2e8f0;">{{ $order->customer_phone }}</td>
                    </tr>
                </table>

                <div style="font-size:14px;font-weight:700;color:#ffffff;margin-bottom:10px;">Items</div>
                <table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse;font-size:13px;">
                    @foreach ($order->items as $item)
                    <tr style="border-bottom:1px solid rgba(255,255,255,0.08);">
                        <td width="64" style="vertical-align:middle;">
                            @if (!empty($productImages[$item->id]))
                                <img src="{{ $message->embed($productImages[$item->id]) }}"
                                     alt="{{ $item->product_name }}"
                                     width="56" height="56"
                                     style="width:56px;height:56px;object-fit:cover;border-radius:8px;display:block;border:1px solid rgba(255,255,255,0.12);">
                            @else
                                <div style="width:56px;height:56px;border-radius:8px;background-color:#190e18;color:#94a3b8;font-size:10px;line-height:56px;text-align:center;">
                                    No Img
                                </div>
                            @endif
                        </td>
                        <td style="vertical-align:middle;color:#f8fafc;">
                            <div style="font-weight:700;">{{ $item->product_name }}</div>
                            <div style="font-size:12px;color:#94a3b8;margin-top:2px;">
                                LKR {{ number_format((float) $item->unit_price, 2) }} &times; {{ $item->quantity }}
                            </div>
                        </td>
                        <td align="right" style="vertical-align:middle;font-weight:700;color:#fda4af;white-space:nowrap;">
                            LKR {{ number_format((float) $item->line_total, 2) }}
                        </td>
                    </tr>
                    @endforeach
                </table>

                <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:20px;padding-top:16px;border-top:1px solid rgba(255,255,255,0.12);">
                    <tr>
                        <td style="font-size:15px;font-weight:700;color:#e2e8f0;">Grand Total</td>
                        <td align="right" style="font-size:20px;font-weight:800;color:#f43f5e;">
                            LKR {{ number_format((float) $order->total_amount, 2) }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td style="padding:16px 28px;background-color:#09060a;border-top:1px solid rgba(255,255,255,0.06);font-size:11px;color:#64748b;text-align:center;">
                &copy; {{ date('Y') }} ByteBazaar. Thank you for shopping with us.
            </td>
        </tr>
    </table>
</body>
</html>