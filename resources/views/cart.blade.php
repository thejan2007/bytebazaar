<!DOCTYPE html>
<html lang="en" data-theme="crimson">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ !empty($isDirect) ? 'Direct Checkout' : 'Your Cart' }} — ByteBazaar</title>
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
            --accent-soft: rgba(244, 63, 94, 0.14);
            --accent-text: #fda4af;
            --glow: rgba(225, 29, 72, 0.24);
        }

        html[data-theme="electric"] {
            --bg-main: #050a14;
            --bg-surface: #0b1324;
            --bg-card: #0f1a30;
            --border-soft: rgba(56, 189, 248, 0.24);
            --accent: #38bdf8;
            --accent-secondary: #818cf8;
            --accent-soft: rgba(56, 189, 248, 0.14);
            --accent-text: #7dd3fc;
            --glow: rgba(14, 165, 233, 0.24);
        }

        html[data-theme="emerald"] {
            --bg-main: #050d0a;
            --bg-surface: #0a1914;
            --bg-card: #0f221b;
            --border-soft: rgba(16, 185, 129, 0.24);
            --accent: #10b981;
            --accent-secondary: #2dd4bf;
            --accent-soft: rgba(16, 185, 129, 0.14);
            --accent-text: #6ee7b7;
            --glow: rgba(5, 150, 105, 0.24);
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
            background-color: var(--bg-card);
            border-color: var(--border-soft);
            transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
        }

        .bb-card:hover {
            border-color: var(--accent);
            box-shadow: 0 12px 28px -12px var(--glow);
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

        .theme-btn.active {
            background-color: var(--accent);
            color: #ffffff;
            border-color: var(--accent);
        }

        @keyframes driftOrbOne {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
                opacity: 0.24;
            }
            50% {
                transform: translate3d(55px, 40px, 0) scale(1.14);
                opacity: 0.38;
            }
        }

        @keyframes driftOrbTwo {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
                opacity: 0.18;
            }
            50% {
                transform: translate3d(-50px, -35px, 0) scale(1.16);
                opacity: 0.30;
            }
        }

        @keyframes gridPan {
            0% {
                background-position: 0 0;
            }
            100% {
                background-position: 64px 64px;
            }
        }

        .bg-live-orb-1 {
            background: radial-gradient(circle, var(--accent) 0%, transparent 70%);
            animation: driftOrbOne 11s ease-in-out infinite;
        }

        .bg-live-orb-2 {
            background: radial-gradient(circle, var(--accent-secondary) 0%, transparent 70%);
            animation: driftOrbTwo 14s ease-in-out infinite;
        }

        .bg-live-grid {
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 64px 64px;
            animation: gridPan 18s linear infinite;
            mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.12));
        }
    </style>
