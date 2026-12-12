<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Status Update — ByteBazaar</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #0b0910; color: #f8fafc; padding: 24px; margin: 0;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #15101d; border: 1px solid rgba(255,255,255,0.12); border-radius: 14px; padding: 24px;">
        <h2 style="margin: 0 0 8px 0; color: #ffffff; font-size: 22px;">
            Byte<span style="color: #f43f5e;">Bazaar</span> — Order Status Update
        </h2>
        <p style="margin: 0 0 18px 0; color: #cbd5e1; font-size: 14px;">
            Hi <strong>{{ $order->customer_name }}</strong>, your order status has been updated.
        </p>

        <div style="background-color: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 14px 16px; margin-bottom: 18px;">
            <p style="margin: 0 0 6px 0; font-size: 13px; color: #94a3b8;">
                Order Number: <strong style="color: #ffffff;">{{ $order->order_number }}</strong>
            </p>
            @if (!empty($previousStatus) && $previousStatus !== $order->status)
                <p style="margin: 0 0 6px 0; font-size: 13px; color: #94a3b8;">
                    Previous Status: <span style="color: #cbd5e1;">{{ $previousStatus }}</span>
                </p>
            @endif
            <p style="margin: 0; font-size: 15px; color: #fda4af;">
                Current Status: <strong>{{ $order->status }}</strong>
            </p>
        </div>

        <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse: collapse; font-size: 13px; margin-bottom: 16px;">
            <thead>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.12); color: #94a3b8; text-align: left;">
                    <th>Item</th>
                    <th style="text-align: center;">Qty</th>
                    <th style="text-align: right;">Total (LKR)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.07);">
                        <td style="color: #f1f5f9;">{{ $item->product_name }}</td>
                        <td style="text-align: center; color: #cbd5e1;">{{ $item->quantity }}</td>
                        <td style="text-align: right; color: #ffffff; font-weight: bold;">
                            {{ number_format($item->line_total, 2) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p style="margin: 0 0 18px 0; text-align: right; font-size: 15px; font-weight: bold; color: #fda4af;">
            Grand Total: LKR {{ number_format($order->total_amount, 2) }}
        </p>

        <p style="margin: 0 0 8px 0; font-size: 12px; color: #94a3b8;">
            Delivery Address: <span style="color: #e2e8f0;">{{ $order->delivery_address }}</span>
        </p>
        <p style="margin: 0; font-size: 12px; color: #64748b;">
            You can track your order anytime in the My Orders section on ByteBazaar.
        </p>
    </div>
</body>
</html>