<!DOCTYPE html>
<html lang="en" data-theme="crimson">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders &amp; Live Tracking — ByteBazaar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root,
        html[data-theme="crimson"] {
            --bg-main: #09060a;
            --bg-surface: #130b12;
            --bg-card: #190e18;
            --border-soft: rgba(244, 63, 94, 0.26);
            --accent: #f43f5e;
            --accent-secondary: #fb7185;
            --accent-soft: rgba(244, 63, 94, 0.14);
            --accent-text: #fda4af;
            --glow: rgba(244, 63, 94, 0.25);
        }

        html[data-theme="electric"] {
            --bg-main: #050a14;
            --bg-surface: #0b1324;
            --bg-card: #0f1a30;
            --border-soft: rgba(56, 189, 248, 0.28);
            --accent: #38bdf8;
            --accent-secondary: #818cf8;
            --accent-soft: rgba(56, 189, 248, 0.14);
            --accent-text: #7dd3fc;
            --glow: rgba(56, 189, 248, 0.25);
        }

        html[data-theme="emerald"] {
            --bg-main: #050d0a;
            --bg-surface: #0a1914;
            --bg-card: #0f221b;
            --border-soft: rgba(16, 185, 129, 0.28);
            --accent: #10b981;
            --accent-secondary: #2dd4bf;
            --accent-soft: rgba(16, 185, 129, 0.14);
            --accent-text: #6ee7b7;
            --glow: rgba(16, 185, 129, 0.25);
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

        .bb-card {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.03) 0%, transparent 45%), var(--bg-card);
            border: 1px solid var(--border-soft);
            box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.06), 0 12px 30px -14px rgba(0, 0, 0, 0.75);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .bb-card:hover {
            border-color: var(--accent);
            box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.1), 0 16px 34px -14px var(--glow);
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
            filter: brightness(1.08);
        }

        .bb-progress-fill {
            background: linear-gradient(90deg, var(--accent), var(--accent-secondary));
        }

        .theme-btn.active {
            background-color: var(--accent);
            color: #ffffff;
            border-color: var(--accent);
        }

        .filter-tab.active-tab {
            background-color: var(--accent);
            color: #ffffff;
            border-color: var(--accent);
        }
    </style>
</head>