</head>
<body class="min-h-screen antialiased relative">

    @php
        $buyerUser = session('buyer_user');
        $isDirectMode = !empty($isDirect);
        $activeDiscount = (float) ($discountAmount ?? 0);
        $activeFinalTotal = (float) ($finalTotal ?? max(0, (float) $subtotal - $activeDiscount));

        $resolveCartImage = function ($product, array $entry = []): ?string {
            $rawImage = is_object($product)
                ? ($product->image ?? null)
                : (is_array($product) ? ($product['image'] ?? null) : null);

            if (empty($rawImage) && !empty($entry['image'])) {
                $rawImage = $entry['image'];
            }

            $gallery = is_object($product)
                ? ($product->gallery_images ?? null)
                : (is_array($product) ? ($product['gallery_images'] ?? null) : null);

            if (empty($rawImage) && !empty($gallery)) {
                $decoded = is_array($gallery) ? $gallery : json_decode($gallery, true);
                if (is_array($decoded) && !empty($decoded)) {
                    $first = $decoded[0];
                    $rawImage = is_array($first) ? ($first['url'] ?? $first['path'] ?? null) : $first;
                }
            }

            if (!is_string($rawImage) || $rawImage === '') {
                return null;
            }

            if (str_starts_with($rawImage, 'data:image/') || preg_match('#^https?://#i', $rawImage)) {
                return $rawImage;
            }

            $cleanPath = ltrim(preg_replace('#^(storage/|public/)#', '', $rawImage), '/');
            $withoutProductsPrefix = preg_replace('#^products/#', '', $cleanPath);

            $candidates = [
                'storage/' . $cleanPath,
                'storage/products/' . $withoutProductsPrefix,
                $cleanPath,
                'images/' . $cleanPath,
                'images/' . $withoutProductsPrefix,
                'images/products/' . $withoutProductsPrefix,
            ];

            foreach ($candidates as $rel) {
                if (file_exists(public_path($rel))) {
                    return asset($rel);
                }
            }

            return null;
        };
    @endphp

    {{-- Full-Page Live Animated Background Layer --}}
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden" aria-hidden="true">
        <div class="bg-live-orb-1 w-[440px] h-[440px] rounded-full -top-28 -left-24 absolute blur-3xl"></div>
        <div class="bg-live-orb-2 w-[480px] h-[480px] rounded-full bottom-[-130px] right-[-100px] absolute blur-3xl"></div>
        <div class="bg-live-grid inset-0 absolute"></div>
    </div>

    <header class="border-b bb-surface/90 backdrop-blur sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-5">
                <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight text-white flex items-center gap-1">
                    <span>Byte</span><span class="bb-accent-text">Bazaar</span>
                </a>
                <a href="{{ route('home') }}" class="text-xs sm:text-sm text-slate-300 hover:text-white transition">
                    &larr; Continue Shopping
                </a>
                @if ($isDirectMode)
                    <a href="{{ route('cart.index') }}" class="text-xs sm:text-sm bb-accent-soft-text hover:underline transition">
                        View Full Cart
                    </a>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if ($buyerUser)
                    <div class="hidden md:flex items-center gap-2 px-2.5 py-1 rounded-full bg-white/5 border border-white/10">
                        @if (!empty($buyerUser['avatar']))
                            <img src="{{ $buyerUser['avatar'] }}"
                                 alt="{{ $buyerUser['name'] }}"
                                 referrerpolicy="no-referrer"
                                 class="w-5 h-5 rounded-full object-cover border border-white/20">
                        @else
                            <span class="w-5 h-5 rounded-full bb-btn-primary text-[10px] font-bold flex items-center justify-center">
                                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($buyerUser['name'], 0, 1)) }}
                            </span>
                        @endif
                        <span class="text-xs text-slate-200 font-medium">{{ $buyerUser['name'] }}</span>
                    </div>
                    <form method="POST" action="{{ route('buyer.logout') }}">
                        @csrf
                        <button type="submit"
                            class="px-3 py-1 rounded-full text-xs font-semibold border border-white/15 text-slate-300 hover:text-white cursor-pointer transition">
                            Sign Out
                        </button>
                    </form>
                @endif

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

    <main class="max-w-7xl mx-auto px-4 py-8 relative z-10">
        <div class="flex flex-wrap items-center gap-3 mb-6">
            <h1 class="text-2xl md:text-3xl font-extrabold text-white">
                {{ $isDirectMode ? 'Direct Buy Checkout' : 'Shopping Cart' }}
            </h1>
            @if ($isDirectMode)
                <span class="text-xs font-semibold px-3 py-1 rounded-full bb-pill">
                    Instant Buy (Cart Untouched)
                </span>
            @endif
        </div>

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

        @if (empty($items))
            <div class="rounded-2xl border bb-surface p-10 text-center">
                <p class="text-base font-semibold text-white">Your ByteBazaar cart is empty.</p>
                <a href="{{ route('home') }}" class="inline-block mt-4 rounded-xl bb-btn-primary px-5 py-2.5 text-sm font-semibold transition">
                    Browse Tech Gear
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-8 space-y-4">
                    @foreach ($items as $entry)
                        @php
                            $entryArr = is_array($entry) ? $entry : [];
                            $product = $entryArr['product'] ?? $entry;
                            $productId = is_object($product) ? $product->id : ($product['id'] ?? $entryArr['id'] ?? null);
                            $productSlug = is_object($product) ? $product->slug : ($product['slug'] ?? $entryArr['slug'] ?? null);
                            $productName = is_object($product) ? $product->name : ($product['name'] ?? $entryArr['name'] ?? 'Product');
                            $productStock = is_object($product) ? $product->stock : ($product['stock'] ?? $entryArr['stock'] ?? 0);
                            $categoryName = is_object($product)
                                ? ($product->category?->name ?? 'Tech')
                                : ($product['category_name'] ?? 'Tech');
                            $imgSrc = $resolveCartImage($product, $entryArr);
                        @endphp
                        <div class="rounded-2xl border bb-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 rounded-xl overflow-hidden bg-black/50 border border-white/10 shrink-0 flex items-center justify-center">
                                    @if ($imgSrc)
                                        <img src="{{ $imgSrc }}" alt="{{ $productName }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-[10px] text-slate-500">No Img</span>
                                    @endif
                                </div>

                                <div>
                                    @if ($productSlug)
                                        <a href="{{ route('product.show', $productSlug) }}" class="text-lg font-bold text-white hover:underline">
                                            {{ $productName }}
                                        </a>
                                    @else
                                        <span class="text-lg font-bold text-white">{{ $productName }}</span>
                                    @endif
                                    <p class="text-xs text-slate-400 mt-0.5">
                                        {{ $categoryName }} &bull; Unit: LKR {{ number_format($entryArr['unit_price'] ?? 0, 2) }} &bull; Stock: {{ $productStock }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-3">
                                @if (!$isDirectMode && $productId)
                                    <form method="POST" action="{{ route('cart.update', $productId) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input
                                            type="number"
                                            name="quantity"
                                            value="{{ $entryArr['quantity'] ?? 1 }}"
                                            min="1"
                                            max="{{ $productStock }}"
                                            class="w-16 rounded-lg bg-black/40 border border-white/15 px-2.5 py-1.5 text-sm text-white"
                                        >
                                        <button type="submit" class="rounded-lg border border-white/15 px-3 py-1.5 text-xs font-semibold text-slate-200 hover:border-white/35 cursor-pointer transition">
                                            Update
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('cart.remove', $productId) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-rose-500/15 text-rose-300 px-3 py-1.5 text-xs font-semibold hover:bg-rose-500/25 cursor-pointer transition">
                                            Remove
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-white/5 border border-white/15 text-slate-200">
                                        Qty: {{ $entryArr['quantity'] ?? 1 }}
                                    </span>
                                @endif

                                <div class="text-right min-w-[120px] font-extrabold bb-accent-text text-sm">
                                    LKR {{ number_format($entryArr['line_total'] ?? 0, 2) }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="lg:col-span-4 rounded-2xl border bb-surface p-6">
                    <h2 class="text-lg font-bold text-white mb-4">Order Summary &amp; Delivery</h2>

                    {{-- Promo Code Apply / Remove --}}
                    @if (!empty($appliedCoupon))
                        <div class="mb-4 flex items-center justify-between rounded-xl border border-emerald-500/35 bg-emerald-500/15 px-3.5 py-2.5 text-xs">
                            <div>
                                <span class="font-bold text-emerald-200">{{ $appliedCoupon->code }}</span>
                                <span class="text-emerald-300/90 ml-1">
                                    ({{ $appliedCoupon->type === 'percent' ? $appliedCoupon->value . '% OFF' : 'LKR ' . number_format($appliedCoupon->value, 2) . ' OFF' }})
                                </span>
                            </div>
                            <form method="POST" action="{{ route('cart.coupon.remove') }}">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="is_direct" value="{{ $isDirectMode ? '1' : '0' }}">
                                <button type="submit" class="font-semibold text-rose-300 hover:text-rose-100 cursor-pointer transition">
                                    Remove
                                </button>
                            </form>
                        </div>
                    @else
                        <form method="POST" action="{{ route('cart.coupon.apply') }}" class="mb-4 flex items-center gap-2">
                            @csrf
                            <input type="hidden" name="is_direct" value="{{ $isDirectMode ? '1' : '0' }}">
                            <input type="text" name="coupon_code" placeholder="Promo code (e.g. BYTE10)" required
                                class="flex-1 rounded-xl bg-black/40 border border-white/15 px-3.5 py-2 text-xs text-white uppercase">
                            <button type="submit"
                                class="rounded-xl border border-white/20 bg-white/10 px-3.5 py-2 text-xs font-bold text-white hover:bg-white/20 cursor-pointer transition">
                                Apply
                            </button>
                        </form>
                    @endif

                    <div class="space-y-2 text-sm text-slate-300 pb-4 border-b border-white/10">
                        <div class="flex items-center justify-between">
                            <span>Subtotal</span>
                            <span class="font-semibold text-slate-200">LKR {{ number_format((float) $subtotal, 2) }}</span>
                        </div>

                        @if ($activeDiscount > 0)
                            <div class="flex items-center justify-between text-emerald-300">
                                <span>Promo Discount{{ !empty($appliedCoupon) ? ' (' . $appliedCoupon->code . ')' : '' }}</span>
                                <span class="font-bold">- LKR {{ number_format($activeDiscount, 2) }}</span>
                            </div>
                        @endif

                        <div class="flex items-center justify-between pt-2 border-t border-white/10">
                            <span class="font-semibold text-white">Total Amount</span>
                            <span class="text-lg font-extrabold bb-accent-text">LKR {{ number_format($activeFinalTotal, 2) }}</span>
                        </div>
                    </div>

                    @if ($buyerUser)
                        <div class="mt-4 rounded-xl border border-white/10 bg-black/30 px-3.5 py-2.5 text-xs text-slate-300 flex items-center gap-2.5">
                            @if (!empty($buyerUser['avatar']))
                                <img src="{{ $buyerUser['avatar'] }}"
                                     alt="{{ $buyerUser['name'] }}"
                                     referrerpolicy="no-referrer"
                                     class="w-7 h-7 rounded-full object-cover border border-white/20 shrink-0">
                            @else
                                <span class="w-7 h-7 rounded-full bb-btn-primary text-xs font-bold flex items-center justify-center shrink-0">
                                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($buyerUser['name'], 0, 1)) }}
                                </span>
                            @endif
                            <div class="leading-snug">
                                <div>Ordering as <strong class="text-white">{{ $buyerUser['name'] }}</strong></div>
                                @if (!empty($buyerUser['email']))
                                    <div class="text-slate-400">{{ $buyerUser['email'] }}</div>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-4 rounded-xl border border-rose-500/30 bg-rose-500/15 px-3.5 py-2.5 text-xs text-rose-200">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('cart.checkout') }}" class="mt-4 space-y-3">
                        @csrf
                        <input type="hidden" name="is_direct" value="{{ $isDirectMode ? '1' : '0' }}">

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Full Name *</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name', session('buyer_user.name')) }}" required
                                placeholder="Your name"
                                class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2 text-sm text-white">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Phone Number *</label>
                            <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" required
                                placeholder="07X XXX XXXX"
                                class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2 text-sm text-white">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Delivery Address *</label>
                            <textarea name="delivery_address" rows="2" required
                                placeholder="Street, city, district..."
                                class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2 text-sm text-white">{{ old('delivery_address') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Payment Method *</label>
                            <select name="payment_method"
                                class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2 text-sm text-white">
                                <option value="Cash on Delivery" {{ old('payment_method') === 'Cash on Delivery' ? 'selected' : '' }}>Cash on Delivery</option>
                                <option value="Bank Transfer / Card" {{ old('payment_method') === 'Bank Transfer / Card' ? 'selected' : '' }}>Bank Transfer / Card</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full rounded-xl bb-btn-primary py-3 text-sm font-bold cursor-pointer transition mt-2">
                            Place Order
                        </button>
                    </form>
                </div>
            </div>
        @endif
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