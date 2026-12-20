<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Authentification avec Laravel Sanctum.
 * - register / login renvoient un jeton (token)
 * - l'application envoie ce jeton dans l'en-tête : Authorization: Bearer <token>
 * - logout supprime le jeton : il ne marche plus
 */
class AuthController extends Controller
{
    // POST /api/register
    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|in:admin,user',
        ]);

        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => bcrypt($validatedData['password']),
            'role' => $validatedData['role'],
        ]);

        $token = $user->createToken('gestionU')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Inscription réussie',
            'data' => ['user' => $user, 'token' => $token],
        ], 201);
    }

    // POST /api/login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // on cherche l'utilisateur par son email
        $user = User::where('email', $credentials['email'])->first();

        // utilisateur inconnu ou mauvais mot de passe
        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email ou mot de passe incorrect',
            ], 401);
        }

        $token = $user->createToken('gestionU')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Connexion réussie',
            'data' => ['user' => $user, 'token' => $token],
        ], 200);
    }

    // GET /api/user (protégée) : l'utilisateur connecté
    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'Utilisateur connecté',
            'data' => $request->user(),
        ], 200);
    }

    // POST /api/logout (protégée) : supprime le jeton utilisé
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Déconnexion réussie',
            'data' => null,
        ], 200);
    }
}