<body class="min-h-screen antialiased flex flex-col">
    @php
        $cartCount = array_sum(session('cart', []));
        $steps = [
            ['label' => 'Pending', 'sub' => 'Order received'],
            ['label' => 'Confirmed', 'sub' => 'Verified & queued'],
            ['label' => 'Processing', 'sub' => 'Packing hardware'],
            ['label' => 'Shipped', 'sub' => 'Out for delivery'],
            ['label' => 'Delivered', 'sub' => 'Received by buyer'],
        ];
        $totalOrdersCount = $orders->count();
        $activeShippedCount = $orders->where('status', 'Shipped')->count();
        $deliveredCount = $orders->where('status', 'Delivered')->count();
        $totalSpent = $orders->where('status', '!=', 'Cancelled')->sum('total_amount');
        $lookup = $lookupCode ?? '';

        $resolveOrderImage = function (?string $path): ?string {
            if (!$path) {
                return null;
            }
            if (
                str_starts_with($path, 'data:image/') ||
                str_starts_with($path, 'http://') ||
                str_starts_with($path, 'https://')
            ) {
                return $path;
            }
            $cleanPath = ltrim(preg_replace('#^public/#', '', $path), '/');
            $withoutProductsPrefix = preg_replace('#^products/#', '', $cleanPath);

            $candidates = [
                $cleanPath,
                'images/' . $cleanPath,
                'images/' . $withoutProductsPrefix,
                'images/products/' . $withoutProductsPrefix,
                'storage/' . $cleanPath,
                'storage/products/' . $withoutProductsPrefix,
            ];

            foreach ($candidates as $rel) {
                if (file_exists(public_path($rel))) {
                    return asset($rel);
                }
            }

            return null;
        };
    @endphp

    <header class="border-b bb-surface/95 backdrop-blur sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-5">
                <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight text-white flex items-center gap-1">
                    <span>Byte</span><span class="bb-accent-text">Bazaar</span>
                </a>
                <a href="{{ route('home') }}" class="text-xs sm:text-sm text-slate-300 hover:text-white transition">
                    &larr; Back to Store
                </a>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('cart.index') }}"
                    class="px-3.5 py-1.5 rounded-full text-xs font-semibold bb-pill hover:brightness-110 transition">
                    Cart ({{ $cartCount }})
                </a>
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

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-8 space-y-6">
        <section class="rounded-2xl border bb-surface p-6 space-y-5">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <span class="inline-block text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bb-pill mb-2">
                        Order Dispatch &amp; Live Status
                    </span>
                    <h1 class="text-2xl md:text-3xl font-extrabold text-white tracking-tight">
                        My Orders &amp; Live Tracking
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-400 mt-1">
                        View your ordered gear, real-time shipment milestones, and estimated arrival dates.
                    </p>
                </div>

                <form method="GET" action="{{ route('orders.index') }}" class="flex gap-2 w-full md:w-auto">
                    <input type="text" name="order_number" value="{{ $lookup }}"
                        placeholder="Search Order ID (e.g. BB-...)"
                        class="flex-1 md:w-64 rounded-xl bg-black/50 border border-white/15 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-white/40">
                    <button type="submit"
                        class="rounded-xl bb-btn-primary px-4 py-2.5 text-xs font-bold cursor-pointer transition">
                        Track
                    </button>
                    @if ($lookup !== '')
                        <a href="{{ route('orders.index') }}"
                            class="rounded-xl border border-white/15 bg-black/35 px-3 py-2.5 text-xs font-semibold text-slate-300 hover:text-white flex items-center">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 pt-2 border-t border-white/10">
                <div class="rounded-xl bg-black/35 border border-white/10 px-4 py-3">
                    <div class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Total Orders</div>
                    <div class="text-lg font-extrabold text-white mt-0.5">{{ $totalOrdersCount }}</div>
                </div>
                <div class="rounded-xl bg-black/35 border border-white/10 px-4 py-3">
                    <div class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">In Transit (Shipped)</div>
                    <div class="text-lg font-extrabold text-sky-300 mt-0.5">{{ $activeShippedCount }}</div>
                </div>
                <div class="rounded-xl bg-black/35 border border-white/10 px-4 py-3">
                    <div class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Delivered</div>
                    <div class="text-lg font-extrabold text-emerald-300 mt-0.5">{{ $deliveredCount }}</div>
                </div>
                <div class="rounded-xl bg-black/35 border border-white/10 px-4 py-3">
                    <div class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Total Value</div>
                    <div class="text-base sm:text-lg font-extrabold bb-accent-text mt-0.5">
                        LKR {{ number_format((float) $totalSpent, 2) }}
                    </div>
                </div>
            </div>

            @if ($orders->isNotEmpty())
                <div class="flex flex-wrap items-center gap-2 pt-1" id="order-filter-bar">
                    <button type="button" data-filter-status="all"
                        class="filter-tab active-tab px-3.5 py-1.5 rounded-xl border border-white/15 text-xs font-bold cursor-pointer transition">
                        All ({{ $totalOrdersCount }})
                    </button>
                    <button type="button" data-filter-status="shipped"
                        class="filter-tab px-3.5 py-1.5 rounded-xl border border-white/15 bg-black/35 text-xs font-semibold text-slate-200 hover:border-white/35 cursor-pointer transition">
                        Shipped / In Transit
                    </button>
                    <button type="button" data-filter-status="active"
                        class="filter-tab px-3.5 py-1.5 rounded-xl border border-white/15 bg-black/35 text-xs font-semibold text-slate-200 hover:border-white/35 cursor-pointer transition">
                        In Progress
                    </button>
                    <button type="button" data-filter-status="delivered"
                        class="filter-tab px-3.5 py-1.5 rounded-xl border border-white/15 bg-black/35 text-xs font-semibold text-slate-200 hover:border-white/35 cursor-pointer transition">
                        Delivered
                    </button>
                </div>
            @endif
        </section>

        <div id="orders-list" class="space-y-6">
            @forelse ($orders as $order)
                @php
                    $status = (string) ($order->status ?? 'Pending');
                    $isCancelled = $status === 'Cancelled';
                    $isDelivered = $status === 'Delivered';
                    $isShipped = $status === 'Shipped';

                    $createdAt = $order->created_at ?? now();
                    $updatedAt = $order->updated_at ?? $createdAt;

                    $normalizedStep = match ($status) {
                        'Awaiting Payment', 'Verifying Payment', 'Pending' => 'Pending',
                        'Confirmed' => 'Confirmed',
                        'Processing' => 'Processing',
                        'Shipped' => 'Shipped',
                        'Delivered' => 'Delivered',
                        default => 'Pending',
                    };

                    $stepLabelsOnly = array_column($steps, 'label');
                    $currentStepIndex = array_search($normalizedStep, $stepLabelsOnly, true);
                    $currentStepIndex = $currentStepIndex === false ? 0 : $currentStepIndex;
                    $progressPercent = (int) round((($currentStepIndex + 1) / count($steps)) * 100);

                    $filterCategory = match (true) {
                        $isDelivered => 'delivered',
                        $isShipped => 'shipped',
                        default => 'active',
                    };

                    $etaText = match (true) {
                        $isCancelled => 'Order Cancelled',
                        $isDelivered => 'Delivered on ' . $updatedAt->format('M d, Y'),
                        $isShipped => 'Arriving in 1–2 business days (Est. ' . $createdAt->copy()->addDays(3)->format('M d, Y') . ')',
                        default => 'Estimated Delivery: ' . $createdAt->copy()->addDays(3)->format('M d, Y') . ' – ' . $createdAt->copy()->addDays(5)->format('M d, Y'),
                    };

                    $statusHeadline = match (true) {
                        $isCancelled => 'Order Cancelled',
                        $isDelivered => 'Delivered Successfully',
                        $isShipped => 'Shipped — On the Way to You',
                        $status === 'Processing' => 'Order Being Packed & Prepared',
                        $status === 'Confirmed' => 'Order Confirmed by Store',
                        default => 'Order Placed — Awaiting Confirmation',
                    };

                    $statusDescription = match (true) {
                        $isCancelled => 'This order was cancelled. Reach out if you have any questions.',
                        $isDelivered => 'Your package has been marked as delivered.',
                        $isShipped => 'Your items have been dispatched and are in transit to your delivery address.',
                        $status === 'Processing' => 'Our team is preparing and testing your items for dispatch.',
                        $status === 'Confirmed' => 'Your order is confirmed and scheduled for packing.',
                        default => 'We have received your order and will update you as it moves forward.',
                    };
                @endphp

                <article class="order-card rounded-2xl bb-card p-6 space-y-6" data-order-group="{{ $filterCategory }}">
                    <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4 border-b border-white/10 pb-5">
                        <div class="space-y-2">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="text-lg font-extrabold text-white tracking-tight">{{ $order->order_number }}</span>

                                <span class="px-3 py-0.5 rounded-full text-xs font-bold
                                    {{ $isCancelled ? 'bg-rose-500/20 text-rose-300 border border-rose-500/30' : ($isDelivered ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : ($isShipped ? 'bg-sky-500/20 text-sky-300 border border-sky-400/30' : 'bg-amber-500/15 text-amber-300 border border-amber-400/30')) }}">
                                    {{ $status }}
                                </span>

                                @if ($isShipped)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-500/10 text-sky-200 border border-sky-400/25">
                                        <span class="w-1.5 h-1.5 rounded-full bg-sky-400 animate-ping"></span>
                                        In Transit
                                    </span>
                                @endif
                            </div>

                            <div class="text-xs text-slate-400 flex flex-wrap items-center gap-x-2 gap-y-1">
                                <span>Placed {{ $createdAt->format('M d, Y • h:i A') }}</span>
                                <span>&bull;</span>
                                <span>{{ $order->payment_method }}</span>
                                <span>&bull;</span>
                                <span>Updated {{ $updatedAt->diffForHumans() }}</span>
                            </div>

                            <div class="rounded-xl bg-black/40 border border-white/10 p-3.5 mt-2">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <div>
                                        <p class="text-sm font-bold text-white">{{ $statusHeadline }}</p>
                                        <p class="text-xs text-slate-300/90 mt-0.5">{{ $statusDescription }}</p>
                                    </div>
                                    <div class="sm:text-right shrink-0">
                                        <span class="inline-block text-xs font-bold px-3 py-1 rounded-lg bb-pill">
                                            {{ $etaText }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex lg:flex-col items-center lg:items-end justify-between gap-3 shrink-0">
                            <div class="lg:text-right">
                                <div class="text-xl font-extrabold bb-accent-text">
                                    LKR {{ number_format((float) $order->total_amount, 2) }}
                                </div>
                                <div class="text-xs text-slate-400 mt-0.5">
                                    Payment: <span class="text-slate-200 font-medium capitalize">{{ str_replace('_', ' ', (string) $order->payment_status) }}</span>
                                </div>
                                @if (!empty($order->payment_reference))
                                    <div class="text-[11px] text-slate-400 mt-0.5">
                                        Ref: <span class="text-slate-300 font-mono">{{ $order->payment_reference }}</span>
                                    </div>
                                @endif
                            </div>

                            <a href="{{ route('orders.receipt', $order->order_number) }}"
                                class="px-4 py-2 rounded-xl border border-white/15 bg-white/5 hover:bg-white/15 text-xs font-bold text-white transition">
                                View Receipt &rarr;
                            </a>
                        </div>
                    </div>

                    @if (!$isCancelled)
                        <div class="space-y-3">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold uppercase tracking-wider text-slate-400">Shipment Progress</span>
                                <span class="font-bold bb-accent-soft-text">{{ $progressPercent }}% Complete</span>
                            </div>

                            <div class="w-full h-2 rounded-full bg-black/50 border border-white/10 overflow-hidden">
                                <div class="h-full bb-progress-fill rounded-full transition-all duration-500"
                                    data-progress="{{ $progressPercent }}"></div>
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5 pt-1">
                                @foreach ($steps as $idx => $step)
                                    @php
                                        $completed = $idx < $currentStepIndex || $isDelivered;
                                        $isCurrent = $idx === $currentStepIndex && !$isDelivered;
                                        $reached = $idx <= $currentStepIndex;
                                    @endphp
                                    <div class="rounded-xl border px-3 py-2.5 transition
                                        {{ $isCurrent ? 'border-white/40 bg-white/10 ring-1 ring-white/20' : ($reached ? 'border-white/20 bg-white/[0.06]' : 'border-white/10 bg-black/30 opacity-60') }}">
                                        <div class="flex items-center justify-between gap-1 text-xs font-bold
                                            {{ $reached ? 'text-white' : 'text-slate-400' }}">
                                            <span>{{ $idx + 1 }}. {{ $step['label'] }}</span>
                                            @if ($completed)
                                                <span class="text-emerald-400 text-[11px]">&#10003;</span>
                                            @elseif ($isCurrent)
                                                <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-slate-400 mt-0.5">{{ $step['sub'] }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                Ordered Items ({{ $order->items->count() }})
                            </h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                            @foreach ($order->items as $item)
                                @php
                                    $orderImgSrc = $resolveOrderImage($item->product?->image);
                                    $brandName = $item->product?->brand ?? '';
                                    $catName = $item->product?->category?->name ?? '';
                                @endphp
                                <div class="rounded-xl border border-white/10 bg-black/35 hover:border-white/25 p-3.5 flex items-center gap-4 transition">
                                    <div class="w-20 h-20 rounded-xl overflow-hidden bg-black/60 border border-white/10 shrink-0 flex items-center justify-center">
                                        @if ($orderImgSrc)
                                            <img src="{{ $orderImgSrc }}"
                                                alt="{{ $item->product_name }}"
                                                class="w-full h-full object-cover">
                                        @else
                                            <span class="text-[10px] text-slate-500 font-semibold px-1 text-center">No Image</span>
                                        @endif
                                    </div>

                                    <div class="min-w-0 flex-1 space-y-1">
                                        <div class="flex items-start justify-between gap-2">
                                            @if ($item->product?->slug)
                                                <a href="{{ route('product.show', $item->product->slug) }}"
                                                    class="text-sm font-bold text-white hover:underline line-clamp-1">
                                                    {{ $item->product_name }}
                                                </a>
                                            @else
                                                <p class="text-sm font-bold text-white line-clamp-1">
                                                    {{ $item->product_name }}
                                                </p>
                                            @endif
                                        </div>

                                        @if ($brandName !== '' || $catName !== '')
                                            <p class="text-[11px] text-slate-400">
                                                {{ $brandName }}{{ ($brandName !== '' && $catName !== '') ? ' • ' : '' }}{{ $catName }}
                                            </p>
                                        @endif

                                        <div class="flex items-center justify-between gap-2 pt-1 text-xs">
                                            <span class="text-slate-300">
                                                Qty: <strong>{{ $item->quantity }}</strong> &times; LKR {{ number_format((float) $item->unit_price, 2) }}
                                            </span>
                                            <span class="text-sm font-extrabold bb-accent-soft-text">
                                                LKR {{ number_format((float) $item->line_total, 2) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @if (!empty($order->delivery_address))
                        <div class="pt-3 border-t border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-slate-400">
                            <div>
                                <span class="font-semibold text-slate-300">Delivery Address:</span>
                                <span class="text-slate-300 ml-1">{{ $order->delivery_address }}</span>
                            </div>
                            @if (!empty($order->customer_phone))
                                <div>
                                    <span class="font-semibold text-slate-300">Contact:</span>
                                    <span class="text-slate-300 ml-1">{{ $order->customer_phone }}</span>
                                </div>
                            @endif
                        </div>
                    @endif
                </article>
            @empty
                <div class="rounded-2xl border bb-surface p-10 text-center">
                    <p class="text-base font-semibold text-white">No orders found.</p>
                    <p class="text-xs text-slate-400 mt-1">Once you place an order, your items, tracking timeline, and delivery estimate will appear here.</p>
                    <a href="{{ route('home') }}"
                        class="inline-block mt-4 rounded-xl bb-btn-primary px-4 py-2 text-xs font-bold">
                        Browse Gear
                    </a>
                </div>
            @endforelse
        </div>

        <div id="no-tab-orders" class="hidden rounded-2xl border bb-surface p-8 text-center">
            <p class="text-sm font-semibold text-white">No orders in this status filter.</p>
        </div>
    </main>

    <script>
        (function () {
            document.querySelectorAll('[data-progress]').forEach((bar) => {
                const pct = Math.max(0, Math.min(100, Number(bar.getAttribute('data-progress')) || 0));
                bar.style.width = pct + '%';
            });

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

            const tabs = document.querySelectorAll('.filter-tab');
            const cards = document.querySelectorAll('.order-card');
            const emptyFilterMsg = document.getElementById('no-tab-orders');

            tabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    const target = tab.getAttribute('data-filter-status');
                    tabs.forEach((t) => {
                        const isActive = t === tab;
                        t.classList.toggle('active-tab', isActive);
                        t.classList.toggle('bg-black/35', !isActive);
                        t.classList.toggle('text-slate-200', !isActive);
                    });

                    let shown = 0;
                    cards.forEach((card) => {
                        const match = target === 'all' || card.getAttribute('data-order-group') === target;
                        card.classList.toggle('hidden', !match);
                        if (match) shown++;
                    });

                    if (emptyFilterMsg) {
                        emptyFilterMsg.classList.toggle('hidden', shown > 0);
                    }
                });
            });
        })();
    </script>
</body>

</html>