<!DOCTYPE html>
<html lang="en" data-theme="crimson">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ByteBazaar — Laptops, PC Parts & Tech Gear</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo.png') }}?v=1">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/logo.png') }}?v=1">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}?v=1">
    <link rel="shortcut icon" href="{{ asset('images/logo.png') }}?v=1">
    <style>
        :root,
        html[data-theme="crimson"] {
            --bg-main: #080408;
            --bg-surface: #120811;
            --bg-card: #180b17;
            --border-soft: rgba(244, 63, 94, 0.28);
            --border-strong: rgba(244, 63, 94, 0.62);
            --accent: #f43f5e;
            --accent-secondary: #fb7185;
            --accent-soft: rgba(244, 63, 94, 0.16);
            --accent-text: #fda4af;
            --glow: rgba(244, 63, 94, 0.34);
            --beam: rgba(244, 63, 94, 0.22);
        }

        html[data-theme="electric"] {
            --bg-main: #040812;
            --bg-surface: #091122;
            --bg-card: #0d172e;
            --border-soft: rgba(56, 189, 248, 0.30);
            --border-strong: rgba(56, 189, 248, 0.65);
            --accent: #38bdf8;
            --accent-secondary: #818cf8;
            --accent-soft: rgba(56, 189, 248, 0.16);
            --accent-text: #7dd3fc;
            --glow: rgba(56, 189, 248, 0.34);
            --beam: rgba(56, 189, 248, 0.24);
        }

        html[data-theme="emerald"] {
            --bg-main: #040b08;
            --bg-surface: #081611;
            --bg-card: #0c1f18;
            --border-soft: rgba(16, 185, 129, 0.30);
            --border-strong: rgba(16, 185, 129, 0.65);
            --accent: #10b981;
            --accent-secondary: #2dd4bf;
            --accent-soft: rgba(16, 185, 129, 0.16);
            --accent-text: #6ee7b7;
            --glow: rgba(16, 185, 129, 0.34);
            --beam: rgba(16, 185, 129, 0.24);
        }

        body {
            background-color: var(--bg-main);
            color: #f8fafc;
            transition: background-color 0.25s ease, color 0.25s ease;
            overflow-x: hidden;
        }

        /* Sci-Fi Navbar Animated Layer */
        @keyframes navScanSweep {
            0% {
                transform: translateX(-120%) skewX(-24deg);
                opacity: 0;
            }

            20% {
                opacity: 0.85;
            }

            80% {
                opacity: 0.85;
            }

            100% {
                transform: translateX(220%) skewX(-24deg);
                opacity: 0;
            }
        }

        @keyframes navPulseLine {

            0%,
            100% {
                opacity: 0.45;
                box-shadow: 0 0 8px var(--glow);
            }

            50% {
                opacity: 1;
                box-shadow: 0 0 18px var(--accent);
            }
        }

        .scifi-navbar {
            position: sticky;
            top: 0;
            z-index: 30;
            background: linear-gradient(180deg, rgba(12, 14, 24, 0.92), var(--bg-surface));
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border-soft);
            overflow: hidden;
        }

        .scifi-nav-grid {
            position: absolute;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 28px 28px;
            opacity: 0.55;
        }

        .scifi-nav-sweep {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 34%;
            pointer-events: none;
            background: linear-gradient(90deg, transparent, var(--beam), transparent);
            animation: navScanSweep 5.5s ease-in-out infinite;
        }

        .scifi-nav-bottom-rail {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 2px;
            pointer-events: none;
            background: linear-gradient(90deg, transparent, var(--accent), var(--accent-secondary), transparent);
            animation: navPulseLine 3s ease-in-out infinite;
        }

        .bb-surface {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.035) 0%, transparent 100%), var(--bg-surface);
            border-color: var(--border-soft);
            box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.07), 0 14px 34px -16px rgba(0, 0, 0, 0.9);
        }

        .bb-card {
            position: relative;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.04) 0%, transparent 48%), var(--bg-card);
            border: 1px solid var(--border-soft);
            box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.08), 0 14px 30px -12px rgba(0, 0, 0, 0.85);
            transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
        }

        .bb-card:hover {
            transform: translateY(-4px);
            border-color: var(--border-strong);
            box-shadow:
                inset 0 1px 0 0 rgba(255, 255, 255, 0.16),
                0 0 0 1px var(--glow),
                0 18px 36px -12px var(--glow);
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
            filter: brightness(1.09);
            box-shadow: 0 8px 22px -8px var(--glow);
        }

        .bb-btn-buy-now {
            background-color: var(--accent);
            color: #ffffff;
            box-shadow: 0 0 20px -2px var(--glow);
        }

        .bb-btn-buy-now:hover {
            filter: brightness(1.12);
            transform: translateY(-1px);
        }

        .theme-btn.active {
            background-color: var(--accent);
            color: #ffffff;
            border-color: var(--accent);
            box-shadow: 0 0 14px -2px var(--glow);
        }

        .brand-pill.active-brand {
            background-color: var(--accent);
            color: #ffffff;
            border-color: var(--accent);
            box-shadow: 0 6px 16px -6px var(--glow);
        }

        .wishlist-btn.is-saved {
            border-color: var(--accent);
            background-color: var(--accent-soft);
            color: var(--accent-text);
        }

        /* Full-Page Live Background Animations */
        @keyframes driftOrbOne {

            0%,
            100% {
                transform: translate3d(0, 0, 0) scale(1);
                opacity: 0.25;
            }

            50% {
                transform: translate3d(60px, 45px, 0) scale(1.15);
                opacity: 0.42;
            }
        }

        @keyframes driftOrbTwo {

            0%,
            100% {
                transform: translate3d(0, 0, 0) scale(1);
                opacity: 0.20;
            }

            50% {
                transform: translate3d(-55px, -40px, 0) scale(1.18);
                opacity: 0.35;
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
                linear-gradient(to right, rgba(255, 255, 255, 0.035) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.035) 1px, transparent 1px);
            background-size: 64px 64px;
            animation: gridPan 18s linear infinite;
            mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.12));
        }

        @keyframes kenBurnsSlow {
            0% {
                transform: scale(1) translate3d(0, 0, 0);
            }

            100% {
                transform: scale(1.07) translate3d(-1.5%, -1%, 0);
            }
        }

        .banner-bg-img {
            animation: kenBurnsSlow 9s ease-in-out infinite alternate;
        }

        @keyframes fadeSlideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-slide-active {
            animation: fadeSlideIn 0.45s ease forwards;
        }
    </style>
</head>

