<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    public function index()
    {
        $items = Item::where('is_active', true)->get();
        // userItems keyed by item_id (so we can check ownership easily)
        $userItems = Auth::user()->items->keyBy('id');
        
        return view('shop.index', compact('items', 'userItems'));
    }

    public function purchase(Item $item)
    {
        $user = Auth::user();

        // Check if user already owns the item
        if ($user->items->contains($item->id)) {
            return back()->with('error', '¡Ya tienes este objeto!');
        }

        // Check if user has enough coins
        if ($user->coins < $item->price) {
            return back()->with('error', 'No tienes suficientes coins.');
        }

        // Process purchase
        $user->coins -= $item->price;
        $user->save();

        $user->items()->attach($item->id);

        return back()->with('success', '¡Compra realizada con éxito!');
    }

    public function equip(Item $item)
    {
        $user = Auth::user();

        if (!$user->items->contains($item->id)) {
            return back()->with('error', 'No tienes este objeto.');
        }

        // Unequip all items of the same type currently owned by the user
        // We find all items the user HAS that are of the same type as the one being equipped
        $itemsToUnequip = $user->items()->where('type', $item->type)->get();

        foreach($itemsToUnequip as $i) {
             $user->items()->updateExistingPivot($i->id, ['equipped' => false]);
        }

        // Equip the new one
        $user->items()->updateExistingPivot($item->id, ['equipped' => true]);

        return back()->with('success', '¡Objeto equipado!');
    }

    public function unequip(Item $item)
    {
        $user = Auth::user();

        if (!$user->items->contains($item->id)) {
            return back()->with('error', 'No tienes este objeto.');
        }

        $user->items()->updateExistingPivot($item->id, ['equipped' => false]);

        return back()->with('success', '¡Objeto desequipado!');
    }
}
