<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Buyer Auth & Real Google OAuth Routes
Route::get('/auth/google', [UserAuthController::class, 'redirectToGoogle'])->name('buyer.google.redirect');
Route::get('/auth/google/callback', [UserAuthController::class, 'handleGoogleCallback'])->name('buyer.google.callback');
Route::post('/auth/login', [UserAuthController::class, 'login'])->name('buyer.login');
Route::post('/auth/logout', [UserAuthController::class, 'logout'])->name('buyer.logout');
Route::post('/auth/register', [UserAuthController::class, 'register'])->name('buyer.register');

// Public Storefront Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/product/{slug}', [HomeController::class, 'show'])->name('product.show');
Route::post('/wishlist/toggle/{productId}', [HomeController::class, 'toggleWishlist'])->name('wishlist.toggle');

// PayHere Server Webhook (POST from PayHere gateway)
Route::post('/payment/payhere/notify', [PaymentController::class, 'payhereNotify'])->name('payment.payhere.notify');


// Guard Helper: Require Buyer Sign-In Before Cart / Buy / Order Actions
$guardBuyer = function (Request $request, ?array $pendingAction = null) {
    if (!$request->session()->has('buyer_user')) {
        if ($pendingAction) {
            $request->session()->put('pending_cart_action', $pendingAction);
        }

        return redirect()->route('home')
            ->with('error', 'Please sign in with Google or your account first to add items or buy products.')
            ->with('open_signin_modal', true);
    }

    return null;
};

// Protected Cart, Direct Buy & Checkout Routes
Route::get('/cart', function (Request $request) use ($guardBuyer) {
    return $guardBuyer($request) ?? app(CartController::class)->index($request);
})->name('cart.index');

Route::post('/cart/add/{slug}', function (Request $request, string $slug) use ($guardBuyer) {
    $blocked = $guardBuyer($request, [
        'type' => 'add',
        'slug' => $slug,
        'quantity' => max(1, (int) $request->input('quantity', 1)),
    ]);

    return $blocked ?? app(CartController::class)->add($request, $slug);
})->name('cart.add');

Route::post('/cart/buy-now/{slug}', function (Request $request, string $slug) use ($guardBuyer) {
    $blocked = $guardBuyer($request, [
        'type' => 'buyNow',
        'slug' => $slug,
        'quantity' => max(1, (int) $request->input('quantity', 1)),
    ]);

    return $blocked ?? app(CartController::class)->buyNow($request, $slug);
})->name('cart.buyNow');

Route::post('/buy/{slug}', function (Request $request, string $slug) use ($guardBuyer) {
    $blocked = $guardBuyer($request, [
        'type' => 'directBuy',
        'slug' => $slug,
        'quantity' => max(1, (int) $request->input('quantity', 1)),
    ]);

    return $blocked ?? app(CartController::class)->directBuy($request, $slug);
})->name('buy.direct');

Route::patch('/cart/update/{productId}', function (Request $request, int $productId) use ($guardBuyer) {
    return $guardBuyer($request) ?? app(CartController::class)->update($request, $productId);
})->name('cart.update');

Route::delete('/cart/remove/{productId}', function (Request $request, int $productId) use ($guardBuyer) {
    return $guardBuyer($request) ?? app(CartController::class)->remove($request, $productId);
})->name('cart.remove');

Route::post('/cart/checkout', function (Request $request) use ($guardBuyer) {
    return $guardBuyer($request) ?? app(CartController::class)->checkout($request);
})->name('cart.checkout');

// Cart Promo Code Routes
Route::post('/cart/coupon/apply', function (Request $request) use ($guardBuyer) {
    return $guardBuyer($request) ?? app(CartController::class)->applyCoupon($request);
})->name('cart.coupon.apply');

Route::delete('/cart/coupon/remove', function (Request $request) use ($guardBuyer) {
    return $guardBuyer($request) ?? app(CartController::class)->removeCoupon($request);
})->name('cart.coupon.remove');

Route::get('/payment/{orderNumber}', function (Request $request, string $orderNumber) use ($guardBuyer) {
    return $guardBuyer($request) ?? app(PaymentController::class)->show($orderNumber);
})->name('payment.show');

