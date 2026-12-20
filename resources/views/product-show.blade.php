<!DOCTYPE html>
<html lang="en" data-theme="crimson">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} — ByteBazaar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo.png') }}?v=1">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/logo.png') }}?v=1">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}?v=1">
    <link rel="shortcut icon" href="{{ asset('images/logo.png') }}?v=1">
    <style>
        :root,
        html[data-theme="crimson"] {
            --bg-main: #09060a;
            --bg-surface: #130b12;
            --bg-card: #190e18;
            --border-soft: rgba(244, 63, 94, 0.28);
            --accent: #f43f5e;
            --accent-secondary: #fb7185;
            --accent-soft: rgba(244, 63, 94, 0.15);
            --accent-text: #fda4af;
            --glow: rgba(244, 63, 94, 0.28);
            --orb-1: rgba(244, 63, 94, 0.34);
            --orb-2: rgba(251, 113, 133, 0.24);
        }

        html[data-theme="electric"] {
            --bg-main: #050a14;
            --bg-surface: #0b1324;
            --bg-card: #0f1a30;
            --border-soft: rgba(56, 189, 248, 0.30);
            --accent: #38bdf8;
            --accent-secondary: #818cf8;
            --accent-soft: rgba(56, 189, 248, 0.15);
            --accent-text: #7dd3fc;
            --glow: rgba(56, 189, 248, 0.28);
            --orb-1: rgba(56, 189, 248, 0.34);
            --orb-2: rgba(129, 140, 248, 0.24);
        }

        html[data-theme="emerald"] {
            --bg-main: #050d0a;
            --bg-surface: #0a1914;
            --bg-card: #0f221b;
            --border-soft: rgba(16, 185, 129, 0.30);
            --accent: #10b981;
            --accent-secondary: #2dd4bf;
            --accent-soft: rgba(16, 185, 129, 0.15);
            --accent-text: #6ee7b7;
            --glow: rgba(16, 185, 129, 0.28);
            --orb-1: rgba(16, 185, 129, 0.34);
            --orb-2: rgba(45, 212, 191, 0.24);
        }

        body {
            background-color: var(--bg-main);
            color: #f8fafc;
            transition: background-color 0.25s ease, color 0.25s ease;
            overflow-x: hidden;
        }

        /* Live Animated Background Keyframes */
        @keyframes orbFloatA {

            0%,
            100% {
                transform: translate3d(0, 0, 0) scale(1);
                opacity: 0.75;
            }

            50% {
                transform: translate3d(85px, 55px, 0) scale(1.18);
                opacity: 1;
            }
        }

        @keyframes orbFloatB {

            0%,
            100% {
                transform: translate3d(0, 0, 0) scale(1);
                opacity: 0.65;
            }

            50% {
                transform: translate3d(-80px, -60px, 0) scale(1.22);
                opacity: 0.95;
            }
        }

        @keyframes gridGlide {
            0% {
                background-position: 0 0, 0 0;
            }

            100% {
                background-position: 56px 56px, 56px 56px;
            }
        }

        @keyframes lightBeamShift {

            0%,
            100% {
                transform: translate3d(-25%, -15%, 0) rotate(-18deg);
                opacity: 0.35;
            }

            50% {
                transform: translate3d(20%, 12%, 0) rotate(-18deg);
                opacity: 0.7;
            }
        }

        .prod-orb-a {
            background: radial-gradient(circle, var(--orb-1) 0%, transparent 70%);
            animation: orbFloatA 10s ease-in-out infinite;
        }

        .prod-orb-b {
            background: radial-gradient(circle, var(--orb-2) 0%, transparent 70%);
            animation: orbFloatB 13s ease-in-out infinite;
        }

        .prod-grid {
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.045) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
            background-size: 56px 56px;
            animation: gridGlide 16s linear infinite;
            mask-image: radial-gradient(ellipse at center, rgba(0, 0, 0, 0.85) 20%, rgba(0, 0, 0, 0.12) 85%);
        }

        .prod-beam {
            background: linear-gradient(90deg,
                    transparent 0%,
                    var(--accent-soft) 45%,
                    rgba(255, 255, 255, 0.05) 50%,
                    var(--accent-soft) 55%,
                    transparent 100%);
            animation: lightBeamShift 14s ease-in-out infinite;
        }

        .bb-surface {
            background-color: var(--bg-surface);
            border-color: var(--border-soft);
        }

        .bb-card {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.03) 0%, transparent 45%), var(--bg-card);
            border: 1px solid var(--border-soft);
            box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.08), 0 14px 34px -14px rgba(0, 0, 0, 0.8);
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
            box-shadow: 0 10px 24px -8px var(--glow);
        }

        .bb-btn-buy-now {
            background-color: var(--accent);
            color: #ffffff;
            box-shadow: 0 0 22px -2px var(--glow);
        }

        .bb-btn-buy-now:hover {
            filter: brightness(1.12);
            transform: translateY(-1px);
        }

        .theme-btn.active {
            background-color: var(--accent);
            color: #ffffff;
            border-color: var(--accent);
        }

        .gallery-thumb-btn {
            border-color: rgba(255, 255, 255, 0.12);
        }

        .gallery-thumb-btn:hover {
            border-color: rgba(255, 255, 255, 0.35);
        }

        .gallery-thumb-btn.is-active-thumb {
            border-color: var(--accent);
            box-shadow: 0 0 0 2px var(--accent-soft);
        }
    </style>
