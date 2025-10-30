<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('dashboard.admin.users.index', compact('users'));
    }
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Empêcher la suppression de l’admin connecté (sécurité)
        if (auth()->id() === $user->id) {
            return redirect()->route('dashboard.admin.users.index')->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();
        return redirect()->route('dashboard.admin.users.index')->with('success', 'Utilisateur supprimé avec succès.');
    }

}
