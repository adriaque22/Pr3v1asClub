<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('is_admin', false)->with(['createdEvents', 'items'])->orderBy('reputation', 'desc')->paginate(20);
        return view('community.index', compact('users'));
    }
}
