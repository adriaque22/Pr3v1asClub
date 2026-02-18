<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    public function destroyUser(User $user)
    {
        if ($user->is_admin) {
            return back()->with('error', 'No puedes eliminar a otro administrador.');
        }

        $user->delete();

        return back()->with('success', 'Usuario eliminado correctamente.');
    }
}
