<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class RankingController extends Controller
{
    public function index()
    {
        $ratedUsers = User::where('is_admin', false)->orderBy('reputation', 'desc')->take(20)->get();
        $richUsers = User::where('is_admin', false)->orderBy('coins', 'desc')->take(20)->get();
        
        return view('ranking.index', compact('ratedUsers', 'richUsers'));
    }
}
