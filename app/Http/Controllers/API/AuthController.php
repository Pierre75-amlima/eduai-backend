<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Inscription d'un nouvel utilisateur.
     */
    public function inscription(Request $request)
    {
        // Validation des données envoyées
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required'      => 'Le nom est obligatoire.',
            'email.required'     => 'L\'email est obligatoire.',
            'email.unique'       => 'Cet email est déjà utilisé.',
            'password.required'  => 'Le mot de passe est obligatoire.',
            'password.min'       => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
        ]);

        // Création de l'utilisateur avec le rôle étudiant par défaut
        $utilisateur = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password, // hashé automatiquement via le cast
            'role'     => 'etudiant',
        ]);

        // Génération du token Sanctum
        $token = $utilisateur->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message'      => 'Inscription réussie. Bienvenue sur EduAI !',
            'utilisateur'  => $utilisateur,
            'token'        => $token,
            'token_type'   => 'Bearer',
        ], 201);
    }

    /**
     * Connexion d'un utilisateur existant.
     */
    public function connexion(Request $request)
    {
        // Validation des données
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required'    => 'L\'email est obligatoire.',
            'password.required' => 'Le mot de passe est obligatoire.',
        ]);

        // Recherche de l'utilisateur par email
        $utilisateur = User::where('email', $request->email)->first();

        // Vérification du mot de passe
        if (!$utilisateur || !Hash::check($request->password, $utilisateur->password)) {
            return response()->json([
                'message' => 'Email ou mot de passe incorrect.'
            ], 401);
        }

        // Suppression des anciens tokens et génération d'un nouveau
        $utilisateur->tokens()->delete();
        $token = $utilisateur->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message'     => 'Connexion réussie.',
            'utilisateur' => $utilisateur,
            'token'       => $token,
            'token_type'  => 'Bearer',
        ]);
    }

    /**
     * Récupère le profil de l'utilisateur connecté.
     */
    public function moi(Request $request)
    {
        return response()->json([
            'utilisateur' => $request->user()
        ]);
    }

    /**
     * Déconnexion — supprime le token actuel.
     */
    public function deconnexion(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnexion réussie.'
        ]);
    }
}