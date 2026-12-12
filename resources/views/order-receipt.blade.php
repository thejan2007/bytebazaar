<!DOCTYPE html>
<html lang="en" data-theme="crimson">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order {{ $order->order_number }} — ByteBazaar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root,
        html[data-theme="crimson"] {
            --bg-main: #09060a;
            --bg-surface: #130b12;
            --bg-card: #190e18;
            --border-soft: rgba(244, 63, 94, 0.22);
            --accent: #f43f5e;
        }

        html[data-theme="electric"] {
            --bg-main: #050a14;
            --bg-surface: #0b1324;
            --bg-card: #0f1a30;
            --border-soft: rgba(56, 189, 248, 0.24);
            --accent: #38bdf8;
        }

        html[data-theme="emerald"] {
            --bg-main: #050d0a;
            --bg-surface: #0a1914;
            --bg-card: #0f221b;
            --border-soft: rgba(16, 185, 129, 0.24);
            --accent: #10b981;
        }

        body {
            background-color: var(--bg-main);
            color: #f8fafc;
        }

        .bb-surface {
            background-color: var(--bg-surface);
            border-color: var(--border-soft);
        }

        .bb-card {
            background-color: var(--bg-card);
            border-color: var(--border-soft);
        }

        .bb-accent-text {
            color: var(--accent);
        }

        .bb-btn-primary {
            background-color: var(--accent);
            color: #ffffff;
        }
    </style>
</head>

<body class="min-h-screen antialiased">
    <header class="border-b bb-surface/95 backdrop-blur sticky top-0 z-30">
        <div class="max-w-4xl mx-auto px-4 py-3.5 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-2xl font-extrabold text-white">
                Byte<span class="bb-accent-text">Bazaar</span>
            </a>
            <div class="flex items-center gap-4 text-xs sm:text-sm">
                <a href="{{ route('orders.index') }}" class="text-slate-300 hover:text-white">My Orders</a>
                <a href="{{ route('home') }}" class="text-slate-300 hover:text-white">Storefront</a>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-8">
        @if (session('success'))
        <div class="mb-6 rounded-xl border border-emerald-500/30 bg-emerald-500/15 px-4 py-3 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
        @endif

        <div class="rounded-2xl border bb-surface p-6 space-y-6">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-white/10 pb-5">
                <div>
                    <p class="text-xs uppercase tracking-wider text-slate-400">Order Receipt</p>
                    <h1 class="text-2xl font-extrabold text-white mt-0.5">{{ $order->order_number }}</h1>
                    <p class="text-xs text-slate-400 mt-1">Placed on {{ $order->created_at?->format('M d, Y h:i A') }}</p>
                </div>
                <div class="text-right space-y-1">
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-white/10 text-white">
                        {{ $order->status }}
                    </span>
                    <p class="text-xs text-slate-400">Payment: <strong class="text-slate-200">{{ strtoupper(str_replace('_', ' ', $order->payment_status)) }}</strong></p>
                    @if ($order->payment_reference)
                    <p class="text-xs text-slate-400">Ref: <span class="text-slate-200">{{ $order->payment_reference }}</span></p>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs text-slate-300 bg-black/30 rounded-xl p-4 border border-white/10">
                <div>
                    <p class="font-bold text-white mb-1">Customer Details</p>
                    <p>{{ $order->customer_name }}</p>
                    <p>{{ $order->customer_phone }}</p>
                    @if ($order->customer_email)
                    <p class="text-slate-400">{{ $order->customer_email }}</p>
                    @endif
                </div>
                <div>
                    <p class="font-bold text-white mb-1">Delivery &amp; Payment</p>
                    <p>{{ $order->delivery_address }}</p>
                    <p class="mt-1 text-slate-400">Method: <span class="text-slate-200">{{ $order->payment_method }}</span></p>
                </div>
            </div>

            <div class="space-y-3">
                <h2 class="text-sm font-bold text-white">Items Ordered</h2>
                @foreach ($order->items as $item)
                <div class="flex items-center justify-between rounded-xl border bb-card px-4 py-3 text-sm">
                    <div>
                        <p class="font-semibold text-white">{{ $item->product_name }}</p>
                        <p class="text-xs text-slate-400">LKR {{ number_format((float) $item->unit_price, 2) }} &times; {{ $item->quantity }}</p>
                    </div>
                    <p class="font-bold bb-accent-text">LKR {{ number_format((float) $item->line_total, 2) }}</p>
                </div>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-5">
                <div>
                    <span class="text-sm text-slate-300">Grand Total:</span>
                    <span class="ml-2 text-xl font-extrabold bb-accent-text">LKR {{ number_format((float) $order->total_amount, 2) }}</span>
                </div>

                <div class="flex items-center gap-3">
                    @if ($order->payment_status === 'awaiting_payment')
                    <a href="{{ route('payment.show', $order->order_number) }}" class="rounded-xl bb-btn-primary px-4 py-2.5 text-xs font-bold">
                        Complete Payment
                    </a>
                    @endif
                    <a href="{{ route('home') }}" class="rounded-xl border border-white/15 px-4 py-2.5 text-xs font-semibold text-slate-200 hover:text-white">
                        Continue Shopping
                    </a>
                    <a href="{{ route('orders.invoice', $order->order_number) }}"
                        class="rounded-xl border border-white/20 bg-white/5 px-4 py-2.5 text-xs font-semibold text-white hover:bg-white/10 transition">
                        Download PDF Invoice
                    </a>
                </div>
            </div>
        </div>
    </main>

    <script>
        (function() {
            const chosen = ['crimson', 'electric', 'emerald'].includes(localStorage.getItem('bytebazaar_theme')) ?
                localStorage.getItem('bytebazaar_theme') : 'crimson';
            document.documentElement.setAttribute('data-theme', chosen);
        })();
    </script>
</body>

</html>