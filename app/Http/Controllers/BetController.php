<?php

namespace App\Http\Controllers;

use App\Models\Bet;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BetController extends Controller
{
    public function store(Request $request, Event $event)
    {
        // Only premium can create bets
        if (!Auth::user()->is_premium) {
            return back()->with('error', 'Solo los usuarios Premium pueden crear apuestas.');
        }

        $request->validate([
            'description' => 'required|string|max:255',
            'target_user_id' => 'nullable|exists:users,id',
            'amount' => 'required|integer|min:1', // Creator puts initial pot? Or min bet? Let's say initial.
        ]);

        if (Auth::user()->coins < $request->amount) {
            return back()->with('error', 'No tienes suficientes monedas para el pozo inicial.');
        }

        // Deduct initial amount from creator
        Auth::user()->decrement('coins', $request->amount);

        $bet = $event->bets()->create([
            'creator_id' => Auth::id(),
            'description' => $request->description,
            'amount' => $request->amount,
            'target_user_id' => $request->target_user_id,
            'status' => 'active',
        ]);

        // Add creator as first participant
        $bet->users()->attach(Auth::id(), [
            'amount' => $request->amount,
            'prediction' => 'Creador'
        ]);

        return back()->with('success', 'Apuesta creada con éxito.');
    }

    public function join(Request $request, Bet $bet)
    {
        $request->validate([
            'amount' => 'required|integer|min:1|max:' . Auth::user()->coins,
            'prediction' => 'nullable|string|max:255',
        ]);

        // Check if user has enough coins
        if (Auth::user()->coins < $request->amount) {
            return back()->with('error', 'No tienes suficientes monedas.');
        }

        // Check if already bet? Or allow multiple bets?
        // For simplicity, let's assume one bet per user per Bet topic for now, or update existing.
        $existing = $bet->users()->where('user_id', Auth::id())->first();
        
        if ($existing) {
             // Refund difference or charge difference? 
             // Let's just block multiple bets for simplicity in this iteration, or allow "Adding to bet"
             return back()->with('error', 'Ya has apostado en esto.');
        }

        // Deduct coins
        Auth::user()->decrement('coins', $request->amount);

        // Add to pool
        $bet->users()->attach(Auth::id(), [
            'amount' => $request->amount,
            'prediction' => $request->prediction
        ]);
        
        $bet->increment('amount', $request->amount); // Update total pool

        return back()->with('success', '¡Apuesta realizada!');
    }

    public function resolve(Request $request, Bet $bet)
    {
        $event = $bet->event;
        
        // Allow BOTH the bet creator AND the event creator to resolve the bet
        if ($bet->creator_id !== Auth::id() && $event->creator_id !== Auth::id()) {
            abort(403, 'Solo el creador de la apuesta o el organizador del evento pueden finalizarla.');
        }

        if ($bet->status !== 'active') {
            return back()->with('error', 'Esta apuesta ya está finalizada.');
        }

        $request->validate([
            'winner_id' => 'required|exists:users,id',
        ]);

        // Logic for winners: 
        // For simplicity, let's say anyone who guessed correctly OR who bet correctly.
        // Given the request mentions "people pointed in the party", 
        // maybe the bet is a "Who will X?" and you bet on someone.
        // Let's assume the "prediction" was the name of the winner or something similar.
        
        // HOWEVER, a simpler way for a MVP: 
        // The total pool is distributed among those who bet on the winner.
        
        $winnerId = $request->winner_id;
        $winner = \App\Models\User::find($winnerId);

        // Find participants who bet on this winner
        // (Assuming they put the user ID as prediction or we match it somehow)
        // Let's keep it simple: The creator selects the winner (the target person), 
        // and everyone who participated gets a share? No, that's regular participation.
        
        // Let's use a "Winner takes all" or "Shared among guessers" approach.
        // Find users who predicted this winner.
        $winners = $bet->users()->where('prediction', $winnerId)->get();

        if ($winners->isEmpty()) {
            // If nobody won, creator gets it back? Or it vanishes?
            // Let's say creator gets half back if nobody won.
            $bet->creator->increment('coins', floor($bet->amount / 2));
            $msg = 'Nadie ganó la apuesta. El pozo ha sido reclamado parcialmente por el sistema.';
        } else {
            $potPerWinner = floor($bet->amount / $winners->count());
            foreach ($winners as $w) {
                $w->increment('coins', $potPerWinner);
            }
            $msg = '¡Apuesta finalizada! Los ganadores han recibido su parte del pozo de ' . $bet->amount . ' coins.';
        }

        $bet->update([
            'status' => 'resolved',
            'winner_id' => $winnerId
        ]);

        return back()->with('success', $msg);
    }
}
