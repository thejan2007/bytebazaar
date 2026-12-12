<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $order->order_number }} — ByteBazaar</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            color: #1e293b;
            font-size: 12px;
            line-height: 1.5;
            margin: 0;
            padding: 24px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #e11d48;
            padding-bottom: 14px;
            margin-bottom: 20px;
        }
        .brand {
            font-size: 22px;
            font-weight: bold;
            color: #0f172a;
        }
        .brand span {
            color: #e11d48;
        }
        .meta-grid {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .meta-grid td {
            width: 50%;
            vertical-align: top;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 12px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .items-table th {
            background: #0f172a;
            color: #ffffff;
            text-align: left;
            padding: 9px 10px;
            font-size: 11px;
        }
        .items-table td {
            border-bottom: 1px solid #e2e8f0;
            padding: 9px 10px;
        }
        .text-right {
            text-align: right;
        }
        .total-box {
            width: 100%;
            border-collapse: collapse;
        }
        .total-box td {
            padding: 6px 10px;
        }
        .grand-total {
            font-size: 15px;
            font-weight: bold;
            color: #e11d48;
            border-top: 2px solid #0f172a;
        }
        .footer {
            margin-top: 28px;
            font-size: 11px;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <div class="brand">Byte<span>Bazaar</span></div>
            <div>Official Order Invoice</div>
        </div>
        <div class="text-right">
            <strong>Invoice #:</strong> {{ $order->order_number }}<br>
            <strong>Date:</strong> {{ $order->created_at?->format('M d, Y h:i A') }}<br>
            <strong>Status:</strong> {{ $order->status }}
        </div>
    </div>

    <table class="meta-grid">
        <tr>
            <td>
                <strong>Customer Details</strong><br>
                {{ $order->customer_name }}<br>
                {{ $order->customer_phone }}<br>
                @if ($order->customer_email)
                    {{ $order->customer_email }}
                @endif
            </td>
            <td>
                <strong>Delivery &amp; Payment</strong><br>
                {{ $order->delivery_address }}<br>
                <strong>Method:</strong> {{ $order->payment_method }}<br>
                <strong>Payment Status:</strong> {{ strtoupper(str_replace('_', ' ', $order->payment_status)) }}
                @if ($order->payment_reference)
                    <br><strong>Ref:</strong> {{ $order->payment_reference }}
                @endif
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>Item</th>
                <th class="text-right">Unit Price</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td class="text-right">LKR {{ number_format((float) $item->unit_price, 2) }}</td>
                    <td class="text-right">{{ $item->quantity }}</td>
                    <td class="text-right">LKR {{ number_format((float) $item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="total-box">
        <tr>
            <td class="text-right grand-total">Grand Total: LKR {{ number_format((float) $order->total_amount, 2) }}</td>
        </tr>
    </table>

    <div class="footer">
        Thank you for shopping with ByteBazaar!
    </div>
</body>
</html>