<!DOCTYPE html>
<html lang="en" data-theme="crimson">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment — {{ $order->order_number }} | ByteBazaar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root,
        html[data-theme="crimson"] {
            --bg-main: #09060a;
            --bg-surface: #130b12;
            --bg-card: #190e18;
            --border-soft: rgba(244, 63, 94, 0.22);
            --accent: #f43f5e;
            --accent-secondary: #fb7185;
            --accent-text: #fda4af;
        }

        html[data-theme="electric"] {
            --bg-main: #050a14;
            --bg-surface: #0b1324;
            --bg-card: #0f1a30;
            --border-soft: rgba(56, 189, 248, 0.24);
            --accent: #38bdf8;
            --accent-secondary: #818cf8;
            --accent-text: #7dd3fc;
        }

        html[data-theme="emerald"] {
            --bg-main: #050d0a;
            --bg-surface: #0a1914;
            --bg-card: #0f221b;
            --border-soft: rgba(16, 185, 129, 0.24);
            --accent: #10b981;
            --accent-secondary: #2dd4bf;
            --accent-text: #6ee7b7;
        }

        body {
            background-color: var(--bg-main);
            color: #f8fafc;
            transition: background-color 0.25s ease, color 0.25s ease;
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

        .bb-btn-primary:hover {
            filter: brightness(1.08);
        }

        .theme-btn.active {
            background-color: var(--accent);
            color: #ffffff;
            border-color: var(--accent);
        }
    </style>
</head>

<body class="min-h-screen antialiased">

    @php
    $payhereReady = $payhereConfigured ?? (!empty(env('PAYHERE_MERCHANT_ID')) && !empty(env('PAYHERE_MERCHANT_SECRET')));
    $initialChannel = old('payment_channel', 'card') === 'bank' ? 'bank' : 'card';
    @endphp

    <header class="border-b bb-surface/95 backdrop-blur sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-5">
                <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight text-white">
                    Byte<span class="bb-accent-text">Bazaar</span>
                </a>
                <a href="{{ route('orders.index') }}" class="text-xs sm:text-sm text-slate-300 hover:text-white transition">
                    My Orders
                </a>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" data-set-theme="crimson" class="theme-btn px-3 py-1 rounded-full text-xs font-semibold border border-slate-700 text-slate-300 cursor-pointer">Crimson</button>
                <button type="button" data-set-theme="electric" class="theme-btn px-3 py-1 rounded-full text-xs font-semibold border border-slate-700 text-slate-300 cursor-pointer">Electric Blue</button>
                <button type="button" data-set-theme="emerald" class="theme-btn px-3 py-1 rounded-full text-xs font-semibold border border-slate-700 text-slate-300 cursor-pointer">Emerald</button>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8">
        @if (session('success'))
        <div class="mb-6 rounded-xl border border-emerald-500/30 bg-emerald-500/15 px-4 py-3 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
        @endif

        @if (session('error'))
        <div class="mb-6 rounded-xl border border-rose-500/30 bg-rose-500/15 px-4 py-3 text-sm text-rose-200">
            {{ session('error') }}
        </div>
        @endif

        @if ($errors->any())
        <div class="mb-6 rounded-xl border border-rose-500/30 bg-rose-500/15 px-4 py-3 text-xs text-rose-200">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 rounded-2xl border bb-surface p-6">
                <div class="flex items-center justify-between border-b border-white/10 pb-4 mb-5">
                    <div>
                        <p class="text-xs uppercase tracking-wider text-slate-400">Order Reference</p>
                        <h1 class="text-2xl font-extrabold text-white mt-0.5">{{ $order->order_number }}</h1>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-500/15 text-amber-300 border border-amber-500/30">
                        {{ $order->status }}
                    </span>
                </div>

                <div class="flex gap-2 mb-6">
                    <button type="button" id="tab-card" onclick="switchChannel('card')"
                        class="flex-1 py-2.5 px-4 rounded-xl text-xs sm:text-sm font-bold cursor-pointer transition">
                        Card Payment
                    </button>
                    <button type="button" id="tab-bank" onclick="switchChannel('bank')"
                        class="flex-1 py-2.5 px-4 rounded-xl text-xs sm:text-sm font-bold cursor-pointer transition">
                        Bank Transfer
                    </button>
                </div>

                <form method="POST" action="{{ route('payment.process', $order->order_number) }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="payment_channel" id="payment_channel" value="{{ $initialChannel }}">

                    <div id="panel-card" class="space-y-4 {{ $initialChannel === 'card' ? '' : 'hidden' }}">
                        @if ($payhereReady)
                        <div class="rounded-xl border border-white/10 bg-black/35 p-4 text-xs text-slate-300 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <p class="font-bold text-white text-sm">PayHere Hosted Checkout (LKR)</p>
                                <span class="px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-300 font-semibold">
                                    {{ filter_var(env('PAYHERE_SANDBOX', true), FILTER_VALIDATE_BOOLEAN) ? 'Sandbox Mode' : 'Live Mode' }}
                                </span>
                            </div>
                            <p>You will be redirected to PayHere's encrypted payment page to enter your card or wallet details safely.</p>
                            <p class="text-slate-400">Buyer: <strong class="text-slate-200">{{ $order->customer_name }}</strong> ({{ $order->customer_email }})</p>
                        </div>

                        <button type="submit" class="w-full rounded-xl bb-btn-primary py-3 text-sm font-bold cursor-pointer transition mt-2">
                            Proceed to PayHere — LKR {{ number_format((float) $order->total_amount, 2) }}
                        </button>
                        @else
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Cardholder Name *</label>
                            <input type="text" name="card_holder" value="{{ old('card_holder', $order->customer_name) }}"
                                placeholder="Name on card"
                                class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2.5 text-sm text-white">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Card Number *</label>
                            <input type="text" name="card_number" value="{{ old('card_number') }}"
                                placeholder="4242 •••• •••• 4242"
                                class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2.5 text-sm text-white">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Expiry (MM/YY) *</label>
                                <input type="text" name="card_expiry" value="{{ old('card_expiry') }}"
                                    placeholder="12/28"
                                    class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2.5 text-sm text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">CVV *</label>
                                <input type="text" name="card_cvv" value="{{ old('card_cvv') }}"
                                    placeholder="123"
                                    class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2.5 text-sm text-white">
                            </div>
                        </div>

                        <button type="submit" class="w-full rounded-xl bb-btn-primary py-3 text-sm font-bold cursor-pointer transition mt-2">
                            Pay LKR {{ number_format((float) $order->total_amount, 2) }}
                        </button>
                        @endif
                    </div>

                    <div id="panel-bank" class="space-y-4 {{ $initialChannel === 'bank' ? '' : 'hidden' }}">
                        <div class="rounded-xl border border-white/10 bg-black/35 p-4 text-xs text-slate-300 space-y-1">
                            <p class="font-bold text-white">ByteBazaar Bank Transfer Details</p>
                            <p>Bank: Commercial Bank / Sampath Bank</p>
                            <p>Account Name: ByteBazaar Tech Gear</p>
                            <p>Account Number: 8001 2345 6789</p>
                            <p>Reference Note: Use <strong class="text-white">{{ $order->order_number }}</strong></p>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Bank Name *</label>
                            <input type="text" name="bank_name" value="{{ old('bank_name') }}"
                                placeholder="e.g. Commercial Bank"
                                class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2.5 text-sm text-white">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Transfer / Slip Reference *</label>
                            <input type="text" name="transfer_reference" value="{{ old('transfer_reference') }}"
                                placeholder="Transaction ID / Slip No."
                                class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2.5 text-sm text-white">
                        </div>

                        <button type="submit" class="w-full rounded-xl bb-btn-primary py-3 text-sm font-bold cursor-pointer transition mt-2">
                            Submit Bank Transfer Reference
                        </button>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-5 rounded-2xl border bb-card p-6">
                <h2 class="text-lg font-bold text-white mb-4">Order Summary</h2>
                <div class="space-y-3 border-b border-white/10 pb-4 text-sm">
                    @foreach ($order->items as $item)
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-slate-300">{{ $item->product_name }} <span class="text-slate-500">x{{ $item->quantity }}</span></span>
                        <span class="font-semibold text-white">LKR {{ number_format((float) $item->line_total, 2) }}</span>
                    </div>
                    @endforeach
                </div>

                <div class="flex items-center justify-between py-4 border-b border-white/10">
                    <span class="text-sm text-slate-300">Total Payable</span>
                    <span class="text-xl font-extrabold bb-accent-text">LKR {{ number_format((float) $order->total_amount, 2) }}</span>
                </div>

                <div class="mt-4 text-xs text-slate-400 space-y-1">
                    <p><strong class="text-slate-200">Customer:</strong> {{ $order->customer_name }}</p>
                    <p><strong class="text-slate-200">Phone:</strong> {{ $order->customer_phone }}</p>
                    <p><strong class="text-slate-200">Address:</strong> {{ $order->delivery_address }}</p>
                </div>
            </div>
        </div>
    </main>

    <script>
        function switchChannel(channel) {
            const isCard = channel === 'card';
            document.getElementById('payment_channel').value = channel;
            document.getElementById('panel-card').classList.toggle('hidden', !isCard);
            document.getElementById('panel-bank').classList.toggle('hidden', isCard);

            const cardBtn = document.getElementById('tab-card');
            const bankBtn = document.getElementById('tab-bank');

            cardBtn.className = isCard ?
                'flex-1 py-2.5 px-4 rounded-xl text-xs sm:text-sm font-bold bb-btn-primary cursor-pointer transition' :
                'flex-1 py-2.5 px-4 rounded-xl text-xs sm:text-sm font-bold border border-white/15 text-slate-300 hover:text-white cursor-pointer transition';

            bankBtn.className = !isCard ?
                'flex-1 py-2.5 px-4 rounded-xl text-xs sm:text-sm font-bold bb-btn-primary cursor-pointer transition' :
                'flex-1 py-2.5 px-4 rounded-xl text-xs sm:text-sm font-bold border border-white/15 text-slate-300 hover:text-white cursor-pointer transition';
        }

        (function() {
            const storageKey = 'bytebazaar_theme';
            const buttons = document.querySelectorAll('[data-set-theme]');
            const validThemes = ['crimson', 'electric', 'emerald'];

            function applyTheme(theme) {
                const chosen = validThemes.includes(theme) ? theme : 'crimson';
                document.documentElement.setAttribute('data-theme', chosen);
                localStorage.setItem(storageKey, chosen);
                buttons.forEach((btn) => btn.classList.toggle('active', btn.getAttribute('data-set-theme') === chosen));
            }
            buttons.forEach((btn) => btn.addEventListener('click', () => applyTheme(btn.getAttribute('data-set-theme'))));
            applyTheme(localStorage.getItem(storageKey) || 'crimson');

            const initialChannel = "{{ $initialChannel }}";
            switchChannel(initialChannel === 'bank' ? 'bank' : 'card');
        })();
    </script>
</body>

</html>
</body>

</html>