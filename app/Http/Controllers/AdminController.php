<?php

namespace App\Http\Controllers;

use App\Mail\OrderStatusUpdatedMail;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('admin_logged_in') === true) {
            return redirect()->route('admin.index');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $expectedPassword = (string) env('ADMIN_PASSWORD', 'bytebazaar123');

        if (!hash_equals($expectedPassword, $request->input('password'))) {
            return back()
                ->withInput()
                ->with('error', 'Invalid admin password. Please try again.');
        }

        $request->session()->put('admin_logged_in', true);
        $request->session()->regenerate();

        return redirect()->route('admin.index')->with('success', 'Welcome back to ByteBazaar Admin!');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('admin_logged_in');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Logged out from Admin Panel.');
    }

    public function index(): View
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $products = Product::with('category')->latest()->get();
        $coupons = Coupon::latest()->get();

        return view('admin.index', [
            'categories' => $categories,
            'products' => $products,
            'coupons' => $coupons,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'brand' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'discount_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'specs_text' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'gallery_images' => ['nullable', 'array', 'max:4'],
            'gallery_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_featured' => ['nullable'],
            'is_active' => ['nullable'],
        ]);

        $imageValue = null;
        if ($request->hasFile('image')) {
            $imageValue = $this->storeProductImage($request->file('image'));
        }

        $galleryPaths = $this->storeGalleryImages($request);
        $specs = $this->parseSpecs($validated['specs_text'] ?? '');
        $slug = $this->generateUniqueSlug($validated['name']);

        Product::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'brand' => $validated['brand'] ?? null,
            'description' => $validated['description'],
            'specs' => !empty($specs) ? $specs : null,
            'image' => $imageValue,
            'gallery_images' => !empty($galleryPaths) ? $galleryPaths : null,
            'price' => $validated['price'],
            'discount_price' => $validated['discount_price'] ?? null,
            'stock' => $validated['stock'],
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]);

        return redirect()->route('admin.index')->with('success', "Product '{$validated['name']}' added successfully!");
    }

    public function edit(int $id): View
    {
        $product = Product::findOrFail($id);
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        $specsText = '';
        if (!empty($product->specs) && is_array($product->specs)) {
            $lines = [];
            foreach ($product->specs as $k => $v) {
                $lines[] = "{$k}: {$v}";
            }
            $specsText = implode("\n", $lines);
        }

        return view('admin.edit', [
            'product' => $product,
            'categories' => $categories,
            'specsText' => $specsText,
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'brand' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'discount_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'specs_text' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'gallery_images' => ['nullable', 'array', 'max:4'],
            'gallery_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_featured' => ['nullable'],
            'is_active' => ['nullable'],
        ]);

        $imageValue = $product->image;
        if ($request->hasFile('image')) {
            $this->deleteStoredImage($imageValue);
            $imageValue = $this->storeProductImage($request->file('image'));
        }

        $galleryPaths = is_array($product->gallery_images) ? $product->gallery_images : [];
        if ($request->hasFile('gallery_images')) {
            foreach ($galleryPaths as $oldPath) {
                $this->deleteStoredImage(is_string($oldPath) ? $oldPath : null);
            }
            $galleryPaths = $this->storeGalleryImages($request);
        }

        $specs = $this->parseSpecs($validated['specs_text'] ?? '');

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'brand' => $validated['brand'] ?? null,
            'description' => $validated['description'],
            'specs' => !empty($specs) ? $specs : null,
            'image' => $imageValue,
            'gallery_images' => !empty($galleryPaths) ? $galleryPaths : null,
            'price' => $validated['price'],
            'discount_price' => $validated['discount_price'] ?? null,
            'stock' => $validated['stock'],
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.index')->with('success', "Product '{$product->name}' updated!");
    }

    public function destroy(int $id): RedirectResponse
    {
        $product = Product::findOrFail($id);

        $this->deleteStoredImage($product->image);

        if (is_array($product->gallery_images)) {
            foreach ($product->gallery_images as $gPath) {
                $this->deleteStoredImage(is_string($gPath) ? $gPath : null);
            }
        }

        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.index')->with('success', "Product '{$name}' deleted.");
    }

    public function orders(Request $request): View
    {
        $allOrders = Order::with('items')->latest()->get();
        $statusFilter = (string) $request->query('status', 'All');
        $allowedStatuses = ['Pending', 'Confirmed', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];

        if (in_array($statusFilter, $allowedStatuses, true)) {
            $orders = $allOrders->where('status', $statusFilter)->values();
        } else {
            $statusFilter = 'All';
            $orders = $allOrders;
        }

        $stats = [
            'total' => $allOrders->count(),
            'pending' => $allOrders->where('status', 'Pending')->count(),
            'confirmed' => $allOrders->whereIn('status', ['Confirmed', 'Processing', 'Shipped', 'Delivered'])->count(),
            'revenue' => (float) $allOrders->where('status', '!=', 'Cancelled')->sum('total_amount'),
        ];

        return view('admin.orders', [
            'orders' => $orders,
            'stats' => $stats,
            'statusFilter' => $statusFilter,
            'statuses' => $allowedStatuses,
        ]);
    }

    public function updateOrderStatus(Request $request, int $orderId): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:Pending,Confirmed,Processing,Shipped,Delivered,Cancelled'],
        ]);

        $order = Order::with('items')->findOrFail($orderId);
        $previousStatus = (string) $order->status;
        $newStatus = $validated['status'];

        $order->update([
            'status' => $newStatus,
        ]);

        if ($previousStatus !== $newStatus && !empty($order->customer_email)) {
            try {
                Mail::to($order->customer_email)->send(new OrderStatusUpdatedMail($order->fresh('items'), $previousStatus));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return back()->with('success', "Order {$order->order_number} status updated to {$newStatus}.");
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_name' => ['required', 'string', 'max:120'],
        ]);

        $name = trim($validated['category_name']);
        $baseSlug = Str::slug($name);
        $slug = $baseSlug !== '' ? $baseSlug : 'category';
        $counter = 1;

        while (Category::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        Category::create([
            'name' => $name,
            'slug' => $slug,
            'is_active' => true,
        ]);

        return redirect()->route('admin.index')
            ->with('success', "Category '{$name}' added successfully!");
    }

    public function destroyCategory(int $id): RedirectResponse
    {
        $category = Category::withCount('products')->findOrFail($id);

        if ($category->products_count > 0) {
            return redirect()->route('admin.index')
                ->with('error', "Cannot delete '{$category->name}' because {$category->products_count} product(s) are assigned to it.");
        }

        $name = $category->name;
        $category->delete();

        return redirect()->route('admin.index')
            ->with('success', "Category '{$name}' deleted.");
    }

    public function storeCoupon(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:coupons,code'],
            'type' => ['required', 'in:percent,fixed'],
            'value' => ['required', 'numeric', 'min:0.01'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date'],
        ]);

        if ($validated['type'] === 'percent' && (float) $validated['value'] > 100) {
            return back()->withInput()->with('error', 'Percentage discount cannot exceed 100%.');
        }

        Coupon::create([
            'code' => strtoupper(trim($validated['code'])),
            'type' => $validated['type'],
            'value' => $validated['value'],
            'min_order_amount' => $validated['min_order_amount'] ?? null,
            'usage_limit' => $validated['usage_limit'] ?? null,
            'expires_at' => $validated['expires_at'] ?? null,
            'is_active' => true,
        ]);

        return redirect()->route('admin.index')->with('success', 'Promo code created!');
    }

    public function toggleCoupon(int $id): RedirectResponse
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->update(['is_active' => !$coupon->is_active]);

        return redirect()->route('admin.index')->with('success', "Promo code '{$coupon->code}' updated.");
    }

    public function destroyCoupon(int $id): RedirectResponse
    {
        $coupon = Coupon::findOrFail($id);
        $code = $coupon->code;
        $coupon->delete();

        return redirect()->route('admin.index')->with('success', "Promo code '{$code}' deleted.");
    }

    private function storeProductImage(UploadedFile $file): ?string
    {
        if (!$file->isValid()) {
            return null;
        }

        $realPath = $file->getRealPath();
        if (!$realPath || !is_readable($realPath)) {
            return null;
        }

        $contents = @file_get_contents($realPath);
        if ($contents === false || $contents === '') {
            return null;
        }

        $mime = $file->getMimeType() ?: 'image/jpeg';
        if (!str_starts_with($mime, 'image/')) {
            $mime = 'image/jpeg';
        }

        return 'data:' . $mime . ';base64,' . base64_encode($contents);
    }

    private function storeGalleryImages(Request $request): array
    {
        if (!$request->hasFile('gallery_images')) {
            return [];
        }

        $paths = [];
        $files = array_slice($request->file('gallery_images'), 0, 4);

        foreach ($files as $file) {
            if ($file && $file->isValid()) {
                $stored = $this->storeProductImage($file);
                if ($stored !== null) {
                    $paths[] = $stored;
                }
            }
        }

        return $paths;
    }

    private function deleteStoredImage(?string $path): void
    {
        if (!$path || str_starts_with($path, 'data:image/') || str_starts_with($path, 'http')) {
            return;
        }

        $clean = ltrim(preg_replace('#^public/#', '', $path), '/');
        if (str_starts_with($clean, 'images/products/') && file_exists(public_path($clean))) {
            @unlink(public_path($clean));
        }

        $storageRel = preg_replace('#^storage/#', '', $clean);
        if ($storageRel && Storage::disk('public')->exists($storageRel)) {
            Storage::disk('public')->delete($storageRel);
        }
    }

    private function parseSpecs(string $raw): array
    {
        $specs = [];
        $lines = preg_split('/\r\n|\r|\n/', trim($raw));

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || !str_contains($line, ':')) {
                continue;
            }
            [$key, $val] = explode(':', $line, 2);
            $key = trim($key);
            $val = trim($val);
            if ($key !== '' && $val !== '') {
                $specs[$key] = $val;
            }
        }

        return $specs;
    }

    private function generateUniqueSlug(string $name): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug !== '' ? $baseSlug : 'product';
        $counter = 1;

        while (Product::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}