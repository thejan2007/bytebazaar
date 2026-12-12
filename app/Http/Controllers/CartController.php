<?php

namespace App\Http\Controllers;

use App\Mail\OrderInvoiceMail;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $isDirect = $request->query('direct') == '1' && $request->session()->has('direct_checkout');

        if ($isDirect) {
            $direct = $request->session()->get('direct_checkout');
            $sourceItems = [
                (int) ($direct['product_id'] ?? 0) => (int) ($direct['quantity'] ?? 1),
            ];
        } else {
            $sourceItems = $request->session()->get('cart', []);
        }

        $items = [];
        $subtotal = 0;

        foreach ($sourceItems as $productId => $qty) {
            $product = Product::with('category')->where('is_active', true)->find($productId);
            if (!$product) {
                continue;
            }

            $hasDiscount = !is_null($product->discount_price) && $product->discount_price < $product->price;
            $unitPrice = (float) ($hasDiscount ? $product->discount_price : $product->price);
            $maxQty = max(1, (int) $product->stock);
            $validQty = min((int) $qty, $maxQty);
            $lineTotal = $unitPrice * $validQty;

            $subtotal += $lineTotal;

            $items[] = [
                'product' => $product,
                'quantity' => $validQty,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
            ];
        }

        $appliedCoupon = null;
        $discountAmount = 0.0;
        $couponCode = $request->session()->get('applied_coupon_code');

        if ($couponCode && $subtotal > 0) {
            $coupon = Coupon::where('code', $couponCode)->first();
            if ($coupon && is_null($coupon->validateForSubtotal($subtotal))) {
                $appliedCoupon = $coupon;
                $discountAmount = $coupon->calculateDiscount($subtotal);
            } else {
                $request->session()->forget('applied_coupon_code');
            }
        }

        $finalTotal = max(0, round($subtotal - $discountAmount, 2));

        return view('cart', [
            'items' => $items,
            'subtotal' => $subtotal,
            'appliedCoupon' => $appliedCoupon,
            'discountAmount' => $discountAmount,
            'finalTotal' => $finalTotal,
            'isDirect' => $isDirect,
        ]);
    }

    public function applyCoupon(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'coupon_code' => ['required', 'string', 'max:50'],
            'is_direct' => ['nullable'],
        ]);

        $isDirect = $request->boolean('is_direct') && $request->session()->has('direct_checkout');
        $redirectParams = $isDirect ? ['direct' => 1] : [];

        $code = strtoupper(trim($validated['coupon_code']));
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            return redirect()->route('cart.index', $redirectParams)
                ->with('error', "Promo code '{$code}' is invalid.");
        }

        $subtotal = $this->calculateCurrentSubtotal($request, $isDirect);
        $validationError = $coupon->validateForSubtotal($subtotal);

        if ($validationError !== null) {
            return redirect()->route('cart.index', $redirectParams)
                ->with('error', $validationError);
        }

        $request->session()->put('applied_coupon_code', $coupon->code);

        return redirect()->route('cart.index', $redirectParams)
            ->with('success', "Promo code '{$coupon->code}' applied!");
    }

    public function removeCoupon(Request $request): RedirectResponse
    {
        $isDirect = $request->boolean('is_direct') && $request->session()->has('direct_checkout');
        $request->session()->forget('applied_coupon_code');

        return redirect()->route('cart.index', $isDirect ? ['direct' => 1] : [])
            ->with('success', 'Promo code removed.');
    }

    private function calculateCurrentSubtotal(Request $request, bool $isDirect): float
    {
        if ($isDirect) {
            $direct = $request->session()->get('direct_checkout', []);
            $sourceItems = [
                (int) ($direct['product_id'] ?? 0) => (int) ($direct['quantity'] ?? 1),
            ];
        } else {
            $sourceItems = $request->session()->get('cart', []);
        }

        $subtotal = 0.0;
        foreach ($sourceItems as $productId => $qty) {
            $product = Product::where('is_active', true)->find($productId);
            if (!$product) {
                continue;
            }
            $hasDiscount = !is_null($product->discount_price) && $product->discount_price < $product->price;
            $unitPrice = (float) ($hasDiscount ? $product->discount_price : $product->price);
            $validQty = min((int) $qty, max(1, (int) $product->stock));
            $subtotal += $unitPrice * $validQty;
        }

        return $subtotal;
    }

    public function add(Request $request, string $slug): RedirectResponse
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        if ($product->stock < 1) {
            return back()->with('error', "{$product->name} is currently out of stock.");
        }

        $requestedQty = max(1, (int) $request->input('quantity', 1));
        $cart = $request->session()->get('cart', []);
        $currentQty = (int) ($cart[$product->id] ?? 0);
        $newQty = min($currentQty + $requestedQty, (int) $product->stock);

        $cart[$product->id] = $newQty;
        $request->session()->put('cart', $cart);

        return back()->with('success', "{$product->name} added to your cart (Qty: {$newQty}).");
    }

    public function directBuy(Request $request, string $slug): RedirectResponse
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        if ($product->stock < 1) {
            return back()->with('error', "{$product->name} is currently out of stock.");
        }

        $qty = max(1, min((int) $request->input('quantity', 1), (int) $product->stock));

        $request->session()->put('direct_checkout', [
            'product_id' => $product->id,
            'quantity' => $qty,
        ]);

        return redirect()->route('cart.index', ['direct' => 1]);
    }

    public function buyNow(Request $request, string $slug): RedirectResponse
    {
        return $this->directBuy($request, $slug);
    }

    public function update(Request $request, int $productId): RedirectResponse
    {
        $product = Product::where('is_active', true)->findOrFail($productId);
        $qty = (int) $request->input('quantity', 1);
        $cart = $request->session()->get('cart', []);

        if ($qty <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = min($qty, max(1, (int) $product->stock));
        }

        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    public function remove(Request $request, int $productId): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$productId]);
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }

    public function checkout(Request $request): RedirectResponse
    {
        $isDirect = $request->boolean('is_direct') && $request->session()->has('direct_checkout');

        if ($isDirect) {
            $direct = $request->session()->get('direct_checkout');
            $itemsToOrder = [
                (int) ($direct['product_id'] ?? 0) => (int) ($direct['quantity'] ?? 1),
            ];
        } else {
            $itemsToOrder = $request->session()->get('cart', []);
        }

        if (empty($itemsToOrder)) {
            return redirect()->route('cart.index')->with('error', 'No items selected for checkout.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_phone' => ['required', 'string', 'max:40'],
            'delivery_address' => ['required', 'string', 'max:500'],
            'payment_method' => ['required', 'in:Cash on Delivery,Bank Transfer / Card'],
        ]);

        $buyerEmail = $request->session()->get('buyer_user.email');
        $appliedCode = $request->session()->get('applied_coupon_code');
        $isOnlinePayment = $validated['payment_method'] === 'Bank Transfer / Card';
        $orderNumber = null;
        $createdOrder = null;

        try {
            DB::transaction(function () use ($itemsToOrder, $validated, $buyerEmail, $appliedCode, $isOnlinePayment, &$orderNumber, &$createdOrder) {
                $preparedItems = [];
                $subtotal = 0;

                foreach ($itemsToOrder as $productId => $qty) {
                    $product = Product::where('is_active', true)->lockForUpdate()->find($productId);
                    $requestedQty = (int) $qty;

                    if (!$product || $requestedQty < 1) {
                        throw new \RuntimeException('One of the selected items is no longer available.');
                    }

                    if ((int) $product->stock < $requestedQty) {
                        throw new \RuntimeException("Insufficient stock for {$product->name} ({$product->stock} available).");
                    }

                    $hasDiscount = !is_null($product->discount_price) && $product->discount_price < $product->price;
                    $unitPrice = (float) ($hasDiscount ? $product->discount_price : $product->price);
                    $lineTotal = $unitPrice * $requestedQty;

                    $subtotal += $lineTotal;
                    $product->decrement('stock', $requestedQty);

                    $preparedItems[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'unit_price' => $unitPrice,
                        'quantity' => $requestedQty,
                        'line_total' => $lineTotal,
                    ];
                }

                $discountAmount = 0.0;
                $verifiedCode = null;

                if ($appliedCode) {
                    $coupon = Coupon::where('code', $appliedCode)->lockForUpdate()->first();
                    if ($coupon && is_null($coupon->validateForSubtotal($subtotal))) {
                        $discountAmount = $coupon->calculateDiscount($subtotal);
                        $verifiedCode = $coupon->code;
                        $coupon->increment('used_count');
                    }
                }

                $totalAmount = max(0, round($subtotal - $discountAmount, 2));
                $orderNumber = 'BB-' . strtoupper(uniqid());

                $order = Order::create([
                    'order_number' => $orderNumber,
                    'customer_name' => $validated['customer_name'],
                    'customer_email' => $buyerEmail,
                    'customer_phone' => $validated['customer_phone'],
                    'delivery_address' => $validated['delivery_address'],
                    'payment_method' => $validated['payment_method'],
                    'payment_status' => $isOnlinePayment ? 'awaiting_payment' : 'cod_pending',
                    'coupon_code' => $verifiedCode,
                    'discount_amount' => $discountAmount,
                    'total_amount' => $totalAmount,
                    'status' => $isOnlinePayment ? 'Awaiting Payment' : 'Pending',
                ]);

                foreach ($preparedItems as $item) {
                    $order->items()->create($item);
                }

                $createdOrder = $order;
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('cart.index', $isDirect ? ['direct' => 1] : [])
                ->with('error', $e->getMessage());
        }

        $request->session()->forget('applied_coupon_code');

        if ($isDirect) {
            $request->session()->forget('direct_checkout');
        } else {
            $request->session()->forget('cart');
        }

        if ($isOnlinePayment) {
            return redirect()->route('payment.show', $orderNumber)
                ->with('success', "Order {$orderNumber} created! Complete your payment below to confirm dispatch.");
        }

        if ($createdOrder && !empty($createdOrder->customer_email)) {
            try {
                Mail::to($createdOrder->customer_email)->send(new OrderInvoiceMail($createdOrder));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()->route('orders.receipt', $orderNumber)
            ->with('success', "Order {$orderNumber} placed successfully! Pay with Cash on Delivery.");
    }
}