</head>

<body class="min-h-screen antialiased flex flex-col relative">

    {{-- Live Animated Showcase Background --}}
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden" aria-hidden="true">
        <div class="prod-orb-a w-[520px] h-[520px] rounded-full -top-28 -left-24 absolute blur-3xl"></div>
        <div class="prod-orb-b w-[560px] h-[560px] rounded-full bottom-[-140px] right-[-120px] absolute blur-3xl"></div>
        <div class="prod-beam w-[150%] h-[150%] -top-40 -left-40 absolute blur-2xl"></div>
        <div class="prod-grid inset-0 absolute"></div>
    </div>

    @php
    $cartCount = array_sum(session('cart', []));
    $hasDiscount = !is_null($product->discount_price) && $product->discount_price < $product->price;
        $finalPrice = $hasDiscount ? $product->discount_price : $product->price;

        $availableImageFiles = [];
        $imagesDir = public_path('images');
        if (is_dir($imagesDir)) {
        foreach (scandir($imagesDir) as $entry) {
        if ($entry === '.' || $entry === '..' || $entry === 'logo.png') {
        continue;
        }
        $full = $imagesDir . DIRECTORY_SEPARATOR . $entry;
        if (is_file($full)) {
        $availableImageFiles[$entry] = 'images/' . $entry;
        $availableImageFiles[strtolower($entry)] = 'images/' . $entry;
        }
        }
        }

        $resolveImageUrl = function (?string $path, ?string $categoryName = null) use ($availableImageFiles): ?string {
        $findInPublicImages = function (string $target) use ($availableImageFiles): ?string {
        $base = basename($target);
        if ($base === '') {
        return null;
        }
        if (isset($availableImageFiles[$base])) {
        return asset($availableImageFiles[$base]);
        }
        if (isset($availableImageFiles[strtolower($base)])) {
        return asset($availableImageFiles[strtolower($base)]);
        }
        $stem = pathinfo($base, PATHINFO_FILENAME);
        foreach (['jpg', 'jpeg', 'png', 'webp', 'JPG', 'JPEG', 'PNG', 'WEBP'] as $ext) {
        $candidate = $stem . '.' . $ext;
        if (isset($availableImageFiles[$candidate])) {
        return asset($availableImageFiles[$candidate]);
        }
        }
        return null;
        };

        if ($path) {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
        }
        $cleanPath = ltrim(preg_replace('#^public/#', '', $path), '/');
        if (file_exists(public_path($cleanPath))) {
        return asset($cleanPath);
        }
        if (file_exists(public_path('storage/' . $cleanPath))) {
        return asset('storage/' . $cleanPath);
        }
        $matched = $findInPublicImages($cleanPath);
        if ($matched) {
        return $matched;
        }
        }

        $catLower = strtolower((string) $categoryName);
        if (str_contains($catLower, 'laptop')) {
        return $findInPublicImages('laptop.jpg');
        }
        if (str_contains($catLower, 'audio') || str_contains($catLower, 'earbud')) {
        return $findInPublicImages('earbuds.jpg');
        }
        if (str_contains($catLower, 'ram') || str_contains($catLower, 'memory') || str_contains($catLower, 'part')) {
        return $findInPublicImages('ram.jpg');
        }

        foreach (['laptop.jpg', 'ram.jpg', 'earbuds.jpg'] as $fallbackName) {
        $fb = $findInPublicImages($fallbackName);
        if ($fb) {
        return $fb;
        }
        }

        return null;
        };

        $mainImageSrc = $resolveImageUrl($product->image, $product->category?->name);

        $rawGallery = is_array($product->gallery_images ?? null) ? $product->gallery_images : [];
        $galleryThumbnails = [];

        foreach ($rawGallery as $gPath) {
        $gUrl = $resolveImageUrl(is_string($gPath) ? $gPath : null, $product->category?->name);
        if ($gUrl && !in_array($gUrl, $galleryThumbnails, true)) {
        $galleryThumbnails[] = $gUrl;
        }
        }

        if ($mainImageSrc && empty($galleryThumbnails)) {
        $galleryThumbnails[] = $mainImageSrc;
        }

        while (count($galleryThumbnails) < 4 && $mainImageSrc) {
            $galleryThumbnails[]=$mainImageSrc;
            }

            $galleryThumbnails=array_slice($galleryThumbnails, 0, 4);
            $initialHeroSrc=$galleryThumbnails[0] ?? $mainImageSrc;
            @endphp

            <header class="border-b bb-surface/90 backdrop-blur sticky top-0 z-30">
            <div class="max-w-7xl mx-auto px-4 py-3.5 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-5">
                    <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight text-white flex items-center gap-1">
                        <span>Byte</span><span class="bb-accent-text">Bazaar</span>
                    </a>
                    <a href="{{ route('home') }}" class="text-xs sm:text-sm text-slate-300 hover:text-white transition">
                        &larr; Back to Gear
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

            <main class="flex-1 max-w-7xl w-full mx-auto px-4 py-8 relative z-10">
                @if (session('success'))
                <div class="mb-6 rounded-xl border border-emerald-500/35 bg-emerald-500/15 px-4 py-3 text-sm text-emerald-200 flex items-center justify-between gap-4">
                    <span>{{ session('success') }}</span>
                    <a href="{{ route('cart.index') }}" class="underline font-semibold whitespace-nowrap">Go to Cart &rarr;</a>
                </div>
                @endif

                @if (session('error'))
                <div class="mb-6 rounded-xl border border-rose-500/35 bg-rose-500/15 px-4 py-3 text-sm text-rose-200">
                    {{ session('error') }}
                </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    {{-- Left: Product Main Image + 4 Gallery Thumbnail Boxes --}}
                    <div class="lg:col-span-6 rounded-2xl bb-card p-5 md:p-6">
                        <div id="main-image-stage" class="rounded-xl overflow-hidden bg-black/50 border border-white/10 aspect-[4/3] relative flex items-center justify-center">
                            @if ($initialHeroSrc)
                            <img id="main-product-image"
                                src="{{ $initialHeroSrc }}"
                                alt="{{ $product->name }}"
                                class="w-full h-full object-cover transition-transform duration-200 ease-out cursor-zoom-in">
                            @else
                            <div class="text-center p-6">
                                <span class="block text-xs uppercase tracking-widest bb-accent-soft-text font-semibold">
                                    {{ $product->category?->name ?? 'ByteBazaar' }}
                                </span>
                                <span class="block text-xs text-slate-500 mt-1">No Image Available</span>
                            </div>
                            @endif
                        </div>

                        @if (!empty($galleryThumbnails))
                        <div class="mt-4 grid grid-cols-4 gap-3" id="product-thumbnails">
                            @foreach ($galleryThumbnails as $idx => $thumbSrc)
                            <button type="button"
                                data-thumb-src="{{ $thumbSrc }}"
                                aria-label="{{ $product->name }} — Image {{ $idx + 1 }}"
                                class="gallery-thumb-btn {{ $idx === 0 ? 'is-active-thumb' : '' }} rounded-xl overflow-hidden border bg-black/45 p-1 cursor-pointer transition">
                                <div class="aspect-square rounded-lg overflow-hidden bg-black/50">
                                    <img src="{{ $thumbSrc }}"
                                        alt="{{ $product->name }} thumbnail {{ $idx + 1 }}"
                                        class="w-full h-full object-cover">
                                </div>
                            </button>
                            @endforeach
                        </div>
                        @endif
                    </div>

                    {{-- Right: Product Details, Specs & Purchase Actions --}}
                    <div class="lg:col-span-6 rounded-2xl bb-card p-6 md:p-8 space-y-5">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                            <span class="px-3 py-1 rounded-full font-semibold bb-pill">
                                {{ $product->category?->name ?? 'Tech Gear' }}
                            </span>

                            <div class="flex items-center gap-2">
                                @if ($hasDiscount)
                                <span class="px-2.5 py-0.5 rounded bg-amber-500/15 text-amber-300 font-semibold">
                                    Special Offer
                                </span>
                                @endif
                                @if ($product->stock <= 2 && $product->stock > 0)
                                    <span class="px-2.5 py-0.5 rounded bg-amber-500/15 text-amber-300 font-semibold">
                                        Low Stock
                                    </span>
                                    @elseif ($product->stock === 0)
                                    <span class="px-2.5 py-0.5 rounded bg-rose-500/15 text-rose-300 font-semibold">
                                        Out of Stock
                                    </span>
                                    @endif
                                    <span class="text-slate-300">
                                        Available Stock: <strong class="text-white">{{ $product->stock }}</strong>
                                    </span>
                            </div>
                        </div>

                        <div>
                            <h1 class="text-2xl md:text-3xl font-extrabold text-white tracking-tight leading-snug">
                                {{ $product->name }}
                            </h1>
                            @if ($product->brand)
                            <p class="text-xs text-slate-400 mt-1">Brand: <span class="text-slate-200 font-medium">{{ $product->brand }}</span></p>
                            @endif
                        </div>

                        <div class="flex items-baseline gap-3 pt-1">
                            <span class="text-2xl md:text-3xl font-extrabold bb-accent-text">
                                LKR {{ number_format($finalPrice, 2) }}
                            </span>
                            @if ($hasDiscount)
                            <span class="text-sm text-slate-500 line-through">
                                LKR {{ number_format($product->price, 2) }}
                            </span>
                            @endif
                        </div>

                        <p class="text-sm text-slate-300 leading-relaxed border-t border-white/10 pt-4">
                            {{ $product->description }}
                        </p>

                        @if (!empty($product->specs) && is_array($product->specs))
                        <div class="border-t border-white/10 pt-4">
                            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Specifications</h2>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach ($product->specs as $key => $val)
                                <div class="rounded-xl bg-black/40 border border-white/10 px-3.5 py-2.5 text-xs">
                                    <span class="block text-slate-400">{{ $key }}</span>
                                    <span class="font-semibold text-white mt-0.5 block">{{ $val }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div class="border-t border-white/10 pt-5 space-y-3.5">
                            @if ($product->stock > 0)
                            <div class="flex items-center gap-3">
                                <label for="product-qty" class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                    Quantity
                                </label>
                                <input
                                    id="product-qty"
                                    type="number"
                                    value="1"
                                    min="1"
                                    max="{{ $product->stock }}"
                                    class="w-24 rounded-xl bg-black/50 border border-white/20 px-3 py-2 text-sm font-bold text-white focus:outline-none focus:border-white/45">
                            </div>

                            <div class="flex flex-wrap items-center gap-3">
                                {{-- Highlighted Direct Buy Now --}}
                                <form method="POST" action="{{ route('buy.direct', $product->slug) }}" class="flex-1 min-w-[160px]">
                                    @csrf
                                    <input type="hidden" name="quantity" id="direct-buy-qty" value="1">
                                    <button type="submit"
                                        class="bb-btn-buy-now w-full rounded-xl ring-2 ring-white/30 px-6 py-3 text-sm font-extrabold tracking-wide cursor-pointer transition">
                                        Buy Now
                                    </button>
                                </form>

                                {{-- Add to Cart --}}
                                <form method="POST" action="{{ route('cart.add', $product->slug) }}" class="flex-1 min-w-[160px]">
                                    @csrf
                                    <input type="hidden" name="quantity" id="add-cart-qty" value="1">
                                    <button type="submit"
                                        class="w-full rounded-xl border border-white/20 bg-white/5 hover:bg-white/15 px-5 py-3 text-sm font-bold text-white cursor-pointer transition">
                                        + Add to Cart
                                    </button>
                                </form>

                                <a href="{{ route('cart.index') }}"
                                    class="rounded-xl border border-white/15 bg-black/35 hover:bg-white/10 px-4 py-3 text-sm font-semibold text-slate-300 hover:text-white transition">
                                    View Cart
                                </a>
                            </div>
                            @else
                            <div class="rounded-xl bg-slate-800/80 border border-white/10 px-4 py-3 text-sm font-semibold text-slate-300 text-center">
                                Currently Out of Stock
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </main>

            <script>
                (function() {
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

                    // 4 Gallery Thumbnail Switcher
                    const imageStage = document.getElementById('main-image-stage');
                    const mainImg = document.getElementById('main-product-image');
                    const thumbBtns = document.querySelectorAll('.gallery-thumb-btn');

                    if (mainImg && thumbBtns.length) {
                        thumbBtns.forEach((btn) => {
                            btn.addEventListener('click', () => {
                                const src = btn.getAttribute('data-thumb-src');
                                if (src) {
                                    mainImg.src = src;
                                }

                                thumbBtns.forEach((other) => {
                                    other.classList.toggle('is-active-thumb', other === btn);
                                });
                            });
                        });
                    }

                    // Interactive Hover Zoom on Main Image
                    if (imageStage && mainImg) {
                        imageStage.addEventListener('mousemove', (e) => {
                            const rect = imageStage.getBoundingClientRect();
                            const x = ((e.clientX - rect.left) / rect.width) * 100;
                            const y = ((e.clientY - rect.top) / rect.height) * 100;
                            mainImg.style.transformOrigin = `${x}% ${y}%`;
                            mainImg.style.transform = 'scale(1.65)';
                        });

                        imageStage.addEventListener('mouseleave', () => {
                            mainImg.style.transformOrigin = 'center center';
                            mainImg.style.transform = 'scale(1)';
                        });
                    }

                    // Sync Quantity across Buy Now & Add to Cart forms
                    const qtyInput = document.getElementById('product-qty');
                    const directQtyInput = document.getElementById('direct-buy-qty');
                    const cartQtyInput = document.getElementById('add-cart-qty');

                    if (qtyInput) {
                        qtyInput.addEventListener('input', () => {
                            const max = parseInt(qtyInput.max || '1', 10);
                            let val = parseInt(qtyInput.value || '1', 10);
                            if (isNaN(val) || val < 1) val = 1;
                            if (val > max) val = max;

                            if (directQtyInput) directQtyInput.value = val;
                            if (cartQtyInput) cartQtyInput.value = val;
                        });
                    }
                })();
            </script>
</body>

</html>