<body class="min-h-screen antialiased flex flex-col relative" data-open-signin="{{ session('open_signin_modal') ? '1' : '0' }}">

    {{-- Full-Page Live Animated Background Layer --}}
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden" aria-hidden="true">
        <div class="bg-live-orb-1 w-[480px] h-[480px] rounded-full -top-32 -left-24 absolute blur-3xl"></div>
        <div class="bg-live-orb-2 w-[540px] h-[540px] rounded-full bottom-[-140px] right-[-100px] absolute blur-3xl"></div>
        <div class="bg-live-grid inset-0 absolute"></div>
    </div>

    @php
    $cartCount = array_sum(session('cart', []));
    $buyerUser = session('buyer_user');
    $wishlistIds = $wishlistProductIds ?? [];
    $wishlistItemsList = $wishlistProducts ?? collect();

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

    $resolveProductImageUrl = function (?string $path, ?string $categoryName = null) use ($availableImageFiles): ?string {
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

    $bannerSlides = [
    [
    'badge' => 'Laptops • Gaming & AI Rigs',
    'title_prefix' => 'Upgrade Your Rig &',
    'title_accent' => 'Everyday Gear',
    'subtitle' => 'Curated gaming laptops, high-refresh displays, and developer machines with transparent LKR pricing and live stock.',
    'image' => 'https://images.unsplash.com/photo-1603302576837-37561b2e2302?auto=format&fit=crop&w=1600&q=80',
    ],
    [
    'badge' => 'PC Parts • Graphics & Memory',
    'title_prefix' => 'Raw Graphics &',
    'title_accent' => 'Custom Hardware',
    'subtitle' => 'Explore RTX GPUs, high-speed memory modules, and performance components built for serious gaming and creative workflows.',
    'image' => 'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?auto=format&fit=crop&w=1600&q=80',
    ],
    [
    'badge' => 'Peripherals • Precision Audio & Gear',
    'title_prefix' => 'Ultra-Light Control &',
    'title_accent' => 'Wireless Speed',
    'subtitle' => 'Precision wireless mice, mechanical keyboards, and crisp audio gear engineered for responsiveness and comfort.',
    'image' => 'https://images.unsplash.com/photo-1593640408182-31c70c8268f5?auto=format&fit=crop&w=1600&q=80',
    ],
    ];

    $dealProducts = $products->filter(function ($p) {
    return !is_null($p->discount_price) && $p->discount_price < $p->price;
        })->take(3);

        $brands = $products->pluck('brand')
        ->filter(fn($b) => !empty(trim((string) $b)))
        ->map(fn($b) => trim((string) $b))
        ->unique()
        ->values();

        $reviews = [
        [
        'name' => 'Kasun Perera',
        'location' => 'Colombo 07',
        'rating' => '5.0 ★',
        'product' => 'MSI GeForce RTX 5080 16G',
        'comment' => 'Sealed box, genuine serial, and super fast delivery. Invoice came right to my email with full breakdown.',
        ],
        [
        'name' => 'Dilini Rathnayake',
        'location' => 'Kandy',
        'rating' => '5.0 ★',
        'product' => 'Gaming Laptop & Gear',
        'comment' => 'Clear LKR pricing with zero hidden charges. Tracking my order in My Orders and paying via card was effortless.',
        ],
        [
        'name' => 'Nadeesha Silva',
        'location' => 'Galle',
        'rating' => '4.9 ★',
        'product' => 'Custom PC Components',
        'comment' => 'Live stock status saved me time—ordered an in-stock part and got quick WhatsApp support when confirming specs.',
        ],
        ];
        @endphp

        {{-- Sci-Fi Animated Navbar --}}
        <header class="scifi-navbar">
            <div class="scifi-nav-grid" aria-hidden="true"></div>
            <div class="scifi-nav-sweep" aria-hidden="true"></div>
            <canvas id="scifi-nav-canvas" class="absolute inset-0 w-full h-full pointer-events-none opacity-65" aria-hidden="true"></canvas>
            <div class="scifi-nav-bottom-rail" aria-hidden="true"></div>

            <div class="max-w-7xl mx-auto px-4 py-3.5 flex flex-wrap items-center justify-between gap-4 relative z-10">
                <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight text-white flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full animate-ping" style="background-color: var(--accent)"></span>
                    <span>Byte<span class="bb-accent-text">Bazaar</span></span>
                    <span class="hidden sm:inline-block text-[10px] font-mono uppercase tracking-widest px-2 py-0.5 rounded bb-pill">
                        SYS.ONLINE
                    </span>
                </a>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" id="open-wishlist-btn"
                        class="px-3.5 py-1.5 rounded-full text-xs font-semibold border border-white/15 bg-black/45 text-slate-200 hover:border-white/35 hover:bg-white/10 cursor-pointer transition">
                        Wishlist (<span id="wishlist-count-badge">{{ count($wishlistIds) }}</span>)
                    </button>

                    <a href="{{ route('cart.index') }}"
                        class="px-3.5 py-1.5 rounded-full text-xs font-semibold bb-pill hover:brightness-110 transition">
                        Cart ({{ $cartCount }})
                    </a>

                    @if ($buyerUser)
                    <a href="{{ route('orders.index') }}"
                        class="px-3.5 py-1.5 rounded-full text-xs font-semibold border border-white/15 bg-black/45 text-slate-200 hover:text-white hover:bg-white/10 transition">
                        My Orders
                    </a>
                    <div class="hidden xl:flex items-center gap-2 px-3 py-1 rounded-full bg-black/45 border border-white/10">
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
                            class="px-3 py-1.5 rounded-full text-xs font-semibold border border-white/15 bg-black/35 text-slate-300 hover:text-white hover:bg-white/5 cursor-pointer transition">
                            Sign Out
                        </button>
                    </form>
                    @else
                    <button type="button" id="open-signin-btn"
                        class="px-3.5 py-1.5 rounded-full text-xs font-semibold border border-white/20 bg-black/45 text-white hover:bg-white/10 cursor-pointer transition">
                        Sign In
                    </button>
                    @endif

                    <div class="h-4 w-px bg-white/10 mx-1 hidden sm:block"></div>

                    <div class="flex items-center gap-1.5 bg-black/50 border border-white/10 rounded-full p-1">
                        <button type="button" data-set-theme="crimson"
                            class="theme-btn px-2.5 py-1 rounded-full text-[11px] font-semibold border border-transparent text-slate-300 hover:text-white cursor-pointer transition">
                            Crimson
                        </button>
                        <button type="button" data-set-theme="electric"
                            class="theme-btn px-2.5 py-1 rounded-full text-[11px] font-semibold border border-transparent text-slate-300 hover:text-white cursor-pointer transition">
                            Electric Blue
                        </button>
                        <button type="button" data-set-theme="emerald"
                            class="theme-btn px-2.5 py-1 rounded-full text-[11px] font-semibold border border-transparent text-slate-300 hover:text-white cursor-pointer transition">
                            Emerald
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 relative z-10">
            {{-- Live Toast / Flash Banner --}}
            <div id="live-toast-banner" class="hidden max-w-7xl mx-auto px-4 pt-5">
                <div id="live-toast-box" class="rounded-xl border border-emerald-500/30 bg-emerald-500/15 px-4 py-3 text-sm text-emerald-200 flex items-center justify-between gap-4">
                    <span id="live-toast-text"></span>
                    <button type="button" id="close-live-toast" class="text-xs underline font-semibold cursor-pointer">Dismiss</button>
                </div>
            </div>

            @if (session('success') || session('error') || $errors->any())
            <div class="max-w-7xl mx-auto px-4 pt-5">
                @if (session('success'))
                <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/15 px-4 py-3 text-sm text-emerald-200 flex items-center justify-between gap-4">
                    <span>{{ session('success') }}</span>
                    <a href="{{ route('cart.index') }}" class="underline font-semibold whitespace-nowrap">View Cart &rarr;</a>
                </div>
                @endif
                @if (session('error'))
                <div class="rounded-xl border border-rose-500/30 bg-rose-500/15 px-4 py-3 text-sm text-rose-200">
                    {{ session('error') }}
                </div>
                @endif
                @if ($errors->any())
                <div class="rounded-xl border border-rose-500/30 bg-rose-500/15 px-4 py-3 text-sm text-rose-200">
                    {{ $errors->first() }}
                </div>
                @endif
            </div>
            @endif

            {{-- Auto-Rotating Image Hero Banner + Live Search Form --}}
            <section class="max-w-7xl mx-auto px-4 pt-8 pb-6">
                <div id="hero-carousel" class="rounded-2xl border bb-surface p-7 sm:p-9 md:p-12 relative overflow-hidden min-h-[380px] flex flex-col justify-between">
                    {{-- Background Banner Images per Slide --}}
                    @foreach ($bannerSlides as $idx => $slide)
                    <div class="hero-bg-layer absolute inset-0 z-0 transition-opacity duration-700 {{ $idx === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}" data-bg-slide="{{ $idx }}">
                        <img src="{{ $slide['image'] }}"
                            alt="{{ $slide['title_prefix'] }} {{ $slide['title_accent'] }}"
                            class="banner-bg-img w-full h-full object-cover opacity-35">
                        <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/70 to-black/35"></div>
                    </div>
                    @endforeach

                    {{-- Foreground Slide Text --}}
                    <div class="relative z-10">
                        @foreach ($bannerSlides as $idx => $slide)
                        <div class="hero-slide {{ $idx === 0 ? 'hero-slide-active' : 'hidden' }}" data-slide="{{ $idx }}">
                            <span class="inline-block text-xs font-bold uppercase tracking-wider px-3.5 py-1 rounded-full bb-pill mb-3.5">
                                {{ $slide['badge'] }}
                            </span>
                            @if ($idx === 0)
                            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-white tracking-tight leading-tight">
                                {{ $slide['title_prefix'] }} <span class="bb-accent-text">{{ $slide['title_accent'] }}</span>
                            </h1>
                            @else
                            <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-white tracking-tight leading-tight">
                                {{ $slide['title_prefix'] }} <span class="bb-accent-text">{{ $slide['title_accent'] }}</span>
                            </h2>
                            @endif
                            <p class="text-slate-200/90 mt-3 max-w-2xl text-sm md:text-base leading-relaxed">
                                {{ $slide['subtitle'] }}
                            </p>
                        </div>
                        @endforeach

                        {{-- Live Search Bar --}}
                        <form id="search-filter-form" action="{{ route('home') }}" method="GET" class="mt-6 flex flex-col sm:flex-row gap-3 max-w-2xl">
                            @if (!empty($selectedCategory))
                            <input type="hidden" name="category" value="{{ $selectedCategory }}">
                            @endif

                            <input
                                id="live-search-input"
                                type="text"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Live search laptops, RTX, DDR4, Sony, specs..."
                                autocomplete="off"
                                class="flex-1 rounded-xl bg-black/60 backdrop-blur border border-white/20 px-4 py-2.5 text-sm text-white placeholder-slate-400 focus:outline-none focus:border-white/45 transition">

                            <button
                                type="submit"
                                class="rounded-xl bb-btn-primary px-6 py-2.5 text-sm font-bold cursor-pointer transition">
                                Search
                            </button>

                            <button
                                type="button"
                                id="clear-live-search-btn"
                                class="rounded-xl border border-white/20 bg-black/50 px-4 py-2.5 text-sm font-medium text-slate-200 hover:border-white/40 text-center cursor-pointer transition {{ $search !== '' || !empty($selectedCategory) ? '' : 'hidden' }}">
                                Reset
                            </button>
                        </form>
                    </div>

                    {{-- Bottom Banner Controls + Highlights --}}
                    <div class="relative z-10 mt-8">
                        <div class="flex items-center justify-between gap-4 mb-5">
                            <div class="flex items-center gap-2">
                                @foreach ($bannerSlides as $idx => $slide)
                                <button type="button" data-slide-to="{{ $idx }}" aria-label="Slide {{ $idx + 1 }}"
                                    class="slide-dot h-2.5 {{ $idx === 0 ? 'w-8 bb-btn-primary' : 'w-2.5 bg-white/30 hover:bg-white/55' }} rounded-full cursor-pointer transition-all"></button>
                                @endforeach
                            </div>

                            <div class="flex items-center gap-2">
                                <button type="button" id="prev-slide-btn" aria-label="Previous Banner"
                                    class="w-9 h-9 rounded-xl border border-white/20 bg-black/50 hover:border-white/45 text-xs text-slate-200 cursor-pointer transition">
                                    &larr;
                                </button>
                                <button type="button" id="next-slide-btn" aria-label="Next Banner"
                                    class="w-9 h-9 rounded-xl border border-white/20 bg-black/50 hover:border-white/45 text-xs text-slate-200 cursor-pointer transition">
                                    &rarr;
                                </button>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-white/15 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs text-slate-200">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                <span>Verified Tech &amp; Transparent LKR Pricing</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full animate-pulse" style="background-color: var(--accent)"></span>
                                <span>Live Stock &amp; Instant Cart Checkout</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-amber-300 animate-pulse"></span>
                                <span>Direct Support via WhatsApp &amp; Email</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Categories Filter Strip --}}
            <section class="max-w-7xl mx-auto px-4 py-3">
                <h2 class="text-xs font-extrabold uppercase tracking-widest text-slate-400 mb-3">Shop by Category</h2>
                <div class="flex flex-wrap gap-2.5">
                    <a
                        href="{{ route('home', array_filter(['search' => $search !== '' ? $search : null])) }}"
                        class="px-4 py-2 rounded-xl border text-xs sm:text-sm font-semibold transition {{ empty($selectedCategory) ? 'bb-btn-primary border-transparent shadow-sm' : 'bb-surface text-slate-200 hover:border-white/30 hover:bg-white/5' }}">
                        All Gear
                    </a>

                    @foreach ($categories as $category)
                    @php
                    $isSelected = $selectedCategory === $category->slug;
                    @endphp
                    <a
                        href="{{ route('home', array_filter(['category' => $category->slug, 'search' => $search !== '' ? $search : null])) }}"
                        class="px-4 py-2 rounded-xl border text-xs sm:text-sm font-semibold transition {{ $isSelected ? 'bb-btn-primary border-transparent shadow-sm' : 'bb-surface text-slate-200 hover:border-white/30 hover:bg-white/5' }}">
                        {{ $category->name }}
                    </a>
                    @endforeach
                </div>
            </section>

            {{-- Shop by Top Brands Strip --}}
            @if ($brands->isNotEmpty())
            <section class="max-w-7xl mx-auto px-4 pt-3 pb-2">
                <div class="rounded-2xl border bb-surface px-4 py-3.5 flex flex-wrap items-center justify-between gap-3">
                    <span class="text-xs font-extrabold uppercase tracking-widest text-slate-400">Shop by Brand</span>
                    <div class="flex flex-wrap items-center gap-2" id="brand-filter-bar">
                        <button type="button" data-brand=""
                            class="brand-pill active-brand px-3.5 py-1.5 rounded-lg border border-white/15 text-xs font-semibold text-slate-200 cursor-pointer transition">
                            All Brands
                        </button>
                        @foreach ($brands as $brand)
                        <button type="button" data-brand="{{ \Illuminate\Support\Str::lower($brand) }}"
                            class="brand-pill px-3.5 py-1.5 rounded-lg border border-white/15 bg-black/35 hover:border-white/35 hover:bg-white/5 text-xs font-semibold text-slate-200 cursor-pointer transition">
                            {{ $brand }}
                        </button>
                        @endforeach
                    </div>
                </div>
            </section>
            @endif

            {{-- Hot Deals & Special Offers Strip --}}
            @if ($dealProducts->isNotEmpty())
            <section class="max-w-7xl mx-auto px-4 pt-5 pb-2">
                <div class="rounded-2xl border bb-surface p-5 md:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <div class="flex items-center gap-2.5">
                            <span class="px-2.5 py-1 rounded-md text-[11px] font-extrabold uppercase tracking-wider bg-amber-500/20 text-amber-300 border border-amber-400/30">
                                Hot Deals
                            </span>
                            <h2 class="text-lg font-extrabold text-white tracking-tight">Special Price Drops</h2>
                        </div>
                        <button type="button" id="filter-offers-btn"
                            class="text-xs font-bold bb-accent-soft-text hover:underline cursor-pointer">
                            Show offers only &rarr;
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach ($dealProducts as $deal)
                        @php
                        $discountPct = max(1, (int) round((($deal->price - $deal->discount_price) / $deal->price) * 100));
                        $dealImgSrc = $resolveProductImageUrl($deal->image, $deal->category?->name);
                        @endphp
                        <a href="{{ route('product.show', $deal->slug) }}"
                            class="rounded-xl border border-white/10 bg-black/40 hover:border-white/30 hover:bg-black/55 p-3.5 flex items-center gap-3.5 transition">
                            <div class="w-16 h-16 rounded-xl overflow-hidden bg-black/60 border border-white/10 shrink-0 flex items-center justify-center">
                                @if ($dealImgSrc)
                                <img src="{{ $dealImgSrc }}" alt="{{ $deal->name }}" class="w-full h-full object-cover">
                                @else
                                <span class="text-[10px] text-slate-500">Gear</span>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[10px] font-extrabold px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-300 border border-emerald-500/25">
                                        SAVE {{ $discountPct }}%
                                    </span>
                                    <span class="text-[11px] font-medium {{ $deal->stock > 0 ? 'text-emerald-300/90' : 'text-rose-300/90' }}">
                                        {{ $deal->stock > 0 ? 'In Stock' : 'Sold Out' }}
                                    </span>
                                </div>
                                <p class="text-sm font-bold text-white truncate mt-1.5">{{ $deal->name }}</p>
                                <div class="flex flex-wrap items-baseline gap-2 mt-1">
                                    <span class="text-xs font-extrabold bb-accent-text">LKR {{ number_format($deal->discount_price, 2) }}</span>
                                    <span class="text-[11px] text-slate-500 line-through">LKR {{ number_format($deal->price, 2) }}</span>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </section>
            @endif

            {{-- Products Grid + Smart Filters, Sort & Stock Controls --}}
            <section class="max-w-7xl mx-auto px-4 py-8">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                            @if (!empty($selectedCategory))
                            {{ ucfirst(str_replace('-', ' ', $selectedCategory)) }}
                            @elseif ($search !== '')
                            Search Results for "{{ $search }}"
                            @else
                            Featured &amp; Latest Gear
                            @endif
                        </h2>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <span id="visible-products-count" class="text-xs font-medium text-slate-400 mr-1">
                            {{ $products->count() }} {{ \Illuminate\Support\Str::plural('item', $products->count()) }} found
                        </span>

                        <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-white/15 bg-black/40 text-xs font-medium text-slate-200 cursor-pointer select-none hover:border-white/30 transition">
                            <input type="checkbox" id="in-stock-toggle" class="rounded accent-rose-500">
                            <span>In Stock Only</span>
                        </label>

                        <select id="sort-products-select" aria-label="Sort products"
                            class="rounded-xl border border-white/15 bg-black/50 px-3 py-1.5 text-xs font-semibold text-slate-200 focus:outline-none focus:border-white/40 cursor-pointer">
                            <option value="default" class="bg-slate-900">Sort: Featured</option>
                            <option value="price-asc" class="bg-slate-900">Price: Low to High</option>
                            <option value="price-desc" class="bg-slate-900">Price: High to Low</option>
                            <option value="name-asc" class="bg-slate-900">Name: A to Z</option>
                        </select>
                    </div>
                </div>

                {{-- Smart Price Range Filter Bar --}}
                <div class="rounded-2xl border bb-surface px-4 py-3 mb-6 flex flex-wrap items-center justify-between gap-3 text-xs">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="font-extrabold uppercase tracking-wider text-slate-400">Price Filter (LKR):</span>
                        <input type="number" id="min-price-input" min="0" step="500" placeholder="Min LKR"
                            class="w-28 rounded-lg bg-black/50 border border-white/15 px-2.5 py-1.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-white/40">
                        <span class="text-slate-500">—</span>
                        <input type="number" id="max-price-input" min="0" step="500" placeholder="Max LKR"
                            class="w-28 rounded-lg bg-black/50 border border-white/15 px-2.5 py-1.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-white/40">
                    </div>
                    <button type="button" id="quick-reset-all-btn"
                        class="text-xs font-bold bb-accent-soft-text hover:underline cursor-pointer">
                        Clear all filters
                    </button>
                </div>

                @if ($products->isEmpty())
                <div class="rounded-2xl border bb-surface p-10 text-center">
                    <p class="text-base font-semibold text-white">No matching tech products found.</p>
                    <p class="text-sm text-slate-400 mt-1">Try another keyword or clear your active category filter.</p>
                    <a
                        href="{{ route('home') }}"
                        class="inline-block mt-4 rounded-xl bb-btn-primary px-4 py-2 text-sm font-semibold">
                        Show All Gear
                    </a>
                </div>
                @else
                <div id="products-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($products as $product)
                    @php
                    $hasDiscount = !is_null($product->discount_price) && $product->discount_price < $product->price;
                        $finalPrice = $hasDiscount ? $product->discount_price : $product->price;
                        $isWishlisted = in_array((int) $product->id, $wishlistIds, true);
                        $cardImgSrc = $resolveProductImageUrl($product->image, $product->category?->name);
                        $specsText = !empty($product->specs) && is_array($product->specs)
                        ? \Illuminate\Support\Str::lower(json_encode($product->specs))
                        : '';
                        $searchBlob = \Illuminate\Support\Str::lower(trim(
                        ($product->name ?? '') . ' ' .
                        ($product->brand ?? '') . ' ' .
                        ($product->category?->name ?? '') . ' ' .
                        ($product->description ?? '') . ' ' .
                        $specsText
                        ));
                        @endphp

                        <article class="product-card rounded-2xl border bb-card p-5 flex flex-col justify-between"
                            data-price="{{ (float) $finalPrice }}"
                            data-stock="{{ (int) $product->stock }}"
                            data-brand="{{ \Illuminate\Support\Str::lower(trim((string) ($product->brand ?? ''))) }}"
                            data-offer="{{ $hasDiscount ? '1' : '0' }}"
                            data-name="{{ \Illuminate\Support\Str::lower($product->name) }}"
                            data-search="{{ $searchBlob }}">
                            <div>
                                {{-- Product Image + Wishlist Button --}}
                                <div class="mb-4 rounded-xl overflow-hidden bg-black/45 border border-white/10 aspect-[4/3] flex items-center justify-center relative">
                                    @if ($cardImgSrc)
                                    <a href="{{ route('product.show', $product->slug) }}" class="w-full h-full block">
                                        <img src="{{ $cardImgSrc }}"
                                            alt="{{ $product->name }}"
                                            class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
                                    </a>
                                    @else
                                    <a href="{{ route('product.show', $product->slug) }}" class="text-center p-4 block">
                                        <span class="block text-xs uppercase tracking-widest bb-accent-soft-text font-semibold">
                                            {{ $product->category?->name ?? 'ByteBazaar' }}
                                        </span>
                                        <span class="block text-[11px] text-slate-500 mt-1">Image Not Found</span>
                                    </a>
                                    @endif

                                    <form method="POST" action="{{ route('wishlist.toggle', $product->id) }}" class="wishlist-form absolute top-2.5 right-2.5 z-10" data-product-id="{{ $product->id }}">
                                        @csrf
                                        <button type="submit"
                                            title="{{ $isWishlisted ? 'Remove from Wishlist' : 'Save to Wishlist' }}"
                                            aria-label="{{ $isWishlisted ? 'Remove from Wishlist' : 'Save to Wishlist' }}"
                                            class="wishlist-btn {{ $isWishlisted ? 'is-saved' : '' }} w-9 h-9 rounded-full border border-white/20 bg-black/65 backdrop-blur flex items-center justify-center text-sm text-slate-200 hover:scale-105 cursor-pointer transition">
                                            <span class="wishlist-heart">{{ $isWishlisted ? '♥' : '♡' }}</span>
                                        </button>
                                    </form>
                                </div>

                                <div class="flex items-center justify-between gap-2 text-xs mb-3">
                                    <span class="px-2.5 py-1 rounded-md font-semibold bb-pill">
                                        {{ $product->category?->name ?? 'Tech' }}
                                    </span>
                                    <div class="flex items-center gap-1.5">
                                        @if ($hasDiscount)
                                        <span class="px-2 py-0.5 rounded bg-amber-500/15 text-amber-300 font-semibold">
                                            Offer
                                        </span>
                                        @endif
                                        @if ($product->stock <= 2 && $product->stock > 0)
                                            <span class="px-2 py-0.5 rounded bg-amber-500/15 text-amber-300 font-semibold">
                                                Low Stock
                                            </span>
                                            @elseif ($product->stock === 0)
                                            <span class="px-2 py-0.5 rounded bg-rose-500/15 text-rose-300 font-semibold">
                                                Out of Stock
                                            </span>
                                            @endif
                                            <span class="text-slate-400">Stock: <strong class="text-slate-200">{{ $product->stock }}</strong></span>
                                    </div>
                                </div>

                                <h3 class="text-lg font-extrabold text-white leading-snug">
                                    <a href="{{ route('product.show', $product->slug) }}" class="hover:underline">
                                        {{ $product->name }}
                                    </a>
                                </h3>
                                @if ($product->brand)
                                <p class="text-xs text-slate-400 mt-0.5">Brand: {{ $product->brand }}</p>
                                @endif

                                <p class="text-sm text-slate-300/90 mt-3 leading-relaxed line-clamp-2">
                                    {{ $product->description }}
                                </p>

                                @if (!empty($product->specs))
                                <div class="mt-4 flex flex-wrap gap-1.5">
                                    @foreach (array_slice($product->specs, 0, 4, true) as $key => $val)
                                    <span class="text-[11px] px-2.5 py-1 rounded-md bg-black/40 text-slate-200 border border-white/10">
                                        <strong class="bb-accent-soft-text">{{ $key }}:</strong> {{ $val }}
                                    </span>
                                    @endforeach
                                </div>
                                @endif
                            </div>

                            <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between gap-2">
                                <div>
                                    <div class="text-base font-extrabold bb-accent-text">
                                        LKR {{ number_format($finalPrice, 2) }}
                                    </div>
                                    @if ($hasDiscount)
                                    <div class="text-xs text-slate-500 line-through">
                                        LKR {{ number_format($product->price, 2) }}
                                    </div>
                                    @endif
                                </div>

                                @if ($product->stock > 0)
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <form method="POST" action="{{ route('buy.direct', $product->slug) }}">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit"
                                            class="bb-btn-buy-now text-xs font-extrabold px-3.5 py-2 rounded-lg ring-2 ring-white/30 cursor-pointer transition">
                                            Buy Now
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('cart.add', $product->slug) }}">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit"
                                            class="text-xs font-semibold px-3 py-2 rounded-lg border border-white/20 bg-white/5 hover:bg-white/15 text-slate-200 cursor-pointer transition">
                                            + Cart
                                        </button>
                                    </form>
                                </div>
                                @else
                                <span class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-slate-800 text-slate-400">
                                    Out of Stock
                                </span>
                                @endif
                            </div>
                        </article>
                        @endforeach
                </div>

                <div id="no-filter-matches" class="hidden rounded-2xl border bb-surface p-8 text-center mt-6">
                    <p class="text-base font-semibold text-white">No gear matches your current search or filter selection.</p>
                    <button type="button" id="reset-client-filters-btn"
                        class="mt-3 rounded-xl bb-btn-primary px-4 py-2 text-xs font-bold cursor-pointer">
                        Reset Filters
                    </button>
                </div>
                @endif
            </section>

            {{-- Why Buy From ByteBazaar (Trust & Warranty Strip) --}}
            <section class="max-w-7xl mx-auto px-4 py-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="rounded-2xl border bb-card p-5">
                        <div class="text-xs font-bold uppercase tracking-wider bb-accent-soft-text">Warranty</div>
                        <h3 class="text-base font-bold text-white mt-1">Official Agent Coverage</h3>
                        <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                            Genuine hardware backed by clear warranty terms and hassle-free support.
                        </p>
                    </div>
                    <div class="rounded-2xl border bb-card p-5">
                        <div class="text-xs font-bold uppercase tracking-wider bb-accent-soft-text">Delivery</div>
                        <h3 class="text-base font-bold text-white mt-1">Islandwide Dispatch</h3>
                        <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                            Safe protective packaging across Sri Lanka with live order status tracking.
                        </p>
                    </div>
                    <div class="rounded-2xl border bb-card p-5">
                        <div class="text-xs font-bold uppercase tracking-wider bb-accent-soft-text">Authenticity</div>
                        <h3 class="text-base font-bold text-white mt-1">100% Sealed Gear</h3>
                        <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                            Verified laptops, GPUs, and peripherals with instant digital invoices.
                        </p>
                    </div>
                    <div class="rounded-2xl border bb-card p-5">
                        <div class="text-xs font-bold uppercase tracking-wider bb-accent-soft-text">Payments</div>
                        <h3 class="text-base font-bold text-white mt-1">Flexible Checkout</h3>
                        <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                            Pay smoothly via Card, Bank Transfer, or Cash on Delivery.
                        </p>
                    </div>
                </div>
            </section>

            {{-- Verified Buyer Reviews Section --}}
            <section class="max-w-7xl mx-auto px-4 py-8">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
                    <div>
                        <h2 class="text-xl font-extrabold text-white tracking-tight">Trusted by Builders &amp; Gamers</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Feedback from recent ByteBazaar orders</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bb-pill">4.9 / 5 Average Rating</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @foreach ($reviews as $review)
                    <div class="rounded-2xl border bb-card p-5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="text-xs font-bold text-amber-300">{{ $review['rating'] }}</span>
                                <span class="text-[11px] px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-300 font-semibold">
                                    Verified Buyer
                                </span>
                            </div>
                            <p class="text-sm text-slate-200/90 leading-relaxed">
                                &ldquo;{{ $review['comment'] }}&rdquo;
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between text-xs">
                            <div>
                                <div class="font-bold text-white">{{ $review['name'] }}</div>
                                <div class="text-slate-400">{{ $review['location'] }}</div>
                            </div>
                            <span class="bb-accent-soft-text font-medium truncate max-w-[140px]">{{ $review['product'] }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </section>
        </main>

        {{-- Saved Wishlist Modal --}}
        <div id="wishlist-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-sm px-4">
            <div class="w-full max-w-lg rounded-2xl border bb-card p-6 relative shadow-2xl max-h-[85vh] flex flex-col">
                <div class="flex items-center justify-between pb-3 border-b border-white/10">
                    <div>
                        <h2 class="text-lg font-extrabold text-white">Your Saved Wishlist</h2>
                        <p class="text-xs text-slate-400 mt-0.5">
                            @if ($buyerUser)
                            Saved items synced to your account
                            @else
                            Sign in to save items permanently across sessions
                            @endif
                        </p>
                    </div>
                    <button type="button" id="close-wishlist-btn"
                        class="w-8 h-8 rounded-full border border-white/15 text-slate-300 hover:text-white flex items-center justify-center cursor-pointer">
                        &times;
                    </button>
                </div>

                <div class="mt-4 overflow-y-auto space-y-3 pr-1 flex-1">
                    @if (!$buyerUser)
                    <div class="rounded-xl border border-white/10 bg-black/35 p-5 text-center">
                        <p class="text-sm font-semibold text-white">Sign in to view and save wishlist items.</p>
                        <button type="button" id="wishlist-open-signin-btn"
                            class="mt-3 rounded-xl bb-btn-primary px-4 py-2 text-xs font-bold cursor-pointer">
                            Sign In Now
                        </button>
                    </div>
                    @elseif ($wishlistItemsList->isEmpty())
                    <div class="rounded-xl border border-white/10 bg-black/35 p-6 text-center">
                        <p class="text-sm font-semibold text-white">Your wishlist is empty.</p>
                        <p class="text-xs text-slate-400 mt-1">Tap the heart icon on any product card to save it here.</p>
                    </div>
                    @else
                    @foreach ($wishlistItemsList as $wProduct)
                    @php
                    $wHasDiscount = !is_null($wProduct->discount_price) && $wProduct->discount_price < $wProduct->price;
                        $wPrice = $wHasDiscount ? $wProduct->discount_price : $wProduct->price;
                        @endphp
                        <div class="rounded-xl border border-white/10 bg-black/35 p-3.5 flex items-center justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('product.show', $wProduct->slug) }}" class="text-sm font-bold text-white hover:underline truncate block">
                                    {{ $wProduct->name }}
                                </a>
                                <div class="text-xs font-bold bb-accent-text mt-0.5">
                                    LKR {{ number_format($wPrice, 2) }}
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                @if ($wProduct->stock > 0)
                                <form method="POST" action="{{ route('cart.add', $wProduct->slug) }}">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="rounded-lg bb-btn-primary px-3 py-1.5 text-xs font-bold cursor-pointer">
                                        + Cart
                                    </button>
                                </form>
                                @endif
                                <form method="POST" action="{{ route('wishlist.toggle', $wProduct->id) }}">
                                    @csrf
                                    <button type="submit" class="rounded-lg border border-white/15 px-2.5 py-1.5 text-xs text-slate-300 hover:text-white cursor-pointer">
                                        Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                        @endif
                </div>
            </div>
        </div>

        {{-- Buyer Sign In & Register Modal --}}
        <div id="signin-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-sm px-4">
            <div class="w-full max-w-md rounded-2xl border bb-card p-6 md:p-7 relative shadow-2xl">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-xl font-extrabold text-white">Sign in to ByteBazaar</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Sign in with Google or your account to add to cart and buy.</p>
                    </div>
                    <button type="button" id="close-signin-btn"
                        class="w-8 h-8 rounded-full border border-white/15 text-slate-300 hover:text-white flex items-center justify-center cursor-pointer">
                        &times;
                    </button>
                </div>

                {{-- Social Sign-In Buttons --}}
                <div class="space-y-2.5">
                    <a href="{{ route('buyer.google.redirect') }}"
                        class="w-full rounded-xl border border-white/15 bg-white/5 hover:bg-white/10 px-4 py-2.5 text-sm font-semibold text-white flex items-center justify-center gap-2.5 transition">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M21.35 11.1h-9.17v2.73h6.51c-.33 3.81-3.5 5.44-6.5 5.44C8.36 19.27 5 16.25 5 12c0-4.1 3.2-7.27 7.2-7.27 3.09 0 4.9 1.97 4.9 1.97L19 4.72S16.56 2 12.1 2C6.42 2 2.03 6.8 2.03 12c0 5.05 4.13 10 10.22 10 5.35 0 9.25-3.67 9.25-9.09 0-1.15-.15-1.81-.15-1.81Z" />
                        </svg>
                        <span>Continue with Google</span>
                    </a>

                    <form method="POST" action="{{ route('buyer.login') }}">
                        @csrf
                        <input type="hidden" name="provider" value="apple">
                        <button type="submit"
                            class="w-full rounded-xl border border-white/15 bg-white/5 hover:bg-white/10 px-4 py-2.5 text-sm font-semibold text-white flex items-center justify-center gap-2.5 cursor-pointer transition">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M16.365 1.43c0 1.14-.493 2.27-1.177 3.08-.744.9-1.99 1.57-2.987 1.57-.12 0-.23-.02-.3-.03-.01-.06-.04-.22-.04-.39 0-1.15.572-2.27 1.206-2.98.804-.94 2.142-1.64 3.248-1.68.03.13.05.28.05.43zm4.565 15.71c-.03.07-.463 1.58-1.518 3.12-.945 1.34-1.94 2.71-3.43 2.71-1.517 0-1.9-.88-3.63-.88-1.698 0-2.302.91-3.67.91-1.377 0-2.332-1.26-3.428-2.8-1.287-1.82-2.323-4.63-2.323-7.28 0-4.28 2.797-6.55 5.552-6.55 1.448 0 2.675.95 3.6.95.865 0 2.222-1.01 3.902-1.01.613 0 2.886.06 4.374 2.19-.13.09-2.383 1.37-2.383 4.19 0 3.26 2.854 4.42 2.955 4.45z" />
                            </svg>
                            <span>Continue with Apple</span>
                        </button>
                    </form>
                </div>

                <div class="my-4 flex items-center gap-3 text-xs text-slate-500">
                    <div class="flex-1 h-px bg-white/10"></div>
                    <span>or with email</span>
                    <div class="flex-1 h-px bg-white/10"></div>
                </div>

                {{-- Auth Mode Tabs: Sign In / Create Account --}}
                <div class="grid grid-cols-2 gap-2 mb-4">
                    <button type="button" id="auth-tab-login" onclick="switchAuthTab('login')"
                        class="py-2 rounded-xl text-xs font-bold bb-btn-primary cursor-pointer transition">
                        Sign In
                    </button>
                    <button type="button" id="auth-tab-register" onclick="switchAuthTab('register')"
                        class="py-2 rounded-xl text-xs font-bold border border-white/15 text-slate-300 hover:text-white cursor-pointer transition">
                        Create Account
                    </button>
                </div>

                {{-- Sign In Form --}}
                <form id="auth-form-login" method="POST" action="{{ route('buyer.login') }}" class="space-y-3">
                    @csrf
                    <input type="hidden" name="provider" value="email">
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com"
                            class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-white/40">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Password</label>
                        <input type="password" name="password" required placeholder="••••••••"
                            class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-white/40">
                    </div>
                    <button type="submit" class="w-full rounded-xl bb-btn-primary py-2.5 text-sm font-bold cursor-pointer transition">
                        Sign In
                    </button>
                </form>

                {{-- Register Form --}}
                <form id="auth-form-register" method="POST" action="{{ route('buyer.register') }}" class="space-y-3 hidden">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Your full name"
                            class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-white/40">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com"
                            class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-white/40">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Password (min 6 chars)</label>
                        <input type="password" name="password" required placeholder="••••••••"
                            class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-white/40">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Confirm Password</label>
                        <input type="password" name="password_confirmation" required placeholder="••••••••"
                            class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-white/40">
                    </div>
                    <button type="submit" class="w-full rounded-xl bb-btn-primary py-2.5 text-sm font-bold cursor-pointer transition">
                        Register &amp; Continue
                    </button>
                </form>
            </div>
        </div>

        {{-- Floating WhatsApp Support Button --}}
        <a href="https://wa.me/94750280510?text={{ urlencode('Hi ByteBazaar, I need help choosing tech gear.') }}"
            target="_blank" rel="noopener"
            aria-label="Chat with Tech Advisor on WhatsApp"
            class="fixed bottom-5 right-5 z-40 px-4 py-2.5 rounded-full bb-btn-primary shadow-xl flex items-center gap-2 text-xs font-bold hover:scale-105 transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2zm5.77 14.08c-.24.68-1.41 1.3-1.94 1.38-.52.08-1.18.11-1.91-.12-.44-.14-1.01-.33-1.73-.65-3.05-1.32-5.04-4.39-5.19-4.59-.15-.2-1.24-1.65-1.24-3.15s.79-2.23 1.07-2.54c.28-.31.61-.39.81-.39.2 0 .41 0 .59.01.19.01.44-.07.69.52.24.59.82 2.01.89 2.16.07.15.12.32.02.52-.1.2-.15.32-.29.5-.15.18-.31.4-.44.53-.15.15-.3.31-.13.6.17.29.76 1.25 1.63 2.02 1.12 1 2.06 1.31 2.35 1.46.29.15.46.12.63-.07.17-.2.73-.85.92-1.14.2-.29.39-.24.66-.15.27.1 1.71.81 2 .95.29.15.49.22.56.34.07.12.07.71-.17 1.39z" />
            </svg>
            <span>Ask Tech Advisor</span>
        </a>

        {{-- Professional Footer with Social Icons --}}
        <footer class="border-t bb-surface/95 backdrop-blur mt-12 relative z-10">
            <div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 md:grid-cols-4 gap-8 text-sm">
                <div class="md:col-span-2">
                    <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-tight text-white flex items-center gap-1">
                        <span>Byte</span><span class="bb-accent-text">Bazaar</span>
                    </a>
                    <p class="text-xs text-slate-400 mt-2.5 max-w-md leading-relaxed">
                        Your trusted destination for gaming &amp; AI laptops, graphics cards, memory upgrades, and wireless audio gear in Sri Lanka.
                    </p>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Quick Links</h3>
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Storefront</a></li>
                        <li><a href="{{ route('home', ['category' => 'laptops']) }}" class="hover:text-white transition">Laptops</a></li>
                        <li><a href="{{ route('home', ['category' => 'pc-parts']) }}" class="hover:text-white transition">PC Parts</a></li>
                        <li><a href="{{ route('cart.index') }}" class="hover:text-white transition">Shopping Cart</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Connect With Us</h3>
                    <div class="flex items-center gap-2.5">
                        {{-- WhatsApp --}}
                        <a href="https://wa.me/94750280510" target="_blank" rel="noopener" aria-label="WhatsApp"
                            class="w-9 h-9 rounded-xl border border-white/15 bg-black/35 hover:border-white/40 flex items-center justify-center text-slate-200 transition">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2zm5.77 14.08c-.24.68-1.41 1.3-1.94 1.38-.52.08-1.18.11-1.91-.12-.44-.14-1.01-.33-1.73-.65-3.05-1.32-5.04-4.39-5.19-4.59-.15-.2-1.24-1.65-1.24-3.15s.79-2.23 1.07-2.54c.28-.31.61-.39.81-.39.2 0 .41 0 .59.01.19.01.44-.07.69.52.24.59.82 2.01.89 2.16.07.15.12.32.02.52-.1.2-.15.32-.29.5-.15.18-.31.4-.44.53-.15.15-.3.31-.13.6.17.29.76 1.25 1.63 2.02 1.12 1 2.06 1.31 2.35 1.46.29.15.46.12.63-.07.17-.2.73-.85.92-1.14.2-.29.39-.24.66-.15.27.1 1.71.81 2 .95.29.15.49.22.56.34.07.12.07.71-.17 1.39z" />
                            </svg>
                        </a>

                        {{-- Instagram --}}
                        <a href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram"
                            class="w-9 h-9 rounded-xl border border-white/15 bg-black/35 hover:border-white/40 flex items-center justify-center text-slate-200 transition">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z" />
                            </svg>
                        </a>

                        {{-- Facebook --}}
                        <a href="https://facebook.com" target="_blank" rel="noopener" aria-label="Facebook"
                            class="w-9 h-9 rounded-xl border border-white/15 bg-black/35 hover:border-white/40 flex items-center justify-center text-slate-200 transition">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M13.5 9H16V6h-2.5C11.57 6 10 7.57 10 9.5V12H8v3h2v7h3v-7h2.2l.8-3H13V9.5c0-.28.22-.5.5-.5z" />
                            </svg>
                        </a>

                        {{-- Email --}}
                        <a href="mailto:support@bytebazaar.lk" aria-label="Email"
                            class="w-9 h-9 rounded-xl border border-white/15 bg-black/35 hover:border-white/40 flex items-center justify-center text-slate-200 transition">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M4 6h16a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2zm0 2v.01L12 13l8-4.99V8H4zm16 8V10.3l-7.44 4.65a1 1 0 0 1-1.12 0L4 10.3V16h16z" />
                            </svg>
                        </a>
                    </div>
                    <p class="text-xs text-slate-400 mt-3">support@bytebazaar.lk</p>
                </div>
            </div>

            <div class="border-t border-white/10">
                <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
                    <span>&copy; {{ date('Y') }} ByteBazaar. All rights reserved.</span>
                    <a href="{{ route('admin.index') }}" class="hover:text-slate-300 transition">Admin</a>
                </div>
            </div>
        </footer>

        <script>
            (function() {
                const storageKey = 'bytebazaar_theme';
                const buttons = document.querySelectorAll('[data-set-theme]');
                const validThemes = ['crimson', 'electric', 'emerald'];
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                // Sci-Fi Navbar Particle & Data Pulse Canvas
                const navCanvas = document.getElementById('scifi-nav-canvas');
                const navCtx = navCanvas ? navCanvas.getContext('2d') : null;
                let navParticles = [];
                let activeAccentColor = '#f43f5e';

                function syncAccentColor() {
                    const val = getComputedStyle(document.documentElement).getPropertyValue('--accent').trim();
                    if (val) activeAccentColor = val;
                }

                function resizeNavCanvas() {
                    if (!navCanvas) return;
                    const rect = navCanvas.parentElement?.getBoundingClientRect();
                    if (!rect) return;
                    navCanvas.width = Math.max(1, Math.floor(rect.width));
                    navCanvas.height = Math.max(1, Math.floor(rect.height));
                }

                function initNavParticles() {
                    if (!navCanvas) return;
                    navParticles = Array.from({
                        length: 22
                    }, () => ({
                        x: Math.random() * navCanvas.width,
                        y: Math.random() * navCanvas.height,
                        vx: (Math.random() - 0.35) * 1.1 + 0.35,
                        r: Math.random() * 1.8 + 0.8,
                        alpha: Math.random() * 0.65 + 0.25,
                    }));
                }

                function renderNavCanvas() {
                    if (!navCanvas || !navCtx) return;
                    navCtx.clearRect(0, 0, navCanvas.width, navCanvas.height);
                    navCtx.fillStyle = activeAccentColor;

                    for (let i = 0; i < navParticles.length; i++) {
                        const p = navParticles[i];
                        p.x += p.vx;
                        if (p.x > navCanvas.width + 10) p.x = -10;
                        if (p.x < -10) p.x = navCanvas.width + 10;

                        navCtx.globalAlpha = p.alpha;
                        navCtx.beginPath();
                        navCtx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                        navCtx.fill();

                        navCtx.globalAlpha = p.alpha * 0.28;
                        navCtx.fillRect(p.x - 14, p.y - 0.5, 14, 1);
                    }
                    navCtx.globalAlpha = 1;
                    requestAnimationFrame(renderNavCanvas);
                }

                window.addEventListener('resize', () => {
                    resizeNavCanvas();
                    initNavParticles();
                });

                function applyTheme(theme) {
                    const chosen = validThemes.includes(theme) ? theme : 'crimson';
                    document.documentElement.setAttribute('data-theme', chosen);
                    localStorage.setItem(storageKey, chosen);

                    buttons.forEach((btn) => {
                        btn.classList.toggle('active', btn.getAttribute('data-set-theme') === chosen);
                    });
                    syncAccentColor();
                }

                buttons.forEach((btn) => {
                    btn.addEventListener('click', () => {
                        applyTheme(btn.getAttribute('data-set-theme'));
                    });
                });

                const saved = localStorage.getItem(storageKey);
                applyTheme(saved || 'crimson');
                resizeNavCanvas();
                initNavParticles();
                renderNavCanvas();

                // Auto-rotating Image Hero Banner
                const carousel = document.getElementById('hero-carousel');
                const slides = document.querySelectorAll('.hero-slide');
                const bgLayers = document.querySelectorAll('.hero-bg-layer');
                const dots = document.querySelectorAll('.slide-dot');
                const prevBtn = document.getElementById('prev-slide-btn');
                const nextBtn = document.getElementById('next-slide-btn');
                let currentSlide = 0;
                let autoTimer = null;

                function showSlide(index) {
                    if (!slides.length) return;
                    currentSlide = (index + slides.length) % slides.length;

                    slides.forEach((slide, i) => {
                        const active = i === currentSlide;
                        slide.classList.toggle('hidden', !active);
                        slide.classList.toggle('hero-slide-active', active);
                    });

                    bgLayers.forEach((layer, i) => {
                        const active = i === currentSlide;
                        layer.classList.toggle('opacity-100', active);
                        layer.classList.toggle('opacity-0', !active);
                        layer.classList.toggle('pointer-events-none', !active);
                    });

                    dots.forEach((dot, i) => {
                        const active = i === currentSlide;
                        dot.classList.toggle('w-8', active);
                        dot.classList.toggle('bb-btn-primary', active);
                        dot.classList.toggle('w-2.5', !active);
                        dot.classList.toggle('bg-white/30', !active);
                        dot.classList.toggle('hover:bg-white/55', !active);
                    });
                }

                function startAutoSlide() {
                    stopAutoSlide();
                    autoTimer = setInterval(() => {
                        showSlide(currentSlide + 1);
                    }, 4500);
                }

                function stopAutoSlide() {
                    if (autoTimer) {
                        clearInterval(autoTimer);
                        autoTimer = null;
                    }
                }

                dots.forEach((dot) => {
                    dot.addEventListener('click', () => {
                        showSlide(Number(dot.getAttribute('data-slide-to')));
                        startAutoSlide();
                    });
                });

                if (prevBtn) {
                    prevBtn.addEventListener('click', () => {
                        showSlide(currentSlide - 1);
                        startAutoSlide();
                    });
                }

                if (nextBtn) {
                    nextBtn.addEventListener('click', () => {
                        showSlide(currentSlide + 1);
                        startAutoSlide();
                    });
                }

                if (carousel) {
                    carousel.addEventListener('mouseenter', stopAutoSlide);
                    carousel.addEventListener('mouseleave', startAutoSlide);
                }

                showSlide(0);
                startAutoSlide();

                // Live Search, Brand Filter, Price Range, Offers Only, In-Stock Toggle & Sorting
                const grid = document.getElementById('products-grid');
                const searchForm = document.getElementById('search-filter-form');
                const liveSearchInput = document.getElementById('live-search-input');
                const clearLiveSearchBtn = document.getElementById('clear-live-search-btn');
                const minPriceInput = document.getElementById('min-price-input');
                const maxPriceInput = document.getElementById('max-price-input');
                const sortSelect = document.getElementById('sort-products-select');
                const inStockToggle = document.getElementById('in-stock-toggle');
                const brandButtons = document.querySelectorAll('.brand-pill');
                const filterOffersBtn = document.getElementById('filter-offers-btn');
                const visibleCountEl = document.getElementById('visible-products-count');
                const noFilterMatchesEl = document.getElementById('no-filter-matches');
                const resetFiltersBtn = document.getElementById('reset-client-filters-btn');
                const quickResetAllBtn = document.getElementById('quick-reset-all-btn');

                let selectedBrand = '';
                let offersOnly = false;

                function applyProductFiltersAndSort() {
                    if (!grid) return;
                    const cards = Array.from(grid.querySelectorAll('.product-card'));
                    const queryText = (liveSearchInput?.value || '').trim().toLowerCase();
                    const minVal = minPriceInput?.value !== '' && !isNaN(parseFloat(minPriceInput.value)) ?
                        parseFloat(minPriceInput.value) :
                        null;
                    const maxVal = maxPriceInput?.value !== '' && !isNaN(parseFloat(maxPriceInput.value)) ?
                        parseFloat(maxPriceInput.value) :
                        null;
                    const stockOnly = inStockToggle ? inStockToggle.checked : false;
                    const sortMode = sortSelect ? sortSelect.value : 'default';

                    if (sortMode !== 'default') {
                        cards.sort((a, b) => {
                            const priceA = parseFloat(a.dataset.price || '0');
                            const priceB = parseFloat(b.dataset.price || '0');
                            const nameA = a.dataset.name || '';
                            const nameB = b.dataset.name || '';

                            if (sortMode === 'price-asc') return priceA - priceB;
                            if (sortMode === 'price-desc') return priceB - priceA;
                            if (sortMode === 'name-asc') return nameA.localeCompare(nameB);
                            return 0;
                        });
                        cards.forEach((card) => grid.appendChild(card));
                    }

                    let visibleCount = 0;
                    cards.forEach((card) => {
                        const price = parseFloat(card.dataset.price || '0');
                        const stock = parseInt(card.dataset.stock || '0', 10);
                        const brand = card.dataset.brand || '';
                        const isOffer = card.dataset.offer === '1';
                        const searchBlob = card.dataset.search || '';

                        const matchesSearch = !queryText || searchBlob.includes(queryText);
                        const matchesBrand = !selectedBrand || brand === selectedBrand;
                        const matchesStock = !stockOnly || stock > 0;
                        const matchesOffer = !offersOnly || isOffer;
                        const matchesMin = minVal === null || price >= minVal;
                        const matchesMax = maxVal === null || price <= maxVal;

                        const show = matchesSearch && matchesBrand && matchesStock && matchesOffer && matchesMin && matchesMax;
                        card.classList.toggle('hidden', !show);
                        if (show) visibleCount++;
                    });

                    if (visibleCountEl) {
                        visibleCountEl.textContent = `${visibleCount} ${visibleCount === 1 ? 'item' : 'items'} shown`;
                    }

                    if (noFilterMatchesEl) {
                        noFilterMatchesEl.classList.toggle('hidden', visibleCount > 0);
                    }

                    if (clearLiveSearchBtn) {
                        clearLiveSearchBtn.classList.toggle('hidden', !queryText && !selectedBrand && !offersOnly && minVal === null && maxVal === null && !stockOnly);
                    }
                }

                function resetAllFilters() {
                    selectedBrand = '';
                    offersOnly = false;
                    if (liveSearchInput) liveSearchInput.value = '';
                    if (minPriceInput) minPriceInput.value = '';
                    if (maxPriceInput) maxPriceInput.value = '';
                    if (inStockToggle) inStockToggle.checked = false;
                    if (sortSelect) sortSelect.value = 'default';
                    if (filterOffersBtn) filterOffersBtn.textContent = 'Show offers only →';
                    brandButtons.forEach((b, idx) => b.classList.toggle('active-brand', idx === 0));
                    applyProductFiltersAndSort();
                }

                if (liveSearchInput) {
                    liveSearchInput.addEventListener('input', applyProductFiltersAndSort);
                }

                if (searchForm) {
                    searchForm.addEventListener('submit', (e) => {
                        if (grid && grid.querySelectorAll('.product-card').length > 0) {
                            e.preventDefault();
                            applyProductFiltersAndSort();
                            grid.scrollIntoView({
                                behavior: 'smooth',
                                block: 'nearest'
                            });
                        }
                    });
                }

                if (clearLiveSearchBtn) {
                    clearLiveSearchBtn.addEventListener('click', resetAllFilters);
                }

                if (minPriceInput) minPriceInput.addEventListener('input', applyProductFiltersAndSort);
                if (maxPriceInput) maxPriceInput.addEventListener('input', applyProductFiltersAndSort);

                brandButtons.forEach((btn) => {
                    btn.addEventListener('click', () => {
                        selectedBrand = btn.getAttribute('data-brand') || '';
                        brandButtons.forEach((b) => b.classList.toggle('active-brand', b === btn));
                        applyProductFiltersAndSort();
                        grid?.scrollIntoView({
                            behavior: 'smooth',
                            block: 'nearest'
                        });
                    });
                });

                if (filterOffersBtn) {
                    filterOffersBtn.addEventListener('click', () => {
                        offersOnly = !offersOnly;
                        filterOffersBtn.textContent = offersOnly ? 'Showing offers only (Reset) ×' : 'Show offers only →';
                        applyProductFiltersAndSort();
                        grid?.scrollIntoView({
                            behavior: 'smooth',
                            block: 'nearest'
                        });
                    });
                }

                if (inStockToggle) {
                    inStockToggle.addEventListener('change', applyProductFiltersAndSort);
                }

                if (sortSelect) {
                    sortSelect.addEventListener('change', applyProductFiltersAndSort);
                }

                if (resetFiltersBtn) resetFiltersBtn.addEventListener('click', resetAllFilters);
                if (quickResetAllBtn) quickResetAllBtn.addEventListener('click', resetAllFilters);

                // Toast Helper
                const toastBanner = document.getElementById('live-toast-banner');
                const toastText = document.getElementById('live-toast-text');
                const closeToastBtn = document.getElementById('close-live-toast');

                function showToast(message) {
                    if (!toastBanner || !toastText) return;
                    toastText.textContent = message;
                    toastBanner.classList.remove('hidden');
                }

                if (closeToastBtn && toastBanner) {
                    closeToastBtn.addEventListener('click', () => toastBanner.classList.add('hidden'));
                }

                // Sign In & Register Modal
                const modal = document.getElementById('signin-modal');
                const openBtn = document.getElementById('open-signin-btn');
                const closeBtn = document.getElementById('close-signin-btn');

                function setModalOpen(isOpen) {
                    if (!modal) return;
                    modal.classList.toggle('hidden', !isOpen);
                    modal.classList.toggle('flex', isOpen);
                }

                // Wishlist Modal + AJAX Toggle
                const wishlistModal = document.getElementById('wishlist-modal');
                const openWishlistBtn = document.getElementById('open-wishlist-btn');
                const closeWishlistBtn = document.getElementById('close-wishlist-btn');
                const wishlistOpenSigninBtn = document.getElementById('wishlist-open-signin-btn');
                const wishlistCountBadge = document.getElementById('wishlist-count-badge');

                function setWishlistModalOpen(isOpen) {
                    if (!wishlistModal) return;
                    wishlistModal.classList.toggle('hidden', !isOpen);
                    wishlistModal.classList.toggle('flex', isOpen);
                }

                if (openWishlistBtn) openWishlistBtn.addEventListener('click', () => setWishlistModalOpen(true));
                if (closeWishlistBtn) closeWishlistBtn.addEventListener('click', () => setWishlistModalOpen(false));
                if (wishlistModal) {
                    wishlistModal.addEventListener('click', (e) => {
                        if (e.target === wishlistModal) setWishlistModalOpen(false);
                    });
                }
                if (wishlistOpenSigninBtn) {
                    wishlistOpenSigninBtn.addEventListener('click', () => {
                        setWishlistModalOpen(false);
                        setModalOpen(true);
                    });
                }

                document.querySelectorAll('.wishlist-form').forEach((form) => {
                    form.addEventListener('submit', async (e) => {
                        e.preventDefault();
                        const btn = form.querySelector('.wishlist-btn');
                        const heart = form.querySelector('.wishlist-heart');

                        try {
                            const res = await fetch(form.action, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': csrfToken,
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                },
                            });

                            if (res.status === 401) {
                                setModalOpen(true);
                                showToast('Please sign in first to save items to your wishlist.');
                                return;
                            }

                            if (!res.ok) {
                                form.submit();
                                return;
                            }

                            const data = await res.json();
                            if (typeof data.count === 'number' && wishlistCountBadge) {
                                wishlistCountBadge.textContent = String(data.count);
                            }
                            if (btn && heart) {
                                btn.classList.toggle('is-saved', Boolean(data.saved));
                                heart.textContent = data.saved ? '♥' : '♡';
                            }
                            if (data.message) {
                                showToast(data.message);
                            }
                        } catch (_) {
                            form.submit();
                        }
                    });
                });

                window.switchAuthTab = function(mode) {
                    const isRegister = mode === 'register';
                    const loginForm = document.getElementById('auth-form-login');
                    const registerForm = document.getElementById('auth-form-register');
                    const loginTab = document.getElementById('auth-tab-login');
                    const registerTab = document.getElementById('auth-tab-register');

                    if (loginForm) loginForm.classList.toggle('hidden', isRegister);
                    if (registerForm) registerForm.classList.toggle('hidden', !isRegister);

                    if (loginTab) {
                        loginTab.className = !isRegister ?
                            'py-2 rounded-xl text-xs font-bold bb-btn-primary cursor-pointer transition' :
                            'py-2 rounded-xl text-xs font-bold border border-white/15 text-slate-300 hover:text-white cursor-pointer transition';
                    }
                    if (registerTab) {
                        registerTab.className = isRegister ?
                            'py-2 rounded-xl text-xs font-bold bb-btn-primary cursor-pointer transition' :
                            'py-2 rounded-xl text-xs font-bold border border-white/15 text-slate-300 hover:text-white cursor-pointer transition';
                    }
                };

                if (openBtn) openBtn.addEventListener('click', () => setModalOpen(true));
                if (closeBtn) closeBtn.addEventListener('click', () => setModalOpen(false));
                if (modal) {
                    modal.addEventListener('click', (e) => {
                        if (e.target === modal) setModalOpen(false);
                    });
                }

                if (document.body.dataset.openSignin === '1') {
                    setModalOpen(true);
                }

                applyProductFiltersAndSort();
            })();
        </script>

</body>

</html>