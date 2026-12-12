<!DOCTYPE html>
<html lang="en" data-theme="crimson">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Orders — ByteBazaar Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root,
        html[data-theme="crimson"] {
            --bg-main: #09060a;
            --bg-surface: #130b12;
            --bg-card: #190e18;
            --border-soft: rgba(244, 63, 94, 0.28);
            --accent: #f43f5e;
            --accent-bright: #fb7185;
            --accent-soft: rgba(244, 63, 94, 0.14);
            --accent-text: #fda4af;
            --edge-glow: rgba(244, 63, 94, 0.22);
        }

        html[data-theme="electric"] {
            --bg-main: #050a14;
            --bg-surface: #0b1324;
            --bg-card: #0f1a30;
            --border-soft: rgba(56, 189, 248, 0.30);
            --accent: #38bdf8;
            --accent-bright: #7dd3fc;
            --accent-soft: rgba(56, 189, 248, 0.14);
            --accent-text: #7dd3fc;
            --edge-glow: rgba(56, 189, 248, 0.24);
        }

        html[data-theme="emerald"] {
            --bg-main: #050d0a;
            --bg-surface: #0a1914;
            --bg-card: #0f221b;
            --border-soft: rgba(16, 185, 129, 0.30);
            --accent: #10b981;
            --accent-bright: #34d399;
            --accent-soft: rgba(16, 185, 129, 0.14);
            --accent-text: #6ee7b7;
            --edge-glow: rgba(16, 185, 129, 0.24);
        }

        body {
            background-color: var(--bg-main);
            color: #f8fafc;
            transition: background-color 0.25s ease, color 0.25s ease;
            overflow-x: hidden;
        }

        .bb-surface {
            background-color: var(--bg-surface);
            border-color: var(--border-soft);
        }

        /* Crisp Kapila Penna Card Style */
        .bb-card {
            position: relative;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.035) 0%, transparent 42%), var(--bg-card);
            border: 1px solid var(--border-soft);
            box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.07), 0 8px 24px -10px rgba(0, 0, 0, 0.75);
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .bb-card:hover {
            transform: translateY(-2px);
            border-color: var(--accent);
            box-shadow:
                inset 0 1px 0 0 rgba(255, 255, 255, 0.14),
                0 0 0 1px var(--edge-glow),
                0 14px 28px -10px var(--edge-glow);
        }

        /* Sharp Corner Accent Brackets */
        .bb-frame {
            position: relative;
        }

        .bb-frame::before,
        .bb-frame::after {
            content: "";
            position: absolute;
            width: 12px;
            height: 12px;
            pointer-events: none;
            border-color: var(--accent-bright);
            opacity: 0.75;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        .bb-frame::before {
            top: -1px;
            left: -1px;
            border-top: 2px solid var(--accent-bright);
            border-left: 2px solid var(--accent-bright);
            border-top-left-radius: 12px;
        }

        .bb-frame::after {
            bottom: -1px;
            right: -1px;
            border-bottom: 2px solid var(--accent-bright);
            border-right: 2px solid var(--accent-bright);
            border-bottom-right-radius: 12px;
        }

        .bb-frame:hover::before,
        .bb-frame:hover::after {
            opacity: 1;
        }

        /* Crisp Live Rim Pulse on Stat Cards */
        @keyframes rimPulse {
            0%, 100% {
                box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.08), 0 0 0 0 var(--edge-glow);
            }
            50% {
                box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.16), 0 0 18px -4px var(--edge-glow);
            }
        }

        .stat-live-rim {
            animation: rimPulse 4.5s ease-in-out infinite;
        }

        .bb-accent-text {
            color: var(--accent);
        }

        .bb-accent-soft-text {
            color: var(--accent-text);
        }

        .bb-pill {
            background-color: var(--accent-soft);
            color: var(--accent-text);
            border: 1px solid var(--border-soft);
        }

        .bb-btn-primary {
            background-color: var(--accent);
            color: #ffffff;
        }

        .bb-btn-primary:hover {
            filter: brightness(1.1);
        }

        .theme-btn.active {
            background-color: var(--accent);
            color: #ffffff;
            border-color: var(--accent);
        }
    </style>
