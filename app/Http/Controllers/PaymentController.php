<?php

namespace App\Http\Controllers;

use App\Mail\OrderInvoiceMail;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function show(string $orderNumber): View|RedirectResponse
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        if ($order->payment_status === 'paid') {
            return redirect()->route('orders.receipt', $order->order_number)
                ->with('success', 'This order has already been paid.');
        }

        $payhereConfigured = !empty(env('PAYHERE_MERCHANT_ID')) && !empty(env('PAYHERE_MERCHANT_SECRET'));

        return view('payment', compact('order', 'payhereConfigured'));
    }

    public function process(Request $request, string $orderNumber): RedirectResponse|Response
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        if ($order->payment_status === 'paid') {
            return redirect()->route('orders.receipt', $order->order_number);
        }

        $channel = $request->input('payment_channel', 'card');

        if ($channel === 'card') {
            $merchantId = trim((string) env('PAYHERE_MERCHANT_ID', ''));
            $merchantSecret = trim((string) env('PAYHERE_MERCHANT_SECRET', ''));

            // Real PayHere Sandbox / Live Checkout Flow when credentials exist
            if ($merchantId !== '' && $merchantSecret !== '') {
                return $this->redirectToPayhereGateway($order, $merchantId, $merchantSecret);
            }

            // Fallback Built-in Card Demo Flow when PayHere keys are not set yet
            $validated = $request->validate([
                'card_holder' => ['required', 'string', 'max:120'],
                'card_number' => ['required', 'string', 'min:12', 'max:25'],
                'card_expiry' => ['required', 'string', 'max:7'],
                'card_cvv' => ['required', 'string', 'min:3', 'max:4'],
            ]);

            $digits = preg_replace('/\D/', '', $validated['card_number']);
            $last4 = substr($digits, -4) ?: '0000';
            $ref = 'CARD-' . $last4 . '-' . strtoupper(substr(uniqid(), -6));

            try {
                $this->finalizePaidOrder($order, $ref);
            } catch (\RuntimeException $e) {
                return redirect()->route('payment.show', $order->order_number)
                    ->with('error', $e->getMessage());
            }

            return redirect()->route('orders.receipt', $order->order_number)
                ->with('success', 'Payment of LKR ' . number_format((float) $order->total_amount, 2) . " confirmed! Ref: {$ref}");
        }

        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:100'],
            'transfer_reference' => ['required', 'string', 'max:100'],
        ]);

        $ref = strtoupper($validated['bank_name']) . ' #' . $validated['transfer_reference'];

        try {
            DB::transaction(function () use ($order, $ref) {
                $lockedOrder = Order::with('items')
                    ->whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedOrder->payment_status === 'verification_pending' || $lockedOrder->payment_status === 'paid') {
                    return;
                }

                $this->deductStockForOrder($lockedOrder);

                $lockedOrder->update([
                    'payment_status' => 'verification_pending',
                    'payment_reference' => $ref,
                    'status' => 'Verifying Payment',
                ]);
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('payment.show', $order->order_number)
                ->with('error', $e->getMessage());
        }

        $this->sendInvoiceEmail($order->fresh(['items']));

        return redirect()->route('orders.receipt', $order->order_number)
            ->with('success', "Bank transfer reference ({$ref}) submitted! We will verify and dispatch shortly.");
    }

    private function redirectToPayhereGateway(Order $order, string $merchantId, string $merchantSecret): Response
    {
        $isSandbox = filter_var(env('PAYHERE_SANDBOX', true), FILTER_VALIDATE_BOOLEAN);
        $actionUrl = $isSandbox
            ? 'https://sandbox.payhere.lk/pay/checkout'
            : 'https://www.payhere.lk/pay/checkout';

        $currency = 'LKR';
        $amountFormatted = number_format((float) $order->total_amount, 2, '.', '');
        $hashedSecret = strtoupper(md5($merchantSecret));
        $hash = strtoupper(md5($merchantId . $order->order_number . $amountFormatted . $currency . $hashedSecret));

        $fullName = trim((string) ($order->customer_name ?? 'ByteBazaar Customer'));
        $nameParts = preg_split('/\s+/', $fullName, 2);
        $firstName = $nameParts[0] ?? 'ByteBazaar';
        $lastName = $nameParts[1] ?? 'Customer';

        $itemSummary = $order->items->pluck('product_name')->filter()->implode(', ');
        if ($itemSummary === '') {
            $itemSummary = 'ByteBazaar Order #' . $order->order_number;
        }

        $fields = [
            'merchant_id' => $merchantId,
            'return_url' => route('payment.payhere.return', $order->order_number),
            'cancel_url' => route('payment.payhere.cancel', $order->order_number),
            'notify_url' => route('payment.payhere.notify'),
            'order_id' => $order->order_number,
            'items' => mb_substr($itemSummary, 0, 200),
            'currency' => $currency,
            'amount' => $amountFormatted,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $order->customer_email ?? 'customer@bytebazaar.lk',
            'phone' => $order->customer_phone ?? '0770000000',
            'address' => $order->shipping_address ?? 'Colombo, Sri Lanka',
            'city' => $order->shipping_city ?? 'Colombo',
            'country' => 'Sri Lanka',
            'hash' => $hash,
        ];

        $inputsHtml = '';
        foreach ($fields as $key => $value) {
            $escapedKey = htmlspecialchars((string) $key, ENT_QUOTES, 'UTF-8');
            $escapedVal = htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
            $inputsHtml .= "<input type=\"hidden\" name=\"{$escapedKey}\" value=\"{$escapedVal}\">\n";
        }

        $escapedAction = htmlspecialchars($actionUrl, ENT_QUOTES, 'UTF-8');

        $html = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Redirecting to PayHere...</title>
    <style>
        body { background:#080408; color:#f8fafc; font-family:system-ui,sans-serif; display:flex; align-items:center; justify-content:center; min-height:100vh; margin:0; }
        .box { text-align:center; padding:2rem; border:1px solid rgba(244,63,94,0.35); border-radius:1rem; background:#120811; max-width:420px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Connecting to PayHere Secure Gateway...</h2>
        <p style="color:#94a3b8;font-size:14px;">Please wait while we redirect you to complete your LKR payment.</p>
        <form id="payhere-checkout-form" method="POST" action="{$escapedAction}">
            {$inputsHtml}
            <noscript><button type="submit">Continue to PayHere</button></noscript>
        </form>
    </div>
    <script>document.getElementById('payhere-checkout-form').submit();</script>
</body>
</html>
HTML;

        return response($html);
    }

    public function payhereReturn(Request $request, string $orderNumber): RedirectResponse
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        // In sandbox/demo environments where webhook might be delayed or unreachable, confirm safely on return if sandbox is enabled
        $isSandbox = filter_var(env('PAYHERE_SANDBOX', true), FILTER_VALIDATE_BOOLEAN);
        if ($isSandbox && $order->payment_status !== 'paid') {
            $paymentId = trim((string) $request->query('payment_id', ''));
            $ref = 'PAYHERE-SBX-' . ($paymentId !== '' ? $paymentId : strtoupper(substr(uniqid(), -6)));

            try {
                $this->finalizePaidOrder($order, $ref);
            } catch (\RuntimeException $e) {
                return redirect()->route('payment.show', $order->order_number)
                    ->with('error', $e->getMessage());
            }
        }

        return redirect()->route('orders.receipt', $order->order_number)
            ->with('success', 'PayHere payment completed! Thank you for shopping at ByteBazaar.');
    }

    public function payhereCancel(Request $request, string $orderNumber): RedirectResponse
    {
        return redirect()->route('payment.show', $orderNumber)
            ->with('error', 'PayHere payment was cancelled. You can retry or choose another payment method.');
    }

    public function payhereNotify(Request $request): Response
    {
        $merchantId = (string) $request->input('merchant_id', '');
        $orderId = (string) $request->input('order_id', '');
        $payhereAmount = (string) $request->input('payhere_amount', '');
        $payhereCurrency = (string) $request->input('payhere_currency', '');
        $statusCode = (string) $request->input('status_code', '');
        $md5sig = strtoupper((string) $request->input('md5sig', ''));
        $paymentId = (string) $request->input('payment_id', '');

        $merchantSecret = trim((string) env('PAYHERE_MERCHANT_SECRET', ''));
        if ($merchantSecret === '' || $orderId === '') {
            return response('Invalid configuration', 400);
        }

        $localMd5sig = strtoupper(
            md5(
                $merchantId .
                $orderId .
                $payhereAmount .
                $payhereCurrency .
                $statusCode .
                strtoupper(md5($merchantSecret))
            )
        );

        if (!hash_equals($localMd5sig, $md5sig)) {
            return response('Signature mismatch', 403);
        }

        if ($statusCode === '2') {
            $order = Order::with('items')->where('order_number', $orderId)->first();
            if ($order && $order->payment_status !== 'paid') {
                $ref = 'PAYHERE-' . ($paymentId !== '' ? $paymentId : strtoupper(substr(uniqid(), -6)));
                try {
                    $this->finalizePaidOrder($order, $ref);
                } catch (\RuntimeException $e) {
                    report($e);
                }
            }
        }

        return response('OK', 200);
    }

    private function finalizePaidOrder(Order $order, string $ref): void
    {
        $wasNewlyPaid = false;

        DB::transaction(function () use ($order, $ref, &$wasNewlyPaid) {
            $lockedOrder = Order::with('items')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->payment_status === 'paid') {
                return;
            }

            $this->deductStockForOrder($lockedOrder);

            $lockedOrder->update([
                'payment_status' => 'paid',
                'payment_reference' => $ref,
                'paid_at' => now(),
                'status' => 'Confirmed',
            ]);

            $wasNewlyPaid = true;
        });

        if ($wasNewlyPaid) {
            $this->sendInvoiceEmail($order->fresh(['items']));
        }
    }

    private function deductStockForOrder(Order $order): void
    {
        foreach ($order->items as $item) {
            if (empty($item->product_id)) {
                continue;
            }

            $qty = max(1, (int) ($item->quantity ?? 1));
            $product = Product::whereKey($item->product_id)->lockForUpdate()->first();

            if (!$product) {
                continue;
            }

            $currentStock = (int) $product->stock;
            if ($currentStock < $qty) {
                throw new \RuntimeException(
                    "Insufficient stock for {$product->name} (Available: {$currentStock}, Requested: {$qty})."
                );
            }

            $product->decrement('stock', $qty);
        }
    }

    public function receipt(string $orderNumber): View
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        return view('order-receipt', compact('order'));
    }

    public function myOrders(Request $request): View|RedirectResponse
    {
        $buyerUser = $request->session()->get('buyer_user');

        if (!$buyerUser || empty($buyerUser['email'])) {
            return redirect()->route('home')
                ->with('error', 'Please sign in to view your orders.')
                ->with('open_signin_modal', true);
        }

        $lookupCode = trim((string) $request->query('order_number', ''));

        $query = Order::with('items')
            ->where('customer_email', $buyerUser['email'])
            ->latest();

        if ($lookupCode !== '') {
            $query->where('order_number', 'like', "%{$lookupCode}%");
        }

        $orders = $query->get();

        return view('my-orders', compact('orders', 'lookupCode'));
    }

    private function sendInvoiceEmail(?Order $order): void
    {
        if (!$order || empty($order->customer_email)) {
            return;
        }

        try {
            Mail::to($order->customer_email)->send(new OrderInvoiceMail($order));
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public function downloadInvoice(string $orderNumber)
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            return \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', compact('order'))
                ->download("ByteBazaar-Invoice-{$order->order_number}.pdf");
        }

        return view('pdf.invoice', compact('order'));
    }
}