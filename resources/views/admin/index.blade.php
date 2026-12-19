<!DOCTYPE html>
<html lang="en" data-theme="crimson">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel — ByteBazaar</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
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
            --spot-glow: rgba(244, 63, 94, 0.11);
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
            --spot-glow: rgba(56, 189, 248, 0.11);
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
            --spot-glow: rgba(16, 185, 129, 0.11);
            --edge-glow: rgba(16, 185, 129, 0.24);
        }

        @keyframes spotBreathe {
            0%, 100% {
                opacity: 0.75;
                transform: translateX(-50%) scale(1);
            }
            50% {
                opacity: 1;
                transform: translateX(-50%) scale(1.08);
            }
        }

        @keyframes scanDrift {
            0% {
                background-position: 0 0;
            }
            100% {
                background-position: 0 96px;
            }
        }

        body {
            position: relative;
            background-color: var(--bg-main);
            color: #f8fafc;
            transition: background-color 0.25s ease, color 0.25s ease;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            top: -140px;
            left: 50%;
            width: 820px;
            height: 420px;
            border-radius: 9999px;
            background: radial-gradient(circle, var(--spot-glow) 0%, transparent 72%);
            filter: blur(48px);
            pointer-events: none;
            z-index: 0;
            animation: spotBreathe 8s ease-in-out infinite;
        }

        body::after {
            content: "";
            position: fixed;
            inset: 0;
            background-image: repeating-linear-gradient(
                to bottom,
                rgba(255, 255, 255, 0.018) 0px,
                rgba(255, 255, 255, 0.018) 1px,
                transparent 1px,
                transparent 24px
            );
            pointer-events: none;
            z-index: 0;
            animation: scanDrift 22s linear infinite;
            mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.1));
        }

        .bb-surface {
            background-color: var(--bg-surface);
            border-color: var(--border-soft);
        }

        .bb-card {
            position: relative;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.035) 0%, transparent 42%), var(--bg-card);
            border: 1px solid var(--border-soft);
            box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.07), 0 8px 24px -10px rgba(0, 0, 0, 0.75);
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .bb-card:hover {
            border-color: var(--accent);
            box-shadow:
                inset 0 1px 0 0 rgba(255, 255, 255, 0.14),
                0 0 0 1px var(--edge-glow),
                0 14px 28px -10px var(--edge-glow);
        }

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
            transition: opacity 0.2s ease;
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

        @keyframes rimPulse {
            0%, 100% {
                box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.08), 0 0 0 0 var(--edge-glow);
            }
            50% {
                box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.16), 0 0 18px -4px var(--edge-glow);
            }
        }

        .panel-live-rim {
            animation: rimPulse 4.5s ease-in-out infinite;
        }

        .bb-accent-text {
            color: var(--accent);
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

    @php
        $resolveAdminImage = function ($productOrPath): ?string {
            $path = null;
            $gallery = null;

            if (is_object($productOrPath)) {
                $path = $productOrPath->image ?? null;
                $gallery = $productOrPath->gallery_images ?? null;
            } elseif (is_array($productOrPath)) {
                $path = $productOrPath['image'] ?? null;
                $gallery = $productOrPath['gallery_images'] ?? null;
            } else {
                $path = $productOrPath;
            }

            if (empty($path) && !empty($gallery)) {
                $decoded = is_array($gallery) ? $gallery : json_decode($gallery, true);
                if (is_array($decoded) && !empty($decoded)) {
                    $first = $decoded[0];
                    $path = is_array($first) ? ($first['url'] ?? $first['path'] ?? null) : $first;
                }
            }

            if (!is_string($path) || $path === '') {
                return null;
            }

            if (
                str_starts_with($path, 'data:image/') ||
                preg_match('#^https?://#i', $path)
            ) {
                return $path;
            }

            $cleanPath = ltrim(preg_replace('#^(storage/|public/)#', '', $path), '/');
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

    <header class="border-b bb-surface/95 backdrop-blur sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('admin.index') }}" class="text-2xl font-extrabold tracking-tight text-white flex items-center gap-1">
                    <span>Byte</span><span class="bb-accent-text">Bazaar</span>
                    <span class="ml-2 text-xs uppercase tracking-wider px-2.5 py-0.5 rounded-full bb-pill">Admin</span>
                </a>
                <a href="{{ route('home') }}" class="text-xs sm:text-sm text-slate-300 hover:text-white transition">
                    View Storefront &rarr;
                </a>
                @php
                    $pendingCount = \App\Models\Order::where('status', 'Pending')->count();
                @endphp
                <a href="{{ route('admin.orders') }}" class="text-xs sm:text-sm font-semibold px-3 py-1 rounded-full border border-white/15 text-slate-200 hover:border-white/35 transition">
                    Orders ({{ $pendingCount }} Pending)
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

    <main class="max-w-7xl mx-auto px-4 py-8 relative z-10">
        @php
            $lowStockThreshold = 3;
            $lowStockProducts = $products->filter(fn ($p) => (int) $p->stock <= $lowStockThreshold);
        @endphp

        @if ($lowStockProducts->isNotEmpty())
            <div class="mb-6 rounded-2xl border border-amber-400/35 bg-amber-500/10 p-4 text-amber-100">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                    <div class="flex items-center gap-2 text-sm font-extrabold text-amber-300">
                        <span>Low Stock Alert ({{ $lowStockProducts->count() }} {{ \Illuminate\Support\Str::plural('item', $lowStockProducts->count()) }} &le; {{ $lowStockThreshold }} units)</span>
                    </div>
                    <span class="text-xs text-amber-200/80">Restock soon to avoid checkout stock errors</span>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach ($lowStockProducts as $lowItem)
                        <a href="{{ route('admin.products.edit', $lowItem->id) }}"
                            class="inline-flex items-center gap-2 rounded-lg border border-amber-400/30 bg-black/40 px-3 py-1 text-xs hover:border-amber-300 transition">
                            <span class="font-semibold text-white">{{ $lowItem->name }}</span>
                            @if ((int) $lowItem->stock <= 0)
                                <span class="rounded bg-rose-500/25 px-1.5 py-0.5 text-[10px] font-bold text-rose-200">Out of Stock</span>
                            @else
                                <span class="rounded bg-amber-500/25 px-1.5 py-0.5 text-[10px] font-bold text-amber-200">{{ $lowItem->stock }} left</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-500/35 bg-emerald-500/15 px-4 py-3 text-sm text-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-xl border border-rose-500/35 bg-rose-500/15 px-4 py-3 text-sm text-rose-200">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-rose-500/35 bg-rose-500/15 px-4 py-3 text-sm text-rose-200">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Left Column: Add New Product + Manage Categories + Manage Promo Codes --}}
            <div class="lg:col-span-5 space-y-6">
                <div class="rounded-2xl bb-card bb-frame panel-live-rim p-6">
                    <h1 class="text-xl font-extrabold text-white mb-1">Add New Product</h1>
                    <p class="text-xs text-slate-400 mb-5">Upload a product image, up to 4 gallery thumbnails, and specs directly to ByteBazaar.</p>

                    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Product Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                placeholder="e.g. Logitech G Pro X Superlight"
                                class="w-full rounded-xl bg-black/50 border border-white/15 px-3.5 py-2 text-sm text-white">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Category *</label>
                                <select name="category_id" required
                                    class="w-full rounded-xl bg-black/50 border border-white/15 px-3 py-2 text-sm text-white">
                                    <option value="">Select Category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Brand</label>
                                <input type="text" name="brand" value="{{ old('brand') }}"
                                    placeholder="e.g. Logitech"
                                    class="w-full rounded-xl bg-black/50 border border-white/15 px-3.5 py-2 text-sm text-white">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Price (LKR) *</label>
                                <input type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" required
                                    placeholder="45000"
                                    class="w-full rounded-xl bg-black/50 border border-white/15 px-3 py-2 text-sm text-white">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Offer Price</label>
                                <input type="number" step="0.01" min="0" name="discount_price" value="{{ old('discount_price') }}"
                                    placeholder="Optional"
                                    class="w-full rounded-xl bg-black/50 border border-white/15 px-3 py-2 text-sm text-white">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Stock *</label>
                                <input type="number" min="0" name="stock" value="{{ old('stock', 10) }}" required
                                    class="w-full rounded-xl bg-black/50 border border-white/15 px-3 py-2 text-sm text-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Description *</label>
                            <textarea name="description" rows="3" required
                                placeholder="Write a short, clear description..."
                                class="w-full rounded-xl bg-black/50 border border-white/15 px-3.5 py-2 text-sm text-white">{{ old('description') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Specs (one per line: Key: Value)</label>
                            <textarea name="specs_text" rows="3"
                                placeholder="Sensor: HERO 25K&#10;Weight: 63g&#10;Battery: Up to 95h"
                                class="w-full rounded-xl bg-black/50 border border-white/15 px-3.5 py-2 text-sm text-white">{{ old('specs_text') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Main Product Image (JPG, PNG, WEBP)</label>
                            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
                                class="w-full text-xs text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-white/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-white/20">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Gallery Thumbnails (Up to 4 Images)</label>
                            <input type="file" name="gallery_images[]" accept=".jpg,.jpeg,.png,.webp" multiple
                                class="w-full text-xs text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-white/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-white/20">
                            <p class="text-[11px] text-slate-500 mt-1">Select up to 4 images to display as thumbnail boxes below the main image.</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-5 pt-1 text-xs text-slate-200">
                            <label class="inline-flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="rounded">
                                <span>Featured</span>
                            </label>

                            <label class="inline-flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }} class="rounded">
                                <span>Active (Visible on Storefront)</span>
                            </label>
                        </div>

                        <button type="submit" class="w-full rounded-xl bb-btn-primary py-3 text-sm font-bold cursor-pointer transition">
                            Save Product
                        </button>
                    </form>
                </div>

                {{-- Manage Categories Card --}}
                <div class="rounded-2xl bb-card bb-frame p-6">
                    <h2 class="text-base font-extrabold text-white mb-1">Manage Categories</h2>
                    <p class="text-xs text-slate-400 mb-4">Add new categories or remove unused ones.</p>

                    <form method="POST" action="{{ route('admin.categories.store') }}" class="flex items-center gap-2 mb-4">
                        @csrf
                        <input type="text" name="category_name" value="{{ old('category_name') }}" required
                            placeholder="e.g. Monitors, Keyboards..."
                            class="flex-1 rounded-xl bg-black/50 border border-white/15 px-3.5 py-2 text-sm text-white">
                        <button type="submit" class="rounded-xl bb-btn-primary px-4 py-2 text-xs font-bold cursor-pointer transition">
                            Add
                        </button>
                    </form>

                    <div class="flex flex-wrap gap-2">
                        @foreach ($categories as $category)
                            <div class="inline-flex items-center gap-2 rounded-lg bg-black/40 border border-white/10 px-2.5 py-1 text-xs text-slate-200">
                                <span>{{ $category->name }}</span>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}"
                                    onsubmit="return confirm('Delete category {{ $category->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-400 hover:text-rose-200 font-bold cursor-pointer">&times;</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Manage Promo Codes Card --}}
                <div class="rounded-2xl bb-card bb-frame p-6">
                    <h2 class="text-base font-extrabold text-white mb-1">Manage Promo Codes</h2>
                    <p class="text-xs text-slate-400 mb-4">Create percentage or fixed LKR discount codes for checkout.</p>

                    <form method="POST" action="{{ route('admin.coupons.store') }}" class="space-y-3 mb-4">
                        @csrf
                        <div class="grid grid-cols-2 gap-2">
                            <input type="text" name="code" value="{{ old('code') }}" required placeholder="Code (e.g. BYTE10)"
                                class="rounded-xl bg-black/50 border border-white/15 px-3 py-2 text-xs text-white uppercase">
                            <select name="type" class="rounded-xl bg-black/50 border border-white/15 px-3 py-2 text-xs text-white">
                                <option value="percent" {{ old('type') === 'percent' ? 'selected' : '' }}>Percentage (%)</option>
                                <option value="fixed" {{ old('type') === 'fixed' ? 'selected' : '' }}>Fixed (LKR)</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-3 gap-2">
                            <input type="number" step="0.01" min="0.01" name="value" value="{{ old('value') }}" required placeholder="Value"
                                class="rounded-xl bg-black/50 border border-white/15 px-3 py-2 text-xs text-white">
                            <input type="number" step="0.01" min="0" name="min_order_amount" value="{{ old('min_order_amount') }}" placeholder="Min Order"
                                class="rounded-xl bg-black/50 border border-white/15 px-3 py-2 text-xs text-white">
                            <input type="number" min="1" name="usage_limit" value="{{ old('usage_limit') }}" placeholder="Max Uses"
                                class="rounded-xl bg-black/50 border border-white/15 px-3 py-2 text-xs text-white">
                        </div>

                        <div class="flex items-center gap-2">
                            <input type="date" name="expires_at" value="{{ old('expires_at') }}"
                                class="flex-1 rounded-xl bg-black/50 border border-white/15 px-3 py-2 text-xs text-slate-300">
                            <button type="submit" class="rounded-xl bb-btn-primary px-4 py-2 text-xs font-bold cursor-pointer transition">
                                Create Code
                            </button>
                        </div>
                    </form>

                    <div class="space-y-2">
                        @forelse ($coupons ?? [] as $coupon)
                            <div class="flex items-center justify-between rounded-xl bg-black/40 border border-white/10 px-3 py-2 text-xs">
                                <div>
                                    <span class="font-bold text-white">{{ $coupon->code }}</span>
                                    <span class="ml-1.5 bb-accent-text font-semibold">
                                        {{ $coupon->type === 'percent' ? $coupon->value . '%' : 'LKR ' . number_format($coupon->value, 0) }}
                                    </span>
                                    <span class="text-slate-400 ml-1.5">
                                        ({{ $coupon->used_count }}{{ $coupon->usage_limit ? '/' . $coupon->usage_limit : '' }} used)
                                    </span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <form method="POST" action="{{ route('admin.coupons.toggle', $coupon->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-2 py-0.5 rounded text-[10px] font-bold cursor-pointer {{ $coupon->is_active ? 'bg-emerald-500/20 text-emerald-200' : 'bg-slate-700 text-slate-300' }}">
                                            {{ $coupon->is_active ? 'Active' : 'Paused' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.coupons.destroy', $coupon->id) }}"
                                        onsubmit="return confirm('Delete promo code {{ $coupon->code }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-400 hover:text-rose-200 font-bold cursor-pointer">&times;</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500">No promo codes yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Right Column: Existing Products --}}
            <div class="lg:col-span-7">
                <h2 class="text-xl font-extrabold text-white mb-4">Products ({{ $products->count() }})</h2>

                <div class="space-y-4">
                    @forelse ($products as $product)
                        @php
                            $adminImgSrc = $resolveAdminImage($product);
                        @endphp
                        <div class="rounded-2xl bb-card bb-frame p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 rounded-xl overflow-hidden bg-black/50 border border-white/10 shrink-0 flex items-center justify-center">
                                    @if ($adminImgSrc)
                                        <img src="{{ $adminImgSrc }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-[10px] text-slate-500">No Img</span>
                                    @endif
                                </div>

                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-bold text-white text-sm sm:text-base">{{ $product->name }}</span>
                                        @if ((int) $product->stock <= 0)
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-rose-500/20 text-rose-200 border border-rose-500/30">
                                                Out of Stock
                                            </span>
                                        @elseif ((int) $product->stock <= $lowStockThreshold)
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-amber-500/20 text-amber-200 border border-amber-400/30">
                                                Low Stock ({{ $product->stock }})
                                            </span>
                                        @endif
                                        @if (!$product->is_active)
                                            <span class="text-[10px] px-2 py-0.5 rounded bg-slate-700 text-slate-200">Hidden</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-400 mt-0.5">
                                        {{ $product->category?->name ?? 'Uncategorized' }} &bull; Stock: {{ $product->stock }}
                                    </p>
                                    <p class="text-sm font-extrabold bb-accent-text mt-1">
                                        LKR {{ number_format($product->discount_price ?? $product->price, 2) }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 self-end sm:self-center">
                                <a href="{{ route('admin.products.edit', $product->id) }}"
                                    class="rounded-lg border border-white/15 px-3 py-1.5 text-xs font-semibold text-slate-200 hover:border-white/40 transition">
                                    Edit
                                </a>

                                <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}"
                                    onsubmit="return confirm('Delete {{ $product->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="rounded-lg bg-rose-500/15 text-rose-300 px-3 py-1.5 text-xs font-semibold hover:bg-rose-500/25 cursor-pointer transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl bb-card bb-frame p-8 text-center text-sm text-slate-400">
                            No products yet. Add your first product on the left!
                        </div>
                    @endforelse
                </div>
            </div>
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