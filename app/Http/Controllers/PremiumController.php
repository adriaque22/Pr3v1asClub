<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class PremiumController extends Controller
{
    public function index()
    {
        return view('premium.index');
    }

    public function checkout(Request $request)
    {
        $user = Auth::user();

        if ($user->is_premium) {
            return back()->with('info', 'Ya eres un usuario Premium.');
        }

        // Create Stripe Checkout Session for 22.00 EUR
        $response = Http::withToken(config('services.stripe.secret'))
            ->asForm()
            ->post('https://api.stripe.com/v1/checkout/sessions', [
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => [
                            'name' => 'Suscripción Premium PR3V1aSCLuB',
                            'description' => 'Acceso ilimitado, eventos exclusivos y 5000 coins mensuales.',
                        ],
                        'unit_amount' => 2200, // 22.00 EUR
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('premium.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('premium.index'),
                'metadata' => [
                    'user_id' => $user->id,
                    'type' => 'premium'
                ],
            ]);

        if ($response->failed()) {
            return back()->with('error', 'Error al iniciar el pago: ' . $response->body());
        }

        $session = $response->json();
        
        // Store pending transaction
        DB::table('transactions')->insert([
            'user_id' => $user->id,
            'stripe_session_id' => $session['id'],
            'amount' => 2200,
            'coins' => 0,
            'type' => 'premium',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect($session['url']);
    }

    public function success(Request $request)
    {
        $sessionId = $request->session_id;

        if (!$sessionId) {
            return redirect()->route('premium.index');
        }

        // Verify session status with Stripe
        $response = Http::withToken(config('services.stripe.secret'))->get('https://api.stripe.com/v1/checkout/sessions/' . $sessionId);

        if ($response->failed()) {
            return redirect()->route('premium.index')->with('error', 'La verificación del pago ha fallado.');
        }

        $session = $response->json();

        if ($session['payment_status'] !== 'paid') {
            return redirect()->route('premium.index')->with('error', 'El pago no se ha completado.');
        }

        // Check transaction status
        $transaction = DB::table('transactions')->where('stripe_session_id', $sessionId)->first();

        if (!$transaction || $transaction->type !== 'premium') {
             return redirect()->route('premium.index')->with('error', 'Transacción no encontrada.');
        }

        if ($transaction->status === 'completed') {
            return redirect()->route('premium.index')->with('success', 'Tu cuenta ya es Premium.');
        }

        // Upgrade user
        $user = User::find($transaction->user_id);
        $user->is_premium = true;
        $user->premium_since = now();
        $user->increment('coins', 5000); // Initial reward
        $user->last_monthly_reward_at = now();
        $user->save();

        // Update transaction status
        DB::table('transactions')->where('id', $transaction->id)->update([
            'status' => 'completed',
            'updated_at' => now()
        ]);

        return redirect()->route('premium.index')->with('success', '¡Bienvenido al Club Premium! 🎉 Tu cuenta ha sido activada.');
    }

    public function redeem(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:255',
        ]);

        $code = \App\Models\PremiumCode::where('code', $request->code)
            ->where('is_used', false)
            ->first();

        if (!$code) {
            return back()->with('error', 'El código introducido no es válido o ya ha sido utilizado.');
        }

        $user = Auth::user();

        if ($user->is_premium) {
            return back()->with('info', 'Ya eres un usuario Premium.');
        }

        // Activate Premium
        $user->is_premium = true;
        $user->premium_since = now();
        $user->increment('coins', 5000); // Reward
        $user->last_monthly_reward_at = now();
        $user->save();

        // Mark code as used
        $code->update([
            'is_used' => true,
            'used_by' => $user->id,
            'used_at' => now(),
        ]);

        return redirect()->route('premium.index')->with('success', '¡Código canjeado con éxito! Ahora eres Premium. 👑');
    }
}