Route::post('/payment/{orderNumber}/process', function (Request $request, string $orderNumber) use ($guardBuyer) {
    return $guardBuyer($request) ?? app(PaymentController::class)->process($request, $orderNumber);
})->name('payment.process');

Route::get('/payment/{orderNumber}/return', function (Request $request, string $orderNumber) use ($guardBuyer) {
    return $guardBuyer($request) ?? app(PaymentController::class)->payhereReturn($request, $orderNumber);
})->name('payment.payhere.return');

Route::get('/payment/{orderNumber}/cancel', function (Request $request, string $orderNumber) use ($guardBuyer) {
    return $guardBuyer($request) ?? app(PaymentController::class)->payhereCancel($request, $orderNumber);
})->name('payment.payhere.cancel');

Route::get('/orders/{orderNumber}', function (Request $request, string $orderNumber) use ($guardBuyer) {
    return $guardBuyer($request) ?? app(PaymentController::class)->receipt($orderNumber);
})->name('orders.receipt');

Route::get('/orders/{orderNumber}/invoice', function (Request $request, string $orderNumber) use ($guardBuyer) {
    return $guardBuyer($request) ?? app(PaymentController::class)->downloadInvoice($orderNumber);
})->name('orders.invoice');

Route::get('/my-orders', function (Request $request) use ($guardBuyer) {
    return $guardBuyer($request) ?? app(PaymentController::class)->myOrders($request);
})->name('orders.index');

// Admin Auth & Dashboard Routes
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::prefix('admin')->name('admin.')->group(function () {
    $guardAdmin = function (Request $request) {
        if ($request->session()->get('admin_logged_in') !== true) {
            return redirect()->route('admin.login')
                ->with('error', 'Please log in to access the ByteBazaar Admin Panel.');
        }
        return null;
    };

    Route::post('/categories', function (Request $request) use ($guardAdmin) {
        return $guardAdmin($request) ?? app(AdminController::class)->storeCategory($request);
    })->name('categories.store');

    Route::delete('/categories/{id}', function (Request $request, int $id) use ($guardAdmin) {
        return $guardAdmin($request) ?? app(AdminController::class)->destroyCategory($id);
    })->name('categories.destroy');

    Route::post('/coupons', function (Request $request) use ($guardAdmin) {
        return $guardAdmin($request) ?? app(AdminController::class)->storeCoupon($request);
    })->name('coupons.store');

    Route::patch('/coupons/{id}/toggle', function (Request $request, int $id) use ($guardAdmin) {
        return $guardAdmin($request) ?? app(AdminController::class)->toggleCoupon($id);
    })->name('coupons.toggle');

    Route::delete('/coupons/{id}', function (Request $request, int $id) use ($guardAdmin) {
        return $guardAdmin($request) ?? app(AdminController::class)->destroyCoupon($id);
    })->name('coupons.destroy');

    Route::get('/orders', function (Request $request) use ($guardAdmin) {
        return $guardAdmin($request) ?? app(AdminController::class)->orders($request);
    })->name('orders');

    Route::patch('/orders/{id}/status', function (Request $request, int $id) use ($guardAdmin) {
        return $guardAdmin($request) ?? app(AdminController::class)->updateOrderStatus($request, $id);
    })->name('orders.status');

    Route::get('/', function (Request $request) use ($guardAdmin) {
        return $guardAdmin($request) ?? app(AdminController::class)->index();
    })->name('index');

    Route::post('/products', function (Request $request) use ($guardAdmin) {
        return $guardAdmin($request) ?? app(AdminController::class)->store($request);
    })->name('products.store');

    Route::get('/products/{id}/edit', function (Request $request, int $id) use ($guardAdmin) {
        return $guardAdmin($request) ?? app(AdminController::class)->edit($id);
    })->name('products.edit');

    Route::put('/products/{id}', function (Request $request, int $id) use ($guardAdmin) {
        return $guardAdmin($request) ?? app(AdminController::class)->update($request, $id);
    })->name('products.update');

    Route::delete('/products/{id}', function (Request $request, int $id) use ($guardAdmin) {
        return $guardAdmin($request) ?? app(AdminController::class)->destroy($id);
    })->name('products.destroy');
});