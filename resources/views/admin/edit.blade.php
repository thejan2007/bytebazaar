<!DOCTYPE html>
<html lang="en" data-theme="crimson">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product — ByteBazaar Admin</title>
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

        .bb-accent-soft-text {
            color: var(--accent-text);
        }

        .bb-btn-primary {
            background-color: var(--accent);
            color: #ffffff;
        }

        .theme-btn.active {
            background-color: var(--accent);
            color: #ffffff;
            border-color: var(--accent);
        }
    </style>
</head>
<body class="min-h-screen antialiased">

    <header class="border-b bb-surface/90 backdrop-blur sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-5">
                <a href="{{ route('admin.index') }}" class="text-2xl font-extrabold tracking-tight text-white flex items-center gap-1">
                    <span>Byte</span><span class="bb-accent-text">Bazaar</span>
                </a>
                <a href="{{ route('admin.index') }}" class="text-xs sm:text-sm text-slate-300 hover:text-white transition">
                    &larr; Back to Admin
                </a>
            </div>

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

    <main class="max-w-3xl mx-auto px-4 py-8">
        <div class="rounded-2xl border bb-card p-6 md:p-8">
            <h1 class="text-2xl font-extrabold text-white mb-6">Edit Product: {{ $product->name }}</h1>

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-rose-500/30 bg-rose-500/15 px-4 py-3 text-sm text-rose-200">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Product Name *</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                        class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2 text-sm text-white">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Category *</label>
                        <select name="category_id" required
                            class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2 text-sm text-white">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Brand</label>
                        <input type="text" name="brand" value="{{ old('brand', $product->brand) }}"
                            class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2 text-sm text-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Price (LKR) *</label>
                        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" required
                            class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2 text-sm text-white">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Offer Price</label>
                        <input type="number" step="0.01" min="0" name="discount_price" value="{{ old('discount_price', $product->discount_price) }}"
                            class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2 text-sm text-white">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Stock *</label>
                        <input type="number" min="0" name="stock" value="{{ old('stock', $product->stock) }}" required
                            class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2 text-sm text-white">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Description *</label>
                    <textarea name="description" rows="3" required
                        class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2 text-sm text-white">{{ old('description', $product->description) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Specs (one per line: <span class="bb-accent-soft-text">Key: Value</span>)</label>
                    <textarea name="specs_text" rows="4"
                        class="w-full rounded-xl bg-black/40 border border-white/15 px-3.5 py-2 text-sm text-white">{{ old('specs_text', $specsText) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Replace Main Image (Optional)</label>
                    @if ($product->image && file_exists(public_path('storage/' . $product->image)))
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-24 h-20 object-cover rounded-lg border border-white/10">
                        </div>
                    @endif
                    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
                        class="w-full rounded-xl bg-black/40 border border-white/15 px-3 py-2 text-xs text-slate-300">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Gallery Thumbnails (Up to 4 Images)</label>
                    @php
                        $existingGallery = is_array($product->gallery_images ?? null) ? $product->gallery_images : [];
                    @endphp
                    @if (!empty($existingGallery))
                        <div class="mb-2.5 grid grid-cols-4 gap-2 max-w-xs">
                            @foreach ($existingGallery as $gImg)
                                @if ($gImg && file_exists(public_path('storage/' . $gImg)))
                                    <img src="{{ asset('storage/' . $gImg) }}" alt="{{ $product->name }} gallery" class="w-full aspect-square object-cover rounded-lg border border-white/10">
                                @endif
                            @endforeach
                        </div>
                    @endif
                    <input type="file" name="gallery_images[]" accept=".jpg,.jpeg,.png,.webp" multiple
                        class="w-full rounded-xl bg-black/40 border border-white/15 px-3 py-2 text-xs text-slate-300">
                    <p class="text-[11px] text-slate-500 mt-1">Select up to 4 different photos to display as the 4 thumbnail boxes on the product page.</p>
                </div>

                <div class="flex flex-wrap items-center gap-5 pt-1 text-xs text-slate-300">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="rounded">
                        <span>Featured</span>
                    </label>
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="rounded">
                        <span>Active (Visible on Storefront)</span>
                    </label>
                </div>

                <div class="pt-2 flex items-center gap-3">
                    <button type="submit" class="rounded-xl bb-btn-primary px-6 py-2.5 text-sm font-bold cursor-pointer">
                        Update Product
                    </button>
                    <a href="{{ route('admin.index') }}" class="rounded-xl border border-white/15 px-5 py-2.5 text-sm text-slate-300 hover:text-white">
                        Cancel
                    </a>
                </div>
            </form>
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