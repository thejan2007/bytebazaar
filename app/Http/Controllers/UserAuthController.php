<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class UserAuthController extends Controller
{
    private function buildGoogleCallbackUrl(Request $request): string
    {
        $isHttps = $request->isSecure() || strtolower((string) $request->header('X-Forwarded-Proto')) === 'https';
        $scheme = $isHttps ? 'https' : $request->getScheme();
        $host = $request->getHttpHost();

        return "{$scheme}://{$host}/auth/google/callback";
    }

    public function redirectToGoogle(Request $request): RedirectResponse
    {
        config(['services.google.redirect' => $this->buildGoogleCallbackUrl($request)]);

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        config(['services.google.redirect' => $this->buildGoogleCallbackUrl($request)]);

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('home')
                ->with('error', 'Google sign-in failed: ' . $e->getMessage())
                ->with('open_signin_modal', true);
        }

        $email = $googleUser->getEmail();
        $displayName = $googleUser->getName() ?: 'Google Buyer';

        if ($email) {
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $displayName,
                    'password' => Hash::make(Str::random(24)),
                ]
            );
            $displayName = $user->name ?: $displayName;
        }

        $request->session()->put('buyer_user', [
            'name' => $displayName,
            'email' => $email,
            'avatar' => $googleUser->getAvatar(),
            'provider' => 'Google',
        ]);

        return $this->completePendingCartAction($request, "Signed in with Google as {$displayName}!");
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
        ]);

        $request->session()->put('buyer_user', [
            'name' => $user->name,
            'email' => $user->email,
            'provider' => 'Email',
        ]);

        return $this->completePendingCartAction($request, "Account created! Welcome to ByteBazaar, {$user->name}.");
    }

    public function login(Request $request): RedirectResponse
    {
        $provider = $request->input('provider', 'email');

        if ($provider === 'google') {
            return $this->redirectToGoogle($request);
        }

        if ($provider === 'apple') {
            $request->session()->put('buyer_user', [
                'name' => 'Apple Buyer',
                'email' => 'buyer.apple@icloud.com',
                'provider' => 'Apple',
            ]);

            return $this->completePendingCartAction($request, 'Signed in with Apple!');
        }

        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return redirect()->route('home')
                ->withInput($request->only('email'))
                ->with('error', 'Invalid email or password. Please register first or check your credentials.')
                ->with('open_signin_modal', true);
        }

        $request->session()->put('buyer_user', [
            'name' => $user->name,
            'email' => $user->email,
            'provider' => 'Email',
        ]);

        return $this->completePendingCartAction($request, "Welcome back, {$user->name}!");
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['buyer_user', 'pending_cart_action']);

        return redirect()->route('home')->with('success', 'Signed out of your buyer account.');
    }

    private function completePendingCartAction(Request $request, string $welcomeMessage): RedirectResponse
    {
        $pending = $request->session()->pull('pending_cart_action');

        if ($pending && !empty($pending['slug'])) {
            $product = Product::where('slug', $pending['slug'])
                ->where('is_active', true)
                ->first();

            if ($product && (int) $product->stock > 0) {
                $requestedQty = max(1, (int) ($pending['quantity'] ?? 1));
                $cart = $request->session()->get('cart', []);
                $currentQty = (int) ($cart[$product->id] ?? 0);
                $newQty = min($currentQty + $requestedQty, (int) $product->stock);

                $cart[$product->id] = $newQty;
                $request->session()->put('cart', $cart);

                if (($pending['type'] ?? 'add') === 'buyNow') {
                    return redirect()->route('cart.index')
                        ->with('success', "{$welcomeMessage} {$product->name} is ready in your cart.");
                }

                return redirect()->route('cart.index')
                    ->with('success', "{$welcomeMessage} Added {$product->name} (Qty: {$newQty}) to your cart.");
            }
        }

        return redirect()->route('home')->with('success', $welcomeMessage);
    }
}