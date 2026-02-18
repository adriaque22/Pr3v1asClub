<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function show($id = null)
    {
        $user = $id ? \App\Models\User::findOrFail($id) : Auth::user();
        $isOwnProfile = $user->id === Auth::id();

        return view('profile.show', compact('user', 'isOwnProfile'));
    }

    public function edit()
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|max:2048', 
            'instagram_handle' => 'nullable|string|max:255',
        ]);

        $user->update($request->only('name', 'bio', 'instagram_handle'));

        if ($request->hasFile('avatar')) {
             $user->addMediaFromRequest('avatar')
                  ->toMediaCollection('avatar');
        }

        return redirect()->route('profile.show')->with('success', 'Perfil actualizado.');
    }

    public function rate(Request $request, \App\Models\User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'No puedes calificarte a ti mismo.');
        }

        $request->validate([
            'score' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:255',
        ]);

        // Check if already rated
        $existingRating = $user->ratingsReceived()->where('rater_id', Auth::id())->first();

        if ($existingRating) {
            $existingRating->update([
                'score' => $request->score,
                'comment' => $request->comment
            ]);
        } else {
            $user->ratingsReceived()->create([
                'rater_id' => Auth::id(),
                'score' => $request->score,
                'comment' => $request->comment
            ]);
        }

        // Update User Reputation (Average Rating)
        $user->update([
            'reputation' => $user->average_rating * 10 // Simple logic, scale to 0-50 or something
        ]);

        return back()->with('success', '¡Usuario calificado!');
    }

    public function destroy()
    {
        $user = Auth::user();
        Auth::logout();
        $user->delete();

        return redirect('/')->with('success', 'Tu cuenta ha sido eliminada. Lamentamos verte partir.');
    }
}
