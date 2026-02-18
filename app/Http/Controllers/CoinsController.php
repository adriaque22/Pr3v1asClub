<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class CoinsController extends Controller
{
    // Define coin packages
    protected $packages = [
        ['id' => 'pack_100', 'coins' => 100, 'amount' => 100, 'name' => '100 Coins'], // $1.00
        ['id' => 'pack_500', 'coins' => 500, 'amount' => 450, 'name' => '500 Coins'], // $4.50 (Save 10%)
        ['id' => 'pack_1200', 'coins' => 1200, 'amount' => 1000, 'name' => '1200 Coins'], // $10.00 (Save ~16%)
        ['id' => 'pack_3000', 'coins' => 3000, 'amount' => 2400, 'name' => '3000 Coins'], // $24.00 (Save 20%)
        ['id' => 'pack_6500', 'coins' => 6500, 'amount' => 5000, 'name' => '6500 Coins'], // $50.00 (Save ~23%)
    ];

    public function index()
    {
        return view('coins.index', ['packages' => $this->packages]);
    }

    public function checkout(Request $request)
    {
        $packageId = $request->input('package_id');
        $package = collect($this->packages)->firstWhere('id', $packageId);

        if (!$package) {
            return back()->with('error', 'Invalid package selected.');
        }

        // Create Stripe Checkout Session
        $response = Http::withToken(config('services.stripe.secret'))
            ->asForm()
            ->post('https://api.stripe.com/v1/checkout/sessions', [
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => $package['name'],
                        ],
                        'unit_amount' => $package['amount'],
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('coins.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('coins.index'),
                'metadata' => [
                    'user_id' => auth()->id(),
                    'coins' => $package['coins'],
                    'amount' => $package['amount']
                ],
            ]);

        if ($response->failed()) {
            return back()->with('error', 'Error initializing payment: ' . $response->body());
        }

        $session = $response->json();
        
        // Store pending transaction
        DB::table('transactions')->insert([
            'user_id' => auth()->id(),
            'stripe_session_id' => $session['id'],
            'amount' => $package['amount'],
            'coins' => $package['coins'],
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
            return redirect()->route('coins.index');
        }

        // Verify session status with Stripe
        $response = Http::withToken(config('services.stripe.secret'))->get('https://api.stripe.com/v1/checkout/sessions/' . $sessionId);

        if ($response->failed()) {
            return redirect()->route('coins.index')->with('error', 'Payment verification failed.');
        }

        $session = $response->json();

        if ($session['payment_status'] !== 'paid') {
            return redirect()->route('coins.index')->with('error', 'Payment not completed.');
        }

        // Check transaction status to prevent double processing
        $transaction = DB::table('transactions')->where('stripe_session_id', $sessionId)->first();

        if (!$transaction) {
            // Should exist if created in checkout, but just in case
             return redirect()->route('coins.index')->with('error', 'Transaction not found.');
        }

        if ($transaction->status === 'completed') {
            return redirect()->route('coins.index')->with('success', 'Coins already added.');
        }

        // Add coins to user
        $user = User::find($transaction->user_id);
        $user->increment('coins', $transaction->coins);

        // Update transaction status
        DB::table('transactions')->where('id', $transaction->id)->update([
            'status' => 'completed',
            'updated_at' => now()
        ]);

        return redirect()->route('coins.index')->with('success', '¡Has recibido ' . $transaction->coins . ' Coins!');
    }
}