</head>
<body class="min-h-screen antialiased">

    <header class="border-b bb-surface/95 backdrop-blur sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('admin.index') }}" class="text-2xl font-extrabold tracking-tight text-white flex items-center gap-1">
                    <span>Byte</span><span class="bb-accent-text">Bazaar</span>
                    <span class="ml-2 text-xs uppercase tracking-wider px-2.5 py-0.5 rounded-full bb-pill">Admin</span>
                </a>
                <a href="{{ route('admin.index') }}" class="text-xs sm:text-sm text-slate-300 hover:text-white transition">
                    &larr; Products
                </a>
                <a href="{{ route('home') }}" class="text-xs sm:text-sm text-slate-300 hover:text-white transition">
                    Storefront &rarr;
                </a>
            </div>

            <div class="flex items-center gap-2">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                        class="px-3 py-1 rounded-full text-xs font-semibold border border-rose-500/30 bg-rose-500/15 text-rose-200 hover:bg-rose-500/25 cursor-pointer transition">
                        Logout
                    </button>
                </form>
                <button type="button" data-set-theme="crimson"
                    class="theme-btn px-3 py-1 rounded-full text-xs font-semibold border border-slate-700 text-slate-300 cursor-pointer transition">
                    Crimson
                </button>
                <button type="button" data-set-theme="electric"
                    class="theme-btn px-3 py-1 rounded-full text-xs font-semibold border border-slate-700 text-slate-300 cursor-pointer transition">
                    Electric Blue
                </button>
                <button type="button" data-set-theme="emerald"
                    class="theme-btn px-3 py-1 rounded-full text-xs font-semibold border border-slate-700 text-slate-300 cursor-pointer transition">
                    Emerald
                </button>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-8">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <div>
                <h1 class="text-2xl font-extrabold text-white tracking-tight">Customer Orders ({{ $orders->count() }})</h1>
                <p class="text-xs text-slate-400 mt-0.5">Manage customer deliveries, verify payments, and update fulfillment statuses.</p>
            </div>
        </div>

        {{-- Summary Stats Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="rounded-2xl bb-card bb-frame stat-live-rim p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Orders</p>
                <p class="text-2xl font-extrabold text-white mt-1.5">{{ $stats['total'] ?? $orders->count() }}</p>
            </div>

            <div class="rounded-2xl bb-card bb-frame stat-live-rim p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-300/90">Pending</p>
                <p class="text-2xl font-extrabold text-amber-300 mt-1.5">{{ $stats['pending'] ?? 0 }}</p>
            </div>

            <div class="rounded-2xl bb-card bb-frame stat-live-rim p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-sky-300/90">Confirmed &amp; Active</p>
                <p class="text-2xl font-extrabold text-sky-300 mt-1.5">{{ $stats['confirmed'] ?? 0 }}</p>
            </div>

            <div class="rounded-2xl bb-card bb-frame stat-live-rim p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Revenue (Excl. Cancelled)</p>
                <p class="text-2xl font-extrabold bb-accent-text mt-1.5">LKR {{ number_format($stats['revenue'] ?? 0, 2) }}</p>
            </div>
        </div>

        {{-- Status Filter Strip --}}
        @php
            $filterList = $statuses ?? ['Pending', 'Awaiting Payment', 'Verifying Payment', 'Confirmed', 'Shipped', 'Delivered', 'Cancelled'];
            $currentFilter = $statusFilter ?? 'All';
        @endphp
        <div class="flex flex-wrap items-center gap-2 mb-6">
            <a href="{{ route('admin.orders') }}"
               class="px-3.5 py-1.5 rounded-xl border text-xs font-semibold transition {{ $currentFilter === 'All' ? 'bb-btn-primary border-transparent shadow-sm' : 'bb-surface text-slate-200 hover:border-white/35' }}">
                All
            </a>
            @foreach ($filterList as $st)
                <a href="{{ route('admin.orders', ['status' => $st]) }}"
                   class="px-3.5 py-1.5 rounded-xl border text-xs font-semibold transition {{ $currentFilter === $st ? 'bb-btn-primary border-transparent shadow-sm' : 'bb-surface text-slate-200 hover:border-white/35' }}">
                    {{ $st }}
                </a>
            @endforeach
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-500/35 bg-emerald-500/15 px-4 py-3 text-sm text-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-rose-500/35 bg-rose-500/15 px-4 py-3 text-sm text-rose-200">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="space-y-5">
            @forelse ($orders as $order)
                @php
                    $badgeClasses = match ($order->status) {
                        'Confirmed' => 'bg-sky-500/15 text-sky-300 border-sky-500/35',
                        'Shipped' => 'bg-indigo-500/15 text-indigo-300 border-indigo-500/35',
                        'Delivered' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/35',
                        'Cancelled' => 'bg-rose-500/15 text-rose-300 border-rose-500/35',
                        'Verifying Payment' => 'bg-amber-500/15 text-amber-300 border-amber-500/35',
                        default => 'bg-amber-500/15 text-amber-300 border-amber-500/35',
                    };

                    $paymentStatus = $order->payment_status ?? 'cod_pending';
                    $payBadgeClasses = match ($paymentStatus) {
                        'paid' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/35',
                        'verification_pending' => 'bg-amber-500/15 text-amber-300 border-amber-500/35',
                        'awaiting_payment' => 'bg-sky-500/15 text-sky-300 border-sky-500/35',
                        default => 'bg-white/10 text-slate-200 border-white/20',
                    };
                @endphp

                <div class="rounded-2xl bb-card bb-frame p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4 pb-4 border-b border-white/10">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-base font-extrabold text-white tracking-wide">{{ $order->order_number }}</span>
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full border {{ $badgeClasses }}">
                                    {{ $order->status }}
                                </span>
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full border {{ $payBadgeClasses }}">
                                    {{ strtoupper(str_replace('_', ' ', $paymentStatus)) }}
                                </span>
                                <span class="text-xs px-2.5 py-0.5 rounded-md bg-white/5 text-slate-300 border border-white/10">
                                    {{ $order->payment_method }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-400 mt-1">
                                Placed on {{ $order->created_at->format('M d, Y \a\t h:i A') }}
                                @if (!empty($order->payment_reference))
                                    &bull; <span class="text-slate-300 font-medium">Ref: {{ $order->payment_reference }}</span>
                                @endif
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <div class="text-right mr-2">
                                <span class="block text-[11px] text-slate-400">Order Total</span>
                                <span class="text-lg font-extrabold bb-accent-text">
                                    LKR {{ number_format($order->total_amount, 2) }}
                                </span>
                            </div>

                            <form method="POST" action="{{ route('admin.orders.status', $order->id) }}" class="flex flex-wrap items-center gap-2">
                                @csrf
                                @method('PATCH')

                                <select name="payment_status" aria-label="Payment status"
                                    class="rounded-xl bg-black/50 border border-white/20 px-2.5 py-1.5 text-xs font-semibold text-white">
                                    @foreach (['awaiting_payment' => 'Awaiting Payment', 'cod_pending' => 'COD Pending', 'verification_pending' => 'Verifying', 'paid' => 'Paid'] as $pVal => $pLabel)
                                        <option value="{{ $pVal }}" {{ $paymentStatus === $pVal ? 'selected' : '' }}>
                                            {{ $pLabel }}
                                        </option>
                                    @endforeach
                                </select>

                                <select name="status" aria-label="Order status"
                                    class="rounded-xl bg-black/50 border border-white/20 px-3 py-1.5 text-xs font-semibold text-white">
                                    @foreach ($filterList as $statusOption)
                                        <option value="{{ $statusOption }}" {{ $order->status === $statusOption ? 'selected' : '' }}>
                                            {{ $statusOption }}
                                        </option>
                                    @endforeach
                                </select>

                                <button type="submit"
                                    class="rounded-xl bb-btn-primary px-3.5 py-1.5 text-xs font-bold cursor-pointer transition">
                                    Update
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 pt-4">
                        {{-- Customer & Delivery Info --}}
                        <div class="lg:col-span-5 rounded-xl bg-black/35 border border-white/10 p-4 text-xs space-y-1.5">
                            <p class="font-bold uppercase tracking-wider text-slate-400 mb-2">Delivery Details</p>
                            <p class="text-slate-200"><strong class="bb-accent-soft-text">Customer:</strong> {{ $order->customer_name }}</p>
                            @if (!empty($order->customer_email))
                                <p class="text-slate-200"><strong class="bb-accent-soft-text">Email:</strong> {{ $order->customer_email }}</p>
                            @endif
                            <p class="text-slate-200"><strong class="bb-accent-soft-text">Phone:</strong> {{ $order->customer_phone }}</p>
                            <p class="text-slate-200 leading-relaxed"><strong class="bb-accent-soft-text">Address:</strong> {{ $order->delivery_address }}</p>
                        </div>

                        {{-- Ordered Items --}}
                        <div class="lg:col-span-7 rounded-xl bg-black/35 border border-white/10 p-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Ordered Items</p>
                            <div class="divide-y divide-white/10 text-xs">
                                @foreach ($order->items as $item)
                                    <div class="py-2 flex items-center justify-between gap-3">
                                        <div>
                                            <span class="font-semibold text-white">{{ $item->product_name }}</span>
                                            <span class="text-slate-400 ml-2">&times; {{ $item->quantity }}</span>
                                        </div>
                                        <span class="font-bold text-slate-200">
                                            LKR {{ number_format($item->line_total, 2) }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl bb-card bb-frame p-10 text-center">
                    <p class="text-base font-semibold text-white">No orders found for this filter.</p>
                    <p class="text-xs text-slate-400 mt-1">Switch status filters or place a new order from the storefront.</p>
                </div>
            @endforelse
        </div>
    </main>

    <script>
        (function () {
            const storageKey = 'bytebazaar_theme';
            const buttons = document.querySelectorAll('[data-set-theme]');
            const validThemes = ['crimson', 'electric', 'emerald'];

            function applyTheme(theme) {
                const chosen = validThemes.includes(theme) ? theme : 'crimson';
                document.documentElement.setAttribute('data-theme', chosen);
                localStorage.setItem(storageKey, chosen);
                buttons.forEach((btn) => {
                    btn.classList.toggle('active', btn.getAttribute('data-set-theme') === chosen);
                });
            }

            buttons.forEach((btn) => {
                btn.addEventListener('click', () => applyTheme(btn.getAttribute('data-set-theme')));
            });

            applyTheme(localStorage.getItem(storageKey) || 'crimson');
        })();
    </script>
</body>
</html>