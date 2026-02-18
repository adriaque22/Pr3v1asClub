<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index()
    {
        return view('games.index');
    }

    public function never()
    {
        return view('games.never_have_i_ever');
    }

    public function impostor()
    {
        return view('games.impostor');
    }

    public function truth()
    {
        return view('games.truth');
    }

    public function wouldYouRather()
    {
        return view('games.would_you_rather');
    }

    public function charades()
    {
        return view('games.charades');
    }
}
