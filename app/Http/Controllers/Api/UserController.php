<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    /**
     * GET /api/users : liste des utilisateurs (lue par l'application Android testApi).
     * Le mot de passe n'est jamais envoyé (il est dans $hidden du modèle User).
     */
    public function index()
    {
        $users = User::select('id', 'name', 'email', 'role')->orderBy('id')->get();

        return response()->json([
            'success' => true,
            'message' => 'Liste des utilisateurs',
            'data'    => $users,
        ]);
    }
}
