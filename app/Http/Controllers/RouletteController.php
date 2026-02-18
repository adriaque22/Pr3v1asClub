<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RouletteController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $canSpin = !$user->last_spin_at || $user->last_spin_at->isBefore(Carbon::today());
        
        return view('roulette.index', compact('canSpin'));
    }

    public function spin()
    {
        $user = Auth::user();
        
        // Check if user can spin today
        if ($user->last_spin_at && $user->last_spin_at->isAfter(Carbon::today()->startOfDay())) {
            return response()->json([
                'success' => false,
                'message' => 'Ya has girado la ruleta hoy. Vuelve mañana.'
            ]);
        }

        // Logic for prizes
        $rand = rand(1, 100);
        $prize = null;
        $label = '';
        $type = 'nothing';

        if ($rand <= 1) {
            $prize = 5000;
            $label = '¡5,000 COINS! 🏆';
            $type = 'coins';
        } elseif ($rand <= 2) {
            $prize = 'entrada_disco';
            $label = 'ENTRADA A DISCOTECA 🎫';
            $type = 'item';
        } elseif ($rand <= 10) {
            $prize = 500;
            $label = '500 COINS 💰';
            $type = 'coins';
        } elseif ($rand <= 35) {
            $prize = 50;
            $label = '50 COINS 🪙';
            $type = 'coins';
        } else {
            $prize = 0;
            $label = 'Sigue intentándolo 😢';
            $type = 'nothing';
        }

        // Apply prize
        if ($type === 'coins') {
            $user->increment('coins', $prize);
        } elseif ($type === 'item') {
            // For now, let's just send a message, 
            // maybe in the future add it to inventory
            // But let's at least mark it in bio or something? No, just the message for now.
        }

        $user->last_spin_at = now();
        $user->save();

        return response()->json([
            'success' => true,
            'label' => $label,
            'type' => $type,
            'prize' => $prize,
            'next_spin' => Carbon::tomorrow()->diffInSeconds(now())
        ]);
    }
}
