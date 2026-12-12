<!DOCTYPE html>
<html lang="en" data-theme="crimson">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — ByteBazaar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root,
        html[data-theme="crimson"] {
            --bg-main: #09060a;
            --bg-surface: #130b12;
            --bg-card: #190e18;
            --border-soft: rgba(244, 63, 94, 0.22);
            --accent: #f43f5e;
            --accent-soft: rgba(244, 63, 94, 0.14);
            --accent-text: #fda4af;
        }

        html[data-theme="electric"] {
            --bg-main: #050a14;
            --bg-surface: #0b1324;
            --bg-card: #0f1a30;
            --border-soft: rgba(56, 189, 248, 0.24);
            --accent: #38bdf8;
            --accent-soft: rgba(56, 189, 248, 0.14);
            --accent-text: #7dd3fc;
        }

        html[data-theme="emerald"] {
            --bg-main: #050d0a;
            --bg-surface: #0a1914;
            --bg-card: #0f221b;
            --border-soft: rgba(16, 185, 129, 0.24);
            --accent: #10b981;
            --accent-soft: rgba(16, 185, 129, 0.14);
            --accent-text: #6ee7b7;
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
    </style>
</head>
<body class="min-h-screen antialiased flex flex-col">

    <header class="border-b bb-surface/90 backdrop-blur">
        <div class="max-w-7xl mx-auto px-4 py-3.5 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight text-white flex items-center gap-1">
                <span>Byte</span><span class="bb-accent-text">Bazaar</span>
            </a>

            <div class="flex items-center gap-2">
                <button type="button" data-set-theme="crimson"
                    class="theme-btn px-3 py-1 rounded-full text-xs font-semibold border border-slate-700 text-slate-300 cursor-pointer">
                    Crimson
                </button>
                <button type="button" data-set-theme="electric"
                    class="theme-btn px-3 py-1 rounded-full text-xs font-semibold border border-slate-700 text-slate-300 cursor-pointer">
                    Electric Blue
                </button>
                <button type="button" data-set-theme="emerald"
                    class="theme-btn px-3 py-1 rounded-full text-xs font-semibold border border-slate-700 text-slate-300 cursor-pointer">
                    Emerald
                </button>
            </div>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md rounded-2xl border bb-card p-7 md:p-8 shadow-xl">
            <span class="inline-block text-xs font-semibold uppercase tracking-wider px-3 py-1 rounded-full bb-pill mb-3">
                Restricted Access
            </span>
            <h1 class="text-2xl font-extrabold text-white">Admin Sign In</h1>
            <p class="text-xs text-slate-400 mt-1 mb-6">
                Enter your ByteBazaar admin password to manage products, pricing, and stock.
            </p>

            @if (session('success'))
                <div class="mb-4 rounded-xl border border-emerald-500/30 bg-emerald-500/15 px-4 py-2.5 text-xs text-emerald-200">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-xl border border-rose-500/30 bg-rose-500/15 px-4 py-2.5 text-xs text-rose-200">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-300 mb-1.5">
                        Admin Password
                    </label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autofocus
                        placeholder="Enter admin password"
                        class="w-full rounded-xl bg-black/40 border border-white/15 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-white/40"
                    >
                    @error('password')
                        <p class="text-xs text-rose-300 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full rounded-xl bb-btn-primary py-2.5 text-sm font-bold cursor-pointer transition">
                    Unlock Admin Panel
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-white/10 text-center">
                <a href="{{ route('home') }}" class="text-xs text-slate-400 hover:text-white transition">
                    &larr; Back to ByteBazaar Storefront
                </a>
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