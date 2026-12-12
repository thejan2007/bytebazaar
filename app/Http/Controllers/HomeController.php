<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    private function resolveBuyerKey(Request $request): ?string
    {
        $buyer = $request->session()->get('buyer_user');

        if (!is_array($buyer)) {
            return null;
        }

        if (!empty($buyer['email'])) {
            return 'email:' . strtolower(trim((string) $buyer['email']));
        }

        if (!empty($buyer['id'])) {
            return 'id:' . (string) $buyer['id'];
        }

        return null;
    }

    public function index(Request $request): View
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $selectedCategory = trim((string) $request->query('category', ''));
        $search = trim((string) $request->query('search', ''));
        $minPrice = $request->query('min_price');
        $maxPrice = $request->query('max_price');
        $inStockOnly = $request->boolean('in_stock');
        $featuredOnly = $request->boolean('featured');
        $sort = (string) $request->query('sort', 'latest');

        $productsQuery = Product::with('category')
            ->where('is_active', true);

        if ($selectedCategory !== '') {
            $productsQuery->whereHas('category', function ($q) use ($selectedCategory) {
                $q->where('slug', $selectedCategory);
            });
        }

        if ($search !== '') {
            $productsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('specs', 'like', "%{$search}%");
            });
        }

        if ($minPrice !== null && $minPrice !== '' && is_numeric($minPrice)) {
            $minVal = max(0, (float) $minPrice);
            $productsQuery->whereRaw('COALESCE(discount_price, price) >= ?', [$minVal]);
        }

        if ($maxPrice !== null && $maxPrice !== '' && is_numeric($maxPrice)) {
            $maxVal = max(0, (float) $maxPrice);
            $productsQuery->whereRaw('COALESCE(discount_price, price) <= ?', [$maxVal]);
        }

        if ($inStockOnly) {
            $productsQuery->where('stock', '>', 0);
        }

        if ($featuredOnly) {
            $productsQuery->where('is_featured', true);
        }

        match ($sort) {
            'price_asc' => $productsQuery->orderByRaw('COALESCE(discount_price, price) ASC'),
            'price_desc' => $productsQuery->orderByRaw('COALESCE(discount_price, price) DESC'),
            'name_asc' => $productsQuery->orderBy('name', 'asc'),
            default => $productsQuery->latest(),
        };

        $products = $productsQuery->get();

        $buyerKey = $this->resolveBuyerKey($request);
        $wishlistProductIds = [];
        $wishlistProducts = collect();

        if ($buyerKey !== null) {
            $wishlistItems = Wishlist::with('product.category')
                ->where('buyer_key', $buyerKey)
                ->latest()
                ->get();

            $wishlistProductIds = $wishlistItems->pluck('product_id')->map(fn ($id) => (int) $id)->all();
            $wishlistProducts = $wishlistItems
                ->map(fn ($item) => $item->product)
                ->filter(fn ($product) => $product && $product->is_active)
                ->values();
        }

        return view('home', [
            'categories' => $categories,
            'products' => $products,
            'selectedCategory' => $selectedCategory,
            'search' => $search,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'inStockOnly' => $inStockOnly,
            'featuredOnly' => $featuredOnly,
            'sort' => $sort,
            'wishlistProductIds' => $wishlistProductIds,
            'wishlistProducts' => $wishlistProducts,
        ]);
    }

    public function toggleWishlist(Request $request, int $productId): RedirectResponse|JsonResponse
    {
        $buyerKey = $this->resolveBuyerKey($request);

        if ($buyerKey === null) {
            if ($request->expectsJson()) {
                return response()->json([
                    'authenticated' => false,
                    'message' => 'Please sign in first to save items to your wishlist.',
                ], 401);
            }

            return redirect()->route('home')
                ->with('error', 'Please sign in with Google or your account first to manage your wishlist.')
                ->with('open_signin_modal', true);
        }

        $product = Product::where('id', $productId)->where('is_active', true)->firstOrFail();

        $existing = Wishlist::where('buyer_key', $buyerKey)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $saved = false;
            $message = "Removed '{$product->name}' from your wishlist.";
        } else {
            Wishlist::create([
                'buyer_key' => $buyerKey,
                'product_id' => $product->id,
            ]);
            $saved = true;
            $message = "Saved '{$product->name}' to your wishlist.";
        }

        $count = Wishlist::where('buyer_key', $buyerKey)->count();

        if ($request->expectsJson()) {
            return response()->json([
                'authenticated' => true,
                'saved' => $saved,
                'count' => $count,
                'product_id' => $product->id,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    public function show(string $slug): View
    {
        $product = Product::with('category')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedProducts = Product::with('category')
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->when($product->category_id, function ($q) use ($product) {
                $q->where('category_id', $product->category_id);
            })
            ->latest()
            ->take(3)
            ->get();

        return view('product-show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}